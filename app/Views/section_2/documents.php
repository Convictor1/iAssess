<section id="documents-section" class="content-section">
    <div class="section-header">
        <div class="section-title d-flex align-items-center gap-2">
            <i class="fas fa-file-alt"></i>
            Document Verification
        </div>
        <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
            <div class="input-group" style="flex: 0 0 250px;">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" id="docSearch" class="form-control" placeholder="Search documents...">
            </div>
            <select id="docStatusFilter" class="form-select" style="flex: 0 0 140px;">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="verified">Verified</option>
                <option value="rejected">Rejected</option>
            </select>
            <button class="btn btn-primary" onclick="loadDocuments()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
        </div>

        <!-- View Toggle -->
        <div class="d-flex justify-content-end mb-2">
            <div class="btn-group">
                <button id="docListBtn" class="btn btn-outline-secondary"><i class="fas fa-list"></i></button>
                <button id="docGridBtn" class="btn btn-outline-secondary active"><i class="fas fa-th"></i></button>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div id="documentsDashboard" class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Documents</div>
                        <div id="docTotal" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-file-alt fa-2x text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Pending</div>
                        <div id="docPending" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-clock fa-2x text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Verified</div>
                        <div id="docVerified" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-check fa-2x text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Rejected</div>
                        <div id="docRejected" class="h4 mb-0">0</div>
                    </div>
                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading -->
    <div id="documentsLoading" class="text-center my-3" style="display:none;">
        <div class="spinner-border" role="status"></div>
        <div class="mt-2">Loading documents...</div>
    </div>

    <!-- Documents List View -->
    <div id="documentsListWrapper" style="display: none;">
        <div class="table-responsive">
            <table class="table" id="documentsTable">
                <thead>
                    <tr>
                        <th></th>
                        <th>Document</th>
                        <th>Owner</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="documentsTableBody">
                    <tr>
                        <td colspan="7" class="text-center text-muted">No documents loaded</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Documents Grid View -->
    <div id="documentsGridWrapper">
        <div class="row" id="documentsGrid"></div>
    </div>
</section>

<script>
    // Document Verification System
    let docFilters = {
        search: '',
        status: ''
    };
    let docView = 'grid';

    document.addEventListener('DOMContentLoaded', function() {
        console.log('Document verification system initialized');

        // Setup event listeners
        const search = document.getElementById('docSearch');
        const status = document.getElementById('docStatusFilter');

        if (search) {
            search.addEventListener('input', debounce(e => {
                docFilters.search = e.target.value;
                console.log('Search filter changed:', docFilters.search);
                loadDocuments();
            }, 300));
        }

        if (status) {
            status.addEventListener('change', e => {
                docFilters.status = e.target.value;
                console.log('Status filter changed:', docFilters.status);
                loadDocuments();
            });
        }

        // View toggle event listeners
        const listBtn = document.getElementById('docListBtn');
        const gridBtn = document.getElementById('docGridBtn');

        if (listBtn) {
            listBtn.addEventListener('click', function() {
                switchDocumentView('list');
            });
        }

        if (gridBtn) {
            gridBtn.addEventListener('click', function() {
                switchDocumentView('grid');
            });
        }

        // Load documents on page load
        loadDocuments();
    });

    function switchDocumentView(view) {
        docView = view;
        const listWrapper = document.getElementById('documentsListWrapper');
        const gridWrapper = document.getElementById('documentsGridWrapper');
        const listBtn = document.getElementById('docListBtn');
        const gridBtn = document.getElementById('docGridBtn');

        // Hide all wrappers
        if (listWrapper) listWrapper.style.display = 'none';
        if (gridWrapper) gridWrapper.style.display = 'none';

        // Remove active class from all buttons
        if (listBtn) listBtn.classList.remove('active');
        if (gridBtn) gridBtn.classList.remove('active');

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
        }
    }

    function loadDocuments() {
        console.log('=== loadDocuments() called ===');
        console.log('Loading documents...'); // Debug log
        setLoading('documents', true);

        const params = new URLSearchParams({
            search: docFilters.search,
            status: docFilters.status,
            cb: Date.now()
        });

        const url = '<?= base_url('assessor/documents') ?>?' + params.toString();
        console.log('Fetching from:', url); // Debug log

        // First, let's test if the endpoint is working
        fetch('<?= base_url('assessor/test-documents') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(r => r.json())
            .then(testRes => {
                console.log('Test endpoint response:', testRes); // Debug log

                if (testRes.success) {
                    console.log('Documents table exists:', testRes.data.documents_table_exists);
                    console.log('Total documents:', testRes.data.total_documents);
                    console.log('Sample documents:', testRes.data.sample_documents);

                    if (testRes.data.total_documents === 0) {
                        console.log('No documents found in database');
                        setLoading('documents', false);
                        renderDocuments([]);
                        updateDashboardCards([]);
                        return;
                    }
                }
            })
            .catch(e => console.error('Test endpoint error:', e));

        // Now try to load actual documents
        fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store'
            })
            .then(r => {
                console.log('Response status:', r.status); // Debug log
                return r.json();
            })
            .then(res => {
                console.log('=== Documents Response ===');
                console.log('Response data:', res); // Debug log
                console.log('Documents count:', res.data ? res.data.length : 'No data');
                setLoading('documents', false);

                if (!res.success) {
                    showNotification(res.message || 'Failed to load documents', 'error');
                    return;
                }

                renderDocuments(res.data || []);
                updateDashboardCards(res.data || []);
                initDocLightbox();
            })
            .catch((error) => {
                console.error('Error loading documents:', error); // Debug log
                setLoading('documents', false);
                showNotification('Failed to load documents', 'error');
            });
    }

    function renderDocuments(documents) {
        console.log('Rendering documents:', documents);

        if (documents.length === 0) {
            // Handle empty state for both views
            const tbody = document.getElementById('documentsTableBody');
            const grid = document.getElementById('documentsGrid');
            if (tbody) tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No documents found</td></tr>';
            if (grid) grid.innerHTML = '<div class="col-12"><div class="text-center text-muted py-5">No documents found</div></div>';
            return;
        }

        // keep a reference for preview lookup
        window.lastDocuments = documents;

        // Render list view (table)
        renderDocumentsList(documents);

        // Render grid view (cards)
        renderDocumentsGrid(documents);

        // Show the active view
        const listWrapper = document.getElementById('documentsListWrapper');
        const gridWrapper = document.getElementById('documentsGridWrapper');
        if (docView === 'list') {
            if (listWrapper) listWrapper.style.display = '';
            if (gridWrapper) gridWrapper.style.display = 'none';
        } else {
            if (listWrapper) listWrapper.style.display = 'none';
            if (gridWrapper) gridWrapper.style.display = '';
        }
    }

    function renderDocumentsList(documents) {
        const tbody = document.getElementById('documentsTableBody');
        if (!tbody) return;

        tbody.innerHTML = documents.map(d => `
        <tr>
            <td>
                <button class="btn btn-sm btn-outline-secondary" onclick="togglePropertyDetails(${d.id})">
                    <i class="fas fa-chevron-down" id="chevron-${d.id}"></i>
                </button>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-alt me-2 text-primary"></i>
                    <div>
                        <div class="fw-bold">${d.document_name || d.original_filename || 'Untitled'}</div>
                        <div class="text-muted small">${d.file_size ? formatFileSize(d.file_size) : ''}</div>
                    </div>
                </div>
            </td>
            <td>
                <div class="fw-bold">${d.firstname || ''} ${d.lastname || ''}</div>
                <div class="text-muted small">${d.email || ''}</div>
            </td>
            <td><span class="badge bg-info">${d.document_type || 'Unknown'}</span></td>
            <td><span class="badge bg-${getStatusColor(d.verification_status)}">${d.verification_status || 'pending'}</span></td>
            <td>${formatDate(d.created_at)}</td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="openDocPreview(${d.id})">
                        <i class="fas fa-eye"></i> View
                    </button>
                    ${d.verification_status === 'pending' ? `
                        <button class="btn btn-outline-success" onclick="assessorVerifyDocument(${d.id})">
                            <i class="fas fa-check"></i> Verify
                        </button>
                        <button class="btn btn-outline-danger" onclick="assessorRejectDocument(${d.id})">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    ` : ''}
                </div>
            </td>
        </tr>
        <tr id="property-row-${d.id}" class="property-details-row" style="display: none;">
            <td colspan="7">
                <div class="property-details-card">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary"><i class="fas fa-home me-2"></i>Property Information</h6>
                            <table class="table table-sm table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-muted">Tax Declaration No:</td>
                                        <td><strong>${d.tax_declaration_no || 'N/A'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Property Type:</td>
                                        <td><span class="badge bg-secondary">${d.property_type || 'N/A'}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Address:</td>
                                        <td>${formatPropertyAddress(d)}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-success"><i class="fas fa-chart-area me-2"></i>Property Details</h6>
                            <table class="table table-sm table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-muted">Land Area:</td>
                                        <td>${d.land_area ? d.land_area + ' sqm' : 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Floor Area:</td>
                                        <td>${d.floor_area ? d.floor_area + ' sqm' : 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Property Status:</td>
                                        <td><span class="badge bg-${getPropertyStatusColor(d.property_status)}">${d.property_status || 'N/A'}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Notes:</td>
                                        <td>${d.notes || 'No notes'}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    `).join('');
    }

    function renderDocumentsGrid(documents) {
        const grid = document.getElementById('documentsGrid');
        if (!grid) return;

        grid.innerHTML = documents.map(d => `
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="flex-grow-1">
                            <div class="fw-bold">${d.document_name || d.original_filename || 'Untitled'}</div>
                            <div class="text-muted small mb-2">${d.file_size ? formatFileSize(d.file_size) : ''}</div>
                            <div class="mb-2">
                                <span class="badge bg-info">${d.document_type || 'Unknown'}</span>
                                <span class="badge bg-${getStatusColor(d.verification_status)}">${d.verification_status || 'pending'}</span>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-secondary" onclick="togglePropertyDetails(${d.id})">
                            <i class="fas fa-info-circle"></i>
                        </button>
                    </div>

                    <div class="small mb-2">
                        <i class="fas fa-user me-1"></i><strong>${d.firstname || ''} ${d.lastname || ''}</strong><br>
                        <i class="fas fa-envelope me-1"></i>${d.email || ''}
                    </div>

                    <div id="grid-property-details-${d.id}" class="property-details-card" style="display: none;">
                        <hr>
                        <div class="small">
                            <div class="mb-2">
                                <strong class="text-primary"><i class="fas fa-home me-1"></i>Property:</strong>
                                ${d.tax_declaration_no || 'N/A'}
                            </div>
                            <div class="mb-2">
                                <strong>Type:</strong> <span class="badge bg-secondary">${d.property_type || 'N/A'}</span>
                            </div>
                            <div class="mb-2">
                                <strong>Address:</strong> ${formatPropertyAddress(d)}
                            </div>
                            <div class="mb-2">
                                <strong>Land Area:</strong> ${d.land_area ? d.land_area + ' sqm' : 'N/A'}
                            </div>
                            <div class="mb-2">
                                <strong>Status:</strong> <span class="badge bg-${getPropertyStatusColor(d.property_status)}">${d.property_status || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="openDocPreview(${d.id})">
                        <i class="fas fa-eye me-1"></i>View
                    </button>
                    ${d.verification_status === 'pending' ? `
                        <button class="btn btn-sm btn-outline-success" onclick="assessorVerifyDocument(${d.id})">
                            <i class="fas fa-check me-1"></i>Verify
                        </button>
                        <button class="btn btn-outline-danger" onclick="assessorRejectDocument(${d.id})">
                            <i class="fas fa-times me-1"></i>Reject
                        </button>
                    ` : ''}
                </div>
            </div>
        </div>
    `).join('');
    }

    // Preview helpers
    function openDocPreview(id) {
        try {
            const docs = window.lastDocuments || [];
            const d = docs.find(x => String(x.id) === String(id));
            if (!d) {
                showNotification('Document not found in list', 'error');
                return;
            }

            const mime = (d.file_type || d.mime_type || '').toLowerCase();
            const filename = (d.original_filename || d.document_name || '').toLowerCase();

            // Always use the serve endpoint so paths work regardless of storage
            const href = '<?= base_url('owner/documents/serve') ?>/' + encodeURIComponent(id);

            // PDF → PDF.js if available
            if (mime === 'application/pdf' || filename.endsWith('.pdf')) {
                const viewer = '<?= base_url('pdfjs/web/viewer.html') ?>';
                if (viewer && viewer.indexOf('undefined') === -1) {
                    const url = viewer + '?file=' + encodeURIComponent(href);
                    window.open(url, '_blank');
                } else {
                    window.open(href, '_blank');
                }
                return;
            }

            // Images → GLightbox
            if (mime.startsWith('image/') || /(\.png|\.jpe?g|\.gif|\.webp|\.bmp|\.svg)$/i.test(filename)) {
                try {
                    if (!window.__docLightboxDyn) {
                        window.__docLightboxDyn = GLightbox({
                            zoomable: true,
                            touchNavigation: true
                        });
                    }
                    window.__docLightboxDyn.setElements([{
                        href,
                        type: 'image',
                        title: d.document_name || d.original_filename || 'Preview'
                    }]);
                    window.__docLightboxDyn.open();
                } catch (e) {
                    window.open(href, '_blank');
                }
                return;
            }

            // Other → open new tab
            window.open(href, '_blank');
        } catch (e) {
            console.error(e);
            showNotification('Unable to open preview', 'error');
        }
    }

    function updateDashboardCards(documents) {
        try {
            const total = documents.length;
            const pending = documents.filter(d => d.verification_status === 'pending').length;
            const verified = documents.filter(d => d.verification_status === 'verified').length;
            const rejected = documents.filter(d => d.verification_status === 'rejected').length;

            console.log('Updating dashboard cards:', {
                total,
                pending,
                verified,
                rejected
            });

            document.getElementById('docTotal').textContent = total;
            document.getElementById('docPending').textContent = pending;
            document.getElementById('docVerified').textContent = verified;
            document.getElementById('docRejected').textContent = rejected;
        } catch (e) {
            console.error('Error updating dashboard cards:', e);
        }
    }

    // Initialize GLightbox after render
    function initDocLightbox() {
        try {
            if (window.__docLightbox) {
                window.__docLightbox.destroy();
            }
        } catch (_) {}
        try {
            window.__docLightbox = GLightbox({
                selector: '.glightbox'
            });
        } catch (_) {}
    }

    function assessorVerifyDocument(id) {
        console.log('Verifying document ID:', id);
        if (confirm('Are you sure you want to verify this document?')) {
            console.log('Sending verification request...');
            fetch('<?= base_url('assessor/document/verify') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `document_id=${id}&notes=Document verified by assessor`
                })
                .then(r => {
                    console.log('Response status:', r.status);
                    return r.json();
                })
                .then(res => {
                    console.log('Verification response:', res);
                    if (res.success) {
                        showNotification('Document verified successfully', 'success');
                        console.log('Reloading documents...');
                        forceRefreshDocuments(); // Hard refresh to update the view
                    } else {
                        showNotification(res.message || 'Failed to verify document', 'error');
                    }
                })
                .catch((error) => {
                    console.error('Verification error:', error);
                    showNotification('Failed to verify document', 'error');
                });
        }
    }

    function assessorRejectDocument(id) {
        const reason = prompt('Please provide a rejection reason:');
        if (reason && reason.trim()) {
            fetch('<?= base_url('assessor/document/reject') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `document_id=${id}&reason=${encodeURIComponent(reason.trim())}`
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        showNotification('Document rejected successfully', 'success');
                        forceRefreshDocuments(); // Hard refresh to update the view
                    } else {
                        showNotification(res.message || 'Failed to reject document', 'error');
                    }
                })
                .catch(() => showNotification('Failed to reject document', 'error'));
        }
    }

    // Utility functions
    function getStatusColor(status) {
        switch (status?.toLowerCase()) {
            case 'pending':
                return 'warning';
            case 'verified':
                return 'success';
            case 'rejected':
                return 'danger';
            default:
                return 'info';
        }
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatFileSize(bytes) {
        if (!bytes) return '';
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(1024));
        return Math.round(bytes / Math.pow(1024, i) * 100) / 100 + ' ' + sizes[i];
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

    // Property details utility functions
    function getPropertyStatusColor(status) {
        switch (status?.toLowerCase()) {
            case 'active':
                return 'success';
            case 'inactive':
                return 'secondary';
            case 'under_review':
                return 'warning';
            case 'suspended':
                return 'danger';
            default:
                return 'info';
        }
    }

    function formatPropertyAddress(document) {
        const parts = [];
        if (document.street) parts.push(document.street);
        if (document.barangay) parts.push(`Brgy. ${document.barangay}`);
        if (document.city_municipality) parts.push(document.city_municipality);
        if (document.province) parts.push(document.province);
        return parts.length > 0 ? parts.join(', ') : 'Address not available';
    }

    function togglePropertyDetails(documentId) {
        const propertyRow = document.getElementById(`property-row-${documentId}`);
        const gridDetails = document.getElementById(`grid-property-details-${documentId}`);
        const chevron = document.getElementById(`chevron-${documentId}`);

        if (!propertyRow && !gridDetails) return;

        // Toggle table row details
        if (propertyRow) {
            const isVisible = propertyRow.style.display !== 'none';
            propertyRow.style.display = isVisible ? 'none' : '';
        }

        // Toggle grid card details
        if (gridDetails) {
            const isVisible = gridDetails.style.display !== 'none';
            gridDetails.style.display = isVisible ? 'none' : '';
        }

        // Rotate chevron icon
        if (chevron) {
            chevron.className = chevron.className.includes('fa-chevron-down') ?
                'fas fa-chevron-up' :
                'fas fa-chevron-down';
        }
    }

    // Force refresh documents with cache busting
    function forceRefreshDocuments() {
        console.log('Force refreshing documents...');
        setLoading('documents', true);

        // Clear any stored documents to force fresh load
        window.lastDocuments = null;

        // Clear existing content
        const tbody = document.getElementById('documentsTableBody');
        const grid = document.getElementById('documentsGrid');
        if (tbody) tbody.innerHTML = '';
        if (grid) grid.innerHTML = '';

        // Force reload with cache busting
        setTimeout(() => {
            loadDocuments();
        }, 100);
    }

    // Clear all document filters
    function clearDocumentFilters() {
        docFilters.search = '';
        docFilters.status = '';

        const searchInput = document.getElementById('docSearch');
        const statusSelect = document.getElementById('docStatusFilter');

        if (searchInput) searchInput.value = '';
        if (statusSelect) statusSelect.value = '';

        console.log('Document filters cleared');
        loadDocuments();
    }

    // Enhanced document refresh with better error handling
    function refreshDocuments() {
        console.log('Refreshing documents...');
        setLoading('documents', true);

        // Clear any stored documents to force fresh load
        window.lastDocuments = null;

        loadDocuments();
    }
</script>