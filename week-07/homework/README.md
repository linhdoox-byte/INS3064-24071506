Week 07 — Homework 07: Online Bookstore Advanced SQL Queries
Task

Write 10 advanced SQL queries (bookstore_queries.sql) against the bookstore_db schema from Homework 06, exercising multi-table JOINs, GROUP BY aggregates, subqueries, HAVING, VIEW creation, and a combined 12-month revenue report.

Files
File	Purpose
bookstore_queries.sql	10 numbered, commented MySQL 8.0+ queries with explicit column lists, aliases, and expected output tables
How to run
Start Apache and MySQL in XAMPP Control Panel.
Import Homework 06 (bookstore_db.sql) in http://localhost/phpmyadmin.
Select bookstore_db → open the SQL tab → run queries from bookstore_queries.sql individually or import the file.
What I built
JOIN Queries (1–3): Books with authors (M:N), 4-table order details sorted by date descending, and books with publisher and grouped categories (GROUP_CONCAT).
Aggregate Queries (4–5): Sales by book and customer order summary using LEFT JOIN and COALESCE() to include zero-sale books and zero-order customers.
Subqueries (6–7): Books priced above the catalog average (scalar subquery) and best-selling author using a nested MAX() subquery in HAVING (handles ties without LIMIT).
HAVING (8): Prolific reviewers with > 2 reviews rated 3 or higher.
View (9): v_book_sales_summary combining pre-aggregated sales and review subqueries to avoid row multiplication, followed by a SELECT query.
Combined Complex Query (10): 12-month current-year revenue report combining UNION ALL, LEFT JOIN, GROUP BY, COALESCE(), and date functions (YEAR(CURDATE()), MONTH()).
What I learned
Avoiding duplicate-row inflation when joining two independent one-to-many child tables (order_items and reviews) by pre-aggregating each in a derived table.
Finding top aggregate winners without LIMIT so tied leaders are never dropped.
Generating a complete 12-month report (including zero-revenue months) with a UNION ALL calendar table and LEFT JOIN.
Problems and how I solved them
Preventing inflated totals in v_book_sales_summary: Joining order_items and reviews directly to books multiplied SUM(quantity) by the number of reviews. Splitting them into two grouped subqueries (sales and rev) joined to books fixed the totals completely.
Demo video