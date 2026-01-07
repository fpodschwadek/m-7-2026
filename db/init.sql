-- Create the books table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    page_count INT NOT NULL,
    thickness_mm DECIMAL(10, 2) NOT NULL COMMENT 'Calculated as page_count * 0.1 (average 0.1mm per page)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert 20 test books with various page counts
-- Thickness is calculated as: page_count * 0.1 mm per page (standard paper thickness)
INSERT INTO books (title, author, page_count, thickness_mm) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 180, 18.00),
('To Kill a Mockingbird', 'Harper Lee', 324, 32.40),
('1984', 'George Orwell', 328, 32.80),
('Pride and Prejudice', 'Jane Austen', 432, 43.20),
('The Catcher in the Rye', 'J.D. Salinger', 234, 23.40),
('Animal Farm', 'George Orwell', 112, 11.20),
('Lord of the Flies', 'William Golding', 224, 22.40),
('Brave New World', 'Aldous Huxley', 288, 28.80),
('The Hobbit', 'J.R.R. Tolkien', 310, 31.00),
('Fahrenheit 451', 'Ray Bradbury', 249, 24.90),
('Jane Eyre', 'Charlotte Brontë', 507, 50.70),
('Wuthering Heights', 'Emily Brontë', 464, 46.40),
('The Picture of Dorian Gray', 'Oscar Wilde', 254, 25.40),
('Moby-Dick', 'Herman Melville', 635, 63.50),
('War and Peace', 'Leo Tolstoy', 1225, 122.50),
('The Odyssey', 'Homer', 541, 54.10),
('Crime and Punishment', 'Fyodor Dostoevsky', 671, 67.10),
('Great Expectations', 'Charles Dickens', 544, 54.40),
('A Tale of Two Cities', 'Charles Dickens', 489, 48.90),
('The Adventures of Huckleberry Finn', 'Mark Twain', 366, 36.60);

-- Create an index on page_count for faster queries
CREATE INDEX idx_page_count ON books(page_count);
