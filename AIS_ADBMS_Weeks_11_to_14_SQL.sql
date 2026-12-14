-- ============================================================
-- ACADEMIC INFORMATION SYSTEM
-- ADVANCED DATABASE MANAGEMENT SYSTEMS (ADBMS)
-- SQL PRACTICALS: WEEKS 11–14
-- Prepared for: Stephen Nyika Mutiso
--
-- IMPORTANT:
-- 1. Run each section separately in phpMyAdmin where indicated.
-- 2. Do not repeat INSERT statements if the sample rows already exist.
-- 3. Week 14 switches between the operational database and warehouse.
-- 4. The ais_viewer password below is a classroom example. Change it
--    if you use this account beyond the practical demonstration.
-- ============================================================


-- ============================================================
-- WEEK 11: STORAGE, INDEXING AND PERFORMANCE
-- ============================================================

USE academic_information_system;

-- 1. Inspect existing indexes
SHOW INDEX FROM student;
SHOW INDEX FROM enrollment;
SHOW INDEX FROM course;

-- 2. Examine query execution plans
EXPLAIN
SELECT *
FROM student
WHERE department_id = 1;

EXPLAIN
SELECT *
FROM enrollment
WHERE student_id = 1;

-- 3. Create an index on enrollment.student_id
-- If this index already exists, skip this CREATE INDEX statement.
CREATE INDEX idx_enrollment_student
ON enrollment(student_id);

-- 4. Test index usage
EXPLAIN
SELECT *
FROM enrollment
WHERE student_id = 1;


-- ============================================================
-- WEEK 12: QUERY PROCESSING AND OPTIMIZATION
-- ============================================================

USE academic_information_system;

-- 1. Join student and enrollment
SELECT
    student.student_id,
    student.first_name,
    student.last_name,
    enrollment.course_id,
    enrollment.grade
FROM student
INNER JOIN enrollment
    ON student.student_id = enrollment.student_id;

-- 2. Join student, enrollment and course
SELECT
    student.student_id,
    student.first_name,
    student.last_name,
    course.course_code,
    course.course_name,
    enrollment.grade
FROM student
INNER JOIN enrollment
    ON student.student_id = enrollment.student_id
INNER JOIN course
    ON enrollment.course_id = course.course_id;

-- 3. Examine the execution plan for the three-table join
EXPLAIN
SELECT
    student.first_name,
    course.course_name,
    enrollment.grade
FROM student
INNER JOIN enrollment
    ON student.student_id = enrollment.student_id
INNER JOIN course
    ON enrollment.course_id = course.course_id;

-- 4. Examine a filtered query
EXPLAIN
SELECT *
FROM enrollment
WHERE student_id = 1;


-- ============================================================
-- WEEK 13: TRANSACTIONS AND RECOVERY
-- ============================================================

USE academic_information_system;

-- 1. Create a transaction test table
CREATE TABLE IF NOT EXISTS transaction_test (
    id INT PRIMARY KEY,
    test_value VARCHAR(100)
) ENGINE=InnoDB;

-- 2. Demonstrate ROLLBACK
-- This temporarily changes student 1's first name, then reverses it.
START TRANSACTION;

UPDATE student
SET first_name = 'TestName'
WHERE student_id = 1;

SELECT *
FROM student
WHERE student_id = 1;

ROLLBACK;

SELECT *
FROM student
WHERE student_id = 1;

-- 3. Demonstrate COMMIT
-- If ID 1 already exists, use another unused ID.
START TRANSACTION;

INSERT INTO transaction_test (id, test_value)
VALUES (1, 'Committed Successfully');

COMMIT;

SELECT *
FROM transaction_test;

-- 4. Test duplicate primary-key protection.
-- Expected: error 1062 if ID 1 already exists.
INSERT INTO transaction_test (id, test_value)
VALUES (1, 'Duplicate Record');

-- 5. Check transaction isolation level
-- MariaDB version used in the project supports @@tx_isolation.
SELECT @@tx_isolation;


-- ============================================================
-- WEEK 14: ADVANCED DATABASE APPLICATIONS
-- A. DATA WAREHOUSE AND ETL
-- ============================================================

-- 1. Create the warehouse database
CREATE DATABASE IF NOT EXISTS ais_data_warehouse;

-- 2. Create the warehouse table
USE ais_data_warehouse;

CREATE TABLE IF NOT EXISTS warehouse_students (
    student_id INT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    department_id INT,
    academic_year INT,
    date_loaded TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Transfer student records from the operational database.
-- NOT EXISTS avoids inserting student IDs already in the warehouse.
INSERT INTO warehouse_students (
    student_id,
    first_name,
    last_name,
    department_id,
    academic_year
)
SELECT
    s.student_id,
    s.first_name,
    s.last_name,
    s.department_id,
    YEAR(CURDATE())
FROM academic_information_system.student AS s
WHERE NOT EXISTS (
    SELECT 1
    FROM warehouse_students AS w
    WHERE w.student_id = s.student_id
);

-- 4. View warehouse records
SELECT *
FROM warehouse_students;

-- 5. Count students by department
SELECT
    department_id,
    COUNT(*) AS total_students
FROM warehouse_students
GROUP BY department_id;

-- 6. Count enrollment records by grade
USE academic_information_system;

SELECT
    grade,
    COUNT(*) AS total_enrollments
FROM enrollment
GROUP BY grade;


-- ============================================================
-- WEEK 14: B. DATABASE SECURITY AND READ-ONLY ACCESS
-- Run user creation and GRANT commands as a database administrator.
-- ============================================================

CREATE USER IF NOT EXISTS
'ais_viewer'@'localhost'
IDENTIFIED BY 'Viewer@123';

GRANT SELECT
ON ais_data_warehouse.*
TO 'ais_viewer'@'localhost';

SHOW GRANTS FOR 'ais_viewer'@'localhost';

-- Log in to phpMyAdmin as ais_viewer, then run:
USE ais_data_warehouse;

SELECT *
FROM warehouse_students;

-- The following commands should be rejected for ais_viewer
-- because the user has SELECT permission only.
INSERT INTO warehouse_students
(student_id, first_name, last_name, department_id, academic_year)
VALUES (100, 'Test', 'User', 1, 2026);

UPDATE warehouse_students
SET first_name = 'Updated'
WHERE student_id = 1;

DELETE FROM warehouse_students
WHERE student_id = 1;


-- ============================================================
-- WEEK 14: C. DISTRIBUTED DATABASE SIMULATION
-- These are two campus tables on the same database server;
-- this is a simulation, not a true multi-server distributed DB.
-- ============================================================

USE academic_information_system;

-- 1. Create East Campus table
CREATE TABLE IF NOT EXISTS campus_east_students (
    student_id INT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50)
);

-- 2. Create West Campus table
CREATE TABLE IF NOT EXISTS campus_west_students (
    student_id INT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50)
);

-- 3. Insert East Campus sample records.
-- Run only if these IDs are not already present.
INSERT INTO campus_east_students
(student_id, first_name, last_name)
VALUES
(1, 'John', 'Kamau'),
(2, 'Mary', 'Achieng');

-- 4. Insert West Campus sample records.
-- Run only if these IDs are not already present.
INSERT INTO campus_west_students
(student_id, first_name, last_name)
VALUES
(3, 'Peter', 'Otieno'),
(4, 'Steve', 'Mutiso');

-- 5. Combine records from both campuses
SELECT *
FROM campus_east_students
UNION ALL
SELECT *
FROM campus_west_students;

-- 6. Count students across both campus tables
SELECT COUNT(*) AS total_students
FROM (
    SELECT student_id FROM campus_east_students
    UNION ALL
    SELECT student_id FROM campus_west_students
) AS all_students;


-- ============================================================
-- WEEK 14: D. BIG DATA CONCEPTS AND STUDENT ACTIVITY RECORDS
-- The INSERT statements simulate activity events.
-- They do not create a live streaming platform.
-- ============================================================

USE academic_information_system;

-- 1. Create student activity table
CREATE TABLE IF NOT EXISTS student_activity (
    activity_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    activity_type VARCHAR(100),
    activity_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Insert sample activity records.
-- Run only once to avoid duplicate sample events.
INSERT INTO student_activity
(student_id, activity_type)
VALUES
(1, 'Student logged in'),
(2, 'Viewed course materials'),
(3, 'Registered for a course'),
(4, 'Checked examination results'),
(1, 'Logged out');

-- 3. Display activities in time order
SELECT *
FROM student_activity
ORDER BY activity_time;

-- 4. Count activities performed by each student
SELECT
    student_id,
    COUNT(*) AS total_activities
FROM student_activity
GROUP BY student_id;

-- 5. Summarize activity types
SELECT
    activity_type,
    COUNT(*) AS total
FROM student_activity
GROUP BY activity_type
ORDER BY total DESC;


-- ============================================================
-- WEEK 14: E. SOCIAL DATA MINING - SIMPLE EXAMPLE
-- Social mining was discussed conceptually; this query shows
-- a basic analysis of student engagement activity.
-- ============================================================

SELECT
    activity_type,
    COUNT(*) AS activity_count
FROM student_activity
GROUP BY activity_type
ORDER BY activity_count DESC;


-- ============================================================
-- END OF ADBMS WEEKS 11–14 SQL PRACTICALS
-- ============================================================
