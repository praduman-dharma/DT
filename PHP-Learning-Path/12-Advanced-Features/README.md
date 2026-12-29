# 12-Advanced-Features

## Overview
Small applications that combine classes, databases and file uploads.

## Learning Path

### 01-OOP-CRUD/
- **01-database.php** — Database class with create, read, update and delete methods
- **02-index.php** — Create a record
- **03-delete.php** — Delete a record
- **04-update.php** — Update a record
- **05-view.php** — List all records

### 02-Image-Upload/
- **01-database-connection.php** — Database connection
- **02-index.php** — Upload form
- **03-upload.php** — Check and save the image
- **04-view.php** — Show the uploaded images

### 03-CRUD-with-Image/
- **01-database-connection.php** — Database connection
- **02-index.php** — Form with an image field
- **03-upload.php** — Save the image and the row
- **04-view.php** — List and delete rows
- **05-update.php** — Edit a row and replace its image
- **06-update-text-only.php** — Edit a row and keep its image

## Before You Start
Import [`setup.sql`](../setup.sql) once. It creates the databases and tables:

```bash
mysql -u root -p < setup.sql
```

The `uploads/` folders must be writable by the web server. Start each application with its `02-index.php`.

## Next Steps
- **13-Design-Patterns/** — MVC and a complete login system
