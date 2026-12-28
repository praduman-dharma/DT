# 03-Functions

## Overview
Learn to write reusable, organized code by creating functions. Functions are the building blocks of larger applications.

## Learning Path

### 01-Basic-Functions/
Master function fundamentals.

- **01-function-definition.php** — Defining and calling functions
- **02-return-statement.php** — Return values from functions
- **03-passing-parameters.php** — Function parameters and arguments
- **04-passing-arrays.php** — Work with arrays as parameters

### 02-Advanced-Functions/
Extend your function skills.

- **01-anonymous-functions.php** — Functions without names (closures)
- **02-arrow-functions.php** — Short arrow function syntax
- **03-recursive-functions.php** — Functions calling themselves
- **04-variable-functions.php** — Dynamic function calls
- **05-nested-functions.php** — Functions within functions

### 03-Scope-and-Globals/
Understand variable visibility and access.

- **01-variable-scope.php** — Local vs global scope
- **02-super-globals.php** — $_GET, $_POST, $_SERVER, etc.
- **03-conditional-functions.php** — Functions defined conditionally

## Key Concepts

- **Function Definition**: Syntax and structure
- **Parameters**: Pass data to functions
- **Return Values**: Get data back from functions
- **Scope**: Where variables are accessible
- **Super Globals**: Built-in PHP variables

## Common Patterns

```php
// Basic function
function greet($name) {
    return "Hello, $name!";
}

// Arrow function (PHP 7.4+)
$double = fn($x) => $x * 2;

// Recursive function
function factorial($n) {
    if ($n <= 1) return 1;
    return $n * factorial($n - 1);
}
```

## Learning Tips

1. ✅ Start with simple functions and build up
2. ✅ Understand scope before using global variables
3. ✅ Prefer passing parameters over using globals
4. ✅ Test functions with different inputs
5. ✅ Document what functions do and expect

## Practice Exercises

- Create a function to calculate area of shapes
- Build a temperature converter function
- Write a function that validates email addresses
- Create recursive functions for mathematical problems

## Built-in Super Globals

- **$_GET**: URL parameters
- **$_POST**: Form submission data
- **$_SERVER**: Server information
- **$_SESSION**: Session data
- **$_COOKIE**: Cookie data
- **$GLOBALS**: Access all global variables

## Next Steps

After completing this module, you're ready for:
- **04-HTML-and-Forms/** — Work with user input
- **05-Object-Oriented-Programming/** — Structure code with classes

## Time Estimate
3-4 hours of practical work
