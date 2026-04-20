<?php
require_once '../config/db.php';
requireUserLogin();

// ✅ Charset fix (important)
$conn->set_charset("utf8mb4");
$conn->query("SET collation_connection = utf8mb4_unicode_ci");

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];

$success = '';
$error = '';

// =========================
// HANDLE FORM SUBMISSION
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_complaint'])) {

    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';

    $latitude = !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $longitude = !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;

    // =========================
    // IMAGE UPLOAD
    // =========================
    $image_path = null;

    if (isset($_FILES['complaint_image']) && $_FILES['complaint_image']['error'] === UPLOAD_ERR_OK) {

        $upload_dir = '../uploads/complaints/';

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_ext = strtolower(pathinfo($_FILES['complaint_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($file_ext, $allowed)) {
            $file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $target = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['complaint_image']['tmp_name'], $target)) {
                $image_path = 'uploads/complaints/' . $file_name;
            }
        }
    }

    // =========================
    // VALIDATION
    // =========================
    if (empty($title) || empty($type) || empty($location) || empty($description)) {
        $error = "Please fill all required fields";
    } else {

        // ✅ Generate UNIQUE complaint number
        $complaint_number = 'CMP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        // =========================
        // INSERT DATA
        // =========================
        $stmt = $conn->prepare("
            INSERT INTO complaints 
            (complaint_number, user_id, type, location, latitude, longitude, description, image_path, priority, title) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sissddssss",
            $complaint_number,
            $userId,
            $type,
            $location,
            $latitude,
            $longitude,
            $description,
            $image_path,
            $priority,
            $title
        );

        if ($stmt->execute()) {
            $success = "Complaint submitted successfully! Complaint No: $complaint_number";
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// =========================
// FETCH COMPLAINTS
// =========================
$complaints = [];

$stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}

$stmt->close();

// =========================
// STATS
// =========================
$totalComplaints = count($complaints);
$pendingComplaints = count(array_filter($complaints, fn($c) => $c['status'] === 'pending'));
$inProgressComplaints = count(array_filter($complaints, fn($c) => $c['status'] === 'in_progress'));
$resolvedComplaints = count(array_filter($complaints, fn($c) => $c['status'] === 'resolved'));

// =========================
// TYPE COUNT (CHART)
// =========================
$typeCounts = [];

$stmt = $conn->prepare("SELECT type, COUNT(*) as count FROM complaints WHERE user_id = ? GROUP BY type");
$stmt->bind_param("i", $userId);
$stmt->execute();
$typeResult = $stmt->get_result();

while ($row = $typeResult->fetch_assoc()) {
    $typeCounts[$row['type']] = $row['count'];
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Sanitation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Dashboard Specific Styles */
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
            background: #f0f2f5;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 100;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header i {
            font-size: 50px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .sidebar-header h3 {
            margin-top: 10px;
            font-size: 18px;
        }
        
        .sidebar-header p {
            font-size: 12px;
            opacity: 0.7;
            margin-top: 5px;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            margin: 5px 0;
            gap: 12px;
        }
        
        .sidebar-nav a i {
            width: 25px;
            font-size: 18px;
        }
        
        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-nav a.active {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
            border-radius: 0 30px 30px 0;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 20px;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .page-title h2 {
            font-size: 22px;
            color: #333;
        }
        
        .page-title p {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            color: white;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-info h3 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #666;
            font-size: 13px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            background: rgba(245,87,108,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #f5576c;
        }
        
        /* Section Containers */
        .section-container {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .section-container.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        /* Complaint Table */
        .complaints-table {
            background: white;
            border-radius: 15px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .complaints-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .complaints-table th,
        .complaints-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .complaints-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-in_progress { background: #cce5ff; color: #004085; }
        .status-resolved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-review { background: #d1ecf1; color: #0c5460; }
        
        .priority-badge {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .priority-low { background: #d4edda; color: #155724; }
        .priority-medium { background: #fff3cd; color: #856404; }
        .priority-high { background: #f8d7da; color: #721c24; }
        .priority-urgent { background: #dc3545; color: white; }
        
        .view-details {
            color: #f5576c;
            cursor: pointer;
            text-decoration: none;
        }
        
        .view-details:hover {
            text-decoration: underline;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }
        
        /* Image Preview */
        .complaint-image {
            max-width: 200px;
            border-radius: 10px;
            margin-top: 10px;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
            }
            .sidebar.active {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .mobile-menu-btn {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 101;
                background: #f5576c;
                color: white;
                width: 45px;
                height: 45px;
                border-radius: 10px;
                border: none;
                cursor: pointer;
            }
            .top-bar {
                margin-top: 50px;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none;
            }
        }
        
        .image-preview {
            max-width: 200px;
            margin-top: 10px;
            border-radius: 10px;
        }
        
        .location-btn {
            background: #f0f0f0;
            border: 1px solid #ddd;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<button class="mobile-menu-btn" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-trash-alt"></i>
            <h3>Sanitation System</h3>
            <p>User Dashboard</p>
        </div>
        <div class="sidebar-nav">
            <a href="#" onclick="showSection('dashboard')" class="active" id="navDashboard">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="#" onclick="showSection('report')" id="navReport">
                <i class="fas fa-plus-circle"></i> Report Complaint
            </a>
            <a href="#" onclick="showSection('status')" id="navStatus">
                <i class="fas fa-chart-line"></i> Complaint Status
            </a>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h2 id="pageTitle">Dashboard</h2>
                <p id="pageSubtitle">Welcome back to your sanitation dashboard</p>
            </div>
            <div class="user-info">
                <div>
                    <strong><?php echo htmlspecialchars($userName); ?></strong>
                    <br>
                    <small><?php echo htmlspecialchars($userEmail); ?></small>
                </div>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($userName, 0, 1)); ?>
                </div>
            </div>
        </div>

        <!-- Dashboard Section -->
        <div id="dashboardSection" class="section-container active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $totalComplaints; ?></h3>
                        <p>Total Complaints</p>
                    </div>
                    <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $pendingComplaints; ?></h3>
                        <p>Pending</p>
                    </div>
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $inProgressComplaints; ?></h3>
                        <p>In Progress</p>
                    </div>
                    <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $resolvedComplaints; ?></h3>
                        <p>Resolved</p>
                    </div>
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            
            <div class="complaints-table">
                <h3 style="margin-bottom: 15px;"><i class="fas fa-history"></i> Recent Complaints</h3>
                <table>
                    <thead>
                        <tr><th>Complaint No.</th><th>Type</th><th>Location</th><th>Priority</th><th>Status</th><th>Date</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($complaints)): ?>
                            <tr><td colspan="7" style="text-align: center;">No complaints found. Submit your first complaint!</td></tr>
                        <?php else: ?>
                            <?php foreach (array_slice($complaints, 0, 5) as $complaint): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($complaint['complaint_number'] ?? 'N/A'); ?></td>
                                <td><?php echo str_replace('_', ' ', ucfirst($complaint['type'])); ?></td>
                                <td><?php echo htmlspecialchars(substr($complaint['location'], 0, 30)) . '...'; ?></td>
                                <td><span class="priority-badge priority-<?php echo $complaint['priority']; ?>"><?php echo ucfirst($complaint['priority']); ?></span></td>
                                <td><span class="status-badge status-<?php echo $complaint['status']; ?>"><?php echo str_replace('_', ' ', ucfirst($complaint['status'])); ?></span></td>
                                <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                                <td><a href="#" class="view-details" onclick="viewComplaintDetails(<?php echo $complaint['id']; ?>); return false;">View Details</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Report Complaint Section -->
        <div id="reportSection" class="section-container">
            <div class="form-card">
                <h3><i class="fas fa-exclamation-triangle"></i> Report New Sanitation Issue</h3>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Issue Type *</label>
                            <select name="type" required>
                                <option value="">Select Issue Type</option>
                                <option value="waste_collection">Waste Collection Problem</option>
                                <option value="drainage">Drainage Blockage</option>
                                <option value="public_toilet">Public Toilet Issue</option>
                                <option value="street_cleaning">Street Cleaning Needed</option>
                                <option value="garbage_overflow">Garbage Overflow</option>
                                <option value="recycling">Recycling Issue</option>
                                <option value="illegal_dumping">Illegal Dumping</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Priority Level</label>
                            <select name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Issue Title *</label>
                        <input type="text" name="title" placeholder="Brief title of the issue" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" name="location" id="location" placeholder="Enter address or landmark" required>
                        <button type="button" class="location-btn" onclick="getCurrentLocation()">
                            <i class="fas fa-location-dot"></i> Use My Current Location
                        </button>
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                    </div>
                    
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" rows="4" placeholder="Describe the issue in detail..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Photo (Optional)</label>
                        <input type="file" name="complaint_image" accept="image/*" onchange="previewImage(this)">
                        <div id="imagePreview"></div>
                    </div>
                    
                    <button type="submit" name="submit_complaint" class="btn-primary">Submit Complaint</button>
                </form>
            </div>
        </div>

        <!-- Complaint Status Section -->
        <div id="statusSection" class="section-container">
            <div class="complaints-table">
                <h3><i class="fas fa-list"></i> All Your Complaints</h3>
                 <table>
                    <thead>
                        <tr><th>Complaint No.</th><th>Type</th><th>Location</th><th>Priority</th><th>Status</th><th>Date</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($complaints)): ?>
                            <tr><td colspan="7" style="text-align: center;">No complaints found. Submit your first complaint!</td></tr>
                        <?php else: ?>
                            <?php foreach ($complaints as $complaint): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($complaint['complaint_number'] ?? 'N/A'); ?></td>
                                <td><?php echo str_replace('_', ' ', ucfirst($complaint['type'])); ?></td>
                                <td><?php echo htmlspecialchars($complaint['location']); ?></td>
                                <td><span class="priority-badge priority-<?php echo $complaint['priority']; ?>"><?php echo ucfirst($complaint['priority']); ?></span></td>
                                <td><span class="status-badge status-<?php echo $complaint['status']; ?>"><?php echo str_replace('_', ' ', ucfirst($complaint['status'])); ?></span></td>
                                <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                                <td><a href="#" class="view-details" onclick="viewComplaintDetails(<?php echo $complaint['id']; ?>); return false;">View Details</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Complaint Details Modal -->
<div id="complaintModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Complaint Details</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Dynamic content will be loaded here -->
        </div>
    </div>
</div>

<script>
// Complaint details data from PHP
const complaintsData = <?php echo json_encode($complaints); ?>;

function showSection(section) {
    // Update active states
    document.getElementById('dashboardSection').classList.remove('active');
    document.getElementById('reportSection').classList.remove('active');
    document.getElementById('statusSection').classList.remove('active');
    
    document.getElementById('navDashboard').classList.remove('active');
    document.getElementById('navReport').classList.remove('active');
    document.getElementById('navStatus').classList.remove('active');
    
    if (section === 'dashboard') {
        document.getElementById('dashboardSection').classList.add('active');
        document.getElementById('navDashboard').classList.add('active');
        document.getElementById('pageTitle').innerHTML = 'Dashboard';
        document.getElementById('pageSubtitle').innerHTML = 'Welcome back to your sanitation dashboard';
    } else if (section === 'report') {
        document.getElementById('reportSection').classList.add('active');
        document.getElementById('navReport').classList.add('active');
        document.getElementById('pageTitle').innerHTML = 'Report Complaint';
        document.getElementById('pageSubtitle').innerHTML = 'Submit a new sanitation issue';
    } else if (section === 'status') {
        document.getElementById('statusSection').classList.add('active');
        document.getElementById('navStatus').classList.add('active');
        document.getElementById('pageTitle').innerHTML = 'Complaint Status';
        document.getElementById('pageSubtitle').innerHTML = 'Track your reported complaints';
    }
    
    // Close sidebar on mobile
    if (window.innerWidth <= 768) {
        document.getElementById('sidebar').classList.remove('active');
    }
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}

function viewComplaintDetails(complaintId) {
    const complaint = complaintsData.find(c => c.id == complaintId);
    if (complaint) {
        const modalBody = document.getElementById('modalBody');
        modalBody.innerHTML = `
            <div style="margin-bottom: 15px;">
                <strong>Complaint Number:</strong> ${complaint.complaint_number || 'N/A'}
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Title:</strong> ${escapeHtml(complaint.title)}
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Type:</strong> ${complaint.type.replace(/_/g, ' ').toUpperCase()}
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Location:</strong> ${escapeHtml(complaint.location)}
            </div>
            ${complaint.latitude ? `<div style="margin-bottom: 15px;"><strong>Coordinates:</strong> ${complaint.latitude}, ${complaint.longitude}</div>` : ''}
            <div style="margin-bottom: 15px;">
                <strong>Priority:</strong> <span class="priority-badge priority-${complaint.priority}">${complaint.priority.toUpperCase()}</span>
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Status:</strong> <span class="status-badge status-${complaint.status}">${complaint.status.replace(/_/g, ' ').toUpperCase()}</span>
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Description:</strong><br>${escapeHtml(complaint.description)}
            </div>
            ${complaint.image_path ? `<div style="margin-bottom: 15px;"><strong>Image:</strong><br><img src="../${complaint.image_path}" class="complaint-image" alt="Complaint Image"></div>` : ''}
            <div style="margin-bottom: 15px;">
                <strong>Submitted:</strong> ${new Date(complaint.created_at).toLocaleString()}
            </div>
            ${complaint.feedback ? `<div style="margin-bottom: 15px;"><strong>Feedback:</strong><br>${escapeHtml(complaint.feedback)}</div>` : ''}
            ${complaint.rating ? `<div style="margin-bottom: 15px;"><strong>Rating:</strong> ${'★'.repeat(complaint.rating)}${'☆'.repeat(5-complaint.rating)}</div>` : ''}
        `;
        document.getElementById('complaintModal').style.display = 'flex';
    }
}

function closeModal() {
    document.getElementById('complaintModal').style.display = 'none';
}

function getCurrentLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        return;
    }
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('location').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            alert('Location detected successfully!');
        },
        function(error) {
            alert('Unable to get your location. Please enter manually.');
        }
    );
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="image-preview" alt="Preview">`;
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.innerHTML = '';
    }
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('complaintModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

</body>
</html>