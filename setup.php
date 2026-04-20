<?php
/**
 * Database Setup Script
 * File: setup.php
 * Purpose: Create database and tables automatically
 * Run this file once to set up the database
 * Access: http://localhost/your-project/setup.php
 */

require_once 'db.php';

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS sanitation_system";
if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✅ Database 'sanitation_db' created or already exists!</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating database: " . $conn->error . "</p>";
}

// Select the database
$conn->select_db('sanitation_db');

// Create users table
$usersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($usersTable) === TRUE) {
    echo "<p style='color: green;'>✅ Users table created successfully!</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating users table: " . $conn->error . "</p>";
}

// Create admins table
$adminsTable = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($adminsTable) === TRUE) {
    echo "<p style='color: green;'>✅ Admins table created successfully!</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating admins table: " . $conn->error . "</p>";
}

// Check if default admin exists, if not create one
$checkAdmin = "SELECT id FROM admins WHERE email = 'admin@sanitation.com'";
$result = $conn->query($checkAdmin);

if ($result->num_rows == 0) {
    $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $insertAdmin = "INSERT INTO admins (name, email, password, role) VALUES ('Super Admin', 'admin@sanitation.com', '$defaultPassword', 'super_admin')";
    if ($conn->query($insertAdmin) === TRUE) {
        echo "<p style='color: green;'>✅ Default admin account created!<br>Email: admin@sanitation.com<br>Password: admin123</p>";
    }
}

echo "<hr>";
echo "<h3>Setup Complete!</h3>";
echo "<p>You can now:</p>";
echo "<ul>";
echo "<li><a href='index.html'>Go to Homepage</a></li>";
echo "<li><a href='user/register.html'>User Registration</a></li>";
echo "<li><a href='user/login.html'>User Login</a></li>";
echo "<li><a href='admin/register.html'>Admin Registration</a></li>";
echo "<li><a href='admin/login.html'>Admin Login</a></li>";
echo "</ul>";

$conn->close();
?>