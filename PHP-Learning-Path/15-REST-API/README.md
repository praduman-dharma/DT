# PHP REST API for Student Records

This project demonstrates a simple PHP-based REST API for managing student records using a MySQL database. It includes endpoints for CRUD operations and searching students.

---

## API Endpoints

### 1. Fetch All Students
**File:** `02-fetch-all.php`  
**Method:** `GET`  
**Description:** Returns all student records from the database.

#### Example Response:
```json
[
  {
    "id": "1",
    "student_name": "John Doe",
    "age": 22,
    "city": "Delhi"
  },
  ...
]
````

---

### 2. Fetch Single Student

**File:** `03-fetch-single.php`
**Method:** `POST`
**Body:**

```json
{
  "sid": "2"
}
```

**Description:** Fetches a single student record based on the ID.

---

### 3. Insert Student

**File:** `04-insert.php`
**Method:** `POST`
**Body:**

```json
{
  "sname": "Manoj Kumar",
  "sage": 25,
  "scity": "Bhopal"
}
```

**Description:** Inserts a new student record into the database.

---

### 4. Update Student

**File:** `05-update.php`
**Method:** `PUT`
**Body:**

```json
{
  "sid": "2",
  "sname": "Updated Name",
  "sage": 26,
  "scity": "Mumbai"
}
```

**Description:** Updates a student record by ID.

---

### 5. Delete Student

**File:** `06-delete.php`
**Method:** `DELETE`
**Body:**

```json
{
  "sid": "2"
}
```

**Description:** Deletes a student record after validation.

---

### 6. Search Student

**File:** `07-search.php`
**Method:** `GET`
**URL Format:**

```
http://localhost/PHP-Learning-Path/15-REST-API/07-search.php?search=manoj
```

**Description:** Searches student records based on name using the `LIKE` clause.

---

## Configuration

Ensure `01-config.php` is configured to connect to your MySQL database:

```php
<?php
$conn = mysqli_connect("localhost", "root", "", "test") or die("Connection failed");
?>
```

---

## Tools Used

* **PHP (Core)**
* **MySQL**
* **Postman** (For testing)
* **JSON** (Data format)

---

## How to Use

1. Start your local server (e.g., XAMPP).
2. Import `setup.sql` from the `PHP-Learning-Path` folder. It creates the `test` database and the `students` table.
3. Place the project folder inside your `htdocs`.
4. Use **Postman** to test the API with correct method and URL.
5. Modify and expand as needed for learning or production use.

---

## Project Structure

```text
15-REST-API/
├── 01-config.php
├── 02-fetch-all.php
├── 03-fetch-single.php
├── 04-insert.php
├── 05-update.php
├── 06-delete.php
└── 07-search.php
```

---
