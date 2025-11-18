// Assessor Dashboard JavaScript
// Global variables
let currentSection = 'dashboard';
let currentTheme = 'light';
let userOnlineStatus = true;
let allowModalCloseOnOutsideClick = false;

// Header clock functionality
function updateHeaderClock() {
    const clock = document.getElementById('headerClock');
    const now = new Date();
    const timeString = now.toLocaleString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    });
    if (clock) clock.textContent = timeString;
}

// Section navigation
function showSection(sectionId) {
    // Hide all sections
    document.querySelectorAll('.content-section').forEach(function (section) {
        section.classList.remove('active');
        section.style.display = 'none';
    });
    
    // Show selected section
    const target = document.getElementById(sectionId);
    if (target) {
        target.classList.add('active');
        target.style.display = 'block';
    }
    
    // Update navigation active states
    document.querySelectorAll('.nav-link').forEach(function (link) {
        link.classList.remove('active');
    });
    
    // Set active navigation item
    document.querySelectorAll('.nav-link').forEach(function (link) {
        if (link.getAttribute('onclick') && link.getAttribute('onclick').includes(sectionId)) {
            link.classList.add('active');
        }
    });
    
    currentSection = sectionId;
}

// Notification dropdown functionality
function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notificationDropdownMenu');
    const isVisible = dropdown.style.display === 'block';

    // Close all other dropdowns first
    document.querySelectorAll('.notification-dropdown-menu').forEach(menu => {
        menu.style.display = 'none';
    });

    dropdown.style.display = isVisible ? 'none' : 'block';

    if (!isVisible) {
        // Load notifications when opening
        loadNotifications();
    }
}

// Theme toggle functionality
function toggleTheme() {
    const body = document.body;
    const themeIcon = document.getElementById('themeIcon');

    if (currentTheme === 'light') {
        body.setAttribute('data-theme', 'dark');
        themeIcon.className = 'fas fa-sun';
        currentTheme = 'dark';
        localStorage.setItem('theme', 'dark');
    } else {
        body.removeAttribute('data-theme');
        themeIcon.className = 'fas fa-moon';
        currentTheme = 'light';
        localStorage.setItem('theme', 'light');
    }
}

function loadNotifications() {
    const notificationList = document.getElementById('notificationList');
    // For now, we'll use static content, but this can be made dynamic
    // You can add API call here to fetch real notifications
}

function markAllAsRead() {
    const unreadItems = document.querySelectorAll('.notification-item.unread');
    unreadItems.forEach(item => {
        item.classList.remove('unread');
    });

    // Update notification count
    const badge = document.getElementById('notificationCount');
    badge.textContent = '0';
    badge.style.display = 'none';
}

function viewAllNotifications() {
    // Close dropdown
    document.getElementById('notificationDropdownMenu').style.display = 'none';

    // Show notifications section
    showSection('notifications-section');

    loadNotifications();
    // Optionally, you can mark all as read when viewing
    markAllAsRead();
}

// Close notification dropdown when clicking outside
document.addEventListener('click', function (event) {
    const dropdown = document.querySelector('.notification-dropdown');
    if (dropdown && !dropdown.contains(event.target)) {
        const notificationMenu = document.getElementById('notificationDropdownMenu');
        if (notificationMenu) {
            notificationMenu.style.display = 'none';
        }
    }
});

// User status management
function updateUserStatus() {
    const statusElement = document.getElementById('userStatus');
    if (statusElement) {
        // Simulate online/offline status based on activity
        const isActive = document.visibilityState === 'visible';
        statusElement.className = `user-status ${isActive ? 'online' : 'offline'}`;
        userOnlineStatus = isActive;
    }
}

// Enhanced notification system
function showAdvancedNotification(title, message, type = 'info', duration = 5000) {
    const notificationCenter = document.getElementById('notificationCenter');

    const notification = document.createElement('div');
    notification.className = 'advanced-notification';

    const icon = getNotificationIcon(type);
    notification.innerHTML = `
        <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <i class="fas ${icon}" style="color: ${getNotificationColor(type)}; font-size: 1.2rem; margin-top: 0.1rem;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem;">${title}</div>
                <div style="font-size: 0.85rem; opacity: 0.8;">${message}</div>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" style="
                background: none; border: none; color: var(--text-secondary); 
                cursor: pointer; font-size: 1.1rem; padding: 0; width: 20px; height: 20px;
                display: flex; align-items: center; justify-content: center;
            ">×</button>
        </div>
    `;

    notificationCenter.appendChild(notification);

    // Trigger animation
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);

    // Auto-remove
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 400);
    }, duration);
}

// Profile dropdown functions
function toggleProfileDropdown() {
    const dropdown = document.querySelector('.profile-dropdown');
    const menu = document.getElementById('profileDropdownMenu');

    dropdown.classList.toggle('active');
    menu.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function (event) {
    const dropdown = document.querySelector('.profile-dropdown');
    if (dropdown && !dropdown.contains(event.target)) {
        dropdown.classList.remove('active');
        const profileMenu = document.getElementById('profileDropdownMenu');
        if (profileMenu) {
            profileMenu.classList.remove('show');
        }
    }
});

function showHelp() {
    showAdvancedNotification(
        'Help & Support',
        'Contact our support team at support@iassess.com or call (02) 123-4567',
        'info'
    );
}

// Logout function
function logout() {
    showAdvancedNotification('Logging out...', 'Please wait while we securely log you out.', 'info', 2000);

    // Clear local storage data
    localStorage.removeItem('theme');
    localStorage.removeItem('userPreferences');

    // Clear session storage
    sessionStorage.clear();

    // Redirect to logout endpoint after brief delay
    setTimeout(() => {
        const root = (window.baseUrl || window.__APP_BASE__ || '').replace(/\/?$/, '/');
        window.location.href = root + 'auth/logout';
    }, 500);
}

// Modal functions
function openModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        modalElement.style.display = 'block';
        document.body.style.overflow = 'hidden';
        
        // Auto-fill user data when opening profile edit modal
        if (modalId === 'profileEditModal') {
            loadProfileData();
        }
    } else {
        console.warn(`Modal with ID '${modalId}' not found in the DOM`);
        // Show a notification instead
        showAdvancedNotification('Modal Error', `Modal '${modalId}' is not available yet.`, 'warning');
    }
}

function closeModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        modalElement.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Simple modal close behavior - prevent closing when clicking outside
window.onclick = function (event) {
    if (event.target.classList.contains('modal')) {
        if (allowModalCloseOnOutsideClick) {
            // Allow closing when clicking outside
            event.target.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        // If allowModalCloseOnOutsideClick is false, do nothing (modal stays open)
    }
}

// Utility function to toggle modal close behavior
function toggleModalCloseOnOutsideClick(enabled = null) {
    if (enabled === null) {
        // Toggle current state
        allowModalCloseOnOutsideClick = !allowModalCloseOnOutsideClick;
    } else {
        // Set specific state
        allowModalCloseOnOutsideClick = enabled;
    }

    const status = allowModalCloseOnOutsideClick ? 'enabled' : 'disabled';
    console.log(`Modal outside click closing is now ${status}`);

    return allowModalCloseOnOutsideClick;
}

// Loading state management
function setLoading(elementId, isLoading) {
    const loadingElement = document.getElementById(elementId + 'Loading');
    if (loadingElement) {
        loadingElement.style.display = isLoading ? 'block' : 'none';
    }
}

// Global loading overlay
function showLoading() {
    const loadingElement = document.getElementById('loadingOverlay');
    if (loadingElement) {
        loadingElement.style.display = 'flex';
    }
}

function hideLoading() {
    const loadingElement = document.getElementById('loadingOverlay');
    if (loadingElement) {
        loadingElement.style.display = 'none';
    }
}

// Notification utility functions
function getNotificationIcon(type) {
    switch (type) {
        case 'success':
            return 'fa-check-circle';
        case 'error':
            return 'fa-exclamation-circle';
        case 'warning':
            return 'fa-exclamation-triangle';
        case 'info':
            return 'fa-info-circle';
        default:
            return 'fa-bell';
    }
}

function getNotificationColor(type) {
    switch (type) {
        case 'success':
            return '#28a745';
        case 'error':
            return '#dc3545';
        case 'warning':
            return '#ffc107';
        case 'info':
            return '#17a2b8';
        default:
            return '#6c757d';
    }
}

// Transaction Management Functions
function viewTransaction(transactionCode) {
    showAdvancedNotification('View Transaction', `Opening transaction ${transactionCode}...`, 'info');
    // Add your transaction view logic here
}

function completeTransaction(transactionCode) {
    if (confirm(`Are you sure you want to complete transaction ${transactionCode}?`)) {
        showAdvancedNotification('Success', `Transaction ${transactionCode} completed successfully!`, 'success');
        // Add your completion logic here
    }
}

function editTransaction(transactionCode) {
    showAdvancedNotification('Edit Transaction', `Editing transaction ${transactionCode}...`, 'info');
    // Add your edit logic here
}

// Appointment Management Functions
function switchView(viewType) {
    const listView = document.getElementById('listView');
    const calendarView = document.getElementById('calendarView');
    const buttons = document.querySelectorAll('.view-toggle .btn');
    
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    if (viewType === 'calendar') {
        listView.style.display = 'none';
        calendarView.style.display = 'block';
        generateCalendar();
    } else {
        calendarView.style.display = 'none';
        listView.style.display = 'block';
    }
}

function generateCalendar() {
    const calendarGrid = document.getElementById('calendarGrid');
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth();
    const currentYear = currentDate.getFullYear();
    
    // Update month display
    document.getElementById('currentMonth').textContent = 
        currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    
    // Generate calendar days
    const firstDay = new Date(currentYear, currentMonth, 1);
    const lastDay = new Date(currentYear, currentMonth + 1, 0);
    const startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());
    
    let calendarHTML = '';
    
    for (let i = 0; i < 42; i++) {
        const date = new Date(startDate);
        date.setDate(startDate.getDate() + i);
        
        const isCurrentMonth = date.getMonth() === currentMonth;
        const isToday = date.toDateString() === new Date().toDateString();
        const hasAppointment = Math.random() > 0.7; // Simulate appointments
        
        let dayClass = 'calendar-day';
        if (!isCurrentMonth) dayClass += ' text-muted';
        if (isToday) dayClass += ' today';
        if (hasAppointment) dayClass += ' has-appointment';
        
        calendarHTML += `
            <div class="${dayClass}" onclick="selectDate('${date.toISOString()}')">
                <div class="day-number">${date.getDate()}</div>
                ${hasAppointment ? '<div class="appointment-indicator"></div>' : ''}
            </div>
        `;
    }
    
    calendarGrid.innerHTML = calendarHTML;
}

function selectDate(dateString) {
    const date = new Date(dateString);
    showAdvancedNotification('Date Selected', `Selected ${date.toLocaleDateString()}`, 'info');
    // Add your date selection logic here
}

function previousMonth() {
    // Add previous month logic
    generateCalendar();
}

function nextMonth() {
    // Add next month logic
    generateCalendar();
}

function viewAppointment(appointmentId) {
    showAdvancedNotification('View Appointment', `Opening appointment ${appointmentId}...`, 'info');
    // Add your appointment view logic here
}

function confirmAppointment(appointmentId) {
    if (confirm('Are you sure you want to confirm this appointment?')) {
        showAdvancedNotification('Success', 'Appointment confirmed successfully!', 'success');
        // Add your confirmation logic here
    }
}

function cancelAppointment(appointmentId) {
    if (confirm('Are you sure you want to cancel this appointment?')) {
        showAdvancedNotification('Warning', 'Appointment cancelled!', 'warning');
        // Add your cancellation logic here
    }
}

// Document Management Functions
function previewDocument(documentId) {
    showAdvancedNotification('Preview Document', `Opening document ${documentId}...`, 'info');
    // Add your document preview logic here
}

function verifyDocument(documentId) {
    if (confirm('Are you sure you want to verify this document?')) {
        showAdvancedNotification('Success', 'Document verified successfully!', 'success');
        // Add your verification logic here
    }
}

function rejectDocument(documentId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        showAdvancedNotification('Warning', `Document rejected: ${reason}`, 'warning');
        // Add your rejection logic here
    }
}

function downloadDocument(documentId) {
    showAdvancedNotification('Download', `Downloading document ${documentId}...`, 'info');
    // Add your download logic here
}

function bulkVerify() {
    const selectedDocs = document.querySelectorAll('.document-card input[type="checkbox"]:checked');
    if (selectedDocs.length === 0) {
        showAdvancedNotification('Info', 'Please select documents to verify', 'info');
        return;
    }
    
    if (confirm(`Are you sure you want to verify ${selectedDocs.length} documents?`)) {
        showAdvancedNotification('Success', `${selectedDocs.length} documents verified successfully!`, 'success');
        // Add your bulk verification logic here
    }
}

// Assessment Management Functions
function viewAssessment(assessmentCode) {
    showAdvancedNotification('View Assessment', `Opening assessment ${assessmentCode}...`, 'info');
    // Add your assessment view logic here
}

function editAssessment(assessmentCode) {
    showAdvancedNotification('Edit Assessment', `Editing assessment ${assessmentCode}...`, 'info');
    // Add your edit logic here
}

function downloadAssessment(assessmentCode) {
    showAdvancedNotification('Download', `Downloading assessment ${assessmentCode}...`, 'info');
    // Add your download logic here
}

function exportAssessments() {
    showAdvancedNotification('Export', 'Exporting assessments...', 'info');
    // Add your export logic here
}

// Tax Mapping Function
function openTaxMapping() {
    // Navigate to tax mapping page
    window.location.href = '/iassess/tax-mapping';
}

// Initialize application when page loads
document.addEventListener('DOMContentLoaded', function () {
    // Set theme from localStorage
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
        currentTheme = 'dark';
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.className = 'fas fa-sun';
        }
    }
    
    // Start real-time updates
    updateHeaderClock();
    setInterval(updateHeaderClock, 1000);
    setInterval(updateUserStatus, 30000);
    
    // Initialize calendar if appointments section is active
    if (currentSection === 'appointments-section') {
        generateCalendar();
    }
});

// Profile modal functions
function loadProfileData() {
    showLoading();

    fetch('/assessor/user-data', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => {
            hideLoading();

            if (data.success && data.data) {
                const userData = data.data;
                
                // Populate profile edit form fields
                const firstNameField = document.getElementById('modalFirstName');
                const lastNameField = document.getElementById('modalLastName');
                const emailField = document.getElementById('modalEmail');
                const phoneField = document.getElementById('modalPhone');
                const addressField = document.getElementById('modalAddress');
                const profilePicturePreview = document.getElementById('profilePicturePreview');
                const profilePicturePlaceholder = document.getElementById('profilePicturePlaceholder');

                if (firstNameField && userData.firstname) {
                    firstNameField.value = userData.firstname;
                }
                
                if (lastNameField && userData.lastname) {
                    lastNameField.value = userData.lastname;
                }

                if (emailField && userData.email) {
                    emailField.value = userData.email;
                }

                if (phoneField && userData.phone) {
                    phoneField.value = userData.phone;
                }

                if (addressField && userData.address) {
                    addressField.value = userData.address;
                }

                // Handle profile picture
                if (userData.profile_picture) {
                    profilePicturePreview.src = userData.profile_picture;
                    profilePicturePreview.style.display = 'block';
                    profilePicturePlaceholder.style.display = 'none';
                    document.getElementById('removePictureBtn').style.display = 'inline-block';
                } else {
                    profilePicturePreview.style.display = 'none';
                    profilePicturePlaceholder.style.display = 'flex';
                    document.getElementById('removePictureBtn').style.display = 'none';
                }

                // Set up profile picture upload handler
                const profilePictureInput = document.getElementById('profilePictureInput');
                if (profilePictureInput) {
                    profilePictureInput.onchange = function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                profilePicturePreview.src = e.target.result;
                                profilePicturePreview.style.display = 'block';
                                profilePicturePlaceholder.style.display = 'none';
                                document.getElementById('removePictureBtn').style.display = 'inline-block';
                            };
                            reader.readAsDataURL(file);
                        }
                    };
                }
            } else {
                showAdvancedNotification('Profile Load Error',
                    'Unable to load your profile information. Please try again.',
                    'warning');
            }
        })
        .catch(error => {
            hideLoading();
            showAdvancedNotification('Profile Load Error',
                'Failed to load your profile information. Please try again.',
                'error');
        });
}

function saveProfileModal() {
    const firstName = document.getElementById('modalFirstName').value.trim();
    const lastName = document.getElementById('modalLastName').value.trim();
    const email = document.getElementById('modalEmail').value.trim();
    const phone = document.getElementById('modalPhone').value.trim();
    const address = document.getElementById('modalAddress').value.trim();

    if (!firstName || !lastName || !email) {
        showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'error');
        return;
    }

    const profileData = {
        firstname: firstName,
        lastname: lastName,
        email: email,
        phone: phone,
        address: address
    };

    showLoading();

    fetch('/assessor/profile/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(profileData)
    })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showAdvancedNotification('Success', 'Profile updated successfully', 'success');
                closeModal('profileEditModal');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showAdvancedNotification('Error', data.message || 'Failed to update profile', 'error');
            }
        })
        .catch(error => {
            hideLoading();
            showAdvancedNotification('Error', 'Failed to update profile', 'error');
        });
}

function removeProfilePicture() {
    const profilePicturePreview = document.getElementById('profilePicturePreview');
    const profilePicturePlaceholder = document.getElementById('profilePicturePlaceholder');
    const profilePictureInput = document.getElementById('profilePictureInput');
    const removePictureBtn = document.getElementById('removePictureBtn');

    // Reset the file input
    if (profilePictureInput) {
        profilePictureInput.value = '';
    }

    // Hide preview and show placeholder
    profilePicturePreview.style.display = 'none';
    profilePicturePlaceholder.style.display = 'flex';
    removePictureBtn.style.display = 'none';
}