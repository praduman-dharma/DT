# Complete File Index & Navigation Guide

This document provides a quick reference to every file in the PHP-Learning-Path with descriptions of what each file teaches.

---

## 01-Fundamentals

### ✅ Start Here - Beginner Concepts

#### 01-Getting-Started/
```
01-hello-world.php
  PURPOSE: Your first PHP script
  TEACHES: Basic PHP syntax, <?php ?> tags
  OUTPUT: Hello World message
  NEXT: Move to 02-Variables-and-Data-Types/
```

#### 02-Variables-and-Data-Types/
```
01-variables-basics.php
  PURPOSE: Understand variable declaration and usage
  TEACHES: $variable, assignment, variable naming
  NEXT: 02-string-data-type.php

02-string-data-type.php
  PURPOSE: Work with string data type
  TEACHES: String literals, quotes, string values
  NEXT: 03-constants.php

03-constants.php
  PURPOSE: Define and use constants
  TEACHES: const keyword, define(), constant values
  NEXT: 04-string-operations.php

04-string-operations.php
  PURPOSE: String concatenation and manipulation
  TEACHES: . operator, string concatenation, substr, strlen
  NEXT: 05-escape-sequences.php

05-escape-sequences.php
  PURPOSE: Special characters and escape codes
  TEACHES: \n, \t, \\, \", escape sequences
  NEXT: 06-string-functions.php

06-string-functions.php
  PURPOSE: Built-in string functions
  TEACHES: strtoupper, strtolower, trim, str_replace, strpos
  NEXT: Move to 03-Output-Methods/
```

#### 03-Output-Methods/
```
01-echo-basics.php
  PURPOSE: Echo construct basics
  TEACHES: echo, print output, variables in output
  NEXT: 02-echo-advanced.php

02-echo-advanced.php
  PURPOSE: Advanced echo usage
  TEACHES: Multiple parameters, shorthand echo
  NEXT: 03-heredoc-syntax.php

03-heredoc-syntax.php
  PURPOSE: Heredoc and Nowdoc syntax
  TEACHES: <<<EOT syntax, multi-line strings
  NEXT: Move to 04-Operators/
```

#### 04-Operators/
```
01-arithmetic-operators.php
  PURPOSE: Arithmetic operators (+, -, *, /, %, **)
  TEACHES: Basic numeric calculations
  NEXT: 02-assignment-operators.php

02-assignment-operators.php
  PURPOSE: Assign values and update variables
  TEACHES: Assignment and compound assignment operators
  NEXT: 03-comparison-operators.php

03-comparison-operators.php
  PURPOSE: Compare values
  TEACHES: Loose/strict equality, inequality, and spaceship comparisons
  NEXT: 04-logical-operators.php

04-logical-operators.php
  PURPOSE: Combine and invert boolean conditions
  TEACHES: &&, ||, !, and, or, xor
  NEXT: 05-increment-decrement-operators.php

05-increment-decrement-operators.php
  PURPOSE: Change a numeric value by one
  TEACHES: Prefix and postfix increment/decrement
  NEXT: 06-string-operators.php

06-string-operators.php
  PURPOSE: Combine strings
  TEACHES: Concatenation (.) and concatenation assignment (.=)
  NEXT: Move to 05-Control-Flow/
```

#### 05-Control-Flow/
```
01-if-statement.php
  PURPOSE: If statement basics
  TEACHES: if() condition, boolean expressions
  NEXT: 02-if-else-statement.php

02-if-else-statement.php
  PURPOSE: If-else branching
  TEACHES: if/else logic, two paths
  NEXT: 03-if-elseif-statement.php

03-if-elseif-statement.php
  PURPOSE: Multiple conditions with elseif
  TEACHES: if/elseif/else chains, multiple conditions
  NEXT: 04-ternary-conditional.php

04-ternary-conditional.php
  PURPOSE: Ternary conditional operator
  TEACHES: ? : shorthand, condition ? true : false
  NEXT: 05-switch-statement.php

05-switch-statement.php
  PURPOSE: Switch statement for multiple cases
  TEACHES: switch/case, break, default
  NEXT: Continue with 06-Math-Functions/
```

#### 06-Math-Functions/
```
01-math-functions.php
  PURPOSE: Apply common math functions
  TEACHES: sqrt, abs, round, pow
  NEXT: COMPLETE FUNDAMENTALS! → Move to 02-Loops-and-Arrays/
```

---

## 02-Loops-and-Arrays

### 🔄 Iteration & Data Structures

#### 01-Loops/
```
01-while-loop.php
  PURPOSE: While loop execution
  TEACHES: while condition, loop continuation
  NEXT: 02-do-while-loop.php

02-do-while-loop.php
  PURPOSE: Do-while loop (executes at least once)
  TEACHES: do/while, execute before check
  NEXT: 03-for-loop.php

03-for-loop.php
  PURPOSE: Traditional for loop
  TEACHES: for(init; condition; increment), loop counter
  NEXT: 04-break-continue.php

04-break-continue.php
  PURPOSE: Break and continue statements
  TEACHES: break statement, continue statement, loop control
  NEXT: 05-foreach-loop.php

05-foreach-loop.php
  PURPOSE: Foreach loop for iterating collections
  TEACHES: foreach array iteration, key => value
  NEXT: Move to 02-Arrays/
```

#### 02-Arrays/
```
01-indexed-arrays.php
  PURPOSE: Indexed arrays with numeric keys
  TEACHES: $array = [], numeric indices, [0], [1], etc.
  NEXT: 02-array-functions.php

02-array-functions.php
  PURPOSE: Create, change and copy arrays
  TEACHES: array(), changing elements, unset(), copying an array
  NEXT: 03-associative-arrays.php

03-associative-arrays.php
  PURPOSE: Associative arrays with string keys
  TEACHES: ["key" => "value"], named access
  NEXT: 04-count-function.php

04-count-function.php
  PURPOSE: Count array elements
  TEACHES: count() function, sizeof()
  NEXT: 05-array-iteration.php

05-array-iteration.php
  PURPOSE: Looping through arrays
  TEACHES: foreach with arrays, iterating elements
  NEXT: 06-array-key-functions.php

06-array-key-functions.php
  PURPOSE: Array key and value functions
  TEACHES: array_keys(), array_values(), in_array()
  NEXT: 07-print-r-function.php

07-print-r-function.php
  PURPOSE: Debug arrays with print_r
  TEACHES: print_r() debugging, var_dump()
  NEXT: 08-array-operators.php

08-array-operators.php
  PURPOSE: Array operators (union, etc.)
  TEACHES: + operator, comparison, array operations
  NEXT: 09-multidimensional-arrays.php

09-multidimensional-arrays.php
  PURPOSE: Multidimensional arrays (arrays of arrays)
  TEACHES: $array["key"]["subkey"], nested arrays
  NEXT: 10-multidimensional-iteration.php

10-multidimensional-iteration.php
  PURPOSE: Looping through nested arrays
  TEACHES: Nested foreach loops, complex iteration
  NEXT: 11-double-arrow-operator.php

11-double-arrow-operator.php
  PURPOSE: The => operator in arrays
  TEACHES: Linking a key to a value
  NEXT: COMPLETE ARRAYS! → Move to 03-Functions/
```

---

## 03-Functions

### 📦 Code Organization & Reusability

#### 01-Basic-Functions/
```
01-function-definition.php
  PURPOSE: Define and call functions
  TEACHES: function keyword, call syntax, execution
  NEXT: 02-return-statement.php

02-return-statement.php
  PURPOSE: Return values from functions
  TEACHES: return keyword, function output
  NEXT: 03-passing-parameters.php

03-passing-parameters.php
  PURPOSE: Function parameters and arguments
  TEACHES: function($param), argument passing
  NEXT: 04-passing-arrays.php

04-passing-arrays.php
  PURPOSE: Pass arrays as parameters
  TEACHES: Pass arrays to functions, modify arrays
  NEXT: Move to 02-Advanced-Functions/
```

#### 02-Advanced-Functions/
```
01-anonymous-functions.php
  PURPOSE: Closures and anonymous functions
  TEACHES: function() {}, $func = function() {}
  NEXT: 02-arrow-functions.php

02-arrow-functions.php
  PURPOSE: Arrow function syntax (PHP 7.4+)
  TEACHES: fn() =>, short closure syntax
  NEXT: 03-recursive-functions.php

03-recursive-functions.php
  PURPOSE: Functions calling themselves
  TEACHES: Recursion, factorial, base case
  NEXT: 04-variable-functions.php

04-variable-functions.php
  PURPOSE: Dynamic function calls
  TEACHES: $func = "function_name"; $func();
  NEXT: 05-nested-functions.php

05-nested-functions.php
  PURPOSE: Functions within functions
  TEACHES: Inner function scope, function nesting
  NEXT: Move to 03-Scope-and-Globals/
```

#### 03-Scope-and-Globals/
```
01-variable-scope.php
  PURPOSE: Local and global variable scope
  TEACHES: Local scope, global scope, variable visibility
  NEXT: 02-super-globals.php

02-super-globals.php
  PURPOSE: $_GET, $_POST, $_SERVER, etc.
  TEACHES: Super global variables, $_GET, $_POST, $_REQUEST
  NEXT: 03-conditional-functions.php

03-conditional-functions.php
  PURPOSE: Conditionally defined functions
  TEACHES: if-defined functions, conditional logic
  NEXT: COMPLETE FUNCTIONS! → Move to 04-HTML-and-Forms/
```

---

## 04-HTML-and-Forms

### 🌐 Web Integration

#### 01-HTML-Integration/
```
01-embedding-php.php
  PURPOSE: Embedding PHP in HTML
  TEACHES: Mix HTML and PHP, output HTML
  NEXT: 02-html-with-php.php

02-html-with-php.php
  PURPOSE: HTML with PHP code
  TEACHES: Generate HTML with PHP
  NEXT: Move to 02-Form-Handling/
```

#### 02-Form-Handling/ (26 files)
Open the `.html` form first. It sends its data to the `.php` file that follows it.

```
01-basic-form.html
  TEACHES: Basic HTML form
02-form-submission.php
  TEACHES: Read submitted data with $_GET, $_POST and $_REQUEST
03-text-field-form.html
  TEACHES: Text field
04-text-field-processing.php
  TEACHES: Read a text field
05-password-form.html
  TEACHES: Password field
06-password-processing.php
  TEACHES: Check a password; mix HTML and PHP in if/else
07-isset-validation.php
  TEACHES: Check whether a variable is set with isset()
08-checkbox-form.html
  TEACHES: Checkboxes
09-checkbox-processing.php
  TEACHES: Read checkboxes
10-radio-form.html
  TEACHES: Radio buttons
11-radio-processing.php
  TEACHES: Read a radio button
12-listbox-form.html
  TEACHES: Listbox with multiple selection
13-listbox-processing.php
  TEACHES: Loop over the selected values
14-textarea-form.html
  TEACHES: Textarea
15-textarea-processing.php
  TEACHES: Show line breaks with str_replace()
16-date-form.html
  TEACHES: Date input
17-date-processing.php
  TEACHES: Format a date with date() and strtotime()
18-file-upload-form.html
  TEACHES: File input and enctype
19-file-upload-processing.php
  TEACHES: Save an upload with $_FILES and move_uploaded_file()
20-multi-field-form.html
  TEACHES: Form with several fields
21-multi-field-processing.php
  TEACHES: Loop over all submitted data
22-same-page-form.php
  TEACHES: Show and process a form on the same page
23-username-validation.php
  TEACHES: Check the length of a username
24-practice-login-form.html
  TEACHES: Practice: login form
25-practice-login-processing.php
  TEACHES: Practice: process the login form
26-practice-same-page-date.php
  TEACHES: Practice: date form on the same page
```

---

## 05-Object-Oriented-Programming

### 🏗️ Professional Code Structure

#### 01-OOP-Basics/
```
01-classes-and-objects.php
  PURPOSE: Define and use classes
  TEACHES: class keyword, new keyword, instantiation
  NEXT: 02-this-keyword.php

02-this-keyword.php
  PURPOSE: Reference $this in classes
  TEACHES: $this->property, $this->method()
  NEXT: 03-constructors.php

03-constructors.php
  PURPOSE: Constructor methods (__construct)
  TEACHES: __construct(), initialization
  NEXT: 04-destructors.php

04-destructors.php
  PURPOSE: Destructor methods (__destruct)
  TEACHES: __destruct(), cleanup
  NEXT: 05-getters-and-setters.php

05-getters-and-setters.php
  TEACHES: Set and read properties through methods; instanceof
06-constructor-with-properties.php
  TEACHES: Set several properties in the constructor
07-destructor-order.php
  TEACHES: See when the destructor runs
```

#### 02-Inheritance/
```
01-inheritance-basics.php
  PURPOSE: Extend parent classes
  TEACHES: extends keyword, parent classes, inheritance
  NEXT: 02-multiple-child-classes.php

02-multiple-child-classes.php
  TEACHES: Several child classes of one parent
03-parent-constructor.php
  TEACHES: Call the parent constructor with parent::__construct()
```

#### 03-Access-Modifiers/
```
01-public-modifier.php
  PURPOSE: Public access modifier
  TEACHES: public keyword, accessible everywhere
  NEXT: 02-private-modifier.php

02-private-modifier.php
  PURPOSE: Private access modifier
  TEACHES: private keyword, encapsulation
  NEXT: 03-protected-modifier.php

03-protected-modifier.php
  PURPOSE: Protected access modifier
  TEACHES: protected keyword, inheritance access
  NEXT: 04-private-constructor.php

04-private-constructor.php
  TEACHES: A private constructor blocks "new" from outside
```

#### 04-Advanced-OOP/ (11 files)
```
01-static-members.php
  PURPOSE: Static properties and methods
  TEACHES: static keyword, class-level variables
  NEXT: 02-abstract-classes.php

02-abstract-classes.php
  PURPOSE: Abstract classes
  TEACHES: abstract class, abstract methods
  NEXT: 03-class-constants.php

03-class-constants.php
  PURPOSE: Class constants
  TEACHES: const keyword in classes
  NEXT: 04-interfaces-basics.php
  TEACHES: interface keyword, contract definition
05-interfaces-implementation.php
  TEACHES: Implement one interface
06-interfaces-advanced.php
  TEACHES: Implement several interfaces
07-interfaces-multiple.php
  TEACHES: extends and implements together
08-interfaces-complete.php
  TEACHES: extends with several interfaces

09-method-overriding.php
  PURPOSE: Override parent methods
  TEACHES: Override parent methods, polymorphism
  NEXT: 10-final-classes-methods.php

10-final-classes-methods.php
  PURPOSE: Final classes and methods
  TEACHES: final keyword, prevent overriding
  NEXT: 11-static-with-inheritance.php

11-static-with-inheritance.php
  TEACHES: Use a static property of the parent class
```

#### 05-File-Inclusion/
```
01-include-require.php
  PURPOSE: Include and require statements
  TEACHES: include, require, file inclusion
  NEXT: 02-header-file.php

02-header-file.php
  PURPOSE: Common header file (included in other pages)
  TEACHES: Reusable header content
  RELATIONSHIP: Used by include/require statements
  NEXT: 03-footer-file.php

03-footer-file.php
  PURPOSE: Common footer file (included in other pages)
  TEACHES: Reusable footer content
  RELATIONSHIP: Used by include/require statements
  NEXT: 04-include-once.php

04-include-once.php
  PURPOSE: Include once to prevent duplicates
  TEACHES: include_once, require_once, prevent re-inclusion
  NEXT: COMPLETE OOP! → Move to 06-File-Handling/
```

---

## 06-File-Handling

### 📁 File I/O Operations

```
01-open-file.php
  PURPOSE: Open files
  TEACHES: fopen(), file modes (r, w, a)
  NEXT: 02-read-file.php

02-read-file.php
  PURPOSE: Read file contents
  TEACHES: fread(), fgets(), file_get_contents()
  NEXT: 03-read-demo.php

03-read-demo.php
  PURPOSE: Read file demonstration
  TEACHES: Practical file reading examples
  NEXT: 04-close-file.php

04-close-file.php
  PURPOSE: Close file properly
  TEACHES: fclose(), resource cleanup
  NEXT: 05-write-file.php

05-write-file.php
  PURPOSE: Write to files
  TEACHES: fwrite(), file_put_contents(), append
  NEXT: COMPLETE FILE HANDLING! → Move to 07-Form-Processing/

sample-files/ folder
  Contains: myfile.txt, Paragraph.txt, target.txt, testfile.txt, Text.txt
  PURPOSE: Data files for reading/writing demonstrations
```

---

## 07-Form-Processing

### 📝 Advanced Form Handling

#### 01-Basic-Forms/
```
01-form-template.html
  TEACHES: Registration form with username and password
02-basic-form.php
  TEACHES: Check the submitted password
03-checkbox-form.html
  TEACHES: Checkboxes
04-checkbox-processing.php
  TEACHES: Read checkboxes
05-isset-validation.php
  TEACHES: Check whether a variable is set with isset()
06-radio-form.html
  TEACHES: Radio buttons
07-radio-processing.php
  TEACHES: Read a radio button
08-multi-field-form.html
  TEACHES: Form with several fields and a listbox
09-multi-field-processing.php
  TEACHES: Loop over all submitted data
10-same-page-form.php
  TEACHES: Show and process a form on the same page
11-user-registration.php
  TEACHES: Registration with accepted terms
```

#### 02-File-Upload/
```
01-file-upload-form.html
  TEACHES: File upload form
02-file-upload.php
  TEACHES: Save the uploaded file
03-image-upload.php
  TEACHES: Upload an image on the same page
```

#### 03-Form-Validation/
```
01-registration-form.php
  TEACHES: Registration form with different input types
02-registration-processing.php
  TEACHES: Read the registration form
03-email-validation.php
  TEACHES: Validate an email with filter_var()
04-form-validation.php
  TEACHES: Validate name, email and password (regex)
05-registration-validation.php
  TEACHES: Validate every field of a registration form
06-registration-with-cookies.php
  TEACHES: Same form, values stored in cookies
style.css
  TEACHES: Styles for 05 and 06
```

---

## 08-Regular-Expressions

### 🔍 Pattern Matching

```
01-regex-basics.php
  PURPOSE: Regular expression fundamentals
  TEACHES: preg_match(), preg_replace(), regex patterns
```

---

## 09-Database-Integration

### 💾 MySQL/MariaDB Integration

Import `setup.sql` first. It creates the databases and tables.

#### 01-Database-Setup/
```
01-create-database.php
  TEACHES: Create a database
02-create-table.php
  TEACHES: Create a table
```

#### 02-Database-Basics/
```
01-connection.php
  TEACHES: Connect to the database and read rows
02-basic-insert.php
  TEACHES: Insert a fixed row
03-insert-advanced.php
  TEACHES: Insert form data with a prepared statement
04-insert-and-retrieve.php
  TEACHES: Insert and show data on one page
05-practice-select.php
  TEACHES: Practice: select data
```

#### 03-CRUD-Operations/
```
01-delete-basic.php
  TEACHES: Delete a fixed row
02-delete-advanced.php
  TEACHES: Delete with a button in each row
03-update-basic.php
  TEACHES: Update a fixed row
04-update-advanced.php
  TEACHES: Edit a row in a form
05-insert-and-delete.php
  TEACHES: Insert and delete on one page (first version)
06-crud-operations.php
  TEACHES: Insert and delete on one page (cleaned up)
07-crud-complete.php
  TEACHES: Update and delete on one page
08-crud-advanced.php
  TEACHES: Full CRUD, with editing on a separate page
09-update-operations.php
  TEACHES: Edit page for 08-crud-advanced.php
```

---

## 10-Sessions-and-Cookies

### 🔐 User State Management

#### 01-Cookies/
```
01-setting-cookies.php
  PURPOSE: Set cookies
  TEACHES: setcookie(), cookie values
  NEXT: 02-working-with-cookies.php

02-working-with-cookies.php
  PURPOSE: Work with cookies
  TEACHES: $_COOKIE, delete cookies
  NEXT: Move to 02-Sessions/
```

#### 02-Sessions/
```
01-session-start.php
  PURPOSE: Start sessions
  TEACHES: session_start(), $_SESSION initialization
  NEXT: 02-storing-session-data.php

02-storing-session-data.php
  PURPOSE: Store session data
  TEACHES: $_SESSION["key"] = value
  NEXT: 03-accessing-sessions.php

03-accessing-sessions.php
  PURPOSE: Access session data
  TEACHES: Read session variables
  NEXT: 04-destroying-sessions.php

04-destroying-sessions.php
  PURPOSE: Destroy sessions
  TEACHES: session_destroy(), logout
  NEXT: Login/ folder

Login/ folder (3 files)
  01-login.php - Login form/handler
  02-homepage.php - Session-protected page
  03-logout.php - Logout handler
  TEACHES: Complete login system using sessions
  NEXT: COMPLETE SESSIONS! → Move to 11-Email-Functionality/
```

---

## 11-Email-Functionality

### 📧 Send Emails from PHP

```
01-basic-email.php
  TEACHES: Send a simple email with mail()
02-email-with-headers.php
  TEACHES: Add From and CC headers; how to send HTML
03-email-status-check.php
  TEACHES: Check the return value of mail()
```

---

## 12-Advanced-Features

### 🚀 Real-World Patterns

#### 01-OOP-CRUD/
```
01-database.php
  TEACHES: Database class with create, read, update and delete methods
02-index.php
  TEACHES: Create a record
03-delete.php
  TEACHES: Delete a record
04-update.php
  TEACHES: Update a record
05-view.php
  TEACHES: List all records
```

#### 02-Image-Upload/
```
01-database-connection.php
  TEACHES: Database connection
02-index.php
  TEACHES: Upload form
03-upload.php
  TEACHES: Check and save the image
04-view.php
  TEACHES: Show the uploaded images
```

#### 03-CRUD-with-Image/
```
01-database-connection.php
  TEACHES: Database connection
02-index.php
  TEACHES: Form with an image field
03-upload.php
  TEACHES: Save the image and the row
04-view.php
  TEACHES: List and delete rows
05-update.php
  TEACHES: Edit a row and replace its image
06-update-text-only.php
  TEACHES: Edit a row and keep its image
```

---

## 13-Design-Patterns

### 🏛️ Professional Architectures

#### 01-MVC-Pattern/ (3 files)
```
01-model.php
  PURPOSE: Data model
  TEACHES: MVC Model layer

02-view.php
  PURPOSE: Presentation layer
  TEACHES: MVC View layer

03-controller.php
  PURPOSE: Business logic
  TEACHES: MVC Controller layer
  TEACHES: Model-View-Controller pattern
  NEXT: Move to 02-Login-System/
```

#### 02-Login-System/
```
01-database-connection.php
  TEACHES: Database connection
02-functions.php
  TEACHES: Shared functions: role check, create, update, delete, image upload
03-create-account.php
  TEACHES: Admin creates an account
04-index.php
  TEACHES: Login with password_verify()
05-user.php
  TEACHES: Start page for a user
06-new-account.php
  TEACHES: Visitor creates an account
07-user-insert.php
  TEACHES: Saves the form of 06
08-admin.php
  TEACHES: Admin list: edit and delete accounts
09-manager.php
  TEACHES: Manager list: edit accounts
10-user-data.php
  TEACHES: User sees the own data
11-update.php
  TEACHES: Admin edits an account
12-update-manager.php
  TEACHES: Manager edits an account
13-upload.php
  TEACHES: Saves the form of 03
14-backup-update.php
  TEACHES: Older version of 11 without functions, for comparison
```

Folders: `js/` (form validation), `img/` (page images), `uploads/` (user photos)

---

## 14-AJAX

### ⚡ Asynchronous Requests

#### 01-Basic-AJAX/
```
01-form.php
  PURPOSE: Form with AJAX
  TEACHES: AJAX form submission
  NEXT: 02-submit.php

02-submit.php
  PURPOSE: Handle AJAX submission
  TEACHES: Process AJAX requests
  TEACHES: Asynchronous JavaScript and PHP
  NEXT: COMPLETE AJAX! → Move to 15-REST-API/
```

---

## 15-REST-API

### 🔌 RESTful Web Services

```
01-config.php
  TEACHES: Database connection for the API
02-fetch-all.php
  TEACHES: GET - all students
03-fetch-single.php
  TEACHES: POST with {"sid": ...} - one student
04-insert.php
  TEACHES: POST with JSON body - add a student
05-update.php
  TEACHES: PUT with JSON body - change a student
06-delete.php
  TEACHES: DELETE with {"sid": ...} - delete a student
07-search.php
  TEACHES: GET ?search=... - search by name
```

See `15-REST-API/README.md` for request examples.

---

## Reference

### 📚 Additional Learning Materials

`php_training.md` is the original training plan with exercises.

#### GSPHPTutorial/
```
01-connect-and-select.php
  TEACHES: Connect and select rows
02-display-in-table.php
  TEACHES: Show rows in an HTML table
03-empty-result.php
  TEACHES: Handle a query without results
04-insert-data.php
  TEACHES: Insert a fixed row
05-insert-advanced.php
  TEACHES: Insert form data
06-retrieve-insert.php
  TEACHES: Insert and show data on one page
07-delete-data.php
  TEACHES: Delete a fixed row
08-delete-advanced.php
  TEACHES: Delete with a button in each row
```

---

## Quick Navigation by Topic

### Beginner (Week 1-2)
- 01-Fundamentals (All folders)
- 02-Loops-and-Arrays (All folders)
- 03-Functions (Basic folder)

### Intermediate (Week 3-5)
- 03-Functions (All folders)
- 04-HTML-and-Forms (All folders)
- 05-Object-Oriented-Programming (All folders)
- 06-File-Handling
- 07-Form-Processing (All folders)

### Advanced (Week 6-10)
- 08-Regular-Expressions
- 09-Database-Integration (All folders)
- 10-Sessions-and-Cookies (All folders)
- 11-Email-Functionality
- 12-Advanced-Features (All folders)
- 13-Design-Patterns (All folders)
- 14-AJAX
- 15-REST-API

---

## File Naming Pattern

All files follow the **`##-descriptive-name.php`** or **`##-descriptive-name.html`** pattern where:
- **##** = numeric prefix (01, 02, 03, etc.) indicating learning order
- **descriptive-name** = what the file teaches
- Files naturally sort alphabetically in learning order

---

## How to Use This Index

1. **Find a topic**: Look for the section (e.g., "01-Fundamentals")
2. **Read the file listing**: See all files in that section
3. **Understand PURPOSE**: Know what each file teaches
4. **Follow NEXT**: Go to the next file in sequence
5. **Check RELATIONSHIP**: Understand how files connect
6. **Complete the section**: Move to the next section

This comprehensive index ensures you understand the content and flow of every single file!
