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
        }

        // Close notification dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.notification-dropdown');
            if (dropdown && !dropdown.contains(event.target)) {
                const notificationMenu = document.getElementById('notificationDropdownMenu');
                if (notificationMenu) {
                    notificationMenu.style.display = 'none';
                }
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

            const timeString = now.toLocaleString('en-PH', {
                weekday: 'short',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
                timeZone: 'Asia/Manila'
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

            fetch(`<?= base_url('owner/transaction/view/') ?>${transactionId}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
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
            const statusBadge = getStatusBadge(transaction.status);
            const priorityBadge = getPriorityBadge(transaction.priority);

            content.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-info-circle"></i> Transaction Information</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Transaction Code:</strong> ${transaction.transaction_code}</p>
                                <p><strong>Type:</strong> ${transaction.transaction_type}</p>
                                <p><strong>Sub-Type:</strong> ${transaction.sub_type || 'N/A'}</p>
                                <p><strong>Status:</strong> ${statusBadge}</p>
                                <p><strong>Priority:</strong> ${priorityBadge}</p>
                                <p><strong>Created:</strong> ${new Date(transaction.created_at).toLocaleDateString('en-PH', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    timeZone: 'Asia/Manila'
                                })}</p>
                                <p><strong>Purpose:</strong> ${transaction.purpose || 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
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
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card">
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
                    </div>
                </div>
                ${transaction.requirements || transaction.remarks ? `
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-clipboard-list"></i> Additional Details</h5>
                            </div>
                            <div class="card-body">
                                ${transaction.requirements ? `<p><strong>Requirements:</strong> ${transaction.requirements}</p>` : ''}
                                ${transaction.remarks ? `<p><strong>Remarks:</strong> ${transaction.remarks}</p>` : ''}
                            </div>
                        </div>
                    </div>
                </div>
                ` : ''}
            `;
        }

        function editTransaction(transactionId) {
            currentTransactionId = transactionId;
            showLoading();

            fetch(`<?= base_url('owner/transaction/edit/') ?>${transactionId}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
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

        function deleteTransaction(transactionId) {
            currentTransactionId = transactionId;
            showLoading();

            fetch(`<?= base_url('owner/transaction/view/') ?>${transactionId}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        displayDeleteConfirmation(data.transaction);
                        openModal('deleteTransactionModal');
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

        function displayDeleteConfirmation(transaction) {
            const content = document.getElementById('deleteTransactionInfo');

            content.innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <p><strong>Transaction Code:</strong> ${transaction.transaction_code}</p>
                        <p><strong>Type:</strong> ${transaction.transaction_type}</p>
                        <p><strong>Property:</strong> ${transaction.tax_declaration_no || 'N/A'}</p>
                        <p><strong>Requestor:</strong> ${transaction.requestor_name || 'N/A'}</p>
                        <p><strong>Created:</strong> ${new Date(transaction.created_at).toLocaleDateString('en-PH', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            timeZone: 'Asia/Manila'
                        })}</p>
                    </div>
                </div>
            `;
        }

        function confirmDeleteTransaction() {
            if (!currentTransactionId) {
                showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
                return;
            }

            showLoading();

            fetch(`<?= base_url('owner/transaction/delete/') ?>${currentTransactionId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAdvancedNotification('Success', 'Transaction deleted successfully', 'success');
                        closeModal('deleteTransactionModal');
                        // Refresh the transactions table
                        window.location.reload();
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to delete transaction', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to delete transaction', 'error');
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
        document.addEventListener('DOMContentLoaded', function() {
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

            // Show welcome notification
            setTimeout(() => {
                showAdvancedNotification('Welcome!', 'Your property assessment dashboard is ready.', 'success');
            }, 1000);
        });

        // Simple appointment system - no complex state management
        let simpleSelectedDate = null;
        let simpleSelectedTime = null; // Initialize simple appointment modal
        function initSimpleAppointmentModal() {
            // Get current date and time in Philippines timezone
            const now = new Date();
            const philippinesTime = new Date(now.toLocaleString("en-US", {timeZone: "Asia/Manila"}));
            
            // Check if current time plus 4 hours exceeds business hours (5 PM = 17:00)
            const fourHoursLater = new Date(philippinesTime.getTime() + (4 * 60 * 60 * 1000));
            const currentHour = fourHoursLater.getHours();
            
            // If 4 hours from now is past 5 PM, set minimum date to tomorrow
            let minDate;
            if (currentHour >= 17) {
                const tomorrow = new Date(philippinesTime);
                tomorrow.setDate(tomorrow.getDate() + 1);
                minDate = tomorrow.toISOString().split('T')[0];
            } else {
                minDate = philippinesTime.toISOString().split('T')[0];
            }
            
            const dateInput = document.getElementById('simpleDate');

            if (dateInput) {
                dateInput.min = minDate;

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

            container.innerHTML = ` <
        div class = "time-slots-loading" >
        <
        div class = "spinner-border text-primary"
        role = "status" >
            <
            span class = "visually-hidden" > Loading... < /span> <
            /div> <
            div class = "mt-2" > Loading available time slots... < /div> <
            /div>
        `;

            fetch(`
        <?= base_url('owner/appointment/time-slots') ?> ? date = $ {
            simpleSelectedDate
        }
        `, {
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
                        container.innerHTML = ` < p class = "text-warning" > âš ï¸ $ {
            data.message || 'Failed to load time slots'
        } < /p>`;
                    }
                })
                .catch(error => {
                    console.error('Time slots error:', error);
                    container.innerHTML = `<p class="text-danger">âŒ Connection error: ${error.message}</p>`;
                });
        }

        // Display time slots
        function displaySimpleTimeSlots(slots) {
            const container = document.getElementById('simpleTimeSlots');

            if (slots.length === 0) {
                container.innerHTML = `
                    <div class="time-slots-empty">
                        <i class="fas fa-calendar-times"></i>
                        <div>No available time slots for this date</div>
                        <small class="text-muted">Please select another date</small>
                    </div>
                `;
                return;
            }

            let html = '';
            let hasAvailableSlots = false;

            slots.forEach(slot => {
                let className = 'simple-time-slot';
                let onclick = '';
                let title = '';

                if (!slot.available) {
                    className += ' unavailable';
                    if (slot.reason === 'past_time') {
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