Week 04 — Homework 04: University Course Registration Database
Task

Design and implement an idempotent MySQL relational database (university_db) for a University Course Registration System with 6 tables, primary/foreign keys, constraints, and realistic sample data.

Files
File	Purpose
university_db.sql	Creates university_db, defines 6 tables (departments, semesters, instructors, students, courses, enrollments), and inserts sample data
How to run
Start Apache and MySQL in XAMPP Control Panel.
Open http://localhost/phpmyadmin.
Click the Import tab (or SQL tab), select university_db.sql, and click Go to execute the script from top to bottom.
What I built
6 InnoDB tables (utf8mb4_unicode_ci) created in dependency order: departments, semesters, instructors, students, courses, and the junction table enrollments.
Complete constraints: AUTO_INCREMENT primary keys, FOREIGN KEY with ON DELETE/ON UPDATE actions, UNIQUE keys (including composite unique_enrollment on student_id, course_id, semester_id), NOT NULL, DEFAULT, ENUM, and CHECK constraints.
Realistic sample dataset: 5 departments, 5 semesters, 6 instructors, 8 students, 8 courses, and 14 enrollments.
What I learned
Ordering CREATE TABLE and DROP TABLE statements according to foreign key dependencies.
Choosing appropriate MySQL data types (DECIMAL(3,2) for GPA/grades, ENUM for fixed categories, DATE/DATETIME for dates).
Preventing duplicate course registrations in the same semester with a composite UNIQUE constraint.
Problems and how I solved them
Re-running the script without errors: Added DROP DATABASE IF EXISTS university_db; and DROP TABLE IF EXISTS in reverse dependency order at the top so the script is 100% idempotent.
Demo video