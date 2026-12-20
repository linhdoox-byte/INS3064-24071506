-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 05 - Exercise 1: Basic CRUD Operations
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS week05_sql_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE week05_sql_db;

DROP TABLE IF EXISTS products;

-- ----------------------------------------------------------------------------
-- 1. Create table products (id, name, price, stock, category)
-- ----------------------------------------------------------------------------
CREATE TABLE products (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(150)  NOT NULL,
    price    DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    stock    INT           NOT NULL DEFAULT 0 CHECK (stock >= 0),
    category VARCHAR(80)   NOT NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 2. Insert 10 products
-- ----------------------------------------------------------------------------
INSERT INTO products (name, price, stock, category) VALUES
    ('Mechanical Keyboard K2',   115.00, 18, 'Accessories'),
    ('Wireless Mouse MX 3S',      99.50, 25, 'Accessories'),
    ('USB-C Hub 7-in-1',          45.00,  0, 'Accessories'),
    ('27-inch 4K Monitor',       420.00,  7, 'Monitors'),
    ('24-inch IPS Monitor',      185.00, 14, 'Monitors'),
    ('Laptop Stand Aluminum',     35.00, 30, 'Accessories'),
    ('Ultrabook Pro 14',        1250.00,  5, 'Laptops'),
    ('Gaming Laptop RTX',       1499.00,  3, 'Laptops'),
    ('Noise-Canceling Headset',  210.00,  8, 'Audio'),
    ('Desk Microphone USB',       79.00,  0, 'Audio');

-- ----------------------------------------------------------------------------
-- 3. Select products with price > 100
-- ----------------------------------------------------------------------------
SELECT id, name, price, stock, category
FROM products
WHERE price > 100
ORDER BY price DESC;

-- ----------------------------------------------------------------------------
-- 4. Update product price
-- ----------------------------------------------------------------------------
UPDATE products
SET price = 109.00
WHERE name = 'Wireless Mouse MX 3S';

-- Verify updated product
SELECT id, name, price, stock, category
FROM products
WHERE name = 'Wireless Mouse MX 3S';

-- ----------------------------------------------------------------------------
-- 5. Delete out-of-stock products (stock = 0)
-- ----------------------------------------------------------------------------
DELETE FROM products
WHERE stock = 0;

-- Verify remaining products
SELECT * FROM products ORDER BY id ASC;
