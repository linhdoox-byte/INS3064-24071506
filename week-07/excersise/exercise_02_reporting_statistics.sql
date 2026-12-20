-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 07 - Exercise 2: Reporting & Statistics
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================

USE shop_advanced_db;

-- ----------------------------------------------------------------------------
-- 1. Revenue by category (excluding cancelled orders)
-- ----------------------------------------------------------------------------
SELECT
    c.id                                                          AS category_id,
    c.name                                                        AS category_name,
    COUNT(DISTINCT CASE WHEN o.status = 'completed' THEN o.id END) AS completed_orders,
    COALESCE(SUM(CASE WHEN o.status = 'completed' THEN oi.quantity ELSE 0 END), 0) AS total_units_sold,
    COALESCE(SUM(CASE WHEN o.status = 'completed' THEN oi.quantity * oi.unit_price ELSE 0 END), 0.00) AS total_revenue
FROM categories c
LEFT JOIN products p     ON c.id = p.category_id
LEFT JOIN order_items oi ON p.id = oi.product_id
LEFT JOIN orders o       ON oi.order_id = o.id
GROUP BY c.id, c.name
ORDER BY total_revenue DESC;

-- ----------------------------------------------------------------------------
-- 2. Top 5 customers by total spending (completed orders only)
-- ----------------------------------------------------------------------------
SELECT
    c.id                                    AS customer_id,
    c.full_name                             AS customer_name,
    c.email,
    COUNT(DISTINCT o.id)                    AS total_orders,
    SUM(oi.quantity * oi.unit_price)        AS total_spending
FROM customers c
INNER JOIN orders o       ON c.id = o.customer_id
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status = 'completed'
GROUP BY c.id, c.full_name, c.email
ORDER BY total_spending DESC
LIMIT 5;

-- ----------------------------------------------------------------------------
-- 3. Products that have never been sold
-- ----------------------------------------------------------------------------
SELECT
    p.id    AS product_id,
    p.name  AS product_name,
    c.name  AS category_name,
    p.price,
    p.stock
FROM products p
INNER JOIN categories c ON p.category_id = c.id
LEFT JOIN order_items oi ON p.id = oi.product_id
WHERE oi.id IS NULL
ORDER BY p.id ASC;
