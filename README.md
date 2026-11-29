# Opti Cloud

A PHP & MySQL web application for managing an optical store's catalogue: suppliers, frames, brands, lenses, contact lenses and product categories — from one dashboard.

![Dashboard](https://mouradnourti.github.io/Portfolio/assets/img/opticloud-dashboard.jpg)

## Features

- **Dashboard** with live counts and one-click access to every module
- **Suppliers, frames, brands, lenses, contact lenses, categories** — add, edit, delete and search
- **Printable lists** (PDF export with FPDF)
- Clean, colour-coded interface designed for non-technical staff

## Tech stack

PHP · MySQL · HTML · CSS · JavaScript · FPDF

## Run it locally

1. Install a local PHP + MySQL stack (WAMP, XAMPP or similar).
2. Copy this folder into your web root, e.g. `C:\wamp\www\opticloud`.
3. Create a database named `opti cloud` and import `database/opticloud.sql` (phpMyAdmin → Import).
4. Check the connection settings in `connexion.php` (default: `localhost`, user `root`, empty password).
5. Open `http://localhost/opticloud/home.php`.

The included data is sample data for demonstration.

## Author

**Mourad Nourti** — [Portfolio](https://mouradnourti.github.io/Portfolio/) · [LinkedIn](https://www.linkedin.com/in/mourad-nourti-106b57246/)
