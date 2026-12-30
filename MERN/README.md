# MERN

Lessons and small projects for Node.js, Express and React. Study them in this order. There are no MongoDB notes yet.

| Folder | What is in it |
|---|---|
| [Node-Js/](Node-Js/README.md) | npm notes, and lessons `01` to `13` in `Tutorial/`: modules, path, os, fs, url, events, HTTP server, DNS, Express |
| `Express-JS/Tutorial/` | Express basics: routes, URL parameters, middleware, static files |
| `Express-JS/BlogExpress/` | Small blog using Express and Handlebars templates |
| [React-JS/](React-JS/README.md) | React notes and the full list of lessons |
| `React-JS/react-app/` | React lessons, with the MovieZone and Food Recipe projects |
| `React-JS/pixabay-clone/` | Image search app using the Pixabay API |
| `React-JS/Redux/` | Counter example with Redux Toolkit |

## How to run

Each project has its own `package.json`. Go into the project folder and install its packages first:

```bash
npm install
```

| Project | Command | Opens at |
|---|---|---|
| Node lessons | `node 01_index.js` (or any other lesson) | Terminal, or http://localhost:3000 for lessons 10, 11 and 13 |
| Express projects | `node index.js` | http://localhost:3000 |
| React projects | `npm run dev` | http://localhost:5173 |

Run the Node lessons from inside the `Tutorial` folder, because some of them read files from the current folder. Lesson `07_import-export.js` uses `import`, so it needs Node.js 20.19 or newer.
