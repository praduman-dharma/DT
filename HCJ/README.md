# HTML, CSS and JavaScript

Notes, small examples and practice projects. Study them in this order: HTML, CSS, JavaScript.

## Structure

| Folder | Content |
|---|---|
| `HTML/Chapter 0` to `Chapter 5` | HTML lessons |
| `HTML/Practice/` | Small pages to practise HTML and CSS |
| `CSS/Chapter 0` to `Chapter 8` | CSS lessons |
| `CSS/Selector/`, `CSS/Project/` | Selector reference and a CSS project |
| `JavaScript/` | JavaScript lessons, see below |
| `Original-Downloads/` | Original zip files of the HTML notes, CSS notes and selector cheat sheets. The extracted lessons may contain later changes, so keep these as the untouched copies |

### JavaScript

| Folder | Topics |
|---|---|
| `00-Quick-Overview/` | One file that covers most of the language, for revision |
| `01-Basics/` | Variables, operators, conditionals, ternary, template literals |
| `02-Functions/` | Declarations, expressions, arrow functions, hoisting, scope |
| `03-Arrays-and-Loops/` | Arrays, loops, break and continue, map, filter, reduce |
| `04-Objects/` | Properties, methods, `this`, destructuring, spread |
| `05-Async-and-Modules/` | async/await, export, import |
| `06-DOM/` | Selecting elements, the dataset property |
| `07-Ajax/` | XMLHttpRequest with text, JSON, XML and an API |
| `08-Projects/` | Clock, to-do list, registration form (jQuery), band homepage, image file reader, product slider |

## How to run

Folders `01` to `05` have an `index.html`. It loads one lesson at a time: remove the comment from the lesson you want, comment out the others, and open the browser console (F12). You can also run these lessons with Node:

```bash
node "JavaScript/01-Basics/01-variables-and-operators.js"
```

`05-Async-and-Modules` and `07-Ajax` do not work when you open the file directly (`file://`). Start a web server inside this folder:

```bash
python3 -m http.server 8000
```

Then open <http://localhost:8000/JavaScript/>.

An internet connection is needed for the async/await lesson, Ajax examples 05 to 08, and the pages that load Bootstrap, jQuery plugins or images from a CDN.
