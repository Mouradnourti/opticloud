# Opti Cloud 2.0

A web application for running an optical store: patients and prescriptions, quotes and orders, a workshop board, payments, stock and printable invoices. Built with **PHP + MySQL** and plain HTML, CSS and JavaScript — no framework — and written to run on an existing PHP 5.2 / MySQL 5.0 server (WAMP).

![Dashboard](docs/screenshots/dashboard.jpg)

## What's new in 2.0

Version 2.0 is a full redesign and rewrite of the original student project ([v1.0](https://github.com/Mouradnourti/opticloud/tree/v1.0)).

| | Version 1.0 | Version 2.0 |
|---|---|---|
| Scope | Catalogue lists only | The whole store: patients, prescriptions, orders, workshop, payments, stock |
| Patients & prescriptions | Tables in the database, but no screen used them | Patient records, validated prescriptions, order history, check-up reminders |
| Orders | — | Quote → ordered → workshop → ready → delivered, with a one-click workshop board |
| Money | — | Discounts, insurance share, deposits and payments, PDF quotes and invoices |
| Stock | A number in a form | Taken and returned in transactions, never below zero, alerts and a movement journal |
| Dashboard | Record counts | Monthly revenue with trend, average basket, amount to collect, 12-month chart, top brands |
| Code | 40 separate PHP pages, queries built from raw input | One front controller, escaped query parameters, CSRF-protected forms, declarative screens |

## Features

- **Workshop board** — every open order on a board: *Commandé → En atelier → Prêt à remettre*. One click moves a job to the next step; late jobs are flagged, and an order can only be handed over once it is fully paid.
- **Orders** — pick the patient and their prescription, a frame, lenses for each eye or contact lenses. Prices come from the catalogue, and totals, discount and insurance share update live. Save as a quote or validate straight away. Filter by status and period, export to CSV.
- **Payments** — deposits and balance in cash, card, cheque or transfer; overpayment is refused. Printable PDF **quote** or **invoice**.
- **Patients** — contact details, insurance, notes, every prescription and order, total spent and balance due.
- **Prescriptions** — sphere, cylinder, axis and addition for each eye, pupillary distance. Values are checked (range, 0.25 steps, axis required with a cylinder). Validity badges, printable PDF.
- **Catalogue** — frames (price, cost, margin, 90-day sales, stock), lenses, contact lenses, brands, suppliers and categories, with instant search, sorting, CSV and PDF lists, and protection against deleting items that are still used.
- **Stock** — receptions, breakages and inventory corrections, items to reorder, stock value and a full movement journal.
- **Dashboard** — revenue this month vs the same period last month, orders and average basket, cash collected, amount still to collect, open orders by step, ready-to-collect list, stock alerts, sales mix and best-selling brands.
- **Global search** (press `/`) across patients, orders, frames and contact lenses.

| Workshop board | Order |
|---|---|
| ![Workshop](docs/screenshots/atelier.jpg) | ![Order](docs/screenshots/order.jpg) |

| New order | Patient record |
|---|---|
| ![New order](docs/screenshots/order-form.jpg) | ![Patient](docs/screenshots/patient.jpg) |

| Frames | Stock |
|---|---|
| ![Frames](docs/screenshots/frames.jpg) | ![Stock](docs/screenshots/stock.jpg) |

## Tech stack

PHP · MySQL (InnoDB, foreign keys, transactions) · HTML · CSS · vanilla JavaScript · FPDF

## Project structure

```
index.php               Front controller: index.php?p=<page>
config.php              Database and shop settings (override in config.local.php)
app/
  db.php                mysqli helper — escaped "?" parameters, transactions
  orders.php            Order workflow, totals, payments and stock rules
  clinic.php            Prescriptions and dashboard statistics
  entities.php          Declarative catalogue screens (fields, columns, delete guards)
  helpers.php           Formatting, CSRF, flash messages
  layout.php            Sidebar, top bar, page shell
  icons.php             Inline SVG icons
pages/                  Dashboard, workshop, orders, patients, prescriptions, catalogue, stock, search, CSV, PDF
assets/                 app.css (design system) and app.js (search, sorting, live totals)
database/opticloud.sql  Schema and demo data (fictional)
fpdf/                   FPDF 1.86 for PDF documents
```

## Run it locally

1. Install a local PHP + MySQL stack (WAMP, XAMPP or similar).
2. Copy this folder into your web root, e.g. `C:\wamp\www\opticloud`.
3. Import `database/opticloud.sql` (phpMyAdmin → Import). It creates the `opticloud` database with a year of demo data.
4. If needed, set the MySQL user and password in `config.php` (or a `config.local.php` file).
5. Open `http://localhost/opticloud/`.

The demo data — patients, prescriptions and orders — is fictional. The interface is in French.

## Author

**Mourad Nourti** — [Portfolio](https://mouradnourti.github.io/Portfolio/) · [LinkedIn](https://www.linkedin.com/in/mourad-nourti-106b57246/)
