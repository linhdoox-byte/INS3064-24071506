-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 05 - Exercise 3: Reporting (Challenge)
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================
-- Run exercise_01_basic_crud.sql first to create and populate `products`.
-- ============================================================================

USE week05_sql_db;

-- ----------------------------------------------------------------------------
-- 1. Total number of products
-- ----------------------------------------------------------------------------
SELECT COUNT(*) AS total_products
FROM products;

-- ----------------------------------------------------------------------------
-- 2. Total inventory value (SUM of price * stock)
-- ----------------------------------------------------------------------------
SELECT
    COUNT(*)                          AS total_products,
    SUM(stock)                        AS total_units_in_stock,
    ROUND(SUM(price * stock), 2)      AS total_inventory_value
FROM products;

-- Optional breakdown per product
SELECT
    id,
    name,
    category,
    price,
    stock,
    ROUND(price * stock, 2) AS inventory_value
FROM products
ORDER BY inventory_value DESC;

-- ----------------------------------------------------------------------------
-- 3. Products that are almost out of stock (stock < 10)
-- ----------------------------------------------------------------------------
SELECT id, name, category, price, stock
FROM products
WHERE stock < 10
ORDER BY stock ASC, name ASC;

-- ----------------------------------------------------------------------------
-- 4. Rank products by price (highest to lowest)
-- ----------------------------------------------------------------------------
SELECT
    RANK() OVER (ORDER BY price DESC)       AS price_rank,
    DENSE_RANK() OVER (ORDER BY price DESC) AS dense_price_rank,
    id,
    name,
    category,
    price,
    stock
FROM products
ORDER BY price DESC, name ASC;
