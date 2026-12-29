# 10-Sessions-and-Cookies

## Overview
Remember a visitor between page requests. Cookies are stored in the browser, session data on the server.

## Learning Path

### 01-Cookies/
- **01-setting-cookies.php** — Create, replace and delete cookies
- **02-working-with-cookies.php** — Save a form value in a cookie

### 02-Sessions/
- **01-session-start.php** — Start a session and count page views
- **02-storing-session-data.php** — Store values in $_SESSION
- **03-accessing-sessions.php** — Read and change values (run 02 first)
- **04-destroying-sessions.php** — Delete the session

### 02-Sessions/Login/
- **01-login.php** — Login form (username `FirstUser`, password `MyPassword`)
- **02-homepage.php** — Page for logged-in users
- **03-logout.php** — Log out

## Keep in Mind
- Call `session_start()`, `setcookie()` and `header()` before any output.
- The login example ends after 10 seconds on purpose, so you can see a session expire.

## Next Steps
- **11-Email-Functionality/** — Send emails
- **13-Design-Patterns/02-Login-System/** — Login with a database
