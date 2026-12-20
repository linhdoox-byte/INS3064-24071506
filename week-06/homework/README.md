Week 06 — Homework 06: Online Bookstore Database Design
Task

Design a 3NF relational database for an Online Bookstore system with 10 tables, create a text-based ERD (bookstore_erd.md), and write an idempotent SQL script (bookstore_db.sql) with constraints and realistic sample data.

Files
File	Purpose
bookstore_erd.md	Text-based ASCII & Mermaid ERD showing all 10 entities, PKs, FKs, cardinalities, and 3NF justification
bookstore_db.sql	Complete idempotent MySQL schema (InnoDB, utf8mb4) and seed data for bookstore_db
How to run
Start Apache and MySQL in XAMPP Control Panel.
Open http://localhost/phpmyadmin.
Click Import (or SQL), select bookstore_db.sql, and click Go.
What I built
10 normalized tables: authors, publishers, categories, books, book_authors, book_categories, customers, orders, order_items, and reviews.
Two M:N junction tables (book_authors, book_categories), self-referencing sub-categories (categories.parent_id), and full constraints (PK, FK, UNIQUE, NOT NULL, CHECK, DEFAULT).
Sample data exceeding minimums: 9 books, 7 authors, 4 publishers, 6 categories, 6 customers, 7 orders, 14 order items, and 11 reviews.
What I learned
Resolving many-to-many relationships with composite primary key junction tables.
Verifying 1NF, 2NF, and 3NF to eliminate data redundancy while preserving historical order prices (order_items.unit_price).
Choosing appropriate ON DELETE rules (CASCADE for junction/line items, RESTRICT for referenced publishers/customers, SET NULL for optional parent categories).
Problems and how I solved them
Keeping order totals consistent with line items: Calculated each order_items.subtotal (quantity * unit_price) and verified every orders.total_amount matches the exact sum of its items.
Demo video