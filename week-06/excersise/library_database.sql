-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 06 - Exercise 2: Library Database Design
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================
--
-- ENTITIES & RELATIONSHIPS (3NF):
--
-- 1. books (N) >----< (N) authors  [resolved via junction table: book_authors]
--    - A book can be co-authored by multiple authors, and an author can write
--      multiple books.
-- 2. members (1) ----< (N) borrowings
--    - One library member can have many borrowing records over time.
-- 3. books (1) ----< (N) borrowings
--    - One book can be borrowed many times across different borrowing records.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_db;

-- Drop tables in reverse dependency order
DROP TABLE IF EXISTS borrowings;
DROP TABLE IF EXISTS book_authors;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS authors;

-- ----------------------------------------------------------------------------
-- Table: authors
-- ----------------------------------------------------------------------------
CREATE TABLE authors (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(150) NOT NULL,
    nationality VARCHAR(80)  DEFAULT NULL,
    birth_year  SMALLINT     DEFAULT NULL,
    bio         TEXT         DEFAULT NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: books
-- ----------------------------------------------------------------------------
CREATE TABLE books (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    isbn             VARCHAR(20)  NOT NULL UNIQUE,
    title            VARCHAR(200) NOT NULL,
    publisher        VARCHAR(150) DEFAULT NULL,
    publish_year     YEAR         DEFAULT NULL,
    total_copies     INT          NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT          NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Junction Table: book_authors (N:N between books and authors)
-- ----------------------------------------------------------------------------
CREATE TABLE book_authors (
    book_id   INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    INDEX idx_book_authors_author (author_id),
    CONSTRAINT fk_book_authors_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_book_authors_author
        FOREIGN KEY (author_id) REFERENCES authors(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: members
-- ----------------------------------------------------------------------------
CREATE TABLE members (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(20)  NOT NULL UNIQUE,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    phone       VARCHAR(20)  DEFAULT NULL,
    address     VARCHAR(255) DEFAULT NULL,
    joined_date DATE         NOT NULL DEFAULT (CURRENT_DATE),
    status      ENUM('active', 'suspended', 'expired') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: borrowings (Borrowing Records)
-- ----------------------------------------------------------------------------
CREATE TABLE borrowings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    member_id   INT           NOT NULL,
    book_id     INT           NOT NULL,
    borrow_date DATE          NOT NULL DEFAULT (CURRENT_DATE),
    due_date    DATE          NOT NULL,
    return_date DATE          DEFAULT NULL,
    status      ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    fine_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (fine_amount >= 0),
    INDEX idx_borrowings_member (member_id),
    INDEX idx_borrowings_book (book_id),
    INDEX idx_borrowings_status (status),
    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id) REFERENCES members(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Sample Data
-- ----------------------------------------------------------------------------
INSERT INTO authors (full_name, nationality, birth_year, bio) VALUES
    ('Robin Nixon',    'British',  1961, 'Author of web development books on PHP, MySQL, and JavaScript.'),
    ('Erich Gamma',    'Swiss',    1961, 'Computer scientist and co-author of Design Patterns.'),
    ('Richard Helm',   'Australian', NULL, 'Software engineer and co-author of Design Patterns.'),
    ('Ralph Johnson',  'American', 1955, 'Computer science professor and co-author of Design Patterns.'),
    ('John Vlissides', 'American', 1961, 'Software scientist and co-author of Design Patterns.');

INSERT INTO books (isbn, title, publisher, publish_year, total_copies, available_copies) VALUES
    ('978-1492078005', 'Learning PHP, MySQL & JavaScript',               'O''Reilly Media', 2021, 5, 4),
    ('978-0201633610', 'Design Patterns: Elements of Reusable OO Software', 'Addison-Wesley', 1994, 4, 3);

-- Demonstrate N:N: Book 1 has 1 author; Book 2 is co-authored by 4 authors
INSERT INTO book_authors (book_id, author_id) VALUES
    (1, 1),
    (2, 2),
    (2, 3),
    (2, 4),
    (2, 5);

INSERT INTO members (member_code, full_name, email, phone, address, joined_date, status) VALUES
    ('MEM-001', 'Do Thuy Linh',    '24071506@vnu.edu.vn', '0912345678', 'Cau Giay, Hanoi', '2024-09-01', 'active'),
    ('MEM-002', 'Nguyen Minh Anh', '24071507@vnu.edu.vn', '0923456789', 'Ba Dinh, Hanoi',  '2024-09-05', 'active'),
    ('MEM-003', 'Tran Hoang Nam',  '24071508@vnu.edu.vn', '0934567890', 'Dong Da, Hanoi',  '2024-09-10', 'active');

INSERT INTO borrowings (member_id, book_id, borrow_date, due_date, return_date, status, fine_amount) VALUES
    (1, 1, '2026-12-10', '2026-12-24', NULL,         'borrowed', 0.00),
    (2, 2, '2026-12-01', '2026-12-15', '2026-12-13', 'returned', 0.00),
    (3, 2, '2026-11-20', '2026-12-04', NULL,         'overdue',  15000.00);

-- ----------------------------------------------------------------------------
-- Example Verification Query: Books with all co-authors
-- ----------------------------------------------------------------------------
SELECT
    b.isbn,
    b.title,
    GROUP_CONCAT(a.full_name ORDER BY a.full_name SEPARATOR ', ') AS authors,
    b.available_copies,
    b.total_copies
FROM books b
JOIN book_authors ba ON b.id = ba.book_id
JOIN authors a       ON ba.author_id = a.id
GROUP BY b.id, b.isbn, b.title, b.available_copies, b.total_copies;
