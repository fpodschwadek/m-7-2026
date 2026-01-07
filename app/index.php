<?php
require_once 'config.php';

$conn = getDbConnection();

// Get all books
$stmt = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll();

// Calculate statistics
$statsStmt = $conn->query("
    SELECT
        COUNT(*) as total_books,
        AVG(thickness_mm) as avg_thickness,
        MIN(thickness_mm) as min_thickness,
        MAX(thickness_mm) as max_thickness,
        SUM(thickness_mm) as total_thickness
    FROM books
");
$stats = $statsStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Thickness Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 30px;
            background: #f8f9fa;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #666;
            font-size: 0.9em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 2em;
            color: #667eea;
            font-weight: bold;
        }

        .stat-unit {
            font-size: 0.8em;
            color: #999;
        }

        .content {
            padding: 30px;
        }

        .action-buttons {
            margin-bottom: 20px;
            text-align: right;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: #667eea;
            color: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85em;
            letter-spacing: 0.5px;
        }

        tbody tr {
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .no-books {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        .thickness-bar {
            height: 20px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.3s;
        }

        .thickness-container {
            background: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Book Thickness Calculator</h1>
            <p class="subtitle">Track and analyze your book collection</p>
        </header>

        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Books</h3>
                <div class="stat-value"><?php echo number_format($stats['total_books']); ?></div>
            </div>
            <div class="stat-card">
                <h3>Average Thickness</h3>
                <div class="stat-value">
                    <?php echo number_format($stats['avg_thickness'], 2); ?>
                    <span class="stat-unit">mm</span>
                </div>
            </div>
            <div class="stat-card">
                <h3>Thinnest Book</h3>
                <div class="stat-value">
                    <?php echo number_format($stats['min_thickness'], 2); ?>
                    <span class="stat-unit">mm</span>
                </div>
            </div>
            <div class="stat-card">
                <h3>Thickest Book</h3>
                <div class="stat-value">
                    <?php echo number_format($stats['max_thickness'], 2); ?>
                    <span class="stat-unit">mm</span>
                </div>
            </div>
            <div class="stat-card">
                <h3>Total Thickness</h3>
                <div class="stat-value">
                    <?php echo number_format($stats['total_thickness'], 2); ?>
                    <span class="stat-unit">mm</span>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="action-buttons">
                <a href="add_book.php" class="btn">+ Add New Book</a>
            </div>

            <?php if (count($books) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Pages</th>
                            <th>Thickness (mm)</th>
                            <th>Visual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($book['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo number_format($book['page_count']); ?></td>
                                <td><?php echo number_format($book['thickness_mm'], 2); ?> mm</td>
                                <td>
                                    <div class="thickness-container">
                                        <div class="thickness-bar" style="width: <?php echo min(100, ($book['thickness_mm'] / $stats['max_thickness']) * 100); ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-books">
                    <p>No books in the database yet. Add your first book!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
