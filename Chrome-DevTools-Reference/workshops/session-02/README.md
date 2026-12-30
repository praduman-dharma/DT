# Session 02: Sources Panel and JavaScript Debugging

This session focuses on debugging JavaScript execution with the Chrome DevTools Sources panel.

- **Sources**: open loaded files, set breakpoints, step through code, inspect scope, watch expressions, review the call stack, and pause on exceptions or browser events.
- **Debugging workflow**: reproduce a problem, pause at the right line, inspect state, trace the caller, test assumptions, and continue.

Use the detailed notes and demo files inside the `sources` folder for hands-on practice.

## Open DevTools

| Method | Windows/Linux | macOS |
|---|---|---|
| Open DevTools | `F12` or `Ctrl+Shift+I` | `Cmd+Option+I` |
| Open Sources from DevTools | Click **Sources** | Click **Sources** |
| Command Menu | `Ctrl+Shift+P` | `Cmd+Shift+P` |
| Search current file | `Ctrl+F` | `Cmd+F` |
| Find in all files | `Ctrl+Shift+F` | `Cmd+Option+F` |

## Session Files

### Sources

Pause code execution, step through functions, inspect variables, add watch expressions, use conditional breakpoints and logpoints, examine the call stack, debug exceptions, pause on events or XHR/fetch calls, create snippets, and practice a small bug investigation.

- [Sources notes](sources/session-02-sources.md)
- [Debugging workshop demo](sources/debugging-workshop.html)
- [Activity: Debug This!](sources/activity/activity.html) with four bugs to find ([solution](sources/activity/activity-bugs-solution.js))
- Snippets to try: [collect image URLs](sources/snippets/collect-image-urls.js), [collect page links](sources/snippets/collect-page-links.js)

## Topic Coverage

All sections are in `sources/debugging-workshop.html`.

| Topic | Demo Section | Practice Area |
|---|---|---|
| Line breakpoints and stepping | Section 1 | Pause, step over, step into, step out, and resume. |
| Conditional breakpoints | Section 2 | Pause only on failed orders. |
| Logpoints | Section 3 | Log values without editing source. |
| Scope and Watch expressions | Section 4 | Inspect cart totals and computed values. |
| Call Stack | Section 5 | Trace nested function calls. |
| Pause on exceptions | Section 6 | Inspect caught and uncaught errors. |
| DOM change breakpoints | Section 7 | Pause when an element or attribute changes, or a node is removed. |
| Event listener breakpoints | Section 8 | Pause on keyboard and mouse events. |
| XHR/fetch breakpoints | Section 9 | Pause before a remote request is sent. |
| `debugger` statement | Section 10 | Pause from inside the code. |
| Bug-finding workflow | Section 11 and the activity | Find and fix deliberate bugs. |
| Snippets | Section 12 | Run reusable debugging code on the page. |

## Suggested Time Split

- 5 minutes: Recap Session 1 and introduce the debugging workflow.
- 15 minutes: Explain Sources layout, breakpoint types, stepping, scope, and call stack.
- 10 minutes: Breakpoint warm-up using sections 1 and 2 of `sources/debugging-workshop.html`.
- 20 minutes: Remaining sections of the same page.
- 10 minutes: Q&A, recap, and the bug-finding activity.

## Quick Practice

1. Open `sources/debugging-workshop.html` in Chrome.
2. Open DevTools with `F12` or `Ctrl+Shift+I`.
3. Go to the **Sources** panel and open `debugging-workshop.js` from the file navigator.
4. Set a line breakpoint in `stepThroughDemo()`.
5. Click **Run Step Demo** on the page.
6. Use `F10`, `F11`, `Shift+F11`, and `F8` to move through the code.
7. In `processOrders()`, add a conditional breakpoint with `order.status === 'failed'`, then click **Process Orders**.
8. Set a breakpoint in `calculateCartTotal()`, add watch expressions such as `subtotal` and `discount`, then click **Calculate Cart**.
9. Trigger the call stack demo and inspect each stack frame.
10. Practice logpoints, exception pausing, event listener breakpoints, XHR/fetch breakpoints, and snippets.
11. Open `sources/activity/activity.html` and find the four bugs.

## References

- Official Chrome DevTools Sources panel overview: https://developer.chrome.com/docs/devtools/sources
- JavaScript debugging in Chrome DevTools: https://developer.chrome.com/docs/devtools/javascript
- Breakpoints reference: https://developer.chrome.com/docs/devtools/javascript/breakpoints
- Snippets: https://developer.chrome.com/docs/devtools/javascript/snippets
