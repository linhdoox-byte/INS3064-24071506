Online Bookstore — Entity-Relationship Diagram (ERD)
Course: INS3064 — Multimedia Design and Web Development
Assignment: Week 06 — Homework 06: Online Bookstore Database Design
Student: Do Thuy Linh (24071506)
1. Visual ERD (ASCII Crow's Foot Notation)
text
+------------------+              +------------------+              +------------------+
|    publishers    |              |      books       |              |     authors      |
+------------------+              +------------------+              +------------------+
| PK id            |1            N| PK id            |              | PK id            |
|    name (UQ)     |--------------| FK publisher_id  |              |    full_name     |
|    address       |              |    title         |              |    biography     |
|    website       |              |    isbn (UQ)     |              |    nationality   |
|    created_at    |              |    price         |              |    birth_year    |
+------------------+              |    stock_qty     |              +------------------+
                                  |    published_date|                       | 1
                                  |    description   |                       |
                                  +------------------+                       |
                                    | 1    | 1     | 1                       | N
                  +-----------------+      |       +------------+     +---------------+
                  | N                      | N                  | N   | book_authors  |
         +-----------------+     +------------------+     +---------------+           |
         | book_categories |     |     reviews      |     |  order_items  | PK,FK book_id
         +-----------------+     +------------------+     +---------------+ PK,FK author_id
         | PK,FK book_id   |     | PK id            |     | PK id         |    author_order
         | PK,FK category_id     | FK book_id       |     | FK order_id   |
         +-----------------+     | FK customer_id   |     | FK book_id    |
                  | N            |    rating (1-5)  |     |    quantity   |
                  |              |    comment       |     |    unit_price |
                  | 1            |    review_date   |     |    subtotal   |
         +------------------+    +------------------+     +---------------+
         |    categories    |              | N                   | N
         +------------------+              |                     |
         | PK id            |<-+           | 1                   | 1
         |    name (UQ)     |  | 1:N       |              +------------------+
         |    description   |  | (self)    |              |      orders      |
         | FK parent_id     |--+           |              +------------------+
         +------------------+              |              | PK id            |
                                           |              | FK customer_id   |
                                           |              |    order_date    |
                                           |              |    status        |
                                           |              |    total_amount  |
                                           |              |    shipping_addr |
                                           |              +------------------+
                                           |                       | N
                                           |                       |
                                           | 1                     | 1
                                   +------------------+            |
                                   |    customers     |------------+
                                   +------------------+
                                   | PK id            |
                                   |    full_name     |
                                   |    email (UQ)    |
                                   |    password_hash |
                                   |    phone         |
                                   |    address       |
                                   |    created_at    |
                                   +------------------+
2. Mermaid Diagram (GitHub Preview)
3. Entities & Attributes Summary
Table	Primary Key	Foreign Keys	Key Constraints
authors	id	—	full_name NOT NULL
publishers	id	—	name NOT NULL UNIQUE
categories	id	parent_id → categories(id)	name NOT NULL UNIQUE, parent_id NULL
books	id	publisher_id → publishers(id)	isbn UNIQUE, price > 0, stock_qty >= 0
book_authors	(book_id, author_id)	book_id → books(id), author_id → authors(id)	Resolves Books ↔ Authors (M:N)
book_categories	(book_id, category_id)	book_id → books(id), category_id → categories(id)	Resolves Books ↔ Categories (M:N)
customers	id	—	email NOT NULL UNIQUE, password_hash NOT NULL
orders	id	customer_id → customers(id)	status ENUM(...), total_amount >= 0
order_items	id	order_id → orders(id), book_id → books(id)	quantity > 0, unit_price > 0, UNIQUE(order_id, book_id)
reviews	id	book_id → books(id), customer_id → customers(id)	rating BETWEEN 1 AND 5, UNIQUE(customer_id, book_id)
4. Relationships & Cardinality
Publishers → Books (1:N): Each publisher publishes many books; each book has one publisher.
Books ↔ Authors (M:N via book_authors): A book can have multiple authors and an author can write multiple books.
Books ↔ Categories (M:N via book_categories): A book can belong to multiple categories and a category contains many books.
Categories → Categories (1:N self-referencing): A top-level category (parent_id IS NULL) can have multiple sub-categories.
Customers → Orders (1:N): A customer can place many orders; each order belongs to one customer.
Orders ↔ Books (M:N via order_items): An order contains multiple line items, each referencing one book and recording a snapshot of unit_price at purchase time.
Customers & Books → Reviews (1:N from each): A customer can write many reviews and a book can receive many reviews (at most one review per customer per book).
5. Third Normal Form (3NF) Justification
1NF (Atomic Values & No Repeating Groups): Every column holds a single atomic value. Multi-valued attributes such as a book's authors and categories are separated into book_authors and book_categories rather than comma-separated lists.
2NF (No Partial Dependencies): Every non-key attribute depends on the entire primary key. All single-column surrogate keys (id) trivially satisfy 2NF; in composite-key junction tables (book_authors, book_categories), attributes describe the relationship as a whole (e.g., author_order depends on both book_id and author_id).
3NF (No Transitive Dependencies): No non-key attribute depends on another non-key attribute. For example, publisher_name, publisher_address, and publisher_website are stored exclusively in publishers (referenced by books.publisher_id), not duplicated in books. Likewise, customer details live only in customers, not in orders or reviews. Note that order_items.unit_price intentionally captures the historical price at checkout time (a transaction snapshot, not a transitive copy of current books.price).