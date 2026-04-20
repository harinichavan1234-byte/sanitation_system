<?php
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanitation Awareness System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="homepage">
    <div class="container">
        <div class="header">
            <div class="badge">Government of India Initiative</div>
            <h1>Sanitation Awareness System</h1>
            <p>Join the movement for a cleaner, healthier India. Report issues, track resolution, and maintain hygiene standards.</p>
        </div>

        <div class="stats-row">
            <div class="stat-box"><span class="stat-number"><?php echo getTotalUsers(); ?>+</span><span class="stat-label">Active Citizens</span></div>
            <div class="stat-box"><span class="stat-number"><?php echo getTotalComplaints(); ?>+</span><span class="stat-label">Issues Reported</span></div>
            <div class="stat-box"><span class="stat-number"><?php echo getResolvedComplaints(); ?>+</span><span class="stat-label">Issues Resolved</span></div>
            <div class="stat-box"><span class="stat-number">24/7</span><span class="stat-label">Support Available</span></div>
        </div>

        <div class="cards-row">
            <div class="role-card public" onclick="location.href='public/index.php'">
                <div class="role-icon">🌍</div>
                <h2>Public</h2>
                <p>Access sanitation information, locate facilities, learn about hygiene practices.</p>
                <span class="role-btn">Explore Public Hub →</span>
            </div>
            <div class="role-card user" onclick="location.href='user/login.php'">
                <div class="role-icon">👤</div>
                <h2>User</h2>
                <p>Register, login, report complaints, track resolution status, and earn rewards.</p>
                <span class="role-btn">Access User Portal →</span>
            </div>
            <div class="role-card admin" onclick="location.href='admin/login.php'">
                <div class="role-icon">👑</div>
                <h2>Admin</h2>
                <p>Manage complaints, oversee user accounts, generate reports, and monitor system.</p>
                <span class="role-btn">Access Admin Panel →</span>
            </div>
        </div>

        <div class="features-row">
            <h3>Why Choose Us?</h3>
            <div class="features-grid">
                <div class="feature"><h4>Real-time Tracking</h4><p>Live location tracking of sanitation workers</p></div>
                <div class="feature"><h4>Easy Reporting</h4><p>Submit complaints with photos in under 30 seconds</p></div>
                <div class="feature"><h4>Analytics Dashboard</h4><p>View detailed reports and performance metrics</p></div>
                <div class="feature"><h4>Reward System</h4><p>Eco-points and rewards for active participants</p></div>
            </div>
        </div>

        <div class="footer">
            <p>© 2024 Sanitation Awareness System | Ministry of Housing and Urban Affairs</p>
            <p>Swachh Bharat Mission - Clean India, Green India</p>
        </div>
    </div>
</div>

<div class="scroll-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</div>
<script src="js/script.js"></script>
</body>
</html>