/*
 * ============================================================================
 * INS3064 - Multimedia Design and Web Development
 * Week 05 - Homework 05: University Database SQL Queries
 *
 * Author:     Do Thuy Linh
 * Student ID: 24071506
 * Date:       2026-12-20
 *
 * Description:
 *   10 commented SQL queries against the `university_db` database from
 *   Homework 04, covering SELECT, WHERE, AND/OR, ORDER BY, LIMIT, LIKE,
 *   aggregate functions, GROUP BY + HAVING, 2-table JOIN, and 4-table JOIN.
 * ============================================================================
 */

USE university_db;

-- ============================================================================
/*
 * Query 1: Basic SELECT — List All Students
 * Description: Retrieves all columns for every student record stored in the
 *              students table to inspect the full student roster.
 * Expected Output: All 8 student rows with their IDs, codes, names, emails,
 *                  gender, birth date, GPA, department_id, and enrollment time.
 */
SELECT *
FROM students;

/*
 * +----+--------------+------------+-----------+---------------------+--------+---------------+------+---------------+---------------------+
 * | id | student_code | first_name | last_name | email               | gender | date_of_birth | gpa  | department_id | enrolled_at         |
 * +----+--------------+------------+-----------+---------------------+--------+---------------+------+---------------+---------------------+
 * |  1 | 24071506     | Thuy Linh  | Do        | 24071506@vnu.edu.vn | Female | 2006-04-12    | 3.65 |             1 | 2026-12-20 18:15:00 |
 * |  2 | 24071501     | Minh Anh   | Nguyen    | 24071501@vnu.edu.vn | Female | 2006-02-18    | 3.82 |             1 | 2026-12-20 18:15:00 |
 * |  3 | 24071502     | Duc Huy    | Tran      | 24071502@vnu.edu.vn | Male   | 2005-11-05    | 3.20 |             2 | 2026-12-20 18:15:00 |
 * |  4 | 24071503     | Gia Bao    | Pham      | 24071503@vnu.edu.vn | Male   | 2006-07-23    | 2.85 |             2 | 2026-12-20 18:15:00 |
 * |  5 | 24071504     | Khanh Linh | Hoang     | 24071504@vnu.edu.vn | Female | 2006-01-30    | 3.45 |             3 | 2026-12-20 18:15:00 |
 * |  6 | 24071505     | Quang Minh | Vu        | 24071505@vnu.edu.vn | Male   | 2005-09-14    | 2.70 |             4 | 2026-12-20 18:15:00 |
 * |  7 | 24071507     | Ngoc Mai   | Bui       | 24071507@vnu.edu.vn | Female | 2006-06-08    | 3.90 |             5 | 2026-12-20 18:15:00 |
 * |  8 | 24071508     | Hai Nam    | Dang      | 24071508@vnu.edu.vn | Male   | 2005-12-19    | 2.95 |             1 | 2026-12-20 18:15:00 |
 * +----+--------------+------------+-----------+---------------------+--------+---------------+------+---------------+---------------------+
 * (8 rows)
 */

-- ============================================================================
/*
 * Query 2: WHERE with Comparison — High-GPA Students
 * Description: Filters students whose GPA is strictly greater than 3.00 to
 *              identify honors-eligible students, sorted from highest GPA.
 * Expected Output: 5 students with GPA above 3.00, ordered by GPA descending.
 */
SELECT
    student_code,
    CONCAT(last_name, ' ', first_name) AS student_name,
    gpa
FROM students
WHERE gpa > 3.00
ORDER BY gpa DESC;

/*
 * +--------------+------------------+------+
 * | student_code | student_name     | gpa  |
 * +--------------+------------------+------+
 * | 24071507     | Bui Ngoc Mai     | 3.90 |
 * | 24071501     | Nguyen Minh Anh  | 3.82 |
 * | 24071506     | Do Thuy Linh     | 3.65 |
 * | 24071504     | Hoang Khanh Linh | 3.45 |
 * | 24071502     | Tran Duc Huy     | 3.20 |
 * +--------------+------------------+------+
 * (5 rows)
 */

-- ============================================================================
/*
 * Query 3: WHERE with AND / OR — Core IT & CS Courses (3+ Credits)
 * Description: Finds courses belonging to Information Systems (department_id = 1)
 *              OR Computer Science (department_id = 2) that carry at least 3 credits.
 * Expected Output: 5 courses from departments 1 and 2 with credits >= 3.
 */
SELECT
    course_code,
    title AS course_title,
    credits,
    department_id
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3
ORDER BY department_id ASC, course_code ASC;

/*
 * +-------------+---------------------------------------+---------+---------------+
 * | course_code | course_title                          | credits | department_id |
 * +-------------+---------------------------------------+---------+---------------+
 * | INS2021     | Introduction to Database Systems      |       3 |             1 |
 * | INS3015     | Enterprise Information Systems        |       3 |             1 |
 * | INS3064     | Multimedia Design and Web Development |       3 |             1 |
 * | CSC1001     | Introduction to Programming           |       4 |             2 |
 * | CSC2010     | Data Structures and Algorithms        |       4 |             2 |
 * +-------------+---------------------------------------+---------+---------------+
 * (5 rows)
 */

-- ============================================================================
/*
 * Query 4: ORDER BY — Students Alphabetically by Last Name
 * Description: Lists all students sorted alphabetically by last name ascending,
 *              then by first name ascending as a tie-breaker.
 * Expected Output: All 8 students in alphabetical order by last_name.
 */
SELECT
    student_code,
    last_name,
    first_name,
    email
FROM students
ORDER BY last_name ASC, first_name ASC;

/*
 * +--------------+-----------+------------+---------------------+
 * | student_code | last_name | first_name | email               |
 * +--------------+-----------+------------+---------------------+
 * | 24071507     | Bui       | Ngoc Mai   | 24071507@vnu.edu.vn |
 * | 24071508     | Dang      | Hai Nam    | 24071508@vnu.edu.vn |
 * | 24071506     | Do        | Thuy Linh  | 24071506@vnu.edu.vn |
 * | 24071504     | Hoang     | Khanh Linh | 24071504@vnu.edu.vn |
 * | 24071501     | Nguyen    | Minh Anh   | 24071501@vnu.edu.vn |
 * | 24071503     | Pham      | Gia Bao    | 24071503@vnu.edu.vn |
 * | 24071502     | Tran      | Duc Huy    | 24071502@vnu.edu.vn |
 * | 24071505     | Vu        | Quang Minh | 24071505@vnu.edu.vn |
 * +--------------+-----------+------------+---------------------+
 * (8 rows)
 */

-- ============================================================================
/*
 * Query 5: LIMIT — Top 3 Highest-Graded Enrollments
 * Description: Retrieves the top 3 completed enrollments with the highest
 *              numeric grades across the university.
 * Expected Output: 3 enrollment rows with grades 4.00, 3.95, and 3.80.
 */
SELECT
    id AS enrollment_id,
    student_id,
    course_id,
    grade,
    letter_grade
FROM enrollments
WHERE grade IS NOT NULL
ORDER BY grade DESC
LIMIT 3;

/*
 * +---------------+------------+-----------+-------+--------------+
 * | enrollment_id | student_id | course_id | grade | letter_grade |
 * +---------------+------------+-----------+-------+--------------+
 * |            13 |          7 |         8 |  4.00 | A            |
 * |             5 |          2 |         1 |  3.95 | A            |
 * |             1 |          1 |         1 |  3.80 | A            |
 * +---------------+------------+-----------+-------+--------------+
 * (3 rows)
 */

-- ============================================================================
/*
 * Query 6: LIKE — Search Introductory Courses
 * Description: Uses pattern matching with LIKE to find all courses whose title
 *              contains the word "Introduction".
 * Expected Output: 3 introductory courses sorted by course_code.
 */
SELECT
    course_code,
    title AS course_title,
    credits
FROM courses
WHERE title LIKE '%Introduction%'
ORDER BY course_code ASC;

/*
 * +-------------+----------------------------------+---------+
 * | course_code | course_title                     | credits |
 * +-------------+----------------------------------+---------+
 * | CSC1001     | Introduction to Programming      |       4 |
 * | DSC2005     | Introduction to Data Analytics   |       3 |
 * | INS2021     | Introduction to Database Systems |       3 |
 * +-------------+----------------------------------+---------+
 * (3 rows)
 */

-- ============================================================================
/*
 * Query 7: Aggregate (COUNT & SUM) — Courses and Total Credits per Department
 * Description: Counts how many courses each department offers and sums their
 *              total credit hours using COUNT() and SUM() with GROUP BY.
 * Expected Output: 5 departments with their course count and total credits.
 */
SELECT
    d.code AS dept_code,
    d.name AS department_name,
    COUNT(c.id) AS total_courses,
    SUM(c.credits) AS total_credits
FROM departments d
LEFT JOIN courses c ON d.id = c.department_id
GROUP BY d.id, d.code, d.name
ORDER BY total_courses DESC, d.name ASC;

/*
 * +-----------+-------------------------+---------------+---------------+
 * | dept_code | department_name         | total_courses | total_credits |
 * +-----------+-------------------------+---------------+---------------+
 * | IS        | Information Systems     |             3 |             9 |
 * | CS        | Computer Science        |             2 |             8 |
 * | BA        | Business Administration |             1 |             3 |
 * | DS        | Data Science            |             1 |             3 |
 * | DM        | Digital Media           |             1 |             2 |
 * +-----------+-------------------------+---------------+---------------+
 * (5 rows)
 */

-- ============================================================================
/*
 * Query 8: Aggregate with GROUP BY + HAVING — Departments with > 2 Courses
 * Description: Groups courses by department and uses HAVING to filter only
 *              departments that offer strictly more than 2 courses.
 * Expected Output: 1 department (Information Systems) with 3 courses.
 */
SELECT
    d.name AS department_name,
    COUNT(c.id) AS course_count,
    SUM(c.credits) AS total_credits
FROM departments d
INNER JOIN courses c ON d.id = c.department_id
GROUP BY d.id, d.name
HAVING COUNT(c.id) > 2;

/*
 * +---------------------+--------------+---------------+
 * | department_name     | course_count | total_credits |
 * +---------------------+--------------+---------------+
 * | Information Systems |            3 |             9 |
 * +---------------------+--------------+---------------+
 * (1 row)
 */

-- ============================================================================
/*
 * Query 9: JOIN (Two Tables) — Courses with Assigned Instructor Names
 * Description: Joins the courses and instructors tables via instructor_id to
 *              display each course alongside the full name of its instructor.
 * Expected Output: All 8 courses paired with their instructor's full name.
 */
SELECT
    c.course_code,
    c.title AS course_title,
    c.credits,
    CONCAT(i.last_name, ' ', i.first_name) AS instructor_name
FROM courses c
INNER JOIN instructors i ON c.instructor_id = i.id
ORDER BY c.course_code ASC;

/*
 * +-------------+---------------------------------------+---------+------------------+
 * | course_code | course_title                          | credits | instructor_name  |
 * +-------------+---------------------------------------+---------+------------------+
 * | BUS1010     | Principles of Management              |       3 | Tran Thu Huong   |
 * | CSC1001     | Introduction to Programming           |       4 | Nguyen Minh Tuan |
 * | CSC2010     | Data Structures and Algorithms        |       4 | Nguyen Minh Tuan |
 * | DMD2012     | UI/UX Design Fundamentals             |       2 | Pham Lan Anh     |
 * | DSC2005     | Introduction to Data Analytics        |       3 | Nguyen Quoc Bao  |
 * | INS2021     | Introduction to Database Systems      |       3 | Le Hoang Nam     |
 * | INS3015     | Enterprise Information Systems        |       3 | Ta Chi Hieu      |
 * | INS3064     | Multimedia Design and Web Development |       3 | Ta Chi Hieu      |
 * +-------------+---------------------------------------+---------+------------------+
 * (8 rows)
 */

-- ============================================================================
/*
 * Query 10: JOIN (Four Tables) — Detailed Student Enrollment Transcript
 * Description: Joins enrollments, students, courses, and semesters to produce
 *              a full transcript showing student name, course title, semester,
 *              numeric grade, letter grade, and status.
 * Expected Output: All 14 enrollment records sorted by newest semester first.
 */
SELECT
    s.student_code,
    CONCAT(s.last_name, ' ', s.first_name) AS student_name,
    c.course_code,
    c.title AS course_title,
    sem.name AS semester_name,
    e.grade,
    e.letter_grade,
    e.status
FROM enrollments e
INNER JOIN students s    ON e.student_id  = s.id
INNER JOIN courses c     ON e.course_id   = c.id
INNER JOIN semesters sem ON e.semester_id = sem.id
ORDER BY sem.start_date DESC, s.student_code ASC, c.course_code ASC;

/*
 * +--------------+------------------+-------------+---------------------------------------+---------------+-------+--------------+-----------+
 * | student_code | student_name     | course_code | course_title                          | semester_name | grade | letter_grade | status    |
 * +--------------+------------------+-------------+---------------------------------------+---------------+-------+--------------+-----------+
 * | 24071501     | Nguyen Minh Anh  | INS3015     | Enterprise Information Systems        | Spring 2025   |  NULL | NULL         | enrolled  |
 * | 24071506     | Do Thuy Linh     | DMD2012     | UI/UX Design Fundamentals             | Spring 2025   |  NULL | NULL         | enrolled  |
 * | 24071501     | Nguyen Minh Anh  | INS2021     | Introduction to Database Systems      | Fall 2024     |  3.70 | A            | completed |
 * | 24071501     | Nguyen Minh Anh  | INS3064     | Multimedia Design and Web Development | Fall 2024     |  3.95 | A            | completed |
 * | 24071502     | Tran Duc Huy     | CSC2010     | Data Structures and Algorithms        | Fall 2024     |  3.10 | B            | completed |
 * | 24071503     | Pham Gia Bao     | CSC1001     | Introduction to Programming           | Fall 2024     |  2.60 | C+           | completed |
 * | 24071504     | Hoang Khanh Linh | BUS1010     | Principles of Management              | Fall 2024     |  3.55 | B+           | completed |
 * | 24071505     | Vu Quang Minh    | DSC2005     | Introduction to Data Analytics        | Fall 2024     |  2.80 | B            | completed |
 * | 24071506     | Do Thuy Linh     | INS2021     | Introduction to Database Systems      | Fall 2024     |  3.60 | A            | completed |
 * | 24071506     | Do Thuy Linh     | INS3064     | Multimedia Design and Web Development | Fall 2024     |  3.80 | A            | completed |
 * | 24071507     | Bui Ngoc Mai     | DMD2012     | UI/UX Design Fundamentals             | Fall 2024     |  4.00 | A            | completed |
 * | 24071508     | Dang Hai Nam     | INS3064     | Multimedia Design and Web Development | Fall 2024     |  2.40 | C            | completed |
 * | 24071502     | Tran Duc Huy     | CSC1001     | Introduction to Programming           | Spring 2024   |  3.30 | B+           | completed |
 * | 24071506     | Do Thuy Linh     | CSC1001     | Introduction to Programming           | Spring 2024   |  3.50 | B+           | completed |
 * +--------------+------------------+-------------+---------------------------------------+---------------+-------+--------------+-----------+
 * (14 rows)
 */
