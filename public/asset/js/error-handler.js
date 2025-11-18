/**
 * Error Handler and DOM Utilities for iAssess
 * Provides safe DOM manipulation and error handling functions
 */

// Global error handler
window.addEventListener('error', function(e) {
    console.error('JavaScript Error:', e.error);
    // Optionally send to server for logging
    // reportError(e.error);
});

// Unhandled promise rejection handler
window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled Promise Rejection:', e.reason);
    e.preventDefault();
});

/**
 * Safe DOM utilities
 */
const SafeDOM = {
    /**
     * Safely get element by ID
     */
    getElementById: function(id) {
        try {
            return document.getElementById(id);
        } catch (e) {
            console.warn(`Element with ID '${id}' not found:`, e);
            return null;
        }
    },

    /**
     * Safely query selector
     */
    querySelector: function(selector) {
        try {
            return document.querySelector(selector);
        } catch (e) {
            console.warn(`Element with selector '${selector}' not found:`, e);
            return null;
        }
    },

    /**
     * Safely query all selectors
     */
    querySelectorAll: function(selector) {
        try {
            return document.querySelectorAll(selector);
        } catch (e) {
            console.warn(`Elements with selector '${selector}' not found:`, e);
            return [];
        }
    },

    /**
     * Safe contains check
     */
    contains: function(parent, child) {
        try {
            return parent && child && parent.contains && parent.contains(child);
        } catch (e) {
            console.warn('Contains check failed:', e);
            return false;
        }
    },

    /**
     * Safe class operations
     */
    addClass: function(element, className) {
        if (element && element.classList) {
            element.classList.add(className);
        }
    },

    removeClass: function(element, className) {
        if (element && element.classList) {
            element.classList.remove(className);
        }
    },

    toggleClass: function(element, className) {
        if (element && element.classList) {
            element.classList.toggle(className);
        }
    },

    /**
     * Safe style operations
     */
    setStyle: function(element, property, value) {
        if (element && element.style) {
            element.style[property] = value;
        }
    },

    /**
     * Safe event listeners
     */
    addEventListener: function(element, event, handler, options = false) {
        if (element && element.addEventListener) {
            element.addEventListener(event, handler, options);
        }
    },

    /**
     * Safe innerHTML operations
     */
    setInnerHTML: function(element, html) {
        if (element) {
            element.innerHTML = html;
        }
    },

    /**
     * Safe value operations
     */
    getValue: function(element) {
        return (element && element.value) || '';
    },

    setValue: function(element, value) {
        if (element) {
            element.value = value;
        }
    }
};

/**
 * Enhanced notification system with error handling
 */
const SafeNotification = {
    show: function(message, type = 'info', duration = 5000) {
        try {
            const notificationCenter = SafeDOM.getElementById('notificationCenter');
            if (!notificationCenter) {
                console.warn('Notification center not found, falling back to alert');
                alert(message);
                return;
            }

            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <span class="notification-message">${message}</span>
                    <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
                </div>
            `;

            notificationCenter.appendChild(notification);

            // Auto-remove after duration
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, duration);

        } catch (e) {
            console.error('Notification error:', e);
            alert(message); // Fallback to browser alert
        }
    }
};

/**
 * Safe AJAX utilities
 */
const SafeAjax = {
    /**
     * Safe fetch with error handling
     */
    fetch: async function(url, options = {}) {
        try {
            // Add default headers
            const defaultOptions = {
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...options.headers
                },
                ...options
            };

            const response = await fetch(url, defaultOptions);
            
            // Handle authentication errors
            if (response.status === 401) {
                console.warn('Authentication required, redirecting to login');
                window.location.href = '/iassess/auth/login';
                return;
            }
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            return await response.json();
        } catch (error) {
            console.error('AJAX Error:', error);
            
            // Check if it's an authentication error
            if (error.message.includes('401') || error.message.includes('Unauthorized')) {
                console.warn('Authentication required, redirecting to login');
                window.location.href = '/iassess/auth/login';
                return;
            }
            
            SafeNotification.show('Network error occurred. Please try again.', 'error');
            throw error;
        }
    }
};

/**
 * Safe dropdown management
 */
const SafeDropdown = {
    /**
     * Setup dropdown with safe click outside handling
     */
    setup: function(dropdownSelector, closeCallback) {
        document.addEventListener('click', function(event) {
            const dropdown = SafeDOM.querySelector(dropdownSelector);
            if (!SafeDOM.contains(dropdown, event.target)) {
                if (typeof closeCallback === 'function') {
                    closeCallback();
                }
            }
        });
    },

    /**
     * Close notification dropdown safely
     */
    closeNotificationDropdown: function() {
        const menu = SafeDOM.getElementById('notificationDropdownMenu');
        SafeDOM.setStyle(menu, 'display', 'none');
    },

    /**
     * Close profile dropdown safely
     */
    closeProfileDropdown: function() {
        const dropdown = SafeDOM.querySelector('.profile-dropdown');
        const menu = SafeDOM.getElementById('profileDropdownMenu');
        
        SafeDOM.removeClass(dropdown, 'active');
        SafeDOM.removeClass(menu, 'show');
    }
};

// Global fetch interceptor for 401 errors
const originalFetch = window.fetch;
window.fetch = async function(...args) {
    try {
        const response = await originalFetch.apply(this, args);
        
        // Check for 401 errors
        if (response.status === 401) {
            console.warn('Authentication required, redirecting to login');
            window.location.href = '/iassess/auth/login';
            return response;
        }
        
        return response;
    } catch (error) {
        console.error('Fetch error:', error);
        throw error;
    }
};

// Initialize safe dropdown handlers when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Setup notification dropdown
    SafeDropdown.setup('.notification-dropdown', SafeDropdown.closeNotificationDropdown);
    
    // Setup profile dropdown
    SafeDropdown.setup('.profile-dropdown', SafeDropdown.closeProfileDropdown);
});

// Export for global use
window.SafeDOM = SafeDOM;
window.SafeNotification = SafeNotification;
window.SafeAjax = SafeAjax;
window.SafeDropdown = SafeDropdown; 