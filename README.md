# Student Management (PHP MVC)

A small student management web app written in plain PHP with the MVC pattern and MySQL.
Built as the final assignment of the Web Technology course at the University of Science
and Technology – The University of Danang.

## Features

- Log in / log out with session-based authentication
- List students, filter them by faculty
- Add, edit and delete students

## Implementation notes

- **MVC structure:** `Controller/C_SinhVien.php` routes every action, `Model/` holds all
  database access, `View/` holds the HTML templates.
- **SQL injection protection:** every query that uses user input is a `mysqli` prepared statement.
- **Password storage:** passwords are hashed with `password_hash()` and checked with
  `password_verify()`.
- **Session safety:** the session ID is regenerated after login (`session_regenerate_id`).
- **XSS protection:** all output is escaped with `htmlspecialchars()`.

## Project structure

```
Controller/   C_SinhVien.php        – request handling and routing
Model/        KetNoi.php            – shared database connection
              M_SinhVien.php        – student and faculty queries
              M_NguoiDung.php       – login check
              E_SinhVien.php        – student entity
View/         *.html, style.css     – page templates
database/     TestCNW.sql           – schema and sample data
```

## Running locally (XAMPP)

1. Copy this folder to `htdocs/CK1`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, go to **Import**, choose `database/TestCNW.sql` and run it.
4. Open `http://localhost/CK1/` and log in with the demo account:
   `admin@example.com` / `Demo@123`.

The database connection is set in `Model/KetNoi.php` (XAMPP defaults: user `root`, empty password,
database `TestCNW`).
