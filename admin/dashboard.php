<?php
require_once '../config/db.php';
requireAdminLogin();

$adminName = $_SESSION['admin_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $complaintId = $_POST['complaint_id'];
    $newStatus = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $complaintId);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['delete'])) {
    $complaintId = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM complaints WHERE id = ?");
    $stmt->bind_param("i", $complaintId);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

$complaints = [];
$result = $conn->query("SELECT c.*, u.name as user_name FROM complaints c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}

$users = [];
$userResult = $conn->query("SELECT id, name, email, phone, created_at FROM users ORDER BY created_at DESC");
while ($row = $userResult->fetch_assoc()) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-dashboard">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <a onclick="showTab('dashboard')">Dashboard</a>
                <a onclick="showTab('complaints')">Manage Complaints</a>
                <a onclick="showTab('users')">User Management</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
        
        <div class="admin-main">
            <div id="dashboardTab" class="tab-content active">
                <div class="section-card">
                    <h3>Welcome, <?php echo htmlspecialchars($adminName); ?>!</h3>
                    <p>Admin Dashboard - Sanitation System Overview</p>
                </div>
                <div class="stats-grid">
                    <div class="stat-card"><h3><?php echo count($users); ?></h3><p>Total Users</p></div>
                    <div class="stat-card"><h3><?php echo count($complaints); ?></h3><p>Total Complaints</p></div>
                </div>
            </div>
            
            <div id="complaintsTab" class="tab-content">
                <div class="section-card">
                    <h3>All User Complaints</h3>
                    <table>
                        <thead>
                            <tr><th>ID</th><th>User</th><th>Title</th><th>Status</th><th>Date</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $complaint): ?>
                            <tr>
                                <td>#<?php echo $complaint['id']; ?></td>
                                <td><?php echo htmlspecialchars($complaint['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                <td><span class="status-badge status-<?php echo $complaint['status']; ?>"><?php echo ucfirst($complaint['status']); ?></span></td>
                                <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                                <td>
                                    <form method="POST" style="display:inline-block">
                                        <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $complaint['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="in_progress" <?php echo $complaint['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                            <option value="resolved" <?php echo $complaint['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                    <a href="?delete=<?php echo $complaint['id']; ?>" onclick="return confirm('Delete this complaint?')" class="btn-sm btn-delete">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div id="usersTab" class="tab-content">
                <div class="section-card">
                    <h3>Registered Users</h3>
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Registered On</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td>#<?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            document.getElementById('dashboardTab').classList.remove('active');
            document.getElementById('complaintsTab').classList.remove('active');
            document.getElementById('usersTab').classList.remove('active');
            document.getElementById(tabName + 'Tab').classList.add('active');
        }
    </script>
</body>
</html>