// Admin Module for Sanitation System

// Global variables
let currentAdmin = null;
let allReports = [];
let filteredReports = [];

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeAdmin();
});

// Initialize Admin Module
function initializeAdmin() {
    checkAdminSession();
    loadAdminData();
    setupAdminEventListeners();
    loadDashboardStats();
    loadReportsTable();
}

// Check Admin Session
function checkAdminSession() {
    const adminLoggedIn = localStorage.getItem('adminLoggedIn');
    const currentPage = window.location.pathname.split('/').pop();
    
    // Pages that don't require authentication
    const publicPages = ['login.html', 'register.html'];
    
    if (!publicPages.includes(currentPage)) {
        if (adminLoggedIn !== 'true') {
            window.location.href = 'login.html';
        } else {
            // Load current admin data
            const adminData = localStorage.getItem('currentAdmin');
            if (adminData) {
                currentAdmin = JSON.parse(adminData);
                updateAdminUI();
            }
        }
    }
}

// Load Admin Data
function loadAdminData() {
    // Load all reports
    allReports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    filteredReports = [...allReports];
    
    // Load admin settings
    loadAdminSettings();
}

// Load Admin Settings
function loadAdminSettings() {
    const settings = localStorage.getItem('adminSettings');
    if (settings) {
        const adminSettings = JSON.parse(settings);
        applyAdminSettings(adminSettings);
    }
}

// Apply Admin Settings
function applyAdminSettings(settings) {
    // Apply theme settings
    if (settings.theme === 'dark') {
        document.body.classList.add('dark-theme');
    }
    
    // Apply notification settings
    if (settings.notifications) {
        enableAdminNotifications();
    }
}

// Setup Admin Event Listeners
function setupAdminEventListeners() {
    // Search input
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', filterReports);
    }
    
    // Status filter
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', filterReports);
    }
    
    // Type filter
    const typeFilter = document.getElementById('typeFilter');
    if (typeFilter) {
        typeFilter.addEventListener('change', filterReports);
    }
    
    // Date range filter
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    if (dateFrom) dateFrom.addEventListener('change', filterReports);
    if (dateTo) dateTo.addEventListener('change', filterReports);
}

// Update Admin UI
function updateAdminUI() {
    if (currentAdmin) {
        const adminNameElement = document.getElementById('adminName');
        const adminRoleElement = document.getElementById('adminRole');
        const adminAvatar = document.getElementById('adminAvatar');
        
        if (adminNameElement) {
            adminNameElement.textContent = currentAdmin.fullname || currentAdmin.name || 'Admin';
        }
        
        if (adminRoleElement) {
            adminRoleElement.textContent = currentAdmin.role || 'Administrator';
        }
        
        if (adminAvatar) {
            adminAvatar.textContent = (currentAdmin.fullname || 'A').charAt(0).toUpperCase();
        }
    }
}

// Load Dashboard Stats
function loadDashboardStats() {
    const stats = {
        total: allReports.length,
        pending: allReports.filter(r => r.status === 'pending').length,
        inProgress: allReports.filter(r => r.status === 'in-progress').length,
        resolved: allReports.filter(r => r.status === 'resolved').length
    };
    
    // Update stats in DOM
    updateStatCards(stats);
    
    // Load chart data
    loadChartData();
    
    // Load recent activity
    loadRecentActivity();
}

// Update Stat Cards
function updateStatCards(stats) {
    const statElements = {
        totalReports: document.getElementById('totalReports'),
        pendingReports: document.getElementById('pendingReports'),
        inProgressReports: document.getElementById('inProgressReports'),
        resolvedReports: document.getElementById('resolvedReports')
    };
    
    if (statElements.totalReports) statElements.totalReports.textContent = stats.total;
    if (statElements.pendingReports) statElements.pendingReports.textContent = stats.pending;
    if (statElements.inProgressReports) statElements.inProgressReports.textContent = stats.inProgress;
    if (statElements.resolvedReports) statElements.resolvedReports.textContent = stats.resolved;
}

// Load Chart Data
function loadChartData() {
    // Get last 7 days data
    const last7Days = getLast7DaysData();
    
    // Update trend chart
    updateTrendChart(last7Days);
    
    // Update category chart
    updateCategoryChart();
}

// Get Last 7 Days Data
function getLast7DaysData() {
    const days = [];
    const today = new Date();
    
    for (let i = 6; i >= 0; i--) {
        const date = new Date(today);
        date.setDate(today.getDate() - i);
        const dateStr = date.toISOString().split('T')[0];
        
        const reportsOnDay = allReports.filter(r => 
            r.createdAt.split('T')[0] === dateStr
        ).length;
        
        days.push({
            date: dateStr,
            count: reportsOnDay
        });
    }
    
    return days;
}

// Update Trend Chart
function updateTrendChart(data) {
    const chartContainer = document.getElementById('trendChart');
    if (chartContainer) {
        const maxCount = Math.max(...data.map(d => d.count), 1);
        
        chartContainer.innerHTML = `
            <div class="chart-bars">
                ${data.map(day => `
                    <div class="chart-bar-container">
                        <div class="chart-bar" style="height: ${(day.count / maxCount) * 150}px">
                            <span class="chart-value">${day.count}</span>
                        </div>
                        <span class="chart-label">${day.date.slice(5)}</span>
                    </div>
                `).join('')}
            </div>
        `;
    }
}

// Update Category Chart
function updateCategoryChart() {
    const categories = {};
    allReports.forEach(report => {
        const type = report.type;
        categories[type] = (categories[type] || 0) + 1;
    });
    
    const chartContainer = document.getElementById('categoryChart');
    if (chartContainer) {
        const total = allReports.length;
        const colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6'];
        
        chartContainer.innerHTML = `
            <div class="pie-chart">
                ${Object.entries(categories).map(([category, count], index) => `
                    <div class="pie-segment" style="
                        background: ${colors[index % colors.length]};
                        width: ${(count / total) * 100}%;
                    ">
                        <span class="segment-label">${category}: ${count}</span>
                    </div>
                `).join('')}
            </div>
        `;
    }
}

// Load Recent Activity
function loadRecentActivity() {
    const activityContainer = document.getElementById('recentActivity');
    if (activityContainer) {
        const recentReports = [...allReports]
            .sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt))
            .slice(0, 10);
        
        activityContainer.innerHTML = recentReports.map(report => `
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas ${getReportIcon(report.type)}"></i>
                </div>
                <div class="activity-details">
                    <div class="activity-title">
                        <strong>#${report.id}</strong> - ${report.type}
                    </div>
                    <div class="activity-location">
                        <i class="fas fa-map-marker-alt"></i> ${report.location}
                    </div>
                    <div class="activity-meta">
                        <span class="activity-time">${formatRelativeTime(report.createdAt)}</span>
                        ${getStatusBadge(report.status)}
                    </div>
                </div>
            </div>
        `).join('');
        
        if (recentReports.length === 0) {
            activityContainer.innerHTML = '<p class="no-activity">No recent activity</p>';
        }
    }
}

// Load Reports Table
function loadReportsTable() {
    const tableBody = document.getElementById('reportsTableBody');
    if (tableBody) {
        tableBody.innerHTML = filteredReports.map(report => `
            <tr>
                <td>#${report.id}</td>
                <td>${report.userName || 'User ' + report.userId}</td>
                <td>${report.location}</td>
                <td>${report.type}</td>
                <td>${formatDate(report.createdAt)}</td>
                <td>${getStatusBadge(report.status)}</td>
                <td>
                    <button class="btn-action btn-view" onclick="viewReport(${report.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-action btn-edit" onclick="editReport(${report.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-action btn-delete" onclick="deleteReport(${report.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
        
        if (filteredReports.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">No reports found</td></tr>';
        }
    }
}

// Filter Reports
function filterReports() {
    const searchTerm = document.getElementById('searchInput')?.value.toLowerCase() || '';
    const statusFilter = document.getElementById('statusFilter')?.value || 'all';
    const typeFilter = document.getElementById('typeFilter')?.value || 'all';
    const dateFrom = document.getElementById('dateFrom')?.value;
    const dateTo = document.getElementById('dateTo')?.value;
    
    filteredReports = allReports.filter(report => {
        // Search filter
        const matchesSearch = searchTerm === '' || 
            report.id.toString().includes(searchTerm) ||
            report.location.toLowerCase().includes(searchTerm) ||
            report.description.toLowerCase().includes(searchTerm);
        
        // Status filter
        const matchesStatus = statusFilter === 'all' || report.status === statusFilter;
        
        // Type filter
        const matchesType = typeFilter === 'all' || report.type.toLowerCase().includes(typeFilter);
        
        // Date filter
        let matchesDate = true;
        if (dateFrom) {
            matchesDate = matchesDate && report.createdAt.split('T')[0] >= dateFrom;
        }
        if (dateTo) {
            matchesDate = matchesDate && report.createdAt.split('T')[0] <= dateTo;
        }
        
        return matchesSearch && matchesStatus && matchesType && matchesDate;
    });
    
    loadReportsTable();
}

// View Report Details
function viewReport(reportId) {
    window.location.href = `view-report.html?id=${reportId}`;
}

// Edit Report
function editReport(reportId) {
    window.location.href = `update-status.html?id=${reportId}`;
}

// Delete Report
function deleteReport(reportId) {
    if (confirm('Are you sure you want to delete this report? This action cannot be undone.')) {
        const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
        const newReports = reports.filter(r => r.id != reportId);
        localStorage.setItem('sanitationReports', JSON.stringify(newReports));
        
        // Refresh data
        allReports = newReports;
        filteredReports = [...allReports];
        loadReportsTable();
        loadDashboardStats();
        
        showAdminNotification('Report deleted successfully!', 'success');
    }
}

// Update Report Status
function updateReportStatus(reportId, newStatus, remarks) {
    const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    const reportIndex = reports.findIndex(r => r.id == reportId);
    
    if (reportIndex !== -1) {
        reports[reportIndex].status = newStatus;
        reports[reportIndex].updatedAt = new Date().toISOString();
        
        if (remarks) {
            if (!reports[reportIndex].remarks) reports[reportIndex].remarks = [];
            reports[reportIndex].remarks.push({
                date: new Date().toISOString(),
                message: remarks,
                admin: currentAdmin?.name || 'Admin'
            });
        }
        
        localStorage.setItem('sanitationReports', JSON.stringify(reports));
        
        // Refresh data
        allReports = reports;
        filteredReports = [...allReports];
        loadReportsTable();
        loadDashboardStats();
        
        showAdminNotification(`Report #${reportId} status updated to ${newStatus}`, 'success');
        return true;
    }
    return false;
}

// Export Reports
function exportReports(format = 'csv') {
    let exportData = '';
    
    if (format === 'csv') {
        const headers = ['ID', 'User', 'Location', 'Type', 'Status', 'Date', 'Description'];
        const rows = filteredReports.map(r => [
            r.id, r.userName || r.userId, r.location, r.type, r.status, 
            formatDate(r.createdAt), r.description
        ]);
        
        exportData = [headers, ...rows].map(row => row.join(',')).join('\n');
        
        downloadFile(`reports_${new Date().toISOString().split('T')[0]}.csv`, exportData);
    } else if (format === 'json') {
        exportData = JSON.stringify(filteredReports, null, 2);
        downloadFile(`reports_${new Date().toISOString().split('T')[0]}.json`, exportData);
    }
    
    showAdminNotification(`Exported ${filteredReports.length} reports`, 'success');
}

// Download File
function downloadFile(filename, content) {
    const blob = new Blob([content], { type: 'text/plain' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
    URL.revokeObjectURL(link.href);
}

// Enable Admin Notifications
function enableAdminNotifications() {
    // Request notification permission
    if (Notification.permission === 'default') {
        Notification.requestPermission();
    }
    
    // Check for new reports periodically
    setInterval(checkNewReports, 60000); // Check every minute
}

// Check for New Reports
let lastReportCount = 0;

function checkNewReports() {
    const currentReports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    
    if (lastReportCount > 0 && currentReports.length > lastReportCount) {
        const newCount = currentReports.length - lastReportCount;
        
        if (Notification.permission === 'granted') {
            new Notification(`New Reports (${newCount})`, {
                body: `${newCount} new sanitation report${newCount > 1 ? 's' : ''} received`,
                icon: '../assets/images/notification-icon.png'
            });
        }
        
        showAdminNotification(`${newCount} new report${newCount > 1 ? 's' : ''} received!`, 'info');
    }
    
    lastReportCount = currentReports.length;
}

// Show Admin Notification
function showAdminNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `admin-notification admin-notification-${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-bell')}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    `;
    notification.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 12px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 10px;
        border-left: 4px solid ${type === 'success' ? '#2ecc71' : (type === 'error' ? '#e74c3c' : '#3498db')};
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Get Report Icon
function getReportIcon(type) {
    const icons = {
        'Waste Collection': 'fa-trash-alt',
        'Drainage': 'fa-water',
        'Public Toilet': 'fa-restroom',
        'Street Cleaning': 'fa-broom',
        'Garbage Overflow': 'fa-dumpster-fire',
        'Recycling': 'fa-recycle'
    };
    return icons[type] || 'fa-file-alt';
}

// Format Relative Time
function formatRelativeTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);
    
    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    return formatDate(dateString);
}

// Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Get Status Badge
function getStatusBadge(status) {
    const badges = {
        'pending': '<span class="badge badge-pending"><i class="fas fa-clock"></i> Pending</span>',
        'in-progress': '<span class="badge badge-progress"><i class="fas fa-spinner fa-pulse"></i> In Progress</span>',
        'resolved': '<span class="badge badge-resolved"><i class="fas fa-check-circle"></i> Resolved</span>'
    };
    return badges[status] || badges.pending;
}

// Admin Logout
function adminLogout() {
    localStorage.removeItem('adminLoggedIn');
    localStorage.removeItem('currentAdmin');
    showAdminNotification('Logged out successfully', 'success');
    setTimeout(() => {
        window.location.href = 'login.html';
    }, 1000);
}

// Export for global use
window.viewReport = viewReport;
window.editReport = editReport;
window.deleteReport = deleteReport;
window.filterReports = filterReports;
window.exportReports = exportReports;
window.adminLogout = adminLogout;
window.updateReportStatus = updateReportStatus;