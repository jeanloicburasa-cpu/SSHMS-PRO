# SSHMS PRO - Online Hosting Checklist

This project is still the same SSHMS PRO application. The online-ready additions are limited to hosting configuration, secure sessions, PWA files/icons, and deployment protection.

## 1. Database

Create a MySQL/MariaDB database on the hosting provider and import the provided SQL/database backup used by this project. Also run the included migrations if the target database does not already contain their changes:

- `credit_payments_migration.sql`
- `products_image_migration.sql`

## 2. Database credentials

Preferred: configure these environment variables in the hosting provider:

- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`
- `APP_BASE_URL`

Example:

`APP_BASE_URL=https://your-domain.example/`

If the provider does not support environment variables, copy:

`app/config/database.local.php.example`

to:

`app/config/database.local.php`

and enter the real database credentials. The `app/.htaccess` file blocks direct web access to that directory.

## 3. Upload

Upload the contents of the `SSHMS_PRO` folder to the public web directory of the hosting account. Keep the existing folder structure unchanged.

Make sure these directories are writable by PHP because the application stores uploaded files there:

- `public/uploads/invoices/`
- `public/uploads/products/`

Do not make `app/` or `storage/` publicly accessible.

## 4. HTTPS

Use the hosting provider's free SSL/HTTPS certificate. The application automatically detects HTTPS and configures the session cookie as `Secure` when HTTPS is active.

## 5. PWA

The project now includes:

- `manifest.json`
- `service-worker.js`
- PWA icons in `public/icons/`
- install metadata
- an Install App button when the browser exposes the install prompt

The service worker does **not** cache live PHP/database pages. Sales, stock, payments, customers and reports therefore continue to use the live online database.

## 6. Multi-device use

After hosting, all PCs and phones must open the same HTTPS URL. They will use the same online PHP application and the same database, so a sale entered on one device is visible from another device after the normal page refresh/navigation.
