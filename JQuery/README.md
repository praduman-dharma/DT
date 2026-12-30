# jQuery

jQuery is a JavaScript library that makes it easier to select elements, change the page, handle events and send Ajax requests. This folder has small lessons and form validation examples. Study the folders in number order.

## What is in this folder

### 01-Basics

| File | Topic |
|---|---|
| `01-syntax.html` | `$(selector).action()`, `$(document).ready()` and `html()` |
| `02-selectors.html` | Select elements by id, class, tag and position, and style them with `css()` |

### 02-Events

| File | Topic |
|---|---|
| `01-mouse-events.html` | Click, double click, right click, mouse enter and mouse leave |
| `02-keyboard-events.html` | Key press and key release |

### 03-Ajax

| File | Topic |
|---|---|
| `index.html` | `$.get()` and `$.post()` |
| `get.html`, `post.php` | The answers that the server sends |

### 04-Form-Validation

| Folder | Topic |
|---|---|
| `01-custom-validation/` | Check every field with your own functions |
| `02-validate-plugin/` | The same idea with the jQuery Validate plugin: rules and messages |
| `03-registration-custom/` | Registration form with own validation, a searchable list, a character counter and print |
| `04-registration-plugin/` | The same registration form with the jQuery Validate plugin |

### lib

`jquery.js` is jQuery 3.6.0. All lessons use this copy.

## How to run

Open the HTML files in a browser. Some lessons print to the console (F12).

`03-Ajax` needs a web server, and the `$.post()` example needs PHP. Start one inside this folder:

```bash
php -S localhost:8000
```

Then open <http://localhost:8000/03-Ajax/>.

The form validation lessons need an internet connection, because Bootstrap, Chosen and jQuery Validate load from a CDN.
