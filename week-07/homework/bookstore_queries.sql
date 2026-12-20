/*
 * ============================================================================
 * INS3064 - Multimedia Design and Web Development
 * Week 07 - Homework 07: Online Bookstore Advanced SQL Queries
 *
 * Author:     Do Thuy Linh
 * Student ID: 24071506
 * Date:       2026-12-20
 *
 * Description:
 *   10 advanced MySQL 8.0+ queries against the `bookstore_db` schema from
 *   Homework 06, covering multi-table JOINs, GROUP BY aggregates, subqueries,
 *   HAVING, VIEW creation, and a combined 12-month revenue report.
 * ============================================================================
 */

USE bookstore_db;

-- ============================================================================
-- Query 1: Books with Authors (INNER JOIN across 3 tables)
-- Lists all books along with their ISBN and author full name.
-- Books with multiple authors appear once per author.
-- ============================================================================
SELECT
    b.title AS book_title,
    b.isbn,
    a.full_name AS author_name
FROM books b
INNER JOIN book_authors ba ON b.id = ba.book_id
INNER JOIN authors a       ON ba.author_id = a.id
ORDER BY b.title ASC, ba.author_order ASC;

/*
 * +---------------------------------------+----------------+------------------+
 * | book_title                            | isbn           | author_name      |
 * +---------------------------------------+----------------+------------------+
 * | Atomic Habits                         | 978-0735211292 | James Clear      |
 * | Clean Code                            | 978-0132350884 | Robert C. Martin |
 * | Deep Work                             | 978-1455586691 | James Clear      |
 * | Designing Data-Intensive Applications | 978-1449373320 | Martin Kleppmann |
 * | Don't Make Me Think                   | 978-0321965516 | Steve Krug       |
 * | Introduction to Algorithms            | 978-0262046305 | Robert C. Martin |
 * | Learning PHP, MySQL & JavaScript      | 978-1492093824 | Robin Nixon      |
 * | SQL Cookbook                          | 978-1492077442 | Martin Kleppmann |
 * | SQL Cookbook                          | 978-1492077442 | Robin Nixon      |
 * | The Pragmatic Programmer              | 978-0135957059 | David Thomas     |
 * | The Pragmatic Programmer              | 978-0135957059 | Andrew Hunt      |
 * +---------------------------------------+----------------+------------------+
 * (11 rows)
 */

-- ============================================================================
-- Query 2: Order Details (4-table INNER JOIN)
-- Lists every order line item with customer name, order date, book title,
-- quantity, and calculated line total (quantity * unit_price), newest first.
-- ============================================================================
SELECT
    o.id AS order_id,
    c.full_name AS customer_name,
    o.order_date,
    b.title AS book_title,
    oi.quantity,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c    ON o.customer_id = c.id
INNER JOIN order_items oi ON o.id = oi.order_id
INNER JOIN books b        ON oi.book_id = b.id
ORDER BY o.order_date DESC, o.id DESC, b.title ASC;

/*
 * +----------+------------------+---------------------+---------------------------------------+----------+------------+
 * | order_id | customer_name    | order_date          | book_title                            | quantity | line_total |
 * +----------+------------------+---------------------+---------------------------------------+----------+------------+
 * |        7 | Nguyen Minh Anh  | 2026-11-25 13:10:00 | Deep Work                             |        2 |      48.00 |
 * |        7 | Nguyen Minh Anh  | 2026-11-25 13:10:00 | Designing Data-Intensive Applications |        1 |      52.00 |
 * |        6 | Hoang Khanh Linh | 2026-10-12 19:00:00 | Clean Code                            |        2 |      76.00 |
 * |        6 | Hoang Khanh Linh | 2026-10-12 19:00:00 | The Pragmatic Programmer              |        1 |      48.00 |
 * |        5 | Pham Gia Bao     | 2026-08-18 11:05:00 | Atomic Habits                         |        3 |      66.00 |
 * |        5 | Pham Gia Bao     | 2026-08-18 11:05:00 | Deep Work                             |        1 |      24.00 |
 * |        4 | Tran Duc Huy     | 2026-06-05 16:30:00 | Learning PHP, MySQL & JavaScript      |        1 |      45.00 |
 * |        4 | Tran Duc Huy     | 2026-06-05 16:30:00 | SQL Cookbook                          |        2 |      84.00 |
 * |        3 | Do Thuy Linh     | 2026-04-10 09:15:00 | Don't Make Me Think                   |        1 |      32.00 |
 * |        3 | Do Thuy Linh     | 2026-04-10 09:15:00 | The Pragmatic Programmer              |        1 |      48.00 |
 * |        2 | Nguyen Minh Anh  | 2026-02-20 14:45:00 | Atomic Habits                         |        2 |      44.00 |
 * |        2 | Nguyen Minh Anh  | 2026-02-20 14:45:00 | Designing Data-Intensive Applications |        1 |      52.00 |
 * |        1 | Do Thuy Linh     | 2026-01-15 10:20:00 | Clean Code                            |        1 |      38.00 |
 * |        1 | Do Thuy Linh     | 2026-01-15 10:20:00 | Learning PHP, MySQL & JavaScript      |        2 |      90.00 |
 * +----------+------------------+---------------------+---------------------------------------+----------+------------+
 * (14 rows)
 */

-- ============================================================================
-- Query 3: Books with Publisher and Categories (4-table JOIN + GROUP_CONCAT)
-- Lists each book's title, publisher name, and all category names it belongs to.
-- ============================================================================
SELECT
    b.title AS book_title,
    p.name AS publisher_name,
    GROUP_CONCAT(cat.name ORDER BY cat.name SEPARATOR ', ') AS categories
FROM books b
INNER JOIN publishers p       ON b.publisher_id = p.id
INNER JOIN book_categories bc ON b.id = bc.book_id
INNER JOIN categories cat     ON bc.category_id = cat.id
GROUP BY b.id, b.title, p.name
ORDER BY b.title ASC;

/*
 * +---------------------------------------+----------------------+----------------------------------+
 * | book_title                            | publisher_name       | categories                       |
 * +---------------------------------------+----------------------+----------------------------------+
 * | Atomic Habits                         | Penguin Random House | Self-Improvement                 |
 * | Clean Code                            | Pearson Education    | Software Engineering, Technology |
 * | Deep Work                             | Penguin Random House | Self-Improvement                 |
 * | Designing Data-Intensive Applications | O'Reilly Media       | Databases & Data, Technology     |
 * | Don't Make Me Think                   | Pearson Education    | UX & Design, Web Development     |
 * | Introduction to Algorithms            | MIT Press            | Software Engineering, Technology |
 * | Learning PHP, MySQL & JavaScript      | O'Reilly Media       | Databases & Data, Web Development|
 * | SQL Cookbook                          | O'Reilly Media       | Databases & Data                 |
 * | The Pragmatic Programmer              | Pearson Education    | Software Engineering             |
 * +---------------------------------------+----------------------+----------------------------------+
 * (9 rows)
 */

-- ============================================================================
-- Query 4: Sales by Book (LEFT JOIN + GROUP BY)
-- Shows total quantity sold and total revenue for each book, including books
-- with zero sales, sorted by total revenue descending.
-- ============================================================================
SELECT
    b.title AS book_title,
    COALESCE(SUM(oi.quantity), 0) AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM books b
LEFT JOIN order_items oi ON b.id = oi.book_id
GROUP BY b.id, b.title
ORDER BY total_revenue DESC, b.title ASC;

/*
 * +---------------------------------------+---------------------+---------------+
 * | book_title                            | total_quantity_sold | total_revenue |
 * +---------------------------------------+---------------------+---------------+
 * | Learning PHP, MySQL & JavaScript      |                   3 |        135.00 |
 * | Clean Code                            |                   3 |        114.00 |
 * | Atomic Habits                         |                   5 |        110.00 |
 * | Designing Data-Intensive Applications |                   2 |        104.00 |
 * | The Pragmatic Programmer              |                   2 |         96.00 |
 * | SQL Cookbook                          |                   2 |         84.00 |
 * | Deep Work                             |                   3 |         72.00 |
 * | Don't Make Me Think                   |                   1 |         32.00 |
 * | Introduction to Algorithms            |                   0 |          0.00 |
 * +---------------------------------------+---------------------+---------------+
 * (9 rows)
 */

-- ============================================================================
-- Query 5: Customer Order Summary (LEFT JOIN + GROUP BY)
-- Shows each customer's total number of orders and total amount spent,
-- including customers who have placed zero orders.
-- ============================================================================
SELECT
    c.full_name AS customer_name,
    c.email,
    COUNT(o.id) AS total_orders,
    COALESCE(SUM(o.total_amount), 0.00) AS total_spent
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name, c.email
ORDER BY total_spent DESC, c.full_name ASC;

/*
 * +------------------+---------------------+--------------+-------------+
 * | customer_name    | email               | total_orders | total_spent |
 * +------------------+---------------------+--------------+-------------+
 * | Do Thuy Linh     | linh.dt@example.com |            2 |      208.00 |
 * | Nguyen Minh Anh  | anh.nm@example.com  |            2 |      196.00 |
 * | Tran Duc Huy     | huy.td@example.com  |            1 |      129.00 |
 * | Hoang Khanh Linh | linh.hk@example.com |            1 |      124.00 |
 * | Pham Gia Bao     | bao.pg@example.com  |            1 |       90.00 |
 * | Vu Quang Minh    | minh.vq@example.com |            0 |        0.00 |
 * +------------------+---------------------+--------------+-------------+
 * (6 rows)
 */

-- ============================================================================
-- Query 6: Books Above Average Price (Scalar Subquery in WHERE)
-- Lists all books whose price exceeds the overall average book price.
-- ============================================================================
SELECT
    b.title AS book_title,
    b.price
FROM books b
WHERE b.price > (
    SELECT AVG(price)
    FROM books
)
ORDER BY b.price DESC;

/*
 * +---------------------------------------+-------+
 * | book_title                            | price |
 * +---------------------------------------+-------+
 * | Introduction to Algorithms            | 65.00 |
 * | Designing Data-Intensive Applications | 52.00 |
 * | The Pragmatic Programmer              | 48.00 |
 * | Learning PHP, MySQL & JavaScript      | 45.00 |
 * | SQL Cookbook                          | 42.00 |
 * +---------------------------------------+-------+
 * (5 rows)
 */

-- ============================================================================
-- Query 7: Best-Selling Author (Subquery in HAVING — no LIMIT, handles ties)
-- Finds the author(s) whose books have sold the highest total quantity.
-- ============================================================================
SELECT
    a.full_name AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.id = ba.author_id
INNER JOIN order_items oi  ON ba.book_id = oi.book_id
GROUP BY a.id, a.full_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_sales.qty_sold)
    FROM (
        SELECT SUM(oi2.quantity) AS qty_sold
        FROM book_authors ba2
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY ba2.author_id
    ) AS author_sales
);

/*
 * +-------------+---------------------+
 * | author_name | total_quantity_sold |
 * +-------------+---------------------+
 * | James Clear |                   8 |
 * +-------------+---------------------+
 * (1 row)
 */

-- ============================================================================
-- Query 8: Prolific Reviewers (WHERE + GROUP BY + HAVING)
-- Finds customers who have written more than 2 positive reviews (rating >= 3).
-- ============================================================================
SELECT
    c.full_name AS customer_name,
    COUNT(r.id) AS positive_review_count
FROM customers c
INNER JOIN reviews r ON c.id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.id, c.full_name
HAVING COUNT(r.id) > 2
ORDER BY positive_review_count DESC, c.full_name ASC;

/*
 * +-----------------+-----------------------+
 * | customer_name   | positive_review_count |
 * +-----------------+-----------------------+
 * | Do Thuy Linh    |                     3 |
 * | Nguyen Minh Anh |                     3 |
 * +-----------------+-----------------------+
 * (2 rows)
 */

-- ============================================================================
-- Query 9: Create Book Sales Summary View (CREATE OR REPLACE VIEW + SELECT)
-- Creates v_book_sales_summary using separate pre-aggregated subqueries so
-- sales and review counts do not multiply each other, then selects from it.
-- ============================================================================
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT
    b.title AS book_title,
    b.isbn,
    p.name AS publisher_name,
    COALESCE(sales.total_quantity_sold, 0) AS total_quantity_sold,
    COALESCE(sales.total_revenue, 0.00) AS total_revenue,
    rev.avg_review_rating,
    COALESCE(rev.review_count, 0) AS review_count
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity) AS total_quantity_sold,
        SUM(quantity * unit_price) AS total_revenue
    FROM order_items
    GROUP BY book_id
) AS sales ON b.id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS avg_review_rating,
        COUNT(id) AS review_count
    FROM reviews
    GROUP BY book_id
) AS rev ON b.id = rev.book_id;

SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    avg_review_rating,
    review_count
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title ASC;

/*
 * +---------------------------------------+----------------+----------------------+---------------------+---------------+-------------------+--------------+
 * | book_title                            | isbn           | publisher_name       | total_quantity_sold | total_revenue | avg_review_rating | review_count |
 * +---------------------------------------+----------------+----------------------+---------------------+---------------+-------------------+--------------+
 * | Learning PHP, MySQL & JavaScript      | 978-1492093824 | O'Reilly Media       |                   3 |        135.00 |              4.50 |            2 |
 * | Clean Code                            | 978-0132350884 | Pearson Education    |                   3 |        114.00 |              4.50 |            2 |
 * | Atomic Habits                         | 978-0735211292 | Penguin Random House |                   5 |        110.00 |              4.50 |            2 |
 * | Designing Data-Intensive Applications | 978-1449373320 | O'Reilly Media       |                   2 |        104.00 |              5.00 |            1 |
 * | The Pragmatic Programmer              | 978-0135957059 | Pearson Education    |                   2 |         96.00 |              2.00 |            1 |
 * | SQL Cookbook                          | 978-1492077442 | O'Reilly Media       |                   2 |         84.00 |              5.00 |            1 |
 * | Deep Work                             | 978-1455586691 | Penguin Random House |                   3 |         72.00 |              4.00 |            1 |
 * | Don't Make Me Think                   | 978-0321965516 | Pearson Education    |                   1 |         32.00 |              4.00 |            1 |
 * | Introduction to Algorithms            | 978-0262046305 | MIT Press            |                   0 |          0.00 |              NULL |            0 |
 * +---------------------------------------+----------------+----------------------+---------------------+---------------+-------------------+--------------+
 * (9 rows)
 */

-- ============================================================================
-- Query 10: Monthly Revenue Report for the Current Year
-- Combines UNION ALL (12-month calendar table), LEFT JOIN, GROUP BY, and date
-- functions to show monthly orders, items sold, and revenue (including $0 months).
-- ============================================================================
SELECT
    m.month_number,
    m.month_name,
    COUNT(DISTINCT o.id) AS number_of_orders,
    COALESCE(SUM(oi.quantity), 0) AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM (
    SELECT  1 AS month_number, 'January'   AS month_name UNION ALL
    SELECT  2, 'February'  UNION ALL
    SELECT  3, 'March'     UNION ALL
    SELECT  4, 'April'     UNION ALL
    SELECT  5, 'May'       UNION ALL
    SELECT  6, 'June'      UNION ALL
    SELECT  7, 'July'      UNION ALL
    SELECT  8, 'August'    UNION ALL
    SELECT  9, 'September' UNION ALL
    SELECT 10, 'October'   UNION ALL
    SELECT 11, 'November'  UNION ALL
    SELECT 12, 'December'
) AS m
LEFT JOIN orders o
    ON MONTH(o.order_date) = m.month_number
   AND YEAR(o.order_date)  = YEAR(CURDATE())
   AND o.status <> 'cancelled'
LEFT JOIN order_items oi
    ON o.id = oi.order_id
GROUP BY m.month_number, m.month_name
ORDER BY m.month_number ASC;

/*
 * +--------------+------------+------------------+------------------+---------------+
 * | month_number | month_name | number_of_orders | total_items_sold | total_revenue |
 * +--------------+------------+------------------+------------------+---------------+
 * |            1 | January    |                1 |                3 |        128.00 |
 * |            2 | February   |                1 |                3 |         96.00 |
 * |            3 | March      |                0 |                0 |          0.00 |
 * |            4 | April      |                1 |                2 |         80.00 |
 * |            5 | May        |                0 |                0 |          0.00 |
 * |            6 | June       |                1 |                3 |        129.00 |
 * |            7 | July       |                0 |                0 |          0.00 |
 * |            8 | August     |                1 |                4 |         90.00 |
 * |            9 | September  |                0 |                0 |          0.00 |
 * |           10 | October    |                1 |                3 |        124.00 |
 * |           11 | November   |                1 |                3 |        100.00 |
 * |           12 | December   |                0 |                0 |          0.00 |
 * +--------------+------------+------------------+------------------+---------------+
 * (12 rows)
 */
