<?php
/**
 * Session Check Script
 * File: check_session.php
 * Purpose: Verify if user/admin is logged in (for AJAX calls)
 */

session_start();

$response = [
    'logged_in' => false,
    'user_type' => null,
    'name' => null,
    'email' => null
];

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $response['logged_in'] = true;
    $response['user_type'] = $_SESSION['user_type'] ?? 'unknown';
    
    if ($_SESSION['user_type'] === 'user') {
        $response['name'] = $_SESSION['user_name'] ?? null;
        $response['email'] = $_SESSION['user_email'] ?? null;
    } elseif ($_SESSION['user_type'] === 'admin') {
        $response['name'] = $_SESSION['admin_name'] ?? null;
        $response['email'] = $_SESSION['admin_email'] ?? null;
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>