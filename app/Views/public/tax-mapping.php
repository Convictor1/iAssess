<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Mapping - iAssess</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin="" />

    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />

    <!-- Leaflet Geoman CSS (Advanced Drawing) -->
    <link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.css" />

    <!-- Leaflet Measure CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-measure@3.1.0/dist/leaflet-measure.css" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping.css') ?>">

</head>

<body>
    <div class="header">
        <div class="header-content">
            <h1>
                <i class="fas fa-map-marked-alt"></i>
                iAssess Tax Mapping System - Iriga City
            </h1>

            <!-- Header Tools - Horizontal Layout -->
            <div class="header-tools-horizontal">
                <!-- Boundary Management Dropdown -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="toggleHeaderDropdown('boundaries')">
                        <i class="fas fa-layer-group"></i>
                        <span>Boundaries</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="header-dropdown-content" id="boundariesDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-layer-group"></i> Administrative Boundaries
                        </div>
                        <div class="dropdown-item" onclick="toggleBoundaryLayer('city', true)">
                            <i class="fas fa-city"></i>
                            <span>City Limits</span>
                        </div>
                        <div class="dropdown-item" onclick="toggleBoundaryLayer('districts', true)">
                            <i class="fas fa-map-signs"></i>
                            <span>Districts</span>
                        </div>
                        <div class="dropdown-item" onclick="toggleBoundaryLayer('barangays', true)">
                            <i class="fas fa-home"></i>
                            <span>Barangays (36)</span>
                        </div>
                        <div class="dropdown-separator"></div>
                        <div class="dropdown-item" onclick="openBoundaryManager()">
                            <i class="fas fa-cog"></i>
                            <span>Manage Boundaries</span>
                        </div>
                    </div>
                </div>

                <!-- Property Layers Dropdown -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="toggleHeaderDropdown('properties')">
                        <i class="fas fa-building"></i>
                        <span>Properties</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="header-dropdown-content" id="propertiesDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-building"></i> Property Layers
                        </div>
                        <div class="dropdown-item" onclick="togglePropertyLayer('residential')">
                            <i class="fas fa-home"></i>
                            <span>Residential</span>
                        </div>
                        <div class="dropdown-item" onclick="togglePropertyLayer('commercial')">
                            <i class="fas fa-store"></i>
                            <span>Commercial</span>
                        </div>
                        <div class="dropdown-item" onclick="togglePropertyLayer('industrial')">
                            <i class="fas fa-industry"></i>
                            <span>Industrial</span>
                        </div>
                        <div class="dropdown-item" onclick="togglePropertyLayer('agricultural')">
                            <i class="fas fa-seedling"></i>
                            <span>Agricultural</span>
                        </div>
                        <div class="dropdown-item" onclick="togglePropertyLayer('institutional')">
                            <i class="fas fa-university"></i>
                            <span>Institutional</span>
                        </div>
                        <div class="dropdown-separator"></div>
                        <div class="dropdown-item" onclick="openPropertyFilter()">
                            <i class="fas fa-filter"></i>
                            <span>Property Filters</span>
                        </div>
                    </div>
                </div>

                <!-- Drawing Tools Dropdown -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="toggleHeaderDropdown('drawing')">
                        <i class="fas fa-draw-polygon"></i>
                        <span>Drawing</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="header-dropdown-content" id="drawingDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-draw-polygon"></i> Drawing Tools
                        </div>
                        <div class="dropdown-tools-grid">
                            <button class="grid-tool-btn" onclick="activateDrawTool('line')" title="Draw Line">
                                <i class="fas fa-minus"></i>
                                <span>Line</span>
                            </button>
                            <button class="grid-tool-btn" onclick="activateDrawTool('polygon')" title="Draw Polygon">
                                <i class="fas fa-draw-polygon"></i>
                                <span>Polygon</span>
                            </button>
                            <button class="grid-tool-btn" onclick="activateDrawTool('rectangle')" title="Draw Rectangle">
                                <i class="fas fa-square"></i>
                                <span>Rectangle</span>
                            </button>
                            <button class="grid-tool-btn" onclick="activateDrawTool('circle')" title="Draw Circle">
                                <i class="fas fa-circle"></i>
                                <span>Circle</span>
                            </button>
                            <button class="grid-tool-btn" onclick="activateDrawTool('marker')" title="Add Marker">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Marker</span>
                            </button>
                            <button class="grid-tool-btn" onclick="activateDrawTool('measure')" title="Measure">
                                <i class="fas fa-ruler"></i>
                                <span>Measure</span>
                            </button>
                            <button class="grid-tool-btn" onclick="activateDrawTool('cut')" title="Cut/Split">
                                <i class="fas fa-cut"></i>
                                <span>Cut</span>
                            </button>
                            <button class="grid-tool-btn" onclick="clearAllDrawings()" title="Clear All">
                                <i class="fas fa-trash"></i>
                                <span>Clear</span>
                            </button>
                        </div>
                        <div class="dropdown-separator"></div>
                        <div class="dropdown-tools-grid">
                            <button class="grid-tool-btn" onclick="undoLastAction()" title="Undo">
                                <i class="fas fa-undo"></i>
                                <span>Undo</span>
                            </button>
                            <button class="grid-tool-btn" onclick="redoLastAction()" title="Redo">
                                <i class="fas fa-redo"></i>
                                <span>Redo</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics Dropdown -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="toggleHeaderDropdown('statistics')">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistics</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="header-dropdown-content" id="statisticsDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-chart-bar"></i> Statistics
                        </div>
                        <div class="dropdown-item" onclick="openStatisticsModal()">
                            <i class="fas fa-chart-pie"></i>
                            <span>View Statistics</span>
                        </div>
                        <div class="dropdown-item" onclick="generateReport()">
                            <i class="fas fa-file-alt"></i>
                            <span>Generate Report</span>
                        </div>
                        <div class="dropdown-item" onclick="exportData()">
                            <i class="fas fa-download"></i>
                            <span>Export Data</span>
                        </div>
                    </div>
                </div>

                <!-- Analysis Tools Dropdown -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="toggleHeaderDropdown('analysis')">
                        <i class="fas fa-chart-area"></i>
                        <span>Analysis</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="header-dropdown-content" id="analysisDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-chart-area"></i> Analysis Tools
                        </div>
                        <div class="dropdown-item" onclick="openStatisticsModal()">
                            <i class="fas fa-chart-pie"></i>
                            <span>Tax Statistics</span>
                        </div>
                        <div class="dropdown-item" onclick="showBufferTool()">
                            <i class="fas fa-circle-notch"></i>
                            <span>Buffer Analysis</span>
                        </div>
                        <div class="dropdown-item" onclick="showPropertyAnalysis()">
                            <i class="fas fa-chart-area"></i>
                            <span>Property Analysis</span>
                        </div>
                        <div class="dropdown-item" onclick="showAreaCalculator()">
                            <i class="fas fa-calculator"></i>
                            <span>Area Calculator</span>
                        </div>
                        <div class="dropdown-separator"></div>
                        <div class="dropdown-item" onclick="generateReport()">
                            <i class="fas fa-file-alt"></i>
                            <span>Generate Report</span>
                        </div>
                        <div class="dropdown-item" onclick="exportData()">
                            <i class="fas fa-download"></i>
                            <span>Export Data</span>
                        </div>
                    </div>
                </div>

                <!-- Search & Navigation Dropdown -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="toggleHeaderDropdown('navigation')">
                        <i class="fas fa-search-location"></i>
                        <span>Search</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="header-dropdown-content" id="navigationDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-search-location"></i> Search & Navigation
                        </div>
                        <div class="dropdown-item" onclick="openSearchModal()">
                            <i class="fas fa-search"></i>
                            <span>Property Search</span>
                        </div>
                        <div class="dropdown-item" onclick="centerToIriga()">
                            <i class="fas fa-home"></i>
                            <span>Center to Iriga</span>
                        </div>
                        <div class="dropdown-item" onclick="showCoordinateTool()">
                            <i class="fas fa-crosshairs"></i>
                            <span>Go to Coordinates</span>
                        </div>
                        <div class="dropdown-separator"></div>
                        <div class="dropdown-item" onclick="openViewModeModal()">
                            <i class="fas fa-eye"></i>
                            <span>View Modes</span>
                        </div>
                        <div class="dropdown-item" onclick="openLegendModal()">
                            <i class="fas fa-palette"></i>
                            <span>Show Legend</span>
                        </div>
                    </div>
                </div>

                <!-- Advanced Tools Search -->
                <div class="header-dropdown">
                    <button class="header-btn" onclick="openToolsSearch()">
                        <i class="fas fa-tools"></i>
                        <span>More Tools</span>
                    </button>
                </div>
            </div>

            <button class="back-btn" onclick="window.history.back()" title="Go Back">
                <i class="fas fa-arrow-left"></i>
            </button>
        </div>
    </div>

    <!-- Tools Search Dialog -->
    <div class="tools-search-overlay" id="toolsSearchOverlay">
        <div class="tools-search-dialog">
            <div class="dialog-header">
                <h5><i class="fas fa-search"></i> Search Tools <small style="opacity: 0.8; font-size: 12px;"><i class="fas fa-arrows-alt"></i> Drag to move</small></h5>
                <button class="dialog-close" onclick="closeToolsSearch()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="search-container-dialog">
                <input type="text" class="search-input-dialog" id="toolSearchInput"
                    placeholder="Type to search for tools..."
                    onkeyup="filterTools(this.value)">
            </div>

            <div class="tools-grid" id="toolsGrid">
                <!-- Tools will be dynamically populated here -->
            </div>
        </div>
    </div>

    <!-- Controls Modal -->
    <div class="modal-overlay" id="controlsModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-sliders-h"></i> Map Controls</h5>
                <button class="modal-close" onclick="closeModal('controlsModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="filter-section">
                    <h6><i class="fas fa-filter"></i> Layers</h6>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showParcels" checked
                            onchange="toggleLayer('parcels', this.checked)">
                        <label class="form-check-label" for="showParcels">
                            Property Parcels
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showDistricts"
                            onchange="toggleLayer('districts', this.checked)">
                        <label class="form-check-label" for="showDistricts">
                            Districts
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showBarangays"
                            onchange="toggleLayer('barangays', this.checked)">
                        <label class="form-check-label" for="showBarangays">
                            Barangays
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <h6><i class="fas fa-map-marker-alt"></i> Districts</h6>
                    <div class="btn-group-vertical btn-group-toggle w-100" data-bs-toggle="buttons">
                        <input type="radio" class="btn-check" name="district" id="district_all" value="all" checked>
                        <label class="btn btn-outline-primary btn-sm" for="district_all">All Districts</label>

                        <input type="radio" class="btn-check" name="district" id="district_01" value="01">
                        <label class="btn btn-outline-primary btn-sm" for="district_01">District 01</label>

                        <input type="radio" class="btn-check" name="district" id="district_02" value="02">
                        <label class="btn btn-outline-primary btn-sm" for="district_02">District 02</label>

                        <input type="radio" class="btn-check" name="district" id="district_03" value="03">
                        <label class="btn btn-outline-primary btn-sm" for="district_03">District 03</label>

                        <input type="radio" class="btn-check" name="district" id="district_04" value="04">
                        <label class="btn btn-outline-primary btn-sm" for="district_04">District 04</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Mode Modal -->
    <div class="modal-overlay" id="viewModeModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-eye"></i> View Modes</h5>
                <button class="modal-close" onclick="closeModal('viewModeModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="filter-section">
                    <h6><i class="fas fa-eye"></i> View Mode</h6>
                    <select class="form-select form-select-sm" id="viewMode" onchange="changeViewMode(this.value)">
                        <option value="payment">Payment Status</option>
                        <option value="property_type">Property Type</option>
                        <option value="assessed_value">Assessed Value</option>
                        <option value="delinquent">Delinquent Only</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Modal -->
    <div class="modal-overlay" id="searchModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-search"></i> Property Search</h5>
                <button class="modal-close" onclick="closeModal('searchModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="search-container">
                    <input type="text" class="form-control" id="propertySearch"
                        placeholder="Search by PIN, Owner, or Address..."
                        onkeyup="searchProperties(this.value)">
                </div>
                <div id="searchResults" class="mt-3">
                    <!-- Search results will appear here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Modal -->
    <div class="modal-overlay" id="statisticsModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-chart-bar"></i> Statistics</h5>
                <button class="modal-close" onclick="closeModal('statisticsModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="statsContent">
                    <div class="stat-item">
                        <div class="stat-number" id="totalParcels">0</div>
                        <div class="stat-label">Total Parcels</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="paidParcels">0</div>
                        <div class="stat-label">Paid</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="delinquentParcels">0</div>
                        <div class="stat-label">Delinquent</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="totalValue">₱0</div>
                        <div class="stat-label">Total Assessed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Legend Modal -->
    <div class="modal-overlay" id="legendModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-palette"></i> Legend</h5>
                <button class="modal-close" onclick="closeModal('legendModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="legendContent">
                    <!-- Payment Status Legend -->
                    <div id="paymentLegend">
                        <h6>Payment Status</h6>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #2ecc71;"></div>
                            <span>Paid</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #f39c12;"></div>
                            <span>Partial</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #e74c3c;"></div>
                            <span>Delinquent</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #95a5a6;"></div>
                            <span>Unpaid</span>
                        </div>
                    </div>

                    <!-- Property Type Legend -->
                    <div id="propertyTypeLegend" style="margin-top: 20px;">
                        <h6>Property Types</h6>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #3498db;"></div>
                            <span>Residential</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #9b59b6;"></div>
                            <span>Commercial</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #e67e22;"></div>
                            <span>Industrial</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #27ae60;"></div>
                            <span>Agricultural</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #f1c40f;"></div>
                            <span>Institutional</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Boundary Management Modal -->
    <div class="modal-overlay" id="boundaryManagerModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-layer-group"></i> Boundary Management</h5>
                <button class="modal-close" onclick="closeModal('boundaryManagerModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="filter-section">
                    <h6><i class="fas fa-city"></i> Administrative Levels</h6>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showCityBoundary" checked
                            onchange="toggleBoundaryLayer('city', this.checked)">
                        <label class="form-check-label" for="showCityBoundary">
                            <i class="fas fa-city"></i> City Limits (Iriga)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showDistrictBoundaries" checked
                            onchange="toggleBoundaryLayer('districts', this.checked)">
                        <label class="form-check-label" for="showDistrictBoundaries">
                            <i class="fas fa-map-signs"></i> District Boundaries
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showBarangayBoundaries" checked
                            onchange="toggleBoundaryLayer('barangays', this.checked)">
                        <label class="form-check-label" for="showBarangayBoundaries">
                            <i class="fas fa-home"></i> Barangay Boundaries (36)
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <h6><i class="fas fa-palette"></i> Boundary Styles</h6>
                    <div class="boundary-style-controls">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="districtColor">District Color:</label>
                                <input type="color" id="districtColor" value="#ff0000" onchange="updateBoundaryStyle('districts')">
                            </div>
                            <div class="col-md-6">
                                <label for="barangayColor">Barangay Color:</label>
                                <input type="color" id="barangayColor" value="#0066cc" onchange="updateBoundaryStyle('barangays')">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="boundaryWidth">Line Width:</label>
                                <input type="range" id="boundaryWidth" min="1" max="5" value="2" onchange="updateBoundaryStyle('all')">
                            </div>
                            <div class="col-md-6">
                                <label for="boundaryOpacity">Opacity:</label>
                                <input type="range" id="boundaryOpacity" min="0.1" max="1" step="0.1" value="0.8" onchange="updateBoundaryStyle('all')">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="filter-section">
                    <h6><i class="fas fa-list"></i> Barangay Selection</h6>
                    <div class="barangay-grid">
                        <div class="form-check">
                            <input class="form-check-input barangay-checkbox" type="checkbox" id="barangay_all" checked
                                onchange="toggleAllBarangays(this.checked)">
                            <label class="form-check-label" for="barangay_all">
                                <strong>Select All</strong>
                            </label>
                        </div>
                        <!-- Barangays will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Filter Modal -->
    <div class="modal-overlay" id="propertyFilterModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h5><i class="fas fa-filter"></i> Property Filters</h5>
                <button class="modal-close" onclick="closeModal('propertyFilterModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="filter-section">
                    <h6><i class="fas fa-building"></i> Property Types</h6>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showResidential" checked
                            onchange="togglePropertyLayer('residential')">
                        <label class="form-check-label" for="showResidential">
                            <i class="fas fa-home"></i> Residential Properties
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showCommercial" checked
                            onchange="togglePropertyLayer('commercial')">
                        <label class="form-check-label" for="showCommercial">
                            <i class="fas fa-store"></i> Commercial Properties
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showIndustrial" checked
                            onchange="togglePropertyLayer('industrial')">
                        <label class="form-check-label" for="showIndustrial">
                            <i class="fas fa-industry"></i> Industrial Properties
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showAgricultural" checked
                            onchange="togglePropertyLayer('agricultural')">
                        <label class="form-check-label" for="showAgricultural">
                            <i class="fas fa-seedling"></i> Agricultural Properties
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showInstitutional" checked
                            onchange="togglePropertyLayer('institutional')">
                        <label class="form-check-label" for="showInstitutional">
                            <i class="fas fa-university"></i> Institutional Properties
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <h6><i class="fas fa-dollar-sign"></i> Payment Status</h6>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showPaid" checked
                            onchange="filterByPaymentStatus()">
                        <label class="form-check-label" for="showPaid">
                            <span class="status-indicator status-paid"></span> Paid
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showPartial" checked
                            onchange="filterByPaymentStatus()">
                        <label class="form-check-label" for="showPartial">
                            <span class="status-indicator status-partial"></span> Partial Payment
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showDelinquent" checked
                            onchange="filterByPaymentStatus()">
                        <label class="form-check-label" for="showDelinquent">
                            <span class="status-indicator status-delinquent"></span> Delinquent
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showUnpaid" checked
                            onchange="filterByPaymentStatus()">
                        <label class="form-check-label" for="showUnpaid">
                            <span class="status-indicator status-unpaid"></span> Unpaid
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <h6><i class="fas fa-calculator"></i> Assessment Value Range</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="minAssessment">Minimum Value:</label>
                            <input type="number" class="form-control" id="minAssessment" placeholder="₱0">
                        </div>
                        <div class="col-md-6">
                            <label for="maxAssessment">Maximum Value:</label>
                            <input type="number" class="form-control" id="maxAssessment" placeholder="₱999,999,999">
                        </div>
                    </div>
                    <button class="btn btn-primary btn-sm mt-2" onclick="applyAssessmentFilter()">
                        Apply Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Information Modal -->
    <div class="modal-overlay" id="propertyInfoModal">
        <div class="modal-dialog property-info-modal">
            <div class="modal-header">
                <h5><i class="fas fa-info-circle"></i> Property Information</h5>
                <button class="modal-close" onclick="closeModal('propertyInfoModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="propertyInfoContent">
                    <!-- Property information will be dynamically loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" onclick="printPropertyInfo()">
                    <i class="fas fa-print"></i> Print
                </button>
                <button type="button" class="btn btn-outline-success" onclick="exportPropertyInfo()">
                    <i class="fas fa-download"></i> Export
                </button>
                <button type="button" class="btn btn-primary" onclick="editPropertyInfo()">
                    <i class="fas fa-edit"></i> Edit Property
                </button>
            </div>
        </div>
    </div>

    <div class="map-container">
        <div id="map"></div>

        <!-- Loading indicator -->
        <div id="loading" class="loading">
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="mt-2">Loading map data...</div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

    <!-- Leaflet Draw -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

    <!-- Leaflet Geoman (Advanced Drawing) -->
    <script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.js"></script>

    <!-- Leaflet Measure -->
    <script src="https://unpkg.com/leaflet-measure@3.1.0/dist/leaflet-measure.js"></script>

    <!-- Leaflet Snap -->
    <script src="https://unpkg.com/leaflet-snap@latest/dist/leaflet.snap.js"></script>

    <!-- Leaflet Polyline Decorator -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet-polylinedecorator@1.6.0/dist/leaflet.polylineDecorator.min.js"></script>

    <!-- Leaflet Heat Map -->
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>

    <!-- Leaflet Cluster -->
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

    <script src="<?= base_url('public/asset/js/tax-mapping.js') ?>"></script>

</body>

</html>