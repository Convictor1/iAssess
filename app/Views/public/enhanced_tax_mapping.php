<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Tax Mapping System - City Assessor</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />

    <!-- Leaflet Measure Path CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-measure-path@1.7.0/leaflet-measure-path.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/enhanced-tax-mapping.css') ?>">
</head>

<body>
    <!-- Loading Screen -->
    <div id="loadingScreen" class="loading-screen">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <h3>Loading Enhanced Tax Mapping System</h3>
            <p>Initializing advanced mapping components and spatial database...</p>
        </div>
    </div>

    <!-- Header -->
    <header class="tax-mapping-header">
        <div class="header-left">
            <button class="btn-back" onclick="goBackToAssessor()" title="Back to Assessor">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-info">
                <h1><i class="fas fa-map-marked-alt"></i> Enhanced Tax Mapping System</h1>
                <p>Advanced Property Boundary Management & Assessment Analysis</p>
            </div>
        </div>
        <div class="header-center">
            <div class="search-container">
                <div class="search-box">
                    <input type="text" id="propertySearch"
                        placeholder="Search by PIN, TD No., Owner Name, or Address..." class="search-input">
                    <div class="search-filters">
                        <select id="searchType">
                            <option value="all">All</option>
                            <option value="parcels">Parcels</option>
                            <option value="owners">Owners</option>
                            <option value="boundaries">Boundaries</option>
                        </select>
                    </div>
                    <button class="search-btn" onclick="performSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="search-results" id="searchResults"></div>
            </div>
        </div>
        <div class="header-right">
            <div class="coordinate-display">
                <span id="coordinateDisplay">Lat: 0.000000, Lng: 0.000000</span>
            </div>
            <div class="header-actions">
                <button class="btn-header" onclick="showStatsDashboard()" title="Statistics Dashboard">
                    <i class="fas fa-chart-line"></i>
                </button>
                <button class="btn-header" onclick="showReportsModal()" title="Generate Reports">
                    <i class="fas fa-file-alt"></i>
                </button>
                <button class="btn-header" onclick="showExportModal()" title="Export Data">
                    <i class="fas fa-download"></i>
                </button>
                <button class="btn-header" onclick="printMap()" title="Print Map">
                    <i class="fas fa-print"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="tax-mapping-container">
        <!-- Enhanced Sidebar -->
        <aside class="mapping-sidebar">
            <!-- Property Information Panel -->
            <div class="sidebar-panel property-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-building"></i> Property Information</h3>
                    <button class="panel-toggle" onclick="togglePanel('property-panel')">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                </div>
                <div class="panel-content" id="propertyInfo">
                    <div class="no-selection">
                        <i class="fas fa-hand-pointer"></i>
                        <p>Select a property on the map to view details</p>
                    </div>

                    <!-- Enhanced Property Details -->
                    <div class="property-details" id="propertyDetails" style="display: none;">
                        <div class="property-header">
                            <h4 id="propertyTitle"></h4>
                            <div class="property-actions">
                                <button class="btn-action" onclick="editProperty()" title="Edit Property">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-action" onclick="viewPropertyHistory()" title="View History">
                                    <i class="fas fa-history"></i>
                                </button>
                                <button class="btn-action" onclick="uploadPropertyImages()" title="Upload Images">
                                    <i class="fas fa-camera"></i>
                                </button>
                                <button class="btn-action" onclick="generatePropertyReport()" title="Generate Report">
                                    <i class="fas fa-file-pdf"></i>
                                </button>
                            </div>
                        </div>

                        <div class="property-tabs">
                            <div class="tab-buttons">
                                <button class="tab-btn active" onclick="showPropertyTab('basic')">Basic Info</button>
                                <button class="tab-btn" onclick="showPropertyTab('ownership')">Ownership</button>
                                <button class="tab-btn" onclick="showPropertyTab('assessment')">Assessment</button>
                                <button class="tab-btn" onclick="showPropertyTab('images')">Images</button>
                                <button class="tab-btn" onclick="showPropertyTab('payments')">Payments</button>
                                <button class="tab-btn" onclick="showPropertyTab('spatial')">Spatial</button>
                            </div>

                            <div class="tab-content" id="tab-basic">
                                <div class="info-grid">
                                    <div class="info-group">
                                        <label>PIN (Property Index Number):</label>
                                        <span id="propertyPIN" class="pin-display"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Tax Declaration No:</label>
                                        <span id="propertyTD"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Title Number:</label>
                                        <span id="propertyTitle"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Property Type:</label>
                                        <span id="propertyType" class="type-badge"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Land Use:</label>
                                        <span id="propertyLandUse"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Zoning:</label>
                                        <span id="propertyZoning"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Area (sq.m):</label>
                                        <span id="propertyArea" class="area-display"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Perimeter (m):</label>
                                        <span id="propertyPerimeter"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Street Address:</label>
                                        <span id="propertyAddress"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Barangay:</label>
                                        <span id="propertyBarangay"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-content" id="tab-ownership" style="display: none;">
                                <div class="info-grid">
                                    <div class="info-group">
                                        <label>Owner Name:</label>
                                        <span id="ownerName"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Owner Type:</label>
                                        <span id="ownerType" class="owner-type-badge"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Contact Number:</label>
                                        <span id="ownerContact"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Email:</label>
                                        <span id="ownerEmail"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>TIN:</label>
                                        <span id="ownerTIN"></span>
                                    </div>
                                    <div class="info-group full-width">
                                        <label>Owner Address:</label>
                                        <span id="ownerAddress"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-content" id="tab-assessment" style="display: none;">
                                <div class="assessment-summary">
                                    <div class="assessment-card">
                                        <div class="card-header">Market Value</div>
                                        <div class="card-value" id="marketValue">₱0</div>
                                    </div>
                                    <div class="assessment-card">
                                        <div class="card-header">Assessed Value</div>
                                        <div class="card-value" id="assessedValue">₱0</div>
                                    </div>
                                    <div class="assessment-card">
                                        <div class="card-header">Tax Amount</div>
                                        <div class="card-value" id="taxAmount">₱0</div>
                                    </div>
                                </div>
                                <div class="info-grid">
                                    <div class="info-group">
                                        <label>Assessment Level:</label>
                                        <span id="assessmentLevel"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Payment Status:</label>
                                        <span id="paymentStatus" class="status-badge"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Years Unpaid:</label>
                                        <span id="yearsUnpaid" class="unpaid-years"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Delinquent Amount:</label>
                                        <span id="delinquentAmount" class="delinquent-amount">₱0</span>
                                    </div>
                                    <div class="info-group">
                                        <label>Last Payment:</label>
                                        <span id="lastPaymentDate"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-content" id="tab-images" style="display: none;">
                                <div class="images-toolbar">
                                    <button class="btn btn-primary btn-upload" onclick="uploadPropertyImages()">
                                        <i class="fas fa-upload"></i> Upload Images
                                    </button>
                                    <select id="imageTypeFilter" onchange="filterPropertyImages()">
                                        <option value="">All Images</option>
                                        <option value="property_photo">Property Photos</option>
                                        <option value="building_front">Building Front</option>
                                        <option value="building_interior">Building Interior</option>
                                        <option value="lot_sketch">Lot Sketch</option>
                                        <option value="survey_plan">Survey Plan</option>
                                        <option value="title_document">Title Document</option>
                                        <option value="tax_declaration">Tax Declaration</option>
                                    </select>
                                </div>
                                <div class="images-grid" id="propertyImages">
                                    <!-- Property images will be loaded here -->
                                </div>
                            </div>

                            <div class="tab-content" id="tab-payments" style="display: none;">
                                <div class="payments-toolbar">
                                    <button class="btn btn-success" onclick="recordPayment()">
                                        <i class="fas fa-plus"></i> Record Payment
                                    </button>
                                    <button class="btn btn-info" onclick="generatePaymentReport()">
                                        <i class="fas fa-file-invoice"></i> Payment Report
                                    </button>
                                </div>
                                <div class="payments-list" id="paymentHistory">
                                    <!-- Payment history will be loaded here -->
                                </div>
                            </div>

                            <div class="tab-content" id="tab-spatial" style="display: none;">
                                <div class="spatial-info">
                                    <div class="info-group">
                                        <label>Coordinates:</label>
                                        <span id="propertyCoordinates"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Centroid:</label>
                                        <span id="propertyCentroid"></span>
                                    </div>
                                    <div class="info-group">
                                        <label>Boundaries:</label>
                                        <div class="boundaries-info">
                                            <div>North: <span id="boundaryNorth"></span></div>
                                            <div>South: <span id="boundarySouth"></span></div>
                                            <div>East: <span id="boundaryEast"></span></div>
                                            <div>West: <span id="boundaryWest"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="spatial-actions">
                                    <button class="btn btn-secondary" onclick="zoomToProperty()">
                                        <i class="fas fa-search-plus"></i> Zoom to Property
                                    </button>
                                    <button class="btn btn-secondary" onclick="measureProperty()">
                                        <i class="fas fa-ruler"></i> Measure
                                    </button>
                                    <button class="btn btn-secondary" onclick="findNearbyProperties()">
                                        <i class="fas fa-map-marker-alt"></i> Find Nearby
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Tools Panel -->
            <div class="sidebar-panel tools-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-tools"></i> Mapping Tools</h3>
                    <button class="panel-toggle" onclick="togglePanel('tools-panel')">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                </div>
                <div class="panel-content">
                    <div class="tool-group">
                        <h4>Drawing Tools</h4>
                        <div class="tool-buttons">
                            <button class="tool-btn" id="drawParcel" onclick="enableDrawMode('polygon')"
                                title="Draw Property Boundary">
                                <i class="fas fa-draw-polygon"></i>
                                <span>Draw Parcel</span>
                            </button>
                            <button class="tool-btn" id="drawPoint" onclick="enableDrawMode('marker')"
                                title="Add Point Marker">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Add Marker</span>
                            </button>
                            <button class="tool-btn" id="drawLine" onclick="enableDrawMode('polyline')"
                                title="Draw Line">
                                <i class="fas fa-route"></i>
                                <span>Draw Line</span>
                            </button>
                            <button class="tool-btn" id="drawRectangle" onclick="enableDrawMode('rectangle')"
                                title="Draw Rectangle">
                                <i class="fas fa-square"></i>
                                <span>Rectangle</span>
                            </button>
                        </div>
                    </div>

                    <div class="tool-group">
                        <h4>Measurement Tools</h4>
                        <div class="tool-buttons">
                            <button class="tool-btn" id="measureDistance" onclick="enableMeasureMode('distance')"
                                title="Measure Distance">
                                <i class="fas fa-ruler"></i>
                                <span>Distance</span>
                            </button>
                            <button class="tool-btn" id="measureArea" onclick="enableMeasureMode('area')"
                                title="Measure Area">
                                <i class="fas fa-vector-square"></i>
                                <span>Area</span>
                            </button>
                            <button class="tool-btn" id="measurePerimeter" onclick="enableMeasureMode('perimeter')"
                                title="Measure Perimeter">
                                <i class="fas fa-project-diagram"></i>
                                <span>Perimeter</span>
                            </button>
                        </div>
                    </div>

                    <div class="tool-group">
                        <h4>Edit Tools</h4>
                        <div class="tool-buttons">
                            <button class="tool-btn" id="editShape" onclick="enableEditMode()" title="Edit Shapes">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </button>
                            <button class="tool-btn" id="deleteShape" onclick="enableDeleteMode()"
                                title="Delete Shapes">
                                <i class="fas fa-trash"></i>
                                <span>Delete</span>
                            </button>
                            <button class="tool-btn" onclick="clearAllShapes()" title="Clear All">
                                <i class="fas fa-eraser"></i>
                                <span>Clear All</span>
                            </button>
                        </div>
                    </div>

                    <div class="tool-group">
                        <h4>Analysis Tools</h4>
                        <div class="tool-buttons">
                            <button class="tool-btn" onclick="findOverlappingParcels()"
                                title="Find Overlapping Parcels">
                                <i class="fas fa-layer-group"></i>
                                <span>Overlaps</span>
                            </button>
                            <button class="tool-btn" onclick="spatialQuery()" title="Spatial Query">
                                <i class="fas fa-search-location"></i>
                                <span>Query</span>
                            </button>
                            <button class="tool-btn" onclick="bufferAnalysis()" title="Buffer Analysis">
                                <i class="fas fa-bullseye"></i>
                                <span>Buffer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Layers Panel -->
            <div class="sidebar-panel layers-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-layers"></i> Map Layers</h3>
                    <button class="panel-toggle" onclick="togglePanel('layers-panel')">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                </div>
                <div class="panel-content">
                    <div class="layer-group">
                        <h4>Base Maps</h4>
                        <div class="layer-options">
                            <label class="layer-option">
                                <input type="radio" name="basemap" value="streets" checked>
                                <span class="layer-name">Streets</span>
                            </label>
                            <label class="layer-option">
                                <input type="radio" name="basemap" value="satellite">
                                <span class="layer-name">Satellite</span>
                            </label>
                            <label class="layer-option">
                                <input type="radio" name="basemap" value="terrain">
                                <span class="layer-name">Terrain</span>
                            </label>
                            <label class="layer-option">
                                <input type="radio" name="basemap" value="hybrid">
                                <span class="layer-name">Hybrid</span>
                            </label>
                        </div>
                    </div>

                    <div class="layer-group">
                        <h4>Property Layers</h4>
                        <div class="layer-options">
                            <label class="layer-option">
                                <input type="checkbox" id="propertyBoundaries" checked>
                                <span class="layer-name">Property Boundaries</span>
                                <i class="fas fa-cog layer-settings" onclick="configureLayer('propertyBoundaries')"></i>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="taxDeclarations" checked>
                                <span class="layer-name">Tax Declarations</span>
                                <i class="fas fa-cog layer-settings" onclick="configureLayer('taxDeclarations')"></i>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="buildingFootprints">
                                <span class="layer-name">Building Footprints</span>
                                <i class="fas fa-cog layer-settings" onclick="configureLayer('buildingFootprints')"></i>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="propertyLabels">
                                <span class="layer-name">Property Labels</span>
                                <i class="fas fa-cog layer-settings" onclick="configureLayer('propertyLabels')"></i>
                            </label>
                        </div>
                    </div>

                    <div class="layer-group">
                        <h4>Administrative Boundaries</h4>
                        <div class="layer-options">
                            <label class="layer-option">
                                <input type="checkbox" id="barangayBoundaries" checked>
                                <span class="layer-name">Barangay Boundaries</span>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="sectionBoundaries">
                                <span class="layer-name">Section Boundaries</span>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="zoneBoundaries">
                                <span class="layer-name">Zone Boundaries</span>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="subdivisionBoundaries">
                                <span class="layer-name">Subdivision Boundaries</span>
                            </label>
                        </div>
                    </div>

                    <div class="layer-group">
                        <h4>Reference Layers</h4>
                        <div class="layer-options">
                            <label class="layer-option">
                                <input type="checkbox" id="roadNetwork">
                                <span class="layer-name">Road Network</span>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="zoning">
                                <span class="layer-name">Zoning Classification</span>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="utilities">
                                <span class="layer-name">Utilities</span>
                            </label>
                            <label class="layer-option">
                                <input type="checkbox" id="landmarks">
                                <span class="layer-name">Landmarks</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thematic Maps Panel -->
            <div class="sidebar-panel thematic-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-palette"></i> Thematic Maps</h3>
                    <button class="panel-toggle" onclick="togglePanel('thematic-panel')">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                </div>
                <div class="panel-content">
                    <div class="thematic-controls">
                        <div class="control-group">
                            <label>Map Theme:</label>
                            <select id="thematicType" onchange="updateThematicOptions()">
                                <option value="">Select Theme</option>
                                <option value="land_use">Land Use</option>
                                <option value="payment_status">Payment Status</option>
                                <option value="property_type">Property Type</option>
                                <option value="assessed_value">Assessed Value</option>
                                <option value="market_value">Market Value</option>
                                <option value="ownership_type">Ownership Type</option>
                                <option value="delinquency">Tax Delinquency</option>
                                <option value="years_unpaid">Years Unpaid</option>
                            </select>
                        </div>

                        <div class="control-group">
                            <label>Filter by Barangay:</label>
                            <select id="barangayFilter">
                                <option value="">All Barangays</option>
                                <!-- Barangay options will be loaded here -->
                            </select>
                        </div>

                        <div class="control-group" id="valueRangeGroup" style="display: none;">
                            <label>Value Range:</label>
                            <div class="range-inputs">
                                <input type="number" id="minValue" placeholder="Min">
                                <input type="number" id="maxValue" placeholder="Max">
                            </div>
                        </div>

                        <div class="control-group">
                            <button class="btn btn-primary" onclick="generateThematicMap()">
                                <i class="fas fa-map"></i> Generate Map
                            </button>
                            <button class="btn btn-secondary" onclick="clearThematicMap()">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>

                    <div class="legend-container" id="thematicLegend" style="display: none;">
                        <h4>Legend</h4>
                        <div class="legend-items" id="legendItems">
                            <!-- Legend items will be generated here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Statistics Panel -->
            <div class="sidebar-panel stats-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-chart-bar"></i> Statistics</h3>
                    <button class="panel-toggle" onclick="togglePanel('stats-panel')">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                </div>
                <div class="panel-content">
                    <div class="stats-tabs">
                        <div class="tab-buttons">
                            <button class="tab-btn active" onclick="showStatsTab('overview')">Overview</button>
                            <button class="tab-btn" onclick="showStatsTab('collection')">Collection</button>
                            <button class="tab-btn" onclick="showStatsTab('barangay')">By Barangay</button>
                            <button class="tab-btn" onclick="showStatsTab('trends')">Trends</button>
                        </div>

                        <div class="tab-content" id="stats-overview">
                            <div class="stat-item">
                                <div class="stat-label">Total Parcels</div>
                                <div class="stat-value" id="totalParcels">0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Mapped Area (ha)</div>
                                <div class="stat-value" id="totalArea">0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Total Market Value</div>
                                <div class="stat-value" id="totalMarketValue">₱0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Total Assessed Value</div>
                                <div class="stat-value" id="totalAssessedValue">₱0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Average Area</div>
                                <div class="stat-value" id="averageArea">0 sq.m</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Active Owners</div>
                                <div class="stat-value" id="totalOwners">0</div>
                            </div>
                        </div>

                        <div class="tab-content" id="stats-collection" style="display: none;">
                            <div class="collection-overview">
                                <div class="collection-circle">
                                    <div class="circle-progress" id="collectionProgress">
                                        <span class="percentage" id="collectionPercentage">0%</span>
                                    </div>
                                    <div class="circle-label">Collection Rate</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Paid Parcels</div>
                                <div class="stat-value paid" id="paidParcels">0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Delinquent Parcels</div>
                                <div class="stat-value delinquent" id="delinquentParcels">0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Total Delinquent</div>
                                <div class="stat-value delinquent" id="totalDelinquentAmount">₱0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Expected Revenue</div>
                                <div class="stat-value" id="expectedRevenue">₱0</div>
                            </div>
                        </div>

                        <div class="tab-content" id="stats-barangay" style="display: none;">
                            <div class="barangay-stats" id="barangayStatsList">
                                <!-- Barangay statistics will be loaded here -->
                            </div>
                        </div>

                        <div class="tab-content" id="stats-trends" style="display: none;">
                            <div class="trends-container">
                                <canvas id="trendsChart" width="300" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Enhanced Map Container -->
        <main class="map-container">
            <div id="map" class="tax-map"></div>

            <!-- Map Controls -->
            <div class="map-controls">
                <div class="control-group zoom-controls">
                    <button class="control-btn" onclick="zoomIn()" title="Zoom In">
                        <i class="fas fa-plus"></i>
                    </button>
                    <button class="control-btn" onclick="zoomOut()" title="Zoom Out">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button class="control-btn" onclick="fitBounds()" title="Fit to View">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </button>
                </div>

                <div class="control-group location-controls">
                    <button class="control-btn" onclick="getCurrentLocation()" title="Current Location">
                        <i class="fas fa-crosshairs"></i>
                    </button>
                    <button class="control-btn" onclick="goToIrigaCenter()" title="Go to Iriga Center">
                        <i class="fas fa-home"></i>
                    </button>
                </div>

                <div class="control-group view-controls">
                    <button class="control-btn" onclick="toggleFullscreen()" title="Fullscreen">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button class="control-btn" onclick="toggleMiniMap()" title="Mini Map">
                        <i class="fas fa-map"></i>
                    </button>
                </div>
            </div>

            <!-- Enhanced Scale Control -->
            <div class="scale-control" id="scaleControl">
                <div class="scale-line"></div>
                <div class="scale-text">1:10,000</div>
            </div>

            <!-- Coordinates Display -->
            <div class="coordinates-control" id="coordinatesControl">
                <span id="mapCoordinates">13.4234°N, 123.4567°E</span>
            </div>

            <!-- Loading Indicator -->
            <div class="map-loading" id="mapLoading" style="display: none;">
                <div class="loading-spinner"></div>
                <span>Loading...</span>
            </div>
        </main>
    </div>

    <!-- Enhanced Property Details Modal -->
    <div class="modal" id="propertyModal">
        <div class="modal-content large">
            <div class="modal-header">
                <h3 id="propertyModalTitle">Property Details</h3>
                <button class="modal-close" onclick="closeModal('propertyModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="propertyModalContent">
                <!-- Enhanced property details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('propertyModal')">Close</button>
                <button class="btn btn-primary" onclick="editPropertyModal()">Edit Property</button>
                <button class="btn btn-info" onclick="viewPropertyHistoryModal()">View History</button>
                <button class="btn btn-success" onclick="generatePropertyReportModal()">Generate Report</button>
            </div>
        </div>
    </div>

    <!-- Image Upload Modal -->
    <div class="modal" id="imageUploadModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Upload Property Images</h3>
                <button class="modal-close" onclick="closeModal('imageUploadModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="imageUploadForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="imageType">Image Type:</label>
                        <select id="imageType" name="image_type" required>
                            <option value="property_photo">Property Photo</option>
                            <option value="building_front">Building Front</option>
                            <option value="building_interior">Building Interior</option>
                            <option value="lot_sketch">Lot Sketch</option>
                            <option value="survey_plan">Survey Plan</option>
                            <option value="title_document">Title Document</option>
                            <option value="tax_declaration">Tax Declaration</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="imageFiles">Select Images:</label>
                        <input type="file" id="imageFiles" name="images[]" multiple accept="image/*,application/pdf"
                            required>
                        <small>Supported formats: JPG, PNG, GIF, PDF. Max size: 5MB per file.</small>
                    </div>
                    <div class="form-group">
                        <label for="imageDescription">Description:</label>
                        <textarea id="imageDescription" name="description" rows="3"
                            placeholder="Optional description..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="imageCoordinates">GPS Coordinates (optional):</label>
                        <input type="text" id="imageCoordinates" name="coordinates" placeholder="Latitude, Longitude">
                        <button type="button" class="btn btn-sm" onclick="getCurrentLocationForImage()">
                            <i class="fas fa-crosshairs"></i> Use Current Location
                        </button>
                    </div>
                </form>
                <div class="upload-preview" id="uploadPreview"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('imageUploadModal')">Cancel</button>
                <button class="btn btn-primary" onclick="submitImageUpload()">Upload Images</button>
            </div>
        </div>
    </div>

    <!-- Enhanced Export Modal -->
    <div class="modal" id="exportModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Export Tax Mapping Data</h3>
                <button class="modal-close" onclick="closeModal('exportModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="export-options">
                    <h4>Export Format</h4>
                    <div class="format-options">
                        <label>
                            <input type="radio" name="exportFormat" value="geojson" checked>
                            <i class="fas fa-map"></i>
                            GeoJSON (Geographic Data)
                        </label>
                        <label>
                            <input type="radio" name="exportFormat" value="shapefile">
                            <i class="fas fa-layer-group"></i>
                            Shapefile (GIS)
                        </label>
                        <label>
                            <input type="radio" name="exportFormat" value="excel">
                            <i class="fas fa-file-excel"></i>
                            Excel Spreadsheet
                        </label>
                        <label>
                            <input type="radio" name="exportFormat" value="pdf">
                            <i class="fas fa-file-pdf"></i>
                            PDF Report with Maps
                        </label>
                        <label>
                            <input type="radio" name="exportFormat" value="csv">
                            <i class="fas fa-file-csv"></i>
                            CSV Data
                        </label>
                    </div>

                    <h4>Data Selection</h4>
                    <div class="data-selection">
                        <label>
                            <input type="checkbox" id="includeGeometry" checked>
                            Include Geometric Data
                        </label>
                        <label>
                            <input type="checkbox" id="includeOwnership" checked>
                            Include Ownership Information
                        </label>
                        <label>
                            <input type="checkbox" id="includeAssessment" checked>
                            Include Assessment Data
                        </label>
                        <label>
                            <input type="checkbox" id="includePayments">
                            Include Payment History
                        </label>
                        <label>
                            <input type="checkbox" id="includeImages">
                            Include Property Images
                        </label>
                    </div>

                    <h4>Filters</h4>
                    <div class="export-filters">
                        <div class="filter-group">
                            <label for="exportBarangay">Barangay:</label>
                            <select id="exportBarangay">
                                <option value="">All Barangays</option>
                                <!-- Options will be loaded -->
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="exportPropertyType">Property Type:</label>
                            <select id="exportPropertyType">
                                <option value="">All Types</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="agricultural">Agricultural</option>
                                <option value="institutional">Institutional</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="exportPaymentStatus">Payment Status:</label>
                            <select id="exportPaymentStatus">
                                <option value="">All Status</option>
                                <option value="paid">Paid</option>
                                <option value="unpaid">Unpaid</option>
                                <option value="partial">Partial</option>
                                <option value="delinquent">Delinquent</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('exportModal')">Cancel</button>
                <button class="btn btn-primary" onclick="processExport()">Export Data</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Leaflet Draw JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

    <!-- Leaflet Measure Path JS -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet-measure-path@1.7.0/leaflet-measure-path.js"></script>

    <!-- Leaflet Editable JS -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet-editable@1.2.0/src/Leaflet.Editable.js"></script>

    <!-- Turf.js for geometric calculations -->
    <script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>

    <!-- Chart.js for statistics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Enhanced Tax Mapping Script -->
    <script src="<?= base_url('public/asset/js/enhanced-tax-mapping.js') ?>"></script>

    <script>
        // Global variables
        const baseUrl = '<?= base_url() ?>';
        const apiUrl = baseUrl + 'index.php/api/enhanced-tax-mapping/';
        const irigaCenter = [13.4234, 123.4567]; // Iriga City coordinates
        const currentUser = {
            id: <?= $user['id'] ?? 0 ?>,
            name: '<?= $user['firstname'] ?? '' ?> <?= $user['lastname'] ?? '' ?>',
            role: '<?= $user['role'] ?? '' ?>',
            position: '<?= $user['position'] ?? '' ?>'
        };

        function goBackToAssessor() {
            window.location.href = baseUrl + 'assessor';
        }

        // Note: Enhanced tax mapping system will be initialized by the external JS file
        // No need to call initializeEnhancedTaxMapping() here to avoid double initialization
    </script>
</body>

</html>