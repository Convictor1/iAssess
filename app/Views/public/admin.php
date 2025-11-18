<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess - Administrative Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Admin Dashboard Complete Styling */
        :root {
            --admin-primary: #dc3545;
            --admin-primary-dark: #c82333;
            --admin-secondary: #6c757d;
            --admin-success: #28a745;
            --admin-warning: #ffc107;
            --admin-danger: #dc3545;
            --admin-info: #17a2b8;
            --admin-light: #f8f9fa;
            --admin-dark: #343a40;
            --admin-gradient: linear-gradient(135deg, #dc3545, #c82333);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        /* Dashboard Container */
        .dashboard-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styling */
        .header {
            background: var(--admin-gradient);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .header-center {
            text-align: center;
            color: rgba(255, 255, 255, 0.9);
        }

        .header-clock {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .notification-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            padding: 0.5rem;
            border-radius: 50%;
            cursor: pointer;
            transition: background-color 0.3s;
            position: relative;
        }

        .notification-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ffc107;
            color: #000;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s;
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 0.75rem;
            position: relative;
        }

        .user-status {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #28a745;
            border: 2px solid white;
        }

        .user-info {
            margin-right: 0.5rem;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-role {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .profile-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            display: none;
            z-index: 1001;
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            cursor: pointer;
            color: #333;
            transition: background-color 0.3s;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
        }

        .dropdown-item i {
            margin-right: 0.75rem;
            width: 16px;
        }

        .dropdown-divider {
            height: 1px;
            background: #e9ecef;
            margin: 0.5rem 0;
        }

        /* Main Layout */
        .main-layout {
            display: flex;
            flex: 1;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: var(--admin-dark);
            color: white;
            min-height: calc(100vh - 80px);
            padding: 0;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .sidebar-header p {
            margin: 0.5rem 0 0 0;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item {
            margin: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-color: var(--admin-primary);
        }

        .nav-link.active {
            background: rgba(220, 53, 69, 0.1);
            color: white;
            border-color: var(--admin-primary);
        }

        .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            background: #f5f5f5;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--admin-primary);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card {
            display: flex;
            align-items: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            background: var(--admin-primary);
            margin-right: 1rem;
        }

        .stat-info {
            flex: 1;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--admin-primary);
            margin: 0;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin: 0.25rem 0;
        }

        .stat-change {
            font-size: 0.8rem;
            color: #28a745;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: #333;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Quick Actions */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .quick-action-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .quick-action-btn:hover {
            border-color: var(--admin-primary);
            background: #fff5f5;
            transform: translateY(-2px);
        }

        .quick-action-btn i {
            font-size: 2rem;
            color: var(--admin-primary);
            margin-bottom: 0.75rem;
        }

        .quick-action-btn span {
            font-weight: 500;
            color: #333;
        }

        /* Alerts */
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .alert i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }

        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        /* User Management */
        .user-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .user-stat-item {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .stat-value {
            display: block;
            font-size: 2rem;
            font-weight: bold;
            color: var(--admin-primary);
        }

        .stat-label {
            display: block;
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }

        /* Filters */
        .user-filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        /* Table */
        .table {
            background: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .table th {
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
            color: #333;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        /* Badges */
        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-owner {
            background: #007bff;
            color: white;
        }

        .badge-assessor {
            background: #28a745;
            color: white;
        }

        .badge-admin {
            background: #dc3545;
            color: white;
        }

        .badge-active {
            background: #28a745;
            color: white;
        }

        .badge-inactive {
            background: #6c757d;
            color: white;
        }

        /* Buttons */
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--admin-primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--admin-primary-dark);
        }

        .btn-secondary {
            background: var(--admin-secondary);
            color: white;
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }

        /* Mobile Bottom Navigation */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e9ecef;
            z-index: 1000;
        }

        .bottom-nav-menu {
            display: flex;
            justify-content: space-around;
            padding: 0.5rem 0;
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0.5rem;
            text-decoration: none;
            color: #6c757d;
            transition: color 0.3s;
        }

        .bottom-nav-item.active {
            color: var(--admin-primary);
        }

        .bottom-nav-item i {
            font-size: 1.2rem;
            margin-bottom: 0.25rem;
        }

        .bottom-nav-item span {
            font-size: 0.7rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                padding: 1rem;
            }

            .header {
                padding: 1rem;
            }

            .header h1 {
                font-size: 1.2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .quick-actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .user-filters {
                grid-template-columns: 1fr;
            }

            .bottom-nav {
                display: block;
            }

            .main-content {
                padding-bottom: 80px;
            }
        }

        /* Notification Center */
        .notification-center {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 2000;
        }

        .notification {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 1rem;
            margin-bottom: 0.5rem;
            min-width: 300px;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s;
        }

        .notification.show {
            opacity: 1;
            transform: translateX(0);
        }

        .notification.info {
            border: 1px solid #17a2b8;
        }

        .notification.success {
            border: 1px solid #28a745;
        }

        .notification.warning {
            border: 1px solid #ffc107;
        }

        .notification.error {
            border: 1px solid #dc3545;
        }
    </style>
    <script src="<?= base_url('public/asset/js/no-console.js') ?>?v=<?= time() ?>"></script>
</head>

<body>
    <!-- Notification Center -->
    <div class="notification-center" id="notificationCenter"></div>

    <div class="dashboard-container">
        <!-- Header -->
        <header class="header">
            <h1><i class="fas fa-shield-alt"></i> iAssess - Administrative Control Panel</h1>
            <div class="header-center">
                <div class="header-clock" id="headerClock">Loading...</div>
            </div>
            <div class="header-actions">
                <div class="profile-dropdown">
                    <div class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar">
                            AD
                            <div class="user-status online" id="userStatus"></div>
                        </div>
                        <div class="user-info">
                            <div class="user-name">Administrator</div>
                            <div class="user-role">System Admin</div>
                        </div>
                        <i class="fas fa-chevron-down profile-dropdown-arrow"></i>
                    </div>
                    <div class="profile-dropdown-menu" id="profileDropdownMenu">
                        <div class="dropdown-item" onclick="openModal('profileEditModal')">
                            <i class="fas fa-user-edit"></i>
                            <span>Admin Profile</span>
                        </div>
                        <div class="dropdown-item" onclick="openModal('systemSettingsModal')">
                            <i class="fas fa-cogs"></i>
                            <span>System Settings</span>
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

        <!-- Main Layout -->
        <div class="main-layout">
            <!-- Sidebar -->
            <nav class="sidebar">
                <div class="sidebar-header">
                    <h2><i class="fas fa-user-shield"></i> Admin Panel</h2>
                    <p>System Management</p>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" onclick="showSection('dashboard')">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('users')">
                            <i class="fas fa-users"></i>
                            User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('properties')">
                            <i class="fas fa-building"></i>
                            Property Oversight
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('transactions')">
                            <i class="fas fa-exchange-alt"></i>
                            Transaction Monitor
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('appointments')">
                            <i class="fas fa-calendar-check"></i>
                            Appointment Control
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/documents" class="nav-link">
                            <i class="fas fa-file-alt"></i>
                            Document Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('reports')">
                            <i class="fas fa-chart-bar"></i>
                            Reports & Analytics
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('system')">
                            <i class="fas fa-server"></i>
                            System Settings
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="main-content">
                <!-- Dashboard Section -->
                <section id="dashboard" class="content-section active">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number"><?= $stats['total_users'] ?? '247' ?></div>
                                <div class="stat-label">Total Users</div>
                                <div class="stat-change">+12 this week</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number"><?= $stats['total_properties'] ?? '1,834' ?></div>
                                <div class="stat-label">Properties Registered</div>
                                <div class="stat-change">+45 this month</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number"><?= $stats['pending_transactions'] ?? '89' ?></div>
                                <div class="stat-label">Pending Transactions</div>
                                <div class="stat-change">-5 today</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number"><?= $stats['today_appointments'] ?? '156' ?></div>
                                <div class="stat-label">Appointments This Week</div>
                                <div class="stat-change">+23 vs last week</div>
                            </div>
                        </div>
                    </div>


                    <!-- System Alerts -->
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-exclamation-triangle"></i> System Alerts</span>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($alerts)): ?>
                                <?php foreach ($alerts as $alert): ?>
                                    <div class="alert alert-<?= $alert['type'] ?>">
                                        <i
                                            class="fas fa-<?= $alert['type'] == 'warning' ? 'exclamation-triangle' : ($alert['type'] == 'info' ? 'info-circle' : 'check-circle') ?>"></i>
                                        <div>
                                            <strong><?= $alert['title'] ?>:</strong> <?= $alert['message'] ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-database"></i>
                                    <div><strong>Database Maintenance:</strong> Scheduled backup will run tonight at 2:00 AM
                                    </div>
                                </div>
                                <div class="alert alert-info">
                                    <i class="fas fa-users"></i>
                                    <div><strong>User Activity:</strong> 23 new user registrations pending approval</div>
                                </div>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i>
                                    <div><strong>System Status:</strong> All services running normally</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- User Management Section -->
                <section id="users" class="content-section">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-users"></i> User Management</span>
                            <div class="header-actions">
                                <button class="btn btn-primary btn-sm" onclick="openModal('addUserModal')">
                                    <i class="fas fa-user-plus"></i> Add New User
                                </button>
                                <button class="btn btn-secondary btn-sm" onclick="exportUsers()">
                                    <i class="fas fa-download"></i> Export
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- User Statistics -->
                            <div class="user-stats">
                                <div class="user-stat-item">
                                    <span class="stat-value">187</span>
                                    <span class="stat-label">Property Owners</span>
                                </div>
                                <div class="user-stat-item">
                                    <span class="stat-value">15</span>
                                    <span class="stat-label">Assessors</span>
                                </div>
                                <div class="user-stat-item">
                                    <span class="stat-value">5</span>
                                    <span class="stat-label">Administrators</span>
                                </div>
                                <div class="user-stat-item">
                                    <span class="stat-value">23</span>
                                    <span class="stat-label">Pending Approval</span>
                                </div>
                            </div>

                            <!-- User Filters -->
                            <div class="user-filters">
                                <div class="filter-group">
                                    <label>Role Filter:</label>
                                    <select class="form-control" onchange="filterUsers('role', this.value)">
                                        <option value="">All Roles</option>
                                        <option value="owner">Property Owners</option>
                                        <option value="assessor">Assessors</option>
                                        <option value="admin">Administrators</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>Status Filter:</label>
                                    <select class="form-control" onchange="filterUsers('status', this.value)">
                                        <option value="">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>Search:</label>
                                    <input type="text" class="form-control" placeholder="Search users..."
                                        onkeyup="searchUsers(this.value)">
                                </div>
                            </div>

                            <!-- Users Table -->
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Last Login</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTable">
                                    <tr>
                                        <td>1</td>
                                        <td>John Doe</td>
                                        <td>john.doe@email.com</td>
                                        <td><span class="badge badge-owner">Owner</span></td>
                                        <td>-</td>
                                        <td><span class="badge badge-active">Active</span></td>
                                        <td>2 hours ago</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="editUser(1)">Edit</button>
                                            <button class="btn btn-sm btn-warning"
                                                onclick="suspendUser(1)">Suspend</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Maria Santos</td>
                                        <td>maria.santos@assessor.gov</td>
                                        <td><span class="badge badge-assessor">Assessor</span></td>
                                        <td>Assessment & Appraisal Division - Land</td>
                                        <td><span class="badge badge-active">Active</span></td>
                                        <td>1 day ago</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="editUser(2)">Edit</button>
                                            <button class="btn btn-sm btn-info"
                                                onclick="viewUserActivity(2)">Activity</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Other sections with basic structure -->
                <section id="properties" class="content-section">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-building"></i> Property Oversight</span>
                        </div>
                        <div class="card-body">
                            <p class="text-center text-muted">Property management interface coming soon...</p>
                        </div>
                    </div>
                </section>

                <section id="transactions" class="content-section">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-exchange-alt"></i> Transaction Monitor</span>
                        </div>
                        <div class="card-body">
                            <p class="text-center text-muted">Transaction monitoring interface coming soon...</p>
                        </div>
                    </div>
                </section>

                <section id="appointments" class="content-section">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-calendar-check"></i> Appointment Control</span>
                        </div>
                        <div class="card-body">
                            <p class="text-center text-muted">Appointment management interface coming soon...</p>
                        </div>
                    </div>
                </section>

                <section id="reports" class="content-section">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-chart-bar"></i> Reports & Analytics</span>
                        </div>
                        <div class="card-body">
                            <p class="text-center text-muted">Reports and analytics dashboard coming soon...</p>
                        </div>
                    </div>
                </section>

                <section id="system" class="content-section">
                    <div class="card">
                        <div class="card-header">
                            <span><i class="fas fa-server"></i> System Settings</span>
                        </div>
                        <div class="card-body">
                            <p class="text-center text-muted">System configuration interface coming soon...</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="bottom-nav">
        <div class="bottom-nav-menu">
            <a href="#" class="bottom-nav-item active" onclick="showSection('dashboard')">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="bottom-nav-item" onclick="showSection('users')">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="#" class="bottom-nav-item" onclick="showSection('properties')">
                <i class="fas fa-building"></i>
                <span>Properties</span>
            </a>
            <a href="#" class="bottom-nav-item" onclick="showSection('reports')">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
        </div>
    </nav>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dashboard JavaScript
        let currentSection = 'dashboard';
        let currentTheme = 'light';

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
            document.querySelectorAll('.nav-link, .bottom-nav-item').forEach(link => {
                link.classList.remove('active');
            });

            document.querySelectorAll(`[onclick="showSection('${sectionName}')"]`).forEach(link => {
                link.classList.add('active');
            });

            currentSection = sectionName;
        }

        function openModal(modalId) {
            const modalElement = document.getElementById(modalId);
            if (modalElement) {
                modalElement.style.display = 'block';
                document.body.style.overflow = 'hidden';

                // Auto-fill user data when opening profile edit modal
                if (modalId === 'profileEditModal') {
                    loadProfileData();
                }
            } else {
                showAdvancedNotification('Feature Coming Soon', `${modalId} functionality will be available in the next update.`, 'info');
            }
        }

        function showNotifications() {
            showAdvancedNotification('Notifications', 'You have 3 new notifications', 'info');
        }

        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdownMenu');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        // Enhanced notification system
        function showAdvancedNotification(title, message, type = 'info', duration = 5000) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 0.5rem;">
                    <strong style="color: #333;">${title}</strong>
                    <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; margin-left: auto; color: #666;" aria-label="Close"><i class="fas fa-times"></i></button>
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

        function logout() {
            showAdvancedNotification('Logging out...', 'Please wait while we securely log you out.', 'info', 2000);

            // Clear storage
            localStorage.clear();
            sessionStorage.clear();

            // Redirect after delay
            setTimeout(() => {
                window.location.href = '<?= base_url('auth/logout') ?>';
            }, 1000);
        }

        // Utility functions
        function generateSystemReport() {
            showAdvancedNotification('Generating Report', 'System report generation started. You will be notified when complete.', 'info');
        }

        function exportUsers() {
            showAdvancedNotification('Exporting Data', 'User data export has been initiated.', 'info');
        }

        function filterUsers(type, value) {
            showAdvancedNotification('Filter Applied', `Filtering users by ${type}: ${value}`, 'info', 2000);
        }

        function searchUsers(query) {
            if (query.length > 2) {
                console.log('Searching for:', query);
            }
        }

        function editUser(userId) {
            showAdvancedNotification('Edit User', `Opening edit form for user ID: ${userId}`, 'info');
        }

        function suspendUser(userId) {
            showAdvancedNotification('User Action', `User ID ${userId} suspension initiated`, 'warning');
        }

        function viewUserActivity(userId) {
            showAdvancedNotification('User Activity', `Loading activity log for user ID: ${userId}`, 'info');
        }

        function showHelp() {
            showAdvancedNotification('Help & Support', 'Help documentation will open in a new window.', 'info');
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

            const clockElement = document.getElementById('headerClock');
            if (clockElement) {
                clockElement.innerHTML = `${timeString}<br><small>${dateString}</small>`;
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            const dropdown = document.getElementById('profileDropdownMenu');
            const profile = document.querySelector('.user-profile');

            if (!profile.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Initialize
        setInterval(updateHeaderClock, 1000);
        updateHeaderClock();

        // Show welcome notification on load
        setTimeout(() => {
            // Removed dashboard loaded success toast per request
        }, 1000);

        // Profile modal functions
        function loadProfileData() {
            showLoading();

            fetch('/admin/user-data', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success && data.data) {
                        const userData = data.data;

                        // Populate profile edit form fields
                        const firstNameField = document.getElementById('modalFirstName');
                        const lastNameField = document.getElementById('modalLastName');
                        const emailField = document.getElementById('modalEmail');
                        const phoneField = document.getElementById('modalPhone');
                        const addressField = document.getElementById('modalAddress');
                        const profilePicturePreview = document.getElementById('profilePicturePreview');
                        const profilePicturePlaceholder = document.getElementById('profilePicturePlaceholder');

                        if (firstNameField && userData.firstname) {
                            firstNameField.value = userData.firstname;
                        }

                        if (lastNameField && userData.lastname) {
                            lastNameField.value = userData.lastname;
                        }

                        if (emailField && userData.email) {
                            emailField.value = userData.email;
                        }

                        if (phoneField && userData.phone) {
                            phoneField.value = userData.phone;
                        }

                        if (addressField && userData.address) {
                            addressField.value = userData.address;
                        }

                        // Handle profile picture
                        if (userData.profile_picture) {
                            profilePicturePreview.src = userData.profile_picture;
                            profilePicturePreview.style.display = 'block';
                            profilePicturePlaceholder.style.display = 'none';
                            document.getElementById('removePictureBtn').style.display = 'inline-block';
                        } else {
                            profilePicturePreview.style.display = 'none';
                            profilePicturePlaceholder.style.display = 'flex';
                            document.getElementById('removePictureBtn').style.display = 'none';
                        }

                        // Set up profile picture upload handler
                        const profilePictureInput = document.getElementById('profilePictureInput');
                        if (profilePictureInput) {
                            profilePictureInput.onchange = function (e) {
                                const file = e.target.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = function (e) {
                                        profilePicturePreview.src = e.target.result;
                                        profilePicturePreview.style.display = 'block';
                                        profilePicturePlaceholder.style.display = 'none';
                                        document.getElementById('removePictureBtn').style.display = 'inline-block';
                                    };
                                    reader.readAsDataURL(file);
                                }
                            };
                        }
                    } else {
                        showAdvancedNotification('Profile Load Error',
                            'Unable to load your profile information. Please try again.',
                            'warning');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Profile Load Error',
                        'Failed to load your profile information. Please try again.',
                        'error');
                });
        }

        function saveProfileModal() {
            const firstName = document.getElementById('modalFirstName').value.trim();
            const lastName = document.getElementById('modalLastName').value.trim();
            const email = document.getElementById('modalEmail').value.trim();
            const phone = document.getElementById('modalPhone').value.trim();
            const address = document.getElementById('modalAddress').value.trim();

            if (!firstName || !lastName || !email) {
                showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'error');
                return;
            }

            const profileData = {
                firstname: firstName,
                lastname: lastName,
                email: email,
                phone: phone,
                address: address
            };

            showLoading();

            fetch('/admin/profile/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(profileData)
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAdvancedNotification('Success', 'Profile updated successfully', 'success');
                        closeModal('profileEditModal');
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to update profile', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to update profile', 'error');
                });
        }

        function removeProfilePicture() {
            const profilePicturePreview = document.getElementById('profilePicturePreview');
            const profilePicturePlaceholder = document.getElementById('profilePicturePlaceholder');
            const profilePictureInput = document.getElementById('profilePictureInput');
            const removePictureBtn = document.getElementById('removePictureBtn');

            // Reset the file input
            if (profilePictureInput) {
                profilePictureInput.value = '';
            }

            // Hide preview and show placeholder
            profilePicturePreview.style.display = 'none';
            profilePicturePlaceholder.style.display = 'flex';
            removePictureBtn.style.display = 'none';
        }

        function closeModal(modalId) {
            const modalElement = document.getElementById(modalId);
            if (modalElement) {
                modalElement.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }
    </script>
    <?php include APPPATH . 'Views/includes/modals.php'; ?>
</body>

</html>