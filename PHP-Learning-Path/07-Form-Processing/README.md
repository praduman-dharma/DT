# 07-Form-Processing

## Overview
Validate form input on the server and upload images.

Learn first how to read each form field and save an uploaded file in `04-HTML-and-Forms/02-Form-Handling`.

## Learning Path

### 01-Form-Validation/
- **01-registration-form.php** — Registration form with different input types
- **02-registration-processing.php** — Read the registration form
- **03-user-registration.php** — Registration with accepted terms
- **04-email-validation.php** — Validate an email with filter_var()
- **05-form-validation.php** — Validate name, email and password (regex)
- **06-registration-validation.php** — Validate every field of a registration form
- **07-registration-with-cookies.php** — Same form, values stored in cookies
- **style.css** — Styles for 06 and 07

### 02-Image-Upload/
- **01-image-upload.php** — Upload an image and show it on the same page

## Tips
1. Always validate on the server. Checks in the browser can be skipped.
2. Escape user input with `htmlspecialchars()` before you print it.
3. `setcookie()` must run before any output, and the cookie is available in `$_COOKIE` only on the next request.
4. `02-Image-Upload/images/` must be writable for the upload example.

## Next Steps
- **09-Database-Integration/** — Save form data in a database
- **12-Advanced-Features/** — Image upload with a database
