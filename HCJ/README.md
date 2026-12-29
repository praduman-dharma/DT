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

## Where the files came from

The old top-level `HTML/` and `JS/` folders were removed after the merge. They are still in the Git history.

### From `HTML/`

| Old | New (in `HCJ/HTML/Practice/`) |
|---|---|
| `Chapter1/` | `01-image-gallery/` |
| `Chapter2/First/` | `02-testimonial-cards/` |
| `Chapter2/Second/` | `03-nested-table/` |

### From `JS/`

| Old | New (in `HCJ/JavaScript/`) |
|---|---|
| `JS_Basic/index.js` | `01-Basics/01-variables-and-operators.js` |
| `JS_Basic/01_Conditional.js` | `01-Basics/02-conditionals.js` |
| `JS_Basic/13_ternary_operator.js` | `01-Basics/03-ternary-operator.js` |
| `JS_Basic/12_template_literals.js` | `01-Basics/04-template-literals.js` |
| `JS_Basic/practice.js` | `01-Basics/05-practice-average-score.js` |
| `JS_Basic/02_function.js` | `02-Functions/01-functions.js` |
| `JS_Basic/03_functiion_Expression.js` | `02-Functions/02-function-expressions.js` |
| `JS_Basic/11_arrow_function.js` | `02-Functions/03-arrow-functions.js` |
| `How JS Works/script.js` | `02-Functions/04-hoisting-and-scope.js` |
| `JS_Basic/04_Arrays.js` | `03-Arrays-and-Loops/01-arrays.js` |
| `How JS Works/05_loops_&_iteration.js` | `03-Arrays-and-Loops/02-loops.js` |
| `How JS Works/06_loops_&_iteration.js` | `03-Arrays-and-Loops/03-break-and-continue.js` |
| `JS_Basic/15_array_method.js` | `03-Arrays-and-Loops/04-map-filter-reduce.js` |
| `How JS Works/03_Object_and_Properties.js` | `04-Objects/01-objects-and-properties.js` |
| `How JS Works/04_object_Method.js` | `04-Objects/02-object-methods.js` |
| `How JS Works/02_this_keyword.js` | `04-Objects/03-this-keyword.js` |
| `JS_Basic/14_objects.js` | `04-Objects/04-destructuring-and-spread.js` |
| `JS_Basic/16_async_await.js` | `05-Async-and-Modules/01-async-await.js` |
| `JS_Basic/17_export.js` | `05-Async-and-Modules/02-export.js` |
| `JS_Basic/18_import.js` | `05-Async-and-Modules/03-import.js` |
| `JS_Basic/index.html`, `How JS Works/index.html` | The `index.html` in each of `01-Basics/` to `05-Async-and-Modules/` |
| `JS_Basic/package.json` | `05-Async-and-Modules/package.json` |
| `JS_Basic/10_index.html` | `06-DOM/01-element-selectors.html` |
| `JS_Basic/10_Element_Selector.js` | `06-DOM/01-element-selectors.js` |
| `Ajax/Basic/` | `07-Ajax/01-text-file/` |
| `Ajax/json/` | `07-Ajax/02-json-file/` |
| `Ajax/xml2/` | `07-Ajax/03-xml-file-step-by-step/` |
| `Ajax/xml/` | `07-Ajax/04-xml-file-with-loop/` |
| `Ajax/y_AjaxWithGet_Api/` | `07-Ajax/05-api-get-one-post/` |
| `Ajax/y_AjaxWithGet_Api_2/` | `07-Ajax/06-api-get-all-posts/` |
| `Ajax/y_AjaxWithGet_Api_3/` | `07-Ajax/07-api-get-posts-in-table/` |
| `Ajax/y_AjaxWithPost_Api/` | `07-Ajax/08-api-post/` |
| `Form/index.html`, `Form/js/` | `08-Projects/03-registration-form/` |
| `Form/demo.html`, `Form/images/` | `08-Projects/04-band-homepage/` |

### Moved inside `HCJ/JavaScript/`

| Old | New |
|---|---|
| `index.html`, `index.js` | `00-Quick-Overview/` |
| `JSBasic/01_Dataset.html` | `06-DOM/02-dataset.html` |
| `project1.html` | `08-Projects/01-clock/index.html` |
| `project2.html` | `08-Projects/02-todo-list/index.html` |

### Moved inside `HCJ/`

| Old | New |
|---|---|
| `Image File Reader/` | `JavaScript/08-Projects/05-image-file-reader/` |
| `Product Slider/product-slider/` | `JavaScript/08-Projects/06-product-slider/` |
| `resize-element.html` | `CSS/Chapter 5/resize-element.html` |
| `CSS/Chapter 4/ropugh.html` | `CSS/Chapter 4/rough.html` |
| `CSS/CSS_in_one_video_with_notes.zip` | `Original-Downloads/` |
| `CSS/Selector/CSS Selector Cheat Sheets.zip` | `Original-Downloads/` |
| `HTML/HTML Notes.zip` | `Original-Downloads/` |
