-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 07 - Exercise 1: JOIN Queries
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================

USE shop_advanced_db;

-- ----------------------------------------------------------------------------
-- 1. Get the list of orders with customer information
-- ----------------------------------------------------------------------------
SELECT
    o.id           AS order_id,
    o.order_date,
    o.status,
    o.total_amount,
    c.id           AS customer_id,
    c.full_name    AS customer_name,
    c.email        AS customer_email,
    c.phone        AS customer_phone,
    c.city         AS customer_city
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.order_date DESC;

-- ----------------------------------------------------------------------------
-- 2. Get products with category name
-- ----------------------------------------------------------------------------
SELECT
    p.id    AS product_id,
    p.name  AS product_name,
    p.price,
    p.stock,
    c.name  AS category_name
FROM products p
INNER JOIN categories c ON p.category_id = c.id
ORDER BY c.name ASC, p.name ASC;

-- ----------------------------------------------------------------------------
-- 3. Get categories that have no products
-- ----------------------------------------------------------------------------
SELECT
    c.id          AS category_id,
    c.name        AS category_name,
    c.description
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
WHERE p.id IS NULL
ORDER BY c.name ASC;
