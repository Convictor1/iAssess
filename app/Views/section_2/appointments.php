<section id="appointments-section" class="content-section">
    <div class="section-header">
        <div class="section-title d-flex align-items-center gap-2">
            <i class="fas fa-calendar-check"></i>
            Appointments
        </div>
        <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
            <div class="input-group" style="flex: 0 0 250px;">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" id="apptSearch" class="form-control" placeholder="Search title, owner, or address">
            </div>
            <select id="apptStatusFilter" class="form-select" style="flex: 0 0 140px;">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="rescheduled">Rescheduled</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
                <option value="no_show">No Show</option>
            </select>
            <select id="apptTypeFilter" class="form-select" style="flex: 0 0 160px;">
                <option value="">All Types</option>
                <option value="consultation">Consultation</option>
                <option value="document_submission">Document Submission</option>
                <option value="property_inspection">Property Inspection</option>
                <option value="meeting">Meeting</option>
                <option value="other">Other</option>
            </select>
            <select id="apptPriorityFilter" class="form-select" style="flex: 0 0 130px;">
                <option value="">All Priority</option>
                <option value="low">Low</option>
                <option value="normal">Normal</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
            </select>
            <input type="date" id="apptDateFrom" class="form-control" style="flex: 0 0 140px;">
            <input type="date" id="apptDateTo" class="form-control" style="flex: 0 0 140px;">
            <button class="btn btn-primary" onclick="loadAppointments()"><i
                    class="fas fa-sync-alt me-1"></i>Refresh</button>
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
    <div id="appointmentsLoading" class="text-center my-3" style="display:none;">
        <div class="spinner-border" role="status"></div>
        <div class="mt-2">Loading appointments...</div>
    </div>

    <!-- Calendar / List Toggle -->
    <div class="d-flex justify-content-end mb-2">
        <div class="btn-group">
            <button id="apptListBtn" class="btn btn-outline-secondary"><i class="fas fa-list"></i></button>
            <button id="apptGridBtn" class="btn btn-outline-secondary active"><i class="fas fa-th"></i></button>
            <button id="apptCalendarBtn" class="btn btn-outline-secondary"><i class="fas fa-calendar-alt"></i></button>
        </div>
    </div>

    <div id="appointmentsCalendarWrapper" style="display: none;">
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
        <div id="appointmentsCalendar"></div>
        <div class="selected-day-appointments mt-4" id="selectedDayAppointments" style="display: none;">
            <h6 id="selectedDayTitle"></h6>
            <div id="selectedDayAppointmentsList">
                <!-- Selected day appointments will be shown here -->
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


<script>
    // ================= Appointments: Listing, Filters, Pagination =================
    let apptPage = 1;
    let apptLimit = 12;
    let apptView = 'grid';
    let apptFilters = { search: '', status: '', type: '', priority: '', date_from: '', date_to: '' };
    let calendar = null;
    let currentCalendarDate = new Date();

    document.addEventListener('DOMContentLoaded', function () {
        const listBtn = document.getElementById('apptListBtn');
        const gridBtn = document.getElementById('apptGridBtn');
        const calendarBtn = document.getElementById('apptCalendarBtn');

        if (listBtn && gridBtn && calendarBtn) {
            listBtn.addEventListener('click', function () {
                switchAppointmentView('list');
            });
            gridBtn.addEventListener('click', function () {
                switchAppointmentView('grid');
            });
            calendarBtn.addEventListener('click', function () {
                switchAppointmentView('calendar');
            });
        }

        const qs = (id) => document.getElementById(id);
        const s = qs('apptSearch');
        const st = qs('apptStatusFilter');
        const ty = qs('apptTypeFilter');
        const pr = qs('apptPriorityFilter');
        const df = qs('apptDateFrom');
        const dt = qs('apptDateTo');
        if (s) s.addEventListener('input', debounce(e => { apptFilters.search = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); }, 300));
        if (st) st.addEventListener('change', e => { apptFilters.status = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
        if (ty) ty.addEventListener('change', e => { apptFilters.type = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
        if (pr) pr.addEventListener('change', e => { apptFilters.priority = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
        if (df) df.addEventListener('change', e => { apptFilters.date_from = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
        if (dt) dt.addEventListener('change', e => {
            apptFilters.date_to = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive();
        });

        loadAppointments();
    });

    function loadAppointments() {
        setLoading('appointments', true);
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
                setLoading('appointments', false);
                if (!res.success) { showNotification(res.message || 'Failed to load appointments', 'error'); return; }
                renderAppointments(res.appointments || []);
                renderAppointmentsPagination(res.pagination);
            })
            .catch(() => { setLoading('appointments', false); showNotification('Failed to load appointments', 'error'); });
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

    // Calendar Functions
    function switchAppointmentView(view) {
        apptView = view;
        const listWrapper = document.getElementById('appointmentsListWrapper');
        const gridWrapper = document.getElementById('appointmentsGridWrapper');
        const calendarWrapper = document.getElementById('appointmentsCalendarWrapper');
        const listBtn = document.getElementById('apptListBtn');
        const gridBtn = document.getElementById('apptGridBtn');
        const calendarBtn = document.getElementById('apptCalendarBtn');

        // Hide all wrappers
        if (listWrapper) listWrapper.style.display = 'none';
        if (gridWrapper) gridWrapper.style.display = 'none';
        if (calendarWrapper) calendarWrapper.style.display = 'none';

        // Remove active class from all buttons
        if (listBtn) listBtn.classList.remove('active');
        if (gridBtn) gridBtn.classList.remove('active');
        if (calendarBtn) calendarBtn.classList.remove('active');

        // Show selected wrapper and activate button
        switch (view) {
            case 'list':
                if (listWrapper) listWrapper.style.display = '';
                if (listBtn) listBtn.classList.add('active');
                break;
            case 'grid':
                if (gridWrapper) gridWrapper.style.display = '';
                if (gridBtn) gridBtn.classList.add('active');
                break;
            case 'calendar':
                if (calendarWrapper) calendarWrapper.style.display = '';
                if (calendarBtn) calendarBtn.classList.add('active');
                initializeCalendar();
                break;
        }
    }

    function initializeCalendar() {
        if (calendar) {
            calendar.destroy();
        }

        const calendarEl = document.getElementById('appointmentsCalendar');
        if (!calendarEl) return;

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            initialDate: currentCalendarDate,
            headerToolbar: false, // We'll use custom header
            height: 'auto',
            dayMaxEvents: 3,
            eventClick: function (info) {
                showDayAppointments(info.event.start);
            },
            events: function (info, successCallback, failureCallback) {
                // Load appointments for the visible date range
                loadCalendarAppointments(info.start, info.end, successCallback);
            }
        });

        calendar.render();
        updateCalendarHeader();
    }

    function loadCalendarAppointments(start, end, successCallback) {
        const params = new URLSearchParams({
            start: start.toISOString().split('T')[0],
            end: end.toISOString().split('T')[0],
            search: apptFilters.search,
            status: apptFilters.status,
            type: apptFilters.type,
            priority: apptFilters.priority
        });

        fetch('<?= base_url('assessor/appointments') ?>?' + params.toString(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(res => {
                if (res.success && res.appointments) {
                    const events = res.appointments.map(apt => ({
                        id: apt.id,
                        title: apt.title || 'Appointment',
                        start: apt.appointment_date + 'T' + (apt.appointment_time || '00:00:00'),
                        end: apt.appointment_date + 'T' + (apt.appointment_time || '00:00:00'),
                        backgroundColor: getStatusColor(apt.status),
                        borderColor: getStatusColor(apt.status),
                        extendedProps: {
                            status: apt.status,
                            type: apt.appointment_type,
                            priority: apt.priority,
                            owner: apt.owner_name,
                            description: apt.description
                        }
                    }));
                    successCallback(events);
                } else {
                    successCallback([]);
                }
            })
            .catch(() => {
                successCallback([]);
            });
    }

    function changeCalendarMonth(delta) {
        currentCalendarDate.setMonth(currentCalendarDate.getMonth() + delta);
        if (calendar) {
            calendar.gotoDate(currentCalendarDate);
            updateCalendarHeader();
        }
    }

    function updateCalendarHeader() {
        const monthYearEl = document.getElementById('currentMonthYear');
        if (monthYearEl) {
            monthYearEl.textContent = currentCalendarDate.toLocaleDateString('en-US', {
                month: 'long',
                year: 'numeric'
            });
        }
    }
    function showDayAppointments(date) {
        const selectedDayAppointments = document.getElementById('selectedDayAppointments');
        const selectedDayTitle = document.getElementById('selectedDayTitle');
        const selectedDayList = document.getElementById('selectedDayAppointmentsList');

        if (!selectedDayAppointments || !selectedDayTitle || !selectedDayList) return;

        const dateStr = date.toISOString().split('T')[0];
        selectedDayTitle.textContent = date.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Get appointments for the selected day
        const params = new URLSearchParams({
            start: dateStr,
            end: dateStr,
            search: apptFilters.search,
            status: apptFilters.status,
            type: apptFilters.type,
            priority: apptFilters.priority
        });

        fetch('<?= base_url('assessor/appointments') ?>?' + params.toString(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(res => {
                if (res.success && res.appointments && res.appointments.length > 0) {
                    selectedDayList.innerHTML = res.appointments.map(apt => `
                                <div class="selected-day-appointment">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">${apt.title || 'Untitled Appointment'}</h6>
                                            <p class="mb-1 text-muted small">${apt.description || ''}</p>
                                            <div class="small">
                                                <i class="fas fa-clock me-1"></i>
                                                ${apt.appointment_time ?
                            new Date('2000-01-01 ' + apt.appointment_time).toLocaleTimeString('en-US', {
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true
                            }) :
                            'All Day'
                        }
                                                ${apt.duration_minutes ? `(${apt.duration_minutes} mins)` : ''}
                                            </div>
                                            <div class="small text-muted">
                                                <i class="fas fa-user me-1"></i>Owner: ${apt.owner_name || 'Unknown'}
                                            </div>
                                        </div>
                                        <div class="ms-2">
                                            <span class="badge bg-${getStatusColor(apt.status)}">${apt.status}</span>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-outline-success btn-sm me-2" onclick="updateAppointmentStatus(${apt.id}, 'confirmed')">
                                            <i class="fas fa-check me-1"></i>Confirm
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm me-2" onclick="updateAppointmentStatus(${apt.id}, 'cancelled')">
                                            <i class="fas fa-ban me-1"></i>Cancel
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm" onclick="updateAppointmentStatus(${apt.id}, 'completed')">
                                            <i class="fas fa-flag-checkered me-1"></i>Complete
                                        </button>
                                    </div>
                                </div>
                            `).join('');
                } else {
                    selectedDayList.innerHTML = '<p class="text-muted">No appointments scheduled for this day.</p>';
                }
                selectedDayAppointments.style.display = 'block';
            })
            .catch(() => {
                selectedDayList.innerHTML = '<p class="text-muted">Failed to load appointments for this day.</p>';
                selectedDayAppointments.style.display = 'block';
            });
    }

    function refreshCalendarIfActive() {
        if (apptView === 'calendar' && calendar) {
            calendar.refetchEvents();
        }
    }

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