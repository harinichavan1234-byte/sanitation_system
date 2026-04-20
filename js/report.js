// Report Management Module for Sanitation System

// Global variables
let currentReportId = null;
let selectedImage = null;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeReportModule();
});

// Initialize Report Module
function initializeReportModule() {
    const reportForm = document.getElementById('reportForm');
    const issueReportForm = document.getElementById('issueReportForm');
    
    if (reportForm) {
        reportForm.addEventListener('submit', handleReportSubmission);
    }
    
    if (issueReportForm) {
        issueReportForm.addEventListener('submit', handleReportSubmission);
    }
    
    // Setup image upload preview
    setupImageUpload();
    
    // Setup location picker
    setupLocationPicker();
    
    // Load report categories
    loadReportCategories();
}

// Handle Report Submission
function handleReportSubmission(e) {
    e.preventDefault();
    
    // Get form data
    const reportType = document.getElementById('reportType')?.value || 
                      document.querySelector('select')?.value;
    const location = document.getElementById('location')?.value;
    const description = document.getElementById('description')?.value;
    const imageFile = document.getElementById('imageUpload')?.files[0];
    
    // Validate form
    if (!reportType || !location || !description) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }
    
    // Get current user
    const currentUser = JSON.parse(localStorage.getItem('currentUser') || '{}');
    
    if (!currentUser.id) {
        showNotification('Please login to submit a report', 'error');
        setTimeout(() => {
            window.location.href = '../user/login.html';
        }, 2000);
        return;
    }
    
    // Create new report
    const newReport = {
        id: generateReportId(),
        userId: currentUser.id,
        userName: currentUser.name,
        type: reportType,
        location: location,
        description: description,
        latitude: null,
        longitude: null,
        image: selectedImage,
        status: 'pending',
        createdAt: new Date().toISOString(),
        updatedAt: new Date().toISOString(),
        remarks: []
    };
    
    // Get current location if available
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            newReport.latitude = position.coords.latitude;
            newReport.longitude = position.coords.longitude;
            saveReport(newReport);
        }, error => {
            console.warn('Location access denied:', error);
            saveReport(newReport);
        });
    } else {
        saveReport(newReport);
    }
}

// Save Report to Storage
function saveReport(report) {
    // Get existing reports
    const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    
    // Add new report
    reports.unshift(report);
    localStorage.setItem('sanitationReports', JSON.stringify(reports));
    
    // Update user's report count
    updateUserReportCount(report.userId);
    
    // Add points to user
    addPointsForReport(report.userId);
    
    // Show success message
    showNotification(`Report #${report.id} submitted successfully!`, 'success');
    
    // Redirect to status page
    setTimeout(() => {
        window.location.href = `report-status.html?id=${report.id}`;
    }, 2000);
}

// Generate Report ID
function generateReportId() {
    const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    const lastId = reports.length > 0 ? Math.max(...reports.map(r => r.id)) : 1000;
    return lastId + 1;
}

// Update User Report Count
function updateUserReportCount(userId) {
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    const userIndex = users.findIndex(u => u.id === userId);
    
    if (userIndex !== -1) {
        users[userIndex].reportsCount = (users[userIndex].reportsCount || 0) + 1;
        localStorage.setItem('sanitationUsers', JSON.stringify(users));
    }
}

// Add Points for Report
function addPointsForReport(userId) {
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    const userIndex = users.findIndex(u => u.id === userId);
    
    if (userIndex !== -1) {
        users[userIndex].points = (users[userIndex].points || 0) + 10;
        localStorage.setItem('sanitationUsers', JSON.stringify(users));
        
        // Update current session
        const currentUser = JSON.parse(localStorage.getItem('currentUser') || '{}');
        if (currentUser.id === userId) {
            currentUser.points = users[userIndex].points;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
        }
    }
}

// Setup Image Upload
function setupImageUpload() {
    const imageInput = document.getElementById('imageUpload');
    const previewContainer = document.getElementById('imagePreview');
    
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    selectedImage = event.target.result;
                    if (previewContainer) {
                        previewContainer.innerHTML = `
                            <div class="image-preview">
                                <img src="${event.target.result}" alt="Preview">
                                <button type="button" onclick="removeImage()" class="remove-image">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
}

// Remove Image
function removeImage() {
    selectedImage = null;
    const imageInput = document.getElementById('imageUpload');
    const previewContainer = document.getElementById('imagePreview');
    
    if (imageInput) imageInput.value = '';
    if (previewContainer) previewContainer.innerHTML = '';
}

// Setup Location Picker
function setupLocationPicker() {
    const getLocationBtn = document.getElementById('getLocationBtn');
    const locationInput = document.getElementById('location');
    
    if (getLocationBtn && locationInput) {
        getLocationBtn.addEventListener('click', function() {
            if (navigator.geolocation) {
                getLocationBtn.disabled = true;
                getLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Getting location...';
                
                navigator.geolocation.getCurrentPosition(position => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Reverse geocoding to get address
                    getAddressFromCoordinates(lat, lng).then(address => {
                        locationInput.value = address;
                        getLocationBtn.innerHTML = '<i class="fas fa-location-dot"></i> Use Current Location';
                        getLocationBtn.disabled = false;
                        showNotification('Location detected successfully!', 'success');
                    }).catch(() => {
                        locationInput.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                        getLocationBtn.innerHTML = '<i class="fas fa-location-dot"></i> Use Current Location';
                        getLocationBtn.disabled = false;
                    });
                }, error => {
                    showNotification('Unable to get your location', 'error');
                    getLocationBtn.innerHTML = '<i class="fas fa-location-dot"></i> Use Current Location';
                    getLocationBtn.disabled = false;
                });
            } else {
                showNotification('Geolocation is not supported by your browser', 'error');
            }
        });
    }
}

// Get Address from Coordinates (Mock function - in production use reverse geocoding API)
function getAddressFromCoordinates(lat, lng) {
    return new Promise((resolve) => {
        // Simulate API call
        setTimeout(() => {
            resolve(`Location at ${lat.toFixed(4)}, ${lng.toFixed(4)}`);
        }, 1000);
    });
}

// Load Report Categories
function loadReportCategories() {
    const categories = [
        'Waste Collection',
        'Drainage Problem',
        'Public Toilet Issue',
        'Street Cleaning Needed',
        'Garbage Overflow',
        'Recycling Issue',
        'Other'
    ];
    
    const categorySelect = document.getElementById('reportType');
    if (categorySelect && categorySelect.options.length <= 1) {
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.toLowerCase().replace(/ /g, '-');
            option.textContent = category;
            categorySelect.appendChild(option);
        });
    }
}

// Update Report Status (for admin)
function updateReportStatus(reportId, newStatus, remarks) {
    const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    const reportIndex = reports.findIndex(r => r.id == reportId);
    
    if (reportIndex !== -1) {
        reports[reportIndex].status = newStatus;
        reports[reportIndex].updatedAt = new Date().toISOString();
        
        if (remarks) {
            reports[reportIndex].remarks.push({
                date: new Date().toISOString(),
                message: remarks
            });
        }
        
        localStorage.setItem('sanitationReports', JSON.stringify(reports));
        
        // If resolved, add bonus points
        if (newStatus === 'resolved') {
            addPointsForReport(reports[reportIndex].userId, 5);
        }
        
        return true;
    }
    return false;
}

// Get Report by ID
function getReportById(reportId) {
    const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    return reports.find(r => r.id == reportId);
}

// Get User Reports
function getUserReports(userId) {
    const reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    return reports.filter(r => r.userId === userId).sort((a, b) => 
        new Date(b.createdAt) - new Date(a.createdAt)
    );
}

// Get All Reports (for admin)
function getAllReports() {
    return JSON.parse(localStorage.getItem('sanitationReports') || '[]');
}

// Delete Report
function deleteReport(reportId) {
    let reports = JSON.parse(localStorage.getItem('sanitationReports') || '[]');
    const initialLength = reports.length;
    reports = reports.filter(r => r.id != reportId);
    
    if (reports.length < initialLength) {
        localStorage.setItem('sanitationReports', JSON.stringify(reports));
        return true;
    }
    return false;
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
        top: 80px;
        right: 20px;
        padding: 15px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease;
        border-left: 4px solid ${type === 'success' ? '#2ecc71' : (type === 'error' ? '#e74c3c' : '#3498db')};
    `;
    
    // Add animation styles if not present
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Export functions for global use
window.removeImage = removeImage;
window.updateReportStatus = updateReportStatus;
window.getReportById = getReportById;
window.getUserReports = getUserReports;
window.getAllReports = getAllReports;
window.deleteReport = deleteReport;
window.showNotification = showNotification;