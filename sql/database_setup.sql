-- Library Management System Database Setup
-- This file creates the database structure for the Library Management System

-- Create database
CREATE DATABASE IF NOT EXISTS library_management;
USE library_management;

-- Create categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    category_id INT,
    description TEXT,
    publication_year YEAR,
    publisher VARCHAR(255),
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_isbn (isbn),
    INDEX idx_category (category_id)
);

-- Create reservations table (optional feature for future enhancement)
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'fulfilled', 'cancelled') DEFAULT 'active',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_user_reservation (user_id),
    INDEX idx_book_reservation (book_id),
    INDEX idx_status (status)
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Fiction', 'Fictional literature including novels and short stories'),
('Non-Fiction', 'Factual books including biographies, history, and educational content'),
('Science', 'Scientific literature and research publications'),
('Technology', 'Books about technology, programming, and computer science'),
('History', 'Historical books and documentaries'),
('Biography', 'Life stories and autobiographies'),
('Self-Help', 'Personal development and self-improvement books'),
('Children', 'Books for children and young adults'),
('Reference', 'Dictionaries, encyclopedias, and reference materials'),
('Art', 'Books about art, design, and creativity');

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name, role) VALUES
('admin', 'admin@library.com', '$2y$10$GM5puVWioXzuAy.uNi5uhOvZcb2719mwijWAHTbmzUjkjDIfl.EM6', 'Admin', 'User', 'admin');

-- Insert sample regular user (password: user123)
INSERT INTO users (username, email, password_hash, first_name, last_name, role) VALUES
('johndoe', 'john@example.com', '$2y$10$he4cZQe/Pzib.czkkd1X1uBw9hw4nvAQR7b35vUpBzFU46Nzk9/5S', 'John', 'Doe', 'user');

-- Insert sample books
INSERT INTO books (title, author, isbn, category_id, description, publication_year, publisher, total_copies, available_copies) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', '978-0-7432-7356-5', 1, 'A classic American novel set in the Jazz Age', 1925, 'Scribner', 3, 3),
('To Kill a Mockingbird', 'Harper Lee', '978-0-06-112008-4', 1, 'A gripping tale of racial injustice and childhood innocence', 1960, 'J.B. Lippincott & Co.', 2, 2),
('1984', 'George Orwell', '978-0-452-28423-4', 1, 'A dystopian social science fiction novel', 1949, 'Secker & Warburg', 4, 4),
('A Brief History of Time', 'Stephen Hawking', '978-0-553-38016-3', 3, 'A landmark volume in science writing', 1988, 'Bantam Books', 2, 2),
('Clean Code', 'Robert C. Martin', '978-0-13-235088-4', 4, 'A handbook of agile software craftsmanship', 2008, 'Prentice Hall', 3, 3),
('The Art of War', 'Sun Tzu', '978-1-59030-963-7', 5, 'Ancient Chinese military treatise', -500, 'Various', 2, 2),
('Steve Jobs', 'Walter Isaacson', '978-1-4516-4853-9', 6, 'The exclusive biography of Steve Jobs', 2011, 'Simon & Schuster', 2, 2),
('The 7 Habits of Highly Effective People', 'Stephen R. Covey', '978-1-4516-3951-3', 7, 'Powerful lessons in personal change', 1989, 'Free Press', 3, 3),
('Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', '978-0-7475-3269-9', 8, 'The first book in the Harry Potter series', 1997, 'Bloomsbury', 5, 5),
('Oxford English Dictionary', 'Oxford University Press', '978-0-19-861186-8', 9, 'Comprehensive English language dictionary', 1989, 'Oxford University Press', 1, 1);

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_books_search ON books(title, author);
CREATE INDEX idx_books_availability ON books(available_copies);

-- Create a view for book catalog with category names
CREATE VIEW book_catalog AS
SELECT 
    b.id,
    b.title,
    b.author,
    b.isbn,
    c.name as category_name,
    b.description,
    b.publication_year,
    b.publisher,
    b.total_copies,
    b.available_copies,
    b.is_active,
    b.created_at,
    b.updated_at
FROM books b
LEFT JOIN categories c ON b.category_id = c.id
WHERE b.is_active = TRUE;

-- Grant privileges (adjust as needed for your setup)
-- GRANT ALL PRIVILEGES ON library_management.* TO 'library_user'@'localhost' IDENTIFIED BY 'library_password';
-- FLUSH PRIVILEGES;

