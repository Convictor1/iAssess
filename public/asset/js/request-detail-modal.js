(function () {
    const modal = document.getElementById('requestDetailModal');
    if (!modal) return;

    function openModal() {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        modal.querySelector('.req-modal__dialog').classList.add('req-animate-in');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Close buttons
    modal.addEventListener('click', function (e) {
        if (e.target.matches('[data-req-close]')) {
            closeModal();
        }
        // Clicking outside dialog closes as well
        if (e.target === modal) {
            closeModal();
        }
    });

    // Tabs
    const tabs = modal.querySelectorAll('[data-req-tab]');
    const panels = modal.querySelectorAll('[data-req-panel]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const name = tab.getAttribute('data-req-tab');
            tabs.forEach(function (t) { t.classList.remove('req-tab--active'); });
            tab.classList.add('req-tab--active');
            panels.forEach(function (p) {
                if (p.getAttribute('data-req-panel') === name) {
                    p.classList.add('req-tabpanel--active');
                } else {
                    p.classList.remove('req-tabpanel--active');
                }
            });
        });
    });

    // Store current transaction data
    let currentTransactionData = null;

    // Requirements data from transactionmodal.php
    const requirementsData = {
        assessment: {
            'New Declaration (House/Building)': [
                'BUILDING FLOOR PLAN (AS-BUILT PLAN)',
                'BUILDING PERMIT',
                'CERT. OF OCCUPANCY',
                'CERT. OF COMPLETION',
                'BILL OF MATERIALS',
                'SPECIFICATIONS',
                'PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            'New Declaration (Machineries)': [
                'DETAILED LISTINGS OF MACHINERIES (DULY CERTIFIED)',
                'ORIGINAL ACQUISITION COST',
                'DATE OF ACQQUISITION',
                'DATE OF OPERATION',
                'BILL OF LADING',
                'AUTHORITY OF AFFIANT',
                'PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            'Transfer of Ownership': [
                'COPY OF TRANSFER/CONDO. CERT. OF TITLE (TCT/CCT)',
                'COPY OF O.R. FROM REGISTRY OF DEEDS INDICATING DATE OF RELEASE',
                'DEED OF ABSOLUTE SALE/EXTRA JUDICIAL PARTITION/DEED OF DONATION/CERT. OF SALE',
                'CERTIFICATE AUTHORIZING REGISTRATION (BIR)',
                'LATEST REALTY TAX RECEIPT',
                'TRANSFER TAX RECEIPT',
                'PICTURE OF PROPERTY / FOR BUILDINGS (Front, Sides, Rear, Interior View)',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            'Consolidation': [
                'APPROVED CONSOLIDATION PLAN',
                'COPY OF NEW TRANSFER CERT. OF TITLE (NEW TCT)',
                'COPY OF PREVIOUS TRANSFER CERT. OF TITLE (PREVIOUS TCT\'S)',
                'AFFIDAVIT OF CONSOLIDATION',
                'LATEST REALTY TAX RECEIPT',
                'IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            'Re-Assessment': [
                'BUILDING FLOOR PLAN (AS-BUILT PLAN)',
                'BUILDING PERMIT',
                'CERT. OF OCCUPANCY',
                'CERT. OF COMPLETION',
                'PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)',
                'LATEST REALTY TAX RECEIPT',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            'Others: Correction': [
                'Please bring all supporting documents that can be our reference for the correction and the LETTER stating the purpose of request.',
                'IF YOU ARE NOT THE OWNER',
                'PHOTOCOPY OF VALID I.D. OF THE OWNER',
                'AUTHORIZATION FROM THE OWNER',
                'PHOTOCOPY OF VALID I.D. OF REQUESTOR',
                'Download Correction Form'
            ]
        },
        certification: [
            'PHOTOCOPY OF VALID I.D. OF THE OWNER',
            'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
            'PHOTOCOPY OF VALID I.D. OF REQUESTOR',
            'OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer\'s Miscellaneous Division on the date of release)'
        ]
    };

    // Fetch transaction data from API
    function loadTransactionData(transactionId) {
        fetch(`/iassess/assessor/transaction/${transactionId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentTransactionData = data.transaction;
                renderTransactionData(data.transaction);
                renderRequirements(data.transaction);
                updateModalHeader(data.transaction);
            } else {
                console.error('Failed to load transaction data:', data.message);
                showError('Failed to load transaction details');
            }
        })
        .catch(error => {
            console.error('Error loading transaction data:', error);
            showError('Error loading transaction details');
        });
    }

    // Render transaction data in the modal using template
    function renderTransactionData(transaction) {
        const assessmentContent = modal.querySelector('#assessmentContent');
        const template = document.getElementById('transactionDetailTemplate');
        
        if (!template) {
            console.error('Transaction detail template not found');
            return;
        }
        
        // Format the date
        const createdDate = new Date(transaction.created_at);
        const formattedDate = createdDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Format requirements
        let requirementsHtml = '';
        if (transaction.requirements && transaction.requirements !== 'N/A') {
            if (typeof transaction.requirements === 'string' && transaction.requirements.includes(',')) {
                // If requirements is a comma-separated string, split it
                const reqList = transaction.requirements.split(',').map(req => req.trim());
                requirementsHtml = '<ul class="req-list">' + reqList.map(req => `<li>${req}</li>`).join('') + '</ul>';
            } else {
                requirementsHtml = `<div class="req-text">${transaction.requirements}</div>`;
            }
        } else {
            requirementsHtml = '<div class="req-empty">No specific requirements listed</div>';
        }
        
        // Get template HTML and replace placeholders
        let templateHtml = template.innerHTML;
        
        // Replace all placeholders with actual data
        const placeholders = {
            '{{transaction_type}}': transaction.transaction_type || 'N/A',
            '{{sub_transaction}}': transaction.sub_transaction || 'N/A',
            '{{created_at_formatted}}': formattedDate,
            '{{requestor_name}}': transaction.requestor_name || 'N/A',
            '{{owner_email}}': transaction.owner_email || 'N/A',
            '{{owner_phone}}': transaction.owner_phone || 'N/A',
            '{{requestor_address}}': transaction.requestor_address || 'N/A',
            '{{purpose}}': transaction.purpose || 'N/A',
            '{{owner_name}}': transaction.owner_name || 'N/A',
            '{{tax_declaration_nos}}': transaction.tax_declaration_nos || 'N/A',
            '{{title_number}}': transaction.title_number || 'N/A',
            '{{unit_no}}': transaction.unit_no || 'N/A',
            '{{lot_no}}': transaction.lot_no || 'N/A',
            '{{block_no}}': transaction.block_no || 'N/A',
            '{{street}}': transaction.street || 'N/A',
            '{{location}}': transaction.location || 'N/A',
            '{{barangay}}': transaction.barangay || 'N/A',
            '{{requirements}}': requirementsHtml,
            '{{assessor_name}}': transaction.assessor_name || 'Unassigned'
        };
        
        // Replace all placeholders
        Object.keys(placeholders).forEach(placeholder => {
            templateHtml = templateHtml.replace(new RegExp(placeholder, 'g'), placeholders[placeholder]);
        });
        
        assessmentContent.innerHTML = templateHtml;
    }

    // Render requirements based on transaction type and sub type
    function renderRequirements(transaction) {
        const requirementsContent = modal.querySelector('#requirementsContent');
        
        if (!requirementsContent) {
            console.error('Requirements content element not found');
            return;
        }

        const transactionType = transaction.transaction_type?.toLowerCase();
        const subTransaction = transaction.sub_transaction;
        
        let requirements = [];
        let title = '';

        if (transactionType === 'assessment') {
            // Get requirements based on sub transaction type
            requirements = requirementsData.assessment[subTransaction] || [];
            title = `REQUIREMENTS: ${subTransaction?.toUpperCase() || 'ASSESSMENT'}`;
        } else if (transactionType === 'certification') {
            requirements = requirementsData.certification;
            title = 'REQUIREMENTS: CERTIFICATES';
        } else {
            requirements = ['No specific requirements available for this transaction type.'];
            title = 'REQUIREMENTS';
        }

        // Generate requirements HTML
        let requirementsHtml = '';
        if (requirements.length > 0) {
            requirementsHtml = `
                <div class="req-card">
                    <h4 class="req-card__title">${title}</h4>
                    <div class="req-requirements">
                        <ul class="req-list">
                            ${requirements.map(req => `<li>${req}</li>`).join('')}
                        </ul>
                    </div>
                </div>
            `;
        } else {
            requirementsHtml = `
                <div class="req-card">
                    <h4 class="req-card__title">${title}</h4>
                    <div class="req-empty">No specific requirements available for this transaction type.</div>
                </div>
            `;
        }

        requirementsContent.innerHTML = requirementsHtml;
    }

    // Update modal header with transaction data
    function updateModalHeader(transaction) {
        const codeElement = modal.querySelector('#modalTransactionCode');
        const typeElement = modal.querySelector('#modalType');
        const statusElement = modal.querySelector('#modalStatus');
        const priorityElement = modal.querySelector('#modalPriority');

        if (codeElement) codeElement.textContent = transaction.transaction_id || 'N/A';
        if (typeElement) typeElement.textContent = transaction.transaction_type || 'N/A';
        if (statusElement) {
            statusElement.textContent = transaction.status || 'N/A';
            statusElement.className = `badge badge--status badge--${transaction.status || 'pending'}`;
        }
        if (priorityElement) {
            priorityElement.textContent = transaction.priority || 'N/A';
            priorityElement.className = `badge badge--priority badge--${transaction.priority || 'normal'}`;
        }
    }

    // Show error message
    function showError(message) {
        const assessmentPanel = modal.querySelector('[data-req-panel="assessment"]');
        assessmentPanel.innerHTML = `<div class="req-empty">${message}</div>`;
    }

    // Format date for display
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // Update transaction status
    function updateTransactionStatus(transactionId, status, priority = null, remarks = '') {
        const formData = new FormData();
        formData.append('transaction_id', transactionId);
        formData.append('status', status);
        if (priority) formData.append('priority', priority);
        if (remarks) formData.append('remarks', remarks);

        fetch('/iassess/assessor/transaction/update-status', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the modal header status
                const statusElement = modal.querySelector('#modalStatus');
                if (statusElement) {
                    statusElement.textContent = status;
                    statusElement.className = `badge badge--status badge--${status}`;
                }
                
                // Show success message
                showNotification(`Transaction ${status} successfully!`, 'success');
                
                // Refresh the transactions list to show updated status
                if (typeof refreshTransactions === 'function') {
                    refreshTransactions();
                } else if (typeof loadTransactions === 'function') {
                    loadTransactions();
                }
                
                // Close modal after a short delay
                setTimeout(() => {
                    closeModal();
                }, 1500);
            } else {
                showNotification(`Failed to ${status} transaction: ${data.message}`, 'error');
            }
        })
        .catch(error => {
            console.error('Error updating transaction status:', error);
            showNotification(`Error updating transaction status`, 'error');
        });
    }

    // Show notification
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification--${type}`;
        notification.innerHTML = `
            <div class="notification__content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;
        
        // Add to body
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => notification.classList.add('show'), 100);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => document.body.removeChild(notification), 300);
        }, 3000);
    }

    // Add event listeners for action buttons
    function addActionButtonListeners() {
        // Complete button
        const completeBtn = modal.querySelector('.btn--success');
        if (completeBtn) {
            completeBtn.addEventListener('click', function() {
                if (currentTransactionData) {
                    updateTransactionStatus(currentTransactionData.id, 'completed', 'normal', 'Transaction completed by assessor');
                }
            });
        }

        // Processing button
        const processingBtn = modal.querySelector('.btn--primary');
        if (processingBtn) {
            processingBtn.addEventListener('click', function() {
                if (currentTransactionData) {
                    updateTransactionStatus(currentTransactionData.id, 'processing', 'normal', 'Transaction marked as processing');
                }
            });
        }

        // Reject button
        const rejectBtn = modal.querySelector('.btn--danger');
        if (rejectBtn) {
            rejectBtn.addEventListener('click', function() {
                if (currentTransactionData) {
                    const reason = prompt('Please provide a reason for rejection:');
                    if (reason) {
                        updateTransactionStatus(currentTransactionData.id, 'rejected', 'normal', `Rejected: ${reason}`);
                    }
                }
            });
        }
    }

    // Public API to open/close from page
    window.RequestDetailModal = {
        open: function(transactionId) {
            if (transactionId) {
                loadTransactionData(transactionId);
            }
            openModal();
            // Add action button listeners after modal opens
            setTimeout(addActionButtonListeners, 100);
        },
        close: closeModal
    };
})();



