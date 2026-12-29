# 09-Database-Integration

## Overview
Master database operations with MySQL/MariaDB. Learn to store, retrieve, update, and delete data - the foundation of web applications.

## Before You Start
Import [`setup.sql`](../setup.sql) once. It creates the databases and tables:

```bash
mysql -u root -p < setup.sql
```

On PHP 8.1 and later a failed query stops the script with an exception, so messages such as "Unable to insert" in an `else` block appear only on older versions.

## Learning Path

### 01-Database-Setup/
- **01-create-database.php** — Create a database
- **02-create-table.php** — Create a table

### 02-Database-Basics/
- **01-connection.php** — Connect to the database and read rows
- **02-basic-insert.php** — Insert a fixed row
- **03-insert-advanced.php** — Insert form data with a prepared statement
- **04-insert-and-retrieve.php** — Insert and show data on one page
- **05-practice-select.php** — Practice: select data

### 03-CRUD-Operations/
- **01-delete-basic.php** — Delete a fixed row
- **02-delete-advanced.php** — Delete with a button in each row
- **03-update-basic.php** — Update a fixed row
- **04-update-advanced.php** — Edit a row in a form
- **05-insert-and-delete.php** — Insert and delete on one page (first version)
- **06-crud-operations.php** — Insert and delete on one page (cleaned up)
- **07-crud-complete.php** — Update and delete on one page
- **08-crud-advanced.php** — Full CRUD, with editing on a separate page
- **09-update-operations.php** — Edit page for 08-crud-advanced.php

## Key Concepts

- **Databases**: Collections of related tables
- **Tables**: Organized data with rows and columns
- **Rows**: Individual records
- **Columns**: Data fields with types
- **Primary Key**: Unique identifier for each row
- **Foreign Key**: Link between tables

## Database Design

```sql
-- Create a users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create a posts table with foreign key
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255),
    content TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

## CRUD Operations

```php
// CREATE
$sql = "INSERT INTO users (name, email) VALUES ('John', 'john@example.com')";

// READ
$sql = "SELECT * FROM users WHERE id = 1";

// UPDATE
$sql = "UPDATE users SET name = 'Jane' WHERE id = 1";

// DELETE
$sql = "DELETE FROM users WHERE id = 1";
```

## Learning Tips

1. ✅ Understand data types (INT, VARCHAR, DATE, etc.)
2. ✅ Design tables before writing code
3. ✅ Always validate user input before queries
4. ✅ Use prepared statements to prevent SQL injection
5. ✅ Test all operations thoroughly

## Common Patterns

```php
// Connect to database
$conn = new mysqli("localhost", "user", "password", "database");

// Query without user input
$result = $conn->query("SELECT * FROM users");

// Query with user input: always a prepared statement
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();

// Fetch results
while ($row = $result->fetch_assoc()) {
    echo $row['name'];
}

// Close connection
$conn->close();
```

## SQL Basics

- **SELECT** — Retrieve data
- **INSERT** — Add new records
- **UPDATE** — Modify existing records
- **DELETE** — Remove records
- **WHERE** — Filter conditions
- **JOIN** — Combine tables
- **ORDER BY** — Sort results
- **LIMIT** — Limit results

## Best Practices

- ✅ Use prepared statements
- ✅ Validate all input
- ✅ Never concatenate user input into queries
- ✅ Use proper data types
- ✅ Index frequently searched columns
- ✅ Use transactions for multiple related operations
- ✅ Keep connections open briefly

## Practice Exercises

- Create a users table and perform CRUD operations
- Build a blog system with posts and authors
- Create relationships between multiple tables
- Practice complex queries with JOINs
- Build a complete data management application

## Next Steps

After completing this module, you're ready for:
- **12-Advanced-Features/** — Build OOP database classes
- **13-Design-Patterns/** — Implement MVC with databases
- **15-REST-API/** — Build API endpoints with databases

## Time Estimate
4-5 hours of practical work
