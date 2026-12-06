// ============ ADD THIS LOGOUT FUNCTION ============

/**
 * Logout user with confirmation and AJAX
 */
function logoutUser(event) {
    // If called from click event, prevent default
    if (event) {
        event.preventDefault();
    }
    
    // Confirm logout
    if (!confirm('Are you sure you want to logout?')) {
        return false;
    }
    
    // Show loading state
    const logoutBtn = document.querySelector('.logout');
    if (logoutBtn) {
        const originalText = logoutBtn.innerHTML;
        logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        logoutBtn.style.opacity = '0.7';
        logoutBtn.style.pointerEvents = 'none';
    }
    
    // Clear local storage
    localStorage.clear();
    sessionStorage.clear();
    
    // AJAX logout (preferred method)
    fetch('logout.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to login with success message
            window.location.href = 'login.php?logout=success';
        } else {
            // Fallback: direct redirect
            window.location.href = 'logout.php';
        }
    })
    .catch(error => {
        console.error('Logout error:', error);
        // Fallback: direct redirect
        window.location.href = 'logout.php';
    });
    
    return false;
}

/**
 * Alternative: Simple logout without AJAX
 */
function simpleLogout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}

// ============ ATTACH LOGOUT TO THE LOGOUT LINK ============

// Method 1: If using onclick in HTML
// Add this to your logout link in index.php:
// <a href="#" class="logout" onclick="logoutUser(event)">

// Method 2: Attach event listener (recommended)
document.addEventListener('DOMContentLoaded', function() {
    // Find all logout links
    const logoutLinks = document.querySelectorAll('.logout, a[href="logout.php"]');
    
    logoutLinks.forEach(function(link) {
        // Remove any existing click listeners
        link.removeEventListener('click', logoutUser);
        
        // Add new click listener
        link.addEventListener('click', function(e) {
            e.preventDefault();
            logoutUser(e);
        });
    });
});

// ============ PREVENT ACCIDENTAL LOGOUT ============

// Add mouse leave protection (if user accidentally hovers logout)
document.addEventListener('DOMContentLoaded', function() {
    const logoutLinks = document.querySelectorAll('.logout');
    logoutLinks.forEach(function(link) {
        link.addEventListener('mouseenter', function() {
            // Optional: Show a subtle hint
            this.title = 'Click to logout';
        });
    });
});

// ============ SESSION TIMEOUT WARNING ============

// Check if session is about to timeout (29 minutes)
setInterval(function() {
    // You can implement a session timeout warning here
    // For example, show a warning 1 minute before timeout
}, 60000);

// ============ COMPLETE DASHBOARD.JS WITH LOGOUT ============

// Dashboard JavaScript functionality

// Auto-refresh data
function autoRefresh() {
    setInterval(function() {
        if (!document.hidden) {
            refreshData();
        }
    }, 30000);
}

// Refresh data function
function refreshData() {
    document.querySelector('.btn-refresh i').classList.add('fa-spin');
    window.location.reload();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[title]').forEach(function(el) {
        el.addEventListener('mouseenter', function(e) {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('title');
            tooltip.style.position = 'fixed';
            tooltip.style.background = '#333';
            tooltip.style.color = 'white';
            tooltip.style.padding = '5px 10px';
            tooltip.style.borderRadius = '4px';
            tooltip.style.fontSize = '12px';
            tooltip.style.pointerEvents = 'none';
            tooltip.style.zIndex = '9999';
            tooltip.style.maxWidth = '300px';
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + 'px';
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
            
            this._tooltip = tooltip;
        });
        
        el.addEventListener('mouseleave', function() {
            if (this._tooltip) {
                this._tooltip.remove();
                delete this._tooltip;
            }
        });
    });
});

// Export data function
function exportData() {
    const format = prompt('Choose export format: (CSV, JSON, PDF)', 'CSV');
    if (format) {
        window.location.href = '?export=' + format.toLowerCase();
    }
}

// Handle keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'r') {
        e.preventDefault();
        refreshData();
    }
    
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(function(modal) {
            modal.style.display = 'none';
        });
    }
});

// Check for new data notifications
function checkNotifications() {
    fetch('../api/get_data.php?limit=1')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.data.length > 0) {
                const latest = data.data.data[0];
                const lastId = localStorage.getItem('lastRecordId');
                if (lastId && parseInt(lastId) !== latest.id) {
                    showNotification('New record received from ' + latest.fullname);
                }
                localStorage.setItem('lastRecordId', latest.id);
            }
        })
        .catch(error => console.log('Notification check failed:', error));
}

// Show notification
function showNotification(message) {
    if ('Notification' in window) {
        if (Notification.permission === 'granted') {
            new Notification('📱 Phone Data', {
                body: message,
                icon: 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text y=".9em" font-size="90">📱</text></svg>'
            });
        } else if (Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }
}

// ============ LOGOUT FUNCTION ============
function logoutUser(event) {
    if (event) {
        event.preventDefault();
    }
    
    if (!confirm('Are you sure you want to logout?')) {
        return false;
    }
    
    const logoutBtn = document.querySelector('.logout');
    if (logoutBtn) {
        const originalText = logoutBtn.innerHTML;
        logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        logoutBtn.style.opacity = '0.7';
        logoutBtn.style.pointerEvents = 'none';
    }
    
    localStorage.clear();
    sessionStorage.clear();
    
    fetch('logout.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'login.php?logout=success';
        } else {
            window.location.href = 'logout.php';
        }
    })
    .catch(error => {
        console.error('Logout error:', error);
        window.location.href = 'logout.php';
    });
    
    return false;
}
// ============ END LOGOUT FUNCTION ============

// Request notification permission on load
if ('Notification' in window) {
    Notification.requestPermission();
}

// Track page visibility
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        checkNotifications();
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    autoRefresh();
    checkNotifications();
    
    // Attach logout to all logout links
    document.querySelectorAll('.logout, a[href="logout.php"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            logoutUser(e);
        });
    });
    
    // Add animation to stats on load
    document.querySelectorAll('.stat-number').forEach(function(el) {
        const target = parseInt(el.textContent.replace(/,/g, ''));
        if (target > 0) {
            let current = 0;
            const increment = Math.ceil(target / 30);
            const timer = setInterval(function() {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = current.toLocaleString();
            }, 30);
        }
    });
});