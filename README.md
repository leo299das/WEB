# Daxton ITSS — Enterprise Website & Admin Suite

Redesigned flagship website, interactive engagement tools, **Appi AI v2**, **Daxfyn Finance & GST Tracker**, **Digital Marketing Agency Hub**, and **Indian GST / Profit & Loss Predictor** built in **Laravel 12 + MySQL**.

## Quick Local Install (Windows)

1. Start **MySQL** in **XAMPP Control Panel** (PHP 8.2+ required).
2. Double-click **`INSTALL.bat`** (creates `daxton_itss_test_1` DB, installs packages, migrates, seeds sample data, and links storage).
3. Double-click **`START.bat`** to launch **`http://127.0.0.1:8000`**.

Full instructions (Windows, macOS, Linux & troubleshooting): see **[SETUP_GUIDE.md](SETUP_GUIDE.md)**.

## Tech Stack
- **Backend:** Laravel 12, PHP 8.2+, MySQL / MariaDB (`daxton_itss_test_1`)
- **Frontend:** Blade, Tailwind CSS v4, Vite 7, GSAP + ScrollTrigger, Lenis Smooth Scroll, Chart.js
- **Key Modules:**
  - Public editorial site with transparent logo, bespoke photography, ROI Estimator, `@daxtonitss` Instagram Hub, Careers (PDF upload), Blog, and **Appi AI v2**
  - Full CRUD **Admin Suite** (`/admin/login`): Analytics, Kanban Leads, **Daxfyn Finance**, **Profit/Loss, Indian GST & 6-Month Forecast**, **Digital Marketing Agency Hub**, Jobs CMS, Blogs CMS, Instagram Gallery Manager, Team/RBAC, Audit Logs & Trash Bin

## Default Local Demo Accounts
> Change these passwords immediately inside **Site Settings** (`/admin/settings`) before deploying publicly.

| Role | Email | Password |
| :--- | :--- | :--- |
| Super Admin | `admin@daxtonitss.com` | `Daxton@2026` |
| Sales | `sales@daxtonitss.com` | `Sales@2026` |
| HR | `hr@daxtonitss.com` | `Hr@2026` |
| Marketing | `agency@daxtonitss.com` | `Agency@2026` |
