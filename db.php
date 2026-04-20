<?php
/**
 * Database Configuration File
 * Database Name: sanitation_system
 * File: db.php
 * Purpose: Central database connection for entire Sanitation System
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
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8 for proper encoding
$conn->set_charset("utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// USER FUNCTIONS
// ============================================

// Check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

// Get user ID
function getUserId() {
    return $_SESSION['user_id'] ?? 0;
}

// Get user name
function getUserName() {
    return $_SESSION['user_name'] ?? 'Guest';
}

// Get user email
function getUserEmail() {
    return $_SESSION['user_email'] ?? '';
}

// Require user login (redirect if not logged in)
function requireUserLogin() {
    if (!isUserLoggedIn()) {
        header("Location: user/login.php");
        exit();
    }
}

// ============================================
// ADMIN FUNCTIONS
// ============================================

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Get admin ID
function getAdminId() {
    return $_SESSION['admin_id'] ?? 0;
}

// Get admin name
function getAdminName() {
    return $_SESSION['admin_name'] ?? 'Admin';
}

// Get admin email
function getAdminEmail() {
    return $_SESSION['admin_email'] ?? '';
}

// Require admin login (redirect if not logged in)
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: admin/login.php");
        exit();
    }
}

// ============================================
// COMMON FUNCTIONS
// ============================================

// Sanitize input data
function sanitizeInput($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

// Get total users count
function getTotalUsers() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['count'];
    }
    return 0;
}

// Get total admins count
function getTotalAdmins() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM admins");
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['count'];
    }
    return 0;
}

// Get total complaints count
function getTotalComplaints() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM complaints");
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['count'];
    }
    return 0;
}

// Get pending complaints count
function getPendingComplaints() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'pending'");
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['count'];
    }
    return 0;
}

// Get resolved complaints count
function getResolvedComplaints() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'resolved'");
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['count'];
    }
    return 0;
}

// Get user complaints
function getUserComplaints($userId) {
    global $conn;
    $complaints = [];
    $stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    $stmt->close();
    return $complaints;
}

// Add new complaint
function addComplaint($userId, $location, $type, $description) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO complaints (user_id, location, type, description, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isss", $userId, $location, $type, $description);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Update complaint status
function updateComplaintStatus($complaintId, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE complaints SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $status, $complaintId);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Delete complaint
function deleteComplaint($complaintId) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM complaints WHERE id = ?");
    $stmt->bind_param("i", $complaintId);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Register new user
function registerUser($name, $email, $phone, $password) {
    global $conn;
    
    // Check if user exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        $checkStmt->close();
        return ['success' => false, 'message' => 'User already exists'];
    }
    $checkStmt->close();
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $hashedPassword);
    
    if ($stmt->execute()) {
        $userId = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'message' => 'Registration successful', 'user_id' => $userId];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed'];
    }
}

// Login user
function loginUser($email, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_logged_in'] = true;
            $stmt->close();
            return ['success' => true, 'message' => 'Login successful'];
        }
    }
    $stmt->close();
    return ['success' => false, 'message' => 'Invalid email or password'];
}

// Register new admin
function registerAdmin($name, $email, $password) {
    global $conn;
    
    // Check if admin exists
    $checkStmt = $conn->prepare("SELECT id FROM admins WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        $checkStmt->close();
        return ['success' => false, 'message' => 'Admin already exists'];
    }
    $checkStmt->close();
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert admin
    $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    
    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => 'Admin registration successful'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed'];
    }
}

// Login admin
function loginAdmin($email, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_logged_in'] = true;
            $stmt->close();
            return ['success' => true, 'message' => 'Login successful'];
        }
    }
    $stmt->close();
    return ['success' => false, 'message' => 'Invalid email or password'];
}

// Logout function
function logout() {
    $_SESSION = array();
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    session_destroy();
}

// Get user by ID
function getUserById($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, name, email, phone, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

// Get all users (for admin)
function getAllUsers() {
    global $conn;
    $result = $conn->query("SELECT id, name, email, phone, created_at FROM users ORDER BY created_at DESC");
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    return $users;
}

// Get all complaints (for admin)
function getAllComplaints() {
    global $conn;
    $result = $conn->query("SELECT c.*, u.name as user_name, u.email as user_email FROM complaints c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    return $complaints;
}
?>