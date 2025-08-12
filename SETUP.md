# Driving School MVC Application - Setup Guide

## Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.2+)
- Apache/Nginx web server
- Composer (optional, for dependency management)

## Installation Steps

### 1. Database Setup
1. Create a new MySQL database:
   ```sql
   CREATE DATABASE driving_school_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the database schema:
   ```bash
   mysql -u your_username -p driving_school_db < database_schema.sql
   ```

3. Update database credentials in `config/config.php`:
   ```php
   define("DB_HOST", "localhost");
   define("DB_NAME", "driving_school_db");
   define("DB_USER", "your_username");
   define("DB_PASS", "your_password");
   ```

### 2. Web Server Configuration

#### Apache (.htaccess is already configured)
- Ensure mod_rewrite is enabled
- Point your document root to the `public/` directory
- The `.htaccess` file will handle URL rewriting

#### Nginx
Add this to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 3. File Permissions
Ensure the following directories are writable:
```bash
chmod 755 uploads/
chmod 644 config/config.php
```

### 4. Application Configuration
Update the following in `config/config.php`:
- `APP_URL`: Your application's public URL
- `JWT_SECRET`: A secure random string for JWT tokens
- `SMTP_*`: Email configuration if using SMTP

### 5. Initial Login
Default admin credentials:
- Email: admin@drivingschool.com
- Password: password

**Important**: Change these credentials after first login!

## Directory Structure
```
origin_driving_school_mvc/
├── config/          # Configuration files
├── core/            # Core framework classes
├── controllers/     # Application controllers
├── models/          # Database models
├── views/           # View templates
├── helpers/         # Helper functions
├── public/          # Public assets and entry point
├── seeds/           # Database seeding scripts
└── uploads/         # File uploads (create this directory)
```

## Features
- **User Management**: Admin, Manager, Instructor, Student roles
- **Student Management**: CRUD operations, progress tracking
- **Instructor Management**: Assignment, scheduling
- **Lesson Scheduling**: Calendar-based lesson management
- **Invoice Management**: Billing and payment tracking
- **Course Management**: Course enrollment and progress
- **Vehicle Management**: Fleet tracking and maintenance
- **Communication**: Internal messaging system
- **Reporting**: Dashboard with statistics

## Security Features
- Password hashing with BCRYPT
- CSRF protection
- XSS prevention
- Session management
- Role-based access control
- Input validation and sanitization

## Customization
- Modify `views/layouts/header.php` and `footer.php` for branding
- Update `public/assets/css/style.css` for styling
- Add new models in `models/` directory
- Create new controllers in `controllers/` directory
- Add new views in `views/` directory

## Troubleshooting
- Check error logs in your web server configuration
- Ensure database connection details are correct
- Verify file permissions are set correctly
- Check that mod_rewrite is enabled (Apache)

## Support
For issues or questions, check the README.md file or refer to the code comments.
