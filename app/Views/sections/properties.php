<!-- Properties Section -->
<section id="properties" class="content-section">
    <div class="properties-header">
        <div class="section-title">
            <h2><i class="fas fa-home"></i> My Properties</h2>
            <p>Manage and monitor your property portfolio</p>
        </div>
        <div class="properties-actions">
            <button class="btn btn-primary" onclick="showAddPropertyModal()">
                <i class="fas fa-plus"></i> <span>Add Property</span>
            </button>
            <div class="view-toggle-group">
                <button class="view-toggle-btn active" onclick="toggleView('properties', 'grid')" title="Grid View">
                    <i class="fas fa-th-large"></i>
                </button>
                <button class="view-toggle-btn" onclick="toggleView('properties', 'list')" title="List View">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Properties Stats Bar -->
    <div class="properties-stats-bar">
        <div class="stat-item">
            <div class="stat-icon bg-primary">
                <i class="fas fa-home"></i>
            </div>
            <div class="stat-content">
                <h4><?= count($properties ?? []) ?: 0 ?></h4>
                <span>Total Properties</span>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon bg-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h4><?= array_filter($properties ?? [], function ($p) {
                        return $p['status'] === 'active';
                    }) ? count(array_filter($properties, function ($p) {
                        return $p['status'] === 'active';
                    })) : 0 ?>
                </h4>
                <span>Active</span>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h4><?= !empty($properties) ? count(array_filter($properties, function ($p) {
                        return in_array($p['status'], ['pending', 'under_review']);
                    })) : 0 ?>
                </h4>
                <span>Pending</span>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon bg-info">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <h4>₱<?= !empty($properties) ? number_format(array_sum(array_column($properties, 'assessed_value'))) : '0' ?>
                </h4>
                <span>Total Assessed Value</span>
            </div>
        </div>
    </div>

    <!-- Properties Filters -->
    <div class="properties-filters">
        <div class="filter-row">
            <div class="filter-group">
                <label>Search Properties</label>
                <div class="search-input-group">
                    <i class="fas fa-search"></i>
                    <input type="text" id="propertySearch" placeholder="Search by address, type, or title number..."
                        onkeyup="filterProperties()">
                </div>
            </div>
            <div class="filter-group">
                <label>Property Type</label>
                <select id="propertyTypeFilter" onchange="filterProperties()">
                    <option value="">All Types</option>
                    <option value="residential">Residential</option>
                    <option value="commercial">Commercial</option>
                    <option value="industrial">Industrial</option>
                    <option value="agricultural">Agricultural</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select id="propertyStatusFilter" onchange="filterProperties()">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="under_review">Under Review</option>
                    <option value="disputed">Disputed</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Sort By</label>
                <select id="propertySortFilter" onchange="sortProperties()">
                    <option value="date_desc">Newest First</option>
                    <option value="date_asc">Oldest First</option>
                    <option value="value_desc">Highest Value</option>
                    <option value="value_asc">Lowest Value</option>
                    <option value="name_asc">Name A-Z</option>
                    <option value="name_desc">Name Z-A</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <button class="btn btn-outline-secondary" onclick="clearPropertyFilters()">
                <i class="fas fa-times"></i> Clear Filters
            </button>
            <button class="btn btn-outline-info" onclick="showPropertyMap()">
                <i class="fas fa-map-marker-alt"></i> Map View
            </button>
            <button class="btn btn-outline-success" onclick="exportProperties()">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Filter Results Display -->
    <div class="filter-results-bar">
        <span id="filterResults">Showing all properties</span>
    </div>

    <div class="properties-container view-grid" id="propertiesContainer">
        <div class="properties-grid" id="propertiesGrid">
            <?php if (!empty($properties)): ?>
                <?php foreach ($properties as $property): ?>
                    <div class="property-card" data-type="<?= strtolower($property['property_type']) ?>"
                        data-status="<?= $property['status'] ?>" data-value="<?= $property['assessed_value'] ?? 0 ?>"
                        data-created="<?= $property['created_at'] ?>"
                        data-name="<?= esc($property['tax_declaration_no'] . ' - ' . $property['street']) ?>">
                        <div class="property-image">
                            <?php
                            $imageUrl = !empty($property['property_image']) ?
                                base_url('uploads/properties/' . $property['property_image']) :
                                base_url('public/asset/img/property-default.jpg');
                            ?>
                            <img src="<?= $imageUrl ?>" alt="Property"
                                onerror="this.src='<?= base_url('public/asset/img/property-default.jpg') ?>'"
                                onload="this.style.opacity=1">
                            <div class="property-status <?= $property['status'] ?>">
                                <i class="fas <?= $property['status'] === 'active' ? 'fa-check-circle' : 'fa-clock' ?>"></i>
                                <?= ucfirst($property['status']) ?>
                            </div>
                            <div class="property-actions">
                                <button class="action-btn" data-bs-toggle="modal" data-bs-target="#viewPropertyModal-<?= $property['id'] ?>"
                                    title="View Details">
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
                                    <span>Area: <?= number_format($property['land_area'] ?? $property['floor_area'] ?? 0, 2) ?> sq.m</span>
                                </div>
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
    <!--  EDIT Property Modal -->
    <div class="modal fade" id="propertyEditModal" tabindex="-1" aria-labelledby="propertyEditModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="propertyEditModalLabel">
                        <i class="fas fa-edit"></i> Edit Property
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editPropertyForm">
                        <input type="hidden" id="editPropertyId" name="id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tax Declaration No.</label>
                                <input type="text" class="form-control" id="editTaxDeclarationNo" name="tax_declaration_no" required>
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
                                <input type="text" class="form-control" id="editPropertyClassification" name="property_classification">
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
                                <input type="text" class="form-control" id="editCityMunicipality" name="city_municipality" required>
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
                                <input type="number" class="form-control" id="editLandArea" name="land_area" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Floor Area (sq.m)</label>
                                <input type="number" class="form-control" id="editFloorArea" name="floor_area" step="0.01">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Market Value</label>
                                <input type="number" class="form-control" id="editMarketValue" name="market_value" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Year Constructed</label>
                                <input type="number" class="form-control" id="editYearConstructed" name="year_constructed">
                            </div>
                            <div class="col-12">
                                <h6 class="mb-3">Property Boundaries</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">North</label>
                                        <input type="text" class="form-control" id="editBoundariesNorth" name="boundaries_north">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">South</label>
                                        <input type="text" class="form-control" id="editBoundariesSouth" name="boundaries_south">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">East</label>
                                        <input type="text" class="form-control" id="editBoundariesEast" name="boundaries_east">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">West</label>
                                        <input type="text" class="form-control" id="editBoundariesWest" name="boundaries_west">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" id="editPropertyNotes" name="notes" rows="3"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" onclick="savePropertyEdit()" id="savePropertyEditBtn">Save Changes</button>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Initialize the modal with Bootstrap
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
    <div class="empty-state" id="propertiesEmptyState" style="display: none;">
        <div class="empty-icon">
            <i class="fas fa-home"></i>
        </div>
        <h4>No Properties Found</h4>
        <p>No properties match your current filters. Try adjusting your search criteria or add a new property.</p>
        <button class="btn btn-primary" onclick="clearPropertyFilters()">
            <i class="fas fa-refresh"></i> Clear Filters
        </button>
    </div>


    <!-- View Property Modals -->
    <?php if (!empty($properties)): ?>
        <?php foreach ($properties as $property): ?>
            <div class="modal fade" id="viewPropertyModal-<?= $property['id'] ?>" tabindex="-1" aria-labelledby="viewPropertyModalLabel-<?= $property['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content property-modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title d-flex align-items-center gap-2" id="viewPropertyModalLabel-<?= $property['id'] ?>">
                                <i class="fas fa-home"></i> Property Details
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-5">
                                    <div class="property-modal-image-wrapper mb-3">
                                        <img src="<?= !empty($property['property_image']) ? base_url('uploads/properties/' . $property['property_image']) : base_url('public/asset/img/property-default.jpg') ?>" alt="Property Image" class="img-fluid rounded shadow-sm property-modal-image">
                                        <span class="property-modal-status badge bg-<?= $property['status'] === 'active' ? 'primary' : ($property['status'] === 'pending' ? 'warning' : 'secondary') ?> position-absolute top-0 end-0 m-2 px-3 py-2 fs-6">
                                            <i class="fas <?= $property['status'] === 'active' ? 'fa-check-circle' : ($property['status'] === 'pending' ? 'fa-clock' : 'fa-info-circle') ?> me-1"></i>
                                            <?= ucfirst($property['status']) ?>
                                        </span>
                                    </div>
                                    <div class="text-center mt-2">
                                        <span class="badge bg-info text-dark fs-6"><i class="fas fa-ruler-combined me-1"></i> <?= number_format($property['land_area'] ?? $property['floor_area'] ?? 0, 2) ?> sq.m</span>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h4 class="mb-2 text-primary fw-bold d-flex align-items-center gap-2">
                                        <i class="fas <?= $property['property_type'] === 'residential' ? 'fa-home' : ($property['property_type'] === 'commercial' ? 'fa-building' : ($property['property_type'] === 'agricultural' ? 'fa-seedling' : 'fa-industry')) ?>"></i>
                                        <?= esc($property['tax_declaration_no']) ?> - <?= esc($property['street']) ?>
                                    </h4>
                                    <ul class="list-group list-group-flush mb-3">
                                        <li class="list-group-item"><strong>Title Number:</strong> <?= esc($property['title_number'] ?? 'N/A') ?></li>
                                        <li class="list-group-item"><strong>Property Type:</strong> <?= ucfirst($property['property_type']) ?></li>
                                        <li class="list-group-item"><strong>Assessed Value:</strong> <span class="text-success">₱<?= number_format($property['assessed_value'] ?? 0, 2) ?></span></li>
                                        <li class="list-group-item"><strong>Address:</strong> <?= esc($property['full_address'] ?? ($property['street'] . ', ' . $property['barangay'])) ?></li>
                                        <li class="list-group-item"><strong>Notes:</strong> <?= esc($property['notes'] ?? 'N/A') ?></li>
                                    </ul>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-muted small"><i class="fas fa-clock me-1"></i> Last Updated: <?= timeago($property['updated_at'] ?? $property['created_at']) ?></span>
                                        <span class="badge bg-secondary"><i class="fas fa-certificate me-1"></i> <?= esc($property['title_number'] ?? 'N/A') ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-danger" onclick="deleteProperty(<?= $property['id'] ?>)">
                                <i class="fas fa-trash-alt me-1"></i> Delete Property
                            </button>
                        </div>
                    </div>
                </div>
            </div>
</section>

<style>
    .property-modal-content {
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    }

    .property-modal-image-wrapper {
        position: relative;
        width: 100%;
        min-height: 200px;
        background: #f8f9fa;
        border-radius: 0.75rem;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .property-modal-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 0.75rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .property-modal-status {
        font-size: 1rem;
        border-radius: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        z-index: 2;
    }

    .upload-drop-zone {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }

    .upload-drop-zone:hover {
        border-color: #007bff;
        background-color: #e3f2fd;
    }

    .upload-drop-zone.dragover {
        border-color: #28a745;
        background-color: #d4edda;
    }

    .image-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        max-height: 400px;
        overflow-y: auto;
    }

    .image-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }

    .image-item:hover {
        transform: scale(1.02);
    }

    .image-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .image-controls {
        position: absolute;
        top: 5px;
        right: 5px;
        display: flex;
        gap: 5px;
    }

    .image-controls button {
        width: 25px;
        height: 25px;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        opacity: 0.8;
        transition: opacity 0.2s ease;
    }

    .image-controls button:hover {
        opacity: 1;
    }

    .image-status {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
        color: white;
        padding: 8px 5px 5px;
        font-size: 11px;
        text-align: center;
    }

    .property-info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .property-info-item:last-child {
        border-bottom: none;
    }

    .property-info-label {
        font-weight: 600;
        color: #666;
        font-size: 13px;
    }

    .property-info-value {
        font-size: 13px;
        color: #333;
    }

    .upload-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: rgba(0, 0, 0, 0.1);
    }

    .upload-progress .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #007bff, #28a745);
        transition: width 0.3s ease;
    }

    /* Filter Results Bar */
    .filter-results-bar {
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        color: #666;
        border: 1px solid #e9ecef;
    }

    /* List View Styles */
    .view-list .properties-grid {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .view-list .property-card {
        display: flex;
        flex-direction: row;
        align-items: center;
        padding: 20px;
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        max-width: none;
        width: 100%;
    }

    .view-list .property-card:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .view-list .property-image {
        width: 120px;
        height: 90px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        margin-right: 20px;
    }

    .view-list .property-content {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .view-list .property-details {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .view-list .property-value {
        margin-left: auto;
        text-align: right;
    }

    .view-list .property-footer {
        margin-top: 5px;
    }

    /* View Toggle Buttons */
    .view-toggle-group {
        display: flex;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
    }

    .view-toggle-btn {
        background: white;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #6c757d;
    }

    .view-toggle-btn:hover {
        background: #f8f9fa;
        color: #495057;
    }

    .view-toggle-btn.active {
        background: #007bff;
        color: white;
    }

    .view-toggle-btn+.view-toggle-btn {
        border: 1px solid #e9ecef;
    }

    /* Properties grid */
    .properties-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    /* Property card */
    .property-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
        border: 1px solid #eef2f7;
    }

    .property-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .property-image {
        position: relative;
        height: 160px;
        background: #f8f9fa;
    }

    .property-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .property-status {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 6px 10px;
        border-radius: 14px;
        font-size: 12px;
        color: #fff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .property-status.active {
        background: #28a745;
    }

    .property-status.pending,
    .property-status.under_review {
        background: #ffc107;
        color: #1f2d3d;
    }

    .property-status.disputed {
        background: #dc3545;
    }

    .property-actions {
        position: absolute;
        right: 10px;
        top: 10px;
        display: flex;
        gap: 8px;
    }

    .property-actions .action-btn {
        width: 36px;
        height: 36px;
        /* border-radius removed */
        border: none;
        background: rgba(255, 255, 255, 0.9);
        display: grid;
        place-items: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        cursor: pointer;
    }

    .property-actions .action-btn:hover {
        background: #fff;
    }

    .property-content {
        padding: 14px 16px 16px;
    }

    .property-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .property-header h4 {
        font-size: 16px;
        margin: 0;
        line-height: 1.2;
    }

    .property-type {
        font-size: 12px;
        color: #6c757d;
        display: inline-flex;
        gap: 6px;
        align-items: center;
    }

    .property-details {
        display: grid;
        gap: 6px;
        font-size: 13px;
        color: #495057;
        margin-bottom: 8px;
    }

    .detail-item {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .detail-item i {
        color: #6c757d;
    }

    .property-value {
        background: #f8fafc;
        border: 1px dashed #dee2e6;
        border-radius: 10px;
        padding: 10px 12px;
        display: flex;
        justify-content: space-between;
        align-items: baseline;
    }

    .value-label {
        color: #6c757d;
        font-size: 12px;
    }

    .value-amount {
        font-weight: 700;
        color: #198754;
    }

    .property-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        color: #6c757d;
        margin-top: 8px;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        background: #fff;
        border: 1px dashed #e9ecef;
        border-radius: 12px;
    }

    .empty-state .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #f1f5ff;
        display: grid;
        place-items: center;
        margin: 0 auto 12px;
        color: #0d6efd;
        font-size: 28px;
    }
</style>

<script>
    // Initialize properties section when loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize filter results on page load
        if (typeof updateFilterResults === 'function') {
            const totalProperties = document.querySelectorAll('.property-card').length;
            updateFilterResults(totalProperties);
        }

        // Add keyboard shortcuts for property actions
        document.addEventListener('keydown', function(e) {
            // Ctrl+F to focus search
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.getElementById('propertySearch');
                if (searchInput) {
                    searchInput.focus();
                }
            }

            // Escape to clear filters
            if (e.key === 'Escape') {
                if (typeof clearPropertyFilters === 'function') {
                    clearPropertyFilters();
                }
            }
        });
    });
</script>
<?php endforeach; ?>
<?php else: ?>
    <div class="empty-state" id="propertiesEmptyStateInitial">
        <div class="empty-icon">
            <i class="fas fa-home"></i>
        </div>
        <h4>No Properties Found</h4>
        <p>You don't have any properties yet. Add your first property to get started.</p>
        <button class="btn btn-primary" onclick="showAddPropertyModal()">
            <i class="fas fa-plus"></i> Add Property
        </button>
    </div>
<?php endif; ?>

</section>