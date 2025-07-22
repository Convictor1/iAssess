<!-- Properties Section -->
<section id="properties" class="content-section">
    <div class="properties-header">
        <div class="section-title">
            <h2><i class="fas fa-home"></i> My Properties</h2>
            <p>Manage and monitor your property portfolio</p>
        </div>
        <div class="properties-actions">
            <button class="btn btn-primary" onclick="showAddPropertyModal()">
                <i class="fas fa-plus"></i> Add Property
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
                <h4><?= count($properties ?? []) ?: 8 ?></h4>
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
                                })) : 6 ?>
                </h4>
                <span>Active</span>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h4><?= array_filter($properties ?? [], function ($p) {
                    return $p['status'] === 'pending';
                }) ? count(array_filter($properties, function ($p) {
                    return $p['status'] === 'pending';
                })) : 1 ?>
                </h4>
                <span>Pending</span>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon bg-info">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <h4>₱<?= number_format(array_sum(array_column($properties ?? [], 'market_value')) ?: 12500000) ?>
                </h4>
                <span>Total Value</span>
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

    <!-- Properties Grid/List -->
    <div class="properties-container view-grid" id="propertiesContainer">
        <div class="properties-grid" id="propertiesGrid">
            <?php if (!empty($properties)): ?>
                <?php foreach ($properties as $property): ?>
                    <div class="property-card" data-type="<?= strtolower($property['property_type']) ?>"
                        data-status="<?= $property['status'] ?>" data-value="<?= $property['market_value'] ?>"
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
                                <button class="action-btn" onclick="viewPropertyDetails('<?= $property['id'] ?>')"
                                    title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn" onclick="editProperty('<?= $property['id'] ?>')"
                                    title="Edit Property">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn" onclick="viewPropertyDocuments('<?= $property['id'] ?>')"
                                    title="Documents">
                                    <i class="fas fa-folder"></i>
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
                                    <span>Area: <?= number_format($property['area'] ?? 0) ?> sq.m</span>
                                </div>
                            </div>
                            <div class="property-value">
                                <span class="value-label">Assessed Value</span>
                                <span class="value-amount">₱<?= number_format($property['market_value'] ?? 0) ?></span>
                            </div>
                            <div class="property-footer">
                                <div class="last-updated">
                                    <i class="fas fa-clock"></i>
                                    <span>Updated
                                        <?= timeago($property['updated_at'] ?? $property['created_at']) ?></span>
                                </div>
                                <button
                                    class="btn btn-sm <?= $property['status'] === 'active' ? 'btn-primary' : 'btn-warning' ?>"
                                    onclick="manageProperty('<?= $property['id'] ?>')">
                                    <?= $property['status'] === 'active' ? 'Manage' : 'Review Required' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Sample Property Cards for Demo -->
                <div class="property-card" data-type="residential" data-status="active" data-value="2500000"
                    data-name="Residential Lot - Quezon City">
                    <div class="property-image">
                        <img src="<?= base_url('public/asset/img/property-default.svg') ?>" alt="Property" onload="this.style.opacity=1">
                        <div class="property-status active">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                        <div class="property-actions">
                            <button class="action-btn" onclick="viewPropertyDetails(1)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn" onclick="editProperty(1)" title="Edit Property">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn" onclick="viewPropertyDocuments(1)" title="Documents">
                                <i class="fas fa-folder"></i>
                            </button>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-header">
                            <h4>Residential Lot - Quezon City</h4>
                            <div class="property-type">
                                <i class="fas fa-home"></i> Residential
                            </div>
                        </div>
                        <div class="property-details">
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>123 Main Street, Quezon City, Metro Manila</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-certificate"></i>
                                <span>Title No: TCT-123456</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-ruler-combined"></i>
                                <span>Area: 150 sq.m</span>
                            </div>
                        </div>
                        <div class="property-value">
                            <span class="value-label">Assessed Value</span>
                            <span class="value-amount">₱2,500,000</span>
                        </div>
                        <div class="property-footer">
                            <div class="last-updated">
                                <i class="fas fa-clock"></i>
                                <span>Updated 2 days ago</span>
                            </div>
                            <button class="btn btn-sm btn-primary" onclick="manageProperty(1)">
                                Manage
                            </button>
                        </div>
                    </div>
                </div>

                <div class="property-card" data-type="commercial" data-status="active" data-value="5000000"
                    data-name="Commercial Building - Makati">
                    <div class="property-image">
                        <img src="https://via.placeholder.com/300x200/059669/ffffff?text=Commercial+Building"
                            alt="Property">
                        <div class="property-status active">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                        <div class="property-actions">
                            <button class="action-btn" onclick="viewPropertyDetails(2)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn" onclick="editProperty(2)" title="Edit Property">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn" onclick="viewPropertyDocuments(2)" title="Documents">
                                <i class="fas fa-folder"></i>
                            </button>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-header">
                            <h4>Commercial Building - Makati</h4>
                            <div class="property-type">
                                <i class="fas fa-building"></i> Commercial
                            </div>
                        </div>
                        <div class="property-details">
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>456 Business Ave, Makati City, Metro Manila</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-certificate"></i>
                                <span>Title No: TCT-789012</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-ruler-combined"></i>
                                <span>Area: 300 sq.m</span>
                            </div>
                        </div>
                        <div class="property-value">
                            <span class="value-label">Assessed Value</span>
                            <span class="value-amount">₱5,000,000</span>
                        </div>
                        <div class="property-footer">
                            <div class="last-updated">
                                <i class="fas fa-clock"></i>
                                <span>Updated 5 days ago</span>
                            </div>
                            <button class="btn btn-sm btn-primary" onclick="manageProperty(2)">
                                Manage
                            </button>
                        </div>
                    </div>
                </div>

                <div class="property-card" data-type="residential" data-status="pending" data-value="3200000"
                    data-name="House and Lot - Pasig">
                    <div class="property-image">
                        <img src="https://via.placeholder.com/300x200/dc2626/ffffff?text=House+%26+Lot" alt="Property">
                        <div class="property-status pending">
                            <i class="fas fa-clock"></i> Pending
                        </div>
                        <div class="property-actions">
                            <button class="action-btn" onclick="viewPropertyDetails(3)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn" onclick="editProperty(3)" title="Edit Property">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn" onclick="viewPropertyDocuments(3)" title="Documents">
                                <i class="fas fa-folder"></i>
                            </button>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-header">
                            <h4>House and Lot - Pasig</h4>
                            <div class="property-type">
                                <i class="fas fa-home"></i> Residential
                            </div>
                        </div>
                        <div class="property-details">
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>789 Residential St, Pasig City, Metro Manila</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-certificate"></i>
                                <span>Title No: TCT-345678</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-ruler-combined"></i>
                                <span>Area: 200 sq.m</span>
                            </div>
                        </div>
                        <div class="property-value">
                            <span class="value-label">Assessed Value</span>
                            <span class="value-amount">₱3,200,000</span>
                        </div>
                        <div class="property-footer">
                            <div class="last-updated">
                                <i class="fas fa-clock"></i>
                                <span>Updated 1 week ago</span>
                            </div>
                            <button class="btn btn-sm btn-warning" onclick="manageProperty(3)">
                                Review Required
                            </button>
                        </div>
                    </div>
                </div>

                <div class="property-card" data-type="agricultural" data-status="active" data-value="1800000"
                    data-name="Agricultural Land - Bulacan">
                    <div class="property-image">
                        <img src="https://via.placeholder.com/300x200/16a34a/ffffff?text=Agricultural+Land" alt="Property">
                        <div class="property-status active">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                        <div class="property-actions">
                            <button class="action-btn" onclick="viewPropertyDetails(4)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn" onclick="editProperty(4)" title="Edit Property">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn" onclick="viewPropertyDocuments(4)" title="Documents">
                                <i class="fas fa-folder"></i>
                            </button>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-header">
                            <h4>Agricultural Land - Bulacan</h4>
                            <div class="property-type">
                                <i class="fas fa-seedling"></i> Agricultural
                            </div>
                        </div>
                        <div class="property-details">
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Rural Road, Bulacan Province</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-certificate"></i>
                                <span>Title No: OCT-901234</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-ruler-combined"></i>
                                <span>Area: 5,000 sq.m</span>
                            </div>
                        </div>
                        <div class="property-value">
                            <span class="value-label">Assessed Value</span>
                            <span class="value-amount">₱1,800,000</span>
                        </div>
                        <div class="property-footer">
                            <div class="last-updated">
                                <i class="fas fa-clock"></i>
                                <span>Updated 3 days ago</span>
                            </div>
                            <button class="btn btn-sm btn-primary" onclick="manageProperty(4)">
                                Manage
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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

    <!-- Property Map Modal -->
    <div class="modal fade" id="propertyMapModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-map-marker-alt"></i> Properties Map View
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="map-container">
                        <div id="propertyMap"
                            style="height: 400px; background: #e5e7eb; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                <h5>Interactive Map</h5>
                                <p>Property locations will be displayed here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Property Modal -->
    <div class="modal fade" id="addPropertyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus"></i> Add New Property
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addPropertyForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Property Name</label>
                                    <input type="text" class="form-control" name="property_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Property Type</label>
                                    <select class="form-control" name="property_type" required>
                                        <option value="">Select Type</option>
                                        <option value="residential">Residential</option>
                                        <option value="commercial">Commercial</option>
                                        <option value="industrial">Industrial</option>
                                        <option value="agricultural">Agricultural</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Title Number</label>
                                    <input type="text" class="form-control" name="title_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Area (sq.m)</label>
                                    <input type="number" class="form-control" name="area" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Assessed Value</label>
                                    <input type="number" class="form-control" name="assessed_value" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Property Image</label>
                                    <input type="file" class="form-control" name="property_image" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitAddProperty()">
                        <i class="fas fa-save"></i> Add Property
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>