<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<section id="dashboard-section" class="content-section active">

    <!-- Navigation Tabs -->
    <div class="nav-tabs">
        <button class="nav-tab active" onclick="showDashboardTab('overview')">Overview</button>
        <button class="nav-tab" onclick="showDashboardTab('assessments')">Assessments</button>
        <button class="nav-tab" onclick="showDashboardTab('transactions')">Transactions</button>
        <button class="nav-tab" onclick="showDashboardTab('appointments')">Appointments</button>
        <button class="nav-tab" onclick="showDashboardTab('documents')">Documents</button>
        <button class="nav-tab" onclick="showDashboardTab('reports')">Reports</button>
    </div>

    <!-- Overview Tab Content -->
    <div id="overview-tab" class="dashboard-tab-content active">


        <!-- Dashboard Refresh Controls -->
        <div class="dashboard-controls mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Dashboard Overview</h4>
                <div class="dashboard-actions">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshDashboard()"
                        title="Refresh Dashboard">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="exportDashboardData('overview')"
                        title="Export Data">
                        <i class="fas fa-download"></i> Export
                    </button>
                </div>
            </div>
        </div>

        <!-- Key Performance Indicators (KPIs) -->
        <div class="kpi-section mb-4">

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-value" id="pendingAssessments">
                        <i class="fas fa-spinner fa-spin text-primary"></i>
                    </div>
                    <div class="kpi-label">Pending Assessments</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-value" id="activeTransactions">
                        <i class="fas fa-spinner fa-spin text-primary"></i>
                    </div>
                    <div class="kpi-label">Total Transactions</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-value" id="pendingAppointments">
                        <i class="fas fa-spinner fa-spin text-primary"></i>
                    </div>
                    <div class="kpi-label">Pending Appointments</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-value" id="totalUsers">
                        <i class="fas fa-spinner fa-spin text-primary"></i>
                    </div>
                    <div class="kpi-label">Total Users</div>
                </div>
            </div>
        </div>

        <!-- Main Chart and Data Table Row -->
        <div class="chart-data-row">
            <!-- Main Chart (Left Panel) -->
            <div class="chart-panel">
                <div class="chart-header">
                    <h3>Assessment Performance Overview</h3>
                    <p>Daily assessment processing and completion rates</p>
                </div>
                <div class="chart-container">
                    <canvas id="assessmentChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Data Table (Right Panel) -->
            <div class="data-panel">
                <div class="data-header">
                    <h3>Recent Activity</h3>
                    <p>Latest assessments and transactions</p>
                </div>
                <div class="data-table">
                    <table class="table table-hover" id="recentActivityTable">
                        <thead>
                            <tr>
                                <th>Activity</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="recentActivityTableBody">
                            <tr>
                                <td colspan="4" class="text-center">
                                    <i class="fas fa-spinner fa-spin text-primary"></i> Loading recent activity...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Charts and Analytics Row -->
        <div class="charts-row">
            <!-- Assessment Performance Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Assessment Performance</h3>
                    <p>Weekly Assessment Processing for City Assessor Team</p>
                </div>
                <div class="chart-container">
                    <canvas id="weeklyAssessmentChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Property Overview -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Property Overview</h3>
                    <p>Assessment Trends by Property Type</p>
                </div>
                <div class="market-value">
                    <span class="value" id="totalMarketValue">₱0.00</span>
                    <span class="change text-success" id="marketValueChange">--</span>
                </div>
                <div class="chart-container">
                    <canvas id="propertyChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Summary and Todo Row -->
        <div class="bottom-row">
            <!-- Assessment Summary -->
            <div class="status-card">
                <div class="status-header">
                    <h3>Total Assessments</h3>
                    <div class="status-actions">
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick="exportDashboardData('assessments')">Export</button>
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick="printDashboardData('assessments')">Print</button>
                    </div>
                </div>
                <div class="status-value" id="totalAssessments">
                    <i class="fas fa-spinner fa-spin text-primary"></i> Loading...
                </div>
                <div class="status-chart">
                    <canvas id="summaryChart" width="300" height="100"></canvas>
                </div>
            </div>

            <!-- Assessment Types -->
            <div class="visitor-charts">
                <div class="visitor-card">
                    <h4>Residential</h4>
                    <div class="donut-chart">
                        <canvas id="residentialChart" width="150" height="150"></canvas>
                        <div class="chart-center">
                            <span class="percentage" id="residentialPercentage">--</span>
                        </div>
                    </div>
                </div>
                <div class="visitor-card">
                    <h4>Commercial</h4>
                    <div class="donut-chart">
                        <canvas id="commercialChart" width="150" height="150"></canvas>
                        <div class="chart-center">
                            <span class="visits" id="commercialPercentage">--</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="todo-card">
                <div class="todo-header">
                    <h3>Recent Activity</h3>
                    <button class="btn btn-sm btn-primary" onclick="refreshRecentActivity()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <div class="todo-list" id="recentActivityList">
                    <div class="loading-item">
                        <i class="fas fa-spinner fa-spin text-primary"></i> Loading recent activity...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assessments Tab Content -->
    <div id="assessments-tab" class="dashboard-tab-content">
        <div class="tab-header">
            <h3>Assessment Overview</h3>
            <div class="tab-actions">
                <button class="btn btn-outline-primary btn-sm" onclick="loadAssessmentData()"
                    title="Refresh Assessments">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button class="btn btn-primary" onclick="exportAssessmentData()">
                    <i class="fas fa-download"></i> Export Data
                </button>
            </div>
        </div>

        <div class="assessment-stats-grid">
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Pending Approval</h3>
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="metric-value" id="pendingApprovalCount">--</div>
                <div class="metric-change text-warning">Awaiting approval</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Approved</h3>
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="metric-value" id="approvedCount">--</div>
                <div class="metric-change text-success">Successfully completed</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Rejected</h3>
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                </div>
                <div class="metric-value" id="rejectedCount">--</div>
                <div class="metric-change text-danger">Requires revision</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>This Month</h3>
                    <i class="fas fa-calendar-alt text-info"></i>
                </div>
                <div class="metric-value" id="monthlyCount">--</div>
                <div class="metric-change text-info">New assessments</div>
            </div>
        </div>

        <div class="assessment-details">
            <div class="detail-card">
                <h4>Recent Assessments</h4>
                <div class="table-responsive">
                    <table class="table table-hover" id="recentAssessmentsTable">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentAssessmentsBody">
                            <tr>
                                <td colspan="5" class="text-center">
                                    <i class="fas fa-spinner fa-spin text-primary"></i> Loading assessments...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Transactions Tab Content -->
    <div id="transactions-tab" class="dashboard-tab-content">
        <div class="tab-header">
            <h3>Transaction Overview</h3>
            <div class="tab-actions">
                <button class="btn btn-outline-primary btn-sm" onclick="loadTransactionData()"
                    title="Refresh Transactions">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button class="btn btn-primary" onclick="exportTransactionData()">
                    <i class="fas fa-download"></i> Export Data
                </button>
            </div>
        </div>

        <div class="transaction-stats-grid">
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Total Transactions</h3>
                    <i class="fas fa-exchange-alt text-primary"></i>
                </div>
                <div class="metric-value" id="activeTransactionsCount">--</div>
                <div class="metric-change text-primary">All transactions</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Pending</h3>
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="metric-value" id="pendingTransactionsCount">--</div>
                <div class="metric-change text-warning">Awaiting action</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Completed</h3>
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="metric-value" id="completedTransactionsCount">--</div>
                <div class="metric-change text-success">Successfully finished</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Total</h3>
                    <i class="fas fa-list-alt text-info"></i>
                </div>
                <div class="metric-value" id="totalTransactionsCount">--</div>
                <div class="metric-change text-info">All transactions</div>
            </div>
        </div>

        <div class="transaction-details">
            <div class="detail-card">
                <h4>Recent Transactions</h4>
                <div class="table-responsive">
                    <table class="table table-hover" id="recentTransactionsTable">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentTransactionsBody">
                            <tr>
                                <td colspan="6" class="text-center">
                                    <i class="fas fa-spinner fa-spin text-primary"></i> Loading transactions...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Tab Content -->
    <div id="appointments-tab" class="dashboard-tab-content">
        <div class="tab-header">
            <h3>Appointment Overview</h3>
            <div class="tab-actions">
                <button class="btn btn-outline-primary btn-sm" onclick="loadAppointmentData()"
                    title="Refresh Appointments">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button class="btn btn-primary" onclick="exportAppointmentData()">
                    <i class="fas fa-download"></i> Export Data
                </button>
            </div>
        </div>

        <div class="appointment-stats-grid">
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Pending</h3>
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="metric-value" id="pendingAppointmentsCount">--</div>
                <div class="metric-change text-warning">Awaiting confirmation</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Confirmed</h3>
                    <i class="fas fa-calendar-check text-success"></i>
                </div>
                <div class="metric-value" id="confirmedAppointmentsCount">--</div>
                <div class="metric-change text-success">Scheduled</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Completed</h3>
                    <i class="fas fa-check-circle text-primary"></i>
                </div>
                <div class="metric-value" id="completedAppointmentsCount">--</div>
                <div class="metric-change text-primary">Finished</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Total</h3>
                    <i class="fas fa-calendar-alt text-info"></i>
                </div>
                <div class="metric-value" id="totalAppointmentsCount">--</div>
                <div class="metric-change text-info">All appointments</div>
            </div>
        </div>

        <div class="appointment-details">
            <div class="detail-card">
                <h4>Recent Appointments</h4>
                <div class="table-responsive">
                    <table class="table table-hover" id="recentAppointmentsTable">
                        <thead>
                            <tr>
                                <th>Appointment ID</th>
                                <th>User</th>
                                <th>Purpose</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentAppointmentsBody">
                            <tr>
                                <td colspan="6" class="text-center">Loading appointments...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Tab Content -->
    <div id="documents-tab" class="dashboard-tab-content">
        <div class="tab-header">
            <h3>Document Management</h3>
            <div class="tab-actions">
                <button class="btn btn-outline-primary btn-sm" onclick="loadDocumentData()" title="Refresh Documents">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button class="btn btn-primary" onclick="exportDocumentData()">
                    <i class="fas fa-download"></i> Export Data
                </button>
            </div>
        </div>

        <div class="document-stats-grid">
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Pending Review</h3>
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="metric-value" id="pendingReviewCount">--</div>
                <div class="metric-change text-warning">Awaiting verification</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Verified</h3>
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="metric-value" id="verifiedCount">--</div>
                <div class="metric-change text-success">Successfully verified</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Rejected</h3>
                    <i class="fas fa-times-circle text-danger"></i>
                </div>
                <div class="metric-value" id="rejectedDocCount">--</div>
                <div class="metric-change text-danger">Requires resubmission</div>
            </div>
            <div class="metric-card">
                <div class="metric-header">
                    <h3>Total Documents</h3>
                    <i class="fas fa-file-alt text-info"></i>
                </div>
                <div class="metric-value" id="totalDocumentsCount">--</div>
                <div class="metric-change text-info">All document types</div>
            </div>
        </div>

        <div class="document-details">
            <div class="detail-card">
                <h4>Document Types Overview</h4>
                <div class="document-types-grid" id="documentTypesGrid">
                    <div class="loading-item">Loading document types...</div>
                </div>
            </div>

            <div class="detail-card">
                <h4>Recent Document Activity</h4>
                <div class="table-responsive">
                    <table class="table table-hover" id="recentDocumentsTable">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentDocumentsBody">
                            <tr>
                                <td colspan="5" class="text-center">Loading documents...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Tab Content -->
    <div id="reports-tab" class="dashboard-tab-content">
        <div class="tab-header">
            <h3>Reports & Analytics</h3>
            <div class="tab-actions">
                <button class="btn btn-outline-primary btn-sm" onclick="loadReportData()" title="Refresh Reports">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button class="btn btn-primary" onclick="generateReport()">
                    <i class="fas fa-chart-bar"></i> Generate Report
                </button>
            </div>
        </div>

        <div class="reports-grid">
            <div class="report-card">
                <div class="report-header">
                    <h4>Assessment Summary Report</h4>
                    <i class="fas fa-chart-pie text-primary"></i>
                </div>
                <div class="report-content">
                    <p>Comprehensive overview of all property assessments</p>
                    <div class="report-actions">
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="generateAssessmentReport()">Generate</button>
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick="downloadReport('assessment')">Download</button>
                    </div>
                </div>
            </div>

            <div class="report-card">
                <div class="report-header">
                    <h4>Document Verification Report</h4>
                    <i class="fas fa-file-check text-success"></i>
                </div>
                <div class="report-content">
                    <p>Status of all document verifications</p>
                    <div class="report-actions">
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="generateDocumentReport()">Generate</button>
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick="downloadReport('document')">Download</button>
                    </div>
                </div>
            </div>

            <div class="report-card">
                <div class="report-header">
                    <h4>Performance Analytics</h4>
                    <i class="fas fa-tachometer-alt text-info"></i>
                </div>
                <div class="report-content">
                    <p>Assessor performance metrics and trends</p>
                    <div class="report-actions">
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="generatePerformanceReport()">Generate</button>
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick="downloadReport('performance')">Download</button>
                    </div>
                </div>
            </div>

            <div class="report-card">
                <div class="report-header">
                    <h4>Property Valuation Report</h4>
                    <i class="fas fa-home text-warning"></i>
                </div>
                <div class="report-content">
                    <p>Property values and market analysis</p>
                    <div class="report-actions">
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="generateValuationReport()">Generate</button>
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick="downloadReport('valuation')">Download</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-charts">
            <div class="chart-container">
                <h4>Monthly Assessment Trends</h4>
                <canvas id="monthlyTrendsChart" width="400" height="200"></canvas>
            </div>
            <div class="chart-container">
                <h4>Document Processing Time</h4>
                <canvas id="processingTimeChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Dashboard Footer -->
    <div class="dashboard-footer mt-5 pt-4 border-top">
        <div class="text-center">
            <div class="mb-2">
                <span class="text-muted">Powered by iAssess</span>
            </div>
            <p class="text-muted small mb-0">City Assessor Office - Assessment Management System</p>
        </div>
    </div>
</section>


<script>
    // Dashboard Component JavaScript
    // This file handles all dashboard-specific functionality

    // Dashboard data loading functions
    // Generic API fetch with timeout and standard headers
    function apiFetch(url, options) {
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), (options && options.timeout) || 15000);
        const finalOptions = Object.assign({
            method: (options && options.method) || 'GET',
            headers: Object.assign({
                'X-Requested-With': 'XMLHttpRequest'
            }, (options && options.headers) || {}),
            signal: controller.signal
        }, options || {});
        return fetch(url, finalOptions)
            .then((res) => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .finally(() => clearTimeout(timeout));
    }

    // Dashboard loading state management
    let __dashboardLoading = false;

    // Load dashboard data when page loads (no auto-refresh)
    document.addEventListener('DOMContentLoaded', function() {
        loadDashboardData();
        initializeOverviewCharts();
    });

    // Auto-refresh is handled by the interval timer below

    /**
     * Load dashboard data using fetch API
     */
    function loadDashboardData() {
        if (__dashboardLoading) return; // prevent overlapping requests
        __dashboardLoading = true;

        // Show loading state

        // Show loading state
        showDashboardLoading(true);

        apiFetch(`<?= base_url('assessor/dashboard-data') ?>`)
            .then(data => {

                updateDashboardMetrics(data.stats);
                updatePropertyOwners(data.propertyOwners);
                updatePendingDocuments(data.documentsPendingReview);
                updateUpcomingDeadlines(data.upcomingDeadlines);
                updateRecentAssessments(data.recentAssessments);
                showDashboardLoading(false);
                __dashboardLoading = false;

                // Success toast removed per request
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
        if (show) {
            // Show consistent loading spinners for KPI cards
            const kpiCards = document.querySelectorAll('.kpi-value');
            kpiCards.forEach(card => {
                card.innerHTML = '<i class="fas fa-spinner fa-spin text-primary"></i>';
            });

            // Show loading spinners for metric cards
            const metricCards = document.querySelectorAll('.metric-card .metric-value');
            metricCards.forEach(card => {
                card.innerHTML = '<i class="fas fa-spinner fa-spin text-primary"></i>';
            });

            // Show loading state in dashboard header
            const dashboardHeader = document.querySelector('.dashboard-header h2');
            if (dashboardHeader) {
                dashboardHeader.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading iAssess Dashboard...';
            }
        } else {
            // Restore dashboard header
            const dashboardHeader = document.querySelector('.dashboard-header h2');
            if (dashboardHeader) {
                dashboardHeader.innerHTML = 'iAssess Dashboard';
            }
        }
    }

    /**
     * Load metrics data specifically
     */
    function loadMetrics() {
        apiFetch(`<?= base_url('assessor/metrics') ?>`)
            .then(data => {
                // Metrics endpoint returns a flat shape; update only the KPIs it provides
                updateKpiFromMetrics(data);
            })
            .catch(error => {
                console.error('Error loading metrics:', error);
            });
    }

    /**
     * Update dashboard metric cards
     */
    function updateDashboardMetrics(stats) {
        // Update KPI cards with real data using IDs
        const pendingElement = document.getElementById('pendingAssessments');
        const activeElement = document.getElementById('activeTransactions');
        const appointmentsElement = document.getElementById('pendingAppointments');
        const usersElement = document.getElementById('totalUsers');
        const documentsElement = document.getElementById('documentReviews');
        const propertiesElement = document.getElementById('totalProperties');
        const totalElement = document.getElementById('totalAssessments');

        // Update Pending Assessments - prefer properties needing assessment when available
        if (pendingElement) {
            const pending = (stats.properties_needing_assessment ?? stats.pending_assessments ?? stats.assessments?.pending ?? 0);
            pendingElement.innerHTML = `<span class="kpi-number">${pending}</span>`;
        }

        // Update Active Transactions - per request show total instead of active
        if (activeElement) {
            const totalTx = (stats.transactions?.total ?? 0);
            activeElement.innerHTML = `<span class="kpi-number">${totalTx}</span>`;
        }

        // Update Pending Appointments - from stats.appointments.pending
        if (appointmentsElement) {
            const pendingAppts = (stats.appointments?.pending ?? stats.pending_appointments ?? 0);
            appointmentsElement.innerHTML = `<span class="kpi-number">${pendingAppts}</span>`;
        }

        // Update Total Users - from stats.users.total
        if (usersElement) {
            const totalUsers = (stats.users?.total ?? stats.total_users ?? 0);
            usersElement.innerHTML = `<span class="kpi-number">${totalUsers}</span>`;
        }

        // Update Pending Document Reviews - from stats.documents.pending_review
        if (documentsElement) {
            const pendingDocs = (stats.documents?.pending_review ?? 0);
            documentsElement.innerHTML = `<span class="kpi-number">${pendingDocs}</span>`;
        }

        // Update Total Properties - from stats.properties.total
        if (propertiesElement) {
            const totalProps = (stats.properties?.total ?? 0);
            propertiesElement.innerHTML = `<span class="kpi-number">${totalProps}</span>`;
        }

        // Update Total Assessments - from stats.total_assessments
        if (totalElement) {
            const totalAssessments = (stats.total_assessments ?? stats.assessments?.total ?? 0);
            totalElement.innerHTML = `<span class="status-number">${totalAssessments}</span>`;
        }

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

    // Update only KPIs provided by /assessor/metrics to avoid overwriting others
    function updateKpiFromMetrics(metrics) {
        const pendingElement = document.getElementById('pendingAssessments');
        const totalElement = document.getElementById('totalAssessments');

        if (pendingElement) {
            const pending = (metrics.properties_needing_assessment ?? metrics.pending_assessments ?? 0);
            pendingElement.innerHTML = `<span class="kpi-number">${pending}</span>`;
        }

        if (totalElement) {
            const totalAssessments = (metrics.total_assessments ?? 0);
            totalElement.innerHTML = `<span class="status-number">${totalAssessments}</span>`;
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
    }

    /**
     * Update upcoming deadlines
     */
    function updateUpcomingDeadlines(deadlines) {
        // This can be used to populate upcoming deadlines
    }

    /**
     * Update recent assessments
     */
    function updateRecentAssessments(assessments) {
        // This can be used to populate recent assessments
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
        apiFetch(`<?= base_url('assessor/assessment-stats') ?>`)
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
        apiFetch(`<?= base_url('assessor/document-stats') ?>`)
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
        apiFetch(`<?= base_url('assessor/dashboard-data') ?>`)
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
        apiFetch(`<?= base_url('assessor/recent-appointments') ?>`)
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
        apiFetch(`<?= base_url('assessor/recent-activity') ?>`)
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

        const byStatus = stats.transactions?.by_status || {};
        const pendingVal = (typeof byStatus.pending === 'number') ? byStatus.pending : (byStatus.processing || 0);
        const completedVal = (typeof byStatus.completed === 'number') ? byStatus.completed : 0;
        // Show total in the Active Transactions slot per request
        const activeVal = (typeof stats.transactions?.total === 'number') ? stats.transactions.total : 0;

        if (active) active.textContent = activeVal;
        if (pending) pending.textContent = pendingVal;
        if (completed) completed.textContent = completedVal;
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
        // Initialize weekly assessment chart
        const weeklyAssessmentCtx = document.getElementById('weeklyAssessmentChart');
        if (weeklyAssessmentCtx) {
            new Chart(weeklyAssessmentCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Weekly Assessments',
                        data: [8, 12, 15, 10, 18, 5, 3],
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Weekly Assessment Processing'
                        }
                    }
                }
            });
        }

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
     * Initialize overview charts
     */
    function initializeOverviewCharts() {
        // Destroy existing charts first to prevent canvas reuse errors
        if (window.assessmentChart && typeof window.assessmentChart.destroy === 'function') {
            window.assessmentChart.destroy();
        }
        if (window.propertyChart && typeof window.propertyChart.destroy === 'function') {
            window.propertyChart.destroy();
        }
        if (window.summaryChart && typeof window.summaryChart.destroy === 'function') {
            window.summaryChart.destroy();
        }
        if (window.residentialChart && typeof window.residentialChart.destroy === 'function') {
            window.residentialChart.destroy();
        }
        if (window.commercialChart && typeof window.commercialChart.destroy === 'function') {
            window.commercialChart.destroy();
        }

        // Initialize main assessment chart
        const assessmentCtx = document.getElementById('assessmentChart');
        if (assessmentCtx) {
            window.assessmentChart = new Chart(assessmentCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Daily Assessments',
                        data: [8, 12, 15, 10, 18, 5, 3],
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Daily Assessment Processing'
                        }
                    }
                }
            });
        }

        // Initialize property chart
        const propertyCtx = document.getElementById('propertyChart');
        if (propertyCtx) {
            window.propertyChart = new Chart(propertyCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Residential', 'Commercial', 'Industrial', 'Agricultural'],
                    datasets: [{
                        data: [65, 20, 10, 5],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 205, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 205, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Property Distribution'
                        }
                    }
                }
            });
        }

        // Initialize summary chart
        const summaryCtx = document.getElementById('summaryChart');
        if (summaryCtx) {
            window.summaryChart = new Chart(summaryCtx, {
                type: 'bar',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed', 'Approved'],
                    datasets: [{
                        label: 'Assessment Status',
                        data: [25, 15, 45, 35],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 205, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 205, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Assessment Status Overview'
                        }
                    }
                }
            });
        }

        // Initialize residential chart
        const residentialCtx = document.getElementById('residentialChart');
        if (residentialCtx) {
            window.residentialChart = new Chart(residentialCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Single Family', 'Multi Family', 'Condo', 'Townhouse'],
                    datasets: [{
                        data: [45, 25, 20, 10],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 205, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 205, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Residential Property Types'
                        }
                    }
                }
            });
        }

        // Initialize commercial chart
        const commercialCtx = document.getElementById('commercialChart');
        if (commercialCtx) {
            window.commercialChart = new Chart(commercialCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Office', 'Retail', 'Warehouse', 'Restaurant'],
                    datasets: [{
                        data: [40, 30, 20, 10],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 205, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 205, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Commercial Property Types'
                        }
                    }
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
    // ================= Dashboard Data Management =================
    // Dashboard uses fetch API for data loading - no auto-refresh

    // Load dashboard data when page loads (normal method)
    document.addEventListener('DOMContentLoaded', function() {
        loadDashboardData();
        initializeOverviewCharts();
        updateDashboardTime();
        updateWelcomeMessage();

        // Update time every second
        setInterval(updateDashboardTime, 1000);
    });

    /**
     * Update dashboard time display
     */
    function updateDashboardTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour12: true,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Update dashboard header with current time
        const dashboardHeader = document.querySelector('.dashboard-header p');
        if (dashboardHeader) {
            dashboardHeader.innerHTML = `City Assessor Office - Assessment Management System • ${dateString} • ${timeString}`;
        }
    }

    /**
     * Update welcome message with user info
     */
    function updateWelcomeMessage() {
        // Try to get user info from the page or session
        const userElement = document.querySelector('[data-user-name]');
        if (userElement) {
            const userName = userElement.getAttribute('data-user-name');
            const welcomeText = document.querySelector('.welcome-text');
            if (welcomeText) {
                welcomeText.textContent = `Welcome back, ${userName}!`;
            }
        }
    }
</script>