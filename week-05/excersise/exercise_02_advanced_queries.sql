-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 05 - Exercise 2: Advanced Queries (WHERE, ORDER BY, LIMIT)
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================
-- Run exercise_01_basic_crud.sql first to create and populate `products`.
-- ============================================================================

USE week05_sql_db;

-- ----------------------------------------------------------------------------
-- 1. Get the 5 most expensive products
-- ----------------------------------------------------------------------------
SELECT id, name, price, stock, category
FROM products
ORDER BY price DESC
LIMIT 5;

-- ----------------------------------------------------------------------------
-- 2. Search products by name (case-insensitive pattern match)
-- ----------------------------------------------------------------------------
SELECT id, name, price, stock, category
FROM products
WHERE name LIKE '%Monitor%'
ORDER BY name ASC;

-- ----------------------------------------------------------------------------
-- 3. Count products by category
-- ----------------------------------------------------------------------------
SELECT
    category,
    COUNT(*) AS product_count
FROM products
GROUP BY category
ORDER BY product_count DESC, category ASC;

-- ----------------------------------------------------------------------------
-- 4. Implement pagination with 10 products per page
--    Formula: LIMIT <page_size> OFFSET <(page_number - 1) * page_size>
-- ----------------------------------------------------------------------------

-- Page 1 (rows 1 to 10)
SELECT id, name, price, stock, category
FROM products
ORDER BY id ASC
LIMIT 10 OFFSET 0;

-- Page 2 (rows 11 to 20)
SELECT id, name, price, stock, category
FROM products
ORDER BY id ASC
LIMIT 10 OFFSET 10;
