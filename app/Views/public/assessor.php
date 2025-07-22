<?php /* @var array $user @var array $stats @var array $assignedTransactions @var array $assignedAppointments @var array $assessments @var array $notifications @var array $recentAssessments @var array $documentsToVerify @var array $transactionTypes */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office of the City Assessor - iAssess</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/assessor-office.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/utilities.css') ?>">

</head>

<body>
    <div class="notification-center" id="notificationCenter"></div>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="assessor-header">
            <div>
                <h1> Office of the City Assessor</h1>
                <div class="office-info">
                    <div class="office-name">Iriga City Government</div>
                    <div class="office-subtitle">Transaction Management Division</div>
                </div>
            </div>
            <div class="header-center">
                <div class="header-clock" id="headerClock">Loading...</div>
            </div>
            <div class="header-actions">
                <div class="notification-dropdown">
                    <button class="notification-btn" onclick="toggleNotificationDropdown()">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge"
                            id="notificationCount"><?= count($notifications ?? []) ?></span>
                    </button>
                    <div class="notification-dropdown-menu" id="notificationDropdownMenu">
                        <div class="notification-header">
                            <h4>Notifications</h4>
                            <button class="mark-all-read" onclick="markAllAsRead()">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <?php if (!empty($notifications)): ?>
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="notification-item <?= $notification['type'] ?? 'info' ?> <?= $notification['is_read'] ? '' : 'unread' ?>"
                                        onclick="showAdvancedNotification('<?= esc($notification['title']) ?>', '<?= esc($notification['message']) ?>', '<?= esc($notification['type']) ?>')">
                                        <div class="notification-icon">
                                            <i
                                                class="fas fa-<?= $notification['type'] === 'success' ? 'check-circle' : ($notification['type'] === 'warning' ? 'exclamation-triangle' : ($notification['type'] === 'error' ? 'exclamation-circle' : 'info-circle')) ?>"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title"><?= esc($notification['title']) ?></div>
                                            <div class="notification-message"><?= esc($notification['message']) ?></div>
                                            <div class="notification-time">
                                                <?= time_elapsed_string($notification['created_at']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notification-item info">
                                    <div class="notification-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">No Notifications</div>
                                        <div class="notification-message">You have no notifications at this time.</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="notification-footer">
                            <a href="#" onclick="viewAllNotifications()">View all notifications</a>
                        </div>
                    </div>
                </div>
                <button class="tax-mapping-btn" onclick="openTaxMapping()" title="Tax Mapping">
                    <i class="fas fa-map"></i>
                </button>
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>
                <div class="profile-dropdown">
                    <div class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar">
                            <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                            <div class="user-status online" id="userStatus"></div>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?></div>
                            <div class="user-role"><?= esc($user['position'] ?? 'Assessor') ?></div>
                        </div>
                        <i class="fas fa-chevron-down profile-dropdown-arrow"></i>
                    </div>
                    <div class="profile-dropdown-menu" id="profileDropdownMenu">
                        <div class="dropdown-item" onclick="openModal('profileEditModal')">
                            <i class="fas fa-edit"></i>
                            <span>Edit Profile</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-item" onclick="showHelp()">
                            <i class="fas fa-question-circle"></i>
                            <span>Help & Support</span>
                        </div>
                        <div class="dropdown-item" onclick="logout()">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Sidebar -->
        <nav class="sidebar assessor-sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-user-shield"></i> iAssess</h2>
                <p>City Assessor Office</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('dashboard-section')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>

                <!-- ASSESSOR FUNCTIONS Section -->
                <div class="nav-section">
                    <div class="nav-section-title">ASSESSOR FUNCTIONS</div>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('transactions-section')">
                            <i class="fas fa-exchange-alt"></i>
                            Active Transactions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('property-owners-section')">
                            <i class="fas fa-users"></i>
                            Property Owners
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('appointments-section')">
                            <i class="fas fa-calendar-check"></i>
                            Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('documents-section')">
                            <i class="fas fa-file-alt"></i>
                            Document Verification
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('assessments-section')">
                            <i class="fas fa-balance-scale"></i>
                            Property Assessments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('tools-section')">
                            <i class="fas fa-tools"></i>
                            Assessor Tools
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('reports-section')">
                            <i class="fas fa-chart-bar"></i>
                            Reports & Analytics
                        </a>
                    </li>
                </div>

                <!-- SYSTEM MANAGEMENT Section -->
                <div class="nav-section">
                    <div class="nav-section-title">SYSTEM MANAGEMENT</div>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('settings-section')">
                            <i class="fas fa-cog"></i>
                            Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('profile-section')">
                            <i class="fas fa-user-edit"></i>
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('help-section')">
                            <i class="fas fa-question-circle"></i>
                            Help & Support
                        </a>
                    </li>
                </div>
            </ul>
        </nav>
        <!-- Main Content -->
        <main class="main-content assessor-main">
            <!-- Dashboard Section -->
            <section id="dashboard-section" class="content-section active">
                <!-- Header with Greeting and Controls -->
                <div class="dashboard-header">
                    <div class="header-content">
                        <h2>Good Morning, <?= esc($user['firstname'] . ' ' . $user['lastname']) ?></h2>
                        <p>Your assessment performance summary this week</p>
                    </div>
                    <div class="header-controls">
                        <select class="form-select" style="width: 150px;">
                            <option>All Assessments</option>
                            <option>Property Assessments</option>
                            <option>Document Verification</option>
                            <option>Appointments</option>
                        </select>
                        <input type="text" class="form-control" value="01 Jan 2024 - 30 Mar 2024" style="width: 200px;">
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <div class="nav-tabs">
                    <button class="nav-tab active">Overview</button>
                    <button class="nav-tab">Assessments</button>
                    <button class="nav-tab">Documents</button>
                    <button class="nav-tab">Reports</button>
                </div>

                <!-- Key Metrics Cards -->
                <div class="metrics-grid">
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Pending Assessments</h3>
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div class="metric-value"><?= esc($stats['pending_assessments'] ?? 32) ?></div>
                        <div class="metric-change text-warning">+5.3%</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Completed Today</h3>
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div class="metric-value"><?= esc($stats['completed_today'] ?? 7) ?></div>
                        <div class="metric-change text-success">+12.1%</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Document Reviews</h3>
                            <i class="fas fa-file-alt text-info"></i>
                        </div>
                        <div class="metric-value"><?= esc($stats['document_reviews'] ?? 15) ?></div>
                        <div class="metric-change text-info">+2.8%</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Avg. Processing Time</h3>
                            <i class="fas fa-stopwatch text-primary"></i>
                        </div>
                        <div class="metric-value">2d:15h</div>
                        <div class="metric-change text-success">-8.5%</div>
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
                            <canvas id="assessmentChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <!-- Property Overview -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Property Overview</h3>
                            <p>Assessment Trends by Property Type</p>
                        </div>
                        <div class="market-value">
                            <span class="value">₱2,456,789.00</span>
                            <span class="change text-success">+3.7%</span>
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
                                <button class="btn btn-sm btn-outline-secondary">Export</button>
                                <button class="btn btn-sm btn-outline-secondary">Print</button>
                            </div>
                        </div>
                        <div class="status-value"><?= esc($stats['total_assessments'] ?? 357) ?></div>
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
                                    <span class="percentage">45.2%</span>
                                </div>
                            </div>
                        </div>
                        <div class="visitor-card">
                            <h4>Commercial</h4>
                            <div class="donut-chart">
                                <canvas id="commercialChart" width="150" height="150"></canvas>
                                <div class="chart-center">
                                    <span class="visits">28.7%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assessment Tasks -->
                    <div class="todo-card">
                        <div class="todo-header">
                            <h3>Assessment Tasks</h3>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="todo-list">
                            <div class="todo-item completed">
                                <input type="checkbox" checked>
                                <span class="todo-text">Property Assessment - Brgy. San Francisco</span>
                                <span class="todo-date">Today</span>
                                <span class="todo-status done">Completed</span>
                            </div>
                            <div class="todo-item completed">
                                <input type="checkbox" checked>
                                <span class="todo-text">Document Verification - Lot 123</span>
                                <span class="todo-date">Today</span>
                                <span class="todo-status done">Verified</span>
                            </div>
                            <div class="todo-item pending">
                                <input type="checkbox">
                                <span class="todo-text">Site Inspection - Commercial Building</span>
                                <span class="todo-date">Tomorrow</span>
                                <span class="todo-status due">Pending</span>
                            </div>
                            <div class="todo-item">
                                <input type="checkbox">
                                <span class="todo-text">Assessment Report Review</span>
                                <span class="todo-date">This Week</span>
                                <span class="todo-status"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Transactions Section -->
            <section id="transactions-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="openModal('newTransactionModal')">
                            <i class="fas fa-plus me-2"></i>New Transaction
                        </button>
                        <div class="search-box">
                            <input type="text" id="transactionSearch" placeholder="Search transactions..."
                                class="form-control" onkeyup="searchTransactions()">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>

                <!-- Transaction Filters -->
                <div class="filters-container">
                    <div class="filter-group">
                        <label>Status:</label>
                        <select class="form-select" id="statusFilter" onchange="filterTransactions()">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Priority:</label>
                        <select class="form-select" id="priorityFilter" onchange="filterTransactions()">
                            <option value="">All Priorities</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Type:</label>
                        <select class="form-select" id="typeFilter" onchange="filterTransactions()">
                            <option value="">All Types</option>
                            <option value="assessment">Assessment</option>
                            <option value="certification">Certification</option>
                            <option value="verification">Verification</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <button class="btn btn-outline-secondary" onclick="resetFilters()">
                            <i class="fas fa-refresh"></i> Reset
                        </button>
                    </div>
                </div>

                <!-- Transaction Statistics -->
                <div class="transaction-stats" id="transactionStats">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="pendingCount">0</div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-cogs text-info"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="processingCount">0</div>
                            <div class="stat-label">Processing</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="completedCount">0</div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="urgentCount">0</div>
                            <div class="stat-label">Urgent</div>
                        </div>
                    </div>
                </div>

                <!-- Transactions Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover" id="transactionsTable">
                            <thead>
                                <tr>
                                    <th>Transaction Code</th>
                                    <th>Type</th>
                                    <th>Owner/Requestor</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="transactionsTableBody">
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="loading-spinner">
                                            <i class="fas fa-spinner fa-spin"></i>
                                            Loading transactions...
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-container" id="paginationContainer">
                        <nav aria-label="Transaction pagination">
                            <ul class="pagination justify-content-center" id="pagination">
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="pagination-container">
                    <nav aria-label="Transaction pagination">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Previous</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </section>

            <!-- Property Owners Section -->
            <section id="property-owners-section" class="content-section">
                <div class="section-header">
                    <div class="section-title">
                        <h3><i class="fas fa-users me-2"></i>Assigned Property Owners</h3>
                        <p>Manage property owners assigned to your oversight</p>
                    </div>
                    <div class="section-actions">
                        <button class="btn btn-outline-primary" onclick="refreshPropertyOwners()">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                        <div class="search-box">
                            <input type="text" id="ownerSearchInput" placeholder="Search property owners..."
                                class="form-control" onkeyup="filterPropertyOwners()">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>

                <!-- Owner Summary Cards -->
                <div class="owner-summary-cards mb-4">
                    <div class="summary-card">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="summary-content">
                            <h5 id="totalOwnersCount">0</h5>
                            <p>Total Assigned Owners</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon bg-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="summary-content">
                            <h5 id="pendingTransactionsCount">0</h5>
                            <p>Pending Transactions</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon bg-info">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="summary-content">
                            <h5 id="upcomingAppointmentsCount">0</h5>
                            <p>Upcoming Appointments</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon bg-success">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="summary-content">
                            <h5 id="totalPropertiesCount">0</h5>
                            <p>Total Properties</p>
                        </div>
                    </div>
                </div>

                <!-- Owner Filters -->
                <div class="filters-container">
                    <div class="filter-group">
                        <label>Activity Status:</label>
                        <select class="form-select" id="activityFilter" onchange="filterPropertyOwners()">
                            <option value="">All Activity</option>
                            <option value="active">Recently Active</option>
                            <option value="pending">Pending Tasks</option>
                            <option value="overdue">Overdue Items</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Transaction Type:</label>
                        <select class="form-select" id="transactionTypeFilter" onchange="filterPropertyOwners()">
                            <option value="">All Types</option>
                            <option value="certification">Certification</option>
                            <option value="assessment">Assessment</option>
                            <option value="verification">Verification</option>
                            <option value="correction">Correction</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Priority:</label>
                        <select class="form-select" id="priorityFilter" onchange="filterPropertyOwners()">
                            <option value="">All Priorities</option>
                            <option value="urgent">Urgent</option>
                            <option value="high">High</option>
                            <option value="normal">Normal</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <button class="btn btn-outline-secondary" onclick="clearOwnerFilters()">Clear Filters</button>
                </div>

                <!-- Property Owners Grid -->
                <div class="owners-grid" id="propertyOwnersGrid">
                    <div class="loading-state" id="ownersLoadingState">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading property owners...</span>
                        </div>
                        <p class="mt-2">Loading assigned property owners...</p>
                    </div>
                </div>

                <!-- Empty State -->
                <div class="empty-state" id="ownersEmptyState" style="display: none;">
                    <div class="empty-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>No Property Owners Assigned</h4>
                    <p>You don't have any property owners assigned to your oversight yet.</p>
                </div>
            </section>

            <!-- Assessor Tools Section -->
            <section id="tools-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <div class="tool-categories">
                            <button class="btn btn-outline-primary active" onclick="filterTools('all')">All
                                Tools</button>
                            <button class="btn btn-outline-secondary"
                                onclick="filterTools('calculation')">Calculations</button>
                            <button class="btn btn-outline-secondary"
                                onclick="filterTools('documentation')">Documentation</button>
                            <button class="btn btn-outline-secondary"
                                onclick="filterTools('analysis')">Analysis</button>
                            <button class="btn btn-outline-secondary"
                                onclick="filterTools('utilities')">Utilities</button>
                        </div>
                        <div class="search-box">
                            <input type="text" placeholder="Search tools..." class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>

                <!-- Tools Grid -->
                <div class="tools-grid">
                    <!-- Property Valuation Calculator -->
                    <div class="tool-card" data-category="calculation">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Property Valuation Calculator</h5>
                            <p class="tool-description">Calculate property values based on location, size, and market
                                conditions.</p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Land Value</span>
                            <span class="feature-tag">Building Value</span>
                            <span class="feature-tag">Market Analysis</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-primary" onclick="openValuationCalculator()">
                                <i class="fas fa-calculator"></i> Open Calculator
                            </button>
                        </div>
                    </div>

                    <!-- Tax Computation Tool -->
                    <div class="tool-card" data-category="calculation">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Tax Computation Tool</h5>
                            <p class="tool-description">Calculate property taxes, fees, and penalties based on current
                                rates.</p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Tax Calculation</span>
                            <span class="feature-tag">Fee Computation</span>
                            <span class="feature-tag">Penalty Assessment</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-primary" onclick="openTaxCalculator()">
                                <i class="fas fa-percentage"></i> Calculate Tax
                            </button>
                        </div>
                    </div>

                    <!-- Document Generator -->
                    <div class="tool-card" data-category="documentation">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Document Generator</h5>
                            <p class="tool-description">Generate assessment reports, certificates, and official
                                documents.</p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Assessment Reports</span>
                            <span class="feature-tag">Certificates</span>
                            <span class="feature-tag">PDF Export</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-primary" onclick="openDocumentGenerator()">
                                <i class="fas fa-file-alt"></i> Generate Document
                            </button>
                        </div>
                    </div>

                    <!-- Property Map Viewer -->
                    <div class="tool-card" data-category="analysis">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Property Map Viewer</h5>
                            <p class="tool-description">View property locations, boundaries, and surrounding areas on
                                interactive maps.</p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Interactive Maps</span>
                            <span class="feature-tag">Property Boundaries</span>
                            <span class="feature-tag">Satellite View</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-primary" onclick="openMapViewer()">
                                <i class="fas fa-map-marked-alt"></i> Open Map
                            </button>
                        </div>
                    </div>

                    <!-- Assessment History Tracker -->
                    <div class="tool-card" data-category="analysis">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Assessment History Tracker</h5>
                            <p class="tool-description">Track property assessment history, changes, and valuation
                                trends.</p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">History Tracking</span>
                            <span class="feature-tag">Change Log</span>
                            <span class="feature-tag">Trend Analysis</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-primary" onclick="openHistoryTracker()">
                                <i class="fas fa-history"></i> View History
                            </button>
                        </div>
                    </div>

                    <!-- Inspection Checklist -->
                    <div class="tool-card" data-category="utilities">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Inspection Checklist</h5>
                            <p class="tool-description">Digital checklist for property inspections and assessments.</p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Digital Checklist</span>
                            <span class="feature-tag">Photo Capture</span>
                            <span class="feature-tag">Offline Mode</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-primary" onclick="openInspectionChecklist()">
                                <i class="fas fa-clipboard-check"></i> Start Inspection
                            </button>
                        </div>
                    </div>

                    <!-- Data Backup & Recovery -->
                    <div class="tool-card" data-category="utilities">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-warning">Admin Only</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Data Backup & Recovery</h5>
                            <p class="tool-description">Backup and restore assessment data and system configurations.
                            </p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Data Backup</span>
                            <span class="feature-tag">System Recovery</span>
                            <span class="feature-tag">Export Data</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-warning" onclick="openDataBackup()">
                                <i class="fas fa-database"></i> Backup Data
                            </button>
                        </div>
                    </div>

                    <!-- System Diagnostics -->
                    <div class="tool-card" data-category="utilities">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-info">System</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">System Diagnostics</h5>
                            <p class="tool-description">Diagnose system issues, performance, and connectivity problems.
                            </p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Performance Check</span>
                            <span class="feature-tag">Error Logs</span>
                            <span class="feature-tag">System Health</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-info" onclick="runSystemDiagnostics()">
                                <i class="fas fa-tools"></i> Run Diagnostics
                            </button>
                        </div>
                    </div>

                    <!-- Audit Trail Viewer -->
                    <div class="tool-card" data-category="analysis">
                        <div class="tool-header">
                            <div class="tool-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="tool-status">
                                <span class="badge bg-secondary">Audit</span>
                            </div>
                        </div>
                        <div class="tool-info">
                            <h5 class="tool-name">Audit Trail Viewer</h5>
                            <p class="tool-description">View detailed audit logs of all system activities and changes.
                            </p>
                        </div>
                        <div class="tool-features">
                            <span class="feature-tag">Activity Logs</span>
                            <span class="feature-tag">Change Tracking</span>
                            <span class="feature-tag">Security Audit</span>
                        </div>
                        <div class="tool-actions">
                            <button class="btn btn-secondary" onclick="viewAuditTrail()">
                                <i class="fas fa-eye"></i> View Audit Trail
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Appointments Section -->
            <section id="appointments-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="openModal('newAppointmentModal')">
                            <i class="fas fa-plus me-2"></i>Schedule Appointment
                        </button>
                        <div class="view-toggle">
                            <button class="btn btn-outline-secondary active" onclick="switchView('list')">
                                <i class="fas fa-list"></i>
                            </button>
                            <button class="btn btn-outline-secondary" onclick="switchView('calendar')">
                                <i class="fas fa-calendar"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Calendar View -->
                <div class="calendar-container" id="calendarView" style="display: none;">
                    <div class="calendar-header">
                        <button class="btn btn-outline-secondary" onclick="previousMonth()">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <h4 id="currentMonth">January 2024</h4>
                        <button class="btn btn-outline-secondary" onclick="nextMonth()">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="calendar-grid" id="calendarGrid">
                        <!-- Calendar will be populated by JavaScript -->
                    </div>
                </div>

                <!-- List View -->
                <div class="list-container" id="listView">
                    <div class="filters-container">
                        <div class="filter-group">
                            <label>Status:</label>
                            <select class="form-select">
                                <option value="">All Status</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Date:</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="filter-group">
                            <label>Purpose:</label>
                            <select class="form-select">
                                <option value="">All Purposes</option>
                                <option value="assessment">Assessment</option>
                                <option value="inspection">Inspection</option>
                                <option value="verification">Verification</option>
                            </select>
                        </div>
                    </div>

                    <div class="appointments-list" id="appointmentsList">
                        <div class="loading-spinner text-center py-4">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Loading appointments...</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Documents Section -->
            <section id="documents-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="bulkVerify()">
                            <i class="fas fa-check-double me-2"></i>Bulk Verify
                        </button>
                        <div class="search-box">
                            <input type="text" placeholder="Search documents..." class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>

                <!-- Document Filters -->
                <div class="filters-container">
                    <div class="filter-group">
                        <label>Document Type:</label>
                        <select class="form-select">
                            <option value="">All Types</option>
                            <option value="title">Title Deed</option>
                            <option value="tax">Tax Declaration</option>
                            <option value="survey">Survey Plan</option>
                            <option value="building">Building Permit</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select class="form-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Upload Date:</label>
                        <input type="date" class="form-control">
                    </div>
                </div>

                <!-- Document Statistics -->
                <div class="document-stats">
                    <div class="stat-item">
                        <div class="stat-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">12</span>
                            <span class="stat-label">Pending</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon verified">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">45</span>
                            <span class="stat-label">Verified</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon rejected">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">3</span>
                            <span class="stat-label">Rejected</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon total">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">60</span>
                            <span class="stat-label">Total</span>
                        </div>
                    </div>
                </div>

                <div class="documents-grid">
                    <?php
                    // Sample documents data
                    $documentsToVerify = [
                        [
                            'id' => 1,
                            'document_name' => 'Title Deed - Lot 1234',
                            'owner_name' => 'Juan Dela Cruz',
                            'document_type' => 'Title Deed',
                            'uploaded_at' => '2024-01-15',
                            'status' => 'pending',
                            'file_size' => '2.5 MB',
                            'property_address' => '123 Main Street, Iriga City',
                            'priority' => 'high'
                        ],
                        [
                            'id' => 2,
                            'document_name' => 'Tax Declaration - Property A',
                            'owner_name' => 'Maria Santos',
                            'document_type' => 'Tax Declaration',
                            'uploaded_at' => '2024-01-14',
                            'status' => 'pending',
                            'file_size' => '1.8 MB',
                            'property_address' => '456 Oak Avenue, Iriga City',
                            'priority' => 'medium'
                        ],
                        [
                            'id' => 3,
                            'document_name' => 'Survey Plan - Block 5',
                            'owner_name' => 'Pedro Reyes',
                            'document_type' => 'Survey Plan',
                            'uploaded_at' => '2024-01-13',
                            'status' => 'verified',
                            'file_size' => '3.2 MB',
                            'property_address' => '789 Pine Street, Iriga City',
                            'priority' => 'low'
                        ],
                        [
                            'id' => 4,
                            'document_name' => 'Building Permit - Commercial',
                            'owner_name' => 'Ana Garcia',
                            'document_type' => 'Building Permit',
                            'uploaded_at' => '2024-01-12',
                            'status' => 'rejected',
                            'file_size' => '4.1 MB',
                            'property_address' => '321 Business Ave, Iriga City',
                            'priority' => 'high'
                        ],
                        [
                            'id' => 5,
                            'document_name' => 'Title Deed - Lot 5678',
                            'owner_name' => 'Carlos Lopez',
                            'document_type' => 'Title Deed',
                            'uploaded_at' => '2024-01-11',
                            'status' => 'pending',
                            'file_size' => '2.9 MB',
                            'property_address' => '654 Residential St, Iriga City',
                            'priority' => 'medium'
                        ],
                        [
                            'id' => 6,
                            'document_name' => 'Tax Declaration - Property B',
                            'owner_name' => 'Elena Rodriguez',
                            'document_type' => 'Tax Declaration',
                            'uploaded_at' => '2024-01-10',
                            'status' => 'pending',
                            'file_size' => '2.1 MB',
                            'property_address' => '987 Subdivision Rd, Iriga City',
                            'priority' => 'high'
                        ]
                    ];
                    ?>

                    <?php foreach ($documentsToVerify as $doc): ?>
                        <div class="document-card <?= esc($doc['priority']) ?>-priority">
                            <div class="document-preview">
                                <div class="document-icon">
                                    <?php
                                    $iconClass = 'fas fa-file-pdf';
                                    if ($doc['document_type'] === 'Title Deed')
                                        $iconClass = 'fas fa-file-contract';
                                    elseif ($doc['document_type'] === 'Tax Declaration')
                                        $iconClass = 'fas fa-file-invoice';
                                    elseif ($doc['document_type'] === 'Survey Plan')
                                        $iconClass = 'fas fa-map';
                                    elseif ($doc['document_type'] === 'Building Permit')
                                        $iconClass = 'fas fa-building';
                                    ?>
                                    <i class="<?= $iconClass ?>"></i>
                                </div>
                                <div class="document-overlay">
                                    <button class="btn btn-sm btn-light"
                                        onclick="previewDocument('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-eye"></i> Preview
                                    </button>
                                    <button class="btn btn-sm btn-outline-light"
                                        onclick="downloadDocument('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-download"></i> Download
                                    </button>
                                </div>
                                <?php if ($doc['priority'] === 'high'): ?>
                                    <div class="priority-badge high">
                                        <i class="fas fa-exclamation-triangle"></i> High Priority
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="document-info">
                                <h6><?= esc($doc['document_name']) ?></h6>
                                <p class="owner-name"><?= esc($doc['owner_name']) ?></p>
                                <p class="property-address"><i class="fas fa-map-marker-alt"></i>
                                    <?= esc($doc['property_address']) ?></p>
                                <div class="document-meta">
                                    <span class="badge bg-info"><?= esc($doc['document_type']) ?></span>
                                    <span class="file-size"><?= esc($doc['file_size']) ?></span>
                                    <span class="upload-date"><?= esc($doc['uploaded_at']) ?></span>
                                </div>
                                <div class="document-status">
                                    <?php
                                    $statusClass = 'bg-warning';
                                    if ($doc['status'] === 'verified')
                                        $statusClass = 'bg-success';
                                    elseif ($doc['status'] === 'rejected')
                                        $statusClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $statusClass ?>"><?= esc(ucfirst($doc['status'])) ?></span>
                                </div>
                            </div>
                            <div class="document-actions">
                                <?php if ($doc['status'] === 'pending'): ?>
                                    <button class="btn btn-sm btn-success" onclick="verifyDocument('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-check"></i> Verify
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="rejectDocument('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning"
                                        onclick="requestRevision('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-edit"></i> Request Revision
                                    </button>
                                <?php elseif ($doc['status'] === 'verified'): ?>
                                    <button class="btn btn-sm btn-outline-success" disabled>
                                        <i class="fas fa-check-circle"></i> Verified
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="viewVerificationDetails('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-eye"></i> Details
                                    </button>
                                <?php elseif ($doc['status'] === 'rejected'): ?>
                                    <button class="btn btn-sm btn-outline-danger" disabled>
                                        <i class="fas fa-times-circle"></i> Rejected
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="viewRejectionReason('<?= esc($doc['id']) ?>')">
                                        <i class="fas fa-comment"></i> Reason
                                    </button>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-outline-info"
                                    onclick="viewDocumentHistory('<?= esc($doc['id']) ?>')">
                                    <i class="fas fa-history"></i> History
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Assessments Section -->
            <section id="assessments-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="openModal('newAssessmentModal')">
                            <i class="fas fa-plus me-2"></i>Create Assessment
                        </button>
                        <button class="btn btn-outline-secondary" onclick="exportAssessments()">
                            <i class="fas fa-download me-2"></i>Export
                        </button>
                    </div>
                </div>

                <!-- Assessment Summary Cards -->
                <div class="assessment-summary">
                    <div class="summary-card">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="summary-content">
                            <h4><?= esc(is_array($assessments) ? count($assessments) : ($assessments ?? 0)) ?></h4>
                            <p>Total Assessments</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="summary-content">
                            <h4><?= esc($stats['completed_assessments'] ?? 0) ?></h4>
                            <p>Completed</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon bg-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="summary-content">
                            <h4><?= esc($stats['pending_assessments'] ?? 0) ?></h4>
                            <p>Pending</p>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon bg-info">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="summary-content">
                            <h4><?= esc($stats['avg_assessment_time'] ?? '2.5') ?> days</h4>
                            <p>Avg. Completion Time</p>
                        </div>
                    </div>
                </div>

                <!-- Assessment Filters -->
                <div class="filters-container">
                    <div class="filter-group">
                        <label>Status:</label>
                        <select class="form-select">
                            <option value="">All Status</option>
                            <option value="draft">Draft</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="approved">Approved</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Property Type:</label>
                        <select class="form-select">
                            <option value="">All Types</option>
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                            <option value="industrial">Industrial</option>
                            <option value="agricultural">Agricultural</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date Range:</label>
                        <input type="date" class="form-control">
                    </div>
                </div>

                <div class="assessments-table">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Assessment Code</th>
                                    <th>Property Details</th>
                                    <th>Owner</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th>Progress</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($assessments)): ?>
                                    <?php foreach ($assessments as $asmt): ?>
                                        <tr>
                                            <td>
                                                <div class="assessment-code">
                                                    <strong><?= esc($asmt['assessment_code'] ?? '-') ?></strong>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="property-info">
                                                    <div class="property-name"><?= esc($asmt['property'] ?? '-') ?></div>
                                                    <div class="property-type text-muted">
                                                        <?= esc($asmt['property_type'] ?? '-') ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="owner-info">
                                                    <div class="owner-name"><?= esc($asmt['owner_name'] ?? '-') ?></div>
                                                    <div class="owner-contact text-muted">
                                                        <?= esc($asmt['owner_phone'] ?? '-') ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = 'bg-warning';
                                                if ($asmt['status'] === 'completed')
                                                    $statusClass = 'bg-success';
                                                elseif ($asmt['status'] === 'approved')
                                                    $statusClass = 'bg-primary';
                                                elseif ($asmt['status'] === 'draft')
                                                    $statusClass = 'bg-secondary';
                                                ?>
                                                <span
                                                    class="badge <?= $statusClass ?>"><?= esc($asmt['status'] ?? '-') ?></span>
                                            </td>
                                            <td><?= esc($asmt['date'] ?? '-') ?></td>
                                            <td>
                                                <div class="progress-container">
                                                    <div class="progress">
                                                        <div class="progress-bar"
                                                            style="width: <?= esc($asmt['progress'] ?? 0) ?>%">
                                                        </div>
                                                    </div>
                                                    <span class="progress-text"><?= esc($asmt['progress'] ?? 0) ?>%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                        onclick="viewAssessment('<?= esc($asmt['assessment_code'] ?? '') ?>')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-success"
                                                        onclick="editAssessment('<?= esc($asmt['assessment_code'] ?? '') ?>')">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-info"
                                                        onclick="downloadAssessment('<?= esc($asmt['assessment_code'] ?? '') ?>')">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-balance-scale fa-3x text-muted mb-3"></i>
                                                <h5>No Assessments Found</h5>
                                                <p class="text-muted">You haven't created any assessments yet.</p>
                                                <button class="btn btn-primary" onclick="openModal('newAssessmentModal')">
                                                    <i class="fas fa-plus me-2"></i>Create Assessment
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <!-- Notifications Section -->
            <section id="notifications-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="markAllAsRead()">
                            <i class="fas fa-check-double me-2"></i>Mark All Read
                        </button>
                        <div class="search-box">
                            <input type="text" placeholder="Search notifications..." class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
                <ul class="list-group">
                    <?php if (!empty($notifications)): ?>
                        <?php foreach ($notifications as $notif): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= esc($notif['message'] ?? '-') ?>
                                <span class="badge bg-primary rounded-pill"><?= esc($notif['created_at'] ?? '') ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center">No notifications.</li>
                    <?php endif; ?>
                </ul>
            </section>
        </main>
    </div>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <div class="mobile-nav-menu">
            <a href="#" class="mobile-nav-item active" onclick="showSection('dashboard-section')">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="mobile-nav-item" onclick="showSection('services-section')">
                <i class="fas fa-list-alt"></i>
                <span>Services</span>
            </a>
            <a href="#" class="mobile-nav-item" onclick="showSection('transactions-section')">
                <i class="fas fa-exchange-alt"></i>
                <span>Transactions</span>
            </a>
            <a href="#" class="mobile-nav-item" onclick="showSection('appointments-section')">
                <i class="fas fa-calendar-check"></i>
                <span>Appointments</span>
            </a>
        </div>
    </nav>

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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Define base URL for JavaScript use
        const baseUrl = '<?= base_url() ?>';
        let currentTransactionId = null;
        let currentPage = 1;
        let currentFilters = {};

        // Transaction API Functions
        function loadTransactions(page = 1, filters = {}) {
            showLoading();

            const params = {
                page: page,
                limit: 10,
                ...filters
            };

            console.log('Loading transactions with params:', params);

            $.ajax({
                url: `${baseUrl}api/transactions`,
                method: 'GET',
                data: params,
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    console.log('Transaction API response:', response);
                    if (response.success) {
                        displayTransactions(response.data);
                        updatePagination(response.pagination);
                        updateTransactionStats(response.stats);
                    } else {
                        console.error('API Error:', response.message);
                        showAdvancedNotification('Error', response.message || 'Failed to load transactions', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', { xhr, status, error });
                    console.error('Response Text:', xhr.responseText);
                    showAdvancedNotification('Error', 'Failed to load transactions', 'error');
                },
                complete: function () {
                    hideLoading();
                }
            });
        }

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
                            <div class="owner-name">${transaction.owner_name || transaction.requestor_name || '-'}</div>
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

        function updatePagination(pagination) {
            const paginationContainer = document.getElementById('pagination');

            if (pagination.total_pages <= 1) {
                paginationContainer.innerHTML = '';
                return;
            }

            let paginationHTML = '';

            // Previous button
            if (pagination.current_page > 1) {
                paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadTransactions(${pagination.current_page - 1}, currentFilters)">Previous</a></li>`;
            }

            // Page numbers
            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === pagination.current_page) {
                    paginationHTML += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
                } else {
                    paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadTransactions(${i}, currentFilters)">${i}</a></li>`;
                }
            }

            // Next button
            if (pagination.current_page < pagination.total_pages) {
                paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadTransactions(${pagination.current_page + 1}, currentFilters)">Next</a></li>`;
            }

            paginationContainer.innerHTML = paginationHTML;
        }

        function updateTransactionStats(stats) {
            $('#pendingCount').text(stats.pending || 0);
            $('#processingCount').text(stats.processing || 0);
            $('#completedCount').text(stats.completed || 0);
            $('#urgentCount').text(stats.urgent || 0);
        }

        // Load transaction statistics
        function loadTransactionStats() {
            $.ajax({
                url: `${baseUrl}api/transactions/stats`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        updateTransactionStats(response.data);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading transaction stats:', error);
                }
            });
        }

        // Load pending transactions
        function loadPendingTransactions() {
            $.ajax({
                url: `${baseUrl}api/transactions/pending`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        displayPendingTransactions(response.data);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading pending transactions:', error);
                }
            });
        }

        function displayPendingTransactions(transactions) {
            // Display pending transactions in a separate section if needed
            console.log('Pending transactions:', transactions);
        }

        // Create new transaction
        function createTransaction(transactionData) {
            $.ajax({
                url: `${baseUrl}api/transactions/create`,
                method: 'POST',
                data: transactionData,
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', 'Transaction created successfully', 'success');
                        loadTransactions(); // Reload transactions
                        $('#newTransactionModal').modal('hide');
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to create transaction', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error creating transaction:', error);
                    showAdvancedNotification('Error', 'Failed to create transaction', 'error');
                }
            });
        }

        // Assign transaction to assessor
        function assignTransaction(transactionId, assessorId) {
            $.ajax({
                url: `${baseUrl}api/transactions/assign`,
                method: 'POST',
                data: {
                    transaction_id: transactionId,
                    assessor_id: assessorId
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', 'Transaction assigned successfully', 'success');
                        loadTransactions(); // Reload transactions
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to assign transaction', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error assigning transaction:', error);
                    showAdvancedNotification('Error', 'Failed to assign transaction', 'error');
                }
            });
        }

        // Bulk update transaction status
        function bulkUpdateTransactionStatus(transactionIds, status, remarks) {
            $.ajax({
                url: `${baseUrl}api/transactions/bulk-update`,
                method: 'POST',
                data: {
                    transaction_ids: transactionIds,
                    status: status,
                    remarks: remarks
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', `${response.data.updated_count} transactions updated successfully`, 'success');
                        loadTransactions(); // Reload transactions
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to update transactions', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error bulk updating transactions:', error);
                    showAdvancedNotification('Error', 'Failed to update transactions', 'error');
                }
            });
        }

        // Export transactions
        function exportTransactions(format = 'excel') {
            const params = {
                format: format,
                ...currentFilters
            };

            $.ajax({
                url: `${baseUrl}api/transactions/export`,
                method: 'GET',
                data: params,
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        // Create download link
                        const link = document.createElement('a');
                        link.href = response.data.download_url;
                        link.download = response.data.filename;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);

                        showAdvancedNotification('Success', 'Export completed successfully', 'success');
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to export transactions', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error exporting transactions:', error);
                    showAdvancedNotification('Error', 'Failed to export transactions', 'error');
                }
            });
        }

        // Initialize transaction section
        function initializeTransactionSection() {
            // Load initial data
            loadTransactions();
            loadTransactionStats();
            loadTransactionTypes();
            loadTransactionPriorities();

            // Set up event listeners
            $('#transactionSearch').on('keyup', function () {
                searchTransactions();
            });

            $('#statusFilter, #priorityFilter, #typeFilter').on('change', function () {
                filterTransactions();
            });
        }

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

        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString();
        }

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

        function hideLoading() {
            // Loading state is replaced by actual data
        }

        // Appointment API Functions
        function loadAppointments(page = 1, filters = {}) {
            showAppointmentLoading();

            const params = {
                page: page,
                limit: 10,
                ...filters
            };

            $.ajax({
                url: `${baseUrl}api/appointments`,
                method: 'GET',
                data: params,
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        displayAppointments(response.data);
                        updateAppointmentStats(response.stats);
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to load appointments', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading appointments:', error);
                    showAdvancedNotification('Error', 'Failed to load appointments', 'error');
                },
                complete: function () {
                    hideAppointmentLoading();
                }
            });
        }

        function displayAppointments(appointments) {
            const container = document.getElementById('appointmentsList');

            if (!appointments || appointments.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                        <h5>No Appointments Found</h5>
                        <p class="text-muted">You don't have any scheduled appointments at the moment.</p>
                        <button class="btn btn-primary" onclick="openModal('newAppointmentModal')">
                            <i class="fas fa-plus me-2"></i>Schedule Appointment
                        </button>
                    </div>
                `;
                return;
            }

            container.innerHTML = appointments.map(appointment => `
                <div class="appointment-card">
                    <div class="appointment-time">
                        <div class="time-slot">
                            <i class="fas fa-clock"></i>
                            <span>${formatTime(appointment.appointment_time)}</span>
                        </div>
                        <div class="date-info">
                            <span class="day">${formatDay(appointment.appointment_date)}</span>
                            <span class="month">${formatMonth(appointment.appointment_date)}</span>
                        </div>
                    </div>
                    <div class="appointment-details">
                        <div class="appointment-header">
                            <h5>${appointment.owner_name || 'Property Owner'}</h5>
                            <span class="badge bg-info">${appointment.purpose || 'Assessment'}</span>
                        </div>
                        <div class="appointment-info">
                            <p><i class="fas fa-map-marker-alt"></i> ${appointment.property_address || 'Property Address'}</p>
                            <p><i class="fas fa-phone"></i> ${appointment.owner_phone || 'Contact Number'}</p>
                        </div>
                        <div class="appointment-status">
                            ${getAppointmentStatusBadge(appointment.status)}
                        </div>
                    </div>
                    <div class="appointment-actions">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment('${appointment.id}')">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-success" onclick="confirmAppointment('${appointment.id}')">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="cancelAppointment('${appointment.id}')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function updateAppointmentStats(stats) {
            // Update appointment statistics if needed
            console.log('Appointment stats updated:', stats);
        }

        function getAppointmentStatusBadge(status) {
            const badges = {
                'scheduled': 'bg-warning',
                'confirmed': 'bg-success',
                'completed': 'bg-primary',
                'cancelled': 'bg-danger'
            };

            const badgeClass = badges[status] || 'bg-secondary';
            return `<span class="badge ${badgeClass}">${status ? status.charAt(0).toUpperCase() + status.slice(1) : '-'}</span>`;
        }

        function formatTime(timeString) {
            if (!timeString) return '-';
            return new Date(`2000-01-01T${timeString}`).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }

        function formatDay(dateString) {
            if (!dateString) return '-';
            return new Date(dateString).getDate();
        }

        function formatMonth(dateString) {
            if (!dateString) return '-';
            return new Date(dateString).toLocaleDateString('en-US', { month: 'short' });
        }

        function showAppointmentLoading() {
            const container = document.getElementById('appointmentsList');
            container.innerHTML = `
                <div class="loading-spinner text-center py-4">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Loading appointments...</p>
                </div>
            `;
        }

        function hideAppointmentLoading() {
            // Loading state is replaced by actual data
        }

        function viewAppointment(appointmentId) {
            $.ajax({
                url: `${baseUrl}api/appointments/${appointmentId}`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        displayAppointmentDetails(response.data.appointment);
                        currentAppointmentId = appointmentId;
                        const modal = new bootstrap.Modal(document.getElementById('appointmentDetailModal'));
                        modal.show();
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to load appointment details', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading appointment details:', error);
                    showAdvancedNotification('Error', 'Failed to load appointment details', 'error');
                }
            });
        }

        function displayAppointmentDetails(appointment) {
            const content = document.getElementById('appointmentDetailContent');

            content.innerHTML = `
                <div class="appointment-details">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Appointment Information</h6>
                            <table class="table table-sm">
                                <tr><td><strong>Date:</strong></td><td>${formatDate(appointment.appointment_date)}</td></tr>
                                <tr><td><strong>Time:</strong></td><td>${formatTime(appointment.appointment_time)}</td></tr>
                                <tr><td><strong>Purpose:</strong></td><td>${appointment.purpose || 'N/A'}</td></tr>
                                <tr><td><strong>Status:</strong></td><td>${getAppointmentStatusBadge(appointment.status)}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Owner Information</h6>
                            <table class="table table-sm">
                                <tr><td><strong>Name:</strong></td><td>${appointment.owner_name || 'N/A'}</td></tr>
                                <tr><td><strong>Phone:</strong></td><td>${appointment.owner_phone || 'N/A'}</td></tr>
                                <tr><td><strong>Email:</strong></td><td>${appointment.owner_email || 'N/A'}</td></tr>
                                <tr><td><strong>Address:</strong></td><td>${appointment.property_address || 'N/A'}</td></tr>
                            </table>
                        </div>
                    </div>
                    ${appointment.remarks ? `
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Remarks</h6>
                            <p class="text-muted">${appointment.remarks}</p>
                        </div>
                    </div>
                    ` : ''}
                </div>
            `;
        }

        function confirmAppointment(appointmentId) {
            $.ajax({
                url: `${baseUrl}api/appointments/update-status`,
                method: 'POST',
                data: {
                    appointment_id: appointmentId,
                    status: 'confirmed',
                    remarks: 'Appointment confirmed by assessor'
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', 'Appointment confirmed successfully', 'success');
                        loadAppointments();
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to confirm appointment', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error confirming appointment:', error);
                    showAdvancedNotification('Error', 'Failed to confirm appointment', 'error');
                }
            });
        }

        function cancelAppointment(appointmentId) {
            const reason = prompt('Please provide a reason for cancellation:');
            if (!reason) return;

            $.ajax({
                url: `${baseUrl}api/appointments/update-status`,
                method: 'POST',
                data: {
                    appointment_id: appointmentId,
                    status: 'cancelled',
                    remarks: reason
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', 'Appointment cancelled successfully', 'success');
                        loadAppointments();
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to cancel appointment', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error cancelling appointment:', error);
                    showAdvancedNotification('Error', 'Failed to cancel appointment', 'error');
                }
            });
        }

        function viewTransaction(transactionId) {
            $.ajax({
                url: `${baseUrl}api/transactions/${transactionId}`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        displayTransactionDetails(response.data.transaction);
                        currentTransactionId = transactionId;
                        const modal = new bootstrap.Modal(document.getElementById('transactionDetailModal'));
                        modal.show();
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to load transaction details', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading transaction details:', error);
                    showAdvancedNotification('Error', 'Failed to load transaction details', 'error');
                }
            });
        }

        function displayTransactionDetails(transaction) {
            const content = document.getElementById('transactionDetailContent');

            content.innerHTML = `
                <div class="transaction-details">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Transaction Information</h6>
                            <table class="table table-sm">
                                <tr><td><strong>Code:</strong></td><td>${transaction.transaction_code || 'N/A'}</td></tr>
                                <tr><td><strong>Type:</strong></td><td>${transaction.transaction_type || 'N/A'}</td></tr>
                                <tr><td><strong>Status:</strong></td><td>${getStatusBadge(transaction.status)}</td></tr>
                                <tr><td><strong>Priority:</strong></td><td>${getPriorityBadge(transaction.priority)}</td></tr>
                                <tr><td><strong>Created:</strong></td><td>${formatDate(transaction.created_at)}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Property Information</h6>
                            <table class="table table-sm">
                                <tr><td><strong>Owner:</strong></td><td>${transaction.owner_name || 'N/A'}</td></tr>
                                <tr><td><strong>Tax Declaration:</strong></td><td>${transaction.tax_declaration_nos || 'N/A'}</td></tr>
                                <tr><td><strong>Title Number:</strong></td><td>${transaction.title_number || 'N/A'}</td></tr>
                                <tr><td><strong>Location:</strong></td><td>${transaction.location || transaction.street || 'N/A'}</td></tr>
                                <tr><td><strong>Barangay:</strong></td><td>${transaction.barangay || 'N/A'}</td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Requestor Information</h6>
                            <table class="table table-sm">
                                <tr><td><strong>Name:</strong></td><td>${transaction.requestor_name || 'N/A'}</td></tr>
                                <tr><td><strong>Address:</strong></td><td>${transaction.requestor_address || 'N/A'}</td></tr>
                                <tr><td><strong>Contact:</strong></td><td>${transaction.contact_number || 'N/A'}</td></tr>
                                <tr><td><strong>Email:</strong></td><td>${transaction.email_address || 'N/A'}</td></tr>
                                <tr><td><strong>Purpose:</strong></td><td>${transaction.purpose || 'N/A'}</td></tr>
                            </table>
                        </div>
                    </div>
                    ${transaction.remarks ? `
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Remarks</h6>
                            <p class="text-muted">${transaction.remarks}</p>
                        </div>
                    </div>
                    ` : ''}
                </div>
            `;
        }

        function updateTransactionStatus(transactionId) {
            currentTransactionId = transactionId;
            const modal = new bootstrap.Modal(document.getElementById('transactionStatusModal'));
            modal.show();
        }

        function updateTransactionStatus(transactionId, status) {
            const remarks = prompt('Enter remarks (optional):');

            $.ajax({
                url: `${baseUrl}api/transactions/update-status`,
                method: 'POST',
                data: {
                    transaction_id: transactionId,
                    status: status,
                    remarks: remarks
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', 'Transaction status updated successfully', 'success');
                        loadTransactions(currentPage, currentFilters);
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to update transaction status', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error updating transaction status:', error);
                    showAdvancedNotification('Error', 'Failed to update transaction status', 'error');
                }
            });
        }

        function submitTransactionUpdate() {
            if (!currentTransactionId) {
                showAdvancedNotification('Error', 'No transaction selected', 'error');
                return;
            }

            const status = document.getElementById('statusSelect').value;
            const priority = document.getElementById('prioritySelect').value;
            const remarks = document.getElementById('remarksText').value;

            if (!status) {
                showAdvancedNotification('Error', 'Please select a status', 'error');
                return;
            }

            $.ajax({
                url: `${baseUrl}api/transactions/update-status`,
                method: 'POST',
                data: {
                    transaction_id: currentTransactionId,
                    status: status,
                    remarks: remarks
                },
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        showAdvancedNotification('Success', 'Transaction updated successfully', 'success');
                        bootstrap.Modal.getInstance(document.getElementById('transactionStatusModal')).hide();
                        loadTransactions(currentPage, currentFilters);
                    } else {
                        showAdvancedNotification('Error', response.message || 'Failed to update transaction', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error updating transaction:', error);
                    showAdvancedNotification('Error', 'Failed to update transaction', 'error');
                }
            });
        }

        // Transaction Filter Functions
        function filterTransactions() {
            const status = $('#statusFilter').val();
            const priority = $('#priorityFilter').val();
            const type = $('#typeFilter').val();

            currentFilters = {};
            if (status) currentFilters.status = status;
            if (priority) currentFilters.priority = priority;
            if (type) currentFilters.type = type;

            currentPage = 1;
            loadTransactions(currentPage, currentFilters);
        }

        function resetFilters() {
            $('#statusFilter').val('');
            $('#priorityFilter').val('');
            $('#typeFilter').val('');
            currentFilters = {};
            currentPage = 1;
            loadTransactions(currentPage, currentFilters);
        }

        function searchTransactions() {
            const searchTerm = $('#transactionSearch').val();
            currentFilters.search = searchTerm;
            currentPage = 1;
            loadTransactions(currentPage, currentFilters);
        }

        // Load transaction types and priorities for filters
        function loadTransactionTypes() {
            $.ajax({
                url: `${baseUrl}api/transactions/types`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        populateTypeFilter(response.data);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading transaction types:', error);
                }
            });
        }

        function loadTransactionPriorities() {
            $.ajax({
                url: `${baseUrl}api/transactions/priorities`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    if (response.success) {
                        populatePriorityFilter(response.data);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error loading transaction priorities:', error);
                }
            });
        }

        function populateTypeFilter(types) {
            const typeFilter = $('#typeFilter');
            typeFilter.find('option:not(:first)').remove();

            types.forEach(type => {
                typeFilter.append(`<option value="${type.value}">${type.label}</option>`);
            });
        }

        function populatePriorityFilter(priorities) {
            const priorityFilter = $('#priorityFilter');
            priorityFilter.find('option:not(:first)').remove();

            priorities.forEach(priority => {
                priorityFilter.append(`<option value="${priority.value}">${priority.label}</option>`);
            });
        }

        // City Assessor Office Functions
        function startTransaction(serviceCode) {
            showAdvancedNotification('Start Transaction', `Starting transaction for service: ${serviceCode}`, 'info');
            // Redirect to transaction form or open modal
            setTimeout(() => {
                window.location.href = `${baseUrl}transactions/new?service=${serviceCode}`;
            }, 1000);
        }

        function viewServiceDetails(serviceCode) {
            showAdvancedNotification('Service Details', `Viewing details for service: ${serviceCode}`, 'info');
            // Open service details modal
        }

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

            // Update navigation
            document.querySelectorAll('.nav-link, .mobile-nav-item').forEach(link => {
                link.classList.remove('active');
            });

            document.querySelectorAll(`[onclick="showSection('${sectionName}')"]`).forEach(link => {
                link.classList.add('active');
            });

            // Load transactions when transactions section is shown
            if (sectionName === 'transactions-section') {
                initializeTransactionSection();
            }

            // Load appointments when appointments section is shown
            if (sectionName === 'appointments-section') {
                loadAppointments();
            }
        }

        function showAdvancedNotification(title, message, type = 'info', duration = 5000) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <strong style="color: #333;">${title}</strong>
                    <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; margin-left: auto;">&times;</button>
                </div>
                <p style="margin: 0; color: #666;">${message}</p>
            `;

            const container = document.getElementById('notificationCenter');
            container.appendChild(notification);

            // Show notification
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
                }, 300);
            }, duration);
        }

        // Initialize clock
        function updateHeaderClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour12: true,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const dateString = now.toLocaleDateString('en-US', {
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });

        }

        // Tax Mapping Function
        function openTaxMapping() {
            window.location.href = baseUrl + 'enhanced-tax-mapping';
        }

        // Initialize
        setInterval(updateHeaderClock, 1000);
        updateHeaderClock();

        // Data Management
        function refreshTransactions() {
            // Implement logic to refresh transactions
            console.log('Refreshing transactions...');
        }

        function startAutoRefresh() {
            // Implement logic to start auto-refresh
            console.log('Starting auto-refresh...');
        }

        // Test API connectivity
        function testAPI() {
            $.ajax({
                url: `${baseUrl}api/transactions/test`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    console.log('API Test Response:', response);
                    if (response.success) {
                        showAdvancedNotification('Success', 'API is working! Session: ' + JSON.stringify(response.session), 'success');
                    } else {
                        showAdvancedNotification('Error', 'API Test Failed: ' + response.message, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('API Test Error:', { xhr, status, error });
                    showAdvancedNotification('Error', 'API Test Failed: ' + error, 'error');
                }
            });
        }

        // Form Submissions
        function submitNewTransaction() {
            // Handle new transaction form submission
            console.log('New transaction submitted');
        }

        function assignTransactionToAssessor() {
            // Handle assignment form submission
            console.log('Transaction assigned to assessor');
        }

        function handleBulkOperations() {
            // Handle bulk update form submission
            console.log('Bulk operations submitted');
        }

        function handleExport() {
            // Handle export requests
            console.log('Export requested');
        }

        // ========== PROPERTY OWNERS DASHBOARD LOGIC ==========
        let propertyOwnersData = [];

        function fetchPropertyOwners() {
            document.getElementById('ownersLoadingState').style.display = 'block';
            document.getElementById('ownersEmptyState').style.display = 'none';
            const grid = document.getElementById('propertyOwnersGrid');
            grid.innerHTML = '';
            fetch('<?= base_url('assessor/property-owners') ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success && Array.isArray(data.data)) {
                        propertyOwnersData = data.data;
                        renderPropertyOwners(propertyOwnersData);
                    } else {
                        propertyOwnersData = [];
                        renderPropertyOwners([]);
                    }
                })
                .catch(() => {
                    propertyOwnersData = [];
                    renderPropertyOwners([]);
                });
        }

        function renderPropertyOwners(owners) {
            const grid = document.getElementById('propertyOwnersGrid');
            grid.innerHTML = '';
            document.getElementById('ownersLoadingState').style.display = 'none';
            if (!owners.length) {
                document.getElementById('ownersEmptyState').style.display = 'block';
                updateOwnerSummaryCards([]);
                return;
            }
            document.getElementById('ownersEmptyState').style.display = 'none';
            owners.forEach(owner => {
                const card = document.createElement('div');
                card.className = 'owner-card';
                card.innerHTML = `
                    <div class="owner-header">
                        <div class="owner-avatar">${getOwnerAvatar(owner)}</div>
                        <div class="owner-status status-${owner.status || 'active'}">${capitalize(owner.status || 'Active')}</div>
                    </div>
                    <div class="owner-info">
                        <h5 class="owner-name">${escapeHtml(owner.firstname + ' ' + owner.lastname)}</h5>
                        <p class="owner-email">${escapeHtml(owner.email)}</p>
                        <p class="owner-phone">${escapeHtml(owner.phone || '')}</p>
                    </div>
                    <div class="owner-stats">
                        <div class="stat-item">
                            <span class="stat-label">Properties</span>
                            <span class="stat-value">${owner.total_properties || 0}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Transactions</span>
                            <span class="stat-value">${owner.total_transactions || 0}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Appointments</span>
                            <span class="stat-value">${owner.total_appointments || 0}</span>
                        </div>
                    </div>
                    <div class="owner-actions">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewOwnerDetails(${owner.id})">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button class="btn btn-sm btn-outline-info" onclick="viewOwnerProperties(${owner.id})">
                            <i class="fas fa-building"></i> Properties
                        </button>
                        <button class="btn btn-sm btn-outline-success" onclick="contactOwner(${owner.id})">
                            <i class="fas fa-phone"></i> Contact
                        </button>
                    </div>
                `;
                grid.appendChild(card);
            });
            updateOwnerSummaryCards(owners);
        }

        function updateOwnerSummaryCards(owners) {
            document.getElementById('totalOwnersCount').textContent = owners.length;
            let pending = 0, upcoming = 0, totalProps = 0;
            owners.forEach(o => {
                pending += parseInt(o.pending_transactions || 0);
                upcoming += parseInt(o.pending_appointments || 0);
                totalProps += parseInt(o.total_properties || 0);
            });
            document.getElementById('pendingTransactionsCount').textContent = pending;
            document.getElementById('upcomingAppointmentsCount').textContent = upcoming;
            document.getElementById('totalPropertiesCount').textContent = totalProps;
        }

        function filterPropertyOwners() {
            const search = document.getElementById('ownerSearchInput').value.toLowerCase();
            const activity = document.getElementById('activityFilter').value;
            const type = document.getElementById('transactionTypeFilter').value;
            const priority = document.getElementById('priorityFilter').value;
            let filtered = propertyOwnersData.filter(owner => {
                let matches = true;
                if (search) {
                    matches = (
                        (owner.firstname + ' ' + owner.lastname).toLowerCase().includes(search) ||
                        (owner.email || '').toLowerCase().includes(search) ||
                        (owner.phone || '').toLowerCase().includes(search)
                    );
                }
                if (matches && activity) {
                    if (activity === 'active') matches = (owner.last_transaction_date || owner.last_appointment_date);
                    if (activity === 'pending') matches = (owner.pending_transactions > 0 || owner.pending_appointments > 0);
                    if (activity === 'overdue') matches = (owner.overdue_count > 0);
                }
                // Transaction type and priority filters can be implemented if backend provides these fields
                return matches;
            });
            renderPropertyOwners(filtered);
        }

        function clearOwnerFilters() {
            document.getElementById('ownerSearchInput').value = '';
            document.getElementById('activityFilter').value = '';
            document.getElementById('transactionTypeFilter').value = '';
            document.getElementById('priorityFilter').value = '';
            renderPropertyOwners(propertyOwnersData);
        }

        function refreshPropertyOwners() {
            fetchPropertyOwners();
        }

        function getOwnerAvatar(owner) {
            if (owner.firstname && owner.lastname) {
                return (owner.firstname[0] + owner.lastname[0]).toUpperCase();
            }
            return 'PO';
        }
        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text || '';
            return div.innerHTML;
        }

        // View owner details (AJAX modal or panel)
        function viewOwnerDetails(ownerId) {
            showAdvancedNotification('Loading...', 'Fetching owner details...', 'info', 1200);
            fetch(`<?= base_url('assessor/property-owner/') ?>${ownerId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.data) {
                        // You can implement a modal or side panel to show owner details
                        showAdvancedNotification('Owner Details', JSON.stringify(data.data, null, 2), 'info', 6000);
                    } else {
                        showAdvancedNotification('Error', 'Failed to load owner details', 'error');
                    }
                })
                .catch(() => {
                    showAdvancedNotification('Error', 'Failed to load owner details', 'error');
                });
        }
        function viewOwnerProperties(ownerId) {
            showAdvancedNotification('Properties', 'Feature coming soon!', 'info');
        }
        function contactOwner(ownerId) {
            showAdvancedNotification('Contact', 'Feature coming soon!', 'info');
        }

        document.addEventListener('DOMContentLoaded', function () {
            fetchPropertyOwners();
        });
    </script>
    <script src="<?= base_url('public/asset/js/assessor.js') ?>"></script>
    <script src="<?= base_url('public/asset/js/transaction-api.js') ?>"></script>
</body>

</html>