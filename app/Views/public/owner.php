<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="X-CSRF-TOKEN">
    <title>iAssess - Property Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Import all modular CSS files directly -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner-sidebar-assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/appointments.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/modal-assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/notifications.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/transaction-modal.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/theme-maroon.css') ?>">

    <style>
        /* Owner page: normalize Bootstrap base size to look like 100% on 1366x768 */
        html {
            font-size: 14px;
        }

        /* 14px base makes rem-based UI ~12.5% smaller */
        @media (min-width: 1600px) {
            html {
                font-size: 16px;
            }
        }
    </style>
</head>

<body class="owner-page">
    <script>
        // Silence console noise as early as possible; re-enabled later if DEBUG_LOG is set
        (function() {
            try {
                if (!window.DEBUG_LOG) {
                    const noop = function() {};
                    console.log = noop;
                    console.info = noop;
                    console.debug = noop;
                    console.warn = noop;
                }
            } catch (e) {}
        })();
    </script>

    <!-- Profile Dropdown Styles -->
    <style>
        /* Profile Dropdown Styles */
        .profile-dropdown {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
        }

        .user-profile:hover {
            background: var(--bg-tertiary);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px var(--shadow-hover);
        }

        .user-avatar {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
            overflow: hidden;
        }

        .user-avatar .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .user-avatar.active-ring {
            border: 2px solid #10b981;
        }

        /* Header actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Close button fix */
        .btn-close {
            background-color: transparent;
            /* preserve Bootstrap's default close icon background-image */
            border: none;
            width: 1em;
            height: 1em;
            padding: 0.5rem;
            opacity: .85;
        }

        .btn-close:hover {
            opacity: 1;
        }

        /* Hide any inner <i> icons to avoid conflicts; rely on Bootstrap's close icon */
        .btn-close i {
            display: none;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: var(--text-muted);
        }

        .profile-dropdown-arrow {
            color: var(--text-muted);
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        /* Dropdown Menu */
        .profile-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            min-width: 280px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .profile-dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dropdown-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
            overflow: hidden;
        }

        .dropdown-avatar .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .dropdown-user-info {
            flex: 1;
        }

        .dropdown-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 16px;
        }

        .dropdown-email {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 2px;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border-light);
            margin: 8px 0;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: var(--text-primary);
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .dropdown-item:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
            text-decoration: none;
        }

        .dropdown-item i {
            width: 18px;
            color: var(--text-muted);
            font-size: 16px;
        }

        .dropdown-item span {
            font-size: 14px;
            font-weight: 500;
        }

        /* old .notification-count removed in favor of header icon badges */

        .logout-item {
            color: #ef4444 !important;
        }

        .logout-item:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        .logout-item i {
            color: #ef4444 !important;
        }

        /* Settings Modal Enhancements */
        .settings-section {
            margin-bottom: 20px;
        }

        .settings-section h6 {
            margin-bottom: 15px;
            color: var(--text-primary);
            font-weight: 600;
        }

        .form-check-label {
            color: var(--text-secondary);
            margin-left: 8px;
        }

        .help-section {
            margin-bottom: 20px;
        }

        .help-section h6 {
            color: var(--text-primary);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .help-section ul li {
            margin-bottom: 5px;
        }

        .help-section ul li a {
            color: var(--bg-accent);
            font-size: 14px;
        }

        .help-section ul li a:hover {
            color: var(--bg-accent-hover);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .user-info {
                display: none;
            }

            .profile-dropdown-menu {
                min-width: 250px;
                right: -20px;
            }

            .dropdown-header {
                padding: 15px;
            }

            .dropdown-item {
                padding: 10px 15px;
            }
        }

        /* Profile Picture Upload Styles */
        .profile-picture-section {
            background: var(--bg-secondary);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .profile-picture-container {
            display: inline-block;
            position: relative;
            margin-bottom: 15px;
        }

        .current-profile-picture {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 4px solid var(--border-color);
        }

        .current-profile-picture:hover {
            transform: scale(1.05);
            border-color: var(--bg-accent);
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-avatar-large {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 36px;
            border-radius: 50%;
        }

        .profile-avatar-large.loading {
            background: var(--bg-primary);
            color: var(--bg-accent);
        }

        .profile-picture-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 50%;
            color: white;
        }

        .current-profile-picture:hover .profile-picture-overlay {
            opacity: 1;
        }

        .profile-picture-overlay i {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .profile-picture-overlay span {
            font-size: 12px;
            font-weight: 500;
        }

        .profile-picture-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .profile-picture-actions .btn {
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
        }

        /* Form Section Styling */
        .modal-body h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--border-light);
        }

        .modal-body h6 i {
            color: var(--bg-accent);
            margin-right: 8px;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--bg-accent);
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        }

        /* Loading states */
        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        /* Notification Bell Styles */
        .notification-dropdown {
            position: relative;
        }

        .notification-btn {
            position: relative;
            background: var(--bg-secondary, #f8f9fa);
            border: 1px solid var(--border-color, #dee2e6);
            color: var(--text-primary, #212529);
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-btn:hover {
            background: var(--bg-tertiary, #e9ecef);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px var(--shadow-hover, rgba(0, 0, 0, 0.1));
        }

        .notification-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ef4444;
            color: #fff;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--bg-primary, #ffffff);
        }

        .notification-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--bg-primary, #ffffff);
            border: 1px solid var(--border-color, #dee2e6);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            width: 350px;
            max-height: 400px;
            margin-top: 8px;
            z-index: 1000;
            backdrop-filter: blur(10px);
            /* Transition-friendly hidden state */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity .2s ease, transform .2s ease, visibility 0s linear .2s;
        }

        .notification-dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            transition: opacity .2s ease, transform .2s ease, visibility 0s;
        }

        .notification-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color, #dee2e6);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h6 {
            margin: 0;
            color: var(--text-primary, #212529);
            font-weight: 600;
        }

        .notification-list {
            max-height: 300px;
            overflow-y: auto;
            padding: 8px 0;
        }

        .notification-item {
            padding: 12px 20px;
            border-bottom: 1px solid var(--border-light, #f1f3f4);
            cursor: pointer;
            transition: background-color 0.2s ease;
            display: flex;
            gap: 12px;
        }

        .notification-item:hover {
            background: var(--bg-secondary, #f8f9fa);
        }

        .notification-item.unread {
            background: rgba(99, 102, 241, 0.05);
            border-left: 3px solid var(--bg-accent, #6366f1);
        }

        .notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-primary, #212529);
            margin-bottom: 4px;
        }

        .notification-message {
            font-size: 13px;
            color: var(--text-secondary, #6c757d);
            line-height: 1.4;
            margin-bottom: 4px;
        }

        .notification-time {
            font-size: 11px;
            color: var(--text-muted, #868e96);
        }
    </style>


    <!-- Removed duplicate <body> tag -->
    <!-- Notification Center -->
    <div class="notification-center" id="notificationCenter"></div>
    <div class="dashboard-container fixed-layout">
        <!-- Header -->
        <header class="header">

            <!-- Header Left: brand logo and page title -->
            <div class="header-left">
                <a href="<?= base_url('/') ?>" class="brand" aria-label="iAssess Home">
                    <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" alt="iAssess" class="brand-logo" />
                </a>
                <div class="header-title">
                    <h2 class="brand-title">Owner Dashboard</h2>
                </div>
            </div>

            <div class="header-center">
                <div class="header-clock" id="headerClock">
                    Loading...
                </div>
            </div>
            <div class="header-actions">
                <!-- Notification Bell -->
                <div class="notification-dropdown">
                    <button class="notification-btn" id="notificationBell" type="button" aria-label="Notifications"
                        aria-haspopup="true" aria-expanded="false" aria-controls="notificationDropdownMenu">
                        <i class="fas fa-bell" aria-hidden="true"></i>
                        <span class="notification-badge" id="notificationCount" style="display: none;">0</span>
                    </button>
                    <div class="notification-dropdown-menu" id="notificationDropdownMenu" role="menu"
                        aria-labelledby="notificationBell" tabindex="-1">
                        <div class="notification-header">
                            <h6>Notifications</h6>
                            <button class="btn btn-sm btn-link" type="button" onclick="viewAllNotifications()">View
                                All</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm text-primary" role="status"
                                    aria-label="Loading"></div>
                                <p class="text-muted small mt-2">Loading notifications...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="profile-dropdown">
                    <div class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar active-ring" id="headerProfileAvatar">
                            <?php if (!empty($user['profile_picture'])): ?>
                                <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>"
                                    alt="Profile Picture" class="avatar-img">
                            <?php else: ?>
                                <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?></div>
                            <div class="user-role">Property Owner</div>
                        </div>
                        <i class="fas fa-chevron-down profile-dropdown-arrow"></i>
                    </div>
                    <div class="profile-dropdown-menu modern-dropdown" id="profileDropdownMenu">
                        <!-- Profile Header -->
                        <div class="dropdown-header">
                            <div class="dropdown-avatar" id="dropdownProfileAvatar">
                                <?php if (!empty($user['profile_picture'])): ?>
                                    <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>"
                                        alt="Profile Picture" class="avatar-img">
                                <?php else: ?>
                                    <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown-user-info">
                                <div class="dropdown-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?>
                                </div>
                                <div class="dropdown-email"><?= esc($user['email']) ?></div>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" onclick="openProfileSettings()">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profile</span>
                        </a>
                        <a href="#" class="dropdown-item" onclick="openSettings()">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>

                        <a href="#" class="dropdown-item" onclick="openHelp()">
                            <i class="fas fa-question-circle"></i>
                            <span>Help & Support</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2>Welcome, <?= esc($user['firstname']) ?></h2>
                <p>Manage your properties</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('transactions')">
                        <i class="fas fa-file-alt"></i>
                        Transactions
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('properties')">
                        <i class="fas fa-home"></i>
                        My Properties
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('appointments')">
                        <i class="fas fa-calendar"></i>
                        Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('documents')">
                        <i class="fas fa-file-alt"></i>
                        Documents
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <?php /* Dashboard removed intentionally */ // include APPPATH . 'Views/sections/dashboard.php'; 
            ?>

            <?php include APPPATH . 'Views/sections/properties.php'; ?>

            <?php include APPPATH . 'Views/sections/transactions.php'; ?>

            <?php include APPPATH . 'Views/sections/appointments.php'; ?>

            <?php include APPPATH . 'Views/sections/documents.php'; ?>
        </main>
    </div>

    <!-- Include modals and JavaScript from the original file -->
    <?php include APPPATH . 'Views/includes/modals.php'; ?>
    <?php include APPPATH . 'Views/includes/javascript.php'; ?>

    <!-- Error Handler (Load First) -->
    <script src="<?= base_url('public/asset/js/error-handler.js') ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fallback: expose showSection globally if scripts that define it didn't run
        if (typeof window.showSection !== 'function') {
            window.showSection = function(name) {
                try {
                    var sections = document.querySelectorAll('.content-section');
                    sections.forEach(function(el) {
                        el.classList.remove('active');
                    });
                    var el = document.getElementById(name + '-section') || document.getElementById(name);
                    if (el) {
                        el.classList.add('active');
                    }
                } catch (e) {
                    console.error('showSection fallback error:', e);
                }
            };
        }
        // Ensure Transactions section is shown by default after refresh
        document.addEventListener('DOMContentLoaded', function() {
            try {
                if (typeof showSection === 'function') {
                    showSection('transactions');
                }
            } catch (e) {}
        });
        // CSRF and Sanitization Helpers
        const csrfHeaderName = document.querySelector('meta[name="csrf-header"]')?.content || 'X-CSRF-TOKEN';
        let csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        function getCsrfHeaders(extra = {}) {
            return {
                'X-Requested-With': 'XMLHttpRequest',
                [csrfHeaderName]: csrfToken,
                ...extra
            };
        }

        function refreshCsrfFromResponse(res) {
            try {
                const newToken = res.headers.get(csrfHeaderName);
                if (newToken) {
                    csrfToken = newToken;
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', newToken);
                }
            } catch (_) {}
        }

        function escapeHTML(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Simple in-memory cache for notifications
        const notificationCache = {
            ttlMs: 30000,
            lastListAt: 0,
            list: null,
            lastCountAt: 0,
            unreadCount: null,
        };

        // Profile dropdown functionality
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdownMenu');
            const arrow = document.querySelector('.profile-dropdown-arrow');

            if (dropdown) {
                dropdown.classList.toggle('show');
                if (arrow) {
                    arrow.style.transform = dropdown.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
                }
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const dropdown = document.getElementById('profileDropdownMenu');
            const notificationDropdown = document.querySelector('.notification-dropdown');
            const notificationMenu = document.getElementById('notificationDropdownMenu');

            if (profileDropdown && !profileDropdown.contains(event.target) && dropdown) {
                dropdown.classList.remove('show');
                const arrow = document.querySelector('.profile-dropdown-arrow');
                if (arrow) {
                    arrow.style.transform = 'rotate(0deg)';
                }
            }

            // Close notification dropdown when clicking outside
            if (notificationDropdown && !notificationDropdown.contains(event.target) && notificationMenu) {
                notificationMenu.classList.remove('show');
                const bell = document.getElementById('notificationBell');
                if (bell) bell.setAttribute('aria-expanded', 'false');
            }
        });

        // Notification Bell Functions
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notificationDropdownMenu');
            const isVisible = dropdown.classList.contains('show');

            // Close other dropdowns first
            const profileMenu = document.getElementById('profileDropdownMenu');
            if (profileMenu) {
                profileMenu.classList.remove('show');
            }

            dropdown.classList.toggle('show', !isVisible);
            const bell = document.getElementById('notificationBell');
            if (bell) bell.setAttribute('aria-expanded', (!isVisible).toString());

            if (!isVisible) {
                // Load notifications when opening
                loadNotifications();

                // Add ESC to close
                const escHandler = (e) => {
                    if (e.key === 'Escape') {
                        dropdown.classList.remove('show');
                        if (bell) bell.setAttribute('aria-expanded', 'false');
                        document.removeEventListener('keydown', escHandler);
                        bell?.focus();
                    }
                };
                document.addEventListener('keydown', escHandler);
            }
        }

        function loadNotifications() {
            const notificationList = document.getElementById('notificationList');
            if (!notificationList) return;

            // Show loading
            notificationList.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                        <p class="text-muted small">Loading notifications...</p>
                    </div>
                `;

            // Fetch notifications from API with lightweight payload
            fetch('<?= base_url('owner/notifications') ?>', {
                    method: 'GET',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayNotifications(data.notifications);
                        updateNotificationCount(data.unread_count);
                    } else {
                        notificationList.innerHTML = `
                            <div class="text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-2x text-muted mb-2"></i>
                                <p class="text-muted">Failed to load notifications</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    showAdvancedNotification('Error', 'Failed to load notifications', 'error', 5000);
                    notificationList.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Error loading notifications</p>
                        </div>
                    `;
                });
        }

        // Keep a fast lookup for the last fetched notifications
        const latestNotifications = new Map();

        function displayNotifications(notifications) {
            const notificationList = document.getElementById('notificationList');
            if (!notificationList) return;

            if (notifications.length === 0) {
                notificationList.innerHTML = `
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <h6>No notifications</h6>
                        <p>You're all caught up!</p>
                    </div>
                `;
                return;
            }

            let html = '';
            notifications.forEach(notification => {
                // Cache for click handling and deep-linking
                try {
                    latestNotifications.set(notification.id, notification);
                } catch (_) {}

                const iconClass = getNotificationTypeIcon(notification.type);
                const iconType = getNotificationIconType(notification.type);

                // Build enhanced message with related entity details
                let enhancedMessage = escapeHTML(notification.message);
                let entityDetails = '';

                if (notification.property) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-map-marker-alt"></i> ${escapeHTML(notification.property.address)}</div>`;
                }

                if (notification.transaction) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-file-alt"></i> ${escapeHTML(notification.transaction.code)} - ${escapeHTML(notification.transaction.status)}`;
                    if (notification.transaction.progress) {
                        entityDetails += ` (${notification.transaction.progress}% complete)`;
                    }
                    entityDetails += `</div>`;
                }

                if (notification.appointment) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-calendar"></i> ${escapeHTML(notification.appointment.date)} at ${escapeHTML(notification.appointment.time)}</div>`;
                }

                if (notification.assessment) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-clipboard-check"></i> Status: ${escapeHTML(notification.assessment.status)}`;
                    if (notification.assessment.assessed_value) {
                        entityDetails += ` - Value: ₱${parseFloat(notification.assessment.assessed_value).toLocaleString()}`;
                    }
                    entityDetails += `</div>`;
                }

                if (notification.document) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-file"></i> ${escapeHTML(notification.document.type)} - ${escapeHTML(notification.document.verification_status)}</div>`;
                }

                if (notification.assessor) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-user"></i> Assessor: ${escapeHTML(notification.assessor.name)}</div>`;
                }

                // Fallback if no embedded details but related_type/id present
                if (!entityDetails && notification.related_type) {
                    const rt = String(notification.related_type);
                    const rid = notification.related_id || '';
                    const typeIcon = {
                        'document': 'fa-file',
                        'transaction': 'fa-file-invoice-dollar',
                        'appointment': 'fa-calendar',
                        'assessment': 'fa-clipboard-check',
                        'property': 'fa-home'
                    } [rt] || 'fa-link';
                    const label = rt.charAt(0).toUpperCase() + rt.slice(1).replace('_', ' ');
                    entityDetails = `<div class="notification-meta"><i class="fas ${typeIcon}"></i> ${label} ${rid ? '#' + rid : ''}</div>`;
                }

                html += `
                    <div class="notification-item ${!notification.is_read ? 'unread' : 'read'}" onclick="handleNotificationClick(${notification.id})">
                        <div class="notification-icon ${iconType}">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="notification-content-wrapper">
                            <div class="notification-title">${escapeHTML(notification.title)}</div>
                            <div class="notification-message">${enhancedMessage}</div>
                            ${entityDetails}
                            <div class="notification-time">${escapeHTML(notification.time_ago)}</div>
                        </div>
                    </div>
                `;
            });

            notificationList.innerHTML = html;
        }

        function getNotificationTypeIcon(type) {
            const map = {
                // Generic
                'success': 'fa-check-circle',
                'info': 'fa-info-circle',
                'warning': 'fa-exclamation-triangle',
                'error': 'fa-times-circle',
                // Domain-specific
                'document_verification': 'fa-file-circle-check',
                'transaction_update': 'fa-file-invoice-dollar',
                'appointment_reminder': 'fa-calendar-check',
                'appointment_update': 'fa-calendar-alt',
                'assessment_update': 'fa-clipboard-check',
                'property_update': 'fa-home'
            };
            return map[type] || 'fa-bell';
        }

        function getNotificationTypeColor(type) {
            const map = {
                // Generic
                'success': '#10b981',
                'info': '#3b82f6',
                'warning': '#f59e0b',
                'error': '#ef4444',
                // Domain-specific accents
                'document_verification': '#0ea5e9',
                'transaction_update': '#8b5cf6',
                'appointment_reminder': '#06b6d4',
                'appointment_update': '#2563eb',
                'assessment_update': '#f59e0b',
                'property_update': '#22c55e'
            };
            return map[type] || '#6b7280';
        }

        function getNotificationIconType(type) {
            const map = {
                // Generic
                'success': 'success',
                'info': 'info',
                'warning': 'warning',
                'error': 'error',
                // Domain-specific
                'document_verification': 'document',
                'transaction_update': 'transaction',
                'appointment_reminder': 'appointment',
                'appointment_update': 'appointment',
                'assessment_update': 'info',
                'property_update': 'success',
                'system_announcement': 'info',
                'payment_reminder': 'warning'
            };
            return map[type] || 'info';
        }

        async function handleNotificationClick(notificationId) {
            try {
                // Optimistic UI: mark as read immediately
                markNotificationAsRead(notificationId);

                // Get lightweight item for navigation hint (if available)
                const listItem = (typeof latestNotifications !== 'undefined') ? latestNotifications.get(notificationId) : null;

                // Fetch full details
                const res = await fetch(`<?= base_url('owner/notifications/details/') ?>${notificationId}`, {
                    method: 'GET',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                });
                refreshCsrfFromResponse(res);
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Failed to load notification details');

                openNotificationDetailsModal(listItem, data.notification);
            } catch (err) {
                console.error('Notification click failed:', err);
                showAdvancedNotification('Error', 'Failed to open notification details', 'error', 4000);
            }
        }

        function openNotificationDetailsModal(notification, details) {
            // Build a simple, informative modal
            const title = escapeHTML(notification?.title || details?.title || 'Notification');
            const message = escapeHTML(notification?.message || details?.message || '');
            const timeAgo = escapeHTML(notification?.time_ago || '');

            // contextual fields
            const parts = [];
            if (notification?.property?.address || details?.property?.full_address) {
                const address = escapeHTML(notification?.property?.address || details?.property?.full_address || '');
                parts.push(`<li><i class="fas fa-location-dot me-2"></i>${address}</li>`);
            }
            if (notification?.transaction?.code || details?.transaction?.transaction_code) {
                const code = escapeHTML(notification?.transaction?.code || details?.transaction?.transaction_code || '');
                const status = escapeHTML(notification?.transaction?.status || details?.transaction?.status || '');
                parts.push(`<li><i class="fas fa-file-invoice-dollar me-2"></i>${code} ${status ? '(' + status + ')' : ''}</li>`);
            }
            if (notification?.appointment || details?.appointment) {
                const appt = notification?.appointment || details?.appointment || {};
                const date = escapeHTML(appt.date || appt.appointment_date || '');
                const time = escapeHTML(appt.time || appt.appointment_time || '');
                const status = escapeHTML(appt.status || appt.appointment_status || '');
                parts.push(`<li><i class="fas fa-calendar me-2"></i>${date} ${time ? 'at ' + time : ''} ${status ? '(' + status + ')' : ''}</li>`);
            }
            if (notification?.assessment || details?.assessment) {
                const a = notification?.assessment || details?.assessment || {};
                const status = escapeHTML(a.status || '');
                const val = (a.assessed_value != null) ? ` - ₱${parseFloat(a.assessed_value).toLocaleString()}` : '';
                parts.push(`<li><i class="fas fa-clipboard-check me-2"></i>${status}${val}</li>`);
            }
            if (notification?.document || details?.document) {
                const d = notification?.document || details?.document || {};
                const type = escapeHTML(d.type || d.document_type || 'Document');
                const v = escapeHTML(d.verification_status || d.status || '');
                parts.push(`<li><i class="fas fa-file me-2"></i>${type} ${v ? '(' + v + ')' : ''}</li>`);
            }
            if (notification?.assessor?.name || details?.assessor_name) {
                const name = escapeHTML(notification?.assessor?.name || details?.assessor_name || '');
                parts.push(`<li><i class="fas fa-user-tie me-2"></i>Assessor: ${name}</li>`);
            }

            const metaList = parts.length ? `<ul class="mb-0 small text-secondary">${parts.join('')}</ul>` : '';

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-bell me-2"></i>${title}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2">${message}</div>
                            ${metaList}
                            ${timeAgo ? `<div class="mt-3 small text-muted"><i class=\"far fa-clock me-1\"></i>${timeAgo}</div>` : ''}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            ${buildNavigateButtonHtml(notification)}
                        </div>
                    </div>
                </div>`;
            document.body.appendChild(modal);
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
            modal.addEventListener('hidden.bs.modal', () => {
                document.body.removeChild(modal);
            });
        }

        function buildNavigateButtonHtml(notification) {
            const nav = notification?.navigate;
            if (!nav) return '';
            const label = nav.section ? `Open ${nav.section.charAt(0).toUpperCase() + nav.section.slice(1)}` : 'Open';
            return `<button type="button" class="btn btn-primary" onclick='navigateToNotification(${JSON.stringify({ id: notification?.id || null }).replace(/'/g, "&apos;")})'>${label}</button>`;
        }

        function navigateToNotification(ref) {
            try {
                const n = latestNotifications.get(ref?.id);
                const section = n?.navigate?.section;
                if (section) {
                    // Switch SPA section; avoid full page route until deep links are implemented
                    showSection(section);
                } else {
                    // Fallback to dashboard
                    showSection('dashboard');
                }
            } catch (_) {
                showSection('dashboard');
            }
            // Close any open modals
            const open = document.querySelector('.modal.show');
            if (open) bootstrap.Modal.getInstance(open).hide();
        }

        function markNotificationAsRead(notificationId) {
            // Update UI immediately - mark as read but don't remove
            const notificationItem = document.querySelector(`[onclick="handleNotificationClick(${notificationId})"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
                notificationItem.classList.add('read');
            }

            // Also update in modal if open
            const modalItem = document.querySelector(`[data-id="${notificationId}"]`);
            if (modalItem) {
                modalItem.classList.remove('unread');
                modalItem.classList.add('read');
            }

            // Send to backend
            fetch(`<?= base_url('owner/notification/mark-as-read/') ?>${notificationId}`, {
                    method: 'POST',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateNotificationCount(data.unread_count);
                    } else {
                        console.error('Failed to mark notification as read:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
        }

        function markAllNotificationsRead() {
            // Update UI - mark all as read but don't remove
            const unreadNotifications = document.querySelectorAll('.notification-item.unread');
            unreadNotifications.forEach(item => {
                item.classList.remove('unread');
                item.classList.add('read');
            });

            // Send to backend
            fetch('<?= base_url('owner/notification/mark-all-as-read') ?>', {
                    method: 'POST',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateNotificationCount(data.unread_count);
                        showAdvancedNotification('Success', 'All notifications marked as read', 'success', 2000);
                    } else {
                        console.error('Failed to mark all notifications as read:', data.message);
                        showAdvancedNotification('Error', 'Failed to mark all notifications as read', 'error', 3000);
                    }
                })
                .catch(error => {
                    console.error('Error marking all notifications as read:', error);
                    showAdvancedNotification('Error', 'Failed to mark all notifications as read', 'error', 3000);
                });
        }

        function updateNotificationCount(count = null) {
            if (count === null) {
                // Fetch count from API
                const now = Date.now();
                if (notificationCache.unreadCount !== null && (now - notificationCache.lastCountAt) < notificationCache.ttlMs) {
                    updateBadge(notificationCache.unreadCount);
                    return;
                }
                fetch('<?= base_url('owner/notifications/count') ?>', {
                        method: 'GET',
                        headers: getCsrfHeaders({
                            'Content-Type': 'application/json'
                        })
                    })
                    .then(response => {
                        refreshCsrfFromResponse(response);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            notificationCache.unreadCount = data.unread_count;
                            notificationCache.lastCountAt = Date.now();
                            updateBadge(data.unread_count);
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching notification count:', error);
                    });
            } else {
                updateBadge(count);
            }
        }

        function updateBadge(unreadCount) {
            const badge = document.getElementById('notificationCount');
            if (badge) {
                badge.textContent = unreadCount;
                badge.style.display = unreadCount > 0 ? 'flex' : 'none';
            }
        }

        function openNotificationsModal() {
            // Close notification dropdown
            const ndm = document.getElementById('notificationDropdownMenu');
            if (ndm) ndm.classList.remove('show');

            // Create and show notifications modal
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-bell me-2"></i>All Notifications
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary btn-sm active" onclick="filterNotifications('all')">All</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterNotifications('unread')">Unread</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterNotifications('read')">Read</button>
                                    </div>
                                    <button class="btn btn-sm btn-primary" onclick="markAllNotificationsRead()">
                                        <i class="fas fa-check-double me-1"></i>Mark All Read
                                    </button>
                                </div>
                                <div id="allNotificationsList" class="notification-list" style="max-height: 400px; overflow-y: auto;">
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <p class="text-muted mt-2">Loading all notifications...</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            // Load all notifications
            setTimeout(() => {
                loadAllNotifications();
            }, 500);

            // Remove modal when closed
            modal.addEventListener('hidden.bs.modal', function() {
                document.body.removeChild(modal);
            });
        }

        function loadAllNotifications() {
            // Fetch all notifications with enhanced details from API
            fetch('<?= base_url('owner/notifications/all') ?>?with_details=1', {
                    method: 'GET',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displayAllNotifications(data.notifications);
                    } else {
                        document.getElementById('allNotificationsList').innerHTML = `
                            <div class="text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                                <h5>Failed to load notifications</h5>
                                <p class="text-muted">${data.message}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error loading all notifications:', error);
                    document.getElementById('allNotificationsList').innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                            <h5>Error loading notifications</h5>
                            <p class="text-muted">Please try again later</p>
                        </div>
                    `;
                });
        }

        function displayAllNotifications(notifications) {
            const container = document.getElementById('allNotificationsList');
            if (!container) return;

            if (notifications.length === 0) {
                container.innerHTML = `
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <h6>No notifications</h6>
                        <p>You're all caught up!</p>
                    </div>
                `;
                return;
            }

            let html = '';
            notifications.forEach(notification => {
                // Cache for click handling
                try {
                    latestNotifications.set(notification.id, notification);
                } catch (_) {}

                const iconClass = getNotificationTypeIcon(notification.type);
                const iconType = getNotificationIconType(notification.type);
                const title = escapeHTML(notification.title);
                const message = escapeHTML(notification.message);
                const timeAgo = escapeHTML(notification.time_ago);

                // Build enhanced message with related entity details
                let entityDetails = '';
                if (notification.property) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-map-marker-alt"></i> ${escapeHTML(notification.property.address)}</div>`;
                }
                if (notification.transaction) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-file-alt"></i> ${escapeHTML(notification.transaction.code)} - ${escapeHTML(notification.transaction.status)}</div>`;
                }
                if (notification.appointment) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-calendar"></i> ${escapeHTML(notification.appointment.date)} at ${escapeHTML(notification.appointment.time)}</div>`;
                }

                html += `
                    <div class="notification-item ${!notification.is_read ? 'unread' : 'read'}" data-id="${notification.id}" onclick="handleNotificationClick(${notification.id})">
                        <div class="notification-icon ${iconType}">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="notification-content-wrapper">
                            <div class="notification-title">${title}</div>
                            <div class="notification-message">${message}</div>
                            ${entityDetails}
                            <div class="notification-time">${timeAgo}</div>
                        </div>
                        <div class="notification-actions" onclick="event.stopPropagation()">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    ${!notification.is_read ? '<li><a class="dropdown-item" href="#" onclick="markNotificationAsRead(' + notification.id + ')"><i class="fas fa-check me-2"></i>Mark as read</a></li>' : '<li><a class="dropdown-item" href="#" onclick="markNotificationAsUnread(' + notification.id + ')"><i class="fas fa-envelope me-2"></i>Mark as unread</a></li>'}
                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteNotification(' + notification.id + ')"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function filterNotifications(filter) {
            // Update button states
            document.querySelectorAll('.btn-group .btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filter notifications
            const notifications = document.querySelectorAll('#allNotificationsList .notification-item');
            notifications.forEach(notification => {
                const isUnread = notification.classList.contains('unread');

                switch (filter) {
                    case 'unread':
                        notification.style.display = isUnread ? 'flex' : 'none';
                        break;
                    case 'read':
                        notification.style.display = !isUnread ? 'flex' : 'none';
                        break;
                    default:
                        notification.style.display = 'flex';
                }
            });
        }

        function markNotificationAsUnread(notificationId) {
            // Update UI immediately - mark as unread
            const notificationItem = document.querySelector(`[onclick="handleNotificationClick(${notificationId})"]`);
            if (notificationItem) {
                notificationItem.classList.remove('read');
                notificationItem.classList.add('unread');
            }

            // Also update in modal if open
            const modalItem = document.querySelector(`[data-id="${notificationId}"]`);
            if (modalItem) {
                modalItem.classList.remove('read');
                modalItem.classList.add('unread');
            }

            // Send to backend (we'll need to create this endpoint)
            fetch(`<?= base_url('owner/notification/mark-as-unread/') ?>${notificationId}`, {
                    method: 'POST',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateNotificationCount(data.unread_count);
                        showAdvancedNotification('Success', 'Notification marked as unread', 'success', 2000);
                    } else {
                        console.error('Failed to mark notification as unread:', data.message);
                        showAdvancedNotification('Error', 'Failed to mark as unread', 'error', 3000);
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as unread:', error);
                    showAdvancedNotification('Error', 'Failed to mark as unread', 'error', 3000);
                });
        }

        function deleteNotification(notificationId) {
            if (confirm('Are you sure you want to delete this notification?')) {
                // Send to backend
                fetch(`<?= base_url('owner/notification/delete/') ?>${notificationId}`, {
                        method: 'DELETE',
                        headers: getCsrfHeaders({
                            'Content-Type': 'application/json'
                        })
                    })
                    .then(response => {
                        refreshCsrfFromResponse(response);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Remove from UI
                            const notifications = document.querySelectorAll(`[data-id="${notificationId}"]`);
                            notifications.forEach(notification => {
                                notification.remove();
                            });

                            // Update count
                            updateNotificationCount(data.unread_count);

                            // Show confirmation
                            showAdvancedNotification('Success', 'Notification deleted', 'success', 2000);
                        } else {
                            showAdvancedNotification('Error', data.message || 'Failed to delete notification', 'error', 3000);
                        }
                    })
                    .catch(error => {
                        console.error('Error deleting notification:', error);
                        showAdvancedNotification('Error', 'Failed to delete notification', 'error', 3000);
                    });
            }
        }

        // Initialize notifications on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Load initial notification count
            updateNotificationCount();

            // Simulate periodic notification checks (every 30 seconds)
            setInterval(() => {
                updateNotificationCount();
            }, 30000);

            const bell = document.getElementById('notificationBell');
            if (bell) bell.addEventListener('click', function(e) {
                // Prevent the global document click handler from immediately closing the menu
                e.stopPropagation();
                toggleNotificationDropdown();
            });

            // Prevent clicks inside the dropdown menu from bubbling to the document and closing it
            const ndm = document.getElementById('notificationDropdownMenu');
            if (ndm) ndm.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });

        function viewAllNotifications() {
            openNotificationsModal();
        }

        // Profile dropdown functions
        function openProfileSettings() {
            // Close dropdown first
            toggleProfileDropdown();

            // Create and show profile settings modal
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content profile-modal">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-user-edit me-2"></i>Edit Profile
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="profileForm">
                                <!-- Profile Section -->
                                <div class="profile-section mb-4">
                                    <div class="section-header">
                                        <h6 class="section-title">
                                            <i class="fas fa-user text-primary me-2"></i>Profile Information
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-lg-3 text-center">
                                            <div class="profile-picture-section">
                                                <div class="current-profile-picture" id="currentProfilePicture">
                                                    <?php if (!empty($user['profile_picture'])): ?>
                                                                                                            <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>" alt="Profile Picture" class="profile-img">
                                                    <?php else: ?>
                                                                                                            <div class="profile-avatar-large">
                                                                                                                <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                                                                                                            </div>
                                                    <?php endif; ?>
                                                    <div class="profile-picture-overlay">
                                                        <i class="fas fa-camera"></i>
                                                        <span>Change Photo</span>
                                                    </div>
                                                </div>
                                                <input type="file" id="profilePictureInput" accept="image/*" style="display: none;">
                                                <div class="picture-actions mt-2">
                                                    <button type="button" class="btn btn-sm btn-primary" onclick="selectProfilePicture()">
                                                        <i class="fas fa-upload me-1"></i>Upload
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger ms-1" onclick="removeProfilePicture()">
                                                        <i class="fas fa-trash me-1"></i>Remove
                                                    </button>
                                                </div>
                                                <small class="text-muted d-block mt-1">PNG/JPEG, max 5MB</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-9">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">First Name *</label>
                                                    <input type="text" class="form-control" id="firstName" value="<?= esc($user['firstname']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Last Name *</label>
                                                    <input type="text" class="form-control" id="lastName" value="<?= esc($user['lastname']) ?>" required>
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="form-label fw-semibold">Email Address *</label>
                                                    <input type="email" class="form-control" id="email" value="<?= esc($user['email']) ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Username</label>
                                                    <input type="text" class="form-control bg-light" value="<?= esc($user['username'] ?? '') ?>" readonly>
                                                    <small class="text-muted">Cannot be changed</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Role</label>
                                                    <div class="form-control bg-light d-flex align-items-center">
                                                        <span class="badge bg-primary"><?= esc(ucfirst($user['role'] ?? 'owner')) ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Status</label>
                                                    <div class="form-control bg-light d-flex align-items-center">
                                                        <span class="badge bg-success"><?= esc(ucfirst($user['status'] ?? 'active')) ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Member Since</label>
                                                    <div class="form-control bg-light">
                                                        <?= !empty($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : 'N/A' ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Section -->
                                <div class="profile-section mb-4">
                                    <div class="section-header">
                                        <h6 class="section-title">
                                            <i class="fas fa-address-book text-info me-2"></i>Contact Information
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Primary Phone</label>
                                            <input type="tel" class="form-control" id="phone" value="<?= esc($user['phone'] ?? '') ?>" placeholder="+63 9XX XXX XXXX">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Alternate Phone</label>
                                            <input type="tel" class="form-control" id="altPhone" value="<?= esc($user['alt_phone'] ?? '') ?>" placeholder="Optional alternate number">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Address Line 1</label>
                                            <input type="text" class="form-control" id="addressLine1" value="<?= esc($user['address_line1'] ?? '') ?>" placeholder="House/Unit Number, Street Name">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Address Line 2</label>
                                            <input type="text" class="form-control" id="addressLine2" value="<?= esc($user['address_line2'] ?? '') ?>" placeholder="Subdivision, Village, etc. (Optional)">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Barangay</label>
                                            <input type="text" class="form-control" id="barangay" value="<?= esc($user['barangay'] ?? '') ?>" placeholder="Barangay">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">City/Municipality</label>
                                            <input type="text" class="form-control" id="city" value="<?= esc($user['city'] ?? 'Iriga City') ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold">Province</label>
                                            <input type="text" class="form-control" id="province" value="<?= esc($user['province'] ?? 'Camarines Sur') ?>">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label fw-semibold">ZIP</label>
                                            <input type="text" class="form-control" id="zip" value="<?= esc($user['zip'] ?? '') ?>" placeholder="4431">
                                        </div>
                                    </div>
                                </div>

                                <!-- Preferences Section -->
                                <div class="profile-section">
                                    <div class="section-header">
                                        <h6 class="section-title">
                                            <i class="fas fa-cog text-warning me-2"></i>Preferences & Settings
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Language Preference</label>
                                            <select class="form-select" id="language">
                                                <option value="en" <?= ($user['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                                                <option value="tl" <?= ($user['language'] ?? 'en') === 'tl' ? 'selected' : '' ?>>Filipino (Tagalog)</option>
                                                <option value="es" <?= ($user['language'] ?? 'en') === 'es' ? 'selected' : '' ?>>Español (Spanish)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Time Zone</label>
                                            <select class="form-select" id="timezone">
                                                <option value="Asia/Manila" selected>Philippines (GMT+8)</option>
                                                <option value="UTC">UTC (GMT+0)</option>
                                                <option value="Asia/Tokyo">Japan (GMT+9)</option>
                                                <option value="America/New_York">Eastern US (GMT-5)</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold mb-3">Notification Preferences</label>
                                            <div class="notification-settings">
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" id="prefEmailNotif" <?= !isset($user['pref_email_notif']) || $user['pref_email_notif'] ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="prefEmailNotif">
                                                        <strong>Email Notifications</strong>
                                                        <small class="d-block text-muted">Receive updates via email</small>
                                                    </label>
                                                </div>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" id="prefSmsNotif" <?= !empty($user['pref_sms_notif']) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="prefSmsNotif">
                                                        <strong>SMS Notifications</strong>
                                                        <small class="d-block text-muted">Receive critical updates via SMS</small>
                                                    </label>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="prefAppointmentReminder" <?= !empty($user['pref_appointment_reminder']) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="prefAppointmentReminder">
                                                        <strong>Appointment Reminders</strong>
                                                        <small class="d-block text-muted">Get reminded about upcoming appointments</small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="saveProfileChanges()">
                                <i class="fas fa-save me-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            // Add click event listener to profile picture after modal is shown
            setTimeout(() => {
                const profilePictureContainer = document.getElementById('currentProfilePicture');
                if (profilePictureContainer) {
                    profilePictureContainer.addEventListener('click', selectProfilePicture);
                }
            }, 100);

            // Remove modal from DOM when closed
            modal.addEventListener('hidden.bs.modal', function() {
                document.body.removeChild(modal);
            });
        }

        function openSettings() {
            toggleProfileDropdown();

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-cog me-2"></i>Settings
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="settings-section">
                                <h6>Notification Preferences</h6>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                    <label class="form-check-label" for="emailNotifications">Email Notifications</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="smsNotifications">
                                    <label class="form-check-label" for="smsNotifications">SMS Notifications</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="appointmentReminders" checked>
                                    <label class="form-check-label" for="appointmentReminders">Appointment Reminders</label>
                                </div>
                            </div>
                            <hr>
                            <div class="settings-section">
                                <h6>Privacy Settings</h6>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="publicProfile">
                                    <label class="form-check-label" for="publicProfile">Public Profile</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="shareData">
                                    <label class="form-check-label" for="shareData">Share Data for Analytics</label>
                                </div>
                            </div>
                            <hr>
                            <div class="settings-section">
                                <h6><i class="fas fa-shield-alt me-2"></i>Security</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <button class="btn btn-outline-primary w-100 mb-2" onclick="openChangePasswordModal()">
                                            <i class="fas fa-key me-2"></i>Change Password
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-outline-success w-100 mb-2" onclick="enable2FA()">
                                            <i class="fas fa-mobile-alt me-2"></i>Enable 2FA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="saveSettings()">Save Settings</button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            modal.addEventListener('hidden.bs.modal', function() {
                document.body.removeChild(modal);
            });
        }

        function openChangePasswordModal() {
            toggleProfileDropdown();

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-key me-2"></i>Change Password
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="changePasswordForm">
                                <div class="row g-4">
                                    <div class="col-md-7">
                                        <div class="mb-3">
                                            <label for="currentPassword" class="form-label">
                                                <i class="fas fa-lock me-1"></i>Current Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="currentPassword" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('currentPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="newPassword" class="form-label">
                                                <i class="fas fa-key me-1"></i>New Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="newPassword" required 
                                                       minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[@$!%*?&])[A-Za-z\\d@$!%*?&]{8,}$">
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('newPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="password-strength mt-2">
                                                <div class="progress" style="height: 6px;">
                                                    <div id="passwordStrengthBar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                                </div>
                                                <small id="passwordStrengthText" class="text-muted">Enter a password to see strength</small>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">
                                                <i class="fas fa-check-circle me-1"></i>Confirm New Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="confirmPassword" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('confirmPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div id="passwordMatchMessage" class="form-text"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="p-3 border rounded-3" style="background: var(--bg-secondary);">
                                            <h6 class="mb-2"><i class="fas fa-shield-alt me-2"></i>Password requirements</h6>
                                            <ul class="list-unstyled small mb-0" id="passwordRequirements">
                                                <li class="mb-1" data-req="length"><i class="far fa-circle me-2"></i>At least 8 characters</li>
                                                <li class="mb-1" data-req="lower"><i class="far fa-circle me-2"></i>One lowercase letter</li>
                                                <li class="mb-1" data-req="upper"><i class="far fa-circle me-2"></i>One uppercase letter</li>
                                                <li class="mb-1" data-req="number"><i class="far fa-circle me-2"></i>One number</li>
                                                <li class="mb-1" data-req="special"><i class="far fa-circle me-2"></i>One special character (@$!%*?&)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button id="changePasswordSubmit" type="button" class="btn btn-primary" onclick="submitPasswordChange()" disabled>
                                <i class="fas fa-save me-1"></i>Change Password
                            </button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            // Add password validation listeners
            const newPasswordInput = modal.querySelector('#newPassword');
            const confirmPasswordInput = modal.querySelector('#confirmPassword');
            const currentPasswordInput = modal.querySelector('#currentPassword');
            const submitBtn = modal.querySelector('#changePasswordSubmit');

            newPasswordInput.addEventListener('input', function() {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
                updateSubmitState();
            });

            confirmPasswordInput.addEventListener('input', function() {
                checkPasswordMatch();
                updateSubmitState();
            });

            currentPasswordInput.addEventListener('input', updateSubmitState);

            modal.addEventListener('hidden.bs.modal', function() {
                document.body.removeChild(modal);
            });
        }

        function openHelp() {
            toggleProfileDropdown();

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-question-circle me-2"></i>Help & Support
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="help-section">
                                        <h6><i class="fas fa-book me-2"></i>User Guide</h6>
                                        <ul class="list-unstyled">
                                            <li><a href="#" class="text-decoration-none">Getting Started</a></li>
                                            <li><a href="#" class="text-decoration-none">Managing Properties</a></li>
                                            <li><a href="#" class="text-decoration-none">Booking Appointments</a></li>
                                            <li><a href="#" class="text-decoration-none">Tracking Applications</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="help-section">
                                        <h6><i class="fas fa-phone me-2"></i>Contact Information</h6>
                                        <p><strong>City Assessor's Office</strong><br>
                                        Iriga City Hall<br>
                                        Phone: (054) 299-8888<br>
                                        Email: assessor@irigacity.gov.ph</p>
                                        
                                        <h6><i class="fas fa-clock me-2"></i>Office Hours</h6>
                                        <p>Monday - Friday: 8:00 AM - 5:00 PM<br>
                                        Saturday: 8:00 AM - 12:00 PM</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="help-section">
                                <h6><i class="fas fa-envelope me-2"></i>Send us a Message</h6>
                                <form id="helpForm">
                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <select class="form-select">
                                            <option>General Inquiry</option>
                                            <option>Technical Support</option>
                                            <option>Property Assessment</option>
                                            <option>Account Issues</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message</label>
                                        <textarea class="form-control" rows="4" placeholder="Describe your issue or question..."></textarea>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="sendHelpMessage()">Send Message</button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            modal.addEventListener('hidden.bs.modal', function() {
                document.body.removeChild(modal);
            });
        }

        function confirmLogout() {
            toggleProfileDropdown();

            if (confirm('Are you sure you want to logout?')) {
                // Show loading state
                const loadingToast = document.createElement('div');
                loadingToast.className = 'toast position-fixed top-0 end-0 m-3';
                loadingToast.innerHTML = `
                    <div class="toast-body d-flex align-items-center">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        Logging out...
                    </div>
                `;
                document.body.appendChild(loadingToast);
                const toast = new bootstrap.Toast(loadingToast);
                toast.show();

                // Redirect to logout
                setTimeout(() => {
                    window.location.href = '<?= base_url('auth/logout') ?>';
                }, 1000);
            }
        }

        // Profile picture functions
        function selectProfilePicture() {
            const input = document.getElementById('profilePictureInput');
            input.onchange = function(event) {
                const file = event.target.files[0];
                if (file) {
                    handleProfilePictureUpload(file);
                }
            };
            input.click();
        }

        function handleProfilePictureUpload(file) {
            // Validate file type - only PNG and JPEG allowed
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                showAdvancedNotification(
                    'Invalid File Format',
                    'Please select a PNG or JPEG image file only.',
                    'error',
                    4000
                );
                return;
            }

            // Validate file size (5MB max)
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes
            if (file.size > maxSize) {
                showAdvancedNotification(
                    'File Too Large',
                    'Profile picture must be less than 5MB in size.',
                    'error',
                    4000
                );
                return;
            }

            // Show success notification for valid file
            showAdvancedNotification(
                'Processing Image',
                'Preparing your profile picture for upload...',
                'info',
                2000
            );

            // Show loading state
            const container = document.getElementById('currentProfilePicture');
            const originalContent = container.innerHTML;

            container.innerHTML = `
                <div class="profile-avatar-large loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;

            // Create preview
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update preview
                container.innerHTML = `
                    <img src="${e.target.result}" alt="Profile Picture" class="profile-img">
                    <div class="profile-picture-overlay">
                        <i class="fas fa-camera"></i>
                        <span>Change Photo</span>
                    </div>
                `;

                // Store the file data for later upload
                window.pendingProfilePicture = {
                    file: file,
                    dataUrl: e.target.result
                };

                showAdvancedNotification(
                    'Image Ready',
                    'Profile picture is ready for upload. Click "Save Changes" to confirm.',
                    'success',
                    3000
                );
            };

            reader.onerror = function() {
                container.innerHTML = originalContent;
                showAdvancedNotification(
                    'Upload Error',
                    'Failed to process the image file. Please try again.',
                    'error',
                    3000
                );
            };

            reader.readAsDataURL(file);
        }

        async function removeProfilePicture() {
            if (confirm('Are you sure you want to remove your profile picture?')) {
                try {
                    showAdvancedNotification(
                        'Removing Picture',
                        'Please wait while we remove your profile picture...',
                        'info',
                        2000
                    );

                    const response = await fetch('<?= base_url('owner/remove-profile-picture') ?>', {
                        method: 'DELETE',
                        headers: getCsrfHeaders({
                            'Content-Type': 'application/json'
                        })
                    });
                    refreshCsrfFromResponse(response);
                    const data = await response.json();

                    if (data.success) {
                        // Update profile picture display to show initials
                        updateProfilePictureDisplay(null);

                        showAdvancedNotification(
                            'Picture Removed',
                            'Your profile picture has been removed successfully!',
                            'success',
                            3000
                        );
                    } else {
                        throw new Error(data.message || 'Failed to remove profile picture');
                    }
                } catch (error) {
                    console.error('Remove profile picture error:', error);
                    showAdvancedNotification(
                        'Removal Failed',
                        `Failed to remove profile picture: ${error.message}`,
                        'error',
                        4000
                    );
                }
            }
        }

        // Function to update profile picture display across all UI elements
        function updateProfilePictureDisplay(filename) {
            const baseUrl = '<?= base_url("uploads/profile_pictures/") ?>';
            const imageUrl = filename ? `${baseUrl}${filename}` : null;
            const initials = '<?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>';

            // Update header avatar
            const headerAvatar = document.getElementById('headerProfileAvatar');
            if (headerAvatar) {
                if (imageUrl) {
                    headerAvatar.innerHTML = `<img src="${imageUrl}" alt="Profile Picture" class="avatar-img">`;
                } else {
                    headerAvatar.innerHTML = `${initials}`;
                }
            }

            // Update dropdown avatar
            const dropdownAvatar = document.getElementById('dropdownProfileAvatar');
            if (dropdownAvatar) {
                if (imageUrl) {
                    dropdownAvatar.innerHTML = `<img src="${imageUrl}" alt="Profile Picture" class="avatar-img">`;
                } else {
                    dropdownAvatar.innerHTML = initials;
                }
            }

            // Update profile settings modal
            const currentProfilePicture = document.getElementById('currentProfilePicture');
            if (currentProfilePicture) {
                if (imageUrl) {
                    currentProfilePicture.innerHTML = `
                        <img src="${imageUrl}" alt="Profile Picture" class="profile-img">
                        <div class="profile-picture-overlay">
                            <i class="fas fa-camera"></i>
                            <span>Change Photo</span>
                        </div>
                    `;
                } else {
                    currentProfilePicture.innerHTML = `
                        <div class="profile-avatar-large">
                            ${initials}
                        </div>
                        <div class="profile-picture-overlay">
                            <i class="fas fa-camera"></i>
                            <span>Change Photo</span>
                        </div>
                    `;
                }
            }
        }

        async function uploadProfilePicture(file) {
            const formData = new FormData();
            formData.append('profile_picture', file);
            formData.append('user_id', '<?= $user['user_id'] ?? '' ?>');

            try {
                showAdvancedNotification(
                    'Uploading Image',
                    'Please wait while we upload your profile picture...',
                    'info',
                    2000
                );

                const response = await fetch('<?= base_url('owner/upload-profile-picture') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: getCsrfHeaders()
                });
                refreshCsrfFromResponse(response);
                const data = await response.json();

                if (data.success) {
                    // Update profile picture display across all UI elements
                    updateProfilePictureDisplay(data.filename);

                    showAdvancedNotification(
                        'Upload Successful',
                        'Your profile picture has been updated successfully!',
                        'success',
                        3000
                    );
                    return data.filename;
                } else {
                    throw new Error(data.message || 'Upload failed');
                }
            } catch (error) {
                console.error('Upload error:', error);
                showAdvancedNotification(
                    'Upload Failed',
                    `Failed to upload profile picture: ${error.message}`,
                    'error',
                    4000
                );
                return null;
            }
        }

        // Helper functions for settings modal
        function saveProfileChanges() {
            // Collect all form data
            const formData = {
                // Profile Information
                firstName: document.getElementById('firstName').value.trim(),
                lastName: document.getElementById('lastName').value.trim(),
                email: document.getElementById('email').value.trim(),

                // Contact Information
                phone: document.getElementById('phone')?.value.trim() || '',
                altPhone: document.getElementById('altPhone')?.value.trim() || '',
                addressLine1: document.getElementById('addressLine1')?.value.trim() || '',
                addressLine2: document.getElementById('addressLine2')?.value.trim() || '',
                barangay: document.getElementById('barangay')?.value.trim() || '',
                city: document.getElementById('city')?.value.trim() || '',
                province: document.getElementById('province')?.value.trim() || '',
                zip: document.getElementById('zip')?.value.trim() || '',

                // Preferences
                language: document.getElementById('language')?.value || 'en',
                timezone: document.getElementById('timezone')?.value || 'Asia/Manila',
                prefEmailNotif: document.getElementById('prefEmailNotif')?.checked ?? true,
                prefSmsNotif: document.getElementById('prefSmsNotif')?.checked ?? false,
                prefAppointmentReminder: document.getElementById('prefAppointmentReminder')?.checked ?? false
            };

            // Validate required fields
            const requiredFields = [{
                    field: 'firstName',
                    name: 'First Name'
                },
                {
                    field: 'lastName',
                    name: 'Last Name'
                },
                {
                    field: 'email',
                    name: 'Email Address'
                }
            ];

            for (const {
                    field,
                    name
                }
                of requiredFields) {
                if (!formData[field]) {
                    showAdvancedNotification(
                        'Validation Error',
                        `${name} is required and cannot be empty.`,
                        'error',
                        4000
                    );
                    return;
                }
            }

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(formData.email)) {
                showAdvancedNotification(
                    'Invalid Email',
                    'Please enter a valid email address format.',
                    'error',
                    4000
                );
                return;
            }

            // Validate phone number format if provided
            if (formData.phone) {
                const phoneRegex = /^(\+63|63|0)?[9]\d{9}$/;
                if (!phoneRegex.test(formData.phone.replace(/[\s\-\(\)]/g, ''))) {
                    showAdvancedNotification(
                        'Invalid Phone Number',
                        'Please enter a valid Philippine mobile number (e.g., +639XXXXXXXXX).',
                        'error',
                        4000
                    );
                    return;
                }
            }

            // Show loading state
            const saveButton = document.querySelector('.modal-footer .btn-primary');
            const originalText = saveButton.innerHTML;
            saveButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving Changes...';
            saveButton.disabled = true;

            // Handle profile picture upload and form submission
            const handleProfileUpdate = async () => {
                try {
                    // Handle profile picture upload if there's a pending upload
                    if (window.pendingProfilePicture) {
                        const filename = await uploadProfilePicture(window.pendingProfilePicture.file);
                        if (filename) {
                            formData.profile_picture = filename;
                        }
                    } else if (window.removeProfilePicture) {
                        formData.remove_profile_picture = true;
                    }

                    // Send profile data to backend
                    const response = await fetch('<?= base_url('owner/update-profile') ?>', {
                        method: 'POST',
                        headers: getCsrfHeaders({
                            'Content-Type': 'application/json'
                        }),
                        body: JSON.stringify(formData)
                    });
                    refreshCsrfFromResponse(response);
                    const data = await response.json();

                    if (data.success) {
                        // Clear pending uploads
                        window.pendingProfilePicture = null;
                        window.removeProfilePicture = false;

                        // Show success message
                        showAdvancedNotification(
                            'Profile Updated Successfully',
                            'Your profile information has been saved and updated across the system.',
                            'success',
                            5000
                        );

                        // Close modal
                        const modal = document.querySelector('.modal.show');
                        if (modal) {
                            bootstrap.Modal.getInstance(modal).hide();
                        }

                        // Update header profile info
                        updateHeaderProfile(formData);

                    } else {
                        throw new Error(data.message || 'Failed to update profile');
                    }
                } catch (error) {
                    console.error('Profile update error:', error);
                    showAdvancedNotification(
                        'Update Failed',
                        `Failed to update profile: ${error.message}. Please try again.`,
                        'error',
                        6000
                    );
                } finally {
                    // Reset button state
                    saveButton.innerHTML = originalText;
                    saveButton.disabled = false;
                }
            };

            handleProfileUpdate();
        }

        function updateHeaderProfile(profileData) {
            // Update header user info
            const userNameElements = document.querySelectorAll('.user-name, .dropdown-name');
            userNameElements.forEach(element => {
                element.textContent = `${profileData.firstName} ${profileData.lastName}`;
            });

            // Update email in dropdown
            const emailElement = document.querySelector('.dropdown-email');
            if (emailElement) {
                emailElement.textContent = profileData.email;
            }

            // Update avatars if profile picture was changed
            if (profileData.profile_picture) {
                const avatars = document.querySelectorAll('.user-avatar, .dropdown-avatar');
                const uploadsBase = '<?= rtrim(base_url("uploads/profile_pictures/"), "/") ?>/';
                avatars.forEach(avatar => {
                    avatar.innerHTML = `<img src="${uploadsBase}${profileData.profile_picture}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
                });
            } else if (profileData.remove_profile_picture) {
                const avatars = document.querySelectorAll('.user-avatar, .dropdown-avatar');
                const initials = profileData.firstName.charAt(0).toUpperCase() + profileData.lastName.charAt(0).toUpperCase();
                avatars.forEach(avatar => {
                    avatar.innerHTML = initials;
                });
            }
        }

        function saveSettings() {
            const settings = {
                emailNotifications: document.getElementById('emailNotifications').checked,
                smsNotifications: document.getElementById('smsNotifications').checked,
                appointmentReminders: document.getElementById('appointmentReminders').checked,
                publicProfile: document.getElementById('publicProfile').checked,
                shareData: document.getElementById('shareData').checked
            };

            // Settings saved - debug info removed for production
            showToast('Settings saved successfully!', 'success');

            const modal = document.querySelector('.modal.show');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        function changePassword() {
            // Implementation for password change
            // Password change dialog initiated
            showToast('Password change feature coming soon!', 'info');
        }

        function enable2FA() {
            // Implementation for 2FA setup
            // 2FA setup initiated
            showToast('Two-factor authentication setup coming soon!', 'info');
        }

        function sendHelpMessage() {
            // Implementation for sending help message
            // Help message being sent
            showToast('Message sent successfully! We will respond within 24 hours.', 'success');

            const modal = document.querySelector('.modal.show');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        // Toast notification helper
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast position-fixed top-0 end-0 m-3 text-white bg-${type}`;
            toast.innerHTML = `
                <div class="toast-body">
                    ${message}
                </div>
            `;
            document.body.appendChild(toast);

            const bootstrapToast = new bootstrap.Toast(toast);
            bootstrapToast.show();

            toast.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toast);
            });
        }

        // Advanced notification system
        function showAdvancedNotification(title, message, type = 'info', duration = 5000) {
            const notificationCenter = document.getElementById('notificationCenter') || createNotificationCenter();

            const notification = document.createElement('div');
            notification.className = 'advanced-notification';

            const icon = getNotificationIcon(type);
            const color = getNotificationColor(type);

            notification.innerHTML = `
                <div style="display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem; background: white; border-radius: 12px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); margin-bottom: 0.5rem; position: relative; overflow: hidden;">
                    <i class="fas ${icon}" style="color: ${color}; font-size: 1.2rem; margin-top: 0.1rem;"></i>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem; color: #333;">${title}</div>
                        <div style="font-size: 0.85rem; color: #666; line-height: 1.4;">${message}</div>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" style="
                        background: transparent; 
                        border: none; 
                        color: #999; 
                        cursor: pointer; 
                        font-size: 1.2rem; 
                        padding: 0; 
                        line-height: 1;
                        position: absolute;
                        top: 0.5rem;
                        right: 0.5rem;
                    ">&times;</button>
                </div>
            `;

            notificationCenter.appendChild(notification);

            // Show notification with animation
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
                notification.style.opacity = '1';
            }, 100);

            // Auto-remove after duration
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                notification.style.opacity = '0';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }, duration);
        }

        function createNotificationCenter() {
            const center = document.createElement('div');
            center.id = 'notificationCenter';
            center.style.cssText = `
                position: fixed;
                top: 1rem;
                right: 1rem;
                z-index: 1050;
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                max-width: 400px;
                pointer-events: none;
            `;
            document.body.appendChild(center);
            return center;
        }

        function getNotificationIcon(type) {
            const icons = {
                'success': 'fa-check-circle',
                'error': 'fa-exclamation-circle',
                'warning': 'fa-exclamation-triangle',
                'info': 'fa-info-circle'
            };
            return icons[type] || icons.info;
        }

        function getNotificationColor(type) {
            const colors = {
                'success': '#10b981',
                'error': '#ef4444',
                'warning': '#f59e0b',
                'info': '#3b82f6'
            };
            return colors[type] || colors.info;
        }

        // Initialize theme from localStorage
        // ============================================================================
        // Additional security functions for settings
        function enable2FA() {
            showAdvancedNotification('Feature Coming Soon', '2FA setup will be implemented in the next version', 'info', 5000);
        }

        // ============================================================================
        // CHANGE PASSWORD MODAL FUNCTIONS
        // ============================================================================

        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const button = input.nextElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');

            let strength = 0;
            let strengthLabel = '';
            let color = '';

            // Check password criteria
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[@$!%*?&]/.test(password)) strength++;

            // Set strength label and color
            switch (strength) {
                case 0:
                case 1:
                    strengthLabel = 'Very Weak';
                    color = '#dc3545';
                    break;
                case 2:
                    strengthLabel = 'Weak';
                    color = '#fd7e14';
                    break;
                case 3:
                    strengthLabel = 'Fair';
                    color = '#ffc107';
                    break;
                case 4:
                    strengthLabel = 'Good';
                    color = '#20c997';
                    break;
                case 5:
                    strengthLabel = 'Strong';
                    color = '#198754';
                    break;
            }

            const percentage = (strength / 5) * 100;
            strengthBar.style.width = percentage + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = strengthLabel;
            strengthText.style.color = color;

            // Update requirements checklist icons/colors if present
            const reqMap = {
                length: password.length >= 8,
                lower: /[a-z]/.test(password),
                upper: /[A-Z]/.test(password),
                number: /\d/.test(password),
                special: /[@$!%*?&]/.test(password)
            };
            Object.entries(reqMap).forEach(([key, ok]) => {
                const li = document.querySelector(`#passwordRequirements [data-req="${key}"]`);
                if (!li) return;
                const icon = li.querySelector('i');
                if (ok) {
                    icon.className = 'far fa-check-circle text-success me-2';
                    li.classList.add('text-success');
                } else {
                    icon.className = 'far fa-circle me-2';
                    li.classList.remove('text-success');
                }
            });
        }

        function checkPasswordMatch() {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const messageElement = document.getElementById('passwordMatchMessage');

            if (confirmPassword === '') {
                messageElement.textContent = '';
                return;
            }

            if (newPassword === confirmPassword) {
                messageElement.textContent = '✓ Passwords match';
                messageElement.style.color = '#198754';
            } else {
                messageElement.textContent = '✗ Passwords do not match';
                messageElement.style.color = '#dc3545';
            }
        }

        function updateSubmitState() {
            const currentPassword = document.getElementById('currentPassword')?.value || '';
            const newPassword = document.getElementById('newPassword')?.value || '';
            const confirmPassword = document.getElementById('confirmPassword')?.value || '';
            const submitBtn = document.getElementById('changePasswordSubmit');

            const valid = Boolean(
                currentPassword &&
                newPassword &&
                confirmPassword &&
                newPassword === confirmPassword &&
                newPassword.length >= 8 &&
                /[a-z]/.test(newPassword) &&
                /[A-Z]/.test(newPassword) &&
                /\d/.test(newPassword) &&
                /[@$!%*?&]/.test(newPassword)
            );
            if (submitBtn) submitBtn.disabled = !valid;
        }

        async function submitPasswordChange() {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Validate inputs
            if (!currentPassword || !newPassword || !confirmPassword) {
                showAdvancedNotification('Validation Error', 'Please fill in all password fields', 'warning', 5000);
                return;
            }

            if (newPassword !== confirmPassword) {
                showAdvancedNotification('Validation Error', 'New password and confirmation do not match', 'warning', 5000);
                return;
            }

            // Check password strength
            if (newPassword.length < 8 ||
                !/[a-z]/.test(newPassword) ||
                !/[A-Z]/.test(newPassword) ||
                !/\d/.test(newPassword) ||
                !/[@$!%*?&]/.test(newPassword)) {
                showAdvancedNotification('Validation Error', 'Password does not meet strength requirements', 'warning', 5000);
                return;
            }

            try {
                const response = await fetch('<?= base_url('owner/change-password') ?>', {
                    method: 'POST',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    }),
                    body: JSON.stringify({
                        currentPassword: currentPassword,
                        newPassword: newPassword,
                        confirmPassword: confirmPassword
                    })
                });

                refreshCsrfFromResponse(response);
                const data = await response.json();

                if (data.success) {
                    showAdvancedNotification('Success', 'Password changed successfully!', 'success', 5000);

                    // Close modal
                    const modal = document.querySelector('.modal.show');
                    if (modal) {
                        bootstrap.Modal.getInstance(modal).hide();
                    }
                } else {
                    throw new Error(data.message || 'Failed to change password');
                }
            } catch (error) {
                showAdvancedNotification('Password Change Error', `Failed to change password: ${error.message}`, 'error', 5000);
            }
        }

        // ============================================================================
        // MODAL STYLING
        // ============================================================================

        // Add notification modal styles
        const notificationStyles = `
            <style>
                /* Notification List Styles */
                .notification-list {
                    max-height: 500px;
                    overflow-y: auto;
                }

                .notification-item {
                    display: flex;
                    align-items: flex-start;
                    padding: 16px;
                    border: 1px solid var(--border-color);
                    border-radius: 8px;
                    margin-bottom: 12px;
                    background: var(--bg-primary);
                    transition: all 0.2s ease;
                }

                .notification-item:hover {
                    border-color: var(--primary-blue);
                    box-shadow: 0 2px 8px var(--shadow);
                }

                .notification-item.unread {
                    /* Avoid left borders; use subtle inset outline */
                    background: var(--bg-secondary);
                    box-shadow: inset 0 0 0 2px var(--primary-blue-100);
                }

                .notification-item.read {
                    opacity: 0.7;
                }

                .notification-icon {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 16px;
                    flex-shrink: 0;
                    font-size: 18px;
                    color: white;
                }

                .notification-icon.success {
                    background: var(--accent-green);
                }

                .notification-icon.info {
                    background: var(--accent-teal);
                }

                .notification-icon.warning {
                    background: var(--accent-orange);
                }

                .notification-icon.error {
                    background: var(--accent-red);
                }

                .notification-content {
                    flex: 1;
                    margin-right: 16px;
                }

                .notification-title {
                    font-weight: 600;
                    color: var(--text-primary);
                    margin-bottom: 4px;
                    font-size: 14px;
                }

                .notification-message {
                    color: var(--text-secondary);
                    margin-bottom: 8px;
                    font-size: 13px;
                    line-height: 1.4;
                }

                .notification-time {
                    color: var(--text-muted);
                    font-size: 12px;
                }

                .notification-actions {
                    display: flex;
                    gap: 8px;
                    flex-shrink: 0;
                    align-items: flex-start;
                }

                .notification-actions .btn {
                    font-size: 12px;
                    padding: 4px 8px;
                }
                
                .password-strength .progress {
                    height: 8px;
                }

            </style>
        `;

        // Inject styles
        document.head.insertAdjacentHTML('beforeend', notificationStyles);
    </script>

</body>

</html>