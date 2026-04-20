<?php
/**
 * Database Configuration File
 * Database Name: sanitation_system
 * File: db.php
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'sanitation_system');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]));
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Function to sanitize input
function sanitizeInput($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

// Function to get user name
function getUserName() {
    return $_SESSION['user_name'] ?? 'Guest';
}

// Function to get admin name
function getAdminName() {
    return $_SESSION['admin_name'] ?? 'Admin';
}

// Function to get user email
function getUserEmail() {
    return $_SESSION['user_email'] ?? '';
}

// Function to get admin email
function getAdminEmail() {
    return $_SESSION['admin_email'] ?? '';
}
?>