<script>
    // Global variables
    let currentSection = 'dashboard';
    let selectedFiles = [];
    let currentTheme = 'light';
    let userOnlineStatus = true;
    let allowModalCloseOnOutsideClick = false; // Control modal close behavior

    // Silence verbose console logs in production (keep errors visible)
    // Toggle window.DEBUG_LOG = true in dev to re-enable logs.
    (function() {
        try {
            if (!window.DEBUG_LOG) {
                const noop = function() {};
                console.log = noop;
                console.info = noop;
                console.debug = noop;
                console.warn = noop;
            }
        } catch (e) {
            /* no-op */
        }
    })();

    // Update Transactions Display
    function updateTransactionsDisplay(transactions) {
        // This function would update the transactions section
        // For now, we'll just reload the page to reflect changes
        window.location.reload();
    }

    // Load Transactions List
    function loadTransactions() {
        fetch('<?= base_url('owner/transactions') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    // Update transactions display
                    updateTransactionsDisplay(data.data);
                }
            })
            .catch(error => {
                showAdvancedNotification('Error', 'Failed to load transactions', 'error', 5000);
            });
    }


    // Theme toggle functionality (updated to use consistent system)
    function toggleTheme() {
        const currentTheme = getCurrentTheme();
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applyTheme(newTheme);

        // Update the icon and global variable for compatibility
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }

        // Update global variable for compatibility
        currentTheme = newTheme;
        localStorage.setItem('theme', newTheme);
    }

    // Notifications removed: stub functions as no-ops to avoid errors
    function toggleNotificationDropdown() {
        /* no-op */
    }

    function loadNotifications() {
        /* no-op */
    }

    function markAllAsRead() {
        /* no-op */
    }

    function viewAllNotifications() {
        /* no-op */
    }

    // Enhanced clock update with calendar refresh
    function updateHeaderClockWithCalendar() {
        updateHeaderClock();
    }

    // Real-time header clock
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

        if (clock) {
            clock.textContent = timeString;
        }
    }

    // Initialize header clock on page load and update every second
    document.addEventListener('DOMContentLoaded', function() {
        updateHeaderClock();
        setInterval(updateHeaderClock, 1000);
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

    function getNotificationColor(type) {
        switch (type) {
            case 'success':
                return '#28a745';
            case 'error':
                return '#dc3545';
            case 'info':
                return '#17a2b8';
            case 'warning':
                return '#ffc107';
            default:
                return '#007bff';
        }
    }
    // Profile dropdown functions
    function toggleProfileDropdown() {
        const dropdown = document.querySelector('.profile-dropdown');
        const menu = document.getElementById('profileDropdownMenu');

        dropdown.classList.toggle('active');
        menu.classList.toggle('show');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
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

    // Logout function with confirmation modal
    function logout() {
        openModal('logoutConfirmModal');

        // Attach one-time confirm handler
        const confirmBtn = document.getElementById('confirmLogoutBtn');
        if (confirmBtn) {
            const handler = function() {
                // Feedback
                showAdvancedNotification('Logging out...', 'Please wait while we securely log you out.', 'info', 1500);

                // Clear client-side state
                try {
                    localStorage.removeItem('theme');
                } catch (e) {}
                try {
                    localStorage.removeItem('userPreferences');
                } catch (e) {}
                try {
                    sessionStorage.clear();
                } catch (e) {}

                // Close modal to avoid UI clash
                closeModal('logoutConfirmModal');

                // Redirect to Auth controller logout
                window.location.href = '<?= base_url('auth/logout') ?>';

                // Cleanup listener
                confirmBtn.removeEventListener('click', handler);
            };
            // Ensure no duplicate listeners
            confirmBtn.replaceWith(confirmBtn.cloneNode(true));
            const newConfirmBtn = document.getElementById('confirmLogoutBtn');
            newConfirmBtn.addEventListener('click', handler, {
                once: true
            });
        }
    }


    // Modal functions
    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
        document.body.style.overflow = 'hidden';

        // Auto-fill user data when opening transaction modal
        if (modalId === 'newTransactionModal') {
            loadAndFillUserData();
        }

        // Auto-fill user data when opening profile edit modal
        if (modalId === 'profileEditModal') {
            loadProfileData();
        }
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
        document.body.style.overflow = 'auto';

        // Reset forms when closing modals
        if (modalId === 'newTransactionModal') {
            resetTransactionModal();
        }
    }

    // Simple modal close behavior - prevent closing when clicking outside
    window.onclick = function(event) {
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
        // Modal outside click status updated - debug info removed for production

        return allowModalCloseOnOutsideClick;
    }

    // Auto-fill requestor information
    function autoFillRequestorInfo() {
        showLoading();

        fetch('<?= base_url('owner/user-data') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    const userData = data.data;
                    document.querySelector('[name="requestor_name"]').value = userData.full_name || '';
                    document.querySelector('[name="contact_number"]').value = userData.phone || '';
                    document.querySelector('[name="requestor_address"]').value = userData.address || '';
                    document.querySelector('[name="email_address"]').value = userData.email || '';

                    showAdvancedNotification('Auto-fill Complete', 'Your information has been filled automatically', 'success');
                } else {
                    showAdvancedNotification('Auto-fill Failed', 'Unable to load your information. Please fill manually.', 'warning');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Auto-fill Error', 'Failed to load your information. Please fill manually.', 'error');
            });
    }
    // Function to load and auto-fill user data in transaction form

    function loadAndFillUserData() {
        showLoading();

        fetch('<?= base_url('owner/user-data') ?>', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success && data.data) {
                    const userData = data.data;
                    let filledFields = [];

                    // Auto-fill requestor information with user data
                    const requestorNameField = document.getElementById('modalRequestorName');
                    const emailField = document.getElementById('modalEmailAddress');
                    const phoneField = document.getElementById('modalContactNumber');
                    const addressField = document.getElementById('modalRequestorAddress');

                    if (requestorNameField && userData.full_name) {
                        requestorNameField.value = userData.full_name;
                        filledFields.push('Name');
                    }

                    if (emailField && userData.email) {
                        emailField.value = userData.email;
                        filledFields.push('Email');
                    }

                    if (phoneField && userData.phone) {
                        phoneField.value = userData.phone;
                        filledFields.push('Phone');
                    }

                    if (addressField && userData.address) {
                        addressField.value = userData.address;
                        filledFields.push('Address');
                    }

                    if (filledFields.length > 0) {
                        showAdvancedNotification('Auto-fill Complete',
                            `Filled: ${filledFields.join(', ')}`,
                            'success');
                    }

                    // User data auto-filled successfully - notification already shown above
                } else {
                    showAdvancedNotification('Auto-fill Failed',
                        'Unable to load your information. Please fill manually.',
                        'warning');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Auto-fill Error',
                    'Failed to load your information. Please fill manually.',
                    'error');
            });
    }

    // Function to load user data for profile edit modal
    function loadProfileData() {
        showLoading();

        fetch('<?= base_url('owner/user-data') ?>', {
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

    // Function to remove profile picture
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

    function showTransactionModal() {
        document.getElementById('newTransactionModal').style.display = 'flex';
        resetTransactionModal();
    }

    function closeTransactionModal() {
        document.getElementById('newTransactionModal').style.display = 'none';
        resetTransactionModal();
    }



    // ================================
    // TRANSACTIONS JAVASCRIPT FUNCTIONS
    // ================================

    // Transaction filtering (unified for both table and grid views)
    function filterTransactions(statusShortcut = null) {
        const searchText = document.getElementById('transactionSearch')?.value?.toLowerCase() || '';
        const statusFilter = document.getElementById('transactionStatusFilter')?.value || '';
        const typeFilter = document.getElementById('transactionTypeFilter')?.value || '';
        const priorityFilter = document.getElementById('transactionPriorityFilter')?.value || '';

        const effectiveStatus = statusShortcut || statusFilter;

        // Filter table rows (list view)
        document.querySelectorAll('#transactionsTable tbody tr').forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowType = row.getAttribute('data-type');
            const rowPriority = row.getAttribute('data-priority');

            const matchesStatus = !effectiveStatus || rowStatus === effectiveStatus;
            const matchesType = !typeFilter || rowType === typeFilter;
            const matchesPriority = !priorityFilter || rowPriority === priorityFilter;
            const matchesSearch = !searchText || row.textContent.toLowerCase().includes(searchText);

            row.style.display = (matchesStatus && matchesType && matchesPriority && matchesSearch) ? '' : 'none';
        });

        // Filter grid view cards
        document.querySelectorAll('.transaction-grid-card').forEach(card => {
            const cardStatus = card.getAttribute('data-status');
            const cardType = card.getAttribute('data-type');
            const cardPriority = card.getAttribute('data-priority');

            const matchesStatus = !effectiveStatus || cardStatus === effectiveStatus;
            const matchesType = !typeFilter || cardType === typeFilter;
            const matchesPriority = !priorityFilter || cardPriority === priorityFilter;
            const matchesSearch = !searchText || card.textContent.toLowerCase().includes(searchText);

            card.style.display = (matchesStatus && matchesType && matchesPriority && matchesSearch) ? '' : 'none';
        });
    }

    // Update transaction stats when filtering
    function updateTransactionStats() {
        const visibleCards = document.querySelectorAll('.transaction-card[style=""], .transaction-card:not([style])');
        const statCards = document.querySelectorAll('.stat-card');

        let pending = 0,
            processing = 0,
            completed = 0,
            total = 0;

        visibleCards.forEach(card => {
            const status = card.getAttribute('data-status');
            total++;
            if (status === 'pending') pending++;
            else if (status === 'processing') processing++;
            else if (status === 'completed') completed++;
        });

        // Update stat numbers (if stat cards exist)
        const pendingStat = document.querySelector('.stat-pending .stat-number');
        const processingStat = document.querySelector('.stat-processing .stat-number');
        const completedStat = document.querySelector('.stat-completed .stat-number');
        const totalStat = document.querySelector('.stat-total .stat-number');

        if (pendingStat) pendingStat.textContent = pending;
        if (processingStat) processingStat.textContent = processing;
        if (completedStat) completedStat.textContent = completed;
        if (totalStat) totalStat.textContent = total;
    }

    // Enhanced transaction view with modern modal content
    function displayTransactionDetails(transaction) {
        const content = document.getElementById('transactionViewContent');
        if (!content) return;

        const statusBadge = getStatusBadge(transaction.status);
        const priorityBadge = getPriorityBadge(transaction.priority);

        const transactionInfo = `
            <div class="transaction-detail-card">
                <div class="detail-card-header">
                    <div class="transaction-code-large">#${transaction.transaction_code}</div>
                    <div class="detail-badges">
                        ${statusBadge}
                        ${priorityBadge}
                    </div>
                </div>
                <div class="detail-card-content">
                    <div class="detail-row">
                        <span class="detail-label"><i class="fas fa-tag"></i> Type:</span>
                        <span class="detail-value">${transaction.transaction_type}</span>
                    </div>
                    ${transaction.sub_type ? `
                    <div class="detail-row">
                        <span class="detail-label"><i class="fas fa-layer-group"></i> Sub-Type:</span>
                        <span class="detail-value">${transaction.sub_type}</span>
                    </div>
                    ` : ''}
                    <div class="detail-row">
                        <span class="detail-label"><i class="fas fa-calendar-plus"></i> Created:</span>
                        <span class="detail-value">${transaction.created_at ? new Date(transaction.created_at).toLocaleDateString() : 'N/A'}</span>
                    </div>
                    ${transaction.purpose ? `
                    <div class="detail-row full-width">
                        <span class="detail-label"><i class="fas fa-align-left"></i> Purpose:</span>
                        <span class="detail-value">${transaction.purpose}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        `;

        const propertyInfo = `
            <div class="transaction-detail-card">
                <div class="detail-card-header">
                    <h5><i class="fas fa-home"></i> Property Information</h5>
                </div>
                <div class="detail-card-content">
                    <div class="detail-row">
                        <span class="detail-label">Tax Declaration No:</span>
                        <span class="detail-value">${transaction.tax_declaration_no || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Title Number:</span>
                        <span class="detail-value">${transaction.title_number || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value">${transaction.street || 'N/A'}, ${transaction.barangay || 'N/A'}</span>
                    </div>
                    ${transaction.unit_no || transaction.lot_no || transaction.block_no ? `
                    <div class="detail-row">
                        <span class="detail-label">Unit/Lot/Block:</span>
                        <span class="detail-value">${transaction.unit_no || 'N/A'} / ${transaction.lot_no || 'N/A'} / ${transaction.block_no || 'N/A'}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        `;

        const requestorInfo = `
            <div class="transaction-detail-card">
                <div class="detail-card-header">
                    <h5><i class="fas fa-user"></i> Requestor Information</h5>
                </div>
                <div class="detail-card-content">
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">${transaction.requestor_name || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Contact:</span>
                        <span class="detail-value">${transaction.contact_number || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">${transaction.email_address || 'N/A'}</span>
                    </div>
                    ${transaction.requestor_address ? `
                    <div class="detail-row full-width">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value">${transaction.requestor_address}</span>
                    </div>
                    ` : ''}
                    ${transaction.relationship ? `
                    <div class="detail-row">
                        <span class="detail-label">Relationship:</span>
                        <span class="detail-value">${transaction.relationship}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        `;

        let additionalDetails = '';
        if (transaction.requirements || transaction.remarks) {
            additionalDetails = `
                <div class="transaction-detail-card">
                    <div class="detail-card-header">
                        <h5><i class="fas fa-clipboard-list"></i> Additional Details</h5>
                    </div>
                    <div class="detail-card-content">
                        ${transaction.requirements ? `
                        <div class="detail-row full-width">
                            <span class="detail-label">Requirements:</span>
                            <span class="detail-value">${transaction.requirements}</span>
                        </div>
                        ` : ''}
                        ${transaction.remarks ? `
                        <div class="detail-row full-width">
                            <span class="detail-label">Remarks:</span>
                            <span class="detail-value">${transaction.remarks}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            `;
        }

        content.innerHTML = `
            <div class="transaction-details-grid">
                ${transactionInfo}
                ${propertyInfo}
                ${requestorInfo}
                ${additionalDetails}
            </div>
        `;
    }

    // Enhanced status badge function
    function getStatusBadge(status) {
        const statusClasses = {
            'pending': 'status-pending',
            'processing': 'status-processing',
            'completed': 'status-completed',
            'cancelled': 'status-cancelled',
            'rejected': 'status-rejected'
        };

        const statusIcons = {
            'pending': 'clock',
            'processing': 'spinner',
            'completed': 'check-circle',
            'cancelled': 'times-circle',
            'rejected': 'exclamation-triangle'
        };

        const className = statusClasses[status] || 'status-pending';
        const icon = statusIcons[status] || 'clock';
        const text = status ? status.charAt(0).toUpperCase() + status.slice(1) : 'N/A';

        return `<span class="status-badge ${className}"><i class="fas fa-${icon}"></i> ${text}</span>`;
    }

    // Enhanced priority badge function
    function getPriorityBadge(priority) {
        const priorityClasses = {
            'normal': 'priority-normal',
            'high': 'priority-high',
            'urgent': 'priority-urgent'
        };

        const priorityIcons = {
            'normal': 'minus',
            'high': 'arrow-up',
            'urgent': 'exclamation'
        };

        const className = priorityClasses[priority] || 'priority-normal';
        const icon = priorityIcons[priority] || 'minus';
        const text = priority ? priority.charAt(0).toUpperCase() + priority.slice(1) : 'Normal';

        return `<span class="priority-badge ${className}"><i class="fas fa-${icon}"></i> ${text}</span>`;
    }

    // Initialize transaction filtering on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Set up transaction search with debouncing
        const transactionSearch = document.getElementById('transactionSearch');
        if (transactionSearch) {
            let searchTimeout;
            transactionSearch.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filterTransactions();
                }, 300);
            });
        }

        // Update stats initially
        updateTransactionStats();
    });

    // ================================
    // ENHANCED PROFILE & NOTIFICATION FUNCTIONS  
    // ================================

    // Enhanced Profile Functions
    function openProfileModal() {
        showAdvancedNotification('Profile Settings', 'Profile edit functionality coming soon!', 'info');
        closeProfileDropdown();
    }

    function openSettingsModal() {
        showAdvancedNotification('Settings', 'User settings panel coming soon!', 'info');
        closeProfileDropdown();
    }

    function showActivity() {
        showAdvancedNotification('Activity Log', 'Activity tracking feature coming soon!', 'info');
        closeProfileDropdown();
    }

    function showFeedback() {
        showAdvancedNotification('Feedback', 'Feedback form coming soon!', 'info');
        closeProfileDropdown();
    }

    function closeProfileDropdown() {
        const dropdown = document.querySelector('.profile-dropdown');
        const menu = document.getElementById('profileDropdownMenu');

        if (dropdown) dropdown.classList.remove('active');
        if (menu) menu.classList.remove('show');
    }

    // Enhanced Profile Dropdown Toggle
    function toggleProfileDropdown() {
        const dropdown = document.querySelector('.profile-dropdown');
        const menu = document.getElementById('profileDropdownMenu');

        if (dropdown && menu) {
            dropdown.classList.toggle('active');
            menu.classList.toggle('show');
        }
    }

    // Notification Panel Functions
    function showNotificationPanel() {
        const panel = document.getElementById('notificationPanel');
        const overlay = document.getElementById('notificationOverlay');

        if (panel && overlay) {
            panel.classList.add('open');
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        closeProfileDropdown();
    }

    function closeNotificationPanel() {
        const panel = document.getElementById('notificationPanel');
        const overlay = document.getElementById('notificationOverlay');

        if (panel && overlay) {
            panel.classList.remove('open');
            overlay.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    }

    function filterNotifications(type) {
        // Update active filter button
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');

        // Filter notification items
        const items = document.querySelectorAll('.notification-item');
        items.forEach(item => {
            const itemType = item.getAttribute('data-type');
            const isUnread = item.classList.contains('unread');

            let shouldShow = true;

            if (type === 'unread') {
                shouldShow = isUnread;
            } else if (type === 'important') {
                shouldShow = itemType === 'warning' || itemType === 'error';
            }
            // 'all' shows everything

            item.style.display = shouldShow ? 'flex' : 'none';
        });
    }

    function markAllNotificationsRead() {
        const unreadItems = document.querySelectorAll('.notification-item.unread');
        unreadItems.forEach(item => {
            item.classList.remove('unread');
        });

        // Update notification badge in profile dropdown
        const badge = document.querySelector('.item-badge');
        if (badge) {
            badge.textContent = '0';
            badge.style.display = 'none';
        }

        showAdvancedNotification('Success', 'All notifications marked as read', 'success', 2000);
    }

    function markNotificationRead(notificationId) {
        const item = document.querySelector(`[data-id="${notificationId}"]`);
        if (item) {
            item.classList.remove('unread');
        }
    }

    // Add click handlers for notification items
    function handleNotificationClick(notificationId) {
        markNotificationRead(notificationId);

        // Handle different notification types
        const item = document.querySelector(`[data-id="${notificationId}"]`);
        const type = item?.getAttribute('data-type');
        const title = item?.querySelector('.notification-title')?.textContent;

        switch (type) {
            case 'success':
                showAdvancedNotification('Notification', `Opening: ${title}`, 'success');
                break;
            case 'warning':
                showAdvancedNotification('Notification', `Reminder: ${title}`, 'warning');
                break;
            case 'error':
                showAdvancedNotification('Notification', `Action Required: ${title}`, 'error');
                break;
            default:
                showAdvancedNotification('Notification', `Info: ${title}`, 'info');
        }
    }

    // Enhanced sidebar navigation (remove active status indicators)
    function showSection(sectionName) {
        // Hide all sections
        document.querySelectorAll('.content-section').forEach(section => {
            section.classList.remove('active');
        });

        // Show selected section
        const targetSection = document.getElementById(sectionName);
        if (targetSection) {
            targetSection.classList.add('active');
            // Initialize section-specific functionality
            if (sectionName === 'reports-section') {
                // Initialize reports data when reports section is shown
                if (typeof window.refreshReports === 'function') {
                    setTimeout(() => {
                        window.refreshReports();
                    }, 100); // Small delay to ensure section is visible
                }
            } else if (sectionName === 'documents-section') {
                // Initialize documents data when documents section is shown
                if (typeof window.loadDocuments === 'function') {
                    setTimeout(() => {
                        window.loadDocuments();
                    }, 100);
                }
            } else if (sectionName === 'transactions-section') {
                // Initialize transactions data when transactions section is shown
                if (typeof window.loadTransactions === 'function') {
                    setTimeout(() => {
                        window.loadTransactions();
                    }, 100);
                }
            }
        }

        // Update navigation active states (clean without status indicators)
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        document.querySelectorAll('.bottom-nav-item').forEach(item => {
            item.classList.remove('active');
        });

        // Set active navigation item
        if (event && event.target) {
            event.target.classList.add('active');
        }

        // Close any open dropdowns
        closeProfileDropdown();
        closeNotificationPanel();

        currentSection = sectionName;

        // Navigation toast disabled per request to remove notifications on section change
        // showAdvancedNotification('Navigation', `Switched to ${sectionName.charAt(0).toUpperCase() + sectionName.slice(1)} section`, 'info', 1500);
    }

    // Initialize enhanced features on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Add click handlers to notification items
        document.querySelectorAll('.notification-item').forEach((item, index) => {
            item.addEventListener('click', function() {
                const id = this.getAttribute('data-id') || index + 1;
                handleNotificationClick(id);
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const notificationPanel = document.getElementById('notificationPanel');

            // Close profile dropdown if clicking outside
            if (profileDropdown && !profileDropdown.contains(event.target)) {
                closeProfileDropdown();
            }
        });

        // Handle escape key to close panels
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeProfileDropdown();
                closeNotificationPanel();
            }
        });

        // Update notification badge count
        const unreadCount = document.querySelectorAll('.notification-item.unread').length;
        const badge = document.querySelector('.item-badge');
        if (badge && unreadCount === 0) {
            badge.style.display = 'none';
        }

        // Enhanced profile and notification system initialized
    });

    // ================================
    // DOCUMENTS JAVASCRIPT FUNCTIONS
    // ================================
    let currentDocumentId = null;

    // Document upload function
    function submitDocument() {
        const docType = document.getElementById('docType').value;
        const docName = document.getElementById('docName').value.trim();
        const docFile = document.getElementById('docFile').files[0];
        const docNotes = document.getElementById('docNotes').value.trim();
        const relatedProperty = document.getElementById('relatedProperty').value;
        const isPublic = document.getElementById('isPublic').checked;
        const docConfirm = document.getElementById('docConfirm').checked;

        // Validation
        if (!docType || !docName || !docFile || !docConfirm) {
            showAdvancedNotification('Validation Error', 'Please fill all required fields and confirm document authenticity', 'error');
            return;
        }

        // File size validation (5MB)
        if (docFile.size > 5 * 1024 * 1024) {
            showAdvancedNotification('File Too Large', 'File size must be less than 5MB', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('document_type', docType);
        formData.append('document_name', docName);
        formData.append('document_file', docFile);
        formData.append('notes', docNotes);
        formData.append('property_id', relatedProperty);
        formData.append('is_public', isPublic ? '1' : '0');

        showLoading();

        fetch('<?= base_url('owner/documents/upload') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success || data.status === 'success') {
                    showAdvancedNotification('Success', 'Document uploaded successfully', 'success');
                    closeModal('uploadDocumentModal');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to upload document', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to upload document', 'error');
            });
    }

    // Document view function (delegates to new implementation; no legacy modal)
    function viewDocument(documentId) {
        try {
            if (window.ownerDocs && typeof window.ownerDocs.view === 'function') {
                return window.ownerDocs.view(documentId);
            }
        } catch (e) {
            /* no-op */
        }
        // Fallback: inline modal preview (no new tab)
        try {
            var modalEl = document.getElementById('documentDetailsModal');
            var container = document.getElementById('docPreviewContainer');
            var dlBtn = document.getElementById('docDownloadBtn');
            var openRaw = document.getElementById('docOpenRawBtn');
            var zoomInBtn = document.getElementById('zoomInBtn');
            var zoomOutBtn = document.getElementById('zoomOutBtn');
            var zoomResetBtn = document.getElementById('zoomResetBtn');
            var url = '<?= base_url('owner/documents/serve/') ?>' + documentId;

            if (container) {
                container.innerHTML = '<div class="text-center text-muted"><div class="spinner-border text-primary mb-2" role="status"></div><div>Loading preview...</div></div>';
                (function() {
                    var headCT = '';
                    fetch(url, {
                            method: 'HEAD',
                            credentials: 'include'
                        })
                        .then(function(hr) {
                            headCT = (hr.headers.get('Content-Type') || '').toLowerCase();
                        })
                        .catch(function() {
                            headCT = '';
                        })
                        .finally(function() {
                            if (headCT.indexOf('image/') === 0) {
                                container.innerHTML = '<img id="docPreviewImage" src="' + url + '" alt="preview" style="max-width:100%;max-height:100%;object-fit:contain;transform-origin:center center;">';
                                // show zoom controls for image
                                if (zoomInBtn && zoomOutBtn && zoomResetBtn) {
                                    var scale = 1;

                                    function applyScale() {
                                        var img = document.getElementById('docPreviewImage');
                                        if (img) img.style.transform = 'scale(' + scale + ')';
                                    }
                                    zoomInBtn.style.display = 'inline-block';
                                    zoomOutBtn.style.display = 'inline-block';
                                    zoomResetBtn.style.display = 'inline-block';
                                    zoomInBtn.onclick = function() {
                                        scale = Math.min(scale + 0.1, 5);
                                        applyScale();
                                    };
                                    zoomOutBtn.onclick = function() {
                                        scale = Math.max(scale - 0.1, 0.2);
                                        applyScale();
                                    };
                                    zoomResetBtn.onclick = function() {
                                        scale = 1;
                                        applyScale();
                                    };
                                }
                                return;
                            }
                            fetch(url, {
                                    credentials: 'include'
                                })
                                .then(function(r) {
                                    return r.blob();
                                })
                                .then(function(blob) {
                                    var objectUrl = URL.createObjectURL(blob);
                                    // keep a global ref for cleanup on modal close
                                    try {
                                        window.__docPreviewObjectURL = objectUrl;
                                    } catch (e) {
                                        /* no-op */ }
                                    // render PDF with object URL
                                    container.innerHTML = '<iframe id="docPreviewFrame" src="' + objectUrl + '#view=fitH" style="width:100%;height:520px;border:0;" allow="fullscreen"></iframe>';
                                    // Basic zoom controls via CSS zoom on iframe (browser-dependent)
                                    if (zoomInBtn && zoomOutBtn && zoomResetBtn) {
                                        var zoom = 1;

                                        function applyZoom() {
                                            var frame = document.getElementById('docPreviewFrame');
                                            if (frame) {
                                                frame.style.transform = 'scale(' + zoom + ')';
                                                frame.style.transformOrigin = '0 0';
                                                frame.style.width = (100 / zoom) + '%';
                                                frame.style.height = (520 / zoom) + 'px';
                                            }
                                        }
                                        zoomInBtn.style.display = 'inline-block';
                                        zoomOutBtn.style.display = 'inline-block';
                                        zoomResetBtn.style.display = 'inline-block';
                                        zoomInBtn.onclick = function() {
                                            zoom = Math.min(zoom + 0.1, 3);
                                            applyZoom();
                                        };
                                        zoomOutBtn.onclick = function() {
                                            zoom = Math.max(zoom - 0.1, 0.5);
                                            applyZoom();
                                        };
                                        zoomResetBtn.onclick = function() {
                                            zoom = 1;
                                            applyZoom();
                                        };
                                    }
                                })
                                .catch(function() {
                                    container.innerHTML = '<div class="text-center text-muted"><i class="fas fa-file fa-2x mb-2"></i><p>Preview not available. Use Download.</p></div>';
                                });
                        });
                })();
            }
            if (dlBtn) {
                dlBtn.onclick = function() {
                    try {
                        window.downloadDocument(documentId);
                    } catch (_) {
                        window.location.href = '<?= base_url('owner/documents/download/') ?>' + documentId;
                    }
                };
            }
            if (openRaw) {
                openRaw.href = url;
            }

            // Populate Info table from API to avoid empty details
            try {
                var metaUrl = '<?= base_url('owner/documents/view/') ?>' + documentId;
                fetch(metaUrl, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'include'
                    })
                    .then(function(r) {
                        return r && r.ok ? r.json() : null;
                    })
                    .then(function(res) {
                        if (!res) return;
                        var doc = res.data || res.document || null;
                        if (!doc && res.status === 'success' && res.data) {
                            doc = res.data;
                        }
                        var tbody = document.getElementById('docMetaTable');
                        if (doc && tbody) {
                            var name = doc.document_name || doc.original_filename || '';
                            var typeText = (doc.document_type || doc.file_type || '').toString().replace(/_/g, ' ');
                            var status = (doc.verification_status || 'pending').toLowerCase();
                            var badge = status === 'verified' ? 'success' : (status === 'rejected' ? 'danger' : 'secondary');
                            var uploadedAt = doc.updated_at || doc.created_at || '';
                            var size = doc.file_size ? Number(doc.file_size) : null;
                            var related = 'N/A';
                            if (doc.property_id) {
                                // Build property description from available data
                                var propertyParts = [];

                                // Add tax declaration number if available
                                if (doc.tax_declaration_no) {
                                    propertyParts.push('TD: ' + doc.tax_declaration_no);
                                }

                                // Add address components
                                var addressParts = [];
                                if (doc.unit_no) addressParts.push('Unit ' + doc.unit_no);
                                if (doc.lot_no) addressParts.push('Lot ' + doc.lot_no);
                                if (doc.block_no) addressParts.push('Block ' + doc.block_no);
                                if (doc.street) addressParts.push(doc.street);
                                if (doc.barangay) addressParts.push(doc.barangay);
                                if (doc.city_municipality) addressParts.push(doc.city_municipality);

                                if (addressParts.length > 0) {
                                    propertyParts.push(addressParts.join(', '));
                                }

                                // Add property classification if available
                                if (doc.property_classification) {
                                    propertyParts.push(doc.property_classification);
                                }

                                if (propertyParts.length > 0) {
                                    related = propertyParts.join(' • ');
                                } else {
                                    related = 'Property ID #' + doc.property_id;
                                }
                            }
                            tbody.innerHTML =
                                '<tr><th class="text-muted w-25">Name</th><td>' + escapeHtml(name) + '</td></tr>' +
                                '<tr><th class="text-muted">Type</th><td>' + escapeHtml(typeText) + '</td></tr>' +
                                '<tr><th class="text-muted">Status</th><td><span class="badge bg-' + badge + '">' + escapeHtml(status.toUpperCase()) + '</span></td></tr>' +
                                '<tr><th class="text-muted">Uploaded</th><td>' + escapeHtml(uploadedAt) + '</td></tr>' +
                                '<tr><th class="text-muted">File Size</th><td>' + (size !== null ? formatBytes(size) : 'N/A') + '</td></tr>' +
                                '<tr><th class="text-muted">Related Property</th><td>' + escapeHtml(related) + '</td></tr>';
                        }
                    })
                    .catch(function() {
                        /* no-op */
                    });
            } catch (e2) {
                /* no-op */
            }

            if (typeof bootstrap !== 'undefined' && bootstrap.Modal && modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        } catch (e) {
            /* no-op */
        }
    }

    // Document edit function
    function editDocument(documentId) {
        if (!documentId) {
            showAdvancedNotification('Error', 'Invalid document ID', 'error');
            return;
        }

        showLoading();

        fetch(`<?= base_url('owner/documents/view/') ?>${documentId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.status === 'success' && data.data) {
                    const doc = data.data;
                    document.getElementById('editDocumentId').value = doc.id;
                    document.getElementById('editDocType').value = doc.document_type;
                    document.getElementById('editDocName').value = doc.document_name;
                    document.getElementById('editDocNotes').value = doc.notes || '';
                    document.getElementById('editIsPublic').checked = doc.is_public === '1';
                    document.getElementById('editRelatedProperty').value = doc.property_id || '';

                    openModal('editDocumentModal');
                } else {
                    showAdvancedNotification('Error', 'Failed to load document for editing', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to load document for editing', 'error');
            });
    }

    // Save document edit
    function saveDocumentEdit() {
        const documentId = document.getElementById('editDocumentId').value;
        const docName = document.getElementById('editDocName').value.trim();
        const docType = document.getElementById('editDocType').value;

        if (!docName || !docType) {
            showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('document_name', docName);
        formData.append('document_type', docType);
        formData.append('notes', document.getElementById('editDocNotes').value.trim());
        formData.append('property_id', document.getElementById('editRelatedProperty').value);
        formData.append('is_public', document.getElementById('editIsPublic').checked ? '1' : '0');

        const newFile = document.getElementById('editDocFile').files[0];
        if (newFile) {
            formData.append('document_file', newFile);
        }

        showLoading();

        fetch(`<?= base_url('owner/documents/update/') ?>${documentId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success || data.status === 'success') {
                    showAdvancedNotification('Success', 'Document updated successfully', 'success');
                    closeModal('editDocumentModal');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to update document', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to update document', 'error');
            });
    }

    // Document delete function
    function deleteDocument(documentId) {
        if (!documentId) {
            showAdvancedNotification('Error', 'Invalid document ID', 'error');
            return;
        }

        if (confirm('Are you sure you want to delete this document? This action cannot be undone.')) {
            showLoading();

            fetch(`<?= base_url('owner/documents/delete/') ?>${documentId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success || data.status === 'success') {
                        showAdvancedNotification('Success', 'Document deleted successfully', 'success');
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to delete document', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to delete document', 'error');
                });
        }
    }

    // Document download function (delegates to new implementation)
    function downloadDocument(documentId) {
        try {
            if (window.ownerDocs && typeof window.ownerDocs.download === 'function') {
                return window.ownerDocs.download(documentId);
            }
        } catch (e) {
            /* no-op */
        }
        // Fallback: open download URL
        try {
            window.open('<?= base_url('owner/documents/download/') ?>' + documentId, '_blank');
        } catch (e) {
            /* no-op */
        }
    }

    // File selection handling for document upload
    function handleFileSelection(file) {
        const filePreview = document.getElementById('filePreview');
        const fileName = document.getElementById('selectedFileName');
        const uploadBtn = document.getElementById('uploadBtn');

        if (file) {
            fileName.textContent = file.name;
            filePreview.classList.remove('d-none');

            // Validate file size
            if (file.size > 5 * 1024 * 1024) {
                showAdvancedNotification('File Too Large', 'File size exceeds 5MB limit', 'error');
                clearFileSelection();
                return;
            }
        } else {
            filePreview.classList.add('d-none');
        }

        validateDocumentForm();
    }

    function clearFileSelection() {
        document.getElementById('docFile').value = '';
        document.getElementById('filePreview').classList.add('d-none');
        validateDocumentForm();
    }

    function validateDocumentForm() {
        const docType = document.getElementById('docType').value;
        const docName = document.getElementById('docName').value;
        const docFile = document.getElementById('docFile').value;
        const docConfirm = document.getElementById('docConfirm').checked;
        const uploadBtn = document.getElementById('uploadBtn');

        if (uploadBtn) {
            uploadBtn.disabled = !(docType && docName && docFile && docConfirm);
        }
    }

    // ================================
    // APPOINTMENTS JAVASCRIPT FUNCTIONS  
    // ================================
    let simpleSelectedDate = null;
    let simpleSelectedTime = null; // Initialize simple appointment modal
    function initSimpleAppointmentModal() {
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.getElementById('simpleDate');

        if (dateInput) {
            dateInput.min = today;

            // Remove existing listeners to prevent duplicates
            dateInput.removeEventListener('change', handleSimpleDateChange);
            dateInput.addEventListener('change', handleSimpleDateChange);
        }

        // Form validation
        const form = document.getElementById('simpleAppointmentForm');
        if (form) {
            // Remove existing listeners to prevent duplicates
            form.removeEventListener('input', updateSimpleValidation);
            form.removeEventListener('change', updateSimpleValidation);

            form.addEventListener('input', updateSimpleValidation);
            form.addEventListener('change', updateSimpleValidation);
        }

        // Load assessors (optional)
        loadSimpleAssessors();

        // Load user properties (optional)
        loadUserProperties();
    }

    // Separate date change handler to avoid duplicates
    function handleSimpleDateChange(event) {
        simpleSelectedDate = event.target.value;
        simpleSelectedTime = null;
        loadSimpleTimeSlots();
        updateSimpleValidation();
    }

    // Check if date is unavailable and get reason
    function checkSimpleDateAvailability(dateString) {
        const date = new Date(dateString);
        const dayOfWeek = date.getDay();
        const month = date.getMonth() + 1;
        const day = date.getDate();
        const today = new Date();

        // Check if date is in the past
        if (date < today.setHours(0, 0, 0, 0)) {
            return {
                available: false,
                reason: 'Past dates are not available for scheduling'
            };
        }

        // Check weekends
        if (dayOfWeek === 0) {
            return {
                available: false,
                reason: 'Sundays are not available (Office Closed)'
            };
        }
        if (dayOfWeek === 6) {
            return {
                available: false,
                reason: 'Saturdays are not available (Office Closed)'
            };
        }

        // Philippine Holidays
        const holidays = {
            '1-1': 'New Year\'s Day',
            '2-25': 'EDSA People Power Revolution Anniversary',
            '4-9': 'Araw ng Kagitingan (Day of Valor)',
            '5-1': 'Labor Day',
            '6-12': 'Independence Day',
            '8-21': 'Ninoy Aquino Day',
            '8-29': 'National Heroes Day (last Monday of August)',
            '11-1': 'All Saints\' Day',
            '11-30': 'Bonifacio Day',
            '12-25': 'Christmas Day',
            '12-30': 'Rizal Day',
            '12-31': 'New Year\'s Eve'
        };

        const dateKey = `${month}-${day}`;
        if (holidays[dateKey]) {
            return {
                available: false,
                reason: `${holidays[dateKey]} - Public Holiday`
            };
        }

        // Check for Holy Week (varies each year)
        const year = date.getFullYear();
        if (month === 3 || month === 4) {
            if ((month === 3 && day >= 28) || (month === 4 && day <= 4)) {
                return {
                    available: false,
                    reason: 'Holy Week - Office Closed'
                };
            }
        }

        // Check for Christmas season
        if (month === 12 && day >= 24) {
            return {
                available: false,
                reason: 'Christmas Season - Office Closed'
            };
        }

        return {
            available: true,
            reason: null
        };
    }

    // Load time slots for selected date
    function loadSimpleTimeSlots() {
        if (!simpleSelectedDate) return;

        const container = document.getElementById('simpleTimeSlots');
        if (!container) return;

        // Check if the selected date is available
        const dateAvailability = checkSimpleDateAvailability(simpleSelectedDate);

        if (!dateAvailability.available) {
            container.innerHTML = `
                <div class="alert alert-danger" style="margin-bottom: 1rem !important; display: block !important; background-color: #f8d7da !important; border-color: #f5c6cb !important; color: #721c24 !important; border: 1px solid #f5c6cb; border-radius: 0.375rem; padding: 0.75rem 1.25rem;">
                    <div style="display: flex; align-items: center; margin-bottom: 8px;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 8px; color: #721c24;"></i>
                        <strong>Date Unavailable</strong>
                    </div>
                    <div style="margin-bottom: 8px;">${dateAvailability.reason}</div>
                    <small>Please select a different date for your appointment.</small>
                </div>
            `;
            return;
        }

        container.innerHTML = `
                <div class="time-slots-loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-2">Loading available time slots...</div>
                </div>
            `;

        fetch(`<?= base_url('owner/appointment/time-slots') ?>?date=${simpleSelectedDate}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    displaySimpleTimeSlots(data.time_slots);
                } else {
                    container.innerHTML = `<p class="text-warning">${data.message || 'Failed to load time slots'}</p>`;
                }
            })
            .catch(error => {
                console.error('Time slots error:', error);
                container.innerHTML = `<p class="text-danger">Connection error: ${error.message}</p>`;
            });
    }

    // Display time slots
    async function displaySimpleTimeSlots(slots) {
        const container = document.getElementById('simpleTimeSlots');
        if (!container) return;

        if (!Array.isArray(slots) || slots.length === 0) {
            container.innerHTML = `
                    <div class="time-slots-empty">
                        <i class="fas fa-calendar-times"></i>
                        <div>No available time slots for this date</div>
                        <small class="text-muted">Please select another date</small>
                    </div>
                `;
            return;
        }

        let html = '<div class="time-slots-grid">';
        let hasAvailableSlots = false;

        // Get current date and time for client-side validation
        const now = new Date();
        const selectedDate = new Date(simpleSelectedDate);

        slots.forEach(slot => {
            let className = 'simple-time-slot';
            let onclick = '';
            let title = '';

            // Client-side validation for 4-hour advance booking
            const slotDateTime = new Date(`${simpleSelectedDate}T${slot.time}`);
            const fourHoursFromNow = new Date(now.getTime() + (4 * 60 * 60 * 1000));
            const isWithinFourHours = slotDateTime <= fourHoursFromNow;

            if (!slot.available || isWithinFourHours) {
                className += ' unavailable';
                if (slot.reason === 'past_time' || isWithinFourHours) {
                    title = 'Time not available (requires 4-hour advance booking)';
                    className += ' past-time';
                } else if (slot.reason === 'booked') {
                    title = 'Time slot is already booked';
                    className += ' booked';
                }
            } else {
                hasAvailableSlots = true;
                onclick = `selectSimpleTime('${slot.time}', '${slot.formatted_time}')`;
                title = 'Click to select this time';
            }

            html += `<span class="${className}" onclick="${onclick}" title="${title}">${slot.formatted_time}</span>`;
        });

        html += '</div>';

        // Add info message about 4-hour requirement
        if (!hasAvailableSlots) {
            html += `
                <div class="time-slots-info mt-3">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> Appointments must be scheduled at least 4 hours in advance.
                        ${selectedDate.toDateString() === now.toDateString() ?
                    'For today, only times after ' + new Date(now.getTime() + (4 * 60 * 60 * 1000)).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true }) + ' are available.' :
                    'Please select a different date or check available times.'
                }
                    </div>
                </div>
            `;
        }

        container.innerHTML = html;
    }

    // Select time slot
    function selectSimpleTime(time, formatted) {
        // Remove previous selection
        document.querySelectorAll('.simple-time-slot').forEach(slot => {
            slot.classList.remove('selected');
        });

        // Select new time
        if (event && event.target) {
            event.target.classList.add('selected');
        }
        simpleSelectedTime = time;

        updateSimpleSelectedSummary();
        updateSimpleValidation();
    }

    // Update selected summary
    function updateSimpleSelectedSummary() {
        const summary = document.getElementById('simpleSelectedSummary');
        const text = document.getElementById('simpleSelectedText');

        if (summary && text && simpleSelectedDate && simpleSelectedTime) {
            const date = new Date(simpleSelectedDate);
            const dateStr = date.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            const timeStr = formatSimpleTime(simpleSelectedTime);
            text.textContent = `${dateStr} at ${timeStr}`;
            summary.style.display = 'block';
        } else if (summary) {
            summary.style.display = 'none';
        }
    }

    // Format time
    function formatSimpleTime(time24) {
        const [hours, minutes] = time24.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const hour12 = hour % 12 || 12;
        return `${hour12}:${minutes} ${ampm}`;
    }

    // Load assessors - make it optional and handle errors gracefully
    function loadSimpleAssessors() {
        // Optional feature: Load available assessors
        // If this fails, we'll just use the default "Any Available" option
        const select = document.getElementById('simpleAssessor');
        if (!select) return;

        // Ensure we have the default option
        if (select.innerHTML.trim() === '' || !select.querySelector('option')) {
            select.innerHTML = '<option value="">Any Available</option>';
        }

        // Add department-specific options based on actual City Assessor Office structure
        const assessorOptions = [{
                value: 'dept_land',
                text: 'Assessment & Appraisal Division - Land',
                dept: 'Land Assessment & Property Transfer'
            },
            {
                value: 'dept_building',
                text: 'Assessment & Appraisal Division - Building',
                dept: 'Building Assessment & Cancellation'
            },
            {
                value: 'dept_machinery',
                text: 'Assessment & Appraisal Division - Machinery',
                dept: 'Machinery & Industrial Assessment'
            },
            {
                value: 'property_transfer',
                text: 'Property Transfer Services',
                dept: 'Transfer of Ownership'
            },
            {
                value: 'tax_declaration',
                text: 'Tax Declaration Services',
                dept: 'Tax Declarations & Certifications'
            },
            {
                value: 'records_docs',
                text: 'Records & Documentation',
                dept: 'Certificates & History Trace'
            },
            {
                value: 'frontliners',
                text: 'Frontliners of the Office',
                dept: 'General Services & Reception'
            }
        ];

        // Clear existing options except keep the default
        select.innerHTML = '<option value="">Any Available</option>';

        assessorOptions.forEach(assessor => {
            const option = document.createElement('option');
            option.value = assessor.value;
            option.textContent = `${assessor.text} (${assessor.dept})`;
            option.setAttribute('data-department', assessor.dept);
            select.appendChild(option);
        });

        // Try to load dynamic assessors from server (this is optional and may not be available)
        fetch('<?= base_url('owner/assessors/list') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (response.status === 401) {
                    // Handle authentication error
                    return response.json().then(data => {
                        console.log('Authentication required:', data.message);
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                        return null;
                    });
                }
                if (!response.ok) {
                    // Silently fail - assessor selection is optional
                    return null;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success && data.assessors && Array.isArray(data.assessors)) {
                    // Add dynamic assessors from server
                    data.assessors.forEach(assessor => {
                        const option = document.createElement('option');
                        option.value = assessor.id;
                        const departmentText = assessor.department || 'City Assessor Office';
                        const positionText = assessor.position || 'Staff';
                        option.textContent = `${assessor.firstname} ${assessor.lastname} - ${positionText} (${departmentText})`;
                        option.setAttribute('data-department', departmentText);
                        option.setAttribute('data-position', positionText);
                        option.setAttribute('data-user-id', assessor.id);
                        select.appendChild(option);
                    });
                }
            })
            .catch(error => {
                // Silently handle error - assessor loading is optional
                console.log('Assessor loading failed (optional feature):', error.message);
            });
    }

    // Load user properties for appointment selection
    function loadUserProperties() {
        const select = document.getElementById('simpleProperty');
        if (!select) return;

        // Ensure we have the default option
        if (select.innerHTML.trim() === '' || !select.querySelector('option')) {
            select.innerHTML = '<option value="">Select Property (Optional)</option>';
        }

        // Try to load user properties
        fetch('<?= base_url('owner/properties') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    return null;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success && data.data && Array.isArray(data.data)) {
                    // Clear existing options except keep the default
                    select.innerHTML = '<option value="">Select Property (Optional)</option>';

                    data.data.forEach(property => {
                        const option = document.createElement('option');
                        option.value = property.id;
                        option.textContent = `${property.tax_declaration_no} - ${property.street}, ${property.barangay}`;
                        select.appendChild(option);
                    });
                }
            })
            .catch(error => {
                // Silently handle error - property selection is optional
                if (select && (!select.querySelector('option') || select.innerHTML.trim() === '')) {
                    select.innerHTML = '<option value="">Select Property (Optional)</option>';
                }
            });
    }

    // Validate form
    function updateSimpleValidation() {
        const typeEl = document.getElementById('simpleType');
        const titleEl = document.getElementById('simpleTitle');
        const descEl = document.getElementById('simpleDescription');
        const submitBtn = document.getElementById('simpleSubmitBtn');

        if (!typeEl || !titleEl || !descEl || !submitBtn) return;

        const type = typeEl.value;
        const title = titleEl.value.trim();
        const description = descEl.value.trim();

        const isValid = type && title && description && simpleSelectedDate && simpleSelectedTime;
        submitBtn.disabled = !isValid;
    }

    // Submit appointment
    function submitSimpleAppointment() {
        const submitBtn = document.getElementById('simpleSubmitBtn');
        if (!submitBtn) return;

        // Additional client-side validation for 4-hour advance booking
        if (simpleSelectedDate && simpleSelectedTime) {
            const appointmentDateTime = new Date(`${simpleSelectedDate}T${simpleSelectedTime}`);
            const now = new Date();
            const fourHoursFromNow = new Date(now.getTime() + (4 * 60 * 60 * 1000));

            if (appointmentDateTime <= fourHoursFromNow) {
                showAdvancedNotification(
                    'Invalid Time Selection',
                    'Appointments must be scheduled at least 4 hours in advance. Please select a different time.',
                    'warning'
                );
                return;
            }
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Creating...';

        // Get property info if selected
        let appointmentNotes = document.getElementById('simpleNotes')?.value.trim() || '';
        const selectedPropertyId = document.getElementById('simpleProperty')?.value;
        if (selectedPropertyId) {
            const propertySelect = document.getElementById('simpleProperty');
            const selectedPropertyText = propertySelect.options[propertySelect.selectedIndex].text;
            if (selectedPropertyText !== 'Select Property (Optional)') {
                appointmentNotes = `Related Property: ${selectedPropertyText}\n\n${appointmentNotes}`.trim();
            }
        }

        const formData = {
            appointment_date: simpleSelectedDate,
            appointment_time: simpleSelectedTime,
            appointment_type: document.getElementById('simpleType').value,
            title: document.getElementById('simpleTitle').value.trim(),
            description: document.getElementById('simpleDescription').value.trim(),
            priority: document.getElementById('simplePriority')?.value || 'normal',
            duration_minutes: document.getElementById('simpleDuration')?.value || '60',
            location: document.getElementById('simpleLocation')?.value.trim() || '',
            assigned_to: document.getElementById('simpleAssessor')?.value || null,
            property_id: selectedPropertyId || null,
            notes: appointmentNotes,
            reminder_consent: true
        };

        fetch('<?= base_url('owner/appointment/create') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAdvancedNotification('Success', 'Appointment scheduled successfully!', 'success');
                    const closeBtn = document.querySelector('#simpleAppointmentModal [data-bs-dismiss="modal"]');
                    if (closeBtn) closeBtn.click();
                    resetSimpleForm();
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to schedule appointment', 'error');
                }
            })
            .catch(error => {
                showAdvancedNotification('Error', 'Connection failed. Please try again.', 'error');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Schedule Appointment';
            });
    }

    // Reset form
    function resetSimpleForm() {
        const form = document.getElementById('simpleAppointmentForm');
        if (form) form.reset();

        simpleSelectedDate = null;
        simpleSelectedTime = null;

        const slotsContainer = document.getElementById('simpleTimeSlots');
        if (slotsContainer) {
            slotsContainer.innerHTML = '<p class="text-muted mb-0">Please select a date first</p>';
        }

        const summary = document.getElementById('simpleSelectedSummary');
        if (summary) summary.style.display = 'none';

        updateSimpleValidation();
    }

    // Open simple appointment modal
    function openSimpleAppointmentModal() {
        openModal('simpleAppointmentModal');
        initSimpleAppointmentModal();
    }
</script>

<script>
    async function submitDocument() {
        const form = document.getElementById('documentUploadForm');
        const formData = new FormData();

        // Get form values
        const docType = document.getElementById('docType').value;
        const docName = document.getElementById('docName').value;
        const docFile = document.getElementById('docFile').files[0];
        const relatedProperty = document.getElementById('relatedProperty').value;
        const docNotes = document.getElementById('docNotes').value;
        const isPublic = document.getElementById('isPublic').checked;

        // Validate required fields
        if (!docType || !docName || !docFile) {
            showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'warning', 5000);
            return;
        }

        // Append form data
        formData.append('document_type', docType);
        formData.append('document_name', docName);
        formData.append('document_file', docFile);
        if (relatedProperty) formData.append('property_id', relatedProperty);
        if (docNotes) formData.append('notes', docNotes);
        formData.append('is_public', isPublic ? '1' : '0');

        try {
            const uploadBtn = document.getElementById('uploadBtn');
            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

            const response = await fetch('<?= base_url('owner/documents/upload') ?>', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.status === 'success') {
                // Show success message
                showAdvancedNotification('Success', 'Document uploaded successfully!', 'success', 5000);
                // Close modal
                closeModal('uploadDocumentModal');
                // Refresh documents list
                location.reload();
            } else {
                throw new Error(result.messages || 'Upload failed');
            }
        } catch (error) {
            showAdvancedNotification('Upload Error', 'Error uploading document: ' + error.message, 'error', 5000);
        } finally {
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Upload Document';
        }
    }
    // ================================
    // ENHANCED PROFILE & NOTIFICATION FUNCTIONS
    // ================================
    function openProfileModal() {
        openModal('profileEditModal');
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

        fetch('<?= base_url('owner/profile/update') ?>', {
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

    // Helper functions
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(decimals)) + ' ' + sizes[i];
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // Initialize event listeners when document loads
    document.addEventListener('DOMContentLoaded', function() {
        // Document upload form validation
        ['docType', 'docName', 'docFile', 'docConfirm'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('change', validateDocumentForm);
            }
        });

        const docNameField = document.getElementById('docName');
        if (docNameField) {
            docNameField.addEventListener('input', validateDocumentForm);
        }

        // File selection handler
        const docFileField = document.getElementById('docFile');
        if (docFileField) {
            docFileField.addEventListener('change', function(e) {
                handleFileSelection(e.target.files[0]);
            });
        }

        // Load properties for document upload
        loadProperties();
    });

    // Load properties for dropdowns
    function loadProperties() {
        fetch('<?= base_url('owner/properties/list') ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const selects = ['relatedProperty', 'editRelatedProperty', 'simpleProperty'];
                    selects.forEach(selectId => {
                        const select = document.getElementById(selectId);
                        if (select) {
                            const defaultText = selectId === 'simpleProperty' ? 'Select Property (Optional)' : 'Select Property';
                            select.innerHTML = `<option value="">${defaultText}</option>`;
                            data.properties.forEach(property => {
                                const option = document.createElement('option');
                                option.value = property.id;
                                option.textContent = `${property.tax_declaration_no} - ${property.street}, ${property.barangay}`;
                                select.appendChild(option);
                            });
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error loading properties:', error);
            });
    }
    // Utility loading indicator functions
    function showLoading() {
        // Simple implementation: show a loading overlay if present
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
        }
    }

    function hideLoading() {
        // Simple implementation: hide the loading overlay if present
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
    }

    // ================================
    // PROPERTY MANAGEMENT FUNCTIONS
    // ================================
    // Add Property Modal JS

    // ================================
    // RELATED PROPERTY PICKER (Modal-based)
    // ================================
    let __ownerPropertiesCache = null;
    let __propertyPickerTargetId = null;

    document.addEventListener('DOMContentLoaded', function() {
        // Enhance selects to open picker modal instead of native dropdown
        ['relatedProperty', 'editRelatedProperty', 'simpleProperty'].forEach(selectId => {
            const selectEl = document.getElementById(selectId);
            if (!selectEl) return;
            selectEl.addEventListener('mousedown', function(e) {
                // Prevent native dropdown and open modal picker
                e.preventDefault();
                openPropertyPicker(selectId);
            });
            // Also handle keyboard focus (Enter/Space)
            selectEl.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openPropertyPicker(selectId);
                }
            });
        });
    });

    function openPropertyPicker(targetSelectId) {
        __propertyPickerTargetId = targetSelectId;
        const modal = document.getElementById('propertyPickerModal');
        if (!modal) return;

        // Lazy-load data if needed
        if (!__ownerPropertiesCache) {
            fetchOwnerProperties().then(() => {
                renderPropertyPickerTable();
                showModal('propertyPickerModal');
            }).catch(() => {
                renderPropertyPickerTable();
                showModal('propertyPickerModal');
            });
        } else {
            renderPropertyPickerTable();
            showModal('propertyPickerModal');
        }

        // Wire filters
        const searchEl = document.getElementById('propertyPickerSearch');
        const typeEl = document.getElementById('propertyPickerType');
        const statusEl = document.getElementById('propertyPickerStatus');
        if (searchEl && !searchEl.__wired) {
            let t;
            searchEl.addEventListener('input', function() {
                clearTimeout(t);
                t = setTimeout(renderPropertyPickerTable, 200);
            });
            searchEl.__wired = true;
        }
        if (typeEl && !typeEl.__wired) {
            typeEl.addEventListener('change', renderPropertyPickerTable);
            typeEl.__wired = true;
        }
        if (statusEl && !statusEl.__wired) {
            statusEl.addEventListener('change', renderPropertyPickerTable);
            statusEl.__wired = true;
        }
    }

    function fetchOwnerProperties() {
        return fetch('<?= base_url('owner/properties/list') ?>', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(r => r.json())
            .then(data => {
                if (!data || data.success !== true) {
                    throw new Error('Failed to load properties');
                }
                __ownerPropertiesCache = Array.isArray(data.properties) ? data.properties : [];
                return __ownerPropertiesCache;
            })
            .catch(err => {
                console.error('Error fetching properties for picker:', err);
                __ownerPropertiesCache = Array.isArray(__ownerPropertiesCache) ? __ownerPropertiesCache : [];
                return __ownerPropertiesCache;
            });
    }

    function renderPropertyPickerTable() {
        const tableBody = document.querySelector('#propertyPickerTable tbody');
        const emptyState = document.getElementById('propertyPickerEmpty');
        if (!tableBody) return;

        const q = (document.getElementById('propertyPickerSearch')?.value || '').toLowerCase();
        const type = (document.getElementById('propertyPickerType')?.value || '').toLowerCase();
        const status = (document.getElementById('propertyPickerStatus')?.value || '').toLowerCase();

        const rows = (__ownerPropertiesCache || [])
            .filter(p => {
                const matchesText = !q || (
                    (p.tax_declaration_no || '').toLowerCase().includes(q) ||
                    (p.street || '').toLowerCase().includes(q) ||
                    (p.barangay || '').toLowerCase().includes(q) ||
                    (p.property_type || '').toLowerCase().includes(q)
                );
                const matchesType = !type || (String(p.property_type || '').toLowerCase() === type);
                const matchesStatus = !status || (String(p.status || '').toLowerCase() === status);
                return matchesText && matchesType && matchesStatus;
            })
            .map(p => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${escapeHtml(p.tax_declaration_no || 'N/A')}</td>
                    <td>${escapeHtml([p.street, p.city_municipality].filter(Boolean).join(', ') || 'N/A')}</td>
                    <td>${escapeHtml((p.property_type || 'N/A').toString())}</td>
                    <td>${escapeHtml(p.barangay || 'N/A')}</td>
                    <td style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" data-select-property="${p.id}">
                            Select
                        </button>
                    </td>`;
                return tr;
            });

        tableBody.innerHTML = '';
        rows.forEach(tr => tableBody.appendChild(tr));

        if (emptyState) emptyState.style.display = rows.length ? 'none' : 'block';

        // Wire select buttons
        tableBody.querySelectorAll('button[data-select-property]').forEach(btn => {
            if (btn.__wired) return;
            btn.__wired = true;
            btn.addEventListener('click', function() {
                const propertyId = this.getAttribute('data-select-property');
                applyPropertySelection(propertyId);
            });
        });
    }

    function applyPropertySelection(propertyId) {
        const targetId = __propertyPickerTargetId;
        if (!targetId) return;
        const selectEl = document.getElementById(targetId);
        if (!selectEl) return;

        // Ensure the option exists; if not, add a temporary descriptive option
        let option = Array.from(selectEl.options).find(o => String(o.value) === String(propertyId));
        if (!option) {
            const p = (__ownerPropertiesCache || []).find(x => String(x.id) === String(propertyId));
            option = document.createElement('option');
            option.value = propertyId;
            option.textContent = p ? `${p.tax_declaration_no || 'TD'} - ${p.street || ''}${p.barangay ? ', ' + p.barangay : ''}` : `Property #${propertyId}`;
            selectEl.appendChild(option);
        }
        selectEl.value = String(propertyId);

        // Close modal and emit change for any listeners
        closeModal('propertyPickerModal');
        const evt = new Event('change', {
            bubbles: true
        });
        selectEl.dispatchEvent(evt);
    }

    function savePropertyModal() {
        // Get form data
        const taxDeclarationNo = document.getElementById('newTaxDeclarationNo')?.value?.trim();
        const titleNumber = document.getElementById('newTitleNumber')?.value?.trim();
        const propertyType = document.getElementById('newPropertyType')?.value;
        const propertyClassification = document.getElementById('newPropertyClassification')?.value?.trim();
        const unitNo = document.getElementById('newUnitNo')?.value?.trim();
        const lotNo = document.getElementById('newLotNo')?.value?.trim();
        const blockNo = document.getElementById('newBlockNo')?.value?.trim();
        const street = document.getElementById('newStreet')?.value?.trim();
        const barangay = document.getElementById('newBarangay')?.value?.trim();
        const cityMunicipality = document.getElementById('newCityMunicipality')?.value?.trim();
        const province = document.getElementById('newProvince')?.value?.trim();
        const zipCode = document.getElementById('newZipCode')?.value?.trim();
        const boundariesNorth = document.getElementById('newBoundariesNorth')?.value?.trim();
        const boundariesSouth = document.getElementById('newBoundariesSouth')?.value?.trim();
        const boundariesEast = document.getElementById('newBoundariesEast')?.value?.trim();
        const boundariesWest = document.getElementById('newBoundariesWest')?.value?.trim();
        const notes = document.getElementById('newPropertyNotes')?.value?.trim();

        // Validate required fields
        if (!taxDeclarationNo || !propertyType || !street || !barangay) {
            showAdvancedNotification('Validation Error', 'Please fill in all required fields (Tax Declaration No, Property Type, Street, Barangay)', 'error');
            return;
        }

        // Prepare property data
        const propertyData = {
            tax_declaration_no: taxDeclarationNo,
            title_number: titleNumber,
            property_type: propertyType,
            property_classification: propertyClassification,
            unit_no: unitNo,
            lot_no: lotNo,
            block_no: blockNo,
            street: street,
            barangay: barangay,
            city_municipality: cityMunicipality,
            province: province,
            zip_code: zipCode,
            boundaries_north: boundariesNorth,
            boundaries_south: boundariesSouth,
            boundaries_east: boundariesEast,
            boundaries_west: boundariesWest,
            notes: notes
        };

        // Check if tax declaration number already exists
        checkTaxDeclarationExists(taxDeclarationNo).then(exists => {
            if (exists) {
                showAdvancedNotification('Validation Error', 'Tax declaration number already exists. Please use a different number.', 'error');
                return;
            }

            // Show loading
            showLoading();

            // Debug: Property data prepared for submission
            // Property data being sent to server

            // Send request to create property
            fetch('<?= base_url('owner/property/create') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(propertyData)
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAdvancedNotification('Success', 'Property added successfully!', 'success');
                        closeModal('addPropertyModal');

                        // Clear form
                        clearPropertyForm();

                        // Reload page after short delay to show new property
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to add property', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to add property. Please try again.', 'error');
                });
        });
    }

    // Clear property form
    function clearPropertyForm() {
        const formFields = [
            'newTaxDeclarationNo', 'newTitleNumber', 'newPropertyType', 'newPropertyClassification',
            'newUnitNo', 'newLotNo', 'newBlockNo', 'newStreet', 'newBarangay', 'newCityMunicipality',
            'newProvince', 'newZipCode',
            'newBoundariesNorth', 'newBoundariesSouth', 'newBoundariesEast', 'newBoundariesWest',
            'newPropertyNotes'
        ];

        formFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                if (field.tagName === 'SELECT') {
                    field.selectedIndex = 0;
                } else {
                    field.value = '';
                }
            }
        });
    }

    // Property Management Functions
    function viewProperty(id) {
        currentPropertyId = id;
        showLoading();

        fetch(`<?= base_url('owner/property/view/') ?>${id}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    const property = data.property;
                    const propertyDetails = document.getElementById('propertyDetails');
                    propertyDetails.innerHTML = `
                    <div class="property-info">
                    <div class="row">
                        <div class="col-md-6">
                        <p><strong>Classification:</strong> ${property.property_classification || 'N/A'}</p>
                        <p><strong>Unit/Lot/Block:</strong> ${property.unit_no || 'N/A'} / ${property.lot_no || 'N/A'} / ${property.block_no || 'N/A'}</p>
                        <p><strong>Boundaries:</strong></p>
                        <ul>
                            <li><strong>North:</strong> ${property.boundaries_north || 'N/A'}</li>
                            <li><strong>South:</strong> ${property.boundaries_south || 'N/A'}</li>
                            <li><strong>East:</strong> ${property.boundaries_east || 'N/A'}</li>
                            <li><strong>West:</strong> ${property.boundaries_west || 'N/A'}</li>
                        </ul>
                        <p><strong>Notes:</strong> ${property.notes || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                         <p><strong>City/Municipality:</strong> ${property.city_municipality || 'N/A'}</p>
                        <p><strong>Province:</strong> ${property.province || 'N/A'}</p>
                        <p><strong>Zip Code:</strong> ${property.zip_code || 'N/A'}</p>

                         </div>
                    </div>
                    </div>
                `;
                    openModal('propertyViewModal');
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to load property details', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to load property details', 'error');
            });
    }

    function editProperty(id) {
        if (!id) {
            showAdvancedNotification('Error', 'Invalid property ID', 'error');
            return;
        }

        currentPropertyId = id;
        showLoading();

        // Reset form if exists
        const form = document.getElementById('editPropertyForm');
        if (form) {
            form.reset();
        }

        fetch(`<?= base_url('owner/property/view/') ?>${id}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                hideLoading();
                if (data.success && data.property) {
                    const property = data.property;

                    // Map all form fields
                    const fields = {
                        'editPropertyId': property.id,
                        'editTaxDeclarationNo': property.tax_declaration_no,
                        'editTitleNumber': property.title_number,
                        'editPropertyType': property.property_type,
                        'editPropertyClassification': property.property_classification,
                        'editUnitNo': property.unit_no,
                        'editLotNo': property.lot_no,
                        'editBlockNo': property.block_no,
                        'editStreet': property.street,
                        'editBarangay': property.barangay,
                        'editCityMunicipality': property.city_municipality,
                        'editProvince': property.province,
                        'editZipCode': property.zip_code,
                        'editMarketValue': property.market_value,
                        'editBoundariesNorth': property.boundaries_north,
                        'editBoundariesSouth': property.boundaries_south,
                        'editBoundariesEast': property.boundaries_east,
                        'editBoundariesWest': property.boundaries_west,
                        'editPropertyNotes': property.notes
                    };

                    // Populate form fields safely
                    Object.keys(fields).forEach(fieldId => {
                        const element = document.getElementById(fieldId);
                        if (element) {
                            element.value = fields[fieldId] || '';
                        }
                    });

                    try {
                        // Get the modal element
                        const modalElement = document.getElementById('propertyEditModal');

                        // Initialize and show the modal using Bootstrap
                        const propertyModal = new bootstrap.Modal(modalElement, {
                            backdrop: 'static',
                            keyboard: false
                        });

                        propertyModal.show();

                        // Add shown.bs.modal event listener
                        modalElement.addEventListener('shown.bs.modal', function() {
                            document.getElementById('editTaxDeclarationNo').focus();
                        });
                    } catch (error) {
                        console.error('Modal initialization error:', error);
                        showAdvancedNotification('Error', 'Failed to open edit modal', 'error');
                    }
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to load property details', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Connection error: Unable to reach the server. Please check your network and try again.', 'error');
            });
    }

    function deleteProperty(id) {
        // Create the modal HTML dynamically
        const modalHtml = `
            <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="deleteConfirmationModalLabel">
                                <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Warning:</strong> This action cannot be undone.
                            </div>
                            <p>Are you sure you want to delete this property? All associated data will be permanently removed.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i>Cancel
                            </button>
                            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                                <i class="fas fa-trash-alt me-1"></i>Delete Property
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Add the modal to the document if it doesn't exist
        if (!document.getElementById('deleteConfirmationModal')) {
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }

        // Get the modal instance
        const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));

        // Show the modal
        modal.show();

        // Add click event to the confirm delete button
        document.getElementById('confirmDeleteBtn').onclick = function() {
            // Disable the button and show loading state
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Deleting...';

            showLoading();

            fetch(`<?= base_url('owner/property/delete/') ?>${id}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        // Hide both modals
                        modal.hide();
                        const viewModal = document.getElementById(`viewPropertyModal-${id}`);
                        if (viewModal) {
                            const viewModalInstance = bootstrap.Modal.getInstance(viewModal);
                            if (viewModalInstance) {
                                viewModalInstance.hide();
                            }
                        }

                        showAdvancedNotification('Success', data.message, 'success');
                        // Refresh the page after a short delay
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to delete property', 'error');
                        // Reset the button state
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-trash-alt me-1"></i>Delete Property';
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to delete property', 'error');
                    // Reset the button state
                    this.disabled = false;
                    this.innerHTML = '<i class="fas fa-trash-alt me-1"></i>Delete Property';
                });
        };
    }

    // Duplicate openModal and closeModal removed. Use the main definitions at the top of the file.

    // Property Modal Functions
    function savePropertyModal() {
        // Get form data from modal
        const formData = {
            tax_declaration_no: document.getElementById('newTaxDeclarationNo')?.value?.trim(),
            title_number: document.getElementById('newTitleNumber')?.value?.trim(),
            property_type: document.getElementById('newPropertyType')?.value,
            property_classification: document.getElementById('newPropertyClassification')?.value?.trim(),
            unit_no: document.getElementById('newUnitNo')?.value?.trim(),
            lot_no: document.getElementById('newLotNo')?.value?.trim(),
            block_no: document.getElementById('newBlockNo')?.value?.trim(),
            street: document.getElementById('newStreet')?.value?.trim(),
            barangay: document.getElementById('newBarangay')?.value?.trim(),
            city_municipality: document.getElementById('newCityMunicipality')?.value?.trim(),
            province: document.getElementById('newProvince')?.value?.trim(),
            zip_code: document.getElementById('newZipCode')?.value?.trim(),
            // market_value removed
            boundaries_north: document.getElementById('newBoundariesNorth')?.value?.trim(),
            boundaries_south: document.getElementById('newBoundariesSouth')?.value?.trim(),
            boundaries_east: document.getElementById('newBoundariesEast')?.value?.trim(),
            boundaries_west: document.getElementById('newBoundariesWest')?.value?.trim(),
            notes: document.getElementById('newPropertyNotes')?.value?.trim()
        };

        // Basic validation for required fields
        if (!formData.tax_declaration_no || !formData.property_type || !formData.street || !formData.barangay) {
            showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'error');
            return;
        }

        // Show loading state
        showLoading();

        // Make API call to save property
        fetch('<?= base_url('owner/property/create') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showAdvancedNotification('Success', data.message, 'success');
                    resetPropertyForm();
                    closeModal('addPropertyModal');
                    // Reload the page to show new property
                    window.location.reload();
                } else {
                    showAdvancedNotification('Error', data.message, 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to save property', 'error');
            });
    }

    function resetPropertyForm() {
        const formFields = [
            'newTaxDeclarationNo', 'newTitleNumber', 'newPropertyType', 'newPropertyClassification',
            'newUnitNo', 'newLotNo', 'newBlockNo', 'newStreet', 'newBarangay', 'newCityMunicipality',
            'newProvince', 'newZipCode',
            'newBoundariesNorth', 'newBoundariesSouth', 'newBoundariesEast', 'newBoundariesWest',
            'newPropertyNotes'
        ];

        formFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                if (field.tagName === 'SELECT') {
                    field.selectedIndex = 0;
                } else {
                    field.value = '';
                }
            }
        });
    }


    function updatePropertyFormValidation() {
        const tdNo = document.getElementById('TaxDeclarationNo')?.value.trim();
        const propertyType = document.getElementById('PropertyType')?.value;
        const termsAccepted = document.getElementById('propertyTermsAccepted')?.checked;

        // Hide error messages on input
        document.getElementById('tdError').style.display = 'none';
        document.getElementById('typeError').style.display = 'none';
        document.getElementById('verifyError').style.display = 'none';

        const saveBtn = document.getElementById('savePropertyBtn');
        if (saveBtn) {
            saveBtn.disabled = !(tdNo && propertyType && termsAccepted);
        }
    }

    function resetPropertyForm() {
        const form = document.getElementById('addPropertyForm');
        if (form) form.reset();
        updatePropertyFormValidation();
    }

    function displayImagePreviews() {
        const container = document.getElementById('imagePreviewContainer');
        if (!container) return;

        container.innerHTML = '';

        selectedPropertyImages.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'image-preview-item';
                previewItem.innerHTML = `
                    <img src="${e.target.result}" alt="Property Image ${index + 1}">
                    <div class="preview-overlay">
                        <button type="button" class="remove-image-btn" onclick="removePropertyImage(${index})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="image-info">
                        <span class="image-name">${file.name}</span>
                        <span class="image-size">${formatBytes(file.size)}</span>
                    </div>
                `;
                container.appendChild(previewItem);
            };
            reader.readAsDataURL(file);
        });
    }

    function updatePropertyFormValidation() {
        const saveBtn = document.getElementById('savePropertyBtn');
        if (!saveBtn) return;

        const taxDecNo = document.getElementById('TaxDeclarationNo')?.value.trim();
        const propertyType = document.getElementById('PropertyType')?.value;
        const street = document.getElementById('Street')?.value.trim();
        const barangay = document.getElementById('Barangay')?.value;
        const landArea = document.getElementById('LandArea')?.value.trim();
        const termsAccepted = document.getElementById('propertyTermsAccepted')?.checked;

        const isValid = taxDecNo && propertyType && street && barangay && landArea && termsAccepted;
        saveBtn.disabled = !isValid;
    }

    function hideLoading() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
    }


    function showAddPropertyModal() {
        openModal('addPropertyModal');
    }

    // Character counter for purpose field
    document.addEventListener('DOMContentLoaded', function() {
        const purposeField = document.getElementById('modalPurpose');
        const charCount = document.getElementById('purposeCharCount');

        if (purposeField && charCount) {
            purposeField.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length}/500 characters`;

                if (length > 450) {
                    charCount.style.color = '#dc3545';
                } else if (length > 400) {
                    charCount.style.color = '#ffc107';
                } else {
                    charCount.style.color = '#6c757d';
                }
            });
        }
    });

    // ===================================================================
    // PROFILE AND SETTINGS FUNCTIONS
    // ===================================================================

    function submitProfileUpdate() {
        const form = document.getElementById('editProfileForm');
        const formData = new FormData(form);

        // Validate required fields
        const firstName = form.querySelector('#editFirstName').value.trim();
        const lastName = form.querySelector('#editLastName').value.trim();
        const email = form.querySelector('#editEmail').value.trim();

        if (!firstName || !lastName || !email) {
            showAdvancedNotification('Validation Error', 'First name, last name, and email are required', 'warning');
            return;
        }

        if (!isValidEmail(email)) {
            showAdvancedNotification('Validation Error', 'Please enter a valid email address', 'warning');
            return;
        }

        showLoading();

        fetch('<?= base_url('owner/profile/update') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showAdvancedNotification('Success', 'Profile updated successfully!', 'success');
                    closeModal('editProfileModal');
                    // Update header profile info if visible
                    updateHeaderProfile(data.user);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to update profile', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to update profile. Please try again.', 'error');
            });
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function updateHeaderProfile(user) {
        // Update profile information in header if elements exist
        const profileName = document.querySelector('.profile-name');
        const profileEmail = document.querySelector('.profile-email');
        const profileImage = document.querySelector('.profile-avatar img');

        if (profileName) profileName.textContent = `${user.firstname} ${user.lastname}`;
        if (profileEmail) profileEmail.textContent = user.email;
        if (profileImage && user.profile_image) {
            profileImage.src = `<?= base_url('uploads/profiles/') ?>${user.profile_image}`;
        }
    }

    // Settings functions
    function switchSettingsTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });

        // Remove active class from all tab buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // Show selected tab content
        const targetTab = document.getElementById(tabName + 'Settings');
        if (targetTab) {
            targetTab.classList.add('active');
        }

        // Add active class to clicked button
        event.target.classList.add('active');
    }

    function saveSettings() {
        const settings = {
            theme: document.getElementById('themeSelect')?.value || 'light',
            language: document.getElementById('languageSelect')?.value || 'en',
            layout: document.getElementById('layoutSelect')?.value || 'grid',
            two_factor: document.getElementById('twoFactorToggle')?.checked || false,
            login_notifications: document.getElementById('loginNotificationsToggle')?.checked || true,
            email_notifications: document.getElementById('emailNotificationsToggle')?.checked || true,
            transaction_notifications: document.getElementById('transactionNotificationsToggle')?.checked || true,
            appointment_notifications: document.getElementById('appointmentNotificationsToggle')?.checked || true,
            profile_visibility: document.getElementById('profileVisibilitySelect')?.value || 'public'
        };

        showLoading();

        fetch('<?= base_url('owner/settings/update') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(settings)
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showAdvancedNotification('Success', 'Settings saved successfully!', 'success');
                    closeModal('settingsModal');

                    // Apply theme change immediately
                    if (settings.theme !== getCurrentTheme()) {
                        applyTheme(settings.theme);
                    }
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to save settings', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to save settings. Please try again.', 'error');
            });
    }

    function getCurrentTheme() {
        return document.documentElement.getAttribute('data-theme') || 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('preferred-theme', theme);

        // Update theme selector if visible
        const themeSelect = document.getElementById('themeSelect');
        if (themeSelect) {
            themeSelect.value = theme;
        }
    }

    // Load saved theme on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Check both localStorage keys for backwards compatibility
        const savedTheme = localStorage.getItem('preferred-theme') || localStorage.getItem('theme') || 'light';
        applyTheme(savedTheme);

        // Update global variable and icon for compatibility
        currentTheme = savedTheme;
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    });

    // ===================================================================
    // NOTIFICATIONS FUNCTIONS
    // ===================================================================

    function filterNotifications(filter) {
        // Remove active class from all filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // Add active class to clicked button
        event.target.classList.add('active');

        // Load notifications with filter
        loadAllNotifications(filter);
    }

    function loadAllNotifications(filter = 'all') {
        const content = document.getElementById('allNotificationsContent');
        if (!content) return;

        showLoading();

        fetch(`<?= base_url('owner/notifications') ?>?filter=${filter}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    displayNotifications(data.notifications);
                } else {
                    content.innerHTML = '<p class="text-center text-muted">Failed to load notifications</p>';
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                content.innerHTML = '<p class="text-center text-muted">Failed to load notifications</p>';
            });
    }

    function displayNotifications(notifications) {
        const content = document.getElementById('allNotificationsContent');
        if (!content) return;

        if (notifications.length === 0) {
            content.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                    <h5>No notifications</h5>
                    <p class="text-muted">You're all caught up!</p>
                </div>
            `;
            return;
        }

        let html = '';
        notifications.forEach(notification => {
            const iconClass = getNotificationIcon(notification.type);
            const timeAgo = getTimeAgo(notification.created_at);

            html += `
                <div class="notification-item ${notification.is_read ? '' : 'unread'}" data-id="${notification.id}">
                    <div class="notification-icon ${notification.type}">
                        <i class="${iconClass}"></i>
                    </div>
                    <div class="notification-content">
                        <h6 class="notification-title">${notification.title}</h6>
                        <p class="notification-message">${notification.message}</p>
                        <span class="notification-time">${timeAgo}</span>
                    </div>
                    <div class="notification-actions">
                        ${!notification.is_read ? `<button class="notification-action" onclick="markNotificationAsRead(${notification.id})">Mark as read</button>` : ''}
                        <button class="notification-action" onclick="deleteNotification(${notification.id})">Delete</button>
                    </div>
                </div>
            `;
        });

        content.innerHTML = html;
    }

    function getNotificationIcon(type) {
        const icons = {
            'transaction_update': 'fas fa-file-alt',
            'appointment_reminder': 'fas fa-calendar',
            'document_verified': 'fas fa-check-circle',
            'payment_reminder': 'fas fa-money-bill',
            'system': 'fas fa-cog',
            'info': 'fas fa-info-circle',
            'success': 'fas fa-check-circle',
            'warning': 'fas fa-exclamation-triangle',
            'error': 'fas fa-times-circle'
        };
        return icons[type] || 'fas fa-bell';
    }

    function getTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);

        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
        if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)} days ago`;

        return date.toLocaleDateString();
    }

    function markNotificationAsRead(notificationId) {
        fetch('<?= base_url('owner/notification/mark-as-read') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    notification_id: notificationId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove unread class from notification
                    const notificationElement = document.querySelector(`[data-id="${notificationId}"]`);
                    if (notificationElement) {
                        notificationElement.classList.remove('unread');
                        const actionButton = notificationElement.querySelector('.notification-action');
                        if (actionButton && actionButton.textContent === 'Mark as read') {
                            actionButton.remove();
                        }
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function markAllNotificationsAsRead() {
        fetch('<?= base_url('owner/notification/mark-all-as-read') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAdvancedNotification('Success', 'All notifications marked as read', 'success');
                    loadAllNotifications(); // Reload notifications
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function clearAllNotifications() {
        if (!confirm('Are you sure you want to delete all notifications? This action cannot be undone.')) {
            return;
        }

        fetch('<?= base_url('owner/notifications/clear-all') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAdvancedNotification('Success', 'All notifications cleared', 'success');
                    loadAllNotifications(); // Reload notifications
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function deleteNotification(notificationId) {
        fetch('<?= base_url('owner/notification/delete') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    notification_id: notificationId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const notificationElement = document.querySelector(`[data-id="${notificationId}"]`);
                    if (notificationElement) {
                        notificationElement.remove();
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // Load notifications when modal opens
    function openNotificationsModal() {
        openModal('allNotificationsModal');
        loadAllNotifications();
    }

    // ===================================================================
    // VIEW TOGGLE FUNCTIONS
    // ===================================================================

    function toggleView(section, view) {
        const container = document.getElementById(`${section}Container`);
        if (!container) return;

        // Update view classes
        container.className = container.className.replace(/view-\w+/, `view-${view}`);

        // Update toggle buttons
        const toggleButtons = container.querySelectorAll('.view-toggle-btn');
        toggleButtons.forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('onclick').includes(view)) {
                btn.classList.add('active');
            }
        });

        // Save preference
        localStorage.setItem(`${section}View`, view);
    }

    // Load saved view preferences
    document.addEventListener('DOMContentLoaded', function() {
        const sections = ['properties', 'transactions', 'appointments', 'documents'];
        sections.forEach(section => {
            const savedView = localStorage.getItem(`${section}View`) || 'grid';
            toggleView(section, savedView);
        });

        // Initialize property filters
        initializePropertyFilters();
    });

    // Initialize property filters and counts
    function initializePropertyFilters() {
        // Update initial filter results count
        const totalProperties = document.querySelectorAll('.property-card').length;
        updateFilterResults(totalProperties);

        // Add event listeners for real-time filtering
        const searchInput = document.getElementById('propertySearch');
        if (searchInput) {
            searchInput.addEventListener('input', filterProperties);
        }

        const typeFilter = document.getElementById('propertyTypeFilter');
        if (typeFilter) {
            typeFilter.addEventListener('change', filterProperties);
        }

        const statusFilter = document.getElementById('propertyStatusFilter');
        if (statusFilter) {
            statusFilter.addEventListener('change', filterProperties);
        }

        const sortFilter = document.getElementById('propertySortFilter');
        if (sortFilter) {
            sortFilter.addEventListener('change', sortProperties);
        }
    }

    // ===================================================================
    // UTILITY FUNCTIONS
    // ===================================================================

    function exportUserData() {
        showLoading();

        fetch('<?= base_url('owner/data/export') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.ok) {
                    return response.blob();
                }
                throw new Error('Export failed');
            })
            .then(blob => {
                hideLoading();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'my-data-export.json';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                showAdvancedNotification('Success', 'Data export downloaded successfully', 'success');
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to export data', 'error');
            });
    }

    function requestAccountDeletion() {
        const confirmed = confirm('Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently deleted.');

        if (!confirmed) return;

        const finalConfirm = prompt('Type "DELETE" to confirm account deletion:');

        if (finalConfirm !== 'DELETE') {
            showAdvancedNotification('Cancelled', 'Account deletion cancelled', 'info');
            return;
        }

        showLoading();

        fetch('<?= base_url('owner/account/delete') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showAdvancedNotification('Account Deleted', 'Your account has been deleted. You will be redirected to the login page.', 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('auth/login') ?>';
                    }, 3000);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to delete account', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to delete account', 'error');
            });
    }

    function openChangePasswordModal() {
        // This would open a separate change password modal
        showAdvancedNotification('Feature Coming Soon', 'Change password functionality will be implemented with a separate modal.', 'info', 5000);
    }

    // ===================================================================
    // END OF NEW MODAL FUNCTIONS
    // ===================================================================

    // Utility Functions
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhoneNumber(phone) {
        const phoneRegex = /^09[0-9]{9}$/;
        return phoneRegex.test(phone);
    }


    // ================================
    // PROPERTY FILTERING AND SEARCH
    // ================================

    // Enhanced filter properties function
    function filterProperties() {
        const searchTerm = document.getElementById('propertySearch')?.value.toLowerCase() || '';
        const propertyType = document.getElementById('propertyTypeFilter')?.value || '';
        const propertyStatus = document.getElementById('propertyStatusFilter')?.value || '';
        const propertyCards = document.querySelectorAll('.property-card');

        let visibleCount = 0;

        propertyCards.forEach(card => {
            const cardStatus = card.dataset.status;
            const cardType = card.dataset.type;
            const cardText = card.textContent.toLowerCase();

            const statusMatch = !propertyStatus || cardStatus === propertyStatus;
            const typeMatch = !propertyType || cardType === propertyType;
            const searchMatch = !searchTerm || cardText.includes(searchTerm);

            if (statusMatch && typeMatch && searchMatch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Update results count
        updateFilterResults(visibleCount);

        // Toggle empty state
        const emptyState = document.getElementById('propertiesEmptyState');
        if (emptyState) {
            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    // Sort properties function
    function sortProperties() {
        const sortBy = document.getElementById('propertySortFilter')?.value || 'date_desc';
        const container = document.getElementById('propertiesGrid');
        const propertyCards = Array.from(container.querySelectorAll('.property-card'));

        propertyCards.sort((a, b) => {
            switch (sortBy) {
                case 'date_asc':
                    return new Date(a.dataset.created || 0) - new Date(b.dataset.created || 0);
                case 'date_desc':
                    return new Date(b.dataset.created || 0) - new Date(a.dataset.created || 0);
                case 'value_asc':
                    return parseFloat(a.dataset.value || 0) - parseFloat(b.dataset.value || 0);
                case 'value_desc':
                    return parseFloat(b.dataset.value || 0) - parseFloat(a.dataset.value || 0);
                case 'name_asc':
                    return (a.dataset.name || '').localeCompare(b.dataset.name || '');
                case 'name_desc':
                    return (b.dataset.name || '').localeCompare(a.dataset.name || '');
                default:
                    return 0;
            }
        });

        // Re-append sorted cards
        propertyCards.forEach(card => container.appendChild(card));

        // Re-apply filters to ensure visibility is correct after sorting
        filterProperties();
    }

    // Clear property filters
    function clearPropertyFilters() {
        document.getElementById('propertySearch').value = '';
        document.getElementById('propertyTypeFilter').value = '';
        document.getElementById('propertyStatusFilter').value = '';
        document.getElementById('propertySortFilter').value = 'date_desc';

        // Show all property cards
        document.querySelectorAll('.property-card').forEach(card => {
            card.style.display = 'block';
        });

        // Update results count
        updateFilterResults(document.querySelectorAll('.property-card').length);

        showAdvancedNotification('Filters Cleared', 'All property filters have been reset', 'info');
    }

    // Show property map view
    function showPropertyMap() {
        // Open tax mapping in a new tab
        window.open('<?= base_url('tax-mapping') ?>', '_blank');
    }

    // Export properties to CSV
    function exportProperties() {
        showLoading();

        fetch('<?= base_url('owner/properties/export') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.ok) {
                    return response.blob();
                }
                throw new Error('Export failed');
            })
            .then(blob => {
                hideLoading();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `properties-export-${new Date().toISOString().split('T')[0]}.csv`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                showAdvancedNotification('Success', 'Properties exported successfully', 'success');
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to export properties', 'error');
            });
    }

    // Update filter results count
    function updateFilterResults(count) {
        const totalCount = document.querySelectorAll('.property-card').length;
        let resultsText = `Showing ${count} of ${totalCount} properties`;

        // Update results display if element exists
        const resultsElement = document.getElementById('filterResults');
        if (resultsElement) {
            resultsElement.textContent = resultsText;
        }
    }

    // Filter properties by status (legacy function for compatibility)
    function filterPropertiesByStatus(status = null) {
        const statusFilter = document.getElementById('propertyStatusFilter');
        if (statusFilter) {
            statusFilter.value = status || '';
            filterProperties();
        }
    }

    // Toggle property view
    function togglePropertyView(view) {
        const container = document.getElementById('propertiesContainer');
        const viewButtons = document.querySelectorAll('.property-view-btn');

        // Update active button
        viewButtons.forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-property-view="${view}"]`)?.classList.add('active');

        // Update container class
        if (!container) return;
        container.classList.remove('view-grid', 'view-list');
        container.classList.add(`view-${view}`);
    }

    function showLoading() {
        // Show loading spinner
        const loadingSpinner = document.getElementById('loadingSpinner');
        if (loadingSpinner) {
            loadingSpinner.style.display = 'block';
        }
    }

    // Check if tax declaration number already exists
    function checkTaxDeclarationExists(taxDeclarationNo) {
        if (!taxDeclarationNo) return Promise.resolve(false);

        return fetch(`<?= base_url('owner/property/check-tax-declaration/') ?>${encodeURIComponent(taxDeclarationNo)}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => data.exists || false)
            .catch(() => false);
    }

    // Add Property Modal JS

    // ================================
    // DOCUMENT HANDLER DELEGATION (avoid duplicate/legacy modal)
    // ================================
    (function() {
        try {
            // Keep a namespace to expose "new" handlers from owner-documents.js
            window.ownerDocs = window.ownerDocs || {};

            // Wrap global handlers to always delegate to new implementation if available
            window.viewDocument = (function(orig) {
                return function(id) {
                    if (window.ownerDocs && typeof window.ownerDocs.view === 'function') {
                        return window.ownerDocs.view(id);
                    }
                    if (orig && typeof orig === 'function') {
                        // Legacy fallback
                        return orig(id);
                    }
                    // Ultimate fallback: inline modal preview (no new tab) + populate Info
                    try {
                        var modalEl = document.getElementById('documentDetailsModal');
                        var container = document.getElementById('docPreviewContainer');
                        var dlBtn = document.getElementById('docDownloadBtn');
                        var openRaw = document.getElementById('docOpenRawBtn');
                        var url = '<?= base_url('owner/documents/serve/') ?>' + id;

                        if (container) {
                            container.innerHTML = '<div class="text-center text-muted"><div class="spinner-border text-primary mb-2" role="status"></div><div>Loading preview...</div></div>';
                            (function() {
                                var headCT = '';
                                fetch(url, {
                                        method: 'HEAD',
                                        credentials: 'include'
                                    })
                                    .then(function(hr) {
                                        headCT = (hr.headers.get('Content-Type') || '').toLowerCase();
                                    })
                                    .catch(function() {
                                        headCT = '';
                                    })
                                    .finally(function() {
                                        if (headCT.indexOf('image/') === 0) {
                                            container.innerHTML = '<img src="' + url + '" alt="preview" style="max-width:100%;max-height:100%;object-fit:contain;">';
                                            return;
                                        }
                                        fetch(url, {
                                                credentials: 'include'
                                            })
                                            .then(function(r) {
                                                return r.blob();
                                            })
                                            .then(function(blob) {
                                                var objectUrl = URL.createObjectURL(blob);
                                                container.innerHTML = '<iframe src="' + objectUrl + '#toolbar=1" style="width:100%;height:520px;border:0;" allow="fullscreen"></iframe>';
                                            })
                                            .catch(function() {
                                                container.innerHTML = '<div class="text-center text-muted"><i class="fas fa-file fa-2x mb-2"></i><p>Preview not available. Use Download.</p></div>';
                                            });
                                    });
                            })();
                        }
                        if (dlBtn) {
                            dlBtn.onclick = function() {
                                try {
                                    window.downloadDocument(id);
                                } catch (_) {
                                    window.location.href = '<?= base_url('owner/documents/download/') ?>' + id;
                                }
                            };
                        }
                        if (openRaw) {
                            openRaw.href = url;
                        }

                        // Populate Info table via API
                        try {
                            var metaUrl = '<?= base_url('owner/documents/view/') ?>' + id;
                            fetch(metaUrl, {
                                    method: 'GET',
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json'
                                    },
                                    credentials: 'include'
                                })
                                .then(function(r) {
                                    return r && r.ok ? r.json() : null;
                                })
                                .then(function(res) {
                                    if (!res) return;
                                    var doc = res.data || res.document || null;
                                    if (!doc && res.status === 'success' && res.data) {
                                        doc = res.data;
                                    }
                                    var tbody = document.getElementById('docMetaTable');
                                    if (doc && tbody) {
                                        var name = doc.document_name || doc.original_filename || '';
                                        var typeText = (doc.document_type || doc.file_type || '').toString().replace(/_/g, ' ');
                                        var status = (doc.verification_status || 'pending').toLowerCase();
                                        var badge = status === 'verified' ? 'success' : (status === 'rejected' ? 'danger' : 'secondary');
                                        var uploadedAt = doc.updated_at || doc.created_at || '';
                                        var size = doc.file_size ? Number(doc.file_size) : null;
                                        var related = 'N/A';
                                        if (doc.property_id) {
                                            // Build property description from available data
                                            var propertyParts = [];

                                            // Add tax declaration number if available
                                            if (doc.tax_declaration_no) {
                                                propertyParts.push('TD: ' + doc.tax_declaration_no);
                                            }

                                            // Add address components
                                            var addressParts = [];
                                            if (doc.unit_no) addressParts.push('Unit ' + doc.unit_no);
                                            if (doc.lot_no) addressParts.push('Lot ' + doc.lot_no);
                                            if (doc.block_no) addressParts.push('Block ' + doc.block_no);
                                            if (doc.street) addressParts.push(doc.street);
                                            if (doc.barangay) addressParts.push(doc.barangay);
                                            if (doc.city_municipality) addressParts.push(doc.city_municipality);

                                            if (addressParts.length > 0) {
                                                propertyParts.push(addressParts.join(', '));
                                            }

                                            // Add property classification if available
                                            if (doc.property_classification) {
                                                propertyParts.push(doc.property_classification);
                                            }

                                            if (propertyParts.length > 0) {
                                                related = propertyParts.join(' • ');
                                            } else {
                                                related = 'Property ID #' + doc.property_id;
                                            }
                                        }
                                        tbody.innerHTML =
                                            '<tr><th class="text-muted w-25">Name</th><td>' + escapeHtml(name) + '</td></tr>' +
                                            '<tr><th class="text-muted">Type</th><td>' + escapeHtml(typeText) + '</td></tr>' +
                                            '<tr><th class="text-muted">Status</th><td><span class="badge bg-' + badge + '">' + escapeHtml(status.toUpperCase()) + '</span></td></tr>' +
                                            '<tr><th class="text-muted">Uploaded</th><td>' + escapeHtml(uploadedAt) + '</td></tr>' +
                                            '<tr><th class="text-muted">File Size</th><td>' + (size !== null ? formatBytes(size) : 'N/A') + '</td></tr>' +
                                            '<tr><th class="text-muted">Related Property</th><td>' + escapeHtml(related) + '</td></tr>';
                                    }
                                })
                                .catch(function() {
                                    /* no-op */
                                });
                        } catch (e2) {
                            /* no-op */
                        }

                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal && modalEl) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).show();
                        }
                    } catch (e) {
                        /* no-op */
                    }
                };
            })(window.viewDocument);

            window.downloadDocument = (function(orig) {
                return function(id) {
                    if (window.ownerDocs && typeof window.ownerDocs.download === 'function') {
                        return window.ownerDocs.download(id);
                    }
                    if (orig && typeof orig === 'function') {
                        // Legacy fallback
                        return orig(id);
                    }
                    // Ultimate fallback: open raw download in a new tab
                    try {
                        window.open('<?= base_url('owner/documents/download/') ?>' + id, '_blank');
                    } catch (e) {
                        /* no-op */
                    }
                };
            })(window.downloadDocument);
        } catch (e) {
            // no-op
        }
    })();
</script>