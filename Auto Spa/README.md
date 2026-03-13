# Auto Spa / Car Wash Website

A complete, professional Auto Spa and Car Wash website built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features

- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Modern, clean UI
- ✅ Complete booking system
- ✅ Admin dashboard for managing bookings
- ✅ Secure admin authentication
- ✅ Contact form
- ✅ Service pages with pricing
- ✅ Database-driven bookings

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Security:** Prepared statements for SQL queries

## Project Structure

```
Auto Spa/
│
├── index.html              # Home page
├── about.html              # About Us page
├── services.html           # Services & Pricing page
├── booking.html            # Booking form page
├── contact.html            # Contact page
├── admin_login.php         # Admin login page
│
├── css/
│   └── style.css          # Main stylesheet
│
├── js/
│   └── script.js          # JavaScript for interactivity
│
├── php/
│   ├── config.php         # Database configuration
│   ├── process_booking.php    # Booking form handler
│   ├── process_contact.php    # Contact form handler
│   ├── admin_login.php        # Admin authentication
│   ├── admin_dashboard.php    # Admin bookings dashboard
│   └── admin_logout.php       # Admin logout handler
│
├── images/                # Image directory (for future use)
│
├── database.sql           # Database schema
└── README.md             # This file
```

## Setup Instructions

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- Apache/Nginx web server (or use PHP built-in server)
- Web browser

### Step 1: Database Setup

1. Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line)
2. Create a new database:
   ```sql
   CREATE DATABASE auto_spa;
   ```
3. Import the database schema:
   ```bash
   mysql -u root -p auto_spa < database.sql
   ```
   Or copy and paste the contents of `database.sql` into your MySQL client and execute it.

### Step 2: Database Configuration

1. Open `php/config.php`
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');  // Your MySQL host
   define('DB_USER', 'root');       // Your MySQL username
   define('DB_PASS', '');           // Your MySQL password
   define('DB_NAME', 'auto_spa');   // Database name
   ```

### Step 3: Setup Admin Credentials

1. After importing the database, run the setup script:
   - Via browser: `http://localhost:8000/php/setup_admin_password.php`
   - Or via command line: `php php/setup_admin_password.php`

2. Default credentials will be created:
   - **Username:** `admin`
   - **Password:** `admin123`

3. **⚠️ IMPORTANT:** 
   - Delete `php/setup_admin_password.php` after use for security!
   - Change the default password after first login in a production environment!

**Note:** You can edit `php/setup_admin_password.php` to change the default password before running it.

### Step 4: Web Server Setup

#### Option A: Using PHP Built-in Server (Development)

1. Open terminal/command prompt in the project directory
2. Run:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and navigate to: `http://localhost:8000`

#### Option B: Using XAMPP/WAMP/MAMP

1. Copy the project folder to:
   - **XAMPP:** `C:\xampp\htdocs\Auto Spa` (Windows) or `/Applications/XAMPP/htdocs/Auto Spa` (Mac)
   - **WAMP:** `C:\wamp64\www\Auto Spa`
   - **MAMP:** `/Applications/MAMP/htdocs/Auto Spa`

2. Start Apache and MySQL from the control panel
3. Open your browser and navigate to: `http://localhost/Auto Spa`

#### Option C: Using a Custom Virtual Host

Configure your web server to point to the project directory as the document root.

### Step 5: Testing

1. **Home Page:** Visit `http://localhost:8000/index.html`
2. **Booking:** Fill out the booking form and submit
3. **Admin Login:** Visit `http://localhost:8000/admin_login.php`
   - Username: `admin`
   - Password: `admin123`
4. **Admin Dashboard:** View and manage bookings after logging in

## Pages Overview

### Public Pages

- **Home (index.html):** Hero section, services overview, call-to-action
- **About Us (about.html):** Company information, mission, values
- **Services (services.html):** Detailed service listings with pricing cards
- **Booking (booking.html):** Online booking form with date/time selection
- **Contact (contact.html):** Contact form and location information

### Admin Pages

- **Admin Login (admin_login.php):** Secure login page
- **Admin Dashboard (admin_dashboard.php):** View and manage all bookings

## Database Tables

### users
Stores admin login credentials.

### services
Contains service information (name, description, price, duration).

### bookings
Stores customer booking information (name, email, phone, service, date, time, status).

## Security Features

- ✅ Prepared statements for all database queries (SQL injection protection)
- ✅ Password hashing using PHP's `password_hash()` function
- ✅ Session-based authentication for admin
- ✅ Input validation and sanitization
- ✅ CSRF protection ready (can be added)

## Customization

### Changing Colors

Edit CSS variables in `css/style.css`:

```css
:root {
    --primary-color: #007bff;    /* Main brand color */
    --secondary-color: #0056b3;  /* Secondary color */
    --accent-color: #28a745;     /* Accent/green color */
}
```

### Adding Services

Services can be added directly to the database:

```sql
INSERT INTO services (service_name, description, price, duration) 
VALUES ('New Service', 'Service description', 50.00, 60);
```

Or modify the booking form in `booking.html` to include the new service.

### Email Notifications

To enable email notifications:

1. Uncomment the email code in `php/process_contact.php`
2. Configure PHP's `mail()` function or use a library like PHPMailer
3. For booking confirmations, add email sending to `php/process_booking.php`

## Troubleshooting

### Database Connection Error

- Verify MySQL is running
- Check credentials in `php/config.php`
- Ensure the database `auto_spa` exists
- Check user permissions

### Booking Form Not Working

- Ensure PHP is running
- Check file permissions
- Verify database connection
- Check PHP error logs

### Admin Login Not Working

- Verify the default admin user exists in the database
- Try resetting the password using the script in Step 3
- Check session settings in PHP configuration

### CSS/JS Not Loading

- Check file paths (relative paths are used)
- Verify files exist in `css/` and `js/` directories
- Check browser console for 404 errors

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Future Enhancements

- Email notification system
- Payment integration
- Customer account system
- Booking calendar view
- Service availability checker
- Multi-language support
- Image gallery
- Customer reviews

## License

This project is open source and available for educational and commercial use.

## Support

For issues or questions, please check the troubleshooting section above or review the code comments for additional guidance.

---

**Note:** This is a development-ready project. For production deployment, ensure to:
- Change default admin password
- Enable HTTPS
- Configure proper error handling
- Set up backup system
- Review and harden security settings
- Configure email sending
- Add CSRF protection
- Set up proper file permissions
