<?php
session_start();
require_once '../config/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    if (empty($name) || empty($title) || empty($description)) {
        $error = 'Please fill in all fields';
    } else {
        $success = 'Thank you for your report! Our team will review it shortly.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Issue | Public Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="public-nav">
    <div class="public-nav-container">
        <a href="index.php" class="public-logo">Sanitation System</a>
        <ul class="public-nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="guide.php">Guide</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="nearby.php">Nearby Restrooms</a></li>
            <li><a href="maps.php">Maps</a></li>
        </ul>
    </div>
</nav>

<div class="public-container">
    <div class="public-section">
        <h2>Report Sanitation Issue</h2>
        <p>Help us keep our community clean by reporting issues</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Your Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Issue Title *</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn-primary">Submit Report</button>
        </form>
    </div>
</div>

<footer class="public-footer">
    <p>© 2024 Sanitation Awareness System | Swachh Bharat Mission</p>
</footer>

</body>
</html>