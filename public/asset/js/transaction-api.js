/**
 * Transaction API Handler for Assessor Interface
 */

class TransactionAPI {
    constructor() {
        this.baseURL = '/api/transactions';
        this.currentPage = 1;
        this.currentFilters = {};
    }

    /**
     * Get all transactions with filters and pagination
     */
    async getTransactions(filters = {}, page = 1) {
        try {
            const params = new URLSearchParams({
                page: page,
                limit: 10,
                ...filters
            });

            const response = await fetch(`${this.baseURL}/?${params}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching transactions:', error);
            throw error;
        }
    }

    /**
     * Get transaction details by ID
     */
    async getTransaction(id) {
        try {
            const response = await fetch(`${this.baseURL}/${id}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching transaction:', error);
            throw error;
        }
    }

    /**
     * Update transaction status
     */
    async updateStatus(transactionId, status, remarks = '') {
        try {
            const response = await fetch(`${this.baseURL}/update-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    transaction_id: transactionId,
                    status: status,
                    remarks: remarks
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error updating transaction status:', error);
            throw error;
        }
    }

    /**
     * Assign transaction to current assessor
     */
    async assignTransaction(transactionId) {
        try {
            const response = await fetch(`${this.baseURL}/assign`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    transaction_id: transactionId
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error assigning transaction:', error);
            throw error;
        }
    }

    /**
     * Get transaction statistics
     */
    async getStats() {
        try {
            const response = await fetch(`${this.baseURL}/stats`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching statistics:', error);
            throw error;
        }
    }

    /**
     * Get pending transactions
     */
    async getPendingTransactions(filters = {}, page = 1) {
        try {
            const params = new URLSearchParams({
                page: page,
                limit: 10,
                ...filters
            });

            const response = await fetch(`${this.baseURL}/pending?${params}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching pending transactions:', error);
            throw error;
        }
    }

    /**
     * Get transaction types
     */
    async getTransactionTypes() {
        try {
            const response = await fetch(`${this.baseURL}/types`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching transaction types:', error);
            throw error;
        }
    }

    /**
     * Get transaction priorities
     */
    async getTransactionPriorities() {
        try {
            const response = await fetch(`${this.baseURL}/priorities`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching priorities:', error);
            throw error;
        }
    }
}

// Global transaction API instance
const transactionAPI = new TransactionAPI();

/**
 * Load transactions into the table
 */
async function loadTransactions(filters = {}, page = 1) {
    try {
        showLoading();
        
        const response = await transactionAPI.getTransactions(filters, page);
        
        if (response.success) {
            displayTransactions(response.data);
            updatePagination(response.pagination);
            updateStats(response.stats);
        } else {
            showError('Failed to load transactions: ' + response.message);
        }
    } catch (error) {
        showError('Error loading transactions: ' + error.message);
    } finally {
        hideLoading();
    }
}

/**
 * Display transactions in the table
 */
function displayTransactions(transactions) {
    const tbody = document.getElementById('transactionsTableBody');
    
    if (!transactions || transactions.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="empty-state">
                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                        <h5>No Transactions Found</h5>
                        <p class="text-muted">No transactions match your current filters.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = transactions.map(transaction => `
        <tr>
            <td>
                <div class="transaction-code">
                    <strong>${transaction.transaction_code || '-'}</strong>
                </div>
            </td>
            <td>
                <span class="badge bg-info">${transaction.transaction_type || '-'}</span>
            </td>
            <td>
                <div class="owner-info">
                    <div class="owner-name">${transaction.owner_name || '-'}</div>
                    <div class="owner-email text-muted">${transaction.email_address || '-'}</div>
                </div>
            </td>
            <td>
                ${getStatusBadge(transaction.status)}
            </td>
            <td>
                ${getPriorityBadge(transaction.priority)}
            </td>
            <td>${formatDate(transaction.created_at)}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewTransaction('${transaction.id}')">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="updateTransactionStatus('${transaction.id}', 'completed')">
                        <i class="fas fa-check"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-info" onclick="editTransaction('${transaction.id}')">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

/**
 * Update transaction statistics
 */
function updateStats(stats) {
    if (stats) {
        document.getElementById('pendingCount').textContent = stats.pending || 0;
        document.getElementById('processingCount').textContent = stats.processing || 0;
        document.getElementById('completedCount').textContent = stats.completed || 0;
        document.getElementById('urgentCount').textContent = stats.urgent || 0;
    }
}

/**
 * Update pagination
 */
function updatePagination(pagination) {
    const paginationContainer = document.getElementById('pagination');
    
    if (!pagination || pagination.total_pages <= 1) {
        paginationContainer.innerHTML = '';
        return;
    }

    let paginationHTML = '';
    
    // Previous button
    if (pagination.current_page > 1) {
        paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadTransactions(currentFilters, ${pagination.current_page - 1})">Previous</a></li>`;
    }

    // Page numbers
    for (let i = 1; i <= pagination.total_pages; i++) {
        if (i === pagination.current_page) {
            paginationHTML += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
        } else {
            paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadTransactions(currentFilters, ${i})">${i}</a></li>`;
        }
    }

    // Next button
    if (pagination.current_page < pagination.total_pages) {
        paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadTransactions(currentFilters, ${pagination.current_page + 1})">Next</a></li>`;
    }

    paginationContainer.innerHTML = paginationHTML;
}

/**
 * Filter transactions
 */
function filterTransactions() {
    const status = document.getElementById('statusFilter').value;
    const priority = document.getElementById('priorityFilter').value;
    const type = document.getElementById('typeFilter').value;
    const search = document.getElementById('transactionSearch').value;

    currentFilters = {};
    if (status) currentFilters.status = status;
    if (priority) currentFilters.priority = priority;
    if (type) currentFilters.type = type;
    if (search) currentFilters.search = search;

    loadTransactions(currentFilters, 1);
}

/**
 * Reset filters
 */
function resetFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('priorityFilter').value = '';
    document.getElementById('typeFilter').value = '';
    document.getElementById('transactionSearch').value = '';
    
    currentFilters = {};
    loadTransactions({}, 1);
}

/**
 * Search transactions
 */
function searchTransactions() {
    const searchTerm = document.getElementById('transactionSearch').value;
    currentFilters.search = searchTerm;
    loadTransactions(currentFilters, 1);
}

/**
 * View transaction details
 */
async function viewTransaction(transactionId) {
    try {
        const response = await transactionAPI.getTransaction(transactionId);
        
        if (response.success) {
            // Open modal with transaction details
            openTransactionModal(response.data);
        } else {
            showError('Failed to load transaction details: ' + response.message);
        }
    } catch (error) {
        showError('Error loading transaction details: ' + error.message);
    }
}

/**
 * Update transaction status
 */
async function updateTransactionStatus(transactionId, status) {
    try {
        const remarks = prompt('Enter remarks (optional):');
        
        const response = await transactionAPI.updateStatus(transactionId, status, remarks);
        
        if (response.success) {
            showSuccess('Transaction status updated successfully');
            loadTransactions(currentFilters, 1); // Reload transactions
        } else {
            showError('Failed to update transaction status: ' + response.message);
        }
    } catch (error) {
        showError('Error updating transaction status: ' + error.message);
    }
}

/**
 * Assign transaction to current assessor
 */
async function assignTransaction(transactionId) {
    try {
        const response = await transactionAPI.assignTransaction(transactionId);
        
        if (response.success) {
            showSuccess('Transaction assigned successfully');
            loadTransactions(currentFilters, 1); // Reload transactions
        } else {
            showError('Failed to assign transaction: ' + response.message);
        }
    } catch (error) {
        showError('Error assigning transaction: ' + error.message);
    }
}

/**
 * Get status badge HTML
 */
function getStatusBadge(status) {
    const badges = {
        'pending': 'bg-warning',
        'processing': 'bg-info',
        'completed': 'bg-success',
        'cancelled': 'bg-secondary',
        'rejected': 'bg-danger'
    };
    
    const badgeClass = badges[status] || 'bg-secondary';
    return `<span class="badge ${badgeClass}">${status ? status.charAt(0).toUpperCase() + status.slice(1) : '-'}</span>`;
}

/**
 * Get priority badge HTML
 */
function getPriorityBadge(priority) {
    const badges = {
        'low': 'bg-success',
        'normal': 'bg-info',
        'high': 'bg-warning',
        'urgent': 'bg-danger'
    };
    
    const badgeClass = badges[priority] || 'bg-secondary';
    return `<span class="badge ${badgeClass}">${priority ? priority.charAt(0).toUpperCase() + priority.slice(1) : '-'}</span>`;
}

/**
 * Format date
 */
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString();
}

/**
 * Show loading state
 */
function showLoading() {
    const tbody = document.getElementById('transactionsTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="7" class="text-center">
                <div class="loading-spinner">
                    <i class="fas fa-spinner fa-spin"></i>
                    Loading transactions...
                </div>
            </td>
        </tr>
    `;
}

/**
 * Hide loading state
 */
function hideLoading() {
    // Loading state is replaced by actual data
}

/**
 * Show success message
 */
function showSuccess(message) {
    // You can implement a toast notification system here
    alert('Success: ' + message);
}

/**
 * Show error message
 */
function showError(message) {
    // You can implement a toast notification system here
    alert('Error: ' + message);
}

// Global variables
let currentFilters = {};

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Load initial transactions
    loadTransactions();
    
    // Add event listeners for filters
    document.getElementById('statusFilter')?.addEventListener('change', filterTransactions);
    document.getElementById('priorityFilter')?.addEventListener('change', filterTransactions);
    document.getElementById('typeFilter')?.addEventListener('change', filterTransactions);
    
    // Add event listener for search
    document.getElementById('transactionSearch')?.addEventListener('input', debounce(searchTransactions, 500));
});

/**
 * Debounce function for search
 */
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