@echo off
title Daxton ITSS - Local Installer
color 0F
echo.
echo ==================================================================
echo   DAXTON ITSS - LOCAL WEBSITE ^& ADMIN SUITE INSTALLER
echo ==================================================================
echo.

cd /d "%~dp0"

:: 1. Check PHP
where php >nul 2>nul
if errorlevel 1 (
    echo [ERROR] PHP not found in PATH.
    echo Please install XAMPP ^(PHP 8.2+^) from https://www.apachefriends.org/
    echo and add C:\xampp\php to your Windows PATH, then re-run INSTALL.bat.
    pause
    exit /b 1
)
for /f "tokens=*" %%v in ('php -r "echo PHP_VERSION;"') do set PHPVER=%%v
echo [OK] PHP detected: %PHPVER%

:: 2. Check XAMPP MySQL connection & create database daxton_itss_test_1
echo [..] Checking MySQL connection ^(127.0.0.1:3306, user: root^)...
php -r "try { $p = new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); $p->exec('CREATE DATABASE IF NOT EXISTS `daxton_itss_test_1` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); echo '[OK] MySQL connected ^& database daxton_itss_test_1 ready' . PHP_EOL; } catch (Throwable $e) { echo '[ERROR] ' . $e->getMessage() . PHP_EOL; exit(1); }"
if errorlevel 1 (
    echo.
    echo [ACTION REQUIRED] Open XAMPP Control Panel and click START next to MySQL,
    echo then double-click INSTALL.bat again.
    pause
    exit /b 1
)

:: 3. Ensure .env exists
if not exist ".env" (
    echo [..] Creating .env from .env.example...
    copy /Y ".env.example" ".env" >nul
    echo [OK] .env created.
) else (
    echo [OK] Existing .env found.
)

:: 4. Composer dependencies (only if vendor folder is missing)
if not exist "vendor\autoload.php" (
    where composer >nul 2>nul
    if errorlevel 1 (
        echo [ERROR] vendor\ folder is missing and Composer is not installed.
        echo Install Composer from https://getcomposer.org/download/ and re-run.
        pause
        exit /b 1
    )
    echo [..] Installing PHP packages ^(composer install^)...
    call composer install --no-interaction --prefer-dist
    if errorlevel 1 (
        echo [ERROR] composer install failed.
        pause
        exit /b 1
    )
) else (
    echo [OK] PHP vendor\ packages already present.
)

:: 5. App key
findstr /R "^APP_KEY=base64:" .env >nul
if errorlevel 1 (
    echo [..] Generating application key...
    php artisan key:generate --force
) else (
    echo [OK] APP_KEY already configured.
)

:: 6. Auto-import SQL dump (if empty DB) + Migrate & Seed MySQL database
echo [..] Clearing config cache and checking database tables...
php artisan config:clear
php -r "try { $p = new PDO('mysql:host=127.0.0.1;port=3306;dbname=daxton_itss_test_1', 'root', ''); exit(count($p->query('SHOW TABLES')->fetchAll()) > 0 ? 0 : 1); } catch (Throwable $e) { exit(1); }"
if errorlevel 1 (
    if exist "database\daxton_itss_test_1.sql" (
        echo [..] Importing database\daxton_itss_test_1.sql automatically...
        if exist "C:\xampp\mysql\bin\mysql.exe" (
            "C:\xampp\mysql\bin\mysql.exe" -u root -h 127.0.0.1 -P 3306 --default-character-set=utf8mb4 daxton_itss_test_1 < "database\daxton_itss_test_1.sql"
        ) else (
            where mysql >nul 2>nul
            if not errorlevel 1 (
                mysql -u root -h 127.0.0.1 -P 3306 --default-character-set=utf8mb4 daxton_itss_test_1 < "database\daxton_itss_test_1.sql"
            ) else (
                echo [..] mysql.exe not found — running Laravel migrations and seeders instead...
            )
        )
    )
) else (
    echo [OK] Database daxton_itss_test_1 already has tables ^(keeping existing data^).
)

echo [..] Running any pending MySQL migrations...
php artisan migrate --force
if errorlevel 1 (
    echo [ERROR] Database migration failed. Check .env DB credentials and MySQL status.
    pause
    exit /b 1
)

php -r "try { $p = new PDO('mysql:host=127.0.0.1;port=3306;dbname=daxton_itss_test_1', 'root', ''); exit(((int)$p->query('SELECT COUNT(*) FROM users')->fetchColumn()) > 0 ? 0 : 1); } catch (Throwable $e) { exit(1); }"
if errorlevel 1 (
    echo [..] Seeding default admin accounts ^& sample data...
    php artisan db:seed --force
    php artisan db:seed --class=SuiteSeeder --force
) else (
    echo [OK] Admin accounts ^& sample data already loaded.
)

:: 7. Storage symlink for uploaded Instagram photos
if not exist "public\storage" (
    php artisan storage:link
) else (
    echo [OK] Storage link already exists.
)

:: 8. Frontend assets
if not exist "public\build\manifest.json" (
    where npm >nul 2>nul
    if errorlevel 1 (
        echo [WARNING] Node.js/npm not found and compiled assets missing.
        echo Install Node.js LTS from https://nodejs.org/ and run: npm install ^& npm run build
    ) else (
        echo [..] Installing frontend packages ^& building assets...
        if not exist "node_modules" call npm install --no-audit --no-fund
        call npm run build
    )
) else (
    echo [OK] Compiled frontend assets ^(public\build^) ready.
)

echo.
echo ==================================================================
echo   INSTALLATION COMPLETE!
echo ==================================================================
echo.
echo   Website URL  : http://127.0.0.1:8000
echo   Admin Portal : http://127.0.0.1:8000/admin/login
echo.
echo   Default Logins:
echo     Super Admin : admin@daxtonitss.com   / Daxton@2026
echo     Sales       : sales@daxtonitss.com   / Sales@2026
echo     HR          : hr@daxtonitss.com      / Hr@2026
echo     Marketing   : agency@daxtonitss.com  / Agency@2026
echo.
echo   Next Step: Double-click START.bat anytime to launch the website!
echo ==================================================================
echo.
pause
