# 04-HTML-and-Forms

## Overview
Mix PHP with HTML and read data from every common form field.

## Learning Path

### 01-HTML-Integration/
- **01-embedding-php.php** — Print HTML, CSS and JavaScript from PHP
- **02-html-with-php.php** — Write PHP inside an HTML page

### 02-Form-Handling/
- **01-basic-form.html** — Basic HTML form
- **02-form-submission.php** — Read submitted data with $_GET, $_POST and $_REQUEST
- **03-text-field-form.html** — Text field
- **04-text-field-processing.php** — Read a text field
- **05-password-form.html** — Password field
- **06-password-processing.php** — Check a password; mix HTML and PHP in if/else
- **07-isset-validation.php** — Check whether a variable is set with isset()
- **08-checkbox-form.html** — Checkboxes
- **09-checkbox-processing.php** — Read checkboxes
- **10-radio-form.html** — Radio buttons
- **11-radio-processing.php** — Read a radio button
- **12-listbox-form.html** — Listbox with multiple selection
- **13-listbox-processing.php** — Loop over the selected values
- **14-textarea-form.html** — Textarea
- **15-textarea-processing.php** — Show line breaks with str_replace()
- **16-date-form.html** — Date input
- **17-date-processing.php** — Format a date with date() and strtotime()
- **18-file-upload-form.html** — File input and enctype
- **19-file-upload-processing.php** — Save an upload with $_FILES and move_uploaded_file()
- **20-multi-field-form.html** — Form with several fields
- **21-multi-field-processing.php** — Loop over all submitted data
- **22-same-page-form.php** — Show and process a form on the same page
- **23-username-validation.php** — Check the length of a username
- **24-practice-login-form.html** — Practice: login form
- **25-practice-login-processing.php** — Practice: process the login form
- **26-practice-same-page-date.php** — Practice: date form on the same page

## How to Run
- Use a web server, for example `php -S localhost:8000`. Forms do not work when you open the file directly.
- Open the `.html` form first. If you open a `-processing.php` file directly, PHP shows "Undefined array key" warnings because no data was sent.
- `images/` must be writable for `19-file-upload-processing.php`.

## Keep in Mind
These first examples print user input directly to stay simple. In a real page use `htmlspecialchars()`, as in `02-form-submission.php`, and check the type of an uploaded file, as in `12-Advanced-Features/02-Image-Upload`.

## Next Steps
- **05-Object-Oriented-Programming/** — Structure code with classes
- **07-Form-Processing/** — Validation and image upload
