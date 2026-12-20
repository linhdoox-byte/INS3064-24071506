-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 06 - Exercise 1: Blog Database Design
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================
--
-- ENTITIES & RELATIONSHIPS (3NF):
--
-- 1. users (1) ----< (N) posts
--    - One user (author) can write many posts; each post has one author.
-- 2. categories (1) ----< (N) posts
--    - One category can contain many posts; each post belongs to one category.
-- 3. posts (1) ----< (N) comments
--    - One post can have many comments; each comment belongs to one post.
-- 4. users (1) ----< (N) comments
--    - One user can post many comments (nullable if guest comments allowed).
-- 5. posts (N) >----< (N) tags  [resolved via junction table: post_tags]
--    - A post can have multiple tags, and a tag can be attached to many posts.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS blog_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE blog_db;

-- Drop tables in reverse dependency order
DROP TABLE IF EXISTS post_tags;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS tags;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- ----------------------------------------------------------------------------
-- Table: users (Authors / Readers)
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name     VARCHAR(100) NOT NULL,
    bio           TEXT         DEFAULT NULL,
    role          ENUM('admin', 'author', 'reader') NOT NULL DEFAULT 'author',
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: categories
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    slug        VARCHAR(120) NOT NULL UNIQUE,
    description TEXT         DEFAULT NULL,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: posts
-- ----------------------------------------------------------------------------
CREATE TABLE posts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL,
    category_id  INT          NOT NULL,
    title        VARCHAR(200) NOT NULL,
    slug         VARCHAR(220) NOT NULL UNIQUE,
    content      LONGTEXT     NOT NULL,
    status       ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
    published_at DATETIME     DEFAULT NULL,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_posts_user (user_id),
    INDEX idx_posts_category (category_id),
    INDEX idx_posts_status (status),
    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: comments
-- ----------------------------------------------------------------------------
CREATE TABLE comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    post_id    INT       NOT NULL,
    user_id    INT       DEFAULT NULL,
    content    TEXT      NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_comments_post (post_id),
    INDEX idx_comments_user (user_id),
    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: tags
-- ----------------------------------------------------------------------------
CREATE TABLE tags (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Junction Table: post_tags (N:N between posts and tags)
-- ----------------------------------------------------------------------------
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id  INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    INDEX idx_post_tags_tag (tag_id),
    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id) REFERENCES tags(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Sample Data
-- ----------------------------------------------------------------------------
INSERT INTO users (username, email, password_hash, full_name, bio, role) VALUES
    ('thuylinh', '24071506@vnu.edu.vn', '$2y$10$examplehash1', 'Do Thuy Linh',    'Web development student at VNU-IS.', 'admin'),
    ('minhanh',  '24071507@vnu.edu.vn', '$2y$10$examplehash2', 'Nguyen Minh Anh', 'UI/UX designer and tech blogger.',   'author'),
    ('hoangnam', '24071508@vnu.edu.vn', '$2y$10$examplehash3', 'Tran Hoang Nam',  'Enthusiastic reader and learner.',   'reader');

INSERT INTO categories (name, slug, description) VALUES
    ('Web Development', 'web-development', 'Tutorials on PHP, HTML, CSS, and JavaScript'),
    ('Database Design', 'database-design', 'Normalization, ERD, and MySQL best practices'),
    ('UI/UX Design',    'ui-ux-design',    'Modern interface design principles');

INSERT INTO posts (user_id, category_id, title, slug, content, status, published_at) VALUES
    (1, 1, 'Getting Started with PHP 8',        'getting-started-with-php-8',        'PHP 8 brings named arguments, match expressions, and better performance...', 'published', '2026-12-15 09:00:00'),
    (1, 2, 'Understanding 3NF in MySQL',        'understanding-3nf-in-mysql',        'Third Normal Form eliminates transitive dependencies for clean schemas...',  'published', '2026-12-18 14:30:00'),
    (2, 3, 'Color Contrast Tips for Web Forms', 'color-contrast-tips-for-web-forms', 'Accessible color palettes make forms easier to read and complete...',        'draft',     NULL);

INSERT INTO tags (name, slug) VALUES
    ('PHP',      'php'),
    ('MySQL',    'mysql'),
    ('Backend',  'backend'),
    ('Design',   'design'),
    ('Tutorial', 'tutorial');

INSERT INTO post_tags (post_id, tag_id) VALUES
    (1, 1), (1, 3), (1, 5), -- Post 1: PHP, Backend, Tutorial
    (2, 2), (2, 3), (2, 5), -- Post 2: MySQL, Backend, Tutorial
    (3, 4);                 -- Post 3: Design

INSERT INTO comments (post_id, user_id, content) VALUES
    (1, 2, 'Very clear introduction to PHP 8!'),
    (1, 3, 'Thanks for sharing, this helped me with my Week 1 lab.'),
    (2, 3, 'The 3NF explanation makes junction tables much easier to understand.');

-- ----------------------------------------------------------------------------
-- Example Verification Query: List published posts with author, category & tags
-- ----------------------------------------------------------------------------
SELECT
    p.id,
    p.title,
    u.full_name AS author,
    c.name      AS category,
    GROUP_CONCAT(t.name ORDER BY t.name SEPARATOR ', ') AS tags,
    p.published_at
FROM posts p
JOIN users u      ON p.user_id = u.id
JOIN categories c ON p.category_id = c.id
LEFT JOIN post_tags pt ON p.id = pt.post_id
LEFT JOIN tags t       ON pt.tag_id = t.id
WHERE p.status = 'published'
GROUP BY p.id, p.title, u.full_name, c.name, p.published_at;
