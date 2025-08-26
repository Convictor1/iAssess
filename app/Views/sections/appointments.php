<section id="appointments" class="content-section">
    <div class="card">
        <div class="card-body">
            <!-- Appointment Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="d-flex gap-3 flex-wrap">
                        <button class="btn btn-outline-primary btn-sm" onclick="openSimpleAppointmentModal()">
                            <i class="fas fa-plus"></i> New Appointment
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
                <div class="rounded shadow-sm p-3 d-flex align-items-center gap-3" style="background: var(--light-bg);">
                    <i class="fas fa-calendar-week fa-2x text-primary"></i>
                    <div>
                        <div class="fw-bold">Next Appointment:</div>
                        <?php if (!empty($appointments)):
                            $next = null;
                            $currentDateTime = date('Y-m-d H:i:s');
                            foreach ($appointments as $a) {
                                $appointmentDateTime = $a['appointment_date'] . ' ' . ($a['appointment_time'] ?? '00:00:00');
                                if ($appointmentDateTime > $currentDateTime) {
                                    $next = $a;
                                    break;
                                }
                            }
                            ?>
                            <?php if ($next): ?>
                                <span class="text-primary fw-bold"><?= esc($next['title']) ?></span>
                                <span class="badge bg-info ms-2">
                                    <?= date('M d, Y', strtotime($next['appointment_date'])) ?>
                                    <?= date('g:i A', strtotime($next['appointment_time'])) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">No upcoming appointments</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">No appointments scheduled</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Appointment Filters -->
            <div class="row g-2 align-items-end mb-3">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Status</label>
                    <select id="appointmentStatusFilter" class="form-select form-select-sm" onchange="filterAppointments()">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Type</label>
                    <select id="appointmentTypeFilter" class="form-select form-select-sm" onchange="filterAppointments()">
                        <option value="">All Types</option>
                        <option value="site_visit">Site Visit</option>
                        <option value="evaluation">Evaluation</option>
                        <option value="consultation">Consultation</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Priority</label>
                    <select id="appointmentPriorityFilter" class="form-select form-select-sm" onchange="filterAppointments()">
                        <option value="">All Priorities</option>
                        <option value="low">Low</option>
                        <option value="normal">Normal</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small mb-1">From</label>
                            <input type="date" id="appointmentDateFrom" class="form-control form-control-sm" onchange="filterAppointments()">
                        </div>
                        <div class="col-6">
                            <label class="form-label small mb-1">To</label>
                            <input type="date" id="appointmentDateTo" class="form-control form-control-sm" onchange="filterAppointments()">
                        </div>
                    </div>
                </div>
                <div class="col-12 d-flex justify-content-end mt-2">
                    <button class="btn btn-outline-secondary btn-sm" onclick="clearAppointmentFilters()"><i class="fas fa-eraser me-1"></i>Clear Filters</button>
                </div>
            </div>

            <!-- View Toggle Controls -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="fw-bold">Appointment List</div>
                <div class="view-toggle">
                    <button class="view-btn active" onclick="toggleAppointmentView('list')" data-view="list">
                        <i class="fas fa-list"></i> List
                    </button>
                    <button class="view-btn" onclick="toggleAppointmentView('grid')" data-view="grid">
                        <i class="fas fa-th-large"></i> Grid
                    </button>
                    <button class="view-btn" onclick="toggleAppointmentView('calendar')" data-view="calendar">
                        <i class="fas fa-calendar-alt"></i> Calendar
                    </button>
                </div>
            </div>

            <!-- Appointments Table -->
            <div id="appointmentsTableView" class="table-responsive">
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

                                                $priority = strtolower($appointment['priority'] ?? 'normal');
                                                $priorityBadge = [
                                                    'low' => 'info',
                                                    'normal' => 'secondary',
                                                    'high' => 'warning',
                                                    'urgent' => 'danger'
                                                ][$priority] ?? 'secondary';
                                                ?>
                                                <tr data-status="<?= $status ?>" data-priority="<?= $priority ?>" data-type="<?= strtolower($appointment['appointment_type'] ?? '') ?>" data-date="<?= date('Y-m-d', strtotime($appointment['appointment_date'])) ?>">
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span class="fw-bold"><?= esc($appointment['title']) ?></span>
                                                            <div class="text-muted small"><?= esc($appointment['description']) ?></div>
                                                            <?php if (!empty($appointment['notes'])): ?>
                                                                        <div class="text-muted smaller mt-1">
                                                                            <i class="fas fa-sticky-note me-1"></i><?= esc($appointment['notes']) ?>
                                                                        </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column gap-1">
                                                            <span class="badge"
                                                                style="background: var(--light-bg); color: var(--text-color);">
                                                                <i class="far fa-calendar me-1"></i>
                                                                <?= date('M d, Y', strtotime($appointment['appointment_date'])) ?>
                                                            </span>
                                                            <span class="badge bg-light text-dark">
                                                                <i class="far fa-clock me-1"></i>
                                                                <?= date('g:i A', strtotime($appointment['appointment_time'])) ?>
                                                                <small class="ms-1">(<?= $appointment['duration_minutes'] ?> mins)</small>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column gap-1">
                                                            <span class="badge bg-info text-white">
                                                                <?= ucwords(str_replace('_', ' ', $appointment['appointment_type'])) ?>
                                                            </span>
                                                            <span class="badge bg-<?= $priorityBadge ?> bg-opacity-75">
                                                                <i class="fas fa-flag me-1"></i><?= ucfirst($priority) ?>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?= $statusBadge ?>">
                                                            <?= ucfirst($status) ?>
                                                        </span>
                                                        <?php if ($status === 'cancelled' && !empty($appointment['cancellation_reason'])): ?>
                                                                    <div class="text-muted smaller mt-1">
                                                                        <i class="fas fa-info-circle me-1"></i><?= esc($appointment['cancellation_reason']) ?>
                                                                    </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($appointment['assigned_to'])): ?>
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="fas fa-user-tie me-2 text-primary"></i>
                                                                        <span>
                                                                            <?php if (!empty($appointment['assessor_name'])): ?>
                                                                                        <?= esc($appointment['assessor_name']) ?>
                                                                            <?php else: ?>
                                                                                        Assessor #<?= esc($appointment['assigned_to']) ?>
                                                                            <?php endif; ?>
                                                                        </span>
                                                                    </div>
                                                        <?php else: ?>
                                                                    <span class="text-muted"><i class="fas fa-user-clock me-1"></i>Unassigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($appointment['property_id'])): ?>
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="fas fa-home me-2 text-primary"></i>
                                                                        <div>
                                                                            <?php if (!empty($appointment['tax_declaration_no'])): ?>
                                                                                        <div class="fw-bold">TD: <?= esc($appointment['tax_declaration_no']) ?></div>
                                                                                        <?php if (!empty($appointment['property_type'])): ?>
                                                                                                    <small class="text-muted"><?= ucfirst(esc($appointment['property_type'])) ?></small>
                                                                                        <?php endif; ?>
                                                                                        <?php if (!empty($appointment['street']) || !empty($appointment['barangay'])): ?>
                                                                                                    <br><small class="text-muted">
                                                                                                        <?= esc($appointment['street']) ?>
                                                                                                        <?php if (!empty($appointment['barangay'])): ?>
                                                                                                                    , Brgy. <?= esc($appointment['barangay']) ?>
                                                                                                        <?php endif; ?>
                                                                                                    </small>
                                                                                        <?php endif; ?>
                                                                            <?php else: ?>
                                                                                        <span>Property #<?= esc($appointment['property_id']) ?></span>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                        <?php else: ?>
                                                                    <span class="text-muted"><i class="fas fa-times-circle me-1"></i>No Property</span>
                                                        <?php endif; ?>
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

            <!-- Grid View (Initially Hidden) -->
            <div id="appointmentsGridView" class="appointments-grid mt-4" style="display: none;">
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

                                        $priority = strtolower($appointment['priority'] ?? 'normal');
                                        $priorityBadge = [
                                            'low' => 'info',
                                            'normal' => 'secondary',
                                            'high' => 'warning',
                                            'urgent' => 'danger'
                                        ][$priority] ?? 'secondary';
                                        ?>
                                        <div class="card appointment-grid-card mb-3" data-status="<?= $status ?>" data-priority="<?= $priority ?>" data-type="<?= strtolower($appointment['appointment_type'] ?? '') ?>" data-date="<?= date('Y-m-d', strtotime($appointment['appointment_date'])) ?>">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-1"><?= esc($appointment['title']) ?></h6>
                                                    <span class="badge bg-<?= $statusBadge ?>">
                                                        <?= ucfirst($status) ?>
                                                    </span>
                                                </div>
                                                <p class="card-text text-muted small mb-2"><?= esc($appointment['description']) ?></p>

                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <small class="text-muted d-block"><i class="far fa-calendar me-1"></i>Date</small>
                                                        <small><?= date('M d, Y', strtotime($appointment['appointment_date'])) ?></small>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block"><i class="far fa-clock me-1"></i>Time</small>
                                                        <small><?= date('g:i A', strtotime($appointment['appointment_time'])) ?></small>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block"><i class="fas fa-user me-1"></i>Assessor</small>
                                                        <small>
                                                            <?php if (!empty($appointment['assigned_to'])): ?>
                                                                        <?php if (!empty($appointment['assessor_name'])): ?>
                                                                                    <?= esc($appointment['assessor_name']) ?>
                                                                        <?php else: ?>
                                                                                    Assessor #<?= esc($appointment['assigned_to']) ?>
                                                                        <?php endif; ?>
                                                            <?php else: ?>
                                                                        Unassigned
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block"><i class="fas fa-home me-1"></i>Property</small>
                                                        <small>
                                                            <?php if (!empty($appointment['property_id'])): ?>
                                                                        <?php if (!empty($appointment['tax_declaration_no'])): ?>
                                                                                    TD: <?= esc($appointment['tax_declaration_no']) ?>
                                                                                    <?php if (!empty($appointment['property_type'])): ?>
                                                                                                <br><?= ucfirst(esc($appointment['property_type'])) ?>
                                                                                    <?php endif; ?>
                                                                        <?php else: ?>
                                                                                    Property #<?= esc($appointment['property_id']) ?>
                                                                        <?php endif; ?>
                                                            <?php else: ?>
                                                                        No Property
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                </div>

                                                <div class="d-flex gap-2 flex-wrap mb-2">
                                                    <span class="badge bg-info text-white">
                                                        <?= ucwords(str_replace('_', ' ', $appointment['appointment_type'])) ?>
                                                    </span>
                                                    <span class="badge bg-<?= $priorityBadge ?> bg-opacity-75">
                                                        <i class="fas fa-flag me-1"></i><?= ucfirst($priority) ?>
                                                    </span>
                                                </div>

                                                <div class="mt-3 d-flex gap-2">
                                                    <button class="btn btn-info btn-sm" title="View Details" onclick="viewAppointment('<?= $appointment['id'] ?>')">
                                                        <i class="fas fa-eye me-1"></i>View
                                                    </button>
                                                    <?php if ($status === 'pending' || $status === 'confirmed'): ?>
                                                                <button class="btn btn-warning btn-sm" title="Reschedule" onclick="rescheduleAppointment('<?= $appointment['id'] ?>')">
                                                                    <i class="fas fa-calendar-edit me-1"></i>Reschedule
                                                                </button>
                                                                <button class="btn btn-danger btn-sm" title="Cancel" onclick="cancelAppointment('<?= $appointment['id'] ?>')">
                                                                    <i class="fas fa-ban me-1"></i>Cancel
                                                                </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                            <?php endforeach; ?>
                <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                                <div class="fw-bold mb-2">No appointments found</div>
                                <button class="btn btn-primary btn-sm" onclick="openSimpleAppointmentModal()">
                                    <i class="fas fa-calendar-plus"></i> Schedule Your First Appointment
                                </button>
                            </div>
                <?php endif; ?>
            </div>

            <!-- Calendar View (Initially Hidden) -->
            <div id="appointmentsCalendarView" class="appointments-calendar mt-4" style="display: none;">
                <div class="calendar-header mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-outline-secondary btn-sm" onclick="changeCalendarMonth(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <h5 class="mb-0" id="currentMonthYear"></h5>
                        <button class="btn btn-outline-secondary btn-sm" onclick="changeCalendarMonth(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="calendar-grid">
                    <div class="calendar-header-days">
                        <div class="calendar-day-header">Sun</div>
                        <div class="calendar-day-header">Mon</div>
                        <div class="calendar-day-header">Tue</div>
                        <div class="calendar-day-header">Wed</div>
                        <div class="calendar-day-header">Thu</div>
                        <div class="calendar-day-header">Fri</div>
                        <div class="calendar-day-header">Sat</div>
                    </div>
                    <div class="calendar-days" id="calendarDays">
                        <!-- Calendar days will be generated here -->
                    </div>
                </div>
                <div class="selected-day-appointments mt-4" id="selectedDayAppointments" style="display: none;">
                    <h6 id="selectedDayTitle"></h6>
                    <div id="selectedDayAppointmentsList">
                        <!-- Selected day appointments will be shown here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PHP-Rendered Appointment Detail Modals -->
    <?php if (!empty($appointments)): ?>
                <?php foreach ($appointments as $appointment): ?>
                            <?php
                            // Get assessor details
                            $assessorName = 'Not Assigned';
                            if (!empty($appointment['assigned_to'])) {
                                if (!empty($appointment['assessor_name'])) {
                                    $assessorName = $appointment['assessor_name'];
                                } else {
                                    $assessorName = 'Assessor #' . $appointment['assigned_to'];
                                }
                            }

                            // Get property details
                            $propertyDetails = 'No Property Assigned';
                            if (!empty($appointment['property_id'])) {
                                $propertyDetails = 'Property #' . $appointment['property_id'];
                                if (!empty($appointment['tax_declaration_no'])) {
                                    $propertyDetails = 'TD: ' . $appointment['tax_declaration_no'];
                                    if (!empty($appointment['property_type'])) {
                                        $propertyDetails .= ' - ' . ucfirst($appointment['property_type']);
                                    }
                                    if (!empty($appointment['barangay'])) {
                                        $propertyDetails .= ' (Brgy. ' . $appointment['barangay'] . ')';
                                    }
                                }
                            }

                            // Format dates
                            $appointmentDate = date('F d, Y', strtotime($appointment['appointment_date']));
                            $appointmentTime = date('g:i A', strtotime($appointment['appointment_time']));
                            $createdDate = date('M d, Y g:i A', strtotime($appointment['created_at']));
                            $updatedDate = date('M d, Y g:i A', strtotime($appointment['updated_at']));

                            // Status styling
                            $statusClass = [
                                'pending' => 'warning',
                                'confirmed' => 'success',
                                'completed' => 'primary',
                                'cancelled' => 'danger'
                            ][strtolower($appointment['status'])] ?? 'secondary';

                            // Priority styling
                            $priorityClass = [
                                'low' => 'success',
                                'normal' => 'secondary',
                                'high' => 'warning',
                                'urgent' => 'danger'
                            ][strtolower($appointment['priority'])] ?? 'secondary';
                            ?>

                            <div id="appointmentModal<?= $appointment['id'] ?>" class="modal">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4><?= esc($appointment['title']) ?></h4>
                                        <button class="modal-close" onclick="closeModal('appointmentModal<?= $appointment['id'] ?>')">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Status and Type Badges -->
                                        <div class="mb-3">
                                            <span class="badge bg-info"><?= ucwords(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
                                            <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($appointment['status']) ?></span>
                                            <span class="badge bg-<?= $priorityClass ?>"><?= ucfirst($appointment['priority']) ?> Priority</span>
                                        </div>

                                        <!-- Appointment Details Table -->
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th width="30%">Date</th>
                                                    <td><strong><?= $appointmentDate ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <th>Time</th>
                                                    <td><strong><?= $appointmentTime ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <th>Duration</th>
                                                    <td><?= $appointment['duration_minutes'] ?> minutes</td>
                                                </tr>
                                                <?php if (!empty($appointment['location'])): ?>
                                                            <tr>
                                                                <th>Location</th>
                                                                <td><?= esc($appointment['location']) ?></td>
                                                            </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <th>Assigned Assessor</th>
                                                    <td><?= esc($assessorName) ?></td>
                                                </tr>
                                                <?php if (!empty($appointment['transaction_id'])): ?>
                                                            <tr>
                                                                <th>Transaction ID</th>
                                                                <td>#<?= $appointment['transaction_id'] ?></td>
                                                            </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <th>Property</th>
                                                    <td><?= esc($propertyDetails) ?></td>
                                                </tr>
                                                <?php if (!empty($appointment['full_address'])): ?>
                                                            <tr>
                                                                <th>Address</th>
                                                                <td><?= esc($appointment['full_address']) ?></td>
                                                            </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <th>Description</th>
                                                    <td><?= nl2br(esc($appointment['description'] ?: 'No description provided')) ?></td>
                                                </tr>
                                                <?php if (!empty($appointment['notes'])): ?>
                                                            <tr>
                                                                <th>Notes</th>
                                                                <td><?= nl2br(esc($appointment['notes'])) ?></td>
                                                            </tr>
                                                <?php endif; ?>
                                                <?php if (!empty($appointment['cancellation_reason'])): ?>
                                                            <tr>
                                                                <th>Cancellation Reason</th>
                                                                <td><?= nl2br(esc($appointment['cancellation_reason'])) ?></td>
                                                            </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <th>Created</th>
                                                    <td><?= $createdDate ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Last Updated</th>
                                                    <td><?= $updatedDate ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary btn-sm" onclick="closeModal('appointmentModal<?= $appointment['id'] ?>')">
                                            Close
                                        </button>
                                        <?php if (in_array(strtolower($appointment['status']), ['pending', 'confirmed'])): ?>
                                                    <button class="btn btn-warning btn-sm" onclick="rescheduleAppointment('<?= $appointment['id'] ?>')">
                                                        Reschedule
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" onclick="cancelAppointment('<?= $appointment['id'] ?>')">
                                                        Cancel
                                                    </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                <?php endforeach; ?>
    <?php endif; ?>

    <!-- Reschedule Appointment Modal -->
    <div id="rescheduleAppointmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Reschedule Appointment</h4>
                <button class="modal-close" onclick="closeModal('rescheduleAppointmentModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="rescheduleAppointmentForm">
                    <input type="hidden" id="rescheduleAppointmentId" name="appointment_id">

                    <!-- Current Appointment Info Table -->
                    <h6>Current Appointment</h6>
                    <table class="table table-bordered mb-3">
                        <tbody>
                            <tr>
                                <th width="30%">Title</th>
                                <td id="currentTitle">-</td>
                            </tr>
                            <tr>
                                <th>Date & Time</th>
                                <td id="currentDateTime">-</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- New Schedule Table -->
                    <h6>New Schedule</h6>
                    <table class="table table-bordered mb-3">
                        <tbody>
                            <tr>
                                <th width="30%">New Date <span class="text-danger">*</span></th>
                                <td>
                                    <input type="date" class="form-control" id="rescheduleDate" name="new_date" required>
                                </td>
                            </tr>
                            <tr>
                                <th>New Time <span class="text-danger">*</span></th>
                                <td>
                                    <select class="form-control" id="rescheduleTime" name="new_time" required>
                                        <option value="">Select time slot</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th>Reason</th>
                                <td>
                                    <textarea class="form-control" id="rescheduleReason" name="reason" rows="2"
                                        placeholder="Optional: Provide a reason for rescheduling"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <th>Notifications</th>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="notifyAssessor" name="notify_assessor" checked>
                                        <label class="form-check-label" for="notifyAssessor">
                                            Notify assigned assessor about reschedule
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Time Slot Info -->
                    <div id="timeSlotInfo" class="alert alert-warning" style="display: none;">
                        <span id="timeSlotMessage">Please select a date to see available time slots</span>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('rescheduleAppointmentModal')">
                    Close
                </button>
                <button type="button" class="btn btn-danger" onclick="cancelFromReschedule()">
                    Cancel Appointment Instead
                </button>
                <button type="button" class="btn btn-success" id="confirmRescheduleBtn" onclick="confirmReschedule()" disabled>
                    Confirm Reschedule
                </button>
            </div>
        </div>
    </div> <!-- Cancel Appointment Modal -->
    <div id="cancelAppointmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Cancel Appointment</h4>
                <button class="modal-close" onclick="closeModal('cancelAppointmentModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="cancelAppointmentForm">
                    <input type="hidden" id="cancelAppointmentId" name="appointment_id">

                    <div class="alert alert-warning">
                        <strong>Warning:</strong> You are about to cancel this appointment. This action cannot be undone.
                    </div>

                    <!-- Appointment Info -->
                    <div id="cancelAppointmentInfo" class="mb-3">
                        <!-- Appointment details will be populated here -->
                    </div>

                    <!-- Cancellation Details Table -->
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%">Reason for Cancellation <span class="text-danger">*</span></th>
                                <td>
                                    <textarea class="form-control" id="cancellationReason" name="cancellation_reason" rows="4"
                                        placeholder="Please provide a detailed reason for cancelling this appointment (e.g., scheduling conflict, emergency, illness, etc.)" required></textarea>
                                    <small class="text-muted">This reason will be recorded and may be visible to the assigned assessor.</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Notifications</th>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="notifyAssessorCancel" name="notify_assessor" checked>
                                        <label class="form-check-label" for="notifyAssessorCancel">
                                            Notify assigned assessor about cancellation
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('cancelAppointmentModal')">
                    Keep Appointment
                </button>
                <button type="button" class="btn btn-danger" id="confirmCancelBtn" onclick="confirmCancellation()">
                    Cancel Appointment
                </button>
            </div>
        </div>
    </div>

    <script>
        // Global variables for appointment management
        let currentAppointmentData = null;
        let availableTimeSlots = [];

        // Appointment filtering
        function filterAppointments(statusShortcut = null) {
            const searchText = document.getElementById('appointmentSearch')?.value?.toLowerCase() || '';
            const statusFilter = document.getElementById('appointmentStatusFilter')?.value || '';
            const typeFilter = document.getElementById('appointmentTypeFilter')?.value || '';
            const priorityFilter = document.getElementById('appointmentPriorityFilter')?.value || '';
            const dateFrom = document.getElementById('appointmentDateFrom')?.value || '';
            const dateTo = document.getElementById('appointmentDateTo')?.value || '';

            // Map quick buttons to filter
            let effectiveStatus = statusFilter;
            if (statusShortcut === 'upcoming') effectiveStatus = '';
            else if (statusShortcut) effectiveStatus = statusShortcut;

            const inDateRange = (dateStr) => {
                if (!dateFrom && !dateTo) return true;
                if (!dateStr) return false;
                const d = dateStr;
                if (dateFrom && d < dateFrom) return false;
                if (dateTo && d > dateTo) return false;
                return true;
            };

            // Table rows
            document.querySelectorAll('#appointmentsTable tbody tr').forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                const rowType = row.getAttribute('data-type');
                const rowPriority = row.getAttribute('data-priority');
                const rowDate = row.getAttribute('data-date');

                let matchesQuick = true;
                if (statusShortcut === 'upcoming') {
                    matchesQuick = (rowStatus === 'pending' || rowStatus === 'confirmed');
                } else if (statusShortcut) {
                    matchesQuick = (rowStatus === statusShortcut);
                }

                const matchesStatus = !effectiveStatus || rowStatus === effectiveStatus;
                const matchesType = !typeFilter || rowType === typeFilter;
                const matchesPriority = !priorityFilter || rowPriority === priorityFilter;
                const matchesDate = inDateRange(rowDate);
                const matchesSearch = !searchText || row.textContent.toLowerCase().includes(searchText);

                row.style.display = (matchesQuick && matchesStatus && matchesType && matchesPriority && matchesDate && matchesSearch) ? '' : 'none';
            });

            // Grid cards
            document.querySelectorAll('.appointment-grid-card').forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                const cardType = card.getAttribute('data-type');
                const cardPriority = card.getAttribute('data-priority');
                const cardDate = card.getAttribute('data-date');

                let matchesQuick = true;
                if (statusShortcut === 'upcoming') {
                    matchesQuick = (cardStatus === 'pending' || cardStatus === 'confirmed');
                } else if (statusShortcut) {
                    matchesQuick = (cardStatus === statusShortcut);
                }

                const matchesStatus = !effectiveStatus || cardStatus === effectiveStatus;
                const matchesType = !typeFilter || cardType === typeFilter;
                const matchesPriority = !priorityFilter || cardPriority === priorityFilter;
                const matchesDate = inDateRange(cardDate);
                const matchesSearch = !searchText || card.textContent.toLowerCase().includes(searchText);

                card.style.display = (matchesQuick && matchesStatus && matchesType && matchesPriority && matchesDate && matchesSearch) ? '' : 'none';
            });
        }

        function clearAppointmentFilters() {
            const ids = ['appointmentSearch', 'appointmentStatusFilter', 'appointmentTypeFilter', 'appointmentPriorityFilter', 'appointmentDateFrom', 'appointmentDateTo'];
            ids.forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                if (el.tagName === 'INPUT') el.value = '';
                else if (el.tagName === 'SELECT') el.value = '';
            });
            filterAppointments();
        }

        // Toggle appointment view
        function toggleAppointmentView(viewType) {
            const tableView = document.getElementById('appointmentsTableView');
            const gridView = document.getElementById('appointmentsGridView');
            const calendarView = document.getElementById('appointmentsCalendarView');
            const listBtn = document.querySelector('#appointments [data-view="list"]');
            const gridBtn = document.querySelector('#appointments [data-view="grid"]');
            const calendarBtn = document.querySelector('#appointments [data-view="calendar"]');

            if (!tableView || !gridView || !calendarView || !listBtn || !gridBtn || !calendarBtn) {
                console.warn('Toggle view elements not found for appointments');
                return;
            }

            // Hide all views
            tableView.style.display = 'none';
            gridView.style.display = 'none';
            calendarView.style.display = 'none';

            // Remove active class from all buttons
            listBtn.classList.remove('active');
            gridBtn.classList.remove('active');
            calendarBtn.classList.remove('active');

            // Show selected view and activate button
            if (viewType === 'grid') {
                gridView.style.display = 'block';
                gridBtn.classList.add('active');
                localStorage.setItem('appointmentsView', 'grid');
            } else if (viewType === 'calendar') {
                calendarView.style.display = 'block';
                calendarBtn.classList.add('active');
                localStorage.setItem('appointmentsView', 'calendar');
                initializeCalendar();
            } else {
                tableView.style.display = 'block';
                listBtn.classList.add('active');
                localStorage.setItem('appointmentsView', 'list');
            }
        }

        // Load saved view preference on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedView = localStorage.getItem('appointmentsView');
            if (savedView === 'grid') {
                toggleAppointmentView('grid');
            } else if (savedView === 'calendar') {
                toggleAppointmentView('calendar');
            }

            // Set minimum date for reschedule to today
            const today = new Date();
            const minDate = today.toISOString().split('T')[0];
            const rescheduleDate = document.getElementById('rescheduleDate');
            if (rescheduleDate) {
                rescheduleDate.min = minDate;
                rescheduleDate.addEventListener('change', loadAvailableTimeSlots);
            }
        });

        // View appointment details
        function viewAppointment(id) {
            const modalId = 'appointmentModal' + id;
            const modal = document.getElementById(modalId);
            if (modal) {
                openModal(modalId);
            } else {
                showAdvancedNotification('Error', 'Appointment details not found', 'error');
            }
        }

        // Reschedule appointment - improved function
        function rescheduleAppointment(id) {
            if (!id) {
                showAdvancedNotification('Error', 'Invalid appointment ID', 'error');
                return;
            }

            // Find appointment data from the PHP data
            const appointmentsData = <?= json_encode($appointments ?? []) ?>;
            const appointment = appointmentsData.find(apt => apt.id == id);

            if (!appointment) {
                showAdvancedNotification('Error', 'Appointment not found', 'error');
                return;
            }

            // Store current appointment data
            currentAppointmentData = appointment;

            // Populate modal with current appointment info
            document.getElementById('rescheduleAppointmentId').value = appointment.id;
            document.getElementById('currentTitle').textContent = appointment.title || 'Untitled Appointment';

            // Format current date and time
            const currentDate = new Date(appointment.appointment_date + ' ' + (appointment.appointment_time || '00:00:00'));
            const dateStr = currentDate.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            const timeStr = currentDate.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

            document.getElementById('currentDateTime').textContent = `${dateStr} at ${timeStr}`;

            // Reset form
            document.getElementById('rescheduleAppointmentForm').reset();
            document.getElementById('rescheduleAppointmentId').value = appointment.id;
            document.getElementById('rescheduleTime').innerHTML = '<option value="">Select time slot</option>';
            document.getElementById('confirmRescheduleBtn').disabled = true;

            // Show the modal
            openModal('rescheduleAppointmentModal');
        }

        // Load available time slots for selected date
        function loadAvailableTimeSlots() {
            const selectedDate = document.getElementById('rescheduleDate').value;
            const timeSelect = document.getElementById('rescheduleTime');
            const timeSlotInfo = document.getElementById('timeSlotInfo');
            const confirmBtn = document.getElementById('confirmRescheduleBtn');

            if (!selectedDate) {
                timeSelect.innerHTML = '<option value="">Select time slot</option>';
                timeSlotInfo.style.display = 'none';
                confirmBtn.disabled = true;
                return;
            }

            // Show loading state
            timeSelect.innerHTML = '<option value="">Loading time slots...</option>';
            timeSlotInfo.style.display = 'block';
            timeSlotInfo.className = 'alert alert-info';
            document.getElementById('timeSlotMessage').textContent = 'Loading available time slots...';

            // Generate available time slots (8 AM to 5 PM, 30-minute intervals)
            setTimeout(() => {
                const slots = generateTimeSlots();
                timeSelect.innerHTML = '<option value="">Select time slot</option>';

                slots.forEach(slot => {
                    const option = document.createElement('option');
                    option.value = slot.value;
                    option.textContent = slot.label;
                    timeSelect.appendChild(option);
                });

                timeSlotInfo.className = 'alert alert-success';
                document.getElementById('timeSlotMessage').textContent = `${slots.length} time slots available for ${new Date(selectedDate).toLocaleDateString()}`;

                // Enable time selection change handler
                timeSelect.addEventListener('change', validateRescheduleForm);
                validateRescheduleForm();
            }, 500);
        }

        // Generate time slots
        function generateTimeSlots() {
            const slots = [];
            const startHour = 8; // 8 AM
            const endHour = 17; // 5 PM

            for (let hour = startHour; hour < endHour; hour++) {
                for (let minute = 0; minute < 60; minute += 30) {
                    const time24 = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
                    const timeObj = new Date();
                    timeObj.setHours(hour, minute, 0, 0);
                    const time12 = timeObj.toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: true
                    });

                    slots.push({
                        value: time24,
                        label: time12
                    });
                }
            }

            return slots;
        }

        // Validate reschedule form
        function validateRescheduleForm() {
            const date = document.getElementById('rescheduleDate').value;
            const time = document.getElementById('rescheduleTime').value;
            const confirmBtn = document.getElementById('confirmRescheduleBtn');

            const isValid = date && time;
            confirmBtn.disabled = !isValid;

            if (isValid) {
                const selectedDateTime = new Date(date + ' ' + time);
                const currentDateTime = new Date(currentAppointmentData.appointment_date + ' ' + (currentAppointmentData.appointment_time || '00:00:00'));

                if (selectedDateTime.getTime() === currentDateTime.getTime()) {
                    confirmBtn.disabled = true;
                    document.getElementById('timeSlotInfo').style.display = 'block';
                    document.getElementById('timeSlotInfo').className = 'alert alert-warning';
                    document.getElementById('timeSlotMessage').textContent = 'Please select a different date and time than the current appointment.';
                } else {
                    document.getElementById('timeSlotInfo').style.display = 'none';
                }
            }
        }

        // Confirm reschedule
        function confirmReschedule() {
            const form = document.getElementById('rescheduleAppointmentForm');
            const formData = new FormData(form);

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const appointmentId = formData.get('appointment_id');
            const newDate = formData.get('new_date');
            const newTime = formData.get('new_time');
            const reason = formData.get('reason');
            const notifyAssessor = formData.has('notify_assessor');

            showLoading();

            // Create the reschedule request
            const requestData = {
                appointment_id: appointmentId,
                new_date: newDate,
                new_time: newTime,
                reason: reason,
                notify_assessor: notifyAssessor
            };

            fetch('<?= base_url('owner/appointment/reschedule') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        closeModal('rescheduleAppointmentModal');
                        showAdvancedNotification('Success', 'Appointment rescheduled successfully!', 'success');
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to reschedule appointment', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Reschedule error:', error);
                    showAdvancedNotification('Error', 'Failed to reschedule appointment. Please try again.', 'error');
                });
        }

        // Cancel appointment from reschedule modal
        function cancelFromReschedule() {
            if (!currentAppointmentData) {
                showAdvancedNotification('Error', 'No appointment data available', 'error');
                return;
            }

            // Close reschedule modal
            closeModal('rescheduleAppointmentModal');

            // Open cancel modal with the same appointment
            cancelAppointment(currentAppointmentData.id);
        }

        // Cancel appointment - improved function
        function cancelAppointment(id) {
            if (!id) {
                showAdvancedNotification('Error', 'Invalid appointment ID', 'error');
                return;
            }

            // Find appointment data from the PHP data
            const appointmentsData = <?= json_encode($appointments ?? []) ?>;
            const appointment = appointmentsData.find(apt => apt.id == id);

            if (!appointment) {
                showAdvancedNotification('Error', 'Appointment not found', 'error');
                return;
            }

            // Store current appointment data
            currentAppointmentData = appointment;

            // Populate modal with appointment info
            document.getElementById('cancelAppointmentId').value = appointment.id;

            const appointmentDate = new Date(appointment.appointment_date + ' ' + (appointment.appointment_time || '00:00:00'));
            const dateStr = appointmentDate.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            const timeStr = appointmentDate.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

            const appointmentInfo = `
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">${escapeHtml(appointment.title)}</h6>
                        <p class="card-text">${escapeHtml(appointment.description || 'No description')}</p>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Date:</small><br>
                                <strong>${dateStr}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Time:</small><br>
                                <strong>${timeStr}</strong>
                            </div>
                        </div>
                        ${appointment.assessor_name ? `
                            <div class="mt-2">
                                <small class="text-muted">Assessor:</small><br>
                                <strong>${escapeHtml(appointment.assessor_name)}</strong>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;

            document.getElementById('cancelAppointmentInfo').innerHTML = appointmentInfo;

            // Reset form
            document.getElementById('cancelAppointmentForm').reset();
            document.getElementById('cancelAppointmentId').value = appointment.id;

            // Show the modal
            openModal('cancelAppointmentModal');
        }

        // Confirm cancellation
        function confirmCancellation() {
            const form = document.getElementById('cancelAppointmentForm');
            const formData = new FormData(form);

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const appointmentId = formData.get('appointment_id');
            const reason = formData.get('cancellation_reason');
            const notifyAssessor = formData.has('notify_assessor');

            showLoading();

            const requestData = {
                reason: reason,
                notify_assessor: notifyAssessor
            };

            fetch(`<?= base_url('owner/appointment/cancel/') ?>${appointmentId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        closeModal('cancelAppointmentModal');
                        showAdvancedNotification('Success', 'Appointment cancelled successfully!', 'success');
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAdvancedNotification('Error', data.message || 'Failed to cancel appointment', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Cancel error:', error);
                    showAdvancedNotification('Error', 'Failed to cancel appointment. Please try again.', 'error');
                });
        }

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
            return d.toLocaleString('en-PH', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
        }

        // Calendar functionality
        let currentCalendarDate = new Date();
        let appointmentsData = <?= json_encode($appointments ?? []) ?>;

        function initializeCalendar() {
            updateCalendarDisplay();
        }

        function changeCalendarMonth(delta) {
            currentCalendarDate.setMonth(currentCalendarDate.getMonth() + delta);
            updateCalendarDisplay();
        }

        function updateCalendarDisplay() {
            const monthYear = document.getElementById('currentMonthYear');
            const calendarDays = document.getElementById('calendarDays');

            if (!monthYear || !calendarDays) return;

            // Update month/year display
            monthYear.textContent = currentCalendarDate.toLocaleDateString('en-US', {
                month: 'long',
                year: 'numeric'
            });

            // Clear previous days
            calendarDays.innerHTML = '';

            // Get first day of month and number of days
            const firstDay = new Date(currentCalendarDate.getFullYear(), currentCalendarDate.getMonth(), 1);
            const lastDay = new Date(currentCalendarDate.getFullYear(), currentCalendarDate.getMonth() + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay());

            // Generate calendar days
            for (let i = 0; i < 42; i++) {
                const currentDate = new Date(startDate);
                currentDate.setDate(startDate.getDate() + i);

                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';

                // Create day number element
                const dayNumber = document.createElement('div');
                dayNumber.className = 'day-number';
                dayNumber.textContent = currentDate.getDate();
                dayElement.appendChild(dayNumber);

                // Add classes for different states
                if (currentDate.getMonth() !== currentCalendarDate.getMonth()) {
                    dayElement.classList.add('other-month');
                }

                if (isToday(currentDate)) {
                    dayElement.classList.add('today');
                }

                // Check for appointments on this day
                const appointmentsOnDay = getAppointmentsForDate(currentDate);
                if (appointmentsOnDay.length > 0) {
                    dayElement.classList.add('has-appointments');

                    // Create appointments container
                    const appointmentsContainer = document.createElement('div');
                    appointmentsContainer.className = 'day-appointments';

                    // Add each appointment as a small card
                    appointmentsOnDay.forEach((apt, index) => {
                        if (index < 3) { // Limit to 3 appointments visible
                            const aptElement = document.createElement('div');
                            aptElement.className = 'appointment-item';

                            const status = apt.status?.toLowerCase() || 'pending';
                            const statusClass = {
                                'pending': 'warning',
                                'confirmed': 'success',
                                'completed': 'primary',
                                'cancelled': 'danger'
                            } [status] || 'secondary';

                            aptElement.classList.add(`apt-${statusClass}`);

                            // Format time
                            let timeStr = 'All Day';
                            if (apt.appointment_time) {
                                try {
                                    const time = new Date('2000-01-01 ' + apt.appointment_time);
                                    timeStr = time.toLocaleTimeString('en-US', {
                                        hour: 'numeric',
                                        minute: '2-digit',
                                        hour12: true
                                    });
                                } catch (e) {
                                    timeStr = apt.appointment_time.substring(0, 5);
                                }
                            }

                            aptElement.innerHTML = `
                                <div class="apt-time">${timeStr}</div>
                                <div class="apt-title">${escapeHtml(apt.title?.substring(0, 20) || 'Appointment')}</div>
                                <div class="apt-status">${ucwords(status)}</div>
                            `;

                            // Add click event to view appointment
                            aptElement.addEventListener('click', (e) => {
                                e.stopPropagation();
                                viewAppointment(apt.id);
                            });

                            appointmentsContainer.appendChild(aptElement);
                        }
                    });

                    // Add "more" indicator if there are more than 3 appointments
                    if (appointmentsOnDay.length > 3) {
                        const moreElement = document.createElement('div');
                        moreElement.className = 'appointment-more';
                        moreElement.textContent = `+${appointmentsOnDay.length - 3} more`;
                        appointmentsContainer.appendChild(moreElement);
                    }

                    dayElement.appendChild(appointmentsContainer);
                }

                // Add click event for day selection
                dayElement.addEventListener('click', () => selectCalendarDay(currentDate, appointmentsOnDay));

                calendarDays.appendChild(dayElement);
            }
        }

        function isToday(date) {
            const today = new Date();
            return date.toDateString() === today.toDateString();
        }

        function getAppointmentsForDate(date) {
            // Use local date formatting to avoid timezone issues
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const dateStr = `${year}-${month}-${day}`;

            return appointmentsData.filter(apt => {
                // Handle the case where appointment_date might be separate from appointment_time
                let aptDateStr;
                if (apt.appointment_date && apt.appointment_time) {
                    // If we have separate date and time fields
                    aptDateStr = apt.appointment_date.split(' ')[0]; // Get just the date part
                } else if (apt.appointment_date) {
                    // If appointment_date contains the full datetime, extract just the date part
                    aptDateStr = apt.appointment_date.split(' ')[0];
                } else {
                    return false;
                }
                return aptDateStr === dateStr;
            });
        }

        function selectCalendarDay(date, appointments) {
            // Remove previous selection
            document.querySelectorAll('.calendar-day.selected').forEach(day => {
                day.classList.remove('selected');
            });

            // Add selection to clicked day
            event.target.classList.add('selected');

            // Show appointments for selected day
            const selectedDayAppointments = document.getElementById('selectedDayAppointments');
            const selectedDayTitle = document.getElementById('selectedDayTitle');
            const selectedDayList = document.getElementById('selectedDayAppointmentsList');

            if (!selectedDayAppointments || !selectedDayTitle || !selectedDayList) return;

            selectedDayTitle.textContent = date.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            if (appointments.length === 0) {
                selectedDayList.innerHTML = '<p class="text-muted">No appointments scheduled for this day.</p>';
            } else {
                selectedDayList.innerHTML = appointments.map(apt => {
                    const status = apt.status?.toLowerCase() || 'pending';
                    const statusClass = {
                        'pending': 'warning',
                        'confirmed': 'success',
                        'completed': 'primary',
                        'cancelled': 'danger'
                    } [status] || 'secondary';

                    return `
                        <div class="selected-day-appointment border rounded p-2 mb-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${escapeHtml(apt.title)}</h6>
                                    <p class="mb-1 text-muted small">${escapeHtml(apt.description || '')}</p>
                                    <div class="small">
                                        <i class="fas fa-clock me-1"></i>
                                        ${apt.appointment_time ? 
                                            new Date('2000-01-01 ' + apt.appointment_time).toLocaleTimeString('en-US', {
                                                hour: '2-digit',
                                                minute: '2-digit',
                                                hour12: true
                                            }) :
                                            new Date(apt.appointment_date).toLocaleTimeString('en-US', {
                                                hour: '2-digit',
                                                minute: '2-digit',
                                                hour12: true
                                            })
                                        }
                                        ${apt.duration_minutes ? `(${apt.duration_minutes} mins)` : ''}
                                    </div>
                                    ${apt.assessor_name ? `
                                        <div class="small text-muted">
                                            <i class="fas fa-user me-1"></i>Assessor: ${escapeHtml(apt.assessor_name)}
                                        </div>
                                    ` : ''}
                                </div>
                                <div class="ms-2">
                                    <span class="badge bg-${statusClass}">${ucwords(status)}</span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-info btn-sm me-2" onclick="viewAppointment('${apt.id}')">
                                    <i class="fas fa-eye me-1"></i>View
                                </button>
                                ${(status === 'pending' || status === 'confirmed') ? `
                                    <button class="btn btn-warning btn-sm me-2" onclick="rescheduleAppointment('${apt.id}')">
                                        <i class="fas fa-calendar-edit me-1"></i>Reschedule
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="cancelAppointment('${apt.id}')">
                                        <i class="fas fa-ban me-1"></i>Cancel
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    `;
                }).join('');
            }

            selectedDayAppointments.style.display = 'block';
        }
    </script>
</section>

<style>
    /* Appointments Grid View Styles */
    .appointments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1rem;
    }

    .appointment-grid-card {
        border: 1px solid #eaeaea;
        transition: box-shadow 0.2s ease;
    }

    .appointment-grid-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Calendar View Styles */
    .appointments-calendar {
        max-width: 100%;
        margin: 0 auto;
    }

    .calendar-grid {
        background: white;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        overflow: hidden;
    }

    .calendar-header-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

    .calendar-day-header {
        padding: 12px 8px;
        text-align: center;
        font-weight: 600;
        color: #495057;
        font-size: 14px;
    }

    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }

    .calendar-day {
        position: relative;
        min-height: 120px;
        border-right: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
        padding: 4px;
        cursor: pointer;
        transition: background-color 0.2s ease;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .calendar-day:nth-child(7n) {
        border-right: none;
    }

    .calendar-day:hover {
        background-color: #f8f9fa;
    }

    .calendar-day.other-month {
        background-color: #f8f9fa;
        color: #6c757d;
        cursor: default;
    }

    .calendar-day.other-month .day-appointments {
        opacity: 0.5;
    }

    .calendar-day.today {
        background-color: #e3f2fd;
        font-weight: bold;
        color: #1976d2;
    }

    .calendar-day.selected {
        background-color: #007bff;
        color: white;
    }

    .calendar-day.has-appointments {
        background-color: #fff9e6;
    }

    .calendar-day.has-appointments.today {
        background-color: #e3f2fd;
    }

    .calendar-day.has-appointments.selected {
        background-color: #0056b3;
    }

    /* Day number styling */
    .day-number {
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 2px;
        color: #495057;
    }

    .calendar-day.today .day-number {
        color: #1976d2;
    }

    .calendar-day.selected .day-number {
        color: white;
    }

    .calendar-day.other-month .day-number {
        color: #adb5bd;
    }

    /* Appointment items inside calendar days */
    .day-appointments {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1px;
        overflow: hidden;
    }

    .appointment-item {
        background: white;
        border-radius: 3px;
        padding: 2px 4px;
        font-size: 10px;
        line-height: 1.2;
        border-left: 3px solid #007bff;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 1px;
    }

    .appointment-item:hover {
        transform: scale(1.02);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        z-index: 10;
    }

    .appointment-item.apt-warning {
        border-left-color: #ffc107;
        background: #fff8e1;
    }

    .appointment-item.apt-success {
        border-left-color: #28a745;
        background: #e8f5e8;
    }

    .appointment-item.apt-primary {
        border-left-color: #007bff;
        background: #e3f2fd;
    }

    .appointment-item.apt-danger {
        border-left-color: #dc3545;
        background: #fde8e8;
    }

    .apt-time {
        font-weight: bold;
        color: #495057;
        font-size: 9px;
    }

    .apt-title {
        font-weight: 500;
        color: #212529;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .apt-status {
        font-size: 8px;
        color: #6c757d;
        text-transform: uppercase;
        font-weight: bold;
    }

    .appointment-more {
        background: #6c757d;
        color: white;
        border-radius: 3px;
        padding: 1px 4px;
        font-size: 9px;
        text-align: center;
        margin-top: 1px;
    }

    .appointment-indicator {
        position: absolute;
        top: 4px;
        right: 4px;
        background: #007bff;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
    }

    .calendar-day.selected .appointment-indicator {
        background: #fff;
        color: #007bff;
    }

    .selected-day-appointments {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
    }

    .selected-day-appointment {
        background: white;
        transition: box-shadow 0.2s ease;
    }

    .selected-day-appointment:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* View Toggle Styles for Appointments */
    #appointments .view-toggle {
        display: flex;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        overflow: hidden;
    }

    #appointments .view-btn {
        background: #fff;
        border: none;
        padding: 8px 12px;
        color: #6c757d;
        transition: all 0.2s ease;
        cursor: pointer;
        font-size: 13px;
    }

    #appointments .view-btn:hover {
        background: #f8f9fa;
        color: #495057;
    }

    #appointments .view-btn.active {
        background: #007bff;
        color: #fff;
    }

    #appointments .view-btn:not(:last-child) {
        border-right: 1px solid #dee2e6;
    }

    @media (max-width: 768px) {
        .appointments-grid {
            grid-template-columns: 1fr;
        }

        .calendar-day {
            min-height: 80px;
            font-size: 12px;
            padding: 2px;
        }

        .calendar-day-header {
            padding: 8px 4px;
            font-size: 12px;
        }

        #appointments .view-btn {
            padding: 6px 8px;
            font-size: 12px;
        }

        .appointment-item {
            font-size: 9px;
            padding: 1px 2px;
        }

        .apt-time {
            font-size: 8px;
        }

        .apt-title {
            font-size: 9px;
        }

        .apt-status {
            font-size: 7px;
        }

        .day-number {
            font-size: 12px;
        }
    }

    /* ================================ */
    /* DARK THEME SUPPORT - REMOVED */
    /* All dark theme styles are now handled by appointments.css */
    /* ================================ */
</style>