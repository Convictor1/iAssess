<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess Mapping</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/favicon.ico') ?>">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet and Geoman CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.css" />
    <!-- App CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-enhanced.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-page.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-basemap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/lot-plotter-fix.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-searchbar.css') ?>">
    <script>
        // Runtime config
        window.BASE_URL = '<?= base_url() ?>';
        window.GOOGLE_KEY = '<?= htmlspecialchars(env('GOOGLE_MAPS_API_KEY', ''), ENT_QUOTES, 'UTF-8') ?>';
        window.DEFAULT_BASEMAP = '<?= htmlspecialchars(env('MAP_DEFAULT_BASEMAP', ''), ENT_QUOTES, 'UTF-8') ?>';
    </script>
    <!-- Performance: font preconnect to reduce slow network warnings -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Custom Styling for Polygon Controls -->
    <style>
        .preview-container {
            position: relative;
            overflow: hidden;
        }

        .preview-polygon {
            transition: all 0.3s ease;
            transform: scale(1);
        }

        .preview-polygon:hover {
            transform: scale(1.1);
        }

        .color-control-group .input-group {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .color-control-group .form-control-color {
            border: none;
            padding: 0.5rem;
        }

        .color-control-group .input-group-text {
            border: none;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .slider-control-group .custom-range {
            background: linear-gradient(to right, #e9ecef 0%, #007bff 100%);
            border-radius: 10px;
            height: 8px;
        }

        .slider-control-group .custom-range::-webkit-slider-thumb {
            background: #007bff;
            border: 2px solid #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .slider-control-group .custom-range::-moz-range-thumb {
            background: #007bff;
            border: 2px solid #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .preset-btn {
            border-radius: 12px;
            padding: 0.75rem 0.5rem;
            transition: all 0.3s ease;
            border-width: 2px;
            position: relative;
            overflow: hidden;
        }

        .preset-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .preset-btn:active {
            transform: translateY(0);
        }

        .preset-btn i {
            font-size: 1.2rem;
        }

        .preset-btn small {
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge {
            font-size: 0.7rem;
            padding: 0.35em 0.65em;
        }

        .slider-labels small {
            font-size: 0.7rem;
            color: #6c757d;
        }

        .form-label.fw-semibold {
            color: #495057;
        }

        .card-header.bg-light {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
            border-bottom: 1px solid #dee2e6;
        }

        .preview-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }
    </style>
</head>

<body>
    <?php
    $sess = session();
    $fn = (string) ($sess->get('firstname') ?? '');
    $ln = (string) ($sess->get('lastname') ?? '');
    $un = trim($fn . ' ' . $ln);
    if ($un === '') {
        $un = (string) ($sess->get('username') ?? 'User');
    }
    $initials = strtoupper(trim(($fn[0] ?? '') . ($ln[0] ?? '')));
    ?>
    <!-- Header -->
    <div class="header d-flex align-items-center justify-content-between" style="--header-h:60px;">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('public/owner') ?>" class="btn btn-outline-light btn-sm me-2">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" alt="iAssess"
                style="height:28px;width:auto;" />
            <h1 class="m-0 fs-5">iAssess Mapping</h1>
        </div>
        <div class="d-flex align-items-center gap-2 flex-grow-1 mx-3">
            <!-- Searchbar in Header -->
            <div class="header-searchbar flex-grow-1">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" 
                           id="searchInput" 
                           class="form-control" 
                           placeholder="Search by PIN, owner name, address, lot, block..."
                           autocomplete="off">
                    <button type="button" class="btn btn-outline-secondary" id="clearSearchBtn" title="Clear Search">
                        <i class="fas fa-times"></i>
                    </button>
                    <button type="button" class="btn btn-primary" id="searchBtn" title="Search">
                        <i class="fas fa-search"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary" id="toggleFiltersBtn" title="Toggle Filters">
                        <i class="fas fa-filter"></i>
                    </button>
                </div>
                <!-- Filters Dropdown -->
                <div class="header-filters-dropdown" id="filtersContainer" style="display: none;">
                    <div class="filters-content">
                        <div class="row g-2">
                            <!-- Barangay Filter -->
                            <div class="col-md-6">
                                <label class="form-label small">Barangay</label>
                                <select id="filterBarangay" class="form-select form-select-sm">
                                    <option value="">All Barangays</option>
                                    <option value="ANTIPOLO">Antipolo</option>
                                    <option value="CRISTO REY">Cristo Rey</option>
                                    <option value="DEL ROSARIO">Del Rosario</option>
                                    <option value="FRANCIA">Francia</option>
                                    <option value="LA ANUNCIACION">La Anunciacion</option>
                                    <option value="LA MEDALLA">La Medalla</option>
                                    <option value="LA PURISIMA">La Purisima</option>
                                    <option value="LA TRINIDAD">La Trinidad</option>
                                    <option value="NIÑO JESUS">Niño Jesus</option>
                                    <option value="PERPETUAL HELP">Perpetual Help</option>
                                    <option value="SAGRADA">Sagrada</option>
                                    <option value="SALVACION">Salvacion</option>
                                    <option value="SAN AGUSTIN">San Agustin</option>
                                    <option value="SAN ANDRES">San Andres</option>
                                    <option value="SAN ANTONIO">San Antonio</option>
                                    <option value="SAN FRANCISCO">San Francisco</option>
                                    <option value="SAN ISIDRO">San Isidro</option>
                                    <option value="SAN JOSE">San Jose</option>
                                    <option value="SAN JUAN">San Juan</option>
                                    <option value="SAN MIGUEL">San Miguel</option>
                                    <option value="SAN NICOLAS">San Nicolas</option>
                                    <option value="SAN PEDRO">San Pedro</option>
                                    <option value="SAN RAFAEL">San Rafael</option>
                                    <option value="SAN RAMON">San Ramon</option>
                                    <option value="SAN ROQUE">San Roque</option>
                                    <option value="SAN VICENTE NORTE">San Vicente Norte</option>
                                    <option value="SAN VICENTE SUR">San Vicente Sur</option>
                                    <option value="SANTIAGO">Santiago</option>
                                    <option value="STA. CRUZ NORTE">Sta. Cruz Norte</option>
                                    <option value="STA. CRUZ SUR">Sta. Cruz Sur</option>
                                    <option value="STA. ELENA">Sta. Elena</option>
                                    <option value="STA. ISABEL">Sta. Isabel</option>
                                    <option value="STA. MARIA">Sta. Maria</option>
                                    <option value="STA. TERESITA">Sta. Teresita</option>
                                    <option value="STO. DOMINGO">Sto. Domingo</option>
                                    <option value="STO. NIÑO">Sto. Niño</option>
                                </select>
                            </div>

                            <!-- Property Type Filter -->
                            <div class="col-md-6">
                                <label class="form-label small">Property Type</label>
                                <select id="filterPropertyType" class="form-select form-select-sm">
                                    <option value="">All Types</option>
                                    <option value="residential">Residential</option>
                                    <option value="commercial">Commercial</option>
                                    <option value="agricultural">Agricultural</option>
                                    <option value="industrial">Industrial</option>
                                    <option value="institutional">Institutional</option>
                                    <option value="special">Special Use</option>
                                </select>
                            </div>

                            <!-- Payment Status Filter -->
                            <div class="col-md-6">
                                <label class="form-label small">Payment Status</label>
                                <select id="filterPaymentStatus" class="form-select form-select-sm">
                                    <option value="">All Status</option>
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="partial">Partial</option>
                                    <option value="delinquent">Delinquent</option>
                                </select>
                            </div>

                            <!-- Land Use Filter -->
                            <div class="col-md-6">
                                <label class="form-label small">Land Use</label>
                                <select id="filterLandUse" class="form-select form-select-sm">
                                    <option value="">All Land Use</option>
                                    <option value="residential">Residential</option>
                                    <option value="commercial">Commercial</option>
                                    <option value="agricultural">Agricultural</option>
                                    <option value="industrial">Industrial</option>
                                    <option value="institutional">Institutional</option>
                                    <option value="recreational">Recreational</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <!-- Area Range -->
                            <div class="col-md-6">
                                <label class="form-label small">Min Area (sqm)</label>
                                <input type="number" 
                                       id="filterMinArea" 
                                       class="form-control form-control-sm" 
                                       placeholder="Min"
                                       step="0.01"
                                       min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Max Area (sqm)</label>
                                <input type="number" 
                                       id="filterMaxArea" 
                                       class="form-control form-control-sm" 
                                       placeholder="Max"
                                       step="0.01"
                                       min="0">
                            </div>

                            <!-- Value Range -->
                            <div class="col-md-6">
                                <label class="form-label small">Min Value (₱)</label>
                                <input type="number" 
                                       id="filterMinValue" 
                                       class="form-control form-control-sm" 
                                       placeholder="Min"
                                       step="0.01"
                                       min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Max Value (₱)</label>
                                <input type="number" 
                                       id="filterMaxValue" 
                                       class="form-control form-control-sm" 
                                       placeholder="Max"
                                       step="0.01"
                                       min="0">
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="clearFiltersBtn">
                                <i class="fas fa-redo me-1"></i>Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Results Dropdown -->
                <div class="header-results-dropdown" id="searchResultsSection" style="display: none;">
                    <div class="results-header">
                        <span class="fw-semibold">Results</span>
                        <span class="badge bg-primary ms-2" id="resultsCount">0</span>
                    </div>
                    <div id="searchResults" class="search-results">
                        <!-- Results will be populated here -->
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Header quick tools -->
            <div class="btn-group me-2" role="group" aria-label="Header Tools">
                <button class="btn btn-outline-light btn-sm" id="lotPlotterBtn" title="Lot Plotter - Land Title Data">
                    <i class="fas fa-ruler-combined"></i>
                </button>
                <button class="btn btn-outline-light btn-sm" id="measureTool" title="Measure Distance">
                    <i class="fas fa-ruler"></i>
                </button>
                <button class="btn btn-outline-light btn-sm" id="exportData" title="Export Data">
                    <i class="fas fa-download"></i>
                </button>
                <button class="btn btn-outline-light btn-sm" id="printMap" title="Print Map">
                    <i class="fas fa-print"></i>
                </button>
                <button class="btn btn-outline-light btn-sm" id="resetView" title="Reset View">
                    <i class="fas fa-home"></i>
                </button>
            </div>
            <div class="user-info d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                    style="width:32px;height:32px;">
                    <?= esc($initials ?: 'U') ?>
                </div>
                <span class="fw-semibold"><i class="fas fa-user me-1"></i> <?= esc($un) ?></span>
            </div>
        </div>
    </div>



    <!-- Main Container -->
    <div class="tax-mapping-container">
        <!-- Map Container -->
        <div class="map-container">
            <div id="map"></div>
            <div id="measureHud" class="measure-hud"
                style="position:absolute;left:10px;top:70px;z-index:600;display:none;">
                <div class="bg-dark text-white small rounded px-2 py-1 shadow" id="measureHudText">—</div>
            </div>
            <div id="coordReadout" class="coord-readout small text-bg-light border rounded px-2 py-1"
                style="position:absolute;left:10px;bottom:10px;z-index:500;display:none;pointer-events:none;">
                <span id="coordLat">0.00000</span>, <span id="coordLng">0.00000</span>
                <span class="text-muted ms-2">|</span>
                <span class="text-muted ms-2">~<span id="coordScale">0</span> m / 100 px</span>
            </div>

            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner"></div>
                <div class="mt-2">Loading map data...</div>
            </div>
        </div>
    </div>


    <!-- Basemap Floating Action Button -->
    <button id="basemapFab" class="btn btn-primary basemap-fab" type="button" title="Basemaps">
        <i class="fas fa-layer-group"></i>
    </button>

    <!-- Basemap Sidebar (custom, no Bootstrap JS) -->
    <div id="basemapBackdrop" class="basemap-backdrop" hidden></div>
    <div id="basemapSidebar" class="basemap-sidebar" aria-labelledby="basemapSidebarLabel" hidden>
        <div class="basemap-sidebar-header">
            <div class="basemap-sidebar-title" id="basemapSidebarLabel"><i
                    class="fas fa-layer-group"></i><span>Basemaps</span></div>
            <button type="button" id="basemapSidebarClose" class="icon-close" aria-label="Close">&times;</button>
        </div>
        <div class="basemap-sidebar-body">
            <div class="basemap-tabs" id="basemapTabs">
                <button class="tab-btn active" data-tab="basemaps">Basemaps</button>
                <button class="tab-btn" data-tab="labels">Labels</button>
            </div>
            <div class="tab-content show" id="tabContent-basemaps">
                <div id="basemapList" class="basemap-list"></div>
            </div>
            <div class="tab-content" id="tabContent-labels">
                <div class="toggle-row">
                    <label class="toggle">
                        <input type="checkbox" id="toggleBarangayBoundaries">
                        <span>Barangay Boundaries</span>
                    </label>
                </div>
                <div class="toggle-row">
                    <label class="toggle">
                        <input type="checkbox" id="toggleBarangayLabels">
                        <span>Barangay Labels</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Registration Modal -->
    <div class="modal fade" id="propertyRegistrationModal" tabindex="-1"
        aria-labelledby="propertyRegistrationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="propertyRegistrationModalLabel">
                        <i class="fas fa-home me-2"></i>Property Registration
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="propertyRegistrationForm">
                        <!-- Property Owner Section -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-user me-2"></i>Property Owner</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label fw-bold">Search Existing Owner</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            <input type="text" id="ownerSearchInput" class="form-control"
                                                placeholder="Search by name, phone, or email...">
                                            <button type="button" class="btn btn-outline-primary" id="addNewOwnerBtn">
                                                <i class="fas fa-plus"></i> Add New Owner
                                            </button>
                                        </div>
                                        <div id="ownerSearchResults" class="mt-2" style="display: none;">
                                            <!-- Search results will be populated here -->
                                        </div>
                                        <div class="mt-2">
                                            <label class="form-label fw-semibold small mb-1">Select Owner
                                                (matches)</label>
                                            <select id="ownerSelect" class="form-select form-select-sm">
                                                <option value="">— Select —</option>
                                            </select>
                                            <input type="hidden" id="ownerIdHidden" value="">
                                        </div>
                                        <div class="mt-2">
                                            <label class="form-label fw-semibold small mb-1">Select Existing Property
                                                (optional)</label>
                                            <select id="ownerPropertySelect" class="form-select form-select-sm">
                                                <option value="">— No property selected —</option>
                                            </select>
                                            <div class="form-text">Populated from selected owner’s registered
                                                properties.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Selected Owner</label>
                                        <div id="selectedOwnerDisplay" class="selected-display">
                                            <span class="text-muted">No owner selected</span>
                                        </div>
                                        <div class="mt-3">
                                            <label class="form-label fw-bold">Selected Property</label>
                                            <div id="selectedPropertyDisplay" class="selected-display">
                                                <span class="text-muted">No property selected</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- New Owner Registration Form (Hidden by default) -->
                                <div id="newOwnerForm" class="mt-4" style="display: none;">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Register a new property owner
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name *</label>
                                            <input type="text" id="newOwnerName" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone Number</label>
                                            <input type="tel" id="newOwnerPhone" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" id="newOwnerEmail" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Status</label>
                                            <select id="newOwnerStatus" class="form-select">
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                                <option value="pending">Pending</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Address</label>
                                            <textarea id="newOwnerAddress" class="form-control" rows="2"></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Barangay</label>
                                            <select id="newOwnerBarangay" class="form-select">
                                                <option value="">Select Barangay</option>
                                                <option value="Antipolo">Antipolo</option>
                                                <option value="Bagumbayan">Bagumbayan</option>
                                                <option value="Buragwis">Buragwis</option>
                                                <option value="San Agustin">San Agustin</option>
                                                <option value="San Francisco">San Francisco</option>
                                                <option value="San Juan">San Juan</option>
                                                <option value="San Miguel">San Miguel</option>
                                                <option value="San Nicolas">San Nicolas</option>
                                                <option value="San Pedro">San Pedro</option>
                                                <option value="San Ramon">San Ramon</option>
                                                <option value="San Vicente">San Vicente</option>
                                                <option value="Santiago">Santiago</option>
                                                <option value="Santo Domingo">Santo Domingo</option>
                                                <option value="Santo Niño">Santo Niño</option>
                                                <option value="Santo Tomas">Santo Tomas</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Zip Code</label>
                                            <input type="text" id="newOwnerZipCode" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <button type="button" class="btn btn-success" id="saveNewOwnerBtn">
                                                <i class="fas fa-save"></i> Save Owner
                                            </button>
                                            <button type="button" class="btn btn-secondary" id="cancelNewOwnerBtn">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Property Details Section -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-home me-2"></i>Property Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Registration Scope</label>
                                        <select id="registrationScope" class="form-select">
                                            <option value="parcel" selected>Parcel / Lot</option>
                                            <option value="subdivision">Subdivision (Parent Property)</option>
                                            <option value="row">Right of Way / Road</option>
                                            <option value="easement">Easement / Utility / Common Area</option>
                                            <option value="complex">Other Complex / Estate / Campus</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6" id="subdivisionNameGroup" style="display:none;">
                                        <label class="form-label fw-bold">Subdivision Name</label>
                                        <input type="text" id="subdivisionName" class="form-control"
                                            placeholder="e.g., Green Meadows Phase 2">
                                    </div>
                                    <div class="col-md-4" id="subdivisionPhaseGroup" style="display:none;">
                                        <label class="form-label fw-bold">Phase</label>
                                        <input type="text" id="subdivisionPhase" class="form-control"
                                            placeholder="e.g., Phase 2">
                                    </div>
                                    <div class="col-md-4" id="subdivisionBlocksGroup" style="display:none;">
                                        <label class="form-label fw-bold">Number of Blocks</label>
                                        <input type="number" id="subdivisionBlocks" class="form-control" min="0"
                                            step="1">
                                    </div>
                                    <div class="col-md-4" id="subdivisionLotsGroup" style="display:none;">
                                        <label class="form-label fw-bold">Estimated Lots</label>
                                        <input type="number" id="subdivisionLots" class="form-control" min="0" step="1">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Property Type *</label>
                                        <select id="propertyType" class="form-select" required>
                                            <option value="">Select Property Type</option>
                                            <option value="residential">Residential</option>
                                            <option value="commercial">Commercial</option>
                                            <option value="agricultural">Agricultural</option>
                                            <option value="industrial">Industrial</option>
                                            <option value="institutional">Institutional</option>
                                            <option value="special">Special Use</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6" id="corridorTypeGroup" style="display:none;">
                                        <label class="form-label fw-bold">Type (ROW / Easement)</label>
                                        <select id="corridorType" class="form-select">
                                            <option value="">Select Type</option>
                                            <option value="right_of_way">Right of Way</option>
                                            <option value="road">Road</option>
                                            <option value="easement">Easement</option>
                                            <option value="utility">Utility/Drainage/Right-of-Way</option>
                                            <option value="open_space">Open Space</option>
                                            <option value="park">Park</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">PIN Number</label>
                                        <div class="input-group">
                                            <input type="text" id="pinNumber" class="form-control"
                                                placeholder="Auto-generated">
                                            <button type="button" class="btn btn-outline-secondary" id="generatePinBtn">
                                                <i class="fas fa-sync"></i> Generate
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Block Number</label>
                                        <input type="text" id="blockNumber" class="form-control" placeholder="e.g., 7">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Lot Number</label>
                                        <input type="text" id="lotNumber" class="form-control" placeholder="e.g., 18">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Title Number</label>
                                        <input type="text" id="titleNumber" class="form-control"
                                            placeholder="e.g., TCT-XXXXX">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Property Classification</label>
                                        <input type="text" id="propertyClassification" class="form-control"
                                            placeholder="e.g., single family residence">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Property Address *</label>
                                        <textarea id="propertyAddress" class="form-control" rows="2"
                                            required></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Barangay *</label>
                                        <select id="propertyBarangay" class="form-select" required>
                                            <option value="">-- Select Barangay --</option>
                                            <option value="ANTIPOLO">ANTIPOLO</option>
                                            <option value="CRISTO REY">CRISTO REY</option>
                                            <option value="DEL ROSARIO">DEL ROSARIO</option>
                                            <option value="FRANCIA">FRANCIA</option>
                                            <option value="LA ANUNCIACION">LA ANUNCIACION</option>
                                            <option value="LA MEDALLA">LA MEDALLA</option>
                                            <option value="LA PURISIMA">LA PURISIMA</option>
                                            <option value="LA TRINIDAD">LA TRINIDAD</option>
                                            <option value="NIÑO JESUS">NIÑO JESUS</option>
                                            <option value="PERPETUAL HELP">PERPETUAL HELP</option>
                                            <option value="SAGRADA">SAGRADA</option>
                                            <option value="SALVACION">SALVACION</option>
                                            <option value="SAN AGUSTIN">SAN AGUSTIN</option>
                                            <option value="SAN ANDRES">SAN ANDRES</option>
                                            <option value="SAN ANTONIO">SAN ANTONIO</option>
                                            <option value="SAN FRANCISCO">SAN FRANCISCO</option>
                                            <option value="SAN ISIDRO">SAN ISIDRO</option>
                                            <option value="SAN JOSE">SAN JOSE</option>
                                            <option value="SAN JUAN">SAN JUAN</option>
                                            <option value="SAN MIGUEL">SAN MIGUEL</option>
                                            <option value="SAN NICOLAS">SAN NICOLAS</option>
                                            <option value="SAN PEDRO">SAN PEDRO</option>
                                            <option value="SAN RAFAEL">SAN RAFAEL</option>
                                            <option value="SAN RAMON">SAN RAMON</option>
                                            <option value="SAN ROQUE">SAN ROQUE</option>
                                            <option value="SAN VICENTE NORTE">SAN VICENTE NORTE</option>
                                            <option value="SAN VICENTE SUR">SAN VICENTE SUR</option>
                                            <option value="SANTIAGO">SANTIAGO</option>
                                            <option value="STA. CRUZ NORTE">STA. CRUZ NORTE</option>
                                            <option value="STA. CRUZ SUR">STA. CRUZ SUR</option>
                                            <option value="STA. ELENA">STA. ELENA</option>
                                            <option value="STA. ISABEL">STA. ISABEL</option>
                                            <option value="STA. MARIA">STA. MARIA</option>
                                            <option value="STA. TERESITA">STA. TERESITA</option>
                                            <option value="STO. DOMINGO">STO. DOMINGO</option>
                                            <option value="STO. NIÑO">STO. NIÑO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Zip Code</label>
                                        <input type="text" id="propertyZipCode" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">City / Municipality</label>
                                        <input type="text" id="propertyCity" class="form-control" value="Iriga City"
                                            disabled>
                                        <small class="text-muted">Fixed to Iriga City</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Province</label>
                                        <input type="text" id="propertyProvince" class="form-control"
                                            value="Camarines Sur" disabled>
                                        <small class="text-muted">Fixed to Camarines Sur</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location Information Section -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Location Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Area (sqm)</label>
                                        <input type="number" id="propertyArea" class="form-control" step="0.01"
                                            readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Coordinates</label>
                                        <input type="text" id="propertyCoordinates" class="form-control" readonly>
                                    </div>
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Area and coordinates are automatically calculated from the drawn polygon.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-primary" id="savePropertyBtn">
                        <i class="fas fa-save"></i> Register Property
                    </button>
                </div>
            </div>
        </div>
    </div>




    <!-- JavaScript Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.min.js"></script>
    <script src="https://unpkg.com/leaflet.gridlayer.googlemutant@latest/dist/Leaflet.GoogleMutant.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-basemaps-control@1.5.1/dist/Leaflet.Basemaps.css">
    <script src="https://unpkg.com/leaflet-basemaps-control@1.5.1/dist/Leaflet.Basemaps.js"></script>
    <?php $gkey = htmlspecialchars(env('GOOGLE_MAPS_API_KEY', ''), ENT_QUOTES, 'UTF-8');
    if ($gkey): ?>
        <script src="https://maps.googleapis.com/maps/api/js?key=<?= $gkey ?>&libraries=places,geometry&loading=async" async
            defer></script>
    <?php endif; ?>
    <script src="<?= base_url('public/asset/js/taxmap.js') ?>?v=<?= time() ?>"></script>
    <script src="<?= base_url('public/asset/js/tie_points.js') ?>"></script>
    <script src="<?= base_url('public/asset/js/tax-mapping-search.js') ?>?v=<?= time() ?>"></script>

    <!-- Owner Details Modal -->
    <div class="modal fade" id="ownerDetailsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-id-card me-2"></i>Owner Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center mb-3">
                        <img id="ownerProfilePicture" src="" alt="Profile" class="rounded-circle me-3"
                            style="width:56px;height:56px;object-fit:cover;display:none;">
                        <div>
                            <div id="ownerFullName" class="fw-semibold">—</div>
                            <div id="ownerRolePosition" class="text-muted small">—</div>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-12"><strong>Email:</strong> <span id="ownerEmail">—</span></div>
                        <div class="col-12"><strong>Phone:</strong> <span id="ownerPhone">—</span></div>
                        <div class="col-12"><strong>Alt Phone:</strong> <span id="ownerAltPhone">—</span></div>
                        <div class="col-12"><strong>Address:</strong> <span id="ownerAddress">—</span></div>
                        <div class="col-12"><strong>Status:</strong> <span id="ownerStatus">—</span></div>
                        <div class="col-12"><strong>Member since:</strong> <span id="ownerCreatedAt">—</span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick View Modal for Plotted Polygon -->
    <div class="modal fade" id="polygonQuickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-layer-group me-2"></i>Property Quick View</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-muted small">Owner</div>
                            <div class="fw-semibold" id="qvOwner">—</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">PIN</div>
                            <div class="fw-semibold" id="qvPin">—</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Lot</div>
                            <div class="fw-semibold" id="qvLot">—</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Block</div>
                            <div class="fw-semibold" id="qvBlock">—</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Area (sqm)</div>
                            <div class="fw-semibold" id="qvArea">—</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Barangay</div>
                            <div class="fw-semibold" id="qvBarangay">—</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Tie Point</div>
                            <div class="fw-semibold" id="qvTiePoint">—</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="qvRegisterBtn">
                        <i class="fas fa-save"></i> Register Property
                    </button>
                    <button type="button" class="btn btn-primary" id="qvViewBtn">
                        <i class="fas fa-eye"></i> View Details
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Selected Property Modal -->
    <div class="modal fade" id="selectedPropertyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-file-alt me-2"></i>Selected Property</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-12"><strong>PIN:</strong> <span id="spPin">—</span></div>
                        <div class="col-12"><strong>Tax Declaration:</strong> <span id="spTd">—</span></div>
                        <div class="col-12"><strong>Type:</strong> <span id="spType">—</span></div>
                        <div class="col-12"><strong>Land Use:</strong> <span id="spUse">—</span></div>
                        <div class="col-12"><strong>Barangay:</strong> <span id="spBarangay">—</span></div>
                        <div class="col-12"><strong>Street:</strong> <span id="spStreet">—</span></div>
                        <div class="col-12"><strong>Area (sqm):</strong> <span id="spArea">—</span></div>
                        <div class="col-12"><strong>Status:</strong> <span id="spStatus">—</span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Details Modal removed; registration-only flow -->

</body>

</html>