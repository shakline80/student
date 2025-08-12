# Driving School Management System

A comprehensive PHP MVC application for managing driving school operations including students, instructors, lessons, and invoices.

## Features

- **User Management**: Admin, instructor, and student roles with authentication
- **Student Management**: Add, edit, and manage student information
- **Instructor Management**: Track instructor details and assignments
- **Lesson Scheduling**: Schedule and manage driving lessons
- **Invoice Management**: Create and track student invoices
- **Dashboard**: Overview of key metrics and recent activities
- **Responsive Design**: Modern, mobile-friendly interface

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Architecture**: MVC (Model-View-Controller) pattern
- **Authentication**: Session-based with password hashing
- **Routing**: Custom router with parameter support

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (optional)

### Setup Instructions

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd origin_driving_school_mvc
   ```

2. **Configure the database**
   - Create a MySQL database
   - Update database credentials in `config/config.php`
   - Run the database seeder:
     ```bash
     php seeds/demo_seed.php
     ```

3. **Configure web server**
   - Point document root to the `public/` directory
   - Ensure `.htaccess` is enabled for URL rewriting
   - Set proper permissions on directories

4. **Access the application**
   - Navigate to your web server URL
   - Login with default admin credentials:
     - Email: `admin@drivingschool.com`
     - Password: `admin123`

## Project Structure

```
origin_driving_school_mvc/
├── public/                 # Public web root
│   ├── .htaccess         # URL rewriting rules
│   ├── index.php         # Main entry point
│   └── assets/           # CSS, JS, images
├── config/               # Configuration files
│   └── config.php        # Database and app settings
├── core/                 # Core framework classes
│   ├── Router.php        # URL routing
│   ├── Controller.php    # Base controller
│   ├── Model.php         # Base model
│   └── Auth.php          # Authentication
├── helpers/              # Helper functions
│   └── functions.php     # Utility functions
├── controllers/          # Application controllers
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── StudentController.php
│   ├── InstructorController.php
│   ├── LessonController.php
│   └── InvoiceController.php
├── models/               # Data models
│   ├── User.php
│   ├── Student.php
│   ├── Instructor.php
│   ├── Lesson.php
│   ├── Invoice.php
│   └── ... (other models)
├── views/                # View templates
│   ├── layouts/          # Layout templates
│   ├── auth/             # Authentication views
│   ├── dashboard/        # Dashboard views
│   ├── students/         # Student management views
│   ├── instructors/      # Instructor management views
│   ├── lessons/          # Lesson management views
│   └── invoices/         # Invoice management views
└── seeds/                # Database seeders
    └── demo_seed.php     # Sample data
```

## Usage

### Authentication

The system uses session-based authentication with role-based access control:

- **Admin**: Full access to all features
- **Instructor**: Access to assigned students and lessons
- **Student**: Limited access to personal information

### Managing Students

1. Navigate to Students section
2. Click "Add New Student" to create student records
3. Fill in required information (name, email, phone, etc.)
4. Assign an instructor if desired
5. Save the student record

### Scheduling Lessons

1. Go to Lessons section
2. Click "Schedule New Lesson"
3. Select student and instructor
4. Choose date, time, and duration
5. Add location and notes
6. Save the lesson

### Creating Invoices

1. Navigate to Invoices section
2. Click "Create New Invoice"
3. Select student and course
4. Set amount and due date
5. Add description and notes
6. Generate invoice

## Configuration

### Database Settings

Update `config/config.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### Application Settings

Modify application constants as needed:

```php
define('APP_NAME', 'Your Driving School Name');
define('APP_URL', 'https://yourdomain.com');
define('DEBUG_MODE', false); // Set to false in production
```

## Security Features

- Password hashing using bcrypt
- CSRF protection
- SQL injection prevention with prepared statements
- XSS protection with output escaping
- Session security
- Role-based access control

## Customization

### Adding New Features

1. Create controller in `controllers/` directory
2. Add routes in `public/index.php`
3. Create views in `views/` directory
4. Add models if needed in `models/` directory

### Styling

- Main styles are in `public/assets/css/style.css`
- Customize colors, fonts, and layout as needed
- Responsive design included

## Troubleshooting

### Common Issues

1. **404 Errors**: Ensure `.htaccess` is enabled and mod_rewrite is active
2. **Database Connection**: Verify database credentials and connection
3. **Permission Errors**: Check file and directory permissions
4. **Session Issues**: Ensure PHP sessions are working properly

### Debug Mode

Enable debug mode in `config/config.php` for detailed error messages:

```php
define('DEBUG_MODE', true);
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For support and questions:
- Create an issue in the repository
- Contact the development team
- Check the documentation

## Changelog

### Version 1.0.0
- Initial release
- Basic CRUD operations for all entities
- Authentication system
- Dashboard with statistics
- Responsive design
- Database seeder with sample data
