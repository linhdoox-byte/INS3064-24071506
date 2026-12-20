/*
 * ============================================================================
 * INS3064 - Multimedia Design and Web Development
 * Week 06 - Homework 06: Online Bookstore Database Schema & Seed Data
 *
 * Author:     Do Thuy Linh
 * Student ID: 24071506
 * Date:       2026-12-20
 *
 * Normalization Explanation (3NF):
 *   - 1NF: Every column stores atomic values with no repeating groups.
 *          Multi-valued attributes (authors per book, categories per book)
 *          are extracted into dedicated junction tables.
 *   - 2NF: Every non-key column depends on the entire primary key.
 *          Junction tables (book_authors, book_categories) use composite
 *          primary keys with no partial dependencies.
 *   - 3NF: No transitive dependencies exist. Publisher details live only in
 *          `publishers` (not repeated in `books`), and customer profile data
 *          lives only in `customers` (not repeated in `orders` or `reviews`).
 *          `order_items.unit_price` stores the historical purchase-time price
 *          snapshot so future catalog price changes do not alter past orders.
 * ============================================================================
 */

DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bookstore_db;

-- Drop tables in reverse dependency order
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS book_categories;
DROP TABLE IF EXISTS book_authors;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS publishers;
DROP TABLE IF EXISTS authors;

-- ============================================================================
-- 1. authors
-- ============================================================================
CREATE TABLE authors (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    biography   TEXT,
    nationality VARCHAR(60),
    birth_year  SMALLINT,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. publishers
-- ============================================================================
CREATE TABLE publishers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(120) NOT NULL UNIQUE,
    address    VARCHAR(255),
    website    VARCHAR(150),
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. categories (supports sub-genres via self-referencing parent_id)
-- ============================================================================
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(80) NOT NULL UNIQUE,
    description TEXT,
    parent_id   INT         NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. books
-- ============================================================================
CREATE TABLE books (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    publisher_id   INT           NOT NULL,
    title          VARCHAR(200)  NOT NULL,
    isbn           VARCHAR(20)   NOT NULL UNIQUE,
    price          DECIMAL(10,2) NOT NULL,
    stock_qty      INT           NOT NULL DEFAULT 0,
    published_date DATE,
    description    TEXT,
    created_at     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_book_price CHECK (price > 0),
    CONSTRAINT chk_book_stock CHECK (stock_qty >= 0),
    CONSTRAINT fk_books_publisher
        FOREIGN KEY (publisher_id) REFERENCES publishers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. book_authors (M:N junction between books and authors)
-- ============================================================================
CREATE TABLE book_authors (
    book_id      INT NOT NULL,
    author_id    INT NOT NULL,
    author_order TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_ba_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_ba_author
        FOREIGN KEY (author_id) REFERENCES authors(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. book_categories (M:N junction between books and categories)
-- ============================================================================
CREATE TABLE book_categories (
    book_id     INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_bc_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bc_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. customers
-- ============================================================================
CREATE TABLE customers (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20),
    address       VARCHAR(255),
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. orders
-- ============================================================================
CREATE TABLE orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    customer_id      INT           NOT NULL,
    order_date       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status           ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled')
                                   NOT NULL DEFAULT 'pending',
    total_amount     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    shipping_address VARCHAR(255)  NOT NULL,
    CONSTRAINT chk_order_total CHECK (total_amount >= 0),
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. order_items (M:N junction between orders and books)
-- ============================================================================
CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT           NOT NULL,
    book_id    INT           NOT NULL,
    quantity   INT           NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal   DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_item_qty      CHECK (quantity > 0),
    CONSTRAINT chk_item_price    CHECK (unit_price > 0),
    CONSTRAINT chk_item_subtotal CHECK (subtotal >= 0),
    CONSTRAINT uq_order_book     UNIQUE (order_id, book_id),
    CONSTRAINT fk_oi_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_oi_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. reviews
-- ============================================================================
CREATE TABLE reviews (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT      NOT NULL,
    customer_id INT      NOT NULL,
    rating      TINYINT  NOT NULL,
    comment     TEXT,
    review_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_review_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT uq_customer_book_review UNIQUE (customer_id, book_id),
    CONSTRAINT fk_reviews_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SAMPLE DATA INSERTION
-- ============================================================================

-- 1. Authors (6 rows)
INSERT INTO authors (full_name, biography, nationality, birth_year) VALUES
('Robert C. Martin',   'Software engineer and author known for Clean Code and Agile practices.', 'American', 1952),
('Robin Nixon',        'Web developer and technical writer specializing in PHP and MySQL.',      'British',  1961),
('Martin Kleppmann',   'Distributed systems researcher and author of data systems textbooks.',   'German',   1981),
('Steve Krug',         'Usability consultant famous for web UX and human-computer interaction.', 'American', 1950),
('James Clear',        'Author and speaker focused on habits, decision making, and improvement.','American', 1986),
('David Thomas',       'Co-author of The Pragmatic Programmer and software craftsmanship leader.','British', 1956),
('Andrew Hunt',        'Software architect, Agile Manifesto co-author, and technical writer.',   'American', 1964);

-- 2. Publishers (4 rows)
INSERT INTO publishers (name, address, website) VALUES
('O''Reilly Media',       '1005 Gravenstein Hwy N, Sebastopol, CA, USA', 'https://www.oreilly.com'),
('Pearson Education',     '221 River St, Hoboken, NJ, USA',              'https://www.pearson.com'),
('Penguin Random House',  '1745 Broadway, New York, NY, USA',            'https://www.penguinrandomhouse.com'),
('MIT Press',             '1 Rogers St, Cambridge, MA, USA',             'https://mitpress.mit.edu');

-- 3. Categories (6 rows, including sub-categories)
INSERT INTO categories (name, description, parent_id) VALUES
('Technology',            'Computing, software, and engineering books.',        NULL),
('Web Development',       'Frontend, backend, PHP, and web UX design.',         1),
('Databases & Data',      'Relational databases, SQL, and distributed data.',   1),
('Software Engineering',  'Clean code, architecture, and best practices.',      1),
('Self-Improvement',      'Productivity, habits, and personal development.',    NULL),
('UX & Design',           'User experience, usability, and interface design.',  2);

-- 4. Books (9 rows; Book #9 intentionally has 0 sales & 0 reviews for testing LEFT JOINs)
INSERT INTO books (publisher_id, title, isbn, price, stock_qty, published_date, description) VALUES
(2, 'Clean Code',                             '978-0132350884', 38.00, 40, '2008-08-01', 'A handbook of agile software craftsmanship.'),
(1, 'Learning PHP, MySQL & JavaScript',       '978-1492093824', 45.00, 35, '2021-07-20', 'Step-by-step guide to dynamic web development.'),
(1, 'Designing Data-Intensive Applications',  '978-1449373320', 52.00, 25, '2017-03-16', 'Big ideas behind reliable, scalable systems.'),
(2, 'Don''t Make Me Think',                   '978-0321965516', 32.00, 30, '2014-01-03', 'A common sense approach to web usability.'),
(3, 'Atomic Habits',                          '978-0735211292', 22.00, 80, '2018-10-16', 'Tiny changes, remarkable results.'),
(2, 'The Pragmatic Programmer',               '978-0135957059', 48.00, 28, '2019-09-13', 'Your journey to mastery in software development.'),
(3, 'Deep Work',                              '978-1455586691', 24.00, 50, '2016-01-05', 'Rules for focused success in a distracted world.'),
(1, 'SQL Cookbook',                           '978-1492077442', 42.00, 32, '2020-11-10', 'Query solutions and techniques for database developers.'),
(4, 'Introduction to Algorithms',             '978-0262046305', 65.00, 15, '2022-04-05', 'Comprehensive reference on modern algorithms.');

-- 5. Book-Authors (M:N; Books #6 and #8 have multiple authors)
INSERT INTO book_authors (book_id, author_id, author_order) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 1),
(5, 5, 1),
(6, 6, 1),
(6, 7, 2),
(7, 5, 1),
(8, 3, 1),
(8, 2, 2),
(9, 1, 1);

-- 6. Book-Categories (M:N; several books belong to multiple categories)
INSERT INTO book_categories (book_id, category_id) VALUES
(1, 1), (1, 4),
(2, 2), (2, 3),
(3, 1), (3, 3),
(4, 2), (4, 6),
(5, 5),
(6, 4),
(7, 5),
(8, 3),
(9, 1), (9, 4);

-- 7. Customers (6 rows; Customer #6 intentionally has 0 orders for LEFT JOIN testing)
INSERT INTO customers (full_name, email, password_hash, phone, address) VALUES
('Do Thuy Linh',     'linh.dt@example.com',  '$2y$10$examplehash000000000000000000000000000000000000001', '0912000111', '144 Xuan Thuy, Cau Giay, Hanoi'),
('Nguyen Minh Anh',  'anh.nm@example.com',   '$2y$10$examplehash000000000000000000000000000000000000002', '0912000222', '25 Ba Trieu, Hoan Kiem, Hanoi'),
('Tran Duc Huy',     'huy.td@example.com',   '$2y$10$examplehash000000000000000000000000000000000000003', '0912000333', '88 Nguyen Hue, District 1, HCMC'),
('Pham Gia Bao',     'bao.pg@example.com',   '$2y$10$examplehash000000000000000000000000000000000000004', '0912000444', '12 Le Loi, Hai Chau, Da Nang'),
('Hoang Khanh Linh', 'linh.hk@example.com',  '$2y$10$examplehash000000000000000000000000000000000000005', '0912000555', '50 Kim Ma, Ba Dinh, Hanoi'),
('Vu Quang Minh',    'minh.vq@example.com',  '$2y$10$examplehash000000000000000000000000000000000000006', '0912000666', '10 Tran Phu, Ha Dong, Hanoi');

-- 8. Orders (7 rows in 2026 across multiple months)
INSERT INTO orders (customer_id, order_date, status, total_amount, shipping_address) VALUES
(1, '2026-01-15 10:20:00', 'delivered',  128.00, '144 Xuan Thuy, Cau Giay, Hanoi'),
(2, '2026-02-20 14:45:00', 'delivered',   96.00, '25 Ba Trieu, Hoan Kiem, Hanoi'),
(1, '2026-04-10 09:15:00', 'delivered',   80.00, '144 Xuan Thuy, Cau Giay, Hanoi'),
(3, '2026-06-05 16:30:00', 'delivered',  129.00, '88 Nguyen Hue, District 1, HCMC'),
(4, '2026-08-18 11:05:00', 'shipped',     90.00, '12 Le Loi, Hai Chau, Da Nang'),
(5, '2026-10-12 19:00:00', 'delivered',  124.00, '50 Kim Ma, Ba Dinh, Hanoi'),
(2, '2026-11-25 13:10:00', 'processing', 100.00, '25 Ba Trieu, Hoan Kiem, Hanoi');

-- 9. Order Items (14 rows)
INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
(1, 1, 1, 38.00, 38.00),
(1, 2, 2, 45.00, 90.00),
(2, 3, 1, 52.00, 52.00),
(2, 5, 2, 22.00, 44.00),
(3, 4, 1, 32.00, 32.00),
(3, 6, 1, 48.00, 48.00),
(4, 2, 1, 45.00, 45.00),
(4, 8, 2, 42.00, 84.00),
(5, 5, 3, 22.00, 66.00),
(5, 7, 1, 24.00, 24.00),
(6, 1, 2, 38.00, 76.00),
(6, 6, 1, 48.00, 48.00),
(7, 3, 1, 52.00, 52.00),
(7, 7, 2, 24.00, 48.00);

-- 10. Reviews (11 rows; Customers #1 and #2 each have 3+ reviews with rating >= 3)
INSERT INTO reviews (book_id, customer_id, rating, comment, review_date) VALUES
(1, 1, 5, 'Essential reading for writing clean, maintainable code.',         '2026-01-25 12:00:00'),
(2, 1, 5, 'Very clear PHP and MySQL examples for beginners.',                '2026-02-02 15:30:00'),
(4, 1, 4, 'Short, practical, and immediately improves web UX thinking.',     '2026-04-20 18:10:00'),
(3, 2, 5, 'Deep and thorough explanation of modern data systems.',           '2026-03-01 09:40:00'),
(5, 2, 4, 'Easy to follow framework for building good daily habits.',        '2026-03-05 20:15:00'),
(7, 2, 4, 'Great strategies for staying focused on deep engineering tasks.', '2026-12-01 11:20:00'),
(2, 3, 4, 'Helpful reference alongside university web courses.',             '2026-06-15 14:00:00'),
(8, 3, 5, 'Packed with practical SQL recipes that save hours.',              '2026-06-18 16:45:00'),
(5, 4, 5, 'One of the most actionable productivity books I have read.',      '2026-08-25 10:05:00'),
(1, 5, 4, 'Timeless software principles, though examples are in Java.',      '2026-10-20 17:30:00'),
(6, 5, 2, 'Good advice overall, but some chapters felt repetitive.',         '2026-10-22 19:50:00');
