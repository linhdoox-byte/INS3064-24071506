-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 04 - Exercise 2: Create Product Database
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db;

-- Drop existing tables in dependency order if re-running script
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

-- ----------------------------------------------------------------------------
-- Table: categories
-- Columns: id, name, description
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT         DEFAULT NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: products
-- Columns: id, name, price, stock, category_id, created_at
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
-- Sample Data
-- ----------------------------------------------------------------------------
INSERT INTO categories (name, description) VALUES
    ('Laptops',     'Portable computers for work, study, and gaming'),
    ('Accessories', 'Keyboards, mice, headphones, and USB hubs'),
    ('Monitors',    'High-resolution displays for productivity and design');

INSERT INTO products (name, price, stock, category_id) VALUES
    ('ThinkPad X1 Carbon Gen 12',  32990000.00, 15, 1),
    ('MacBook Air M3 13-inch',     27990000.00, 20, 1),
    ('Logitech MX Master 3S',       2390000.00, 45, 2),
    ('Keychron K2 Pro Mechanical',  2650000.00, 30, 2),
    ('Dell UltraSharp U2723QE 4K', 13490000.00, 12, 3);
