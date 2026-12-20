-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 07 - Sample Database Setup for Advanced SQL Exercises
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================
-- Run this script first before running exercise_01_join_queries.sql
-- and exercise_02_reporting_statistics.sql.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS shop_advanced_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_advanced_db;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS customers;

-- ----------------------------------------------------------------------------
-- Table: customers
-- ----------------------------------------------------------------------------
CREATE TABLE customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    phone      VARCHAR(20)  DEFAULT NULL,
    city       VARCHAR(80)  DEFAULT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: categories
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT         DEFAULT NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: products
-- ----------------------------------------------------------------------------
CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)  NOT NULL,
    price       DECIMAL(12,2) NOT NULL CHECK (price >= 0),
    stock       INT           NOT NULL DEFAULT 0 CHECK (stock >= 0),
    category_id INT           NOT NULL,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: orders
-- ----------------------------------------------------------------------------
CREATE TABLE orders (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT           NOT NULL,
    order_date   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status       ENUM('pending', 'completed', 'cancelled') NOT NULL DEFAULT 'completed',
    total_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: order_items
-- ----------------------------------------------------------------------------
CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT           NOT NULL,
    product_id INT           NOT NULL,
    quantity   INT           NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(12,2) NOT NULL CHECK (unit_price >= 0),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Sample Data
-- ----------------------------------------------------------------------------
INSERT INTO customers (full_name, email, phone, city) VALUES
    ('Do Thuy Linh',    '24071506@vnu.edu.vn', '0912345678', 'Hanoi'),
    ('Nguyen Minh Anh', '24071507@vnu.edu.vn', '0923456789', 'Hanoi'),
    ('Tran Hoang Nam',  '24071508@vnu.edu.vn', '0934567890', 'Da Nang'),
    ('Le Thu Ha',       '24071509@vnu.edu.vn', '0945678901', 'Ho Chi Minh City'),
    ('Pham Duc Huy',    '24071510@vnu.edu.vn', '0956789012', 'Hai Phong'),
    ('Vu Khanh Chi',    '24071511@vnu.edu.vn', '0967890123', 'Can Tho');

INSERT INTO categories (name, description) VALUES
    ('Laptops',      'Portable computers for work and study'),
    ('Accessories',  'Keyboards, mice, and headsets'),
    ('Monitors',     '4K and high-refresh-rate displays'),
    ('Smartwatches', 'Wearable smart devices (currently no products)');

INSERT INTO products (name, price, stock, category_id) VALUES
    ('ThinkPad X1 Carbon',        32000000.00, 10, 1),
    ('MacBook Air M3',            28000000.00, 15, 1),
    ('Logitech MX Master 3S',      2400000.00, 40, 2),
    ('Keychron K2 Pro',            2600000.00, 25, 2),
    ('Dell UltraSharp 27 4K',     13500000.00, 12, 3),
    ('USB-C Hub 8-in-1',           1200000.00, 30, 2), -- Never sold
    ('LG UltraGear 32 OLED',      21000000.00,  5, 3); -- Never sold

INSERT INTO orders (customer_id, order_date, status, total_amount) VALUES
    (1, '2026-12-01 10:15:00', 'completed', 34400000.00),
    (2, '2026-12-03 14:20:00', 'completed', 28000000.00),
    (3, '2026-12-05 09:45:00', 'completed', 16100000.00),
    (4, '2026-12-07 16:30:00', 'completed', 56000000.00),
    (5, '2026-12-10 11:00:00', 'completed',  5000000.00),
    (1, '2026-12-12 18:10:00', 'completed', 13500000.00),
    (6, '2026-12-15 13:05:00', 'completed',  2400000.00),
    (3, '2026-12-16 15:00:00', 'cancelled', 28000000.00);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1, 1, 1, 32000000.00),
    (1, 3, 1,  2400000.00),
    (2, 2, 1, 28000000.00),
    (3, 5, 1, 13500000.00),
    (3, 4, 1,  2600000.00),
    (4, 2, 2, 28000000.00),
    (5, 3, 1,  2400000.00),
    (5, 4, 1,  2600000.00),
    (6, 5, 1, 13500000.00),
    (7, 3, 1,  2400000.00),
    (8, 2, 1, 28000000.00);
