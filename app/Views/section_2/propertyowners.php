<section id="property-owners-section" class="content-section">
    <div class="section-header">
        <div class="section-title">
            <i class="fas fa-users me-2"></i>
            Property Owners
        </div>
        <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
            <div class="search-box">
                <input type="text" id="ownersSearch" placeholder="Search owners by name or email" class="form-control">
                <i class="fas fa-search"></i>
            </div>
            <select id="ownersStatusFilter" class="form-select w-auto">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <button class="btn btn-primary" onclick="loadOwners()"><i class="fas fa-sync-alt me-1"></i>Refresh</button>
        </div>
    </div>

    <div class="d-flex justify-content-between mb-2">
        <button id="addOwnerBtn" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Add
            Owner</button>
        <div class="btn-group" role="group">
            <button id="ownersListBtn" class="btn btn-outline-secondary active"><i class="fas fa-list"></i></button>
            <button id="ownersGridBtn" class="btn btn-outline-secondary"><i class="fas fa-th"></i></button>
        </div>
    </div>

    <div id="addOwnerForm" class="card mb-3" style="display: none;">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-3"><input type="text" id="newOwnerFirstname" class="form-control"
                        placeholder="First name"></div>
                <div class="col-md-3"><input type="text" id="newOwnerLastname" class="form-control"
                        placeholder="Last name"></div>
                <div class="col-md-3"><input type="email" id="newOwnerEmail" class="form-control" placeholder="Email">
                </div>
                <div class="col-md-2"><input type="text" id="newOwnerPhone" class="form-control" placeholder="Phone">
                </div>
                <div class="col-md-1 d-grid"><button id="createOwnerSubmit" class="btn btn-success">Save</button></div>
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
                            <div id="ownersTotal" class="h4 mb-0">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </div>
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
                            <div id="ownersWithProperties" class="h4 mb-0">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </div>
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
                            <div id="ownersActiveTransactions" class="h4 mb-0">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </div>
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
                            <div class="text-muted small">Total Appointments</div>
                            <div id="ownersTotalAppointments" class="h4 mb-0">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </div>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="ownersLoading" class="text-center my-4" style="display:none;">
        <div class="spinner-border" role="status"></div>
        <div class="mt-2">Loading property owners...</div>
    </div>

    <div id="ownersListWrapper">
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
                <tbody id="ownersTableBody">
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Loading property owners...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div id="ownersGridWrapper" style="display: none;">
        <div class="row" id="ownersGrid">
            <div class="col-12">
                <div class="text-center text-muted py-4">
                    <div class="spinner-border me-2" role="status"></div>
                    Loading property owners...
                </div>
            </div>
        </div>
    </div>

</section>

<!-- User Details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDetailsModalLabel">
                    <i class="fas fa-user me-2"></i>User Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="userDetailsContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="editUserBtn" style="display: none;">
                    <i class="fas fa-edit me-1"></i>Edit User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">
                    <i class="fas fa-user-edit me-2"></i>Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" id="editUserId" name="id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editFirstname" class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="editFirstname" name="firstname" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editLastname" class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="editLastname" name="lastname" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editPhone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="editPhone" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label for="editStatus" class="form-label">Status</label>
                            <select class="form-select" id="editStatus" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editBarangay" class="form-label">Barangay</label>
                            <input type="text" class="form-control" id="editBarangay" name="barangay">
                        </div>
                        <div class="col-md-6">
                            <label for="editCity" class="form-label">City</label>
                            <input type="text" class="form-control" id="editCity" name="city">
                        </div>
                        <div class="col-md-6">
                            <label for="editProvince" class="form-label">Province</label>
                            <input type="text" class="form-control" id="editProvince" name="province">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveUserBtn">
                    <i class="fas fa-save me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // ================= Property Owners: Full API-Based Rendering =================
    let ownersViewMode = 'list';
    let currentOwnersData = [];

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function () {
        loadOwnersData();
        setupEventListeners();
    });

    // Setup event listeners
    function setupEventListeners() {
        // View toggle buttons
        const listBtn = document.getElementById('ownersListBtn');
        const gridBtn = document.getElementById('ownersGridBtn');

        if (listBtn) listBtn.addEventListener('click', () => switchOwnersView('list'));
        if (gridBtn) gridBtn.addEventListener('click', () => switchOwnersView('grid'));

        // Add owner form
        const addBtn = document.getElementById('addOwnerBtn');
        const addForm = document.getElementById('addOwnerForm');
        const createBtn = document.getElementById('createOwnerSubmit');

        if (addBtn && addForm) {
            addBtn.addEventListener('click', () => {
                addForm.style.display = addForm.style.display === 'none' ? 'block' : 'none';
            });
        }

        if (createBtn) {
            createBtn.addEventListener('click', createOwner);
        }

        // Edit form submission
        const saveBtn = document.getElementById('saveUserBtn');
        if (saveBtn) {
            saveBtn.addEventListener('click', saveOwnerChanges);
        }

        // Search and filters
        const searchEl = document.getElementById('ownersSearch');
        const statusEl = document.getElementById('ownersStatusFilter');

        if (searchEl) searchEl.addEventListener('input', debounce(loadOwnersData, 300));
        if (statusEl) statusEl.addEventListener('change', loadOwnersData);
    }

    // Load all owners data from API
    function loadOwnersData() {
        showLoading();

        const params = new URLSearchParams({
            search: document.getElementById('ownersSearch')?.value || '',
            status: document.getElementById('ownersStatusFilter')?.value || ''
        });

        fetch('<?= base_url('assessor/property-owners') ?>?' + params.toString(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentOwnersData = data.data || [];
                    renderOwnersTable(currentOwnersData);
                    renderOwnersGrid(currentOwnersData);
                    updateDashboardCards(currentOwnersData);
                } else {
                    showError('Failed to load property owners: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error loading owners:', error);
                showError('Failed to load property owners');
            });
    }

    // Show loading state
    function showLoading() {
        const tbody = document.getElementById('ownersTableBody');
        const grid = document.getElementById('ownersGrid');

        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        Loading property owners...
                    </td>
                </tr>
            `;
        }

        if (grid) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="text-center text-muted py-4">
                        <div class="spinner-border me-2" role="status"></div>
                        Loading property owners...
                    </div>
                </div>
            `;
        }

        // Update dashboard cards with loading
        updateDashboardLoading();
    }

    // Show error state
    function showError(message) {
        const tbody = document.getElementById('ownersTableBody');
        const grid = document.getElementById('ownersGrid');

        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ${message}
                    </td>
                </tr>
            `;
        }

        if (grid) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="text-center text-danger py-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ${message}
                    </div>
                </div>
            `;
        }
    }

    // Render owners table
    function renderOwnersTable(owners) {
        const tbody = document.getElementById('ownersTableBody');
        if (!tbody) return;

        if (!owners || owners.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-muted">No property owners found</td>
                </tr>
            `;
            return;
        }

        const html = owners.map(owner => {
            const name = `${owner.firstname || ''} ${owner.lastname || ''}`.trim();
            const statusClass = (owner.status || 'inactive') === 'active' ? 'success' : 'secondary';

            return `
                <tr>
                    <td><strong>${escapeHtml(name)}</strong></td>
                    <td>${escapeHtml(owner.email || '')}</td>
                    <td>${escapeHtml(owner.phone || '')}</td>
                    <td>${owner.total_properties || 0}</td>
                    <td>${owner.total_transactions || 0}</td>
                    <td>${owner.total_appointments || 0}</td>
                    <td>
                        <span class="badge bg-${statusClass}">${escapeHtml(owner.status || 'inactive')}</span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-info" onclick="viewOwnerDetails(${owner.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-primary" onclick="editOwner(${owner.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="deleteOwner(${owner.id})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.innerHTML = html;
    }

    // Render owners grid
    function renderOwnersGrid(owners) {
        const grid = document.getElementById('ownersGrid');
        if (!grid) return;

        if (!owners || owners.length === 0) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <p>No property owners found</p>
                    </div>
                </div>
            `;
            return;
        }

        const html = owners.map(owner => {
            const name = `${owner.firstname || ''} ${owner.lastname || ''}`.trim();
            const statusClass = (owner.status || 'inactive') === 'active' ? 'success' : 'secondary';

            return `
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">${escapeHtml(name)}</div>
                                    <div class="text-muted small">${escapeHtml(owner.email || '')}</div>
                                </div>
                                <span class="badge bg-${statusClass}">${escapeHtml(owner.status || 'inactive')}</span>
                            </div>
                            <div class="mt-3 d-flex justify-content-between text-center">
                                <div>
                                    <div class="h5 mb-0">${owner.total_properties || 0}</div>
                                    <div class="text-muted small">Properties</div>
                                </div>
                                <div>
                                    <div class="h5 mb-0">${owner.total_transactions || 0}</div>
                                    <div class="text-muted small">Transactions</div>
                                </div>
                                <div>
                                    <div class="h5 mb-0">${owner.total_appointments || 0}</div>
                                    <div class="text-muted small">Appts</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button class="btn btn-sm btn-outline-primary" onclick="editOwner(${owner.id})">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteOwner(${owner.id})">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        grid.innerHTML = html;
    }

    // Update dashboard cards
    function updateDashboardCards(owners) {
        const total = owners ? owners.length : 0;
        const withProps = (owners || []).reduce((acc, o) => acc + ((o.total_properties || 0) > 0 ? 1 : 0), 0);

        // Ensure values are treated as numbers, not strings
        const totalTx = (owners || []).reduce((acc, o) => {
            const val = parseInt(o.total_transactions) || 0;
            return acc + val;
        }, 0);

        const totalAppt = (owners || []).reduce((acc, o) => {
            const val = parseInt(o.total_appointments) || 0;
            return acc + val;
        }, 0);

        updateDashboardCard('ownersTotal', total);
        updateDashboardCard('ownersWithProperties', withProps);
        updateDashboardCard('ownersActiveTransactions', totalTx);
        updateDashboardCard('ownersTotalAppointments', totalAppt);
    }

    // Update individual dashboard card
    function updateDashboardCard(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.innerHTML = value;
        }
    }

    // Update dashboard cards with loading state
    function updateDashboardLoading() {
        updateDashboardCard('ownersTotal', '<div class="spinner-border spinner-border-sm me-2" role="status"></div>Loading...');
        updateDashboardCard('ownersWithProperties', '<div class="spinner-border spinner-border-sm me-2" role="status"></div>Loading...');
        updateDashboardCard('ownersActiveTransactions', '<div class="spinner-border spinner-border-sm me-2" role="status"></div>Loading...');
        updateDashboardCard('ownersTotalAppointments', '<div class="spinner-border spinner-border-sm me-2" role="status"></div>Loading...');
    }

    // View switching
    function switchOwnersView(mode) {
        ownersViewMode = mode;
        const listWrap = document.getElementById('ownersListWrapper');
        const gridWrap = document.getElementById('ownersGridWrapper');
        const listBtn = document.getElementById('ownersListBtn');
        const gridBtn = document.getElementById('ownersGridBtn');

        if (mode === 'grid') {
            if (listWrap) listWrap.style.display = 'none';
            if (gridWrap) gridWrap.style.display = '';
            if (listBtn) listBtn.classList.remove('active');
            if (gridBtn) gridBtn.classList.add('active');
        } else {
            if (listWrap) listWrap.style.display = '';
            if (gridWrap) gridWrap.style.display = 'none';
            if (listBtn) listBtn.classList.add('active');
            if (gridBtn) gridBtn.classList.remove('active');
        }
    }

    // Create new owner
    function createOwner() {
        const firstname = document.getElementById('newOwnerFirstname')?.value.trim();
        const lastname = document.getElementById('newOwnerLastname')?.value.trim();
        const email = document.getElementById('newOwnerEmail')?.value.trim();
        const phone = document.getElementById('newOwnerPhone')?.value.trim();

        if (!firstname || !lastname || !email) {
            alert('Please fill in all required fields');
            return;
        }

        const payload = new URLSearchParams({
            firstname,
            lastname,
            email,
            phone,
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
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Owner created successfully!');
                    // Clear form
                    document.getElementById('newOwnerFirstname').value = '';
                    document.getElementById('newOwnerLastname').value = '';
                    document.getElementById('newOwnerEmail').value = '';
                    document.getElementById('newOwnerPhone').value = '';
                    document.getElementById('addOwnerForm').style.display = 'none';
                    // Reload data
                    loadOwnersData();
                } else {
                    alert('Failed to create owner: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error creating owner:', error);
                alert('Failed to create owner');
            });
    }

    // Save owner changes
    function saveOwnerChanges() {
        const form = document.getElementById('editUserForm');
        const formData = new FormData(form);
        const userId = formData.get('id');

        const payload = new URLSearchParams();
        for (let [key, value] of formData.entries()) {
            if (key !== 'id') {
                payload.append(key, value);
            }
        }

        fetch('<?= base_url('assessor/property-owner/update') ?>/' + userId, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: payload.toString()
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User updated successfully');
                    bootstrap.Modal.getInstance(document.getElementById('editUserModal')).hide();
                    loadOwnersData();
                } else {
                    alert('Update failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error updating owner:', error);
                alert('Update failed');
            });
    }

    // View owner details
    function viewOwnerDetails(id) {
        const modal = new bootstrap.Modal(document.getElementById('userDetailsModal'));
        const content = document.getElementById('userDetailsContent');
        const editBtn = document.getElementById('editUserBtn');

        content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        editBtn.style.display = 'none';
        modal.show();

        fetch('<?= base_url('assessor/property-owner') ?>/' + id, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data && data.data.user) {
                    const user = data.data.user;
                    const properties = data.data.properties || [];
                    content.innerHTML = generateUserDetailsHTML(user, properties);
                    editBtn.style.display = 'inline-block';
                    editBtn.onclick = () => openEditModal(user);
                } else {
                    content.innerHTML = '<div class="alert alert-danger">Failed to load user details</div>';
                }
            })
            .catch(error => {
                console.error('Error loading user details:', error);
                content.innerHTML = '<div class="alert alert-danger">Failed to load user details</div>';
            });
    }

    // Generate user details HTML
    function generateUserDetailsHTML(user, properties) {
        return `
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr><td><strong>Name:</strong></td><td>${escapeHtml((user.firstname || '') + ' ' + (user.lastname || ''))}</td></tr>
                                <tr><td><strong>Email:</strong></td><td>${escapeHtml(user.email || '')}</td></tr>
                                <tr><td><strong>Phone:</strong></td><td>${escapeHtml(user.phone || '')}</td></tr>
                                <tr><td><strong>Alt Phone:</strong></td><td>${escapeHtml(user.alt_phone || 'N/A')}</td></tr>
                                <tr><td><strong>Status:</strong></td><td><span class="badge bg-${user.status === 'active' ? 'success' : 'secondary'}">${escapeHtml(user.status || '')}</span></td></tr>
                                <tr><td><strong>Role:</strong></td><td>${escapeHtml(user.role || '')}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Address Information</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr><td><strong>Barangay:</strong></td><td>${escapeHtml(user.barangay || 'N/A')}</td></tr>
                                <tr><td><strong>City:</strong></td><td>${escapeHtml(user.city || 'N/A')}</td></tr>
                                <tr><td><strong>Province:</strong></td><td>${escapeHtml(user.province || 'N/A')}</td></tr>
                                <tr><td><strong>Address Line 1:</strong></td><td>${escapeHtml(user.address_line1 || 'N/A')}</td></tr>
                                <tr><td><strong>Address Line 2:</strong></td><td>${escapeHtml(user.address_line2 || 'N/A')}</td></tr>
                                <tr><td><strong>Zip Code:</strong></td><td>${escapeHtml(user.zip_code || 'N/A')}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-home me-2"></i>Properties (${properties.length})</h6>
                        </div>
                        <div class="card-body">
                            ${properties.length > 0 ? `
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>TD No.</th>
                                                <th>Title No.</th>
                                                <th>Type</th>
                                                <th>Street</th>
                                                <th>Barangay</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${properties.map(prop => `
                                                <tr>
                                                    <td>${escapeHtml(prop.tax_declaration_no || 'N/A')}</td>
                                                    <td>${escapeHtml(prop.title_number || 'N/A')}</td>
                                                    <td><span class="badge bg-info">${escapeHtml(prop.property_type || 'N/A')}</span></td>
                                                    <td>${escapeHtml(prop.street || 'N/A')}</td>
                                                    <td>${escapeHtml(prop.barangay || 'N/A')}</td>
                                                    <td><span class="badge bg-${prop.status === 'active' ? 'success' : 'secondary'}">${escapeHtml(prop.status || 'N/A')}</span></td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            ` : '<p class="text-muted">No properties found</p>'}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Open edit modal
    function openEditModal(user) {
        // Hide details modal if it's open
        const detailsModal = bootstrap.Modal.getInstance(document.getElementById('userDetailsModal'));
        if (detailsModal) {
            detailsModal.hide();
        }

        // Handle both data structures (from current list vs detailed API response)
        const userId = user.user_id || user.id;
        const firstname = user.firstname || '';
        const lastname = user.lastname || '';
        const email = user.email || '';
        const phone = user.phone || '';
        const status = user.status || 'active';
        const barangay = user.barangay || '';
        const city = user.city || '';
        const province = user.province || '';

        // Fill the edit form
        document.getElementById('editUserId').value = userId;
        document.getElementById('editFirstname').value = firstname;
        document.getElementById('editLastname').value = lastname;
        document.getElementById('editEmail').value = email;
        document.getElementById('editPhone').value = phone;
        document.getElementById('editStatus').value = status;
        document.getElementById('editBarangay').value = barangay;
        document.getElementById('editCity').value = city;
        document.getElementById('editProvince').value = province;

        const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
        editModal.show();
    }

    // Edit owner
    function editOwner(id) {
        // Try to get user data from current owners list first
        const currentOwner = currentOwnersData.find(owner => owner.id == id);

        if (currentOwner) {
            // Use data from current list to open edit modal
            openEditModal(currentOwner);
        } else {
            // Fallback to API call if not found in current data
            fetch('<?= base_url('assessor/property-owner') ?>/' + id, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data && data.data.user) {
                        openEditModal(data.data.user);
                    } else {
                        alert('Failed to load user details: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error loading user details:', error);
                    alert('Failed to load user details: Network error');
                });
        }
    }

    // Delete owner
    function deleteOwner(id) {
        if (!confirm('Mark this owner as inactive?')) return;

        fetch('<?= base_url('assessor/property-owner/delete') ?>/' + id, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Owner marked inactive');
                    loadOwnersData(); // Refresh data instead of page reload
                } else {
                    alert('Delete failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error deleting owner:', error);
                alert('Delete failed');
            });
    }

    // Utility functions
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function (m) { return map[m]; });
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Refresh function for refresh button
    function loadOwners() {
        // Show loading state immediately
        showLoading();

        // Add visual feedback to refresh button
        const refreshBtn = document.querySelector('button[onclick="loadOwners()"]');
        const originalText = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Refreshing...';
        refreshBtn.disabled = true;

        // Load fresh data
        loadOwnersData();

        // Reset button after a short delay
        setTimeout(() => {
            refreshBtn.innerHTML = originalText;
            refreshBtn.disabled = false;
        }, 1000);
    }
</script>