<section id="assessments-section" class="content-section">
    <div class="section-header">
        <div class="section-title d-flex align-items-center gap-2">
            <i class="fas fa-balance-scale text-primary"></i>
            <h4 class="mb-0">Property Assessments</h4>
        </div>
        <div class="section-actions">
            <div class="search-box">
                <input type="text" id="assessmentSearch" placeholder="Search by tax declaration, address or owner"
                    class="form-control">
                <i class="fas fa-search"></i>
            </div>
            <select id="assessmentStatusFilter" class="form-select" style="width: 150px;">
                <option value="">All Status</option>
                <option value="pending_assessment">Pending Assessment</option>
                <option value="unassessed">Unassessed</option>
                <option value="approved">Approved</option>
                <option value="draft">Draft</option>
                <option value="pending_assessment">Pending Assessment</option>
                <option value="unassessed">Unassessed</option>
                <option value="assessed">Assessed</option>
            </select>
            <select id="assessmentTypeFilter" class="form-select" style="width: 150px;">
                <option value="">All Types</option>
                <option value="residential">Residential</option>
                <option value="commercial">Commercial</option>
                <option value="industrial">Industrial</option>
                <option value="agricultural">Agricultural</option>
            </select>
            <div class="btn-group">
                <button id="assessmentListBtn" class="btn btn-outline-secondary"
                    onclick="switchAssessmentView('list')"><i class="fas fa-list"></i></button>
                <button id="assessmentGridBtn" class="btn btn-outline-secondary active"
                    onclick="switchAssessmentView('grid')"><i class="fas fa-th"></i></button>
            </div>

            <button class="btn btn-primary" onclick="refreshAssessments()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>

        </div>
    </div>

    <!-- Assessment Dashboard Cards -->
    <div id="assessmentDashboard" class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Properties</div>
                        <div id="assessmentTotal" class="h4 mb-0">
                            <?= isset($stats['total']) ? (int) $stats['total'] : 0 ?>
                        </div>
                    </div>
                    <i class="fas fa-home fa-2x text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Approved Assessments</div>
                        <?php
                        $approvedAssessmentsCount = isset($stats['approved_assessments']) ? (int) $stats['approved_assessments'] : 0;
                        if ($approvedAssessmentsCount === 0 && !empty($properties) && is_array($properties)) {
                            foreach ($properties as $pp) {
                                $assessmentStatus = $pp['assessment_status'] ?? null;
                                if ($assessmentStatus === 'approved') {
                                    $approvedAssessmentsCount++;
                                }
                            }
                        }
                        ?>
                        <div id="assessmentApprovedAssessments" class="h4 mb-0"><?= (int) $approvedAssessmentsCount ?>
                        </div>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Pending Assessment</div>
                        <?php
                        $pendingAssessmentCount = 0;
                        if (!empty($properties) && is_array($properties)) {
                            // Count properties that don't have assessments (missing from assessments table)
                            foreach ($properties as $pp) {
                                $propertyId = $pp['id'] ?? null;
                                $assessmentStatus = $pp['assessment_status'] ?? null;

                                // Check if this property has assessment data
                                $hasAssessment = !empty($pp['assessment_id']) ||
                                    ($assessmentStatus && $assessmentStatus !== 'unassessed') ||
                                    !empty($pp['assessment_number']) ||
                                    !empty($pp['last_assessment_date']);

                                if (!$hasAssessment) {
                                    $pendingAssessmentCount++;
                                }
                            }
                        }
                        ?>
                        <div id="assessmentPending" class="h4 mb-0"><?= (int) $pendingAssessmentCount ?></div>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">With Images</div>
                        <div id="assessmentWithImages" class="h4 mb-0">
                            <?= isset($stats['with_images']) ? (int) $stats['with_images'] : 0 ?>
                        </div>
                    </div>
                    <i class="fas fa-camera fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>



    <div class="assessment-container">
        <div class="loading-spinner text-center" id="assessmentLoading" style="display: none;">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
        </div>

        <div id="assessmentListWrapper" style="display: none;">
            <div class="assessment-table-container" id="assessmentTable">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Owner</th>
                            <th>Tax Declaration</th>
                            <th>Status</th>
                            <th>Images</th>
                            <th>Last Assessment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="assessmentTableBody"></tbody>
                </table>
            </div>
        </div>

        <div id="assessmentGridWrapper">
            <?php if (!empty($properties) && is_array($properties)): ?>
                <?php
                $statusColors = [
                    'approved' => 'success',
                    'draft' => 'secondary',
                    'pending_assessment' => 'warning',
                    'unassessed' => 'warning',
                    'assessed' => 'success',
                    'rejected' => 'danger',
                    'revised' => 'info'
                ];
                ?>
                <div class="row">
                    <?php foreach ($properties as $p): ?>
                        <?php
                        $assessmentStatus = $p['assessment_status'] ?? 'unassessed';
                        $statusColor = $statusColors[$assessmentStatus] ?? 'secondary';
                        ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-0 shadow-sm hover-shadow">
                                <div class="property-image-display position-relative"
                                    style="height: 180px; border-radius: 8px 8px 0 0; overflow: hidden;">
                                    <?php if (!empty($p['image_paths'])): ?>
                                        <?php $paths = explode('|', $p['image_paths']); ?>
                                        <img src="<?= base_url() . '/' . esc($paths[0]) ?>" class="d-block w-100"
                                            style="height:180px;object-fit:cover;"
                                            onerror="this.onerror=null;this.src='<?= base_url('public/asset/img/property-default.jpg') ?>';">
                                        <div class="image-counter position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-dark bg-opacity-75 text-white"><i
                                                    class="fas fa-camera me-1"></i><?= (int) ($p['image_count'] ?? 0) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center h-100"
                                            style="background:#f8f9fa;">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-image fa-3x mb-2"></i>
                                                <div class="small">No Images</div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-header bg-transparent border-0 pb-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                            <i class="fas fa-home me-1"></i><?= esc($p['property_type'] ?? 'Property') ?>
                                        </span>
                                        <span
                                            class="badge bg-<?= $statusColor ?> px-3 py-2 fw-semibold text-uppercase"><?= str_replace('_', ' ', $assessmentStatus) ?></span>
                                    </div>
                                </div>
                                <div class="card-body pt-2">
                                    <div class="mb-2"><strong><?= esc($p['street'] ?? 'No street address') ?></strong></div>
                                    <div class="text-muted mb-2"><?= esc($p['barangay'] ?? '') ?></div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <small class="text-muted d-block">Tax Declaration</small>
                                            <span
                                                class="badge bg-info bg-opacity-10 text-info"><?= esc($p['tax_declaration_no'] ?? 'N/A') ?></span>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Images</small>
                                            <?php $hasImg = (int) ($p['image_count'] ?? 0) > 0; ?>
                                            <span
                                                class="badge bg-<?= $hasImg ? 'success' : 'secondary' ?> bg-opacity-10 text-<?= $hasImg ? 'success' : 'secondary' ?>">
                                                <i class="fas fa-camera me-1"></i><?= (int) ($p['image_count'] ?? 0) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-outline-info btn-sm flex-fill"
                                            onclick="viewPropertyDetails(<?= (int) $p['id'] ?>)"><i
                                                class="fas fa-eye me-1"></i>View Details</button>
                                        <button class="btn btn-primary btn-sm flex-fill"
                                            onclick="openAssessmentModal(<?= (int) $p['id'] ?>)"><i
                                                class="fas fa-balance-scale me-1"></i>Assess</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="row" id="assessmentGrid"></div>
            <?php endif; ?>
        </div>

        <div id="noAssessmentProperties" class="text-center py-5" style="display: none;">
            <i class="fas fa-home fa-3x text-muted mb-3"></i>
            <h5>No Properties Found</h5>
            <p class="text-muted">There are no properties matching your criteria.</p>
        </div>
    </div>
</section>

<!-- Property Assessment Modal -->
<div class="modal fade" id="assessmentModal" tabindex="-1" aria-labelledby="assessmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="assessmentModalLabel">
                    <i class="fas fa-balance-scale me-2"></i>Property Assessment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body" id="assessmentModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border" role="status"></div>
                    <div class="mt-2">Loading assessment form...</div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Assessment will be saved with current status
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-success" id="saveAssessmentBtn" onclick="saveAssessment()">
                            <i class="fas fa-save me-1"></i>Save Assessment
                        </button>
                        <button type="button" class="btn btn-primary" id="approveAssessmentBtn"
                            onclick="approveAssessment()" style="display: none;">
                            <i class="fas fa-check me-1"></i>Approve Assessment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assessor Property View Modal (headerless card style) -->
<div class="modal fade" id="assessorPropertyViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:1px solid #e9ecef; border-radius:12px; overflow:hidden;">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="modal"
                aria-label="Close"></button>
            <div class="modal-body p-0" id="assessorPropertyViewBody">
                <div class="text-center py-5">
                    <div class="spinner-border" role="status"></div>
                    <div class="mt-2">Loading property...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ================= PROPERTY ASSESSMENTS MANAGEMENT =================
    window.assessmentView = window.assessmentView || 'grid';
    window.assessmentFilters = window.assessmentFilters || { search: '', status: '' };
    window.currentAssessmentData = window.currentAssessmentData || null;

    // Auto-load properties on page load
    document.addEventListener('DOMContentLoaded', function () {
        try { loadAssessmentProperties(); } catch (_) { }

        const modalEl = document.getElementById('assessorPropertyViewModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                // Refresh grid after closing the view modal to reflect any changes
                try { loadAssessmentProperties(); } catch (_) { }
            });
        }

        // Add search and filter functionality
        const searchInput = document.getElementById('assessmentSearch');
        const statusFilter = document.getElementById('assessmentStatusFilter');
        const typeFilter = document.getElementById('assessmentTypeFilter');

        if (searchInput) {
            searchInput.addEventListener('input', debounce(filterAssessmentProperties, 300));
        }

        if (statusFilter) {
            statusFilter.addEventListener('change', filterAssessmentProperties);
        }

        if (typeFilter) {
            typeFilter.addEventListener('change', filterAssessmentProperties);
        }
    });

    // Debounce function for search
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

    // Filter properties based on search, status, and type
    function filterAssessmentProperties() {
        const searchTerm = document.getElementById('assessmentSearch')?.value?.toLowerCase() || '';
        const statusFilter = document.getElementById('assessmentStatusFilter')?.value || '';
        const typeFilter = document.getElementById('assessmentTypeFilter')?.value || '';

        // Filter grid view
        const propertyCards = document.querySelectorAll('#assessmentGrid .col-md-4');
        propertyCards.forEach(card => {
            const propertyText = card.textContent.toLowerCase();
            const statusMatch = !statusFilter || card.querySelector('.badge').textContent.toLowerCase().includes(statusFilter);
            const searchMatch = !searchTerm || propertyText.includes(searchTerm);
            const typeMatch = !typeFilter || card.querySelector('.property-type-badge')?.textContent.toLowerCase().includes(typeFilter);

            if (statusMatch && searchMatch && typeMatch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        // Filter table view
        const tableRows = document.querySelectorAll('#assessmentTableBody tr');
        tableRows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const statusMatch = !statusFilter || row.querySelector('.badge').textContent.toLowerCase().includes(statusFilter);
            const searchMatch = !searchTerm || rowText.includes(searchTerm);
            const typeMatch = !typeFilter || row.querySelector('.property-type-badge')?.textContent.toLowerCase().includes(typeFilter);

            if (statusMatch && searchMatch && typeMatch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function loadAssessmentProperties() {
        const loading = document.getElementById('assessmentLoading');
        const noProperties = document.getElementById('noAssessmentProperties');
        if (loading) loading.style.display = 'block';
        if (noProperties) noProperties.style.display = 'none';

        fetch('<?= base_url('assessor/properties/pending-assessment') ?>', {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(res => {
                if (loading) loading.style.display = 'none';
                if (!res.success) {
                    showNotification(res.message || 'Failed to load properties', 'error');
                    return;
                }

                let properties = res.properties || [];

                // Store properties globally
                window.currentAssessmentProperties = properties;

                // Mark properties that need assessment (missing from assessments table)
                properties = markPropertiesNeedingAssessment(properties);

                // Ensure stats include approved_assessments count
                if (res.stats && typeof res.stats.approved_assessments === 'undefined') {
                    res.stats.approved_assessments = countApprovedAssessments(properties);
                }

                // Calculate pending assessment count (properties missing from assessments table)
                if (res.stats && typeof res.stats.pending_approval === 'undefined') {
                    res.stats.pending_approval = countPendingAssessments(properties);
                }

                renderAssessmentProperties(properties);
                renderAssessmentTable(properties);

                // Update dashboard with calculated counts
                const updatedStats = {
                    ...res.stats,
                    total: properties.length,
                    approved_assessments: countApprovedAssessments(properties),
                    pending_approval: countPendingAssessments(properties)
                };



                updateAssessmentDashboard(updatedStats);
            })
            .catch(error => {
                if (loading) loading.style.display = 'none';
                console.error('Error loading assessment properties:', error);
                showNotification('Failed to load properties', 'error');
            });
    }

    // Generate property card images
    function generatePropertyCardImages(property) {
        if (!property.image_paths || property.image_count === 0) {
            return `
                            <div class="carousel-item active">
                                <div class="d-flex align-items-center justify-content-center h-100" style="background: #f8f9fa;">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <div class="small">No Images</div>
                                    </div>
                                </div>
                            </div>
                        `;
        }

        const imagePaths = property.image_paths.split('|');
        const imageFilenames = property.image_filenames ? property.image_filenames.split('|') : [];

        return imagePaths.map((imagePath, index) => `
                        <div class="carousel-item ${index === 0 ? 'active' : ''}">
                            <img src="<?= base_url() ?>/${imagePath}" 
                                 class="d-block w-100 property-card-image" 
                                 style="height: 180px; object-fit: cover;" 
                                 alt="${imageFilenames[index] || 'Property Image'}"
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 bg-light\'><div class=\'text-center text-muted\'><i class=\'fas fa-exclamation-triangle fa-2x mb-2\'></i><div class=\'small\'>Image Error</div></div></div>';">
                        </div>
                    `).join('');
    }

    function renderAssessmentProperties(properties) {
        const grid = document.getElementById('assessmentGrid');

        if (grid) {
            grid.innerHTML = properties.map(p => {
                const statusColors = {
                    'approved': 'success',
                    'draft': 'secondary',
                    'pending_assessment': 'warning',
                    'unassessed': 'warning',
                    'assessed': 'success'
                };
                const statusColor = statusColors[p.assessment_status || 'unassessed'];

                return `
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <!-- Property Image Display -->
                                        <div class="property-image-display position-relative" style="height: 180px; border-radius: 8px 8px 0 0; overflow: hidden;">
                                            ${p.image_count > 0 ? `
                                                <div id="propertyCardCarousel-${p.id}" class="carousel slide" data-bs-ride="false">
                                                    <div class="carousel-inner">
                                                        ${generatePropertyCardImages(p)}
                                                    </div>
                                                    ${p.image_count > 1 ? `
                                                        <button class="carousel-control-prev" type="button" data-bs-target="#propertyCardCarousel-${p.id}" data-bs-slide="prev">
                                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                            <span class="visually-hidden">Previous</span>
                                                        </button>
                                                        <button class="carousel-control-next" type="button" data-bs-target="#propertyCardCarousel-${p.id}" data-bs-slide="next">
                                                            <span class="visually-hidden">Next</span>
                                                        </button>
                                                    ` : ''}
                                                </div>
                                                <div class="image-counter position-absolute top-0 end-0 m-2">
                                                    <span class="badge bg-dark bg-opacity-75 text-white">
                                                        <i class="fas fa-camera me-1"></i>${p.image_count}
                                                    </span>
                                                </div>
                                            ` : `
                                                <div class="d-flex align-items-center justify-content-center h-100" style="background: #f8f9fa;">
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <div class="small">No Images</div>
                                                    </div>
                                                </div>
                                            `}
                                        </div>
                                        
                                        <div class="card-header bg-transparent border-0 pb-0">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="property-type-badge">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                                        <i class="fas fa-home me-1"></i>${p.property_type || 'Property'}
                                                    </span>
                                                </div>
                                                <span class="badge bg-${statusColor} px-3 py-2 fw-semibold text-uppercase">
                                                    ${(p.assessment_status || 'approved').replace('_', ' ')}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="card-body pt-2">
                                            <div class="property-location mb-3">
                                                <div class="d-flex align-items-center text-muted mb-1">
                                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                                    <small class="fw-semibold">Location</small>
                                                </div>
                                                <div class="ps-4">
                                                    <strong>${p.street || 'No street address'}</strong><br>
                                                    <span class="text-muted">${p.barangay || 'No barangay'}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="property-owner mb-3">
                                                <div class="d-flex align-items-center text-muted mb-1">
                                                    <i class="fas fa-user me-2 text-primary"></i>
                                                    <small class="fw-semibold">Owner</small>
                                                </div>
                                                <div class="ps-4">
                                                    <strong>${p.firstname || ''} ${p.lastname || ''}</strong>
                                                </div>
                                            </div>
                                            
                                            <div class="property-details mb-3">
                                                <div class="d-flex align-items-center text-muted mb-1">
                                                    <i class="fas fa-file-alt me-2 text-info"></i>
                                                    <small class="fw-semibold">Details</small>
                                                </div>
                                                <div class="ps-4">
                                                    <div class="row g-2">
                                                        <div class="col-6">
                                                            <small class="text-muted">Tax Declaration</small><br>
                                                            <span class="badge bg-info bg-opacity-10 text-info">${p.tax_declaration_no || 'N/A'}</span>
                                                        </div>
                                                        <div class="col-6">
                                                            <small class="text-muted">Images</small><br>
                                                            <span class="badge bg-${p.image_count > 0 ? 'success' : 'secondary'} bg-opacity-10 text-${p.image_count > 0 ? 'success' : 'secondary'}">
                                                                <i class="fas fa-camera me-1"></i>${p.image_count || 0}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            ${p.market_value ? `
                                                <div class="property-values mb-3">
                                                    <div class="d-flex align-items-center text-muted mb-1">
                                                        <i class="fas fa-chart-line me-2 text-success"></i>
                                                        <small class="fw-semibold">Current Values</small>
                                                    </div>
                                                    <div class="ps-4">
                                                        <div class="row g-2">
                                                            <div class="col-6">
                                                                <small class="text-muted">Market Value</small><br>
                                                                <strong class="text-success">₱${Number(p.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-muted">Assessed Value</small><br>
                                                                <strong class="text-primary">₱${Number(p.assessed_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            ` : ''}
                                        </div>
                                        
                                        <div class="card-footer bg-transparent border-0 pt-0">
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-outline-info btn-sm flex-fill" onclick="viewPropertyDetails(${p.id})">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </button>
                                                <button class="btn btn-primary btn-sm flex-fill" onclick="openAssessmentModal(${p.id})">
                                                    <i class="fas fa-balance-scale me-1"></i>Assess
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
            }).join('');
        }
    }

    // Render assessment properties in table format
    function renderAssessmentTable(properties) {
        const tableBody = document.getElementById('assessmentTableBody');

        if (tableBody) {
            tableBody.innerHTML = properties.map(p => {
                const statusColors = {
                    'approved': 'success',
                    'draft': 'secondary',
                    'pending_assessment': 'warning',
                    'unassessed': 'warning',
                    'assessed': 'success'
                };
                const statusColor = statusColors[p.assessment_status || 'unassessed'];

                return `
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <span class="badge bg-primary bg-opacity-10 text-primary property-type-badge">
                                                    ${p.property_type || 'N/A'}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">${p.full_address || 'N/A'}</div>
                                                <small class="text-muted">Unit ${p.unit_no || 'N/A'}, Block ${p.block_no || 'N/A'}, Lot ${p.lot_no || 'N/A'}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">${p.firstname || ''} ${p.lastname || ''}</div>
                                            <small class="text-muted">${p.contact_no || 'N/A'}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info">${p.tax_declaration_no || 'N/A'}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-${statusColor} text-uppercase">${(p.assessment_status || 'unassessed').replace('_', ' ')}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-${p.image_count > 0 ? 'success' : 'secondary'} bg-opacity-10 text-${p.image_count > 0 ? 'success' : 'secondary'}">
                                            <i class="fas fa-camera me-1"></i>${p.image_count || 0}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">${p.last_assessment_date || 'Never'}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-info btn-sm" onclick="viewPropertyDetails(${p.id})" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="openAssessmentModal(${p.id})" title="Assess">
                                                <i class="fas fa-balance-scale"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="deletePropertyAssessment(${p.id})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
            }).join('');
        }
    }

    function updateAssessmentDashboard(stats) {
        const updateStat = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value || 0;
        };

        updateStat('assessmentTotal', stats.total);
        updateStat('assessmentApprovedAssessments', stats.approved_assessments);
        updateStat('assessmentPending', stats.pending_approval);
        updateStat('assessmentWithImages', stats.with_images);
    }

    // Function to count approved assessments from the properties array
    function countApprovedAssessments(properties) {
        if (!properties || !Array.isArray(properties)) return 0;

        const approvedCount = properties.filter(property => {
            const assessmentStatus = property.assessment_status || property.status;
            return assessmentStatus === 'approved';
        }).length;

        return approvedCount;
    }

    // Function to count properties that need assessment (pending_assessment or unassessed status)
    function countPendingAssessments(properties) {
        if (!properties || !Array.isArray(properties)) return 0;

        const pendingCount = properties.filter(property => {
            // Count properties with 'pending_assessment' or 'unassessed' status
            return property.assessment_status === 'pending_assessment' ||
                property.assessment_status === 'unassessed';
        }).length;

        return pendingCount;
    }

    // Function to mark properties that need assessment
    function markPropertiesNeedingAssessment(properties) {
        if (!properties || !Array.isArray(properties)) return properties;

        return properties.map(property => {
            // Mark property based on assessment status
            if (property.assessment_status === 'pending_assessment' ||
                property.assessment_status === 'unassessed') {
                property.needs_assessment = true;
                property.has_assessment = false;
            } else {
                property.needs_assessment = false;
                property.has_assessment = true;
            }

            return property;
        });
    }

    function refreshAssessments() {
        loadAssessmentProperties();
        showNotification('Properties refreshed', 'success');
    }

    function switchAssessmentView(viewType) {
        const listBtn = document.getElementById('assessmentListBtn');
        const gridBtn = document.getElementById('assessmentGridBtn');
        const gridWrapper = document.getElementById('assessmentGridWrapper');
        const listWrapper = document.getElementById('assessmentListWrapper');

        if (viewType === 'list') {
            listBtn.classList.add('active');
            gridBtn.classList.remove('active');
            if (gridWrapper) gridWrapper.style.display = 'none';
            if (listWrapper) listWrapper.style.display = 'block';
        } else {
            gridBtn.classList.add('active');
            listBtn.classList.remove('active');
            if (gridWrapper) gridWrapper.style.display = 'block';
            if (listWrapper) listWrapper.style.display = 'none';
        }
    }

    function openAssessmentModal(propertyId) {
        const modal = new bootstrap.Modal(document.getElementById('assessmentModal'));
        modal.show();
        const body = document.getElementById('assessmentModalBody');
        body.innerHTML = `
                        <div class="text-center py-4">
                            <div class="spinner-border" role="status"></div>
                            <div class="mt-2">Loading assessment form...</div>
                        </div>
                    `;

        fetch(`<?= base_url('assessor/property') ?>/${propertyId}/assessment-form`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
            .then(r => r.json())
            .then(res => {
                if (!res.success) {
                    body.innerHTML = `<div class=\"alert alert-danger m-3\"><i class=\"fas fa-exclamation-triangle me-1\"></i>${res.message || 'Failed to load form'}</div>`;
                    return;
                }
                currentAssessmentData = res.data || {};
                body.innerHTML = buildAssessmentForm(currentAssessmentData);
                // Toggle Approve btn based on status
                const latest = (currentAssessmentData.assessments || [])[0];
                const approveBtn = document.getElementById('approveAssessmentBtn');
                if (approveBtn) approveBtn.style.display = latest && latest.status !== 'approved' ? '' : 'none';
            })
            .catch(() => {
                body.innerHTML = `<div class=\"alert alert-danger m-3\"><i class=\"fas fa-exclamation-triangle me-1\"></i>Failed to load form</div>`;
            });
    }

    function buildAssessmentForm(data) {
        const p = data.property || {};
        const latest = (data.assessments || [])[0] || {};
        const v = (key, def = '') => (latest[key] ?? def);

        return `
                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs mb-4" id="assessmentTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="property-tab" data-bs-toggle="tab" data-bs-target="#property-tab-pane" type="button" role="tab">
                                    <i class="fas fa-home me-2"></i>Property Information
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="values-tab" data-bs-toggle="tab" data-bs-target="#values-tab-pane" type="button" role="tab">
                                    <i class="fas fa-chart-line me-2"></i>Market Values
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment-tab-pane" type="button" role="tab">
                                    <i class="fas fa-balance-scale me-2"></i>Assessment Details
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="assessmentTabContent">
                            <!-- Property Information Tab -->
                            <div class="tab-pane fade show active" id="property-tab-pane" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Tax Declaration Number</label>
                                            <div class="form-control-plaintext bg-light">${p.tax_declaration_no || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Property Type</label>
                                            <div class="form-control-plaintext bg-light">${p.property_type || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Property Classification</label>
                                            <div class="form-control-plaintext bg-light">${p.property_classification || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Status</label>
                                            <div class="form-control-plaintext bg-light">
                                                <span class="badge bg-${p.status === 'active' ? 'success' : p.status === 'under_review' ? 'warning' : 'secondary'}">${p.status || 'N/A'}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Full Address</label>
                                            <div class="form-control-plaintext bg-light">${p.full_address || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Land Area (sq.m)</label>
                                            <div class="form-control-plaintext bg-light">${Number(p.land_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Floor Area (sq.m)</label>
                                            <div class="form-control-plaintext bg-light">${Number(p.floor_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Year Constructed</label>
                                            <div class="form-control-plaintext bg-light">${p.year_constructed || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Owner</label>
                                            <div class="form-control-plaintext bg-light">${p.firstname || ''} ${p.lastname || ''}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Market Values Tab -->
                            <div class="tab-pane fade" id="values-tab-pane" role="tabpanel">
                        <form id="assessmentForm" class="p-3">
                            <input type="hidden" name="property_id" value="${p.id || ''}">
                            <input type="hidden" name="assessment_id" value="${latest.id || ''}">
                                    
                            <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Market Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="market_value" value="${v('market_value', p.market_value || '')}" required>
                                </div>
                                            <div class="form-text">Total market value of the property</div>
                                </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Land Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="land_value" value="${v('land_value', p.land_value || '')}" required>
                                </div>
                                            <div class="form-text">Value of the land only</div>
                                </div>
                                </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Improvement Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="improvement_value" value="${v('improvement_value', p.improvement_value || '')}" required>
                                            </div>
                                            <div class="form-text">Value of buildings/structures</div>
                                </div>
                                <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Level (%)</label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" min="0" max="100" class="form-control" name="assessment_level" value="${v('assessment_level', '80')}">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            <div class="form-text">Percentage for tax assessment</div>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6 d-flex align-items-center gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnAutoCalc">Auto Calculate</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnManualCalc">Manual Input</button>
                                        </div>
                                        <div class="col-12">
                                            <div class="alert alert-info mb-2">
                                                <i class="fas fa-calculator me-2"></i>
                                                <strong>Auto-calculation:</strong> Assessed Value = Total Value × Assessment Level. Total Value defaults to Land + Improvement (or Market Value if components are zero).
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessed Value</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="assessed_value" id="assessed_value_input" value="${v('assessed_value', p.assessed_value || '')}" disabled>
                                            </div>
                                            <div class="form-text">Auto or manual based on mode</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Total Value</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="total_value" id="total_value_input" value="${v('total_value', p.total_value || '')}" disabled>
                                            </div>
                                            <div class="form-text">Land + Improvement or manual</div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Assessment Details Tab -->
                            <div class="tab-pane fade" id="assessment-tab-pane" role="tabpanel">
                                <form id="assessmentDetailsForm" class="p-3">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Type <span class="text-danger">*</span></label>
                                            <select class="form-select" name="assessment_type" required>
                                                <option value="">Select Type</option>
                                                ${['initial', 'revaluation', 'appeal'].map(t => `<option value="${t}" ${v('assessment_type') === t ? 'selected' : ''}>${t.charAt(0).toUpperCase() + t.slice(1)}</option>`).join('')}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Method <span class="text-danger">*</span></label>
                                    <select class="form-select" name="assessment_method" required>
                                                <option value="">Select Method</option>
                                                ${['cost', 'income', 'sales_comparison', 'hybrid'].map(m => `<option value="${m}" ${v('assessment_method') === m ? 'selected' : ''}>${m.replace('_', ' ').replace(/\\b\\w/g, c => c.toUpperCase())}</option>`).join('')}
                                    </select>
                                </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="assessment_date" value="${v('assessment_date', new Date().toISOString().split('T')[0]).split(' ')[0] || new Date().toISOString().split('T')[0]}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Effectivity Year <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="effectivity_year" value="${v('effectivity_year', new Date().getFullYear())}" min="2000" max="2030" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" name="status" required>
                                                <option value="">Select Status</option>
                                                ${['draft', 'pending_approval', 'approved', 'rejected', 'revised'].map(s => `<option value="${s}" ${v('status', 'draft') === s ? 'selected' : ''}>${s.replace('_', ' ').replace(/\\b\\w/g, c => c.toUpperCase())}</option>`).join('')}
                                    </select>
                                </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Next Reassessment Date</label>
                                            <input type="date" class="form-control" name="next_reassessment_date" value="${v('next_reassessment_date', '').split(' ')[0] || ''}">
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                <div class="col-12">
                                            <label class="form-label fw-bold">Assessor Notes</label>
                                            <textarea class="form-control" name="assessor_notes" rows="4" placeholder="Enter detailed notes about the assessment...">${v('assessor_notes', '')}</textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-12">
                                            <div class="alert alert-warning">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                <strong>Important:</strong> All fields marked with <span class="text-danger">*</span> are required. 
                                                Review all information before saving.
                                            </div>
                                </div>
                            </div>
                        </form>
                            </div>
                        </div>
                    `;
    }

    function collectAssessmentPayload() {
        // Collect data from both forms
        const valuesForm = document.getElementById('assessmentForm');
        const detailsForm = document.getElementById('assessmentDetailsForm');

        const payload = {};

        // Collect from values form (Market Values tab)
        if (valuesForm) {
            const fd1 = new FormData(valuesForm);
            fd1.forEach((val, key) => payload[key] = val);
        }

        // Collect from details form (Assessment Details tab)
        if (detailsForm) {
            const fd2 = new FormData(detailsForm);
            fd2.forEach((val, key) => payload[key] = val);
        }

        // Coerce numeric fields and provide defaults for empty values
        ['market_value', 'land_value', 'improvement_value', 'effectivity_year', 'assessment_level'].forEach(k => {
            if (payload[k] !== '' && payload[k] !== undefined && payload[k] !== null) {
                payload[k] = Number(payload[k]);
            } else {
                // Provide default values for required numeric fields
                if (k === 'effectivity_year') {
                    payload[k] = new Date().getFullYear();
                } else if (k === 'assessment_level') {
                    payload[k] = 80; // Default assessment level
                } else {
                    payload[k] = 0;
                }
            }
        });

        // Ensure assessment_date has a default if empty
        if (!payload.assessment_date || payload.assessment_date === '') {
            payload.assessment_date = new Date().toISOString().split('T')[0];
        }

        // Determine calculation mode (auto vs manual)
        const manualMode = document.body.getAttribute('data-assessment-mode') === 'manual';

        if (!manualMode) {
            // Auto mode: compute total and assessed
            const totalFromComponents = Number(payload.land_value) + Number(payload.improvement_value);
            payload.total_value = totalFromComponents > 0 ? totalFromComponents : Number(payload.market_value);
            payload.assessed_value = Number(payload.assessment_level) > 0
                ? (payload.total_value * (Number(payload.assessment_level) / 100))
                : payload.total_value;
        } else {
            // Manual mode: take current field values if present
            const av = document.getElementById('assessed_value_input');
            const tv = document.getElementById('total_value_input');
            if (av && av.value !== '') payload.assessed_value = Number(av.value);
            if (tv && tv.value !== '') payload.total_value = Number(tv.value);
        }

        return payload;
    }

    // Toggle calculation mode handlers
    document.addEventListener('click', function (e) {
        if (e.target && e.target.id === 'btnAutoCalc') {
            document.body.setAttribute('data-assessment-mode', 'auto');
            const av = document.getElementById('assessed_value_input');
            const tv = document.getElementById('total_value_input');
            if (av) av.disabled = true;
            if (tv) tv.disabled = true;
            showNotification('Auto calculation enabled', 'success');
        }
        if (e.target && e.target.id === 'btnManualCalc') {
            document.body.setAttribute('data-assessment-mode', 'manual');
            const av = document.getElementById('assessed_value_input');
            const tv = document.getElementById('total_value_input');
            if (av) av.disabled = false;
            if (tv) tv.disabled = false;
            showNotification('Manual calculation enabled', 'info');
        }
    });
    function saveAssessment() {
        const payload = collectAssessmentPayload();
        if (!payload.property_id) return showNotification('Missing property id', 'error');

        const latest = (currentAssessmentData?.assessments || [])[0] || {};
        const isUpdate = !!payload.assessment_id;
        const url = isUpdate
            ? `<?= base_url('assessor/assessment') ?>/${payload.assessment_id}/update`
            : `<?= base_url('assessor/property') ?>/${payload.property_id}/assess`;

        // Remove ids from body except property_id for create
        const body = { ...payload };
        delete body.assessment_id;

        // UI state
        const btn = document.getElementById('saveAssessmentBtn');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...'; }

        fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body) })
            .then(response => response.json())
            .then(res => {
                console.log('Assessment save result:', res);
                if (!res.success) {
                    showNotification(res.message || 'Failed to save', 'error');
                    return;
                }
                showNotification('Assessment saved', 'success');
                // Close modal and refresh grid
                try { bootstrap.Modal.getInstance(document.getElementById('assessmentModal')).hide(); } catch (_) { }
                loadAssessmentProperties();
            })
            .catch(error => {
                console.error('Assessment save error:', error);
                let errorMessage = 'Failed to save assessment';

                if (error.message.includes('500')) {
                    errorMessage = 'Server error occurred. This might be due to duplicate data. Please contact administrator.';
                } else if (error.message.includes('404')) {
                    errorMessage = 'Assessment not found. It may have been deleted.';
                } else if (error.message.includes('403')) {
                    errorMessage = 'Access denied. You may not have permission to save this assessment.';
                } else if (error.message.includes('400')) {
                    errorMessage = 'Invalid data provided. Please check your input.';
                }

                showNotification(errorMessage, 'error');
            })
            .finally(() => { if (btn) { btn.disabled = false; btn.innerHTML = original; } });
    }

    // Explicit update and delete handlers
    function updateAssessment() {
        const payload = collectAssessmentPayload();
        if (!payload.assessment_id) return showNotification('No assessment selected', 'error');
        const url = `<?= base_url('assessor/assessment') ?>/${payload.assessment_id}/update`;
        fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(payload) })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return showNotification(res.message || 'Update failed', 'error');
                showNotification('Assessment updated', 'success');
                loadAssessments();
            })
            .catch(() => showNotification('Update failed', 'error'));
    }

    function deleteAssessment(assessmentId) {
        if (!assessmentId) return;
        if (!confirm('Cancel this assessment?')) return;
        const url = `<?= base_url('assessor/assessment') ?>/${assessmentId}/delete`;
        fetch(url, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(res => {
                if (!res.success) return showNotification(res.message || 'Delete failed', 'error');
                showNotification('Assessment cancelled', 'success');
                loadAssessments();
            })
            .catch(() => showNotification('Delete failed', 'error'));
    }

    function approveAssessment() {
        const latest = (currentAssessmentData?.assessments || [])[0];
        if (!latest || !latest.id) { showNotification('No draft/pending assessment to approve', 'warning'); return; }

        const btn = document.getElementById('approveAssessmentBtn');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Approving...'; }

        fetch(`<?= base_url('assessor/assessment') ?>/${latest.id}/approve`, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' }, body: JSON.stringify({}) })
            .then(response => {
                console.log('Assessment approve response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(res => {
                console.log('Assessment approve result:', res);
                if (!res.success) {
                    showNotification(res.message || 'Failed to approve', 'error');
                    return;
                }
                showNotification('Assessment approved', 'success');
                try { bootstrap.Modal.getInstance(document.getElementById('assessmentModal')).hide(); } catch (_) { }
                loadAssessmentProperties();
            })
            .catch(error => {
                console.error('Assessment approve error:', error);
                let errorMessage = 'Failed to approve assessment';

                if (error.message.includes('500')) {
                    errorMessage = 'Server error occurred. This might be due to duplicate data. Please contact administrator.';
                } else if (error.message.includes('404')) {
                    errorMessage = 'Assessment not found. It may have been deleted.';
                } else if (error.message.includes('403')) {
                    errorMessage = 'Access denied. You may not have permission to approve this assessment.';
                } else if (error.message.includes('400')) {
                    errorMessage = 'Invalid data provided. Please check your input.';
                }

                showNotification(errorMessage, 'error');
            })
            .finally(() => {
                if (btn) {
                    btn.disabled = false; btn.innerHTML = original;
                }
            });
    }

    function viewPropertyDetails(propertyId) {
        const modalEl = document.getElementById('assessorPropertyViewModal');
        const modal = new bootstrap.Modal(modalEl);
        const body = document.getElementById('assessorPropertyViewBody');
        if (body) {
            body.innerHTML = `
                            <div class="text-center py-5">
                                <div class="spinner-border" role="status"></div>
                                <div class="mt-2">Loading property...</div>
                            </div>
                        `;
        }
        modal.show();

        fetch(`<?= base_url('assessor/property') ?>/${propertyId}/assessment-form`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
            .then(r => r.json())
            .then(res => {
                if (!res.success) {
                    body.innerHTML = `<div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i>${res.message || 'Failed to load property'}</div>`;
                    return;
                }
                body.innerHTML = renderAssessorPropertyView(res.data);
            })
            .catch(() => {
                body.innerHTML = `<div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i>Failed to load property</div>`;
            });
    }

    function renderAssessorPropertyView(data) {
        const p = data.property || {};
        const images = data.images || [];
        const latestAssessment = (data.assessments || [])[0] || {};
        const assessmentHistory = data.assessments || [];

        return `
                        <div class="property-view-container">
                            <!-- Property Header -->
                            <div class="property-header bg-primary text-white p-4 rounded-top">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h4 class="mb-2">
                                            <i class="fas fa-home me-2"></i>${p.property_type || 'Property'} Assessment
                                        </h4>
                                        <p class="mb-1"><strong>Tax Declaration:</strong> ${p.tax_declaration_no || 'N/A'}</p>
                                        <p class="mb-0"><strong>Owner:</strong> ${p.firstname || ''} ${p.lastname || ''}</p>
                        </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-${p.status === 'active' ? 'success' : p.status === 'under_review' ? 'warning' : 'secondary'} fs-6">
                                            ${p.status || 'N/A'}
                                        </span>
                        </div>
                                </div>
                            </div>

                            <!-- Tab Navigation -->
                            <ul class="nav nav-tabs" id="propertyViewTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview-tab-pane" type="button" role="tab">
                                        <i class="fas fa-eye me-2"></i>Overview
                                        </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images-tab-pane" type="button" role="tab">
                                        <i class="fas fa-images me-2"></i>Images (${images.length})
                                        </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment-tab-pane" type="button" role="tab">
                                        <i class="fas fa-balance-scale me-2"></i>Assessment History
                                    </button>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content p-4" id="propertyViewTabContent">
                                <!-- Overview Tab -->
                                <div class="tab-pane fade show active" id="overview-tab-pane" role="tabpanel">
                                    <div class="row g-4">
                                        <!-- Property Details -->
                                        <div class="col-md-6">
                                            <div class="card h-100">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Property Details</h6>
                                </div>
                                                <div class="card-body">
                                                    <div class="info-grid">
                                                        <div class="info-group">
                                                            <label>Property Type</label>
                                                            <span>${p.property_type || 'N/A'}</span>
                                </div>
                                                        <div class="info-group">
                                                            <label>Classification</label>
                                                            <span>${p.property_classification || 'N/A'}</span>
                                    </div>
                                                        <div class="info-group">
                                                            <label>Unit/Block/Lot</label>
                                                            <span>Unit ${p.unit_no || 'N/A'}, Block ${p.block_no || 'N/A'}, Lot ${p.lot_no || 'N/A'}</span>
                                    </div>
                                                        <div class="info-group">
                                                            <label>Address</label>
                                                            <span>${p.street || ''}, ${p.barangay || ''}, ${p.city_municipality || ''}, ${p.province || ''}</span>
                                        </div>
                                                        <div class="info-group">
                                                            <label>Land Area</label>
                                                            <span>${Number(p.land_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })} sq.m</span>
                                        </div>
                                                        <div class="info-group">
                                                            <label>Floor Area</label>
                                                            <span>${Number(p.floor_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })} sq.m</span>
                                        </div>
                                                        <div class="info-group">
                                                            <label>Year Constructed</label>
                                                            <span>${p.year_constructed || 'N/A'}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Current Values -->
                                        <div class="col-md-6">
                                            <div class="card h-100">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Current Values</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="values-display">
                                                        <div class="value-item">
                                                            <span class="value-label">Market Value:</span>
                                                            <span class="value-amount">₱${Number(p.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                        <div class="value-item">
                                                            <span class="value-label">Land Value:</span>
                                                            <span class="value-amount">₱${Number(p.land_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                        <div class="value-item">
                                                            <span class="value-label">Improvement Value:</span>
                                                            <span class="value-amount">₱${Number(p.improvement_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                        <div class="value-item">
                                                            <span class="value-label">Total Value:</span>
                                                            <span class="value-amount total">₱${Number((p.land_value || 0) + (p.improvement_value || 0)).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Latest Assessment Status -->
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Latest Assessment Status</h6>
                                                </div>
                                                <div class="card-body">
                                                    ${latestAssessment.id ? `
                                                        <div class="assessment-status">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <strong>Status:</strong>
                                                                    <span class="badge bg-${getAssessmentStatusColor(latestAssessment.status)} ms-2">${latestAssessment.status || 'N/A'}</span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <strong>Type:</strong>
                                                                    <span class="ms-2">${latestAssessment.assessment_type || 'N/A'}</span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <strong>Date:</strong>
                                                                    <span class="ms-2">${latestAssessment.assessment_date || 'N/A'}</span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <strong>Method:</strong>
                                                                    <span class="ms-2">${latestAssessment.assessment_method || 'N/A'}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    ` : `
                                                        <div class="text-center text-muted py-3">
                                                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                                                            <p>No assessment has been created yet for this property.</p>
                                                        </div>
                                                    `}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Images Tab -->
                                <div class="tab-pane fade" id="images-tab-pane" role="tabpanel">
                                    ${images.length > 0 ? `
                                        <div class="property-images-gallery">
                                            <div class="row g-3">
                                                ${images.map((img, index) => `
                                                    <div class="col-md-4 col-sm-6">
                                                        <div class="image-card">
                                                            <div class="image-container" onclick="viewImage('${img.image_path}', '${img.original_filename}')">
                                                                <img src="<?= base_url() ?>${img.image_path}" alt="${img.original_filename}" class="img-fluid">
                                                                <div class="image-overlay">
                                                                    <i class="fas fa-search-plus"></i>
                                                                </div>
                                                            </div>
                                                            <div class="image-info">
                                                                <small class="text-muted">${img.original_filename}</small>
                                                                <span class="badge bg-${img.is_approved ? 'success' : 'warning'} ms-2">${img.is_approved ? 'Approved' : 'Pending'}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-images fa-3x mb-3"></i>
                                            <h5>No Images Available</h5>
                                            <p>This property doesn't have any uploaded images yet.</p>
                                        </div>
                                    `}
                                </div>

                                <!-- Assessment History Tab -->
                                <div class="tab-pane fade" id="assessment-tab-pane" role="tabpanel">
                                    ${assessmentHistory.length > 0 ? `
                                        <div class="assessment-history">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Type</th>
                                                            <th>Status</th>
                                                            <th>Market Value</th>
                                                            <th>Assessed Value</th>
                                                            <th>Method</th>
                                                            <th>Notes</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${assessmentHistory.map(assessment => `
                                                            <tr>
                                                                <td>${assessment.assessment_date || 'N/A'}</td>
                                                                <td>
                                                                    <span class="badge bg-info">${assessment.assessment_type || 'N/A'}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-${getAssessmentStatusColor(assessment.status)}">${assessment.status || 'N/A'}</span>
                                                                </td>
                                                                <td>₱${Number(assessment.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                                                                <td>₱${Number(assessment.assessed_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                                                                <td>${assessment.assessment_method || 'N/A'}</td>
                                                                <td>
                                                                    <small class="text-muted">${assessment.assessor_notes || 'No notes'}</small>
                                                                </td>
                                                            </tr>
                                                        `).join('')}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-history fa-3x mb-3"></i>
                                            <h5>No Assessment History</h5>
                                            <p>This property hasn't been assessed yet.</p>
                                        </div>
                                    `}
                                </div>
                            </div>
                        </div>
                    `;
    }

    function getAssessmentStatusColor(status) {
        switch (status) {
            case 'approved': return 'success';
            case 'draft': return 'secondary';
            case 'pending_assessment': return 'warning';
            case 'unassessed': return 'warning';
            case 'active': return 'success';
            case 'rejected': return 'danger';
            case 'revised': return 'info';
            default: return 'warning';
        }
    }

    function viewImage(imagePath, filename) {
        // Create a lightbox modal for image viewing
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'imageLightboxModal';
        modal.innerHTML = `
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">${filename}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="<?= base_url() ?>${imagePath}" alt="${filename}" class="img-fluid" style="max-height: 70vh;">
                                </div>
                            </div>
                        </div>
                    `;

        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();

        modal.addEventListener('hidden.bs.modal', function () {
            document.body.removeChild(modal);
        });
    }

    // Helper function for notifications (if not defined elsewhere)
    function showNotification(message, type = 'info') {
        // Simple notification implementation
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
                         ${message}
                         <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                     `;

        document.body.appendChild(notification);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    // Debug function to check if everything is loaded
    function debugAssessmentFunctions() {
        console.log('Assessment functions loaded successfully');
        console.log('Available functions:', {
            loadAssessmentProperties: typeof loadAssessmentProperties,
            renderAssessmentProperties: typeof renderAssessmentProperties,
            renderAssessmentTable: typeof renderAssessmentTable,
            openAssessmentModal: typeof openAssessmentModal,
            saveAssessment: typeof saveAssessment,
            approveAssessment: typeof approveAssessment,
            viewPropertyDetails: typeof viewPropertyDetails
        });
    }

    // Test function for debugging
    function testAssessmentFunctions() {
        console.log('=== Testing Assessment Functions ===');
        console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
        console.log('Modal element:', document.getElementById('assessmentModal'));
        console.log('Grid element:', document.getElementById('assessmentGrid'));
        console.log('Table element:', document.getElementById('assessmentTableBody'));

        // Test API endpoint with detailed logging
        console.log('Testing API endpoint: <?= base_url('assessor/properties/pending-assessment') ?>');

        fetch('<?= base_url('assessor/properties/pending-assessment') ?>', {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => {
                console.log('API Response status:', response.status);
                console.log('API Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('API Response data:', data);
                if (data.success) {
                    const propertyCount = data.properties?.length || 0;
                    console.log(`Found ${propertyCount} properties`);
                    console.log('Properties data:', data.properties);
                    console.log('Stats data:', data.stats);

                    if (propertyCount === 0) {
                        showNotification(`API working but no properties found. Check database or query.`, 'warning');
                    } else {
                        showNotification(`API working! Found ${propertyCount} properties`, 'success');
                    }
                } else {
                    console.error('API returned error:', data.message);
                    showNotification(`API error: ${data.message}`, 'error');
                }
            })
            .catch(error => {
                console.error('API Error:', error);
                showNotification('API connection failed: ' + error.message, 'error');
            });

        // Also test debug endpoint
        console.log('Testing debug endpoint: <?= base_url('assessor/debug/properties') ?>');

        fetch('<?= base_url('assessor/debug/properties') ?>', {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(response => response.json())
            .then(data => {
                console.log('Debug endpoint response:', data);
                if (data.success) {
                    console.log('Database has properties:', data.debug_info.total_properties);
                    console.log('Status counts:', data.debug_info.status_counts);
                    showNotification(`Debug: Found ${data.debug_info.total_properties} properties in database`, 'info');
                }
            })
            .catch(error => {
                console.error('Debug endpoint error:', error);
            });
    }

    // Load assessment properties when page loads
    document.addEventListener('DOMContentLoaded', function () {
        // Load properties immediately
        if (typeof loadAssessmentProperties === 'function') {
            loadAssessmentProperties();
        }
    });


</script>