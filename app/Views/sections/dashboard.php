<!-- Dashboard Section -->
<section id="dashboard" class="content-section active">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <div class="welcome-text">
                <h2>Welcome back, <?= esc($user['firstname']) ?>! 👋</h2>
                <p>Here's what's happening with your properties today</p>
            </div>
            <div class="welcome-actions">
                <button class="btn btn-primary" onclick="openModal('addPropertyModal')">
                    <i class="fas fa-plus"></i> Add Property
                </button>
                <button class="btn btn-outline-primary" onclick="openModal('newTransactionModal')">
                    <i class="fas fa-file-alt"></i> New Transaction
                </button>
            </div>
        </div>
        <div class="welcome-graphic">
            <i class="fas fa-home"></i>
        </div>
    </div>

    <!-- Enhanced Stats Grid -->
    <div class="enhanced-stats-grid-vertical">
        <!-- Properties Overview Card -->
        <div class="stat-card-modern properties-card">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-home"></i>
                </div>
                <div class="stat-menu">
                    <button class="stat-menu-btn" onclick="showSection('properties')">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-main">
                    <h3><?= $stats['properties_count'] ?? 3 ?></h3>
                    <p>Total Properties</p>
                </div>
                <div class="stat-details">
                    <div class="stat-detail-item">
                        <span class="detail-value"><?= $stats['active_properties'] ?? 2 ?></span>
                        <span class="detail-label">Active</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="detail-value"><?= $stats['pending_properties'] ?? 1 ?></span>
                        <span class="detail-label">Pending</span>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+2.5% from last month</span>
                </div>
            </div>
        </div>

        <!-- Transactions Overview Card -->
        <div class="stat-card-modern transactions-card">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-menu">
                    <button class="stat-menu-btn" onclick="showSection('transactions')">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-main">
                    <h3><?= $stats['active_transactions'] ?? 5 ?></h3>
                    <p>Active Transactions</p>
                </div>
                <div class="stat-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 68%"></div>
                    </div>
                    <span class="progress-text">68% completion rate</span>
                </div>
            </div>
            <div class="stat-footer">
                <div class="stat-change negative">
                    <i class="fas fa-arrow-down"></i>
                    <span>-1.2% from last month</span>
                </div>
            </div>
        </div>

        <!-- Appointments Overview Card -->
        <div class="stat-card-modern appointments-card">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-menu">
                    <button class="stat-menu-btn" onclick="showSection('appointments')">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-main">
                    <h3><?= $stats['upcoming_appointments'] ?? 3 ?></h3>
                    <p>Upcoming Appointments</p>
                </div>
                <div class="stat-calendar">
                    <div class="next-appointment">
                        <i class="fas fa-clock"></i>
                        <span>Next: Tomorrow 2:00 PM</span>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+5.8% from last month</span>
                </div>
            </div>
        </div>

        <!-- Documents Overview Card -->
        <div class="stat-card-modern documents-card">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-file-upload"></i>
                </div>
                <div class="stat-menu">
                    <button class="stat-menu-btn" onclick="showSection('documents')">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-main">
                    <h3><?= $stats['documents_count'] ?? 12 ?></h3>
                    <p>Total Documents</p>
                </div>
                <div class="stat-breakdown">
                    <div class="breakdown-item verified">
                        <div class="breakdown-dot"></div>
                        <span><?= $stats['verified_documents'] ?? 8 ?> Verified</span>
                    </div>
                    <div class="breakdown-item pending">
                        <div class="breakdown-dot"></div>
                        <span><?= $stats['pending_documents'] ?? 3 ?> Pending</span>
                    </div>
                    <div class="breakdown-item rejected">
                        <div class="breakdown-dot"></div>
                        <span><?= $stats['rejected_documents'] ?? 1 ?> Rejected</span>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+8.3% from last month</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Content Grid -->
    <div class="dashboard-content-grid">
        <!-- Quick Actions Widget -->
        <div class="quick-actions-widget">
            <div class="widget-header">
                <h4><i class="fas fa-rocket"></i> Quick Actions</h4>
            </div>
            <div class="widget-body">
                <div class="quick-actions-grid">
                    <button class="quick-action-card" onclick="openModal('addPropertyModal')">
                        <div class="action-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="action-content">
                            <h5>Add Property</h5>
                            <p>Register a new property</p>
                        </div>
                    </button>
                    <button class="quick-action-card" onclick="openModal('newTransactionModal')">
                        <div class="action-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="action-content">
                            <h5>New Transaction</h5>
                            <p>Start a new process</p>
                        </div>
                    </button>
                    <button class="quick-action-card" onclick="openSimpleAppointmentModal()">
                        <div class="action-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="action-content">
                            <h5>Schedule Appointment</h5>
                            <p>Book with an assessor</p>
                        </div>
                    </button>
                    <button class="quick-action-card" onclick="openModal('uploadDocumentModal')">
                        <div class="action-icon">
                            <i class="fas fa-upload"></i>
                        </div>
                        <div class="action-content">
                            <h5>Upload Document</h5>
                            <p>Submit your documents</p>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Upcoming Events Widget (Fixed) -->
        <div class="upcoming-events-widget">
            <div class="widget-header">
                <h4><i class="fas fa-calendar-check"></i> Upcoming Events</h4>
                <button class="widget-menu-btn" onclick="showSection('appointments')">
                    <i class="fas fa-external-link-alt"></i>
                </button>
            </div>
            <div class="widget-body">
                <?php if (!empty($upcomingEvents) && count($upcomingEvents) > 0): ?>
                    <div class="events-list">
                        <?php foreach (array_slice($upcomingEvents, 0, 3) as $event): ?>
                            <div class="event-item">
                                <div class="event-date">
                                    <span class="day"><?= date('d', strtotime($event['date'])) ?></span>
                                    <span class="month"><?= date('M', strtotime($event['date'])) ?></span>
                                </div>
                                <div class="event-details">
                                    <h6><?= esc($event['title']) ?></h6>
                                    <p><?= esc($event['type']) ?></p>
                                    <span class="event-time">
                                        <i class="fas fa-clock"></i>
                                        <?= date('g:i A', strtotime($event['time'])) ?>
                                    </span>
                                </div>
                                <div class="event-status">
                                    <span class="status-badge status-<?= strtolower($event['status']) ?>">
                                        <?= ucfirst($event['status']) ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="widget-footer">
                        <button class="btn btn-outline-primary btn-sm" onclick="showSection('appointments')">
                            View All Events
                        </button>
                    </div>
                <?php else: ?>
                    <div class="empty-state-small">
                        <i class="fas fa-calendar"></i>
                        <h6>No Upcoming Events</h6>
                        <p>Schedule an appointment to see events here</p>
                        <button class="btn btn-primary btn-sm" onclick="openSimpleAppointmentModal()">
                            <i class="fas fa-calendar-plus"></i> Schedule Now
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Status Indicators Widget -->
        <div class="status-indicators-widget">
            <div class="widget-header">
                <h4><i class="fas fa-chart-pie"></i> Status Overview</h4>
            </div>
            <div class="widget-body">
                <div class="status-charts">
                    <div class="status-chart-item">
                        <div class="chart-container">
                            <div class="mini-donut-chart" data-percentage="75">
                                <div class="chart-center">
                                    <span class="chart-value">75%</span>
                                </div>
                            </div>
                        </div>
                        <div class="chart-label">
                            <h6>Transactions</h6>
                            <p>Completion Rate</p>
                        </div>
                    </div>
                    <div class="status-chart-item">
                        <div class="chart-container">
                            <div class="mini-donut-chart" data-percentage="88">
                                <div class="chart-center">
                                    <span class="chart-value">88%</span>
                                </div>
                            </div>
                        </div>
                        <div class="chart-label">
                            <h6>Documents</h6>
                            <p>Verified Rate</p>
                        </div>
                    </div>
                </div>
                <div class="status-legend">
                    <div class="legend-item">
                        <div class="legend-color" style="background: var(--accent-green);"></div>
                        <span>Completed</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: var(--accent-orange);"></div>
                        <span>In Progress</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: var(--neutral-300);"></div>
                        <span>Pending</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Widget -->
        <div class="analytics-widget">
            <div class="widget-header">
                <h4><i class="fas fa-chart-bar"></i> Analytics</h4>
                <div class="widget-controls">
                    <select class="form-select form-select-sm" id="analyticsTimeframe">
                        <option value="week">This Week</option>
                        <option value="month" selected>This Month</option>
                        <option value="quarter">This Quarter</option>
                        <option value="year">This Year</option>
                    </select>
                </div>
            </div>
            <div class="widget-body">
                <div class="analytics-tabs">
                    <button class="analytics-tab active" onclick="switchAnalyticsTab('overview')">Overview</button>
                    <button class="analytics-tab" onclick="switchAnalyticsTab('trends')">Trends</button>
                    <button class="analytics-tab" onclick="switchAnalyticsTab('performance')">Performance</button>
                </div>
                <div class="analytics-content">
                    <div class="analytics-tab-content active" id="overview-tab">
                        <div class="analytics-metrics">
                            <div class="metric-card">
                                <div class="metric-icon success">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                                <div class="metric-content">
                                    <h5>+12%</h5>
                                    <p>Property Value Growth</p>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon info">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="metric-content">
                                    <h5>2</h5>
                                    <p>Pending Reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="analytics-tab-content" id="trends-tab">
                        <div class="trends-chart">
                            <div class="chart-placeholder">
                                <i class="fas fa-chart-line"></i>
                                <p>Transaction trends chart would be displayed here</p>
                            </div>
                        </div>
                    </div>
                    <div class="analytics-tab-content" id="performance-tab">
                        <div class="performance-metrics">
                            <div class="performance-item">
                                <span class="performance-label">Average Response Time</span>
                                <span class="performance-value">2.3 days</span>
                            </div>
                            <div class="performance-item">
                                <span class="performance-label">Success Rate</span>
                                <span class="performance-value">94%</span>
                            </div>
                            <div class="performance-item">
                                <span class="performance-label">Customer Satisfaction</span>
                                <span class="performance-value">4.7/5</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Widget -->
        <div class="calendar-widget">
            <div class="widget-header">
                <h4><i class="fas fa-calendar-alt"></i> Upcoming Events</h4>
                <button class="widget-menu-btn" onclick="showSection('appointments')">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <div class="widget-body">
                <div class="mini-calendar">
                    <div class="calendar-header">
                        <button class="calendar-nav" onclick="previousMonth()">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <h6 id="currentMonthYear">January 2024</h6>
                        <button class="calendar-nav" onclick="nextMonth()">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="calendar-days">
                        <div class="day-header">Su</div>
                        <div class="day-header">Mo</div>
                        <div class="day-header">Tu</div>
                        <div class="day-header">We</div>
                        <div class="day-header">Th</div>
                        <div class="day-header">Fr</div>
                        <div class="day-header">Sa</div>
                        <!-- Calendar days will be populated by JavaScript -->
                    </div>
                </div>
                <div class="upcoming-events">
                    <div class="event-item">
                        <div class="event-date">
                            <span class="event-day">15</span>
                            <span class="event-month">Jan</span>
                        </div>
                        <div class="event-content">
                            <h6>Property Inspection</h6>
                            <p>2:00 PM - 3:00 PM</p>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="event-date">
                            <span class="event-day">22</span>
                            <span class="event-month">Jan</span>
                        </div>
                        <div class="event-content">
                            <h6>Document Submission</h6>
                            <p>10:00 AM - 11:00 AM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Real-time Updates Widget -->
        <div class="realtime-widget">
            <div class="widget-header">
                <h4><i class="fas fa-bolt"></i> Live Updates</h4>
                <div class="widget-status">
                    <div class="status-indicator online" id="connectionStatus"></div>
                    <span class="status-text">Connected</span>
                </div>
            </div>
            <div class="widget-body">
                <div class="realtime-feed" id="realtimeFeed">
                    <div class="feed-item">
                        <div class="feed-time">2 min ago</div>
                        <div class="feed-content">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Document verification completed for Property #TD2024001</span>
                        </div>
                    </div>
                    <div class="feed-item">
                        <div class="feed-time">5 min ago</div>
                        <div class="feed-content">
                            <i class="fas fa-calendar text-primary"></i>
                            <span>New appointment scheduled for tomorrow at 2:00 PM</span>
                        </div>
                    </div>
                    <div class="feed-item">
                        <div class="feed-time">15 min ago</div>
                        <div class="feed-content">
                            <i class="fas fa-file-alt text-warning"></i>
                            <span>Transaction TR2024003 moved to assessment phase</span>
                        </div>
                    </div>
                </div>
                <div class="widget-footer">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshRealTimeUpdates()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>