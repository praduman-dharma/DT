# 09-Database-Integration

## Overview
Master database operations with MySQL/MariaDB. Learn to store, retrieve, update, and delete data - the foundation of web applications.

## Learning Path

### 01-Database-Basics/
Start with fundamental database operations.

- **01-connection.php** — Connect to MySQL database
- **02-basic-insert.php** — Insert single records
- **03-insert-advanced.php** — Complex insertions
- **04-insert-and-retrieve.php** — Insert and read back data

### 02-CRUD-Operations/
Master Create, Read, Update, Delete operations.

- **01-delete-basic.php** — Delete records
- **02-delete-advanced.php** — Conditional deletion
- **03-update-basic.php** — Update single records
- **04-update-advanced.php** — Complex updates
- **05-backup-restore.php** — Data backup operations
- **06-crud-operations.php** — Complete CRUD example
- **07-crud-complete.php** — Full CRUD implementation
- **08-crud-advanced.php** — Advanced patterns
- **09-update-operations.php** — Update techniques

### 03-Database-Scripts/
Set up and initialize databases.

- **01-create-database.php** — Create databases programmatically

### 04-Table-Management/
Create and manage tables.

- **01-create-table.php** — Define table structure
- **02-practice-exercises.php** — Practical exercises

## Key Concepts

- **Databases**: Collections of related tables
- **Tables**: Organized data with rows and columns
- **Rows**: Individual records
- **Columns**: Data fields with types
- **Primary Key**: Unique identifier for each row
- **Foreign Key**: Link between tables

## Database Design

```php
// Create a users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

// Create a posts table with foreign key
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

// Execute query
$result = $conn->query($sql);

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
