# 🥗 Health Diet App

A comprehensive PHP web application for tracking daily nutrition, managing meals, and achieving health goals.

## Features

### Core Features
- **User Authentication**: Secure registration and login system with password hashing
- **Dashboard**: Real-time overview of daily calorie intake and macronutrients
- **Meal Tracking**: Log meals with detailed nutrition information
- **Profile Management**: Update personal information and fitness goals
- **Progress Tracking**: Monitor calories, protein, carbs, and fats with visual indicators
- **BMI Calculator**: Automatic BMI calculation based on height and weight
- **Reports**: Weekly and monthly nutrition reports with charts

### Frontend Features ✨
- **Interactive Charts**: Beautiful data visualizations for nutrition tracking
- **Dark Mode**: Toggle between light and dark themes for comfortable viewing
- **Responsive Design**: Fully mobile-friendly interface that works on all devices
- **Real-time Animations**: Smooth transitions and progress bar animations
- **Icon System**: Font Awesome icons for better visual communication
- **Search & Filter**: Quickly find meals with real-time search
- **Export Data**: Download reports as CSV files
- **Print Reports**: Printer-friendly report layouts
- **Quick Add**: Save and reuse recent meals with one click
- **Tooltips**: Helpful hints on hover for better user experience
- **Mobile Menu**: Hamburger menu for mobile navigation
- **Form Validation**: Real-time form validation with visual feedback
- **Notifications**: Toast notifications for success/error messages
- **Loading States**: Visual feedback for asynchronous operations

### Advanced Features
- **Chart Visualization**: Donut charts, line charts, and bar charts for data analysis
- **Weekly Reports**: Track your progress over the last 7 days
- **Monthly Statistics**: Comprehensive monthly nutrition summaries
- **Macro Breakdown**: Visual distribution of protein, carbs, and fats
- **Goal-based Recommendations**: Personalized calorie targets based on fitness goals
- **Local Storage**: Browser-based storage for quick meal additions
- **Keyboard Navigation**: Full keyboard accessibility support

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Architecture**: MVC-inspired structure

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- phpMyAdmin (optional, for database management)

### Setup Steps

1. **Clone or Download** this project to your web server directory (e.g., `htdocs` for XAMPP or `www` for WAMP)

2. **Create Database**:
   - Open phpMyAdmin or MySQL command line
   - Run the SQL script from `database/schema.sql`
   ```sql
   source database/schema.sql
   ```

3. **Configure Database Connection**:
   - Open `config/database.php`
   - Update the database credentials if needed:
   ```php
   $host = 'localhost';
   $dbname = 'health_diet_app';
   $username = 'root';
   $password = ''; // Your MySQL password
   ```

4. **Start Your Web Server**:
   - For XAMPP: Start Apache and MySQL
   - For WAMP: Start all services

5. **Access the Application**:
   - Open your browser and navigate to: `http://localhost/Health%20Diet%20App/`
   - Or: `http://localhost:8000` if using PHP built-in server

### Using PHP Built-in Server (Alternative)

```bash
cd "Health Diet App"
php -S localhost:8000
```

Then visit: `http://localhost:8000`

## Usage

### First Time Setup

1. **Visit Landing Page** (Optional):
   - Navigate to `welcome.php` for an introduction
   - Or go directly to `login.php`

2. **Register a New Account**:
   - Click "Register here" on the login page
   - Fill in your details (name, email, password)
   - Optionally add age, weight, height, and fitness goal
   - Click "Register"

2. **Login**:
   - Use your email and password to log in
   - You'll be redirected to your dashboard

3. **Add Your First Meal**:
   - Click "Add Meal" button on the dashboard
   - Enter meal details and nutrition information
   - Click "Add Meal" to save

4. **Track Your Progress**:
   - View daily statistics on the dashboard
   - Monitor your calorie intake vs. recommended amount
   - Check macronutrient breakdown

5. **Update Your Profile**:
   - Click "Profile" in the navigation
   - Update your personal information
   - Change your fitness goal as needed

### Advanced Features

**Dark Mode**:
- Toggle the moon icon in the header to switch between light/dark themes
- Your preference is saved in browser storage

**Reports & Analytics**:
- Click "Reports" to view weekly and monthly statistics
- Visual charts show your calorie trends
- Export data to CSV for further analysis

**Quick Add Meals**:
- Recent meals are automatically saved
- Use quick-add buttons to log frequently eaten meals
- Saves time on repetitive entries

**Search & Filter**:
- Use the search box on the dashboard to find specific meals
- Real-time filtering as you type

**Export & Print**:
- Export your meal data to CSV format
- Print-friendly reports for sharing with nutritionists

## Project Structure

```
Health Diet App/
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet with dark mode
│   │   └── reports.css        # Reports page styles
│   └── js/
│       ├── main.js            # Core JavaScript functionality
│       └── charts.js          # Chart visualization library
├── config/
│   └── database.php           # Database configuration
├── database/
│   └── schema.sql             # Database schema
├── includes/
│   ├── header.php             # Header template with navigation
│   └── footer.php             # Footer template
├── index.php                  # Main dashboard with charts
├── login.php                  # Login page with icons
├── register.php               # Registration page
├── add_meal.php               # Add meal form with quick-add
├── delete_meal.php            # Delete meal handler
├── profile.php                # User profile page with BMI
├── reports.php                # Weekly/monthly reports
├── welcome.php                # Animated landing page
├── logout.php                 # Logout handler
└── README.md                  # This file
```

## Features Explained

### Dashboard
- Real-time calorie tracking with animated progress bars
- Daily macronutrient breakdown (protein, carbs, fats)
- Visual progress indicators with color-coded cards
- Interactive donut chart showing nutrition distribution
- List of all meals for the day with icons
- Quick access to add new meals
- Search functionality to filter meals

### Meal Tracking
- Log meals with custom names and icons
- Record calories and macronutrients
- Set meal date and time
- View meal history with visual cards
- Edit or delete entries with confirmation
- Quick-add from recent meals
- Local storage for frequently eaten meals

### Reports & Analytics
- Weekly calorie trend line chart
- 7-day nutrition breakdown table
- Monthly statistics and averages
- Days logged counter
- Export to CSV functionality
- Print-friendly layout

### Profile Management
- Update personal information
- Set fitness goals (weight loss, maintenance, muscle gain)
- Real-time BMI calculator
- Track BMI category (underweight, normal, overweight, obese)
- View account statistics
- Member since date

### User Interface
- Modern gradient design with purple theme
- Fully responsive mobile layout
- Hamburger menu for mobile devices
- Font Awesome icons throughout
- Smooth animations and transitions
- Dark mode support
- Tooltips for better UX
- Toast notifications
- Loading indicators

### Smart Recommendations
- Personalized calorie targets based on fitness goals
- Weight Loss: Lower calorie target
- Maintenance: Balanced approach
- Muscle Gain: Higher calorie target

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection protection with prepared statements
- Session-based authentication
- XSS protection with `htmlspecialchars()`

## Default Credentials (for testing)

After installation, you'll need to register your own account. There are no default credentials.

## Customization

### Changing Colors
Edit `assets/css/style.css` and modify the gradient colors:
```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### Adjusting Calorie Targets
Modify the logic in `index.php`:
```php
$recommended_calories = 2000; // Base value
if ($user['goal'] == 'weight_loss') {
    $recommended_calories = 1800;
} elseif ($user['goal'] == 'muscle_gain') {
    $recommended_calories = 2500;
}
```

### Adding Custom Icons
The app uses Font Awesome 6.0. Add new icons by including the appropriate class:
```html
<i class="fas fa-icon-name"></i>
```

### Customizing Charts
Edit `assets/js/charts.js` to modify chart colors, sizes, or types:
```javascript
chart.drawDonutChart(
    [protein, carbs, fats],
    ['Protein', 'Carbs', 'Fats'],
    ['#667eea', '#764ba2', '#f093fb']  // Change these colors
);
```

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `config/database.php`
- Ensure the database `health_diet_app` exists

### Page Not Found (404)
- Check if all PHP files are in the correct directory
- Verify web server configuration
- Check file permissions

### Styling Issues
- Clear browser cache
- Check if `assets/css/style.css` is accessible
- Verify file paths in HTML
- Ensure Font Awesome CDN is loading

### JavaScript Not Working
- Check browser console for errors
- Verify `assets/js/main.js` and `assets/js/charts.js` are loaded
- Clear browser cache
- Check file paths in script tags

### Charts Not Displaying
- Ensure canvas elements have correct IDs
- Check that data attributes are properly set
- Verify JavaScript files are loaded in correct order

## Future Enhancements

- [x] Weekly/Monthly nutrition reports ✅
- [x] Interactive charts and visualizations ✅
- [x] Dark mode support ✅
- [x] Export data to CSV ✅
- [x] Mobile-responsive design ✅
- [ ] Food database with searchable items
- [ ] Barcode scanner for quick entry
- [ ] Exercise tracking integration
- [ ] Water intake monitoring
- [ ] Weight tracking with graphs
- [ ] Meal planning feature
- [ ] Recipe management system
- [ ] Social sharing capabilities
- [ ] API integration for food data
- [ ] Progressive Web App (PWA)
- [ ] Push notifications
- [ ] Multi-language support
- [ ] Integration with fitness trackers

## License

This project is open-source and available for educational purposes.

## Support

For issues or questions, please create an issue in the project repository.

## Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

---

**Built with ❤️ for healthier living!**
