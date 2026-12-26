@echo off
rem Starts the dashboard on this computer: http://localhost:8011   (close the window to stop it)
start "Dashboard MySQL" /min "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqld.exe" --no-defaults --datadir=D:/DMS-Projects/eduex-dashboard-mysql --port=3308 --bind-address=127.0.0.1 --mysqlx=OFF --console
timeout /t 5 >nul
cd /d "%~dp0"
set PHP_INI_SCAN_DIR=%~dp0php-local
php artisan serve --port=8011
