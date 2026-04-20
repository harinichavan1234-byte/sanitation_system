/**
 * ============================================
 * SANITATION AWARENESS SYSTEM
 * Professional JavaScript File
 * Version: 1.0.0
 * ============================================
 */

// ============================================
// DOM CONTENT LOADED EVENT
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initScrollToTop();
    initMobileMenu();
    initFormValidation();
    initDashboardTabs();
    initAdminTabs();
    initComplaintForm();
    initStatusFilter();
    initDeleteConfirmation();
    initLogoutConfirmation();
    initPasswordToggle();
    initPhoneNumberFormatting();
    initCharacterCounter();
    initAutoHideAlerts();
});

// ============================================
// SCROLL TO TOP BUTTON
// ============================================

function initScrollToTop() {
    const scrollBtn = document.querySelector('.scroll-top');
    
    if (scrollBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollBtn.classList.add('show');
            } else {
                scrollBtn.classList.remove('show');
            }
        });
        
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// ============================================
// MOBILE MENU TOGGLE
// ============================================

function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
}

// ============================================
// FORM VALIDATION
// ============================================

function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    validateField(this);
                }
            });
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    // Password match validation for registration forms
    const password = form.querySelector('input[name="password"]');
    const confirmPassword = form.querySelector('input[name="confirm_password"]');
    
    if (password && confirmPassword) {
        if (password.value !== confirmPassword.value) {
            showFieldError(confirmPassword, 'Passwords do not match');
            isValid = false;
        }
    }
    
    return isValid;
}

function validateField(input) {
    const value = input.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    if (input.hasAttribute('required') && value === '') {
        errorMessage = 'This field is required';
        isValid = false;
    }
    
    // Email validation
    if (input.type === 'email' && value !== '') {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(value)) {
            errorMessage = 'Please enter a valid email address';
            isValid = false;
        }
    }
    
    // Phone validation (10 digits)
    if (input.name === 'phone' && value !== '') {
        const phonePattern = /^[0-9]{10}$/;
        if (!phonePattern.test(value)) {
            errorMessage = 'Please enter a valid 10-digit phone number';
            isValid = false;
        }
    }
    
    // Password length validation
    if (input.type === 'password' && value !== '') {
        if (value.length < 6) {
            errorMessage = 'Password must be at least 6 characters';
            isValid = false;
        }
    }
    
    if (isValid) {
        clearFieldError(input);
    } else {
        showFieldError(input, errorMessage);
    }
    
    return isValid;
}

function showFieldError(input, message) {
    input.classList.add('error');
    input.style.borderColor = '#e74c3c';
    
    let errorDiv = input.parentElement.querySelector('.field-error');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        input.parentElement.appendChild(errorDiv);
    }
    errorDiv.textContent = message;
    errorDiv.style.color = '#e74c3c';
    errorDiv.style.fontSize = '12px';
    errorDiv.style.marginTop = '5px';
}

function clearFieldError(input) {
    input.classList.remove('error');
    input.style.borderColor = '';
    
    const errorDiv = input.parentElement.querySelector('.field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

// ============================================
// DASHBOARD TABS (User Dashboard)
// ============================================

function initDashboardTabs() {
    const dashboardTab = document.getElementById('dashboardTab');
    const reportTab = document.getElementById('reportTab');
    const statusTab = document.getElementById('statusTab');
    
    if (dashboardTab && reportTab && statusTab) {
        // Make showTab function globally available
        window.showDashboardTab = function(tabName) {
            dashboardTab.style.display = 'none';
            reportTab.style.display = 'none';
            statusTab.style.display = 'none';
            
            if (tabName === 'dashboard') {
                dashboardTab.style.display = 'block';
            } else if (tabName === 'report') {
                reportTab.style.display = 'block';
            } else if (tabName === 'status') {
                statusTab.style.display = 'block';
            }
        };
    }
}

// ============================================
// ADMIN TABS
// ============================================

function initAdminTabs() {
    const dashboardTab = document.getElementById('dashboardTab');
    const complaintsTab = document.getElementById('complaintsTab');
    const usersTab = document.getElementById('usersTab');
    const reportsTab = document.getElementById('reportsTab');
    
    if (dashboardTab && complaintsTab && usersTab) {
        // Make showAdminTab function globally available
        window.showAdminTab = function(tabName) {
            if (dashboardTab) dashboardTab.classList.remove('active');
            if (complaintsTab) complaintsTab.classList.remove('active');
            if (usersTab) usersTab.classList.remove('active');
            if (reportsTab) reportsTab.classList.remove('active');
            
            if (tabName === 'dashboard' && dashboardTab) {
                dashboardTab.classList.add('active');
            } else if (tabName === 'complaints' && complaintsTab) {
                complaintsTab.classList.add('active');
            } else if (tabName === 'users' && usersTab) {
                usersTab.classList.add('active');
            } else if (tabName === 'reports' && reportsTab) {
                reportsTab.classList.add('active');
            }
        };
    }
}

// ============================================
// COMPLAINT FORM HANDLER
// ============================================

function initComplaintForm() {
    const complaintForm = document.querySelector('form[action=""]');
    
    if (complaintForm && complaintForm.querySelector('textarea')) {
        complaintForm.addEventListener('submit', function(e) {
            const title = this.querySelector('input[name="title"]');
            const description = this.querySelector('textarea[name="description"]');
            
            if (title && title.value.trim() === '') {
                e.preventDefault();
                alert('Please enter an issue title');
                title.focus();
                return false;
            }
            
            if (description && description.value.trim() === '') {
                e.preventDefault();
                alert('Please enter a description');
                description.focus();
                return false;
            }
            
            if (title && title.value.trim().length < 5) {
                e.preventDefault();
                alert('Title must be at least 5 characters');
                title.focus();
                return false;
            }
            
            if (description && description.value.trim().length < 10) {
                e.preventDefault();
                alert('Description must be at least 10 characters');
                description.focus();
                return false;
            }
            
            return true;
        });
    }
}

// ============================================
// STATUS FILTER FOR COMPLAINTS TABLE
// ============================================

function initStatusFilter() {
    const statusFilter = document.getElementById('statusFilter');
    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const selectedStatus = this.value;
            const rows = document.querySelectorAll('#complaintsTable tbody tr');
            
            rows.forEach(row => {
                const statusCell = row.querySelector('td:nth-child(4)');
                if (statusCell) {
                    const status = statusCell.textContent.toLowerCase().trim();
                    if (selectedStatus === 'all' || status === selectedStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    }
}

// ============================================
// DELETE CONFIRMATION
// ============================================

function initDeleteConfirmation() {
    const deleteLinks = document.querySelectorAll('a[href*="delete="], .btn-delete');
    
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
                return false;
            }
        });
    });
}

// ============================================
// LOGOUT CONFIRMATION
// ============================================

function initLogoutConfirmation() {
    const logoutLinks = document.querySelectorAll('a[href*="logout.php"]');
    
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
                return false;
            }
        });
    });
}

// ============================================
// PASSWORD TOGGLE (Show/Hide Password)
// ============================================

function initPasswordToggle() {
    const passwordFields = document.querySelectorAll('input[type="password"]');
    
    passwordFields.forEach(field => {
        const wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        wrapper.style.display = 'inline-block';
        wrapper.style.width = '100%';
        
        field.parentNode.insertBefore(wrapper, field);
        wrapper.appendChild(field);
        
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.textContent = 'Show';
        toggleBtn.style.position = 'absolute';
        toggleBtn.style.right = '12px';
        toggleBtn.style.top = '50%';
        toggleBtn.style.transform = 'translateY(-50%)';
        toggleBtn.style.background = 'none';
        toggleBtn.style.border = 'none';
        toggleBtn.style.color = '#667eea';
        toggleBtn.style.cursor = 'pointer';
        toggleBtn.style.fontSize = '12px';
        toggleBtn.style.fontWeight = '500';
        
        toggleBtn.addEventListener('click', function() {
            if (field.type === 'password') {
                field.type = 'text';
                toggleBtn.textContent = 'Hide';
            } else {
                field.type = 'password';
                toggleBtn.textContent = 'Show';
            }
        });
        
        wrapper.appendChild(toggleBtn);
    });
}

// ============================================
// PHONE NUMBER FORMATTING
// ============================================

function initPhoneNumberFormatting() {
    const phoneInputs = document.querySelectorAll('input[name="phone"], input[type="tel"]');
    
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            this.value = value;
        });
    });
}

// ============================================
// CHARACTER COUNTER FOR TEXTAREA
// ============================================

function initCharacterCounter() {
    const textareas = document.querySelectorAll('textarea[maxlength]');
    
    textareas.forEach(textarea => {
        const maxLength = parseInt(textarea.getAttribute('maxlength'));
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.fontSize = '12px';
        counter.style.color = '#999';
        counter.style.textAlign = 'right';
        counter.style.marginTop = '5px';
        
        textarea.parentNode.insertBefore(counter, textarea.nextSibling);
        
        function updateCounter() {
            const currentLength = textarea.value.length;
            const remaining = maxLength - currentLength;
            counter.textContent = `${currentLength} / ${maxLength} characters`;
            
            if (remaining < 10) {
                counter.style.color = '#e74c3c';
            } else {
                counter.style.color = '#999';
            }
        }
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });
}

// ============================================
// AUTO-HIDE ALERTS
// ============================================

function initAutoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.style.display = 'none';
                }
            }, 300);
        }, 5000);
    });
}

// ============================================
// NEARBY RESTROOMS FUNCTION
// ============================================

function findNearbyRestrooms() {
    if (!navigator.geolocation) {
        showMessage('Geolocation is not supported by your browser', 'error');
        return;
    }
    
    showLoading();
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            hideLoading();
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            // Sample restroom data (in production, fetch from API)
            const restrooms = [
                { name: "Central Park Public Restroom", distance: "200m", address: "Near Main Gate, Central Park", rating: 4.5 },
                { name: "Metro Station Restroom", distance: "450m", address: "Platform 1, City Metro Station", rating: 4.2 },
                { name: "Shopping Mall Restroom", distance: "800m", address: "3rd Floor, City Mall", rating: 4.8 },
                { name: "Bus Stand Public Toilet", distance: "1.2km", address: "Main Bus Stand, Sector 5", rating: 4.0 },
                { name: "Community Center Restroom", distance: "1.5km", address: "Ward Office Complex", rating: 4.3 }
            ];
            
            displayNearbyRestrooms(restrooms);
            showMessage(`Found ${restrooms.length} restrooms near you!`, 'success');
        },
        function(error) {
            hideLoading();
            let message = 'Unable to get your location. ';
            if (error.code === error.PERMISSION_DENIED) {
                message = 'Please allow location access to find nearby restrooms.';
            }
            showMessage(message, 'error');
            displayNearbyRestrooms([]);
        }
    );
}

function displayNearbyRestrooms(restrooms) {
    const container = document.getElementById('restroomResults');
    
    if (!container) return;
    
    if (restrooms.length === 0) {
        container.innerHTML = '<p class="text-center">No restrooms found nearby. Please try again later.</p>';
        return;
    }
    
    let html = '<div class="restroom-list">';
    for (let i = 0; i < restrooms.length; i++) {
        html += `
            <div class="restroom-card">
                <h4>${escapeHtml(restrooms[i].name)}</h4>
                <p>Address: ${escapeHtml(restrooms[i].address)}</p>
                <p>Rating: ${getStarRating(restrooms[i].rating)}</p>
                <p class="distance">Distance: ${restrooms[i].distance} away</p>
            </div>
        `;
    }
    html += '</div>';
    container.innerHTML = html;
}

function getStarRating(rating) {
    const fullStars = Math.floor(rating);
    const halfStar = rating % 1 >= 0.5;
    let stars = '';
    
    for (let i = 0; i < fullStars; i++) {
        stars += '★';
    }
    if (halfStar) {
        stars += '½';
    }
    for (let i = stars.length; i < 5; i++) {
        stars += '☆';
    }
    return `${stars} (${rating}/5)`;
}

// ============================================
// MAP FUNCTIONALITY
// ============================================

let map;
let userMarker;

function initMap() {
    const mapContainer = document.getElementById('map');
    
    if (!mapContainer) return;
    
    // Default center (India)
    map = L.map('map').setView([20.5937, 78.9629], 5);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
}

function showUserLocation() {
    if (!navigator.geolocation) {
        showMessage('Geolocation is not supported by your browser', 'error');
        return;
    }
    
    showLoading();
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            hideLoading();
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            map.setView([lat, lng], 15);
            
            if (userMarker) {
                map.removeLayer(userMarker);
            }
            
            userMarker = L.marker([lat, lng]).addTo(map);
            userMarker.bindPopup("<b>You are here!</b>").openPopup();
            
            showMessage('Location found on map!', 'success');
        },
        function(error) {
            hideLoading();
            showMessage('Unable to get your location. Please enable location access.', 'error');
        }
    );
}

// ============================================
// LOADING INDICATOR
// ============================================

function showLoading() {
    let loader = document.querySelector('.global-loader');
    
    if (!loader) {
        loader = document.createElement('div');
        loader.className = 'global-loader';
        loader.innerHTML = '<div class="spinner"></div><p>Loading...</p>';
        loader.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            flex-direction: column;
        `;
        document.body.appendChild(loader);
    }
    
    loader.style.display = 'flex';
}

function hideLoading() {
    const loader = document.querySelector('.global-loader');
    if (loader) {
        loader.style.display = 'none';
    }
}

// ============================================
// MESSAGE DISPLAY
// ============================================

function showMessage(message, type) {
    const existingMessage = document.querySelector('.toast-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `toast-message toast-${type}`;
    messageDiv.textContent = message;
    messageDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        background: ${type === 'success' ? '#d4edda' : (type === 'error' ? '#f8d7da' : '#d1ecf1')};
        color: ${type === 'success' ? '#155724' : (type === 'error' ? '#721c24' : '#0c5460')};
        border-radius: 8px;
        z-index: 10000;
        animation: slideInRight 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    `;
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => messageDiv.remove(), 300);
    }, 4000);
}

// ============================================
// ESCAPE HTML (Prevent XSS)
// ============================================

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============================================
// FORM RESET HELPER
// ============================================

function resetForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
        
        // Clear all error messages
        const errors = form.querySelectorAll('.field-error');
        errors.forEach(error => error.remove());
        
        const errorInputs = form.querySelectorAll('.error');
        errorInputs.forEach(input => {
            input.classList.remove('error');
            input.style.borderColor = '';
        });
    }
}

// ============================================
// PRINT REPORT
// ============================================

function printReport() {
    window.print();
}

// ============================================
// EXPORT DATA TO CSV
// ============================================

function exportToCSV(data, filename) {
    let csv = '';
    
    // Add headers
    const headers = Object.keys(data[0]);
    csv += headers.join(',') + '\n';
    
    // Add rows
    for (let i = 0; i < data.length; i++) {
        const row = [];
        for (let j = 0; j < headers.length; j++) {
            let value = data[i][headers[j]];
            if (typeof value === 'string' && value.includes(',')) {
                value = `"${value}"`;
            }
            row.push(value);
        }
        csv += row.join(',') + '\n';
    }
    
    // Download file
    const blob = new Blob([csv], { type: 'text/csv' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

// ============================================
// COPY TO CLIPBOARD
// ============================================

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showMessage('Copied to clipboard!', 'success');
    }).catch(function() {
        showMessage('Failed to copy', 'error');
    });
}

// ============================================
// VALIDATE DATE RANGE
// ============================================

function validateDateRange(startDate, endDate) {
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    if (start > end) {
        showMessage('Start date cannot be after end date', 'error');
        return false;
    }
    
    return true;
}

// ============================================
// GET URL PARAMETERS
// ============================================

function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// ============================================
// SCROLL TO ELEMENT
// ============================================

function scrollToElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// ============================================
// ANIMATION STYLES (Add to document if not present)
// ============================================

function addAnimationStyles() {
    if (!document.querySelector('#animation-styles')) {
        const style = document.createElement('style');
        style.id = 'animation-styles';
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
            
            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

// Call this function when page loads
addAnimationStyles();

// ============================================
// CONSOLE LOG (Development only)
// ============================================

console.log('Sanitation Awareness System - JavaScript Loaded Successfully');