-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 04 - Exercise 3: Library Management Database Design (Challenge)
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================
--
-- DATABASE DESIGN & RELATIONSHIPS:
--
-- 1. book_categories (1) ----< (N) books
--    - Each book belongs to one category; a category can have many books.
--    - Foreign key: books.category_id -> book_categories.id
--
-- 2. readers (1) ----< (N) borrowing_records
--    - Each reader can make many borrowing records over time.
--    - Foreign key: borrowing_records.reader_id -> readers.id
--
-- 3. books (1) ----< (N) borrowing_records
--    - Each book title can appear in many borrowing records.
--    - Foreign key: borrowing_records.book_id -> books.id
--
-- => Together, `borrowing_records` resolves the Many-to-Many (M:N)
--    relationship between `readers` and `books`, storing borrow_date,
--    due_date, return_date, and status.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS library_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_management;

-- Drop existing tables in dependency order if re-running script
DROP TABLE IF EXISTS borrowing_records;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS readers;
DROP TABLE IF EXISTS book_categories;

-- ----------------------------------------------------------------------------
-- Table: book_categories
-- ----------------------------------------------------------------------------
CREATE TABLE book_categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT         DEFAULT NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: books
-- ----------------------------------------------------------------------------
CREATE TABLE books (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    isbn             VARCHAR(20)  NOT NULL UNIQUE,
    title            VARCHAR(200) NOT NULL,
    author           VARCHAR(150) NOT NULL,
    publisher        VARCHAR(150) DEFAULT NULL,
    publish_year     YEAR         DEFAULT NULL,
    category_id      INT          NOT NULL,
    total_copies     INT          NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT          NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id) REFERENCES book_categories(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: readers
-- ----------------------------------------------------------------------------
CREATE TABLE readers (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    reader_code     VARCHAR(20)  NOT NULL UNIQUE,
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    phone           VARCHAR(20)  DEFAULT NULL,
    address         VARCHAR(255) DEFAULT NULL,
    membership_date DATE         NOT NULL DEFAULT (CURRENT_DATE),
    status          ENUM('active', 'suspended', 'expired') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: borrowing_records
-- ----------------------------------------------------------------------------
CREATE TABLE borrowing_records (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    reader_id   INT  NOT NULL,
    book_id     INT  NOT NULL,
    borrow_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date    DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status      ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    notes       VARCHAR(255) DEFAULT NULL,
    INDEX idx_borrowing_reader (reader_id),
    INDEX idx_borrowing_book (book_id),
    INDEX idx_borrowing_status (status),
    CONSTRAINT fk_borrowing_reader
        FOREIGN KEY (reader_id) REFERENCES readers(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_borrowing_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Sample Data
-- ----------------------------------------------------------------------------
INSERT INTO book_categories (name, description) VALUES
    ('Computer Science', 'Programming, web development, and database systems'),
    ('Design & UI/UX',   'Graphic design, typography, and user experience'),
    ('Literature',       'Classic and contemporary fiction');

INSERT INTO books (isbn, title, author, publisher, publish_year, category_id, total_copies, available_copies) VALUES
    ('978-0134685991', 'Effective Java',              'Joshua Bloch',     'Addison-Wesley', 2018, 1, 5, 4),
    ('978-1492078005', 'Learning PHP, MySQL & JS',    'Robin Nixon',      'O''Reilly',      2021, 1, 6, 5),
    ('978-0321965516', 'Don''t Make Me Think',        'Steve Krug',       'New Riders',     2014, 2, 4, 4),
    ('978-0140449136', 'The Odyssey',                 'Homer',            'Penguin',        2003, 3, 3, 2);

INSERT INTO readers (reader_code, full_name, email, phone, address, membership_date, status) VALUES
    ('RD-001', 'Do Thuy Linh',    '24071506@vnu.edu.vn', '0912345678', 'Cau Giay, Hanoi',  '2024-09-01', 'active'),
    ('RD-002', 'Nguyen Minh Anh', '24071507@vnu.edu.vn', '0923456789', 'Ba Dinh, Hanoi',   '2024-09-05', 'active'),
    ('RD-003', 'Tran Hoang Nam',  '24071508@vnu.edu.vn', '0934567890', 'Dong Da, Hanoi',   '2024-09-10', 'active');

INSERT INTO borrowing_records (reader_id, book_id, borrow_date, due_date, return_date, status, notes) VALUES
    (1, 2, '2026-12-10', '2026-12-24', NULL,         'borrowed', 'First borrowing for INS3064 course'),
    (2, 1, '2026-12-01', '2026-12-15', '2026-12-12', 'returned', 'Returned on time'),
    (3, 4, '2026-11-25', '2026-12-09', NULL,         'overdue',  'Reminder sent via email');
