<!-- Appointments Section -->
<section id="appointments" class="content-section">
    <div class="appointments-container">
        <div class="appointments-header">
            <div class="header-content">
                <div class="header-title">
                    <div class="title-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="title-text">
                        <h2>Appointments</h2>
                        <p class="subtitle">Manage your scheduled meetings and consultations</p>
                    </div>
                </div>
                <button class="btn-primary-modern" onclick="openSimpleAppointmentModal()">
                    <i class="fas fa-calendar-plus"></i>
                    <span>Schedule New</span>
                </button>
            </div>
        </div>

        <!-- Appointment Controls -->
        <div class="appointments-controls">
            <div class="filter-tabs">
                <button class="filter-tab active" onclick="filterAppointments(null)" data-filter="all">
                    <i class="fas fa-calendar-alt"></i>
                    <span>All Appointments</span>
                </button>
                <button class="filter-tab" onclick="filterAppointments('upcoming')" data-filter="upcoming">
                    <i class="fas fa-clock"></i>
                    <span>Upcoming</span>
                </button>
                <button class="filter-tab" onclick="filterAppointments('completed')" data-filter="completed">
                    <i class="fas fa-check-circle"></i>
                    <span>Completed</span>
                </button>
                <button class="filter-tab" onclick="filterAppointments('cancelled')" data-filter="cancelled">
                    <i class="fas fa-times-circle"></i>
                    <span>Cancelled</span>
                </button>
            </div>

            <div class="search-container">
                <div class="search-input-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" id="appointmentSearch" placeholder="Search appointments..."
                        onkeyup="filterAppointments()">
                </div>
            </div>
        </div>

        <!-- Next Appointment Preview -->
        <div class="next-appointment-card">
            <div class="appointment-preview">
                <div class="preview-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <div class="preview-content">
                    <h4>Next Appointment</h4>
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
                            <div class="next-appointment-details">
                                <div class="appointment-title"><?= esc($next['title']) ?></div>
                                <div class="appointment-datetime">
                                    <i class="fas fa-clock"></i>
                                    <?= date('l, M d, Y \a\t g:i A', strtotime($next['appointment_date'])) ?>
                                </div>
                                <div class="appointment-type">
                                    <span class="type-badge"><?= ucwords(str_replace('_', ' ', $next['appointment_type'])) ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="no-appointments">
                                <i class="fas fa-calendar-plus"></i>
                                <span>No upcoming appointments</span>
                                <button class="schedule-btn" onclick="openSimpleAppointmentModal()">Schedule One</button>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-appointments">
                            <i class="fas fa-calendar-plus"></i>
                            <span>No appointments scheduled</span>
                            <button class="schedule-btn" onclick="openSimpleAppointmentModal()">Schedule Your First</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- Appointments List -->
        <div class="appointments-list" id="appointmentsTable">
            <?php if (!empty($appointments)): ?>
                <?php foreach ($appointments as $appointment): ?>
                    <?php
                    $status = strtolower($appointment['status'] ?? 'pending');
                    $statusConfig = [
                        'pending' => ['class' => 'status-pending', 'icon' => 'clock', 'text' => 'Pending'],
                        'confirmed' => ['class' => 'status-confirmed', 'icon' => 'check-circle', 'text' => 'Confirmed'],
                        'completed' => ['class' => 'status-completed', 'icon' => 'check-double', 'text' => 'Completed'],
                        'cancelled' => ['class' => 'status-cancelled', 'icon' => 'times-circle', 'text' => 'Cancelled']
                    ];
                    $config = $statusConfig[$status] ?? $statusConfig['pending'];
                    ?>
                    <div class="appointment-card" data-status="<?= $status ?>">
                        <div class="appointment-content">
                            <div class="appointment-header">
                                <div class="appointment-main">
                                    <h5 class="appointment-title"><?= esc($appointment['title']) ?></h5>
                                    <p class="appointment-description"><?= esc($appointment['description']) ?></p>
                                </div>
                                <div class="appointment-status">
                                    <span class="status-badge <?= $config['class'] ?>">
                                        <i class="fas fa-<?= $config['icon'] ?>"></i>
                                        <?= $config['text'] ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="appointment-details">
                                <div class="detail-item">
                                    <i class="fas fa-calendar-alt detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Date & Time</span>
                                        <span class="detail-value"><?= date('l, M d, Y \a\t g:i A', strtotime($appointment['appointment_date'])) ?></span>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-tag detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Type</span>
                                        <span class="detail-value"><?= ucwords(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-user detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Assessor</span>
                                        <span class="detail-value"><?= !empty($appointment['assessor_name']) ? esc($appointment['assessor_name']) : 'Any Available' ?></span>
                                    </div>
                                </div>
                                
                                <?php if (!empty($appointment['property_name'])): ?>
                                <div class="detail-item">
                                    <i class="fas fa-home detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Property</span>
                                        <span class="detail-value"><?= esc($appointment['property_name']) ?></span>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="appointment-actions">
                            <button class="action-btn view-btn" title="View Details" onclick="viewAppointment('<?= $appointment['id'] ?>')">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </button>
                            <?php if ($status === 'pending' || $status === 'confirmed'): ?>
                                <button class="action-btn edit-btn" title="Reschedule" onclick="rescheduleAppointment('<?= $appointment['id'] ?>')">
                                    <i class="fas fa-calendar-edit"></i>
                                    <span>Reschedule</span>
                                </button>
                                <button class="action-btn cancel-btn" title="Cancel" onclick="cancelAppointment('<?= $appointment['id'] ?>')">
                                    <i class="fas fa-ban"></i>
                                    <span>Cancel</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-appointments">
                    <div class="empty-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h4>No Appointments Found</h4>
                    <p>You haven't scheduled any appointments yet. Get started by scheduling your first appointment.</p>
                    <button class="btn-primary-modern" onclick="openSimpleAppointmentModal()">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Schedule Your First Appointment</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>