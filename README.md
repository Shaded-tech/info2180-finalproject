# info2180-finalproject
# Dashboard

Shows all contacts after login, with filters.

## Files

- `dashboard.php` – the dashboard page (loaded into `#content` by `js/app.js`)
- `css/dashboard.css` – dashboard styles

## Filters

Tabs link to `dashboard.php?filter=...`

- `all` – every contact
- `sales` – Sales Leads only
- `support` – Support only
- `assigned` – contacts assigned to the logged-in user

## Table

Name (with title), Email, Company, Type badge, and a View link to `contact_details.php?id=...`.
The **+ Add Contact** button goes to `new_contact.php`.

## Needs

- `db.php` for the `$pdo` connection
- `$_SESSION['user_id']` set by login
- `Contacts` table from `schema.sql` (Type must be exactly `Sales Lead` or `Support`)

## Notes

- Not logged in returns a 401.
- Queries use prepared statements and output is escaped.
- Add Contact won't work until `new_contact.php` exists.
