<!DOCTYPE h <link rel="stylesheet" href="<?= base_url('public/asset/css/base.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/asset/css/owner.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/asset/css/owner/appointments.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/asset/css/modal-assessor.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/asset/css/notifications.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/asset/css/transaction-modal.css') ?>">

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

    .notification-badge-profile {
        position: absolute;
        top: -2px;
        right: -2px;
        background: #ef4444;
        color: white;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 10px;
        min-width: 18px;
        text-align: center;
        line-height: 1.2;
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

    .notification-count {
        background: #ef4444;
        color: white;
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 10px;
        margin-left: auto;
        min-width: 18px;
        text-align: center;
    }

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

    /* Dark mode adjustments */
    [data-theme="dark"] .profile-dropdown-menu {
        background: var(--bg-secondary);
        border-color: var(--border-color);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    [data-theme="dark"] .user-profile {
        background: var(--bg-tertiary);
        border-color: var(--border-color);
    }

    [data-theme="dark"] .user-profile:hover {
        background: var(--bg-secondary);
    }
</style>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess - Property Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Import all modular CSS files directly -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/appointments.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/modal-assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/notifications.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/transaction-modal.css') ?>">
</head>

<body>
    <!-- Notification Center -->
    <div class="notification-center" id="notificationCenter"></div>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="header">
            <h1>iAssess - Property Owner </h1>
            <div class="header-center">
                <div class="header-clock" id="headerClock">
                    Loading...
                </div>
            </div>
            <div class="header-actions">
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>
                <div class="profile-dropdown">
                    <div class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar active-ring" id="headerProfileAvatar">
                            <?php if (!empty($user['profile_picture'])): ?>
                                <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>" alt="Profile Picture" class="avatar-img">
                            <?php else: ?>
                                <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                            <?php endif; ?>
                            <span class="notification-badge-profile">3</span>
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
                                    <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>" alt="Profile Picture" class="avatar-img">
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
                        <a href="#" class="dropdown-item" onclick="showNotifications()">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                            <span class="notification-count">3</span>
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
                    <a href="#" class="nav-link active" onclick="showSection('dashboard')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('properties')">
                        <i class="fas fa-home"></i>
                        My Properties
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('transactions')">
                        <i class="fas fa-file-alt"></i>
                        Transactions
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
            <?php include APPPATH . 'Views/sections/dashboard.php'; ?>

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

    <!-- Notification Panel -->
    <div class="notification-panel-overlay" id="notificationOverlay" onclick="closeNotificationPanel()"></div>
    <div class="notification-panel" id="notificationPanel">
        <div class="notification-panel-header">
            <h3 class="panel-title">
                <i class="fas fa-bell"></i>
                Notifications
            </h3>
            <button class="panel-close" onclick="closeNotificationPanel()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="notification-actions">
            <div class="notification-filter">
                <button class="filter-btn active" onclick="filterNotifications('all')">All</button>
                <button class="filter-btn" onclick="filterNotifications('unread')">Unread</button>
                <button class="filter-btn" onclick="filterNotifications('important')">Important</button>
            </div>
            <button class="mark-all-read" onclick="markAllNotificationsRead()">
                Mark all as read
            </button>
        </div>

        <div class="notification-panel-content" id="notificationContent">
            <!-- Sample Notifications -->
            <div class="notification-item unread" data-type="info" data-id="1">
                <div class="notification-icon info">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">Application Submitted Successfully</div>
                    <div class="notification-message">Your property assessment application #PAA-2024-001 has been
                        submitted and is being reviewed.</div>
                    <div class="notification-time">2 hours ago</div>
                </div>
            </div>

            <div class="notification-item unread" data-type="success" data-id="2">
                <div class="notification-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">Document Approved</div>
                    <div class="notification-message">Your tax declaration document has been approved and is now ready
                        for download.</div>
                    <div class="notification-time">5 hours ago</div>
                </div>
            </div>

            <div class="notification-item" data-type="warning" data-id="3">
                <div class="notification-icon warning">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">Appointment Reminder</div>
                    <div class="notification-message">You have an upcoming appointment tomorrow at 2:00 PM for property
                        inspection.</div>
                    <div class="notification-time">1 day ago</div>
                </div>
            </div>

            <div class="notification-item" data-type="info" data-id="4">
                <div class="notification-icon info">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">New Feature Available</div>
                    <div class="notification-message">You can now schedule appointments directly from your dashboard.
                        Try it now!</div>
                    <div class="notification-time">3 days ago</div>
                </div>
            </div>

            <div class="notification-item" data-type="error" data-id="5">
                <div class="notification-icon error">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">Payment Required</div>
                    <div class="notification-message">Your assessment fee payment is pending. Please complete payment to
                        proceed.</div>
                    <div class="notification-time">1 week ago</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Theme Toggle Button -->
    <button class="theme-toggle-btn" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
        <i class="fas fa-moon" id="themeToggleIcon"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Theme toggle functionality
        function toggleTheme() {
            const html = document.documentElement;
            const themeIcon = document.getElementById('themeIcon');
            const themeToggleIcon = document.getElementById('themeToggleIcon');
            const currentTheme = html.getAttribute('data-theme') || 'light';

            if (currentTheme === 'light') {
                html.setAttribute('data-theme', 'dark');
                if (themeIcon) themeIcon.className = 'fas fa-sun';
                if (themeToggleIcon) themeToggleIcon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                html.removeAttribute('data-theme');
                if (themeIcon) themeIcon.className = 'fas fa-moon';
                if (themeToggleIcon) themeToggleIcon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        }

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

            if (!profileDropdown.contains(event.target) && dropdown) {
                dropdown.classList.remove('show');
                const arrow = document.querySelector('.profile-dropdown-arrow');
                if (arrow) {
                    arrow.style.transform = 'rotate(0deg)';
                }
            }
        });

        // Profile dropdown functions
        function openProfileSettings() {
            // Close dropdown first
            toggleProfileDropdown();

            // Create and show profile settings modal
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-user-edit me-2"></i>Edit Profile
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="profileForm">
                                <!-- Profile Picture Section -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="profile-picture-section text-center">
                                            <h6 class="mb-3"><i class="fas fa-camera me-2"></i>Profile Picture</h6>
                                            <div class="profile-picture-container">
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
                                            </div>
                                            <div class="profile-picture-actions mt-3">
                                                <input type="file" id="profilePictureInput" accept="image/*" style="display: none;">
                                                <button type="button" class="btn btn-sm btn-primary" onclick="selectProfilePicture()">
                                                    <i class="fas fa-upload me-1"></i>Upload New
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="removeProfilePicture()">
                                                    <i class="fas fa-trash me-1"></i>Remove
                                                </button>
                                            </div>
                                            <small class="text-muted mt-2 d-block">
                                                Supported formats: PNG, JPEG only. Max size: 5MB
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr class="mb-4">
                                
                                <!-- Personal Information -->
                                <h6 class="mb-3"><i class="fas fa-user me-2"></i>Personal Information</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">First Name</label>
                                            <input type="text" class="form-control" id="firstName" value="<?= esc($user['firstname']) ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control" id="lastName" value="<?= esc($user['lastname']) ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" value="<?= esc($user['email']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" value="<?= esc($user['phone'] ?? '') ?>" placeholder="+63 9XX XXX XXXX">
                                </div>
                                
                                <hr class="mb-4">
                                
                                <!-- Preferences -->
                                <h6 class="mb-3"><i class="fas fa-cog me-2"></i>Preferences</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Language Preference</label>
                                            <select class="form-select" id="language">
                                                <option value="en" <?= ($user['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                                                <option value="tl" <?= ($user['language'] ?? 'en') === 'tl' ? 'selected' : '' ?>>Filipino</option>
                                                <option value="es" <?= ($user['language'] ?? 'en') === 'es' ? 'selected' : '' ?>>Español</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Time Zone</label>
                                            <select class="form-select" id="timezone">
                                                <option value="Asia/Manila" selected>Philippines (GMT+8)</option>
                                                <option value="UTC">UTC (GMT+0)</option>
                                            </select>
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
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-cog me-2"></i>Settings
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
                                <h6>Security</h6>
                                <button class="btn btn-outline-primary btn-sm" onclick="changePassword()">
                                    <i class="fas fa-key me-1"></i>Change Password
                                </button>
                                <button class="btn btn-outline-warning btn-sm ms-2" onclick="enable2FA()">
                                    <i class="fas fa-shield-alt me-1"></i>Enable 2FA
                                </button>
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

        function showNotifications() {
            toggleProfileDropdown();
            // This will trigger the existing notification system
            if (typeof showSection === 'function') {
                showSection('notifications');
            } else {
                console.log('Notifications section not available');
            }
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    });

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
                    headerAvatar.innerHTML = `<img src="${imageUrl}" alt="Profile Picture" class="avatar-img"><span class="notification-badge-profile">3</span>`;
                } else {
                    headerAvatar.innerHTML = `${initials}<span class="notification-badge-profile">3</span>`;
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
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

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
            const formData = {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                language: document.getElementById('language').value,
                timezone: document.getElementById('timezone').value
            };

            // Validate required fields
            if (!formData.firstName.trim() || !formData.lastName.trim() || !formData.email.trim()) {
                showAdvancedNotification(
                    'Validation Error',
                    'Please fill in all required fields (First Name, Last Name, and Email).',
                    'error',
                    3000
                );
                return;
            }

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(formData.email)) {
                showAdvancedNotification(
                    'Invalid Email',
                    'Please enter a valid email address format.',
                    'error',
                    3000
                );
                return;
            }

            // Show loading state
            const saveButton = document.querySelector('.modal-footer .btn-primary');
            const originalText = saveButton.innerHTML;
            saveButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
            saveButton.disabled = true;

            // Handle profile picture upload if there's a pending upload
            const handleProfileUpdate = async () => {
                try {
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
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Clear pending uploads
                        window.pendingProfilePicture = null;
                        window.removeProfilePicture = false;

                        // Show success message
                        showAdvancedNotification(
                            'Profile Updated',
                            'Your profile information has been saved successfully!',
                            'success',
                            3000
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
                        `Failed to update profile: ${error.message}`,
                        'error',
                        4000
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
                avatars.forEach(avatar => {
                    avatar.innerHTML = `<img src="${base_url}uploads/profile_pictures/${profileData.profile_picture}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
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

            console.log('Saving settings:', settings);
            showToast('Settings saved successfully!', 'success');

            const modal = document.querySelector('.modal.show');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        function changePassword() {
            // Implementation for password change
            console.log('Opening change password dialog');
            showToast('Password change feature coming soon!', 'info');
        }

        function enable2FA() {
            // Implementation for 2FA setup
            console.log('Opening 2FA setup');
            showToast('Two-factor authentication setup coming soon!', 'info');
        }

        function sendHelpMessage() {
            // Implementation for sending help message
            console.log('Sending help message');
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
                <div style="display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem; background: white; border-radius: 12px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); border-left: 4px solid ${color}; margin-bottom: 0.5rem; position: relative; overflow: hidden;">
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
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            const html = document.documentElement;
            const themeIcon = document.getElementById('themeIcon');
            const themeToggleIcon = document.getElementById('themeToggleIcon');

            if (savedTheme === 'dark') {
                html.setAttribute('data-theme', 'dark');
                if (themeIcon) themeIcon.className = 'fas fa-sun';
                if (themeToggleIcon) themeToggleIcon.className = 'fas fa-sun';
            }

            updateThemeToggleIcon();

            // Update icon when theme changes
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'data-theme') {
                        updateThemeToggleIcon();
                    }
                });
            });

            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-theme']
            });
        });

        // Update theme toggle icon based on current theme
        function updateThemeToggleIcon() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const icon = document.getElementById('themeToggleIcon');
            if (icon) {
                icon.className = currentTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        }
    </script>
</body>

</html>