# Health Diet App - Quick Setup Guide

## Prerequisites Check

Before running the app, you need:
- ✅ PHP 7.4 or higher
- ✅ MySQL 5.7 or higher
- ✅ Web server (Apache/Nginx) OR PHP built-in server

## Installation Methods

### Method 1: XAMPP (Easiest - Recommended)

**Step 1: Download XAMPP**
1. Visit: https://www.apachefriends.org/
2. Download XAMPP for Windows
3. Install to default location (C:\xampp)

**Step 2: Move Project**
```powershell
# Option A: Copy files
xcopy "c:\Users\routd\OneDrive\Desktop\Health Diet App" "C:\xampp\htdocs\Health-Diet-App\" /E /I

# Option B: Or move the entire folder
move "c:\Users\routd\OneDrive\Desktop\Health Diet App" "C:\xampp\htdocs\Health-Diet-App"
```

**Step 3: Start Services**
1. Open XAMPP Control Panel (from Start Menu)
2. Click "Start" for Apache
3. Click "Start" for MySQL

**Step 4: Setup Database**
1. Open browser: http://localhost/phpmyadmin
2. Click "New" to create database
3. Name it: `health_diet_app`
4. Click on the database name
5. Click "Import" tab
6. Choose file: `database/schema.sql`
7. Click "Go"

**Step 5: Configure Database**
Open: `C:\xampp\htdocs\Health-Diet-App\config\database.php`

Default settings should work:
```php
$host = 'localhost';
$dbname = 'health_diet_app';
$username = 'root';
$password = ''; // Empty for XAMPP
```

**Step 6: Access Your App**
Open browser and visit:
- Landing page: http://localhost/Health-Diet-App/welcome.php
- Login: http://localhost/Health-Diet-App/login.php
- Register: http://localhost/Health-Diet-App/register.php

---

### Method 2: PHP Built-in Server (For Development)

**Step 1: Install PHP**
1. Download from: https://windows.php.net/download/
2. Extract to: C:\php
3. Add to PATH environment variable

**Step 2: Install MySQL**
1. Download from: https://dev.mysql.com/downloads/mysql/
2. Install and note the root password

**Step 3: Setup Database**
```powershell
# Connect to MySQL
mysql -u root -p

# Create database
CREATE DATABASE health_diet_app;
USE health_diet_app;

# Import schema
source c:/Users/routd/OneDrive/Desktop/Health Diet App/database/schema.sql;
```

**Step 4: Update Database Config**
Edit `config/database.php` with your MySQL password

**Step 5: Start PHP Server**
```powershell
cd "c:\Users\routd\OneDrive\Desktop\Health Diet App"
php -S localhost:8000
```

**Step 6: Access Your App**
Open browser: http://localhost:8000/welcome.php

---

### Method 3: WAMP Server

1. Download WAMP: http://www.wampserver.com/
2. Install to default location
3. Follow similar steps as XAMPP

---

## First Time Usage

1. **Register Account**
   - Click "Sign Up" or "Register"
   - Fill in your details
   - Set your fitness goal

2. **Login**
   - Use your email and password

3. **Start Tracking**
   - Add your first meal
   - View dashboard statistics
   - Check reports

---

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify credentials in `config/database.php`
- Ensure database `health_diet_app` exists

### Page Not Found (404)
- Check if Apache/PHP server is running
- Verify file paths
- Check URL spelling

If you moved the project into XAMPP's `htdocs` folder but still see a 404 page, a common cause is that the folder name contains spaces. For example, `C:\xampp\htdocs\Health Diet App` (with spaces) requires URL-encoding in the browser.

Quick fixes:

- Use a URL-encoded path in the browser:

   `http://localhost/Health%20Diet%20App/` or `http://localhost/Health%20Diet%20App/welcome.php`

- Or (recommended) rename the folder to remove spaces so the URL is cleaner. Run this in PowerShell (as administrator if needed):

```powershell
# Rename the folder to use a hyphen (safer for URLs)
Rename-Item -LiteralPath "C:\xampp\htdocs\Health Diet App" -NewName "Health-Diet-App"
```

After renaming, open one of these URLs:

```
http://localhost/Health-Diet-App/
http://localhost/Health-Diet-App/welcome.php
```

If you still get 404:

- Restart Apache from the XAMPP Control Panel (Stop → Start).
- Clear browser cache (Ctrl+F5) and try again.
- Verify the folder contents: `C:\xampp\htdocs\Health-Diet-App` contains `index.php`, `welcome.php`, etc.

### CSS/JS Not Loading
- Clear browser cache (Ctrl + F5)
- Check file paths in HTML
- Verify server is serving static files

### Port Already in Use
If port 80 (Apache) or 3306 (MySQL) is taken:
- Change Apache port in XAMPP config
- Or stop other services using these ports

---

## Quick Command Reference

### XAMPP Commands
```powershell
# Start XAMPP Control Panel
Start-Process "C:\xampp\xampp-control.exe"
```

### PHP Built-in Server
```powershell
# Navigate to project
cd "c:\Users\routd\OneDrive\Desktop\Health Diet App"

# Start server
php -S localhost:8000

# Start on different port
php -S localhost:8080
```

### MySQL Commands
```sql
-- Show databases
SHOW DATABASES;

-- Use database
USE health_diet_app;

-- Show tables
SHOW TABLES;

-- View users
SELECT * FROM users;

-- View meals
SELECT * FROM meals;
```

---

## Testing Checklist

After setup, test these features:
- [ ] Register new account
- [ ] Login with credentials
- [ ] Add a meal
- [ ] View dashboard with statistics
- [ ] Check reports page
- [ ] Update profile
- [ ] Toggle dark mode
- [ ] Export data to CSV
- [ ] Delete a meal
- [ ] Logout

---

## Support

If you encounter issues:
1. Check XAMPP/WAMP error logs
2. View browser console (F12) for JavaScript errors
3. Check PHP error log
4. Verify all prerequisites are installed

---

## Next Steps

Once running, explore:
- 🎨 Customize colors in `assets/css/style.css`
- 📊 Add more chart types in `assets/js/charts.js`
- 🌐 Add more features to the app
- 🔒 Configure for production deployment

---

**Need Help?** Re-run `SETUP.bat` for quick reference!
