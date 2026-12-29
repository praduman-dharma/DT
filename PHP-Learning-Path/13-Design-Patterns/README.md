# 13-Design-Patterns

## Overview
See how a larger application is organized.

## Learning Path

### 01-MVC-Pattern/ (open `02-view.php`)
- **01-model.php** — Model: talks to the database
- **02-view.php** — View: the form
- **03-controller.php** — Controller: connects view and model

### 02-Login-System/ (open `04-index.php`)
- **01-database-connection.php** — Database connection
- **02-functions.php** — Shared functions: role check, create, update, delete, image upload
- **03-create-account.php** — Admin creates an account
- **04-index.php** — Login with password_verify()
- **05-user.php** — Start page for a user
- **06-new-account.php** — Visitor creates an account
- **07-user-insert.php** — Saves the form of 06
- **08-admin.php** — Admin list: edit and delete accounts
- **09-manager.php** — Manager list: edit accounts
- **10-user-data.php** — User sees the own data
- **11-update.php** — Admin edits an account
- **12-update-manager.php** — Manager edits an account
- **13-upload.php** — Saves the form of 03
- **14-backup-update.php** — Older version of 11 without functions, for comparison

## Before You Start
Import [`setup.sql`](../setup.sql) once. It creates the databases and tables:

```bash
mysql -u root -p < setup.sql
```

`uploads/` must be writable by the web server.

## Practice Accounts
`setup.sql` creates these accounts when the `form` table is empty. Use them only on your own computer.

| Email | Password | Role |
|---|---|---|
| `admin@example.com` | `Admin@123` | admin |
| `manager@example.com` | `Manager@123` | manager |
| `user@example.com` | `User@123` | user |

## If You Already Have a `form` Table
Older versions of this example stored plain-text passwords. Those accounts can no longer log in. Make the column long enough, then create a hash and save it for each account:

```sql
ALTER TABLE dt.form MODIFY pass VARCHAR(255) NOT NULL;
```

```bash
php -r 'echo password_hash("NewPassword", PASSWORD_DEFAULT), "\n";'
```

```sql
UPDATE dt.form SET pass = 'paste the hash here' WHERE email = 'you@example.com';
```

## Security Points to Study
- Passwords: `password_hash()` and `password_verify()`
- Prepared statements for every query with user input
- `requireRole()` at the top of each protected page
- The role is set on the server and never read from the form

A real application also needs CSRF protection and a limit on login attempts.

## Next Steps
- **14-AJAX/** — Send forms without reloading the page
- **15-REST-API/** — Build an API
