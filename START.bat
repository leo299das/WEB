@echo off
title Daxton ITSS - Local Server
color 0F
cd /d "%~dp0"

echo.
echo ==================================================================
echo   STARTING DAXTON ITSS ^(http://127.0.0.1:8000^)
echo ==================================================================
echo.

:: Quick check that MySQL is running
php -r "try { new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); } catch (Throwable $e) { exit(1); }"
if errorlevel 1 (
    echo [WARNING] MySQL is not running on port 3306!
    echo Please open XAMPP Control Panel and click START next to MySQL.
    echo.
    pause
    exit /b 1
)

echo [OK] MySQL is running.
echo [..] Launching browser at http://127.0.0.1:8000 ...
echo [TIP] Keep this black window open while using the website. Press Ctrl+C to stop.
echo.

start "" cmd /c "timeout /t 2 /nobreak >nul && start http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000
