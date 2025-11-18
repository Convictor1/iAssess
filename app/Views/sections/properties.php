<!-- Properties Section -->
<section id="properties" class="content-section">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap properties-header">
            <div class="section-title me-auto">
                <h2 class="h4 mb-1"><i class="fas fa-home me-2"></i>My Properties</h2>
                <p class="text-muted mb-0">Manage and monitor your property portfolio</p>
            </div>
            <div class="view-toggle" role="group" aria-label="View toggle">
                <button class="view-btn" data-view="list" onclick="togglePropertiesView('list')">
                    <i class="fas fa-list me-1"></i> List
                </button>
                <button class="view-btn active" data-view="grid" onclick="togglePropertiesView('grid')">
                    <i class="fas fa-th-large me-1"></i> Grid
                </button>
            </div>
            <button class="btn btn-primary" onclick="showAddPropertyModal()">
                <i class="fas fa-plus me-1"></i> <span>Add Property</span>
            </button>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                            style="width:44px;height:44px">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <div class="h4 mb-0"><?= count($properties ?? []) ?: 0 ?></div>
                            <small class="text-muted">Total Properties</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3"
                            style="width:44px;height:44px">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="h4 mb-0">
                                <?= !empty($properties) ? count(array_filter($properties, function ($p) {
                                    return $p['assessment_status'] === 'approved';
                                })) : 0 ?>
                            </div>
                            <small class="text-muted">Active (Approved)</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3"
                            style="width:44px;height:44px">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="h4 mb-0">
                                <?= !empty($properties) ? count(array_filter($properties, function ($p) {
                                    return in_array($p['assessment_status'], ['draft', 'pending_approval', 'revised']) || $p['assessment_status'] === null;
                                })) : 0 ?>
                            </div>
                            <small class="text-muted">Pending Assessment</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center me-3"
                            style="width:44px;height:44px">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="h4 mb-0">
                                ₱<?= !empty($properties) ? number_format(array_sum(array_column($properties, 'assessed_value'))) : '0' ?>
                            </div>
                            <small class="text-muted">Total Assessed Value</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-lg-4">
                        <label class="form-label">Search Properties</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="propertySearch" class="form-control"
                                placeholder="Search by address, type, or title number..." onkeyup="filterProperties()">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2">
                        <label class="form-label">Property Type</label>
                        <select id="propertyTypeFilter" class="form-select" onchange="filterProperties()">
                            <option value="">All Types</option>
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                            <option value="industrial">Industrial</option>
                            <option value="agricultural">Agricultural</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2">
                        <label class="form-label">Status</label>
                        <select id="propertyStatusFilter" class="form-select" onchange="filterProperties()">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="under_review">Under Review</option>
                            <option value="disputed">Disputed</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex align-items-end gap-2">
                        <div class="flex-grow-1">
                            <label class="form-label">Sort By</label>
                            <select id="propertySortFilter" class="form-select" onchange="sortProperties()">
                                <option value="date_desc">Newest First</option>
                                <option value="date_asc">Oldest First</option>
                                <option value="value_desc">Highest Value</option>
                                <option value="value_asc">Lowest Value</option>
                                <option value="name_asc">Name A-Z</option>
                                <option value="name_desc">Name Z-A</option>
                            </select>
                        </div>
                        <button class="btn btn-outline-secondary mb-1" style="white-space: nowrap; height: 38px;"
                            onclick="clearPropertyFilters()">
                            <i class="fas fa-times me-1"></i>Clear
                        </button>
                    </div>
                </div>
                <!-- Action buttons moved below filters -->
                <div class="row mt-3">
                    <div class="col-12 d-flex gap-2 justify-content-center justify-content-lg-end">
                        <button class="btn btn-outline-info" onclick="showPropertyMapPlotter()">
                            <i class="fas fa-map me-1"></i>Map Plotter
                        </button>
                        <button class="btn btn-outline-success" onclick="exportProperties()">
                            <i class="fas fa-download me-1"></i>Export
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Results -->
        <div class="alert alert-secondary py-2 px-3 mb-3" role="alert">
            <span id="filterResults">Showing all properties</span>
        </div>

        <!-- Properties -->

        <div class="properties-container view-grid" id="propertiesContainer">
            <div class="properties-grid" id="propertiesGrid">
                <?php if (!empty($properties)): ?>
                    <?php foreach ($properties as $property): ?>
                        <div class="property-card" data-type="<?= strtolower($property['property_type']) ?>"
                            data-status="<?= $property['status'] ?>" data-value="<?= $property['assessed_value'] ?? 0 ?>"
                            data-created="<?= $property['created_at'] ?>"
                            data-name="<?= esc($property['tax_declaration_no'] . ' - ' . $property['street']) ?>"
                            data-property-id="<?= $property['id'] ?>">
                            <div class="property-image position-relative">
                                <div class="property-image-container" id="property-image-container-<?= $property['id'] ?>">
                                    <!-- Images will be loaded here dynamically -->
                                    <img src="<?= base_url('public/asset/img/property-default.jpg') ?>" alt="Property"
                                        class="property-main-image" onload="this.style.opacity=1">
                                </div>
                                <!-- Assessment status will be loaded dynamically -->
                                <div class="property-assessment-status position-absolute top-0 start-0 m-2"
                                    id="property-assessment-status-<?= $property['id'] ?>">
                                    <span
                                        class="badge bg-secondary shadow-sm px-3 py-2 fw-semibold text-uppercase">Loading...</span>
                                </div>
                                <div class="property-actions">
                                    <button class="action-btn" data-bs-toggle="modal"
                                        data-bs-target="#viewPropertyModal-<?= $property['id'] ?>" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn" type="button" onclick="editProperty('<?= $property['id'] ?>')"
                                        title="Edit Property">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="property-content">
                                <div class="property-header">
                                    <h4><?= esc($property['tax_declaration_no']) ?> -
                                        <?= esc($property['street']) ?>
                                    </h4>
                                    <div class="property-type">
                                        <i
                                            class="fas <?= $property['property_type'] === 'residential' ? 'fa-home' : ($property['property_type'] === 'commercial' ? 'fa-building' : ($property['property_type'] === 'agricultural' ? 'fa-seedling' : 'fa-industry')) ?>"></i>
                                        <?= ucfirst($property['property_type']) ?>
                                    </div>
                                </div>
                                <div class="property-details">
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?= esc($property['full_address'] ?? ($property['street'] . ', ' . $property['barangay'])) ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-certificate"></i>
                                        <span>Title No:
                                            <?= esc($property['title_number'] ?? 'N/A') ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-ruler-combined"></i>
                                        <span>Area:
                                            <?= number_format($property['land_area'] ?? $property['floor_area'] ?? 0, 2) ?>
                                            sq.m</span>
                                    </div>
                                </div>
                                <div class="property-value">
                                    <span class="value-label">Market Value</span>
                                    <span class="value-amount">₱<?= number_format($property['market_value'] ?? 0, 2) ?></span>
                                </div>
                                <div class="property-value">
                                    <span class="value-label">Assessed Value</span>
                                    <span class="value-amount">₱<?= number_format($property['assessed_value'] ?? 0, 2) ?></span>
                                </div>
                                <div class="property-footer">
                                    <div class="last-updated">
                                        <i class="fas fa-clock"></i>
                                        <span>Updated
                                            <?= timeago($property['updated_at'] ?? $property['created_at']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <!-- Edit Property Modal -->
        <div class="modal fade" id="propertyEditModal" tabindex="-1" aria-labelledby="propertyEditModalLabel"
            aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-fullscreen modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title" id="propertyEditModalLabel">
                            <i class="fas fa-edit me-2"></i>Edit Property
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editPropertyForm">
                            <input type="hidden" id="editPropertyId" name="id">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tax Declaration No.</label>
                                    <input type="text" class="form-control" id="editTaxDeclarationNo"
                                        name="tax_declaration_no" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Title Number</label>
                                    <input type="text" class="form-control" id="editTitleNumber" name="title_number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Property Type</label>
                                    <select class="form-select" id="editPropertyType" name="property_type" required>
                                        <option value="">Select Type</option>
                                        <option value="residential">Residential</option>
                                        <option value="commercial">Commercial</option>
                                        <option value="industrial">Industrial</option>
                                        <option value="agricultural">Agricultural</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Classification</label>
                                    <input type="text" class="form-control" id="editPropertyClassification"
                                        name="property_classification">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Unit No.</label>
                                    <input type="text" class="form-control" id="editUnitNo" name="unit_no">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Lot No.</label>
                                    <input type="text" class="form-control" id="editLotNo" name="lot_no">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Block No.</label>
                                    <input type="text" class="form-control" id="editBlockNo" name="block_no">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Street</label>
                                    <input type="text" class="form-control" id="editStreet" name="street" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Barangay</label>
                                    <input type="text" class="form-control" id="editBarangay" name="barangay" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City/Municipality</label>
                                    <input type="text" class="form-control" id="editCityMunicipality"
                                        name="city_municipality" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Province</label>
                                    <input type="text" class="form-control" id="editProvince" name="province" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Zip Code</label>
                                    <input type="text" class="form-control" id="editZipCode" name="zip_code">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Land Area (sq.m)</label>
                                    <input type="number" class="form-control" id="editLandArea" name="land_area"
                                        step="0.01" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Floor Area (sq.m)</label>
                                    <input type="number" class="form-control" id="editFloorArea" name="floor_area"
                                        step="0.01">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Year Constructed</label>
                                    <input type="number" class="form-control" id="editYearConstructed"
                                        name="year_constructed">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Notes</label>
                                    <textarea class="form-control" id="editPropertyNotes" name="notes"
                                        rows="3"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-warning" onclick="savePropertyEdit()"
                            id="savePropertyEditBtn">Save Changes</button>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const propertyEditModal = document.getElementById('propertyEditModal');
                            if (propertyEditModal) {
                                new bootstrap.Modal(propertyEditModal);
                            }
                        });
                    </script>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div class="text-center py-5 d-none" id="propertiesEmptyState">
            <div class="display-6 text-muted mb-2"><i class="fas fa-home"></i></div>
            <h4 class="mb-1">No Properties Found</h4>
            <p class="text-muted">No properties match your current filters. Try adjusting your search criteria or add a
                new property.</p>
            <button class="btn btn-primary" onclick="clearPropertyFilters()">
                <i class="fas fa-refresh me-1"></i>Clear Filters
            </button>
        </div>

        <!-- View Property Modals -->
        <?php if (!empty($properties)): ?>
            <?php foreach ($properties as $property): ?>
                <div class="modal fade" id="viewPropertyModal-<?= $property['id'] ?>" tabindex="-1"
                    aria-labelledby="viewPropertyModalLabel-<?= $property['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog property-view-modal modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-home fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="modal-title mb-1"><?= esc($property['tax_declaration_no']) ?></h5>
                                        <p class="mb-0 small opacity-75">
                                            <?= esc($property['street'] . ', ' . $property['barangay'] . ', ' . $property['city_municipality'] . ', ' . $property['province']) ?>
                                        </p>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <div class="modal-body p-3">
                                <div class="row g-2">
                                    <!-- Gallery -->
                                    <div class="col-lg-8 mb-2">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body p-0">
                                                <div id="propertyCarousel-<?= $property['id'] ?>" class="carousel slide"
                                                    data-bs-ride="carousel">
                                                    <div class="carousel-indicators">
                                                        <button type="button"
                                                            data-bs-target="#propertyCarousel-<?= $property['id'] ?>"
                                                            data-bs-slide-to="0" class="active" aria-current="true"
                                                            aria-label="Slide 1"></button>
                                                    </div>
                                                    <div class="carousel-inner"
                                                        id="property-carousel-inner-<?= $property['id'] ?>">
                                                        <div class="carousel-item active">
                                                            <img src="<?= base_url('public/asset/img/property-default.jpg') ?>"
                                                                class="d-block w-100" style="height: 350px; object-fit: cover;"
                                                                alt="Property image">
                                                        </div>
                                                    </div>
                                                    <button class="carousel-control-prev" type="button"
                                                        data-bs-target="#propertyCarousel-<?= $property['id'] ?>"
                                                        data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Previous</span>
                                                    </button>
                                                    <button class="carousel-control-next" type="button"
                                                        data-bs-target="#propertyCarousel-<?= $property['id'] ?>"
                                                        data-bs-slide="next">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Next</span>
                                                    </button>
                                                </div>

                                                <div class="p-2 border-top d-flex gap-2">
                                                    <button class="btn btn-primary btn-sm"
                                                        onclick="showImageUploadModal(<?= $property['id'] ?>)">
                                                        <i class="fas fa-plus me-1"></i>Add Images
                                                    </button>
                                                    <button class="btn btn-outline-secondary btn-sm"
                                                        onclick="loadPropertyImages(<?= $property['id'] ?>)">
                                                        <i class="fas fa-sync-alt me-1"></i>Refresh
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Details -->
                                    <div class="col-lg-4">
                                        <div class="card border-0 shadow-sm mb-2">
                                            <div class="card-body py-2">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span
                                                        class="badge bg-<?= $property['status'] === 'active' ? 'success' : 'warning' ?> fs-6"><?= ucfirst($property['status']) ?></span>
                                                    <span
                                                        class="badge bg-info fs-6"><?= ucfirst($property['property_type']) ?></span>
                                                </div>
                                                <h6 class="card-title text-muted mb-1 small">Title Number</h6>
                                                <p class="card-text fw-bold mb-0">
                                                    <?= esc($property['title_number'] ?? 'No Title Number') ?>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="card border-0 shadow-sm mb-2">
                                            <div class="card-header bg-light py-2">
                                                <h6 class="mb-0 small"><i
                                                        class="fas fa-info-circle text-primary me-2"></i>Property Details</h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Tax Declaration</small>
                                                        <strong
                                                            class="small"><?= esc($property['tax_declaration_no'] ?? 'N/A') ?></strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Land Area</small>
                                                        <strong
                                                            class="small"><?= number_format($property['land_area'] ?? 0, 2) ?>
                                                            sq.m</strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Floor Area</small>
                                                        <strong
                                                            class="small"><?= number_format($property['floor_area'] ?? 0, 2) ?>
                                                            sq.m</strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Year Built</small>
                                                        <strong
                                                            class="small"><?= $property['year_constructed'] ?? 'N/A' ?></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card border-0 shadow-sm mb-2">
                                            <div class="card-header bg-light py-2">
                                                <h6 class="mb-0 small"><i
                                                        class="fas fa-chart-line text-success me-2"></i>Assessment Values</h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div class="vstack gap-2">
                                                    <div class="d-flex align-items-center p-2 bg-light rounded">
                                                        <div class="bg-primary text-white rounded-circle p-1 me-2"><i
                                                                class="fas fa-dollar-sign fa-sm"></i></div>
                                                        <div>
                                                            <small class="text-muted d-block">Market Value</small>
                                                            <strong class="small"
                                                                id="market-value-<?= $property['id'] ?>">₱<?= number_format($property['market_value'] ?? 0, 2) ?></strong>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center p-2 bg-light rounded">
                                                        <div class="bg-success text-white rounded-circle p-1 me-2"><i
                                                                class="fas fa-chart-bar fa-sm"></i></div>
                                                        <div>
                                                            <small class="text-muted d-block">Assessed Value</small>
                                                            <strong class="small"
                                                                id="assessed-value-<?= $property['id'] ?>">₱<?= number_format($property['assessed_value'] ?? 0, 2) ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card border-0 shadow-sm mb-2">
                                            <div class="card-header bg-light py-2">
                                                <h6 class="mb-0 small"><i
                                                        class="fas fa-map-marker-alt text-warning me-2"></i>Location</h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div class="d-flex align-items-start">
                                                    <i class="fas fa-map-pin text-muted me-2 mt-1"></i>
                                                    <p class="mb-0 small">
                                                        <?= esc($property['full_address'] ?? ($property['street'] . ', ' . $property['barangay'] . ', ' . $property['city_municipality'] . ', ' . $property['province'])) ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <?php if (!empty($property['notes'])): ?>
                                            <div class="card border-0 shadow-sm mb-2">
                                                <div class="card-header bg-light py-2">
                                                    <h6 class="mb-0 small"><i class="fas fa-sticky-note text-info me-2"></i>Notes
                                                    </h6>
                                                </div>
                                                <div class="card-body py-2">
                                                    <p class="mb-0 small"><?= esc($property['notes']) ?></p>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light py-2">
                                                <h6 class="mb-0 small"><i
                                                        class="fas fa-history text-secondary me-2"></i>Assessment History</h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div id="assessment-history-<?= $property['id'] ?>"
                                                    class="assessment-history-content">
                                                    <div class="text-center text-muted py-2">
                                                        <i class="fas fa-history fa-sm mb-1"></i>
                                                        <p class="small mb-0">Loading assessment history...</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Assessor Assessments Section -->
                                        <div class="card border-0 shadow-sm mt-3">
                                            <div class="card-header bg-light py-2">
                                                <h6 class="mb-0 small"><i class="fas fa-user-tie text-primary me-2"></i>Assessor
                                                    Assessments</h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div id="assessor-assessments-<?= $property['id'] ?>"
                                                    class="assessor-assessments-content">
                                                    <div class="text-center text-muted py-2">
                                                        <i class="fas fa-user-tie fa-sm mb-1"></i>
                                                        <p class="small mb-0">Loading assessor assessments...</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- /col -->
                                </div>
                            </div>

                            <div class="modal-footer bg-light">
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-primary"
                                        onclick="editProperty(<?= $property['id'] ?>)">
                                        <i class="fas fa-edit me-1"></i>Edit Property
                                    </button>
                                    <button type="button" class="btn btn-outline-danger"
                                        onclick="deleteProperty(<?= $property['id'] ?>)">
                                        <i class="fas fa-trash me-1"></i>Delete Property
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (empty($properties)): ?>
            <div class="text-center py-5" id="propertiesEmptyStateInitial">
                <div class="display-6 text-muted mb-2"><i class="fas fa-home"></i></div>
                <h4 class="mb-1">No Properties Found</h4>
                <p class="text-muted">You don't have any properties yet. Add your first property to get started.</p>
                <button class="btn btn-primary" onclick="showAddPropertyModal()">
                    <i class="fas fa-plus me-1"></i>Add Property
                </button>
            </div>
        <?php endif; ?>

        <!-- Image Upload Modal -->
        <div class="modal fade" id="imageUploadModal" tabindex="-1" aria-labelledby="imageUploadModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="imageUploadModalLabel"><i class="fas fa-upload me-2"></i>Upload
                            Property Images</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="imageUploadForm" enctype="multipart/form-data">
                            <input type="hidden" id="uploadPropertyId" name="property_id">
                            <div class="mb-3">
                                <label for="imageCategory" class="form-label">Image Category</label>
                                <select class="form-select" id="imageCategory" name="image_category" required>
                                    <option value="exterior">Exterior View</option>
                                    <option value="interior">Interior View</option>
                                    <option value="documents">Documents</option>
                                    <option value="aerial">Aerial View</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="propertyImages" class="form-label">Select Images (Max 10, Max 5MB
                                    each)</label>
                                <input type="file" class="form-control" id="propertyImages" name="images[]" multiple
                                    accept="image/*" required>
                                <div class="form-text">Supported formats: JPG, PNG, GIF. Maximum file size: 5MB per
                                    image.</div>
                            </div>
                            <div class="upload-preview mb-3 d-none" id="uploadPreview">
                                <h6>Preview:</h6>
                                <div class="row" id="previewImages"></div>
                            </div>
                            <div class="upload-progress mb-3 d-none" id="uploadProgress">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted">Uploading images...</small>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="uploadPropertyImages()">
                            <i class="fas fa-upload me-1"></i>Upload Images
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function uploadPropertyImages() {
        const form = document.getElementById('imageUploadForm');
        const propertyId = document.getElementById('uploadPropertyId').value;
        const imageCategoryEl = document.getElementById('imageCategory');
        const imageCategory = imageCategoryEl ? imageCategoryEl.value : '';
        const fileInput = document.getElementById('propertyImages');
        const files = fileInput && fileInput.files ? fileInput.files : [];

        if (!propertyId) {
            showAdvancedNotification('Upload Error', 'Missing property ID. Please reopen the upload modal.', 'error');
            return;
        }
        if (!files || files.length === 0) {
            showAdvancedNotification('Upload Error', 'Please select at least one image to upload.', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('property_id', propertyId);
        formData.append('image_category', imageCategory);
        for (let i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }

        document.getElementById('uploadProgress').classList.remove('d-none');
        document.getElementById('uploadProgress').querySelector('.progress-bar').style.width = '0%';

        fetch('<?= base_url('owner/property-images/upload') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                document.getElementById('uploadProgress').classList.add('d-none');
                if (data.success) {
                    showAdvancedNotification('Success', 'Images uploaded successfully!', 'success');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('imageUploadModal'));
                    if (modal) modal.hide();
                    loadPropertyImages(propertyId);
                    form.reset();
                    if (fileInput) fileInput.value = '';
                } else {
                    showAdvancedNotification('Upload Failed', (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                showAdvancedNotification('Upload Failed', 'Please try again.', 'error');
                document.getElementById('uploadProgress').classList.add('d-none');
            });
    }

    function deletePropertyImage(imageId) {
        if (confirm('Are you sure you want to delete this image?')) {
            fetch(`<?= base_url('owner/property-images/image') ?>/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showAdvancedNotification('Deleted', 'Image deleted successfully!', 'success');
                        const modalShown = document.querySelector('.modal.show [id^="property-images-"]');
                        const propertyId = modalShown ? modalShown.id.replace('property-images-', '') : null;
                        if (propertyId) loadPropertyImages(propertyId);
                    } else {
                        showAdvancedNotification('Delete Failed', 'Failed to delete image: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    showAdvancedNotification('Delete Failed', 'Please try again.', 'error');
                });
        }
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof updateFilterResults === 'function') {
            const totalProperties = document.querySelectorAll('.property-card').length;
            updateFilterResults(totalProperties);
        }

        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.getElementById('propertySearch');
                if (searchInput) searchInput.focus();
            }
            if (e.key === 'Escape') {
                if (typeof clearPropertyFilters === 'function') clearPropertyFilters();
            }
        });

        // Load images and assessment status for all property cards when page loads
        document.querySelectorAll('.property-card').forEach(card => {
            const propertyId = card.dataset.propertyId || card.querySelector('[data-property-id]')?.dataset.propertyId;
            if (propertyId) {
                loadPropertyImages(propertyId);
                loadAssessmentStatus(propertyId);
            }
        });

        document.querySelectorAll('[id^="viewPropertyModal-"]').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                const propertyId = this.id.replace('viewPropertyModal-', '');
                loadPropertyImages(propertyId);
                loadAssessmentData(propertyId);
            });
        });
    });

    function showImageUploadModal(propertyId) {
        document.getElementById('uploadPropertyId').value = propertyId;
        const modal = new bootstrap.Modal(document.getElementById('imageUploadModal'));
        modal.show();
    }

    function loadPropertyImages(propertyId) {
        console.log('Loading images for property:', propertyId);

        fetch(`<?= base_url('owner/property-images/property') ?>/${propertyId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('Image data received:', data);
                if (data.success) {
                    renderPropertyImages(propertyId, data.images, data.stats);
                } else {
                    console.error('Failed to load property images:', data.message);
                    showImagePlaceholder(propertyId);
                }
            })
            .catch(error => {
                console.error('Error loading property images:', error);
                showImagePlaceholder(propertyId);
            });
    }

    function loadAssessmentStatus(propertyId) {
        console.log('Loading assessment status for property:', propertyId);

        fetch(`<?= base_url('owner/property/assessment-status') ?>/${propertyId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Assessment status response status:', response.status);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('Assessment status data received:', data);
                if (data.success) {
                    renderAssessmentStatus(propertyId, data.assessment_status);
                } else {
                    console.error('Failed to load assessment status:', data.message);
                    showDefaultAssessmentStatus(propertyId);
                }
            })
            .catch(error => {
                console.error('Error loading assessment status:', error);
                showDefaultAssessmentStatus(propertyId);
            });
    }

    function showImagePlaceholder(propertyId) {
        // Handle modal carousel
        const inner = document.getElementById(`property-carousel-inner-${propertyId}`);
        const indicators = document.querySelector(`#propertyCarousel-${propertyId} .carousel-indicators`);

        // Handle property card image
        const propertyImageContainer = document.getElementById(`property-image-container-${propertyId}`);

        // Update property card image
        if (propertyImageContainer) {
            propertyImageContainer.innerHTML = `
                <img src="<?= base_url('public/asset/img/property-default.jpg') ?>" 
                     class="property-main-image" 
                     alt="Property image"
                     onload="this.style.opacity=1">
            `;
        }

        // Update modal carousel if it exists
        if (inner) {
            inner.innerHTML = `
                <div class="carousel-item active">
                    <img src="<?= base_url('public/asset/img/property-default.jpg') ?>" class="d-block w-100 property-main-image" alt="Property image">
                    <div class="carousel-caption d-none d-md-block">
                        <div class="badge bg-secondary">
                            <i class="fas fa-image me-1"></i>
                            <span>Property Image</span>
                        </div>
                    </div>
                </div>
            `;
        }
        if (indicators) {
            indicators.innerHTML = `
                <button type="button" data-bs-target="#propertyCarousel-${propertyId}" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            `;
        }
    }

    function renderAssessmentStatus(propertyId, assessmentStatus) {
        console.log('Rendering assessment status for property:', propertyId, 'Status:', assessmentStatus);

        const statusContainer = document.getElementById(`property-assessment-status-${propertyId}`);
        if (statusContainer) {
            const effectiveStatus = assessmentStatus || 'unassessed';
            const statusColor = getAssessmentStatusColor(effectiveStatus);
            const statusText = getAssessmentStatusText(effectiveStatus);

            statusContainer.innerHTML = `
                <span class="badge bg-${statusColor} px-3 py-2 fw-semibold text-uppercase">
                    ${statusText}
                </span>
            `;
        }
    }

    function showDefaultAssessmentStatus(propertyId) {
        console.log('Showing default assessment status for property:', propertyId);

        const statusContainer = document.getElementById(`property-assessment-status-${propertyId}`);
        if (statusContainer) {
            statusContainer.innerHTML = `
                <span class="badge bg-${getAssessmentStatusColor('unassessed')} px-3 py-2 fw-semibold text-uppercase">
                    ${getAssessmentStatusText('unassessed')}
                </span>
            `;
        }
    }

    function renderPropertyImages(propertyId, images) {
        console.log('Rendering images for property:', propertyId, 'Images count:', images.length);

        // Handle modal carousel
        const inner = document.getElementById(`property-carousel-inner-${propertyId}`);
        const indicators = document.querySelector(`#propertyCarousel-${propertyId} .carousel-indicators`);

        // Handle property card image
        const propertyImageContainer = document.getElementById(`property-image-container-${propertyId}`);

        console.log('Property image container found:', !!propertyImageContainer);
        console.log('Modal carousel inner found:', !!inner);

        if (!images || images.length === 0) {
            console.log('No images to render, showing placeholder');
            showImagePlaceholder(propertyId);
            return;
        }

        // Update property card image (show first image)
        if (propertyImageContainer && images.length > 0) {
            const firstImage = images[0];
            console.log('Updating property card image with:', firstImage.image_path);
            propertyImageContainer.innerHTML = `
                <img src="<?= base_url() ?>/${firstImage.image_path}" 
                     alt="${firstImage.original_filename}" 
                     class="property-main-image"
                     onerror="this.onerror=null;this.src='<?= base_url('public/asset/img/property-default.jpg') ?>';"
                     onload="this.style.opacity=1">
            `;
        }

        // Update modal carousel if it exists
        if (inner) {
            if (indicators) {
                indicators.innerHTML = images.map((_, idx) => `
                    <button type="button" data-bs-target="#propertyCarousel-${propertyId}" data-bs-slide-to="${idx}" class="${idx === 0 ? 'active' : ''}" aria-current="${idx === 0 ? 'true' : 'false'}" aria-label="Slide ${idx + 1}"></button>
                `).join('');
            }

            inner.innerHTML = images.map((image, idx) => `
                <div class="carousel-item ${idx === 0 ? 'active' : ''}">
                    <img src="<?= base_url() ?>/${image.image_path}" class="d-block w-100 property-main-image" alt="${image.original_filename}"
                         onerror="this.onerror=null;this.src='<?= base_url('public/asset/img/property-default.jpg') ?>';">
                    <div class="carousel-caption d-none d-md-block">
                        <div class="badge bg-dark bg-opacity-75"><i class="fas fa-image me-1"></i>${image.image_category || 'Property Image'}</div>
                    </div>
                </div>
            `).join('');
        }
    }

    function loadAssessmentDetails(propertyId) {
        fetch(`<?= base_url('owner/assessor/assessment/form') ?>/${propertyId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    renderAssessmentDetails(propertyId, data.data);
                } else {
                    console.error('Failed to load assessment details:', data.message);
                    showAssessmentPlaceholder(propertyId);
                }
            })
            .catch(error => {
                console.error('Error loading assessment details:', error);
                showAssessmentPlaceholder(propertyId);
            });
    }

    function showAssessmentPlaceholder(propertyId) {
        const container = document.getElementById(`assessment-details-${propertyId}`);
        if (container) {
            container.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-chart-line fa-2x mb-2"></i>
                    <p>Assessment details not available</p>
                    <small>Contact an assessor for property valuation</small>
                </div>
            `;
        }
    }

    function renderAssessmentDetails(propertyId, data) {
        const container = document.getElementById(`assessment-details-${propertyId}`);
        const property = data.property;
        const assessments = data.assessments || [];

        let html = `
            <div class="assessment-item">
                <h6><i class="fas fa-chart-line me-2"></i>Current Values</h6>
                <div class="row">
                    <div class="col-6">
                        <div class="fw-bold">₱${numberFormat(property.market_value || 0)}</div>
                        <small class="text-muted">Market Value</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold">₱${numberFormat(property.assessed_value || 0)}</div>
                        <small class="text-muted">Assessed Value</small>
                    </div>
                </div>
            </div>
        `;

        if (assessments.length > 0) {
            const latestAssessment = assessments[0];
            html += `
                <div class="assessment-item mt-2">
                    <h6><i class="fas fa-history me-2"></i>Latest Assessment</h6>
                    <div class="row">
                        <div class="col-6">
                            <div>${latestAssessment.assessment_type}</div>
                            <small class="text-muted">Type</small>
                        </div>
                        <div class="col-6">
                            <div>${latestAssessment.status}</div>
                            <small class="text-muted">Status</small>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">Date: ${latestAssessment.assessment_date}</small>
                    </div>
                </div>
            `;
        } else {
            html += `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-chart-line fa-2x mb-2"></i>
                    <p>No assessments yet</p>
                    <small>Contact an assessor for property valuation</small>
                </div>
            `;
        }

        if (container) container.innerHTML = html;
    }

    function viewImage(imagePath, filename) {
        const modalHtml = `
            <div class="modal fade" id="imageViewModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${filename}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="${imagePath}" alt="${filename}" class="img-fluid" style="max-height: 70vh;">
                        </div>
                    </div>
                </div>
            </div>
        `;
        const existingModal = document.getElementById('imageViewModal');
        if (existingModal) existingModal.remove();
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById('imageViewModal'));
        modal.show();
        document.getElementById('imageViewModal').addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }

    function numberFormat(number) {
        return new Intl.NumberFormat('en-PH').format(number);
    }

    function showAlert(message, type = 'info') {
        showAdvancedNotification('Alert', message, type, 5000);
    }

    function editProperty(propertyId) {
        showAdvancedNotification('Feature Not Available', 'Property editing functionality not yet implemented. Please contact the administrator.', 'info', 5000);
        // Edit property: propertyId
    }

    function deleteProperty(propertyId) {
        if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
            showAdvancedNotification('Feature Not Available', 'Property deletion functionality not yet implemented. Please contact the administrator.', 'info', 5000);
            // Delete property: propertyId
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const propertyImagesInput = document.getElementById('propertyImages');
        if (propertyImagesInput) {
            propertyImagesInput.addEventListener('change', function(e) {
                const files = e.target.files;
                const preview = document.getElementById('uploadPreview');
                const previewImages = document.getElementById('previewImages');

                if (files.length > 0) {
                    preview.classList.remove('d-none');
                    previewImages.innerHTML = '';
                    Array.from(files).forEach(file => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const col = document.createElement('div');
                                col.className = 'col-6 col-md-3';
                                col.innerHTML = `
                                    <img src="${e.target.result}" alt="Preview" class="img-fluid rounded border">
                                    <small class="d-block text-center mt-1">${file.name}</small>
                                `;
                                previewImages.appendChild(col);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                } else {
                    preview.classList.add('d-none');
                }
            });
        }

        document.addEventListener('click', function(e) {
            const closeEl = e.target.closest('.btn-close[data-bs-dismiss="modal"], .btn[data-bs-dismiss="modal"]');
            if (!closeEl) return;
            const modalEl = closeEl.closest('.modal');
            if (!modalEl || !modalEl.id || !modalEl.id.startsWith('viewPropertyModal-')) return;
            const instance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            instance.hide();
        });
    });

    // Debug function to check current session and environment
    function debugSession() {
        if (!window.DEBUG_LOG) return;
        console.log('=== Session Debug Info ===');
        console.log('Current URL:', window.location.href);
        console.log('User agent:', navigator.userAgent);
        console.log('Cookies enabled:', navigator.cookieEnabled);
        console.log('Current pathname:', window.location.pathname);

        // Check if we're in the owner section
        if (window.location.pathname.includes('/owner')) {
            console.log('✅ User is in owner section');
        } else {
            console.log('❌ User is NOT in owner section');
        }

        // Check for session cookies
        const cookies = document.cookie.split(';').map(cookie => cookie.trim());
        console.log('Available cookies:', cookies);

        console.log('=== End Debug Info ===');
    }

    // Run debug on page load (only when DEBUG_LOG enabled)
    debugSession();

    function loadAssessmentData(propertyId) {
        loadCurrentAssessment(propertyId);
        loadAssessmentHistory(propertyId);
        // Also load assessor assessments if available
        loadAssessorAssessments(propertyId);
    }

    function loadCurrentAssessment(propertyId) {
        console.log('Loading assessment for property:', propertyId);
        const url = `<?= base_url('owner/api/properties') ?>/${propertyId}/assessment`;
        console.log('Fetching from URL:', url);

        fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin' // Include cookies/session
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('Assessment data received:', data);
                if (data.success && data.assessment) {
                    updateAssessmentValues(propertyId, data.assessment);
                } else {
                    showDefaultAssessmentValues(propertyId);
                }
            })
            .catch(error => {
                console.error('Error loading assessment:', error);
                showDefaultAssessmentValues(propertyId);
            });
    }

    function loadAssessmentHistory(propertyId) {
        console.log('Loading assessment history for property:', propertyId);
        const url = `<?= base_url('owner/api/properties') ?>/${propertyId}/assessments`;
        console.log('Fetching from URL:', url);

        fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin' // Include cookies/session
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('Assessment history data received:', data);
                if (data.success && data.assessments) {
                    renderAssessmentHistory(propertyId, data.assessments);
                } else {
                    showNoAssessmentHistory(propertyId);
                }
            })
            .catch(error => {
                console.error('Error loading assessment history:', error);
                showNoAssessmentHistory(propertyId);
            });
    }

    function loadAssessorAssessments(propertyId) {
        console.log('Loading assessor assessments for property:', propertyId);
        const url = `<?= base_url('assessor/property') ?>/${propertyId}/assessments`;
        console.log('Fetching from URL:', url);

        fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin' // Include cookies/session
            })
            .then(response => {
                console.log('Assessor response status:', response.status);
                console.log('Assessor response headers:', response.headers);
                if (!response.ok) {
                    console.warn('Assessor assessments not accessible, status:', response.status);
                    return null; // Don't throw error, just return null
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success && data.assessments) {
                    console.log('Assessor assessment data received:', data);
                    renderAssessorAssessments(propertyId, data.assessments);
                } else {
                    console.log('No assessor assessments available or accessible');
                    showNoAssessorAssessments(propertyId);
                }
            })
            .catch(error => {
                console.error('Error loading assessor assessments:', error);
                showNoAssessorAssessments(propertyId);
            });
    }

    function updateAssessmentValues(propertyId, assessment) {
        const marketValueEl = document.getElementById(`market-value-${propertyId}`);
        if (marketValueEl) marketValueEl.innerHTML = `₱${numberFormat(assessment.market_value || 0)}`;

        const assessedValueEl = document.getElementById(`assessed-value-${propertyId}`);
        if (assessedValueEl) assessedValueEl.innerHTML = `₱${numberFormat(assessment.assessed_value || 0)}`;

        const landValueEl = document.getElementById(`land-value-${propertyId}`);
        if (landValueEl) landValueEl.innerHTML = `₱${numberFormat(assessment.land_value || 0)}`;

        const improvementValueEl = document.getElementById(`improvement-value-${propertyId}`);
        if (improvementValueEl) improvementValueEl.innerHTML = `₱${numberFormat(assessment.improvement_value || 0)}`;

        const assessmentLevelEl = document.getElementById(`assessment-level-${propertyId}`);
        if (assessmentLevelEl) assessmentLevelEl.innerHTML = `${numberFormat(assessment.assessment_level || 0)}%`;

        updateAssessmentDetails(propertyId, assessment);
    }

    function updateAssessmentDetails(propertyId, assessment) {
        const detailsContainer = document.getElementById(`assessment-details-${propertyId}`);
        if (detailsContainer) {
            detailsContainer.innerHTML = `
                <div class="assessment-info">
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted d-block">Assessment Type</small>
                            <span class="badge bg-info">${assessment.assessment_type || 'N/A'}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Assessment Date</small>
                            <span class="fw-bold">${assessment.assessment_date || 'N/A'}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Effectivity Year</small>
                            <span class="fw-bold">${assessment.effectivity_year || 'N/A'}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-${getAssessmentStatusColor(assessment.status)}">${assessment.status || 'N/A'}</span>
                        </div>
                        <div class="col-12">
                            <small class="text-muted d-block">Assessment Method</small>
                            <span class="fw-bold">${assessment.assessment_method || 'N/A'}</span>
                        </div>
                        <div class="col-12">
                            <small class="text-muted d-block">Next Reassessment</small>
                            <span class="fw-bold">${assessment.next_reassessment_date || 'N/A'}</span>
                        </div>
                    </div>
                </div>
            `;
        }
    }

    function renderAssessmentHistory(propertyId, assessments) {
        const historyContainer = document.getElementById(`assessment-history-${propertyId}`);
        if (!historyContainer) return;

        if (assessments.length === 0) {
            historyContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-history fa-2x mb-2"></i>
                    <p>No assessment history available</p>
                </div>
            `;
            return;
        }

        let historyHtml = '<div class="assessment-timeline">';
        assessments.forEach((assessment, index) => {
            const statusColor = getAssessmentStatusColor(assessment.status);
            const isCurrent = index === 0;

            historyHtml += `
                <div class="timeline-item ${isCurrent ? 'current' : ''} mb-3">
                    <div class="timeline-marker ${isCurrent ? 'bg-primary' : 'bg-secondary'}"></div>
                    <div class="timeline-content">
                        <div class="card border-${statusColor === 'success' ? 'success' : statusColor === 'warning' ? 'warning' : 'secondary'}">
                            <div class="card-header bg-${statusColor === 'success' ? 'success' : statusColor === 'warning' ? 'warning' : 'secondary'} text-white d-flex justify-content-between align-items-center py-2">
                                <span class="fw-bold">${assessment.assessment_type || 'Assessment'}</span>
                                <span class="badge bg-light text-dark">${assessment.status || 'N/A'}</span>
                            </div>
                            <div class="card-body py-2">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Assessment Date</small>
                                        <span class="fw-bold">${assessment.assessment_date || 'N/A'}</span>
                            </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Effectivity Year</small>
                                        <span class="fw-bold">${assessment.effectivity_year || 'N/A'}</span>
                        </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Market Value</small>
                                        <span class="fw-bold text-primary">₱${numberFormat(assessment.market_value || 0)}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Assessed Value</small>
                                        <span class="fw-bold text-success">₱${numberFormat(assessment.assessed_value || 0)}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Assessment Method</small>
                                        <span class="fw-bold">${assessment.assessment_method || 'N/A'}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Created</small>
                                        <span class="text-muted">${assessment.created_at || 'N/A'}</span>
                                    </div>
                                    ${assessment.assessor_notes ? `
                                    <div class="col-12">
                                        <small class="text-muted d-block">Notes</small>
                                        <span class="text-muted">${assessment.assessor_notes}</span>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        historyHtml += '</div>';
        historyContainer.innerHTML = historyHtml;
    }

    function showDefaultAssessmentValues(propertyId) {
        const detailsContainer = document.getElementById(`assessment-details-${propertyId}`);
        if (detailsContainer) {
            detailsContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2 text-warning"></i>
                    <p>No approved assessment data available</p>
                    <small>Contact an assessor for property valuation</small>
                </div>
            `;
        }
    }

    function showNoAssessmentHistory(propertyId) {
        const historyContainer = document.getElementById(`assessment-history-${propertyId}`);
        if (historyContainer) {
            historyContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-info-circle fa-2x mb-2 text-info"></i>
                    <p>No assessment history available</p>
                    <small>This property hasn't been assessed yet</small>
                </div>
            `;
        }
    }

    function renderAssessorAssessments(propertyId, assessments) {
        const assessorContainer = document.getElementById(`assessor-assessments-${propertyId}`);
        if (!assessorContainer) return;

        if (assessments.length === 0) {
            showNoAssessorAssessments(propertyId);
            return;
        }

        let assessorHtml = `
            <div class="assessor-assessments-section">
                <h6 class="section-title mb-3">
                    <i class="fas fa-user-tie text-primary me-2"></i>Assessor Assessments
                </h6>
                <div class="assessor-assessments-list">
        `;

        assessments.forEach((assessment, index) => {
            const statusColor = getAssessmentStatusColor(assessment.status);
            const isLatest = index === 0;
            const approvalInfo = assessment.approved_by ?
                `<small class="text-muted d-block">Approved by: ${assessment.assessor_firstname || 'Unknown'} ${assessment.assessor_lastname || ''}</small>
                 <small class="text-muted d-block">Approved: ${assessment.approved_at || 'N/A'}</small>` : '';

            assessorHtml += `
                <div class="assessor-assessment-item ${isLatest ? 'latest' : ''} mb-3">
                    <div class="card border-${statusColor === 'success' ? 'success' : statusColor === 'warning' ? 'warning' : 'secondary'}">
                        <div class="card-header bg-${statusColor === 'success' ? 'success' : statusColor === 'warning' ? 'warning' : 'secondary'} text-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold">${assessment.assessment_type || 'Assessment'}</span>
                            <span class="badge bg-light text-dark">${assessment.status || 'N/A'}</span>
                        </div>
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Assessment Number</small>
                                    <span class="fw-bold text-info">${assessment.assessment_number || 'N/A'}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Transaction ID</small>
                                    <span class="fw-bold">#${assessment.transaction_id || 'N/A'}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Assessment Date</small>
                                    <span class="fw-bold">${assessment.assessment_date || 'N/A'}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Effectivity Year</small>
                                    <span class="fw-bold">${assessment.effectivity_year || 'N/A'}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Market Value</small>
                                    <span class="fw-bold text-primary">₱${numberFormat(assessment.market_value || 0)}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Land Value</small>
                                    <span class="fw-bold text-warning">₱${numberFormat(assessment.land_value || 0)}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Improvement Value</small>
                                    <span class="fw-bold text-info">₱${numberFormat(assessment.improvement_value || 0)}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Assessed Value</small>
                                    <span class="fw-bold text-success">₱${numberFormat(assessment.assessed_value || 0)}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Total Value</small>
                                    <span class="fw-bold text-primary">₱${numberFormat(assessment.total_value || 0)}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Assessment Level</small>
                                    <span class="fw-bold">${assessment.assessment_level || 0}%</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Tax Amount</small>
                                    <span class="fw-bold text-danger">₱${numberFormat(assessment.tax_amount || 0)}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Assessment Method</small>
                                    <span class="fw-bold">${assessment.assessment_method || 'N/A'}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Next Reassessment</small>
                                    <span class="fw-bold">${assessment.next_reassessment_date || 'N/A'}</span>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block">Assessor Notes</small>
                                    <span class="text-muted">${assessment.assessor_notes || 'No notes provided'}</span>
                                </div>
                                ${assessment.admin_comments ? `
                                <div class="col-12">
                                    <small class="text-muted d-block">Admin Comments</small>
                                    <span class="text-muted">${assessment.admin_comments}</span>
                                </div>
                                ` : ''}
                                ${assessment.revision_reason ? `
                                <div class="col-12">
                                    <small class="text-muted d-block">Revision Reason</small>
                                    <span class="text-muted text-danger">${assessment.revision_reason}</span>
                                </div>
                                ` : ''}
                                <div class="col-12">
                                    <small class="text-muted d-block">Created</small>
                                    <span class="text-muted">${assessment.created_at || 'N/A'}</span>
                                </div>
                                ${assessment.updated_at && assessment.updated_at !== assessment.created_at ? `
                                <div class="col-12">
                                    <small class="text-muted d-block">Last Updated</small>
                                    <span class="text-muted">${assessment.updated_at}</span>
                                </div>
                                ` : ''}
                                ${approvalInfo ? `
                                <div class="col-12">
                                    ${approvalInfo}
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        assessorHtml += `                </div>
            </div>
        `;

        assessorContainer.innerHTML = assessorHtml;
    }

    function showNoAssessorAssessments(propertyId) {
        const assessorContainer = document.getElementById(`assessor-assessments-${propertyId}`);
        if (assessorContainer) {
            assessorContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-user-tie fa-2x mb-2 text-muted"></i>
                    <p>No assessor assessments available</p>
                    <small>Assessors haven't created assessments for this property yet</small>
                </div>
            `;
        }
    }

    function getAssessmentStatusColor(status) {
        const statusColors = {
            'unassessed': 'secondary',
            'draft': 'secondary',
            'pending_approval': 'warning',
            'approved': 'success',
            'rejected': 'danger',
            'revised': 'info'
        };
        return statusColors[status] || 'secondary';
    }

    function getAssessmentStatusText(status) {
        const statusTexts = {
            'unassessed': 'UNASSESSED',
            'draft': 'DRAFT',
            'pending_approval': 'PENDING APPROVAL',
            'approved': 'APPROVED',
            'rejected': 'REJECTED',
            'revised': 'REVISED'
        };
        return statusTexts[status] || (status ? status.toUpperCase() : 'UNASSESSED');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const saved = localStorage.getItem('propertiesView') || 'grid';
        if (typeof togglePropertiesView === 'function') {
            togglePropertiesView(saved);
        }
    });
</script>

<script>
    function togglePropertiesView(viewType) {
        const container = document.getElementById('propertiesContainer');
        const gridBtn = document.querySelector('#properties .view-btn[data-view="grid"]');
        const listBtn = document.querySelector('#properties .view-btn[data-view="list"]');
        if (!container || !gridBtn || !listBtn) return;

        container.classList.remove('view-grid', 'view-list');
        container.classList.add(viewType === 'list' ? 'view-list' : 'view-grid');

        gridBtn.classList.toggle('active', viewType === 'grid');
        listBtn.classList.toggle('active', viewType === 'list');

        localStorage.setItem('propertiesView', viewType);
    }

    function showPropertyMapPlotter() {
        showAdvancedNotification(
            'Map Plotter',
            'Map Plotter will display the location of assessed properties with polygons from the iAssess map. This feature is coming soon!',
            'info',
            5000
        );
        // TODO: Implement map plotter functionality
        // This will show assessed properties on a map with their polygon boundaries
    }

    // Missing JavaScript functions
    function savePropertyEdit() {
        const propertyId = document.getElementById('editPropertyId').value;
        const formData = new FormData(document.getElementById('editPropertyForm'));

        // Convert FormData to JSON
        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });

        // Show loading state
        const saveBtn = document.getElementById('savePropertyEditBtn');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
        saveBtn.disabled = true;

        fetch(`<?= base_url('owner/property/update') ?>/${propertyId}`, {
                method: 'POST',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                }),
                body: JSON.stringify(data)
            })
            .then(response => {
                refreshCsrfFromResponse(response);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showAdvancedNotification('Success', 'Property updated successfully!', 'success', 3000);

                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('propertyEditModal'));
                    if (modal) modal.hide();

                    // Refresh page to show updated data
                    location.reload();
                } else {
                    throw new Error(data.message || 'Failed to update property');
                }
            })
            .catch(error => {
                console.error('Error updating property:', error);
                showAdvancedNotification('Error', `Failed to update property: ${error.message}`, 'error', 5000);
            })
            .finally(() => {
                // Reset button state
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
    }

    function editProperty(propertyId) {
        // First check if property can be edited (not assessed/approved)
        checkPropertyEditability(propertyId).then(canEdit => {
            if (!canEdit.allowed) {
                showAdvancedNotification(
                    'Cannot Edit Property',
                    canEdit.reason,
                    'warning',
                    6000
                );
                return;
            }

            // Load property data and show edit modal
            loadPropertyForEdit(propertyId);
        });
    }

    function checkPropertyEditability(propertyId) {
        return fetch(`<?= base_url('owner/property/assessment-status') ?>/${propertyId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const status = data.assessment_status;

                    // Property cannot be edited if it has been assessed (approved status)
                    if (status === 'approved') {
                        return {
                            allowed: false,
                            reason: 'This property cannot be edited because it has already been assessed and approved. Contact the assessor\'s office if you need to make changes.',
                            status: status
                        };
                    }

                    // Property can be edited if no assessment or still in draft/pending
                    return {
                        allowed: true,
                        reason: 'Property can be edited',
                        status: status
                    };
                } else {
                    // If we can't determine status, allow editing but warn
                    return {
                        allowed: true,
                        reason: 'Could not determine assessment status',
                        status: 'unknown'
                    };
                }
            })
            .catch(error => {
                console.error('Error checking property editability:', error);
                // If there's an error, allow editing but warn
                return {
                    allowed: true,
                    reason: 'Could not verify assessment status',
                    status: 'error'
                };
            });
    }

    function loadPropertyForEdit(propertyId) {
        fetch(`<?= base_url('owner/property/edit') ?>/${propertyId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    populateEditForm(data.property);
                    const modal = new bootstrap.Modal(document.getElementById('propertyEditModal'));
                    modal.show();
                } else {
                    showAdvancedNotification('Error', 'Failed to load property data for editing', 'error', 5000);
                }
            })
            .catch(error => {
                console.error('Error loading property for edit:', error);
                showAdvancedNotification('Error', 'Failed to load property data', 'error', 5000);
            });
    }

    function populateEditForm(property) {
        document.getElementById('editPropertyId').value = property.id;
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
        document.getElementById('editYearConstructed').value = property.year_constructed || '';
        document.getElementById('editPropertyNotes').value = property.notes || '';
    }

    function deleteProperty(propertyId) {
        // First check if property can be deleted (not assessed/approved)
        checkPropertyEditability(propertyId).then(canEdit => {
            if (!canEdit.allowed) {
                showAdvancedNotification(
                    'Cannot Delete Property',
                    'This property cannot be deleted because it has already been assessed and approved. Contact the assessor\'s office for assistance.',
                    'warning',
                    6000
                );
                return;
            }

            if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
                performPropertyDeletion(propertyId);
            }
        });
    }

    function performPropertyDeletion(propertyId) {
        fetch(`<?= base_url('owner/property/delete') ?>/${propertyId}`, {
                method: 'DELETE',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                })
            })
            .then(response => {
                refreshCsrfFromResponse(response);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showAdvancedNotification('Success', 'Property deleted successfully!', 'success', 3000);

                    // Close any open modals
                    const modals = document.querySelectorAll('.modal.show');
                    modals.forEach(modal => {
                        const instance = bootstrap.Modal.getInstance(modal);
                        if (instance) instance.hide();
                    });

                    // Refresh page to show updated data
                    location.reload();
                } else {
                    throw new Error(data.message || 'Failed to delete property');
                }
            })
            .catch(error => {
                console.error('Error deleting property:', error);
                showAdvancedNotification('Error', `Failed to delete property: ${error.message}`, 'error', 5000);
            });
    }

    // Add missing filter and utility functions
    function clearPropertyFilters() {
        document.getElementById('propertySearch').value = '';
        document.getElementById('propertyTypeFilter').value = '';
        document.getElementById('propertyStatusFilter').value = '';
        document.getElementById('propertySortFilter').value = 'date_desc';

        filterProperties();
        showAdvancedNotification('Filters Cleared', 'All property filters have been reset', 'info', 2000);
    }

    function showPropertyMapPlotter() {
        if (window.mapPlotter) {
            window.mapPlotter.openMapPlotter();
        } else {
            showAdvancedNotification('Map Plotter Error', 'Map Plotter not available. Please refresh the page.', 'error', 5000);
        }
    }

    function filterProperties() {
        const searchTerm = document.getElementById('propertySearch').value.toLowerCase();
        const typeFilter = document.getElementById('propertyTypeFilter').value;
        const statusFilter = document.getElementById('propertyStatusFilter').value;

        const propertyCards = document.querySelectorAll('.property-card');
        let visibleCount = 0;

        propertyCards.forEach(card => {
            const name = card.dataset.name?.toLowerCase() || '';
            const type = card.dataset.type?.toLowerCase() || '';
            const status = card.dataset.status?.toLowerCase() || '';

            const matchesSearch = !searchTerm || name.includes(searchTerm);
            const matchesType = !typeFilter || type === typeFilter;
            const matchesStatus = !statusFilter || status === statusFilter;

            const isVisible = matchesSearch && matchesType && matchesStatus;

            card.style.display = isVisible ? 'block' : 'none';
            if (isVisible) visibleCount++;
        });

        updateFilterResults(visibleCount);
    }

    function updateFilterResults(count) {
        const resultsElement = document.getElementById('filterResults');
        if (resultsElement) {
            const total = document.querySelectorAll('.property-card').length;
            resultsElement.textContent = `Showing ${count} of ${total} properties`;
        }
    }

    function sortProperties() {
        const sortBy = document.getElementById('propertySortFilter').value;
        const container = document.getElementById('propertiesGrid');
        const cards = Array.from(container.querySelectorAll('.property-card'));

        cards.sort((a, b) => {
            switch (sortBy) {
                case 'date_asc':
                    return new Date(a.dataset.created) - new Date(b.dataset.created);
                case 'date_desc':
                    return new Date(b.dataset.created) - new Date(a.dataset.created);
                case 'value_asc':
                    return parseFloat(a.dataset.value || 0) - parseFloat(b.dataset.value || 0);
                case 'value_desc':
                    return parseFloat(b.dataset.value || 0) - parseFloat(a.dataset.value || 0);
                case 'name_asc':
                    return (a.dataset.name || '').localeCompare(b.dataset.name || '');
                case 'name_desc':
                    return (b.dataset.name || '').localeCompare(a.dataset.name || '');
                default:
                    return 0;
            }
        });

        // Re-append sorted cards
        cards.forEach(card => container.appendChild(card));
    }

    function exportProperties() {
        showAdvancedNotification('Exporting', 'Preparing property export...', 'info', 2000);

        // Create a temporary link to trigger download
        const link = document.createElement('a');
        link.href = '<?= base_url('owner/properties/export') ?>';
        link.download = `properties-export-${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        setTimeout(() => {
            showAdvancedNotification('Export Complete', 'Property data has been exported successfully!', 'success', 3000);
        }, 1000);
    }

    function showAddPropertyModal() {
        // Open the add property modal
        const modal = new bootstrap.Modal(document.getElementById('addPropertyModal'));
        modal.show();
    }
</script>