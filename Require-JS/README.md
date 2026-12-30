# Introduction to RequireJS

**RequireJS** is a JavaScript file and module loader. It is optimized for use in browsers, but it can also be used in other JavaScript environments such as **Rhino** and **Node.js**.

Using a modular script loader like RequireJS improves the **speed**, **structure**, and **quality** of your code.

---

## Lessons

| File | Topic |
|---|---|
| `01-why-requirejs.html` | The problem with many script tags |
| `02-setup.html` | Adding RequireJS and `data-main` |
| `03-require-function.html` | What `require` does and when it runs |
| `04-config-file.html` | Loading a file with the settings in `config.js` |
| `05-define-function.html` | The `define` function |
| `06-amd.html` | AMD modules, with a button click example |
| `07-separate-loader-file.html` | Same example, with the loading code in `script-loader.js` |

The modules used by the lessons are in `js/CustomScripts/`. Lesson 1 shows script tags for files that don't exist, so "not found" messages in the Console are expected there.

---

## Why Use RequireJS?

In simple terms:

> **RequireJS loads your JavaScript files for you, in the right order, so you don't need a separate `<script>` tag for each file.**

This makes your JavaScript code more maintainable and efficient, especially in larger projects.

---

## The `data-main` Attribute

To use RequireJS in your HTML, you'll need to use the `data-main` attribute. This attribute specifies the path to your main configuration file for RequireJS.

```html
<script data-main="config" src="require-2.3.6.js"></script>
```

### Notes:

* The `data-main` attribute points to the configuration file (e.g., `config.js`).
* You **do not** need to include the `.js` extension—RequireJS assumes it automatically.
* It would basically load the configuration file of our requireJS application.

---

## Initializing RequireJS

To initialize your RequireJS application, use the `require` function inside a `<script>` tag:

```html
<script>
    require(['config'], function() {
        // Your application code goes here
    });
</script>
```

---

## Summary

* **Step 1:** Include `require.js` with the `data-main` attribute.
* **Step 2:** Point `data-main` to your configuration file (e.g., `config`).
* **Step 3:** Initialize RequireJS using the `require()` function.

---

Using RequireJS helps structure complex JavaScript applications into clean, modular, and efficient codebases.
