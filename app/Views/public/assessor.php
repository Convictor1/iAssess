<?php /* @var array $user @var array $stats @var array $assignedTransactions @var array $assignedAppointments @var array $assessments @var array $notifications @var array $recentAssessments @var array $documentsToVerify @var array $transactionTypes */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess - City Assessor Office Dashboard</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/favicon.ico') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('public/favicon.ico') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/base.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/chat-sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/request-detail-modal.css') ?>">

    <!-- Mapbox API -->
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet" />
    <!-- Mapbox Drawing Tools -->
    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-draw/v1.4.6/mapbox-gl-draw.js"></script>
    <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-draw/v1.4.6/mapbox-gl-draw.css"
        type="text/css">
    <!-- Turf.js for geometric calculations -->
    <script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>
    <!-- Mapbox GL Supported plugin for better error handling -->
    <script
        src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-supported/v1.5.4/mapbox-gl-supported.js"></script>
    <!-- Chart.js for dashboard charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- FullCalendar for appointments calendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <!-- GLightbox for image/PDF previews -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <script src="<?= base_url('public/asset/js/no-console.js') ?>?v=<?= time() ?>"></script>
    <script>
        // Ensure global baseUrl for assessor scripts (used by logout)
        window.baseUrl = '<?= rtrim(base_url(), '/') ?>/'
    </script>

</head>

<body>
    <div class="notification-center" id="notificationCenter"></div>

    <script>
        // Inject explicit app base for client-side API URL construction
        try {
            window.__APP_BASE__ = '<?= rtrim(base_url(), "/") ?>';
        } catch (e) {}
    </script>



    <div class="dashboard-container">
        <!-- Header -->
        <header class="assessor-header">
            <div class="header-left">
                <div class="header-text">
                    <h1>Office of the City Assessor</h1>
                    <div class="office-info">
                        <div class="office-name">Iriga City Government</div>
                        <div class="office-subtitle">iAssess - Assessment Management System</div>
                    </div>
                </div>
            </div>
            <div class="header-center">
                <div class="header-clock" id="headerClock">Loading...</div>
            </div>
            <div class="header-actions">
                <button class="messages-btn" onclick="toggleChatSidebar()" title="Messages">
                    <i class="fas fa-comment-dots"></i>
                    <span class="unread-badge-main visually-hidden" id="messagesUnreadBadge">0</span>
                </button>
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
                <div class="sidebar-logo-container">
                    <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" alt="iAssess" class="sidebar-logo">
                </div>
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
                            Transactions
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
            <?php include 'app/Views/section_2/dashboard.php'; ?>

            <!-- Transactions Section -->
            <?php include 'app/Views/section_2/transactions.php'; ?>
            <!-- Document Verification Section -->
            <?php include 'app/Views/section_2/documents.php'; ?>
            <!-- Property Owners Section -->
            <?php include 'app/Views/section_2/propertyowners.php'; ?>
            <!-- Appointments Section -->
            <?php include 'app/Views/section_2/appointments.php'; ?>
            <script>
                // ===== Owner Chat JS (AJAX-backed using ChatController) =====
                let currentOwnerChat = {
                    ownerId: null,
                    conversationId: null
                };

                async function openOwnerChat(ownerId, ownerName, propertyId = null) {
                    currentOwnerChat.ownerId = ownerId;
                    document.getElementById('ownerChatTitle').textContent = ownerName || 'Owner';

                    try {
                        // Try to get or create a conversation scoped to this owner and optional property context
                        const payload = {
                            participant_id: ownerId,
                            context_type: propertyId ? 'property' : 'general',
                            context_id: propertyId || null,
                            subject: propertyId ? 'Property Discussion' : 'Conversation'
                        };

                        const response = await fetch('<?= base_url('assessor/chat/conversations') ?>', {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(payload)
                        });

                        const data = await response.json();
                        if (!data.success) {
                            showNotification(data.message || 'Failed to open conversation', 'error');
                            return;
                        }

                        currentOwnerChat.conversationId = data.conversation_id;

                        // Load messages
                        await loadOwnerChatMessages();

                        // Show modal
                        const modal = new bootstrap.Modal(document.getElementById('ownerChatModal'));
                        modal.show();
                    } catch (err) {
                        console.error('openOwnerChat error', err);
                        showNotification('Failed to open chat', 'error');
                    }
                }

                async function loadOwnerChatMessages() {
                    const wrap = document.getElementById('ownerChatMessages');
                    if (!wrap || !currentOwnerChat.conversationId) return;
                    wrap.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm" role="status"></div></div>';

                    try {
                        const res = await fetch(`<?= base_url('assessor/chat/conversations') ?>/${currentOwnerChat.conversationId}/messages`, {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        const json = await res.json();
                        if (!json.success) {
                            wrap.innerHTML = '<div class="text-muted p-3">Failed to load messages</div>';
                            return;
                        }

                        wrap.innerHTML = (json.messages || []).map(m => `
                            <div class="d-flex ${m.is_own_message ? 'justify-content-end' : 'justify-content-start'} mb-2">
                                <div class="p-2 rounded-3 ${m.is_own_message ? 'bg-primary text-white' : 'bg-light'}" style="max-width: 75%;">
                                    ${m.body ? `<div class="mb-1">${escapeHtml(m.body)}</div>` : ''}
                                    ${(m.attachments || []).map(a => renderAttachment(a)).join('')}
                                    <div class="small text-muted mt-1">${m.time_ago}</div>
                                </div>
                            </div>
                        `).join('');

                        wrap.scrollTop = wrap.scrollHeight;
                    } catch (err) {
                        console.error('loadOwnerChatMessages', err);
                        wrap.innerHTML = '<div class="text-muted p-3">Failed to load messages</div>';
                    }
                }

                function escapeHtml(s) {
                    return String(s || '').replace(/[&<>"']/g, c => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    } [c]));
                }

                function renderAttachment(att) {
                    if (!att) return '';
                    const name = att.original_name || att.name || 'file';
                    const mime = (att.mime || '').toLowerCase();
                    const url = att.url || att.path || '#';
                    if (mime.startsWith('image/')) {
                        return `<img src="${url}" alt="${escapeHtml(name)}" class="img-fluid rounded mb-1"/>`;
                    }
                    return `<a href="${url}" download class="btn btn-sm btn-outline-secondary me-1">${escapeHtml(name)}</a>`;
                }

                async function sendOwnerChatMessage() {
                    const ta = document.getElementById('ownerChatInput');
                    const fileInput = document.getElementById('ownerChatFile');
                    const text = (ta?.value || '').trim();
                    const files = Array.from(fileInput?.files || []);
                    if (!text && files.length === 0) return;

                    // Optimistic UI
                    const wrap = document.getElementById('ownerChatMessages');
                    const tempHtml = `<div class="d-flex justify-content-end mb-2"><div class="p-2 rounded-3 bg-primary text-white" style="max-width: 75%;">${escapeHtml(text)}<div class="small text-muted mt-1">Just now</div></div></div>`;
                    if (wrap) {
                        wrap.insertAdjacentHTML('beforeend', tempHtml);
                        wrap.scrollTop = wrap.scrollHeight;
                    }

                    try {
                        // If files present, upload via multipart to assessor/chat/upload route
                        if (files.length > 0) {
                            const form = new FormData();
                            form.append('conversation_id', currentOwnerChat.conversationId);
                            files.forEach(f => form.append('file', f));

                            const up = await fetch('<?= base_url('assessor/chat/upload') ?>', {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: form
                            });
                            const j = await up.json();
                            if (!j.success) throw new Error(j.message || 'Upload failed');
                        }

                        // Send text message if present
                        if (text) {
                            const res = await fetch(`<?= base_url('assessor/chat/conversations') ?>/${currentOwnerChat.conversationId}/messages`, {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    conversation_id: currentOwnerChat.conversationId,
                                    body: text,
                                    type: 'text'
                                })
                            });
                            const jr = await res.json();
                            if (!jr.success) throw new Error(jr.message || 'Failed to send message');
                        }

                        if (ta) ta.value = '';
                        if (fileInput) fileInput.value = '';
                        await loadOwnerChatMessages();
                    } catch (err) {
                        console.error('sendOwnerChatMessage', err);
                        showNotification('Failed to send message', 'error');
                    }
                }




                // Section loading toggles
                function setLoading(section, on) {
                    const ids = {
                        owners: 'ownersLoading',
                        documents: 'documentsLoading',
                        transactions: 'transactionsLoading2',
                        appointments: 'appointmentsLoading'
                    };
                    const el = document.getElementById(ids[section]);
                    if (el) el.style.display = on ? '' : 'none';
                }

                // Notification system
                function showNotification(message, type = 'info') {
                    // Create notification element
                    const notification = document.createElement('div');
                    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
                    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';

                    notification.innerHTML = `
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;

                    // Add to body
                    document.body.appendChild(notification);

                    // Auto-remove after 5 seconds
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








                /**
                 * Load transaction data for transactions tab
                 */
                function loadTransactionData() {
                    // Load transaction statistics from dashboard data
                    fetch('<?= base_url('assessor/dashboard-data') ?>', {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Transaction data error:', data.error);
                                return;
                            }

                            updateTransactionStats(data.stats);
                        })
                        .catch(error => {
                            console.error('Error loading transaction data:', error);
                        });

                    // Load recent transactions from dedicated endpoint
                    fetch('<?= base_url('assessor/recent-transactions') ?>', {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Recent transactions error:', data.error);
                                return;
                            }

                            updateRecentTransactionsTable(data.transactions || []);
                        })
                        .catch(error => {
                            console.error('Error loading recent transactions:', error);
                        });
                }

                /**
                 * Load appointment data for appointments tab
                 */
                function loadAppointmentData() {
                    // Load appointment statistics from dashboard data
                    fetch('<?= base_url('assessor/dashboard-data') ?>', {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Appointment data error:', data.error);
                                return;
                            }

                            updateAppointmentStats(data.stats);
                        })
                        .catch(error => {
                            console.error('Error loading appointment data:', error);
                        });

                    // Load recent appointments from dedicated endpoint
                    fetch('<?= base_url('assessor/recent-appointments') ?>', {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Recent appointments error:', data.error);
                                return;
                            }

                            updateRecentAppointmentsTable(data.appointments || []);
                        })
                        .catch(error => {
                            console.error('Error loading recent appointments:', error);
                        });
                }

                /**
                 * Load report data for reports tab
                 */
                function loadReportData() {
                    // Initialize report charts
                    initializeReportCharts();
                }

                /**
                 * Load recent activity
                 */
                function loadRecentActivity() {
                    fetch('<?= base_url('assessor/recent-activity') ?>', {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Recent activity error:', data.error);
                                return;
                            }

                            updateRecentActivityList(data);
                        })
                        .catch(error => {
                            console.error('Error loading recent activity:', error);
                        });
                }

                /**
                 * Update dashboard metrics display
                 */
                function updateDashboardMetrics(stats) {
                    const elements = {
                        // Prefer properties_needing_assessment (property-level backlog); else pending_assessments (record-level); else assessments.pending
                        'pendingAssessments': (
                            typeof stats.properties_needing_assessment === 'number' ?
                            stats.properties_needing_assessment :
                            (typeof stats.pending_assessments === 'number' ?
                                stats.pending_assessments :
                                (stats.assessments?.pending || 0))
                        ),
                        'activeTransactions': stats.transactions?.total || 0,
                        'totalTransactionsCount': stats.transactions?.total || 0,
                        'pendingAppointments': stats.appointments?.pending || 0,
                        'totalUsers': stats.users?.total || 0,
                        'documentReviews': stats.documents?.pending_review || 0,
                        'totalProperties': stats.properties?.total || 0,
                        'completedToday': stats.assessments?.completed_today || 0,
                        'totalAssessments': stats.assessments?.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update metrics display
                 */
                function updateMetricsDisplay(metrics) {
                    const elements = {
                        'pendingChange': metrics.performance_change?.pending || '--',
                        'completedChange': metrics.performance_change?.completed || '--',
                        'documentsChange': metrics.performance_change?.documents || '--',
                        'propertiesChange': metrics.performance_change?.properties || '--'
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update assessment statistics
                 */
                function updateAssessmentStats(data) {
                    const stats = data.stats || {};
                    const elements = {
                        'pendingApprovalCount': stats.pending_approval || 0,
                        'approvedCount': stats.approved || 0,
                        'rejectedCount': stats.rejected || 0,
                        'monthlyCount': stats.this_month || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update document statistics
                 */
                function updateDocumentStats(data) {
                    const stats = data.stats || {};
                    const elements = {
                        'pendingReviewCount': stats.pending_review || 0,
                        'verifiedCount': stats.verified || 0,
                        'rejectedDocCount': stats.rejected || 0,
                        'totalDocumentsCount': stats.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update transaction statistics
                 */
                function updateTransactionStats(stats) {
                    // Support nested by_status and fall back sensibly (treat 'processing' as pending when needed)
                    const byStatus = stats.transactions?.by_status || {};
                    const pending = (typeof byStatus.pending === 'number') ? byStatus.pending : (byStatus.processing || 0);
                    const completed = (typeof byStatus.completed === 'number') ? byStatus.completed : (stats.transactions?.completed || 0);
                    const elements = {
                        // Show total in the Active Transactions slot per request
                        'activeTransactionsCount': stats.transactions?.total || 0,
                        'pendingTransactionsCount': pending,
                        'completedTransactionsCount': completed,
                        'totalTransactionsCount': stats.transactions?.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update appointment statistics
                 */
                function updateAppointmentStats(stats) {
                    const elements = {
                        'pendingAppointmentsCount': stats.appointments?.pending || 0,
                        'confirmedAppointmentsCount': stats.appointments?.confirmed || 0,
                        'completedAppointmentsCount': stats.appointments?.completed || 0,
                        'totalAppointmentsCount': stats.appointments?.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update document types grid
                 */
                function updateDocumentTypesGrid(data) {
                    const grid = document.getElementById('documentTypesGrid');
                    if (!grid) return;

                    const documentTypes = data.document_types || [];
                    if (documentTypes.length === 0) {
                        grid.innerHTML = '<div class="loading-item">No document types found</div>';
                        return;
                    }

                    grid.innerHTML = documentTypes.map(type => `
                        <div class="document-type-card">
                            <div class="document-type-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="document-type-name">${type.name}</div>
                            <div class="document-type-count">${type.count}</div>
                        </div>
                    `).join('');
                }

                /**
                 * Update recent assessments table
                 */
                function updateRecentAssessmentsTable(assessments) {
                    const tbody = document.getElementById('recentAssessmentsBody');
                    if (!tbody) return;

                    if (assessments.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No recent assessments found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = assessments.map(assessment => `
                        <tr>
                            <td>${assessment.property_name || 'N/A'}</td>
                            <td>${assessment.owner_name || 'N/A'}</td>
                            <td><span class="badge bg-${getStatusColor(assessment.status)}">${assessment.status}</span></td>
                            <td>${formatDate(assessment.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewAssessment(${assessment.id})">View</button>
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
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No recent documents found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = documents.map(doc => `
                        <tr>
                            <td>${doc.document_name || 'N/A'}</td>
                            <td><span class="badge bg-primary">${doc.document_type}</span></td>
                            <td><span class="badge bg-${getDocStatusColor(doc.verification_status)}">${doc.verification_status}</span></td>
                            <td>${formatDate(doc.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewDocument(${doc.id})">View</button>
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
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent transactions found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = transactions.map(txn => `
                        <tr>
                            <td>#${txn.id}</td>
                            <td>${txn.user_name || 'N/A'}</td>
                            <td><span class="badge bg-primary">${txn.transaction_type || 'N/A'}</span></td>
                            <td><span class="badge bg-${getStatusColor(txn.status)}">${txn.status}</span></td>
                            <td>${formatDate(txn.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewTransaction(${txn.id})">View</button>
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
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent appointments found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = appointments.map(apt => `
                        <tr>
                            <td>#${apt.id}</td>
                            <td>${apt.user_name || 'N/A'}</td>
                            <td>${apt.purpose || 'N/A'}</td>
                            <td><span class="badge bg-${getStatusColor(apt.status)}">${apt.status}</span></td>
                            <td>${formatDate(apt.appointment_date || apt.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment(${apt.id})">View</button>
                            </td>
                        </tr>
                    `).join('');
                }

                /**
                 * Update recent activity list
                 */
                function updateRecentActivityList(data) {
                    const list = document.getElementById('recentActivityList');
                    if (!list) return;

                    const activities = [];

                    // Combine recent data
                    if (data.recent_transactions) {
                        activities.push(...data.recent_transactions.map(t => ({
                            type: 'transaction',
                            text: `Transaction #${t.id} - ${t.status}`,
                            date: t.created_at,
                            status: t.status
                        })));
                    }

                    if (data.recent_appointments) {
                        activities.push(...data.recent_appointments.map(a => ({
                            type: 'appointment',
                            text: `Appointment #${a.id} - ${a.status}`,
                            date: a.created_at,
                            status: a.status
                        })));
                    }

                    if (data.recent_assessments) {
                        activities.push(...data.recent_assessments.map(ass => ({
                            type: 'assessment',
                            text: `Assessment #${ass.id} - ${ass.status}`,
                            date: ass.created_at,
                            status: ass.status
                        })));
                    }

                    // Sort by date
                    activities.sort((a, b) => new Date(b.date) - new Date(a.date));

                    if (activities.length === 0) {
                        list.innerHTML = '<div class="loading-item">No recent activity found</div>';
                        return;
                    }

                    list.innerHTML = activities.slice(0, 5).map(activity => `
                        <div class="todo-item ${activity.status === 'completed' ? 'completed' : 'pending'}">
                            <input type="checkbox" ${activity.status === 'completed' ? 'checked' : ''}>
                            <span class="todo-text">${activity.text}</span>
                            <span class="todo-date">${formatDate(activity.date)}</span>
                            <span class="todo-status ${activity.status === 'completed' ? 'done' : 'due'}">${activity.status}</span>
                        </div>
                    `).join('');
                }

                /**
                 * Refresh recent activity
                 */
                function refreshRecentActivity() {
                    loadRecentActivity();
                }

                /**
                 * Update recent activity table in overview tab
                 */
                function updateRecentActivityTable(activities) {
                    const tbody = document.getElementById('recentActivityTableBody');
                    if (!tbody) return;

                    if (activities.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center">No recent activity found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = activities.map(activity => `
                        <tr>
                            <td>${activity.title || 'N/A'}</td>
                            <td><span class="badge bg-primary">${activity.type || 'N/A'}</span></td>
                            <td><span class="badge bg-${getStatusColor(activity.status)}">${activity.status || 'N/A'}</span></td>
                            <td>${formatDate(activity.created_at)}</td>
                        </tr>
                    `).join('');
                }

                /**
                 * Export dashboard data
                 */
                function exportDashboardData(type) {
                    showNotification(`Exporting ${type} data...`, 'info');
                    // Implementation for data export
                }

                /**
                 * Print dashboard data
                 */
                function printDashboardData(type) {
                    showNotification(`Printing ${type} data...`, 'info');
                    // Implementation for printing
                }

                /**
                 * Export assessment data
                 */
                function exportAssessmentData() {
                    showNotification('Exporting assessment data...', 'info');
                    // Implementation for assessment export
                }

                /**
                 * Export document data
                 */
                function exportDocumentData() {
                    showNotification('Exporting document data...', 'info');
                    // Implementation for document export
                }

                /**
                 * Export transaction data
                 */
                function exportTransactionData() {
                    showNotification('Exporting transaction data...', 'info');
                    // Implementation for transaction export
                }

                /**
                 * Export appointment data
                 */
                function exportAppointmentData() {
                    showNotification('Exporting appointment data...', 'info');
                    // Implementation for appointment export
                }

                /**
                 * Generate report
                 */
                function generateReport() {
                    showNotification('Generating report...', 'info');
                    // Implementation for report generation
                }

                /**
                 * Generate specific reports
                 */
                function generateAssessmentReport() {
                    showNotification('Generating assessment report...', 'info');
                }

                function generateDocumentReport() {
                    showNotification('Generating document report...', 'info');
                }

                function generatePerformanceReport() {
                    showNotification('Generating performance report...', 'info');
                }

                function generateValuationReport() {
                    showNotification('Generating valuation report...', 'info');
                }

                /**
                 * Download report
                 */
                function downloadReport(type) {
                    showNotification(`Downloading ${type} report...`, 'info');
                    // Implementation for report download
                }

                /**
                 * Initialize report charts
                 */
                function initializeReportCharts() {
                    // Initialize monthly trends chart
                    const monthlyCtx = document.getElementById('monthlyTrendsChart');
                    if (monthlyCtx) {
                        new Chart(monthlyCtx, {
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
                    const processingCtx = document.getElementById('processingTimeChart');
                    if (processingCtx) {
                        new Chart(processingCtx, {
                            type: 'bar',
                            data: {
                                labels: ['Pending', 'Processing', 'Completed'],
                                datasets: [{
                                    label: 'Documents',
                                    data: [5, 3, 12],
                                    backgroundColor: [
                                        'rgba(255, 99, 132, 0.2)',
                                        'rgba(54, 162, 235, 0.2)',
                                        'rgba(75, 192, 192, 0.2)'
                                    ],
                                    borderColor: [
                                        'rgb(255, 99, 132)',
                                        'rgb(54, 162, 235)',
                                        'rgb(75, 192, 192)'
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
                 * Update dashboard charts
                 */
                function updateDashboardCharts(data) {
                    // Update assessment performance chart
                    updateAssessmentChart(data);

                    // Update property overview chart
                    updatePropertyChart(data);

                    // Update summary chart
                    updateSummaryChart(data);

                    // Update residential and commercial charts
                    updatePropertyTypeCharts(data);
                }

                /**
                 * Update assessment chart
                 */
                function updateAssessmentChart(data) {
                    const ctx = document.getElementById('assessmentChart');
                    if (!ctx) return;

                    // Implementation for assessment chart update
                }

                /**
                 * Update property chart
                 */
                function updatePropertyChart(data) {
                    const ctx = document.getElementById('propertyChart');
                    if (!ctx) return;

                    // Implementation for property chart update
                }

                /**
                 * Update summary chart
                 */
                function updateSummaryChart(data) {
                    const ctx = document.getElementById('summaryChart');
                    if (!ctx) return;

                    // Implementation for summary chart update
                }

                /**
                 * Initialize assessment performance chart
                 */
                function initializeAssessmentChart() {
                    const ctx = document.getElementById('assessmentChart');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                                datasets: [{
                                        label: 'Assessments Completed',
                                        data: [12, 19, 15, 25, 22, 18, 14],
                                        backgroundColor: '#007bff',
                                        borderColor: '#0056b3',
                                        borderWidth: 2,
                                        borderRadius: 8,
                                        borderSkipped: false,
                                    },
                                    {
                                        label: 'Processing Time (hours)',
                                        data: [2.5, 3.1, 2.8, 1.9, 2.2, 2.7, 3.0],
                                        backgroundColor: '#ffc107',
                                        borderColor: '#e0a800',
                                        borderWidth: 2,
                                        type: 'line',
                                        yAxisID: 'y1'
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false,
                                },
                                scales: {
                                    x: {
                                        display: true,
                                        title: {
                                            display: true,
                                            text: 'Day of Week'
                                        }
                                    },
                                    y: {
                                        type: 'linear',
                                        display: true,
                                        position: 'left',
                                        title: {
                                            display: true,
                                            text: 'Assessments Completed'
                                        }
                                    },
                                    y1: {
                                        type: 'linear',
                                        display: true,
                                        position: 'right',
                                        title: {
                                            display: true,
                                            text: 'Processing Time (hours)'
                                        },
                                        grid: {
                                            drawOnChartArea: false,
                                        },
                                    }
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            usePointStyle: true,
                                            padding: 20
                                        }
                                    }
                                }
                            }
                        });
                    }
                }

                /**
                 * Update property type charts
                 */
                function updatePropertyTypeCharts(data) {
                    const residentialEl = document.getElementById('residentialPercentage');
                    const commercialEl = document.getElementById('commercialPercentage');

                    if (residentialEl) {
                        residentialEl.textContent = data.property_types?.residential || '--';
                    }

                    if (commercialEl) {
                        commercialEl.textContent = data.property_types?.commercial || '--';
                    }
                }

                /**
                 * Get status color for badges
                 */
                function getStatusColor(status) {
                    const colors = {
                        'pending': 'warning',
                        'approved': 'success',
                        'rejected': 'danger',
                        'completed': 'success',
                        'active': 'primary',
                        'cancelled': 'secondary'
                    };
                    return colors[status] || 'secondary';
                }

                /**
                 * Get document status color
                 */
                function getDocStatusColor(status) {
                    const colors = {
                        'pending': 'warning',
                        'verified': 'success',
                        'rejected': 'danger',
                        'expired': 'secondary'
                    };
                    return colors[status] || 'secondary';
                }

                /**
                 * Format date for display
                 */
                function formatDate(dateString) {
                    if (!dateString) return 'N/A';
                    const date = new Date(dateString);
                    return date.toLocaleDateString();
                }

                /**
                 * View assessment details
                 */
                function viewAssessment(id) {
                    showNotification(`Viewing assessment #${id}`, 'info');
                    // Implementation for viewing assessment
                }

                /**
                 * View document details
                 */
                function viewDocument(id) {
                    showNotification(`Viewing document #${id}`, 'info');
                    // Implementation for viewing document
                }

                /**
                 * View transaction details
                 */
                function viewTransaction(id) {
                    showNotification(`Viewing transaction #${id}`, 'info');
                    // Implementation for viewing transaction
                }

                /**
                 * View appointment details
                 */
                function viewAppointment(id) {
                    showNotification(`Viewing appointment #${id}`, 'info');
                    // Implementation for viewing appointment
                }




                // // ================= PROPERTY ASSESSMENTS MANAGEMENT =================
                // let assessmentView = 'grid';
                // let assessmentFilters = { search: '', status: '' };
                // let currentAssessmentData = null;

                // // Auto-load properties on page load
                // document.addEventListener('DOMContentLoaded', function () {
                //     try { loadAssessmentProperties(); } catch (_) { }
                //     const modalEl = document.getElementById('assessorPropertyViewModal');
                //     if (modalEl) {
                //         modalEl.addEventListener('hidden.bs.modal', function () {
                //             // Refresh grid after closing the view modal to reflect any changes
                //             try { loadAssessmentProperties(); } catch (_) { }
                //         });
                //     }

                //     // Add search and filter functionality
                //     const searchInput = document.getElementById('assessmentSearch');
                //     const statusFilter = document.getElementById('assessmentStatusFilter');
                //     const typeFilter = document.getElementById('assessmentTypeFilter');

                //     if (searchInput) {
                //         searchInput.addEventListener('input', debounce(filterAssessmentProperties, 300));
                //     }

                //     if (statusFilter) {
                //         statusFilter.addEventListener('change', filterAssessmentProperties);
                //     }

                //     if (typeFilter) {
                //         typeFilter.addEventListener('change', filterAssessmentProperties);
                //     }
                // });

                // // Debounce function for search
                // function debounce(func, wait) {
                //     let timeout;
                //     return function executedFunction(...args) {
                //         const later = () => {
                //             clearTimeout(timeout);
                //             func(...args);
                //         };
                //         clearTimeout(timeout);
                //         timeout = setTimeout(later, wait);
                //     };
                // }

                // // Filter properties based on search, status, and type
                // function filterAssessmentProperties() {
                //     const searchTerm = document.getElementById('assessmentSearch')?.value?.toLowerCase() || '';
                //     const statusFilter = document.getElementById('assessmentStatusFilter')?.value || '';
                //     const typeFilter = document.getElementById('assessmentTypeFilter')?.value || '';

                //     // Filter grid view
                //     const propertyCards = document.querySelectorAll('#assessmentGrid .col-md-4');
                //     propertyCards.forEach(card => {
                //         const propertyText = card.textContent.toLowerCase();
                //         const statusMatch = !statusFilter || card.querySelector('.badge').textContent.toLowerCase().includes(statusFilter);
                //         const searchMatch = !searchTerm || propertyText.includes(searchTerm);
                //         const typeMatch = !typeFilter || card.querySelector('.property-type-badge')?.textContent.toLowerCase().includes(typeFilter);

                //         if (statusMatch && searchMatch && typeMatch) {
                //             card.style.display = 'block';
                //         } else {
                //             card.style.display = 'none';
                //         }
                //     });

                //     // Filter table view
                //     const tableRows = document.querySelectorAll('#assessmentTableBody tr');
                //     tableRows.forEach(row => {
                //         const rowText = row.textContent.toLowerCase();
                //         const statusMatch = !statusFilter || row.querySelector('.badge').textContent.toLowerCase().includes(statusFilter);
                //         const searchMatch = !searchTerm || rowText.includes(searchTerm);
                //         const typeMatch = !typeFilter || row.querySelector('.property-type-badge')?.textContent.toLowerCase().includes(typeFilter);

                //         if (statusMatch && searchMatch && typeMatch) {
                //             row.style.display = '';
                //         } else {
                //             row.style.display = 'none';
                //         }
                //     });
                // }

                // function loadAssessmentProperties() {
                //     const loading = document.getElementById('assessmentLoading');
                //     const noProperties = document.getElementById('noAssessmentProperties');
                //     if (loading) loading.style.display = 'block';
                //     if (noProperties) noProperties.style.display = 'none';

                //     fetch('<?= base_url('assessor/properties/pending-assessment') ?>', {
                //         method: 'GET',
                //         headers: { 'X-Requested-With': 'XMLHttpRequest' }
                //     })
                //         .then(r => r.json())
                //         .then(res => {
                //             if (loading) loading.style.display = 'none';
                //             if (!res.success) {
                //                 showNotification(res.message || 'Failed to load properties', 'error');
                //                 return;
                //             }

                //             let properties = res.properties || [];
                //             renderAssessmentProperties(properties);
                //             renderAssessmentTable(properties);
                //             updateAssessmentDashboard(res.stats);
                //         })
                //         .catch(error => {
                //             if (loading) loading.style.display = 'none';
                //             console.error('Error loading assessment properties:', error);
                //             showNotification('Failed to load properties', 'error');
                //         });
                // }

                // // Generate property card images
                // function generatePropertyCardImages(property) {
                //     if (!property.image_paths || property.image_count === 0) {
                //         return `
                //             <div class="carousel-item active">
                //                 <div class="d-flex align-items-center justify-content-center h-100" style="background: #f8f9fa;">
                //                     <div class="text-center text-muted">
                //                         <i class="fas fa-image fa-3x mb-2"></i>
                //                         <div class="small">No Images</div>
                //                     </div>
                //                 </div>
                //             </div>
                //         `;
                //     }

                //     const imagePaths = property.image_paths.split('|');
                //     const imageFilenames = property.image_filenames ? property.image_filenames.split('|') : [];

                //     return imagePaths.map((imagePath, index) => `
                //         <div class="carousel-item ${index === 0 ? 'active' : ''}">
                //             <img src="<?= base_url() ?>/${imagePath}"
                //                  class="d-block w-100 property-card-image"
                //                  style="height: 180px; object-fit: cover;"
                //                  alt="${imageFilenames[index] || 'Property Image'}"
                //                  onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 bg-light\'><div class=\'text-center text-muted\'><i class=\'fas fa-exclamation-triangle fa-2x mb-2\'></i><div class=\'small\'>Image Error</div></div></div>';">
                //         </div>
                //     `).join('');
                // }

                // function renderAssessmentProperties(properties) {
                //     const grid = document.getElementById('assessmentGrid');

                //     if (grid) {
                //         grid.innerHTML = properties.map(p => {
                //             const statusColors = {
                //                 'unassessed': 'warning',
                //                 'draft': 'secondary',
                //                 'pending_approval': 'info',
                //                 'assessed': 'success'
                //             };
                //             const statusColor = statusColors[p.assessment_status || 'unassessed'];

                //             return `
                //                 <div class="col-md-4 mb-3">
                //                     <div class="card h-100 border-0 shadow-sm hover-shadow">
                //                         <!-- Property Image Display -->
                //                         <div class="property-image-display position-relative" style="height: 180px; border-radius: 8px 8px 0 0; overflow: hidden;">
                //                             ${p.image_count > 0 ? `
                //                                 <div id="propertyCardCarousel-${p.id}" class="carousel slide" data-bs-ride="false">
                //                                     <div class="carousel-inner">
                //                                         ${generatePropertyCardImages(p)}
                //                                     </div>
                //                                     ${p.image_count > 1 ? `
                //                                         <button class="carousel-control-prev" type="button" data-bs-target="#propertyCardCarousel-${p.id}" data-bs-slide="prev">
                //                                             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                //                                             <span class="visually-hidden">Previous</span>
                //                                         </button>
                //                                         <button class="carousel-control-next" type="button" data-bs-target="#propertyCardCarousel-${p.id}" data-bs-slide="next">
                //                                             <span class="visually-hidden">Next</span>
                //                                         </button>
                //                                     ` : ''}
                //                                 </div>
                //                                 <div class="image-counter position-absolute top-0 end-0 m-2">
                //                                     <span class="badge bg-dark bg-opacity-75 text-white">
                //                                         <i class="fas fa-camera me-1"></i>${p.image_count}
                //                                     </span>
                //                                 </div>
                //                             ` : `
                //                                 <div class="d-flex align-items-center justify-content-center h-100" style="background: #f8f9fa;">
                //                                     <div class="text-center text-muted">
                //                                         <i class="fas fa-image fa-3x mb-2"></i>
                //                                         <div class="small">No Images</div>
                //                                     </div>
                //                                 </div>
                //                             `}
                //                         </div>

                //                         <div class="card-header bg-transparent border-0 pb-0">
                //                             <div class="d-flex justify-content-between align-items-start">
                //                                 <div class="property-type-badge">
                //                                     <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                //                                         <i class="fas fa-home me-1"></i>${p.property_type || 'Property'}
                //                                     </span>
                //                                 </div>
                //                                 <span class="badge bg-${statusColor} px-3 py-2 fw-semibold">
                //                                     ${(p.assessment_status || 'unassessed').replace('_', ' ').toUpperCase()}
                //                                 </span>
                //                             </div>
                //                         </div>
                //                         <div class="card-body pt-2">
                //                             <div class="property-location mb-3">
                //                                 <div class="d-flex align-items-center text-muted mb-1">
                //                                     <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                //                                     <small class="fw-semibold">Location</small>
                //                                 </div>
                //                                 <div class="ps-4">
                //                                     <strong>${p.street || 'No street address'}</strong><br>
                //                                     <span class="text-muted">${p.barangay || 'No barangay'}</span>
                //                                 </div>
                //                             </div>

                //                             <div class="property-owner mb-3">
                //                                 <div class="d-flex align-items-center text-muted mb-1">
                //                                     <i class="fas fa-user me-2 text-primary"></i>
                //                                     <small class="fw-semibold">Owner</small>
                //                                 </div>
                //                                 <div class="ps-4">
                //                                     <strong>${p.firstname || ''} ${p.lastname || ''}</strong>
                //                                 </div>
                //                             </div>

                //                             <div class="property-details mb-3">
                //                                 <div class="d-flex align-items-center text-muted mb-1">
                //                                     <i class="fas fa-file-alt me-2 text-info"></i>
                //                                     <small class="fw-semibold">Details</small>
                //                                 </div>
                //                                 <div class="ps-4">
                //                                     <div class="row g-2">
                //                                         <div class="col-6">
                //                                             <small class="text-muted">Tax Declaration</small><br>
                //                                             <span class="badge bg-info bg-opacity-10 text-info">${p.tax_declaration_no || 'N/A'}</span>
                //                                         </div>
                //                                         <div class="col-6">
                //                                             <small class="text-muted">Images</small><br>
                //                                             <span class="badge bg-${p.image_count > 0 ? 'success' : 'secondary'} bg-opacity-10 text-${p.image_count > 0 ? 'success' : 'secondary'}">
                //                                                 <i class="fas fa-camera me-1"></i>${p.image_count || 0}
                //                                             </span>
                //                                         </div>
                //                                     </div>
                //                                 </div>
                //                             </div>

                //                             ${p.market_value ? `
                //                                 <div class="property-values mb-3">
                //                                     <div class="d-flex align-items-center text-muted mb-1">
                //                                         <i class="fas fa-chart-line me-2 text-success"></i>
                //                                         <small class="fw-semibold">Current Values</small>
                //                                     </div>
                //                                     <div class="ps-4">
                //                                         <div class="row g-2">
                //                                             <div class="col-6">
                //                                                 <small class="text-muted">Market Value</small><br>
                //                                                 <strong class="text-success">₱${Number(p.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</strong>
                //                                             </div>
                //                                             <div class="col-6">
                //                                                 <small class="text-muted">Assessed Value</small><br>
                //                                                 <strong class="text-primary">₱${Number(p.assessed_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</strong>
                //                                             </div>
                //                                         </div>
                //                                     </div>
                //                                 </div>
                //                             ` : ''}
                //                         </div>

                //                         <div class="card-footer bg-transparent border-0 pt-0">
                //                             <div class="d-flex gap-2">
                //                                 <button class="btn btn-outline-info btn-sm flex-fill" onclick="viewPropertyDetails(${p.id})">
                //                                     <i class="fas fa-eye me-1"></i>View Details
                //                                 </button>
                //                                 <button class="btn btn-primary btn-sm flex-fill" onclick="openAssessmentModal(${p.id})">
                //                                     <i class="fas fa-balance-scale me-1"></i>Assess
                //                                 </button>
                //                             </div>
                //                         </div>
                //                     </div>
                //                 </div>
                //             `;
                //         }).join('');
                //     }
                // }

                // // Render assessment properties in table format
                // function renderAssessmentTable(properties) {
                //     const tableBody = document.getElementById('assessmentTableBody');

                //     if (tableBody) {
                //         tableBody.innerHTML = properties.map(p => {
                //             const statusColors = {
                //                 'unassessed': 'warning',
                //                 'draft': 'secondary',
                //                 'pending_approval': 'info',
                //                 'assessed': 'success'
                //             };
                //             const statusColor = statusColors[p.assessment_status || 'unassessed'];

                //             return `
                //                 <tr>
                //                     <td>
                //                         <div class="d-flex align-items-center">
                //                             <div class="me-3">
                //                                 <span class="badge bg-primary bg-opacity-10 text-primary property-type-badge">
                //                                     ${p.property_type || 'N/A'}
                //                                 </span>
                //                             </div>
                //                             <div>
                //                                 <div class="fw-semibold">${p.full_address || 'N/A'}</div>
                //                                 <small class="text-muted">Unit ${p.unit_no || 'N/A'}, Block ${p.block_no || 'N/A'}, Lot ${p.lot_no || 'N/A'}</small>
                //                             </div>
                //                         </div>
                //                     </td>
                //                     <td>
                //                         <div>
                //                             <div class="fw-semibold">${p.firstname || ''} ${p.lastname || ''}</div>
                //                             <small class="text-muted">${p.contact_no || 'N/A'}</small>
                //                         </div>
                //                     </td>
                //                     <td>
                //                         <span class="badge bg-info bg-opacity-10 text-info">${p.tax_declaration_no || 'N/A'}</span>
                //                     </td>
                //                     <td>
                //                         <span class="badge bg-${statusColor}">${p.assessment_status || 'unassessed'}</span>
                //                     </td>
                //                     <td>
                //                         <span class="badge bg-${p.image_count > 0 ? 'success' : 'secondary'} bg-opacity-10 text-${p.image_count > 0 ? 'success' : 'secondary'}">
                //                             <i class="fas fa-camera me-1"></i>${p.image_count || 0}
                //                         </span>
                //                     </td>
                //                     <td>
                //                         <small class="text-muted">${p.last_assessment_date || 'Never'}</small>
                //                     </td>
                //                     <td>
                //                         <div class="btn-group btn-group-sm">
                //                             <button class="btn btn-outline-info btn-sm" onclick="viewPropertyDetails(${p.id})" title="View Details">
                //                                 <i class="fas fa-eye"></i>
                //                             </button>
                //                             <button class="btn btn-outline-primary btn-sm" onclick="openAssessmentModal(${p.id})" title="Assess">
                //                                 <i class="fas fa-balance-scale"></i>
                //                             </button>
                //                             <button class="btn btn-outline-danger btn-sm" onclick="deletePropertyAssessment(${p.id})" title="Delete">
                //                                 <i class="fas fa-trash"></i>
                //                             </button>
                //                         </div>
                //                     </td>
                //                 </tr>
                //             `;
                //         }).join('');
                //     }
                // }

                // function updateAssessmentDashboard(stats) {
                //     const updateStat = (id, value) => {
                //         const el = document.getElementById(id);
                //         if (el) el.textContent = value || 0;
                //     };

                //     updateStat('assessmentTotal', stats.total);
                //     updateStat('assessmentUnassessed', stats.unassessed);
                //     updateStat('assessmentPending', stats.pending_approval);
                //     updateStat('assessmentWithImages', stats.with_images);
                // }

                // function refreshAssessments() {
                //     loadAssessmentProperties();
                //     showNotification('Properties refreshed', 'success');
                // }

                // function switchAssessmentView(viewType) {
                //     const listBtn = document.getElementById('assessmentListBtn');
                //     const gridBtn = document.getElementById('assessmentGridBtn');
                //     const gridWrapper = document.getElementById('assessmentGridWrapper');
                //     const listWrapper = document.getElementById('assessmentListWrapper');

                //     if (viewType === 'list') {
                //         listBtn.classList.add('active');
                //         gridBtn.classList.remove('active');
                //         if (gridWrapper) gridWrapper.style.display = 'none';
                //         if (listWrapper) listWrapper.style.display = 'block';
                //     } else {
                //         gridBtn.classList.add('active');
                //         listBtn.classList.remove('active');
                //         if (gridWrapper) gridWrapper.style.display = 'block';
                //         if (listWrapper) listWrapper.style.display = 'none';
                //     }
                // }

                // function openAssessmentModal(propertyId) {
                //     const modal = new bootstrap.Modal(document.getElementById('assessmentModal'));
                //     modal.show();
                //     const body = document.getElementById('assessmentModalBody');
                //     body.innerHTML = `
                //         <div class="text-center py-4">
                //             <div class="spinner-border" role="status"></div>
                //             <div class="mt-2">Loading assessment form...</div>
                //         </div>
                //     `;

                //     fetch(`<?= base_url('assessor/property') ?>/${propertyId}/assessment-form`, {
                //         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                //     })
                //         .then(r => r.json())
                //         .then(res => {
                //             if (!res.success) {
                //                 body.innerHTML = `<div class=\"alert alert-danger m-3\"><i class=\"fas fa-exclamation-triangle me-1\"></i>${res.message || 'Failed to load form'}</div>`;
                //                 return;
                //             }
                //             currentAssessmentData = res.data || {};
                //             body.innerHTML = buildAssessmentForm(currentAssessmentData);
                //             // Toggle Approve btn based on status
                //             const latest = (currentAssessmentData.assessments || [])[0];
                //             const approveBtn = document.getElementById('approveAssessmentBtn');
                //             if (approveBtn) approveBtn.style.display = latest && latest.status !== 'approved' ? '' : 'none';
                //         })
                //         .catch(() => {
                //             body.innerHTML = `<div class=\"alert alert-danger m-3\"><i class=\"fas fa-exclamation-triangle me-1\"></i>Failed to load form</div>`;
                //         });
                // }

                // function buildAssessmentForm(data) {
                //     const p = data.property || {};
                //     const latest = (data.assessments || [])[0] || {};
                //     const v = (key, def = '') => (latest[key] ?? def);

                //     return `
                //         <!-- Tab Navigation -->
                //         <ul class="nav nav-tabs mb-4" id="assessmentTabs" role="tablist">
                //             <li class="nav-item" role="presentation">
                //                 <button class="nav-link active" id="property-tab" data-bs-toggle="tab" data-bs-target="#property-tab-pane" type="button" role="tab">
                //                     <i class="fas fa-home me-2"></i>Property Information
                //                 </button>
                //             </li>
                //             <li class="nav-item" role="presentation">
                //                 <button class="nav-link" id="values-tab" data-bs-toggle="tab" data-bs-target="#values-tab-pane" type="button" role="tab">
                //                     <i class="fas fa-chart-line me-2"></i>Market Values
                //                 </button>
                //             </li>
                //             <li class="nav-item" role="presentation">
                //                 <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment-tab-pane" type="button" role="tab">
                //                     <i class="fas fa-balance-scale me-2"></i>Assessment Details
                //                 </button>
                //             </li>
                //         </ul>

                //         <!-- Tab Content -->
                //         <div class="tab-content" id="assessmentTabContent">
                //             <!-- Property Information Tab -->
                //             <div class="tab-pane fade show active" id="property-tab-pane" role="tabpanel">
                //                 <div class="row g-3">
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Tax Declaration Number</label>
                //                             <div class="form-control-plaintext bg-light">${p.tax_declaration_no || 'N/A'}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Property Type</label>
                //                             <div class="form-control-plaintext bg-light">${p.property_type || 'N/A'}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Property Classification</label>
                //                             <div class="form-control-plaintext bg-light">${p.property_classification || 'N/A'}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Status</label>
                //                             <div class="form-control-plaintext bg-light">
                //                                 <span class="badge bg-${p.status === 'active' ? 'success' : p.status === 'under_review' ? 'warning' : 'secondary'}">${p.status || 'N/A'}</span>
                //                             </div>
                //                         </div>
                //                     </div>
                //                     <div class="col-12">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Full Address</label>
                //                             <div class="form-control-plaintext bg-light">${p.full_address || 'N/A'}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Land Area (sq.m)</label>
                //                             <div class="form-control-plaintext bg-light">${Number(p.land_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Floor Area (sq.m)</label>
                //                             <div class="form-control-plaintext bg-light">${Number(p.floor_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Year Constructed</label>
                //                             <div class="form-control-plaintext bg-light">${p.year_constructed || 'N/A'}</div>
                //                         </div>
                //                     </div>
                //                     <div class="col-md-6">
                //                         <div class="info-group">
                //                             <label class="form-label fw-bold">Owner</label>
                //                             <div class="form-control-plaintext bg-light">${p.firstname || ''} ${p.lastname || ''}</div>
                //                         </div>
                //                     </div>
                //                 </div>
                //             </div>

                //             <!-- Market Values Tab -->
                //             <div class="tab-pane fade" id="values-tab-pane" role="tabpanel">
                //         <form id="assessmentForm" class="p-3">
                //             <input type="hidden" name="property_id" value="${p.id || ''}">
                //             <input type="hidden" name="assessment_id" value="${latest.id || ''}">

                //             <div class="row g-3">
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Market Value <span class="text-danger">*</span></label>
                //                             <div class="input-group">
                //                                 <span class="input-group-text">₱</span>
                //                                 <input type="number" step="0.01" min="0" class="form-control" name="market_value" value="${v('market_value', p.market_value || '')}" required>
                //                 </div>
                //                             <div class="form-text">Total market value of the property</div>
                //                 </div>
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Land Value <span class="text-danger">*</span></label>
                //                             <div class="input-group">
                //                                 <span class="input-group-text">₱</span>
                //                                 <input type="number" step="0.01" min="0" class="form-control" name="land_value" value="${v('land_value', p.land_value || '')}" required>
                //                 </div>
                //                             <div class="form-text">Value of the land only</div>
                //                 </div>
                //                 </div>

                //                     <div class="row g-3 mt-3">
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Improvement Value <span class="text-danger">*</span></label>
                //                             <div class="input-group">
                //                                 <span class="input-group-text">₱</span>
                //                                 <input type="number" step="0.01" min="0" class="form-control" name="improvement_value" value="${v('improvement_value', p.improvement_value || '')}" required>
                //                             </div>
                //                             <div class="form-text">Value of buildings/structures</div>
                //                 </div>
                //                 <div class="col-md-6">
                //                             <label class="form-label fw-bold">Assessment Level (%)</label>
                //                             <div class="input-group">
                //                                 <input type="number" step="0.01" min="0" max="100" class="form-control" name="assessment_level" value="${v('assessment_level', '80')}">
                //                                 <span class="input-group-text">%</span>
                //                             </div>
                //                             <div class="form-text">Percentage for tax assessment</div>
                //                         </div>
                //                     </div>

                //                     <div class="row g-3 mt-3">
                //                         <div class="col-12">
                //                             <div class="alert alert-info">
                //                                 <i class="fas fa-calculator me-2"></i>
                //                                 <strong>Auto-calculation:</strong> Assessed Value = Market Value × Assessment Level
                //                             </div>
                //                         </div>
                //                     </div>
                //                 </form>
                //             </div>

                //             <!-- Assessment Details Tab -->
                //             <div class="tab-pane fade" id="assessment-tab-pane" role="tabpanel">
                //                 <form id="assessmentDetailsForm" class="p-3">
                //                     <div class="row g-3">
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Assessment Type <span class="text-danger">*</span></label>
                //                             <select class="form-select" name="assessment_type" required>
                //                                 <option value="">Select Type</option>
                //                                 ${['initial', 'revaluation', 'appeal'].map(t => `<option value="${t}" ${v('assessment_type') === t ? 'selected' : ''}>${t.charAt(0).toUpperCase() + t.slice(1)}</option>`).join('')}
                //                             </select>
                //                         </div>
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Assessment Method <span class="text-danger">*</span></label>
                //                     <select class="form-select" name="assessment_method" required>
                //                                 <option value="">Select Method</option>
                //                                 ${['cost', 'income', 'sales_comparison', 'hybrid'].map(m => `<option value="${m}" ${v('assessment_method') === m ? 'selected' : ''}>${m.replace('_', ' ').replace(/\\b\\w/g, c => c.toUpperCase())}</option>`).join('')}
                //                     </select>
                //                 </div>
                //                     </div>

                //                     <div class="row g-3 mt-3">
                //                 <div class="col-md-6">
                //                             <label class="form-label fw-bold">Assessment Date <span class="text-danger">*</span></label>
                //                             <input type="date" class="form-control" name="assessment_date" value="${v('assessment_date', new Date().toISOString().split('T')[0]).split(' ')[0] || new Date().toISOString().split('T')[0]}" required>
                //                         </div>
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Effectivity Year <span class="text-danger">*</span></label>
                //                             <input type="number" class="form-control" name="effectivity_year" value="${v('effectivity_year', new Date().getFullYear())}" min="2000" max="2030" required>
                //                         </div>
                //                     </div>

                //                     <div class="row g-3 mt-3">
                //                         <div class="col-md-6">
                //                             <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                //                     <select class="form-select" name="status" required>
                //                                 <option value="">Select Status</option>
                //                                 ${['draft', 'pending_approval', 'approved', 'rejected', 'revised'].map(s => `<option value="${s}" ${v('status', 'draft') === s ? 'selected' : ''}>${s.replace('_', ' ').replace(/\\b\\w/g, c => c.toUpperCase())}</option>`).join('')}
                //                     </select>
                //                 </div>
                //                         <div class="col-md-6">
                //                             <label class="form-label">Next Reassessment Date</label>
                //                             <input type="date" class="form-control" name="next_reassessment_date" value="${v('next_reassessment_date', '').split(' ')[0] || ''}">
                //                         </div>
                //                     </div>

                //                     <div class="row g-3 mt-3">
                //                 <div class="col-12">
                //                             <label class="form-label fw-bold">Assessor Notes</label>
                //                             <textarea class="form-control" name="assessor_notes" rows="4" placeholder="Enter detailed notes about the assessment...">${v('assessor_notes', '')}</textarea>
                //                         </div>
                //                     </div>

                //                     <div class="row g-3 mt-3">
                //                         <div class="col-12">
                //                             <div class="alert alert-warning">
                //                                 <i class="fas fa-exclamation-triangle me-2"></i>
                //                                 <strong>Important:</strong> All fields marked with <span class="text-danger">*</span> are required.
                //                                 Review all information before saving.
                //                             </div>
                //                 </div>
                //             </div>
                //         </form>
                //             </div>
                //         </div>
                //     `;
                // }

                // function collectAssessmentPayload() {
                //     // Collect data from both forms
                //     const valuesForm = document.getElementById('assessmentForm');
                //     const detailsForm = document.getElementById('assessmentDetailsForm');

                //     const payload = {};

                //     // Collect from values form (Market Values tab)
                //     if (valuesForm) {
                //         const fd1 = new FormData(valuesForm);
                //         fd1.forEach((val, key) => payload[key] = val);
                //     }

                //     // Collect from details form (Assessment Details tab)
                //     if (detailsForm) {
                //         const fd2 = new FormData(detailsForm);
                //         fd2.forEach((val, key) => payload[key] = val);
                //     }

                //     // Coerce numeric fields and provide defaults for empty values
                //     ['market_value', 'land_value', 'improvement_value', 'effectivity_year', 'assessment_level'].forEach(k => {
                //         if (payload[k] !== '' && payload[k] !== undefined && payload[k] !== null) {
                //             payload[k] = Number(payload[k]);
                //         } else {
                //             // Provide default values for required numeric fields
                //             if (k === 'effectivity_year') {
                //                 payload[k] = new Date().getFullYear();
                //             } else if (k === 'assessment_level') {
                //                 payload[k] = 80; // Default assessment level
                //             } else {
                //                 payload[k] = 0;
                //             }
                //         }
                //     });

                //     // Ensure assessment_date has a default if empty
                //     if (!payload.assessment_date || payload.assessment_date === '') {
                //         payload.assessment_date = new Date().toISOString().split('T')[0];
                //     }

                //     // Calculate assessed_value if not provided
                //     if (payload.market_value && payload.assessment_level) {
                //         payload.assessed_value = (payload.market_value * payload.assessment_level) / 100;
                //     }

                //     // Calculate total_value
                //     if (payload.land_value && payload.improvement_value) {
                //         payload.total_value = Number(payload.land_value) + Number(payload.improvement_value);
                //     }

                //     return payload;
                // }
                // function saveAssessment() {
                //     const payload = collectAssessmentPayload();
                //     if (!payload.property_id) return showNotification('Missing property id', 'error');

                //     const latest = (currentAssessmentData?.assessments || [])[0] || {};
                //     const isUpdate = !!payload.assessment_id;
                //     const url = isUpdate
                //         ? `<?= base_url('assessor/assessment') ?>/${payload.assessment_id}/update`
                //         : `<?= base_url('assessor/property') ?>/${payload.property_id}/assess`;

                //     // Remove ids from body except property_id for create
                //     const body = { ...payload };
                //     delete body.assessment_id;

                //     // UI state
                //     const btn = document.getElementById('saveAssessmentBtn');
                //     const original = btn ? btn.innerHTML : '';
                //     if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...'; }

                //     fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body) })
                //         .then(response => {
                //             console.log('Assessment save response status:', response.status);
                //             if (!response.ok) {
                //                 throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                //             }
                //             return response.json();
                //         })
                //         .then(res => {
                //             console.log('Assessment save result:', res);
                //             if (!res.success) {
                //                 showNotification(res.message || 'Failed to save', 'error');
                //                 return;
                //             }
                //             showNotification('Assessment saved', 'success');
                //             // Close modal and refresh grid
                //             try { bootstrap.Modal.getInstance(document.getElementById('assessmentModal')).hide(); } catch (_) { }
                //             loadAssessmentProperties();
                //         })
                //         .catch(error => {
                //             console.error('Assessment save error:', error);
                //             let errorMessage = 'Failed to save assessment';

                //             if (error.message.includes('500')) {
                //                 errorMessage = 'Server error occurred. This might be due to duplicate data. Please contact administrator.';
                //             } else if (error.message.includes('404')) {
                //                 errorMessage = 'Assessment not found. It may have been deleted.';
                //             } else if (error.message.includes('403')) {
                //                 errorMessage = 'Access denied. You may not have permission to save this assessment.';
                //             } else if (error.message.includes('400')) {
                //                 errorMessage = 'Invalid data provided. Please check your input.';
                //             }

                //             showNotification(errorMessage, 'error');
                //         })
                //         .finally(() => { if (btn) { btn.disabled = false; btn.innerHTML = original; } });
                // }

                // function approveAssessment() {
                //     const latest = (currentAssessmentData?.assessments || [])[0];
                //     if (!latest || !latest.id) { showNotification('No draft/pending assessment to approve', 'warning'); return; }

                //     const btn = document.getElementById('approveAssessmentBtn');
                //     const original = btn ? btn.innerHTML : '';
                //     if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Approving...'; }

                //     fetch(`<?= base_url('assessor/assessment') ?>/${latest.id}/approve`, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' }, body: JSON.stringify({}) })
                //         .then(response => {
                //             console.log('Assessment approve response status:', response.status);
                //             if (!response.ok) {
                //                 throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                //             }
                //             return response.json();
                //         })
                //         .then(res => {
                //             console.log('Assessment approve result:', res);
                //             if (!res.success) {
                //                 showNotification(res.message || 'Failed to approve', 'error');
                //                 return;
                //             }
                //             showNotification('Assessment approved', 'success');
                //             try { bootstrap.Modal.getInstance(document.getElementById('assessmentModal')).hide(); } catch (_) { }
                //             loadAssessmentProperties();
                //         })
                //         .catch(error => {
                //             console.error('Assessment approve error:', error);
                //             let errorMessage = 'Failed to approve assessment';

                //             if (error.message.includes('500')) {
                //                 errorMessage = 'Server error occurred. This might be due to duplicate data. Please contact administrator.';
                //             } else if (error.message.includes('404')) {
                //                 errorMessage = 'Assessment not found. It may have been deleted.';
                //             } else if (error.message.includes('403')) {
                //                 errorMessage = 'Access denied. You may not have permission to approve this assessment.';
                //             } else if (error.message.includes('400')) {
                //                 errorMessage = 'Invalid data provided. Please check your input.';
                //             }

                //             showNotification(errorMessage, 'error');
                //         })
                //         .finally(() => {
                //             if (btn) {
                //                 btn.disabled = false; btn.innerHTML = original;
                //             }
                //         });
                // }

                // function viewPropertyDetails(propertyId) {
                //     const modalEl = document.getElementById('assessorPropertyViewModal');
                //     const modal = new bootstrap.Modal(modalEl);
                //     const body = document.getElementById('assessorPropertyViewBody');
                //     if (body) {
                //         body.innerHTML = `
                //             <div class="text-center py-5">
                //                 <div class="spinner-border" role="status"></div>
                //                 <div class="mt-2">Loading property...</div>
                //             </div>
                //         `;
                //     }
                //     modal.show();

                //     fetch(`<?= base_url('assessor/property') ?>/${propertyId}/assessment-form`, {
                //         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                //     })
                //         .then(r => r.json())
                //         .then(res => {
                //             if (!res.success) {
                //                 body.innerHTML = `<div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i>${res.message || 'Failed to load property'}</div>`;
                //                 return;
                //             }
                //             body.innerHTML = renderAssessorPropertyView(res.data);
                //         })
                //         .catch(() => {
                //             body.innerHTML = `<div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i>Failed to load property</div>`;
                //         });
                // }

                // function renderAssessorPropertyView(data) {
                //     const p = data.property || {};
                //     const images = data.images || [];
                //     const latestAssessment = (data.assessments || [])[0] || {};
                //     const assessmentHistory = data.assessments || [];

                //     return `
                //         <div class="property-view-container">
                //             <!-- Property Header -->
                //             <div class="property-header bg-primary text-white p-4 rounded-top">
                //                 <div class="row align-items-center">
                //                     <div class="col-md-8">
                //                         <h4 class="mb-2">
                //                             <i class="fas fa-home me-2"></i>${p.property_type || 'Property'} Assessment
                //                         </h4>
                //                         <p class="mb-1"><strong>Tax Declaration:</strong> ${p.tax_declaration_no || 'N/A'}</p>
                //                         <p class="mb-0"><strong>Owner:</strong> ${p.firstname || ''} ${p.lastname || ''}</p>
                //         </div>
                //                     <div class="col-md-4 text-end">
                //                         <span class="badge bg-${p.status === 'active' ? 'success' : p.status === 'under_review' ? 'warning' : 'secondary'} fs-6">
                //                             ${p.status || 'N/A'}
                //                         </span>
                //         </div>
                //                 </div>
                //             </div>

                //             <!-- Tab Navigation -->
                //             <ul class="nav nav-tabs" id="propertyViewTabs" role="tablist">
                //                 <li class="nav-item" role="presentation">
                //                     <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview-tab-pane" type="button" role="tab">
                //                         <i class="fas fa-eye me-2"></i>Overview
                //                         </button>
                //                 </li>
                //                 <li class="nav-item" role="presentation">
                //                     <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images-tab-pane" type="button" role="tab">
                //                         <i class="fas fa-images me-2"></i>Images (${images.length})
                //                         </button>
                //                 </li>
                //                 <li class="nav-item" role="presentation">
                //                     <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment-tab-pane" type="button" role="tab">
                //                         <i class="fas fa-balance-scale me-2"></i>Assessment History
                //                     </button>
                //                 </li>
                //             </ul>

                //             <!-- Tab Content -->
                //             <div class="tab-content p-4" id="propertyViewTabContent">
                //                 <!-- Overview Tab -->
                //                 <div class="tab-pane fade show active" id="overview-tab-pane" role="tabpanel">
                //                     <div class="row g-4">
                //                         <!-- Property Details -->
                //                         <div class="col-md-6">
                //                             <div class="card h-100">
                //                                 <div class="card-header bg-light">
                //                                     <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Property Details</h6>
                //                 </div>
                //                                 <div class="card-body">
                //                                     <div class="info-grid">
                //                                         <div class="info-group">
                //                                             <label>Property Type</label>
                //                                             <span>${p.property_type || 'N/A'}</span>
                //                 </div>
                //                                         <div class="info-group">
                //                                             <label>Classification</label>
                //                                             <span>${p.property_classification || 'N/A'}</span>
                //                     </div>
                //                                         <div class="info-group">
                //                                             <label>Unit/Block/Lot</label>
                //                                             <span>Unit ${p.unit_no || 'N/A'}, Block ${p.block_no || 'N/A'}, Lot ${p.lot_no || 'N/A'}</span>
                //                     </div>
                //                                         <div class="info-group">
                //                                             <label>Address</label>
                //                                             <span>${p.street || ''}, ${p.barangay || ''}, ${p.city_municipality || ''}, ${p.province || ''}</span>
                //                         </div>
                //                                         <div class="info-group">
                //                                             <label>Land Area</label>
                //                                             <span>${Number(p.land_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })} sq.m</span>
                //                         </div>
                //                                         <div class="info-group">
                //                                             <label>Floor Area</label>
                //                                             <span>${Number(p.floor_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })} sq.m</span>
                //                         </div>
                //                                         <div class="info-group">
                //                                             <label>Year Constructed</label>
                //                                             <span>${p.year_constructed || 'N/A'}</span>
                //                                         </div>
                //                                     </div>
                //                                 </div>
                //                             </div>
                //                         </div>

                //                         <!-- Current Values -->
                //                         <div class="col-md-6">
                //                             <div class="card h-100">
                //                                 <div class="card-header bg-light">
                //                                     <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Current Values</h6>
                //                                 </div>
                //                                 <div class="card-body">
                //                                     <div class="values-display">
                //                                         <div class="value-item">
                //                                             <span class="value-label">Market Value:</span>
                //                                             <span class="value-amount">₱${Number(p.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                //                                         </div>
                //                                         <div class="value-item">
                //                                             <span class="value-label">Land Value:</span>
                //                                             <span class="value-amount">₱${Number(p.land_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                //                                         </div>
                //                                         <div class="value-item">
                //                                             <span class="value-label">Improvement Value:</span>
                //                                             <span class="value-amount">₱${Number(p.improvement_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                //                                         </div>
                //                                         <div class="value-item">
                //                                             <span class="value-label">Total Value:</span>
                //                                             <span class="value-amount total">₱${Number((p.land_value || 0) + (p.improvement_value || 0)).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                //                                         </div>
                //                                     </div>
                //                                 </div>
                //                             </div>
                //                         </div>

                //                         <!-- Latest Assessment Status -->
                //                         <div class="col-12">
                //                             <div class="card">
                //                                 <div class="card-header bg-light">
                //                                     <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Latest Assessment Status</h6>
                //                                 </div>
                //                                 <div class="card-body">
                //                                     ${latestAssessment.id ? `
                //                                         <div class="assessment-status">
                //                                             <div class="row">
                //                                                 <div class="col-md-3">
                //                                                     <strong>Status:</strong>
                //                                                     <span class="badge bg-${getAssessmentStatusColor(latestAssessment.status)} ms-2">${latestAssessment.status || 'N/A'}</span>
                //                                                 </div>
                //                                                 <div class="col-md-3">
                //                                                     <strong>Type:</strong>
                //                                                     <span class="ms-2">${latestAssessment.assessment_type || 'N/A'}</span>
                //                                                 </div>
                //                                                 <div class="col-md-3">
                //                                                     <strong>Date:</strong>
                //                                                     <span class="ms-2">${latestAssessment.assessment_date || 'N/A'}</span>
                //                                                 </div>
                //                                                 <div class="col-md-3">
                //                                                     <strong>Method:</strong>
                //                                                     <span class="ms-2">${latestAssessment.assessment_method || 'N/A'}</span>
                //                                                 </div>
                //                                             </div>
                //                                         </div>
                //                                     ` : `
                //                                         <div class="text-center text-muted py-3">
                //                                             <i class="fas fa-info-circle fa-2x mb-2"></i>
                //                                             <p>No assessment has been created yet for this property.</p>
                //                                         </div>
                //                                     `}
                //                                 </div>
                //                             </div>
                //                         </div>
                //                     </div>
                //                 </div>

                //                 <!-- Images Tab -->
                //                 <div class="tab-pane fade" id="images-tab-pane" role="tabpanel">
                //                     ${images.length > 0 ? `
                //                         <div class="property-images-gallery">
                //                             <div class="row g-3">
                //                                 ${images.map((img, index) => `
                //                                     <div class="col-md-4 col-sm-6">
                //                                         <div class="image-card">
                //                                             <div class="image-container" onclick="viewImage('${img.image_path}', '${img.original_filename}')">
                //                                                 <img src="<?= base_url() ?>${img.image_path}" alt="${img.original_filename}" class="img-fluid">
                //                                                 <div class="image-overlay">
                //                                                     <i class="fas fa-search-plus"></i>
                //                                                 </div>
                //                                             </div>
                //                                             <div class="image-info">
                //                                                 <small class="text-muted">${img.original_filename}</small>
                //                                                 <span class="badge bg-${img.is_approved ? 'success' : 'warning'} ms-2">${img.is_approved ? 'Approved' : 'Pending'}</span>
                //                                             </div>
                //                                         </div>
                //                                     </div>
                //                                 `).join('')}
                //                             </div>
                //                         </div>
                //                     ` : `
                //                         <div class="text-center text-muted py-5">
                //                             <i class="fas fa-images fa-3x mb-3"></i>
                //                             <h5>No Images Available</h5>
                //                             <p>This property doesn't have any uploaded images yet.</p>
                //                         </div>
                //                     `}
                //                 </div>

                //                 <!-- Assessment History Tab -->
                //                 <div class="tab-pane fade" id="assessment-tab-pane" role="tabpanel">
                //                     ${assessmentHistory.length > 0 ? `
                //                         <div class="assessment-history">
                //                             <div class="table-responsive">
                //                                 <table class="table table-hover">
                //                                     <thead class="table-light">
                //                                         <tr>
                //                                             <th>Date</th>
                //                                             <th>Type</th>
                //                                             <th>Status</th>
                //                                             <th>Market Value</th>
                //                                             <th>Assessed Value</th>
                //                                             <th>Method</th>
                //                                             <th>Notes</th>
                //                                         </tr>
                //                                     </thead>
                //                                     <tbody>
                //                                         ${assessmentHistory.map(assessment => `
                //                                             <tr>
                //                                                 <td>${assessment.assessment_date || 'N/A'}</td>
                //                                                 <td>
                //                                                     <span class="badge bg-info">${assessment.assessment_type || 'N/A'}</span>
                //                                                 </td>
                //                                                 <td>
                //                                                     <span class="badge bg-${getAssessmentStatusColor(assessment.status)}">${assessment.status || 'N/A'}</span>
                //                                                 </td>
                //                                                 <td>₱${Number(assessment.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                //                                                 <td>₱${Number(assessment.assessed_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                //                                                 <td>${assessment.assessment_method || 'N/A'}</td>
                //                                                 <td>
                //                                                     <small class="text-muted">${assessment.assessor_notes || 'No notes'}</small>
                //                                                 </td>
                //                                             </tr>
                //                                         `).join('')}
                //                                     </tbody>
                //                                 </table>
                //                             </div>
                //                         </div>
                //                     ` : `
                //                         <div class="text-center text-muted py-5">
                //                             <i class="fas fa-history fa-3x mb-3"></i>
                //                             <h5>No Assessment History</h5>
                //                             <p>This property hasn't been assessed yet.</p>
                //                         </div>
                //                     `}
                //                 </div>
                //             </div>
                //         </div>
                //     `;
                // }

                // function getAssessmentStatusColor(status) {
                //     switch (status) {
                //         case 'draft': return 'secondary';
                //         case 'pending_approval': return 'warning';
                //         case 'approved': return 'success';
                //         case 'rejected': return 'danger';
                //         case 'revised': return 'info';
                //         default: return 'secondary';
                //     }
                // }

                // function viewImage(imagePath, filename) {
                //     // Create a lightbox modal for image viewing
                //     const modal = document.createElement('div');
                //     modal.className = 'modal fade';
                //     modal.id = 'imageLightboxModal';
                //     modal.innerHTML = `
                //         <div class="modal-dialog modal-lg modal-dialog-centered">
                //             <div class="modal-content">
                //                 <div class="modal-header">
                //                     <h5 class="modal-title">${filename}</h5>
                //                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                //                 </div>
                //                 <div class="modal-body text-center">
                //                     <img src="<?= base_url() ?>${imagePath}" alt="${filename}" class="img-fluid" style="max-height: 70vh;">
                //                 </div>
                //             </div>
                //         </div>
                //     `;

                //     document.body.appendChild(modal);
                //     const bsModal = new bootstrap.Modal(modal);
                //     bsModal.show();

                //     modal.addEventListener('hidden.bs.modal', function () {
                //         document.body.removeChild(modal);
                //     });
                // }
            </script>
            <!-- Property Assessments Section -->
            <?php include 'app/Views/section_2/assessments.php'; ?>
            <!-- Reports & Analytics Section -->
            <?php include 'app/Views/section_2/reports.php'; ?>
            <!-- Notifications Section -->
            <?php include 'app/Views/section_2/notifications.php'; ?>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('public/asset/js/debugbar-fix.js') ?>"></script>

    <script>
        // Global Loading Functions (consistent with other files)
        function showLoading(text = 'Loading...', subtext = '') {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                const loadingText = loadingOverlay.querySelector('.loading-text');
                const loadingSubtext = loadingOverlay.querySelector('.loading-subtext');

                if (loadingText) loadingText.textContent = text;
                if (loadingSubtext) {
                    loadingSubtext.textContent = subtext || '';
                    loadingSubtext.style.display = subtext ? 'block' : 'none';
                }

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

        // Assessor Tools Functions
        function openQuickAssessment() {
            showNotification('Quick Assessment tool will be available soon', 'info');
        }

        function openPropertySearch() {
            showNotification('Property Search tool will be available soon', 'info');
        }

        function openReportGenerator() {
            showNotification('Report Generator tool will be available soon', 'info');
        }

        function openDataExport() {
            showNotification('Data Export tool will be available soon', 'info');
        }

        function openBatchAssessment() {
            showNotification('Batch Assessment tool will be available soon', 'info');
        }

        function openAssessmentHistory() {
            showNotification('Assessment History tool will be available soon', 'info');
        }

        function openAssessmentSettings() {
            showNotification('Assessment Settings tool will be available soon', 'info');
        }

        function refreshTools() {
            showNotification('Tools refreshed successfully', 'success');
        }

        function openPropertyMapping() {
            showNotification('Property Mapping tool will be available soon', 'info');
        }

        function openLotPlotter() {
            $('#lotPlotterModal').modal('show');
            initializeLotPlotter();
        }

        // Lot Plotter Functions
        let lotMap, lotMarkers = [],
            lotPolygons = [],
            lotDrawingManager, currentDrawing = null;
        let markerCluster = null;

        function initializeLotPlotter() {
            // Check if required endpoints exist first
            checkRequiredEndpoints().then(() => {
                // Load properties data
                loadLotProperties();

                //  I nitialize Mapbox(you ' ll need to add your API key)
                setTimeout(() => {
                    initMapboxMap();
                }, 500);
            }).catch(error => {
                console.error('Required endpoints not available:', error);
                showNotification('Some features may not work properly. Please check server configuration.', 'warning');

                // Still try to initialize the map
                setTimeout(() => {
                    initMapboxMap();
                }, 500);
            });
        }

        function checkRequiredEndpoints() {
            const endpoints = [
                '<?= base_url('assessor/properties-for-mapping') ?>',
                '<?= base_url('assessor/search-properties') ?>'
            ];

            const checks = endpoints.map(endpoint =>
                fetch(endpoint, {
                    method: 'HEAD'
                })
                .then(response => ({
                    endpoint,
                    status: response.status,
                    ok: response.ok
                }))
                .catch(error => ({
                    endpoint,
                    status: 0,
                    ok: false,
                    error: error.message
                }))
            );

            return Promise.all(checks).then(results => {
                const failed = results.filter(r => !r.ok);
                if (failed.length > 0) {
                    console.warn('Some endpoints are not available:', failed);
                }
                return results;
            });
        }

        function initMapboxMap() {
            // Set Mapbox access token from environment variable
            mapboxgl.accessToken = '<?= getenv("MAPBOX_ACCESS_TOKEN") ?: "pk.eyJ1IjoiY29udmljdG9yIiwiYSI6ImNtYmlheWQ5ZDAza2UybHBvYmc1MGhkZ3MifQ.kPCgvbZrZGq302B5PdM7Sg" ?>';

            // Default center (Philippines)
            const defaultCenter = [120.9842, 14.5995]; // [lng, lat] for Mapbox

            // Clear the map container first
            const mapContainer = document.getElementById('mapboxMap');
            if (mapContainer) {
                mapContainer.innerHTML = '';
            }

            // Create map
            lotMap = new mapboxgl.Map({
                container: 'mapboxMap',
                style: '<?= getenv("MAPBOX_STYLE_URL") ?: "mapbox://styles/mapbox/streets-v11" ?>',
                center: defaultCenter,
                zoom: 12,
                attributionControl: true,
                customAttribution: '© Mapbox © OpenStreetMap'
            });

            // Add navigation controls
            lotMap.addControl(new mapboxgl.NavigationControl(), 'top-right');
            lotMap.addControl(new mapboxgl.FullscreenControl(), 'top-right');

            // Initialize drawing tools when map loads
            lotMap.on('load', () => {
                // Check if MapboxDraw is available
                if (typeof MapboxDraw !== 'undefined') {
                    // Add drawing controls
                    lotDrawingManager = new MapboxDraw({
                        displayControlsDefault: false,
                        controls: {
                            polygon: true,
                            point: true,
                            line: false,
                            trash: true
                        },
                        styles: getMapboxDrawStyles()
                    });

                    lotMap.addControl(lotDrawingManager, 'top-center');

                    // Handle drawing complete
                    lotMap.on('draw.create', handleMapboxDrawingComplete);
                    lotMap.on('draw.update', handleMapboxDrawingUpdate);
                    lotMap.on('draw.delete', handleMapboxDrawingDelete);
                } else {
                    console.warn('MapboxDraw plugin not loaded, drawing features disabled');
                    // Add a simple fallback drawing control
                    addSimpleDrawingControls();
                }

                // Initialize marker clustering
                initializeMapboxMarkerClustering();

                // Load existing properties on map
                plotExistingLots();
            });
        }

        function loadLotProperties() {
            // Fetch properties from the database
            fetch('<?= base_url('assessor/properties-for-mapping') ?>')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        renderLotPropertiesTable(data.properties);
                        plotExistingLots(data.properties);
                    } else {
                        console.warn('Properties loaded but success is false:', data);
                        showNotification(data.message || 'Failed to load properties', 'warning');
                    }
                })
                .catch(error => {
                    console.error('Error loading properties:', error);
                    showNotification('Failed to load properties. Please check if the endpoint exists.', 'error');
                });
        }

        function renderLotPropertiesTable(properties) {
            const tbody = document.getElementById('lotPropertiesTable');
            tbody.innerHTML = '';

            properties.forEach(property => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><strong>${property.title_number || 'N/A'}</strong></td>
                    <td>Lot ${property.lot_no || 'N/A'}, Block ${property.block_no || 'N/A'}</td>
                    <td><span class="badge bg-${getPropertyTypeColor(property.property_type)}">${property.property_type}</span></td>
                    <td>${property.full_address || 'N/A'}</td>
                    <td>${property.land_area ? property.land_area + ' sqm' : 'N/A'}</td>
                    <td><span class="badge bg-${getStatusColor(property.status)}">${property.status}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewLotOnMap(${property.id})">
                            <i class="fas fa-map-marker-alt"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-info" onclick="editLotDetails(${property.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function plotExistingLots(properties) {
            if (!lotMap || !properties) return;

            // Clear existing markers and polygons
            lotMarkers.forEach(marker => lotMap.removeLayer(marker));
            lotPolygons.forEach(polygon => lotMap.removeLayer(polygon));
            lotMarkers = [];
            lotPolygons = [];

            properties.forEach(property => {
                if (property.boundaries_north && property.boundaries_south &&
                    property.boundaries_east && property.boundaries_west) {
                    // Create polygon from boundaries
                    const polygon = createLotPolygon(property);
                    lotPolygons.push(polygon);
                } else if (property.full_address) {
                    // Geocode address and create marker
                    geocodeAddress(property.full_address, property);
                }
            });
        }

        function createLotPolygon(property) {
            // Create a simple rectangular polygon from boundaries
            // In a real implementation, you'd use actual coordinates
            const center = [120.9842, 14.5995]; // [lng, lat] for Mapbox
            const size = 0.001; // Small offset for demo

            // Create polygon coordinates for Mapbox
            const coordinates = [
                [
                    [center[0] - size, center[1] - size],
                    [center[0] - size, center[1] + size],
                    [center[0] + size, center[1] + size],
                    [center[0] + size, center[1] - size],
                    [center[0] - size, center[1] - size] // Close the polygon
                ]
            ];

            // Add polygon source to map
            const sourceId = `polygon-${property.id || Date.now()}`;
            lotMap.addSource(sourceId, {
                type: 'geojson',
                data: {
                    type: 'Feature',
                    geometry: {
                        type: 'Polygon',
                        coordinates: coordinates
                    },
                    properties: property
                }
            });

            // Add polygon layer
            lotMap.addLayer({
                id: sourceId,
                type: 'fill',
                source: sourceId,
                paint: {
                    'fill-color': getPropertyTypeColor(property.property_type),
                    'fill-opacity': 0.35
                }
            });

            // Add polygon outline layer
            lotMap.addLayer({
                id: `${sourceId}-outline`,
                type: 'line',
                source: sourceId,
                paint: {
                    'line-color': getPropertyTypeColor(property.property_type),
                    'line-width': 1,
                    'line-opacity': 0.8
                }
            });

            // Add click event
            lotMap.on('click', sourceId, () => {
                showLotInfoWindow(property, center);
            });

            return sourceId;
        }

        function showLotInfoWindow(property, position) {
            // Create popup content
            const popupContent = `
                <div class="lot-info-window">
                    <h6><strong>${property.title_number || 'N/A'}</strong></h6>
                    <p><strong>Lot:</strong> ${property.lot_no || 'N/A'}</p>
                    <p><strong>Block:</strong> ${property.block_no || 'N/A'}</p>
                    <p><strong>Type:</strong> ${property.property_type}</p>
                    <p><strong>Address:</strong> ${property.full_address || 'N/A'}</p>
                    <p><strong>Land Area:</strong> ${property.land_area ? property.land_area + ' sqm' : 'N/A'}</p>
                    <p><strong>Status:</strong> ${property.status}</p>
                </div>
            `;

            // Create and show popup
            const popup = new mapboxgl.Popup({
                    closeButton: true
                })
                .setLngLat(position)
                .setHTML(popupContent)
                .addTo(lotMap);
        }

        function addSimpleDrawingControls() {
            // Create a simple drawing control panel
            const controlPanel = document.createElement('div');
            controlPanel.className = 'mapboxgl-ctrl mapboxgl-ctrl-group';
            controlPanel.style.position = 'absolute';
            controlPanel.style.top = '10px';
            controlPanel.style.left = '50%';
            controlPanel.style.transform = 'translateX(-50%)';
            controlPanel.style.zIndex = '1000';
            controlPanel.style.background = 'white';
            controlPanel.style.border = '1px solid #ccc';
            controlPanel.style.borderRadius = '4px';
            controlPanel.style.padding = '5px';
            controlPanel.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';

            controlPanel.innerHTML = `
                <button class="btn btn-sm btn-outline-primary me-1" onclick="enableSimpleDrawing('polygon')" title="Draw Polygon">
                    <i class="fas fa-draw-polygon"></i>
                </button>
                <button class="btn btn-sm btn-outline-success me-1" onclick="enableSimpleDrawing('point')" title="Add Point">
                    <i class="fas fa-map-marker-alt"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="clearSimpleDrawing()" title="Clear All">
                    <i class="fas fa-trash"></i>
                </button>
            `;

            // Add to map container
            const mapContainer = document.getElementById('mapboxMap');
            if (mapContainer) {
                mapContainer.appendChild(controlPanel);
            }
        }

        function enableSimpleDrawing(mode) {
            console.log(`Simple drawing mode: ${mode}`);
            showNotification(`Simple ${mode} drawing enabled. Click on the map to add ${mode === 'polygon' ? 'polygon points' : 'markers'}.`, 'info');
        }

        function clearSimpleDrawing() {
            console.log('Clearing simple drawings');
            showNotification('Simple drawings cleared', 'info');
        }

        function calculateSimpleArea(coordinates) {
            // Simple shoelace formula for polygon area
            let area = 0;
            const n = coordinates.length;

            for (let i = 0; i < n; i++) {
                const j = (i + 1) % n;
                area += coordinates[i][0] * coordinates[j][1];
                area -= coordinates[j][0] * coordinates[i][1];
            }

            // Convert to square meters (approximate)
            return Math.abs(area) * 111320 * 111320; // 1 degree ≈ 111.32 km
        }

        function geocodeAddress(address, property) {
            // Use Mapbox Geocoding API
            const accessToken = '<?= getenv("MAPBOX_ACCESS_TOKEN") ?: "your_mapbox_access_token_here" ?>';
            const url = `https://api.mapbox.com/geocoding/v5/mapbox.places/${encodeURIComponent(address)}.json?access_token=${accessToken}&country=PH`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.features && data.features.length > 0) {
                        const location = data.features[0].center; // [lng, lat]
                        createLotMarker(location, property);
                    }
                })
                .catch(error => {
                    console.error('Geocoding error:', error);
                });
        }

        function createLotMarker(position, property) {
            // Create marker element
            const el = document.createElement('div');
            el.className = 'lot-marker';
            el.style.width = '32px';
            el.style.height = '32px';
            el.style.borderRadius = '50%';
            el.style.backgroundColor = getPropertyTypeColor(property.property_type);
            el.style.border = '3px solid white';
            el.style.boxShadow = '0 2px 8px rgba(0,0,0,0.3)';
            el.style.cursor = 'pointer';
            el.title = property.title_number || property.lot_no;

            // Add marker to map
            const marker = new mapboxgl.Marker(el)
                .setLngLat(position)
                .addTo(lotMap);

            // Add click event
            marker.getElement().addEventListener('click', () => {
                showLotInfoWindow(property, position);
            });

            lotMarkers.push(marker);
            return marker;
        }

        function searchLots() {
            const searchTerm = document.getElementById('lotSearchInput').value;
            if (!searchTerm.trim()) {
                loadLotProperties();
                return;
            }

            // Filter properties based on search term
            fetch(`<?= base_url('assessor/search-properties') ?>?q=${encodeURIComponent(searchTerm)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        renderLotPropertiesTable(data.properties);
                        plotExistingLots(data.properties);
                    } else {
                        console.warn('Search completed but success is false:', data);
                        showNotification(data.message || 'Search completed with no results', 'info');
                    }
                })
                .catch(error => {
                    console.error('Error searching properties:', error);
                    showNotification('Search failed. Please check if the endpoint exists.', 'error');
                });
        }

        function toggleLotView(viewType) {
            if (viewType === 'map') {
                document.getElementById('map-tab').click();
            } else {
                document.getElementById('properties-tab').click();
            }
        }

        function exportLotData() {
            // Export lot data to CSV/Excel
            showNotification('Export functionality will be available soon', 'info');
        }

        function saveLotPlotterSettings() {
            // Save user preferences
            showNotification('Settings saved successfully', 'success');
        }

        function viewLotOnMap(propertyId) {
            // Switch to map view and highlight the property
            document.getElementById('map-tab').click();
            // You can implement property highlighting here
        }

        function editLotDetails(propertyId) {
            // Open edit modal for lot details
            showNotification('Edit functionality will be available soon', 'info');
        }

        // Utility functions
        function getPropertyTypeColor(propertyType) {
            const colors = {
                'residential': 'primary',
                'commercial': 'success',
                'industrial': 'warning',
                'agricultural': 'info',
                'institutional': 'secondary',
                'other': 'dark'
            };
            return colors[propertyType] || 'dark';
        }

        function getStatusColor(status) {
            const colors = {
                'active': 'success',
                'inactive': 'secondary',
                'disputed': 'warning',
                'under_review': 'info'
            };
            return colors[status] || 'secondary';
        }

        function getPropertyTypeIcon(propertyType) {
            // Return appropriate icon for property type
            return 'http://maps.google.com/mapfiles/ms/icons/red-dot.png';
        }

        function getPropertyTypeColor(propertyType) {
            const colors = {
                'residential': '#3b82f6', // Blue
                'commercial': '#10b981', // Green
                'industrial': '#f59e0b', // Yellow
                'agricultural': '#06b6d4', // Cyan
                'institutional': '#8b5cf6', // Purple
                'other': '#ef4444' // Red
            };
            return colors[propertyType] || colors['other'];
        }

        function getStatusColor(status) {
            const colors = {
                'active': 'success',
                'inactive': 'secondary',
                'disputed': 'warning',
                'under_review': 'info',
                'pending': 'warning',
                'completed': 'success',
                'cancelled': 'danger'
            };
            return colors[status] || 'secondary';
        }

        function getMapboxDrawStyles() {
            // Custom drawing styles for Mapbox
            return [
                // Active (being drawn) polygon
                {
                    "id": "gl-draw-polygon-fill-active",
                    "type": "fill",
                    "filter": ["all", ["==", "active", "true"],
                        ["==", "$type", "Polygon"]
                    ],
                    "paint": {
                        "fill-color": "#3b82f6",
                        "fill-outline-color": "#3b82f6",
                        "fill-opacity": 0.3
                    }
                },
                // Active polygon outline
                {
                    "id": "gl-draw-polygon-stroke-active",
                    "type": "line",
                    "filter": ["all", ["==", "active", "true"],
                        ["==", "$type", "Polygon"]
                    ],
                    "layout": {
                        "line-cap": "round",
                        "line-join": "round"
                    },
                    "paint": {
                        "line-color": "#3b82f6",
                        "line-dasharray": [0.2, 2],
                        "line-width": 1
                    }
                },
                // Inactive polygon
                {
                    "id": "gl-draw-polygon-fill-inactive",
                    "type": "fill",
                    "filter": ["all", ["==", "active", "false"],
                        ["==", "$type", "Polygon"]
                    ],
                    "paint": {
                        "fill-color": "#3b82f6",
                        "fill-outline-color": "#3b82f6",
                        "fill-opacity": 0.2
                    }
                },
                // Inactive polygon outline
                {
                    "id": "gl-draw-polygon-stroke-inactive",
                    "type": "line",
                    "filter": ["all", ["==", "active", "false"],
                        ["==", "$type", "Polygon"]
                    ],
                    "layout": {
                        "line-cap": "round",
                        "line-join": "round"
                    },
                    "paint": {
                        "line-color": "#3b82f6",
                        "line-width": 1
                    }
                },
                // Point markers
                {
                    "id": "gl-draw-point-active",
                    "type": "circle",
                    "filter": ["all", ["==", "active", "true"],
                        ["==", "$type", "Point"]
                    ],
                    "paint": {
                        "circle-radius": 6,
                        "circle-color": "#3b82f6",
                        "circle-stroke-color": "#ffffff",
                        "circle-stroke-width": 2
                    }
                }
            ];
        }

        // Advanced Lot Plotter Functions
        function initializeMapboxMarkerClustering() {
            // Mapbox has built-in clustering support
            // We'll implement custom clustering if needed
            console.log('Mapbox marker clustering initialized');
        }

        function handleMapboxDrawingComplete(event) {
            const feature = event.features[0];
            currentDrawing = feature;

            if (feature.geometry.type === 'Polygon') {
                const coordinates = feature.geometry.coordinates[0];
                const coordString = coordinates.map(coord => `${coord[1]},${coord[0]}`).join(';');
                document.getElementById('plotCoordinates').value = coordString;

                // Calculate area using Turf.js or fallback
                let area = 0;
                if (typeof turf !== 'undefined' && turf.area) {
                    area = turf.area(feature);
                } else {
                    // Simple fallback area calculation for polygon
                    console.warn('Turf.js not available, using fallback area calculation');
                    area = calculateSimpleArea(feature.geometry.coordinates[0]);
                }
                document.getElementById('plotLandArea').value = Math.round(area);

                showNotification('Polygon drawn! Coordinates and area updated.', 'success');
            } else if (feature.geometry.type === 'Point') {
                const position = feature.geometry.coordinates;
                document.getElementById('plotCoordinates').value = `${position[1]},${position[0]}`;

                // Try to get address from coordinates
                geocodeMapboxLatLng([position[1], position[0]]);
            }
        }

        function handleMapboxDrawingUpdate(event) {
            if (event.features && event.features.length > 0) {
                const feature = event.features[0];
                if (feature.geometry.type === 'Polygon') {
                    const coordinates = feature.geometry.coordinates[0];
                    const coordString = coordinates.map(coord => `${coord[1]},${coord[0]}`).join(';');
                    document.getElementById('plotCoordinates').value = coordString;

                    // Recalculate area
                    let area = 0;
                    if (typeof turf !== 'undefined' && turf.area) {
                        area = turf.area(feature);
                    } else {
                        area = calculateSimpleArea(feature.geometry.coordinates[0]);
                    }
                    document.getElementById('plotLandArea').value = Math.round(area);
                }
            }
        }

        function handleMapboxDrawingDelete(event) {
            currentDrawing = null;
            document.getElementById('plotCoordinates').value = '';
            document.getElementById('plotLandArea').value = '';
        }

        function geocodeMapboxLatLng(position) {
            // Use Mapbox Geocoding API
            const [lng, lat] = position;
            const accessToken = '<?= getenv("MAPBOX_ACCESS_TOKEN") ?: "your_mapbox_access_token_here" ?>';
            const url = `https://api.mapbox.com/geocoding/v5/mapbox.places/${lng},${lat}.json?access_token=${accessToken}&types=address`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.features && data.features.length > 0) {
                        document.getElementById('plotAddress').value = data.features[0].place_name;
                    }
                })
                .catch(error => {
                    console.error('Geocoding error:', error);
                });
        }

        function enableDrawingMode(mode) {
            if (!lotDrawingManager) return;

            // Clear current drawing
            clearDrawing();

            switch (mode) {
                case 'polygon':
                    lotDrawingManager.changeMode('draw_polygon');
                    break;
                case 'marker':
                    lotDrawingManager.changeMode('draw_point');
                    break;
                default:
                    lotDrawingManager.changeMode('simple_select');
            }
        }

        function clearDrawing() {
            if (currentDrawing) {
                lotDrawingManager.remove(currentDrawing);
                currentDrawing = null;
            }
            // Clear all drawings
            lotDrawingManager.deleteAll();

            // Clear form fields
            document.getElementById('plotCoordinates').value = '';
            document.getElementById('plotLandArea').value = '';
        }

        function clearPlottingForm() {
            document.getElementById('lotPlottingForm').reset();
            clearDrawing();
            showNotification('Form cleared', 'info');
        }

        function parseCoordinates(coordString) {
            if (!coordString.trim()) return null;

            try {
                const coords = coordString.split(';').map(coord => {
                    const [lat, lng] = coord.trim().split(',').map(parseFloat);
                    return {
                        lat,
                        lng
                    };
                });

                // Validate coordinates
                for (let coord of coords) {
                    if (isNaN(coord.lat) || isNaN(coord.lng) ||
                        coord.lat < -90 || coord.lat > 90 ||
                        coord.lng < -180 || coord.lng > 180) {
                        throw new Error('Invalid coordinate range');
                    }
                }

                return coords;
            } catch (error) {
                showNotification('Invalid coordinate format. Use: lat,lng;lat,lng;...', 'error');
                return null;
            }
        }

        function exportLotData() {
            // Get all property data
            fetch('<?= base_url('assessor/properties-for-mapping') ?>')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        exportToCSV(data.properties);
                    } else {
                        console.warn('Export failed - success is false:', data);
                        showNotification(data.message || 'Export failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Export error:', error);
                    showNotification('Export failed. Please check if the endpoint exists.', 'error');
                });
        }

        function exportToCSV(properties) {
            const headers = ['Title Number', 'Lot No', 'Block No', 'Property Type', 'Address', 'Land Area', 'Status', 'Owner', 'Coordinates'];
            const csvContent = [
                headers.join(','),
                ...properties.map(prop => [
                    `"${prop.title_number || ''}"`,
                    `"${prop.lot_no || ''}"`,
                    `"${prop.block_no || ''}"`,
                    `"${prop.property_type || ''}"`,
                    `"${prop.full_address || ''}"`,
                    `"${prop.land_area || ''}"`,
                    `"${prop.status || ''}"`,
                    `"${prop.owner_name || ''}"`,
                    `"${prop.coordinates || ''}"`
                ].join(','))
            ].join('\n');

            const blob = new Blob([csvContent], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `property_lots_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            showNotification('Data exported successfully', 'success');
        }

        // Enhanced form submission
        document.addEventListener('DOMContentLoaded', function() {
            const lotForm = document.getElementById('lotPlottingForm');
            if (lotForm) {
                lotForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitLotPlotting();
                });
            }
        });

        function submitLotPlotting() {
            const formData = {
                title_number: document.getElementById('plotTitleNumber').value,
                lot_number: document.getElementById('plotLotNumber').value,
                block_number: document.getElementById('plotBlockNumber').value,
                property_type: document.getElementById('plotPropertyType').value,
                coordinates: document.getElementById('plotCoordinates').value,
                land_area: document.getElementById('plotLandArea').value,
                address: document.getElementById('plotAddress').value
            };

            // Validation
            if (!formData.title_number || !formData.lot_number || !formData.block_number || !formData.property_type) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }

            // Validate coordinates if provided
            if (formData.coordinates && !parseCoordinates(formData.coordinates)) {
                return; // parseCoordinates will show error message
            }

            showLoading('Saving lot...');

            fetch('/assessor/save-lot-plotting', {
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
                        showNotification('Lot saved successfully!', 'success');
                        clearPlottingForm();
                        // Refresh property list and map
                        loadLotProperties();
                    } else {
                        showNotification(data.message || 'Failed to save lot', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showNotification('Failed to save lot', 'error');
                });
        }

        // Filter Functions
        function toggleFilters() {
            const filterPanel = document.getElementById('filterPanel');
            if (filterPanel.style.display === 'none') {
                filterPanel.style.display = 'block';
                showNotification('Filter panel opened', 'info');
            } else {
                filterPanel.style.display = 'none';
            }
        }

        function applyFilters() {
            const filters = {
                property_type: document.getElementById('filterPropertyType').value,
                status: document.getElementById('filterStatus').value,
                area_min: document.getElementById('filterAreaMin').value,
                area_max: document.getElementById('filterAreaMax').value
            };

            // Build query string
            const queryParams = new URLSearchParams();
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    queryParams.append(key, filters[key]);
                }
            });

            showLoading('Applying filters...');

            fetch(`<?= base_url('assessor/properties-for-mapping') ?>?${queryParams.toString()}`)
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        renderLotPropertiesTable(data.properties);
                        plotExistingLots(data.properties);
                        showNotification(`Found ${data.properties.length} properties`, 'success');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Filter error:', error);
                    showNotification('Filter failed', 'error');
                });
        }

        function clearFilters() {
            document.getElementById('filterPropertyType').value = '';
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterAreaMin').value = '';
            document.getElementById('filterAreaMax').value = '';
            document.getElementById('lotSearchInput').value = '';

            // Reload all properties
            loadLotProperties();
            showNotification('Filters cleared', 'info');
        }

        function openDocumentManager() {
            showNotification('Document Manager tool will be available soon', 'info');
        }

        function openAnalyticsDashboard() {
            showNotification('Analytics Dashboard tool will be available soon', 'info');
        }
    </script>

    <!-- Image lightbox for image documents -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <style>
        /* Grid View Enhancements */
        #assessmentGrid .card.hover-shadow {
            transition: all 0.3s ease;
            border: 1px solid #e6e8ec;
        }

        #assessmentGrid .card.hover-shadow:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12) !important;
            border-color: #3b82f6;
        }

        #assessmentGrid .property-image-display img {
            transition: transform 0.3s ease;
        }

        #assessmentGrid .card:hover .property-image-display img {
            transform: scale(1.05);
        }

        #assessmentGrid .carousel-control-prev,
        #assessmentGrid .carousel-control-next {
            width: 30px;
            height: 30px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        #assessmentGrid .card:hover .carousel-control-prev,
        #assessmentGrid .card:hover .carousel-control-next {
            opacity: 1;
        }

        #assessmentGrid .carousel-control-prev {
            left: 10px;
        }

        #assessmentGrid .carousel-control-next {
            right: 10px;
        }

        #assessmentGrid .image-counter {
            background: rgba(0, 0, 0, 0.7);
            border-radius: 12px;
            padding: 4px 8px;
        }

        #assessmentGrid .property-location,
        #assessmentGrid .property-owner,
        #assessmentGrid .property-details,
        #assessmentGrid .property-values {
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
            background: rgba(248, 250, 252, 0.5);
            border: 1px solid rgba(226, 232, 240, 0.5);
        }

        #assessmentGrid .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        #assessmentGrid .btn-outline-info:hover {
            background: #0ea5e9;
            border-color: #0ea5e9;
            transform: translateY(-1px);
        }

        #assessmentGrid .btn-primary:hover {
            background: #2563eb;
            border-color: #2563eb;
            transform: translateY(-1px);
        }

        /* Lot Plotter Styles */
        .legend-marker {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
        }

        .legend-marker.residential {
            background-color: #3b82f6;
        }

        .legend-marker.commercial {
            background-color: #10b981;
        }

        .legend-marker.agricultural {
            background-color: #06b6d4;
        }

        .legend-marker.industrial {
            background-color: #f59e0b;
        }

        .legend-marker.institutional {
            background-color: #6b7280;
        }

        .lot-info-window {
            padding: 10px;
            max-width: 300px;
        }

        .lot-info-window h6 {
            color: #1f2937;
            margin-bottom: 10px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 5px;
        }

        .lot-info-window p {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .lot-info-window strong {
            color: #374151;
        }

        #lotPlotterModal .modal-xl {
            max-width: 95%;
        }

        #mapboxMap {
            border: 2px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        #mapboxMap:empty::before {
            content: 'Loading Map...';
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #6c757d;
            font-style: italic;
        }

        .lot-marker {
            transition: all 0.3s ease;
        }

        .lot-marker:hover {
            transform: scale(1.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .lot-info-window {
            padding: 10px;
            max-width: 300px;
        }

        .lot-info-window h6 {
            color: #1f2937;
            margin-bottom: 10px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 5px;
        }

        .lot-info-window p {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .lot-info-window strong {
            color: #374151;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            color: #6b7280;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: #3b82f6;
            border-bottom-color: #3b82f6;
            background: none;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #374151;
        }
    </style>

    <!-- Bulk Status Update Modal -->
    <div class="modal fade" id="bulkStatusUpdateModal" tabindex="-1" aria-labelledby="bulkStatusUpdateModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkStatusUpdateModalLabel">
                        <i class="fas fa-edit me-2"></i>Bulk Status Update
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Selected Transactions:</strong> <span id="bulkStatusSelectedCount">0</span>
                        transaction(s)
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulkStatusSelect" class="form-label">New Status</label>
                                <select class="form-select" id="bulkStatusSelect" required>
                                    <option value="">Select new status</option>
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="approved">Approved</option>
                                    <option value="completed">Completed</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="on_hold">On Hold</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulkPrioritySelect" class="form-label">Priority (Optional)</label>
                                <select class="form-select" id="bulkPrioritySelect">
                                    <option value="">Keep current priority</option>
                                    <option value="low">Low</option>
                                    <option value="normal">Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bulkStatusRemarks" class="form-label">Remarks (Optional)</label>
                        <textarea class="form-control" id="bulkStatusRemarks" rows="3"
                            placeholder="Enter any additional notes or remarks for this status update"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Selected Transaction Details</label>
                        <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Owner</th>
                                        <th>Current Status</th>
                                        <th>Current Priority</th>
                                    </tr>
                                </thead>
                                <tbody id="bulkStatusTransactionList">
                                    <!-- Transaction details will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Note:</strong> This action will update the status and priority of all selected
                        transactions.
                        The change will be logged and cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="bulkStatusUpdateBtn"
                        onclick="executeBulkStatusUpdate()">
                        <i class="fas fa-save me-1"></i>Update Status
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Lot Plotter Modal -->
    <div class="modal fade" id="lotPlotterModal" tabindex="-1" aria-labelledby="lotPlotterModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lotPlotterModalLabel">
                        <i class="fas fa-map-marked-alt me-2 text-danger"></i>Lot Plotter - Property Mapping
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Toolbar -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="lotSearchInput"
                                    placeholder="Search properties by title, lot number, or address...">
                                <button class="btn btn-outline-primary" type="button" onclick="searchLots()">
                                    <i class="fas fa-search me-1"></i>Search
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleLotView('list')">
                                    <i class="fas fa-list me-1"></i>List View
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleLotView('map')">
                                    <i class="fas fa-map me-1"></i>Map View
                                </button>
                            </div>
                            <button class="btn btn-outline-info ms-2" onclick="toggleFilters()">
                                <i class="fas fa-filter me-1"></i>Filters
                            </button>
                            <button class="btn btn-success ms-2" onclick="exportLotData()">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>

                    <!-- Advanced Filters Panel -->
                    <div class="row mb-3" id="filterPanel" style="display: none;">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label">Property Type</label>
                                            <select class="form-select" id="filterPropertyType">
                                                <option value="">All Types</option>
                                                <option value="residential">Residential</option>
                                                <option value="commercial">Commercial</option>
                                                <option value="industrial">Industrial</option>
                                                <option value="agricultural">Agricultural</option>
                                                <option value="institutional">Institutional</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="filterStatus">
                                                <option value="">All Status</option>
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                                <option value="disputed">Disputed</option>
                                                <option value="under_review">Under Review</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Land Area Range (sqm)</label>
                                            <div class="row">
                                                <div class="col-6">
                                                    <input type="number" class="form-control" id="filterAreaMin"
                                                        placeholder="Min">
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" class="form-control" id="filterAreaMax"
                                                        placeholder="Max">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Actions</label>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-primary" onclick="applyFilters()">
                                                    <i class="fas fa-check me-1"></i>Apply
                                                </button>
                                                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                                    <i class="fas fa-times me-1"></i>Clear
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Tabs -->
                    <ul class="nav nav-tabs" id="lotPlotterTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="map-tab" data-bs-toggle="tab"
                                data-bs-target="#map-content" type="button" role="tab">
                                <i class="fas fa-map me-1"></i>Google Map
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="properties-tab" data-bs-toggle="tab"
                                data-bs-target="#properties-content" type="button" role="tab">
                                <i class="fas fa-list me-1"></i>Property List
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="plotting-tab" data-bs-toggle="tab"
                                data-bs-target="#plotting-content" type="button" role="tab">
                                <i class="fas fa-draw-polygon me-1"></i>Lot Plotting
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="lotPlotterTabContent">
                        <!-- Map Tab -->
                        <div class="tab-pane fade show active" id="map-content" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8">
                                    <div id="mapboxMap"
                                        style="height: 500px; width: 100%; border-radius: 8px; border: 1px solid #dee2e6;">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-info-circle me-1"></i>Map Legend</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker residential me-2"></div>
                                                <small>Residential</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker commercial me-2"></div>
                                                <small>Commercial</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker agricultural me-2"></div>
                                                <small>Agricultural</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker industrial me-2"></div>
                                                <small>Industrial</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker institutional me-2"></div>
                                                <small>Institutional</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Properties Tab -->
                        <div class="tab-pane fade" id="properties-content" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Title Number</th>
                                            <th>Lot/Block</th>
                                            <th>Property Type</th>
                                            <th>Address</th>
                                            <th>Land Area</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lotPropertiesTable">
                                        <!-- Properties will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Plotting Tab -->
                        <div class="tab-pane fade" id="plotting-content" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-draw-polygon me-1"></i>Plot New Lot</h6>
                                        </div>
                                        <div class="card-body">
                                            <form id="lotPlottingForm">
                                                <div class="mb-3">
                                                    <label class="form-label">Title Number</label>
                                                    <input type="text" class="form-control" id="plotTitleNumber"
                                                        placeholder="Enter title number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Lot Number</label>
                                                    <input type="text" class="form-control" id="plotLotNumber"
                                                        placeholder="Enter lot number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Block Number</label>
                                                    <input type="text" class="form-control" id="plotBlockNumber"
                                                        placeholder="Enter block number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Property Type</label>
                                                    <select class="form-select" id="plotPropertyType">
                                                        <option value="">Select property type</option>
                                                        <option value="residential">Residential</option>
                                                        <option value="commercial">Commercial</option>
                                                        <option value="industrial">Industrial</option>
                                                        <option value="agricultural">Agricultural</option>
                                                        <option value="institutional">Institutional</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Boundary Coordinates</label>
                                                    <textarea class="form-control" id="plotCoordinates" rows="3"
                                                        placeholder="Enter coordinates (lat,lng format) or draw on map"></textarea>
                                                    <small class="form-text text-muted">Format:
                                                        lat1,lng1;lat2,lng2;lat3,lng3 or draw on map</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Land Area (sqm)</label>
                                                    <input type="number" class="form-control" id="plotLandArea"
                                                        placeholder="Enter land area" step="0.01">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Address</label>
                                                    <input type="text" class="form-control" id="plotAddress"
                                                        placeholder="Enter property address">
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button type="submit" class="btn btn-primary w-100">
                                                            <i class="fas fa-save me-1"></i>Save Lot
                                                        </button>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <button type="button" class="btn btn-outline-secondary w-100"
                                                            onclick="clearPlottingForm()">
                                                            <i class="fas fa-times me-1"></i>Clear Form
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-map me-1"></i>Drawing Instructions</h6>
                                        </div>
                                        <div class="card-body">
                                            <ol class="mb-0">
                                                <li><strong>Drawing Mode:</strong> Use polygon tool to draw lot
                                                    boundaries</li>
                                                <li><strong>Manual Input:</strong> Enter coordinates in lat,lng format
                                                    separated by semicolons</li>
                                                <li><strong>Geocoding:</strong> Enter address to auto-locate property
                                                </li>
                                                <li><strong>Validation:</strong> System validates coordinate format and
                                                    property data</li>
                                                <li><strong>Save:</strong> Click "Save Lot" to add to database</li>
                                            </ol>
                                            <div class="mt-3">
                                                <h6><small class="text-muted">Drawing Tools:</small></h6>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                        onclick="enableDrawingMode('polygon')">
                                                        <i class="fas fa-draw-polygon"></i> Polygon
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-success"
                                                        onclick="enableDrawingMode('marker')">
                                                        <i class="fas fa-map-marker-alt"></i> Marker
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-warning"
                                                        onclick="clearDrawing()">
                                                        <i class="fas fa-trash"></i> Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveLotPlotterSettings()">
                        <i class="fas fa-save me-1"></i>Save Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('public/asset/js/assessor.js') ?>"></script>

    <!-- Chat Sidebar -->
    <?php include APPPATH . 'Views/includes/chat_sidebar.php'; ?>

    <!-- Chat Sidebar JavaScript -->
    <script src="<?= base_url('public/asset/js/chat-modal.js') ?>"></script>

    <style>
        /* Messages button styling - moved to chat-sidebar.css */

        /* Dark mode support */
        [data-theme="dark"] .messages-btn {
            color: #e9ecef;
        }

        [data-theme="dark"] .messages-btn:hover {
            background: rgba(0, 123, 255, 0.2);
            color: #007bff;
        }

        /* Assessor Chat Theme - Messages button styling matching notification */
        .messages-btn {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            border-radius: var(--radius-full) !important;
            color: var(--text-white) !important;
            width: 44px !important;
            height: 44px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            font-size: 1.1rem !important;
            margin-right: 0.5rem !important;
            position: relative !important;
        }

        .messages-btn:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: scale(1.05) !important;
        }

        .messages-btn i {
            font-size: 1.1rem !important;
            transition: all 0.3s ease !important;
        }

        /* Assessor Chat Badge Styling - Matching notification style */
        .unread-badge-main {
            position: absolute !important;
            top: -8px !important;
            right: -8px !important;
            background: #ffd700 !important;
            color: #2d5016 !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 50% !important;
            min-width: 18px !important;
            height: 18px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 1002 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
            padding: 0.2em 0.4em !important;
            font-size: 0.7em !important;
            font-weight: 700 !important;
            line-height: 1;
        }

        /* Assessor Chat Sidebar Theme */
        .chat-sidebar-assessor {
            --chat-bg-primary: #ffffff;
            --chat-bg-secondary: #f8f9fa;
            --chat-text-primary: #212529;
            --chat-text-secondary: #6c757d;
            --chat-border: #dee2e6;
            --chat-accent: #28a745;
            --chat-accent-light: rgba(40, 167, 69, 0.1);
            --chat-success: #28a745;
            --chat-danger: #dc3545;
            --chat-warning: #ffc107;
        }

        .chat-sidebar-assessor .conversation-item-sidebar {
            background: var(--chat-bg-primary);
            border: 1px solid var(--chat-border);
            color: var(--chat-text-primary);
        }

        .chat-sidebar-assessor .conversation-item-sidebar:hover {
            background: var(--chat-accent-light);
            border-color: var(--chat-accent);
        }

        .chat-sidebar-assessor .conversation-item-sidebar.unread {
            background: var(--chat-accent-light);
            border-color: var(--chat-accent);
            font-weight: 500;
        }

        .chat-sidebar-assessor .conversation-item-sidebar.unread .conversation-name-sidebar {
            font-weight: 600;
            color: var(--chat-accent);
        }

        .chat-sidebar-assessor .unread-badge-sidebar {
            background: var(--chat-accent);
            color: white;
        }

        /* Dark theme for assessor chat */
        [data-theme="dark"] .chat-sidebar-assessor {
            --chat-bg-primary: #2d3748;
            --chat-bg-secondary: #1a202c;
            --chat-text-primary: #e2e8f0;
            --chat-text-secondary: #a0aec0;
            --chat-border: #4a5568;
            --chat-accent: #68d391;
            --chat-accent-light: rgba(104, 211, 145, 0.1);
        }
    </style>

    <script>
        // Chat sidebar variables
        let currentConversationId = null;
        let currentOwner = null;
        let owners = [];

        // Chat sidebar toggle and unread count management
        function toggleChatSidebar() {
            const sidebar = document.getElementById('chatSidebarDropdown');
            if (sidebar) {
                sidebar.classList.toggle('show');
                if (sidebar.classList.contains('show')) {
                    loadChatConversations();
                }
            }
        }

        // Load conversations for the chat sidebar
        async function loadChatConversations() {
            try {
                const response = await fetch('<?= base_url('assessor/chat/conversations') ?>', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    updateChatSidebarConversations(data.conversations || []);
                    updateUnreadBadge(); // Update badge after loading conversations
                    // Context menu functionality removed - conversations auto-mark as read when opened
                }
            } catch (error) {
                console.error('Failed to load chat conversations:', error);
            }
        }

        // Add context menu for conversation items
        // Note: Right-click functionality removed - conversations auto-mark as read when opened
        function addContextMenuToConversations() {
            // Context menu functionality removed - conversations are automatically marked as read when opened
            console.log('Context menu functionality disabled - conversations auto-mark as read when opened');
        }

        // Show context menu for conversation
        // Note: Right-click functionality removed - conversations auto-mark as read when opened
        function showConversationContextMenu(event, conversationElement) {
            // Context menu functionality removed - conversations are automatically marked as read when opened
            console.log('Context menu functionality disabled');
        }

        // Load owners for new conversation
        async function loadOwners() {
            try {
                const response = await fetch('<?= base_url('assessor/chat/owners') ?>', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    owners = data.owners || [];
                    updateOwnerSelect();
                }
            } catch (error) {
                console.error('Failed to load owners:', error);
            }
        }

        // Update owner select dropdown
        function updateOwnerSelect() {
            const select = document.getElementById('ownerSelectSidebar');
            if (!select) return;

            select.innerHTML = '<option value="">Choose an owner...</option>' +
                owners.map(owner => `<option value="${owner.user_id}">${escapeHtml(owner.firstname)} ${escapeHtml(owner.lastname)}</option>`).join('');
        }

        // Update chat sidebar conversations list
        function updateChatSidebarConversations(conversations) {
            const container = document.getElementById('conversationsListSidebar');
            if (!container) return;

            if (conversations.length === 0) {
                container.innerHTML = '<div class="text-center py-3"><p class="text-muted">No conversations yet</p></div>';
                return;
            }

            container.innerHTML = conversations.map(conv => {
                // Create display name: use subject if available, otherwise use owner name
                let displayName = conv.subject;
                if (!displayName && conv.participant) {
                    displayName = `${conv.participant.firstname || ''} ${conv.participant.lastname || ''}`.trim();
                }
                if (!displayName) {
                    displayName = `Conversation #${conv.id}`;
                }

                // Create owner name for the conversation title
                let ownerName = '';
                if (conv.participant) {
                    ownerName = `${conv.participant.firstname || ''} ${conv.participant.lastname || ''}`.trim();
                }

                const unreadCount = conv.unread_count || 0;
                const unreadClass = unreadCount > 0 ? 'unread' : '';
                const unreadBadge = unreadCount > 0 ? `<span class="unread-badge-sidebar">${unreadCount}</span>` : '';

                return `
                <div class="conversation-item-sidebar ${unreadClass}" onclick="openChatConversationEncoded(${conv.id}, '${encodeURIComponent(displayName)}', '${encodeURIComponent(JSON.stringify(conv.participant || null))}')">
                    <div class="conversation-avatar-sidebar">
                        ${conv.participant && conv.participant.profile_picture ?
                        `<img src="<?= base_url('uploads/profile_pictures/') ?>${conv.participant.profile_picture}" alt="${conv.participant.firstname} ${conv.participant.lastname}" class="avatar-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                             <div class="avatar-fallback" style="display: none;">${(conv.participant.firstname?.[0] || '') + (conv.participant.lastname?.[0] || '')}</div>` :
                        `<div class="avatar-fallback">${conv.participant ? (conv.participant.firstname?.[0] || '') + (conv.participant.lastname?.[0] || '') : '?'}</div>`
                    }
                    </div>
                    <div class="conversation-info-sidebar">
                        <div class="conversation-name-sidebar">${escapeHtml(displayName)}</div>
                        <div class="conversation-last-message-sidebar">${conv.last_message ? escapeHtml(conv.last_message.substring(0, 50)) : 'No messages yet'}</div>
                        ${ownerName ? `<div class="conversation-owner-sidebar text-muted small">with ${escapeHtml(ownerName)}</div>` : ''}
                    </div>
                    <div class="conversation-meta-sidebar">
                        <div class="conversation-time-sidebar">${conv.last_message_at ? formatTime(conv.last_message_at) : ''}</div>
                        ${unreadBadge}
                    </div>
                </div>
            `;
            }).join('');
        }

        // Helper: safely decode params and open conversation
        function openChatConversationEncoded(conversationId, subjectEncoded, participantEncoded) {
            const subject = subjectEncoded ? decodeURIComponent(subjectEncoded) : '';
            let participant = null;
            try {
                participant = participantEncoded ? JSON.parse(decodeURIComponent(participantEncoded)) : null;
            } catch (e) {
                participant = null;
            }
            openChatConversation(conversationId, subject, participant);
        }

        // Open specific conversation
        function openChatConversation(conversationId, subject, participant) {
            currentConversationId = conversationId;
            currentOwner = participant;

            // Hide conversations list and show chat messages area
            document.getElementById('conversationsListSidebar').style.display = 'none';
            document.getElementById('chatMessagesSidebar').style.display = 'flex';
            document.getElementById('chatInputSidebar').style.display = 'block';

            // Update conversation title with owner name
            let title = subject;
            if (participant && participant.firstname && participant.lastname) {
                const ownerName = `${participant.firstname} ${participant.lastname}`.trim();
                if (!subject.includes(ownerName)) {
                    title = `${subject} - ${ownerName}`;
                }
            }
            document.getElementById('conversationTitleSidebar').textContent = title;

            // Optimistic UI: hide unread badge on this conversation immediately
            const item = document.querySelector(`.conversation-item-sidebar[data-conversation-id="${conversationId}"]`);
            if (item) {
                item.classList.remove('unread');
                const badge = item.querySelector('.unread-badge-sidebar');
                if (badge) badge.remove();
            }

            // Load messages for this conversation first (like Messenger)
            loadConversationMessages(conversationId);
        }

        // Load messages for a conversation with pagination
        async function loadConversationMessages(conversationId, page = 1, append = false) {
            try {
                const response = await fetch(`<?= base_url('assessor/chat/conversations') ?>/${conversationId}/messages?page=${page}&per_page=20`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    displayMessages(data.messages || [], data.pagination || {}, append);
                    // Messages are automatically marked as read by the API when conversation is opened
                    console.log('Messages loaded and conversation marked as read automatically');

                    // Refresh conversations list and header badge
                    loadChatConversations();
                    updateUnreadBadge();
                } else {
                    console.error('Failed to load messages:', data.message);
                    showNotification('Failed to load messages: ' + (data.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                console.error('Failed to load messages:', error);
                showNotification('Failed to load messages: ' + error.message, 'error');
            }
        }

        // Display messages in the chat area with pagination support
        function displayMessages(messages, pagination = {}, append = false) {
            const container = document.getElementById('chatMessagesContentSidebar');
            if (!container) return;

            if (messages.length === 0 && !append) {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-comment-dots fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No messages yet</p>
                    </div>
                    <button class="scroll-to-bottom-btn" id="scrollToBottomBtn" title="Scroll to bottom">
                        <i class="fas fa-arrow-down"></i>
                    </button>
                `;
                return;
            }

            // If appending, prepend to existing messages
            if (append && messages.length > 0) {
                const existingMessages = container.querySelectorAll('.message-item');
                const lastMessage = existingMessages[existingMessages.length - 1];
                if (lastMessage) {
                    lastMessage.insertAdjacentHTML('beforebegin', messages.map(msg => createMessageHTML(msg)).join(''));
                }
                return;
            }

            // Create pagination controls if needed
            let paginationHtml = '';
            if (pagination.has_more && pagination.current_page > 1) {
                paginationHtml = `
                    <div class="text-center py-2">
                        <button class="btn btn-sm btn-outline-primary" onclick="loadOlderMessages(${currentConversationId}, ${pagination.current_page - 1})">
                            <i class="fas fa-arrow-up me-1"></i>Load Older Messages
                        </button>
                    </div>
                `;
            }

            container.innerHTML = paginationHtml + messages.map(msg => createMessageHTML(msg)).join('') + `
                <button class="scroll-to-bottom-btn" id="scrollToBottomBtn" title="Scroll to bottom">
                    <i class="fas fa-arrow-down"></i>
                </button>
            `;

            // Scroll to bottom
            scrollToBottom();
            setupScrollToBottom();
        }

        // Create message HTML
        function createMessageHTML(msg) {
            const isSent = msg.sender_id == <?= $user['user_id'] ?>;
            const time = formatTime(msg.created_at);

            // Handle multiple attachments
            let attachmentsHtml = '';
            if (msg.attachments && msg.attachments.length > 0) {
                attachmentsHtml = msg.attachments.map(attachment => `
                    <div class="attachment-preview">
                        <i class="fas fa-paperclip attachment-icon"></i>
                        <div class="attachment-info">
                            <div class="attachment-name">${escapeHtml(attachment.original_name || 'File')}</div>
                            <div class="attachment-size">${formatFileSize(attachment.size || 0)}</div>
                        </div>
                        <a href="${attachment.url}" target="_blank" class="attachment-download">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                `).join('');
            } else if (msg.attachment_url) {
                // Backward compatibility for single attachment
                attachmentsHtml = `
                    <div class="attachment-preview">
                        <i class="fas fa-paperclip attachment-icon"></i>
                        <div class="attachment-info">
                            <div class="attachment-name">${escapeHtml(msg.attachment_name || 'File')}</div>
                            <div class="attachment-size">${formatFileSize(msg.attachment_size || 0)}</div>
                        </div>
                        <a href="${msg.attachment_url}" target="_blank" class="attachment-download">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                `;
            }

            // Get sender avatar
            const senderAvatar = msg.profile_picture ?
                `<img src="<?= base_url('uploads/profile_pictures/') ?>${msg.profile_picture}" alt="${msg.firstname} ${msg.lastname}" class="message-avatar-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                 <div class="message-avatar-fallback" style="display: none;">${(msg.firstname?.[0] || '') + (msg.lastname?.[0] || '')}</div>` :
                `<div class="message-avatar-fallback">${(msg.firstname?.[0] || '') + (msg.lastname?.[0] || '')}</div>`;

            return `
                <div class="message-item ${isSent ? 'sent' : 'received'}" data-message-id="${msg.id}">
                    ${!isSent ? `<div class="message-avatar">${senderAvatar}</div>` : ''}
                    <div class="message-bubble">
                        ${msg.body ? escapeHtml(msg.body) : ''}
                        ${attachmentsHtml}
                        <div class="message-time">${time}</div>
                        <div class="message-status">
                            <i class="fas fa-check${isSent ? '-double' : ''}"></i>
                            ${isSent ? 'Sent' : 'Received'}
                        </div>
                    </div>
                    ${isSent ? `<div class="message-avatar">${senderAvatar}</div>` : ''}
                </div>
            `;
        }

        // Load older messages
        async function loadOlderMessages(conversationId, page) {
            try {
                await loadConversationMessages(conversationId, page, true);
            } catch (error) {
                console.error('Failed to load older messages:', error);
                showNotification('Failed to load older messages', 'error');
            }
        }

        // Send message with typing indicator
        async function sendMessage() {
            const input = document.getElementById('messageInputSidebar');
            const fileInput = document.getElementById('fileInputSidebar');
            const message = input.value.trim();
            const files = fileInput.files;

            if ((!message && files.length === 0) || !currentConversationId) {
                return;
            }

            // Show typing indicator
            showTypingIndicator();

            try {
                // If there are files, use FormData for mixed content
                if (files.length > 0) {
                    const formData = new FormData();
                    if (message) {
                        formData.append('body', message);
                    }
                    formData.append('conversation_id', currentConversationId);

                    // Add all selected files
                    for (let i = 0; i < files.length; i++) {
                        formData.append('files[]', files[i]);
                    }

                    const response = await fetch('<?= base_url('assessor/chat/upload') ?>', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        input.value = '';
                        fileInput.value = '';
                        hideTypingIndicator();
                        loadConversationMessages(currentConversationId);
                        setTimeout(() => {
                            scrollToBottom();
                        }, 100);
                        // Refresh conversations to update unread count
                        loadChatConversations();
                    } else {
                        hideTypingIndicator();
                        console.error('Failed to send message with files:', data.message);
                        alert('Failed to send message: ' + (data.message || 'Unknown error'));
                    }
                } else {
                    // Text only - use JSON for better performance
                    const response = await fetch(`<?= base_url('assessor/chat/conversations') ?>/${currentConversationId}/messages`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            body: message
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        input.value = '';
                        hideTypingIndicator();
                        loadConversationMessages(currentConversationId);
                        setTimeout(() => {
                            scrollToBottom();
                        }, 100);
                        // Refresh conversations to update unread count
                        loadChatConversations();
                    } else {
                        hideTypingIndicator();
                        console.error('Failed to send message:', data.message);
                        alert('Failed to send message: ' + (data.message || 'Unknown error'));
                    }
                }
            } catch (error) {
                hideTypingIndicator();
                console.error('Failed to send message:', error);
                alert('Failed to send message: ' + error.message);
            }
        }

        // Typing indicator functions
        function showTypingIndicator() {
            const container = document.getElementById('chatMessagesContentSidebar');
            if (!container) return;

            // Remove existing typing indicator
            hideTypingIndicator();

            const typingHtml = `
                <div class="typing-indicator" id="typingIndicator">
                    <div class="typing-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <span class="typing-text">Sending message...</span>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', typingHtml);
            scrollToBottom();
        }

        function hideTypingIndicator() {
            const indicator = document.getElementById('typingIndicator');
            if (indicator) {
                indicator.remove();
            }
        }

        // Create new conversation
        async function createConversation() {
            const ownerId = document.getElementById('ownerSelectSidebar').value;
            const subject = document.getElementById('conversationSubjectSidebar').value;
            const contextType = document.getElementById('contextTypeSidebar').value;
            const initialMessage = document.getElementById('initialMessageSidebar').value;

            if (!ownerId || !subject) {
                alert('Please select an owner and enter a subject');
                return;
            }

            try {
                const response = await fetch('<?= base_url('assessor/chat/conversations') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        owner_id: ownerId,
                        subject: subject,
                        context_type: contextType,
                        initial_message: initialMessage || ''
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('newConversationModalSidebar'));
                    modal.hide();

                    // Clear form
                    document.getElementById('ownerSelectSidebar').value = '';
                    document.getElementById('conversationSubjectSidebar').value = '';
                    document.getElementById('initialMessageSidebar').value = '';

                    // Get the selected owner info
                    const selectedOwner = owners.find(o => o.user_id == ownerId);

                    // Show loading state briefly
                    const conversationsContainer = document.getElementById('conversationsListSidebar');
                    if (conversationsContainer) {
                        conversationsContainer.innerHTML = `
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted small mt-2">Opening conversation...</p>
                            </div>
                        `;
                    }

                    // Reload conversations first to get the latest data
                    await loadChatConversations();

                    // Automatically open the new conversation
                    if (data.conversation_id && selectedOwner) {
                        // Create participant object for the conversation
                        const participant = {
                            user_id: selectedOwner.user_id,
                            firstname: selectedOwner.firstname,
                            lastname: selectedOwner.lastname,
                            email: selectedOwner.email
                        };

                        // Open the conversation directly
                        openChatConversation(data.conversation_id, subject, participant);
                    }
                } else {
                    alert('Failed to create conversation: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to create conversation:', error);
                alert('Failed to create conversation');
            }
        }

        // Back to conversations list
        function backToConversations() {
            // Show conversations list and hide chat messages area
            document.getElementById('conversationsListSidebar').style.display = 'block';
            document.getElementById('chatMessagesSidebar').style.display = 'none';
            currentConversationId = null;
            currentOwner = null;
        }

        // Show conversation details
        async function showConversationDetails() {
            if (!currentConversationId) return;

            try {
                const response = await fetch(`<?= base_url('assessor/chat/conversations') ?>/${currentConversationId}/details`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    // Populate conversation details
                    document.getElementById('conversationSubject').textContent = data.conversation.subject || 'No subject';
                    document.getElementById('conversationContext').textContent = data.conversation.context_type || 'General';
                    document.getElementById('conversationCreated').textContent = formatTime(data.conversation.created_at);
                    document.getElementById('conversationLastActivity').textContent = formatTime(data.conversation.updated_at);

                    // Populate owner details
                    if (data.owner) {
                        document.getElementById('conversationOwner').textContent = `${data.owner.firstname} ${data.owner.lastname}`;
                        document.getElementById('conversationEmail').textContent = data.owner.email || 'N/A';
                        document.getElementById('conversationPhone').textContent = data.owner.phone || 'N/A';
                        document.getElementById('conversationAddress').textContent = data.owner.address || 'N/A';
                    } else {
                        document.getElementById('conversationOwner').textContent = 'Unknown';
                        document.getElementById('conversationEmail').textContent = 'N/A';
                        document.getElementById('conversationPhone').textContent = 'N/A';
                        document.getElementById('conversationAddress').textContent = 'N/A';
                    }

                    // Populate statistics
                    document.getElementById('totalMessages').textContent = data.statistics.total_messages;
                    document.getElementById('totalAttachments').textContent = data.statistics.total_attachments;
                    document.getElementById('unreadMessages').textContent = data.statistics.unread_messages;

                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('conversationDetailsModal'));
                    modal.show();
                } else {
                    console.error('Failed to load conversation details:', data.message);
                    alert('Failed to load conversation details: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to load conversation details:', error);
                alert('Failed to load conversation details: ' + error.message);
            }
        }

        // Delete conversation
        async function deleteConversation() {
            if (!currentConversationId) return;

            if (!confirm('Are you sure you want to delete this conversation? This action cannot be undone.')) {
                return;
            }

            try {
                const response = await fetch(`<?= base_url('assessor/chat/conversations') ?>/${currentConversationId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('conversationDetailsModal'));
                    modal.hide();

                    // Go back to conversations list
                    backToConversations();

                    // Reload conversations
                    loadChatConversations();

                    // Show success message
                    showNotification('Conversation deleted successfully', 'success');
                } else {
                    console.error('Failed to delete conversation:', data.message);
                    alert('Failed to delete conversation: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to delete conversation:', error);
                alert('Failed to delete conversation: ' + error.message);
            }
        }

        // Mark conversation as read

        // Scroll to bottom
        function scrollToBottom() {
            const container = document.getElementById('chatMessagesContentSidebar');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        // Setup scroll to bottom button
        function setupScrollToBottom() {
            const btn = document.getElementById('scrollToBottomBtn');
            if (btn) {
                btn.addEventListener('click', scrollToBottom);
            }
        }

        // Format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }


        // Update unread badge in main UI
        async function updateUnreadBadge() {
            try {
                const response = await fetch('<?= base_url('assessor/chat/unread-count') ?>', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    const unreadCount = data.unread_count || 0;
                    const badge = document.getElementById('messagesUnreadBadge');

                    if (badge) {
                        if (unreadCount > 0) {
                            badge.textContent = unreadCount;
                            badge.classList.remove('visually-hidden');
                        } else {
                            badge.classList.add('visually-hidden');
                        }
                    } else {
                        console.error('❌ Badge element not found!');
                    }
                }
            } catch (error) {
                console.error('❌ Failed to update unread badge:', error);
            }
        }

        // Format time helper
        function formatTime(timeStr) {
            if (!timeStr) return '';
            const date = new Date(timeStr);
            const now = new Date();
            const diff = now - date;

            if (diff < 60000) return 'Just now';
            if (diff < 3600000) return `${Math.floor(diff / 60000)}m ago`;
            if (diff < 86400000) return date.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
            return date.toLocaleDateString();
        }

        // Escape HTML helper
        function escapeHtml(s) {
            return (s || '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                '\'': '&#39;'
            } [c]));
        }

        // Show notification helper
        function showNotification(message, type = 'info') {
            // You can implement a notification system here
            console.log(`${type.toUpperCase()}: ${message}`);
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Send message on Enter key
            document.getElementById('messageInputSidebar')?.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            // Send button click
            document.getElementById('sendBtnSidebar')?.addEventListener('click', sendMessage);

            // File input change
            document.getElementById('fileInputSidebar')?.addEventListener('change', function() {
                if (this.files.length > 0) {
                    // Validate file types before sending
                    const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
                    const invalidFiles = [];

                    for (let i = 0; i < this.files.length; i++) {
                        if (!allowedTypes.includes(this.files[i].type)) {
                            invalidFiles.push(this.files[i].name);
                        }
                    }

                    if (invalidFiles.length > 0) {
                        alert('Invalid file type(s): ' + invalidFiles.join(', ') + '\n\nOnly PDF, DOC, DOCX, JPEG, and PNG files are allowed.');
                        this.value = ''; // Clear the input
                        return;
                    }

                    sendMessage(); // Auto-send when files are selected
                }
            });

            // Attach button click
            document.getElementById('attachBtnSidebar')?.addEventListener('click', function() {
                document.getElementById('fileInputSidebar').click();
            });

            // Back to conversations button
            document.getElementById('backToConversationsBtn')?.addEventListener('click', backToConversations);

            // Conversation info button
            document.getElementById('conversationInfoBtn')?.addEventListener('click', showConversationDetails);

            // Delete conversation button
            document.getElementById('deleteConversationBtn')?.addEventListener('click', deleteConversation);

            // Create conversation button
            document.getElementById('createConversationBtnSidebar')?.addEventListener('click', createConversation);

            // New conversation button
            document.getElementById('newConversationBtn')?.addEventListener('click', function() {
                loadOwners(); // Load owners when opening modal
                const modal = new bootstrap.Modal(document.getElementById('newConversationModalSidebar'));
                modal.show();
            });

            // Close chat sidebar button
            document.getElementById('closeChatSidebarBtn')?.addEventListener('click', function() {
                document.getElementById('chatSidebarDropdown').classList.remove('show');
            });

            // Refresh conversations button
            document.getElementById('refreshChatBtn')?.addEventListener('click', loadChatConversations);
        });

        // Poll for new messages every 30 seconds
        setInterval(loadChatConversations, 30000);

        // Initial load
        document.addEventListener('DOMContentLoaded', () => {
            loadChatConversations();
            updateUnreadBadge(); // Initialize badge on page load
        });
    </script>


    <script>
        // Sorting and Bulk Actions Functions
        let currentSort = {
            field: null,
            direction: 'asc'
        };
        let selectedTransactions = new Set();

        // Sorting functionality
        function sortTable(field) {
            const tbody = document.getElementById('transactionsTableBody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            // Update sort direction
            if (currentSort.field === field) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.field = field;
                currentSort.direction = 'asc';
            }

            // Update sort indicators
            updateSortIndicators(field);

            // Sort rows
            rows.sort((a, b) => {
                const aValue = getCellValue(a, field);
                const bValue = getCellValue(b, field);

                let comparison = 0;
                if (aValue < bValue) comparison = -1;
                if (aValue > bValue) comparison = 1;

                return currentSort.direction === 'asc' ? comparison : -comparison;
            });

            // Re-append sorted rows
            rows.forEach(row => tbody.appendChild(row));
        }

        function getCellValue(row, field) {
            const cellIndex = getCellIndex(field);
            if (cellIndex === -1) return '';

            const cell = row.cells[cellIndex];
            if (!cell) return '';

            // Handle different cell content types
            if (field === 'created_at') {
                return new Date(cell.textContent || cell.innerText);
            }

            return (cell.textContent || cell.innerText).toLowerCase();
        }

        function getCellIndex(field) {
            const fieldMap = {
                'transaction_id': 1,
                'owner_name': 2,
                'transaction_type': 3,
                'sub_transaction': 4,
                'source': 5,
                'assigned_to_name': 6,
                'status': 7,
                'priority': 8,
                'created_at': 9
            };
            return fieldMap[field] || -1;
        }

        function updateSortIndicators(field) {
            // Remove all sort indicators
            document.querySelectorAll('.sortable i').forEach(icon => {
                icon.className = 'fas fa-sort ms-1';
            });

            // Add sort indicator to current field
            const currentHeader = document.querySelector(`[data-sort="${field}"] i`);
            if (currentHeader) {
                currentHeader.className = currentSort.direction === 'asc' ?
                    'fas fa-sort-up ms-1' :
                    'fas fa-sort-down ms-1';
            }
        }

        // Checkbox and bulk actions functionality
        function toggleSelectAll() {
            const selectAllCheckbox = document.getElementById('selectAllTransactions');
            const transactionCheckboxes = document.querySelectorAll('.transaction-checkbox');

            transactionCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
                if (checkbox.checked) {
                    selectedTransactions.add(checkbox.value);
                } else {
                    selectedTransactions.delete(checkbox.value);
                }
            });

            updateBulkActions();
        }

        function updateBulkActions() {
            const checkboxes = document.querySelectorAll('.transaction-checkbox:checked');
            const bulkToolbar = document.getElementById('bulkActionsToolbar');
            const selectedCount = document.getElementById('selectedCount');
            const individualDeleteBtns = document.querySelectorAll('.individual-delete-btn');

            selectedTransactions.clear();
            checkboxes.forEach(checkbox => {
                selectedTransactions.add(checkbox.value);
            });

            const hasSelection = selectedTransactions.size > 0;

            // Show/hide bulk toolbar
            bulkToolbar.style.display = hasSelection ? 'block' : 'none';

            // Update selected count
            selectedCount.textContent = selectedTransactions.size;

            // Hide/show individual delete buttons
            individualDeleteBtns.forEach(btn => {
                btn.style.display = hasSelection ? 'none' : 'inline-block';
            });

            // Update select all checkbox
            const selectAllCheckbox = document.getElementById('selectAllTransactions');
            const allCheckboxes = document.querySelectorAll('.transaction-checkbox');
            selectAllCheckbox.checked = allCheckboxes.length > 0 &&
                allCheckboxes.length === checkboxes.length;
            selectAllCheckbox.indeterminate = checkboxes.length > 0 &&
                checkboxes.length < allCheckboxes.length;
        }

        function clearSelection() {
            const selectAllCheckbox = document.getElementById('selectAllTransactions');
            const transactionCheckboxes = document.querySelectorAll('.transaction-checkbox');

            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;

            transactionCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });

            selectedTransactions.clear();
            updateBulkActions();
        }

        function bulkDeleteTransactions() {
            if (selectedTransactions.size === 0) {
                showAlert('No transactions selected', 'warning');
                return;
            }

            if (!confirm(`Are you sure you want to delete ${selectedTransactions.size} selected transaction(s)? This action cannot be undone.`)) {
                return;
            }

            showLoading(`Deleting ${selectedTransactions.size} transactions...`);

            // Convert Set to Array for API call
            const transactionIds = Array.from(selectedTransactions);

            // Delete transactions one by one (or implement bulk delete API)
            Promise.all(transactionIds.map(id =>
                fetch(`<?= base_url('assessor/delete-transaction') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        transaction_id: id
                    })
                }).then(response => response.json())
            )).then(results => {
                hideLoading();

                const successCount = results.filter(r => r.success).length;
                const failCount = results.length - successCount;

                if (failCount === 0) {
                    showAlert(`Successfully deleted ${successCount} transaction(s)!`, 'success');
                } else {
                    showAlert(`Deleted ${successCount} transaction(s), ${failCount} failed`, 'warning');
                }

                // Clear selection and refresh
                clearSelection();
                loadTransactions();
            }).catch(error => {
                hideLoading();
                console.error('Error in bulk delete:', error);
                showAlert('An error occurred during bulk delete', 'error');
            });
        }

        function bulkUpdateStatus() {
            if (selectedTransactions.size === 0) {
                showAlert('No transactions selected', 'warning');
                return;
            }

            // Populate modal with selected transaction details
            populateBulkStatusModal();

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('bulkStatusUpdateModal'));
            modal.show();
        }

        function populateBulkStatusModal() {
            const selectedCount = document.getElementById('bulkStatusSelectedCount');
            const transactionList = document.getElementById('bulkStatusTransactionList');

            // Update selected count
            selectedCount.textContent = selectedTransactions.size;

            // Clear existing list
            transactionList.innerHTML = '';

            // Get current transactions data
            if (window.currentTransactions) {
                const selectedTransactionsData = window.currentTransactions.filter(t =>
                    selectedTransactions.has(t.id.toString())
                );

                // Populate transaction list
                selectedTransactionsData.forEach(transaction => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${transaction.transaction_id || '-'}</td>
                        <td>${transaction.owner_name || '-'}</td>
                        <td><span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status || '-'}</span></td>
                        <td><span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority || '-'}</span></td>
                    `;
                    transactionList.appendChild(row);
                });
            }

            // Reset form fields
            document.getElementById('bulkStatusSelect').value = '';
            document.getElementById('bulkPrioritySelect').value = '';
            document.getElementById('bulkStatusRemarks').value = '';
        }

        function bulkExportTransactions() {
            if (selectedTransactions.size === 0) {
                showAlert('No transactions selected', 'warning');
                return;
            }

            // TODO: Implement bulk export functionality
            showAlert('Bulk export functionality will be implemented here', 'info');
        }

        function executeBulkStatusUpdate() {
            const newStatus = document.getElementById('bulkStatusSelect').value;
            const newPriority = document.getElementById('bulkPrioritySelect').value;
            const remarks = document.getElementById('bulkStatusRemarks').value;

            if (!newStatus) {
                showAlert('Please select a new status', 'warning');
                return;
            }

            if (!confirm(`Are you sure you want to update the status of ${selectedTransactions.size} selected transaction(s)?`)) {
                return;
            }

            // Show loading state
            const updateBtn = document.getElementById('bulkStatusUpdateBtn');
            const originalText = updateBtn.innerHTML;
            updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...';
            updateBtn.disabled = true;

            // Prepare update data
            const updateData = {
                transaction_ids: Array.from(selectedTransactions),
                new_status: newStatus,
                new_priority: newPriority || null,
                remarks: remarks || null
            };

            // Make API call to update status
            fetch(`<?= base_url('assessor/bulk-update-status') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(updateData)
                })
                .then(response => response.json())
                .then(data => {
                    // Reset button
                    updateBtn.innerHTML = originalText;
                    updateBtn.disabled = false;

                    if (data.success) {
                        showAlert(`Successfully updated ${data.updated_count || selectedTransactions.size} transaction(s)!`, 'success');

                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('bulkStatusUpdateModal'));
                        modal.hide();

                        // Clear selection and refresh
                        clearSelection();
                        loadTransactions();
                    } else {
                        showAlert(data.message || 'Failed to update transactions', 'error');
                    }
                })
                .catch(error => {
                    // Reset button
                    updateBtn.innerHTML = originalText;
                    updateBtn.disabled = false;

                    console.error('Error updating transactions:', error);
                    showAlert('An error occurred while updating transactions', 'error');
                });
        }

        // Add event listeners for checkboxes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('transaction-checkbox')) {
                updateBulkActions();
            }
        });


        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function() {});
    </script>
    <?php include APPPATH . 'Views/includes/modals.php'; ?>
</body>

</html>