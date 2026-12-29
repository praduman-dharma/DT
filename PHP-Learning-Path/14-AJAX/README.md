# 14-AJAX

## Overview
Send data to the server without reloading the page.

## Learning Path

### 01-Basic-AJAX/Form/
- **01-form.php** — Send form data with jQuery $.ajax()
- **02-submit.php** — Receives the request and connects to the database

## Before You Start
Import [`setup.sql`](../setup.sql) once. It creates the databases and tables:

```bash
mysql -u root -p < setup.sql
```

Open `01-form.php`, submit the form and look at the answer in the browser console (F12). The page needs internet access to load jQuery and Bootstrap.

## Practice Exercise
Save the data in the `students` table in `02-submit.php`. Use a prepared statement, as in `09-Database-Integration/02-Database-Basics/03-insert-advanced.php`.

## Next Steps
- **15-REST-API/** — Build an API that JavaScript can call
