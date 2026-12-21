# Dolphin CRM — INFO2180 Project 2

MVP Customer Relationship Management (CRM) web application built with PHP, MySQL (PDO), HTML, CSS, and vanilla JavaScript (`fetch` API for AJAX without page reloads).

## Project Structure

```text
info2180-finalproject/
├── api/
│   ├── add_contact.php            # POST: Validates & creates a new contact
│   ├── add_users.php              # POST: Admin-only endpoint to validate & create a user
│   ├── get_users_for_dropdown.php # GET:  Lists users for the New Contact "Assigned To" dropdown
│   ├── list_users.php             # GET:  Admin-only endpoint to list all users
│   └── login.php                  # POST: Authenticates user and initializes PHP session
├── config/
│   └── db.php                     # Shared PDO connection to MySQL (`dolphin_crm`)
├── css/
│   ├── dashboard.css              # Dashboard-specific styles
│   └── style.css                  # Shared layout, form, table, and alert styles
├── js/
│   ├── app.js                     # AJAX page loader for home.php
│   ├── contact_details.js         # AJAX actions (assign, switch type, add note)
│   ├── login.js                   # AJAX login form handler
│   ├── new_contacts.js            # AJAX New Contact dropdown & form handler
│   └── users.js                   # AJAX user list & add user form handlers
├── contact_details.php            # Contact details & notes view fragment
├── dashboard.php                  # Dashboard view fragment (contacts table & filters)
├── home.php                       # Authenticated app shell & sidebar navigation
├── index.php                      # Login page (redirects to home.php if logged in)
├── logout.php                     # Destroys PHP session and redirects to index.php
├── new_contact.php                # New Contact view fragment
├── new_user.php                   # Admin-only Add User view fragment
├── users.php                      # Admin-only Users table view fragment
├── schema.sql                     # Database schema & seeded admin user
└── README.md
```

## Setup (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Import `schema.sql` into phpMyAdmin (`http://localhost/phpmyadmin`).
   - Creates `dolphin_crm` (`Users`, `Contacts`, `Notes`) and seeds `admin@project2.com` (`password123`).
3. Open `http://localhost/info2180-finalproject/` in your browser and log in.

## Features & Notes

- **Database Connection**: All PHP files use `config/db.php` (`$pdo`).
- **Dashboard (`dashboard.php`, `css/dashboard.css`)**:
  - Filters via `dashboard.php?filter=...`: `all`, `sales`, `support`, `assigned`.
  - Lists Name (with title), Email, Company, Type badge (`Sales Lead` / `Support`), and View link to `contact_details.php?id=...`.
  - **+ Add Contact** loads `new_contact.php`.
- **New Contact (`new_contact.php`, `api/add_contact.php`, `api/get_users_for_dropdown.php`, `js/new_contacts.js`)**:
  - Loads users into the **Assigned To** dropdown and creates new contacts via AJAX.
- **Contact Details (`contact_details.php`, `js/contact_details.js`)**:
  - View full contact info, assign to logged-in user, switch type (`Sales Lead` <-> `Support`), and add notes via AJAX with CSRF protection.
- **Users (`users.php`, `new_user.php`, `api/add_users.php`, `api/list_users.php`, `js/users.js`)**:
  - Admin-only (`$_SESSION['role'] === 'Admin'`) user listing and creation with regex password validation and `password_hash()`.
