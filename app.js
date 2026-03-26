const API_BASE = '../backend/';

// Global State
let currentUser = null;

// Fetch wrapper for API calls
async function apiCall(endpoint, method = 'GET', body = null) {
    const options = {
        method,
    };

    if (body) {
        const formData = new FormData();
        for (const key in body) {
            formData.append(key, body[key]);
        }
        options.body = formData;
    }

    try {
        const response = await fetch(`${API_BASE}${endpoint}`, options);
        const text = await response.text();
        try {
            return JSON.parse(text);
        } catch (e) {
            console.error('JSON Parse Error:', text);
            return { success: false, message: text ? text.substring(0, 80) : 'Server error. Use localhost, not file://' };
        }
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: 'Network issue. Must run via XAMPP localhost (http://localhost/...).' };
    }
}

// Check Authentication
async function checkAuth() {
    const res = await apiCall('auth.php?action=check', 'GET');
    if (res.success) {
        currentUser = res.data;
        updateNavbar();
    } else {
        currentUser = null;
        updateNavbar();
    }
    return currentUser;
}

// Update Navbar based on Auth State
function updateNavbar() {
    const navLinks = document.getElementById('nav-links');
    if (!navLinks) return;

    if (currentUser) {
        const dashboardLink = currentUser.role === 'admin' ? 'admin_dashboard.html' : 'student_dashboard.html';
        navLinks.innerHTML = `
            <a href="courses.html" class="nav-link">Courses</a>
            <a href="${dashboardLink}" class="nav-link">Dashboard</a>
            <a href="#" onclick="logout()" class="btn btn-outline">Logout (${currentUser.name})</a>
        `;
    } else {
        navLinks.innerHTML = `
            <a href="courses.html" class="nav-link">Courses</a>
            <a href="login.html" class="nav-link">Login</a>
            <a href="register.html" class="btn btn-primary">Sign Up</a>
        `;
    }
}

// Logout Function
async function logout() {
    const res = await apiCall('auth.php', 'POST', { action: 'logout' });
    if (res.success) {
        window.location.href = 'index.html';
    }
}

// Show Alert
function showAlert(message, type = 'error') {
    const alertDiv = document.getElementById('alert');
    if (alertDiv) {
        alertDiv.className = `alert ${type}`;
        alertDiv.innerText = message;
        setTimeout(() => {
            alertDiv.className = 'alert';
        }, 3000);
    } else {
        alert(message);
    }
}

// On Load
document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
});
