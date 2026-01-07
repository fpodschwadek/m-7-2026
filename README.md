# Book Thickness Calculator

A web application that stores the page count of books and calculates their thickness. The application comes pre-loaded with 20 classic books and provides a web form to add more books to your collection.

## Features

- Store book information (title, author, page count)
- Automatically calculate book thickness based on page count (0.1mm per page)
- Display comprehensive statistics:
  - Total number of books
  - Average thickness across all books
  - Thinnest and thickest books
  - Total combined thickness
- Visual representation of book thickness
- Web form to add new books
- Pre-loaded with 20 classic book entries

## Technology Stack

- **Database**: MariaDB
- **Backend**: PHP 8.2 with PDO
- **Web Server**: nginx
- **Container Orchestration**: Docker Compose

## Project Structure

```
.
├── docker-compose.yml          # Docker Compose configuration
├── Dockerfile                  # PHP container configuration
├── README.md                   # This file
├── app/
│   ├── config.php             # Database connection handler
│   ├── index.php              # Main application page
│   └── add_book.php           # Form to add new books
├── db/
│   └── init.sql               # Database schema and test data
└── nginx/
    └── default.conf           # nginx server configuration
```

## Prerequisites

- Docker
- Docker Compose

## Installation & Setup

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd m-7-2026
   ```

2. Start the application:
   ```bash
   docker-compose up -d
   ```

3. Wait for the containers to start (usually 10-15 seconds for the database to initialize)

4. Access the application in your browser:
   ```
   http://localhost:8080
   ```

## Usage

### Viewing Books

Navigate to `http://localhost:8080` to see:
- Statistics dashboard with average thickness and other metrics
- Complete list of all books in the database
- Visual thickness comparison bars

### Adding New Books

1. Click the "Add New Book" button on the main page
2. Fill in the form:
   - Book Title (required)
   - Author (required)
   - Page Count (required, positive number)
3. Click "Add Book" to save
4. The thickness will be automatically calculated (0.1mm per page)

## Database Schema

```sql
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    page_count INT NOT NULL,
    thickness_mm DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Configuration

### Database Credentials

Default credentials (can be changed in `docker-compose.yml`):
- Database: `bookdb`
- Username: `bookuser`
- Password: `bookpass`
- Root Password: `rootpass`

### Port Configuration

Default port: `8080`

To change the port, edit the `docker-compose.yml` file:
```yaml
nginx:
  ports:
    - "8080:80"  # Change 8080 to your desired port
```

## Managing the Application

### Start the application
```bash
docker-compose up -d
```

### Stop the application
```bash
docker-compose down
```

### Stop and remove all data (including database)
```bash
docker-compose down -v
```

### View logs
```bash
docker-compose logs -f
```

### Restart the application
```bash
docker-compose restart
```

## Thickness Calculation

The application uses a standard paper thickness of **0.1mm per page** to calculate book thickness:

```
thickness_mm = page_count × 0.1
```

For example:
- A 200-page book = 20mm thick
- A 500-page book = 50mm thick
- A 1000-page book = 100mm thick

## Test Data

The application comes pre-loaded with 20 classic books:
- The Great Gatsby (180 pages, 18mm)
- To Kill a Mockingbird (324 pages, 32.4mm)
- 1984 (328 pages, 32.8mm)
- Pride and Prejudice (432 pages, 43.2mm)
- War and Peace (1,225 pages, 122.5mm)
- And 15 more classics

## Troubleshooting

### Container won't start
```bash
# Check logs for errors
docker-compose logs

# Rebuild containers
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

### Database connection errors
Wait 15-20 seconds after starting for the database to fully initialize.

### Port already in use
Change the port in `docker-compose.yml` as described in the Configuration section.

## Development

To modify the application:

1. Edit the PHP files in the `app/` directory
2. Changes are reflected immediately (no restart needed)
3. To modify database schema:
   - Edit `db/init.sql`
   - Remove the database volume: `docker-compose down -v`
   - Restart: `docker-compose up -d`

## License

MIT
