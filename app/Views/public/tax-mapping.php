<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Mapping - iAssess | Professional GIS System</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/favicon.ico') ?>">

    <!-- Local Leaflet CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/leaflet/src/leaflet.css') ?>" />

    <!-- Additional Leaflet Plugins -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
    <link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Enhanced Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-enhanced.css') ?>">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --control-bg: rgba(255, 255, 255, 0.95);
            --control-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --property-color: #059669;
            --barangay-color: #dc2626;
            --city-color: #7c3aed;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            overflow: hidden;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1001;
            position: relative;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .header .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Main Container */
        .tax-mapping-container {
            display: flex;
            height: calc(100vh - 60px);
            overflow: hidden;
        }

        /* Control Panel */
        .control-panel {
            width: 320px;
            background: var(--control-bg);
            border-right: 1px solid #dee2e6;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .control-section {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .control-section:last-child {
            border-bottom: none;
        }

        .control-section h5 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Map Container */
        .map-container {
            flex: 1;
            position: relative;
            background: #e3f2fd;
        }

        #map {
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* Search Controls */
        .search-box {
            position: relative;
            margin-bottom: 15px;
        }

        .search-box input {
            padding-left: 40px;
            border-radius: 25px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }

        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid;
            box-shadow: var(--control-shadow);
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card.total {
            border-left-color: var(--info-color);
        }

        .stat-card.paid {
            border-left-color: var(--success-color);
        }

        .stat-card.delinquent {
            border-left-color: var(--danger-color);
        }

        .stat-card.current {
            border-left-color: var(--warning-color);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* Toggle Switches */
        .toggle-switch {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: var(--secondary-color);
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }

        /* Property Info Panel */
        .property-info {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 300px;
            background: var(--control-bg);
            border-radius: 8px;
            box-shadow: var(--control-shadow);
            z-index: 1000;
            display: none;
        }

        .property-info-header {
            background: var(--primary-color);
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .property-info-content {
            padding: 20px;
        }

        .property-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e9ecef;
        }

        /* Loading Spinner */
        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2000;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--control-shadow);
            display: none;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .tax-mapping-container {
                flex-direction: column;
            }

            .control-panel {
                width: 100%;
                height: 200px;
                overflow-x: auto;
                display: flex;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
            }

            .control-section {
                min-width: 250px;
                border-right: 1px solid #e9ecef;
                border-bottom: none;
            }

            .property-info {
                position: relative;
                top: 0;
                right: 0;
                width: 100%;
                margin: 10px;
            }
        }

        /* Custom Leaflet Styles */
        .leaflet-popup-content-wrapper {
            border-radius: 8px;
            box-shadow: var(--control-shadow);
        }

        .leaflet-popup-content {
            margin: 15px;
            font-size: 14px;
        }

        .leaflet-control {
            border-radius: 8px;
            box-shadow: var(--control-shadow);
        }

        .leaflet-control-layers {
            background: var(--control-bg);
            border-radius: 8px;
        }

        /* Property Popup Styles */
        .property-popup {
            min-width: 250px;
        }

        .popup-header {
            background: var(--primary-color);
            color: white;
            padding: 10px 15px;
            margin: -15px -15px 15px -15px;
            border-radius: 4px 4px 0 0;
            font-weight: 600;
        }

        .popup-content p {
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
        }

        .popup-content strong {
            color: var(--primary-color);
        }

        .popup-actions {
            margin-top: 15px;
            text-align: center;
        }

        .btn-sm {
            font-size: 12px;
            padding: 6px 12px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1><i class="fas fa-map-marked-alt"></i> iAssess - Tax Mapping System</h1>
        <div class="user-info">
            <span><i class="fas fa-user"></i> Administrator</span>
            <a href="<?= base_url('public/owner') ?>" class="btn btn-outline-light btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Main Container -->
    <div class="tax-mapping-container">
        <!-- Control Panel -->
        <div class="control-panel">
            <!-- Search Section -->
            <div class="control-section">
                <h5><i class="fas fa-search"></i> Property Search</h5>
                <div class="search-box">
                    <input type="text" id="propertySearch" class="form-control" placeholder="Search by PIN, Owner, or Address">
                    <i class="fas fa-search"></i>
                </div>
                <div class="search-box">
                    <select id="searchCategory" class="form-select">
                        <option value="all">All Properties</option>
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="agricultural">Agricultural</option>
                        <option value="industrial">Industrial</option>
                    </select>
                </div>
            </div>

            <!-- Layer Controls -->
            <div class="control-section">
                <h5><i class="fas fa-layers"></i> Map Layers</h5>
                <div class="toggle-switch">
                    <label>Property Parcels</label>
                    <label class="switch">
                        <input type="checkbox" id="propertyParcels" checked>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="toggle-switch">
                    <label>Barangay Boundaries</label>
                    <label class="switch">
                        <input type="checkbox" id="barangayBoundaries" checked>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="toggle-switch">
                    <label>City Boundary</label>
                    <label class="switch">
                        <input type="checkbox" id="cityBoundary" checked>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="toggle-switch">
                    <label>Street Labels</label>
                    <label class="switch">
                        <input type="checkbox" id="streetLabels">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Display Mode -->
            <div class="control-section">
                <h5><i class="fas fa-palette"></i> Display Mode</h5>
                <select id="viewMode" class="form-select">
                    <option value="payment_status">Payment Status</option>
                    <option value="property_type">Property Type</option>
                    <option value="assessed_value">Assessed Value Range</option>
                    <option value="tax_delinquency">Tax Delinquency Period</option>
                    <option value="land_use">Land Use Classification</option>
                </select>
            </div>

            <!-- Statistics -->
            <div class="control-section">
                <h5><i class="fas fa-chart-bar"></i> Statistics</h5>
                <div class="stats-grid">
                    <div class="stat-card total">
                        <div class="stat-number" id="totalProperties">0</div>
                        <div class="stat-label">Total</div>
                    </div>
                    <div class="stat-card paid">
                        <div class="stat-number" id="paidProperties">0</div>
                        <div class="stat-label">Paid</div>
                    </div>
                    <div class="stat-card delinquent">
                        <div class="stat-number" id="delinquentProperties">0</div>
                        <div class="stat-label">Delinquent</div>
                    </div>
                    <div class="stat-card current">
                        <div class="stat-number" id="currentProperties">0</div>
                        <div class="stat-label">Current</div>
                    </div>
                </div>
            </div>

            <!-- Map Tools -->
            <div class="control-section">
                <h5><i class="fas fa-tools"></i> Map Tools</h5>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary btn-sm" id="measureTool">
                        <i class="fas fa-ruler"></i> Measure Distance
                    </button>
                    <button class="btn btn-outline-success btn-sm" id="exportData">
                        <i class="fas fa-download"></i> Export Data
                    </button>
                    <button class="btn btn-outline-info btn-sm" id="printMap">
                        <i class="fas fa-print"></i> Print Map
                    </button>
                    <button class="btn btn-outline-warning btn-sm" id="resetView">
                        <i class="fas fa-home"></i> Reset View
                    </button>
                </div>
            </div>
        </div>

        <!-- Map Container -->
        <div class="map-container">
            <div id="map"></div>

            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner"></div>
                <div class="mt-2">Loading map data...</div>
            </div>

            <!-- Property Info Panel -->
            <div class="property-info" id="propertyInfo">
                <div class="property-info-header">
                    <span>Property Information</span>
                    <button class="btn btn-sm btn-outline-light" id="closePropertyInfo">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="property-info-content" id="propertyInfoContent">
                    <!-- Property details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Dependencies -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Local Leaflet JS (Browser Compatible Version) -->
    <script src="<?= base_url('public/asset/leaflet/src/LeafletWithGlobals.js') ?>"></script>

    <!-- Leaflet Plugins (Load after Leaflet) -->
    <script>
        // Wait for Leaflet to be fully loaded before loading plugins
        document.addEventListener('DOMContentLoaded', function() {
            // Check if Leaflet is loaded
            if (typeof L !== 'undefined') {
                console.log('Leaflet loaded successfully, version:', L.version);

                // Load plugins with fallback
                loadLeafletPlugins();
            } else {
                console.error('Leaflet failed to load, attempting fallback...');

                // Fallback: try to initialize with basic functionality after delay
                setTimeout(() => {
                    if (typeof L !== 'undefined') {
                        console.log('Leaflet loaded on retry');
                        TaxMapping.init();
                    } else {
                        console.error('Leaflet still not available, loading from CDN...');
                        loadLeafletFromCDN();
                    }
                }, 1000);
            }
        });

        function loadLeafletFromCDN() {
            // Fallback to CDN if local Leaflet fails
            const leafletCSS = document.createElement('link');
            leafletCSS.rel = 'stylesheet';
            leafletCSS.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(leafletCSS);

            const leafletJS = document.createElement('script');
            leafletJS.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            leafletJS.onload = function() {
                console.log('Leaflet loaded from CDN, version:', L.version);
                loadLeafletPlugins();
            };
            document.head.appendChild(leafletJS);
        }

        function loadLeafletPlugins() {
            // Create script elements for plugins
            const plugins = [
                'https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js',
                'https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.js',
                'https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js'
            ];

            let loadedPlugins = 0;
            plugins.forEach((src, index) => {
                const script = document.createElement('script');
                script.src = src;
                script.onload = function() {
                    loadedPlugins++;
                    console.log(`Plugin ${index + 1} loaded:`, src);

                    // Initialize mapping system when all plugins are loaded
                    if (loadedPlugins === plugins.length) {
                        setTimeout(() => {
                            TaxMapping.init();
                        }, 100);
                    }
                };
                script.onerror = function() {
                    console.warn(`Failed to load plugin:`, src);
                    loadedPlugins++;

                    // Still initialize if this was the last plugin
                    if (loadedPlugins === plugins.length) {
                        setTimeout(() => {
                            TaxMapping.init();
                        }, 100);
                    }
                };
                document.head.appendChild(script);
            });
        }
    </script>

    <!-- Custom Tax Mapping JavaScript -->
    <script>
        // Tax Mapping System Configuration
        const TaxMapping = {
            // Configuration
            config: {
                baseUrl: '<?= base_url() ?>',
                apiUrl: '<?= base_url('api/tax-mapping/') ?>',
                defaultCenter: [13.431197, 123.415946], // Iriga City center (updated)
                defaultZoom: 13,
                maxZoom: 20,
                minZoom: 10
            },

            // Map instance and layers
            map: null,
            layers: {
                propertyParcels: null,
                barangayBoundaries: null,
                cityBoundary: null,
                streetLabels: null
            },

            // Data storage
            propertyData: [],
            currentViewMode: 'payment_status',

            // Initialize the mapping system
            init: function() {
                this.showLoading(true);
                this.initIconPaths();
                this.initMap();
                this.initControls();
                this.loadMapData();
                console.log('Tax Mapping System initialized successfully');
            },

            // Set up icon paths for local Leaflet
            initIconPaths: function() {
                L.Icon.Default.mergeOptions({
                    iconRetinaUrl: this.config.baseUrl + 'public/asset/leaflet/src/images/marker-icon-2x.png',
                    iconUrl: this.config.baseUrl + 'public/asset/leaflet/src/images/marker-icon.png',
                    shadowUrl: this.config.baseUrl + 'public/asset/leaflet/src/images/marker-shadow.png',
                });
            },

            // Initialize the map
            initMap: function() {
                // Create map instance
                this.map = L.map('map', {
                    center: this.config.defaultCenter,
                    zoom: this.config.defaultZoom,
                    maxZoom: this.config.maxZoom,
                    minZoom: this.config.minZoom,
                    zoomControl: true,
                    attributionControl: true
                });

                // Add base layers
                this.addBaseLayers();

                // Initialize layer groups
                this.initLayerGroups();

                // Add map controls
                this.addMapControls();

                // Add map legend
                this.addMapLegend();

                // Add event listeners
                this.addMapEvents();
            },

            // Add base tile layers
            addBaseLayers: function() {
                const baseLayers = {
                    'Satellite': L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        attribution: 'Tiles © Esri',
                        maxZoom: 19
                    }),
                    'Streets': L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors',
                        maxZoom: 19
                    }),
                    'Terrain': L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                        attribution: 'Map data: © OpenStreetMap contributors, SRTM | Map style: © OpenTopoMap',
                        maxZoom: 17
                    })
                };

                // Set default layer
                baseLayers['Streets'].addTo(this.map);

                // Add layer control
                L.control.layers(baseLayers, null, {
                    position: 'topright',
                    collapsed: false
                }).addTo(this.map);
            },

            // Initialize layer groups
            initLayerGroups: function() {
                this.layers.propertyParcels = L.layerGroup().addTo(this.map);
                this.layers.barangayBoundaries = L.layerGroup().addTo(this.map);
                this.layers.cityBoundary = L.layerGroup().addTo(this.map);
                this.layers.streetLabels = L.layerGroup();
            },

            // Add map controls
            addMapControls: function() {
                // Scale control
                L.control.scale({
                    position: 'bottomleft',
                    metric: true,
                    imperial: false
                }).addTo(this.map);

                // Geocoder control
                L.Control.geocoder({
                    position: 'topleft',
                    placeholder: 'Search location...',
                    defaultMarkGeocode: false
                }).on('markgeocode', (e) => {
                    const latlng = e.geocode.center;
                    this.map.setView(latlng, 16);
                    L.marker(latlng).addTo(this.map)
                        .bindPopup(e.geocode.name)
                        .openPopup();
                }).addTo(this.map);
            },

            // Add map event listeners
            addMapEvents: function() {
                // Map click event
                this.map.on('click', (e) => {
                    this.hidePropertyInfo();
                });

                // Map zoom event
                this.map.on('zoomend', () => {
                    this.updateVisibleStats();
                });

                // Map move event
                this.map.on('moveend', () => {
                    this.updateVisibleStats();
                });
            },

            // Initialize control panel events
            initControls: function() {
                // Layer toggle controls
                document.getElementById('propertyParcels').addEventListener('change', (e) => {
                    this.toggleLayer('propertyParcels', e.target.checked);
                });

                document.getElementById('barangayBoundaries').addEventListener('change', (e) => {
                    this.toggleLayer('barangayBoundaries', e.target.checked);
                });

                document.getElementById('cityBoundary').addEventListener('change', (e) => {
                    this.toggleLayer('cityBoundary', e.target.checked);
                });

                document.getElementById('streetLabels').addEventListener('change', (e) => {
                    this.toggleLayer('streetLabels', e.target.checked);
                });

                // View mode control
                document.getElementById('viewMode').addEventListener('change', (e) => {
                    this.currentViewMode = e.target.value;
                    this.updatePropertyStyles();
                });

                // Search controls
                document.getElementById('propertySearch').addEventListener('input', (e) => {
                    this.searchProperties(e.target.value);
                });

                document.getElementById('searchCategory').addEventListener('change', (e) => {
                    this.filterByCategory(e.target.value);
                });

                // Tool controls
                document.getElementById('measureTool').addEventListener('click', () => {
                    this.toggleMeasureTool();
                });

                document.getElementById('exportData').addEventListener('click', () => {
                    this.exportVisibleData();
                });

                document.getElementById('printMap').addEventListener('click', () => {
                    this.printMap();
                });

                document.getElementById('resetView').addEventListener('click', () => {
                    this.resetMapView();
                });

                // Property info panel
                document.getElementById('closePropertyInfo').addEventListener('click', () => {
                    this.hidePropertyInfo();
                });
            },

            // Load map data
            loadMapData: function() {
                this.showLoading(true);

                // Load real data from API endpoints
                Promise.all([
                    this.loadRealPropertyData(),
                    this.loadBoundaryData(),
                    this.loadBarangayBoundaries()
                ]).then(() => {
                    this.updateStatistics();
                    this.showLoading(false);
                }).catch(error => {
                    console.error('Error loading map data:', error);
                    this.showLoading(false);
                    // Fallback to sample data
                    this.loadSamplePropertyData();
                    this.loadBoundaryData();
                    this.updateStatistics();
                });
            },

            // Load real property data from API
            loadRealPropertyData: function() {
                return fetch(`${this.config.baseUrl}tax-mapping/getProperties`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.parcels) {
                            this.propertyData = data.parcels.map(parcel => ({
                                id: parcel.id,
                                pin: parcel.pin,
                                owner: parcel.owner_name,
                                address: parcel.street_address,
                                propertyType: parcel.property_type,
                                assessedValue: parseFloat(parcel.assessed_value),
                                paymentStatus: parcel.payment_status,
                                yearsUnpaid: parcel.years_unpaid,
                                delinquentAmount: parseFloat(parcel.delinquent_amount || 0),
                                coordinates: this.parseGeometry(parcel.geometry),
                                landUse: parcel.land_use,
                                area: parseFloat(parcel.area_sqm),
                                marketValue: parseFloat(parcel.market_value),
                                barangayCode: parcel.barangay_code
                            }));
                            this.renderProperties();
                        } else {
                            throw new Error('Failed to load property data');
                        }
                    });
            },

            // Parse geometry from GeoJSON
            parseGeometry: function(geometry) {
                if (!geometry) return this.getDefaultCoordinates();

                try {
                    if (geometry.type === 'Polygon' && geometry.coordinates && geometry.coordinates[0]) {
                        return geometry.coordinates[0].map(coord => [coord[1], coord[0]]); // Convert from [lng, lat] to [lat, lng]
                    }
                } catch (error) {
                    console.warn('Error parsing geometry:', error);
                }

                return this.getDefaultCoordinates();
            },

            // Get default coordinates for properties without geometry
            getDefaultCoordinates: function() {
                const baseCoords = this.config.defaultCenter;
                const offset = (Math.random() - 0.5) * 0.002; // Small random offset
                return [
                    [baseCoords[0] + offset, baseCoords[1] + offset],
                    [baseCoords[0] + offset + 0.001, baseCoords[1] + offset],
                    [baseCoords[0] + offset + 0.001, baseCoords[1] + offset + 0.001],
                    [baseCoords[0] + offset, baseCoords[1] + offset + 0.001]
                ];
            },

            // Load barangay boundaries
            loadBarangayBoundaries: function() {
                return fetch(`${this.config.baseUrl}tax-mapping/barangay-boundaries`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.boundaries) {
                            data.boundaries.forEach(boundary => {
                                if (boundary.geometry) {
                                    const coords = this.parseGeometry(boundary.geometry);
                                    L.polygon(coords, {
                                            color: '#dc2626',
                                            weight: 2,
                                            fillOpacity: 0.05
                                        }).bindPopup(`<strong>${boundary.name}</strong><br>Code: ${boundary.code}`)
                                        .addTo(this.layers.barangayBoundaries);
                                }
                            });
                        }
                    })
                    .catch(error => {
                        console.warn('Could not load barangay boundaries:', error);
                        // Fallback to sample boundaries
                        this.loadSampleBoundaries();
                    });
            },

            // Load sample boundaries as fallback
            loadSampleBoundaries: function() {
                const barangays = [{
                        name: 'Barangay 1',
                        coords: [
                            [13.428, 123.412],
                            [13.433, 123.412],
                            [13.433, 123.418],
                            [13.428, 123.418],
                            [13.428, 123.412]
                        ]
                    },
                    {
                        name: 'Barangay 2',
                        coords: [
                            [13.433, 123.412],
                            [13.438, 123.412],
                            [13.438, 123.418],
                            [13.433, 123.418],
                            [13.433, 123.412]
                        ]
                    }
                ];

                barangays.forEach(barangay => {
                    L.polygon(barangay.coords, {
                            color: '#dc2626',
                            weight: 2,
                            fillOpacity: 0.05
                        }).bindPopup(`<strong>${barangay.name}</strong>`)
                        .addTo(this.layers.barangayBoundaries);
                });
            },

            // Load sample property data
            loadSamplePropertyData: function() {
                const sampleProperties = [{
                        id: 1,
                        pin: '051-07-10-300-035-004-001',
                        owner: 'Swartzentruber Holdings LLC',
                        address: 'RAMA DYE/MAX WARREN RD, LOOGOOTEE, IN 47553',
                        propertyType: 'residential',
                        assessedValue: 245000,
                        paymentStatus: 'paid',
                        coordinates: [
                            [13.431197, 123.415946],
                            [13.431297, 123.415946],
                            [13.431297, 123.416046],
                            [13.431197, 123.416046]
                        ]
                    },
                    {
                        id: 2,
                        pin: '051-07-10-300-035-005-001',
                        owner: 'Johnson Family Trust',
                        address: '123 Main Street, Iriga City',
                        propertyType: 'commercial',
                        assessedValue: 180000,
                        paymentStatus: 'delinquent',
                        coordinates: [
                            [13.430197, 123.415846],
                            [13.430297, 123.415846],
                            [13.430297, 123.415946],
                            [13.430197, 123.415946]
                        ]
                    },
                    {
                        id: 3,
                        pin: '051-07-10-300-035-006-001',
                        owner: 'Cruz Agricultural Holdings',
                        address: '456 Farm Road, Iriga City',
                        propertyType: 'agricultural',
                        assessedValue: 320000,
                        paymentStatus: 'current',
                        coordinates: [
                            [13.432197, 123.416946],
                            [13.432397, 123.416946],
                            [13.432397, 123.417146],
                            [13.432197, 123.417146]
                        ]
                    }
                ];

                this.propertyData = sampleProperties;
                this.renderProperties();
            },

            // Render properties on map
            renderProperties: function() {
                this.layers.propertyParcels.clearLayers();

                this.propertyData.forEach(property => {
                    const polygon = L.polygon(property.coordinates, {
                        ...this.getPropertyStyle(property),
                        propertyId: property.id
                    });

                    polygon.bindPopup(this.createPropertyPopup(property));

                    polygon.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        this.showPropertyInfo(property);
                    });

                    this.layers.propertyParcels.addLayer(polygon);
                });
            },

            // Get property style based on view mode
            getPropertyStyle: function(property) {
                const baseStyle = {
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.7
                };

                switch (this.currentViewMode) {
                    case 'payment_status':
                        return {
                            ...baseStyle,
                            color: property.paymentStatus === 'paid' ? '#27ae60' :
                                property.paymentStatus === 'current' ? '#f39c12' : '#e74c3c',
                                fillColor: property.paymentStatus === 'paid' ? '#d5f4e6' :
                                property.paymentStatus === 'current' ? '#fdeaa7' : '#fadbd8'
                        };
                    case 'property_type':
                        const typeColors = {
                            residential: {
                                color: '#3498db',
                                fillColor: '#d6eaf8'
                            },
                            commercial: {
                                color: '#e74c3c',
                                fillColor: '#fadbd8'
                            },
                            agricultural: {
                                color: '#27ae60',
                                fillColor: '#d5f4e6'
                            },
                            industrial: {
                                color: '#f39c12',
                                fillColor: '#fdeaa7'
                            }
                        };
                        return {
                            ...baseStyle, ...typeColors[property.propertyType]
                        };
                    case 'assessed_value':
                        const value = property.assessedValue;
                        const color = value > 300000 ? '#8e44ad' :
                            value > 200000 ? '#e74c3c' :
                            value > 100000 ? '#f39c12' : '#27ae60';
                        return {
                            ...baseStyle,
                            color: color,
                                fillColor: color,
                                fillOpacity: 0.3
                        };
                    default:
                        return {
                            ...baseStyle,
                            color: '#3498db',
                                fillColor: '#d6eaf8'
                        };
                }
            },

            // Create property popup content
            createPropertyPopup: function(property) {
                const statusColor = property.paymentStatus === 'paid' ? '#27ae60' :
                    property.paymentStatus === 'current' ? '#f39c12' : '#e74c3c';

                const delinquentInfo = property.paymentStatus === 'delinquent' && property.yearsUnpaid > 0 ?
                    `<p><strong>Years Unpaid:</strong> <span style="color: #e74c3c">${property.yearsUnpaid}</span></p>
                     <p><strong>Delinquent Amount:</strong> <span style="color: #e74c3c">₱${property.delinquentAmount.toLocaleString()}</span></p>` : '';

                return `
                    <div class="property-popup property-popup-enhanced">
                        <div class="popup-header popup-header-enhanced">
                            PIN: ${property.pin}
                        </div>
                        <div class="popup-content popup-content-enhanced">
                            <p><strong>Owner:</strong> <span>${property.owner}</span></p>
                            <p><strong>Address:</strong> <span>${property.address || 'Not specified'}</span></p>
                            <p><strong>Property Type:</strong> <span>${property.propertyType.charAt(0).toUpperCase() + property.propertyType.slice(1)}</span></p>
                            <p><strong>Land Use:</strong> <span>${property.landUse || 'Not classified'}</span></p>
                            <p><strong>Area:</strong> <span>${property.area ? property.area.toLocaleString() + ' sqm' : 'Not specified'}</span></p>
                            <p><strong>Market Value:</strong> <span>₱${property.marketValue ? property.marketValue.toLocaleString() : 'Not assessed'}</span></p>
                            <p><strong>Assessed Value:</strong> <span>₱${property.assessedValue.toLocaleString()}</span></p>
                            <p><strong>Payment Status:</strong> <span style="color: ${statusColor}; font-weight: 600;" class="payment-status-${property.paymentStatus}">${property.paymentStatus.charAt(0).toUpperCase() + property.paymentStatus.slice(1)}</span></p>
                            ${delinquentInfo}
                        </div>
                        <div class="popup-actions popup-actions-enhanced">
                            <button class="btn btn-primary btn-enhanced btn-primary-enhanced" onclick="TaxMapping.viewPropertyDetails(${property.id})">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-success btn-enhanced btn-success-enhanced" onclick="TaxMapping.viewPaymentHistory(${property.id})">
                                <i class="fas fa-history"></i> Payment History
                            </button>
                        </div>
                    </div>
                `;
            },

            // Show property info panel
            showPropertyInfo: function(property) {
                const panel = document.getElementById('propertyInfo');
                const content = document.getElementById('propertyInfoContent');

                const statusColor = property.paymentStatus === 'paid' ? '#27ae60' :
                    property.paymentStatus === 'current' ? '#f39c12' : '#e74c3c';

                const delinquentInfo = property.paymentStatus === 'delinquent' && property.yearsUnpaid > 0 ?
                    `<div class="property-detail property-detail-enhanced">
                        <strong>Years Unpaid:</strong> <span style="color: #e74c3c; font-weight: 600;">${property.yearsUnpaid}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Delinquent Amount:</strong> <span style="color: #e74c3c; font-weight: 600;">₱${property.delinquentAmount.toLocaleString()}</span>
                    </div>` : '';

                content.innerHTML = `
                    <div class="property-detail property-detail-enhanced">
                        <strong>PIN:</strong> <span>${property.pin}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Owner:</strong> <span>${property.owner}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Address:</strong> <span>${property.address || 'Not specified'}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Property Type:</strong> <span>${property.propertyType.charAt(0).toUpperCase() + property.propertyType.slice(1)}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Land Use:</strong> <span>${property.landUse || 'Not classified'}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Area:</strong> <span>${property.area ? property.area.toLocaleString() + ' sqm' : 'Not specified'}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Market Value:</strong> <span>₱${property.marketValue ? property.marketValue.toLocaleString() : 'Not assessed'}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Assessed Value:</strong> <span>₱${property.assessedValue.toLocaleString()}</span>
                    </div>
                    <div class="property-detail property-detail-enhanced">
                        <strong>Payment Status:</strong> <span style="color: ${statusColor}; font-weight: 600;" class="payment-status-${property.paymentStatus}">${property.paymentStatus.charAt(0).toUpperCase() + property.paymentStatus.slice(1)}</span>
                    </div>
                    ${delinquentInfo}
                    <div class="mt-3">
                        <button class="btn btn-primary btn-enhanced btn-primary-enhanced me-2" onclick="TaxMapping.viewPropertyDetails(${property.id})">
                            <i class="fas fa-info-circle"></i> Full Details
                        </button>
                        <button class="btn btn-success btn-enhanced btn-success-enhanced" onclick="TaxMapping.viewPaymentHistory(${property.id})">
                            <i class="fas fa-money-bill"></i> Payments
                        </button>
                    </div>
                `;

                panel.className = 'property-info property-info-enhanced show';
                panel.style.display = 'block';
            },

            // Hide property info panel
            hidePropertyInfo: function() {
                const panel = document.getElementById('propertyInfo');
                panel.className = 'property-info property-info-enhanced';
                setTimeout(() => {
                    panel.style.display = 'none';
                }, 300);
            },

            // Load boundary data
            loadBoundaryData: function() {
                // Load real Iriga City boundary from GeoJSON
                const irigaCityBoundary = {
                    "type": "FeatureCollection",
                    "features": [{
                        "id": 1108697777,
                        "type": "Feature",
                        "properties": {
                            "name": "Iriga City"
                        },
                        "geometry": {
                            "coordinates": [
                                [
                                    [123.410597, 13.534496],
                                    [123.421446, 13.536057],
                                    [123.422175, 13.535693],
                                    [123.42698, 13.523073],
                                    [123.446023, 13.531677],
                                    [123.446445, 13.53202],
                                    [123.451028, 13.5263],
                                    [123.455756, 13.522325],
                                    [123.459817, 13.517631],
                                    [123.46595, 13.518514],
                                    [123.474238, 13.520911],
                                    [123.475929, 13.522766],
                                    [123.489654, 13.510851],
                                    [123.485443, 13.502361],
                                    [123.47634, 13.497604],
                                    [123.475982, 13.496877],
                                    [123.47568, 13.49458],
                                    [123.475995, 13.491624],
                                    [123.474459, 13.484452],
                                    [123.473828, 13.483351],
                                    [123.472782, 13.479469],
                                    [123.472239, 13.479065],
                                    [123.466666, 13.45143],
                                    [123.467719, 13.449724],
                                    [123.466863, 13.443327],
                                    [123.46688, 13.443041],
                                    [123.46698, 13.442609],
                                    [123.467111, 13.440879],
                                    [123.466873, 13.438591],
                                    [123.467135, 13.431906],
                                    [123.466938, 13.429437],
                                    [123.468287, 13.423686],
                                    [123.468166, 13.421288],
                                    [123.467054, 13.41706],
                                    [123.46528, 13.415675],
                                    [123.461271, 13.410853],
                                    [123.459832, 13.403963],
                                    [123.459804, 13.400782],
                                    [123.461236, 13.399057],
                                    [123.463372, 13.394034],
                                    [123.463591, 13.382305],
                                    [123.451711, 13.385978],
                                    [123.449246, 13.38577],
                                    [123.447148, 13.38312],
                                    [123.446405, 13.376563],
                                    [123.446983, 13.374299],
                                    [123.453313, 13.368315],
                                    [123.441775, 13.357903],
                                    [123.434746, 13.359105],
                                    [123.434357, 13.359526],
                                    [123.433666, 13.359978],
                                    [123.415009, 13.355303],
                                    [123.414596, 13.354835],
                                    [123.414594, 13.350079],
                                    [123.409159, 13.343268],
                                    [123.405034, 13.339812],
                                    [123.396315, 13.350922],
                                    [123.396381, 13.354034],
                                    [123.394211, 13.35602],
                                    [123.390802, 13.362371],
                                    [123.399541, 13.375892],
                                    [123.399869, 13.376102],
                                    [123.401451, 13.378577],
                                    [123.401017, 13.385274],
                                    [123.400489, 13.38666],
                                    [123.40171, 13.393105],
                                    [123.398261, 13.405589],
                                    [123.398278, 13.406079],
                                    [123.39661, 13.410824],
                                    [123.397349, 13.414884],
                                    [123.397399, 13.414989],
                                    [123.397362, 13.418124],
                                    [123.395487, 13.428711],
                                    [123.393087, 13.430349],
                                    [123.390195, 13.442932],
                                    [123.392521, 13.445063],
                                    [123.394013, 13.447425],
                                    [123.394666, 13.450005],
                                    [123.398776, 13.455012],
                                    [123.400471, 13.458128],
                                    [123.404019, 13.459669],
                                    [123.405251, 13.462093],
                                    [123.40772, 13.464534],
                                    [123.409826, 13.477606],
                                    [123.415329, 13.485292],
                                    [123.415322, 13.485368],
                                    [123.417716, 13.490162],
                                    [123.420975, 13.501361],
                                    [123.420971, 13.50165],
                                    [123.42021, 13.50364],
                                    [123.419714, 13.508755],
                                    [123.42009, 13.511048],
                                    [123.418621, 13.512337],
                                    [123.409538, 13.522032],
                                    [123.407904, 13.528558],
                                    [123.410597, 13.534496]
                                ]
                            ],
                            "type": "Polygon"
                        }
                    }]
                };

                // Add Iriga City boundary
                L.geoJSON(irigaCityBoundary, {
                    style: {
                        color: '#7c3aed',
                        weight: 3,
                        fillOpacity: 0.1,
                        fillColor: '#7c3aed'
                    },
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(`<strong>${feature.properties.name}</strong><br>Administrative Boundary`);
                    }
                }).addTo(this.layers.cityBoundary);

                // Fit map to city boundary
                const cityBounds = L.geoJSON(irigaCityBoundary).getBounds();
                this.map.fitBounds(cityBounds, {
                    padding: [20, 20]
                });
            },

            // Toggle layer visibility
            toggleLayer: function(layerName, visible) {
                if (this.layers[layerName]) {
                    if (visible) {
                        this.map.addLayer(this.layers[layerName]);
                    } else {
                        this.map.removeLayer(this.layers[layerName]);
                    }
                }
            },

            // Update property styles
            updatePropertyStyles: function() {
                this.renderProperties();
            },

            // Search properties
            searchProperties: function(searchTerm) {
                if (!searchTerm) {
                    this.renderProperties();
                    return;
                }

                const filteredProperties = this.propertyData.filter(property =>
                    property.pin.toLowerCase().includes(searchTerm.toLowerCase()) ||
                    property.owner.toLowerCase().includes(searchTerm.toLowerCase()) ||
                    property.address.toLowerCase().includes(searchTerm.toLowerCase())
                );

                this.layers.propertyParcels.clearLayers();

                filteredProperties.forEach(property => {
                    const polygon = L.polygon(property.coordinates, {
                        ...this.getPropertyStyle(property),
                        propertyId: property.id
                    });

                    polygon.bindPopup(this.createPropertyPopup(property));

                    polygon.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        this.showPropertyInfo(property);
                    });

                    this.layers.propertyParcels.addLayer(polygon);
                });

                // Zoom to filtered results if any
                if (filteredProperties.length > 0) {
                    const group = new L.featureGroup(this.layers.propertyParcels.getLayers());
                    this.map.fitBounds(group.getBounds().pad(0.1));
                }
            },

            // Filter by category
            filterByCategory: function(category) {
                if (category === 'all') {
                    this.renderProperties();
                    return;
                }

                const filteredProperties = this.propertyData.filter(property =>
                    property.propertyType === category
                );

                this.layers.propertyParcels.clearLayers();

                filteredProperties.forEach(property => {
                    const polygon = L.polygon(property.coordinates, {
                        ...this.getPropertyStyle(property),
                        propertyId: property.id
                    });

                    polygon.bindPopup(this.createPropertyPopup(property));

                    polygon.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        this.showPropertyInfo(property);
                    });

                    this.layers.propertyParcels.addLayer(polygon);
                });
            },

            // Update statistics
            updateStatistics: function() {
                const total = this.propertyData.length;
                const paid = this.propertyData.filter(p => p.paymentStatus === 'paid').length;
                const delinquent = this.propertyData.filter(p => p.paymentStatus === 'delinquent').length;
                const current = this.propertyData.filter(p => p.paymentStatus === 'current').length;

                // Update stat cards with animation
                this.animateStatUpdate('totalProperties', total);
                this.animateStatUpdate('paidProperties', paid);
                this.animateStatUpdate('delinquentProperties', delinquent);
                this.animateStatUpdate('currentProperties', current);

                // Update stat card classes for enhanced styling
                document.querySelector('.stat-card.total').className = 'stat-card stat-card-enhanced total';
                document.querySelector('.stat-card.paid').className = 'stat-card stat-card-enhanced paid';
                document.querySelector('.stat-card.delinquent').className = 'stat-card stat-card-enhanced delinquent';
                document.querySelector('.stat-card.current').className = 'stat-card stat-card-enhanced current';
            },

            // Animate stat number updates
            animateStatUpdate: function(elementId, targetValue) {
                const element = document.getElementById(elementId);
                const currentValue = parseInt(element.textContent) || 0;
                const increment = Math.ceil((targetValue - currentValue) / 20);

                if (currentValue !== targetValue) {
                    element.textContent = Math.min(currentValue + increment, targetValue);
                    setTimeout(() => this.animateStatUpdate(elementId, targetValue), 50);
                }
            },

            // Update visible statistics
            updateVisibleStats: function() {
                // This would update stats based on visible area
                // For now, keeping the same stats
                this.updateStatistics();
            },

            // Toggle measure tool
            toggleMeasureTool: function() {
                // Implementation for measure tool
                console.log('Measure tool toggled');
            },

            // Add map legend
            addMapLegend: function() {
                const legendHtml = `
                    <div class="map-legend map-legend-enhanced">
                        <div class="legend-title legend-title-enhanced">Payment Status</div>
                        <div class="legend-item legend-item-enhanced">
                            <div class="legend-color legend-color-enhanced" style="background-color: #27ae60;"></div>
                            Paid
                        </div>
                        <div class="legend-item legend-item-enhanced">
                            <div class="legend-color legend-color-enhanced" style="background-color: #f39c12;"></div>
                            Current
                        </div>
                        <div class="legend-item legend-item-enhanced">
                            <div class="legend-color legend-color-enhanced" style="background-color: #e74c3c;"></div>
                            Delinquent
                        </div>
                    </div>
                `;

                // Add legend to map container
                const mapContainer = document.querySelector('.map-container');
                const legendDiv = document.createElement('div');
                legendDiv.innerHTML = legendHtml;
                mapContainer.appendChild(legendDiv.firstElementChild);
            },

            // Export visible data
            exportVisibleData: function() {
                this.showLoading(true);

                const bounds = this.map.getBounds();
                const visibleProperties = this.propertyData.filter(property => {
                    // Check if property is within current map bounds
                    const center = this.getPropertyCenter(property.coordinates);
                    return bounds.contains(center);
                });

                const exportData = {
                    type: 'FeatureCollection',
                    name: 'Iriga City Tax Map Export',
                    crs: {
                        type: 'name',
                        properties: {
                            name: 'urn:ogc:def:crs:OGC:1.3:CRS84'
                        }
                    },
                    features: visibleProperties.map(property => ({
                        type: 'Feature',
                        geometry: {
                            type: 'Polygon',
                            coordinates: [property.coordinates.map(coord => [coord[1], coord[0]])] // Convert back to [lng, lat]
                        },
                        properties: {
                            pin: property.pin,
                            owner: property.owner,
                            address: property.address,
                            property_type: property.propertyType,
                            land_use: property.landUse,
                            area_sqm: property.area,
                            assessed_value: property.assessedValue,
                            market_value: property.marketValue,
                            payment_status: property.paymentStatus,
                            years_unpaid: property.yearsUnpaid,
                            delinquent_amount: property.delinquentAmount,
                            barangay_code: property.barangayCode,
                            export_date: new Date().toISOString(),
                            export_bounds: {
                                north: bounds.getNorth(),
                                south: bounds.getSouth(),
                                east: bounds.getEast(),
                                west: bounds.getWest()
                            }
                        }
                    }))
                };

                const dataStr = JSON.stringify(exportData, null, 2);
                const dataUri = 'data:application/json;charset=utf-8,' + encodeURIComponent(dataStr);

                const exportFileDefaultName = `iriga-tax-map-${new Date().toISOString().slice(0,10)}-${visibleProperties.length}properties.geojson`;

                const linkElement = document.createElement('a');
                linkElement.setAttribute('href', dataUri);
                linkElement.setAttribute('download', exportFileDefaultName);
                linkElement.click();

                this.showLoading(false);

                // Show success message
                this.showNotification(`Exported ${visibleProperties.length} properties successfully!`, 'success');
            },

            // Get property center point
            getPropertyCenter: function(coordinates) {
                const lats = coordinates.map(coord => coord[0]);
                const lngs = coordinates.map(coord => coord[1]);
                const centerLat = (Math.max(...lats) + Math.min(...lats)) / 2;
                const centerLng = (Math.max(...lngs) + Math.min(...lngs)) / 2;
                return L.latLng(centerLat, centerLng);
            },

            // Show notification
            showNotification: function(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `alert alert-${type} position-fixed`;
                notification.style.cssText = `
                    top: 80px;
                    right: 20px;
                    z-index: 2000;
                    max-width: 300px;
                    animation: slideIn 0.3s ease;
                `;
                notification.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    ${message}
                    <button type="button" class="btn-close float-end" onclick="this.parentElement.remove()"></button>
                `;

                document.body.appendChild(notification);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 5000);
            },

            // Print map
            printMap: function() {
                window.print();
            },

            // Reset map view
            resetMapView: function() {
                this.map.setView(this.config.defaultCenter, this.config.defaultZoom);
            },

            // View property details
            viewPropertyDetails: function(propertyId) {
                window.open(`${this.config.baseUrl}public/owner/property/${propertyId}`, '_blank');
            },

            // View payment history
            viewPaymentHistory: function(propertyId) {
                window.open(`${this.config.baseUrl}public/owner/payments/${propertyId}`, '_blank');
            },

            // Show/hide loading spinner
            showLoading: function(show) {
                document.getElementById('loadingSpinner').style.display = show ? 'block' : 'none';
            }
        };

        // Note: Initialization is handled by the plugin loader above
    </script>
</body>

</html>