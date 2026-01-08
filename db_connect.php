<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login";

// 1️⃣ Connect to MySQL server (not database yet)
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2️⃣ Create the database if it doesn’t exist
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname`";
if (!$conn->query($sql)) {
    die("Error creating database: " . $conn->error);
}

// 3️⃣ Select the database
$conn->select_db($dbname);

// 4️⃣ Create all tables if they don’t exist
// Mentorship requests
$conn->query("
    CREATE TABLE IF NOT EXISTS mentorship_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        mentor_name VARCHAR(100) NOT NULL,
        student_name VARCHAR(100) NOT NULL,
        student_email VARCHAR(100) NOT NULL,
        request_date DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Event registrations
$conn->query("
    CREATE TABLE IF NOT EXISTS event_registrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) NOT NULL,
        event VARCHAR(255) NOT NULL,
        registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Donations
$conn->query("
    CREATE TABLE IF NOT EXISTS donations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cause VARCHAR(255) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        donation_date DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Job applications
$conn->query("
    CREATE TABLE IF NOT EXISTS job_applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) NOT NULL,
        job_title VARCHAR(255) NOT NULL,
        company VARCHAR(255) NOT NULL,
        applied_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Alumni connections
$conn->query("
    CREATE TABLE IF NOT EXISTS alumni_connections (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_email VARCHAR(100) NOT NULL,
        alumni_name VARCHAR(100) NOT NULL,
        request_date DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Users table (for login/registration)
$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        firstName VARCHAR(100),
        lastName VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Optional: Insert a sample user (you can remove this later)
$conn->query("
    INSERT IGNORE INTO users (firstName, lastName, email, password)
    VALUES ('Test', 'User', 'test@example.com', '123456')
");

// ✅ Return the connection to be used in other files
return $conn;
?>
