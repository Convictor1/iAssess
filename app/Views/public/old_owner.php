<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess - Property Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Base CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/base.css') ?>">

    <!-- Component-specific CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/appointments.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/transactions.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/documents.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/properties.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/utilities.css') ?>">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="shortcut icon" href="<?= base_url('favicon.php') ?>" type="image/x-icon">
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
                <div class="notification-dropdown">
                    <button class="notification-btn" onclick="toggleNotificationDropdown()">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge" id="notificationCount">3</span>
                    </button>
                    <div class="notification-dropdown-menu" id="notificationDropdownMenu">
                        <div class="notification-header">
                            <h4>Notifications</h4>
                            <button class="mark-all-read" onclick="markAllAsRead()">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <?php if (!empty($notifications)): ?>
                                <?php foreach ($notifications as $notification): ?>
                                    <?php
                                    // Set background class based on type
                                    $bgClass = 'notification-bg-info';
                                    if ($notification['type'] === 'success')
                                        $bgClass = 'notification-bg-success';
                                    elseif ($notification['type'] === 'warning')
                                        $bgClass = 'notification-bg-warning';
                                    elseif ($notification['type'] === 'error')
                                        $bgClass = 'notification-bg-error';
                                    elseif ($notification['type'] === 'calendar')
                                        $bgClass = 'notification-bg-calendar';

                                    // Set icon
                                    $icon = 'fa-info-circle text-info';
                                    if ($notification['type'] === 'success')
                                        $icon = 'fa-check-circle text-success';
                                    elseif ($notification['type'] === 'warning')
                                        $icon = 'fa-exclamation-triangle text-warning';
                                    elseif ($notification['type'] === 'error')
                                        $icon = 'fa-exclamation-circle text-danger';
                                    elseif ($notification['type'] === 'calendar')
                                        $icon = 'fa-calendar text-primary';
                                    ?>
                                    <div class="notification-item <?= $bgClass ?> <?= $notification['is_read'] ? '' : 'unread' ?>"
                                        style="cursor:pointer;"
                                        onclick="showAdvancedNotification('<?= esc(addslashes($notification['title'])) ?>', '<?= esc(addslashes($notification['message'])) ?>', '<?= esc($notification['type']) ?>')">
                                        <div class="notification-icon">
                                            <i class="fas <?= $icon ?>"></i>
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
                                <div class="notification-item notification-bg-info">
                                    <div class="notification-icon">
                                        <i class="fas fa-info-circle text-info"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">No Notifications</div>
                                        <div class="notification-message">You have no notifications at this time.</div>
                                        <div class="notification-time"></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="notification-footer">
                            <a href="#" onclick="viewAllNotifications()">View all notifications</a>
                        </div>
                    </div>

                </div>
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
                            <div class="user-role">Property Owner</div>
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
            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['properties_count'] ?></div>
                        <div class="stat-label">Properties</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['active_transactions'] ?></div>
                        <div class="stat-label">Active Transactions</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['upcoming_appointments'] ?></div>
                        <div class="stat-label">Upcoming Appointments</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-chart-line"></i> Recent Activity
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentActivity)): ?>
                            <?php foreach ($recentActivity as $index => $activity): ?>
                                <div class="activity-item">
                                    <p><strong><?= esc($activity['title']) ?></strong> - <?= esc($activity['description']) ?>
                                    </p>
                                    <small class="text-muted"><?= date('M d, Y g:i A', strtotime($activity['date'])) ?></small>
                                </div>
                                <?php if ($index < count($recentActivity) - 1): ?>
                                    <hr><?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="activity-item">
                                <p><em>No recent activity found.</em></p>
                                <small class="text-muted">Start by adding a property or creating a transaction.</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </section>

            <!-- Properties Section -->
            <section id="properties" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-home"></i> My Properties
                        <button class="btn btn-primary btn-sm" style="float: right;"
                            onclick="openModal('addPropertyModal')">
                            <i class="fas fa-plus"></i> Add Property
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tax Declaration No.</th>
                                    <th>Title Number</th>
                                    <th>Property Type</th>
                                    <th>Location</th>
                                    <th>Market Value</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="propertiesTable">
                                <?php if (!empty($properties)): ?>
                                    <?php foreach ($properties as $property): ?>
                                        <tr>
                                            <td><?= esc($property['tax_declaration_no']) ?></td>
                                            <td><?= esc($property['title_number'] ?? 'N/A') ?></td>
                                            <td><?= ucfirst(esc($property['property_type'])) ?></td>
                                            <td><?= esc($property['full_address'] ?? ($property['street'] . ', ' . $property['barangay'])) ?>
                                            </td>
                                            <td><?= number_format($property['market_value'] ?? 0, 2) ?></td>
                                            <td><span
                                                    class="badge badge-confirmed"><?= ucfirst(esc($property['status'])) ?></span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-info btn-sm"
                                                        onclick="viewProperty('<?= $property['id'] ?>')" title="View">
                                                        <i class="fas fa-eye"></i>View
                                                    </button>
                                                    <button class="btn btn-warning btn-sm"
                                                        onclick="editProperty('<?= $property['id'] ?>')" title="Edit">
                                                        <i class="fas fa-edit"></i>Edit
                                                    </button>
                                                    <button class="btn btn-danger btn-sm"
                                                        onclick="deleteProperty('<?= $property['id'] ?>')" title="Delete">
                                                        <i class="fas fa-trash"></i>Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <p>No properties found. <a href="#" onclick="openModal('addPropertyModal')">Add
                                                    your first property</a></p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Transactions Section -->
            <section id="transactions" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-file-alt"></i> Transactions
                        <button class="btn btn-primary btn-sm" style="float: right;"
                            onclick="openModal('newTransactionModal')">
                            <i class="fas fa-plus"></i> New Transaction
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Transaction Code</th>
                                    <th>Type</th>
                                    <th>Sub-Type</th>
                                    <th>Property</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="transactionsTable">
                                <?php if (!empty($transactions)): ?>
                                    <?php foreach ($transactions as $transaction): ?>
                                        <tr>
                                            <td><?= esc($transaction['transaction_code']) ?></td>
                                            <td><?= ucfirst(esc($transaction['transaction_type'])) ?></td>
                                            <td><?= ucfirst(esc($transaction['sub_type'] ?? 'N/A')) ?></td>
                                            <td><?= esc($transaction['tax_declaration_no'] ?? 'N/A') ?></td>
                                            <td><span
                                                    class="badge badge-<?= strtolower($transaction['status']) ?>"><?= ucfirst(esc($transaction['status'])) ?></span>
                                            </td>
                                            <td><span
                                                    class="badge badge-<?= strtolower($transaction['priority'] ?? 'normal') ?>"><?= ucfirst(esc($transaction['priority'] ?? 'Normal')) ?></span>
                                            </td>
                                            <td><?= date('Y-m-d', strtotime($transaction['created_at'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-info btn-sm"
                                                        onclick="viewTransaction(<?= $transaction['id'] ?>)"
                                                        title="View Details">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <button class="btn btn-warning btn-sm"
                                                        onclick="editTransaction(<?= $transaction['id'] ?>)"
                                                        title="Edit Transaction">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-danger btn-sm"
                                                        onclick="cancelTransaction(<?= $transaction['id'] ?>)"
                                                        title="Delete Transaction">
                                                        <i class="fas fa-close"></i> Cancel
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <p>No transactions found. <a href="#"
                                                    onclick="openModal('newTransactionModal')">Create your first
                                                    transaction</a></p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Appointments Section -->
            <section id="appointments" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <span>
                            <i class="fas fa-calendar-alt me-2"></i>
                            <span class="fw-bold">Appointments</span>
                        </span>
                        <button class="btn btn-light btn-sm fw-bold" onclick="openSimpleAppointmentModal()">
                            <i class="fas fa-calendar-plus"></i> Schedule Appointment
                        </button>
                    </div>
                    <div class="card-body" style="background: var(--light-bg);">
                        <!-- Appointment Quick Actions -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="d-flex gap-3 flex-wrap">
                                    <button class="btn btn-outline-primary btn-sm"
                                        onclick="openSimpleAppointmentModal()">
                                        <i class="fas fa-plus"></i> New Appointment
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm"
                                        onclick="filterAppointments('upcoming')">
                                        <i class="fas fa-clock"></i> Upcoming
                                    </button>
                                    <button class="btn btn-outline-success btn-sm"
                                        onclick="filterAppointments('completed')">
                                        <i class="fas fa-check"></i> Completed
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm"
                                        onclick="filterAppointments('cancelled')">
                                        <i class="fas fa-ban"></i> Cancelled
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control form-control-sm" id="appointmentSearch"
                                    placeholder="Search appointments..." onkeyup="filterAppointments()">
                            </div>
                        </div>
                        <!-- Appointment Calendar Preview -->
                        <div class="mb-4">
                            <div class="rounded shadow-sm p-3 d-flex align-items-center gap-3"
                                style="background: var(--light-bg);">
                                <i class="fas fa-calendar-week fa-2x text-primary"></i>
                                <div>
                                    <div class="fw-bold">Next Appointment:</div>
                                    <?php if (!empty($appointments)):
                                        $next = null;
                                        foreach ($appointments as $a) {
                                            if (strtotime($a['appointment_date']) > time()) {
                                                $next = $a;
                                                break;
                                            }
                                        }
                                        ?>
                                        <?php if ($next): ?>
                                            <span class="text-primary fw-bold"><?= esc($next['title']) ?></span>
                                            <span
                                                class="badge bg-info ms-2"><?= date('M d, Y g:i A', strtotime($next['appointment_date'])) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">No upcoming appointments</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">No appointments scheduled</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- Appointments Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="appointmentsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Date & Time</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Assessor</th>
                                        <th>Property</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($appointments)): ?>
                                        <?php foreach ($appointments as $appointment): ?>
                                            <?php
                                            $status = strtolower($appointment['status'] ?? 'pending');
                                            $statusBadge = [
                                                'pending' => 'warning',
                                                'confirmed' => 'success',
                                                'completed' => 'primary',
                                                'cancelled' => 'danger'
                                            ][$status] ?? 'secondary';
                                            ?>
                                            <tr data-status="<?= $status ?>">
                                                <td>
                                                    <span class="fw-bold"><?= esc($appointment['title']) ?></span>
                                                    <div class="text-muted small"><?= esc($appointment['description']) ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge"
                                                        style="background: var(--light-bg); color: var(--text-color);">
                                                        <?= date('M d, Y', strtotime($appointment['appointment_date'])) ?>
                                                        <?= date('g:i A', strtotime($appointment['appointment_date'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-info text-white"><?= ucwords(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $statusBadge ?>">
                                                        <?= ucfirst($status) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?= !empty($appointment['assessor_name']) ? esc($appointment['assessor_name']) : '<span class="text-muted">Any</span>' ?>
                                                </td>
                                                <td>
                                                    <?= !empty($appointment['property_name']) ? esc($appointment['property_name']) : '<span class="text-muted">N/A</span>' ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-info" title="View Details"
                                                            onclick="viewAppointment('<?= $appointment['id'] ?>')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <?php if ($status === 'pending' || $status === 'confirmed'): ?>
                                                            <button class="btn btn-warning" title="Reschedule"
                                                                onclick="rescheduleAppointment('<?= $appointment['id'] ?>')">
                                                                <i class="fas fa-calendar-edit"></i>
                                                            </button>
                                                            <button class="btn btn-danger" title="Cancel"
                                                                onclick="cancelAppointment('<?= $appointment['id'] ?>')">
                                                                <i class="fas fa-ban"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                                                <div class="fw-bold mb-2">No appointments found</div>
                                                <button class="btn btn-primary btn-sm"
                                                    onclick="openSimpleAppointmentModal()">
                                                    <i class="fas fa-calendar-plus"></i> Schedule Your First Appointment
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Appointment Details Modal (optional, for viewAppointment) -->
                <div id="viewAppointmentModal" class="modal">
                    <div class="modal-content" style="max-width: 600px;">
                        <div class="modal-header">
                            <h4><i class="fas fa-calendar"></i> Appointment Details</h4>
                            <button class="modal-close" onclick="closeModal('viewAppointmentModal')">&times;</button>
                        </div>
                        <div class="modal-body" id="appointmentDetailsContent">
                            <!-- Details will be loaded here -->
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm"
                                onclick="closeModal('viewAppointmentModal')">Close</button>
                        </div>
                    </div>
                </div>
                <script>
                    // Appointment filtering
                    function filterAppointments(status = null) {
                        const searchText = document.getElementById('appointmentSearch')?.value?.toLowerCase() || '';
                        document.querySelectorAll('#appointmentsTable tbody tr').forEach(row => {
                            const rowStatus = row.getAttribute('data-status');
                            let matchesStatus = true;
                            if (status === 'upcoming') {
                                matchesStatus = (rowStatus === 'pending' || rowStatus === 'confirmed');
                            } else if (status === 'completed') {
                                matchesStatus = (rowStatus === 'completed');
                            } else if (status === 'cancelled') {
                                matchesStatus = (rowStatus === 'cancelled');
                            } else if (status) {
                                matchesStatus = (rowStatus === status);
                            }
                            const matchesSearch = !searchText || row.textContent.toLowerCase().includes(searchText);
                            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
                        });
                    }
                    // Appointment details modal
                    function viewAppointment(id) {
                        showLoading();
                        fetch(`<?= base_url('owner/appointment/view/') ?>${id}`, {
                            method: 'GET',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        })
                            .then(r => r.json())
                            .then(data => {
                                hideLoading();
                                if (data.success && data.appointment) {
                                    const a = data.appointment;
                                    document.getElementById('appointmentDetailsContent').innerHTML = `
                                    <div>
                                        <h5 class="fw-bold mb-2">${escapeHtml(a.title)}</h5>
                                        <div class="mb-2">
                                            <span class="badge bg-info">${ucwords(a.appointment_type.replace(/_/g, ' '))}</span>
                                            <span class="badge bg-secondary ms-2">${a.status}</span>
                                        </div>
                                        <div class="mb-2"><i class="fas fa-calendar-alt"></i> ${formatDateTime(a.appointment_date)}</div>
                                        <div class="mb-2"><i class="fas fa-user"></i> Assessor: ${a.assessor_name || 'Any'}</div>
                                        <div class="mb-2"><i class="fas fa-home"></i> Property: ${a.property_name || 'N/A'}</div>
                                        <div class="mb-2"><i class="fas fa-align-left"></i> ${escapeHtml(a.description)}</div>
                                        ${a.notes ? `<div class="mt-2 text-muted"><i class="fas fa-sticky-note"></i> ${escapeHtml(a.notes)}</div>` : ''}
                                    </div>
                                `;
                                    openModal('viewAppointmentModal');
                                } else {
                                    showAdvancedNotification('Error', 'Failed to load appointment details', 'error');
                                }
                            })
                            .catch(() => {
                                hideLoading();
                                showAdvancedNotification('Error', 'Failed to load appointment details', 'error');
                            });
                    }

                    // Reschedule and Cancel Appointment
                    function rescheduleAppointment(id) {
                        if (!id) {
                            showAdvancedNotification('Error', 'Invalid appointment ID', 'error');
                            return;
                        }
                        showLoading();
                        fetch(`<?= base_url('owner/appointment/view/') ?>${id}`, {
                            method: 'GET',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        })
                            .then(r => r.json())
                            .then(data => {
                                hideLoading();
                                if (data.success && data.appointment) {
                                    rescheduleCurrentAppointment = data.appointment;
                                    document.getElementById('rescheduleAppointmentId').value = data.appointment.id;
                                    document.getElementById('currentAppointmentDateTime').innerHTML =
                                        `<strong>${formatDateTime(data.appointment.appointment_date)}</strong>`;
                                    // Pre-fill date
                                    const dateInput = document.getElementById('rescheduleDate');
                                    const apptDate = data.appointment.appointment_date.split(' ')[0];
                                    dateInput.value = apptDate;
                                    dateInput.min = new Date().toISOString().split('T')[0];
                                    rescheduleSelectedDate = apptDate;
                                    rescheduleSelectedTime = data.appointment.appointment_date.split(' ')[1]?.substring(0, 5) || null;
                                    document.getElementById('rescheduleNotes').value = data.appointment.notes || '';
                                    loadRescheduleTimeSlots();
                                    openModal('rescheduleAppointmentModal');
                                    updateRescheduleValidation();
                                } else {
                                    showAdvancedNotification('Error', data.message || 'Failed to load appointment', 'error');
                                }
                            })
                            .catch(() => {
                                hideLoading();
                                showAdvancedNotification('Error', 'Failed to load appointment', 'error');
                            });
                    }

                    function cancelAppointment(id) {
                        if (confirm('Are you sure you want to cancel this appointment?')) {
                            showLoading();
                            fetch(`<?= base_url('owner/appointment/cancel/') ?>${id}`, {
                                method: 'POST',
                                headers: { 
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                                }
                            })
                                .then(r => r.json())
                                .then(data => {
                                    hideLoading();
                                    if (data.success) {
                                        showAdvancedNotification('Cancelled', 'Appointment cancelled successfully.', 'success');
                                        setTimeout(() => window.location.reload(), 1200);
                                    } else {
                                        showAdvancedNotification('Error', data.message || 'Failed to cancel appointment', 'error');
                                    }
                                })
                                .catch(() => {
                                    hideLoading();
                                    showAdvancedNotification('Error', 'Failed to cancel appointment', 'error');
                                });
                        }
                    }
                    // END OF cancel appointment
                    // Utility functions
                    function escapeHtml(text) {
                        const div = document.createElement('div');
                        div.textContent = text || '';
                        return div.innerHTML;
                    }
                    function ucwords(str) {
                        return (str || '').replace(/(^|\s)\S/g, l => l.toUpperCase());
                    }
                    function formatDateTime(dt) {
                        const d = new Date(dt);
                        return d.toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true });
                    }
                </script>
            </section>

            <!-- Documents Section -->
            <section id="documents" class="content-section">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-file-alt"></i> Documents</span>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-2" onclick="toggleDocumentView()">
                                <i class="fas fa-th-large" id="viewToggleIcon"></i>
                            </button>
                            <button class="btn btn-primary btn-sm" onclick="openModal('uploadDocumentModal')">
                                <i class="fas fa-upload"></i> Upload Document
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Search and Filter Bar -->
                        <div class="mb-3">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="documentSearch"
                                        placeholder="Search documents..." onkeyup="filterDocuments()">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="documentTypeFilter" onchange="filterDocuments()">
                                        <option value="">All Document Types</option>
                                        <option value="tax_declaration">Tax Declaration</option>
                                        <option value="title">Title</option>
                                        <option value="survey_plan">Survey Plan</option>
                                        <option value="id_document">ID Document</option>
                                        <option value="authorization_letter">Authorization Letter</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="statusFilter" onchange="filterDocuments()">
                                        <option value="">All Statuses</option>
                                        <option value="pending">Pending Verification</option>
                                        <option value="verified">Verified</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="expired">Expired</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Documents Grid/List View -->
                        <div id="documentsContainer" class="documents-grid">
                            <?php if (!empty($documents)): ?>
                                <?php foreach ($documents as $doc): ?>
                                    <div class="document-item" data-type="<?= esc($doc['document_type']) ?>"
                                        data-status="<?= esc($doc['verification_status']) ?>">
                                        <div class="document-header">
                                            <div class="document-icon">
                                                <?php
                                                $iconClass = 'fa-file';
                                                switch ($doc['file_type']) {
                                                    case 'application/pdf':
                                                        $iconClass = 'fa-file-pdf text-danger';
                                                        break;
                                                    case 'image/jpeg':
                                                    case 'image/png':
                                                        $iconClass = 'fa-file-image text-info';
                                                        break;
                                                    case 'application/msword':
                                                    case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
                                                        $iconClass = 'fa-file-word text-primary';
                                                        break;
                                                }
                                                ?>
                                                <i class="fas <?= $iconClass ?> fa-2x"></i>
                                            </div>
                                            <div class="verification-badge <?= $doc['verification_status'] ?>">
                                                <?php
                                                $statusIcon = 'fa-clock';
                                                $statusClass = 'text-warning';
                                                switch ($doc['verification_status']) {
                                                    case 'verified':
                                                        $statusIcon = 'fa-check-circle';
                                                        $statusClass = 'text-success';
                                                        break;
                                                    case 'rejected':
                                                        $statusIcon = 'fa-times-circle';
                                                        $statusClass = 'text-danger';
                                                        break;
                                                    case 'expired':
                                                        $statusIcon = 'fa-exclamation-circle';
                                                        $statusClass = 'text-secondary';
                                                        break;
                                                }
                                                ?>
                                                <i class="fas <?= $statusIcon ?> <?= $statusClass ?>"></i>
                                                <span><?= ucfirst($doc['verification_status']) ?></span>
                                            </div>
                                        </div>
                                        <div class="document-info">
                                            <h6 class="document-name" title="<?= esc($doc['original_filename']) ?>">
                                                <?= esc($doc['document_name']) ?>
                                            </h6>
                                            <p class="document-type badge bg-info text-white">
                                                <?= ucwords(str_replace('_', ' ', $doc['document_type'])) ?>
                                            </p>
                                            <div class="document-meta">
                                                <span class="file-size text-muted" title="File Size">
                                                    <i class="fas fa-hdd"></i> <?= formatBytes($doc['file_size']) ?>
                                                </span>
                                                <span class="upload-date text-muted" title="Upload Date">
                                                    <i class="fas fa-calendar-alt"></i> <?= formatDate($doc['created_at']) ?>
                                                </span>
                                            </div>
                                            <?php if (!empty($doc['notes'])): ?>
                                                <div class="document-notes text-muted mt-2">
                                                    <small><i class="fas fa-sticky-note"></i> <?= esc($doc['notes']) ?></small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="document-actions">
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-info" onclick="viewDocument(<?= $doc['id'] ?>)"
                                                    title="View Document Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-secondary"
                                                    onclick="downloadDocument(<?= $doc['id'] ?>)" title="Download Document">
                                                    <i class="fas fa-download"></i>
                                                </button>
                                                <?php if ($doc['verification_status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-warning" onclick="editDocument(<?= $doc['id'] ?>)"
                                                        title="Edit Document Details">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if (in_array($doc['verification_status'], ['rejected', 'expired'])): ?>
                                                    <button class="btn btn-sm btn-success"
                                                        onclick="resubmitDocument(<?= $doc['id'] ?>)" title="Resubmit Document">
                                                        <i class="fas fa-redo"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="deleteDocument(<?= $doc['id'] ?>)" title="Delete Document">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-file-upload fa-3x text-primary mb-3"></i>
                                    <h5>No Documents Yet</h5>
                                    <p class="text-muted">Start by uploading your property-related documents for
                                        verification</p>
                                    <button class="btn btn-primary" onclick="openModal('uploadDocumentModal')">
                                        <i class="fas fa-upload"></i> Upload Your First Document
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Upload Document Modal -->
            <div id="uploadDocumentModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3><i class="fas fa-upload"></i> Upload Document</h3>
                        <button class="modal-close" onclick="closeModal('uploadDocumentModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="documentUploadForm" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Document Type *</label>
                                        <select class="form-control" id="docType" required>
                                            <option value="">Select Document Type</option>
                                            <option value="tax_declaration">Tax Declaration</option>
                                            <option value="title">Title</option>
                                            <option value="survey_plan">Survey Plan</option>
                                            <option value="id_document">ID Document</option>
                                            <option value="authorization_letter">Authorization Letter</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a document type</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Related Property</label>
                                        <select class="form-control" id="relatedProperty">
                                            <option value="">Select Property</option>
                                        </select>
                                        <div class="form-text text-muted">Optional: Link this document to a property
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label class="form-label">Document Name *</label>
                                <input type="text" class="form-control" id="docName" required
                                    placeholder="Enter a descriptive name for this document">
                                <div class="invalid-feedback">Please enter a document name</div>
                            </div>

                            <div class="form-group mt-3">
                                <label class="form-label">Document File *</label>
                                <div class="custom-file-upload">
                                    <input type="file" class="form-control" id="docFile"
                                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                                    <div id="filePreview" class="mt-2 d-none">
                                        <div class="selected-file d-flex align-items-center">
                                            <i class="fas fa-file me-2"></i>
                                            <span id="selectedFileName"></span>
                                            <button type="button" class="btn btn-link text-danger"
                                                onclick="clearFileSelection()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> Supported formats: PDF, DOC, DOCX, JPG, PNG
                                        <br>
                                        <i class="fas fa-exclamation-circle"></i> Maximum file size: 5MB
                                    </small>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" id="docNotes" rows="3"
                                    placeholder="Add any additional information about this document"></textarea>
                            </div>

                            <div class="form-group mt-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="isPublic">
                                    <label class="form-check-label" for="isPublic">
                                        Make this document public
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Public documents can be viewed by assessors and administrators
                                </small>
                            </div>

                            <div class="alert alert-info mt-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="docConfirm" required>
                                    <label class="form-check-label" for="docConfirm">
                                        I confirm that this document is authentic, accurate, and I have the right to
                                        upload it
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" onclick="closeModal('uploadDocumentModal')">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button class="btn btn-primary" onclick="submitDocument()" id="uploadBtn" disabled>
                            <i class="fas fa-upload"></i> Upload Document
                        </button>
                    </div>
                </div>
            </div>

            <script>
                // File upload preview
                document.getElementById('docFile').addEventListener('change', function (e) {
                    const filePreview = document.getElementById('filePreview');
                    const fileName = document.getElementById('selectedFileName');
                    const uploadBtn = document.getElementById('uploadBtn');

                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        fileName.textContent = file.name;
                        filePreview.classList.remove('d-none');

                        // Validate file size
                        if (file.size > 5 * 1024 * 1024) {
                            alert('File size exceeds 5MB limit');
                            this.value = '';
                            filePreview.classList.add('d-none');
                            return;
                        }
                    } else {
                        filePreview.classList.add('d-none');
                    }

                    validateForm();
                });

                // Clear file selection
                function clearFileSelection() {
                    document.getElementById('docFile').value = '';
                    document.getElementById('filePreview').classList.add('d-none');
                    validateForm();
                }

                // Form validation
                function validateForm() {
                    const docType = document.getElementById('docType').value;
                    const docName = document.getElementById('docName').value;
                    const docFile = document.getElementById('docFile').value;
                    const docConfirm = document.getElementById('docConfirm').checked;
                    const uploadBtn = document.getElementById('uploadBtn');

                    uploadBtn.disabled = !(docType && docName && docFile && docConfirm);
                }

                // Add validation listeners
                ['docType', 'docName', 'docFile', 'docConfirm'].forEach(id => {
                    document.getElementById(id).addEventListener('change', validateForm);
                });
                document.getElementById('docName').addEventListener('input', validateForm);
            </script>

            <!-- Document View Modal -->
            <div id="viewDocumentModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3><i class="fas fa-file-alt"></i> Document Details</h3>
                        <button class="modal-close" onclick="closeModal('viewDocumentModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div id="documentDetails"></div>
                        <div id="documentPreview" class="mt-3"></div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary btn-sm"
                            onclick="closeModal('viewDocumentModal')">Close</button>
                        <button class="btn btn-primary btn-sm" onclick="downloadDocument(currentDocumentId)">
                            <i class="fas fa-download"></i> Download
                        </button>
                    </div>
                </div>
            </div>

            <script>
                let currentDocumentId = null;

                function viewDocument(documentId) {
                    currentDocumentId = documentId;
                    if (!documentId) {
                        showAdvancedNotification('Error', 'Invalid document ID', 'error');
                        return;
                    }

                    showLoading();

                    fetch(`<?= base_url('owner/documents/view/') ?>${documentId}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            hideLoading();
                            if (data.status === 'success' && data.data) {
                                const doc = data.data;
                                const details = document.getElementById('documentDetails');
                                const preview = document.getElementById('documentPreview');

                                // Format document details
                                details.innerHTML = `
                <div class="document-details">
                    <h4 class="mb-3">${escapeHtml(doc.document_name)}</h4>
                    <div class="document-meta-grid">
                        <div class="meta-item">
                            <strong>Type:</strong> ${doc.document_type.replace(/_/g, ' ').toUpperCase()}
                        </div>
                        <div class="meta-item">
                            <strong>Status:</strong> 
                            <span class="badge badge-${doc.verification_status}">
                                ${doc.verification_status.toUpperCase()}
                            </span>
                        </div>
                        <div class="meta-item">
                            <strong>Uploaded:</strong> ${formatDate(doc.created_at)}
                        </div>
                        <div class="meta-item">
                            <strong>File Size:</strong> ${formatBytes(doc.file_size)}
                        </div>
                        ${doc.property_id ? `
                        <div class="meta-item">
                            <strong>Related Property:</strong> ${escapeHtml(doc.property_name || 'N/A')}
                        </div>
                        ` : ''}
                    </div>
                    ${doc.notes ? `
                    <div class="document-notes mt-3">
                        <strong>Notes:</strong>
                        <p class="text-muted">${escapeHtml(doc.notes)}</p>
                    </div>
                    ` : ''}
                </div>
            `;

                                // Setup preview with better URL handling
                                if (doc.preview_url) {
                                    // Ensure the URL is properly formatted
                                    let previewUrl = doc.preview_url;

                                    // If it's a relative path, make it absolute
                                    if (!previewUrl.startsWith('http') && !previewUrl.startsWith('/')) {
                                        previewUrl = `<?= base_url() ?>${previewUrl}`;
                                    } else if (previewUrl.startsWith('/') && !previewUrl.startsWith('//')) {
                                        previewUrl = `<?= base_url() ?>${previewUrl.substring(1)}`;
                                    }

                                    // Add cache buster to prevent caching issues
                                    const cacheBuster = new Date().getTime();
                                    previewUrl += (previewUrl.includes('?') ? '&' : '?') + `t=${cacheBuster}`;
                                    preview.innerHTML = `
        <div class="preview-container">
            ${doc.mime_type && doc.mime_type.startsWith('image/')
                                            ? `<img src="${previewUrl}" alt="Document Preview" class="img-fluid">`
                                            : doc.mime_type === 'application/pdf'
                                                ? `<iframe src="${previewUrl}" class="document-preview-frame"></iframe>`
                                                : doc.mime_type && (doc.mime_type.includes('text') || doc.mime_type.includes('html'))
                                                    ? `<iframe src="${previewUrl}" class="document-preview-frame"></iframe>`
                                                    // ADD SUPPORT FOR MORE FILE TYPES BELOW
                                                    : doc.mime_type === 'application/msword' || doc.mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                                                        ? `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(previewUrl)}" class="document-preview-frame"></iframe>`
                                                        : `<div class="file-download-preview">
                                    <i class="fas fa-file-alt fa-3x"></i>
                                    <p>Preview not available for this file type</p>
                                    <a href="${previewUrl}" target="_blank" class="btn btn-primary">
                                        <i class="fas fa-download"></i> Download File
                                    </a>
                                </div>`
                                        }
        </div>
    `;
                                } else {
                                    preview.innerHTML = `
                    <div class="no-preview">
                        <i class="fas fa-file-alt fa-3x"></i>
                        <p>Preview not available for this document</p>
                    </div>
                `;
                                }

                                openModal('viewDocumentModal');
                            } else {
                                showAdvancedNotification('Error', data.message || 'Failed to load document details', 'error');
                            }
                        })
                        .catch(error => {
                            hideLoading();
                            console.error('Error viewing document:', error);
                            showAdvancedNotification('Error', 'Failed to load document details. Please try again.', 'error');
                        });
                }

                // Helper function to escape HTML characters
                function escapeHtml(text) {
                    if (!text) return '';
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                }

                // Helper function to check if URL is accessible
                function checkImageLoad(url) {
                    return new Promise((resolve) => {
                        const img = new Image();
                        img.onload = () => resolve(true);
                        img.onerror = () => resolve(false);
                        img.src = url;
                    });
                }

                // Document download function with error handling
                function downloadDocument(documentId) {
                    if (!documentId) {
                        showAdvancedNotification('Error', 'Invalid document ID', 'error');
                        return;
                    }

                    showLoading();

                    fetch(`<?= base_url('owner/documents/download/') ?>${documentId}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => {
                            if (response.ok) return response.blob();
                            throw new Error('Download failed');
                        })
                        .then(blob => {
                            hideLoading();
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = `document-${documentId}`;
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                            a.remove();
                        })
                        .catch(error => {
                            hideLoading();
                            showAdvancedNotification('Error', 'Failed to download document', 'error');
                        });
                }

                // Property list loading function
                function loadProperties() {
                    fetch('<?= base_url('owner/properties/list') ?>')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const select = document.getElementById('relatedProperty');
                                if (select) {
                                    select.innerHTML = '<option value="">Select Property</option>';
                                    data.properties.forEach(property => {
                                        const option = document.createElement('option');
                                        option.value = property.id;
                                        option.textContent = `${property.tax_declaration_no} - ${property.street}, ${property.barangay}`;
                                        select.appendChild(option);
                                    });
                                }
                            } else {
                                console.error('Failed to load properties:', data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error loading properties:', error);
                            showAdvancedNotification('Error', 'Failed to load properties', 'error');
                        });
                }

                // Document filter function
                function filterDocuments() {
                    const searchText = document.getElementById('documentSearch').value.toLowerCase();
                    const typeFilter = document.getElementById('documentTypeFilter').value;
                    const statusFilter = document.getElementById('statusFilter').value;

                    const documents = document.querySelectorAll('.document-item');

                    documents.forEach(doc => {
                        const type = doc.getAttribute('data-type');
                        const status = doc.getAttribute('data-status');
                        const text = doc.textContent.toLowerCase();

                        const matchesSearch = !searchText || text.includes(searchText);
                        const matchesType = !typeFilter || type === typeFilter;
                        const matchesStatus = !statusFilter || status === statusFilter;

                        doc.style.display = (matchesSearch && matchesType && matchesStatus) ? 'flex' : 'none';
                    });
                }

                // Document view toggle function
                function toggleDocumentView() {
                    const container = document.getElementById('documentsContainer');
                    const icon = document.getElementById('viewToggleIcon');

                    if (container.classList.contains('documents-grid')) {
                        container.classList.remove('documents-grid');
                        container.classList.add('documents-list');
                        icon.classList.remove('fa-th-large');
                        icon.classList.add('fa-list');
                    } else {
                        container.classList.remove('documents-list');
                        container.classList.add('documents-grid');
                        icon.classList.remove('fa-list');
                        icon.classList.add('fa-th-large');
                    }
                }

                // Initialize document management features
                document.addEventListener('DOMContentLoaded', function () {
                    // Load properties for dropdown
                    loadProperties();

                    // Setup filter listeners
                    const filterInputs = ['documentSearch', 'documentTypeFilter', 'statusFilter'];
                    filterInputs.forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.addEventListener('input', filterDocuments);
                            element.addEventListener('change', filterDocuments);
                        }
                    });

                    // Initialize view toggle
                    const viewToggle = document.getElementById('viewToggleIcon');
                    if (viewToggle) {
                        const savedView = localStorage.getItem('documentView');
                        if (savedView === 'list') {
                            toggleDocumentView();
                        }
                    }
                });

                // Helper function to format file sizes
                function formatBytes(bytes, decimals = 2) {
                    if (bytes === 0) return '0 Bytes';

                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));

                    return parseFloat((bytes / Math.pow(k, i)).toFixed(decimals)) + ' ' + sizes[i];
                }

                // Helper function to format dates
                function formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }

                // View document details function
                //load user properties for the dropdown
                document.addEventListener('DOMContentLoaded', function () {
                    fetch('<?= base_url('owner/properties/list') ?>')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.properties) {
                                const select = document.getElementById('relatedProperty');
                                data.properties.forEach(property => {
                                    const option = document.createElement('option');
                                    option.value = property.id;
                                    option.textContent = `${property.tax_declaration_no} - ${property.street}`;
                                    select.appendChild(option);
                                });
                            }
                        })
                        .catch(error => console.error('Error loading properties:', error));

                    // Add form validation listeners
                    ['docType', 'docName', 'docFile', 'docConfirm'].forEach(id => {
                        document.getElementById(id)?.addEventListener('change', validateForm);
                    });
                    document.getElementById('docName')?.addEventListener('input', validateForm);
                });
            </script>


        </main>
    </div>



    <!-- Modals -->

    <!-- Profile Edit Modal -->
    <div id="profileEditModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Update Profile</h3>
                <button class="modal-close" onclick="closeModal('profileEditModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="modalFirstName">First Name</label>
                            <input type="text" class="form-control" id="modalFirstName"
                                value="<?= esc($user['firstname']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="modalLastName">Last Name</label>
                            <input type="text" class="form-control" id="modalLastName"
                                value="<?= esc($user['lastname']) ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="modalEmail">Email</label>
                    <input type="email" class="form-control" id="modalEmail" value="<?= esc($user['email']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="modalPhone">Phone</label>
                    <input type="tel" class="form-control" id="modalPhone" value="<?= esc($user['phone']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" id="modalAddress"
                        rows="3">123 Main Street, Barangay San Jose, City</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('profileEditModal')">Cancel</button>
                <button class="btn btn-primary btn-sm" onclick="saveProfileModal()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Property View Modal -->
    <div id="propertyViewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-home"></i> Property Details</h3>
                <button class="modal-close" onclick="closeModal('propertyViewModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div id="propertyDetails">
                    <!-- Property details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('propertyViewModal')">Close</button>
                <button class="btn btn-primary btn-sm" onclick="editPropertyFromModal()">Edit Property</button>
            </div>
        </div>
    </div>

    <!-- Property Edit Modal -->
    <div id="propertyEditModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit Property</h3>
                <button class="modal-close" onclick="closeModal('propertyEditModal')">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editPropertyId">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tax Declaration Number *</label>
                            <input type="text" class="form-control" id="editTaxDeclarationNo" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Title Number</label>
                            <input type="text" class="form-control" id="editTitleNumber">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Property Type *</label>
                            <select class="form-control" id="editPropertyType" required>
                                <option value="">Select Property Type</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="agricultural">Agricultural</option>
                                <option value="institutional">Institutional</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Property Classification</label>
                            <input type="text" class="form-control" id="editPropertyClassification">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Unit No.</label>
                            <input type="text" class="form-control" id="editUnitNo">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Lot No.</label>
                            <input type="text" class="form-control" id="editLotNo">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Block No.</label>
                            <input type="text" class="form-control" id="editBlockNo">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Street *</label>
                            <input type="text" class="form-control" id="editStreet" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Barangay *</label>
                            <input type="text" class="form-control" id="editBarangay" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">City/Municipality</label>
                            <input type="text" class="form-control" id="editCityMunicipality">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Province</label>
                            <input type="text" class="form-control" id="editProvince">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="editZipCode">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Land Area (sq.m)</label>
                            <input type="number" class="form-control" id="editLandArea" step="0.01">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Floor Area (sq.m)</label>
                            <input type="number" class="form-control" id="editFloorArea" step="0.01">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Market Value (₱)</label>
                            <input type="number" class="form-control" id="editMarketValue" step="0.01">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Year Constructed</label>
                            <input type="number" class="form-control" id="editYearConstructed" min="1900" max="2025">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Property Boundaries</label>
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="editBoundariesNorth"
                                placeholder="North Boundary">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="editBoundariesSouth"
                                placeholder="South Boundary">
                        </div>
                    </div>
                    <div class="row" style="margin-top: 0.5rem;">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="editBoundariesEast" placeholder="East Boundary">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="editBoundariesWest" placeholder="West Boundary">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Additional Notes</label>
                    <textarea class="form-control" id="editPropertyNotes" rows="3"
                        placeholder="Any additional information about the property"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('propertyEditModal')">Cancel</button>
                <button class="btn btn-primary btn-sm" onclick="savePropertyEdit()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Add Property Modal -->
    <div id="addPropertyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus"></i> Add New Property</h3>
                <button class="modal-close" onclick="closeModal('addPropertyModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="newTaxDeclarationNo">Tax Declaration Number *</label>
                            <input type="text" class="form-control" id="newTaxDeclarationNo" placeholder="TD-YYYY-XXX"
                                required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="newTitleNumber">Title Number</label>
                            <input type="text" class="form-control" id="newTitleNumber" placeholder="TCT-XXXXX">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Property Type *</label>
                            <select class="form-control" id="newPropertyType" required>
                                <option value="">Select Property Type</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="agricultural">Agricultural</option>
                                <option value="institutional">Institutional</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Property Classification</label>
                            <input type="text" class="form-control" id="newPropertyClassification"
                                placeholder="e.g., Single Family Residence">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Unit No.</label>
                            <input type="text" class="form-control" id="newUnitNo" placeholder="Unit Number">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Lot No.</label>
                            <input type="text" class="form-control" id="newLotNo" placeholder="Lot Number">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Block No.</label>
                            <input type="text" class="form-control" id="newBlockNo" placeholder="Block Number">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Street *</label>
                            <input type="text" class="form-control" id="newStreet" placeholder="Street Address"
                                required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Barangay *</label>
                            <input type="text" class="form-control" id="newBarangay" placeholder="Barangay" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">City/Municipality</label>
                            <input type="text" class="form-control" id="newCityMunicipality"
                                placeholder="City/Municipality">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Province</label>
                            <input type="text" class="form-control" id="newProvince" placeholder="Province">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="newZipCode" placeholder="Zip Code">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Land Area (sq.m)</label>
                            <input type="number" class="form-control" id="newLandArea" placeholder="Land Area"
                                step="0.01">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Floor Area (sq.m)</label>
                            <input type="number" class="form-control" id="newFloorArea" placeholder="Floor Area"
                                step="0.01">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Market Value (₱)</label>
                            <input type="number" class="form-control" id="newMarketValue" placeholder="Market Value"
                                step="0.01">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Year Constructed</label>
                            <input type="number" class="form-control" id="newYearConstructed" placeholder="YYYY"
                                min="1900" max="2025">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Property Boundaries</label>
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="newBoundariesNorth"
                                placeholder="North Boundary">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="newBoundariesSouth"
                                placeholder="South Boundary">
                        </div>
                    </div>
                    <div class="row" style="margin-top: 0.5rem;">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="newBoundariesEast" placeholder="East Boundary">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="newBoundariesWest" placeholder="West Boundary">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Additional Notes</label>
                    <textarea class="form-control" id="newPropertyNotes" rows="3"
                        placeholder="Any additional information about the property"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('addPropertyModal')">Cancel</button>
                <button class="btn btn-primary btn-sm" onclick="savePropertyModal()">
                    <i class="fas fa-save"></i> Save Property
                </button>
            </div>
        </div>
    </div>

    <!-- New Transaction Modal -->
    <div id="newTransactionModal" class="modal">
        <div class="modal-content" style="max-width: 800px; width: 90%;">
            <div class="modal-header">
                <h3><i class="fas fa-plus"></i> New Transaction Request</h3>
                <button class="modal-close" onclick="closeModal('newTransactionModal')">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Progress Steps -->
                <div class="form-steps">
                    <div class="step active">1. Type</div>
                    <div class="step">2. Property</div>
                    <div class="step">3. Requestor</div>
                    <div class="step">4. Details</div>
                    <div class="step">5. Review</div>
                </div>

                <!-- Step 1: Transaction Type -->
                <div id="modalStep1" class="form-step active">
                    <h4>Transaction Type</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Transaction Type *</label>
                                <select class="form-control" id="modalTransactionType" onchange="updateSubTransaction()"
                                    required>
                                    <option value="">Select Transaction Type</option>
                                    <option value="assessment">New Assessment</option>
                                    <option value="certification">Certification</option>
                                    <option value="transfer">Transfer of Title</option>
                                    <option value="revision">Revision/Update</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Sub-Transaction</label>
                                <select class="form-control" id="modalSubTransaction">
                                    <option value="">Select Sub-Transaction</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Property Information -->
                <div id="modalStep2" class="form-step">
                    <h4>Property Information</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tax Declaration Number *</label>
                                <input type="text" class="form-control" id="modalTaxDeclarationNo"
                                    placeholder="TD-YYYY-XXX" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Title Number</label>
                                <input type="text" class="form-control" id="modalTitleNumber" placeholder="TCT-XXXXX">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Unit No.</label>
                                <input type="text" class="form-control" id="modalUnitNo" placeholder="Unit Number">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Lot No.</label>
                                <input type="text" class="form-control" id="modalLotNo" placeholder="Lot Number">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Block No.</label>
                                <input type="text" class="form-control" id="modalBlockNo" placeholder="Block Number">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Street *</label>
                                <input type="text" class="form-control" id="modalStreet" placeholder="Street Address"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Barangay *</label>
                                <input type="text" class="form-control" id="modalBarangay" placeholder="Barangay"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Purpose/Reason for Request *</label>
                        <textarea class="form-control" id="modalPurpose" rows="3"
                            placeholder="Briefly describe the purpose of this transaction" required></textarea>
                        <div id="purposeCharCount" class="character-count">0/500 characters</div>
                    </div>
                </div>

                <!-- Step 3: Requestor Information -->
                <div id="modalStep3" class="form-step">
                    <h4>Requestor Information</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Full Name *
                                    <small class="text-muted">
                                        <a href="javascript:void(0)" onclick="loadAndFillUserData()"
                                            class="text-primary" title="Auto-fill with my information">
                                            <i class="fas fa-user-plus"></i> Use my info
                                        </a>
                                    </small>
                                </label>
                                <input type="text" class="form-control" id="modalRequestorName"
                                    placeholder="Complete Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Relationship to Property</label>
                                <select class="form-control" id="modalRelationship">
                                    <option value="">Select Relationship</option>
                                    <option value="owner">Owner</option>
                                    <option value="heir">Heir</option>
                                    <option value="authorized_representative">Authorized Representative</option>
                                    <option value="agent">Agent</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Contact Number *</label>
                                <input type="tel" class="form-control" id="modalContactNumber"
                                    placeholder="+63 XXX XXX XXXX" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="modalEmailAddress"
                                    placeholder="email@example.com" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Complete Address *</label>
                        <textarea class="form-control" id="modalRequestorAddress" rows="3"
                            placeholder="Complete address of requestor" required></textarea>
                    </div>
                </div>

                <!-- Step 4: Additional Details -->
                <div id="modalStep4" class="form-step">
                    <h4>Additional Details</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Certificate Type</label>
                                <select class="form-control" id="modalCertTypes">
                                    <option value="">Select Certificate Type</option>
                                    <option value="tax_clearance">Tax Clearance</option>
                                    <option value="zonal_valuation">Zonal Valuation</option>
                                    <option value="true_copy">True Copy</option>
                                    <option value="certified_copy">Certified Copy</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Number of Copies</label>
                                <input type="number" class="form-control" id="modalCertCopies" value="1" placeholder="1"
                                    min="1" max="10" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Priority Level</label>
                                <select class="form-control" id="modalPriority">
                                    <option value="normal">Normal</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="rush">Rush</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Special Requirements</label>
                                <input type="text" class="form-control" id="modalRequirements"
                                    placeholder="Any special requirements">
                                <div id="requirementsCharCount" class="character-count">0/200 characters</div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Additional Remarks</label>
                        <textarea class="form-control" id="modalRemarks" rows="3"
                            placeholder="Any additional information or remarks"></textarea>
                        <div id="remarksCharCount" class="character-count">0/500 characters</div>
                    </div>
                </div>

                <!-- Step 5: Review and Submit -->
                <div id="modalStep5" class="form-step">
                    <h4>Review & Submit</h4>
                    <div id="modalReviewSummary">
                        <!-- Summary will be generated here -->
                    </div>
                    <div class="form-group" style="margin-top: 1rem;">
                        <label class="checkbox-label">
                            <input type="checkbox" id="modalTermsAccepted" required>
                            I agree to the terms and conditions and certify that the information provided is accurate
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="modalPrevBtn" class="btn btn-secondary btn-sm" onclick="modalPrevStep()"
                    style="display: none;">
                    <i class="fas fa-arrow-left"></i> Previous
                </button>
                <button id="modalNextBtn" class="btn btn-primary btn-sm" onclick="modalNextStep()">
                    Next <i class="fas fa-arrow-right"></i>
                </button>
                <button id="modalSubmitBtn" class="btn btn-success btn-sm" onclick="submitTransactionModal()"
                    style="display: none;">
                    <i class="fas fa-paper-plane"></i> Submit Request
                </button>
                <button class="btn btn-secondary btn-sm" onclick="closeModal('newTransactionModal')">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Simple Appointment Modal -->
    <div id="simpleAppointmentModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-calendar-plus"></i> Schedule Appointment</h3>
                <button class="modal-close" onclick="closeModal('simpleAppointmentModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="simpleAppointmentForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="simpleType">Appointment Type *</label>
                                <select class="form-control" id="simpleType" required>
                                    <option value="">Select Type</option>
                                    <option value="consultation">Consultation</option>
                                    <option value="property_inspection">Property Inspection</option>
                                    <option value="document_submission">Document Submission</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="simplePriority">Priority</label>
                                <select class="form-control" id="simplePriority">
                                    <option value="normal">Normal</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="simpleTitle">Title/Subject *</label>
                        <input type="text" class="form-control" id="simpleTitle"
                            placeholder="Brief title for your appointment" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="simpleDescription">Description *</label>
                        <textarea class="form-control" id="simpleDescription" rows="3"
                            placeholder="Describe what you need help with" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="simpleProperty">Related Property (Optional)</label>
                        <select class="form-control" id="simpleProperty">
                            <option value="">Select Property (Optional)</option>
                        </select>
                        <small class="form-text text-muted">Select a property if this appointment is related to a
                            specific property</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="simpleDate">Preferred Date *</label>
                                <input type="date" class="form-control" id="simpleDate" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="simpleDuration">Duration (minutes)</label>
                                <select class="form-control" id="simpleDuration">
                                    <option value="30">30 minutes</option>
                                    <option value="60" selected>1 hour</option>
                                    <option value="90">1.5 hours</option>
                                    <option value="120">2 hours</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Available Time Slots</label>
                        <small class="text-muted d-block mb-2">
                            <i class="fas fa-info-circle"></i>
                            Appointments require 1-hour advance booking. Past times are not available.
                        </small>
                        <div id="simpleTimeSlots" class="time-slots-container">
                            <p class="text-muted mb-0">Please select a date first</p>
                        </div>
                    </div>

                    <div id="simpleSelectedSummary" class="selected-summary" style="display: none;">
                        <div class="summary-content">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Selected: <strong id="simpleSelectedText"></strong></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="simpleAssessor">Preferred Assessor</label>
                                <select class="form-control" id="simpleAssessor">
                                    <option value="">Any Available</option>
                                </select>
                                <small class="form-text text-muted">Select your preferred assessor based on transaction
                                    type</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Reminder Settings</label>
                                <div class="reminder-options">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="reminderEmail" checked>
                                        <label class="form-check-label" for="reminderEmail">
                                            <i class="fas fa-envelope"></i> Email reminder (24 hours before)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="reminderSMS">
                                        <label class="form-check-label" for="reminderSMS">
                                            <i class="fas fa-sms"></i> SMS reminder (2 hours before)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="simpleLocation">Location</label>
                                <input type="text" class="form-control" id="simpleLocation"
                                    placeholder="Meeting location (optional)">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="simpleNotes">Additional Notes</label>
                        <textarea class="form-control" id="simpleNotes" rows="2"
                            placeholder="Any additional information or special requests"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" onclick="resetSimpleForm()">Reset Form</button>
                <button type="button" class="btn btn-secondary btn-sm"
                    onclick="closeModal('simpleAppointmentModal')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm" id="simpleSubmitBtn"
                    onclick="submitSimpleAppointment()" disabled>
                    <i class="fas fa-check"></i> Schedule Appointment
                </button>
            </div>
        </div>
    </div>

    <!-- Transaction View Modal -->
    <div id="viewTransactionModal" class="modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">
                        Transaction Details
                    </h4>
                    <button class="modal-close" onclick="closeModal('viewTransactionModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="transactionViewContent">
                        <!-- Transaction details will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" onclick="closeModal('viewTransactionModal')">Close</button>
                    <button class="btn btn-warning btn-sm" onclick="editTransactionFromView()">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Edit Modal -->
    <div id="editTransactionModal" class="modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">
                        <i class="fas fa-edit"></i> Edit Transaction
                    </h4>
                    <button class="modal-close" onclick="closeModal('editTransactionModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="editTransactionContent">
                        <!-- Edit form will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm"
                        onclick="closeModal('editTransactionModal')">Cancel</button>
                    <button class="btn btn-primary btn-sm" onclick="saveTransactionEdit()">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Transaction Confirmation Modal -->
    <div id="cancelTransactionModal" class="modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">
                        <i class="fas fa-ban text-warning"></i> Cancel Transaction
                    </h4>
                    <button class="modal-close" onclick="closeModal('cancelTransactionModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong class="alert-warning">Warning:</strong> This action cannot be undone.
                    </div>
                    <p>Are you sure you want to cancel this transaction?</p>
                    <div id="cancelTransactionInfo">
                        <!-- Transaction info will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm"
                        onclick="closeModal('cancelTransactionModal')">Keep</button>
                    <button class="btn btn-warning btn-sm" onclick="confirmCancelTransaction()">
                        <i class="fas fa-ban"></i> Cancel Transaction
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let currentStep = 1;
        let currentSection = 'dashboard';
        let selectedFiles = [];
        let currentTheme = 'light';
        let userOnlineStatus = true;
        let allowModalCloseOnOutsideClick = false; // Control modal close behavior

        // Theme toggle functionality
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.getElementById('themeIcon');

            if (currentTheme === 'light') {
                body.setAttribute('data-theme', 'dark');
                themeIcon.className = 'fas fa-sun';
                currentTheme = 'dark';
                localStorage.setItem('theme', 'dark');
            } else {
                body.removeAttribute('data-theme');
                themeIcon.className = 'fas fa-moon';
                currentTheme = 'light';
                localStorage.setItem('theme', 'light');
            }
        }

        // Notification dropdown functionality
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notificationDropdownMenu');
            const isVisible = dropdown.style.display === 'block';

            // Close all other dropdowns first
            document.querySelectorAll('.notification-dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });

            dropdown.style.display = isVisible ? 'none' : 'block';

            if (!isVisible) {
                // Load notifications when opening
                loadNotifications();
            }
        }

        function loadNotifications() {
            const notificationList = document.getElementById('notificationList');
            // For now, we'll use static content, but this can be made dynamic
            // You can add API call here to fetch real notifications
        }

        function markAllAsRead() {
            const unreadItems = document.querySelectorAll('.notification-item.unread');
            unreadItems.forEach(item => {
                item.classList.remove('unread');
            });

            // Update notification count
            const badge = document.getElementById('notificationCount');
            badge.textContent = '0';
            badge.style.display = 'none';
        }

        function viewAllNotifications() {
            // Close dropdown
            document.getElementById('notificationDropdownMenu').style.display = 'none';

            // Show notifications section or open modal
            showSection('notifications');

            loadNotifications();
            // Optionally, you can mark all as read when viewing
            markAllAsRead();

        }


        // Close notification dropdown when clicking outside
        document.addEventListener('click', function (event) {
            const dropdown = document.querySelector('.notification-dropdown');
            if (!dropdown.contains(event.target)) {
                document.getElementById('notificationDropdownMenu').style.display = 'none';
            }
        });

        // Enhanced clock update with calendar refresh
        function updateHeaderClockWithCalendar() {
            updateHeaderClock();
        }

        // Real-time header clock
        function updateHeaderClock() {
            const clock = document.getElementById('headerClock');
            const now = new Date();

            const timeString = now.toLocaleString('en-US', {
                weekday: 'short',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });

            if (clock) {
                clock.textContent = timeString;
            }
        }

        // User status management
        function updateUserStatus() {
            const statusElement = document.getElementById('userStatus');
            if (statusElement) {
                // Simulate online/offline status based on activity
                const isActive = document.visibilityState === 'visible';
                statusElement.className = `user-status ${isActive ? 'online' : 'offline'}`;
                userOnlineStatus = isActive;
            }
        }

        // Enhanced notification system
        function showAdvancedNotification(title, message, type = 'info', duration = 5000) {
            const notificationCenter = document.getElementById('notificationCenter');

            const notification = document.createElement('div');
            notification.className = 'advanced-notification';

            const icon = getNotificationIcon(type);
            notification.innerHTML = `
                <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                    <i class="fas ${icon}" style="color: ${getNotificationColor(type)}; font-size: 1.2rem; margin-top: 0.1rem;"></i>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem;">${title}</div>
                        <div style="font-size: 0.85rem; opacity: 0.8;">${message}</div>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" style="
                        background: none; border: none; color: var(--text-secondary); 
                        cursor: pointer; font-size: 1.1rem; padding: 0; width: 20px; height: 20px;
                        display: flex; align-items: center; justify-content: center;
                    ">×</button>
                </div>
            `;

            notificationCenter.appendChild(notification);

            // Trigger animation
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
                }, 400);
            }, duration);
        }

        // Profile dropdown functions
        function toggleProfileDropdown() {
            const dropdown = document.querySelector('.profile-dropdown');
            const menu = document.getElementById('profileDropdownMenu');

            dropdown.classList.toggle('active');
            menu.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            const dropdown = document.querySelector('.profile-dropdown');
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
                document.getElementById('profileDropdownMenu').classList.remove('show');
            }
        });

        function showHelp() {
            showAdvancedNotification(
                'Help & Support',
                'Contact our support team at support@iassess.com or call (02) 123-4567',
                'info'
            );
        }

        // Logout function
        function logout() {
            showAdvancedNotification('Logging out...', 'Please wait while we securely log you out.', 'info', 2000);

            // Clear local storage data
            localStorage.removeItem('theme');
            localStorage.removeItem('userPreferences');

            // Clear session storage
            sessionStorage.clear();

            // Redirect to logout endpoint after brief delay
            setTimeout(() => {
                window.location.href = '<?= base_url('auth/logout') ?>';
            }, 1000);
        }

        // Navigation functions
        function showSection(sectionName) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });

            // Show selected section
            document.getElementById(sectionName).classList.add('active');

            // Update navigation active states
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            document.querySelectorAll('.bottom-nav-item').forEach(item => {
                item.classList.remove('active');
            });

            // Set active navigation item
            if (event && event.target) {
                event.target.classList.add('active');
            }
            currentSection = sectionName;
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden';

            // Auto-fill user data when opening transaction modal
            if (modalId === 'newTransactionModal') {
                loadAndFillUserData();
            }
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';

            // Reset forms when closing modals
            if (modalId === 'newTransactionModal') {
                resetTransactionModal();
            }
        }

        // Simple modal close behavior - prevent closing when clicking outside
        window.onclick = function (event) {
            if (event.target.classList.contains('modal')) {
                if (allowModalCloseOnOutsideClick) {
                    // Allow closing when clicking outside
                    event.target.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
                // If allowModalCloseOnOutsideClick is false, do nothing (modal stays open)
            }
        }

        // Utility function to toggle modal close behavior
        function toggleModalCloseOnOutsideClick(enabled = null) {
            if (enabled === null) {
                // Toggle current state
                allowModalCloseOnOutsideClick = !allowModalCloseOnOutsideClick;
            } else {
                // Set specific state
                allowModalCloseOnOutsideClick = enabled;
            }

            const status = allowModalCloseOnOutsideClick ? 'enabled' : 'disabled';
            console.log(`Modal outside click closing is now ${status}`);

            return allowModalCloseOnOutsideClick;
        }

        // Function to load and auto-fill user data in transaction form

        function loadAndFillUserData() {
            showLoading();

            fetch('<?= base_url('owner/user-data') ?>', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success && data.data) {
                        const userData = data.data;
                        let filledFields = [];

                        // Auto-fill requestor information with user data
                        const requestorNameField = document.getElementById('modalRequestorName');
                        const emailField = document.getElementById('modalEmailAddress');
                        const phoneField = document.getElementById('modalContactNumber');
                        const addressField = document.getElementById('modalRequestorAddress');

                        if (requestorNameField && userData.full_name) {
                            requestorNameField.value = userData.full_name;
                            filledFields.push('Name');
                        }

                        if (emailField && userData.email) {
                            emailField.value = userData.email;
                            filledFields.push('Email');
                        }

                        if (phoneField && userData.phone) {
                            phoneField.value = userData.phone;
                            filledFields.push('Phone');
                        }

                        if (addressField && userData.address) {
                            addressField.value = userData.address;
                            filledFields.push('Address');
                        }

                        if (filledFields.length > 0) {
                            showAdvancedNotification('Auto-fill Complete',
                                `Filled: ${filledFields.join(', ')}`,
                                'success');
                        }

                        console.log('User data auto-filled successfully');
                    } else {
                        showAdvancedNotification('Auto-fill Failed',
                            'Unable to load your information. Please fill manually.',
                            'warning');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error loading user data:', error);
                    showAdvancedNotification('Auto-fill Error',
                        'Failed to load your information. Please fill manually.',
                        'error');
                });
        }

        // Override submitTransactionModal to use API
        function submitTransactionModal() {
            // Validate required fields
            const requiredFields = [{
                id: 'modalTransactionType',
                name: 'Transaction Type'
            },
            {
                id: 'modalRequestorName',
                name: 'Requestor Name'
            },
            {
                id: 'modalContactNumber',
                name: 'Contact Number'
            },
            {
                id: 'modalEmailAddress',
                name: 'Email Address'
            },
            {
                id: 'modalPurpose',
                name: 'Purpose'
            }
            ];

            const missingFields = [];
            for (const field of requiredFields) {
                const element = document.getElementById(field.id);
                if (!element || !element.value.trim()) {
                    missingFields.push(field.name);
                }
            }

            if (missingFields.length > 0) {
                showAdvancedNotification('Validation Error',
                    'Please fill in the following required fields: ' + missingFields.join(', '),
                    'warning');
                return;
            }

            // Validate email format
            const email = document.getElementById('modalEmailAddress').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showAdvancedNotification('Validation Error', 'Please enter a valid email address', 'warning');
                return;
            }

            // Validate contact number
            const contactNumber = document.getElementById('modalContactNumber').value;
            const phoneRegex = /^[0-9+\-\s()]{10,15}$/;
            if (!phoneRegex.test(contactNumber)) {
                showAdvancedNotification('Validation Error', 'Please enter a valid contact number', 'warning');
                return;
            }

            if (!document.getElementById('modalTermsAccepted').checked) {
                showAdvancedNotification('Terms Required', 'Please accept the terms and conditions to continue', 'warning');
                return;
            }

            showLoading();

            // Ensure cert_copies is always at least 1
            let certCopies = document.getElementById('modalCertCopies')?.value || '1';
            if (parseInt(certCopies) < 1) {
                certCopies = '1';
            }

            const transactionData = {
                transaction_type: document.getElementById('modalTransactionType')?.value || '',
                sub_type: document.getElementById('modalSubTransaction')?.value || '',
                tax_declaration_no: document.getElementById('modalTaxDeclarationNo')?.value || '',
                title_number: document.getElementById('modalTitleNumber')?.value || '',
                unit_no: document.getElementById('modalUnitNo')?.value || '',
                lot_no: document.getElementById('modalLotNo')?.value || '',
                block_no: document.getElementById('modalBlockNo')?.value || '',
                street: document.getElementById('modalStreet')?.value || '',
                barangay: document.getElementById('modalBarangay')?.value || '',
                purpose: document.getElementById('modalPurpose')?.value || '',
                requestor_name: document.getElementById('modalRequestorName')?.value || '',
                relationship: document.getElementById('modalRelationship')?.value || '',
                contact_number: document.getElementById('modalContactNumber')?.value || '',
                email_address: document.getElementById('modalEmailAddress')?.value || '',
                requestor_address: document.getElementById('modalRequestorAddress')?.value || '',
                cert_types: document.getElementById('modalCertTypes')?.value || '',
                cert_copies: certCopies,
                priority: document.getElementById('modalPriority')?.value || 'normal',
                requirements: document.getElementById('modalRequirements')?.value || '',
                remarks: document.getElementById('modalRemarks')?.value || ''
            };

            // Make API call to create transaction
            fetch('<?= base_url('owner/transaction/create') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(transactionData)
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAdvancedNotification('Transaction Submitted', 'Your transaction request has been submitted successfully!<br>Transaction Code: ' + data.transaction_code, 'success');
                        closeModal('newTransactionModal');
                        resetTransactionModal();
                        // Reload the page to show new transaction
                        window.location.reload();
                    } else {
                        let errorMessage = data.message;
                        if (data.errors) {
                            errorMessage += '<br>Errors: ' + Object.values(data.errors).join(', ');
                        }
                        showAdvancedNotification('Error', errorMessage, 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to submit transaction', 'error');
                });
        }

        // Transaction Modal Navigation Functions with Validation
        function modalNextStep() {
            // Validate current step before proceeding
            if (!validateCurrentStep()) {
                return; // Don't proceed if validation fails
            }

            if (currentStep < 5) {
                // Hide current step
                document.getElementById(`modalStep${currentStep}`).classList.remove('active');

                // Show next step
                currentStep++;
                document.getElementById(`modalStep${currentStep}`).classList.add('active');

                // Update progress steps
                updateStepProgress();

                // Update buttons
                updateModalButtons();

                // Generate review summary if on last step
                if (currentStep === 5) {
                    generateReviewSummary();
                }
            }
        }

        // Validation function for each step
        function validateCurrentStep() {
            let isValid = true;
            let errorMessages = [];

            switch (currentStep) {
                case 1: // Transaction Type
                    isValid = validateStep1(errorMessages);
                    break;
                case 2: // Property Information
                    isValid = validateStep2(errorMessages);
                    break;
                case 3: // Requestor Information
                    isValid = validateStep3(errorMessages);
                    break;
                case 4: // Additional Details
                    isValid = validateStep4(errorMessages);
                    break;
                default:
                    isValid = true;
            }

            // Update step validation status
            updateStepValidationStatus(currentStep, isValid);

            if (!isValid) {
                // Show detailed validation errors in modal
                let errorHtml = '<div class="validation-errors"><h6>Please fix the following errors:</h6><ul>';
                errorMessages.forEach(error => {
                    errorHtml += `<li>${error}</li>`;
                });
                errorHtml += '</ul></div>';

                // Remove existing error messages
                const existingErrors = document.querySelector('.validation-errors');
                if (existingErrors) {
                    existingErrors.remove();
                }

                // Add new error messages
                const currentStepElement = document.getElementById(`modalStep${currentStep}`);
                currentStepElement.insertAdjacentHTML('afterbegin', errorHtml);

                // Scroll to top of modal to show errors
                const modalBody = document.querySelector('#newTransactionModal .modal-body');
                modalBody.scrollTop = 0;

                // Also show notification
                showAdvancedNotification('Validation Error',
                    `Step ${currentStep} has validation errors. Please check the form.`,
                    'warning');
            } else {
                // Remove any existing error messages
                const existingErrors = document.querySelector('.validation-errors');
                if (existingErrors) {
                    existingErrors.remove();
                }
            }

            return isValid;
        }

        // Step 1 Validation: Transaction Type
        function validateStep1(errorMessages) {
            let isValid = true;

            // Validate Transaction Type
            const transactionType = document.getElementById('modalTransactionType').value.trim();
            if (!transactionType) {
                errorMessages.push('Transaction Type is required');
                markFieldAsError('modalTransactionType');
                isValid = false;
            } else {
                markFieldAsValid('modalTransactionType');
            }

            return isValid;
        }

        // Step 2 Validation: Property Information
        function validateStep2(errorMessages) {
            let isValid = true;

            // Validate Tax Declaration Number
            const taxDeclarationNo = document.getElementById('modalTaxDeclarationNo').value.trim();
            if (!taxDeclarationNo) {
                errorMessages.push('  Tax Declaration Number is required');
                markFieldAsError('modalTaxDeclarationNo');
                isValid = false;
            } else if (!/^[A-Z0-9\-]{5,20}$/i.test(taxDeclarationNo)) {
                errorMessages.push('  Tax Declaration Number must be 5-20 alphanumeric characters');
                markFieldAsError('modalTaxDeclarationNo');
                isValid = false;
            } else {
                markFieldAsValid('modalTaxDeclarationNo');
            }

            // Validate Title Number (if provided)
            const titleNumber = document.getElementById('modalTitleNumber').value.trim();
            if (titleNumber && !/^[A-Z0-9\-]{5,20}$/i.test(titleNumber)) {
                errorMessages.push('  Title Number must be 5-20 alphanumeric characters');
                markFieldAsError('modalTitleNumber');
                isValid = false;
            } else {
                markFieldAsValid('modalTitleNumber');
            }

            // Validate Street
            const street = document.getElementById('modalStreet').value.trim();
            if (!street) {
                errorMessages.push('  Street address is required');
                markFieldAsError('modalStreet');
                isValid = false;
            } else if (street.length < 5 || street.length > 100) {
                errorMessages.push('  Street address must be 5-100 characters');
                markFieldAsError('modalStreet');
                isValid = false;
            } else {
                markFieldAsValid('modalStreet');
            }

            // Validate Barangay
            const barangay = document.getElementById('modalBarangay').value.trim();
            if (!barangay) {
                errorMessages.push('• Barangay is required');
                markFieldAsError('modalBarangay');
                isValid = false;
            } else if (!/^[a-zA-Z\s\-\.]{2,50}$/.test(barangay)) {
                errorMessages.push('• Barangay must be 2-50 letters, spaces, hyphens, or periods only');
                markFieldAsError('modalBarangay');
                isValid = false;
            } else {
                markFieldAsValid('modalBarangay');
            }

            // Validate Purpose
            const purpose = document.getElementById('modalPurpose').value.trim();
            if (!purpose) {
                errorMessages.push('  Purpose/Reason is required');
                markFieldAsError('modalPurpose');
                isValid = false;
            } else if (purpose.length < 10 || purpose.length > 500) {
                errorMessages.push('  Purpose must be 10-500 characters');
                markFieldAsError('modalPurpose');
                isValid = false;
            } else {
                markFieldAsValid('modalPurpose');
            }

            return isValid;
        }

        // Step 3 Validation: Requestor Information
        function validateStep3(errorMessages) {
            let isValid = true;

            // Validate Requestor Name
            const requestorName = document.getElementById('modalRequestorName').value.trim();
            if (!requestorName) {
                errorMessages.push('  Requestor Name is required');
                markFieldAsError('modalRequestorName');
                isValid = false;
            } else if (!/^[a-zA-Z\s\-\.]{2,100}$/.test(requestorName)) {
                errorMessages.push('  Name must be 2-100 letters, spaces, hyphens, or periods only');
                markFieldAsError('modalRequestorName');
                isValid = false;
            } else {
                markFieldAsValid('modalRequestorName');
            }

            // Validate Contact Number
            const contactNumber = document.getElementById('modalContactNumber').value.trim();
            if (!contactNumber) {
                errorMessages.push('  Contact Number is required');
                markFieldAsError('modalContactNumber');
                isValid = false;
            } else if (!/^(\+63|0)[0-9]{10}$/.test(contactNumber.replace(/[\s\-\(\)]/g, ''))) {
                errorMessages.push('  Contact Number must be a valid Philippine mobile number');
                markFieldAsError('modalContactNumber');
                isValid = false;
            } else {
                markFieldAsValid('modalContactNumber');
            }

            // Validate Email Address
            const emailAddress = document.getElementById('modalEmailAddress').value.trim();
            if (!emailAddress) {
                errorMessages.push('  Email Address is required');
                markFieldAsError('modalEmailAddress');
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailAddress)) {
                errorMessages.push('  Please enter a valid email address');
                markFieldAsError('modalEmailAddress');
                isValid = false;
            } else {
                markFieldAsValid('modalEmailAddress');
            }

            // Validate Requestor Address
            const requestorAddress = document.getElementById('modalRequestorAddress').value.trim();
            if (!requestorAddress) {
                errorMessages.push('  Complete Address is required');
                markFieldAsError('modalRequestorAddress');
                isValid = false;
            } else if (requestorAddress.length < 10 || requestorAddress.length > 200) {
                errorMessages.push('  Address must be 10-200 characters');
                markFieldAsError('modalRequestorAddress');
                isValid = false;
            } else {
                markFieldAsValid('modalRequestorAddress');
            }

            return isValid;
        }

        // Step 4 Validation: Additional Details
        function validateStep4(errorMessages) {
            let isValid = true;

            // Validate Certificate Copies
            const certCopies = document.getElementById('modalCertCopies').value;
            if (!certCopies || certCopies < 1 || certCopies > 10) {
                errorMessages.push('  Number of copies must be between 1 and 10');
                markFieldAsError('modalCertCopies');
                isValid = false;
            } else {
                markFieldAsValid('modalCertCopies');
            }

            // Validate Special Requirements (if provided)
            const requirements = document.getElementById('modalRequirements').value.trim();
            if (requirements && requirements.length > 200) {
                errorMessages.push('  Special Requirements must not exceed 200 characters');
                markFieldAsError('modalRequirements');
                isValid = false;
            } else {
                markFieldAsValid('modalRequirements');
            }

            // Validate Remarks (if provided)
            const remarks = document.getElementById('modalRemarks').value.trim();
            if (remarks && remarks.length > 500) {
                errorMessages.push('  Remarks must not exceed 500 characters');
                markFieldAsError('modalRemarks');
                isValid = false;
            } else {
                markFieldAsValid('modalRemarks');
            }

            return isValid;
        }

        // Helper functions to mark fields as valid/invalid
        function markFieldAsError(fieldId) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
            }
        }

        function markFieldAsValid(fieldId) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.classList.add('is-valid');
                field.classList.remove('is-invalid');
            }
        }

        // Clear validation styles
        function clearValidationStyles() {
            const fields = document.querySelectorAll('.form-control');
            fields.forEach(field => {
                field.classList.remove('is-valid', 'is-invalid');
            });
        }

        function modalPrevStep() {
            if (currentStep > 1) {
                // Hide current step
                document.getElementById(`modalStep${currentStep}`).classList.remove('active');

                // Show previous step
                currentStep--;
                document.getElementById(`modalStep${currentStep}`).classList.add('active');

                // Update progress steps
                updateStepProgress();

                // Update buttons
                updateModalButtons();
            }
        }

        function updateStepProgress() {
            const steps = document.querySelectorAll('.form-steps .step');
            steps.forEach((step, index) => {
                if (index < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (index === currentStep - 1) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
        }

        function updateModalButtons() {
            const prevBtn = document.getElementById('modalPrevBtn');
            const nextBtn = document.getElementById('modalNextBtn');
            const submitBtn = document.getElementById('modalSubmitBtn');

            // Show/hide previous button
            prevBtn.style.display = currentStep > 1 ? 'inline-block' : 'none';

            // Show/hide next and submit buttons
            if (currentStep === 5) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-block';
            } else {
                nextBtn.style.display = 'inline-block';
                submitBtn.style.display = 'none';
            }
        }

        // Real-time validation event listeners - only for transaction modal
        function addRealTimeValidation() {
            // Only add listeners if the transaction modal elements exist
            const modalPropertyId = document.getElementById('modalPropertyId');
            const modalTransactionType = document.getElementById('modalTransactionType');
            const modalSubTransaction = document.getElementById('modalSubTransaction');
            const modalTaxDecNumber = document.getElementById('modalTaxDecNumber');
            const modalStreet = document.getElementById('modalStreet');
            const modalBarangay = document.getElementById('modalBarangay');
            const modalPurpose = document.getElementById('modalPurpose');
            const modalRequestorName = document.getElementById('modalRequestorName');
            const modalContactNumber = document.getElementById('modalContactNumber');
            const modalEmailAddress = document.getElementById('modalEmailAddress');
            const modalRequestorAddress = document.getElementById('modalRequestorAddress');
            const modalCertCopies = document.getElementById('modalCertCopies');
            const modalRequirements = document.getElementById('modalRequirements');
            const modalRemarks = document.getElementById('modalRemarks');

            // Step 1 fields
            if (modalPropertyId) modalPropertyId.addEventListener('change', validatePropertyId);
            if (modalTransactionType) modalTransactionType.addEventListener('change', validateTransactionType);
            if (modalSubTransaction) modalSubTransaction.addEventListener('change', validateSubTransaction);

            // Step 2 fields
            if (modalTaxDecNumber) modalTaxDecNumber.addEventListener('input', validateTaxDecNumber);
            if (modalStreet) modalStreet.addEventListener('input', validateStreet);
            if (modalBarangay) modalBarangay.addEventListener('input', validateBarangay);
            if (modalPurpose) modalPurpose.addEventListener('input', validatePurpose);

            // Step 3 fields
            if (modalRequestorName) modalRequestorName.addEventListener('input', validateRequestorName);
            if (modalContactNumber) modalContactNumber.addEventListener('input', validateContactNumber);
            if (modalEmailAddress) modalEmailAddress.addEventListener('input', validateEmailAddress);
            if (modalRequestorAddress) modalRequestorAddress.addEventListener('input', validateRequestorAddress);

            // Step 4 fields
            if (modalCertCopies) modalCertCopies.addEventListener('input', validateCertCopies);
            if (modalRequirements) modalRequirements.addEventListener('input', validateRequirements);
            if (modalRemarks) modalRemarks.addEventListener('input', validateRemarks);
        }

        // Individual field validation functions
        function validatePropertyId() {
            const field = document.getElementById('modalPropertyId');
            const value = field.value;

            if (!value) {
                markFieldAsError('modalPropertyId');
            } else {
                markFieldAsValid('modalPropertyId');
            }
        }

        function validateTransactionType() {
            const field = document.getElementById('modalTransactionType');
            const value = field.value;

            if (!value) {
                markFieldAsError('modalTransactionType');
            } else {
                markFieldAsValid('modalTransactionType');
            }
        }

        function validateSubTransaction() {
            const field = document.getElementById('modalSubTransaction');
            const value = field.value;

            if (!value) {
                markFieldAsError('modalSubTransaction');
            } else {
                markFieldAsValid('modalSubTransaction');
            }
        }

        function validateTaxDecNumber() {
            const field = document.getElementById('modalTaxDecNumber');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalTaxDecNumber');
            } else if (!/^[0-9\-]+$/.test(value) || value.length < 8 || value.length > 20) {
                markFieldAsError('modalTaxDecNumber');
            } else {
                markFieldAsValid('modalTaxDecNumber');
            }
        }

        function validateStreet() {
            const field = document.getElementById('modalStreet');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalStreet');
            } else if (value.length < 2 || value.length > 100) {
                markFieldAsError('modalStreet');
            } else {
                markFieldAsValid('modalStreet');
            }
        }

        function validateBarangay() {
            const field = document.getElementById('modalBarangay');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalBarangay');
            } else if (value.length < 2 || value.length > 100) {
                markFieldAsError('modalBarangay');
            } else {
                markFieldAsValid('modalBarangay');
            }
        }

        function validatePurpose() {
            const field = document.getElementById('modalPurpose');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalPurpose');
            } else if (value.length < 10 || value.length > 500) {
                markFieldAsError('modalPurpose');
            } else {
                markFieldAsValid('modalPurpose');
            }
        }

        function validateRequestorName() {
            const field = document.getElementById('modalRequestorName');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalRequestorName');
            } else if (!/^[a-zA-Z\s\-\.]{2,100}$/.test(value)) {
                markFieldAsError('modalRequestorName');
            } else {
                markFieldAsValid('modalRequestorName');
            }
        }

        function validateContactNumber() {
            const field = document.getElementById('modalContactNumber');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalContactNumber');
            } else if (!/^(\+63|0)[0-9]{10}$/.test(value.replace(/[\s\-\(\)]/g, ''))) {
                markFieldAsError('modalContactNumber');
            } else {
                markFieldAsValid('modalContactNumber');
            }
        }

        function validateEmailAddress() {
            const field = document.getElementById('modalEmailAddress');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalEmailAddress');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                markFieldAsError('modalEmailAddress');
            } else {
                markFieldAsValid('modalEmailAddress');
            }
        }

        function validateRequestorAddress() {
            const field = document.getElementById('modalRequestorAddress');
            const value = field.value.trim();

            if (!value) {
                markFieldAsError('modalRequestorAddress');
            } else if (value.length < 10 || value.length > 200) {
                markFieldAsError('modalRequestorAddress');
            } else {
                markFieldAsValid('modalRequestorAddress');
            }
        }

        function validateCertCopies() {
            const field = document.getElementById('modalCertCopies');
            const value = field.value;

            if (!value || value < 1 || value > 10) {
                markFieldAsError('modalCertCopies');
            } else {
                markFieldAsValid('modalCertCopies');
            }
        }

        function validateRequirements() {
            const field = document.getElementById('modalRequirements');
            const value = field.value.trim();

            if (value && value.length > 200) {
                markFieldAsError('modalRequirements');
            } else {
                markFieldAsValid('modalRequirements');
            }
        }

        function validateRemarks() {
            const field = document.getElementById('modalRemarks');
            const value = field.value.trim();
            const charCount = document.getElementById('remarksCharCount');

            if (charCount) {
                const remaining = 500 - value.length;
                charCount.textContent = `${value.length}/500 characters`;

                if (remaining < 50) {
                    charCount.className = 'character-count danger';
                } else if (remaining < 100) {
                    charCount.className = 'character-count warning';
                } else {
                    charCount.className = 'character-count';
                }
            }

            if (value && value.length > 500) {
                markFieldAsError('modalRemarks');
            } else {
                markFieldAsValid('modalRemarks');
            }
        }

        function validatePurpose() {
            const field = document.getElementById('modalPurpose');
            const value = field.value.trim();
            const charCount = document.getElementById('purposeCharCount');

            if (charCount) {
                const remaining = 500 - value.length;
                charCount.textContent = `${value.length}/500 characters`;

                if (remaining < 50) {
                    charCount.className = 'character-count danger';
                } else if (remaining < 100) {
                    charCount.className = 'character-count warning';
                } else {
                    charCount.className = 'character-count';
                }
            }

            if (!value) {
                markFieldAsError('modalPurpose');
            } else if (value.length < 10 || value.length > 500) {
                markFieldAsError('modalPurpose');
            } else {
                markFieldAsValid('modalPurpose');
            }
        }

        function validateRequirements() {
            const field = document.getElementById('modalRequirements');
            const value = field.value.trim();
            const charCount = document.getElementById('requirementsCharCount');

            if (charCount) {
                const remaining = 200 - value.length;
                charCount.textContent = `${value.length}/200 characters`;

                if (remaining < 20) {
                    charCount.className = 'character-count danger';
                } else if (remaining < 50) {
                    charCount.className = 'character-count warning';
                } else {
                    charCount.className = 'character-count';
                }
            }

            if (value && value.length > 200) {
                markFieldAsError('modalRequirements');
            } else {
                markFieldAsValid('modalRequirements');
            }
        }

        // Update step validation indicators based on validation
        function updateStepValidationStatus(stepNumber, isValid) {
            const step = document.querySelector(`.form-steps .step:nth-child(${stepNumber})`);
            if (step) {
                step.classList.remove('completed', 'error');
                if (stepNumber < currentStep) {
                    step.classList.add(isValid ? 'completed' : 'error');
                }
            }
        }

        // Validate all previous steps when moving forward
        function validateAllPreviousSteps() {
            const errorMessages = [];
            let allValid = true;

            if (currentStep > 1) {
                const step1Valid = validateStep1([]);
                updateStepValidationStatus(1, step1Valid);
                if (!step1Valid) allValid = false;
            }

            if (currentStep > 2) {
                const step2Valid = validateStep2([]);
                updateStepValidationStatus(2, step2Valid);
                if (!step2Valid) allValid = false;
            }

            if (currentStep > 3) {
                const step3Valid = validateStep3([]);
                updateStepValidationStatus(3, step3Valid);
                if (!step3Valid) allValid = false;
            }

            if (currentStep > 4) {
                const step4Valid = validateStep4([]);
                updateStepValidationStatus(4, step4Valid);
                if (!step4Valid) allValid = false;
            }

            return allValid;
        }

        function generateReviewSummary() {
            const summaryContainer = document.getElementById('modalReviewSummary');

            const summary = `
                <div class="review-summary">
                    <div class="summary-section">
                        <h5><i class="fas fa-file-alt"></i> Transaction Details</h5>
                        <p><strong>Type:</strong> ${document.getElementById('modalTransactionType').value || 'Not specified'}</p>
                        <p><strong>Sub-Type:</strong> ${document.getElementById('modalSubTransaction').value || 'Not specified'}</p>
                        <p><strong>Purpose:</strong> ${document.getElementById('modalPurpose').value || 'Not specified'}</p>
                    </div>
                    
                    <div class="summary-section">
                        <h5><i class="fas fa-home"></i> Property Information</h5>
                        <p><strong>Tax Declaration:</strong> ${document.getElementById('modalTaxDeclarationNo').value || 'Not specified'}</p>
                        <p><strong>Address:</strong> ${document.getElementById('modalStreet').value || ''}, ${document.getElementById('modalBarangay').value || ''}</p>
                    </div>
                    
                    <div class="summary-section">
                        <h5><i class="fas fa-user"></i> Requestor Information</h5>
                        <p><strong>Name:</strong> ${document.getElementById('modalRequestorName').value || 'Not specified'}</p>
                        <p><strong>Contact:</strong> ${document.getElementById('modalContactNumber').value || 'Not specified'}</p>
                        <p><strong>Email:</strong> ${document.getElementById('modalEmailAddress').value || 'Not specified'}</p>
                    </div>
                    
                    <div class="summary-section">
                        <h5><i class="fas fa-cog"></i> Additional Details</h5>
                        <p><strong>Priority:</strong> ${document.getElementById('modalPriority').value || 'Normal'}</p>
                        <p><strong>Requirements:</strong> ${document.getElementById('modalRequirements').value || 'None specified'}</p>
                    </div>
                </div>
            `;

            summaryContainer.innerHTML = summary;
        }

        function updateSubTransaction() {
            const transactionType = document.getElementById('modalTransactionType').value;
            const subTransactionSelect = document.getElementById('modalSubTransaction');

            // Clear existing options
            subTransactionSelect.innerHTML = '<option value="">Select Sub-Transaction</option>';

            // Add options based on transaction type
            let options = [];
            switch (transactionType) {
                case 'assessment':
                    options = [{
                        value: 'new_construction',
                        text: 'New Construction'
                    },
                    {
                        value: 'improvement',
                        text: 'Property Improvement'
                    },
                    {
                        value: 'revaluation',
                        text: 'Property Revaluation'
                    }
                    ];
                    break;
                case 'certification':
                    options = [{
                        value: 'tax_clearance',
                        text: 'Tax Clearance'
                    },
                    {
                        value: 'zonal_value',
                        text: 'Zonal Valuation'
                    },
                    {
                        value: 'true_copy',
                        text: 'True Copy of Tax Declaration'
                    }
                    ];
                    break;
                case 'transfer':
                    options = [{
                        value: 'sale',
                        text: 'Sale/Transfer'
                    },
                    {
                        value: 'inheritance',
                        text: 'Inheritance'
                    },
                    {
                        value: 'donation',
                        text: 'Donation'
                    }
                    ];
                    break;
                case 'revision':
                    options = [{
                        value: 'correction',
                        text: 'Data Correction'
                    },
                    {
                        value: 'update',
                        text: 'Information Update'
                    },
                    {
                        value: 'cancellation',
                        text: 'Cancellation'
                    }
                    ];
                    break;
            }

            // Add options to select
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option.value;
                optionElement.textContent = option.text;
                subTransactionSelect.appendChild(optionElement);
            });
        }

        function resetTransactionModal() {
            // Reset step counter
            currentStep = 1;

            // Hide all steps except first
            document.querySelectorAll('.form-step').forEach((step, index) => {
                if (index === 0) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });

            // Reset progress steps
            updateStepProgress();
            updateModalButtons();

            // Clear all form fields
            const formFields = [
                'modalTransactionType', 'modalSubTransaction', 'modalTaxDeclarationNo',
                'modalTitleNumber', 'modalUnitNo', 'modalLotNo', 'modalBlockNo',
                'modalStreet', 'modalBarangay', 'modalPurpose', 'modalRequestorName',
                'modalRelationship', 'modalContactNumber', 'modalEmailAddress',
                'modalRequestorAddress', 'modalCertTypes', 'modalCertCopies',
                'modalPriority', 'modalRequirements', 'modalRemarks'
            ];

            formFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    field.value = '';
                }
            });

            // Uncheck terms checkbox
            const termsCheckbox = document.getElementById('modalTermsAccepted');
            if (termsCheckbox) {
                termsCheckbox.checked = false;
            }
        }

        // Calendar helper functions
        function resetCalendarSelection() {
            selectedDate = null;
            selectedTime = null;

            const selectedDateInfo = document.getElementById('selectedDateInfo');
            if (selectedDateInfo) {
                selectedDateInfo.style.display = 'none';
            }

            const proceedBtn = document.getElementById('proceedBtn');
            if (proceedBtn) {
                proceedBtn.style.display = 'none';
            }
        }

        // Additional utility functions
        function resetAppointmentForm() {
            const appointmentFields = [
                'appointmentType', 'appointmentProperty', 'appointmentReason',
                'preferredAssessor', 'appointmentPriority', 'appointmentNotes'
            ];

            appointmentFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    field.value = '';
                }
            });

            resetCalendarSelection();
        }

        // Loading and other utility functions
        function showLoading() {
            const loadingElement = document.getElementById('loading');
            if (loadingElement) {
                loadingElement.style.display = 'flex';
            }
        }

        function hideLoading() {
            const loadingElement = document.getElementById('loading');
            if (loadingElement) {
                loadingElement.style.display = 'none';
            }
        }

        // Notification utility functions
        function getNotificationIcon(type) {
            switch (type) {
                case 'success':
                    return 'fa-check-circle';
                case 'error':
                    return 'fa-exclamation-circle';
                case 'warning':
                    return 'fa-exclamation-triangle';
                case 'info':
                    return 'fa-info-circle';
                default:
                    return 'fa-info-circle';
            }
        }

        function getNotificationColor(type) {
            switch (type) {
                case 'success':
                    return '#28a745';
                case 'error':
                    return '#dc3545';
                case 'warning':
                    return '#ffc107';
                case 'info':
                    return '#17a2b8';
                default:
                    return '#17a2b8';
            }
        }

        // Profile and Property Edit Modal Functions
        function saveProfileModal() {
            closeModal('profileEditModal');
        }

        function editPropertyFromModal() {
            closeModal('propertyViewModal');
            openModal('propertyEditModal');
        }

        function savePropertyEdit() {
            closeModal('propertyEditModal');
        }

        // Property Modal Functions
        function savePropertyModal() {
            closeModal('propertyModal');
        }


        // Property Management Functions
        function viewProperty(id) {
            currentPropertyId = id;
            showLoading();

            fetch(`<?= base_url('owner/property/view/') ?>${id}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        const property = data.property;
                        const propertyDetails = document.getElementById('propertyDetails');
                        propertyDetails.innerHTML = `
                    <div class="property-info">
                    <div class="row">
                        <div class="col-md-6">
                        <p><strong>Classification:</strong> ${property.property_classification || 'N/A'}</p>
                        <p><strong>Unit/Lot/Block:</strong> ${property.unit_no || 'N/A'} / ${property.lot_no || 'N/A'} / ${property.block_no || 'N/A'}</p>
                        <p><strong>Boundaries:</strong></p>
                        <ul>
                            <li><strong>North:</strong> ${property.boundaries_north || 'N/A'}</li>
                            <li><strong>South:</strong> ${property.boundaries_south || 'N/A'}</li>
                            <li><strong>East:</strong> ${property.boundaries_east || 'N/A'}</li>
                            <li><strong>West:</strong> ${property.boundaries_west || 'N/A'}</li>
                        </ul>
                        <p><strong>Notes:</strong> ${property.notes || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                         <p><strong>City/Municipality:</strong> ${property.city_municipality || 'N/A'}</p>
                        <p><strong>Province:</strong> ${property.province || 'N/A'}</p>
                        <p><strong>Zip Code:</strong> ${property.zip_code || 'N/A'}</p>
                        <p><strong>Land Area:</strong> ${property.land_area ? property.land_area + ' sq.m' : 'N/A'}</p>
                        <p><strong>Floor Area:</strong> ${property.floor_area ? property.floor_area + ' sq.m' : 'N/A'}</p>
                        <p><strong>Year Constructed:</strong> ${property.year_constructed || 'N/A'}</p>

                         </div>
                    </div>
                    </div>
                `;
                        openModal('propertyViewModal');
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to load property details', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to load property details', 'error');
                });
        }

        function editProperty(id) {
            currentPropertyId = id;
            showLoading();

            fetch(`<?= base_url('owner/property/view/') ?>${id}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        const property = data.property;
                        document.getElementById('editPropertyId').value = property.id || '';
                        document.getElementById('editTaxDeclarationNo').value = property.tax_declaration_no || '';
                        document.getElementById('editTitleNumber').value = property.title_number || '';
                        document.getElementById('editPropertyType').value = property.property_type || '';
                        document.getElementById('editPropertyClassification').value = property.property_classification || '';
                        document.getElementById('editUnitNo').value = property.unit_no || '';
                        document.getElementById('editLotNo').value = property.lot_no || '';
                        document.getElementById('editBlockNo').value = property.block_no || '';
                        document.getElementById('editStreet').value = property.street || '';
                        document.getElementById('editBarangay').value = property.barangay || '';
                        document.getElementById('editCityMunicipality').value = property.city_municipality || '';
                        document.getElementById('editProvince').value = property.province || '';
                        document.getElementById('editZipCode').value = property.zip_code || '';
                        document.getElementById('editLandArea').value = property.land_area || '';
                        document.getElementById('editFloorArea').value = property.floor_area || '';
                        document.getElementById('editMarketValue').value = property.market_value || '';
                        document.getElementById('editYearConstructed').value = property.year_constructed || '';
                        document.getElementById('editBoundariesNorth').value = property.boundaries_north || '';
                        document.getElementById('editBoundariesSouth').value = property.boundaries_south || '';
                        document.getElementById('editBoundariesEast').value = property.boundaries_east || '';
                        document.getElementById('editBoundariesWest').value = property.boundaries_west || '';
                        document.getElementById('editPropertyNotes').value = property.notes || '';
                        openModal('propertyEditModal');
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to load property details', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Connection error: Unable to reach the server. Please check your network and try again.', 'error');
                });
        }

        function deleteProperty(id) {
            if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
                showLoading();

                fetch(`<?= base_url('owner/property/delete/') ?>${id}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        if (data.success) {
                            showAdvancedNotification('Success', data.message, 'success');
                            // Optionally, refresh the property list or remove the deleted property from the UI
                        } else {
                            showAdvancedNotification('Error', data.message || 'Failed to delete property', 'error');
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        showAdvancedNotification('Error', 'Failed to delete property', 'error');
                    });
            }
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Property Modal Functions
        function savePropertyModal() {
            // Get form data from modal
            const formData = {
                tax_declaration_no: document.getElementById('newTaxDeclarationNo')?.value.trim(),
                title_number: document.getElementById('newTitleNumber')?.value.trim(),
                property_type: document.getElementById('newPropertyType')?.value,
                property_classification: document.getElementById('newPropertyClassification')?.value.trim(),
                unit_no: document.getElementById('newUnitNo')?.value.trim(),
                lot_no: document.getElementById('newLotNo')?.value.trim(),
                block_no: document.getElementById('newBlockNo')?.value.trim(),
                street: document.getElementById('newStreet')?.value.trim(),
                barangay: document.getElementById('newBarangay')?.value.trim(),
                city_municipality: document.getElementById('newCityMunicipality')?.value.trim(),
                province: document.getElementById('newProvince')?.value.trim(),
                zip_code: document.getElementById('newZipCode')?.value.trim(),
                land_area: document.getElementById('newLandArea')?.value.trim(),
                floor_area: document.getElementById('newFloorArea')?.value.trim(),
                market_value: document.getElementById('newMarketValue')?.value.trim(),
                year_constructed: document.getElementById('newYearConstructed')?.value.trim(),
                boundaries_north: document.getElementById('newBoundariesNorth')?.value.trim(),
                boundaries_south: document.getElementById('newBoundariesSouth')?.value.trim(),
                boundaries_east: document.getElementById('newBoundariesEast')?.value.trim(),
                boundaries_west: document.getElementById('newBoundariesWest')?.value.trim(),
                notes: document.getElementById('newPropertyNotes')?.value.trim()
            };

            // Basic validation for required fields
            if (!formData.tax_declaration_no || !formData.property_type || !formData.street || !formData.barangay) {
                showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'error');
                return;
            }

            // Show loading state
            showLoading();

            // Make API call to save property
            fetch('<?= base_url('owner/property/create') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAdvancedNotification('Success', data.message, 'success');
                        resetPropertyForm();
                        closeModal('addPropertyModal');
                        // Reload the page to show new property
                        window.location.reload();
                    } else {
                        showAdvancedNotification('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to save property', 'error');
                });
        }

        function resetPropertyForm() {
            const formFields = [
                'newTaxDeclarationNo', 'newTitleNumber', 'newPropertyType',
                'newPropertyClassification', 'newUnitNo', 'newLotNo', 'newBlockNo',
                'newStreet', 'newBarangay', 'newCityMunicipality', 'newProvince',
                'newZipCode', 'newLandArea', 'newFloorArea', 'newMarketValue',
                'newYearConstructed', 'newBoundariesNorth', 'newBoundariesSouth',
                'newBoundariesEast', 'newBoundariesWest', 'newPropertyNotes'
            ];

            formFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    field.value = '';
                }
            });
        }

        // Transaction Management Functions
        let currentTransactionId = null;

        function viewTransaction(transactionId) {
            currentTransactionId = transactionId;
            showLoading();

            fetch(`<?= base_url('owner/transactions/view/') ?>${transactionId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        displayTransactionDetails(data.transaction);
                        openModal('viewTransactionModal');
                    } else {
                        showAdvancedNotification('Error', 'Failed to load transaction details', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to load transaction details', 'error');
                });


        }


        function displayTransactionDetails(transaction) {
            const content = document.getElementById('transactionViewContent');
            if (!content) return;

            const statusBadge = getStatusBadge(transaction.status);
            const priorityBadge = getPriorityBadge(transaction.priority);

            // Transaction Info
            const transactionInfo = `
            <div class="card mb-3">
                <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Transaction Information</h5>
                </div>
                <div class="card-body">
                <p><strong>Transaction Code:</strong> ${transaction.transaction_code}</p>
                <p><strong>Type:</strong> ${transaction.transaction_type}</p>
                <p><strong>Sub-Type:</strong> ${transaction.sub_type || 'N/A'}</p>
                <p><strong>Status:</strong> ${statusBadge}</p>
                <p><strong>Priority:</strong> ${priorityBadge}</p>
                <p><strong>Created:</strong> ${transaction.created_at ? new Date(transaction.created_at).toLocaleDateString() : 'N/A'}</p>
                <p><strong>Purpose:</strong> ${transaction.purpose || 'N/A'}</p>
                </div>
            </div>
            `;

            // Property Info
            const propertyInfo = `
            <div class="card mb-3">
                <div class="card-header">
                <h5><i class="fas fa-home"></i> Property Information</h5>
                </div>
                <div class="card-body">
                <p><strong>Tax Declaration No:</strong> ${transaction.tax_declaration_no || 'N/A'}</p>
                <p><strong>Title Number:</strong> ${transaction.title_number || 'N/A'}</p>
                <p><strong>Address:</strong> ${transaction.street || 'N/A'}, ${transaction.barangay || 'N/A'}</p>
                <p><strong>Unit/Lot/Block:</strong> ${transaction.unit_no || 'N/A'} / ${transaction.lot_no || 'N/A'} / ${transaction.block_no || 'N/A'}</p>
                </div>
            </div>
            `;

            // Requestor Info
            const requestorInfo = `
            <div class="card mb-3">
                <div class="card-header">
                <h5><i class="fas fa-user"></i> Requestor Information</h5>
                </div>
                <div class="card-body">
                <p><strong>Name:</strong> ${transaction.requestor_name || 'N/A'}</p>
                <p><strong>Contact:</strong> ${transaction.contact_number || 'N/A'}</p>
                <p><strong>Email:</strong> ${transaction.email_address || 'N/A'}</p>
                <p><strong>Address:</strong> ${transaction.requestor_address || 'N/A'}</p>
                <p><strong>Relationship:</strong> ${transaction.relationship || 'N/A'}</p>
                </div>
            </div>
            `;

            // Additional Details
            let additionalDetails = '';
            if (transaction.requirements || transaction.remarks) {
                additionalDetails = `
                <div class="card mb-3">
                <div class="card-header">
                    <h5><i class="fas fa-clipboard-list"></i> Additional Details</h5>
                </div>
                <div class="card-body">
                    ${transaction.requirements ? `<p><strong>Requirements:</strong> ${transaction.requirements}</p>` : ''}
                    ${transaction.remarks ? `<p><strong>Remarks:</strong> ${transaction.remarks}</p>` : ''}
                </div>
                </div>
            `;
            }

            content.innerHTML = `
            <div class="row">
                <div class="col-md-6">${transactionInfo}</div>
                <div class="col-md-6">${propertyInfo}</div>
            </div>
            <div class="row">
                <div class="col-md-12">${requestorInfo}</div>
            </div>
            ${additionalDetails ? `<div class="row"><div class="col-md-12">${additionalDetails}</div></div>` : ''}
            `;
        }

        function editTransaction(transactionId) {
            currentTransactionId = transactionId;
            showLoading();

            fetch(`<?= base_url('owner/transaction/edit/') ?>${transactionId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        displayTransactionEditForm(data.transaction);
                        openModal('editTransactionModal');
                    } else {
                        showAdvancedNotification('Error', 'Failed to load transaction for editing', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to load transaction for editing', 'error');
                });
        }

        function displayTransactionEditForm(transaction) {
            const content = document.getElementById('editTransactionContent');

            content.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Transaction Type</label>
                            <select class="form-control" id="editTransactionType">
                                <option value="assessment" ${transaction.transaction_type === 'assessment' ? 'selected' : ''}>Assessment</option>
                                <option value="certification" ${transaction.transaction_type === 'certification' ? 'selected' : ''}>Certification</option>
                                <option value="transfer" ${transaction.transaction_type === 'transfer' ? 'selected' : ''}>Transfer</option>
                                <option value="revision" ${transaction.transaction_type === 'revision' ? 'selected' : ''}>Revision</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Priority</label>
                            <select class="form-control" id="editPriority">
                                <option value="normal" ${transaction.priority === 'normal' ? 'selected' : ''}>Normal</option>
                                <option value="high" ${transaction.priority === 'high' ? 'selected' : ''}>High</option>
                                <option value="urgent" ${transaction.priority === 'urgent' ? 'selected' : ''}>Urgent</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Purpose</label>
                    <textarea class="form-control" id="editPurpose" rows="3">${transaction.purpose || ''}</textarea>
                </div>
                <div class="form-group">
                    <label>Requirements</label>
                    <textarea class="form-control" id="editRequirements" rows="2">${transaction.requirements || ''}</textarea>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" id="editRemarks" rows="3">${transaction.remarks || ''}</textarea>
                </div>
            `;
        }

        function saveTransactionEdit() {
            if (!currentTransactionId) {
                showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
                return;
            }

            const formData = {
                transaction_type: document.getElementById('editTransactionType').value,
                priority: document.getElementById('editPriority').value,
                purpose: document.getElementById('editPurpose').value,
                requirements: document.getElementById('editRequirements').value,
                remarks: document.getElementById('editRemarks').value
            };

            showLoading();

            fetch(`<?= base_url('owner/transaction/update/') ?>${currentTransactionId}`, {
                method: 'PUT',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showAdvancedNotification('Success', 'Transaction updated successfully', 'success');
                        closeModal('editTransactionModal');
                        // Refresh the transactions table
                        window.location.reload();
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to update transaction', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showAdvancedNotification('Error', 'Failed to update transaction', 'error');
                });
        }
        // Cancel Transaction Modal Logic
        let cancelTransactionId = null;

        function cancelTransaction(transactionId) {
            if (!transactionId) {
                showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
                return;
            }

            cancelTransactionId = transactionId;
            showLoading();

            // Fetch transaction info for confirmation modal
            fetch(`<?= base_url('owner/transactions/view/') ?>${transactionId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success && data.transaction) {
                        // Fill transaction info in modal
                        const infoDiv = document.getElementById('cancelTransactionInfo');
                        if (infoDiv) {
                            infoDiv.innerHTML = `
                    <p><strong>Transaction Code:</strong> ${data.transaction.transaction_code}</p>
                    <p><strong>Type:</strong> ${data.transaction.transaction_type}</p>
                    <p><strong>Status:</strong> ${getStatusBadge(data.transaction.status)}</p>
                    <p><strong>Purpose:</strong> ${data.transaction.purpose || 'N/A'}</p>
                `;
                        }
                        openModal('cancelTransactionModal');
                    } else {
                        showAdvancedNotification('Error', 'Failed to load transaction info', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to load transaction info', 'error');
                });
        }

        function confirmCancelTransaction() {
            if (!cancelTransactionId) {
                showAdvancedNotification('Error', 'Invalid transaction ID', 'error');
                return;
            }

            showLoading();

            fetch(`<?= base_url('owner/transaction/cancel/') ?>${cancelTransactionId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAdvancedNotification('Success', 'Transaction cancelled successfully.', 'success');
                        closeModal('cancelTransactionModal');
                        window.location.reload();
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to cancel transaction', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to cancel transaction', 'error');
                });
        }

        function editTransactionFromView() {
            closeModal('viewTransactionModal');
            editTransaction(currentTransactionId);
        }

        function getStatusBadge(status) {
            const statusClasses = {
                'pending': 'badge-warning',
                'processing': 'badge-info',
                'completed': 'badge-success',
                'cancelled': 'badge-danger',
                'rejected': 'badge-danger'
            };

            const className = statusClasses[status] || 'badge-secondary';
            return `<span class="badge ${className}">${status ? status.charAt(0).toUpperCase() + status.slice(1) : 'N/A'}</span>`;
        }

        function getPriorityBadge(priority) {
            const priorityClasses = {
                'normal': 'badge-secondary',
                'high': 'badge-warning',
                'urgent': 'badge-danger'
            };

            const className = priorityClasses[priority] || 'badge-secondary';
            return `<span class="badge ${className}">${priority ? priority.charAt(0).toUpperCase() + priority.slice(1) : 'Normal'}</span>`;
        }

        // Loading and other utility functions
        function showLoading() {
            const loadingElement = document.getElementById('loading');
            if (loadingElement) {
                loadingElement.style.display = 'flex';
            }
        }

        function hideLoading() {
            const loadingElement = document.getElementById('loading');
            if (loadingElement) {
                loadingElement.style.display = 'none';
            }
        }

        // Notification utility functions
        function getNotificationIcon(type) {
            switch (type) {
                case 'success':
                    return 'fa-check-circle';
                case 'error':
                    return 'fa-exclamation-circle';
                case 'warning':
                    return 'fa-exclamation-triangle';
                case 'info':
                    return 'fa-info-circle';
                default:
                    return 'fa-bell';
            }
        }

        function getNotificationColor(type) {
            switch (type) {
                case 'success':
                    return '#28a745';
                case 'error':
                    return '#dc3545';
                case 'warning':
                    return '#ffc107';
                case 'info':
                    return '#17a2b8';
                default:
                    return '#6c757d';
            }
        }

        // Initialize application when page loads
        document.addEventListener('DOMContentLoaded', function () {
            // Set theme from localStorage
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.setAttribute('data-theme', 'dark');
                currentTheme = 'dark';
                const themeIcon = document.getElementById('themeIcon');
                if (themeIcon) {
                    themeIcon.className = 'fas fa-sun';
                }
            }

            // Initialize real-time validation (only if transaction modal exists)
            if (document.getElementById('modalTransactionType')) {
                addRealTimeValidation();
            }

            // Setup character counters for appointment modal (only if it exists)
            if (document.getElementById('appointmentReason')) {
                setupCharacterCounters();
            }

            // Initialize simple appointment modal
            initSimpleAppointmentModal();

            // Start real-time updates
            setInterval(updateHeaderClockWithCalendar, 1000);
            setInterval(updateUserStatus, 30000); // Check user status every 30 seconds


        });

        // Simple appointment system - no complex state management
        let simpleSelectedDate = null;
        let simpleSelectedTime = null; // Initialize simple appointment modal
        function initSimpleAppointmentModal() {
            const today = new Date().toISOString().split('T')[0];
            const dateInput = document.getElementById('simpleDate');

            if (dateInput) {
                dateInput.min = today;

                // Remove existing listeners to prevent duplicates
                dateInput.removeEventListener('change', handleSimpleDateChange);
                dateInput.addEventListener('change', handleSimpleDateChange);
            }

            // Form validation
            const form = document.getElementById('simpleAppointmentForm');
            if (form) {
                // Remove existing listeners to prevent duplicates
                form.removeEventListener('input', updateSimpleValidation);
                form.removeEventListener('change', updateSimpleValidation);

                form.addEventListener('input', updateSimpleValidation);
                form.addEventListener('change', updateSimpleValidation);
            }

            // Load assessors (optional)
            loadSimpleAssessors();

            // Load user properties (optional)
            loadUserProperties();
        }

        // Separate date change handler to avoid duplicates
        function handleSimpleDateChange(event) {
            simpleSelectedDate = event.target.value;
            simpleSelectedTime = null;
            loadSimpleTimeSlots();
            updateSimpleValidation();
        } // Load time slots for selected date
        function loadSimpleTimeSlots() {
            if (!simpleSelectedDate) return;

            const container = document.getElementById('simpleTimeSlots');
            if (!container) return;

            container.innerHTML = `
                <div class="time-slots-loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-2">Loading available time slots...</div>
                </div>
            `;

            fetch(`<?= base_url('owner/appointment/time-slots') ?>?date=${simpleSelectedDate}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`
        HTTP $ {
            response.status
        }: $ {
            response.statusText
        }
        `);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displaySimpleTimeSlots(data.time_slots);
                    } else {
                        container.innerHTML = `<p class="text-warning">${data.message || 'Failed to load time slots'}</p>`;
                    }
                })
                .catch(error => {
                    console.error('Time slots error:', error);
                    container.innerHTML = `<p class="text-danger">Connection error: ${error.message}</p>`;
                });
        }

        // Display time slots
        async function displaySimpleTimeSlots(slots) {
            const container = document.getElementById('simpleTimeSlots');
            if (!container) return;

            if (!Array.isArray(slots) || slots.length === 0) {
                container.innerHTML = `
                    <div class="time-slots-empty">
                        <i class="fas fa-calendar-times"></i>
                        <div>No available time slots for this date</div>
                        <small class="text-muted">Please select another date</small>
                    </div>
                `;
                return;
            }

            let html = '<div class="time-slots-grid">';
            let hasAvailableSlots = false;

            slots.forEach(slot => {
                let className = 'simple-time-slot';
                let onclick = '';
                let title = '';

                if (!slot.available) {
                    className += ' unavailable';
                    if (slot.reason === 'past_time') {
                        title = 'Time not available (requires 1-hour advance booking)';
                        className += ' past-time';
                    } else if (slot.reason === 'booked') {
                        title = 'Time slot is already booked';
                        className += ' booked';
                    }
                } else {
                    hasAvailableSlots = true;
                    onclick = `selectSimpleTime('${slot.time}', '${slot.formatted_time}')`;
                    title = 'Click to select this time';
                }

                html += `<span class="${className}" onclick="${onclick}" title="${title}">${slot.formatted_time}</span>`;
            });

            if (!hasAvailableSlots) {
                html += `
                    <div class="time-slots-empty mt-3">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        <div>No available time slots for this date</div>
                        <small class="text-muted">Please choose another date</small>
                    </div>
                `;
            }

            container.innerHTML = html;
        }

        // Select time slot
        function selectSimpleTime(time, formatted) {
            // Remove previous selection
            document.querySelectorAll('.simple-time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });

            // Select new time
            if (event && event.target) {
                event.target.classList.add('selected');
            }
            simpleSelectedTime = time;

            updateSimpleSelectedSummary();
            updateSimpleValidation();
        }

        // Update selected summary
        function updateSimpleSelectedSummary() {
            const summary = document.getElementById('simpleSelectedSummary');
            const text = document.getElementById('simpleSelectedText');

            if (summary && text && simpleSelectedDate && simpleSelectedTime) {
                const date = new Date(simpleSelectedDate);
                const dateStr = date.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                const timeStr = formatSimpleTime(simpleSelectedTime);
                text.textContent = `${dateStr} at ${timeStr}`;
                summary.style.display = 'block';
            } else if (summary) {
                summary.style.display = 'none';
            }
        }

        // Format time
        function formatSimpleTime(time24) {
            const [hours, minutes] = time24.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const hour12 = hour % 12 || 12;
            return `${hour12}:${minutes} ${ampm}`;
        }

        // Load assessors - make it optional and handle errors gracefully
        function loadSimpleAssessors() {
            // Optional feature: Load available assessors
            // If this fails, we'll just use the default "Any Available" option
            const select = document.getElementById('simpleAssessor');
            if (!select) return;

            // Ensure we have the default option
            if (select.innerHTML.trim() === '' || !select.querySelector('option')) {
                select.innerHTML = '<option value="">Any Available</option>';
            }

            // Add department-specific options based on actual City Assessor Office structure
            const assessorOptions = [{
                value: 'dept_land',
                text: 'Assessment & Appraisal Division - Land',
                dept: 'Land Assessment & Property Transfer'
            },
            {
                value: 'dept_building',
                text: 'Assessment & Appraisal Division - Building',
                dept: 'Building Assessment & Cancellation'
            },
            {
                value: 'dept_machinery',
                text: 'Assessment & Appraisal Division - Machinery',
                dept: 'Machinery & Industrial Assessment'
            },
            {
                value: 'property_transfer',
                text: 'Property Transfer Services',
                dept: 'Transfer of Ownership'
            },
            {
                value: 'tax_declaration',
                text: 'Tax Declaration Services',
                dept: 'Tax Declarations & Certifications'
            },
            {
                value: 'records_docs',
                text: 'Records & Documentation',
                dept: 'Certificates & History Trace'
            },
            {
                value: 'frontliners',
                text: 'Frontliners of the Office',
                dept: 'General Services & Reception'
            }
            ];

            // Clear existing options except keep the default
            select.innerHTML = '<option value="">Any Available</option>';

            assessorOptions.forEach(assessor => {
                const option = document.createElement('option');
                option.value = assessor.value;
                option.textContent = `${assessor.text} (${assessor.dept})`;
                option.setAttribute('data-department', assessor.dept);
                select.appendChild(option);
            });

            // Try to load dynamic assessors from server (this is optional and may not be available)
            fetch('<?= base_url('owner/assessors/list') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    if (response.status === 401) {
                        // Handle authentication error
                        return response.json().then(data => {
                            console.log('Authentication required:', data.message);
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            }
                            return null;
                        });
                    }
                    if (!response.ok) {
                        // Silently fail - assessor selection is optional
                        return null;
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.success && data.assessors && Array.isArray(data.assessors)) {
                        // Add dynamic assessors from server
                        data.assessors.forEach(assessor => {
                            const option = document.createElement('option');
                            option.value = assessor.id;
                            const departmentText = assessor.department || 'City Assessor Office';
                            const positionText = assessor.position || 'Staff';
                            option.textContent = `${assessor.firstname} ${assessor.lastname} - ${positionText} (${departmentText})`;
                            option.setAttribute('data-department', departmentText);
                            option.setAttribute('data-position', positionText);
                            option.setAttribute('data-user-id', assessor.id);
                            select.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    // Silently handle error - assessor loading is optional
                    console.log('Assessor loading failed (optional feature):', error.message);
                });
        }

        // Load user properties for appointment selection
        function loadUserProperties() {
            const select = document.getElementById('simpleProperty');
            if (!select) return;

            // Ensure we have the default option
            if (select.innerHTML.trim() === '' || !select.querySelector('option')) {
                select.innerHTML = '<option value="">Select Property (Optional)</option>';
            }

            // Try to load user properties
            fetch('<?= base_url('owner/properties') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    if (!response.ok) {
                        return null;
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.success && data.data && Array.isArray(data.data)) {
                        // Clear existing options except keep the default
                        select.innerHTML = '<option value="">Select Property (Optional)</option>';

                        data.data.forEach(property => {
                            const option = document.createElement('option');
                            option.value = property.id;
                            option.textContent = `${property.tax_declaration_no} - ${property.street}, ${property.barangay}`;
                            select.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    // Silently handle error - property selection is optional
                    if (select && (!select.querySelector('option') || select.innerHTML.trim() === '')) {
                        select.innerHTML = '<option value="">Select Property (Optional)</option>';
                    }
                });
        }

        // Validate form
        function updateSimpleValidation() {
            const typeEl = document.getElementById('simpleType');
            const titleEl = document.getElementById('simpleTitle');
            const descEl = document.getElementById('simpleDescription');
            const submitBtn = document.getElementById('simpleSubmitBtn');

            if (!typeEl || !titleEl || !descEl || !submitBtn) return;

            const type = typeEl.value;
            const title = titleEl.value.trim();
            const description = descEl.value.trim();

            const isValid = type && title && description && simpleSelectedDate && simpleSelectedTime;
            submitBtn.disabled = !isValid;
        }

        // Submit appointment
        function submitSimpleAppointment() {
            const submitBtn = document.getElementById('simpleSubmitBtn');
            if (!submitBtn) return;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Creating...';

            // Get property info if selected
            let appointmentNotes = document.getElementById('simpleNotes')?.value.trim() || '';
            const selectedPropertyId = document.getElementById('simpleProperty')?.value;
            if (selectedPropertyId) {
                const propertySelect = document.getElementById('simpleProperty');
                const selectedPropertyText = propertySelect.options[propertySelect.selectedIndex].text;
                if (selectedPropertyText !== 'Select Property (Optional)') {
                    appointmentNotes = `Related Property: ${selectedPropertyText}\n\n${appointmentNotes}`.trim();
                }
            }

            const formData = {
                appointment_date: simpleSelectedDate,
                appointment_time: simpleSelectedTime,
                appointment_type: document.getElementById('simpleType').value,
                title: document.getElementById('simpleTitle').value.trim(),
                description: document.getElementById('simpleDescription').value.trim(),
                priority: document.getElementById('simplePriority')?.value || 'normal',
                duration_minutes: document.getElementById('simpleDuration')?.value || '60',
                location: document.getElementById('simpleLocation')?.value.trim() || '',
                assigned_assessor: document.getElementById('simpleAssessor')?.value || null,
                property_id: selectedPropertyId || null,
                notes: appointmentNotes,
                reminder_consent: true
            };

            fetch('<?= base_url('owner/appointment/create') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAdvancedNotification('Success', 'Appointment scheduled successfully!', 'success');
                        const closeBtn = document.querySelector('#simpleAppointmentModal [data-bs-dismiss="modal"]');
                        if (closeBtn) closeBtn.click();
                        resetSimpleForm();
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to schedule appointment', 'error');
                    }
                })
                .catch(error => {
                    showAdvancedNotification('Error', 'Connection failed. Please try again.', 'error');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Schedule Appointment';
                });
        }

        // Reset form
        function resetSimpleForm() {
            const form = document.getElementById('simpleAppointmentForm');
            if (form) form.reset();

            simpleSelectedDate = null;
            simpleSelectedTime = null;

            const slotsContainer = document.getElementById('simpleTimeSlots');
            if (slotsContainer) {
                slotsContainer.innerHTML = '<p class="text-muted mb-0">Please select a date first</p>';
            }

            const summary = document.getElementById('simpleSelectedSummary');
            if (summary) summary.style.display = 'none';

            updateSimpleValidation();
        }

        // Open simple appointment modal
        function openSimpleAppointmentModal() {
            openModal('simpleAppointmentModal');
            initSimpleAppointmentModal();
        }
    </script>

    <script>
        async function submitDocument() {
            const form = document.getElementById('documentUploadForm');
            const formData = new FormData();

            // Get form values
            const docType = document.getElementById('docType').value;
            const docName = document.getElementById('docName').value;
            const docFile = document.getElementById('docFile').files[0];
            const relatedProperty = document.getElementById('relatedProperty').value;
            const docNotes = document.getElementById('docNotes').value;
            const isPublic = document.getElementById('isPublic').checked;

            // Validate required fields
            if (!docType || !docName || !docFile) {
                alert('Please fill in all required fields');
                return;
            }

            // Append form data
            formData.append('document_type', docType);
            formData.append('document_name', docName);
            formData.append('document_file', docFile);
            if (relatedProperty) formData.append('property_id', relatedProperty);
            if (docNotes) formData.append('notes', docNotes);
            formData.append('is_public', isPublic ? '1' : '0');

            try {
                const uploadBtn = document.getElementById('uploadBtn');
                uploadBtn.disabled = true;
                uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

                const response = await fetch('<?= base_url('owner/documents/upload') ?>', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    // Show success message
                    alert('Document uploaded successfully!');
                    // Close modal
                    closeModal('uploadDocumentModal');
                    // Refresh documents list
                    location.reload();
                } else {
                    throw new Error(result.messages || 'Upload failed');
                }
            } catch (error) {
                alert('Error uploading document: ' + error.message);
            } finally {
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Upload Document';
            }
        }
    </script>

    <!-- Edit/Resubmit Document Modal -->
    <div id="editDocumentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit/Resubmit Document</h3>
                <button class="modal-close" onclick="closeModal('editDocumentModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="documentEditForm" enctype="multipart/form-data">
                    <input type="hidden" id="editDocId">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Document Type *</label>
                                <select class="form-control" id="editDocType" required>
                                    <option value="">Select Document Type</option>
                                    <option value="tax_declaration">Tax Declaration</option>
                                    <option value="title">Title</option>
                                    <option value="survey_plan">Survey Plan</option>
                                    <option value="id_document">ID Document</option>
                                    <option value="authorization_letter">Authorization Letter</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="invalid-feedback">Please select a document type</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Related Property</label>
                                <select class="form-control" id="editRelatedProperty">
                                    <option value="">Select Property</option>
                                </select>
                                <div class="form-text text-muted">Optional: Link this document to a property</div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Document Name *</label>
                        <input type="text" class="form-control" id="editDocName" required>
                        <div class="invalid-feedback">Please enter a document name</div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Replace Document File</label>
                        <div class="custom-file-upload">
                            <input type="file" class="form-control" id="editDocFile"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <div id="editFilePreview" class="mt-2 d-none">
                                <div class="selected-file d-flex align-items-center">
                                    <i class="fas fa-file me-2"></i>
                                    <span id="editSelectedFileName"></span>
                                    <button type="button" class="btn btn-link text-danger"
                                        onclick="clearEditFileSelection()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle"></i> Supported formats: PDF, DOC, DOCX, JPG, PNG<br>
                                <i class="fas fa-exclamation-circle"></i> Maximum file size: 5MB
                            </small>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" id="editDocNotes" rows="3"></textarea>
                    </div>
                    <div class="form-group mt-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="editIsPublic">
                            <label class="form-check-label" for="editIsPublic">
                                Make this document public
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            Public documents can be viewed by assessors and administrators
                        </small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('editDocumentModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button class="btn btn-primary" onclick="submitEditDocument()" id="editUploadBtn">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <script>
        // Edit/Resubmit Document Logic
        function editDocument(id) {
            openEditDocumentModal(id, false);
        }
        function resubmitDocument(id) {
            openEditDocumentModal(id, true);
        }
        function openEditDocumentModal(id, isResubmit) {
            showLoading();
            fetch(`<?= base_url('owner/documents/view/') ?>${id}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    hideLoading();
                    if (data.status === 'success' && data.data) {
                        const doc = data.data;
                        document.getElementById('editDocId').value = doc.id;
                        document.getElementById('editDocType').value = doc.document_type;
                        document.getElementById('editDocName').value = doc.document_name;
                        document.getElementById('editDocNotes').value = doc.notes || '';
                        document.getElementById('editIsPublic').checked = doc.is_public == 1;
                        // Load related property dropdown
                        fetch('<?= base_url('owner/properties/list') ?>')
                            .then(r => r.json())
                            .then(propData => {
                                const select = document.getElementById('editRelatedProperty');
                                select.innerHTML = '<option value="">Select Property</option>';
                                if (propData.success && propData.properties) {
                                    propData.properties.forEach(property => {
                                        const option = document.createElement('option');
                                        option.value = property.id;
                                        option.textContent = `${property.tax_declaration_no} - ${property.street}, ${property.barangay}`;
                                        if (doc.property_id && doc.property_id == property.id) option.selected = true;
                                        select.appendChild(option);
                                    });
                                }
                            });
                        // Clear file input and preview
                        document.getElementById('editDocFile').value = '';
                        document.getElementById('editFilePreview').classList.add('d-none');
                        document.getElementById('editSelectedFileName').textContent = '';
                        // Show modal
                        openModal('editDocumentModal');
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to load document details', 'error');
                    }
                })
                .catch(() => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to load document details', 'error');
                });
        }
        // File preview for edit
        document.getElementById('editDocFile').addEventListener('change', function (e) {
            const filePreview = document.getElementById('editFilePreview');
            const fileName = document.getElementById('editSelectedFileName');
            if (this.files && this.files[0]) {
                const file = this.files[0];
                fileName.textContent = file.name;
                filePreview.classList.remove('d-none');
                if (file.size > 5 * 1024 * 1024) {
                    showAdvancedNotification('Error', 'File size exceeds 5MB limit', 'error');
                    this.value = '';
                    filePreview.classList.add('d-none');
                    return;
                }
            } else {
                filePreview.classList.add('d-none');
            }
        });
        function clearEditFileSelection() {
            document.getElementById('editDocFile').value = '';
            document.getElementById('editFilePreview').classList.add('d-none');
        }
        async function submitEditDocument() {
            const formData = new FormData();
            const docId = document.getElementById('editDocId').value;
            const docType = document.getElementById('editDocType').value;
            const docName = document.getElementById('editDocName').value;
            const docFile = document.getElementById('editDocFile').files[0];
            const relatedProperty = document.getElementById('editRelatedProperty').value;
            const docNotes = document.getElementById('editDocNotes').value;
            const isPublic = document.getElementById('editIsPublic').checked;
            if (!docType || !docName) {
                showAdvancedNotification('Validation Error', 'Please fill in all required fields', 'error');
                return;
            }
            formData.append('document_type', docType);
            formData.append('document_name', docName);
            if (docFile) formData.append('document_file', docFile);
            if (relatedProperty) formData.append('property_id', relatedProperty);
            if (docNotes) formData.append('notes', docNotes);
            formData.append('is_public', isPublic ? '1' : '0');
            const editBtn = document.getElementById('editUploadBtn');
            editBtn.disabled = true;
            editBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            try {
                const response = await fetch(`<?= base_url('owner/documents/update/') ?>${docId}`, {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.status === 'success') {
                    showAdvancedNotification('Success', 'Document updated successfully!', 'success');
                    closeModal('editDocumentModal');
                    setTimeout(() => window.location.reload(), 1200);
                } else {
                    throw new Error(result.message || 'Update failed');
                }
            } catch (error) {
                showAdvancedNotification('Error', error.message, 'error');
            } finally {
                editBtn.disabled = false;
                editBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes';
            }
        }
    </script>

    <script>
        // Delete Document Functionality
        function deleteDocument(id) {
            if (!id) {
                showAdvancedNotification('Error', 'Invalid document ID', 'error');
                return;
            }
            if (!confirm('Are you sure you want to delete this document? This action cannot be undone.')) {
                return;
            }
            showLoading();
            fetch(`<?= base_url('owner/documents/delete/') ?>${id}`, {
                method: 'POST', // Use POST for compatibility; change to DELETE if backend supports it
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    hideLoading();
                    if (data.status === 'success') {
                        showAdvancedNotification('Success', 'Document deleted successfully!', 'success');
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to delete document', 'error');
                    }
                })
                .catch(() => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to delete document', 'error');
                });
        }
    </script>

    <!-- Reschedule Appointment Modal -->
    <div id="rescheduleAppointmentModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-calendar-edit"></i> Reschedule Appointment</h3>
                <button class="modal-close" onclick="closeModal('rescheduleAppointmentModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="rescheduleAppointmentForm">
                    <input type="hidden" id="rescheduleAppointmentId">
                    <div class="form-group mb-3">
                        <label class="form-label">Current Date & Time</label>
                        <div id="currentAppointmentDateTime" class="mb-2 text-muted"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="rescheduleDate">New Date *</label>
                                <input type="date" class="form-control" id="rescheduleDate" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Available Time Slots *</label>
                                <div id="rescheduleTimeSlots" class="time-slots-container">
                                    <p class="text-muted mb-0">Please select a date first</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="rescheduleSelectedSummary" class="selected-summary mt-2" style="display: none;">
                        <div class="summary-content">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Selected: <strong id="rescheduleSelectedText"></strong></span>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label" for="rescheduleNotes">Notes (optional)</label>
                        <textarea class="form-control" id="rescheduleNotes" rows="2"
                            placeholder="Add a note for the assessor (optional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm"
                    onclick="closeModal('rescheduleAppointmentModal')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm" id="rescheduleSubmitBtn"
                    onclick="submitRescheduleAppointment()" disabled>
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <script>
        // Reschedule Appointment Logic
        let rescheduleSelectedDate = null;
        let rescheduleSelectedTime = null;
        let rescheduleCurrentAppointment = null;

        function rescheduleAppointment(id) {
            if (!id) {
                showAdvancedNotification('Error', 'Invalid appointment ID', 'error');
                return;
            }
            showLoading();
            fetch(`<?= base_url('owner/appointment/view/') ?>${id}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    hideLoading();
                    if (data.success && data.appointment) {
                        rescheduleCurrentAppointment = data.appointment;
                        document.getElementById('rescheduleAppointmentId').value = data.appointment.id;
                        document.getElementById('currentAppointmentDateTime').innerHTML =
                            `<strong>${formatDateTime(data.appointment.appointment_date)}</strong>`;
                        // Pre-fill date
                        const dateInput = document.getElementById('rescheduleDate');
                        const apptDate = data.appointment.appointment_date.split(' ')[0];
                        dateInput.value = apptDate;
                        dateInput.min = new Date().toISOString().split('T')[0];
                        rescheduleSelectedDate = apptDate;
                        rescheduleSelectedTime = data.appointment.appointment_date.split(' ')[1]?.substring(0, 5) || null;
                        document.getElementById('rescheduleNotes').value = data.appointment.notes || '';
                        loadRescheduleTimeSlots();
                        openModal('rescheduleAppointmentModal');
                        updateRescheduleValidation();
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to load appointment', 'error');
                    }
                })
                .catch(() => {
                    hideLoading();
                    showAdvancedNotification('Error', 'Failed to load appointment', 'error');
                });
        }

        document.getElementById('rescheduleDate').addEventListener('change', function (e) {
            rescheduleSelectedDate = this.value;
            rescheduleSelectedTime = null;
            loadRescheduleTimeSlots();
            updateRescheduleValidation();
        });

        function loadRescheduleTimeSlots() {
            const container = document.getElementById('rescheduleTimeSlots');
            if (!rescheduleSelectedDate) {
                container.innerHTML = '<p class="text-muted mb-0">Please select a date first</p>';
                return;
            }
            container.innerHTML = `<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>`;
            fetch(`<?= base_url('owner/appointment/time-slots') ?>?date=${rescheduleSelectedDate}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success && Array.isArray(data.time_slots)) {
                        displayRescheduleTimeSlots(data.time_slots);
                    } else {
                        container.innerHTML = `<p class="text-warning">${data.message || 'Failed to load time slots'}</p>`;
                    }
                })
                .catch(() => {
                    container.innerHTML = `<p class="text-danger">Connection error. Please try again.</p>`;
                });
        }

        function displayRescheduleTimeSlots(slots) {
            const container = document.getElementById('rescheduleTimeSlots');
            if (!Array.isArray(slots) || slots.length === 0) {
                container.innerHTML = `<div class="time-slots-empty"><i class="fas fa-calendar-times"></i><div>No available time slots for this date</div></div>`;
                return;
            }
            let html = '<div class="time-slots-grid">';
            let hasAvailable = false;
            slots.forEach(slot => {
                let className = 'simple-time-slot';
                let onclick = '';
                let title = '';
                if (!slot.available) {
                    className += ' unavailable';
                    title = slot.reason === 'booked' ? 'Already booked' : 'Unavailable';
                } else {
                    hasAvailable = true;
                    onclick = `selectRescheduleTime('${slot.time}', '${slot.formatted_time}')`;
                    title = 'Click to select this time';
                }
                html += `<span class="${className}" onclick="${onclick}" title="${title}">${slot.formatted_time}</span>`;
            });
            html += '</div>';
            if (!hasAvailable) {
                html += `<div class="time-slots-empty mt-3"><i class="fas fa-exclamation-triangle text-warning"></i><div>No available time slots for this date</div></div>`;
            }
            container.innerHTML = html;
            updateRescheduleSelectedSummary();
        }

        function selectRescheduleTime(time, formatted) {
            document.querySelectorAll('#rescheduleTimeSlots .simple-time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });
            if (event && event.target) {
                event.target.classList.add('selected');
            }
            rescheduleSelectedTime = time;
            updateRescheduleSelectedSummary();
            updateRescheduleValidation();
        }

        function updateRescheduleSelectedSummary() {
            const summary = document.getElementById('rescheduleSelectedSummary');
            const text = document.getElementById('rescheduleSelectedText');
            if (summary && text && rescheduleSelectedDate && rescheduleSelectedTime) {
                const date = new Date(rescheduleSelectedDate);
                const dateStr = date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                const timeStr = formatSimpleTime(rescheduleSelectedTime);
                text.textContent = `${dateStr} at ${timeStr}`;
                summary.style.display = 'block';
            } else if (summary) {
                summary.style.display = 'none';
            }
        }

        function updateRescheduleValidation() {
            const submitBtn = document.getElementById('rescheduleSubmitBtn');
            submitBtn.disabled = !(rescheduleSelectedDate && rescheduleSelectedTime);
        }

        async function submitRescheduleAppointment() {
            const id = document.getElementById('rescheduleAppointmentId').value;
            const notes = document.getElementById('rescheduleNotes').value;
            if (!id || !rescheduleSelectedDate || !rescheduleSelectedTime) {
                showAdvancedNotification('Validation Error', 'Please select a new date and time', 'error');
                return;
            }
            const submitBtn = document.getElementById('rescheduleSubmitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            showLoading();
            try {
                const response = await fetch(`<?= base_url('owner/appointment/reschedule/') ?>${id}`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        new_date: rescheduleSelectedDate,
                        new_time: rescheduleSelectedTime,
                        notes: notes
                    })
                });
                const result = await response.json();
                hideLoading();
                if (result.success) {
                    showAdvancedNotification('Success', 'Appointment rescheduled successfully!', 'success');
                    closeModal('rescheduleAppointmentModal');
                    setTimeout(() => window.location.reload(), 1200);
                } else {
                    throw new Error(result.message || 'Reschedule failed');
                }
            } catch (error) {
                hideLoading();
                showAdvancedNotification('Error', error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Changes';
            }
        }
    </script>

</body>


</html>