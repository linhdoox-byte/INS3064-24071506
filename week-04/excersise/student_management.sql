-- ============================================================================
-- INS3064 - Multimedia Design and Web Development
-- Week 04 - Exercise 1: Create Student Database
-- Author: Do Thuy Linh (Student ID: 24071506)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_management;

-- Drop existing tables if re-running script
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS classes;

-- ----------------------------------------------------------------------------
-- Table: classes
-- Columns: id, name, department
-- ----------------------------------------------------------------------------
CREATE TABLE classes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(50)  NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Table: students
-- Columns: id, student_id, name, email, phone, class, gpa, created_at
-- ----------------------------------------------------------------------------
CREATE TABLE students (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20)  NOT NULL UNIQUE,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    phone      VARCHAR(20)  DEFAULT NULL,
    class      VARCHAR(50)  NOT NULL,
    gpa        DECIMAL(3,2) DEFAULT 0.00 CHECK (gpa >= 0.00 AND gpa <= 4.00),
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_class
        FOREIGN KEY (class) REFERENCES classes(name)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- Sample Data
-- ----------------------------------------------------------------------------
INSERT INTO classes (name, department) VALUES
    ('INS3064-01', 'Management Information Systems'),
    ('INS3064-02', 'Information Technology'),
    ('ICE2024-01', 'Computer Engineering');

INSERT INTO students (student_id, name, email, phone, class, gpa) VALUES
    ('24071506', 'Do Thuy Linh',   '24071506@vnu.edu.vn', '0912345678', 'INS3064-01', 3.75),
    ('24071507', 'Nguyen Minh Anh','24071507@vnu.edu.vn', '0923456789', 'INS3064-01', 3.60),
    ('24071508', 'Tran Hoang Nam', '24071508@vnu.edu.vn', '0934567890', 'INS3064-02', 3.42),
    ('24071509', 'Le Thu Ha',      '24071509@vnu.edu.vn', '0945678901', 'ICE2024-01', 3.85);
