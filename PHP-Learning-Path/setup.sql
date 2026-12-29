-- PHP Learning Path: databases and tables for modules 09, 12, 13, 14, 15 and Reference.
--
-- Run once:   mysql -u root -p < setup.sql      (or import it in phpMyAdmin)
--
-- Safe to run again: it never drops or changes a table, and sample rows are
-- added only when a table is empty.

-- =====================================================================
-- dt: 09-Database-Integration, 12-Advanced-Features/02 and 03,
--     13-Design-Patterns/02-Login-System, 14-AJAX
-- =====================================================================
CREATE DATABASE IF NOT EXISTS dt;
USE dt;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    roll INT,
    address TEXT
);
INSERT INTO students (name, roll, address)
SELECT * FROM (
    SELECT 'Rahul' AS name, 101 AS roll, 'Ahmedabad' AS address
    UNION ALL SELECT 'Sonam', 102, 'Mumbai'
    UNION ALL SELECT 'Rohan', 103, 'Kolkata'
    UNION ALL SELECT 'Sumit', 104, 'Rajkot'
    UNION ALL SELECT 'Suman', 105, 'Delhi'
    UNION ALL SELECT 'Parth', 106, 'Surat'
) AS sample
WHERE NOT EXISTS (SELECT 1 FROM students);

CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS emp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    roll INT,
    address TEXT,
    image_url VARCHAR(255)
);

-- Login system. pass holds a password_hash() value, so it needs VARCHAR(255).
CREATE TABLE IF NOT EXISTS form (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    gender VARCHAR(10),
    image_url VARCHAR(255),
    country VARCHAR(100),
    pass VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
-- Practice accounts (password): admin@example.com (Admin@123),
-- manager@example.com (Manager@123), user@example.com (User@123)
INSERT INTO form (name, email, gender, image_url, country, pass, role)
SELECT * FROM (
    SELECT 'Admin' AS name, 'admin@example.com' AS email, 'male' AS gender, '' AS image_url, 'India' AS country,
           '$2y$10$AHhlNLQIC.THVjhloC83w.i1vMC.ph/6vbC6OmdRZ42uNXIGMISZi' AS pass, 'admin' AS role
    UNION ALL SELECT 'Manager', 'manager@example.com', 'female', '', 'India',
           '$2y$10$tuw0i/r3xAyjF36.bt4.bezA6fa7YyS2.oFltl0LekW/efZgWWVKa', 'manager'
    UNION ALL SELECT 'User', 'user@example.com', 'male', '', 'India',
           '$2y$10$LccEIjg.TyiNlZfMRuDEEea/cwXIWnGC2SrrunvhSo3xtfumJ2Wgi', 'user'
) AS sample
WHERE NOT EXISTS (SELECT 1 FROM form);

-- =====================================================================
-- new_db: 12-Advanced-Features/01-OOP-CRUD, 13-Design-Patterns/01-MVC-Pattern
--         (09/01-Database-Setup also creates this database)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS new_db;
USE new_db;

CREATE TABLE IF NOT EXISTS crud (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100),
    lastname VARCHAR(100),
    email VARCHAR(255),
    gender VARCHAR(10),
    age INT
);

-- =====================================================================
-- test_db: Reference/GSPHPTutorial, 09/02-Database-Basics/05-practice-select.php
-- =====================================================================
CREATE DATABASE IF NOT EXISTS test_db;
USE test_db;

CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    roll INT,
    address TEXT
);
INSERT INTO student (name, roll, address)
SELECT * FROM (
    SELECT 'Rahul' AS name, 1 AS roll, 'Ahmedabad' AS address
    UNION ALL SELECT 'Sonam', 2, 'Mumbai'
) AS sample
WHERE NOT EXISTS (SELECT 1 FROM student);

-- Stays empty on purpose: 03-empty-result.php shows the "0 Results" case.
CREATE TABLE IF NOT EXISTS emp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    roll INT,
    address TEXT
);

-- =====================================================================
-- test: 15-REST-API
-- =====================================================================
CREATE DATABASE IF NOT EXISTS test;
USE test;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(255),
    age INT,
    city VARCHAR(100)
);
INSERT INTO students (student_name, age, city)
SELECT * FROM (
    SELECT 'Manoj Kumar' AS student_name, 25 AS age, 'Bhopal' AS city
    UNION ALL SELECT 'John Doe', 22, 'Delhi'
) AS sample
WHERE NOT EXISTS (SELECT 1 FROM students);
