# Form & Records Manager

A simple PHP + MySQL web app for managing entries with a live-updating table and one-click status toggle.

## Features
- Add new records (name, age) via a form
- Live table view that auto-refreshes every 2 seconds
- Toggle each record's status between `0` (Inactive) and `1` (Active) with a single click
- Uses prepared statements to prevent SQL injection

## Files
- `PHPsite.html` — frontend: form + table + polling/toggle JS, using HTML
- `api.php` — backend: handles `list`, `add`, and `toggle` actions, returns JSON
- `config.php` — database connection settings (not committed with real credentials)

## Setup
1. Create a MySQL table named `myDB` (or any name, really) with columns: `id` (INT, AUTO_INCREMENT, Primary Key), `name` (VARCHAR), `age` (INT), `status` (TINYINT, default 0)
2. Fill in your DB credentials in `config.php`
3. Upload all three files to the same folder on your web host (e.g. `htdocs`)
4. Open `PHPsite.html` through your live domain

## Tech
PHP (mysqli, prepared statements) · MySQL · vanilla JS (fetch + polling) · HTML/CSS, InfinityFree.
