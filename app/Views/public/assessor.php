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

    <style>
        .clickable-row:hover {
            background-color: #f8f9fa !important;
        }

        .transaction-details-row {
            background-color: #f8f9fa;
        }

        .transaction-details-row .card {
            border: none;
            box-shadow: none;
        }

        .transaction-details-row .card-body {
            padding: 1rem;
        }

        .transaction-details-row h6 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .transaction-details-row .table-sm td {
            padding: 0.25rem 0.5rem;
            border: none;
            font-size: 0.875rem;
        }

        /* Global Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }

        .loading-overlay.show {
            display: flex;
        }

        .loading-content {
            background: white;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 300px;
            width: 90%;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #003366;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .loading-subtext {
            color: #666;
            font-size: 14px;
            line-height: 1.4;
        }
    </style>

</head>

<body>
    <div class="notification-center" id="notificationCenter"></div>

    <!-- Global Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-text">Loading...</div>
            <div class="loading-subtext">Please wait while we process your request.</div>
        </div>
    </div>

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
                <h2></i> iAssess</h2>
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
                        <button class="btn btn-primary" onclick="refreshDashboard()" title="Refresh Dashboard">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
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
                        <div class="metric-value" id="pendingAssessments">
                            <?= esc($stats['pending_assessments'] ?? 32) ?>
                        </div>
                        <div class="metric-change text-warning" id="pendingChange">+5.3%</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Completed Today</h3>
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div class="metric-value" id="completedToday"><?= esc($stats['completed_today'] ?? 7) ?></div>
                        <div class="metric-change text-success" id="completedChange">+12.1%</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Document Reviews</h3>
                            <i class="fas fa-file-alt text-info"></i>
                        </div>
                        <div class="metric-value" id="documentReviews"><?= esc($stats['document_reviews'] ?? 15) ?>
                        </div>
                        <div class="metric-change text-info" id="documentsChange">+2.8%</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-header">
                            <h3>Avg. Processing Time</h3>
                            <i class="fas fa-stopwatch text-primary"></i>
                        </div>
                        <div class="metric-value" id="processingTime">2d:15h</div>
                        <div class="metric-change text-success" id="processingChange">-8.5%</div>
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
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-exchange-alt"></i>
                        Active Transactions
                    </div>
                    <div class="section-actions">
                        <div class="search-box">
                            <input type="text" id="transactionSearch" placeholder="Search transactions..."
                                class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                        <select class="form-select" id="statusFilter" style="width: 150px;">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="form-select" id="priorityFilter" style="width: 150px;">
                            <option value="">All Priority</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                        <select class="form-select" id="transactionTypeFilter" style="width: 180px;">
                            <option value="">All Transaction Types</option>
                            <option value="guest">Guest Applications</option>
                            <option value="logged_in">User Transactions</option>
                        </select>
                        <select class="form-select" id="assignedToFilter" style="width: 180px;">
                            <option value="">All Assessors</option>
                            <option value="unassigned">Unassigned</option>
                            <option value="mine">Assigned to Me</option>
                        </select>
                        <button class="btn btn-primary" onclick="refreshTransactions()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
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
                    <div class="loading-spinner text-center" id="transactionsLoading" style="display: none;">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p>Loading transactions...</p>
                    </div>

                    <div class="transactions-table-container" id="transactionsTable">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Property Owner</th>
                                    <th>Transaction Type</th>
                                    <th>Sub Transaction</th>
                                    <th>Source</th>
                                    <th>Assigned To</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="transactionsTableBody">
                                <!-- Transactions will be loaded here via JavaScript -->
                            </tbody>
                        </table>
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

                <!-- Pagination -->
                <nav aria-label="Transactions pagination" id="transactionsPagination" style="display: none;">
                    <ul class="pagination justify-content-center">
                        <!-- Pagination will be generated dynamically -->
                    </ul>
                </nav>
            </section>

            <!-- Property Owners Section -->
            <section id="property-owners-section" class="content-section">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-users me-2"></i>
                        Property Owners
                    </div>
                    <div class="section-actions d-flex align-items-center gap-2">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="ownersSearch" class="form-control"
                                placeholder="Search owners by name or email">
                        </div>
                        <select id="ownersStatusFilter" class="form-select">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <input type="text" id="ownersBarangayFilter" class="form-control"
                            placeholder="Filter by Barangay">
                        <div class="btn-group" role="group">
                            <button id="ownersListBtn" class="btn btn-outline-secondary"><i
                                    class="fas fa-list"></i></button>
                            <button id="ownersGridBtn" class="btn btn-outline-secondary active"><i
                                    class="fas fa-th"></i></button>
                        </div>
                        <button id="addOwnerBtn" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Add
                            Owner</button>
                    </div>
                </div>

                <div id="addOwnerForm" class="card mb-3" style="display: none;">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-3"><input type="text" id="newOwnerFirstname" class="form-control"
                                    placeholder="First name"></div>
                            <div class="col-md-3"><input type="text" id="newOwnerLastname" class="form-control"
                                    placeholder="Last name"></div>
                            <div class="col-md-3"><input type="email" id="newOwnerEmail" class="form-control"
                                    placeholder="Email"></div>
                            <div class="col-md-2"><input type="text" id="newOwnerPhone" class="form-control"
                                    placeholder="Phone"></div>
                            <div class="col-md-1 d-grid"><button id="createOwnerSubmit"
                                    class="btn btn-success">Save</button></div>
                        </div>
                        <small class="text-muted">A temporary password will be generated automatically.</small>
                    </div>
                </div>

                <div id="ownersDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">Total Owners</div>
                                        <div id="ownersTotal" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-users fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">With Properties</div>
                                        <div id="ownersWithProperties" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-home fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">Active Transactions</div>
                                        <div id="ownersActiveTransactions" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-exchange-alt fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">Pending Appointments</div>
                                        <div id="ownersPendingAppointments" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-calendar-check fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="ownersListWrapper" style="display: none;">
                    <div class="table-responsive">
                        <table class="table" id="ownersTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Properties</th>
                                    <th>Transactions</th>
                                    <th>Appointments</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ownersTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <div id="ownersGridWrapper">
                    <div class="row" id="ownersGrid"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted" id="ownersPaginationInfo"></div>
                    <nav>
                        <ul class="pagination mb-0" id="ownersPagination"></ul>
                    </nav>
                </div>
            </section>

            <!-- Appointments Section -->
            <section id="appointments-section" class="content-section">
                <div class="section-header">
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-calendar-check"></i>
                        Appointments
                    </div>
                    <div class="section-actions d-flex align-items-center gap-2">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="apptSearch" class="form-control"
                                placeholder="Search title, owner, or address">
                        </div>
                        <select id="apptStatusFilter" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rescheduled">Rescheduled</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="no_show">No Show</option>
                        </select>
                        <select id="apptTypeFilter" class="form-select">
                            <option value="">All Types</option>
                            <option value="consultation">Consultation</option>
                            <option value="document_submission">Document Submission</option>
                            <option value="property_inspection">Property Inspection</option>
                            <option value="meeting">Meeting</option>
                            <option value="other">Other</option>
                        </select>
                        <select id="apptPriorityFilter" class="form-select">
                            <option value="">All Priority</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                        <input type="date" id="apptDateFrom" class="form-control">
                        <input type="date" id="apptDateTo" class="form-control">
                        <div class="btn-group">
                            <button id="apptListBtn" class="btn btn-outline-secondary"><i
                                    class="fas fa-list"></i></button>
                            <button id="apptGridBtn" class="btn btn-outline-secondary active"><i
                                    class="fas fa-th"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Appointments Dashboard Cards -->
                <div id="appointmentsDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Total Appointments</div>
                                    <div id="apptTotal" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Pending/Confirmed</div>
                                    <div id="apptActive" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Completed</div>
                                    <div id="apptCompleted" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-check fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Cancelled/No Show</div>
                                    <div id="apptCancelled" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-times-circle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="appointmentsListWrapper" style="display: none;">
                    <div class="table-responsive">
                        <table class="table" id="appointmentsTable">
                            <thead>
                                <tr>
                                    <th>Date/Time</th>
                                    <th>Title</th>
                                    <th>Owner</th>
                                    <th>Type</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="appointmentsTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <div id="appointmentsGridWrapper">
                    <div class="row" id="appointmentsGrid"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted" id="appointmentsPaginationInfo"></div>
                    <nav>
                        <ul class="pagination mb-0" id="appointmentsPagination"></ul>
                    </nav>
                </div>
            </section>

            <style>
                /* Modern Transaction Dropdown Styles */
                .transaction-dropdown-container {
                    background: linear-gradient(135deg, #f8f9fc 0%, #f1f3f4 100%);
                    border-radius: 12px;
                    padding: 24px;
                    margin: 12px 0;
                    border: 1px solid #e3e6f0;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                }

                .dropdown-header {
                    border-bottom: 2px solid #dee2e6;
                    padding-bottom: 16px;
                    margin-bottom: 24px;
                }

                .transaction-info h5 {
                    font-weight: 600;
                    letter-spacing: -0.5px;
                }

                .status-badge {
                    font-size: 0.875rem;
                    padding: 6px 12px;
                    border-radius: 20px;
                    font-weight: 500;
                    letter-spacing: 0.3px;
                }

                .action-buttons .btn {
                    border-radius: 8px;
                    font-weight: 500;
                    padding: 8px 16px;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                    transition: all 0.3s ease;
                }

                .action-buttons .btn:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
                }

                .info-section {
                    background: white;
                    border-radius: 10px;
                    margin-bottom: 20px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
                    border: 1px solid #f0f0f0;
                    overflow: hidden;
                }

                .section-header {
                    background: linear-gradient(90deg, #f8f9fc 0%, #ffffff 100%);
                    padding: 12px 18px;
                    border-bottom: 1px solid #e9ecef;
                }

                .section-title {
                    margin: 0;
                    font-weight: 600;
                    font-size: 0.9rem;
                    color: #495057;
                    letter-spacing: 0.3px;
                }

                .section-content {
                    padding: 18px;
                }

                .info-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    margin-bottom: 12px;
                    padding: 8px 0;
                    border-bottom: 1px solid #f8f9fa;
                }

                .info-row:last-child {
                    margin-bottom: 0;
                    border-bottom: none;
                }

                .info-label {
                    font-weight: 600;
                    color: #6c757d;
                    font-size: 0.85rem;
                    min-width: 140px;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }

                .info-value {
                    color: #212529;
                    font-weight: 500;
                    font-size: 0.9rem;
                    flex: 1;
                    text-align: right;
                    word-break: break-word;
                }

                .info-value a {
                    color: #0d6efd;
                    font-weight: 500;
                }

                .info-value a:hover {
                    color: #0b5ed7;
                    text-decoration: underline !important;
                }

                .transaction-code {
                    background: linear-gradient(45deg, #e9ecef, #f8f9fa);
                    color: #495057 !important;
                    padding: 6px 12px;
                    border-radius: 6px;
                    font-size: 0.85rem;
                    font-weight: 600;
                    border: 1px solid #dee2e6;
                    letter-spacing: 0.5px;
                }

                .info-value.amount {
                    font-weight: 700;
                    color: #198754;
                    font-size: 1rem;
                }

                .status-update-section {
                    margin-top: 20px;
                    animation: slideDown 0.3s ease-out;
                }

                @keyframes slideDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .status-update-section .alert {
                    border-radius: 10px;
                    border: 2px solid #e9ecef;
                    background: white;
                }

                .status-update-section .form-select {
                    border-radius: 8px;
                    border: 2px solid #e9ecef;
                    padding: 10px 16px;
                    font-weight: 500;
                }

                .status-update-section .form-select:focus {
                    border-color: #0d6efd;
                    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
                }

                .status-update-section .btn {
                    border-radius: 8px;
                    font-weight: 600;
                    padding: 10px 20px;
                }

                /* Status color system */
                .bg-pending {
                    background-color: #ffc107 !important;
                }

                .bg-processing {
                    background-color: #0dcaf0 !important;
                }

                .bg-approved {
                    background-color: #198754 !important;
                }

                .bg-completed {
                    background-color: #20c997 !important;
                }

                .bg-rejected {
                    background-color: #dc3545 !important;
                }

                .bg-on_hold {
                    background-color: #fd7e14 !important;
                }

                /* Responsive design */
                @media (max-width: 768px) {
                    .transaction-dropdown-container {
                        padding: 16px;
                        margin: 8px 0;
                    }

                    .dropdown-header .d-flex {
                        flex-direction: column;
                        gap: 16px;
                    }

                    .action-buttons {
                        display: flex;
                        gap: 8px;
                        width: 100%;
                    }

                    .action-buttons .btn {
                        flex: 1;
                        font-size: 0.8rem;
                        padding: 6px 12px;
                    }

                    .info-row {
                        flex-direction: column;
                        align-items: flex-start;
                        gap: 4px;
                    }

                    .info-label {
                        min-width: auto;
                    }

                    .info-value {
                        text-align: left;
                    }

                    .status-update-section .row {
                        flex-direction: column;
                        gap: 12px;
                    }

                    .status-update-section .text-end {
                        text-align: left !important;
                    }
                }

                /* Hover effects */
                .info-section:hover {
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    transition: box-shadow 0.3s ease;
                }

                /* Enhanced typography */
                .transaction-dropdown-container {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                }
            </style>

            <script>
                // Dashboard data loading functions
                let dashboardData = null;

                // Load dashboard data when page loads
                document.addEventListener('DOMContentLoaded', function () {
                    loadDashboardData();
                });

                /**
                 * Load dashboard data using fetch API
                 */
                function loadDashboardData() {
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
                        })
                        .catch(error => {
                            console.error('Error loading dashboard data:', error);
                            showNotification('Failed to load dashboard data', 'error');
                            showDashboardLoading(false);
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
                    // This can be used to populate property owners section
                    console.log('Property owners data:', owners);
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
                    showNotification('Dashboard refreshed', 'success');
                }

                // Transaction management functions
                let itemsPerPage = 10;
                let currentPage = 1;
                let currentFilters = {
                    search: '',
                    status: '',
                    priority: '',
                    transaction_type: '',
                    assigned_to: ''
                };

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

                                // Add assessor options
                                data.assessors.forEach(assessor => {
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
                    console.log('Starting loadTransactions...');
                    console.log('Current page:', currentPage, 'Items per page:', itemsPerPage);
                    console.log('Current filters:', currentFilters);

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

                    console.log('Request parameters:', params.toString());

                    const url = `<?= base_url('assessor/transactions') ?>?${params}`;
                    console.log('Fetching transactions from URL:', url);

                    fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => {
                            console.log('Response received:', response.status, response.statusText);
                            console.log('Response headers:', response.headers);
                            if (!response.ok) {
                                throw new Error(`Network response was not ok: ${response.status} ${response.statusText}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log('Data received:', data);

                            // Hide all loading states
                            hideLoading();
                            hideTransactionsLoading();

                            if (data.success) {
                                console.log('Rendering transactions:', data.transactions);
                                console.log('Pagination data:', data.pagination);
                                renderTransactions(data.transactions);
                                if (data.pagination) {
                                    renderPagination(data.pagination);
                                }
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

                function renderTransactions(transactions) {
                    const tbody = document.getElementById('transactionsTableBody');
                    const table = document.getElementById('transactionsTable');
                    const noTransactions = document.getElementById('noTransactions');

                    if (!transactions || transactions.length === 0) {
                        table.style.display = 'none';
                        noTransactions.style.display = 'block';
                        return;
                    }

                    table.style.display = 'block';
                    noTransactions.style.display = 'none';

                    // Update dashboard cards for transactions
                    try {
                        const total = transactions.length;
                        const countByStatus = (s) => transactions.filter(t => (t.status || '').toLowerCase() === s).length;
                        const pending = countByStatus('pending');
                        const inProgress = countByStatus('in_progress') + countByStatus('processing');
                        const completed = countByStatus('completed');
                        const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                        el('txTotal', total);
                        el('txPending', pending);
                        el('txInProgress', inProgress);
                        el('txCompleted', completed);
                    } catch (_) { }

                    tbody.innerHTML = transactions.map((transaction, index) => `
                        <tr class="transaction-row clickable-row" data-transaction-id="${transaction.id}" onclick="toggleTransactionDetails(${index})" style="cursor: pointer;">
                            <td>
                                <span class="transaction-id">${transaction.transaction_id || '-'}</span>
                            </td>
                            <td>
                                <div class="owner-info">
                                    <strong>${transaction.owner_name || '-'}</strong>
                                    <small class="d-block text-muted">${transaction.owner_email || ''}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">${transaction.transaction_type || '-'}</span>
                            </td>
                            <td>
                                <div class="sub-transaction">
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
                                <small class="text-muted">${transaction.assigned_to_name || 'Unassigned'}</small>
                            </td>
                            <td>
                                <span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status || '-'}</span>
                            </td>
                            <td>
                                <span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority || '-'}</span>
                            </td>
                            <td>
                                <small>${formatDate(transaction.created_at)}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-success" onclick="event.stopPropagation(); updateTransactionStatus('${transaction.id}')" title="Update Status">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-info" onclick="event.stopPropagation(); downloadTransaction('${transaction.id}')" title="Download">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <i class="fas fa-chevron-down ms-2" id="chevron-${index}"></i>
                                </div>
                            </td>
                        </tr>
                                                <tr class="transaction-details-row" id="details-${index}" style="display: none;">
                            <td colspan="10">
                                <div class="transaction-dropdown-container">
                                    <!-- Header with Status and Actions -->
                                    <div class="dropdown-header">
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <div class="transaction-info">
                                                <h5 class="mb-1 text-primary">
                                                    <i class="fas fa-file-alt me-2"></i>
                                                    ${transaction.transaction_id || 'N/A'}
                                                </h5>
                                                <span class="badge bg-${getStatusColor(transaction.status)} status-badge">
                                                    <i class="fas fa-${getStatusIcon(transaction.status)} me-1"></i>
                                                    ${transaction.status || 'Pending'}
                                                </span>
                                            </div>
                                            <div class="action-buttons">
                                                <button class="btn btn-outline-success btn-sm me-2" onclick="event.stopPropagation(); updateTransactionStatus('${transaction.id}', '${index}')" title="Update Status">
                                                    <i class="fas fa-edit me-1"></i>Update Status
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm" onclick="event.stopPropagation(); downloadTransactionPDF('${transaction.id}')" title="Download PDF">
                                                    <i class="fas fa-file-pdf me-1"></i>Download PDF
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Main Content Grid -->
                                    <div class="row g-4">
                                        <!-- Left Column -->
                                        <div class="col-lg-6">
                                            <!-- Owner Information Card -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-user text-primary me-2"></i>
                                                        Owner Information
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    <div class="info-row">
                                                        <span class="info-label">Full Name:</span>
                                                        <span class="info-value">${transaction.owner_name || 'N/A'}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Email:</span>
                                                        <span class="info-value">
                                                            ${transaction.owner_email ?
                            `<a href="mailto:${transaction.owner_email}" class="text-decoration-none">${transaction.owner_email}</a>` :
                            'N/A'
                        }
                                                        </span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Phone:</span>
                                                        <span class="info-value">
                                                            ${transaction.owner_phone ?
                            `<a href="tel:${transaction.owner_phone}" class="text-decoration-none">${transaction.owner_phone}</a>` :
                            'N/A'
                        }
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Property Information Card -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-home text-success me-2"></i>
                                                        Property Information
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    ${transaction.property_owner_name ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Property Owner:</span>
                                                        <span class="info-value">${transaction.property_owner_name}</span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.tax_declaration_nos ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Tax Declaration No:</span>
                                                        <span class="info-value"><strong>${transaction.tax_declaration_nos}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.title_number ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Title Number:</span>
                                                        <span class="info-value"><strong>${transaction.title_number}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Complete Address:</span>
                                                        <span class="info-value">${getCompleteAddress(transaction)}</span>
                                                    </div>
                                                    ${(transaction.unit_no || transaction.lot_no || transaction.block_no) ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Unit/Lot/Block:</span>
                                                        <span class="info-value">
                                                            ${transaction.unit_no ? `Unit ${transaction.unit_no}` : ''}
                                                            ${transaction.lot_no ? `Lot ${transaction.lot_no}` : ''}
                                                            ${transaction.block_no ? `Block ${transaction.block_no}` : ''}
                                                        </span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.barangay ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Barangay:</span>
                                                        <span class="info-value">${transaction.barangay}</span>
                                                    </div>
                                                    ` : ''}
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-lg-6">
                                            <!-- Transaction Details Card -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-info-circle text-info me-2"></i>
                                                        Transaction Details
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    <div class="info-row">
                                                        <span class="info-label">Transaction Code:</span>
                                                        <span class="info-value">
                                                            <code class="transaction-code">${transaction.transaction_code || 'N/A'}</code>
                                                        </span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Transaction Type:</span>
                                                        <span class="info-value">
                                                            <span class="badge bg-info">${transaction.transaction_type || 'N/A'}</span>
                                                        </span>
                                                    </div>
                                                    ${transaction.sub_transaction ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Sub-Transaction:</span>
                                                        <span class="info-value"><em>${transaction.sub_transaction}</em></span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.purpose ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Purpose:</span>
                                                        <span class="info-value">${transaction.purpose}</span>
                                                    </div>
                                                    ` : ''}
                                                    ${(transaction.cert_types || transaction.cert_copies) ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Certificate:</span>
                                                        <span class="info-value">
                                                            ${transaction.cert_types || 'N/A'} 
                                                            ${transaction.cert_copies ? `(${transaction.cert_copies} copies)` : ''}
                                                        </span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.names_to_search ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Names to Search:</span>
                                                        <span class="info-value"><strong>${transaction.names_to_search}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.traceback_year ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Traceback Year:</span>
                                                        <span class="info-value"><strong>${transaction.traceback_year}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                </div>
                                            </div>

                                            <!-- Timeline & Additional Info -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-clock text-warning me-2"></i>
                                                        Timeline
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    <div class="info-row">
                                                        <span class="info-label">Submitted:</span>
                                                        <span class="info-value">${formatDate(transaction.created_at)}</span>
                                                    </div>
                                                    ${transaction.processed_at ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Last Processed:</span>
                                                        <span class="info-value">${formatDate(transaction.processed_at)}</span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Estimated Completion:</span>
                                                        <span class="info-value">${transaction.estimated_completion ? formatDate(transaction.estimated_completion) : 'Not set'}</span>
                                                    </div>
                                                    ${transaction.actual_completion ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Actual Completion:</span>
                                                        <span class="info-value text-success"><strong>${formatDate(transaction.actual_completion)}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Assigned To:</span>
                                                        <span class="info-value">
                                                            ${transaction.assigned_to_name ?
                            `<span class="badge bg-primary">${transaction.assigned_to_name}</span>` :
                            '<span class="badge bg-secondary">Unassigned</span>'
                        }
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Additional Information -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-comment text-secondary me-2"></i>
                                                        Additional Information
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    ${transaction.requestor_address ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Requestor Address:</span>
                                                        <span class="info-value">${transaction.requestor_address}</span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.requirements ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Requirements:</span>
                                                        <span class="info-value"><small>${transaction.requirements}</small></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Remarks:</span>
                                                        <span class="info-value">${transaction.remarks || 'No remarks'}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status Update Modal Trigger (Hidden, for inline editing) -->
                                    <div class="status-update-section" id="status-update-${index}" style="display: none;">
                                        <div class="alert alert-light border mt-3">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <label class="form-label fw-bold mb-2">Update Transaction Status:</label>
                                                    <select class="form-select" id="status-select-${index}">
                                                        <option value="">Choose new status...</option>
                                                        <option value="pending" ${transaction.status === 'pending' ? 'selected' : ''}>Pending</option>
                                                        <option value="processing" ${transaction.status === 'processing' ? 'selected' : ''}>Processing</option>
                                                        <option value="approved" ${transaction.status === 'approved' ? 'selected' : ''}>Approved</option>
                                                        <option value="completed" ${transaction.status === 'completed' ? 'selected' : ''}>Completed</option>
                                                        <option value="rejected" ${transaction.status === 'rejected' ? 'selected' : ''}>Rejected</option>
                                                        <option value="on_hold" ${transaction.status === 'on_hold' ? 'selected' : ''}>On Hold</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <button class="btn btn-success me-2" onclick="saveStatusUpdate('${transaction.id}', '${index}')">
                                                        <i class="fas fa-check me-1"></i>Save
                                                    </button>
                                                    <button class="btn btn-secondary" onclick="cancelStatusUpdate('${index}')">
                                                        <i class="fas fa-times me-1"></i>Cancel
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `).join('');

                    // Store transactions data for toggle function
                    window.currentTransactions = transactions;
                }

                function renderPagination(pagination) {
                    const paginationContainer = document.getElementById('transactionsPagination');

                    if (!pagination || pagination.total_pages <= 1) {
                        paginationContainer.style.display = 'none';
                        return;
                    }

                    paginationContainer.style.display = 'block';
                    const ul = paginationContainer.querySelector('ul');

                    let paginationHTML = '';

                    // Previous button
                    paginationHTML += `
                        <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                            <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${pagination.current_page - 1}); return false;">Previous</a>
                        </li>
                    `;

                    // Page numbers
                    for (let i = 1; i <= pagination.total_pages; i++) {
                        if (i === pagination.current_page ||
                            i === 1 ||
                            i === pagination.total_pages ||
                            (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
                            paginationHTML += `
                                <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                                    <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${i}); return false;">${i}</a>
                                </li>
                            `;
                        } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
                            paginationHTML += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }

                    // Next button
                    paginationHTML += `
                        <li class="page-item ${pagination.current_page === pagination.total_pages ? 'disabled' : ''}">
                            <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${pagination.current_page + 1}); return false;">Next</a>
                        </li>
                    `;

                    ul.innerHTML = paginationHTML;
                }

                function changePage(page) {
                    console.log('Changing page from', currentPage, 'to', page);
                    if (page < 1) {
                        console.warn('Invalid page number:', page);
                        return;
                    }
                    currentPage = parseInt(page);
                    console.log('Current page set to:', currentPage);
                    loadTransactions();
                }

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

                // Status update functionality
                function updateTransactionStatus(transactionId, index) {
                    console.log('Opening status update for transaction:', transactionId);
                    const statusSection = document.getElementById(`status-update-${index}`);

                    if (statusSection) {
                        statusSection.style.display = statusSection.style.display === 'none' ? 'block' : 'none';
                    }
                }

                function saveStatusUpdate(transactionId, index) {
                    const statusSelect = document.getElementById(`status-select-${index}`);
                    const newStatus = statusSelect.value;

                    if (!newStatus) {
                        showAlert('Please select a new status', 'warning');
                        return;
                    }

                    console.log('Saving status update:', { transactionId, newStatus });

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

                function updateTransactionStatus(transactionId) {
                    // Open status update modal
                    openTransactionStatusModal(transactionId);
                }

                function downloadTransaction(transactionId) {
                    // Download transaction document
                    window.location.href = `<?= base_url('assessor/transactions/') ?>${transactionId}/download`;
                }

                /**
                 * Toggle transaction details dropdown
                 */
                function toggleTransactionDetails(index) {
                    const detailsRow = document.getElementById(`details-${index}`);
                    const chevron = document.getElementById(`chevron-${index}`);

                    if (detailsRow.style.display === 'none') {
                        // Close all other open details
                        document.querySelectorAll('.transaction-details-row').forEach(row => {
                            row.style.display = 'none';
                        });
                        document.querySelectorAll('[id^="chevron-"]').forEach(icon => {
                            icon.className = 'fas fa-chevron-down ms-2';
                        });

                        // Open this one
                        detailsRow.style.display = 'table-row';
                        chevron.className = 'fas fa-chevron-up ms-2';
                    } else {
                        // Close this one
                        detailsRow.style.display = 'none';
                        chevron.className = 'fas fa-chevron-down ms-2';
                    }
                }

                /**
                 * Open transaction detail modal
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
                                    <tr><td><strong>Status:</strong></td><td><span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status}</span></td></tr>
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
                    const transactionId = window.currentTransactionId;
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

                // ================= Property Owners: Listing, Filters, Pagination, CRUD =================
                let ownersPage = 1;
                let ownersLimit = 12;
                let ownersViewMode = 'grid';
                let ownersFilters = { search: '', status: '', barangay: '' };

                document.addEventListener('DOMContentLoaded', function () {
                    const listBtn = document.getElementById('ownersListBtn');
                    const gridBtn = document.getElementById('ownersGridBtn');
                    const addBtn = document.getElementById('addOwnerBtn');
                    const addForm = document.getElementById('addOwnerForm');

                    if (listBtn && gridBtn) {
                        listBtn.addEventListener('click', function () {
                            ownersViewMode = 'list';
                            const listWrap = document.getElementById('ownersListWrapper');
                            const gridWrap = document.getElementById('ownersGridWrapper');
                            if (listWrap && gridWrap) {
                                listWrap.style.display = '';
                                gridWrap.style.display = 'none';
                            }
                            listBtn.classList.add('active');
                            gridBtn.classList.remove('active');
                        });
                        gridBtn.addEventListener('click', function () {
                            ownersViewMode = 'grid';
                            const listWrap = document.getElementById('ownersListWrapper');
                            const gridWrap = document.getElementById('ownersGridWrapper');
                            if (listWrap && gridWrap) {
                                listWrap.style.display = 'none';
                                gridWrap.style.display = '';
                            }
                            gridBtn.classList.add('active');
                            listBtn.classList.remove('active');
                        });
                    }

                    if (addBtn && addForm) {
                        addBtn.addEventListener('click', function () {
                            addForm.style.display = addForm.style.display === 'none' ? '' : 'none';
                        });
                    }

                    const searchEl = document.getElementById('ownersSearch');
                    const statusEl = document.getElementById('ownersStatusFilter');
                    const brgyEl = document.getElementById('ownersBarangayFilter');
                    if (searchEl) searchEl.addEventListener('input', debounce(function (e) {
                        ownersFilters.search = e.target.value;
                        ownersPage = 1;
                        loadOwners();
                    }, 300));
                    if (statusEl) statusEl.addEventListener('change', function (e) {
                        ownersFilters.status = e.target.value;
                        ownersPage = 1;
                        loadOwners();
                    });
                    if (brgyEl) brgyEl.addEventListener('input', debounce(function (e) {
                        ownersFilters.barangay = e.target.value;
                        ownersPage = 1;
                        loadOwners();
                    }, 300));

                    const createBtn = document.getElementById('createOwnerSubmit');
                    if (createBtn) createBtn.addEventListener('click', function () {
                        const payload = new URLSearchParams({
                            firstname: (document.getElementById('newOwnerFirstname')?.value || ''),
                            lastname: (document.getElementById('newOwnerLastname')?.value || ''),
                            email: (document.getElementById('newOwnerEmail')?.value || ''),
                            phone: (document.getElementById('newOwnerPhone')?.value || ''),
                            status: 'active'
                        });
                        fetch('<?= base_url('assessor/property-owner/create') ?>', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: payload.toString()
                        })
                            .then(r => r.json())
                            .then(res => {
                                if (res.success) {
                                    showNotification('Owner created. Temporary password: ' + (res.temp_password || ''), 'success');
                                    ownersPage = 1;
                                    loadOwners();
                                    const fn = document.getElementById('newOwnerFirstname'); if (fn) fn.value = '';
                                    const ln = document.getElementById('newOwnerLastname'); if (ln) ln.value = '';
                                    const em = document.getElementById('newOwnerEmail'); if (em) em.value = '';
                                    const ph = document.getElementById('newOwnerPhone'); if (ph) ph.value = '';
                                    if (addForm) addForm.style.display = 'none';
                                } else {
                                    showNotification(res.message || 'Failed to create owner', 'error');
                                }
                            })
                            .catch(() => showNotification('Failed to create owner', 'error'));
                    });

                    // Initial load
                    loadOwners();
                });

                function loadOwners() {
                    const params = new URLSearchParams({
                        limit: ownersLimit,
                        page: ownersPage,
                        search: ownersFilters.search,
                        status: ownersFilters.status,
                        barangay: ownersFilters.barangay,
                        all: 'true'
                    });
                    fetch('<?= base_url('assessor/property-owners') ?>?' + params.toString(), {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.success) { showNotification(res.message || 'Failed to load owners', 'error'); return; }
                            renderOwners(res.data || []);
                            renderOwnersPagination(res.pagination);
                            updateOwnersDashboard(res.data || [], res.pagination);
                        })
                        .catch(() => showNotification('Failed to load owners', 'error'));
                }

                function renderOwners(owners) {
                    // List view
                    const tbody = document.getElementById('ownersTableBody');
                    if (tbody) tbody.innerHTML = (owners || []).map(o => `
                        <tr>
                            <td><strong>${o.firstname || ''} ${o.lastname || ''}</strong></td>
                            <td>${o.email || ''}</td>
                            <td>${o.phone || ''}</td>
                            <td>${o.total_properties || 0}</td>
                            <td>${o.total_transactions || 0}</td>
                            <td>${o.total_appointments || 0}</td>
                            <td><span class="badge bg-${o.status === 'active' ? 'success' : 'secondary'}">${o.status || ''}</span></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="editOwner(${o.id})">Edit</button>
                                    <button class="btn btn-outline-danger" onclick="deleteOwner(${o.id})">Delete</button>
                                </div>
                            </td>
                        </tr>
                    `).join('');

                    // Grid view
                    const grid = document.getElementById('ownersGrid');
                    if (grid) grid.innerHTML = (owners || []).map(o => `
                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold">${o.firstname || ''} ${o.lastname || ''}</div>
                                            <div class="text-muted small">${o.email || ''}</div>
                                        </div>
                                        <span class="badge bg-${o.status === 'active' ? 'success' : 'secondary'}">${o.status || ''}</span>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-between text-center">
                                        <div>
                                            <div class="h5 mb-0">${o.total_properties || 0}</div>
                                            <div class="text-muted small">Properties</div>
                                        </div>
                                        <div>
                                            <div class="h5 mb-0">${o.total_transactions || 0}</div>
                                            <div class="text-muted small">Transactions</div>
                                        </div>
                                        <div>
                                            <div class="h5 mb-0">${o.total_appointments || 0}</div>
                                            <div class="text-muted small">Appts</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editOwner(${o.id})"><i class="fas fa-edit me-1"></i>Edit</button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteOwner(${o.id})"><i class="fas fa-trash me-1"></i>Delete</button>
                                </div>
                            </div>
                        </div>
                    `).join('');

                    // Respect current view
                    const listWrap = document.getElementById('ownersListWrapper');
                    const gridWrap = document.getElementById('ownersGridWrapper');
                    if (ownersViewMode === 'grid') {
                        if (listWrap) listWrap.style.display = 'none';
                        if (gridWrap) gridWrap.style.display = '';
                    } else {
                        if (listWrap) listWrap.style.display = '';
                        if (gridWrap) gridWrap.style.display = 'none';
                    }
                }

                function renderOwnersPagination(p) {
                    const info = document.getElementById('ownersPaginationInfo');
                    const ul = document.getElementById('ownersPagination');
                    if (!p) { if (info) info.textContent = ''; if (ul) ul.innerHTML = ''; return; }
                    if (info) info.textContent = `Page ${p.current_page} of ${p.total_pages} • ${p.total_items} owners`;
                    const items = [];
                    const prevDisabled = p.current_page <= 1 ? ' disabled' : '';
                    items.push(`<li class="page-item${prevDisabled}"><a class="page-link" href="#" onclick="changeOwnersPage(${p.current_page - 1}); return false;">Prev</a></li>`);
                    const start = Math.max(1, p.current_page - 2);
                    const end = Math.min(p.total_pages, p.current_page + 2);
                    for (let i = start; i <= end; i++) {
                        items.push(`<li class="page-item ${i === p.current_page ? 'active' : ''}"><a class="page-link" href="#" onclick="changeOwnersPage(${i}); return false;">${i}</a></li>`);
                    }
                    const nextDisabled = p.current_page >= p.total_pages ? ' disabled' : '';
                    items.push(`<li class="page-item${nextDisabled}"><a class="page-link" href="#" onclick="changeOwnersPage(${p.current_page + 1}); return false;">Next</a></li>`);
                    if (ul) ul.innerHTML = items.join('');
                }

                function changeOwnersPage(p) {
                    if (p < 1) return;
                    ownersPage = p;
                    loadOwners();
                }

                function editOwner(id) {
                    const firstname = prompt('First name'); if (firstname === null) return;
                    const lastname = prompt('Last name'); if (lastname === null) return;
                    const email = prompt('Email'); if (email === null) return;
                    const phone = prompt('Phone'); if (phone === null) return;
                    const payload = new URLSearchParams({ firstname, lastname, email, phone });
                    fetch('<?= base_url('assessor/property-owner/update') ?>/' + id, {
                        method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' }, body: payload.toString()
                    }).then(r => r.json()).then(res => {
                        if (res.success) { showNotification('Owner updated', 'success'); loadOwners(); } else { showNotification(res.message || 'Update failed', 'error'); }
                    }).catch(() => showNotification('Update failed', 'error'));
                }

                function deleteOwner(id) {
                    if (!confirm('Mark this owner as inactive?')) return;
                    fetch('<?= base_url('assessor/property-owner/delete') ?>/' + id, {
                        method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(r => r.json()).then(res => {
                        if (res.success) { showNotification('Owner marked inactive', 'success'); loadOwners(); } else { showNotification(res.message || 'Delete failed', 'error'); }
                    }).catch(() => showNotification('Delete failed', 'error'));
                }

                function updateOwnersDashboard(owners, pagination) {
                    try {
                        const total = (pagination && pagination.total_items) ? pagination.total_items : (owners ? owners.length : 0);
                        const withProps = (owners || []).reduce((acc, o) => acc + ((o.total_properties || 0) > 0 ? 1 : 0), 0);
                        const activeTx = (owners || []).reduce((acc, o) => acc + (o.active_transactions || 0), 0);
                        const pendingAppt = (owners || []).reduce((acc, o) => acc + (o.pending_appointments || 0), 0);
                        const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                        el('ownersTotal', total);
                        el('ownersWithProperties', withProps);
                        el('ownersActiveTransactions', activeTx);
                        el('ownersPendingAppointments', pendingAppt);
                    } catch (e) { }
                }

                // ================= Appointments: Listing, Filters, Pagination =================
                let apptPage = 1;
                let apptLimit = 12;
                let apptView = 'grid';
                let apptFilters = { search: '', status: '', type: '', priority: '', date_from: '', date_to: '' };

                document.addEventListener('DOMContentLoaded', function () {
                    const listBtn = document.getElementById('apptListBtn');
                    const gridBtn = document.getElementById('apptGridBtn');

                    if (listBtn && gridBtn) {
                        listBtn.addEventListener('click', function () {
                            apptView = 'list';
                            const lw = document.getElementById('appointmentsListWrapper');
                            const gw = document.getElementById('appointmentsGridWrapper');
                            if (lw) lw.style.display = '';
                            if (gw) gw.style.display = 'none';
                            listBtn.classList.add('active');
                            gridBtn.classList.remove('active');
                        });
                        gridBtn.addEventListener('click', function () {
                            apptView = 'grid';
                            const lw = document.getElementById('appointmentsListWrapper');
                            const gw = document.getElementById('appointmentsGridWrapper');
                            if (lw) lw.style.display = 'none';
                            if (gw) gw.style.display = '';
                            gridBtn.classList.add('active');
                            listBtn.classList.remove('active');
                        });
                    }

                    const qs = (id) => document.getElementById(id);
                    const s = qs('apptSearch');
                    const st = qs('apptStatusFilter');
                    const ty = qs('apptTypeFilter');
                    const pr = qs('apptPriorityFilter');
                    const df = qs('apptDateFrom');
                    const dt = qs('apptDateTo');
                    if (s) s.addEventListener('input', debounce(e => { apptFilters.search = e.target.value; apptPage = 1; loadAppointments(); }, 300));
                    if (st) st.addEventListener('change', e => { apptFilters.status = e.target.value; apptPage = 1; loadAppointments(); });
                    if (ty) ty.addEventListener('change', e => { apptFilters.type = e.target.value; apptPage = 1; loadAppointments(); });
                    if (pr) pr.addEventListener('change', e => { apptFilters.priority = e.target.value; apptPage = 1; loadAppointments(); });
                    if (df) df.addEventListener('change', e => { apptFilters.date_from = e.target.value; apptPage = 1; loadAppointments(); });
                    if (dt) dt.addEventListener('change', e => { apptFilters.date_to = e.target.value; apptPage = 1; loadAppointments(); });

                    loadAppointments();
                });

                function loadAppointments() {
                    const params = new URLSearchParams({
                        limit: apptLimit,
                        page: apptPage,
                        search: apptFilters.search,
                        status: apptFilters.status,
                        type: apptFilters.type,
                        priority: apptFilters.priority,
                        date_from: apptFilters.date_from,
                        date_to: apptFilters.date_to
                    });
                    fetch('<?= base_url('assessor/appointments') ?>?' + params.toString(), { method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.success) { showNotification(res.message || 'Failed to load appointments', 'error'); return; }
                            renderAppointments(res.appointments || []);
                            renderAppointmentsPagination(res.pagination);
                        })
                        .catch(() => showNotification('Failed to load appointments', 'error'));
                }

                function renderAppointments(appointments) {
                    const tbody = document.getElementById('appointmentsTableBody');
                    if (tbody) tbody.innerHTML = (appointments || []).map(a => `
                        <tr>
                            <td><div>${formatDate(a.appointment_date)} ${a.appointment_time}</div></td>
                            <td>${a.title || ''}</td>
                            <td><strong>${a.owner_name || ''}</strong><div class=\"text-muted small\">${a.owner_email || ''}</div></td>
                            <td><span class=\"badge bg-info\">${a.appointment_type}</span></td>
                            <td>${a.full_address || a.location || ''}</td>
                            <td><span class=\"badge bg-${getStatusColor(a.status)}\">${a.status}</span></td>
                            <td><span class=\"badge bg-${getPriorityColor(a.priority)}\">${a.priority || 'normal'}</span></td>
                            <td>
                                <div class=\"btn-group btn-group-sm\">
                                    <button class=\"btn btn-outline-success\" onclick=\"updateAppointmentStatus(${a.id}, 'confirmed')\">Confirm</button>
                                    <button class=\"btn btn-outline-secondary\" onclick=\"updateAppointmentStatus(${a.id}, 'completed')\">Complete</button>
                                    <button class=\"btn btn-outline-danger\" onclick=\"updateAppointmentStatus(${a.id}, 'cancelled')\">Cancel</button>
                                </div>
                            </td>
                        </tr>
                    `).join('');

                    const grid = document.getElementById('appointmentsGrid');
                    if (grid) grid.innerHTML = (appointments || []).map(a => `
                        <div class=\"col-md-4 mb-3\">
                            <div class=\"card h-100\">
                                <div class=\"card-body\">
                                    <div class=\"d-flex justify-content-between align-items-start\">
                                        <div>
                                            <div class=\"fw-bold\">${a.title || ''}</div>
                                            <div class=\"text-muted small\">${formatDate(a.appointment_date)} ${a.appointment_time}</div>
                                        </div>
                                        <span class=\"badge bg-${getStatusColor(a.status)}\">${a.status}</span>
                                    </div>
                                    <div class=\"mt-2\"><i class=\"fas fa-user me-1\"></i>${a.owner_name || ''}</div>
                                    <div class=\"text-muted small\">${a.owner_email || ''}</div>
                                    <div class=\"mt-2\"><i class=\"fas fa-map-marker-alt me-1\"></i>${a.full_address || a.location || ''}</div>
                                    <div class=\"mt-2\"><span class=\"badge bg-${getPriorityColor(a.priority)}\">${a.priority || 'normal'}</span> • <span class=\"badge bg-info\">${a.appointment_type}</span></div>
                                </div>
                                <div class=\"card-footer d-flex justify-content-end gap-2\">
                                    <button class=\"btn btn-sm btn-outline-success\" onclick=\"updateAppointmentStatus(${a.id}, 'confirmed')\">Confirm</button>
                                    <button class=\"btn btn-sm btn-outline-secondary\" onclick=\"updateAppointmentStatus(${a.id}, 'completed')\">Complete</button>
                                    <button class=\"btn btn-sm btn-outline-danger\" onclick=\"updateAppointmentStatus(${a.id}, 'cancelled')\">Cancel</button>
                                </div>
                            </div>
                        </div>
                    `).join('');

                    const lw = document.getElementById('appointmentsListWrapper');
                    const gw = document.getElementById('appointmentsGridWrapper');
                    if (apptView === 'grid') { if (lw) lw.style.display = 'none'; if (gw) gw.style.display = ''; }
                    else { if (lw) lw.style.display = ''; if (gw) gw.style.display = 'none'; }

                    // Update dashboard cards for appointments
                    try {
                        const total = (appointments || []).length;
                        const count = (pred) => (appointments || []).filter(pred).length;
                        const active = count(a => ['pending', 'confirmed'].includes((a.status || '').toLowerCase()));
                        const completed = count(a => (a.status || '').toLowerCase() === 'completed');
                        const cancelled = count(a => ['cancelled', 'no_show'].includes((a.status || '').toLowerCase()));
                        const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                        el('apptTotal', total);
                        el('apptActive', active);
                        el('apptCompleted', completed);
                        el('apptCancelled', cancelled);
                    } catch (_) { }
                }

                function renderAppointmentsPagination(p) {
                    const info = document.getElementById('appointmentsPaginationInfo');
                    const ul = document.getElementById('appointmentsPagination');
                    if (!p) { if (info) info.textContent = ''; if (ul) ul.innerHTML = ''; return; }
                    if (info) info.textContent = `Page ${p.current_page} of ${p.total_pages} • ${p.total_items} appointments`;
                    const items = [];
                    const prevDisabled = p.current_page <= 1 ? ' disabled' : '';
                    items.push(`<li class=\"page-item${prevDisabled}\"><a class=\"page-link\" href=\"#\" onclick=\"changeApptPage(${p.current_page - 1}); return false;\">Prev</a></li>`);
                    const start = Math.max(1, p.current_page - 2);
                    const end = Math.min(p.total_pages, p.current_page + 2);
                    for (let i = start; i <= end; i++) {
                        items.push(`<li class=\"page-item ${i === p.current_page ? 'active' : ''}\"><a class=\"page-link\" href=\"#\" onclick=\"changeApptPage(${i}); return false;\">${i}</a></li>`);
                    }
                    const nextDisabled = p.current_page >= p.total_pages ? ' disabled' : '';
                    items.push(`<li class=\"page-item${nextDisabled}\"><a class=\"page-link\" href=\"#\" onclick=\"changeApptPage(${p.current_page + 1}); return false;\">Next</a></li>`);
                    if (ul) ul.innerHTML = items.join('');
                }

                function changeApptPage(p) { if (p < 1) return; apptPage = p; loadAppointments(); }

                function updateAppointmentStatus(id, status) {
                    const payload = new URLSearchParams({ appointment_id: id, status });
                    fetch('<?= base_url('assessor/appointment/update-status') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' }, body: payload.toString() })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) { showNotification('Appointment updated', 'success'); loadAppointments(); }
                            else { showNotification(res.message || 'Failed to update', 'error'); }
                        })
                        .catch(() => showNotification('Failed to update', 'error'));
                }
            </script>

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

        // Global Loading Functions (consistent with other files)
        function showLoading(text = 'Loading...', subtext = 'Please wait while we process your request.') {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                const loadingText = loadingOverlay.querySelector('.loading-text');
                const loadingSubtext = loadingOverlay.querySelector('.loading-subtext');

                if (loadingText) loadingText.textContent = text;
                if (loadingSubtext) loadingSubtext.textContent = subtext;

                loadingOverlay.style.display = 'flex';
            }
        }

        function hideLoading() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
        }

        // Alternative function names for consistency with other files
        window.showLoadingOverlay = showLoading;
        window.hideLoadingOverlay = hideLoading;
    </script>

    <script src="<?= base_url('public/asset/js/assessor.js') ?>"></script>
</body>

</html>