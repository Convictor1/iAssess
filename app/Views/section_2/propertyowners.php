<section id="property-owners-section" class="content-section">
    <div class="section-header">
        <div class="section-title">
            <i class="fas fa-users me-2"></i>
            Property Owners
        </div>
        <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
            <div class="search-box">
                <input type="text" id="ownersSearch" placeholder="Search owners by name or email"
                    class="form-control">
                <i class="fas fa-search"></i>
            </div>
            <select id="ownersStatusFilter" class="form-select w-auto">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <input type="text" id="ownersBarangayFilter" class="form-control"
                placeholder="Filter by Barangay" style="width: 220px;">
            <button class="btn btn-primary" onclick="loadOwners()"><i
                    class="fas fa-sync-alt me-1"></i>Refresh</button>
        </div>
    </div>

    <div class="d-flex justify-content-between mb-2">
        <button id="addOwnerBtn" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Add
            Owner</button>
        <div class="btn-group" role="group">
            <button id="ownersListBtn" class="btn btn-outline-secondary"><i
                    class="fas fa-list"></i></button>
            <button id="ownersGridBtn" class="btn btn-outline-secondary active"><i
                    class="fas fa-th"></i></button>
        </div>
    </div>

    <div id="addOwnerForm" class="card mb-3" style="display: none;">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-3"><input type="text" id="newOwnerFirstname" class="form-control"
                        placeholder="First name"></div>
                <div class="col-md-3"><input type="text" id="newOwnerLastname" class="form-control"
                        placeholder="Last name"></div>
                <div class="col-md-3"><input type="email" id="newOwnerEmail" class="form-control"
                        placeholder="Email"></div>
                <div class="col-md-2"><input type="text" id="newOwnerPhone" class="form-control"
                        placeholder="Phone"></div>
                <div class="col-md-1 d-grid"><button id="createOwnerSubmit"
                        class="btn btn-success">Save</button></div>
            </div>
            <small class="text-muted">A temporary password will be generated automatically.</small>
        </div>
    </div>

    <div id="ownersDashboard" class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Owners</div>
                            <div id="ownersTotal" class="h4 mb-0">0</div>
                        </div>
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">With Properties</div>
                            <div id="ownersWithProperties" class="h4 mb-0">0</div>
                        </div>
                        <i class="fas fa-home fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Transactions</div>
                            <div id="ownersActiveTransactions" class="h4 mb-0">0</div>
                        </div>
                        <i class="fas fa-exchange-alt fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Pending Appointments</div>
                            <div id="ownersPendingAppointments" class="h4 mb-0">0</div>
                        </div>
                        <i class="fas fa-calendar-check fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="ownersLoading" class="text-center my-4" style="display:none;">
        <div class="spinner-border" role="status"></div>
        <div class="mt-2">Loading property owners...</div>
    </div>

    <div id="ownersListWrapper" style="display: none;">
        <div class="table-responsive">
            <table class="table" id="ownersTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Properties</th>
                        <th>Transactions</th>
                        <th>Appointments</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="ownersTableBody"></tbody>
            </table>
        </div>
    </div>

    <div id="ownersGridWrapper">
        <div class="row" id="ownersGrid"></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted" id="ownersPaginationInfo"></div>
        <nav>
            <ul class="pagination mb-0" id="ownersPagination"></ul>
        </nav>
    </div>
</section>

<script>
    // ================= Property Owners: Listing, Filters, Pagination, CRUD =================
    let ownersPage = 1;
    let ownersLimit = 12;
    let ownersViewMode = 'grid';
    let ownersFilters = {
        search: '',
        status: '',
        barangay: ''
    };

    document.addEventListener('DOMContentLoaded', function() {
        const listBtn = document.getElementById('ownersListBtn');
        const gridBtn = document.getElementById('ownersGridBtn');
        const addBtn = document.getElementById('addOwnerBtn');
        const addForm = document.getElementById('addOwnerForm');

        if (listBtn && gridBtn) {
            listBtn.addEventListener('click', function() {
                ownersViewMode = 'list';
                const listWrap = document.getElementById('ownersListWrapper');
                const gridWrap = document.getElementById('ownersGridWrapper');
                if (listWrap && gridWrap) {
                    listWrap.style.display = '';
                    gridWrap.style.display = 'none';
                }
                listBtn.classList.add('active');
                gridBtn.classList.remove('active');
            });
            gridBtn.addEventListener('click', function() {
                ownersViewMode = 'grid';
                const listWrap = document.getElementById('ownersListWrapper');
                const gridWrap = document.getElementById('ownersGridWrapper');
                if (listWrap && gridWrap) {
                    listWrap.style.display = 'none';
                    gridWrap.style.display = '';
                }
                gridBtn.classList.add('active');
                listBtn.classList.remove('active');
            });
        }

        if (addBtn && addForm) {
            addBtn.addEventListener('click', function() {
                addForm.style.display = addForm.style.display === 'none' ? '' : 'none';
            });
        }

        const searchEl = document.getElementById('ownersSearch');
        const statusEl = document.getElementById('ownersStatusFilter');
        const brgyEl = document.getElementById('ownersBarangayFilter');
        if (searchEl) searchEl.addEventListener('input', debounce(function(e) {
            ownersFilters.search = e.target.value;
            ownersPage = 1;
            loadOwners();
        }, 300));
        if (statusEl) statusEl.addEventListener('change', function(e) {
            ownersFilters.status = e.target.value;
            ownersPage = 1;
            loadOwners();
        });
        if (brgyEl) brgyEl.addEventListener('input', debounce(function(e) {
            ownersFilters.barangay = e.target.value;
            ownersPage = 1;
            loadOwners();
        }, 300));

        const createBtn = document.getElementById('createOwnerSubmit');
        if (createBtn) createBtn.addEventListener('click', function() {
            const payload = new URLSearchParams({
                firstname: (document.getElementById('newOwnerFirstname')?.value || ''),
                lastname: (document.getElementById('newOwnerLastname')?.value || ''),
                email: (document.getElementById('newOwnerEmail')?.value || ''),
                phone: (document.getElementById('newOwnerPhone')?.value || ''),
                status: 'active'
            });
            fetch('<?= base_url('assessor/property-owner/create') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: payload.toString()
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        showNotification('Owner created. Temporary password: ' + (res.temp_password || ''), 'success');
                        ownersPage = 1;
                        loadOwners();
                        const fn = document.getElementById('newOwnerFirstname');
                        if (fn) fn.value = '';
                        const ln = document.getElementById('newOwnerLastname');
                        if (ln) ln.value = '';
                        const em = document.getElementById('newOwnerEmail');
                        if (em) em.value = '';
                        const ph = document.getElementById('newOwnerPhone');
                        if (ph) ph.value = '';
                        if (addForm) addForm.style.display = 'none';
                    } else {
                        showNotification(res.message || 'Failed to create owner', 'error');
                    }
                })
                .catch(() => showNotification('Failed to create owner', 'error'));
        });

        // Initial load
        loadOwners();
    });

    function loadOwners() {
        setLoading('owners', true);
        const params = new URLSearchParams({
            limit: ownersLimit,
            page: ownersPage,
            search: ownersFilters.search,
            status: ownersFilters.status,
            barangay: ownersFilters.barangay,
            all: 'true'
        });
        fetch('<?= base_url('assessor/property-owners') ?>?' + params.toString(), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(r => r.json())
            .then(res => {
                setLoading('owners', false);
                if (!res.success) {
                    showNotification(res.message || 'Failed to load owners', 'error');
                    return;
                }
                renderOwners(res.data || []);
                renderOwnersPagination(res.pagination);
                updateOwnersDashboard(res.data || [], res.pagination);
            })
            .catch(() => {
                setLoading('owners', false);
                showNotification('Failed to load owners', 'error');
            });
    }

    function renderOwners(owners) {
        // List view
        const tbody = document.getElementById('ownersTableBody');
        if (tbody) tbody.innerHTML = (owners || []).map(o => `
                        <tr>
                            <td><strong>${o.firstname || ''} ${o.lastname || ''}</strong></td>
                            <td>${o.email || ''}</td>
                            <td>${o.phone || ''}</td>
                            <td>${o.total_properties || 0}</td>
                            <td>${o.total_transactions || 0}</td>
                            <td>${o.total_appointments || 0}</td>
                            <td><span class="badge bg-${o.status === 'active' ? 'success' : 'secondary'}">${o.status || ''}</span></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="editOwner(${o.id})">Edit</button>
                                    <button class="btn btn-outline-danger" onclick="deleteOwner(${o.id})">Delete</button>
                                    <button class="btn btn-outline-success" onclick="openOwnerChat(${o.id}, '${o.firstname || ''} ${o.lastname || ''}')"><i class="fas fa-comments me-1"></i>Chat</button>
                                </div>
                            </td>
                        </tr>
                    `).join('');

        // Grid view
        const grid = document.getElementById('ownersGrid');
        if (grid) grid.innerHTML = (owners || []).map(o => `
                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold">${o.firstname || ''} ${o.lastname || ''}</div>
                                            <div class="text-muted small">${o.email || ''}</div>
                                        </div>
                                        <span class="badge bg-${o.status === 'active' ? 'success' : 'secondary'}">${o.status || ''}</span>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-between text-center">
                                        <div>
                                            <div class="h5 mb-0">${o.total_properties || 0}</div>
                                            <div class="text-muted small">Properties</div>
                                        </div>
                                        <div>
                                            <div class="h5 mb-0">${o.total_transactions || 0}</div>
                                            <div class="text-muted small">Transactions</div>
                                        </div>
                                        <div>
                                            <div class="h5 mb-0">${o.total_appointments || 0}</div>
                                            <div class="text-muted small">Appts</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editOwner(${o.id})"><i class="fas fa-edit me-1"></i>Edit</button>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-success" onclick="openOwnerChat(${o.id}, '${o.firstname || ''} ${o.lastname || ''}')"><i class="fas fa-comments me-1"></i>Chat</button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteOwner(${o.id})"><i class="fas fa-trash me-1"></i>Delete</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('');

        // Respect current view
        const listWrap = document.getElementById('ownersListWrapper');
        const gridWrap = document.getElementById('ownersGridWrapper');
        if (ownersViewMode === 'grid') {
            if (listWrap) listWrap.style.display = 'none';
            if (gridWrap) gridWrap.style.display = '';
        } else {
            if (listWrap) listWrap.style.display = '';
            if (gridWrap) gridWrap.style.display = 'none';
        }
    }

    function renderOwnersPagination(p) {
        const info = document.getElementById('ownersPaginationInfo');
        const ul = document.getElementById('ownersPagination');
        if (!p) {
            if (info) info.textContent = '';
            if (ul) ul.innerHTML = '';
            return;
        }
        if (info) info.textContent = `Page ${p.current_page} of ${p.total_pages} • ${p.total_items} owners`;
        const items = [];
        const prevDisabled = p.current_page <= 1 ? ' disabled' : '';
        items.push(`<li class="page-item${prevDisabled}"><a class="page-link" href="#" onclick="changeOwnersPage(${p.current_page - 1}); return false;">Prev</a></li>`);
        const start = Math.max(1, p.current_page - 2);
        const end = Math.min(p.total_pages, p.current_page + 2);
        for (let i = start; i <= end; i++) {
            items.push(`<li class="page-item ${i === p.current_page ? 'active' : ''}"><a class="page-link" href="#" onclick="changeOwnersPage(${i}); return false;">${i}</a></li>`);
        }
        const nextDisabled = p.current_page >= p.total_pages ? ' disabled' : '';
        items.push(`<li class="page-item${nextDisabled}"><a class="page-link" href="#" onclick="changeOwnersPage(${p.current_page + 1}); return false;">Next</a></li>`);
        if (ul) ul.innerHTML = items.join('');
    }

    function changeOwnersPage(p) {
        if (p < 1) return;
        ownersPage = p;
        loadOwners();
    }

    function editOwner(id) {
        const firstname = prompt('First name');
        if (firstname === null) return;
        const lastname = prompt('Last name');
        if (lastname === null) return;
        const email = prompt('Email');
        if (email === null) return;
        const phone = prompt('Phone');
        if (phone === null) return;
        const payload = new URLSearchParams({
            firstname,
            lastname,
            email,
            phone
        });
        fetch('<?= base_url('assessor/property-owner/update') ?>/' + id, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: payload.toString()
        }).then(r => r.json()).then(res => {
            if (res.success) {
                showNotification('Owner updated', 'success');
                loadOwners();
            } else {
                showNotification(res.message || 'Update failed', 'error');
            }
        }).catch(() => showNotification('Update failed', 'error'));
    }

    function deleteOwner(id) {
        if (!confirm('Mark this owner as inactive?')) return;
        fetch('<?= base_url('assessor/property-owner/delete') ?>/' + id, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(r => r.json()).then(res => {
            if (res.success) {
                showNotification('Owner marked inactive', 'success');
                loadOwners();
            } else {
                showNotification(res.message || 'Delete failed', 'error');
            }
        }).catch(() => showNotification('Delete failed', 'error'));
    }

    function updateOwnersDashboard(owners, pagination) {
        try {
            const total = (pagination && pagination.total_items) ? pagination.total_items : (owners ? owners.length : 0);
            const withProps = (owners || []).reduce((acc, o) => acc + ((o.total_properties || 0) > 0 ? 1 : 0), 0);
            const activeTx = (owners || []).reduce((acc, o) => acc + (o.active_transactions || 0), 0);
            const pendingAppt = (owners || []).reduce((acc, o) => acc + (o.pending_appointments || 0), 0);
            const el = (id, val) => {
                const e = document.getElementById(id);
                if (e) e.textContent = val;
            };
            el('ownersTotal', total);
            el('ownersWithProperties', withProps);
            el('ownersActiveTransactions', activeTx);
            el('ownersPendingAppointments', pendingAppt);
        } catch (e) {}
    }
</script>