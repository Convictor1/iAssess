<section id="transactions-section" class="content-section">
    <div class="section-header">

        <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
            <div class="search-box">
                <input type="text" id="transactionSearch" placeholder="Search transactions..." class="form-control">
                <i class="fas fa-search"></i>
            </div>
            <select class="form-select w-auto" id="statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <select class="form-select w-auto" id="priorityFilter">
                <option value="">All Priority</option>
                <option value="low">Low</option>
                <option value="normal">Normal</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
            </select>
            <select class="form-select w-auto" id="transactionTypeFilter">
                <option value="">All Transaction Types</option>
                <option value="guest">Guest Applications</option>
                <option value="logged_in">User Transactions</option>
            </select>
            <select class="form-select w-auto" id="assignedToFilter">
                <option value="">All Assessors</option>
                <option value="unassigned">Unassigned</option>
                <option value="mine" selected>Assigned to Me</option>
            </select>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-2" id="transactionsActionsSecondary">
        <div class="btn-group" role="group">
            <button class="btn btn-primary" onclick="refreshTransactions()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <!-- Export button will be appended here -->
        </div>
    </div>

    <!-- Transactions Dashboard Cards -->
    <div id="transactionsDashboard" class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Transactions</div>
                        <div id="txTotal" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-exchange-alt fa-2x text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Pending</div>
                        <div id="txPending" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">In Progress</div>
                        <div id="txInProgress" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-tasks fa-2x text-info"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Completed</div>
                        <div id="txCompleted" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="transactions-container">
        <!-- Bulk Actions Toolbar -->
        <div id="bulkActionsToolbar" class="bulk-actions-toolbar mb-3" style="display: none;">
            <div class="d-flex align-items-center justify-content-between p-3 bg-light border rounded">
                <div class="d-flex align-items-center">
                    <span class="me-3">
                        <i class="fas fa-check-square text-primary me-2"></i>
                        <span id="selectedCount">0</span> transaction(s) selected
                    </span>
                </div>
                <div class="bulk-actions">
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="bulkUpdateStatus()"
                        title="Update Status for Selected">
                        <i class="fas fa-edit me-1"></i>Update Status
                    </button>
                    <button class="btn btn-outline-danger btn-sm me-2" onclick="bulkDeleteTransactions()"
                        title="Delete Selected Transactions">
                        <i class="fas fa-trash me-1"></i>Delete Selected
                    </button>
                    <button class="btn btn-outline-info btn-sm me-2" onclick="bulkExportTransactions()"
                        title="Export Selected">
                        <i class="fas fa-download me-1"></i>Export Selected
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="clearSelection()" title="Clear Selection">
                        <i class="fas fa-times me-1"></i>Clear
                    </button>
                </div>
            </div>
        </div>

        <div class="loading-spinner text-center" id="transactionsLoading" style="display: none;">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
        </div>

        <!-- Enhanced Transactions Table with Tabbed View -->
        <div class="transactions-table-container" id="transactionsTable">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllTransactions"
                                        onchange="toggleSelectAll()">
                                    <label class="form-check-label text-white" for="selectAllTransactions"></label>
                                </div>
                            </th>
                            <th width="12%" class="sortable" data-sort="transaction_id"
                                onclick="sortTable('transaction_id')">
                                Transaction ID <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="15%" class="sortable" data-sort="owner_name" onclick="sortTable('owner_name')">
                                Property Owner <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="12%" class="sortable" data-sort="transaction_type"
                                onclick="sortTable('transaction_type')">
                                Transaction Type <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="12%" class="sortable" data-sort="sub_transaction"
                                onclick="sortTable('sub_transaction')">
                                Sub Transaction <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="8%" class="sortable" data-sort="source" onclick="sortTable('source')">
                                Source <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="12%" class="sortable" data-sort="assigned_to_name"
                                onclick="sortTable('assigned_to_name')">
                                Assigned To <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="10%" class="sortable" data-sort="status" onclick="sortTable('status')">
                                Status <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="8%" class="sortable" data-sort="priority" onclick="sortTable('priority')">
                                Priority <i class="fas fa-sort ms-1"></i>
                            </th>
                            <th width="11%" class="sortable" data-sort="created_at" onclick="sortTable('created_at')">
                                Created Date <i class="fas fa-sort ms-1"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="transactionsTableBody">
                        <!-- Transactions will be loaded here via JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="no-transactions" id="noTransactions" style="display: none;">
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5>No Transactions Found</h5>
                <p class="text-muted">There are no transactions matching your criteria.</p>
            </div>
        </div>

        <div class="error-message" id="transactionsError" style="display: none;">
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Error!</strong> <span id="errorText">Failed to load transactions.</span>
                <button class="btn btn-sm btn-outline-danger ms-2" onclick="loadTransactions()">Try
                    Again</button>
            </div>
        </div>
    </div>

    <!-- Pagination removed per request -->
</section>

<?php include APPPATH . 'Views/includes/request_detail_modal.php'; ?>

<link rel="stylesheet" href="<?= base_url('public/asset/css/request-detail-modal.css') ?>">
<script src="<?= base_url('public/asset/js/request-detail-modal.js') ?>"></script>

<!-- Transaction Detail Modal -->
<div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-labelledby="transactionDetailModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transactionDetailModalLabel">Transaction Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="transactionDetailContent">
                <div class="loading-spinner text-center">
                    <i class="fas fa-spinner fa-spin"></i>
                    Loading transaction details...
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="updateTransactionBtn"
                    onclick="updateTransaction()">Update Status</button>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Status Update Modal -->
<div class="modal fade" id="transactionStatusModal" tabindex="-1" aria-labelledby="transactionStatusModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transactionStatusModalLabel">Update Transaction Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="transactionStatusForm">
                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">Status</label>
                        <select class="form-select" id="statusSelect" required>
                            <option value="">Select Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="prioritySelect" class="form-label">Priority</label>
                        <select class="form-select" id="prioritySelect">
                            <option value="">Keep Current</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="remarksText" class="form-label">Remarks</label>
                        <textarea class="form-control" id="remarksText" rows="3"
                            placeholder="Add any remarks or notes..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitTransactionUpdate()">Update
                    Transaction</button>
            </div>
        </div>
    </div>
</div>

<!-- PIN Verification Modal -->
<div class="modal fade" id="pinVerificationModal" tabindex="-1" aria-labelledby="pinVerificationModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pinVerificationModalLabel">Authorization Required</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> This transaction is not assigned to you or is unassigned.
                    Administrative PIN is required to proceed.
                </div>
                <form id="pinVerificationForm">
                    <!-- Hidden username field for accessibility -->
                    <input type="text" name="username" style="display: none;" autocomplete="username">
                    <div class="mb-3">
                        <label for="adminPin" class="form-label">Administrative PIN</label>
                        <input type="password" class="form-control" id="adminPin" placeholder="Enter administrative PIN"
                            maxlength="4" autocomplete="new-password" required>
                        <div class="form-text">Enter the 4-digit administrative PIN to authorize this action.</div>
                    </div>
                    <div id="pinError" class="alert alert-danger d-none" role="alert">
                        <i class="fas fa-times-circle me-2"></i>
                        Invalid PIN. Please try again.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="verifyPinAndProceed()">
                    <i class="fas fa-unlock me-1"></i>Authorize & Proceed
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Transaction management functions
    const LOGGED_IN_USER_ID = '<?= isset($user) ? esc($user['id'] ?? ($user['user_id'] ?? '')) : '' ?>';
    // Pagination removed; request a large batch from server
    let itemsPerPage = 1000;
    let currentPage = 1;
    let currentFilters = {
        search: '',
        status: '',
        priority: '',
        transaction_type: '',
        assigned_to: 'mine'
    };

    // PIN verification variables
    const ADMIN_PIN = '4444'; // Mock PIN for now
    let pendingAction = null; // Stores the action to execute after PIN verification
    let pendingActionParams = null; // Stores parameters for the pending action

    // Load transactions when page loads
    document.addEventListener('DOMContentLoaded', function () {
        loadAssessors(); // Load assessors for the filter
        loadTransactions();

        // Add event listeners for filters
        document.getElementById('transactionSearch').addEventListener('input', debounce(function (e) {
            currentFilters.search = e.target.value;
            currentPage = 1;
            loadTransactions();
        }, 300));

        document.getElementById('statusFilter').addEventListener('change', function (e) {
            currentFilters.status = e.target.value;
            currentPage = 1;
            loadTransactions();
        });

        document.getElementById('priorityFilter').addEventListener('change', function (e) {
            currentFilters.priority = e.target.value;
            currentPage = 1;
            loadTransactions();
        });

        // Add event listeners for new filters
        document.getElementById('transactionTypeFilter').addEventListener('change', function (e) {
            currentFilters.transaction_type = e.target.value;
            currentPage = 1;
            loadTransactions();
        });

        document.getElementById('assignedToFilter').addEventListener('change', function (e) {
            currentFilters.assigned_to = e.target.value;
            currentPage = 1;
            loadTransactions();
        });
    });

    // Load assessors for the assigned_to filter
    function loadAssessors() {
        fetch('<?= base_url("owner/assessors/list") ?>', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.assessors) {
                    const select = document.getElementById('assignedToFilter');
                    // Keep the default options
                    const defaultOptions = select.innerHTML;

                    // Add assessor options (skip logged-in user to avoid duplicate with "Assigned to Me")
                    data.assessors.forEach(assessor => {
                        const isCurrentUser = String(assessor.user_id) === String(LOGGED_IN_USER_ID);
                        if (isCurrentUser) return; // avoid duplicate of current user
                        const option = document.createElement('option');
                        option.value = assessor.user_id;
                        option.textContent = `${assessor.firstname} ${assessor.lastname}`;
                        select.appendChild(option);
                    });
                }
            })
            .catch(error => {
                console.error('Error loading assessors:', error);
            });
    }

    function loadTransactions() {
        setLoading('transactions', true);

        // Show global loading overlay for major operations
        showLoading('Loading Transactions...', 'Fetching transaction data from the server.');

        // Also show local loading for immediate feedback
        showTransactionsLoading();

        // Build query parameters
        const params = new URLSearchParams({
            limit: itemsPerPage,
            page: currentPage,
            search: currentFilters.search,
            status: currentFilters.status,
            priority: currentFilters.priority,
            transaction_type: currentFilters.transaction_type,
            assigned_to: currentFilters.assigned_to
        });



        const url = `<?= base_url('assessor/transactions') ?>?${params}`;

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Network response was not ok: ${response.status} ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {

                // Hide all loading states
                hideLoading();
                hideTransactionsLoading();

                if (data.success) {
                    // Update dashboard using backend stats when available
                    if (data.stats) {
                        const el = (id, val) => {
                            const e = document.getElementById(id);
                            if (e) e.textContent = val;
                        };
                        el('txTotal', data.stats.total ?? 0);
                        el('txPending', (data.stats.pending ?? 0));
                        const inProg = (data.stats.in_progress ?? 0) + (data.stats.processing ?? 0);
                        el('txInProgress', inProg);
                        el('txCompleted', (data.stats.completed ?? 0));
                    }
                    renderTransactions(data.transactions);
                } else {
                    console.error('API Error:', data.message);
                    showError(data.message || 'Failed to load transactions');
                }
            })
            .catch(error => {
                console.error('Error loading transactions:', error);

                // Hide all loading states
                hideLoading();
                hideTransactionsLoading();

                showError('Failed to connect to server. Please try again.');
            });
    }

    // PIN Verification Functions
    function requiresPinVerification(transaction) {
        // Check if transaction is assigned to current user
        const currentUserId = String(LOGGED_IN_USER_ID);
        const assignedTo = String(transaction.assigned_to || '');

        // Requires PIN if not assigned to current user or unassigned
        return assignedTo !== currentUserId;
    }

    function showPinModal(action, params) {
        // Store the pending action and parameters
        pendingAction = action;
        pendingActionParams = params;

        // Clear previous PIN input and errors
        document.getElementById('adminPin').value = '';
        document.getElementById('pinError').classList.add('d-none');

        // Update modal title based on action
        const modalTitle = document.getElementById('pinVerificationModalLabel');
        if (action === deleteTransactionDirect) {
            modalTitle.textContent = 'Delete Transaction - Authorization Required';
        } else if (action === updateTransactionStatusDirect) {
            modalTitle.textContent = 'Update Transaction - Authorization Required';
        }

        // Show the modal
        const pinModal = new bootstrap.Modal(document.getElementById('pinVerificationModal'));
        pinModal.show();

        // Focus on PIN input
        setTimeout(() => {
            document.getElementById('adminPin').focus();
        }, 500);
    }

    function verifyPinAndProceed() {
        const enteredPin = document.getElementById('adminPin').value;
        const pinError = document.getElementById('pinError');

        if (enteredPin === ADMIN_PIN) {
            // PIN is correct, hide modal and execute pending action
            const pinModal = bootstrap.Modal.getInstance(document.getElementById('pinVerificationModal'));
            pinModal.hide();

            // Check if this is a bulk operation or individual operation
            if (pendingBulkAction) {
                // Handle bulk operations
                const bulk = pendingBulkAction;

                if (bulk.action === 'delete') {
                    executeBulkDelete(bulk.allSelectedIds, true);
                } else if (bulk.action === 'update') {
                    showBulkUpdateModal(bulk.allSelectedIds, true);
                }

                // Clear pending bulk action
                pendingBulkAction = null;
            } else if (pendingAction && pendingActionParams) {
                // Handle individual operations
                pendingAction(...pendingActionParams);

                // Clear pending action
                pendingAction = null;
                pendingActionParams = null;
            }
        } else {
            // PIN is incorrect, show error
            pinError.classList.remove('d-none');
            document.getElementById('adminPin').select();
        }
    }

    // Handle Enter key in PIN input
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('adminPin').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                verifyPinAndProceed();
            }
        });
    });

    function addExportButton() {
        const container = document.querySelector('#transactionsActionsSecondary .btn-group');
        if (!container || document.getElementById('txExportBtn')) return;
        const btn = document.createElement('button');
        btn.id = 'txExportBtn';
        btn.className = 'btn btn-outline-secondary';
        btn.innerHTML = '<i class="fas fa-file-export me-1"></i>Export CSV';
        btn.onclick = () => {
            const params = new URLSearchParams({
                limit: itemsPerPage,
                page: currentPage,
                search: currentFilters.search,
                status: currentFilters.status,
                priority: currentFilters.priority,
                transaction_type: currentFilters.transaction_type,
                assigned_to: currentFilters.assigned_to
            });
            window.open('<?= base_url('assessor/transactions/export') ?>?' + params.toString(), '_blank');
        };
        container.appendChild(btn);
    }


    // Ensure export button exists on load
    document.addEventListener('DOMContentLoaded', addExportButton);

    // Listen for theme changes and re-render transactions
    document.addEventListener('DOMContentLoaded', function () {
        // Create a mutation observer to watch for theme changes
        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'data-bs-theme') {
                    // Theme changed, re-render transactions if they exist
                    if (window.currentTransactions && window.currentTransactions.length > 0) {
                        renderTransactions(window.currentTransactions);
                    }
                }
            });
        });

        // Start observing the document element for theme changes
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-bs-theme']
        });
    });

    // Function to get current theme and apply dark theme classes
    function getThemeClasses() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            isDark: isDark,
            cardClass: isDark ? 'dark-theme-card' : '',
            textClass: isDark ? 'dark-theme-text' : '',
            bgClass: isDark ? 'dark-theme-bg' : '',
            borderClass: isDark ? 'dark-theme-border' : ''
        };
    }

    function renderTransactions(transactions) {
        const tbody = document.getElementById('transactionsTableBody');
        const table = document.getElementById('transactionsTable');
        const noTransactions = document.getElementById('noTransactions');
        const theme = getThemeClasses();

        if (!transactions || transactions.length === 0) {
            table.style.display = 'none';
            noTransactions.style.display = 'block';
            return;
        }

        table.style.display = 'block';
        noTransactions.style.display = 'none';

        // Do not override dashboard cards here; they are set using aggregate stats from the API response

        tbody.innerHTML = transactions.map((transaction, index) => `
                        <tr class="transaction-row ${theme.bgClass}" data-transaction-id="${transaction.id}" data-assigned-to="${transaction.assigned_to || ''}" onclick="if(window.RequestDetailModal){RequestDetailModal.open(${transaction.id});}" style="cursor: pointer;">
                            <td onclick="event.stopPropagation();">
                                <div class="form-check">
                                    <input class="form-check-input transaction-checkbox" type="checkbox" 
                                           value="${transaction.id}" 
                                           id="transaction-${transaction.id}"
                                           onchange="updateBulkActions()">
                                    <label class="form-check-label" for="transaction-${transaction.id}"></label>
                                </div>
                            </td>
                            <td>
                                <span class="transaction-id ${theme.textClass}">${transaction.transaction_id || '-'}</span>
                            </td>
                            <td>
                                <div class="owner-info">
                                    <strong class="${theme.textClass}">${transaction.owner_name || '-'}</strong>
                                    <small class="d-block text-muted ${theme.textClass}">${transaction.owner_email || ''}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">${transaction.transaction_type || '-'}</span>
                            </td>
                            <td>
                                <div class="sub-transaction ${theme.textClass}">
                                    ${transaction.sub_transaction || transaction.sub_type || 'Certification'}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-${transaction.source === 'guest' ? 'secondary' : 'primary'}" title="${transaction.source === 'guest' ? 'Guest Application (Public)' : 'User Transaction (Logged-in)'}">
                                    <i class="fas fa-${transaction.source === 'guest' ? 'user-alt' : 'user-check'} me-1"></i>
                                    ${transaction.source === 'guest' ? 'Guest' : 'User'}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted ${theme.textClass}">${transaction.assigned_to_name || 'Unassigned'}</small>
                            </td>
                            <td>
                                <span class="badge bg-${getStatusColor(transaction.status)}" style="background-color: ${getStatusColorHex(transaction.status)} !important; color: ${getStatusTextColor(transaction.status)} !important;">${transaction.status || '-'}</span>
                            </td>
                            <td>
                                <span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority || '-'}</span>
                            </td>
                            <td>
                                <small class="${theme.textClass}">${formatDate(transaction.created_at)}</small>
                            </td>
                        </tr>
                        
                    `).join('');

        // Store transactions data for toggle function
        window.currentTransactions = transactions;
    }

    // Toggle transaction details dropdown
    function toggleTransactionDetails(index) {
        const detailsRow = document.getElementById(`details-${index}`);
        const chevron = document.getElementById(`chevron-${index}`);

        if (detailsRow.style.display === 'none' || detailsRow.style.display === '') {
            detailsRow.style.display = 'table-row';
            chevron.classList.remove('fa-chevron-down');
            chevron.classList.add('fa-chevron-up');
        } else {
            detailsRow.style.display = 'none';
            chevron.classList.remove('fa-chevron-up');
            chevron.classList.add('fa-chevron-down');
        }
    }

    // View transaction history function (placeholder)
    function viewTransactionHistory(transactionId) {
        showNotification(`Transaction history for ID: ${transactionId} - Feature coming soon`, 'info');
    }

    // Pagination removed per request

    function refreshTransactions() {
        currentPage = 1;
        loadTransactions();
    }

    // Helper functions for transaction dropdown
    function getStatusColor(status) {
        const colors = {
            'pending': 'pending',
            'processing': 'processing',
            'approved': 'approved',
            'completed': 'completed',
            'rejected': 'rejected',
            'on_hold': 'on_hold'
        };
        return colors[status] || 'pending';
    }

    function getStatusColorHex(status) {
        const colors = {
            'pending': '#F59E0B',
            'processing': '#6366F1',
            'approved': '#10B981',
            'completed': '#10B981',
            'rejected': '#EF4444',
            'on_hold': '#fd7e14'
        };
        return colors[status] || '#F59E0B';
    }

    function getStatusTextColor(status) {
        const colors = {
            'pending': '#92400E',
            'processing': '#FFFFFF',
            'approved': '#FFFFFF',
            'completed': '#FFFFFF',
            'rejected': '#FFFFFF',
            'on_hold': '#FFFFFF'
        };
        return colors[status] || '#92400E';
    }

    function getStatusIcon(status) {
        const icons = {
            'pending': 'clock',
            'processing': 'cog',
            'approved': 'check',
            'completed': 'check-circle',
            'rejected': 'times',
            'on_hold': 'pause'
        };
        return icons[status] || 'clock';
    }

    // Handle transaction actions with PIN verification for non-assigned transactions
    function handleTransactionAction(action, transactionId, assignedTo, ...additionalParams) {
        try {
            // Check if PIN verification is required
            const currentUserId = String(LOGGED_IN_USER_ID);
            const transactionAssignedTo = String(assignedTo || '');
            const requiresPin = transactionAssignedTo !== currentUserId;

            if (requiresPin) {
                // Show PIN modal and store the action to execute after verification
                if (action === 'delete') {
                    showPinModal(deleteTransactionDirect, [transactionId, true]); // true = pinVerified
                } else if (action === 'update') {
                    if (additionalParams.length > 0) {
                        // Has index parameter (from details section)
                        showPinModal(updateTransactionStatusDirect, [transactionId, additionalParams[0], true]);
                    } else {
                        // No index parameter (from table row)
                        showPinModal(updateTransactionStatusDirect, [transactionId, true]);
                    }
                }
            } else {
                // No PIN required, execute action directly
                if (action === 'delete') {
                    deleteTransactionDirect(transactionId, false); // false = no PIN verification needed
                } else if (action === 'update') {
                    if (additionalParams.length > 0) {
                        updateTransactionStatusDirect(transactionId, additionalParams[0], false);
                    } else {
                        updateTransactionStatusDirect(transactionId, false);
                    }
                }
            }
        } catch (error) {
            console.error('Error in handleTransactionAction:', error);
            showNotification('Error processing transaction action', 'error');
        }
    }

    // Delete transaction functionality
    function deleteTransactionDirect(transactionId, pinVerified = false) {
        if (!confirm('Are you sure you want to delete this transaction? This action cannot be undone.')) {
            return;
        }

        showLoading('Deleting Transaction...');

        const requestBody = {
            transaction_id: transactionId
        };

        // Add PIN verification flag if this was called after PIN verification
        if (pinVerified) {
            requestBody.pin_verified = true;
            requestBody.admin_override = true;
        }

        fetch(`<?= base_url('assessor/delete-transaction') ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(requestBody)
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showNotification('Transaction deleted successfully!', 'success');
                    // Refresh the transactions list
                    loadTransactions();
                } else {
                    showNotification(data.message || 'Failed to delete transaction', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error deleting transaction:', error);
                showNotification('Failed to delete transaction. Please try again.', 'error');
            });
    }

    // Status update functionality
    function updateTransactionStatusDirect(transactionId, index, pinVerified = false) {
        // For status updates, pinVerified doesn't change the UI behavior much
        // The actual status update happens in submitTransactionUpdate function

        if (typeof index !== 'undefined' && index !== true && index !== false) {
            // If index is provided and is not a boolean, use inline status update (dropdown style)
            console.log('Opening status update for transaction:', transactionId);
            const statusSection = document.getElementById(`status-update-${index}`);

            if (statusSection) {
                statusSection.style.display = statusSection.style.display === 'none' ? 'block' : 'none';
            }
        } else {
            // If no index or index is boolean (pinVerified flag), use modal approach
            openTransactionStatusModal(transactionId);
        }
    }

    // Wrapper functions for backward compatibility
    function deleteTransaction(transactionId) {
        // For backward compatibility, call direct function
        deleteTransactionDirect(transactionId);
    }

    function updateTransactionStatus(transactionId, index) {
        // For backward compatibility, call direct function
        updateTransactionStatusDirect(transactionId, index);
    }

    function saveStatusUpdate(transactionId, index) {
        const statusSelect = document.getElementById(`status-select-${index}`);
        const newStatus = statusSelect.value;

        if (!newStatus) {
            showAlert('Please select a new status', 'warning');
            return;
        }

        console.log('Saving status update:', {
            transactionId,
            newStatus
        });

        // Show loading state
        const saveBtn = event.target;
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
        saveBtn.disabled = true;

        // TODO: Make API call to update transaction status
        // For now, simulate API call
        setTimeout(() => {
            // Reset button
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;

            // Hide status update section
            cancelStatusUpdate(index);

            // Show success message
            showAlert('Transaction status updated successfully!', 'success');

            // Refresh transactions to show updated status
            loadTransactions();
        }, 1000);
    }

    function cancelStatusUpdate(index) {
        const statusSection = document.getElementById(`status-update-${index}`);
        if (statusSection) {
            statusSection.style.display = 'none';
        }
    }

    // PDF download functionality
    function downloadTransactionPDF(transactionId) {
        console.log('Downloading PDF for transaction:', transactionId);

        const downloadBtn = event.target.closest('button');
        const originalText = downloadBtn.innerHTML;

        // Show loading state
        downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating PDF...';
        downloadBtn.disabled = true;

        // TODO: Make API call to generate and download PDF
        // For now, simulate PDF generation
        setTimeout(() => {
            // Reset button
            downloadBtn.innerHTML = originalText;
            downloadBtn.disabled = false;

            // Show success message
            showAlert('PDF generated successfully! Download will start shortly.', 'success');

            // TODO: Trigger actual file download
            // window.location.href = `/assessor/download-pdf/${transactionId}`;
        }, 2000);
    }

    // Alert notification system
    function showAlert(message, type = 'info') {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.custom-alert');
        existingAlerts.forEach(alert => alert.remove());

        // Create new alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show custom-alert position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 350px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);';

        alertDiv.innerHTML = `
                        <i class="fas fa-${getAlertIcon(type)} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;

        document.body.appendChild(alertDiv);

        // Auto-remove after 4 seconds
        setTimeout(() => {
            if (alertDiv && alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }

    function getAlertIcon(type) {
        const icons = {
            'success': 'check-circle',
            'warning': 'exclamation-triangle',
            'danger': 'exclamation-circle',
            'info': 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
    // Helper function to build complete address
    function getCompleteAddress(transaction) {
        const parts = [];

        // Add unit/lot/block if available
        if (transaction.unit_no) parts.push(`Unit ${transaction.unit_no}`);
        if (transaction.lot_no) parts.push(`Lot ${transaction.lot_no}`);
        if (transaction.block_no) parts.push(`Block ${transaction.block_no}`);

        // Add street and location
        if (transaction.street) parts.push(transaction.street);
        if (transaction.location) parts.push(transaction.location);

        // Add barangay
        if (transaction.barangay) parts.push(`Brgy. ${transaction.barangay}`);

        return parts.length > 0 ? parts.join(', ') : 'Address not specified';
    }

    // Transaction-specific UI state functions
    function showTransactionsLoading() {
        const localLoading = document.getElementById('transactionsLoading');
        const tableElement = document.getElementById('transactionsTable');
        const noTransactions = document.getElementById('noTransactions');
        const transactionsError = document.getElementById('transactionsError');

        if (localLoading) localLoading.style.display = 'block';
        if (tableElement) tableElement.style.display = 'none';
        if (noTransactions) noTransactions.style.display = 'none';
        if (transactionsError) transactionsError.style.display = 'none';
    }

    function hideTransactionsLoading() {
        const localLoading = document.getElementById('transactionsLoading');
        if (localLoading) localLoading.style.display = 'none';
    }

    function showError(message) {
        const transactionsError = document.getElementById('transactionsError');
        const errorText = document.getElementById('errorText');
        const transactionsTable = document.getElementById('transactionsTable');
        const noTransactions = document.getElementById('noTransactions');

        if (transactionsError) transactionsError.style.display = 'block';
        if (errorText) errorText.textContent = message;
        if (transactionsTable) transactionsTable.style.display = 'none';
        if (noTransactions) noTransactions.style.display = 'none';
    }

    function getPriorityColor(priority) {
        const colors = {
            'low': 'secondary',
            'normal': 'primary',
            'high': 'warning',
            'urgent': 'danger'
        };
        return colors[priority] || 'secondary';
    }

    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function viewTransaction(transactionId) {
        // Open transaction detail modal with the ID
        openTransactionDetail(transactionId);
    }

    function updateTransactionStatusModal(transactionId) {
        // Open status update modal
        openTransactionStatusModal(transactionId);
    }

    function downloadTransaction(transactionId) {
        // Download transaction document
        window.location.href = `<?= base_url('assessor/transactions/') ?>${transactionId}/download`;
    }      /*       * * Open transaction detail modal
     */
    function openTransactionDetail(transactionId) {
        const modal = new bootstrap.Modal(document.getElementById('transactionDetailModal'));
        const modalContent = document.getElementById('transactionDetailContent');

        // Show loading
        modalContent.innerHTML = `
                        <div class="loading-spinner text-center">
                            <i class="fas fa-spinner fa-spin"></i>
                           
                        </div>
                    `;

        modal.show();

        // Fetch transaction details
        fetch(`<?= base_url('assessor/transaction/') ?>${transactionId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderTransactionDetail(data.transaction);
                } else {
                    modalContent.innerHTML = `
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Failed to load transaction details.
                                </div>
                            `;
                }
            })
            .catch(error => {
                console.error('Error loading transaction details:', error);
                modalContent.innerHTML = `
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                Error loading transaction details.
                            </div>
                        `;
            });
    }

    /**
     * Render transaction details in modal
     */
    function renderTransactionDetail(transaction) {
        const modalContent = document.getElementById('transactionDetailContent');
        modalContent.innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Transaction Information</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Transaction ID:</strong></td><td>${transaction.transaction_id}</td></tr>
                                    <tr><td><strong>Type:</strong></td><td>${transaction.transaction_type}</td></tr>
                                    <tr><td><strong>Status:</strong></td><td><span class="badge bg-${getStatusColor(transaction.status)}" style="background-color: ${getStatusColorHex(transaction.status)} !important; color: ${getStatusTextColor(transaction.status)} !important;">${transaction.status}</span></td></tr>
                                    <tr><td><strong>Priority:</strong></td><td><span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority}</span></td></tr>
                                    <tr><td><strong>Created:</strong></td><td>${formatDate(transaction.created_at)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Property Owner</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Name:</strong></td><td>${transaction.owner_name}</td></tr>
                                    <tr><td><strong>Email:</strong></td><td>${transaction.owner_email}</td></tr>
                                    <tr><td><strong>Property:</strong></td><td>${transaction.property_address}</td></tr>
                                </table>
                            </div>
                        </div>
                        ${transaction.remarks ? `
                            <div class="mt-3">
                                <h6>Remarks</h6>
                                <p class="text-muted">${transaction.remarks}</p>
                            </div>
                        ` : ''}
                    `;
    }

    /**
     * Open transaction status update modal
     */
    function openTransactionStatusModal(transactionId) {
        const modal = new bootstrap.Modal(document.getElementById('transactionStatusModal'));

        // Store transaction ID for later use
        window.currentTransactionId = transactionId;
        // Also store on the modal element as a reliable fallback
        const modalEl = document.getElementById('transactionStatusModal');
        if (modalEl) {
            modalEl.dataset.transactionId = transactionId;
        }

        // Reset form
        document.getElementById('statusSelect').value = '';
        document.getElementById('prioritySelect').value = '';
        document.getElementById('remarksText').value = '';

        modal.show();
    }

    /**
     * Submit transaction status update
     */
    function submitTransactionUpdate() {
        // Prefer global, fall back to data attribute on the modal element
        let transactionId = window.currentTransactionId;
        if (!transactionId) {
            const modalEl = document.getElementById('transactionStatusModal');
            transactionId = modalEl ? modalEl.dataset.transactionId : null;
        }
        if (!transactionId) {
            showNotification('Missing transaction ID. Please reopen the Update Status modal from a transaction row.', 'error');
            return;
        }
        const status = document.getElementById('statusSelect').value;
        const priority = document.getElementById('prioritySelect').value;
        const remarks = document.getElementById('remarksText').value;

        if (!status && !priority && !remarks.trim()) {
            showNotification('Please make at least one change', 'warning');
            return;
        }

        const updateData = new FormData();
        updateData.append('transaction_id', transactionId);
        if (status) updateData.append('status', status);
        if (priority) updateData.append('priority', priority);
        if (remarks.trim()) updateData.append('remarks', remarks);

        fetch(`<?= base_url('assessor/transaction/update-status') ?>`, {
            method: 'POST',
            body: updateData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Transaction updated successfully', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('transactionStatusModal')).hide();
                    loadTransactions(); // Refresh the table
                } else {
                    showNotification(data.message || 'Failed to update transaction', 'error');
                }
            })
            .catch(error => {
                console.error('Error updating transaction:', error);
                showNotification('Error updating transaction', 'error');
            });
    }

    // Bulk Operations Functions
    function bulkDeleteTransactions() {
        const selectedCheckboxes = document.querySelectorAll('.transaction-checkbox:checked');
        const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);

        if (selectedIds.length === 0) {
            showNotification('Please select transactions to delete', 'warning');
            return;
        }

        // Check assignment for each transaction to determine PIN requirement
        const currentUserId = String(LOGGED_IN_USER_ID);
        const transactionsRequiringPin = [];
        const transactionsNotRequiringPin = [];

        selectedCheckboxes.forEach(checkbox => {
            const transactionId = checkbox.value;
            const transactionRow = checkbox.closest('tr');

            // Get assigned_to from data attribute (we added this earlier)
            let assignedTo = transactionRow.getAttribute('data-assigned-to') || '';

            // Check if transaction is assigned to current user
            const isAssignedToCurrentUser = String(assignedTo) === currentUserId;

            if (isAssignedToCurrentUser) {
                transactionsNotRequiringPin.push(transactionId);
            } else {
                transactionsRequiringPin.push(transactionId);
            }
        });

        if (transactionsRequiringPin.length > 0) {
            // Some transactions require PIN - show PIN modal
            try {
                // Store the bulk action data and show PIN modal
                pendingBulkAction = {
                    action: 'delete',
                    allSelectedIds: selectedIds,
                    pinRequiredIds: transactionsRequiringPin,
                    noPinIds: transactionsNotRequiringPin
                };

                // Check if modal elements exist
                const modalTitle = document.getElementById('pinVerificationModalLabel');
                const warningAlert = document.querySelector('#pinVerificationModal .alert-warning');
                const pinModal = document.getElementById('pinVerificationModal');

                if (!modalTitle || !warningAlert || !pinModal) {
                    console.error('PIN modal elements not found');
                    // Fallback to prompt
                    const pin = prompt('Enter administrative PIN to delete non-assigned transactions:');
                    if (pin === '4444') {
                        executeBulkDelete(selectedIds, true);
                    } else if (pin !== null) {
                        showNotification('Invalid PIN', 'error');
                    }
                    return;
                }

                // Update modal content for bulk delete
                modalTitle.textContent = 'Bulk Delete - Authorization Required';
                warningAlert.innerHTML = `
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> You are about to delete ${selectedIds.length} transaction(s).<br>
                    ${transactionsRequiringPin.length} of these are not assigned to you and require administrative PIN.<br>
                    ${transactionsNotRequiringPin.length} are assigned to you and will be deleted directly.
                `;

                // Clear previous PIN input and errors
                const adminPinInput = document.getElementById('adminPin');
                const pinError = document.getElementById('pinError');

                if (adminPinInput) adminPinInput.value = '';
                if (pinError) pinError.classList.add('d-none');

                // Show the modal
                const modal = new bootstrap.Modal(pinModal);
                modal.show();

                // Focus on PIN input
                setTimeout(() => {
                    if (adminPinInput) adminPinInput.focus();
                }, 300);

            } catch (error) {
                console.error('Error showing PIN modal:', error);
                // Fallback to prompt
                const pin = prompt('Enter administrative PIN to delete non-assigned transactions:');
                if (pin === '4444') {
                    executeBulkDelete(selectedIds, true);
                } else if (pin !== null) {
                    showNotification('Invalid PIN', 'error');
                }
            }
        } else {
            // All transactions are assigned to current user - no PIN required
            executeBulkDelete(selectedIds, false);
        }
    }

    function bulkUpdateStatus() {
        const selectedCheckboxes = document.querySelectorAll('.transaction-checkbox:checked');
        const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);

        if (selectedIds.length === 0) {
            showNotification('Please select transactions to update', 'warning');
            return;
        }

        // Check assignment for each transaction to determine PIN requirement
        const currentUserId = String(LOGGED_IN_USER_ID);
        const transactionsRequiringPin = [];
        const transactionsNotRequiringPin = [];

        selectedCheckboxes.forEach(checkbox => {
            const transactionId = checkbox.value;
            const transactionRow = checkbox.closest('tr');

            // Get assigned_to from data attribute (we added this earlier)
            let assignedTo = transactionRow.getAttribute('data-assigned-to') || '';

            // Check if transaction is assigned to current user
            const isAssignedToCurrentUser = String(assignedTo) === currentUserId;

            if (isAssignedToCurrentUser) {
                transactionsNotRequiringPin.push(transactionId);
            } else {
                transactionsRequiringPin.push(transactionId);
            }
        });

        if (transactionsRequiringPin.length > 0) {
            // Some transactions require PIN - show PIN modal
            try {
                // Store the bulk action data and show PIN modal
                pendingBulkAction = {
                    action: 'update',
                    allSelectedIds: selectedIds,
                    pinRequiredIds: transactionsRequiringPin,
                    noPinIds: transactionsNotRequiringPin
                };

                // Check if modal elements exist
                const modalTitle = document.getElementById('pinVerificationModalLabel');
                const warningAlert = document.querySelector('#pinVerificationModal .alert-warning');
                const pinModal = document.getElementById('pinVerificationModal');

                if (!modalTitle || !warningAlert || !pinModal) {
                    console.error('PIN modal elements not found');
                    // Fallback to prompt
                    const pin = prompt('Enter administrative PIN to update non-assigned transactions:');
                    if (pin === '4444') {
                        showBulkUpdateModal(selectedIds, true);
                    } else if (pin !== null) {
                        showNotification('Invalid PIN', 'error');
                    }
                    return;
                }

                // Update modal content for bulk update
                modalTitle.textContent = 'Bulk Update - Authorization Required';
                warningAlert.innerHTML = `
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> You are about to update ${selectedIds.length} transaction(s).<br>
                    ${transactionsRequiringPin.length} of these are not assigned to you and require administrative PIN.<br>
                    ${transactionsNotRequiringPin.length} are assigned to you and will be updated directly.
                `;

                // Clear previous PIN input and errors
                const adminPinInput = document.getElementById('adminPin');
                const pinError = document.getElementById('pinError');

                if (adminPinInput) adminPinInput.value = '';
                if (pinError) pinError.classList.add('d-none');

                // Show the modal
                const modal = new bootstrap.Modal(pinModal);
                modal.show();

                // Focus on PIN input
                setTimeout(() => {
                    if (adminPinInput) adminPinInput.focus();
                }, 300);

            } catch (error) {
                console.error('Error showing PIN modal:', error);
                // Fallback to prompt
                const pin = prompt('Enter administrative PIN to update non-assigned transactions:');
                if (pin === '4444') {
                    showBulkUpdateModal(selectedIds, true);
                } else if (pin !== null) {
                    showNotification('Invalid PIN', 'error');
                }
            }
        } else {
            // All transactions are assigned to current user - no PIN required
            showBulkUpdateModal(selectedIds, false);
        }
    }

    function showBulkPinModal(action, allSelectedIds, pinRequiredIds, noPinIds) {
        // Store bulk operation data
        pendingBulkAction = {
            action: action,
            allSelectedIds: allSelectedIds,
            pinRequiredIds: pinRequiredIds,
            noPinIds: noPinIds
        };

        // Update modal content for bulk operations
        const modalTitle = document.getElementById('pinVerificationModalLabel');
        const warningAlert = document.querySelector('#pinVerificationModal .alert-warning');

        if (action === 'delete') {
            modalTitle.textContent = 'Bulk Delete - Authorization Required';
            warningAlert.innerHTML = `
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Warning:</strong> You are about to delete ${allSelectedIds.length} transaction(s). 
                ${pinRequiredIds.length} of these are not assigned to you or are unassigned. 
                Administrative PIN is required to proceed.
            `;
        } else if (action === 'update') {
            modalTitle.textContent = 'Bulk Update - Authorization Required';
            warningAlert.innerHTML = `
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Warning:</strong> You are about to update ${allSelectedIds.length} transaction(s). 
                ${pinRequiredIds.length} of these are not assigned to you or are unassigned. 
                Administrative PIN is required to proceed.
            `;
        }

        // Clear previous PIN input and errors
        document.getElementById('adminPin').value = '';
        document.getElementById('pinError').classList.add('d-none');

        // Show the modal
        const pinModal = new bootstrap.Modal(document.getElementById('pinVerificationModal'));
        pinModal.show();

        // Focus on PIN input
        setTimeout(() => {
            document.getElementById('adminPin').focus();
        }, 500);
    }

    function executeBulkDelete(transactionIds, pinVerified = false) {
        if (!confirm(`Are you sure you want to delete ${transactionIds.length} transaction(s)? This action cannot be undone.`)) {
            return;
        }

        showLoading('Deleting Transactions...');

        const requestBody = {
            transaction_ids: transactionIds
        };

        if (pinVerified) {
            requestBody.admin_override = true;
            requestBody.pin_verified = true;
        }

        fetch(`<?= base_url('assessor/bulk-delete-transactions') ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(requestBody)
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showNotification(`${data.deleted_count || transactionIds.length} transaction(s) deleted successfully!`, 'success');
                    // Clear selection and refresh the transactions list
                    clearSelection();
                    loadTransactions();
                } else {
                    showNotification(data.message || 'Failed to delete transactions', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error deleting transactions:', error);
                showNotification('Failed to delete transactions. Please try again.', 'error');
            });
    }

    function showBulkUpdateModal(transactionIds, pinVerified = false) {
        // Store the transaction IDs and PIN status for later use
        window.bulkUpdateData = {
            transactionIds: transactionIds,
            pinVerified: pinVerified
        };

        // Create and show a simple status selection modal
        const statusOptions = [{
            value: 'pending',
            label: 'Pending',
            color: 'secondary'
        },
        {
            value: 'processing',
            label: 'Processing',
            color: 'info'
        },
        {
            value: 'approved',
            label: 'Approved',
            color: 'success'
        },
        {
            value: 'completed',
            label: 'Completed',
            color: 'primary'
        },
        {
            value: 'rejected',
            label: 'Rejected',
            color: 'danger'
        },
        {
            value: 'on_hold',
            label: 'On Hold',
            color: 'warning'
        }
        ];

        const priorityOptions = [{
            value: 'low',
            label: 'Low',
            color: 'secondary'
        },
        {
            value: 'normal',
            label: 'Normal',
            color: 'info'
        },
        {
            value: 'high',
            label: 'High',
            color: 'warning'
        },
        {
            value: 'urgent',
            label: 'Urgent',
            color: 'danger'
        }
        ];

        // Create modal content
        const modalContent = `
            <div class="modal fade" id="bulkUpdateModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Bulk Update ${transactionIds.length} Transaction(s)</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">New Status <span class="text-danger">*</span></label>
                                <select id="bulkNewStatus" class="form-select" required>
                                    <option value="">Select new status</option>
                                    ${statusOptions.map(option => `<option value="${option.value}">${option.label}</option>`).join('')}
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Priority (Optional)</label>
                                <select id="bulkNewPriority" class="form-select">
                                    <option value="">Keep current priority</option>
                                    ${priorityOptions.map(option => `<option value="${option.value}">${option.label}</option>`).join('')}
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Remarks (Optional)</label>
                                <textarea id="bulkRemarks" class="form-control" rows="3" placeholder="Optional remarks for this bulk update"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="executeBulkUpdate()">Update Transactions</button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove existing modal if any
        const existingModal = document.getElementById('bulkUpdateModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Add modal to page
        document.body.insertAdjacentHTML('beforeend', modalContent);

        // Show the modal
        const bulkUpdateModal = new bootstrap.Modal(document.getElementById('bulkUpdateModal'));
        bulkUpdateModal.show();
    }

    function executeBulkUpdate() {
        const newStatus = document.getElementById('bulkNewStatus').value;
        const newPriority = document.getElementById('bulkNewPriority').value;
        const remarks = document.getElementById('bulkRemarks').value;

        if (!newStatus) {
            showNotification('Please select a new status', 'warning');
            return;
        }

        if (!window.bulkUpdateData) {
            showNotification('No transactions selected for update', 'error');
            return;
        }

        const {
            transactionIds,
            pinVerified
        } = window.bulkUpdateData;

        if (!confirm(`Are you sure you want to update ${transactionIds.length} transaction(s) to "${newStatus}" status?`)) {
            return;
        }

        // Hide the update modal
        const bulkUpdateModal = bootstrap.Modal.getInstance(document.getElementById('bulkUpdateModal'));
        bulkUpdateModal.hide();

        showLoading('Updating Transactions...');

        const requestBody = {
            transaction_ids: transactionIds,
            new_status: newStatus
        };

        if (newPriority) {
            requestBody.new_priority = newPriority;
        }

        if (remarks) {
            requestBody.remarks = remarks;
        }

        if (pinVerified) {
            requestBody.admin_override = true;
            requestBody.pin_verified = true;
        }

        fetch(`<?= base_url('assessor/bulk-update-status') ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(requestBody)
        })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showNotification(`${data.updated_count || transactionIds.length} transaction(s) updated successfully!`, 'success');
                    // Clear selection and refresh the transactions list
                    clearSelection();
                    loadTransactions();

                    // Clear bulk update data
                    window.bulkUpdateData = null;
                } else {
                    showNotification(data.message || 'Failed to update transactions', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error updating transactions:', error);
                showNotification('Failed to update transactions. Please try again.', 'error');
            });
    }

    function bulkExportTransactions() {
        const selectedCheckboxes = document.querySelectorAll('.transaction-checkbox:checked');
        const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);

        if (selectedIds.length === 0) {
            showNotification('Please select transactions to export', 'warning');
            return;
        }

        // Create export URL with selected IDs
        const params = new URLSearchParams({
            ids: selectedIds.join(','),
            export_type: 'selected'
        });

        window.open('<?= base_url('assessor/transactions/export') ?>?' + params.toString(), '_blank');
        showNotification(`Exporting ${selectedIds.length} selected transaction(s)...`, 'info');
    }

    function clearSelection() {
        const checkboxes = document.querySelectorAll('.transaction-checkbox');
        checkboxes.forEach(cb => cb.checked = false);

        const selectAllCheckbox = document.getElementById('selectAllTransactions');
        if (selectAllCheckbox) selectAllCheckbox.checked = false;

        updateBulkActions();
    }

    function toggleSelectAll() {
        const selectAllCheckbox = document.getElementById('selectAllTransactions');
        const checkboxes = document.querySelectorAll('.transaction-checkbox');

        checkboxes.forEach(cb => {
            cb.checked = selectAllCheckbox.checked;
        });

        updateBulkActions();
    }

    function updateBulkActions() {
        const selectedCheckboxes = document.querySelectorAll('.transaction-checkbox:checked');
        const bulkToolbar = document.getElementById('bulkActionsToolbar');
        const selectedCount = document.getElementById('selectedCount');

        if (selectedCheckboxes.length > 0) {
            bulkToolbar.style.display = 'block';
            selectedCount.textContent = selectedCheckboxes.length;
        } else {
            bulkToolbar.style.display = 'none';
        }

        // Update select all checkbox state
        const allCheckboxes = document.querySelectorAll('.transaction-checkbox');
        const selectAllCheckbox = document.getElementById('selectAllTransactions');

        if (selectedCheckboxes.length === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (selectedCheckboxes.length === allCheckboxes.length) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.indeterminate = true;
            selectAllCheckbox.checked = false;
        }
    }

    // Enhanced PIN verification for bulk operations
    let pendingBulkAction = null;

    // Basic notification function (fallback if global one doesn't exist)
    function showNotification(message, type = 'info') {
        // Try to use global notification system first
        if (typeof window.showAlert === 'function') {
            window.showAlert(message, type);
            return;
        }

        // Fallback to simple alert for now
        console.log(`[${type.toUpperCase()}] ${message}`);

        // Create a simple toast notification
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${type === 'error' ? 'exclamation-circle' : type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close ms-auto" aria-label="Close"></button>
            </div>
        `;

        document.body.appendChild(toast);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 5000);

        // Add click to close functionality
        toast.querySelector('.btn-close').addEventListener('click', () => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        });
    }

    // Basic loading functions (fallback if global ones don't exist)
    function showLoading(message = 'Loading...') {
        // Try to use global loading system first
        if (typeof window.showGlobalLoading === 'function') {
            window.showGlobalLoading(message);
            return;
        }

        // Create simple loading overlay
        let loadingOverlay = document.getElementById('customLoadingOverlay');
        if (!loadingOverlay) {
            loadingOverlay = document.createElement('div');
            loadingOverlay.id = 'customLoadingOverlay';
            loadingOverlay.className = 'position-fixed w-100 h-100 d-flex align-items-center justify-content-center';
            loadingOverlay.style.cssText = 'top: 0; left: 0; background: rgba(0,0,0,0.5); z-index: 9999;';
            loadingOverlay.innerHTML = `
                <div class="bg-white p-4 rounded shadow">
                    <div class="d-flex align-items-center">
                        <div class="spinner-border spinner-border-sm me-3" role="status"></div>
                        <span id="loadingMessage">${message}</span>
                    </div>
                </div>
            `;
            document.body.appendChild(loadingOverlay);
        } else {
            document.getElementById('loadingMessage').textContent = message;
            loadingOverlay.style.display = 'flex';
        }
    }

    function hideLoading() {
        // Try to use global loading system first
        if (typeof window.hideGlobalLoading === 'function') {
            window.hideGlobalLoading();
            return;
        }

        const loadingOverlay = document.getElementById('customLoadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
    }

    // Debounce function for search input
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
</script>