// Dashboard Component JavaScript
// This file handles all dashboard-specific functionality

// Dashboard data loading functions
let dashboardData = null;

// Realtime dashboard refresh controls
let __dashboardRefreshTimer = null;
const __DASHBOARD_REFRESH_MS = 30000; // 30s
let __dashboardLoading = false;

function __startDashboardAutoRefresh() {
    if (__dashboardRefreshTimer) return;
    __dashboardRefreshTimer = setInterval(() => {
        // Skip when tab not visible to save resources
        if (document.hidden) return;
        loadDashboardData();
    }, __DASHBOARD_REFRESH_MS);
}

function __stopDashboardAutoRefresh() {
    if (__dashboardRefreshTimer) {
        clearInterval(__dashboardRefreshTimer);
        __dashboardRefreshTimer = null;
    }
}

// Load dashboard data when page loads and start auto-refresh
document.addEventListener('DOMContentLoaded', function () {
    loadDashboardData();
    __startDashboardAutoRefresh();
});

// Pause/resume auto-refresh when page visibility changes
document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
        __stopDashboardAutoRefresh();
    } else {
        loadDashboardData();
        __startDashboardAutoRefresh();
    }
});

/**
 * Load dashboard data using fetch API
 */
function loadDashboardData() {
    if (__dashboardLoading) return; // prevent overlapping requests
    __dashboardLoading = true;
    // Show loading state
    showDashboardLoading(true);

    fetch(`<?= base_url('assessor/dashboard-data') ?>`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            dashboardData = data;
            updateDashboardMetrics(data.stats);
            updatePropertyOwners(data.propertyOwners);
            updatePendingDocuments(data.documentsPendingReview);
            updateUpcomingDeadlines(data.upcomingDeadlines);
            updateRecentAssessments(data.recentAssessments);
            showDashboardLoading(false);
            __dashboardLoading = false;
        })
        .catch(error => {
            console.error('Error loading dashboard data:', error);
            showNotification('Failed to load dashboard data', 'error');
            showDashboardLoading(false);
            __dashboardLoading = false;
        });
}

/**
 * Show/hide dashboard loading state
 */
function showDashboardLoading(show) {
    const metricCards = document.querySelectorAll('.metric-card .metric-value');
    metricCards.forEach(card => {
        if (show) {
            card.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
    });
}

/**
 * Load metrics data specifically
 */
function loadMetrics() {
    fetch(`<?= base_url('assessor/metrics') ?>`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => {
            updateDashboardMetrics(data);
        })
        .catch(error => {
            console.error('Error loading metrics:', error);
        });
}

/**
 * Update dashboard metric cards
 */
function updateDashboardMetrics(stats) {
    // Update metric cards with real data using IDs
    const pendingElement = document.getElementById('pendingAssessments');
    const completedElement = document.getElementById('completedToday');
    const documentsElement = document.getElementById('documentReviews');
    const processingElement = document.getElementById('processingTime');
    const totalElement = document.querySelector('.status-value');

    if (pendingElement) pendingElement.textContent = stats.pending_assessments || 0;
    if (completedElement) completedElement.textContent = stats.completed_today || 0;
    if (documentsElement) documentsElement.textContent = stats.document_reviews || 0;
    if (processingElement) processingElement.textContent = stats.avg_processing_time || '2d:15h';
    if (totalElement) totalElement.textContent = stats.total_assessments || 0;

    // Update performance changes if available
    if (stats.performance_change) {
        const pendingChange = document.getElementById('pendingChange');
        const completedChange = document.getElementById('completedChange');
        const documentsChange = document.getElementById('documentsChange');
        const processingChange = document.getElementById('processingChange');

        if (pendingChange) pendingChange.textContent = stats.performance_change.pending || '+5.3%';
        if (completedChange) completedChange.textContent = stats.performance_change.completed || '+12.1%';
        if (documentsChange) documentsChange.textContent = stats.performance_change.documents || '+2.8%';
        if (processingChange) processingChange.textContent = stats.performance_change.processing_time || '-8.5%';
    }
}

/**
 * Show notification to user
 */
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';

    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

/**
 * Update property owners section
 */
function updatePropertyOwners(owners) {
    // reserved for dashboard snapshot, full rendering handled by loadOwners()
}

/**
 * Update pending documents
 */
function updatePendingDocuments(documents) {
    // This can be used to populate pending documents
    console.log('Pending documents:', documents);
}

/**
 * Update upcoming deadlines
 */
function updateUpcomingDeadlines(deadlines) {
    // This can be used to populate upcoming deadlines
    console.log('Upcoming deadlines:', deadlines);
}

/**
 * Update recent assessments
 */
function updateRecentAssessments(assessments) {
    // This can be used to populate recent assessments
    console.log('Recent assessments:', assessments);
}

/**
 * Refresh dashboard data
 */
function refreshDashboard() {
    loadDashboardData();
    loadMetrics();
    loadRecentActivity();
    showNotification('Dashboard refreshed', 'success');
}

/**
 * Show dashboard tab content
 */
function showDashboardTab(tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.dashboard-tab-content');
    tabContents.forEach(content => content.classList.remove('active'));

    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.nav-tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    // Show selected tab content
    const selectedContent = document.getElementById(tabName + '-tab');
    if (selectedContent) {
        selectedContent.classList.add('active');
    }

    // Add active class to clicked tab
    const clickedTab = event.target;
    clickedTab.classList.add('active');

    // Load specific tab data
    switch (tabName) {
        case 'overview':
            loadDashboardData();
            loadMetrics();
            loadRecentActivity();
            break;
        case 'assessments':
            loadAssessmentData();
            break;
        case 'transactions':
            loadTransactionData();
            break;
        case 'appointments':
            loadAppointmentData();
            break;
        case 'documents':
            loadDocumentData();
            break;
        case 'reports':
            loadReportData();
            break;
    }
}

/**
 * Load assessment data for assessments tab
 */
function loadAssessmentData() {
    // Load assessment statistics
    fetch(`<?= base_url('assessor/assessment-stats') ?>`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Assessment data error:', data.error);
                return;
            }

            updateAssessmentStats(data);
            updateRecentAssessmentsTable(data.recent || []);
        })
        .catch(error => {
            console.error('Error loading assessment data:', error);
        });
}

/**
 * Load document data for documents tab
 */
function loadDocumentData() {
    fetch(`<?= base_url('assessor/document-stats') ?>`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Document data error:', data.error);
                return;
            }

            updateDocumentStats(data);
            updateDocumentTypesGrid(data);
            updateRecentDocumentsTable(data.recent || []);
        })
        .catch(error => {
            console.error('Error loading document data:', error);
        });
}

/**
 * Load transaction data for transactions tab
 */
function loadTransactionData() {
    // Load transaction statistics from dashboard data
    fetch(`<?= base_url('assessor/dashboard-data') ?>`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Transaction data error:', data.error);
                return;
            }

            updateTransactionStats(data.stats);
            updateRecentTransactionsTable(data.recentTransactions || []);
        })
        .catch(error => {
            console.error('Error loading transaction data:', error);
        });
}

/**
 * Load appointment data for appointments tab
 */
function loadAppointmentData() {
    fetch(`<?= base_url('assessor/recent-appointments') ?>`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Appointment data error:', data.error);
                return;
            }

            updateAppointmentStats(data);
            updateRecentAppointmentsTable(data.recent || []);
        })
        .catch(error => {
            console.error('Error loading appointment data:', error);
        });
}

/**
 * Load report data for reports tab
 */
function loadReportData() {
    // Initialize charts for reports tab
    initializeReportCharts();
}

/**
 * Load recent activity data
 */
function loadRecentActivity() {
    fetch(`<?= base_url('assessor/recent-activity') ?>`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Recent activity error:', data.error);
                return;
            }

            updateRecentActivityTable(data.activities || []);
            updateRecentActivityList(data.activities || []);
        })
        .catch(error => {
            console.error('Error loading recent activity:', error);
        });
}

/**
 * Update assessment statistics display
 */
function updateAssessmentStats(data) {
    const pendingApproval = document.getElementById('pendingApprovalCount');
    const approved = document.getElementById('approvedCount');
    const rejected = document.getElementById('rejectedCount');
    const monthly = document.getElementById('monthlyCount');

    if (pendingApproval) pendingApproval.textContent = data.pending_approval || 0;
    if (approved) approved.textContent = data.approved || 0;
    if (rejected) rejected.textContent = data.rejected || 0;
    if (monthly) monthly.textContent = data.this_month || 0;
}

/**
 * Update document statistics display
 */
function updateDocumentStats(data) {
    const pendingReview = document.getElementById('pendingReviewCount');
    const verified = document.getElementById('verifiedCount');
    const rejected = document.getElementById('rejectedDocCount');
    const total = document.getElementById('totalDocumentsCount');

    if (pendingReview) pendingReview.textContent = data.pending_review || 0;
    if (verified) verified.textContent = data.verified || 0;
    if (rejected) rejected.textContent = data.rejected || 0;
    if (total) total.textContent = data.total || 0;
}

/**
 * Update transaction statistics display
 */
function updateTransactionStats(stats) {
    const active = document.getElementById('activeTransactionsCount');
    const pending = document.getElementById('pendingTransactionsCount');
    const completed = document.getElementById('completedTransactionsCount');
    const total = document.getElementById('totalTransactionsCount');

    if (active) active.textContent = stats.transactions?.active || 0;
    if (pending) pending.textContent = stats.transactions?.by_status?.pending || 0;
    if (completed) completed.textContent = stats.transactions?.by_status?.completed || 0;
    if (total) total.textContent = stats.transactions?.total || 0;
}

/**
 * Update appointment statistics display
 */
function updateAppointmentStats(data) {
    const pending = document.getElementById('pendingAppointmentsCount');
    const confirmed = document.getElementById('confirmedAppointmentsCount');
    const completed = document.getElementById('completedAppointmentsCount');
    const total = document.getElementById('totalAppointmentsCount');

    if (pending) pending.textContent = data.pending || 0;
    if (confirmed) confirmed.textContent = data.confirmed || 0;
    if (completed) completed.textContent = data.completed || 0;
    if (total) total.textContent = data.total || 0;
}

/**
 * Update recent assessments table
 */
function updateRecentAssessmentsTable(assessments) {
    const tbody = document.getElementById('recentAssessmentsBody');
    if (!tbody) return;

    if (assessments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No recent assessments</td></tr>';
        return;
    }

    tbody.innerHTML = assessments.map(assessment => `
        <tr>
            <td>${assessment.property_name || 'N/A'}</td>
            <td>${assessment.owner_name || 'N/A'}</td>
            <td><span class="badge bg-${getStatusColor(assessment.status)}">${assessment.status || 'N/A'}</span></td>
            <td>${formatDate(assessment.assessment_date)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="viewAssessment(${assessment.id})">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Update recent transactions table
 */
function updateRecentTransactionsTable(transactions) {
    const tbody = document.getElementById('recentTransactionsBody');
    if (!tbody) return;

    if (transactions.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent transactions</td></tr>';
        return;
    }

    tbody.innerHTML = transactions.map(transaction => `
        <tr>
            <td>${transaction.transaction_id || 'N/A'}</td>
            <td>${transaction.owner_name || 'N/A'}</td>
            <td>${transaction.transaction_type || 'N/A'}</td>
            <td><span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status || 'N/A'}</span></td>
            <td>${formatDate(transaction.created_at)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="viewTransaction(${transaction.id})">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Update recent appointments table
 */
function updateRecentAppointmentsTable(appointments) {
    const tbody = document.getElementById('recentAppointmentsBody');
    if (!tbody) return;

    if (appointments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent appointments</td></tr>';
        return;
    }

    tbody.innerHTML = appointments.map(appointment => `
        <tr>
            <td>${appointment.id || 'N/A'}</td>
            <td>${appointment.owner_name || 'N/A'}</td>
            <td>${appointment.purpose || 'N/A'}</td>
            <td><span class="badge bg-${getStatusColor(appointment.status)}">${appointment.status || 'N/A'}</span></td>
            <td>${formatDate(appointment.appointment_date)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment(${appointment.id})">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Update recent documents table
 */
function updateRecentDocumentsTable(documents) {
    const tbody = document.getElementById('recentDocumentsBody');
    if (!tbody) return;

    if (documents.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No recent documents</td></tr>';
        return;
    }

    tbody.innerHTML = documents.map(document => `
        <tr>
            <td>${document.document_name || 'N/A'}</td>
            <td>${document.document_type || 'N/A'}</td>
            <td><span class="badge bg-${getStatusColor(document.verification_status)}">${document.verification_status || 'N/A'}</span></td>
            <td>${formatDate(document.created_at)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="viewDocument(${document.id})">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Update recent activity table
 */
function updateRecentActivityTable(activities) {
    const tbody = document.getElementById('recentActivityTableBody');
    if (!tbody) return;

    if (activities.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center">No recent activity</td></tr>';
        return;
    }

    tbody.innerHTML = activities.map(activity => `
        <tr>
            <td>${activity.description || 'N/A'}</td>
            <td>${activity.type || 'N/A'}</td>
            <td><span class="badge bg-${getStatusColor(activity.status)}">${activity.status || 'N/A'}</span></td>
            <td>${formatDate(activity.created_at)}</td>
        </tr>
    `).join('');
}

/**
 * Update recent activity list
 */
function updateRecentActivityList(activities) {
    const list = document.getElementById('recentActivityList');
    if (!list) return;

    if (activities.length === 0) {
        list.innerHTML = '<div class="no-activity">No recent activity</div>';
        return;
    }

    list.innerHTML = activities.map(activity => `
        <div class="activity-item">
            <div class="activity-icon">
                <i class="fas fa-${getActivityIcon(activity.type)}"></i>
            </div>
            <div class="activity-content">
                <div class="activity-title">${activity.description || 'N/A'}</div>
                <div class="activity-time">${formatDate(activity.created_at)}</div>
            </div>
        </div>
    `).join('');
}

/**
 * Update document types grid
 */
function updateDocumentTypesGrid(data) {
    const grid = document.getElementById('documentTypesGrid');
    if (!grid) return;

    if (!data.document_types || data.document_types.length === 0) {
        grid.innerHTML = '<div class="no-documents">No document types available</div>';
        return;
    }

    grid.innerHTML = data.document_types.map(docType => `
        <div class="document-type-card">
            <div class="document-type-icon">
                <i class="fas fa-${getDocumentTypeIcon(docType.type)}"></i>
            </div>
            <div class="document-type-info">
                <h6>${docType.type || 'N/A'}</h6>
                <p>${docType.count || 0} documents</p>
            </div>
        </div>
    `).join('');
}

/**
 * Initialize report charts
 */
function initializeReportCharts() {
    // Initialize monthly trends chart
    const monthlyTrendsCtx = document.getElementById('monthlyTrendsChart');
    if (monthlyTrendsCtx) {
        new Chart(monthlyTrendsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Assessments',
                    data: [12, 19, 3, 5, 2, 3],
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    // Initialize processing time chart
    const processingTimeCtx = document.getElementById('processingTimeChart');
    if (processingTimeCtx) {
        new Chart(processingTimeCtx, {
            type: 'bar',
            data: {
                labels: ['Documents', 'Assessments', 'Transactions'],
                datasets: [{
                    label: 'Processing Time (days)',
                    data: [2.5, 3.2, 1.8],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 205, 86, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 205, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
}

/**
 * Refresh recent activity
 */
function refreshRecentActivity() {
    loadRecentActivity();
    showNotification('Recent activity refreshed', 'success');
}

/**
 * Export dashboard data
 */
function exportDashboardData(type) {
    showNotification(`Exporting ${type} data...`, 'info');
    // TODO: Implement export functionality
}

/**
 * Print dashboard data
 */
function printDashboardData(type) {
    showNotification(`Printing ${type} data...`, 'info');
    // TODO: Implement print functionality
}

/**
 * Export assessment data
 */
function exportAssessmentData() {
    showNotification('Exporting assessment data...', 'info');
    // TODO: Implement export functionality
}

/**
 * Export transaction data
 */
function exportTransactionData() {
    showNotification('Exporting transaction data...', 'info');
    // TODO: Implement export functionality
}

/**
 * Export appointment data
 */
function exportAppointmentData() {
    showNotification('Exporting appointment data...', 'info');
    // TODO: Implement export functionality
}

/**
 * Export document data
 */
function exportDocumentData() {
    showNotification('Exporting document data...', 'info');
    // TODO: Implement export functionality
}

/**
 * Generate report
 */
function generateReport() {
    showNotification('Generating report...', 'info');
    // TODO: Implement report generation
}

/**
 * Generate assessment report
 */
function generateAssessmentReport() {
    showNotification('Generating assessment report...', 'info');
    // TODO: Implement report generation
}

/**
 * Generate document report
 */
function generateDocumentReport() {
    showNotification('Generating document report...', 'info');
    // TODO: Implement report generation
}

/**
 * Generate performance report
 */
function generatePerformanceReport() {
    showNotification('Generating performance report...', 'info');
    // TODO: Implement report generation
}

/**
 * Generate valuation report
 */
function generateValuationReport() {
    showNotification('Generating valuation report...', 'info');
    // TODO: Implement report generation
}

/**
 * Download report
 */
function downloadReport(type) {
    showNotification(`Downloading ${type} report...`, 'info');
    // TODO: Implement download functionality
}

// Utility functions
function getStatusColor(status) {
    const statusColors = {
        'pending': 'warning',
        'processing': 'info',
        'completed': 'success',
        'approved': 'success',
        'rejected': 'danger',
        'verified': 'success',
        'draft': 'secondary',
        'in_progress': 'primary'
    };
    return statusColors[status] || 'secondary';
}

function getActivityIcon(type) {
    const activityIcons = {
        'assessment': 'balance-scale',
        'transaction': 'exchange-alt',
        'document': 'file-alt',
        'appointment': 'calendar-check',
        'user': 'user'
    };
    return activityIcons[type] || 'info-circle';
}

function getDocumentTypeIcon(type) {
    const documentIcons = {
        'tax_declaration': 'file-invoice',
        'title': 'file-contract',
        'survey_plan': 'map',
        'id_document': 'id-card',
        'authorization_letter': 'envelope',
        'other': 'file'
    };
    return documentIcons[type] || 'file';
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        return date.toLocaleDateString();
    } catch (error) {
        return 'N/A';
    }
}

// View functions (to be implemented)
function viewAssessment(id) {
    showNotification(`Viewing assessment ${id}`, 'info');
    // TODO: Implement assessment view
}

function viewTransaction(id) {
    showNotification(`Viewing transaction ${id}`, 'info');
    // TODO: Implement transaction view
}

function viewAppointment(id) {
    showNotification(`Viewing appointment ${id}`, 'info');
    // TODO: Implement appointment view
}

function viewDocument(id) {
    showNotification(`Viewing document ${id}`, 'info');
    // TODO: Implement document view
}
