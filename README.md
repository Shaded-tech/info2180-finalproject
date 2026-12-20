# Dolphin CRM — INFO2180 Project 2

MVP Customer Relationship Management (CRM) web application built for **INFO2180 - Project 2** using PHP, MySQL (PDO), HTML, and vanilla JavaScript (`fetch` API for AJAX without page reloads).

This README explains what is currently implemented in the repository, how to run and test it locally in XAMPP, and how other groupmates' features integrate with it.

---

## Project Structure

```text
info2180-finalproject/
├── api/
│   ├── add_users.php      # POST: Admin-only endpoint to validate & create a user
│   └── list_users.php     # GET:  Admin-only endpoint to list all users
├── config/
│   └── db.php             # PDO connection to MySQL database `dolphin_crm`
├── js/
│   └── users.js           # AJAX (fetch) handlers for new_user.html and users.html
├── new_user.html          # Add User form UI
├── users.html             # Users table UI
├── dev_login.php          # [DEV ONLY] Sets a test Admin session for local testing
├── check_session.php      # [DEV ONLY] Prints current $_SESSION contents
└── README.md
```

---

## Local Setup (XAMPP)

1. **Clone/place the repo** inside your XAMPP web root:
   ```text
   C:\xampp\htdocs\info2180-finalproject
   ```
2. **Start Apache and MySQL** from the XAMPP Control Panel.
3. **Database setup**:
   - Create a MySQL database named `dolphin_crm` (configured in `config/db.php` with host `localhost`, user `root`, empty password `""`).
   - Ensure the `users` table exists with the columns used by `api/add_users.php` and `api/list_users.php`:
     - `id` (auto-incrementing integer primary key)
     - `firstname` (`VARCHAR`)
     - `lastname` (`VARCHAR`)
     - `password` (`VARCHAR` — stores `password_hash()` output)
     - `email` (`VARCHAR`)
     - `role` (`VARCHAR` — `'Admin'` or `'Member'`)
     - `created_at` (`DATETIME`)
   - *(Note: `schema.sql` with `users`, `contacts`, `notes`, and the default `admin@project2.com` seed user still needs to be added to the repo per the project spec.)*

---

## How to Test What's Built So Far

Because the login page is not integrated yet, both `api/add_users.php` and `api/list_users.php` will return `403` (`"Admin access required."`) unless `$_SESSION['role'] === 'Admin'` is set.

1. **Start a test Admin session** in your browser by visiting:
   ```text
   http://localhost/info2180-finalproject/dev_login.php
   ```
   *(Make sure you consistently use `localhost`, not `127.0.0.1`, so the `PHPSESSID` cookie is shared across pages.)*
2. **Optional — verify session state**:
   ```text
   http://localhost/info2180-finalproject/check_session.php
   ```
3. **View users list** (loads via `fetch('api/list_users.php')`):
   ```text
   http://localhost/info2180-finalproject/users.html
   ```
4. **Add a new user** (submits via `fetch('api/add_users.php')` with `FormData`):
   ```text
   http://localhost/info2180-finalproject/new_user.html
   ```

---

## Implemented Endpoints & Contracts

### `config/db.php`
Exposes `$pdo` (a `PDO` instance connected to `mysql:host=localhost;dbname=dolphin_crm;charset=utf8mb4`) with:
- `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`
- `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`

All API files can include it with:
```php
require_once __DIR__ . '/../config/db.php';
```

### Session Contract (Important for Auth Integration)
The user endpoints expect PHP sessions with:
- `$_SESSION['user_id']` — logged-in user's `id`
- `$_SESSION['role']` — exact string `'Admin'` or `'Member'` (case-sensitive)

When building the real login endpoint, please populate both `$_SESSION['user_id']` and `$_SESSION['role']` using these exact key names and role casing so `add_users.php` and `list_users.php` work seamlessly.

### `POST api/add_users.php`
- **Access**: Requires `$_SESSION['role'] === 'Admin'` (otherwise HTTP `403`).
- **Input (`$_POST` / `FormData` / `x-www-form-urlencoded`, not raw JSON)**:
  - `firstname` (required, non-empty)
  - `lastname` (required, non-empty)
  - `email` (required, valid email, must not already exist in `users`)
  - `password` (required, regex: `/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/` — 8+ chars, at least 1 digit, 1 lowercase, 1 uppercase; stored with `password_hash(..., PASSWORD_DEFAULT)`)
  - `role` (`'Admin'` or `'Member'`)
- **Response (JSON)**:
  - Success: `{"success": true, "message": "User added successfully."}`
  - Error: `{"success": false, "errors": ["..."]}`

### `GET api/list_users.php`
- **Access**: Requires `$_SESSION['role'] === 'Admin'` (otherwise HTTP `403`).
- **Response (JSON)**:
  - Success: `{"success": true, "users": [{"id": ..., "firstname": ..., "lastname": ..., "email": ..., "role": ..., "created_at": ...}, ...]}` ordered by `created_at DESC`.
  - Error: `{"success": false, "errors": ["Admin access required."]}`

