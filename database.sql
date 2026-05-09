DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db;
USE library_db;

-- Users table
CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(100)        NULL,
    email       VARCHAR(150)        NULL,
    password    VARCHAR(255)    NOT NULL,
    role        ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    is_active   TINYINT(1)      NOT NULL DEFAULT 1,
    created_at  DATETIME            NULL,
    updated_at  DATETIME            NULL
);

-- Books table (matches controller)
CREATE TABLE books (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255)    NOT NULL,
    author      VARCHAR(255)    NOT NULL,
    isbn        VARCHAR(50)         NULL,
    genre       VARCHAR(100)        NULL,
    status      VARCHAR(50)  NOT NULL DEFAULT 'Available',
    created_at  DATETIME            NULL,
    updated_at  DATETIME            NULL
);

-- Members table
CREATE TABLE members (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)    NOT NULL,
    email       VARCHAR(150)    NOT NULL UNIQUE,
    phone       VARCHAR(20)         NULL,
    address     TEXT                NULL,
    created_at  DATETIME            NULL,
    updated_at  DATETIME            NULL
);

-- Loans table
CREATE TABLE loans (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id         INT UNSIGNED    NOT NULL,
    member_id       INT UNSIGNED    NOT NULL,
    borrowed_at     DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_date        DATETIME        NULL,
    returned_at     DATETIME        NULL,
    status          ENUM('borrowed', 'returned') NOT NULL DEFAULT 'borrowed',
    created_at      DATETIME        NULL,
    updated_at      DATETIME        NULL,
    FOREIGN KEY (book_id)   REFERENCES books(id)   ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Sample Data
-- --------------------------------------------------------

-- Admin: admin / admin123
-- User:  user@example.com / user123
INSERT INTO users (username, email, password, role) VALUES
('admin', NULL,               '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(NULL,    'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO books (title, author, isbn, genre, status, created_at) VALUES
('The Great Gatsby',      'F. Scott Fitzgerald', '9780743273565', 'Fiction',   'Available', NOW()),
('To Kill a Mockingbird', 'Harper Lee',          '9780061935466', 'Fiction',   'Available', NOW()),
('1984',                  'George Orwell',        '9780451524935', 'Dystopian', 'Available', NOW());

INSERT INTO members (name, email, phone, created_at) VALUES
('Juan Dela Cruz', 'juan@example.com',  '09171234567', NOW()),
('Maria Santos',   'maria@example.com', '09281234567', NOW());