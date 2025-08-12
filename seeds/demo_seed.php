<?php
/**
 * Demo Data Seeder
 * 
 * This file contains sample data for the driving school application.
 * Run this file to populate the database with demo data.
 */

require_once '../config/config.php';

try {
    $db = getDBConnection();
    
    echo "Starting database seeding...\n";
    
    // Create users table
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'instructor', 'student') NOT NULL DEFAULT 'student',
        status ENUM('active', 'inactive', 'deleted') NOT NULL DEFAULT 'active',
        phone VARCHAR(20),
        address TEXT,
        profile_image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Create students table
    $db->exec("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        date_of_birth DATE,
        address TEXT,
        emergency_contact TEXT,
        instructor_id INT,
        status ENUM('active', 'inactive', 'deleted') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (instructor_id) REFERENCES users(id) ON DELETE SET NULL
    )");
    
    // Create instructors table
    $db->exec("CREATE TABLE IF NOT EXISTS instructors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        license_number VARCHAR(50) UNIQUE NOT NULL,
        address TEXT,
        hire_date DATE,
        specialization VARCHAR(100),
        status ENUM('active', 'inactive', 'deleted') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Create lessons table
    $db->exec("CREATE TABLE IF NOT EXISTS lessons (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        instructor_id INT NOT NULL,
        lesson_date DATE NOT NULL,
        start_time TIME NOT NULL,
        duration INT NOT NULL COMMENT 'Duration in minutes',
        location VARCHAR(255),
        notes TEXT,
        status ENUM('scheduled', 'in_progress', 'completed', 'cancelled', 'no_show') NOT NULL DEFAULT 'scheduled',
        vehicle_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (instructor_id) REFERENCES instructors(id) ON DELETE CASCADE
    )");
    
    // Create invoices table
    $db->exec("CREATE TABLE IF NOT EXISTS invoices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        invoice_number VARCHAR(50) UNIQUE NOT NULL,
        student_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        due_date DATE NOT NULL,
        description TEXT NOT NULL,
        notes TEXT,
        status ENUM('unpaid', 'partial', 'paid', 'overdue', 'cancelled') NOT NULL DEFAULT 'unpaid',
        course_id INT,
        paid_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
    )");
    
    // Create courses table
    $db->exec("CREATE TABLE IF NOT EXISTS courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        duration INT NOT NULL COMMENT 'Duration in hours',
        status ENUM('active', 'inactive', 'deleted') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Create vehicles table
    $db->exec("CREATE TABLE IF NOT EXISTS vehicles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        make VARCHAR(50) NOT NULL,
        model VARCHAR(50) NOT NULL,
        year INT NOT NULL,
        license_plate VARCHAR(20) UNIQUE NOT NULL,
        color VARCHAR(30),
        status ENUM('active', 'maintenance', 'inactive', 'deleted') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Create payments table
    $db->exec("CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        invoice_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_method ENUM('cash', 'credit_card', 'debit_card', 'bank_transfer', 'check') NOT NULL,
        payment_date DATE NOT NULL,
        reference_number VARCHAR(100),
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
    )");
    
    echo "Tables created successfully!\n";
    
    // Insert demo data
    
    // Insert admin user
    $adminPassword = password_hash('admin123', PASSWORD_BCRYPT);
    $db->exec("INSERT INTO users (first_name, last_name, email, password, role) VALUES 
               ('Admin', 'User', 'admin@drivingschool.com', '{$adminPassword}', 'admin')");
    
    // Insert demo instructors
    $db->exec("INSERT INTO instructors (first_name, last_name, email, phone, license_number, hire_date) VALUES 
               ('John', 'Smith', 'john.smith@drivingschool.com', '555-0101', 'INS-001', '2023-01-15'),
               ('Sarah', 'Johnson', 'sarah.johnson@drivingschool.com', '555-0102', 'INS-002', '2023-02-20'),
               ('Mike', 'Davis', 'mike.davis@drivingschool.com', '555-0103', 'INS-003', '2023-03-10')");
    
    // Insert demo students
    $db->exec("INSERT INTO students (first_name, last_name, email, phone, date_of_birth, instructor_id) VALUES 
               ('Emma', 'Wilson', 'emma.wilson@email.com', '555-0201', '2005-06-15', 1),
               ('James', 'Brown', 'james.brown@email.com', '555-0202', '2004-09-22', 1),
               ('Sophia', 'Garcia', 'sophia.garcia@email.com', '555-0203', '2005-03-08', 2),
               ('William', 'Miller', 'william.miller@email.com', '555-0204', '2004-11-14', 2),
               ('Olivia', 'Taylor', 'olivia.taylor@email.com', '555-0205', '2005-01-30', 3)");
    
    // Insert demo courses
    $db->exec("INSERT INTO courses (name, description, price, duration) VALUES 
               ('Beginner Driver Course', 'Basic driving fundamentals and road safety', 299.99, 20),
               ('Advanced Driving Course', 'Advanced techniques and highway driving', 399.99, 15),
               ('Defensive Driving Course', 'Safety techniques and accident prevention', 199.99, 10)");
    
    // Insert demo vehicles
    $db->exec("INSERT INTO vehicles (make, model, year, license_plate, color) VALUES 
               ('Toyota', 'Corolla', 2020, 'ABC-123', 'White'),
               ('Honda', 'Civic', 2019, 'DEF-456', 'Blue'),
               ('Ford', 'Focus', 2021, 'GHI-789', 'Red')");
    
    // Insert demo lessons
    $db->exec("INSERT INTO lessons (student_id, instructor_id, lesson_date, start_time, duration, location) VALUES 
               (1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', 60, 'Main Street Practice Area'),
               (2, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:30:00', 60, 'Highway 101'),
               (3, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', 90, 'Downtown Area'),
               (4, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:30:00', 60, 'Residential Streets'),
               (5, 3, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '11:00:00', 60, 'Shopping Center Parking')");
    
    // Insert demo invoices
    $db->exec("INSERT INTO invoices (invoice_number, student_id, amount, due_date, description) VALUES 
               ('INV-2024-0001', 1, 299.99, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Beginner Driver Course'),
               ('INV-2024-0002', 2, 299.99, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Beginner Driver Course'),
               ('INV-2024-0003', 3, 399.99, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Advanced Driving Course'),
               ('INV-2024-0004', 4, 299.99, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Beginner Driver Course'),
               ('INV-2024-0005', 5, 199.99, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Defensive Driving Course')");
    
    echo "Demo data inserted successfully!\n";
    echo "Database seeding completed!\n";
    echo "\nDefault admin credentials:\n";
    echo "Email: admin@drivingschool.com\n";
    echo "Password: admin123\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
