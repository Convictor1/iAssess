<?php
// Reports & Analytics Section
// Consistent with existing iAssess theme and styling patterns
?>

<link rel="stylesheet" href="<?= base_url('public/asset/css/reports.css') ?>">

<section id="reports-section" class="content-section">
    <div class="reports-container">
        <!-- Reports Header - Matching Dashboard Header -->
        <div class="reports-header">
            <div>
                <h1><i class="fas fa-chart-line me-3"></i>Reports & Analytics</h1>
                <p>Comprehensive insights into property assessments, transactions, and system performance</p>
            </div>
        </div>

        <!-- Dashboard Controls - Matching Dashboard -->
        <div class="dashboard-controls mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Reports Overview</h4>
                <div class="dashboard-actions">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshReports()" title="Refresh Reports">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="exportAllReports()"
                        title="Export All Reports">
                        <i class="fas fa-download"></i> Export
                    </button>
                </div>
            </div>
        </div>

        <!-- Report Navigation -->
        <div class="reports-nav">
            <button class="report-nav-tab active" data-tab="overview" onclick="switchTab('overview')">
                <i class="fas fa-tachometer-alt me-2"></i>Overview
            </button>
            <button class="report-nav-tab" data-tab="properties" onclick="switchTab('properties')">
                <i class="fas fa-home me-2"></i>Properties
            </button>
            <button class="report-nav-tab" data-tab="assessments" onclick="switchTab('assessments')">
                <i class="fas fa-calculator me-2"></i>Assessments
            </button>
            <button class="report-nav-tab" data-tab="transactions" onclick="switchTab('transactions')">
                <i class="fas fa-file-alt me-2"></i>Transactions
            </button>
            <button class="report-nav-tab" data-tab="appointments" onclick="switchTab('appointments')">
                <i class="fas fa-calendar-alt me-2"></i>Appointments
            </button>
            <button class="report-nav-tab" data-tab="users" onclick="switchTab('users')">
                <i class="fas fa-users me-2"></i>Users
            </button>
            <button class="report-nav-tab" data-tab="financial" onclick="switchTab('financial')">
                <i class="fas fa-dollar-sign me-2"></i>Financial
            </button>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Date Range</label>
                    <select class="filter-control" id="dateRange" onchange="applyFilters()">
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month" selected>This Month</option>
                        <option value="quarter">This Quarter</option>
                        <option value="year">This Year</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                <div class="filter-group" id="customDateRange" style="display: none;">
                    <label class="filter-label">From Date</label>
                    <input type="date" class="filter-control" id="fromDate" onchange="applyFilters()">
                </div>
                <div class="filter-group" id="customDateRangeTo" style="display: none;">
                    <label class="filter-label">To Date</label>
                    <input type="date" class="filter-control" id="toDate" onchange="applyFilters()">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Assessor</label>
                    <select class="filter-control" id="assessorFilter" onchange="applyFilters()">
                        <option value="">All Assessors</option>
                        <!-- Populated dynamically -->
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Property Type</label>
                    <select class="filter-control" id="propertyTypeFilter" onchange="applyFilters()">
                        <option value="">All Types</option>
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="industrial">Industrial</option>
                        <option value="agricultural">Agricultural</option>
                        <option value="institutional">Institutional</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn-report btn-report-primary" onclick="applyFilters()">
                        <i class="fas fa-filter me-1"></i>Apply Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Loading Spinner -->
        <div id="reportsLoading" class="loading-spinner" style="display: none;">
            <i class="fas fa-spinner fa-spin"></i>
            <span>Loading reports data...</span>
        </div>

        <!-- Overview Tab -->
        <div id="overviewTab" class="report-content active">
            <!-- Key Performance Indicators (KPIs) - Matching Dashboard -->
            <div class="kpi-section mb-4">
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-value" id="totalProperties">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                        </div>
                        <div class="kpi-label">Total Properties</div>
                        <div class="summary-card-change" id="propertiesChange"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value" id="totalTransactions">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                        </div>
                        <div class="kpi-label">Total Transactions</div>
                        <div class="summary-card-change" id="transactionsChange"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value" id="totalDocuments">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                        </div>
                        <div class="kpi-label">Total Documents</div>
                        <div class="summary-card-change" id="documentsChange"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value" id="totalValue">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                        </div>
                        <div class="kpi-label">Total Assessed Value</div>
                        <div class="summary-card-change" id="valueChange"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value" id="activeUsers">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                        </div>
                        <div class="kpi-label">Active Users</div>
                        <div class="summary-card-change" id="usersChange"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value" id="totalApplications">
                            <i class="fas fa-spinner fa-spin text-primary"></i>
                        </div>
                        <div class="kpi-label">Total Applications</div>
                        <div class="summary-card-change" id="applicationsChange"></div>
                    </div>
                </div>
            </div>

            <!-- Main Chart and Data Table Row - Matching Dashboard -->
            <div class="chart-data-row">
                <!-- Main Chart (Left Panel) -->
                <div class="chart-panel">
                    <div class="chart-header">
                        <h3>Assessment Performance Overview</h3>
                        <p>Daily assessment processing and completion rates</p>
                        <div class="assessment-stats">
                            <div class="stat-item">
                                <span class="stat-label">Total Assessments:</span>
                                <span class="stat-value" id="chartTotalAssessments">0</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label">Total Value:</span>
                                <span class="stat-value" id="chartTotalValue">₱0</span>
                            </div>
                        </div>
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

            <!-- Financial Summary Row -->
            <div class="financial-summary-row mb-4">
                <div class="summary-cards-grid">
                    <div class="summary-card">
                        <div class="summary-card-header">
                            <div>
                                <div class="summary-card-value" id="totalAssessedValueOverview">₱0</div>
                                <div class="summary-card-label">Total Assessed Value</div>
                            </div>
                            <div class="summary-card-icon primary">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-card-header">
                            <div>
                                <div class="summary-card-value" id="totalMarketValueOverview">₱0</div>
                                <div class="summary-card-label">Total Market Value</div>
                            </div>
                            <div class="summary-card-icon success">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-card-header">
                            <div>
                                <div class="summary-card-value" id="totalLandValueOverview">₱0</div>
                                <div class="summary-card-label">Total Land Value</div>
                            </div>
                            <div class="summary-card-icon warning">
                                <i class="fas fa-map"></i>
                            </div>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-card-header">
                            <div>
                                <div class="summary-card-value" id="totalImprovementValueOverview">₱0</div>
                                <div class="summary-card-label">Total Improvement Value</div>
                            </div>
                            <div class="summary-card-icon info">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row - Matching Dashboard -->
            <div class="charts-row">
                <!-- Property Types Chart -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div>
                            <h3 class="chart-card-title">Property Types Distribution</h3>
                            <p class="chart-card-subtitle">Breakdown by property classification</p>
                        </div>
                        <div class="chart-actions">
                            <button class="export-btn" onclick="exportChart('propertyTypes')">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="propertyTypesChart"></canvas>
                    </div>
                </div>

                <!-- Assessment Trends Chart -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div>
                            <h3 class="chart-card-title">Assessment Trends</h3>
                            <p class="chart-card-subtitle">Monthly assessment completion</p>
                        </div>
                        <div class="chart-actions">
                            <button class="export-btn" onclick="exportChart('assessmentTrends')">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="assessmentTrendsChart"></canvas>
                    </div>
                </div>

                <!-- Transaction Status Chart -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div>
                            <h3 class="chart-card-title">Transaction Status</h3>
                            <p class="chart-card-subtitle">Current transaction distribution</p>
                        </div>
                        <div class="chart-actions">
                            <button class="export-btn" onclick="exportChart('transactionStatus')">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="transactionStatusChart"></canvas>
                    </div>
                </div>

                <!-- Geographic Distribution Chart -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div>
                            <h3 class="chart-card-title">Geographic Distribution</h3>
                            <p class="chart-card-subtitle">Properties by barangay</p>
                        </div>
                        <div class="chart-actions">
                            <button class="export-btn" onclick="exportChart('geographicDistribution')">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="geographicDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Table -->
        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('recentActivity')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                        <button class="export-btn" onclick="exportTable('recentActivity', 'pdf')">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>User</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="recentActivityBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Properties Tab -->
    <div id="propertiesTab" class="report-content">
        <div class="summary-cards-grid">
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalPropertiesByType">0</div>
                        <div class="summary-card-label">Properties by Type</div>
                    </div>
                    <div class="summary-card-icon primary">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalPropertiesByStatus">0</div>
                        <div class="summary-card-label">Properties by Status</div>
                    </div>
                    <div class="summary-card-icon success">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-home me-2"></i>Property Details
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('properties')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>Property ID</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Owner</th>
                                <th>Assessed Value</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody id="propertiesTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Assessments Tab -->
    <div id="assessmentsTab" class="report-content">
        <div class="summary-cards-grid">
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalAssessmentsByStatus">0</div>
                        <div class="summary-card-label">Assessments by Status</div>
                    </div>
                    <div class="summary-card-icon primary">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="averageAssessmentTime">0</div>
                        <div class="summary-card-label">Avg. Assessment Time (days)</div>
                    </div>
                    <div class="summary-card-icon success">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-calculator me-2"></i>Assessment Details
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('assessments')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>Assessment ID</th>
                                <th>Property</th>
                                <th>Assessor</th>
                                <th>Market Value</th>
                                <th>Assessed Value</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="assessmentsTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Tab -->
    <div id="transactionsTab" class="report-content">
        <div class="summary-cards-grid">
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalTransactionsByStatus">0</div>
                        <div class="summary-card-label">Transactions by Status</div>
                    </div>
                    <div class="summary-card-icon primary">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="averageProcessingTime">0</div>
                        <div class="summary-card-label">Avg. Processing Time (days)</div>
                    </div>
                    <div class="summary-card-icon success">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-file-alt me-2"></i>Transaction Details
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('transactions')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Type</th>
                                <th>Owner</th>
                                <th>Assessor</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody id="transactionsTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Tab -->
    <div id="appointmentsTab" class="report-content">
        <div class="summary-cards-grid">
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalAppointmentsByStatus">0</div>
                        <div class="summary-card-label">Appointments by Status</div>
                    </div>
                    <div class="summary-card-icon primary">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="noShowRate">0%</div>
                        <div class="summary-card-label">No-Show Rate</div>
                    </div>
                    <div class="summary-card-icon danger">
                        <i class="fas fa-user-times"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-calendar-alt me-2"></i>Appointment Details
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('appointments')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>Appointment ID</th>
                                <th>Date & Time</th>
                                <th>Client</th>
                                <th>Assessor</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Tab -->
    <div id="usersTab" class="report-content">
        <div class="summary-cards-grid">
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalUsersByRole">0</div>
                        <div class="summary-card-label">Users by Role</div>
                    </div>
                    <div class="summary-card-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="activeUsersCount">0</div>
                        <div class="summary-card-label">Active Users (30 days)</div>
                    </div>
                    <div class="summary-card-icon success">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-users me-2"></i>User Activity
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('users')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Department</th>
                                <th>Last Login</th>
                                <th>Status</th>
                                <th>Activity</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Tab -->
    <div id="financialTab" class="report-content">
        <div class="summary-cards-grid">
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalAssessedValue">₱0</div>
                        <div class="summary-card-label">Total Assessed Value</div>
                    </div>
                    <div class="summary-card-icon primary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalMarketValue">₱0</div>
                        <div class="summary-card-label">Total Market Value</div>
                    </div>
                    <div class="summary-card-icon success">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalLandValue">₱0</div>
                        <div class="summary-card-label">Total Land Value</div>
                    </div>
                    <div class="summary-card-icon warning">
                        <i class="fas fa-map"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="totalImprovementValue">₱0</div>
                        <div class="summary-card-label">Total Improvement Value</div>
                    </div>
                    <div class="summary-card-icon info">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-card-header">
                    <div>
                        <div class="summary-card-value" id="averageAssessmentLevel">0%</div>
                        <div class="summary-card-label">Average Assessment Level</div>
                    </div>
                    <div class="summary-card-icon info">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="charts-section">
            <div class="charts-grid">
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div>
                            <h3 class="chart-card-title">Value Distribution by Property Type</h3>
                            <p class="chart-card-subtitle">Market value breakdown</p>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="valueByTypeChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="chart-card-header">
                        <div>
                            <h3 class="chart-card-title">Assessment Level Trends</h3>
                            <p class="chart-card-subtitle">Monthly assessment level changes</p>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="assessmentLevelChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-section">
            <div class="data-table-card">
                <div class="data-table-header">
                    <h3 class="data-table-title">
                        <i class="fas fa-dollar-sign me-2"></i>Financial Summary
                    </h3>
                    <div class="export-options">
                        <button class="export-btn" onclick="exportTable('financial')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th>Property Type</th>
                                <th>Count</th>
                                <th>Total Market Value</th>
                                <th>Total Assessed Value</th>
                                <th>Avg. Assessment Level</th>
                                <th>Avg. Market Value</th>
                            </tr>
                        </thead>
                        <tbody id="financialTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Reports and Analytics JavaScript - Wrapped in IIFE to avoid global conflicts
        (function () {
            'use strict';

            // Reports and Analytics JavaScript
            let reportsData = {};
            let currentTab = 'overview';
            let currentFilters = {};

            // Initialize reports on page load
            document.addEventListener('DOMContentLoaded', function () {
                initializeReports();
            });

            // Initialize reports functionality
            function initializeReports() {
                // Set up custom date range visibility
                document.getElementById('dateRange').addEventListener('change', function () {
                    const customRange = document.getElementById('customDateRange');
                    const customRangeTo = document.getElementById('customDateRangeTo');

                    if (this.value === 'custom') {
                        customRange.style.display = 'block';
                        customRangeTo.style.display = 'block';
                    } else {
                        customRange.style.display = 'none';
                        customRangeTo.style.display = 'none';
                    }
                });

                // Load initial data
                loadReportsData();

                // Set up auto-refresh every 5 minutes
                setInterval(loadReportsData, 300000);
            }

            // Switch between report tabs
            function switchTab(tabName) {
                // Update tab buttons
                document.querySelectorAll('.report-nav-tab').forEach(tab => {
                    tab.classList.remove('active');
                });
                document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');

                // Update content
                document.querySelectorAll('.report-content').forEach(content => {
                    content.classList.remove('active');
                });
                document.getElementById(`${tabName}Tab`).classList.add('active');

                currentTab = tabName;

                // Load tab-specific data
                loadTabData(tabName);
            }

            // Load all reports data
            async function loadReportsData() {
                try {
                    showLoading(true);

                    const filters = getCurrentFilters();
                    const apiUrl = '<?= base_url('assessor/reports/overview') ?>';

                    const response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(filters)
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.success && data.data) {
                        reportsData = data.data;
                        // Populate immediately; no artificial delay
                        populateOverviewData(data.data);
                        populateCharts(data.data.charts);
                    } else {
                        throw new Error(data.message || 'Failed to load reports data');
                    }
                } catch (error) {
                    console.error('❌ Reports loading error:', error);
                    showError('Failed to load reports data. Please try again.');
                } finally {
                    showLoading(false);
                }
            }

            // Load tab-specific data
            async function loadTabData(tabName) {
                try {
                    showLoading(true);

                    const filters = getCurrentFilters();
                    const response = await fetch(`<?= base_url('assessor/reports/') ?>${tabName}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(filters)
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.success) {
                        populateTabData(tabName, data.data);
                    } else {
                        throw new Error(data.message || 'Failed to load tab data');
                    }
                } catch (error) {
                    console.error('Tab data loading error:', error);
                    showError('Failed to load tab data. Please try again.');
                } finally {
                    showLoading(false);
                }
            }

            // Populate overview data
            function populateOverviewData(data) {
                // Summary cards - clear any existing content first
                const totalPropertiesEl = document.getElementById('totalProperties');
                const totalTransactionsEl = document.getElementById('totalTransactions');
                const totalDocumentsEl = document.getElementById('totalDocuments');
                const totalValueEl = document.getElementById('totalValue');
                const activeUsersEl = document.getElementById('activeUsers');
                const totalApplicationsEl = document.getElementById('totalApplications');

                if (totalPropertiesEl) {
                    totalPropertiesEl.innerHTML = `${data.summary.total_properties?.toLocaleString() || '0'}`;
                }
                if (totalTransactionsEl) {
                    totalTransactionsEl.innerHTML = `${data.summary.total_transactions?.toLocaleString() || '0'}`;
                }
                if (totalDocumentsEl) {
                    totalDocumentsEl.innerHTML = `${data.summary.total_documents?.toLocaleString() || '0'}`;
                }
                if (totalValueEl) {
                    totalValueEl.innerHTML = `${formatCurrency(data.summary.total_assessed_value || 0)}`;
                }
                if (activeUsersEl) {
                    activeUsersEl.innerHTML = `${data.summary.active_users?.toLocaleString() || '0'}`;
                }
                if (totalApplicationsEl) {
                    totalApplicationsEl.innerHTML = `${data.summary.total_applications?.toLocaleString() || '0'}`;
                }

                // Changes
                updateChangeIndicator('propertiesChange', data.changes.total_properties_change);
                updateChangeIndicator('transactionsChange', data.changes.total_transactions_change);
                updateChangeIndicator('valueChange', data.changes.total_assessed_value_change);
                updateChangeIndicator('usersChange', data.changes.active_users_change);
                updateChangeIndicator('applicationsChange', data.changes.total_applications_change);
                updateChangeIndicator('documentsChange', data.changes.total_documents_change);

                // Recent activity
                populateRecentActivityTable(data.recent_activity || []);

                // Also populate financial data in overview for quick reference
                if (data.summary) {
                    // Overview financial cards
                    const totalAssessedValueOverviewEl = document.getElementById('totalAssessedValueOverview');
                    const totalMarketValueOverviewEl = document.getElementById('totalMarketValueOverview');
                    const totalLandValueOverviewEl = document.getElementById('totalLandValueOverview');
                    const totalImprovementValueOverviewEl = document.getElementById('totalImprovementValueOverview');

                    if (totalAssessedValueOverviewEl) {
                        totalAssessedValueOverviewEl.textContent = formatCurrency(data.summary.total_assessed_value || 0);
                    }
                    if (totalMarketValueOverviewEl) {
                        totalMarketValueOverviewEl.textContent = formatCurrency(data.summary.total_market_value || 0);
                    }
                    if (totalLandValueOverviewEl) {
                        totalLandValueOverviewEl.textContent = formatCurrency(data.summary.total_land_value || 0);
                    }
                    if (totalImprovementValueOverviewEl) {
                        totalImprovementValueOverviewEl.textContent = formatCurrency(data.summary.total_improvement_value || 0);
                    }

                    // Financial tab cards
                    const totalAssessedValueEl = document.getElementById('totalAssessedValue');
                    const totalMarketValueEl = document.getElementById('totalMarketValue');
                    const totalLandValueEl = document.getElementById('totalLandValue');
                    const totalImprovementValueEl = document.getElementById('totalImprovementValue');

                    if (totalAssessedValueEl) {
                        totalAssessedValueEl.textContent = formatCurrency(data.summary.total_assessed_value || 0);
                    }
                    if (totalMarketValueEl) {
                        totalMarketValueEl.textContent = formatCurrency(data.summary.total_market_value || 0);
                    }
                    if (totalLandValueEl) {
                        totalLandValueEl.textContent = formatCurrency(data.summary.total_land_value || 0);
                    }
                    if (totalImprovementValueEl) {
                        totalImprovementValueEl.textContent = formatCurrency(data.summary.total_improvement_value || 0);
                    }

                    // Chart statistics
                    const chartTotalAssessmentsEl = document.getElementById('chartTotalAssessments');
                    const chartTotalValueEl = document.getElementById('chartTotalValue');

                    if (chartTotalAssessmentsEl) {
                        chartTotalAssessmentsEl.textContent = data.summary.total_assessments?.toLocaleString() || '0';
                    }
                    if (chartTotalValueEl) {
                        chartTotalValueEl.textContent = formatCurrency(data.summary.total_assessed_value || 0);
                    }
                }
            }

            // Populate tab-specific data
            function populateTabData(tabName, data) {
                switch (tabName) {
                    case 'properties':
                        populatePropertiesData(data);
                        break;
                    case 'assessments':
                        populateAssessmentsData(data);
                        break;
                    case 'transactions':
                        populateTransactionsData(data);
                        break;
                    case 'appointments':
                        populateAppointmentsData(data);
                        break;
                    case 'users':
                        populateUsersData(data);
                        break;
                    case 'financial':
                        populateFinancialData(data);
                        break;
                }
            }

            // Populate properties data
            function populatePropertiesData(data) {
                document.getElementById('totalPropertiesByType').textContent = data.summary.by_type?.toLocaleString() || '0';
                document.getElementById('totalPropertiesByStatus').textContent = data.summary.by_status?.toLocaleString() || '0';

                populateTable('propertiesTableBody', data.properties || [], (property) => `
        <tr>
            <td>${property.id || '-'}</td>
            <td><span class="status-badge ${property.property_type}">${property.property_type || '-'}</span></td>
            <td>${property.full_address || '-'}</td>
            <td>${property.owner_name || '-'}</td>
            <td>${formatCurrency(property.assessed_value || 0)}</td>
            <td><span class="status-badge ${property.status}">${property.status || '-'}</span></td>
            <td>${formatDate(property.updated_at)}</td>
        </tr>
    `);
            }

            // Populate assessments data
            function populateAssessmentsData(data) {
                document.getElementById('totalAssessmentsByStatus').textContent = data.summary.by_status?.toLocaleString() || '0';
                document.getElementById('averageAssessmentTime').textContent = data.summary.average_time?.toFixed(1) || '0';

                populateTable('assessmentsTableBody', data.assessments || [], (assessment) => `
        <tr>
            <td>${assessment.id || '-'}</td>
            <td>${assessment.property_address || '-'}</td>
            <td>${assessment.assessor_name || '-'}</td>
            <td>${formatCurrency(assessment.market_value || 0)}</td>
            <td>${formatCurrency(assessment.assessed_value || 0)}</td>
            <td><span class="status-badge ${assessment.status}">${assessment.status || '-'}</span></td>
            <td>${formatDate(assessment.assessment_date)}</td>
        </tr>
    `);
            }

            // Populate transactions data
            function populateTransactionsData(data) {
                document.getElementById('totalTransactionsByStatus').textContent = data.summary.by_status?.toLocaleString() || '0';
                document.getElementById('averageProcessingTime').textContent = data.summary.average_time?.toFixed(1) || '0';

                populateTable('transactionsTableBody', data.transactions || [], (transaction) => `
        <tr>
            <td>${transaction.transaction_code || '-'}</td>
            <td>${transaction.transaction_type || '-'}</td>
            <td>${transaction.owner_name || '-'}</td>
            <td>${transaction.assessor_name || 'Unassigned'}</td>
            <td><span class="priority-badge ${transaction.priority}">${transaction.priority || '-'}</span></td>
            <td><span class="status-badge ${transaction.status}">${transaction.status || '-'}</span></td>
            <td>${formatDate(transaction.created_at)}</td>
        </tr>
    `);
            }

            // Populate appointments data
            function populateAppointmentsData(data) {
                document.getElementById('totalAppointmentsByStatus').textContent = data.summary.by_status?.toLocaleString() || '0';
                document.getElementById('noShowRate').textContent = (data.summary.no_show_rate || 0).toFixed(1) + '%';

                populateTable('appointmentsTableBody', data.appointments || [], (appointment) => `
        <tr>
            <td>${appointment.id || '-'}</td>
            <td>${formatDateTime(appointment.appointment_date, appointment.appointment_time)}</td>
            <td>${appointment.client_name || '-'}</td>
            <td>${appointment.assessor_name || '-'}</td>
            <td>${appointment.appointment_type || '-'}</td>
            <td><span class="status-badge ${appointment.status}">${appointment.status || '-'}</span></td>
            <td>${appointment.notes || '-'}</td>
        </tr>
    `);
            }

            // Populate users data
            function populateUsersData(data) {
                document.getElementById('totalUsersByRole').textContent = data.summary.by_role?.toLocaleString() || '0';
                document.getElementById('activeUsersCount').textContent = data.summary.active_count?.toLocaleString() || '0';

                populateTable('usersTableBody', data.users || [], (user) => `
        <tr>
            <td>${user.user_id || '-'}</td>
            <td>${user.full_name || '-'}</td>
            <td><span class="status-badge ${user.role}">${user.role || '-'}</span></td>
            <td>${user.department || '-'}</td>
            <td>${formatDate(user.last_login)}</td>
            <td><span class="status-badge ${user.status}">${user.status || '-'}</span></td>
            <td>${user.activity_count || 0}</td>
        </tr>
    `);
            }

            // Populate financial data
            function populateFinancialData(data) {
                document.getElementById('totalAssessedValue').textContent = formatCurrency(data.summary.total_assessed_value || 0);
                document.getElementById('totalMarketValue').textContent = formatCurrency(data.summary.total_market_value || 0);
                document.getElementById('totalLandValue').textContent = formatCurrency(data.summary.total_land_value || 0);
                document.getElementById('totalImprovementValue').textContent = formatCurrency(data.summary.total_improvement_value || 0);
                document.getElementById('averageAssessmentLevel').textContent = (data.summary.average_assessment_level || 0).toFixed(1) + '%';

                populateTable('financialTableBody', data.by_type || [], (item) => `
        <tr>
            <td>${item.property_type || '-'}</td>
            <td>${item.count || 0}</td>
            <td>${formatCurrency(item.total_market_value || 0)}</td>
            <td>${formatCurrency(item.total_assessed_value || 0)}</td>
            <td>${(item.average_assessment_level || 0).toFixed(1)}%</td>
            <td>${formatCurrency(item.average_market_value || 0)}</td>
        </tr>
    `);
            }

            // Populate charts
            function populateCharts(chartsData) {
                if (!chartsData) {
                    return;
                }

                // Property Types Chart
                if (chartsData.property_types) {
                    createPropertyTypesChart(chartsData.property_types);
                }

                // Assessment Trends Chart
                if (chartsData.assessment_trends) {
                    createAssessmentTrendsChart(chartsData.assessment_trends);
                }

                // Transaction Status Chart
                if (chartsData.transaction_status) {
                    createTransactionStatusChart(chartsData.transaction_status);
                }

                // Geographic Distribution Chart
                if (chartsData.geographic_distribution) {
                    createGeographicDistributionChart(chartsData.geographic_distribution);
                }
            }

            // Create pie chart
            function createPieChart(canvasId, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            data: data.map(item => item.value),
                            backgroundColor: [
                                '#800000', '#a00000', '#c00000', '#e00000', '#ff0000'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // Create line chart
            function createLineChart(canvasId, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            label: 'Assessments',
                            data: data.map(item => item.value),
                            borderColor: '#800000',
                            backgroundColor: 'rgba(128, 0, 0, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            // Create doughnut chart
            function createDoughnutChart(canvasId, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            data: data.map(item => item.value),
                            backgroundColor: [
                                '#28a745', '#ffc107', '#17a2b8', '#dc3545', '#6c757d'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // Create bar chart
            function createBarChart(canvasId, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            label: 'Properties',
                            data: data.map(item => item.value),
                            backgroundColor: '#800000'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            // Populate table
            function populateTable(tbodyId, data, rowTemplate) {
                const tbody = document.getElementById(tbodyId);
                if (!tbody) return;

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="100%" class="text-center text-muted">No data available</td></tr>';
                    return;
                }

                tbody.innerHTML = data.map(rowTemplate).join('');
            }

            // Populate recent activity tables (compact and full)
            function populateRecentActivityTable(activities) {
                const fullRow = (activity) => `
        <tr>
            <td>${formatDate(activity.created_at)}</td>
            <td>${activity.type || '-'}</td>
            <td>${activity.description || '-'}</td>
            <td>${activity.user_name || '-'}</td>
            <td><span class="status-badge ${activity.status}">${activity.status || '-'}</span></td>
        </tr>
    `;
                const compactRow = (activity) => `
        <tr>
            <td>${activity.description || '-'}</td>
            <td>${activity.type || '-'}</td>
            <td><span class="status-badge ${activity.status}">${activity.status || '-'}</span></td>
            <td>${formatDate(activity.created_at)}</td>
        </tr>
    `;

                // Full table (bottom section)
                populateTable('recentActivityBody', activities, fullRow);

                // Compact table (overview panel) – show top 5
                if (document.getElementById('recentActivityTableBody')) {
                    populateTable('recentActivityTableBody', (activities || []).slice(0, 5), compactRow);
                }
            }

            // Get current filters
            function getCurrentFilters() {
                const dateRange = document.getElementById('dateRange').value;
                let fromDate = null;
                let toDate = null;

                if (dateRange === 'custom') {
                    fromDate = document.getElementById('fromDate').value;
                    toDate = document.getElementById('toDate').value;
                } else {
                    const dates = getDateRange(dateRange);
                    fromDate = dates.from;
                    toDate = dates.to;
                }

                return {
                    dateRange: dateRange,
                    fromDate: fromDate,
                    toDate: toDate,
                    assessor: document.getElementById('assessorFilter').value,
                    propertyType: document.getElementById('propertyTypeFilter').value
                };
            }

            // Get date range based on selection
            function getDateRange(range) {
                const today = new Date();
                const from = new Date();

                switch (range) {
                    case 'today':
                        from.setDate(today.getDate());
                        break;
                    case 'week':
                        from.setDate(today.getDate() - 7);
                        break;
                    case 'month':
                        from.setMonth(today.getMonth() - 1);
                        break;
                    case 'quarter':
                        from.setMonth(today.getMonth() - 3);
                        break;
                    case 'year':
                        from.setFullYear(today.getFullYear() - 1);
                        break;
                    default:
                        from.setMonth(today.getMonth() - 1);
                }

                return {
                    from: from.toISOString().split('T')[0],
                    to: today.toISOString().split('T')[0]
                };
            }

            // Apply filters
            function applyFilters() {
                currentFilters = getCurrentFilters();
                loadReportsData();
            }

            // Update change indicator
            function updateChangeIndicator(elementId, change) {
                const element = document.getElementById(elementId);
                if (!element) return;

                const isPositive = change >= 0;
                element.className = `summary-card-change ${isPositive ? 'positive' : 'negative'}`;
                element.innerHTML = `
        <i class="fas fa-arrow-${isPositive ? 'up' : 'down'} me-1"></i>
        ${Math.abs(change).toFixed(1)}% from last month
    `;
            }

            // Utility functions
            function formatCurrency(amount) {
                return new Intl.NumberFormat('en-PH', {
                    style: 'currency',
                    currency: 'PHP'
                }).format(amount);
            }

            function formatDate(dateString) {
                if (!dateString) return '-';
                return new Date(dateString).toLocaleDateString();
            }

            function formatDateTime(dateString, timeString) {
                if (!dateString) return '-';
                const date = new Date(dateString);
                const time = timeString ? timeString.substring(0, 5) : '';
                return `${date.toLocaleDateString()} ${time}`;
            }

            function showLoading(show) {
                const loading = document.getElementById('reportsLoading');
                if (loading) {
                    loading.style.display = show ? 'flex' : 'none';
                }
                // Do not mutate KPI card content here to avoid leaving spinners visible
            }

            function showError(message) {
                console.error('Reports Error:', message);

                // Create error notification
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger alert-dismissible fade show';
                errorDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

                document.querySelector('.reports-container').insertBefore(errorDiv, document.querySelector('.reports-header').nextSibling);

                // Auto-dismiss after 5 seconds
                setTimeout(() => {
                    errorDiv.remove();
                }, 5000);
            }

            // Action functions
            function refreshReports() {
                loadReportsData();
            }

            function exportAllReports() {
                // Export all reports data
                const data = {
                    overview: reportsData,
                    timestamp: new Date().toISOString(),
                    filters: currentFilters
                };

                const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `reports_export_${new Date().toISOString().split('T')[0]}.json`;
                a.click();
                URL.revokeObjectURL(url);
            }

            function exportChart(chartId) {
                // Map chart ids to actual canvas ids
                const idMap = {
                    propertyTypes: 'propertyTypesChart',
                    assessmentTrends: 'assessmentTrendsChart',
                    transactionStatus: 'transactionStatusChart',
                    geographicDistribution: 'geographicDistributionChart'
                };
                const canvasId = idMap[chartId] || chartId;
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;
                const link = document.createElement('a');
                link.download = `${chartId}_${new Date().toISOString().split('T')[0]}.png`;
                link.href = canvas.toDataURL();
                link.click();
            }

            function exportTable(tableId, format = 'csv') {
                // Export table data
                const table = document.querySelector(`#${tableId} table`) || document.querySelector(`#${tableId}`);
                if (!table) return;

                if (format === 'csv') {
                    exportTableAsCSV(table, tableId);
                } else if (format === 'pdf') {
                    exportTableAsPDF(table, tableId);
                }
            }

            function exportTableAsCSV(table, tableId) {
                let csv = [];
                const rows = table.querySelectorAll('tr');

                for (let row of rows) {
                    let csvRow = [];
                    const cells = row.querySelectorAll('th, td');

                    for (let cell of cells) {
                        csvRow.push('"' + cell.textContent.replace(/"/g, '""') + '"');
                    }
                    csv.push(csvRow.join(','));
                }

                const blob = new Blob([csv.join('\n')], { type: 'text/csv' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${tableId}_${new Date().toISOString().split('T')[0]}.csv`;
                a.click();
                URL.revokeObjectURL(url);
            }

            function exportTableAsPDF(table, tableId) {
                // Simple PDF export (would need a proper PDF library for better formatting)
                window.print();
            }

            // Additional missing functions

            // Chart data population functions
            function getPropertyTypesChartData(data) {
                return data.map(item => ({
                    label: item.property_type,
                    value: item.count,
                    color: getPropertyTypeColor(item.property_type)
                }));
            }

            function getAssessmentTrendsChartData(data) {
                return {
                    labels: data.map(item => item.date),
                    datasets: [{
                        label: 'Assessments',
                        data: data.map(item => item.count),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                };
            }

            function getTransactionStatusChartData(data) {
                const colors = {
                    'pending': '#f59e0b',
                    'processing': '#3b82f6',
                    'completed': '#10b981',
                    'cancelled': '#ef4444'
                };

                return data.map(item => ({
                    label: item.status,
                    value: item.count,
                    color: colors[item.status] || '#6c757d'
                }));
            }

            function getGeographicDistributionChartData(data) {
                return data.map(item => ({
                    label: item.barangay,
                    value: item.count,
                    color: getRandomColor()
                }));
            }

            // Utility functions
            function getPropertyTypeColor(type) {
                const colors = {
                    'residential': '#3b82f6',
                    'commercial': '#10b981',
                    'industrial': '#f59e0b',
                    'agricultural': '#8b5cf6',
                    'institutional': '#ef4444'
                };
                return colors[type] || '#6c757d';
            }

            function getRandomColor() {
                const colors = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4', '#84cc16', '#f97316'];
                return colors[Math.floor(Math.random() * colors.length)];
            }

            function getStatusColor(status) {
                const colors = {
                    'pending': 'warning',
                    'processing': 'primary',
                    'completed': 'success',
                    'cancelled': 'danger',
                    'approved': 'success',
                    'rejected': 'danger'
                };
                return colors[status] || 'secondary';
            }

            function getStatusColorHex(status) {
                const colors = {
                    'pending': '#f59e0b',
                    'processing': '#3b82f6',
                    'completed': '#10b981',
                    'cancelled': '#ef4444',
                    'approved': '#10b981',
                    'rejected': '#ef4444'
                };
                return colors[status] || '#6c757d';
            }

            function getStatusTextColor(status) {
                return ['pending', 'processing', 'approved', 'completed'].includes(status) ? '#ffffff' : '#ffffff';
            }

            // Enhanced chart creation functions
            function createPropertyTypesChart(data) {
                const ctx = document.getElementById('propertyTypesChart');
                if (!ctx || !data.length) return;

                // Destroy existing chart if it exists
                if (window.propertyTypesChart && typeof window.propertyTypesChart.destroy === 'function') {
                    window.propertyTypesChart.destroy();
                }

                window.propertyTypesChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            data: data.map(item => item.value),
                            backgroundColor: data.map(item => item.color),
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }

            function createAssessmentTrendsChart(data) {
                const ctx = document.getElementById('assessmentTrendsChart');
                if (!ctx) return;

                // Destroy existing chart if it exists
                if (window.assessmentTrendsChart && typeof window.assessmentTrendsChart.destroy === 'function') {
                    window.assessmentTrendsChart.destroy();
                }

                window.assessmentTrendsChart = new Chart(ctx, {
                    type: 'line',
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#e2e8f0'
                                }
                            },
                            x: {
                                grid: {
                                    color: '#e2e8f0'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            function createTransactionStatusChart(data) {
                const ctx = document.getElementById('transactionStatusChart');
                if (!ctx || !data.length) return;

                // Destroy existing chart if it exists
                if (window.transactionStatusChart && typeof window.transactionStatusChart.destroy === 'function') {
                    window.transactionStatusChart.destroy();
                }

                window.transactionStatusChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            data: data.map(item => item.value),
                            backgroundColor: data.map(item => item.color),
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }

            function createGeographicDistributionChart(data) {
                const ctx = document.getElementById('geographicDistributionChart');
                if (!ctx || !data.length) return;

                // Destroy existing chart if it exists
                if (window.geographicDistributionChart && typeof window.geographicDistributionChart.destroy === 'function') {
                    window.geographicDistributionChart.destroy();
                }

                window.geographicDistributionChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(item => item.label),
                        datasets: [{
                            label: 'Properties',
                            data: data.map(item => item.value),
                            backgroundColor: data.map(item => item.color),
                            borderColor: data.map(item => item.color),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#e2e8f0'
                                }
                            },
                            x: {
                                grid: {
                                    color: '#e2e8f0'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Enhanced data population functions
            function populatePropertiesTable(data) {
                const tbody = document.getElementById('propertiesTableBody');
                if (!tbody) return;

                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No properties found</td></tr>';
                    return;
                }

                tbody.innerHTML = data.map(property => `
                <tr>
                    <td>${property.tax_declaration_no || '-'}</td>
                    <td>${property.owner_name || '-'}</td>
                    <td>${property.property_type || '-'}</td>
                    <td>${property.barangay || '-'}</td>
                    <td>
                        <span class="badge bg-${getStatusColor(property.status)}">
                            ${property.status || 'N/A'}
                        </span>
                    </td>
                </tr>
            `).join('');
            }

            function populateAssessmentsTable(data) {
                const tbody = document.getElementById('assessmentsTableBody');
                if (!tbody) return;

                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No assessments found</td></tr>';
                    return;
                }

                tbody.innerHTML = data.map(assessment => `
                <tr>
                    <td>${assessment.property_id || '-'}</td>
                    <td>${formatCurrency(assessment.assessed_value || 0)}</td>
                    <td>${formatCurrency(assessment.market_value || 0)}</td>
                    <td>${formatDate(assessment.assessment_date)}</td>
                    <td>${assessment.assessor_name || '-'}</td>
                    <td>
                        <span class="badge bg-${getStatusColor(assessment.status)}">
                            ${assessment.status || 'N/A'}
                        </span>
                    </td>
                </tr>
            `).join('');
            }

            function populateTransactionsTable(data) {
                const tbody = document.getElementById('transactionsTableBody');
                if (!tbody) return;

                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No transactions found</td></tr>';
                    return;
                }

                tbody.innerHTML = data.map(transaction => `
                <tr>
                    <td>${transaction.transaction_code || '-'}</td>
                    <td>${transaction.owner_name || '-'}</td>
                    <td>${transaction.transaction_type || '-'}</td>
                    <td>${formatDate(transaction.created_at)}</td>
                    <td>${transaction.priority || '-'}</td>
                    <td>
                        <span class="badge bg-${getStatusColor(transaction.status)}">
                            ${transaction.status || 'N/A'}
                        </span>
                    </td>
                </tr>
            `).join('');
            }

            function populateAppointmentsTable(data) {
                const tbody = document.getElementById('appointmentsTableBody');
                if (!tbody) return;

                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No appointments found</td></tr>';
                    return;
                }

                tbody.innerHTML = data.map(appointment => `
                <tr>
                    <td>${appointment.property_id || '-'}</td>
                    <td>${formatDateTime(appointment.appointment_date, appointment.appointment_time)}</td>
                    <td>${appointment.owner_name || '-'}</td>
                    <td>${appointment.assessor_name || '-'}</td>
                    <td>
                        <span class="badge bg-${getStatusColor(appointment.status)}">
                            ${appointment.status || 'N/A'}
                        </span>
                    </td>
                </tr>
            `).join('');
            }

            function populateUsersTable(data) {
                const tbody = document.getElementById('usersTableBody');
                if (!tbody) return;

                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No users found</td></tr>';
                    return;
                }

                tbody.innerHTML = data.map(user => `
                <tr>
                    <td>${user.firstname} ${user.lastname}</td>
                    <td>${user.email || '-'}</td>
                    <td>${user.role || '-'}</td>
                    <td>${formatDate(user.last_login)}</td>
                    <td>
                        <span class="badge bg-${getStatusColor(user.status)}">
                            ${user.status || 'N/A'}
                        </span>
                    </td>
                </tr>
            `).join('');
            }

            // Enhanced filter functions
            function populateAssessorFilter() {
                const select = document.getElementById('assessorFilter');
                if (!select) return;

                // This would typically fetch from an API
                const assessors = [
                    { id: 1, name: 'John Doe' },
                    { id: 2, name: 'Jane Smith' },
                    { id: 3, name: 'Mike Johnson' }
                ];

                select.innerHTML = '<option value="">All Assessors</option>' +
                    assessors.map(assessor =>
                        `<option value="${assessor.id}">${assessor.name}</option>`
                    ).join('');
            }

            // Auto-refresh functionality
            let autoRefreshInterval;

            function startAutoRefresh() {
                // Refresh every 5 minutes
                autoRefreshInterval = setInterval(() => {
                    if (document.getElementById('reports-section').style.display !== 'none') {
                        loadReportsData();
                    }
                }, 300000); // 5 minutes
            }

            function stopAutoRefresh() {
                if (autoRefreshInterval) {
                    clearInterval(autoRefreshInterval);
                }
            }

            // Enhanced error handling
            function handleApiError(error, context = '') {
                console.error(`Reports API Error ${context}:`, error);
                showError(`Failed to load ${context} data. Please try again.`);
            }

            // Notification system
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
                notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

                document.body.appendChild(notification);

                // Auto-remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 5000);
            }

            // Initialize everything when DOM is loaded
            document.addEventListener('DOMContentLoaded', function () {
                initializeReports();
                populateAssessorFilter();
                startAutoRefresh();
            });

            // Cleanup when leaving the page
            window.addEventListener('beforeunload', function () {
                stopAutoRefresh();
            });

        })(); // End of IIFE

        // Make functions globally accessible for HTML onclick attributes
        window.switchTab = function (tabName) {
            // Update tab buttons
            document.querySelectorAll('.report-nav-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');

            // Update content
            document.querySelectorAll('.report-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(`${tabName}Tab`).classList.add('active');

            // Load tab-specific data
            if (typeof loadTabData === 'function') {
                loadTabData(tabName);
            }
        };

        window.refreshReports = function () {
            if (typeof loadReportsData === 'function') {
                loadReportsData();
            }
        };

        window.exportAllReports = function () {
            if (typeof exportAllReports === 'function') {
                exportAllReports();
            }
        };

        window.exportChart = function (chartId) {
            if (typeof exportChart === 'function') {
                exportChart(chartId);
            }
        };

        window.exportTable = function (tableId, format) {
            if (typeof exportTable === 'function') {
                exportTable(tableId, format);
            }
        };

        window.applyFilters = function () {
            if (typeof applyFilters === 'function') {
                applyFilters();
            }
        };

        // Initialize reports when DOM is ready
        document.addEventListener('DOMContentLoaded', function () {
            // Check if reports section is currently active
            const reportsSection = document.getElementById('reports-section');
            if (reportsSection && reportsSection.classList.contains('active')) {
                setTimeout(() => {
                    if (typeof loadReportsData === 'function') {
                        loadReportsData();
                    }
                }, 500); // Small delay to ensure everything is ready
            }
        });

        // Also expose loadReportsData globally for manual calls
        window.loadReportsData = function () {
            if (typeof loadReportsData === 'function') {
                loadReportsData();
            }
        };
    </script>
    </div>
</section>