# SSHMS PRO — Hardware Store Management System

SSHMS PRO is a browser-based hardware store management system developed for Sunlight Supply Hardware LTD.

## Overview

The system brings core hardware-store operations into one application, helping staff manage products, inventory, sales, purchases, customers, suppliers, payments and business reports from a centralized system.

## Main features

- Dashboard with operational summaries
- Product, category and stock management
- Sales and purchase management
- Invoice generation
- Customer and supplier records
- Payment tracking, including Cash, Mobile Money and bank payments
- Outstanding customer balance tracking
- User accounts and role-based access
- Business reports
- Responsive browser access on computers and mobile devices

## Technology

- PHP
- MySQL / MariaDB
- PDO
- HTML5
- CSS3
- JavaScript
- MVC-style application structure

## Repository contents

This repository contains a clean copy of the application source code. Real hosting credentials, database backups, customer records, sales records, product records, invoices, and uploaded business files are intentionally excluded. The project source does not include a populated database.

## Local setup

1. Set up a PHP and MySQL/MariaDB environment.
2. Create a database for the application.
3. Configure the database connection using environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) or copy `app/config/database.local.php.example` to `app/config/database.local.php` and enter your own local credentials.
4. Configure `APP_BASE_URL` if needed.
5. Import the database schema required by the application. The repository includes migration scripts only; it does not include a database backup, schema dump, or populated records. You must create a fresh database and supply the required schema before running the application.
6. Configure the web server document root and PHP permissions as described in [HOSTING.md](HOSTING.md).

**Important:** Never commit `app/config/database.local.php`, real `.env` files, passwords, or private business/customer data.

## Database migration scripts

- `credit_payments_migration.sql`
- `products_image_migration.sql`

These are migration scripts, not a complete database backup.

## Live project

https://sshmspro.infinityfreeapp.com/

The live application may require authorized sign-in.

## Developer

**BURASA Jean Loic**

- Portfolio: https://jeanloicburasa.netlify.app/
- LinkedIn: https://linkedin.com/in/jean-loic-burasa
- GitHub: https://github.com/jeanloicburasa-cpu
