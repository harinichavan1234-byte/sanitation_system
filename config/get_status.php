<?php
require_once 'db.php';

header('Content-Type: application/json');

$totalUsers = 0;
$totalComplaints = 0;
$resolvedComplaints = 0;

$userResult = $conn->query("SELECT COUNT(*) as count FROM users");
if ($userResult && $userResult->num_rows > 0) {
    $totalUsers = $userResult->fetch_assoc()['count'];
}

$complaintResult = $conn->query("SELECT COUNT(*) as count, SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved FROM complaints");
if ($complaintResult && $complaintResult->num_rows > 0) {
    $data = $complaintResult->fetch_assoc();
    $totalComplaints = $data['count'];
    $resolvedComplaints = $data['resolved'] ?? 0;
}

echo json_encode([
    'totalUsers' => $totalUsers,
    'totalComplaints' => $totalComplaints,
    'resolvedComplaints' => $resolvedComplaints
]);
?>