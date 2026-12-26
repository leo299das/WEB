# Daxton ITSS — Local Installation Guide (Windows, Mac & Linux)

Follow this guide to install and run the **Daxton ITSS Website, Admin Suite, Daxfyn Finance, Marketing Agency Hub, Indian GST & Profit/Loss Forecast, and Appi AI v2** locally on any PC or laptop.

---

## 1. Software Needed (One-Time Install)

Install these two tools before running the website:

1. **XAMPP (PHP 8.2+ & MySQL)** — [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Default Windows location: `C:\xampp`
   - *Make sure `C:\xampp\php` is added to your Windows **PATH** environment variable.*
2. **Optional (only if modifying CSS/JS or `vendor\` wasn't included):**
   - **Composer** — [https://getcomposer.org/download/](https://getcomposer.org/download/)
   - **Node.js LTS (v20+)** — [https://nodejs.org/](https://nodejs.org/)

> **Tip when handing over the folder:** If you zip and copy the entire `d:\DAXTON ITSS` folder (including `vendor\` and `public\build\`), your boss does **NOT** need Composer or Node.js — only **XAMPP**!

---

## 2. Easiest Setup on Windows (2 Clicks)

1. Copy/extract the **`DAXTON ITSS`** folder onto the PC (e.g. `C:\DAXTON ITSS` or `D:\DAXTON ITSS`).
2. Open **XAMPP Control Panel** and click **Start** next to **MySQL** *(Apache is optional unless you want phpMyAdmin)*.
3. Double-click **`INSTALL.bat`** inside the `DAXTON ITSS` folder.
   - It automatically creates the MySQL database **`daxton_itss_test_1`**, runs all migrations, seeds the admin accounts & sample data, links storage, and verifies the build.
4. Double-click **`START.bat`** anytime you want to open the website!
   - It automatically opens **`http://127.0.0.1:8000`** in your browser.
   - Keep the terminal window open while using the site; close it or press `Ctrl+C` to stop.

---

## 3. Manual Setup (Windows / macOS / Linux)

If you prefer running commands manually in Terminal / PowerShell:

```bash
# 1. Start MySQL (XAMPP / Homebrew / MySQL service), then enter the project folder
cd "DAXTON ITSS"

# 2. Copy environment file (already configured for MySQL daxton_itss_test_1)
cp .env.example .env

# 3. Install PHP dependencies (skip if vendor/ already copied)
composer install

# 4. Generate application key
php artisan key:generate

# 5. Create MySQL database 'daxton_itss_test_1' (via phpMyAdmin or MySQL CLI)
#    CREATE DATABASE daxton_itss_test_1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 6. Run migrations & seeders
php artisan migrate --force
php artisan db:seed --force
php artisan db:seed --class=SuiteSeeder --force

# 7. Link public storage for uploaded Instagram photos
php artisan storage:link

# 8. Build frontend assets (skip if public/build/ already compiled)
npm install
npm run build

# 9. Start local server
php artisan serve --host=127.0.0.1 --port=8000
```

### Alternative: Import Database Directly via phpMyAdmin
A clean, ready-to-import SQL dump (no live session cookies) is included at **`database/daxton_itss_test_1.sql`** — and **`INSTALL.bat`** automatically imports it for you if the database is empty!
1. Start **Apache + MySQL** in XAMPP.
2. Open **`http://localhost/phpmyadmin`**.
3. Create a database named **`daxton_itss_test_1`** (`utf8mb4_unicode_ci`).
4. Click **Import** → choose `database/daxton_itss_test_1.sql` → click **Import**.

---

## 4. URLs & Default Admin Logins

| Page | URL |
| :--- | :--- |
| Public Website | `http://127.0.0.1:8000` |
| Blog & Dispatches | `http://127.0.0.1:8000/blog` |
| Careers & Resume Upload | `http://127.0.0.1:8000/careers` |
| Contact Desk | `http://127.0.0.1:8000/contact` |
| Admin Portal Login | `http://127.0.0.1:8000/admin/login` |
| Daxfyn Finance Ledger | `http://127.0.0.1:8000/admin/expenses` |
| Indian GST & P/L Forecast | `http://127.0.0.1:8000/admin/forecast` |
| Marketing Agency Hub | `http://127.0.0.1:8000/admin/agency` |

| Role | Email | Password |
| :--- | :--- | :--- |
| **Super Admin** | `admin@daxtonitss.com` | `Daxton@2026` |
| **Sales** | `sales@daxtonitss.com` | `Sales@2026` |
| **HR** | `hr@daxtonitss.com` | `Hr@2026` |
| **Marketing Agency** | `agency@daxtonitss.com` | `Agency@2026` |

> **Security Tip:** After logging in, go to **Site Settings** (`/admin/settings`) to change your password, especially before deploying to a live server.

---

## 5. Troubleshooting

- **`MySQL is not running` / `Connection refused (3306)`**: Open **XAMPP Control Panel** and click **Start** next to **MySQL**. If your MySQL has a password, update `DB_PASSWORD=` in `.env`.
- **`php is not recognized`**: Add `C:\xampp\php` to Windows System Environment Variables → `Path`, then open a new terminal window.
- **Port `8000` already in use**: Run `php artisan serve --port=8080` and open `http://127.0.0.1:8080`.
- **Uploaded Instagram images not displaying**: Run `php artisan storage:link`.
- **Reset sample data / fresh install**: Run `php artisan migrate:fresh --seed` then `php artisan db:seed --class=SuiteSeeder`.
