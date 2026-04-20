<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'sanitation_system');
define('DB_USER', 'root');
define('DB_PASS', '');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_logged_in']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_logged_in']);
}

function requireUserLogin() {
    if (!isUserLoggedIn()) {
        header("Location: ../user/login.php");
        exit();
    }
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: ../admin/login.php");
        exit();
    }
}

function sanitize($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

function getTotalUsers() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    return $result->fetch_assoc()['count'];
}

function getTotalComplaints() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM complaints");
    return $result->fetch_assoc()['count'];
}

function getResolvedComplaints() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'resolved'");
    return $result->fetch_assoc()['count'];
}
?>