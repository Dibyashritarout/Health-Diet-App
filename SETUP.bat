@echo off
echo ========================================
echo Health Diet App - Setup Instructions
echo ========================================
echo.
echo You need to install the following:
echo.
echo 1. XAMPP (Recommended - All-in-one)
echo    Download from: https://www.apachefriends.org/
echo.
echo 2. OR Install Separately:
echo    - PHP: https://windows.php.net/download/
echo    - MySQL: https://dev.mysql.com/downloads/mysql/
echo    - Or use SQLite (no separate installation needed)
echo.
echo ========================================
echo Quick Start with XAMPP:
echo ========================================
echo.
echo 1. Download and install XAMPP
echo 2. Start Apache and MySQL from XAMPP Control Panel
echo 3. Copy this project to: C:\xampp\htdocs\
echo 4. Visit: http://localhost/phpmyadmin
echo 5. Create database: health_diet_app
echo 6. Import: database/schema.sql
echo 7. Open: http://localhost/Health-Diet-App/welcome.php
echo.
echo ========================================
echo Alternative: Use PHP Built-in Server
echo ========================================
echo.
echo If you have PHP installed:
echo 1. cd to project directory
echo 2. Run: php -S localhost:8000
echo 3. Open: http://localhost:8000/welcome.php
echo.
echo Note: You still need MySQL for database
echo.
pause
