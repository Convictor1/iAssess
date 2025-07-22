<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess - Property Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Import all modular CSS files directly -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/modal-assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/transactions.css') ?>">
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
                        <div class="user-avatar active-ring">
                            <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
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
                            <div class="dropdown-avatar">
                                <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                            </div>
                            <div class="dropdown-user-info">
                                <div class="dropdown-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?>
                                </div>
                                <div class="dropdown-email"><?= esc($user['email']) ?></div>
                            </div>
                        </div>

                        <!-- Notifications Section -->
                        <div class="dropdown-section">
                            <div class="section-header">
                                <i class="fas fa-bell"></i>
                                <span>Notifications</span>
                                <span class="notification-count">3</span>
                            </div>
                            <div class="notification-preview">
                                <div class="notification-item-small">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <span>Transaction approved</span>
                                </div>
                                <div class="notification-item-small">
                                    <i class="fas fa-calendar text-primary"></i>
                                    <span>Appointment reminder</span>
                                </div>
                                <div class="notification-item-small">
                                    <i class="fas fa-file text-warning"></i>
                                    <span>Document pending</span>
                                </div>
                                <button class="btn-link-small" onclick="showNotificationPanel()">
                                    View all notifications
                                </button>
                            </div>
                        </div>

                        <!-- Profile Menu Items -->
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" onclick="showSection('profile')">
                            <i class="fas fa-user"></i>
                            <span>My Profile</span>
                        </a>
                        <a href="#" class="dropdown-item" onclick="showSection('properties')">
                            <i class="fas fa-home"></i>
                            <span>My Properties</span>
                        </a>
                        <a href="#" class="dropdown-item" onclick="showSection('transactions')">
                            <i class="fas fa-file-alt"></i>
                            <span>Transactions</span>
                        </a>
                        <a href="#" class="dropdown-item" onclick="showSection('appointments')">
                            <i class="fas fa-calendar"></i>
                            <span>Appointments</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-question-circle"></i>
                            <span>Help & Support</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('auth/logout') ?>" class="dropdown-item logout-item">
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

    <!-- Transaction Modal JavaScript -->
    <script src="<?= base_url('public/asset/js/transaction-modal.js') ?>"></script>
    </div>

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
        // Update theme toggle icon based on current theme
        function updateThemeToggleIcon() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const icon = document.getElementById('themeToggleIcon');
            if (icon) {
                icon.className = currentTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        }

        // Initialize theme toggle icon
        document.addEventListener('DOMContentLoaded', function () {
            updateThemeToggleIcon();

            // Update icon when theme changes
            const observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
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
    </script>
</body>

</html>