# COVIDCare STQA Mini-Project

A compact educational COVID-19 information website built with HTML, CSS, vanilla JavaScript, PHP, MySQL, PDO, sessions, and regular-expression validation. It provides general health information only; it is not live medical data or personal medical advice. This project is for local learning and is not production-ready.

## Requirements (no XAMPP or Apache)

- PHP CLI with the `pdo_mysql` extension enabled. PHP's built-in development server is used; no Apache, XAMPP, or bundled server is needed.
- A separately installed and running MySQL Server (MySQL 8 recommended). The MySQL command-line client is helpful but not required if you use MySQL Workbench or another SQL client.
- A browser.

Check PHP from PowerShell or the VS Code terminal:

```powershell
php -v
php -m
```

In the module list, confirm `PDO` and `pdo_mysql`. The current workspace environment was checked while preparing this project: PHP was **not found on PATH**. A MySQL 8 client/server installation was detected and port 3306 accepted a TCP connection at that time, but this does not verify database credentials or schema; re-check locally. The application is therefore **not claimed fully runnable until you verify PHP, the extension, MySQL authentication, and the schema**.

### If PHP is not installed

Install a standalone PHP distribution for Windows (not XAMPP) from the official PHP for Windows downloads. Extract it to a directory such as `C:\tools\php`, add that directory to the Windows PATH, and open a new terminal. In `php.ini`, enable the PDO MySQL extension by configuring the relevant `extension_dir` and enabling `pdo_mysql` (the exact DLL setting depends on the downloaded PHP build). Run `php -v` and `php -m` again; verify both `PDO` and `pdo_mysql`. Do not copy an arbitrary `php.ini` from another PHP build. Alternatively, use a trusted package manager to install standalone PHP and the matching MySQL PDO extension. Do not install XAMPP for this project.

## 1. Configure MySQL

MySQL is a separate requirement; this project does not silently substitute SQLite. Check whether a local server accepts connections:

```powershell
Test-NetConnection localhost -Port 3306
```

A successful TCP check means a listener is reachable, not that a login, database, or schema is ready. Start/configure your installed MySQL Server if needed, then import the schema using one of these options.

**MySQL command line** (replace `your_mysql_user` with your account; enter your password at the prompt, then run the `source` command at the MySQL prompt):

```powershell
mysql -u your_mysql_user -p
```

At the `mysql>` prompt:

```sql
source C:/Users/ASUS/Desktop/STQA/database/covidcare.sql;
```

Alternatively, open `database/covidcare.sql` in MySQL Workbench and execute it against your local server. The script creates `covidcare_db`, `users`, and `comments` using InnoDB and `utf8mb4`.

Edit `config/database.php` for your local host, port, database, username, and password. Defaults target `127.0.0.1:3306`, database `covidcare_db`, user `root`, and blank password. Those defaults are only an example; set the credentials your MySQL installation requires. Keep credentials local and do not commit real secrets. The PHP PDO connection is lazy, so the independent regex test does not connect to MySQL.

If MySQL is unavailable, install/start a standalone MySQL Server or use an already available MySQL-compatible server and configure its connection. SQLite would require a deliberate project change and schema/driver implementation; it is not automatically selected here and does not meet the original MySQL requirement.

## 2. Start the website

From the project root (the folder containing `index.php`), run:

```powershell
php -S localhost:8000
```

Open <http://localhost:8000>. Keep the terminal running while using the site. Press Ctrl+C to stop it. If starting from another working directory, specify the document root explicitly:

```powershell
php -S localhost:8000 -t "C:\Users\ASUS\Desktop\STQA"
```

This uses PHP's built-in development server; no Apache or `.htaccess` configuration is used. The server is for local development only.

## 3. Demonstrate the project

1. Open the home, About, and Prevention pages.
2. Register using a name, unique email, 10-digit Indian mobile starting 6–9, and password with 8–72 printable ASCII characters including uppercase, lowercase, digit, and symbol. Confirm the password.
3. Log in with the account. The comments/community page requires authentication.
4. Submit a comment (1–1000 non-whitespace characters), then verify it appears and is stored in MySQL.
5. Log out. A direct attempt to open `comments.php` should redirect to login.
6. Try negative inputs and record real observations in `tests/test_cases.md` and `tests/test_results.md`.

## 4. Run the standalone regex tests

From the project root, with PHP on PATH:

```powershell
php tests/regex_test.php
```

This script calls the same functions as the application and exits with a nonzero status if any assertion fails. It does not require MySQL. The Unicode comment-length check uses PHP's PCRE support; `pdo_mysql` is needed for web database features.

## Features and implementation

- Information pages: `index.php`, `about.php`, and `prevention.php` share navigation and layout components.
- Registration: server/client validation, unique email, prepared PDO insert, and `password_hash()` storage.
- Login/logout: PDO lookup, `password_verify()`, session ID rotation, POST logout, and session clearing.
- Comments: login gate, server validation, prepared insert/retrieval, author/date display, and HTML escaping.
- Security learning points: CSRF tokens for state-changing forms; JavaScript is for immediate feedback only and is not trusted by the server.
- Regex tests and STQA materials: `tests/regex_test.php`, `tests/test_cases.md`, and `tests/test_results.md`.

## Troubleshooting

- **`php` is not recognized:** install standalone PHP, add its directory to PATH, open a new terminal, and confirm `php -v`. PHP's built-in server is intended only for local development; no Apache service is needed.
- **PDO MySQL driver missing:** check `php -m`; enable/install the matching `pdo_mysql` extension in the active PHP `php.ini` and restart the PHP server.
- **Port 8000 in use:** stop the process using it or choose another port, e.g. `php -S localhost:8001`; use that URL.
- **MySQL connection refused:** start the MySQL service, verify host/port, and check `Test-NetConnection localhost -Port 3306`.
- **Access denied / unknown database:** verify `config/database.php` credentials and import `database/covidcare.sql`; no passwords are included in the SQL file.
- **Registration or comments show unavailable:** inspect the PHP terminal's error log, confirm MySQL/credentials/schema and `pdo_mysql`; detailed PDO exceptions are logged rather than shown to site visitors.

## Viva questions

1. What is the difference between client-side and server-side validation?
2. Why is a prepared statement safer than concatenating SQL strings?
3. Why are passwords hashed, and what do `password_hash()` and `password_verify()` do?
4. What is the purpose of a session ID and why regenerate it after login?
5. How does output escaping mitigate XSS?
6. Why does email regex validation not prove an address exists?
7. What is boundary-value analysis? Give the comment-length boundaries.
8. What is the difference between verification and validation?
9. Which tests require MySQL and which can run independently?
10. Why is PHP's built-in development server unsuitable for production?
