# MySQL Database Guide

This guide explains MySQL from the basics to joins, indexes and transactions. The examples use a database called `school_db`.

The file `sample-data.sql` creates this database with sample students, courses and enrollments. See [Import the Sample Data](#import-the-sample-data).

## 1. Database Fundamentals

### What is a Database?

It is a collection of data (information) stored in a format that can easily be accessed.

A database is an organized collection of structured data stored electronically in a computer system. Databases allow for efficient data storage, retrieval, and management.

**Key Characteristics:**
- Stores data in tables (rows and columns)
- Supports multiple users simultaneously
- Provides data security and integrity
- Allows for efficient querying using SQL

## 2. Accessing MySQL

### phpMyAdmin Configuration
To check MySQL username and password:
1. Navigate to: `xampp/phpmyadmin/config.inc.php`
2. Credentials are typically around line 20

### Command Line Access
```bash
# Change to MySQL binary directory
cd xampp/mysql/bin

# Connect to MySQL server
mysql -u root -p -h localhost
```

**Important Notes:**
- Start MySQL service in XAMPP first
- For Windows, change drive first: `c:`
- To exit MySQL, type `exit`. In MySQL 8, `Ctrl + C` only cancels the current command

### Import the Sample Data
Run this in the folder that contains `sample-data.sql`:

```bash
mysql -u root -p < sample-data.sql
```

You can run it more than once. It adds only the sample rows that are missing and never deletes tables or data.

After the import, the tables `students`, `courses` and `enrollments` already exist, so skip the `CREATE TABLE` examples for them.

To import and export other databases, see [How to Import and Export Database](../Ubuntu/guides/how-to-import-export-database.md).

## 3. Database Operations

### Viewing Databases
```sql
-- Show all databases
SHOW DATABASES;
```

**Via phpMyAdmin:**
1. Open browser and visit: `http://localhost/phpmyadmin`
2. Ensure XAMPP servers are running

### Creating Databases
```sql
-- Basic syntax
CREATE DATABASE database_name;

-- Example
CREATE DATABASE school_db;

-- Verify creation
SHOW DATABASES;
```

**Via phpMyAdmin:**
1. Click "New" in sidebar
2. Enter database name
3. Click "Create"

### Deleting Databases
```sql
-- Basic syntax (irreversible!)
DROP DATABASE database_name;

-- Example
DROP DATABASE IF EXISTS old_school_db;
```

**Via phpMyAdmin:**
1. Select database
2. Go to "Operations" tab
3. Click "Drop Database"
4. Confirm action

### Using Databases
```sql
-- Select database to work with
USE school_db;

-- Check current database
SELECT DATABASE();
```

## 4. MySQL Data Types

### Numeric Types
- `INT`: Whole numbers (e.g., 25)
- `FLOAT`: Floating-point numbers (e.g., 3.14)
- `DECIMAL`: Precise decimal numbers (e.g., 10.99)

### String Types
- `VARCHAR(n)`: Variable-length strings (e.g., VARCHAR(50))
- `CHAR(n)`: Fixed-length strings
- `TEXT`: Long text data

### Date/Time Types
- `DATE`: YYYY-MM-DD format
- `TIME`: HH:MM:SS format
- `DATETIME`: YYYY-MM-DD HH:MM:SS

## 5. Table Operations

### Creating Tables
```sql
CREATE TABLE students (
    student_id INT NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    age INT,
    enrollment_date DATE,
    PRIMARY KEY (student_id)
);
```

**Best Practices:**
- Use plural names for tables (e.g., `students`)
- Separate column definitions with commas
- Always specify NOT NULL for required fields
- `NULL` means the value is not known. It does not mean zero

### Viewing Table Structure
```sql
-- Show all tables in current database
SHOW TABLES;

-- Describe table structure
DESC students;
-- OR
SHOW COLUMNS FROM students;
```

### Modifying Tables
```sql
-- Add new column
ALTER TABLE students ADD COLUMN phone VARCHAR(20);

-- Drop column
ALTER TABLE students DROP COLUMN phone;

-- Add default value (MySQL 8 needs the brackets around CURDATE())
ALTER TABLE students MODIFY COLUMN enrollment_date DATE DEFAULT (CURDATE());
```

### Deleting Tables
```sql
-- Deletes the table and all its data (irreversible!)
DROP TABLE IF EXISTS old_students;
```

### Show Warnings and Errors
These show the messages from the last command you ran:

```sql
SHOW WARNINGS;
SHOW ERRORS;
```

## 6. CRUD Operations

### Create (INSERT)
```sql
-- Insert single record
INSERT INTO students (first_name, last_name, age)
VALUES ('John', 'Doe', 20);

-- Insert multiple records
INSERT INTO students (first_name, last_name, age) VALUES
('Jane', 'Smith', 22),
('Mike', 'Johnson', 21),
('Sarah', 'Williams', 19);
```

### Read (SELECT)
```sql
-- Select all columns
SELECT * FROM students;

-- Select specific columns
SELECT first_name, last_name FROM students;

-- With WHERE clause
SELECT * FROM students WHERE age > 20;

-- With ORDER BY
SELECT * FROM students ORDER BY last_name ASC;

-- With LIMIT
SELECT * FROM students LIMIT 3;
```

### Update (UPDATE)
```sql
-- Update single record
UPDATE students SET age = 23 WHERE student_id = 1;

-- Update multiple records
UPDATE students SET enrollment_date = '2023-09-01' WHERE age < 21;
```

### Delete (DELETE)
```sql
-- Delete specific records
DELETE FROM students WHERE student_id = 3;

-- Delete all records (careful! remove the -- at the start to run it)
-- DELETE FROM students;
```

**Note:** With the sample data, the first command fails with a foreign key error, because student 3 has enrollments. This protects your data. Delete the enrollments first:

```sql
DELETE FROM enrollments WHERE student_id = 3;
DELETE FROM students WHERE student_id = 3;
```

## 7. Advanced Querying

### DISTINCT Clause
```sql
-- Get unique values
SELECT DISTINCT age FROM students;
```

### LIKE Operator
```sql
-- Pattern matching
SELECT * FROM students WHERE first_name LIKE 'J%';  -- Starts with J
SELECT * FROM students WHERE last_name LIKE '%son'; -- Ends with son
```

### Comparison and Logical Operators
Comparison operators (`>`, `<`, `=`, `!=`) compare values. Logical operators (`AND`, `OR`, `NOT`) combine conditions. The result is true or false.

```sql
SELECT * FROM students WHERE age > 25;
SELECT * FROM students WHERE age < 25;
SELECT * FROM students WHERE age != 25;
SELECT * FROM students WHERE age <= 25;
SELECT * FROM students WHERE age >= 20 and age <= 25;
SELECT * FROM students WHERE age < 20 or age > 25;
SELECT * FROM students WHERE age between 22 and 25;
SELECT * FROM students WHERE age not between 22 and 25;
SELECT * FROM students WHERE first_name = 'John' or first_name = 'Sarah';
SELECT * FROM students WHERE first_name IN ('John', 'Sarah');
```

### Aggregate Functions
```sql
-- Count records
SELECT COUNT(*) FROM students;

-- Calculate averages
SELECT AVG(age) FROM students;

-- Find minimum/maximum
SELECT MIN(age), MAX(age) FROM students;

-- Calculate sum
SELECT SUM(age) FROM students;
```

### GROUP BY
```sql
-- Group by age
SELECT age, COUNT(*) FROM students GROUP BY age;
```

### HAVING
`WHERE` filters rows before they are grouped. `HAVING` filters the groups.

```sql
-- Ages that at least 2 students have
SELECT age, COUNT(*) AS total
FROM students
GROUP BY age
HAVING COUNT(*) >= 2;
```

## 8. Constraints

### Primary Key
The primary key constraint uniquely identifies each record in a table.

```sql
CREATE TABLE courses (
    course_id INT NOT NULL AUTO_INCREMENT,
    course_name VARCHAR(100) NOT NULL,
    PRIMARY KEY (course_id)
);
```

### Foreign Key
A FOREIGN KEY is a key used to link two tables together. A FOREIGN KEY is a field (or collection of fields) in one table that refers to the PRIMARY KEY in another table.

```sql
CREATE TABLE enrollments (
    enrollment_id INT NOT NULL AUTO_INCREMENT,
    student_id INT,
    course_id INT,
    enrollment_date DATE,
    PRIMARY KEY (enrollment_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);
```

### AUTO_INCREMENT
Auto increment allows a unique number to be generated automatically when a new record is inserted into a table.

```sql
CREATE TABLE departments (
    department_id INT NOT NULL AUTO_INCREMENT,
    department_name VARCHAR(100) NOT NULL,
    PRIMARY KEY (department_id)
);

-- department_id is filled in automatically: 1, 2
INSERT INTO departments (department_name) VALUES ('Science'), ('History');
```

### NOT NULL Constraint
```sql
CREATE TABLE teachers (
    teacher_id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,  -- Cannot be NULL
    PRIMARY KEY (teacher_id)
);
```

### DEFAULT Constraint
```sql
CREATE TABLE attendance (
    record_id INT NOT NULL AUTO_INCREMENT,
    student_id INT,
    date DATE DEFAULT (CURDATE()),  -- Default to current date
    status VARCHAR(10) DEFAULT 'Present',
    PRIMARY KEY (record_id)
);
```

### UNIQUE Constraint
All values in the column must be different.

```sql
CREATE TABLE users (
    user_id INT NOT NULL AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL UNIQUE,  -- The same email cannot be added twice
    PRIMARY KEY (user_id)
);
```

### CHECK Constraint
The value must match a condition. MySQL checks it from version 8.0.16.

```sql
CREATE TABLE exam_results (
    result_id INT NOT NULL AUTO_INCREMENT,
    marks INT CHECK (marks BETWEEN 0 AND 100),
    PRIMARY KEY (result_id)
);
```

## 9. Joins

### INNER JOIN
The INNER JOIN keyword selects records that have matching values in both tables.

```sql
SELECT students.first_name, students.last_name, enrollments.enrollment_date
FROM students
INNER JOIN enrollments ON students.student_id = enrollments.student_id;
```

### LEFT JOIN
The LEFT JOIN keyword returns all records from left table (table1), and matched records from the right table (table2). The result is NULL from the right side, if there is no match.

```sql
SELECT students.first_name, courses.course_name
FROM students
LEFT JOIN enrollments ON students.student_id = enrollments.student_id
LEFT JOIN courses ON enrollments.course_id = courses.course_id;
```

### RIGHT JOIN
The RIGHT JOIN keyword returns all records from right table (table1), and matched records from the left table (table2). The result is NULL from the left side, if there is no match.

```sql
-- Number of students in each course, including courses without students
SELECT courses.course_name, COUNT(enrollments.student_id) AS total_students
FROM enrollments
RIGHT JOIN courses ON enrollments.course_id = courses.course_id
GROUP BY courses.course_id, courses.course_name;
```

## 10. Useful Functions

### String Functions
```sql
-- Concatenation
SELECT CONCAT(first_name, ' ', last_name) AS full_name FROM students;

-- Case conversion
SELECT UPPER(first_name), LOWER(last_name) FROM students;

-- Length
SELECT CHAR_LENGTH(first_name) FROM students;

-- Reverse
SELECT REVERSE(last_name) FROM students;
```

### Date Functions
```sql
-- Current date/time
SELECT CURDATE(), CURTIME(), NOW();

-- Date formatting
SELECT DATE_FORMAT(enrollment_date, '%W, %M %e %Y') FROM students;

-- Date arithmetic
SELECT DATE_ADD(enrollment_date, INTERVAL 1 MONTH) FROM students;
```

## 11. Indexes

An index helps MySQL find rows faster, like the index of a book. It also makes inserts and updates a little slower, so add indexes only to columns you often search or sort by. Primary keys, unique columns and foreign keys already have one.

```sql
-- Create an index
CREATE INDEX idx_last_name ON students (last_name);

-- Show the indexes of a table
SHOW INDEX FROM students;

-- Check whether a query uses the index (see the "key" column)
EXPLAIN SELECT * FROM students WHERE last_name = 'Smith';

-- Delete an index
DROP INDEX idx_last_name ON students;
```

## 12. Transactions

A transaction groups several commands, so that either all of them are saved or none. It works with InnoDB tables, the default in MySQL.

```sql
-- Save the changes
START TRANSACTION;
UPDATE students SET age = 21 WHERE student_id = 1;
UPDATE students SET age = 22 WHERE student_id = 2;
COMMIT;

-- Undo the changes
START TRANSACTION;
DELETE FROM enrollments WHERE student_id = 1;
ROLLBACK;  -- The enrollments are still there
```

Commands that change the structure, such as `CREATE TABLE` or `DROP TABLE`, cannot be rolled back.

## 13. Best Practices

1. **Naming Conventions**:
   - Use meaningful names (e.g., `student_id` instead of `sid`)
   - Be consistent with naming style (snake_case recommended)

2. **Security**:
   - Always use parameterized queries to prevent SQL injection
   - Limit user privileges (don't always use root)

3. **Performance**:
   - Add indexes to frequently queried columns
   - Normalize your database structure
   - Avoid SELECT * in production queries

4. **Maintenance**:
   - Document your database schema
   - Create regular backups
   - Use transactions for critical operations
