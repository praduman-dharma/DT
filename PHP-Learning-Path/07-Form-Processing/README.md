# 07-Form-Processing

## Overview
Process forms, upload files and validate input on the server.

## Learning Path

### 01-Basic-Forms/
- **01-form-template.html** — Registration form with username and password
- **02-basic-form.php** — Check the submitted password
- **03-checkbox-form.html** — Checkboxes
- **04-checkbox-processing.php** — Read checkboxes
- **05-isset-validation.php** — Check whether a variable is set with isset()
- **06-radio-form.html** — Radio buttons
- **07-radio-processing.php** — Read a radio button
- **08-multi-field-form.html** — Form with several fields and a listbox
- **09-multi-field-processing.php** — Loop over all submitted data
- **10-same-page-form.php** — Show and process a form on the same page
- **11-user-registration.php** — Registration with accepted terms

### 02-File-Upload/
- **01-file-upload-form.html** — File upload form
- **02-file-upload.php** — Save the uploaded file
- **03-image-upload.php** — Upload an image on the same page

### 03-Form-Validation/
- **01-registration-form.php** — Registration form with different input types
- **02-registration-processing.php** — Read the registration form
- **03-email-validation.php** — Validate an email with filter_var()
- **04-form-validation.php** — Validate name, email and password (regex)
- **05-registration-validation.php** — Validate every field of a registration form
- **06-registration-with-cookies.php** — Same form, values stored in cookies
- **style.css** — Styles for 05 and 06

## Tips
1. Always validate on the server. Checks in the browser can be skipped.
2. Escape user input with `htmlspecialchars()` before you print it.
3. `setcookie()` must run before any output, and the cookie is available in `$_COOKIE` only on the next request.
4. `images/` must be writable for the upload examples.

## Next Steps
- **09-Database-Integration/** — Save form data in a database
- **12-Advanced-Features/** — Image upload with a database
