<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $page_count = intval($_POST['page_count'] ?? 0);

    // Validation
    if (empty($title)) {
        $error = 'Book title is required.';
    } elseif (empty($author)) {
        $error = 'Author name is required.';
    } elseif ($page_count <= 0) {
        $error = 'Page count must be a positive number.';
    } else {
        // Calculate thickness: 0.1mm per page (standard paper thickness)
        $thickness_mm = $page_count * 0.1;

        try {
            $conn = getDbConnection();
            $stmt = $conn->prepare("
                INSERT INTO books (title, author, page_count, thickness_mm)
                VALUES (:title, :author, :page_count, :thickness_mm)
            ");

            $stmt->execute([
                'title' => $title,
                'author' => $author,
                'page_count' => $page_count,
                'thickness_mm' => $thickness_mm
            ]);

            $success = 'Book added successfully!';
            // Clear form
            $title = $author = '';
            $page_count = 0;
        } catch (PDOException $e) {
            $error = 'Error adding book: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book - Book Thickness Calculator</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 600px;
            width: 100%;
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
            font-size: 2em;
            margin-bottom: 10px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            opacity: 0.9;
            font-size: 0.9em;
            transition: opacity 0.2s;
        }

        .back-link:hover {
            opacity: 1;
        }

        .content {
            padding: 40px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .help-text {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
        }

        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 5px;
        }

        .info-box strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Add New Book</h1>
            <a href="index.php" class="back-link">&larr; Back to Library</a>
        </header>

        <div class="content">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="info-box">
                <strong>Note:</strong> Book thickness is automatically calculated based on page count.
                We use a standard paper thickness of 0.1mm per page.
            </div>

            <form method="POST" action="add_book.php">
                <div class="form-group">
                    <label for="title">Book Title *</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        required
                        placeholder="Enter book title"
                        value="<?php echo htmlspecialchars($title ?? ''); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="author">Author *</label>
                    <input
                        type="text"
                        id="author"
                        name="author"
                        required
                        placeholder="Enter author name"
                        value="<?php echo htmlspecialchars($author ?? ''); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="page_count">Page Count *</label>
                    <input
                        type="number"
                        id="page_count"
                        name="page_count"
                        required
                        min="1"
                        placeholder="Enter number of pages"
                        value="<?php echo $page_count ?? ''; ?>"
                    >
                    <div class="help-text">Enter the total number of pages in the book</div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Add Book</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
