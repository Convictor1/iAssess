<?php
// JavaScript placeholder file
// All JavaScript code from the original owner.php can be moved here
// For now, this is a placeholder to prevent include errors
?>

<script>
    // JavaScript functions will be included here
    // TODO: Extract JavaScript from owner_backup.php and place them here

    // Basic navigation function    
    // Global variables
    let currentStep = 1;
    let currentSection = 'dashboard';
    let selectedFiles = [];
    let currentTheme = 'light';
    let userOnlineStatus = true;
    let allowModalCloseOnOutsideClick = false; // Control modal close behavior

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

        // Show notifications section or open modal
        showSection('notifications');

        loadNotifications();
        // Optionally, you can mark all as read when viewing
        markAllAsRead();

    }


    // Close notification dropdown when clicking outside
    document.addEventListener('click', function (event) {
        const dropdown = document.querySelector('.notification-dropdown');
        if (!dropdown.contains(event.target)) {
            document.getElementById('notificationDropdownMenu').style.display = 'none';
        }
    });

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
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('active');
            document.getElementById('profileDropdownMenu').classList.remove('show');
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
            window.location.href = '<?= base_url('auth/logout') ?>';
        }, 1000);
    }

    // Navigation functions
    function showSection(sectionName) {
        // Hide all sections
        document.querySelectorAll('.content-section').forEach(section => {
            section.classList.remove('active');
        });

        // Show selected section
        document.getElementById(sectionName).classList.add('active');

        // Update navigation active states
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
        currentSection = sectionName;
    }

    // Modal functions
    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
        document.body.style.overflow = 'hidden';

        // Auto-fill user data when opening transaction modal
        if (modalId === 'newTransactionModal') {
            loadAndFillUserData();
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

                    console.log('User data auto-filled successfully');
                } else {
                    showAdvancedNotification('Auto-fill Failed',
                        'Unable to load your information. Please fill manually.',
                        'warning');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error loading user data:', error);
                showAdvancedNotification('Auto-fill Error',
                    'Failed to load your information. Please fill manually.',
                    'error');
            });
    }

    // Override submitTransactionModal to use API
    function submitTransactionModal() {
        // Validate required fields
        const requiredFields = [{
            id: 'modalTransactionType',
            name: 'Transaction Type'
        },
        {
            id: 'modalRequestorName',
            name: 'Requestor Name'
        },
        {
            id: 'modalContactNumber',
            name: 'Contact Number'
        },
        {
            id: 'modalEmailAddress',
            name: 'Email Address'
        },
        {
            id: 'modalPurpose',
            name: 'Purpose'
        }
        ];

        const missingFields = [];
        for (const field of requiredFields) {
            const element = document.getElementById(field.id);
            if (!element || !element.value.trim()) {
                missingFields.push(field.name);
            }
        }

        if (missingFields.length > 0) {
            showAdvancedNotification('Validation Error',
                'Please fill in the following required fields: ' + missingFields.join(', '),
                'warning');
            return;
        }

        // Validate email format
        const email = document.getElementById('modalEmailAddress').value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showAdvancedNotification('Validation Error', 'Please enter a valid email address', 'warning');
            return;
        }

        // Validate contact number
        const contactNumber = document.getElementById('modalContactNumber').value;
        const phoneRegex = /^[0-9+\-\s()]{10,15}$/;
        if (!phoneRegex.test(contactNumber)) {
            showAdvancedNotification('Validation Error', 'Please enter a valid contact number', 'warning');
            return;
        }

        if (!document.getElementById('modalTermsAccepted').checked) {
            showAdvancedNotification('Terms Required', 'Please accept the terms and conditions to continue', 'warning');
            return;
        }

        showLoading();

        // Ensure cert_copies is always at least 1
        let certCopies = document.getElementById('modalCertCopies')?.value || '1';
        if (parseInt(certCopies) < 1) {
            certCopies = '1';
        }

        const transactionData = {
            transaction_type: document.getElementById('modalTransactionType')?.value || '',
            sub_type: document.getElementById('modalSubTransaction')?.value || '',
            tax_declaration_no: document.getElementById('modalTaxDeclarationNo')?.value || '',
            title_number: document.getElementById('modalTitleNumber')?.value || '',
            unit_no: document.getElementById('modalUnitNo')?.value || '',
            lot_no: document.getElementById('modalLotNo')?.value || '',
            block_no: document.getElementById('modalBlockNo')?.value || '',
            street: document.getElementById('modalStreet')?.value || '',
            barangay: document.getElementById('modalBarangay')?.value || '',
            purpose: document.getElementById('modalPurpose')?.value || '',
            requestor_name: document.getElementById('modalRequestorName')?.value || '',
            relationship: document.getElementById('modalRelationship')?.value || '',
            contact_number: document.getElementById('modalContactNumber')?.value || '',
            email_address: document.getElementById('modalEmailAddress')?.value || '',
            requestor_address: document.getElementById('modalRequestorAddress')?.value || '',
            cert_types: document.getElementById('modalCertTypes')?.value || '',
            cert_copies: certCopies,
            priority: document.getElementById('modalPriority')?.value || 'normal',
            requirements: document.getElementById('modalRequirements')?.value || '',
            remarks: document.getElementById('modalRemarks')?.value || ''
        };

        // Make API call to create transaction
        fetch('<?= base_url('owner/transaction/create') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(transactionData)
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showAdvancedNotification('Transaction Submitted', 'Your transaction request has been submitted successfully!<br>Transaction Code: ' + data.transaction_code, 'success');
                    closeModal('newTransactionModal');
                    resetTransactionModal();
                    // Reload the page to show new transaction
                    window.location.reload();
                } else {
                    let errorMessage = data.message;
                    if (data.errors) {
                        errorMessage += '<br>Errors: ' + Object.values(data.errors).join(', ');
                    }
                    showAdvancedNotification('Error', errorMessage, 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to submit transaction', 'error');
            });
    }

    // Transaction Modal Navigation Functions with Validation
    function modalNextStep() {
        // Validate current step before proceeding
        if (!validateCurrentStep()) {
            return; // Don't proceed if validation fails
        }

        if (currentStep < 5) {
            // Hide current step
            document.getElementById(`modalStep${currentStep}`).classList.remove('active');

            // Show next step
            currentStep++;
            document.getElementById(`modalStep${currentStep}`).classList.add('active');

            // Update progress steps
            updateStepProgress();

            // Update buttons
            updateModalButtons();

            // Generate review summary if on last step
            if (currentStep === 5) {
                generateReviewSummary();
            }
        }
    }

    // Validation function for each step
    function validateCurrentStep() {
        let isValid = true;
        let errorMessages = [];

        switch (currentStep) {
            case 1: // Transaction Type
                isValid = validateStep1(errorMessages);
                break;
            case 2: // Property Information
                isValid = validateStep2(errorMessages);
                break;
            case 3: // Requestor Information
                isValid = validateStep3(errorMessages);
                break;
            case 4: // Additional Details
                isValid = validateStep4(errorMessages);
                break;
            default:
                isValid = true;
        }

        // Update step validation status
        updateStepValidationStatus(currentStep, isValid);

        if (!isValid) {
            // Show detailed validation errors in modal
            let errorHtml = '<div class="validation-errors"><h6>Please fix the following errors:</h6><ul>';
            errorMessages.forEach(error => {
                errorHtml += `<li>${error}</li>`;
            });
            errorHtml += '</ul></div>';

            // Remove existing error messages
            const existingErrors = document.querySelector('.validation-errors');
            if (existingErrors) {
                existingErrors.remove();
            }

            // Add new error messages
            const currentStepElement = document.getElementById(`modalStep${currentStep}`);
            currentStepElement.insertAdjacentHTML('afterbegin', errorHtml);

            // Scroll to top of modal to show errors
            const modalBody = document.querySelector('#newTransactionModal .modal-body');
            modalBody.scrollTop = 0;

            // Also show notification
            showAdvancedNotification('Validation Error',
                `Step ${currentStep} has validation errors. Please check the form.`,
                'warning');
        } else {
            // Remove any existing error messages
            const existingErrors = document.querySelector('.validation-errors');
            if (existingErrors) {
                existingErrors.remove();
            }
        }

        return isValid;
    }

    // Step 1 Validation: Transaction Type
    function validateStep1(errorMessages) {
        let isValid = true;

        // Validate Transaction Type
        const transactionType = document.getElementById('modalTransactionType').value.trim();
        if (!transactionType) {
            errorMessages.push('Transaction Type is required');
            markFieldAsError('modalTransactionType');
            isValid = false;
        } else {
            markFieldAsValid('modalTransactionType');
        }

        return isValid;
    }

    // Step 2 Validation: Property Information
    function validateStep2(errorMessages) {
        let isValid = true;

        // Validate Tax Declaration Number
        const taxDeclarationNo = document.getElementById('modalTaxDeclarationNo').value.trim();
        if (!taxDeclarationNo) {
            errorMessages.push('  Tax Declaration Number is required');
            markFieldAsError('modalTaxDeclarationNo');
            isValid = false;
        } else if (!/^[A-Z0-9\-]{5,20}$/i.test(taxDeclarationNo)) {
            errorMessages.push('  Tax Declaration Number must be 5-20 alphanumeric characters');
            markFieldAsError('modalTaxDeclarationNo');
            isValid = false;
        } else {
            markFieldAsValid('modalTaxDeclarationNo');
        }

        // Validate Title Number (if provided)
        const titleNumber = document.getElementById('modalTitleNumber').value.trim();
        if (titleNumber && !/^[A-Z0-9\-]{5,20}$/i.test(titleNumber)) {
            errorMessages.push('  Title Number must be 5-20 alphanumeric characters');
            markFieldAsError('modalTitleNumber');
            isValid = false;
        } else {
            markFieldAsValid('modalTitleNumber');
        }

        // Validate Street
        const street = document.getElementById('modalStreet').value.trim();
        if (!street) {
            errorMessages.push('  Street address is required');
            markFieldAsError('modalStreet');
            isValid = false;
        } else if (street.length < 5 || street.length > 100) {
            errorMessages.push('  Street address must be 5-100 characters');
            markFieldAsError('modalStreet');
            isValid = false;
        } else {
            markFieldAsValid('modalStreet');
        }

        // Validate Barangay
        const barangay = document.getElementById('modalBarangay').value.trim();
        if (!barangay) {
            errorMessages.push('• Barangay is required');
            markFieldAsError('modalBarangay');
            isValid = false;
        } else if (!/^[a-zA-Z\s\-\.]{2,50}$/.test(barangay)) {
            errorMessages.push('• Barangay must be 2-50 letters, spaces, hyphens, or periods only');
            markFieldAsError('modalBarangay');
            isValid = false;
        } else {
            markFieldAsValid('modalBarangay');
        }

        // Validate Purpose
        const purpose = document.getElementById('modalPurpose').value.trim();
        if (!purpose) {
            errorMessages.push('  Purpose/Reason is required');
            markFieldAsError('modalPurpose');
            isValid = false;
        } else if (purpose.length < 10 || purpose.length > 500) {
            errorMessages.push('  Purpose must be 10-500 characters');
            markFieldAsError('modalPurpose');
            isValid = false;
        } else {
            markFieldAsValid('modalPurpose');
        }

        return isValid;
    }

    // Step 3 Validation: Requestor Information
    function validateStep3(errorMessages) {
        let isValid = true;

        // Validate Requestor Name
        const requestorName = document.getElementById('modalRequestorName').value.trim();
        if (!requestorName) {
            errorMessages.push('  Requestor Name is required');
            markFieldAsError('modalRequestorName');
            isValid = false;
        } else if (!/^[a-zA-Z\s\-\.]{2,100}$/.test(requestorName)) {
            errorMessages.push('  Name must be 2-100 letters, spaces, hyphens, or periods only');
            markFieldAsError('modalRequestorName');
            isValid = false;
        } else {
            markFieldAsValid('modalRequestorName');
        }

        // Validate Contact Number
        const contactNumber = document.getElementById('modalContactNumber').value.trim();
        if (!contactNumber) {
            errorMessages.push('  Contact Number is required');
            markFieldAsError('modalContactNumber');
            isValid = false;
        } else if (!/^(\+63|0)[0-9]{10}$/.test(contactNumber.replace(/[\s\-\(\)]/g, ''))) {
            errorMessages.push('  Contact Number must be a valid Philippine mobile number');
            markFieldAsError('modalContactNumber');
            isValid = false;
        } else {
            markFieldAsValid('modalContactNumber');
        }

        // Validate Email Address
        const emailAddress = document.getElementById('modalEmailAddress').value.trim();
        if (!emailAddress) {
            errorMessages.push('  Email Address is required');
            markFieldAsError('modalEmailAddress');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailAddress)) {
            errorMessages.push('  Please enter a valid email address');
            markFieldAsError('modalEmailAddress');
            isValid = false;
        } else {
            markFieldAsValid('modalEmailAddress');
        }

        // Validate Requestor Address
        const requestorAddress = document.getElementById('modalRequestorAddress').value.trim();
        if (!requestorAddress) {
            errorMessages.push('  Complete Address is required');
            markFieldAsError('modalRequestorAddress');
            isValid = false;
        } else if (requestorAddress.length < 10 || requestorAddress.length > 200) {
            errorMessages.push('  Address must be 10-200 characters');
            markFieldAsError('modalRequestorAddress');
            isValid = false;
        } else {
            markFieldAsValid('modalRequestorAddress');
        }

        return isValid;
    }

    // Step 4 Validation: Additional Details
    function validateStep4(errorMessages) {
        let isValid = true;

        // Validate Certificate Copies
        const certCopies = document.getElementById('modalCertCopies').value;
        if (!certCopies || certCopies < 1 || certCopies > 10) {
            errorMessages.push('  Number of copies must be between 1 and 10');
            markFieldAsError('modalCertCopies');
            isValid = false;
        } else {
            markFieldAsValid('modalCertCopies');
        }

        // Validate Special Requirements (if provided)
        const requirements = document.getElementById('modalRequirements').value.trim();
        if (requirements && requirements.length > 200) {
            errorMessages.push('  Special Requirements must not exceed 200 characters');
            markFieldAsError('modalRequirements');
            isValid = false;
        } else {
            markFieldAsValid('modalRequirements');
        }

        // Validate Remarks (if provided)
        const remarks = document.getElementById('modalRemarks').value.trim();
        if (remarks && remarks.length > 500) {
            errorMessages.push('  Remarks must not exceed 500 characters');
            markFieldAsError('modalRemarks');
            isValid = false;
        } else {
            markFieldAsValid('modalRemarks');
        }

        return isValid;
    }

    // Helper functions to mark fields as valid/invalid
    function markFieldAsError(fieldId) {
        const field = document.getElementById(fieldId);
        if (field) {
            field.classList.add('is-invalid');
            field.classList.remove('is-valid');
        }
    }

    function markFieldAsValid(fieldId) {
        const field = document.getElementById(fieldId);
        if (field) {
            field.classList.add('is-valid');
            field.classList.remove('is-invalid');
        }
    }

    // Clear validation styles
    function clearValidationStyles() {
        const fields = document.querySelectorAll('.form-control');
        fields.forEach(field => {
            field.classList.remove('is-valid', 'is-invalid');
        });
    }

    function modalPrevStep() {
        if (currentStep > 1) {
            // Hide current step
            document.getElementById(`modalStep${currentStep}`).classList.remove('active');

            // Show previous step
            currentStep--;
            document.getElementById(`modalStep${currentStep}`).classList.add('active');

            // Update progress steps
            updateStepProgress();

            // Update buttons
            updateModalButtons();
        }
    }

    function updateStepProgress() {
        const steps = document.querySelectorAll('.form-steps .step');
        steps.forEach((step, index) => {
            if (index < currentStep) {
                step.classList.add('completed');
                step.classList.remove('active');
            } else if (index === currentStep - 1) {
                step.classList.add('active');
                step.classList.remove('completed');
            } else {
                step.classList.remove('active', 'completed');
            }
        });
    }

    function updateModalButtons() {
        const prevBtn = document.getElementById('modalPrevBtn');
        const nextBtn = document.getElementById('modalNextBtn');
        const submitBtn = document.getElementById('modalSubmitBtn');

        // Show/hide previous button
        prevBtn.style.display = currentStep > 1 ? 'inline-block' : 'none';

        // Show/hide next and submit buttons
        if (currentStep === 5) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-block';
        } else {
            nextBtn.style.display = 'inline-block';
            submitBtn.style.display = 'none';
        }
    }

    // Real-time validation event listeners - only for transaction modal
    function addRealTimeValidation() {
        // Only add listeners if the transaction modal elements exist
        const modalPropertyId = document.getElementById('modalPropertyId');
        const modalTransactionType = document.getElementById('modalTransactionType');
        const modalSubTransaction = document.getElementById('modalSubTransaction');
        const modalTaxDecNumber = document.getElementById('modalTaxDecNumber');
        const modalStreet = document.getElementById('modalStreet');
        const modalBarangay = document.getElementById('modalBarangay');
        const modalPurpose = document.getElementById('modalPurpose');
        const modalRequestorName = document.getElementById('modalRequestorName');
        const modalContactNumber = document.getElementById('modalContactNumber');
        const modalEmailAddress = document.getElementById('modalEmailAddress');
        const modalRequestorAddress = document.getElementById('modalRequestorAddress');
        const modalCertCopies = document.getElementById('modalCertCopies');
        const modalRequirements = document.getElementById('modalRequirements');
        const modalRemarks = document.getElementById('modalRemarks');

        // Step 1 fields
        if (modalPropertyId) modalPropertyId.addEventListener('change', validatePropertyId);
        if (modalTransactionType) modalTransactionType.addEventListener('change', validateTransactionType);
        if (modalSubTransaction) modalSubTransaction.addEventListener('change', validateSubTransaction);

        // Step 2 fields
        if (modalTaxDecNumber) modalTaxDecNumber.addEventListener('input', validateTaxDecNumber);
        if (modalStreet) modalStreet.addEventListener('input', validateStreet);
        if (modalBarangay) modalBarangay.addEventListener('input', validateBarangay);
        if (modalPurpose) modalPurpose.addEventListener('input', validatePurpose);

        // Step 3 fields
        if (modalRequestorName) modalRequestorName.addEventListener('input', validateRequestorName);
        if (modalContactNumber) modalContactNumber.addEventListener('input', validateContactNumber);
        if (modalEmailAddress) modalEmailAddress.addEventListener('input', validateEmailAddress);
        if (modalRequestorAddress) modalRequestorAddress.addEventListener('input', validateRequestorAddress);

        // Step 4 fields
        if (modalCertCopies) modalCertCopies.addEventListener('input', validateCertCopies);
        if (modalRequirements) modalRequirements.addEventListener('input', validateRequirements);
        if (modalRemarks) modalRemarks.addEventListener('input', validateRemarks);
    }

    // Individual field validation functions
    function validatePropertyId() {
        const field = document.getElementById('modalPropertyId');
        const value = field.value;

        if (!value) {
            markFieldAsError('modalPropertyId');
        } else {
            markFieldAsValid('modalPropertyId');
        }
    }

    function validateTransactionType() {
        const field = document.getElementById('modalTransactionType');
        const value = field.value;

        if (!value) {
            markFieldAsError('modalTransactionType');
        } else {
            markFieldAsValid('modalTransactionType');
        }
    }

    function validateSubTransaction() {
        const field = document.getElementById('modalSubTransaction');
        const value = field.value;

        if (!value) {
            markFieldAsError('modalSubTransaction');
        } else {
            markFieldAsValid('modalSubTransaction');
        }
    }

    function validateTaxDecNumber() {
        const field = document.getElementById('modalTaxDecNumber');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalTaxDecNumber');
        } else if (!/^[0-9\-]+$/.test(value) || value.length < 8 || value.length > 20) {
            markFieldAsError('modalTaxDecNumber');
        } else {
            markFieldAsValid('modalTaxDecNumber');
        }
    }

    function validateStreet() {
        const field = document.getElementById('modalStreet');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalStreet');
        } else if (value.length < 2 || value.length > 100) {
            markFieldAsError('modalStreet');
        } else {
            markFieldAsValid('modalStreet');
        }
    }

    function validateBarangay() {
        const field = document.getElementById('modalBarangay');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalBarangay');
        } else if (value.length < 2 || value.length > 100) {
            markFieldAsError('modalBarangay');
        } else {
            markFieldAsValid('modalBarangay');
        }
    }

    function validatePurpose() {
        const field = document.getElementById('modalPurpose');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalPurpose');
        } else if (value.length < 10 || value.length > 500) {
            markFieldAsError('modalPurpose');
        } else {
            markFieldAsValid('modalPurpose');
        }
    }

    function validateRequestorName() {
        const field = document.getElementById('modalRequestorName');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalRequestorName');
        } else if (!/^[a-zA-Z\s\-\.]{2,100}$/.test(value)) {
            markFieldAsError('modalRequestorName');
        } else {
            markFieldAsValid('modalRequestorName');
        }
    }

    function validateContactNumber() {
        const field = document.getElementById('modalContactNumber');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalContactNumber');
        } else if (!/^(\+63|0)[0-9]{10}$/.test(value.replace(/[\s\-\(\)]/g, ''))) {
            markFieldAsError('modalContactNumber');
        } else {
            markFieldAsValid('modalContactNumber');
        }
    }

    function validateEmailAddress() {
        const field = document.getElementById('modalEmailAddress');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalEmailAddress');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            markFieldAsError('modalEmailAddress');
        } else {
            markFieldAsValid('modalEmailAddress');
        }
    }

    function validateRequestorAddress() {
        const field = document.getElementById('modalRequestorAddress');
        const value = field.value.trim();

        if (!value) {
            markFieldAsError('modalRequestorAddress');
        } else if (value.length < 10 || value.length > 200) {
            markFieldAsError('modalRequestorAddress');
        } else {
            markFieldAsValid('modalRequestorAddress');
        }
    }

    function validateCertCopies() {
        const field = document.getElementById('modalCertCopies');
        const value = field.value;

        if (!value || value < 1 || value > 10) {
            markFieldAsError('modalCertCopies');
        } else {
            markFieldAsValid('modalCertCopies');
        }
    }

    function validateRequirements() {
        const field = document.getElementById('modalRequirements');
        const value = field.value.trim();

        if (value && value.length > 200) {
            markFieldAsError('modalRequirements');
        } else {
            markFieldAsValid('modalRequirements');
        }
    }

    function validateRemarks() {
        const field = document.getElementById('modalRemarks');
        const value = field.value.trim();
        const charCount = document.getElementById('remarksCharCount');

        if (charCount) {
            const remaining = 500 - value.length;
            charCount.textContent = `${value.length}/500 characters`;

            if (remaining < 50) {
                charCount.className = 'character-count danger';
            } else if (remaining < 100) {
                charCount.className = 'character-count warning';
            } else {
                charCount.className = 'character-count';
            }
        }

        if (value && value.length > 500) {
            markFieldAsError('modalRemarks');
        } else {
            markFieldAsValid('modalRemarks');
        }
    }

    function validatePurpose() {
        const field = document.getElementById('modalPurpose');
        const value = field.value.trim();
        const charCount = document.getElementById('purposeCharCount');

        if (charCount) {
            const remaining = 500 - value.length;
            charCount.textContent = `${value.length}/500 characters`;

            if (remaining < 50) {
                charCount.className = 'character-count danger';
            } else if (remaining < 100) {
                charCount.className = 'character-count warning';
            } else {
                charCount.className = 'character-count';
            }
        }

        if (!value) {
            markFieldAsError('modalPurpose');
        } else if (value.length < 10 || value.length > 500) {
            markFieldAsError('modalPurpose');
        } else {
            markFieldAsValid('modalPurpose');
        }
    }

    function validateRequirements() {
        const field = document.getElementById('modalRequirements');
        const value = field.value.trim();
        const charCount = document.getElementById('requirementsCharCount');

        if (charCount) {
            const remaining = 200 - value.length;
            charCount.textContent = `${value.length}/200 characters`;

            if (remaining < 20) {
                charCount.className = 'character-count danger';
            } else if (remaining < 50) {
                charCount.className = 'character-count warning';
            } else {
                charCount.className = 'character-count';
            }
        }

        if (value && value.length > 200) {
            markFieldAsError('modalRequirements');
        } else {
            markFieldAsValid('modalRequirements');
        }
    }

    // Update step validation indicators based on validation
    function updateStepValidationStatus(stepNumber, isValid) {
        const step = document.querySelector(`.form-steps .step:nth-child(${stepNumber})`);
        if (step) {
            step.classList.remove('completed', 'error');
            if (stepNumber < currentStep) {
                step.classList.add(isValid ? 'completed' : 'error');
            }
        }
    }

    // Validate all previous steps when moving forward
    function validateAllPreviousSteps() {
        const errorMessages = [];
        let allValid = true;

        if (currentStep > 1) {
            const step1Valid = validateStep1([]);
            updateStepValidationStatus(1, step1Valid);
            if (!step1Valid) allValid = false;
        }

        if (currentStep > 2) {
            const step2Valid = validateStep2([]);
            updateStepValidationStatus(2, step2Valid);
            if (!step2Valid) allValid = false;
        }

        if (currentStep > 3) {
            const step3Valid = validateStep3([]);
            updateStepValidationStatus(3, step3Valid);
            if (!step3Valid) allValid = false;
        }

        if (currentStep > 4) {
            const step4Valid = validateStep4([]);
            updateStepValidationStatus(4, step4Valid);
            if (!step4Valid) allValid = false;
        }

        return allValid;
    }

    function generateReviewSummary() {
        const summaryContainer = document.getElementById('modalReviewSummary');

        const summary = `
                <div class="review-summary">
                    <div class="summary-section">
                        <h5><i class="fas fa-file-alt"></i> Transaction Details</h5>
                        <p><strong>Type:</strong> ${document.getElementById('modalTransactionType').value || 'Not specified'}</p>
                        <p><strong>Sub-Type:</strong> ${document.getElementById('modalSubTransaction').value || 'Not specified'}</p>
                        <p><strong>Purpose:</strong> ${document.getElementById('modalPurpose').value || 'Not specified'}</p>
                    </div>
                    
                    <div class="summary-section">
                        <h5><i class="fas fa-home"></i> Property Information</h5>
                        <p><strong>Tax Declaration:</strong> ${document.getElementById('modalTaxDeclarationNo').value || 'Not specified'}</p>
                        <p><strong>Address:</strong> ${document.getElementById('modalStreet').value || ''}, ${document.getElementById('modalBarangay').value || ''}</p>
                    </div>
                    
                    <div class="summary-section">
                        <h5><i class="fas fa-user"></i> Requestor Information</h5>
                        <p><strong>Name:</strong> ${document.getElementById('modalRequestorName').value || 'Not specified'}</p>
                        <p><strong>Contact:</strong> ${document.getElementById('modalContactNumber').value || 'Not specified'}</p>
                        <p><strong>Email:</strong> ${document.getElementById('modalEmailAddress').value || 'Not specified'}</p>
                    </div>
                    
                    <div class="summary-section">
                        <h5><i class="fas fa-cog"></i> Additional Details</h5>
                        <p><strong>Priority:</strong> ${document.getElementById('modalPriority').value || 'Normal'}</p>
                        <p><strong>Requirements:</strong> ${document.getElementById('modalRequirements').value || 'None specified'}</p>
                    </div>
                </div>
            `;

        summaryContainer.innerHTML = summary;
    }

    function updateSubTransaction() {
        const transactionType = document.getElementById('modalTransactionType').value;
        const subTransactionSelect = document.getElementById('modalSubTransaction');

        // Clear existing options
        subTransactionSelect.innerHTML = '<option value="">Select Sub-Transaction</option>';

        // Add options based on transaction type
        let options = [];
        switch (transactionType) {
            case 'assessment':
                options = [{
                    value: 'new_construction',
                    text: 'New Construction'
                },
                {
                    value: 'improvement',
                    text: 'Property Improvement'
                },
                {
                    value: 'revaluation',
                    text: 'Property Revaluation'
                }
                ];
                break;
            case 'certification':
                options = [{
                    value: 'tax_clearance',
                    text: 'Tax Clearance'
                },
                {
                    value: 'zonal_value',
                    text: 'Zonal Valuation'
                },
                {
                    value: 'true_copy',
                    text: 'True Copy of Tax Declaration'
                }
                ];
                break;
            case 'transfer':
                options = [{
                    value: 'sale',
                    text: 'Sale/Transfer'
                },
                {
                    value: 'inheritance',
                    text: 'Inheritance'
                },
                {
                    value: 'donation',
                    text: 'Donation'
                }
                ];
                break;
            case 'revision':
                options = [{
                    value: 'correction',
                    text: 'Data Correction'
                },
                {
                    value: 'update',
                    text: 'Information Update'
                },
                {
                    value: 'cancellation',
                    text: 'Cancellation'
                }
                ];
                break;
        }

        // Add options to select
        options.forEach(option => {
            const optionElement = document.createElement('option');
            optionElement.value = option.value;
            optionElement.textContent = option.text;
            subTransactionSelect.appendChild(optionElement);
        });
    }

    function resetTransactionModal() {
        // Reset step counter
        currentStep = 1;

        // Hide all steps except first
        document.querySelectorAll('.form-step').forEach((step, index) => {
            if (index === 0) {
                step.classList.add('active');
            } else {
                step.classList.remove('active');
            }
        });

        // Reset progress steps
        updateStepProgress();
        updateModalButtons();

        // Clear all form fields
        const formFields = [
            'modalTransactionType', 'modalSubTransaction', 'modalTaxDeclarationNo',
            'modalTitleNumber', 'modalUnitNo', 'modalLotNo', 'modalBlockNo',
            'modalStreet', 'modalBarangay', 'modalPurpose', 'modalRequestorName',
            'modalRelationship', 'modalContactNumber', 'modalEmailAddress',
            'modalRequestorAddress', 'modalCertTypes', 'modalCertCopies',
            'modalPriority', 'modalRequirements', 'modalRemarks'
        ];

        formFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.value = '';
            }
        });

        // Uncheck terms checkbox
        const termsCheckbox = document.getElementById('modalTermsAccepted');
        if (termsCheckbox) {
            termsCheckbox.checked = false;
        }
    }

    // Calendar helper functions
    function resetCalendarSelection() {
        selectedDate = null;
        selectedTime = null;

        const selectedDateInfo = document.getElementById('selectedDateInfo');
        if (selectedDateInfo) {
            selectedDateInfo.style.display = 'none';
        }

        const proceedBtn = document.getElementById('proceedBtn');
        if (proceedBtn) {
            proceedBtn.style.display = 'none';
        }
    }

    // Additional utility functions
    function resetAppointmentForm() {
        const appointmentFields = [
            'appointmentType', 'appointmentProperty', 'appointmentReason',
            'preferredAssessor', 'appointmentPriority', 'appointmentNotes'
        ];

        appointmentFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.value = '';
            }
        });

        resetCalendarSelection();
    }

    // Loading and other utility functions
    function showLoading() {
        const loadingElement = document.getElementById('loading');
        if (loadingElement) {
            loadingElement.style.display = 'flex';
        }
    }

    function hideLoading() {
        const loadingElement = document.getElementById('loading');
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
                return 'fa-info-circle';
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
                return '#17a2b8';
        }
    }

    // Profile and Property Edit Modal Functions
    function saveProfileModal() {
        closeModal('profileEditModal');
    }

    function editPropertyFromModal() {
        closeModal('propertyViewModal');
        openModal('propertyEditModal');
    }

    function savePropertyEdit() {
        closeModal('propertyEditModal');
    }

    // Property Modal Functions
    function savePropertyModal() {
        closeModal('propertyModal');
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
                        <p><strong>Land Area:</strong> ${property.land_area ? property.land_area + ' sq.m' : 'N/A'}</p>
                        <p><strong>Floor Area:</strong> ${property.floor_area ? property.floor_area + ' sq.m' : 'N/A'}</p>
                        <p><strong>Year Constructed:</strong> ${property.year_constructed || 'N/A'}</p>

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
                    document.getElementById('editPropertyId').value = property.id || '';
                    document.getElementById('editTaxDeclarationNo').value = property.tax_declaration_no || '';
                    document.getElementById('editTitleNumber').value = property.title_number || '';
                    document.getElementById('editPropertyType').value = property.property_type || '';
                    document.getElementById('editPropertyClassification').value = property.property_classification || '';
                    document.getElementById('editUnitNo').value = property.unit_no || '';
                    document.getElementById('editLotNo').value = property.lot_no || '';
                    document.getElementById('editBlockNo').value = property.block_no || '';
                    document.getElementById('editStreet').value = property.street || '';
                    document.getElementById('editBarangay').value = property.barangay || '';
                    document.getElementById('editCityMunicipality').value = property.city_municipality || '';
                    document.getElementById('editProvince').value = property.province || '';
                    document.getElementById('editZipCode').value = property.zip_code || '';
                    document.getElementById('editLandArea').value = property.land_area || '';
                    document.getElementById('editFloorArea').value = property.floor_area || '';
                    document.getElementById('editMarketValue').value = property.market_value || '';
                    document.getElementById('editYearConstructed').value = property.year_constructed || '';
                    document.getElementById('editBoundariesNorth').value = property.boundaries_north || '';
                    document.getElementById('editBoundariesSouth').value = property.boundaries_south || '';
                    document.getElementById('editBoundariesEast').value = property.boundaries_east || '';
                    document.getElementById('editBoundariesWest').value = property.boundaries_west || '';
                    document.getElementById('editPropertyNotes').value = property.notes || '';
                    openModal('propertyEditModal');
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
        if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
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
                        showAdvancedNotification('Success', data.message, 'success');
                        // Optionally, refresh the property list or remove the deleted property from the UI
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to delete property', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to delete property', 'error');
                });
        }
    }

    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    // Property Modal Functions
    function savePropertyModal() {
        // Get form data from modal
        const formData = {
            tax_declaration_no: document.getElementById('newTaxDeclarationNo')?.value.trim(),
            title_number: document.getElementById('newTitleNumber')?.value.trim(),
            property_type: document.getElementById('newPropertyType')?.value,
            property_classification: document.getElementById('newPropertyClassification')?.value.trim(),
            unit_no: document.getElementById('newUnitNo')?.value.trim(),
            lot_no: document.getElementById('newLotNo')?.value.trim(),
            block_no: document.getElementById('newBlockNo')?.value.trim(),
            street: document.getElementById('newStreet')?.value.trim(),
            barangay: document.getElementById('newBarangay')?.value.trim(),
            city_municipality: document.getElementById('newCityMunicipality')?.value.trim(),
            province: document.getElementById('newProvince')?.value.trim(),
            zip_code: document.getElementById('newZipCode')?.value.trim(),
            land_area: document.getElementById('newLandArea')?.value.trim(),
            floor_area: document.getElementById('newFloorArea')?.value.trim(),
            market_value: document.getElementById('newMarketValue')?.value.trim(),
            year_constructed: document.getElementById('newYearConstructed')?.value.trim(),
            boundaries_north: document.getElementById('newBoundariesNorth')?.value.trim(),
            boundaries_south: document.getElementById('newBoundariesSouth')?.value.trim(),
            boundaries_east: document.getElementById('newBoundariesEast')?.value.trim(),
            boundaries_west: document.getElementById('newBoundariesWest')?.value.trim(),
            notes: document.getElementById('newPropertyNotes')?.value.trim()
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
            'newTaxDeclarationNo', 'newTitleNumber', 'newPropertyType',
            'newPropertyClassification', 'newUnitNo', 'newLotNo', 'newBlockNo',
            'newStreet', 'newBarangay', 'newCityMunicipality', 'newProvince',
            'newZipCode', 'newLandArea', 'newFloorArea', 'newMarketValue',
            'newYearConstructed', 'newBoundariesNorth', 'newBoundariesSouth',
            'newBoundariesEast', 'newBoundariesWest', 'newPropertyNotes'
        ];

        formFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.value = '';
            }
        });
    }

    // Transaction Management Functions
    let currentTransactionId = null;

    function viewTransaction(transactionId) {
        currentTransactionId = transactionId;
        showLoading();

        fetch(`<?= base_url('owner/transactions/view/') ?>${transactionId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    displayTransactionDetails(data.transaction);
                    openModal('viewTransactionModal');
                } else {
                    showAdvancedNotification('Error', 'Failed to load transaction details', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to load transaction details', 'error');
            });


    }


    function displayTransactionDetails(transaction) {
        const content = document.getElementById('transactionViewContent');
        if (!content) return;

        const statusBadge = getStatusBadge(transaction.status);
        const priorityBadge = getPriorityBadge(transaction.priority);

        // Transaction Info
        const transactionInfo = `
            <div class="card mb-3">
                <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Transaction Information</h5>
                </div>
                <div class="card-body">
                <p><strong>Transaction Code:</strong> ${transaction.transaction_code}</p>
                <p><strong>Type:</strong> ${transaction.transaction_type}</p>
                <p><strong>Sub-Type:</strong> ${transaction.sub_type || 'N/A'}</p>
                <p><strong>Status:</strong> ${statusBadge}</p>
                <p><strong>Priority:</strong> ${priorityBadge}</p>
                <p><strong>Created:</strong> ${transaction.created_at ? new Date(transaction.created_at).toLocaleDateString() : 'N/A'}</p>
                <p><strong>Purpose:</strong> ${transaction.purpose || 'N/A'}</p>
                </div>
            </div>
            `;

        // Property Info
        const propertyInfo = `
            <div class="card mb-3">
                <div class="card-header">
                <h5><i class="fas fa-home"></i> Property Information</h5>
                </div>
                <div class="card-body">
                <p><strong>Tax Declaration No:</strong> ${transaction.tax_declaration_no || 'N/A'}</p>
                <p><strong>Title Number:</strong> ${transaction.title_number || 'N/A'}</p>
                <p><strong>Address:</strong> ${transaction.street || 'N/A'}, ${transaction.barangay || 'N/A'}</p>
                <p><strong>Unit/Lot/Block:</strong> ${transaction.unit_no || 'N/A'} / ${transaction.lot_no || 'N/A'} / ${transaction.block_no || 'N/A'}</p>
                </div>
            </div>
            `;

        // Requestor Info
        const requestorInfo = `
            <div class="card mb-3">
                <div class="card-header">
                <h5><i class="fas fa-user"></i> Requestor Information</h5>
                </div>
                <div class="card-body">
                <p><strong>Name:</strong> ${transaction.requestor_name || 'N/A'}</p>
                <p><strong>Contact:</strong> ${transaction.contact_number || 'N/A'}</p>
                <p><strong>Email:</strong> ${transaction.email_address || 'N/A'}</p>
                <p><strong>Address:</strong> ${transaction.requestor_address || 'N/A'}</p>
                <p><strong>Relationship:</strong> ${transaction.relationship || 'N/A'}</p>
                </div>
            </div>
            `;

        // Additional Details
        let additionalDetails = '';
        if (transaction.requirements || transaction.remarks) {
            additionalDetails = `
                <div class="card mb-3">
                <div class="card-header">
                    <h5><i class="fas fa-clipboard-list"></i> Additional Details</h5>
                </div>
                <div class="card-body">
                    ${transaction.requirements ? `<p><strong>Requirements:</strong> ${transaction.requirements}</p>` : ''}
                    ${transaction.remarks ? `<p><strong>Remarks:</strong> ${transaction.remarks}</p>` : ''}
                </div>
                </div>
            `;
        }

        content.innerHTML = `
            <div class="row">
                <div class="col-md-6">${transactionInfo}</div>
                <div class="col-md-6">${propertyInfo}</div>
            </div>
            <div class="row">
                <div class="col-md-12">${requestorInfo}</div>
            </div>
            ${additionalDetails ? `<div class="row"><div class="col-md-12">${additionalDetails}</div></div>` : ''}
            `;
    }

    function editTransaction(transactionId) {
        currentTransactionId = transactionId;
        showLoading();

        fetch(`<?= base_url('owner/transaction/edit/') ?>${transactionId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    displayTransactionEditForm(data.transaction);
                    openModal('editTransactionModal');
                } else {
                    showAdvancedNotification('Error', 'Failed to load transaction for editing', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to load transaction for editing', 'error');
            });
    }

    function displayTransactionEditForm(transaction) {
        const content = document.getElementById('editTransactionContent');

        content.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Transaction Type</label>
                            <select class="form-control" id="editTransactionType">
                                <option value="assessment" ${transaction.transaction_type === 'assessment' ? 'selected' : ''}>Assessment</option>
                                <option value="certification" ${transaction.transaction_type === 'certification' ? 'selected' : ''}>Certification</option>
                                <option value="transfer" ${transaction.transaction_type === 'transfer' ? 'selected' : ''}>Transfer</option>
                                <option value="revision" ${transaction.transaction_type === 'revision' ? 'selected' : ''}>Revision</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Priority</label>
                            <select class="form-control" id="editPriority">
                                <option value="normal" ${transaction.priority === 'normal' ? 'selected' : ''}>Normal</option>
                                <option value="high" ${transaction.priority === 'high' ? 'selected' : ''}>High</option>
                                <option value="urgent" ${transaction.priority === 'urgent' ? 'selected' : ''}>Urgent</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Purpose</label>
                    <textarea class="form-control" id="editPurpose" rows="3">${transaction.purpose || ''}</textarea>
                </div>
                <div class="form-group">
                    <label>Requirements</label>
                    <textarea class="form-control" id="editRequirements" rows="2">${transaction.requirements || ''}</textarea>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" id="editRemarks" rows="3">${transaction.remarks || ''}</textarea>
                </div>
            `;
    }

    function saveTransactionEdit() {
        if (!currentTransactionId) {
            showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
            return;
        }

        const formData = {
            transaction_type: document.getElementById('editTransactionType').value,
            priority: document.getElementById('editPriority').value,
            purpose: document.getElementById('editPurpose').value,
            requirements: document.getElementById('editRequirements').value,
            remarks: document.getElementById('editRemarks').value
        };

        showLoading();

        fetch(`<?= base_url('owner/transaction/update/') ?>${currentTransactionId}`, {
            method: 'PUT',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showAdvancedNotification('Success', 'Transaction updated successfully', 'success');
                    closeModal('editTransactionModal');
                    // Refresh the transactions table
                    window.location.reload();
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to update transaction', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to update transaction', 'error');
            });
    }
    // Cancel Transaction Modal Logic
    let cancelTransactionId = null;

    function cancelTransaction(transactionId) {
        if (!transactionId) {
            showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
            return;
        }

        cancelTransactionId = transactionId;
        showLoading();

        // Fetch transaction info for confirmation modal
        fetch(`<?= base_url('owner/transactions/view/') ?>${transactionId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success && data.transaction) {
                    // Fill transaction info in modal
                    const infoDiv = document.getElementById('cancelTransactionInfo');
                    if (infoDiv) {
                        infoDiv.innerHTML = `
                    <p><strong>Transaction Code:</strong> ${data.transaction.transaction_code}</p>
                    <p><strong>Type:</strong> ${data.transaction.transaction_type}</p>
                    <p><strong>Status:</strong> ${getStatusBadge(data.transaction.status)}</p>
                    <p><strong>Purpose:</strong> ${data.transaction.purpose || 'N/A'}</p>
                `;
                    }
                    openModal('cancelTransactionModal');
                } else {
                    showAdvancedNotification('Error', 'Failed to load transaction info', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to load transaction info', 'error');
            });
    }

    function confirmCancelTransaction() {
        if (!cancelTransactionId) {
            showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
            return;
        }

        showLoading();

        fetch(`<?= base_url('owner/transaction/cancel/') ?>${cancelTransactionId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showAdvancedNotification('Success', 'Transaction cancelled successfully.', 'success');
                    closeModal('cancelTransactionModal');
                    window.location.reload();
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to cancel transaction', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to cancel transaction', 'error');
            });
    }

    function editTransactionFromView() {
        closeModal('viewTransactionModal');
        editTransaction(currentTransactionId);
    }

    function getStatusBadge(status) {
        const statusClasses = {
            'pending': 'badge-warning',
            'processing': 'badge-info',
            'completed': 'badge-success',
            'cancelled': 'badge-danger',
            'rejected': 'badge-danger'
        };

        const className = statusClasses[status] || 'badge-secondary';
        return `<span class="badge ${className}">${status ? status.charAt(0).toUpperCase() + status.slice(1) : 'N/A'}</span>`;
    }

    function getPriorityBadge(priority) {
        const priorityClasses = {
            'normal': 'badge-secondary',
            'high': 'badge-warning',
            'urgent': 'badge-danger'
        };

        const className = priorityClasses[priority] || 'badge-secondary';
        return `<span class="badge ${className}">${priority ? priority.charAt(0).toUpperCase() + priority.slice(1) : 'Normal'}</span>`;
    }

    // Loading and other utility functions
    function showLoading() {
        const loadingElement = document.getElementById('loading');
        if (loadingElement) {
            loadingElement.style.display = 'flex';
        }
    }

    function hideLoading() {
        const loadingElement = document.getElementById('loading');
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

        // Initialize real-time validation (only if transaction modal exists)
        if (document.getElementById('modalTransactionType')) {
            addRealTimeValidation();
        }

        // Setup character counters for appointment modal (only if it exists)
        if (document.getElementById('appointmentReason')) {
            setupCharacterCounters();
        }

        // Initialize simple appointment modal
        initSimpleAppointmentModal();

        // Start real-time updates
        setInterval(updateHeaderClockWithCalendar, 1000);
        setInterval(updateUserStatus, 30000); // Check user status every 30 seconds


    });

    // Simple appointment system - no complex state management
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
    } // Load time slots for selected date
    function loadSimpleTimeSlots() {
        if (!simpleSelectedDate) return;

        const container = document.getElementById('simpleTimeSlots');
        if (!container) return;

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
                    throw new Error(`
        HTTP $ {
            response.status
        }: $ {
            response.statusText
        }
        `);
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

        slots.forEach(slot => {
            let className = 'simple-time-slot';
            let onclick = '';
            let title = '';

            if (!slot.available) {
                className += ' unavailable';
                if (slot.reason === 'past_time') {
                    title = 'Time not available (requires 1-hour advance booking)';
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

        if (!hasAvailableSlots) {
            html += `
                    <div class="time-slots-empty mt-3">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        <div>No available time slots for this date</div>
                        <small class="text-muted">Please choose another date</small>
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
            assigned_assessor: document.getElementById('simpleAssessor')?.value || null,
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

    // ================================
    // APPOINTMENTS JAVASCRIPT FUNCTIONS
    // ================================

    // Appointment filtering
    function filterAppointments(status = null) {
        const searchText = document.getElementById('appointmentSearch')?.value?.toLowerCase() || '';
        document.querySelectorAll('#appointmentsTable tbody tr').forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            let matchesStatus = true;
            if (status === 'upcoming') {
                matchesStatus = (rowStatus === 'pending' || rowStatus === 'confirmed');
            } else if (status === 'completed') {
                matchesStatus = (rowStatus === 'completed');
            } else if (status === 'cancelled') {
                matchesStatus = (rowStatus === 'cancelled');
            } else if (status) {
                matchesStatus = (rowStatus === status);
            }
            const matchesSearch = !searchText || row.textContent.toLowerCase().includes(searchText);
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }

    // Appointment details modal
    function viewAppointment(id) {
        showLoading();
        fetch(`<?= base_url('owner/appointment/view/') ?>${id}`, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(data => {
                hideLoading();
                if (data.success && data.appointment) {
                    const a = data.appointment;
                    document.getElementById('appointmentDetailsContent').innerHTML = `
                    <div>
                        <h5 class="fw-bold mb-2">${escapeHtml(a.title)}</h5>
                        <div class="mb-2">
                            <span class="badge bg-info">${ucwords(a.appointment_type.replace(/_/g, ' '))}</span>
                            <span class="badge bg-secondary ms-2">${a.status}</span>
                        </div>
                        <div class="mb-2"><i class="fas fa-calendar-alt"></i> ${formatDateTime(a.appointment_date)}</div>
                        <div class="mb-2"><i class="fas fa-user"></i> Assessor: ${a.assessor_name || 'Any'}</div>
                        <div class="mb-2"><i class="fas fa-home"></i> Property: ${a.property_name || 'N/A'}</div>
                        <div class="mb-2"><i class="fas fa-align-left"></i> ${escapeHtml(a.description)}</div>
                        ${a.notes ? `<div class="mt-2 text-muted"><i class="fas fa-sticky-note"></i> ${escapeHtml(a.notes)}</div>` : ''}
                    </div>
                `;
                    openModal('viewAppointmentModal');
                } else {
                    showAdvancedNotification('Error', 'Failed to load appointment details', 'error');
                }
            })
            .catch(() => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to load appointment details', 'error');
            });
    }

    // Reschedule appointment
    function rescheduleAppointment(id) {
        if (!id) {
            showAdvancedNotification('Error', 'Invalid appointment ID', 'error');
            return;
        }
        showLoading();
        fetch(`<?= base_url('owner/appointment/view/') ?>${id}`, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(data => {
                hideLoading();
                if (data.success && data.appointment) {
                    rescheduleCurrentAppointment = data.appointment;
                    document.getElementById('rescheduleAppointmentId').value = data.appointment.id;
                    document.getElementById('currentAppointmentDateTime').innerHTML =
                        `<strong>${formatDateTime(data.appointment.appointment_date)}</strong>`;
                    // Pre-fill date
                    const dateInput = document.getElementById('rescheduleDate');
                    const apptDate = data.appointment.appointment_date.split(' ')[0];
                    dateInput.value = apptDate;
                    dateInput.min = new Date().toISOString().split('T')[0];
                    rescheduleSelectedDate = apptDate;
                    rescheduleSelectedTime = data.appointment.appointment_date.split(' ')[1]?.substring(0, 5) || null;
                    document.getElementById('rescheduleNotes').value = data.appointment.notes || '';
                    loadRescheduleTimeSlots();
                    openModal('rescheduleAppointmentModal');
                    updateRescheduleValidation();
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to load appointment', 'error');
                }
            })
            .catch(() => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to load appointment', 'error');
            });
    }

    // Cancel appointment
    function cancelAppointment(id) {
        if (confirm('Are you sure you want to cancel this appointment?')) {
            showLoading();
            fetch(`<?= base_url('owner/appointment/cancel/') ?>${id}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            })
                .then(r => r.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAdvancedNotification('Cancelled', 'Appointment cancelled successfully.', 'success');
                        setTimeout(() => window.location.reload(), 1200);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to cancel appointment', 'error');
                    }
                })
                .catch(() => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to cancel appointment', 'error');
                });
        }
    }

    // ================================
    // UTILITY FUNCTIONS
    // ================================

    // Escape HTML for safe display
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    // Convert to title case
    function ucwords(str) {
        return (str || '').replace(/(^|\s)\S/g, l => l.toUpperCase());
    }

    // Format date and time
    function formatDateTime(dt) {
        const d = new Date(dt);
        return d.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }

    // ================================
    // TRANSACTIONS JAVASCRIPT FUNCTIONS
    // ================================

    // Transaction filtering
    function filterTransactions(status = null) {
        const searchText = document.getElementById('transactionSearch')?.value?.toLowerCase() || '';
        // Update active filter tab
        document.querySelectorAll('.transactions-controls .filter-tab').forEach(tab => {
            tab.classList.remove('active');
            const filterType = tab.getAttribute('data-filter');
            if ((status === null && filterType === 'all') || filterType === status) {
                tab.classList.add('active');
            }
        });

        // Filter transaction cards
        document.querySelectorAll('.transaction-card').forEach(card => {
            const cardStatus = card.getAttribute('data-status');
            let matchesStatus = true;

            if (status && status !== 'all') {
                matchesStatus = (cardStatus === status);
            }

            const matchesSearch = !searchText || card.textContent.toLowerCase().includes(searchText);
            card.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }

    // Update transaction stats when filtering
    function updateTransactionStats() {
        const visibleCards = document.querySelectorAll('.transaction-card[style=""], .transaction-card:not([style])');
        const statCards = document.querySelectorAll('.stat-card');

        let pending = 0, processing = 0, completed = 0, total = 0;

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
    document.addEventListener('DOMContentLoaded', function () {
        // Set up transaction search with debouncing
        const transactionSearch = document.getElementById('transactionSearch');
        if (transactionSearch) {
            let searchTimeout;
            transactionSearch.addEventListener('input', function () {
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

        // Show section-specific notification
        showAdvancedNotification('Navigation', `Switched to ${sectionName.charAt(0).toUpperCase() + sectionName.slice(1)} section`, 'info', 1500);
    }

    // Initialize enhanced features on page load
    document.addEventListener('DOMContentLoaded', function () {
        // Add click handlers to notification items
        document.querySelectorAll('.notification-item').forEach((item, index) => {
            item.addEventListener('click', function () {
                const id = this.getAttribute('data-id') || index + 1;
                handleNotificationClick(id);
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function (event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const notificationPanel = document.getElementById('notificationPanel');

            // Close profile dropdown if clicking outside
            if (profileDropdown && !profileDropdown.contains(event.target)) {
                closeProfileDropdown();
            }
        });

        // Handle escape key to close panels
        document.addEventListener('keydown', function (event) {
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

        console.log('Enhanced profile and notification system initialized');
    });

    // Property Modal Functions
    function saveNewProperty() {
        // Get form data from modal
        const formData = {
            tax_declaration_no: document.getElementById('newTaxDeclarationNo')?.value.trim(),
            title_number: document.getElementById('newTitleNumber')?.value.trim(),
            property_type: document.getElementById('newPropertyType')?.value,
            property_classification: document.getElementById('newPropertyClassification')?.value.trim(),
            unit_no: document.getElementById('newUnitNo')?.value.trim(),
            lot_no: document.getElementById('newLotNo')?.value.trim(),
            block_no: document.getElementById('newBlockNo')?.value.trim(),
            street: document.getElementById('newStreet')?.value.trim(),
            barangay: document.getElementById('newBarangay')?.value.trim(),
            city_municipality: document.getElementById('newCityMunicipality')?.value.trim(),
            province: document.getElementById('newProvince')?.value.trim(),
            zip_code: document.getElementById('newZipCode')?.value.trim(),
            land_area: document.getElementById('newLandArea')?.value.trim(),
            floor_area: document.getElementById('newFloorArea')?.value.trim(),
            market_value: document.getElementById('newMarketValue')?.value.trim(),
            year_constructed: document.getElementById('newYearConstructed')?.value.trim(),
            boundaries_north: document.getElementById('newBoundariesNorth')?.value.trim(),
            boundaries_south: document.getElementById('newBoundariesSouth')?.value.trim(),
            boundaries_east: document.getElementById('newBoundariesEast')?.value.trim(),
            boundaries_west: document.getElementById('newBoundariesWest')?.value.trim(),
            notes: document.getElementById('newPropertyNotes')?.value.trim()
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
            'newTaxDeclarationNo', 'newTitleNumber', 'newPropertyType',
            'newPropertyClassification', 'newUnitNo', 'newLotNo', 'newBlockNo',
            'newStreet', 'newBarangay', 'newCityMunicipality', 'newProvince',
            'newZipCode', 'newLandArea', 'newFloorArea', 'newMarketValue',
            'newYearConstructed', 'newBoundariesNorth', 'newBoundariesSouth',
            'newBoundariesEast', 'newBoundariesWest', 'newPropertyNotes'
        ];

        formFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.value = '';
            }
        });
    }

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
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to upload document', 'error');
            });
    }

    // Document view function
    function viewDocument(documentId) {
        currentDocumentId = documentId;
        if (!documentId) {
            showAdvancedNotification('Error', 'Invalid document ID', 'error');
            return;
        }

        showLoading();

        fetch(`<?= base_url('owner/documents/view/') ?>${documentId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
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
                if (data.status === 'success' && data.data) {
                    const doc = data.data;
                    const details = document.getElementById('documentDetails');
                    const preview = document.getElementById('documentPreview');

                    // Format document details
                    details.innerHTML = `
                        <div class="document-details">
                            <h4 class="mb-3">${escapeHtml(doc.document_name)}</h4>
                            <div class="document-meta-grid">
                                <div class="meta-item">
                                    <strong>Type:</strong> ${doc.document_type.replace(/_/g, ' ').toUpperCase()}
                                </div>
                                <div class="meta-item">
                                    <strong>Status:</strong> 
                                    <span class="badge badge-${doc.verification_status}">
                                        ${doc.verification_status.toUpperCase()}
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <strong>Uploaded:</strong> ${formatDate(doc.created_at)}
                                </div>
                                <div class="meta-item">
                                    <strong>File Size:</strong> ${formatBytes(doc.file_size)}
                                </div>
                                ${doc.property_id ? `
                                <div class="meta-item">
                                    <strong>Related Property:</strong> ${escapeHtml(doc.property_name || 'N/A')}
                                </div>
                                ` : ''}
                            </div>
                            ${doc.notes ? `
                            <div class="document-notes mt-3">
                                <strong>Notes:</strong>
                                <p class="text-muted">${escapeHtml(doc.notes)}</p>
                            </div>
                            ` : ''}
                        </div>
                    `;

                    // Setup preview
                    if (doc.preview_url) {
                        let previewUrl = doc.preview_url;
                        if (!previewUrl.startsWith('http') && !previewUrl.startsWith('/')) {
                            previewUrl = `<?= base_url() ?>${previewUrl}`;
                        } else if (previewUrl.startsWith('/') && !previewUrl.startsWith('//')) {
                            previewUrl = `<?= base_url() ?>${previewUrl.substring(1)}`;
                        }

                        const cacheBuster = new Date().getTime();
                        previewUrl += (previewUrl.includes('?') ? '&' : '?') + `t=${cacheBuster}`;

                        preview.innerHTML = `
                            <div class="preview-container">
                                ${doc.mime_type && doc.mime_type.startsWith('image/')
                                ? `<img src="${previewUrl}" alt="Document Preview" class="img-fluid">`
                                : doc.mime_type === 'application/pdf'
                                    ? `<iframe src="${previewUrl}" class="document-preview-frame"></iframe>`
                                    : `<div class="file-download-preview">
                                            <i class="fas fa-file-alt fa-3x"></i>
                                            <p>Preview not available for this file type</p>
                                            <a href="${previewUrl}" target="_blank" class="btn btn-primary">
                                                <i class="fas fa-download"></i> Download File
                                            </a>
                                        </div>`
                            }
                            </div>
                        `;
                    } else {
                        preview.innerHTML = `
                            <div class="no-preview">
                                <i class="fas fa-file-alt fa-3x"></i>
                                <p>Preview not available for this document</p>
                            </div>
                        `;
                    }

                    openModal('viewDocumentModal');
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to load document details', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error viewing document:', error);
                showAdvancedNotification('Error', 'Failed to load document details. Please try again.', 'error');
            });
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

    // Document download function
    function downloadDocument(documentId) {
        if (!documentId) {
            showAdvancedNotification('Error', 'Invalid document ID', 'error');
            return;
        }

        showLoading();

        fetch(`<?= base_url('owner/documents/download/') ?>${documentId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                if (response.ok) return response.blob();
                throw new Error('Download failed');
            })
            .then(blob => {
                hideLoading();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `document-${documentId}`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                a.remove();
            })
            .catch(error => {
                hideLoading();
                showAdvancedNotification('Error', 'Failed to download document', 'error');
            });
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
    function openSimpleAppointmentModal() {
        openModal('simpleAppointmentModal');
        initSimpleAppointmentModal();
    }

    function resetSimpleForm() {
        const form = document.getElementById('simpleAppointmentForm');
        if (form) {
            form.reset();
        }

        simpleSelectedDate = null;
        simpleSelectedTime = null;

        const timeSlots = document.getElementById('simpleTimeSlots');
        if (timeSlots) {
            timeSlots.innerHTML = '<p class="text-muted mb-0">Please select a date first</p>';
        }

        const summary = document.getElementById('simpleSelectedSummary');
        if (summary) {
            summary.style.display = 'none';
        }

        updateSimpleValidation();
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
    document.addEventListener('DOMContentLoaded', function () {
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
            docFileField.addEventListener('change', function (e) {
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

    // ================================
    // ENHANCED PROPERTY MANAGEMENT FUNCTIONS
    // ================================
    let selectedPropertyImages = [];
    let modalTaxDecList = [];

    // Property Modal Functions
    function saveNewProperty() {
        // Validate form before submission
        if (!validatePropertyForm()) {
            return;
        }

        const formData = new FormData();

        // Basic property information
        formData.append('tax_declaration_no', document.getElementById('newTaxDeclarationNo')?.value.trim());
        formData.append('title_number', document.getElementById('newTitleNumber')?.value.trim());
        formData.append('property_type', document.getElementById('newPropertyType')?.value);
        formData.append('property_classification', document.getElementById('newPropertyClassification')?.value.trim());
        formData.append('unit_no', document.getElementById('newUnitNo')?.value.trim());
        formData.append('lot_no', document.getElementById('newLotNo')?.value.trim());
        formData.append('block_no', document.getElementById('newBlockNo')?.value.trim());
        formData.append('street', document.getElementById('newStreet')?.value.trim());
        formData.append('barangay', document.getElementById('newBarangay')?.value);
        formData.append('city_municipality', document.getElementById('newCityMunicipality')?.value.trim());
        formData.append('province', document.getElementById('newProvince')?.value.trim());
        formData.append('zip_code', document.getElementById('newZipCode')?.value.trim());
        formData.append('land_area', document.getElementById('newLandArea')?.value.trim());
        formData.append('floor_area', document.getElementById('newFloorArea')?.value.trim());
        formData.append('market_value', document.getElementById('newMarketValue')?.value.trim());
        formData.append('year_constructed', document.getElementById('newYearConstructed')?.value.trim());
        formData.append('boundaries_north', document.getElementById('newBoundariesNorth')?.value.trim());
        formData.append('boundaries_south', document.getElementById('newBoundariesSouth')?.value.trim());
        formData.append('boundaries_east', document.getElementById('newBoundariesEast')?.value.trim());
        formData.append('boundaries_west', document.getElementById('newBoundariesWest')?.value.trim());
        formData.append('property_notes', document.getElementById('newPropertyNotes')?.value.trim());
        formData.append('property_status', document.getElementById('newPropertyStatus')?.value);
        formData.append('property_use', document.getElementById('newPropertyUse')?.value);

        // Add property images
        selectedPropertyImages.forEach((file, index) => {
            formData.append(`property_images[]`, file);
        });

        showLoading();

        fetch('<?= base_url('owner/property/create') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showAdvancedNotification('Success', 'Property added successfully!', 'success');
                    resetPropertyForm();
                    closeModal('addPropertyModal');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to add property', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to add property', 'error');
            });
    }

    function validatePropertyForm() {
        const requiredFields = [
            { id: 'newTaxDeclarationNo', name: 'Tax Declaration Number' },
            { id: 'newPropertyType', name: 'Property Type' },
            { id: 'newStreet', name: 'Street' },
            { id: 'newBarangay', name: 'Barangay' },
            { id: 'newLandArea', name: 'Land Area' },
            { id: 'newMarketValue', name: 'Market Value' },
            { id: 'propertyTermsAccepted', name: 'Terms Acceptance' }
        ];

        let isValid = true;
        const missingFields = [];

        for (const field of requiredFields) {
            const element = document.getElementById(field.id);
            if (!element) continue;

            if (field.id === 'propertyTermsAccepted') {
                if (!element.checked) {
                    missingFields.push(field.name);
                    isValid = false;
                }
            } else {
                if (!element.value.trim()) {
                    missingFields.push(field.name);
                    isValid = false;
                }
            }
        }

        if (!isValid) {
            showAdvancedNotification('Validation Error',
                'Please fill in the following required fields: ' + missingFields.join(', '), 'error');
        }

        return isValid;
    }

    function resetPropertyForm() {
        const formFields = [
            'newTaxDeclarationNo', 'newTitleNumber', 'newPropertyType',
            'newPropertyClassification', 'newUnitNo', 'newLotNo', 'newBlockNo',
            'newStreet', 'newBarangay', 'newCityMunicipality', 'newProvince',
            'newZipCode', 'newLandArea', 'newFloorArea', 'newMarketValue',
            'newYearConstructed', 'newBoundariesNorth', 'newBoundariesSouth',
            'newBoundariesEast', 'newBoundariesWest', 'newPropertyNotes',
            'newPropertyStatus', 'newPropertyUse', 'propertyTermsAccepted'
        ];

        formFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                if (field.type === 'checkbox') {
                    field.checked = false;
                } else {
                    field.value = '';
                }
            }
        });

        // Clear image selection
        selectedPropertyImages = [];
        clearImagePreviews();
        updatePropertyFormValidation();
    }

    // Image Upload Functions
    function handleImageSelection(files) {
        const maxFiles = 10;
        const maxSize = 5 * 1024 * 1024; // 5MB

        // Validate file count
        if (selectedPropertyImages.length + files.length > maxFiles) {
            showAdvancedNotification('Too Many Files', `Maximum ${maxFiles} images allowed`, 'error');
            return;
        }

        // Validate each file
        for (let file of files) {
            if (!file.type.startsWith('image/')) {
                showAdvancedNotification('Invalid File Type', 'Only image files are allowed', 'error');
                continue;
            }

            if (file.size > maxSize) {
                showAdvancedNotification('File Too Large', `${file.name} exceeds 5MB limit`, 'error');
                continue;
            }

            selectedPropertyImages.push(file);
        }

        displayImagePreviews();
        updatePropertyFormValidation();
    }

    function displayImagePreviews() {
        const container = document.getElementById('imagePreviewContainer');
        if (!container) return;

        container.innerHTML = '';

        selectedPropertyImages.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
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

    function removePropertyImage(index) {
        selectedPropertyImages.splice(index, 1);
        displayImagePreviews();
        updatePropertyFormValidation();
    }

    function clearImagePreviews() {
        const container = document.getElementById('imagePreviewContainer');
        if (container) {
            container.innerHTML = '';
        }
        document.getElementById('propertyImages').value = '';
    }

    function updatePropertyFormValidation() {
        const saveBtn = document.getElementById('savePropertyBtn');
        if (!saveBtn) return;

        const taxDecNo = document.getElementById('newTaxDeclarationNo')?.value.trim();
        const propertyType = document.getElementById('newPropertyType')?.value;
        const street = document.getElementById('newStreet')?.value.trim();
        const barangay = document.getElementById('newBarangay')?.value;
        const landArea = document.getElementById('newLandArea')?.value.trim();
        const marketValue = document.getElementById('newMarketValue')?.value.trim();
        const termsAccepted = document.getElementById('propertyTermsAccepted')?.checked;

        const isValid = taxDecNo && propertyType && street && barangay && landArea && marketValue && termsAccepted;
        saveBtn.disabled = !isValid;
    }

    // ================================
    // ENHANCED TRANSACTION MODAL FUNCTIONS
    // ================================
    let currentModalStep = 1;

    // Transaction Modal Multi-step Functions
    function modalNextStep() {
        if (!validateModalStep(currentModalStep)) {
            return;
        }

        if (currentModalStep < 5) {
            document.getElementById(`modalStep${currentModalStep}`).classList.remove('active');
            currentModalStep++;
            document.getElementById(`modalStep${currentModalStep}`).classList.add('active');
            updateModalButtons();
            updateModalProgress();

            if (currentModalStep === 5) {
                generateModalReviewSummary();
            }
        }
    }

    function modalPrevStep() {
        if (currentModalStep > 1) {
            document.getElementById(`modalStep${currentModalStep}`).classList.remove('active');
            currentModalStep--;
            document.getElementById(`modalStep${currentModalStep}`).classList.add('active');
            updateModalButtons();
            updateModalProgress();
        }
    }

    function validateModalStep(step) {
        let isValid = true;
        const errorMessages = [];

        switch (step) {
            case 1: // Transaction Type
                const transactionType = document.getElementById('modalTransactionType')?.value;
                if (!transactionType) {
                    errorMessages.push('Please select a transaction type');
                    isValid = false;
                }
                break;

            case 2: // Property Information
                const ownerName = document.getElementById('modalOwnerName')?.value.trim();
                const location = document.getElementById('modalLocation')?.value.trim();
                const barangay = document.getElementById('modalBarangay')?.value;
                const purpose = document.getElementById('modalPurpose')?.value.trim();

                if (!ownerName) {
                    errorMessages.push('Owner name is required');
                    isValid = false;
                }
                if (!location) {
                    errorMessages.push('Property location is required');
                    isValid = false;
                }
                if (!barangay) {
                    errorMessages.push('Barangay selection is required');
                    isValid = false;
                }
                if (!purpose || purpose.length < 10) {
                    errorMessages.push('Purpose must be at least 10 characters');
                    isValid = false;
                }
                break;

            case 3: // Requestor Information
                const requestorName = document.getElementById('modalRequestorName')?.value.trim();
                const contactNumber = document.getElementById('modalContactNumber')?.value.trim();
                const emailAddress = document.getElementById('modalEmailAddress')?.value.trim();
                const requestorAddress = document.getElementById('modalRequestorAddress')?.value.trim();

                if (!requestorName) {
                    errorMessages.push('Requestor name is required');
                    isValid = false;
                }
                if (!contactNumber) {
                    errorMessages.push('Contact number is required');
                    isValid = false;
                }
                if (!emailAddress || !isValidEmail(emailAddress)) {
                    errorMessages.push('Valid email address is required');
                    isValid = false;
                }
                if (!requestorAddress) {
                    errorMessages.push('Complete address is required');
                    isValid = false;
                }
                break;

            case 4: // Additional Details
                const certCopies = document.getElementById('modalCertCopies')?.value;
                if (certCopies && (certCopies < 1 || certCopies > 10)) {
                    errorMessages.push('Number of copies must be between 1 and 10');
                    isValid = false;
                }
                break;
        }

        if (!isValid) {
            showAdvancedNotification('Validation Error', errorMessages.join(', '), 'error');
        }

        return isValid;
    }

    function updateModalButtons() {
        const prevBtn = document.getElementById('modalPrevBtn');
        const nextBtn = document.getElementById('modalNextBtn');
        const submitBtn = document.getElementById('modalSubmitBtn');

        if (prevBtn) prevBtn.style.display = currentModalStep > 1 ? 'inline-block' : 'none';
        if (nextBtn) nextBtn.style.display = currentModalStep < 5 ? 'inline-block' : 'none';
        if (submitBtn) submitBtn.style.display = currentModalStep === 5 ? 'inline-block' : 'none';
    }

    function updateModalProgress() {
        const steps = document.querySelectorAll('.form-steps .step');
        steps.forEach((step, index) => {
            step.classList.remove('active', 'completed');
            if (index < currentModalStep - 1) {
                step.classList.add('completed');
            } else if (index === currentModalStep - 1) {
                step.classList.add('active');
            }
        });
    }

    function generateModalReviewSummary() {
        const summaryContainer = document.getElementById('modalReviewSummary');
        if (!summaryContainer) return;

        const transactionType = document.getElementById('modalTransactionType')?.value || 'Not specified';
        const ownerName = document.getElementById('modalOwnerName')?.value || 'Not specified';
        const location = document.getElementById('modalLocation')?.value || 'Not specified';
        const barangay = document.getElementById('modalBarangay')?.value || 'Not specified';
        const requestorName = document.getElementById('modalRequestorName')?.value || 'Not specified';
        const contactNumber = document.getElementById('modalContactNumber')?.value || 'Not specified';
        const purpose = document.getElementById('modalPurpose')?.value || 'Not specified';

        const summary = `
            <div class="review-summary">
                <div class="summary-section">
                    <h5><i class="fas fa-file-alt"></i> Transaction Details</h5>
                    <p><strong>Type:</strong> ${transactionType}</p>
                    <p><strong>Purpose:</strong> ${purpose}</p>
                </div>
                
                <div class="summary-section">
                    <h5><i class="fas fa-home"></i> Property Information</h5>
                    <p><strong>Owner:</strong> ${ownerName}</p>
                    <p><strong>Location:</strong> ${location}, ${barangay}</p>
                </div>
                
                <div class="summary-section">
                    <h5><i class="fas fa-user"></i> Requestor Information</h5>
                    <p><strong>Name:</strong> ${requestorName}</p>
                    <p><strong>Contact:</strong> ${contactNumber}</p>
                </div>
            </div>
        `;

        summaryContainer.innerHTML = summary;
    }

    // Tax Declaration Number Functions for Transaction Modal
    function addTaxDecNumber() {
        const input = document.getElementById('modalTaxDecInput');
        const value = input?.value.trim();

        if (!value) {
            showAdvancedNotification('Error', 'Please enter a tax declaration number', 'error');
            return;
        }

        if (value.length > 200) {
            showAdvancedNotification('Error', 'Maximum 200 characters allowed', 'error');
            return;
        }

        if (modalTaxDecList.includes(value.toUpperCase())) {
            showAdvancedNotification('Error', 'This tax declaration number already exists', 'error');
            return;
        }

        if (modalTaxDecList.length >= 10) {
            showAdvancedNotification('Error', 'Maximum 10 tax declaration numbers allowed', 'error');
            return;
        }

        modalTaxDecList.push(value.toUpperCase());
        input.value = '';
        renderModalTaxDecList();
    }

    function renderModalTaxDecList() {
        const container = document.getElementById('modalTaxDecList');
        if (!container) return;

        container.innerHTML = '';

        modalTaxDecList.forEach((taxDec, index) => {
            const item = document.createElement('div');
            item.className = 'tax-dec-item';
            item.innerHTML = `
                <span class="tax-dec-number">${taxDec}</span>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeModalTaxDec(${index})">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(item);
        });
    }

    function removeModalTaxDec(index) {
        modalTaxDecList.splice(index, 1);
        renderModalTaxDecList();
    }

    function resetTransactionModal() {
        currentModalStep = 1;
        modalTaxDecList = [];

        // Reset all form fields
        const form = document.querySelector('#newTransactionModal form');
        if (form) {
            form.reset();
        }

        // Reset modal display
        document.querySelectorAll('#newTransactionModal .form-step').forEach((step, index) => {
            step.classList.toggle('active', index === 0);
        });

        renderModalTaxDecList();
        updateModalButtons();
        updateModalProgress();
    }

    // Utility Functions
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    // Initialize form validation on page load
    document.addEventListener('DOMContentLoaded', function () {
        // Property form validation
        const propertyFormFields = [
            'newTaxDeclarationNo', 'newPropertyType', 'newStreet', 'newBarangay',
            'newLandArea', 'newMarketValue', 'propertyTermsAccepted'
        ];

        propertyFormFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.addEventListener('change', updatePropertyFormValidation);
                field.addEventListener('input', updatePropertyFormValidation);
            }
        });

        // Character count for purpose field
        const purposeField = document.getElementById('modalPurpose');
        if (purposeField) {
            purposeField.addEventListener('input', function () {
                const charCount = document.getElementById('purposeCharCount');
                if (charCount) {
                    const count = this.value.length;
                    charCount.textContent = `${count}/500 characters`;
                    charCount.className = count > 450 ? 'character-count warning' : 'character-count';
                }
            });
        }
    });

    // // ===================================================================
    // // NEW MULTI-STEP ASSESSOR SERVICE MODAL FUNCTIONS
    // // ===================================================================

    // // Global variables for the new assessor service modal
    // let selectedService = null;
    // let serviceCurrentStep = 1;
    // let serviceTaxDecList = [];
    // let serviceFormData = {};

    // // Service definitions based on the 12 City Assessor External Services
    // const assessorServices = {
    //     'transfer_ownership': {
    //         name: 'Transfer of Ownership of Real Property',
    //         description: 'Transfer or change ownership to new property owner and update records',
    //         fee: 100.00,
    //         processingTime: '2 Hours, 50 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Deed of Conveyance duly registered with the Register of Deeds',
    //             '1 Electronic copy of the Title',
    //             'Transfer tax fee',
    //             'Processing Fee',
    //             '1 copy of sketch/subdivision Plan (if necessary)',
    //             'Latest Tax Declaration',
    //             '1 copy of Special Power of Attorney (if necessary)',
    //             '1 copy of Certificate Authorizing Registration'
    //         ]
    //     },
    //     'annotation_levy': {
    //         name: 'Annotation of Levy/Attachment/Lis Pendens',
    //         description: 'Reflect levy/attachment/lis pendens on tax declaration by court order',
    //         fee: 100.00,
    //         processingTime: '30 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Court Order duly registered with the Register of Deeds',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'assessment_building': {
    //         name: 'Assessment of Building and Machinery',
    //         description: 'Assessment of newly constructed buildings and newly installed machineries',
    //         fee: 300.00,
    //         processingTime: '8 Hours',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy Building Permit/Occupancy Permit',
    //             '1 copy Sworn Statement of the Owner of the Building/Machinery',
    //             '1 copy Latest Tax Declaration of the Lot where the building is constructed or machinery is installed',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cancellation_levy': {
    //         name: 'Cancellation of Levy/Attachment/Lis Pendens',
    //         description: 'Cancel levy/attachment/lis pendens annotation on tax declaration',
    //         fee: 100.00,
    //         processingTime: '30 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Court Order duly registered with the Register of Deeds',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cancellation_building': {
    //         name: 'Cancellation of Real Property-Building',
    //         description: 'Cancel tax declaration of real property-building from assessment roll',
    //         fee: 300.00,
    //         processingTime: '8 Hours',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             'Inspection Report',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cert_landholding': {
    //         name: 'Certificate of Landholding',
    //         description: 'Information that a person is the declared owner of aggregate real properties',
    //         fee: 200.00,
    //         processingTime: '15 Minutes',
    //         needsProperty: false,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cert_land_improvements': {
    //         name: 'Certificate of Land with Improvements',
    //         description: 'Certifies building/machinery constructed/installed on declared owner\'s land',
    //         fee: 200.00,
    //         processingTime: '15 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cert_latest_tax': {
    //         name: 'Certificate of Latest and Existing Tax Declaration',
    //         description: 'Attests that tax declaration exists and is latest until general revision',
    //         fee: 200.00,
    //         processingTime: '15 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cert_no_improvement': {
    //         name: 'Certificate of No Improvement',
    //         description: 'Shows no building or improvements erected on the lot',
    //         fee: 200.00,
    //         processingTime: '15 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'certified_copy_tax': {
    //         name: 'Certified True Copy of Tax Declaration',
    //         description: 'Secondary proof of ownership issued for taxation purposes',
    //         fee: 200.00,
    //         processingTime: '15 Minutes',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ]
    //     },
    //     'cert_no_property': {
    //         name: 'Certificate of No Real Property',
    //         description: 'Certifies no real property is declared under person\'s name in Iriga City',
    //         fee: 200.00,
    //         processingTime: '15 Minutes',
    //         needsProperty: false,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ],
    //         specialFields: [
    //             {
    //                 type: 'textarea',
    //                 id: 'names_to_search',
    //                 label: 'Names to be Searched *',
    //                 placeholder: 'Enter name(s) to be searched (use semicolon for multiple names)',
    //                 required: true,
    //                 description: 'For multiple names, separate with semicolon (;)'
    //             }
    //         ]
    //     },
    //     'history_trace': {
    //         name: 'History Trace Tax Declaration',
    //         description: 'Chronological order of tax declaration from first assessment to present',
    //         fee: 200.00,
    //         processingTime: '5 Days',
    //         needsProperty: true,
    //         requirements: [
    //             'Duly accomplished request form',
    //             '1 copy of Authorization from property owner',
    //             '1 valid identification card',
    //             'Processing Fee'
    //         ],
    //         specialFields: [
    //             {
    //                 type: 'select',
    //                 id: 'traceback_year',
    //                 label: 'Traceback Year',
    //                 options: [
    //                     { value: 'current', text: 'Current Year' },
    //                     { value: 'custom', text: 'Specify Year' }
    //                 ],
    //                 description: 'Select the year for the history trace'
    //             },
    //             {
    //                 type: 'number',
    //                 id: 'custom_year',
    //                 label: 'Custom Year',
    //                 placeholder: 'YYYY',
    //                 min: 1970,
    //                 max: new Date().getFullYear(),
    //                 condition: 'traceback_year=custom',
    //                 description: 'Enter specific year (1970-present)'
    //             }
    //         ]
    //     }
    // };

    // // Service selection function
    // function selectService(serviceKey) {
    //     // Clear previous selection
    //     document.querySelectorAll('.service-card').forEach(card => {
    //         card.classList.remove('selected');
    //     });

    //     // Select new service
    //     const serviceCard = document.querySelector(`[data-service="${serviceKey}"]`);
    //     if (serviceCard) {
    //         serviceCard.classList.add('selected');
    //     }

    //     selectedService = serviceKey;
    //     const service = assessorServices[serviceKey];

    //     if (service) {
    //         // Show selected service info
    //         const infoDiv = document.getElementById('selectedServiceInfo');
    //         const detailsDiv = document.getElementById('selectedServiceDetails');

    //         if (infoDiv && detailsDiv) {
    //             detailsDiv.innerHTML = `
    //                 <div class="selected-service-card">
    //                     <h6>${service.name}</h6>
    //                     <p>${service.description}</p>
    //                     <div class="service-meta">
    //                         <span class="service-fee">₱${service.fee.toFixed(2)}</span>
    //                         <span class="service-time">${service.processingTime}</span>
    //                     </div>
    //                 </div>
    //             `;
    //             infoDiv.style.display = 'block';
    //         }

    //         // Store in form data
    //         serviceFormData.serviceType = serviceKey;
    //         serviceFormData.serviceName = service.name;
    //         serviceFormData.serviceFee = service.fee;
    //     }
    // }

    // // Modal step navigation functions
    // function modalNextStep() {
    //     if (!validateServiceStep(serviceCurrentStep)) {
    //         return;
    //     }

    //     if (serviceCurrentStep < 5) {
    //         // Hide current step
    //         document.getElementById(`serviceStep${serviceCurrentStep}`).classList.remove('active');
    //         document.getElementById(`stepIndicator${serviceCurrentStep}`).classList.remove('active');

    //         // Show next step
    //         serviceCurrentStep++;
    //         document.getElementById(`serviceStep${serviceCurrentStep}`).classList.add('active');
    //         document.getElementById(`stepIndicator${serviceCurrentStep}`).classList.add('active');

    //         // Mark previous step as completed
    //         document.getElementById(`stepIndicator${serviceCurrentStep - 1}`).classList.add('completed');

    //         // Update buttons
    //         updateServiceModalButtons();

    //         // Load step-specific content
    //         if (serviceCurrentStep === 2) {
    //             loadRequirementsContent();
    //         } else if (serviceCurrentStep === 3) {
    //             loadPropertySection();
    //         } else if (serviceCurrentStep === 5) {
    //             generateServiceReviewSummary();
    //         }
    //     }
    // }

    // function modalPrevStep() {
    //     if (serviceCurrentStep > 1) {
    //         // Hide current step
    //         document.getElementById(`serviceStep${serviceCurrentStep}`).classList.remove('active');
    //         document.getElementById(`stepIndicator${serviceCurrentStep}`).classList.remove('active');

    //         // Show previous step
    //         serviceCurrentStep--;
    //         document.getElementById(`serviceStep${serviceCurrentStep}`).classList.add('active');
    //         document.getElementById(`stepIndicator${serviceCurrentStep}`).classList.add('active');

    //         // Remove completed status from current step
    //         document.getElementById(`stepIndicator${serviceCurrentStep}`).classList.remove('completed');

    //         // Update buttons
    //         updateServiceModalButtons();
    //     }
    // }

    // function updateServiceModalButtons() {
    //     const prevBtn = document.getElementById('modalPrevBtn');
    //     const nextBtn = document.getElementById('modalNextBtn');
    //     const submitBtn = document.getElementById('modalSubmitBtn');

    //     // Show/hide previous button
    //     if (prevBtn) {
    //         prevBtn.style.display = serviceCurrentStep > 1 ? 'inline-block' : 'none';
    //     }

    //     // Show/hide next and submit buttons
    //     if (serviceCurrentStep === 5) {
    //         if (nextBtn) nextBtn.style.display = 'none';
    //         if (submitBtn) submitBtn.style.display = 'inline-block';
    //     } else {
    //         if (nextBtn) nextBtn.style.display = 'inline-block';
    //         if (submitBtn) submitBtn.style.display = 'none';
    //     }
    // }

    // // Step validation functions
    // function validateServiceStep(step) {
    //     switch (step) {
    //         case 1:
    //             if (!selectedService) {
    //                 showAdvancedNotification('Selection Required', 'Please select a service type', 'warning');
    //                 return false;
    //             }
    //             return true;
    //         case 2:
    //             const acknowledged = document.getElementById('requirementsAcknowledged');
    //             if (!acknowledged || !acknowledged.checked) {
    //                 showAdvancedNotification('Acknowledgment Required', 'Please acknowledge that you have read the requirements', 'warning');
    //                 return false;
    //             }
    //             return true;
    //         case 3:
    //             return validatePropertyStep();
    //         case 4:
    //             return validateRequestorStep();
    //         default:
    //             return true;
    //     }
    // }

    // function validatePropertyStep() {
    //     const service = assessorServices[selectedService];
    //     if (!service) return true;

    //     // If service doesn't need property info, skip validation
    //     if (!service.needsProperty) return true;

    //     const ownerName = document.getElementById('modalOwnerName');
    //     const location = document.getElementById('modalLocation');
    //     const barangay = document.getElementById('modalBarangay');

    //     if (!ownerName || !ownerName.value.trim()) {
    //         showAdvancedNotification('Required Field', 'Owner\'s name is required', 'warning');
    //         return false;
    //     }

    //     if (!location || !location.value.trim()) {
    //         showAdvancedNotification('Required Field', 'Property location is required', 'warning');
    //         return false;
    //     }

    //     if (!barangay || !barangay.value.trim()) {
    //         showAdvancedNotification('Required Field', 'Barangay is required', 'warning');
    //         return false;
    //     }

    //     // Validate special fields if they exist
    //     if (service.specialFields) {
    //         for (const field of service.specialFields) {
    //             if (field.required) {
    //                 const element = document.getElementById(field.id);
    //                 if (!element || !element.value.trim()) {
    //                     showAdvancedNotification('Required Field', `${field.label.replace(' *', '')} is required`, 'warning');
    //                     return false;
    //                 }
    //             }
    //         }
    //     }

    //     return true;
    // }

    // function validateRequestorStep() {
    //     const requiredFields = [
    //         { id: 'modalRequestorName', name: 'Requestor Name' },
    //         { id: 'modalContactNumber', name: 'Contact Number' },
    //         { id: 'modalEmailAddress', name: 'Email Address' },
    //         { id: 'modalRequestorAddress', name: 'Address' },
    //         { id: 'modalPurpose', name: 'Purpose' }
    //     ];

    //     for (const field of requiredFields) {
    //         const element = document.getElementById(field.id);
    //         if (!element || !element.value.trim()) {
    //             showAdvancedNotification('Required Field', `${field.name} is required`, 'warning');
    //             return false;
    //         }
    //     }

    //     // Validate email format
    //     const email = document.getElementById('modalEmailAddress').value;
    //     if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    //         showAdvancedNotification('Invalid Email', 'Please enter a valid email address', 'warning');
    //         return false;
    //     }

    //     return true;
    // }

    // // Load requirements content
    // function loadRequirementsContent() {
    //     const service = assessorServices[selectedService];
    //     if (!service) return;

    //     const container = document.getElementById('requirementsContent');
    //     if (!container) return;

    //     let html = `
    //         <div class="requirements-list">
    //             <h5>Requirements for ${service.name}</h5>
    //             <div class="alert alert-info">
    //                 <i class="fas fa-info-circle"></i>
    //                 <strong>Processing Time:</strong> ${service.processingTime} | 
    //                 <strong>Fee:</strong> ₱${service.fee.toFixed(2)}
    //             </div>
    //             <ul class="requirements-checklist">
    //     `;

    //     service.requirements.forEach(req => {
    //         html += `<li><i class="fas fa-check text-success"></i> ${req}</li>`;
    //     });

    //     html += `
    //             </ul>
    //             <div class="alert alert-warning">
    //                 <i class="fas fa-exclamation-triangle"></i>
    //                 <strong>Important:</strong> Please bring all required documents on your scheduled appointment. 
    //                 Incomplete documents will not be processed.
    //             </div>
    //         </div>
    //     `;

    //     container.innerHTML = html;
    // }

    // // Load property section
    // function loadPropertySection() {
    //     const service = assessorServices[selectedService];
    //     if (!service) return;

    //     const propertySection = document.getElementById('propertySection');
    //     const specialFields = document.getElementById('specialFields');

    //     if (!service.needsProperty && propertySection) {
    //         propertySection.style.display = 'none';
    //     } else if (propertySection) {
    //         propertySection.style.display = 'block';
    //     }

    //     // Load special fields
    //     if (specialFields && service.specialFields) {
    //         let html = '<div class="special-fields-content"><h6>Additional Information</h6>';

    //         service.specialFields.forEach(field => {
    //             html += `<div class="form-group">`;
    //             html += `<label class="form-label">${field.label}</label>`;

    //             if (field.type === 'textarea') {
    //                 html += `<textarea class="form-control" id="${field.id}" placeholder="${field.placeholder || ''}" ${field.required ? 'required' : ''}></textarea>`;
    //             } else if (field.type === 'select') {
    //                 html += `<select class="form-control" id="${field.id}" ${field.required ? 'required' : ''}>`;
    //                 field.options.forEach(option => {
    //                     html += `<option value="${option.value}">${option.text}</option>`;
    //                 });
    //                 html += `</select>`;
    //             } else if (field.type === 'number') {
    //                 html += `<input type="number" class="form-control" id="${field.id}" placeholder="${field.placeholder || ''}" min="${field.min || ''}" max="${field.max || ''}" ${field.required ? 'required' : ''}`;
    //                 if (field.condition) {
    //                     html += ` style="display: none;"`;
    //                 }
    //                 html += `>`;
    //             }

    //             if (field.description) {
    //                 html += `<small class="form-text text-muted">${field.description}</small>`;
    //             }

    //             html += `</div>`;
    //         });

    //         html += '</div>';
    //         specialFields.innerHTML = html;

    //         // Add event listeners for conditional fields
    //         service.specialFields.forEach(field => {
    //             if (field.condition) {
    //                 const [conditionField, conditionValue] = field.condition.split('=');
    //                 const triggerElement = document.getElementById(conditionField);
    //                 const targetElement = document.getElementById(field.id);

    //                 if (triggerElement && targetElement) {
    //                     triggerElement.addEventListener('change', function () {
    //                         if (this.value === conditionValue) {
    //                             targetElement.style.display = 'block';
    //                             targetElement.previousElementSibling.style.display = 'block';
    //                         } else {
    //                             targetElement.style.display = 'none';
    //                             targetElement.previousElementSibling.style.display = 'none';
    //                             targetElement.value = '';
    //                         }
    //                     });
    //                 }
    //             }
    //         });
    //     } else if (specialFields) {
    //         specialFields.innerHTML = '';
    //     }
    // }

    // // Tax declaration number management for modal
    // function addModalTaxDecNumber() {
    //     const input = document.getElementById('modalTaxDecInput');
    //     const list = document.getElementById('modalTaxDecList');

    //     if (!input || !list) return;

    //     const value = input.value.trim();
    //     if (!value) {
    //         showAdvancedNotification('Input Required', 'Please enter a tax declaration number', 'warning');
    //         return;
    //     }

    //     if (serviceTaxDecList.includes(value)) {
    //         showAdvancedNotification('Duplicate Entry', 'This tax declaration number has already been added', 'warning');
    //         return;
    //     }

    //     serviceTaxDecList.push(value);
    //     input.value = '';

    //     updateModalTaxDecList();
    // }

    // function updateModalTaxDecList() {
    //     const list = document.getElementById('modalTaxDecList');
    //     if (!list) return;

    //     if (serviceTaxDecList.length === 0) {
    //         list.innerHTML = '';
    //         return;
    //     }

    //     let html = '<div class="tax-dec-items">';
    //     serviceTaxDecList.forEach((item, index) => {
    //         html += `
    //             <div class="tax-dec-item">
    //                 <span class="tax-dec-text">${item}</span>
    //                 <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeModalTaxDecNumber(${index})">
    //                     <i class="fas fa-times"></i>
    //                 </button>
    //             </div>
    //         `;
    //     });
    //     html += '</div>';

    //     list.innerHTML = html;
    // }

    // function removeModalTaxDecNumber(index) {
    //     serviceTaxDecList.splice(index, 1);
    //     updateModalTaxDecList();
    // }

    // // Generate review summary
    // function generateServiceReviewSummary() {
    //     const container = document.getElementById('modalReviewSummary');
    //     if (!container) return;

    //     const service = assessorServices[selectedService];
    //     if (!service) return;

    //     let html = `
    //         <div class="review-summary">
    //             <div class="summary-section">
    //                 <h5><i class="fas fa-file-alt"></i> Service Details</h5>
    //                 <div class="summary-item">
    //                     <span class="summary-label">Service Type:</span>
    //                     <span class="summary-value">${service.name}</span>
    //                 </div>
    //                 <div class="summary-item">
    //                     <span class="summary-label">Processing Fee:</span>
    //                     <span class="summary-value">₱${service.fee.toFixed(2)}</span>
    //                 </div>
    //                 <div class="summary-item">
    //                     <span class="summary-label">Processing Time:</span>
    //                     <span class="summary-value">${service.processingTime}</span>
    //                 </div>
    //             </div>
    //     `;

    //     // Property information (if applicable)
    //     if (service.needsProperty) {
    //         const ownerName = document.getElementById('modalOwnerName')?.value || '';
    //         const location = document.getElementById('modalLocation')?.value || '';
    //         const barangay = document.getElementById('modalBarangay')?.value || '';
    //         const titleNumber = document.getElementById('modalTitleNumber')?.value || '';

    //         html += `
    //             <div class="summary-section">
    //                 <h5><i class="fas fa-home"></i> Property Information</h5>
    //                 <div class="summary-item">
    //                     <span class="summary-label">Owner's Name:</span>
    //                     <span class="summary-value">${ownerName}</span>
    //                 </div>
    //                 ${titleNumber ? `
    //                 <div class="summary-item">
    //                     <span class="summary-label">Title Number:</span>
    //                     <span class="summary-value">${titleNumber}</span>
    //                 </div>` : ''}
    //                 <div class="summary-item">
    //                     <span class="summary-label">Location:</span>
    //                     <span class="summary-value">${location}, ${barangay}</span>
    //                 </div>
    //                 ${serviceTaxDecList.length > 0 ? `
    //                 <div class="summary-item">
    //                     <span class="summary-label">Tax Declaration Numbers:</span>
    //                     <span class="summary-value">${serviceTaxDecList.join(', ')}</span>
    //                 </div>` : ''}
    //             </div>
    //         `;
    //     }

    //     // Requestor information
    //     const requestorName = document.getElementById('modalRequestorName')?.value || '';
    //     const contactNumber = document.getElementById('modalContactNumber')?.value || '';
    //     const emailAddress = document.getElementById('modalEmailAddress')?.value || '';
    //     const purpose = document.getElementById('modalPurpose')?.value || '';

    //     html += `
    //         <div class="summary-section">
    //             <h5><i class="fas fa-user"></i> Requestor Information</h5>
    //             <div class="summary-item">
    //                 <span class="summary-label">Name:</span>
    //                 <span class="summary-value">${requestorName}</span>
    //             </div>
    //             <div class="summary-item">
    //                 <span class="summary-label">Contact:</span>
    //                 <span class="summary-value">${contactNumber}</span>
    //             </div>
    //             <div class="summary-item">
    //                 <span class="summary-label">Email:</span>
    //                 <span class="summary-value">${emailAddress}</span>
    //             </div>
    //             <div class="summary-item">
    //                 <span class="summary-label">Purpose:</span>
    //                 <span class="summary-value">${purpose}</span>
    //             </div>
    //         </div>
    //     `;

    //     html += '</div>';
    //     container.innerHTML = html;
    // }

    // // Submit assessor service request
    // function submitAssessorService() {
    //     // Final validation
    //     if (!document.getElementById('modalTermsAccepted')?.checked) {
    //         showAdvancedNotification('Terms Required', 'Please accept the terms and conditions', 'warning');
    //         return;
    //     }

    //     showLoading();

    //     const service = assessorServices[selectedService];

    //     // Collect form data
    //     const formData = {
    //         transaction_type: 'assessor_service',
    //         sub_transaction: selectedService,
    //         service_name: service.name,
    //         service_fee: service.fee,
    //         owner_name: document.getElementById('modalOwnerName')?.value || '',
    //         tax_declaration_nos: serviceTaxDecList.join(','),
    //         title_number: document.getElementById('modalTitleNumber')?.value || '',
    //         unit_no: document.getElementById('modalUnitNo')?.value || '',
    //         lot_no: document.getElementById('modalLotNo')?.value || '',
    //         block_no: document.getElementById('modalBlockNo')?.value || '',
    //         street: document.getElementById('modalStreet')?.value || '',
    //         location: document.getElementById('modalLocation')?.value || '',
    //         barangay: document.getElementById('modalBarangay')?.value || '',
    //         requestor_name: document.getElementById('modalRequestorName')?.value || '',
    //         requestor_address: document.getElementById('modalRequestorAddress')?.value || '',
    //         contact_number: document.getElementById('modalContactNumber')?.value || '',
    //         email_address: document.getElementById('modalEmailAddress')?.value || '',
    //         purpose: document.getElementById('modalPurpose')?.value || '',
    //         requirements: 'Standard requirements as per service type',
    //         priority: 'normal',
    //         status: 'pending'
    //     };

    //     // Add special fields data
    //     if (service.specialFields) {
    //         service.specialFields.forEach(field => {
    //             const element = document.getElementById(field.id);
    //             if (element && element.value) {
    //                 formData[field.id] = element.value;
    //             }
    //         });
    //     }

    //     // Submit to server
    //     fetch('<?= base_url('owner/transaction/create') ?>', {
    //         method: 'POST',
    //         headers: {
    //             'Content-Type': 'application/json',
    //             'X-Requested-With': 'XMLHttpRequest'
    //         },
    //         body: JSON.stringify(formData)
    //     })
    //         .then(response => {
    //             if (!response.ok) {
    //                 throw new Error(`HTTP error! status: ${response.status}`);
    //             }
    //             return response.json();
    //         })
    //         .then(data => {
    //             hideLoading();
    //             if (data.success) {
    //                 showAdvancedNotification('Success',
    //                     `Your ${service.name} request has been submitted successfully!<br>Transaction Code: ${data.transaction_code || 'N/A'}`,
    //                     'success', 8000);
    //                 closeModal('newTransactionModal');
    //                 resetServiceModal();
    //                 // Reload page to show new transaction
    //                 setTimeout(() => window.location.reload(), 2000);
    //             } else {
    //                 console.error('Server returned error:', data);
    //                 let errorMessage = data.message || 'Failed to submit request';
    //                 if (data.errors) {
    //                     errorMessage += '<br>Details: ' + Object.values(data.errors).join(', ');
    //                 }
    //                 showAdvancedNotification('Error', errorMessage, 'error');
    //             }
    //         })
    //         .catch(error => {
    //             hideLoading();
    //             console.error('Request failed:', error);
    //             showAdvancedNotification('Error', 'Failed to submit request. Please check your connection and try again.', 'error');
    //         });
    // }

    // // Reset service modal
    // function resetServiceModal() {
    //     // Reset variables
    //     selectedService = null;
    //     serviceCurrentStep = 1;
    //     serviceTaxDecList = [];
    //     serviceFormData = {};

    //     // Reset form
    //     const form = document.getElementById('assessorServiceForm');
    //     if (form) {
    //         form.reset();
    //     }

    //     // Reset steps
    //     document.querySelectorAll('.form-step').forEach((step, index) => {
    //         if (index === 0) {
    //             step.classList.add('active');
    //         } else {
    //             step.classList.remove('active');
    //         }
    //     });

    //     // Reset step indicators
    //     document.querySelectorAll('.step').forEach((step, index) => {
    //         step.classList.remove('active', 'completed');
    //         if (index === 0) {
    //             step.classList.add('active');
    //         }
    //     });

    //     // Reset service selection
    //     document.querySelectorAll('.service-card').forEach(card => {
    //         card.classList.remove('selected');
    //     });

    //     // Hide selected service info
    //     const infoDiv = document.getElementById('selectedServiceInfo');
    //     if (infoDiv) {
    //         infoDiv.style.display = 'none';
    //     }

    //     // Reset tax dec list
    //     const list = document.getElementById('modalTaxDecList');
    //     if (list) {
    //         list.innerHTML = '';
    //     }

    //     // Reset special fields
    //     const specialFields = document.getElementById('specialFields');
    //     if (specialFields) {
    //         specialFields.innerHTML = '';
    //     }

    //     // Reset requirements content
    //     const requirementsContent = document.getElementById('requirementsContent');
    //     if (requirementsContent) {
    //         requirementsContent.innerHTML = '';
    //     }

    //     // Reset review summary
    //     const reviewSummary = document.getElementById('modalReviewSummary');
    //     if (reviewSummary) {
    //         reviewSummary.innerHTML = '';
    //     }

    //     // Reset buttons
    //     updateServiceModalButtons();
    // }

    // // Override the modal open function to reset the service modal
    // const originalOpenModal = window.openModal;
    // window.openModal = function (modalId) {
    //     if (modalId === 'newTransactionModal') {
    //         resetServiceModal();
    //     }
    //     return originalOpenModal(modalId);
    // };

    // // Fix the showAddPropertyModal error
    // function showAddPropertyModal() {
    //     openModal('addPropertyModal');
    // }

    // // Character counter for purpose field
    // document.addEventListener('DOMContentLoaded', function () {
    //     const purposeField = document.getElementById('modalPurpose');
    //     const charCount = document.getElementById('purposeCharCount');

    //     if (purposeField && charCount) {
    //         purposeField.addEventListener('input', function () {
    //             const length = this.value.length;
    //             charCount.textContent = `${length}/500 characters`;

    //             if (length > 450) {
    //                 charCount.style.color = '#dc3545';
    //             } else if (length > 400) {
    //                 charCount.style.color = '#ffc107';
    //             } else {
    //                 charCount.style.color = '#6c757d';
    //             }
    //         });
    //     }
    // });
// Multi-Step Transaction Modal JavaScript (Following Application.php)
let currentTransactionStep = 1;
let transactionFormData = {
    transaction_type: '',
    sub_transaction: '',
    owner_name: '',
    tax_declaration_nos: '',
    title_number: '',
    unit_no: '',
    lot_no: '',
    block_no: '',
    street: '',
    location: '',
    barangay: '',
    cert_types: '',
    cert_copies: '',
    traceback_year: '',
    names_to_search: '',
    requestor_name: '',
    requestor_address: '',
    contact_number: '',
    email_address: '',
    purpose: '',
    requirements: ''
};

// Service definitions matching your database
const assessorServices = {
    Assessment: [
        { id: 'transfer_ownership', name: 'Transfer of Ownership', description: 'Transfer property ownership to new owner' },
        { id: 'assessment_building', name: 'Assessment of Building', description: 'Assessment of newly constructed buildings' },
        { id: 'annotation_levy', name: 'Annotation of Levy/Attachment', description: 'Reflect levy/attachment on tax declaration' },
        { id: 'cancellation_levy', name: 'Cancellation of Levy/Attachment', description: 'Cancel levy/attachment on tax declaration' },
        { id: 'cancellation_building', name: 'Cancellation of Building', description: 'Cancel tax declaration of real property-building' },
        { id: 'new_house', name: 'New Declaration (House/Building)', description: 'New property declaration for house or building' },
        { id: 'new_machinery', name: 'New Declaration (Machineries)', description: 'New property declaration for machineries' },
        { id: 'consolidation', name: 'Consolidation', description: 'Combine multiple properties into one' },
        { id: 'segregation', name: 'Segregation', description: 'Divide property into multiple lots' }
    ],
    Certification: [
        { id: 'cert_landholding', name: 'Certificate of Landholding', description: 'Information about property ownership' },
        { id: 'cert_land_improvements', name: 'Certificate of Land with Improvements', description: 'Certifies building/machinery on land' },
        { id: 'cert_latest_existing', name: 'Certificate of Latest and Existing Tax Declaration', description: 'Latest tax declaration certificate' },
        { id: 'cert_no_improvement', name: 'Certificate of No Improvement', description: 'Certifies no building on the lot' },
        { id: 'certified_copy_tax', name: 'Certified True Copy of Tax Declaration', description: 'Official copy of tax declaration' },
        { id: 'history_trace', name: 'History Trace Tax Declaration', description: 'Chronological order of tax declaration' }
    ],
    'Certificate of No Property': [
        { id: 'cert_no_property', name: 'Certificate of No Real Property', description: 'Certifies no property declared in specified names' }
    ]
};

// Initialize transaction modal
function initTransactionModal() {
    currentTransactionStep = 1;
    transactionFormData = {
        transaction_type: '',
        sub_transaction: '',
        owner_name: '',
        tax_declaration_nos: '',
        title_number: '',
        unit_no: '',
        lot_no: '',
        block_no: '',
        street: '',
        location: '',
        barangay: '',
        cert_types: '',
        cert_copies: '',
        traceback_year: '',
        names_to_search: '',
        requestor_name: '',
        requestor_address: '',
        contact_number: '',
        email_address: '',
        purpose: '',
        requirements: ''
    };
    showTransactionStep(1);
    clearAllActiveCards();
}

// Select transaction type
function selectTransactionType(type) {
    transactionFormData.transaction_type = type;
    
    // Update UI
    document.querySelectorAll('.transaction-type-card').forEach(card => {
        card.classList.remove('active');
    });
    document.querySelector(`[data-type="${type}"]`).classList.add('active');
    
    // Enable next button
    document.getElementById('nextBtn').disabled = false;
}

// Show specific step
function showTransactionStep(step) {
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active', 'completed'));
    
    // Show current step
    document.getElementById(`transactionStep${step}`).classList.add('active');
    document.getElementById(`stepIndicator${step}`).classList.add('active');
    
    // Mark previous steps as completed
    for (let i = 1; i < step; i++) {
        document.getElementById(`stepIndicator${i}`).classList.add('completed');
    }
    
    // Update buttons
    updateTransactionButtons(step);
    currentTransactionStep = step;
}

// Update button visibility and state
function updateTransactionButtons(step) {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    
    prevBtn.style.display = step > 1 ? 'inline-block' : 'none';
    nextBtn.style.display = step < 6 ? 'inline-block' : 'none';
    submitBtn.style.display = step === 6 ? 'inline-block' : 'none';
    
    // Disable next button initially for each step
    if (step < 6) {
        nextBtn.disabled = !validateCurrentStep();
    }
}

// Navigate to next step
function nextTransactionStep() {
    if (!validateCurrentStep()) {
        return;
    }
    
    // Collect data from current step
    collectStepData();
    
    // Prepare next step content
    if (currentTransactionStep === 1) {
        populateServiceSelection();
    } else if (currentTransactionStep === 2) {
        populateRequirements();
    } else if (currentTransactionStep === 3) {
        setupPropertyInfo();
    } else if (currentTransactionStep === 4) {
        // Property info is ready
    } else if (currentTransactionStep === 5) {
        generateReviewContent();
    }
    
    showTransactionStep(currentTransactionStep + 1);
}

// Navigate to previous step
function prevTransactionStep() {
    if (currentTransactionStep > 1) {
        showTransactionStep(currentTransactionStep - 1);
    }
}

// Validate current step
function validateCurrentStep() {
    switch (currentTransactionStep) {
        case 1:
            return transactionFormData.transaction_type !== '';
        case 2:
            return transactionFormData.sub_transaction !== '';
        case 3:
            return true; // Requirements is just informational
        case 4:
            return validatePropertyInfo();
        case 5:
            return validateRequestorInfo();
        case 6:
            return document.getElementById('confirmSubmission').checked;
        default:
            return true;
    }
}

// Collect data from current step
function collectStepData() {
    switch (currentTransactionStep) {
        case 4:
            collectPropertyData();
            break;
        case 5:
            collectRequestorData();
            break;
    }
}

// Populate service selection based on transaction type
function populateServiceSelection() {
    const services = assessorServices[transactionFormData.transaction_type] || [];
    const content = document.getElementById('serviceSelectionContent');
    
    if (transactionFormData.transaction_type === 'Certification') {
        content.innerHTML = `
            <div class="certification-grid">
                ${services.map(service => `
                    <div class="cert-card" onclick="selectCertification('${service.id}')">
                        <div class="cert-content">
                            <h6>${service.name}</h6>
                            <p>${service.description}</p>
                            <div class="cert-details">
                                <span class="cert-fee">₱200</span>
                                <div class="cert-copies">
                                    <label>Copies:</label>
                                    <input type="number" class="form-control" id="copies_${service.id}" min="1" max="10" value="1" onclick="event.stopPropagation()">
                                </div>
                            </div>
                        </div>
                        <input type="checkbox" class="cert-checkbox" id="cert_${service.id}" value="${service.id}" onchange="toggleCertification('${service.id}')">
                    </div>
                `).join('')}
                
                <div class="form-group mt-3" id="tracebackSection" style="display: none;">
                    <label class="form-label">Traceback Year (for History Trace)</label>
                    <input type="number" class="form-control" id="tracebackYear" min="1900" max="${new Date().getFullYear()}" placeholder="Enter year">
                </div>
                
                <div class="total-calculation" id="certificationTotal" style="display: none;">
                    <h6>Total: ₱<span id="totalAmount">0</span></h6>
                </div>
            </div>
        `;
    } else if (transactionFormData.transaction_type === 'Certificate of No Property') {
        content.innerHTML = `
            <div class="no-property-info">
                <div class="info-card">
                    <h5>Certificate of No Property</h5>
                    <p>This certificate confirms that no real property is declared under the specified names within Iriga City.</p>
                    
                    <div class="form-group">
                        <label class="form-label">Names to Search <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="namesToSearch" rows="4" 
                                placeholder="Enter the names to search (one per line or separated by semicolons)" required></textarea>
                        <small class="form-text text-muted">
                            Enter the full names of persons to be searched. You can enter multiple names.
                        </small>
                    </div>
                    
                    <div class="processing-info">
                        <h6>Processing Information</h6>
                        <ul>
                            <li>Processing Fee: ₱200.00</li>
                            <li>Processing Time: 15 minutes</li>
                            <li>Valid ID required upon pickup</li>
                        </ul>
                    </div>
                </div>
            </div>
        `;
        
        // Auto-select the service
        transactionFormData.sub_transaction = 'cert_no_property';
    } else {
        // Assessment services
        content.innerHTML = `
            <div class="service-options">
                ${services.map(service => `
                    <div class="service-option" onclick="selectAssessmentType('${service.id}')">
                        <input type="radio" name="assessment_type" value="${service.id}" id="assessment_${service.id}">
                        <div class="option-content">
                            <h6>${service.name}</h6>
                            <p>${service.description}</p>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }
}

// Select assessment type
function selectAssessmentType(type) {
    transactionFormData.sub_transaction = type;
    
    // Update radio selection
    document.getElementById(`assessment_${type}`).checked = true;
    
    // Update UI
    document.querySelectorAll('.service-option').forEach(opt => opt.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    
    // Enable next button
    document.getElementById('nextBtn').disabled = false;
}

// Select certification
function selectCertification(certId) {
    const checkbox = document.getElementById(`cert_${certId}`);
    checkbox.checked = !checkbox.checked;
    toggleCertification(certId);
}

// Toggle certification selection
function toggleCertification(certId) {
    const checkbox = document.getElementById(`cert_${certId}`);
    const card = checkbox.closest('.cert-card');
    const copiesInput = document.getElementById(`copies_${certId}`);
    
    if (checkbox.checked) {
        card.classList.add('selected');
        copiesInput.disabled = false;
        
        // Show traceback section if history trace is selected
        if (certId === 'history_trace') {
            document.getElementById('tracebackSection').style.display = 'block';
        }
    } else {
        card.classList.remove('selected');
        copiesInput.disabled = true;
        copiesInput.value = 1;
        
        // Hide traceback section if history trace is deselected
        if (certId === 'history_trace') {
            document.getElementById('tracebackSection').style.display = 'none';
        }
    }
    
    calculateCertificationTotal();
    updateCertificationData();
}

// Calculate certification total
function calculateCertificationTotal() {
    let total = 0;
    const checkboxes = document.querySelectorAll('.cert-checkbox:checked');
    
    checkboxes.forEach(checkbox => {
        const certId = checkbox.value;
        const copies = parseInt(document.getElementById(`copies_${certId}`).value) || 1;
        total += copies * 200; // ₱200 per certificate
    });
    
    document.getElementById('totalAmount').textContent = total;
    document.getElementById('certificationTotal').style.display = checkboxes.length > 0 ? 'block' : 'none';
    
    // Enable/disable next button
    document.getElementById('nextBtn').disabled = checkboxes.length === 0;
}

// Update certification data
function updateCertificationData() {
    const selectedCerts = [];
    const copies = {};
    
    document.querySelectorAll('.cert-checkbox:checked').forEach(checkbox => {
        const certId = checkbox.value;
        const certName = checkbox.closest('.cert-card').querySelector('h6').textContent;
        selectedCerts.push(certName);
        copies[certId] = parseInt(document.getElementById(`copies_${certId}`).value) || 1;
    });
    
    transactionFormData.cert_types = selectedCerts.join(', ');
    transactionFormData.cert_copies = JSON.stringify(copies);
    transactionFormData.sub_transaction = Object.keys(copies).join(',');
}

// Populate requirements
function populateRequirements() {
    const content = document.getElementById('requirementsContent');
    const requirements = getServiceRequirements();
    
    content.innerHTML = `
        <div class="requirements-section">
            <h6>Required Documents and Information</h6>
            <div class="requirements-list">
                ${requirements.map(req => `<div class="requirement-item"><i class="fas fa-check-circle"></i> ${req}</div>`).join('')}
            </div>
            
            <div class="fee-info">
                <strong>Processing Fee:</strong> ${getProcessingFee()}<br>
                <strong>Processing Time:</strong> ${getProcessingTime()}
            </div>
        </div>
        
        <div class="form-group mt-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="acceptRequirements" required>
                <label class="form-check-label" for="acceptRequirements">
                    I understand and will provide the required documents
                </label>
            </div>
        </div>
    `;
}

// Setup property information step
function setupPropertyInfo() {
    const content = document.getElementById('propertyInfoContent');
    
    if (transactionFormData.transaction_type === 'Certificate of No Property') {
        content.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                No property information needed for Certificate of No Property.
                The names to search were already provided in the previous step.
            </div>
        `;
        return;
    }
    
    content.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Property Owner Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ownerName" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Tax Declaration Number</label>
                    <input type="text" class="form-control" id="taxDeclarationNo" placeholder="Enter TD Number">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Title Number</label>
                    <input type="text" class="form-control" id="titleNumber" placeholder="Enter Title Number">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Unit No.</label>
                    <input type="text" class="form-control" id="unitNo" placeholder="Unit Number">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Lot No.</label>
                    <input type="text" class="form-control" id="lotNo" placeholder="Lot Number">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Block No.</label>
                    <input type="text" class="form-control" id="blockNo" placeholder="Block Number">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Street</label>
                    <input type="text" class="form-control" id="street" placeholder="Street Name">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Location/Sitio <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="location" required placeholder="Location or Sitio">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Barangay <span class="text-danger">*</span></label>
                    <select class="form-control" id="barangay" required>
                        <option value="">Select Barangay</option>
                        <option value="SAN FRANCISCO">San Francisco</option>
                        <option value="SAN ANDRES">San Andres</option>
                        <option value="SAN ISIDRO">San Isidro</option>
                        <option value="SAN NICOLAS">San Nicolas</option>
                        <option value="SAN ROQUE">San Roque</option>
                        <option value="ANTIPOLO">Antipolo</option>
                        <option value="BAGUMBAYAN">Bagumbayan</option>
                        <option value="CALVARIO">Calvario</option>
                        <option value="CATALOTOAN">Catalotoan</option>
                        <option value="CONCEPCION GRANDE">Concepcion Grande</option>
                        <option value="CONCEPCION PEQUEÑA">Concepcion Pequeña</option>
                        <option value="CRISTO REY">Cristo Rey</option>
                        <option value="LA MILAGROSA">La Milagrosa</option>
                        <option value="SAGRADA">Sagrada</option>
                        <option value="SAN AGUSTIN">San Agustin</option>
                        <option value="SAN JOSE">San Jose</option>
                        <option value="SAN MIGUEL">San Miguel</option>
                        <option value="SAN PEDRO">San Pedro</option>
                        <option value="SAN RAFAEL">San Rafael</option>
                        <option value="SAN VICENTE">San Vicente</option>
                        <option value="SANTA CRUZ">Santa Cruz</option>
                        <option value="SANTA ELENA">Santa Elena</option>
                        <option value="SANTA TERESITA">Santa Teresita</option>
                        <option value="SANTO DOMINGO">Santo Domingo</option>
                        <option value="SANTO NIÑO">Santo Niño</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Note:</strong> Either Tax Declaration Number or Title Number is required.
        </div>
    `;
}

// Validate property information
function validatePropertyInfo() {
    if (transactionFormData.transaction_type === 'Certificate of No Property') {
        return true;
    }
    
    const ownerName = document.getElementById('ownerName')?.value.trim();
    const location = document.getElementById('location')?.value.trim();
    const barangay = document.getElementById('barangay')?.value;
    const taxDecNo = document.getElementById('taxDeclarationNo')?.value.trim();
    const titleNo = document.getElementById('titleNumber')?.value.trim();
    
    return ownerName && location && barangay && (taxDecNo || titleNo);
}

// Validate requestor information
function validateRequestorInfo() {
    const name = document.getElementById('requestorName')?.value.trim();
    const address = document.getElementById('requestorAddress')?.value.trim();
    const contact = document.getElementById('contactNumber')?.value.trim();
    const email = document.getElementById('emailAddress')?.value.trim();
    const purpose = document.getElementById('purpose')?.value.trim();
    
    // Validate contact number format
    const phoneRegex = /^09[0-9]{9}$/;
    
    return name && address && contact && email && purpose && phoneRegex.test(contact);
}

// Collect property data
function collectPropertyData() {
    if (transactionFormData.transaction_type === 'Certificate of No Property') {
        transactionFormData.names_to_search = document.getElementById('namesToSearch')?.value.trim() || '';
        return;
    }
    
    transactionFormData.owner_name = document.getElementById('ownerName')?.value.trim() || '';
    transactionFormData.tax_declaration_nos = document.getElementById('taxDeclarationNo')?.value.trim() || '';
    transactionFormData.title_number = document.getElementById('titleNumber')?.value.trim() || '';
    transactionFormData.unit_no = document.getElementById('unitNo')?.value.trim() || '';
    transactionFormData.lot_no = document.getElementById('lotNo')?.value.trim() || '';
    transactionFormData.block_no = document.getElementById('blockNo')?.value.trim() || '';
    transactionFormData.street = document.getElementById('street')?.value.trim() || '';
    transactionFormData.location = document.getElementById('location')?.value.trim() || '';
    transactionFormData.barangay = document.getElementById('barangay')?.value || '';
    transactionFormData.traceback_year = document.getElementById('tracebackYear')?.value || '';
}

// Collect requestor data
function collectRequestorData() {
    transactionFormData.requestor_name = document.getElementById('requestorName')?.value.trim() || '';
    transactionFormData.requestor_address = document.getElementById('requestorAddress')?.value.trim() || '';
    transactionFormData.contact_number = document.getElementById('contactNumber')?.value.trim() || '';
    transactionFormData.email_address = document.getElementById('emailAddress')?.value.trim() || '';
    transactionFormData.purpose = document.getElementById('purpose')?.value.trim() || '';
}

// Generate review content
function generateReviewContent() {
    const reviewContent = document.getElementById('reviewContent');
    
    let html = `
        <div class="review-sections">
            <div class="review-section">
                <h6>Transaction Information</h6>
                <div class="review-item">
                    <span class="label">Transaction Type:</span>
                    <span class="value">${transactionFormData.transaction_type}</span>
                </div>
                <div class="review-item">
                    <span class="label">Service:</span>
                    <span class="value">${getServiceName()}</span>
                </div>
    `;
    
    if (transactionFormData.transaction_type !== 'Certificate of No Property') {
        html += `
                <div class="review-item">
                    <span class="label">Property Owner:</span>
                    <span class="value">${transactionFormData.owner_name}</span>
                </div>
                <div class="review-item">
                    <span class="label">Location:</span>
                    <span class="value">${transactionFormData.location}, ${transactionFormData.barangay}</span>
                </div>
        `;
        
        if (transactionFormData.tax_declaration_nos) {
            html += `
                <div class="review-item">
                    <span class="label">Tax Declaration No.:</span>
                    <span class="value">${transactionFormData.tax_declaration_nos}</span>
                </div>
            `;
        }
        
        if (transactionFormData.title_number) {
            html += `
                <div class="review-item">
                    <span class="label">Title Number:</span>
                    <span class="value">${transactionFormData.title_number}</span>
                </div>
            `;
        }
    } else {
        html += `
                <div class="review-item">
                    <span class="label">Names to Search:</span>
                    <span class="value">${transactionFormData.names_to_search}</span>
                </div>
        `;
    }
    
    html += `
            </div>
            
            <div class="review-section">
                <h6>Requestor Information</h6>
                <div class="review-item">
                    <span class="label">Name:</span>
                    <span class="value">${transactionFormData.requestor_name}</span>
                </div>
                <div class="review-item">
                    <span class="label">Address:</span>
                    <span class="value">${transactionFormData.requestor_address}</span>
                </div>
                <div class="review-item">
                    <span class="label">Contact:</span>
                    <span class="value">${transactionFormData.contact_number}</span>
                </div>
                <div class="review-item">
                    <span class="label">Email:</span>
                    <span class="value">${transactionFormData.email_address}</span>
                </div>
                <div class="review-item">
                    <span class="label">Purpose:</span>
                    <span class="value">${transactionFormData.purpose}</span>
                </div>
            </div>
        </div>
    `;
    
    reviewContent.innerHTML = html;
}

// Submit transaction
function submitTransaction() {
    if (!validateCurrentStep()) {
        return;
    }
    
    // Final data collection
    collectStepData();
    
    // Prepare form data
    const formData = new FormData();
    formData.append(document.querySelector('input[name="csrf_token_name"]').name, 
                   document.querySelector('input[name="csrf_token_name"]').value);
    
    // Add all transaction data
    Object.keys(transactionFormData).forEach(key => {
        formData.append(key, transactionFormData[key]);
    });
    
    // Show loading
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    submitBtn.disabled = true;
    
    // Submit to server
    fetch('owner/transactions/create', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Transaction submitted successfully!', 'success');
            closeTransactionModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(data.message || 'Error submitting transaction', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error submitting transaction', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Helper functions
function getServiceRequirements() {
    // Return requirements based on selected service
    return [
        'Valid identification documents',
        'Property documents and certificates',
        'Authorization letter (if applicable)',
        'Recent property photos (if applicable)',
        'Notarized sworn statement (if applicable)'
    ];
}

function getProcessingFee() {
    if (transactionFormData.transaction_type === 'Assessment') {
        return '₱100.00 - ₱300.00';
    }
    return '₱200.00';
}

function getProcessingTime() {
    if (transactionFormData.sub_transaction === 'history_trace') {
        return '5 days';
    }
    return '15 minutes - 8 hours';
}

function getServiceName() {
    const allServices = [
        ...assessorServices.Assessment,
        ...assessorServices.Certification,
        ...assessorServices['Certificate of No Property']
    ];
    
    const service = allServices.find(s => s.id === transactionFormData.sub_transaction);
    return service ? service.name : transactionFormData.sub_transaction;
}

function clearAllActiveCards() {
    document.querySelectorAll('.transaction-type-card, .service-option, .cert-card').forEach(card => {
        card.classList.remove('active', 'selected');
    });
}

function closeTransactionModal() {
    document.getElementById('newTransactionModal').style.display = 'none';
    initTransactionModal();
}

// Initialize when DOM loads
document.addEventListener('DOMContentLoaded', function() {
    // initTransactionModal();
}); 

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = message;
    document.body.appendChild(notification);
}

function closeNotification() {
    const notification = document.querySelector('.notification');
}
    // ===================================================================
    // END OF ASSESSOR SERVICE MODAL FUNCTIONS
    // ===================================================================

    // ===================================================================
    // PROPERTY MANAGEMENT FUNCTIONS
    // ===================================================================

    // Property management functions
    function submitAddProperty() {
        const form = document.getElementById('addPropertyForm');
        const formData = new FormData(form);

        // Validate required fields
        if (!validatePropertyForm(form)) {
            return;
        }

        showLoading();

        fetch('<?= base_url('owner/property/create') ?>', {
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
                    showAdvancedNotification('Success', 'Property added successfully!', 'success');
                    closeModal('addPropertyModal');
                    form.reset();
                    resetImagePreview('imagePreview');
                    // Reload properties section
                    if (typeof loadProperties === 'function') {
                        loadProperties();
                    }
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to add property', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to add property. Please try again.', 'error');
            });
    }

    function validatePropertyForm(form) {
        const taxDecNo = form.querySelector('#taxDeclarationNo').value.trim();
        const propertyType = form.querySelector('#propertyType').value;
        const street = form.querySelector('#street').value.trim();
        const barangay = form.querySelector('#propertyBarangay').value;

        if (!taxDecNo) {
            showAdvancedNotification('Validation Error', 'Tax Declaration Number is required', 'warning');
            return false;
        }

        if (!propertyType) {
            showAdvancedNotification('Validation Error', 'Property Type is required', 'warning');
            return false;
        }

        if (!street) {
            showAdvancedNotification('Validation Error', 'Street is required', 'warning');
            return false;
        }

        if (!barangay) {
            showAdvancedNotification('Validation Error', 'Barangay is required', 'warning');
            return false;
        }

        return true;
    }

    function resetImagePreview(previewId) {
        const preview = document.getElementById(previewId);
        if (preview) {
            preview.innerHTML = `
                <div class="image-placeholder">
                    <i class="fas fa-camera"></i>
                    <p>Click to upload property image</p>
                </div>
            `;
        }
    }

    // Property image preview handling
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('propertyImageInput');
        const imagePreview = document.getElementById('imagePreview');

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        imagePreview.innerHTML = `<img src="${e.target.result}" alt="Property Preview">`;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Profile image preview
        const profileInput = document.getElementById('profileImageInput');
        const profilePreview = document.getElementById('currentProfileImage');

        if (profileInput && profilePreview) {
            profileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        profilePreview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    // Property action functions
    function viewPropertyDetails(propertyId) {
        showLoading();

        fetch(`<?= base_url('owner/property/view/') ?>${propertyId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    displayPropertyDetails(data.property);
                    openModal('propertyDetailsModal');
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

    function displayPropertyDetails(property) {
        const content = document.getElementById('propertyDetailsContent');
        if (!content) return;

        const imageUrl = property.property_image ?
            `<?= base_url('uploads/properties/') ?>${property.property_image}` :
            '<?= base_url('public/asset/img/property-default.png') ?>';

        content.innerHTML = `
            <div class="property-details-content">
                <div class="row">
                    <div class="col-md-4">
                        <div class="property-image-display">
                            <img src="${imageUrl}" alt="Property Image" class="img-fluid rounded">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4>${property.property_type.charAt(0).toUpperCase() + property.property_type.slice(1)} Property</h4>
                        <div class="property-info-grid">
                            <div class="info-item">
                                <label>Tax Declaration No:</label>
                                <span>${property.tax_declaration_no || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Title Number:</label>
                                <span>${property.title_number || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Location:</label>
                                <span>${property.full_address || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Land Area:</label>
                                <span>${property.land_area ? property.land_area + ' sq.m' : 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Floor Area:</label>
                                <span>${property.floor_area ? property.floor_area + ' sq.m' : 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Market Value:</label>
                                <span>${property.market_value ? '₱' + parseFloat(property.market_value).toLocaleString() : 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Assessed Value:</label>
                                <span>${property.assessed_value ? '₱' + parseFloat(property.assessed_value).toLocaleString() : 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Year Constructed:</label>
                                <span>${property.year_constructed || 'N/A'}</span>
                            </div>
                        </div>
                        ${property.notes ? `<div class="property-notes"><strong>Notes:</strong><p>${property.notes}</p></div>` : ''}
                    </div>
                </div>
            </div>
        `;
    }

    function editProperty(propertyId) {
        // For now, redirect to property details
        viewPropertyDetails(propertyId);
    }

    function manageProperty(propertyId) {
        // Show property management options
        viewPropertyDetails(propertyId);
    }

    function viewPropertyDocuments(propertyId) {
        openModal('propertyDocumentsModal');
        // Load documents for this property
        loadPropertyDocuments(propertyId);
    }

    function loadPropertyDocuments(propertyId) {
        const content = document.getElementById('propertyDocumentsContent');
        if (!content) return;

        content.innerHTML = `
            <div class="documents-placeholder">
                <i class="fas fa-folder-open fa-3x text-muted"></i>
                <h5>Property Documents</h5>
                <p>Document management for Property ID: ${propertyId}</p>
                <p class="text-muted">This feature will allow you to upload and manage documents related to this property.</p>
                <button class="btn btn-primary" onclick="alert('Document upload feature coming soon!')">
                    <i class="fas fa-upload"></i> Upload Document
                </button>
            </div>
        `;
    }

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

    // Theme toggle function for quick access
    function toggleTheme() {
        const currentTheme = getCurrentTheme();
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applyTheme(newTheme);
    }

    // Load saved theme on page load
    document.addEventListener('DOMContentLoaded', function () {
        const savedTheme = localStorage.getItem('preferred-theme') || 'light';
        applyTheme(savedTheme);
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
            body: JSON.stringify({ notification_id: notificationId })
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
            body: JSON.stringify({ notification_id: notificationId })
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
    document.addEventListener('DOMContentLoaded', function () {
        const sections = ['properties', 'transactions', 'appointments', 'documents'];
        sections.forEach(section => {
            const savedView = localStorage.getItem(`${section}View`) || 'grid';
            toggleView(section, savedView);
        });
    });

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
        alert('Change password functionality will be implemented with a separate modal.');
    }

    // ===================================================================
    // END OF NEW MODAL FUNCTIONS
    // ===================================================================
</script>