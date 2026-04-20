// Main Application JavaScript for Sanitation System

// Global variables
let currentUser = null;
let reports = [];
let notifications = [];

// DOM Content Loaded Event
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    loadNavbar();
    setupEventListeners();
    checkUserSession();
});

// Initialize Application
function initializeApp() {
    console.log('Sanitation System Initialized');
    
    // Load reports from localStorage
    loadReportsFromStorage();
    
    // Load user session
    loadUserSession();
    
    // Setup page specific functions
    setupPageSpecificFunctions();
}

// Load Navbar Dynamically
function loadNavbar() {
    const navbarDiv = document.getElementById('navbar');
    if (navbarDiv) {
        const isLoggedIn = localStorage.getItem('userLoggedIn') === 'true';
        const userData = JSON.parse(localStorage.getItem('currentUser') || '{}');
        
        navbarDiv.innerHTML = `
            <nav class="main-nav">
                <div class="nav-container">
                    <a href="../public/index.html" class="logo">
                        <i class="fas fa-recycle"></i> Sanitation System
                    </a>
                    <div class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <ul class="nav-links" id="navLinks">
                        <li><a href="../public/index.html"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="../public/about.html"><i class="fas fa-info-circle"></i> About</a></li>
                        <li><a href="../public/services.html"><i class="fas fa-cogs"></i> Services</a></li>
                        <li><a href="../public/guide.html"><i class="fas fa-book"></i> Guide</a></li>
                        <li><a href="../public/report.html"><i class="fas fa-exclamation-triangle"></i> Report</a></li>
                        <li><a href="../public/nearby.html"><i class="fas fa-map-marker-alt"></i> Nearby</a></li>
                        <li><a href="../public/map.html"><i class="fas fa-map"></i> Map</a></li>
                        ${isLoggedIn ? `
                            <li><a href="../user/dashboard.html"><i class="fas fa-user"></i> Dashboard</a></li>
                            <li><a href="#" onclick="logoutUser()"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        ` : `
                            <li><a href="../user/login.html" class="btn-nav"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                            <li><a href="../user/register.html" class="btn-nav-primary"><i class="fas fa-user-plus"></i> Register</a></li>
                        `}
                    </ul>
                </div>
            </nav>
        `;
        
        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });
        }
    }
}

// Load Reports from LocalStorage
function loadReportsFromStorage() {
    const storedReports = localStorage.getItem('sanitationReports');
    if (storedReports) {
        reports = JSON.parse(storedReports);
    } else {
        // Initialize with sample reports
        reports = [
            {
                id: 1001,
                userId: 1,
                type: 'Waste Collection',
                location: 'Main Street, Downtown',
                description: 'Overflowing garbage bins need immediate attention',
                latitude: 40.7128,
                longitude: -74.0060,
                image: null,
                status: 'in-progress',
                createdAt: new Date('2024-01-15').toISOString(),
                updatedAt: new Date('2024-01-15').toISOString(),
                remarks: []
            },
            {
                id: 1002,
                userId: 2,
                type: 'Drainage',
                location: 'Park Avenue, Sector 5',
                description: 'Blocked drainage causing water logging',
                latitude: 40.7142,
                longitude: -74.0070,
                image: null,
                status: 'pending',
                createdAt: new Date('2024-01-14').toISOString(),
                updatedAt: new Date('2024-01-14').toISOString(),
                remarks: []
            },
            {
                id: 1003,
                userId: 1,
                type: 'Public Toilet',
                location: 'Central Mall, 3rd Floor',
                description: 'Toilet not functioning and unhygienic',
                latitude: 40.7135,
                longitude: -74.0055,
                image: null,
                status: 'resolved',
                createdAt: new Date('2024-01-13').toISOString(),
                updatedAt: new Date('2024-01-16').toISOString(),
                remarks: [{ date: '2024-01-16', message: 'Issue resolved by cleaning team' }]
            }
        ];
        saveReportsToStorage();
    }
}

// Save Reports to LocalStorage
function saveReportsToStorage() {
    localStorage.setItem('sanitationReports', JSON.stringify(reports));
}

// Load User Session
function loadUserSession() {
    const userLoggedIn = localStorage.getItem('userLoggedIn');
    const userData = localStorage.getItem('currentUser');
    
    if (userLoggedIn === 'true' && userData) {
        currentUser = JSON.parse(userData);
    }
}

// Check User Session
function checkUserSession() {
    const protectedPages = ['dashboard.html', 'submit-report.html', 'report-status.html'];
    const currentPage = window.location.pathname.split('/').pop();
    
    if (protectedPages.includes(currentPage)) {
        if (!localStorage.getItem('userLoggedIn')) {
            window.location.href = '../user/login.html';
        }
    }
}

// Setup Event Listeners
function setupEventListeners() {
    // Contact Form Handler
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', handleContactForm);
    }
    
    // Scroll to top button
    setupScrollToTop();
    
    // Smooth scrolling for anchor links
    setupSmoothScrolling();
}

// Handle Contact Form
function handleContactForm(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    showNotification('Thank you for contacting us! We will get back to you soon.', 'success');
    e.target.reset();
}

// Setup Scroll to Top Button
function setupScrollToTop() {
    const scrollBtn = document.createElement('button');
    scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollBtn.className = 'scroll-top-btn';
    scrollBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        z-index: 1000;
        transition: all 0.3s;
    `;
    
    document.body.appendChild(scrollBtn);
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollBtn.style.display = 'block';
        } else {
            scrollBtn.style.display = 'none';
        }
    });
    
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Setup Smooth Scrolling
function setupSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

// Show Notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle')}"></i>
        <span>${message}</span>
    `;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease;
        border-left: 4px solid ${type === 'success' ? '#2ecc71' : (type === 'error' ? '#e74c3c' : '#3498db')};
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Logout User
function logoutUser() {
    localStorage.removeItem('userLoggedIn');
    localStorage.removeItem('currentUser');
    showNotification('Logged out successfully!', 'success');
    setTimeout(() => {
        window.location.href = '../public/index.html';
    }, 1000);
}

// Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Get Status Badge HTML
function getStatusBadge(status) {
    const statusMap = {
        'pending': { class: 'status-pending', text: 'Pending', icon: 'fa-clock' },
        'in-progress': { class: 'status-progress', text: 'In Progress', icon: 'fa-spinner' },
        'resolved': { class: 'status-resolved', text: 'Resolved', icon: 'fa-check-circle' }
    };
    
    const s = statusMap[status] || statusMap['pending'];
    return `<span class="status-badge ${s.class}"><i class="fas ${s.icon}"></i> ${s.text}</span>`;
}

// Generate Unique ID
function generateUniqueId() {
    return Date.now() + Math.floor(Math.random() * 10000);
}

// Setup Page Specific Functions
function setupPageSpecificFunctions() {
    const currentPage = window.location.pathname;
    
    if (currentPage.includes('dashboard.html')) {
        loadUserDashboard();
    } else if (currentPage.includes('report-status.html')) {
        loadReportStatus();
    } else if (currentPage.includes('nearby.html')) {
        loadNearbyFacilities();
    } else if (currentPage.includes('map.html')) {
        initializeMap();
    }
}

// Load User Dashboard
function loadUserDashboard() {
    if (currentUser) {
        const userReports = reports.filter(r => r.userId === currentUser.id);
        updateDashboardStats(userReports);
        displayUserReports(userReports);
    }
}

// Update Dashboard Stats
function updateDashboardStats(reports) {
    const totalReports = reports.length;
    const resolvedReports = reports.filter(r => r.status === 'resolved').length;
    const pendingReports = reports.filter(r => r.status === 'pending').length;
    const inProgressReports = reports.filter(r => r.status === 'in-progress').length;
    
    // Update DOM if elements exist
    const statsElements = {
        totalReports: document.getElementById('totalReports'),
        resolvedReports: document.getElementById('resolvedReports'),
        pendingReports: document.getElementById('pendingReports'),
        inProgressReports: document.getElementById('inProgressReports')
    };
    
    if (statsElements.totalReports) statsElements.totalReports.textContent = totalReports;
    if (statsElements.resolvedReports) statsElements.resolvedReports.textContent = resolvedReports;
    if (statsElements.pendingReports) statsElements.pendingReports.textContent = pendingReports;
    if (statsElements.inProgressReports) statsElements.inProgressReports.textContent = inProgressReports;
}

// Display User Reports
function displayUserReports(reports) {
    const reportsContainer = document.getElementById('userReports');
    if (reportsContainer) {
        if (reports.length === 0) {
            reportsContainer.innerHTML = '<p class="no-reports">No reports submitted yet. <a href="submit-report.html">Submit your first report</a></p>';
        } else {
            reportsContainer.innerHTML = reports.slice(0, 5).map(report => `
                <div class="report-item">
                    <div class="report-header">
                        <span class="report-id">#${report.id}</span>
                        ${getStatusBadge(report.status)}
                    </div>
                    <div class="report-location">
                        <i class="fas fa-map-marker-alt"></i> ${report.location}
                    </div>
                    <div class="report-type">
                        <i class="fas fa-tag"></i> ${report.type}
                    </div>
                    <div class="report-date">
                        <i class="fas fa-calendar"></i> ${formatDate(report.createdAt)}
                    </div>
                </div>
            `).join('');
        }
    }
}

// Load Report Status
function loadReportStatus() {
    const urlParams = new URLSearchParams(window.location.search);
    const reportId = urlParams.get('id');
    
    if (reportId) {
        const report = reports.find(r => r.id == reportId);
        if (report) {
            displayReportStatus(report);
        }
    } else if (currentUser) {
        const userReports = reports.filter(r => r.userId === currentUser.id);
        displayReportsList(userReports);
    }
}

// Display Report Status
function displayReportStatus(report) {
    const container = document.getElementById('statusContainer');
    if (container) {
        container.innerHTML = `
            <div class="status-card">
                <h3>Report #${report.id}</h3>
                <div class="status-timeline">
                    <div class="timeline-step ${report.status !== 'pending' ? 'completed' : 'active'}">
                        <i class="fas fa-file-alt"></i>
                        <span>Submitted</span>
                        <small>${formatDate(report.createdAt)}</small>
                    </div>
                    <div class="timeline-step ${report.status === 'in-progress' ? 'active' : (report.status === 'resolved' ? 'completed' : '')}">
                        <i class="fas fa-tools"></i>
                        <span>In Progress</span>
                        ${report.status === 'in-progress' ? `<small>${formatDate(report.updatedAt)}</small>` : ''}
                    </div>
                    <div class="timeline-step ${report.status === 'resolved' ? 'completed' : ''}">
                        <i class="fas fa-check-circle"></i>
                        <span>Resolved</span>
                        ${report.status === 'resolved' ? `<small>${formatDate(report.updatedAt)}</small>` : ''}
                    </div>
                </div>
                <div class="report-details">
                    <p><strong>Location:</strong> ${report.location}</p>
                    <p><strong>Type:</strong> ${report.type}</p>
                    <p><strong>Description:</strong> ${report.description}</p>
                </div>
                ${report.remarks.length > 0 ? `
                    <div class="remarks">
                        <h4>Remarks</h4>
                        ${report.remarks.map(r => `
                            <div class="remark-item">
                                <strong>${formatDate(r.date)}</strong>
                                <p>${r.message}</p>
                            </div>
                        `).join('')}
                    </div>
                ` : ''}
            </div>
        `;
    }
}

// Display Reports List
function displayReportsList(userReports) {
    const container = document.getElementById('reportsList');
    if (container) {
        container.innerHTML = userReports.map(report => `
            <div class="report-card" onclick="viewReportDetails(${report.id})">
                <div class="report-header">
                    <span class="report-id">#${report.id}</span>
                    ${getStatusBadge(report.status)}
                </div>
                <div class="report-location">${report.location}</div>
                <div class="report-date">${formatDate(report.createdAt)}</div>
            </div>
        `).join('');
    }
}

// View Report Details
function viewReportDetails(reportId) {
    window.location.href = `report-status.html?id=${reportId}`;
}

// Load Nearby Facilities
function loadNearbyFacilities() {
    // Get user's location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;
            findNearbyFacilities(userLat, userLng);
        }, error => {
            console.error('Geolocation error:', error);
            loadDefaultFacilities();
        });
    } else {
        loadDefaultFacilities();
    }
}

// Find Nearby Facilities
function findNearbyFacilities(lat, lng) {
    // Mock nearby facilities data
    const facilities = [
        { name: 'Waste Collection Point', type: 'waste', distance: 200, status: 'open', lat: lat + 0.002, lng: lng + 0.001 },
        { name: 'Public Restroom', type: 'restroom', distance: 450, status: 'good', lat: lat - 0.003, lng: lng + 0.002 },
        { name: 'Recycling Center', type: 'recycling', distance: 800, status: 'open', lat: lat + 0.004, lng: lng - 0.002 },
        { name: 'Cleaning Station', type: 'cleaning', distance: 1200, status: 'busy', lat: lat - 0.002, lng: lng - 0.003 }
    ];
    
    displayFacilities(facilities);
}

// Load Default Facilities
function loadDefaultFacilities() {
    const facilities = [
        { name: 'Waste Collection Point', type: 'waste', distance: 200, status: 'open' },
        { name: 'Public Restroom', type: 'restroom', distance: 450, status: 'good' },
        { name: 'Recycling Center', type: 'recycling', distance: 800, status: 'open' }
    ];
    displayFacilities(facilities);
}

// Display Facilities
function displayFacilities(facilities) {
    const container = document.getElementById('facilitiesList');
    if (container) {
        container.innerHTML = facilities.map(facility => `
            <div class="facility-card">
                <i class="fas ${facility.type === 'waste' ? 'fa-dumpster' : (facility.type === 'restroom' ? 'fa-restroom' : 'fa-recycle')}"></i>
                <h3>${facility.name}</h3>
                <p>Distance: ${facility.distance}m | Status: ${facility.status}</p>
                <button class="btn btn-small" onclick="getDirections('${facility.name}')">
                    <i class="fas fa-directions"></i> Get Directions
                </button>
            </div>
        `).join('');
    }
}

// Get Directions
function getDirections(destination) {
    showNotification(`Opening directions to ${destination}...`, 'info');
    // In production, integrate with Google Maps or other mapping service
}

// Initialize Map
function initializeMap() {
    const mapContainer = document.getElementById('mapContainer');
    if (mapContainer) {
        mapContainer.innerHTML = `
            <div class="map-placeholder">
                <i class="fas fa-map-marked-alt"></i>
                <h3>Interactive Map</h3>
                <p>Map integration would be implemented here using Leaflet or Google Maps API</p>
                <div class="map-controls">
                    <button class="btn btn-small" onclick="centerMap()"><i class="fas fa-location-dot"></i> My Location</button>
                    <button class="btn btn-small" onclick="toggleMapLayer()"><i class="fas fa-layer-group"></i> Layers</button>
                </div>
            </div>
        `;
    }
}

// Center Map on User Location
function centerMap() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            showNotification(`Map centered at lat: ${position.coords.latitude.toFixed(4)}, lng: ${position.coords.longitude.toFixed(4)}`, 'success');
        });
    }
}

// Toggle Map Layer
function toggleMapLayer() {
    showNotification('Map layer toggled', 'info');
}

// Export functions for global use
window.showNotification = showNotification;
window.logoutUser = logoutUser;
window.viewReportDetails = viewReportDetails;
window.getDirections = getDirections;
window.centerMap = centerMap;
window.toggleMapLayer = toggleMapLayer;