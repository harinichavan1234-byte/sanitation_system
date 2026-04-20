// Authentication Module for Sanitation System

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeAuth();
});

// Initialize Authentication
function initializeAuth() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
    
    // Check if already logged in
    checkAuthStatus();
}

// Handle Login
function handleLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('email')?.value;
    const password = document.getElementById('password')?.value;
    const alertDiv = document.getElementById('alert');
    
    if (!email || !password) {
        showAuthAlert('Please enter email and password', 'error');
        return;
    }
    
    // Get users from localStorage
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    const user = users.find(u => u.email === email && u.password === password);
    
    if (user) {
        // Store user session
        localStorage.setItem('userLoggedIn', 'true');
        localStorage.setItem('currentUser', JSON.stringify({
            id: user.id,
            name: user.name,
            email: user.email,
            phone: user.phone,
            joinDate: user.joinDate
        }));
        
        showAuthAlert('Login successful! Redirecting...', 'success');
        
        setTimeout(() => {
            window.location.href = 'dashboard.html';
        }, 1500);
    } else {
        showAuthAlert('Invalid email or password!', 'error');
    }
}

// Handle Registration
function handleRegister(e) {
    e.preventDefault();
    
    const name = document.getElementById('fullname')?.value;
    const email = document.getElementById('email')?.value;
    const phone = document.getElementById('phone')?.value;
    const password = document.getElementById('password')?.value;
    const confirmPassword = document.getElementById('confirmPassword')?.value;
    const alertDiv = document.getElementById('alert');
    
    // Validation
    if (!name || !email || !phone || !password || !confirmPassword) {
        showAuthAlert('Please fill in all fields', 'error');
        return;
    }
    
    if (password !== confirmPassword) {
        showAuthAlert('Passwords do not match!', 'error');
        return;
    }
    
    if (password.length < 6) {
        showAuthAlert('Password must be at least 6 characters!', 'error');
        return;
    }
    
    if (!validateEmail(email)) {
        showAuthAlert('Please enter a valid email address!', 'error');
        return;
    }
    
    // Get existing users
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    
    // Check if user already exists
    if (users.find(u => u.email === email)) {
        showAuthAlert('User with this email already exists!', 'error');
        return;
    }
    
    // Create new user
    const newUser = {
        id: Date.now(),
        name: name,
        email: email,
        phone: phone,
        password: password,
        joinDate: new Date().toISOString(),
        points: 0,
        reportsCount: 0
    };
    
    users.push(newUser);
    localStorage.setItem('sanitationUsers', JSON.stringify(users));
    
    showAuthAlert('Registration successful! Redirecting to login...', 'success');
    
    setTimeout(() => {
        window.location.href = 'login.html';
    }, 2000);
}

// Validate Email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Show Auth Alert
function showAuthAlert(message, type) {
    const alertDiv = document.getElementById('alert');
    if (alertDiv) {
        alertDiv.className = `alert alert-${type}`;
        alertDiv.style.display = 'block';
        alertDiv.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i>
            ${message}
        `;
        
        setTimeout(() => {
            alertDiv.style.display = 'none';
        }, 3000);
    } else {
        // Fallback alert
        alert(message);
    }
}

// Check Auth Status
function checkAuthStatus() {
    const isLoggedIn = localStorage.getItem('userLoggedIn');
    const currentPage = window.location.pathname;
    
    // If on login/register page and already logged in, redirect to dashboard
    if (isLoggedIn === 'true' && (currentPage.includes('login.html') || currentPage.includes('register.html'))) {
        window.location.href = 'dashboard.html';
    }
}

// Logout Function
function logout() {
    localStorage.removeItem('userLoggedIn');
    localStorage.removeItem('currentUser');
    showAuthAlert('Logged out successfully!', 'success');
    setTimeout(() => {
        window.location.href = '../public/index.html';
    }, 1000);
}

// Forgot Password
function forgotPassword() {
    const email = prompt('Enter your registered email address:');
    if (email) {
        const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
        const user = users.find(u => u.email === email);
        
        if (user) {
            // In production, send reset link via email
            alert(`Password reset link has been sent to ${email}\n\nDemo password: ${user.password}`);
        } else {
            alert('No account found with this email address!');
        }
    }
}

// Update User Profile
function updateUserProfile(userData) {
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    const userIndex = users.findIndex(u => u.id === userData.id);
    
    if (userIndex !== -1) {
        users[userIndex] = { ...users[userIndex], ...userData };
        localStorage.setItem('sanitationUsers', JSON.stringify(users));
        
        // Update current session
        const currentUser = JSON.parse(localStorage.getItem('currentUser') || '{}');
        if (currentUser.id === userData.id) {
            localStorage.setItem('currentUser', JSON.stringify({ ...currentUser, ...userData }));
        }
        
        return true;
    }
    return false;
}

// Get User Points
function getUserPoints(userId) {
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    const user = users.find(u => u.id === userId);
    return user ? user.points : 0;
}

// Add Points to User
function addUserPoints(userId, points) {
    const users = JSON.parse(localStorage.getItem('sanitationUsers') || '[]');
    const userIndex = users.findIndex(u => u.id === userId);
    
    if (userIndex !== -1) {
        users[userIndex].points += points;
        localStorage.setItem('sanitationUsers', JSON.stringify(users));
        
        // Update current session
        const currentUser = JSON.parse(localStorage.getItem('currentUser') || '{}');
        if (currentUser.id === userId) {
            currentUser.points = users[userIndex].points;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
        }
        
        return true;
    }
    return false;
}

// Export for global use
window.logout = logout;
window.forgotPassword = forgotPassword;
window.updateUserProfile = updateUserProfile;
window.getUserPoints = getUserPoints;