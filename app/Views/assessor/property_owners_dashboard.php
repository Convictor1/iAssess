<!-- Property Owners Dashboard -->
<div class="container-fluid">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">
                <i class="fas fa-users text-primary me-2"></i>
                Property Owners Dashboard
            </h2>
            <p class="text-muted mb-0">Overview of property owners, transactions, and appointments</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <button class="btn btn-primary" onclick="exportDashboardData()">
                <i class="fas fa-download me-1"></i>Export Report
            </button>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="dashboardLoading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 text-muted">Loading dashboard data...</p>
    </div>

    <!-- Dashboard Content -->
    <div id="dashboardContent" style="display: none;">
        <!-- Summary Cards Row -->
        <div class="row g-3 mb-4">
            <!-- Total Property Owners -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-medium">Total Property Owners</div>
                                <div id="totalOwners" class="h3 mb-0 text-primary fw-bold">0</div>
                                <div id="ownersChange" class="small text-success mt-1">
                                    <i class="fas fa-arrow-up me-1"></i>
                                    <span id="newOwners30Days">0</span> new this month
                                </div>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-users fa-lg text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Properties -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-medium">Total Properties</div>
                                <div id="totalProperties" class="h3 mb-0 text-success fw-bold">0</div>
                                <div id="propertiesChange" class="small text-success mt-1">
                                    <i class="fas fa-arrow-up me-1"></i>
                                    <span id="recentProperties30Days">0</span> added this month
                                </div>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-home fa-lg text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Transactions -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-medium">Total Transactions</div>
                                <div id="totalTransactions" class="h3 mb-0 text-info fw-bold">0</div>
                                <div class="small mt-1">
                                    <span id="pendingTransactions" class="text-warning fw-medium">0</span>
                                    <span class="text-muted">pending</span>
                                </div>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-file-alt fa-lg text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Appointments -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-medium">Total Appointments</div>
                                <div id="totalAppointments" class="h3 mb-0 text-warning fw-bold">0</div>
                                <div class="small mt-1">
                                    <span id="pendingAppointments" class="text-danger fw-medium">0</span>
                                    <span class="text-muted">pending</span>
                                </div>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-calendar-alt fa-lg text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Breakdowns Row -->
        <div class="row g-4 mb-4">
            <!-- Transaction Status Breakdown -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-chart-pie text-info me-2"></i>
                            Transaction Status
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="transactionStatusChart" class="mb-3">
                            <canvas id="transactionChart" width="300" height="200"></canvas>
                        </div>
                        <div id="transactionStatusList" class="small">
                            <!-- Transaction status items will be populated here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointment Status Breakdown -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-chart-donut text-warning me-2"></i>
                            Appointment Status
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="appointmentStatusChart" class="mb-3">
                            <canvas id="appointmentChart" width="300" height="200"></canvas>
                        </div>
                        <div id="appointmentStatusList" class="small">
                            <!-- Appointment status items will be populated here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Barangays -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-map-marker-alt text-success me-2"></i>
                            Top Barangays by Properties
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="topBarangaysList" class="list-group list-group-flush">
                            <!-- Top barangays will be populated here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Row -->
        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-clock text-primary me-2"></i>
                            Recent Activity (Last 30 Days)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-lg-3 col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                        <i class="fas fa-user-plus text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" id="newOwners30DaysDetail">0</div>
                                        <div class="text-muted small">New Owners</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="bg-info bg-opacity-10 p-2 rounded me-3">
                                        <i class="fas fa-file-plus text-info"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" id="recentTransactions30Days">0</div>
                                        <div class="text-muted small">New Transactions</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                        <i class="fas fa-calendar-plus text-warning"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" id="recentAppointments30Days">0</div>
                                        <div class="text-muted small">New Appointments</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                        <i class="fas fa-home-plus text-success"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" id="recentProperties30DaysDetail">0</div>
                                        <div class="text-muted small">New Properties</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Error State -->
    <div id="dashboardError" class="text-center py-5" style="display: none;">
        <div class="text-danger">
            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
            <h5>Failed to Load Dashboard</h5>
            <p class="text-muted">There was an error loading the dashboard data. Please try again.</p>
            <button class="btn btn-primary" onclick="loadDashboard()">
                <i class="fas fa-retry me-1"></i>Retry
            </button>
        </div>
    </div>
</div>

<script>
// Dashboard functionality
let dashboardData = null;

// Load dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    loadDashboard();
});

// Load dashboard data
async function loadDashboard() {
    try {
        showLoading();
        
        const response = await fetch('<?= base_url('assessor/property-owners/dashboard') ?>', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        
        if (data.success) {
            dashboardData = data.dashboard;
            populateDashboard(data.dashboard);
            showContent();
        } else {
            throw new Error(data.message || 'Failed to load dashboard');
        }
    } catch (error) {
        console.error('Dashboard loading error:', error);
        showError();
    }
}

// Populate dashboard with data
function populateDashboard(dashboard) {
    // Summary cards
    document.getElementById('totalOwners').textContent = dashboard.summary.total_owners.toLocaleString();
    document.getElementById('totalProperties').textContent = dashboard.summary.total_properties.toLocaleString();
    document.getElementById('totalTransactions').textContent = dashboard.summary.total_transactions.toLocaleString();
    document.getElementById('pendingTransactions').textContent = dashboard.summary.pending_transactions.toLocaleString();
    document.getElementById('totalAppointments').textContent = dashboard.summary.total_appointments.toLocaleString();
    document.getElementById('pendingAppointments').textContent = dashboard.summary.pending_appointments.toLocaleString();

    // Recent activity
    document.getElementById('newOwners30Days').textContent = dashboard.recent_activity.new_owners_30_days.toLocaleString();
    document.getElementById('recentProperties30Days').textContent = dashboard.recent_activity.recent_properties_30_days.toLocaleString();
    document.getElementById('newOwners30DaysDetail').textContent = dashboard.recent_activity.new_owners_30_days.toLocaleString();
    document.getElementById('recentTransactions30Days').textContent = dashboard.recent_activity.recent_transactions_30_days.toLocaleString();
    document.getElementById('recentAppointments30Days').textContent = dashboard.recent_activity.recent_appointments_30_days.toLocaleString();
    document.getElementById('recentProperties30DaysDetail').textContent = dashboard.recent_activity.recent_properties_30_days.toLocaleString();

    // Transaction status breakdown
    populateTransactionStatusBreakdown(dashboard.breakdowns.transaction_status);
    
    // Appointment status breakdown
    populateAppointmentStatusBreakdown(dashboard.breakdowns.appointment_status);
    
    // Top barangays
    populateTopBarangays(dashboard.breakdowns.top_barangays);
}

// Populate transaction status breakdown
function populateTransactionStatusBreakdown(transactionStatus) {
    const container = document.getElementById('transactionStatusList');
    container.innerHTML = '';

    if (transactionStatus.length === 0) {
        container.innerHTML = '<div class="text-muted text-center py-3">No transaction data available</div>';
        return;
    }

    transactionStatus.forEach(status => {
        const statusColor = getStatusColor(status.status);
        const item = document.createElement('div');
        item.className = 'd-flex justify-content-between align-items-center py-2 border-bottom';
        item.innerHTML = `
            <div>
                <span class="badge bg-${statusColor} me-2">${status.status}</span>
            </div>
            <span class="fw-bold">${status.count}</span>
        `;
        container.appendChild(item);
    });
}

// Populate appointment status breakdown
function populateAppointmentStatusBreakdown(appointmentStatus) {
    const container = document.getElementById('appointmentStatusList');
    container.innerHTML = '';

    if (appointmentStatus.length === 0) {
        container.innerHTML = '<div class="text-muted text-center py-3">No appointment data available</div>';
        return;
    }

    appointmentStatus.forEach(status => {
        const statusColor = getStatusColor(status.status);
        const item = document.createElement('div');
        item.className = 'd-flex justify-content-between align-items-center py-2 border-bottom';
        item.innerHTML = `
            <div>
                <span class="badge bg-${statusColor} me-2">${status.status}</span>
            </div>
            <span class="fw-bold">${status.count}</span>
        `;
        container.appendChild(item);
    });
}

// Populate top barangays
function populateTopBarangays(topBarangays) {
    const container = document.getElementById('topBarangaysList');
    container.innerHTML = '';

    if (topBarangays.length === 0) {
        container.innerHTML = '<div class="text-muted text-center py-3">No barangay data available</div>';
        return;
    }

    topBarangays.forEach((barangay, index) => {
        const item = document.createElement('div');
        item.className = 'list-group-item border-0 d-flex justify-content-between align-items-center py-2';
        item.innerHTML = `
            <div>
                <span class="badge bg-primary rounded-pill me-2">${index + 1}</span>
                ${barangay.barangay}
            </div>
            <span class="fw-bold text-success">${barangay.property_count}</span>
        `;
        container.appendChild(item);
    });
}

// Utility functions
function getStatusColor(status) {
    const colors = {
        'pending': 'warning',
        'processing': 'info',
        'in_progress': 'info',
        'completed': 'success',
        'approved': 'success',
        'rejected': 'danger',
        'cancelled': 'secondary',
        'on_hold': 'secondary'
    };
    return colors[status] || 'secondary';
}

function showLoading() {
    document.getElementById('dashboardLoading').style.display = 'block';
    document.getElementById('dashboardContent').style.display = 'none';
    document.getElementById('dashboardError').style.display = 'none';
}

function showContent() {
    document.getElementById('dashboardLoading').style.display = 'none';
    document.getElementById('dashboardContent').style.display = 'block';
    document.getElementById('dashboardError').style.display = 'none';
}

function showError() {
    document.getElementById('dashboardLoading').style.display = 'none';
    document.getElementById('dashboardContent').style.display = 'none';
    document.getElementById('dashboardError').style.display = 'block';
}

function refreshDashboard() {
    loadDashboard();
}

function exportDashboardData() {
    if (!dashboardData) {
        alert('No data available to export');
        return;
    }
    
    // Create CSV content
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Property Owners Dashboard Report\n";
    csvContent += "Generated: " + new Date().toLocaleString() + "\n\n";
    
    // Summary section
    csvContent += "SUMMARY\n";
    csvContent += "Total Property Owners," + dashboardData.summary.total_owners + "\n";
    csvContent += "Total Properties," + dashboardData.summary.total_properties + "\n";
    csvContent += "Total Transactions," + dashboardData.summary.total_transactions + "\n";
    csvContent += "Pending Transactions," + dashboardData.summary.pending_transactions + "\n";
    csvContent += "Total Appointments," + dashboardData.summary.total_appointments + "\n";
    csvContent += "Pending Appointments," + dashboardData.summary.pending_appointments + "\n\n";
    
    // Recent activity section
    csvContent += "RECENT ACTIVITY (30 DAYS)\n";
    csvContent += "New Owners," + dashboardData.recent_activity.new_owners_30_days + "\n";
    csvContent += "New Transactions," + dashboardData.recent_activity.recent_transactions_30_days + "\n";
    csvContent += "New Appointments," + dashboardData.recent_activity.recent_appointments_30_days + "\n";
    csvContent += "New Properties," + dashboardData.recent_activity.recent_properties_30_days + "\n\n";
    
    // Transaction status breakdown
    if (dashboardData.breakdowns.transaction_status.length > 0) {
        csvContent += "TRANSACTION STATUS BREAKDOWN\n";
        csvContent += "Status,Count\n";
        dashboardData.breakdowns.transaction_status.forEach(status => {
            csvContent += status.status + "," + status.count + "\n";
        });
        csvContent += "\n";
    }
    
    // Top barangays
    if (dashboardData.breakdowns.top_barangays.length > 0) {
        csvContent += "TOP BARANGAYS BY PROPERTY COUNT\n";
        csvContent += "Barangay,Property Count\n";
        dashboardData.breakdowns.top_barangays.forEach(barangay => {
            csvContent += barangay.barangay + "," + barangay.property_count + "\n";
        });
    }
    
    // Download file
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "property_owners_dashboard_" + new Date().toISOString().split('T')[0] + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<style>
.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.bg-opacity-10 {
    opacity: 0.1 !important;
}

.list-group-item {
    background-color: transparent !important;
}

.badge {
    font-size: 0.75em;
}

canvas {
    max-height: 200px;
}
</style>
