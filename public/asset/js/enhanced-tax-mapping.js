/* ===================================================================
   ENHANCED TAX MAPPING SYSTEM - MAIN JAVASCRIPT
   Based on iTAX Philippines Digital Tax Parcel Mapping
   =================================================================== */

// Global Variables
let map;
let drawnItems;
let drawControl;
let currentTool = null;
let selectedParcel = null;
let measureControl;
let currentMeasurement = null;
let thematicLayer = null;
let parcelsLayer = null;
let administrativeBoundariesLayer = null;
let currentThematicType = null;

// Enhanced Iriga City Configuration
const IRIGA_CONFIG = {
    center: [13.4234, 123.4567], // Iriga City center coordinates
    zoom: 13,
    maxZoom: 22,
    minZoom: 10,
    bounds: [
        [13.3500, 123.3800], // Southwest
        [13.4900, 123.5300]  // Northeast
    ]
};

// Layer Groups
let layerGroups = {
    parcels: null,
    boundaries: null,
    roads: null,
    buildings: null,
    measurements: null,
    thematic: null,
    labels: null
};

// Base Maps
const baseMaps = {
    'Streets': null,
    'Satellite': null,
    'Terrain': null,
    'Hybrid': null
};

// Thematic Color Schemes
const THEMATIC_COLORS = {
    land_use: {
        'residential': '#4CAF50',
        'commercial': '#FF9800',
        'industrial': '#F44336',
        'agricultural': '#8BC34A',
        'institutional': '#2196F3',
        'recreational': '#9C27B0',
        'other': '#9E9E9E'
    },
    payment_status: {
        'paid': '#4CAF50',
        'unpaid': '#FF9800',
        'partial': '#FFC107',
        'delinquent': '#F44336'
    },
    property_type: {
        'residential': '#4CAF50',
        'commercial': '#FF9800',
        'industrial': '#F44336',
        'agricultural': '#8BC34A',
        'institutional': '#2196F3',
        'recreational': '#9C27B0',
        'other': '#9E9E9E'
    },
    ownership_type: {
        'individual': '#4CAF50',
        'corporation': '#FF9800',
        'government': '#2196F3',
        'cooperative': '#9C27B0',
        'association': '#795548'
    }
};

// Current data cache
let currentParcels = [];
let currentStatistics = null;
let currentBarangays = [];

/* ===================================================================
   INITIALIZATION FUNCTIONS
   =================================================================== */

function initializeEnhancedTaxMapping() {
    console.log('Initializing Enhanced Tax Mapping System for Iriga City...');
    
    // Show loading screen
    showLoadingScreen();
    
    // Initialize map
    initializeMap();
    
    // Initialize controls
    initializeDrawControls();
    initializeMeasureControls();
    initializeLayerControls();
    
    // Load initial data
    loadInitialData();
    
    // Initialize event listeners
    initializeEventListeners();
    
    // Initialize UI components
    initializeUIComponents();
    
    // Load user preferences
    if (typeof loadUserPreferences === 'function') {
        loadUserPreferences();
    }
    
    console.log('Enhanced Tax Mapping System initialized successfully');
}

function initializeMap() {
    // Check if map is already initialized
    if (map) {
        console.log('Map already initialized, skipping...');
        return;
    }
    
    // Create map instance with enhanced options
    map = L.map('map', {
        center: IRIGA_CONFIG.center,
        zoom: IRIGA_CONFIG.zoom,
        maxZoom: IRIGA_CONFIG.maxZoom,
        minZoom: IRIGA_CONFIG.minZoom,
        maxBounds: IRIGA_CONFIG.bounds,
        zoomControl: false,
        attributionControl: true,
        preferCanvas: true, // Better performance for large datasets
        renderer: L.canvas() // Use canvas renderer for better performance
    });

    // Add base layers
    baseMaps['Streets'] = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    });

    baseMaps['Satellite'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri',
        maxZoom: 19
    });

    baseMaps['Terrain'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri',
        maxZoom: 19
    });

    baseMaps['Hybrid'] = L.layerGroup([
        baseMaps['Satellite'],
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri',
            maxZoom: 19
        })
    ]);

    // Set default base map
    baseMaps['Streets'].addTo(map);

    // Initialize layer groups
    layerGroups.parcels = L.layerGroup().addTo(map);
    layerGroups.boundaries = L.layerGroup().addTo(map);
    layerGroups.roads = L.layerGroup();
    layerGroups.buildings = L.layerGroup();
    layerGroups.measurements = L.layerGroup().addTo(map);
    layerGroups.thematic = L.layerGroup();
    layerGroups.labels = L.layerGroup();

    // Drawn items layer
    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    // Map event listeners
    map.on('mousemove', updateCoordinateDisplay);
    map.on('click', onMapClick);
    map.on('zoomend', updateScale);
    map.on('moveend', onMapMoveEnd);
    
    console.log('Enhanced map initialized with Iriga City configuration');
}

function initializeDrawControls() {
    // Enhanced drawing controls
    drawControl = new L.Control.Draw({
        position: 'topright',
        draw: {
            polygon: {
                allowIntersection: false,
                drawError: {
                    color: '#e1e100',
                    message: '<strong>Error:</strong> Shape edges cannot cross!'
                },
                shapeOptions: {
                    color: '#ff0000',
                    weight: 2,
                    fillOpacity: 0.2
                }
            },
            polyline: {
                shapeOptions: {
                    color: '#0000ff',
                    weight: 2
                }
            },
            rectangle: {
                shapeOptions: {
                    color: '#00ff00',
                    weight: 2,
                    fillOpacity: 0.2
                }
            },
            circle: false,
            marker: {
                icon: new L.Icon({
                    iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            },
            circlemarker: false
        },
        edit: {
            featureGroup: drawnItems,
            remove: true
        }
    });

    // Add draw control to map (initially hidden)
    // map.addControl(drawControl);

    // Draw event listeners
    map.on(L.Draw.Event.CREATED, onShapeCreated);
    map.on(L.Draw.Event.EDITED, onShapeEdited);
    map.on(L.Draw.Event.DELETED, onShapeDeleted);
}

function initializeMeasureControls() {
    // Enhanced measurement controls - check if measurePath is available
    if (typeof L.control.measurePath !== 'undefined') {
        measureControl = L.control.measurePath({
            position: 'topright',
            showBearings: true,
            showClearControl: true,
            showUnitControl: true,
            unitControlTitle: {
                text: 'Change Units',
                metres: 'Metres',
                landmiles: 'Miles',
                nauticalmiles: 'Nautical Miles'
            }
        });
    } else {
        console.warn('Leaflet Measure Path plugin not loaded');
        // Create a simple measurement control alternative
        measureControl = null;
    }
}

function initializeLayerControls() {
    // Base map control
    const baseControl = L.control.layers(baseMaps, null, {
        position: 'topright',
        collapsed: true
    });
    map.addControl(baseControl);

    // Layer control event listeners
    map.on('baselayerchange', function(e) {
        console.log('Base layer changed to:', e.name);
        updateMapAttribution(e.name);
    });
}

function initializeEventListeners() {
    // Search functionality
    document.getElementById('propertySearch').addEventListener('input', debounce(onSearchInput, 300));
    document.getElementById('propertySearch').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });

    // Layer checkboxes
    document.getElementById('propertyBoundaries').addEventListener('change', toggleParcelLayer);
    document.getElementById('barangayBoundaries').addEventListener('change', toggleBarangayBoundaries);
    document.getElementById('propertyLabels').addEventListener('change', togglePropertyLabels);

    // Base map radio buttons
    document.querySelectorAll('input[name="basemap"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                changeBaseMap(this.value);
            }
        });
    });

    // Thematic mapping controls
    document.getElementById('thematicType').addEventListener('change', updateThematicOptions);
    document.getElementById('barangayFilter').addEventListener('change', onFilterChange);

    // Window resize handler
    window.addEventListener('resize', function() {
        map.invalidateSize();
    });
}

function initializeUIComponents() {
    // Initialize tabs - these functions will be defined later or are optional
    if (typeof initializeTabs === 'function') {
        initializeTabs();
    }
    
    // Initialize dropdowns
    if (typeof initializeDropdowns === 'function') {
        initializeDropdowns();
    }
    
    // Initialize modals
    if (typeof initializeModals === 'function') {
        initializeModals();
    }
    
    // Load barangay options
    if (typeof loadBarangayOptions === 'function') {
        loadBarangayOptions();
    }
}

/* ===================================================================
   DATA LOADING FUNCTIONS
   =================================================================== */

async function loadInitialData() {
    try {
        showMapLoading(true);
        
        // Load parcels
        await loadParcels();
        
        // Load administrative boundaries
        await loadAdministrativeBoundaries();
        
        // Load statistics
        await loadStatistics();
        
        hideLoadingScreen();
        showMapLoading(false);
        
    } catch (error) {
        console.error('Error loading initial data:', error);
        showErrorMessage('Failed to load mapping data. Please refresh the page.');
        hideLoadingScreen();
        showMapLoading(false);
    }
}

async function loadParcels(filters = {}) {
    try {
        if (!map) {
            console.log('Map not initialized yet, skipping parcel load');
            return;
        }
        
        const bounds = map.getBounds();
        const params = new URLSearchParams({
            bounds: JSON.stringify({
                sw_lat: bounds.getSouth(),
                sw_lng: bounds.getWest(),
                ne_lat: bounds.getNorth(),
                ne_lng: bounds.getEast()
            }),
            ...filters
        });

        const response = await fetch(`${apiUrl}parcels?${params}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
            currentParcels = data.parcels || [];
            displayParcels(data.parcels || []);
            updateParcelCount(data.total || 0);
        } else {
            throw new Error(data.message || 'Failed to load parcels');
        }
    } catch (error) {
        console.error('Error loading parcels:', error);
        showErrorMessage('Failed to load property parcels');
    }
}

async function loadAdministrativeBoundaries() {
    try {
        const response = await fetch(`${apiUrl}administrative-boundaries`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            console.warn('Administrative boundaries not available:', response.status);
            return;
        }

        const data = await response.json();

        if (data.success) {
            displayAdministrativeBoundaries(data.boundaries);
        } else {
            console.warn('Administrative boundaries data not available:', data.message);
        }
    } catch (error) {
        console.warn('Administrative boundaries not loaded:', error.message);
    }
}

async function loadStatistics() {
    try {
        const response = await fetch(`${apiUrl}statistics`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            console.warn('Statistics not available:', response.status);
            return;
        }

        const data = await response.json();

        if (data.success) {
            currentStatistics = data;
            updateStatisticsDisplay(data);
        } else {
            console.warn('Statistics data not available:', data.message);
        }
    } catch (error) {
        console.warn('Statistics not loaded:', error.message);
    }
}

/* ===================================================================
   DISPLAY FUNCTIONS
   =================================================================== */

function displayParcels(parcels) {
    // Clear existing parcels
    layerGroups.parcels.clearLayers();

    parcels.forEach(parcel => {
        if (parcel.geometry) {
            const layer = L.geoJSON(parcel.geometry, {
                style: function(feature) {
                    return getParcelStyle(parcel);
                },
                onEachFeature: function(feature, layer) {
                    bindParcelPopup(layer, parcel);
                    bindParcelEvents(layer, parcel);
                }
            });

            layer.parcelData = parcel;
            layerGroups.parcels.addLayer(layer);
        }
    });
}

function displayAdministrativeBoundaries(boundaries) {
    // Clear existing boundaries
    layerGroups.boundaries.clearLayers();

    if (boundaries && boundaries.features) {
        const boundariesLayer = L.geoJSON(boundaries, {
            style: function(feature) {
                return {
                    color: '#333333',
                    weight: 2,
                    opacity: 0.8,
                    fillOpacity: 0.1,
                    dashArray: '5, 5'
                };
            },
            onEachFeature: function(feature, layer) {
                if (feature.properties) {
                    layer.bindPopup(`
                        <strong>${feature.properties.name}</strong><br>
                        Type: ${feature.properties.type}<br>
                        Code: ${feature.properties.code}
                    `);
                }
            }
        });

        layerGroups.boundaries.addLayer(boundariesLayer);
    }
}

function getParcelStyle(parcel) {
    // Default style
    let style = {
        color: '#333333',
        weight: 1,
        opacity: 0.8,
        fillOpacity: 0.3,
        fillColor: '#3388ff'
    };

    // Apply payment status styling
    switch (parcel.payment_status) {
        case 'paid':
            style.fillColor = '#4CAF50';
            break;
        case 'unpaid':
            style.fillColor = '#FF9800';
            break;
        case 'partial':
            style.fillColor = '#FFC107';
            break;
        case 'delinquent':
            style.fillColor = '#F44336';
            break;
        default:
            style.fillColor = '#9E9E9E';
    }

    // Highlight selected parcel
    if (selectedParcel && selectedParcel.id === parcel.id) {
        style.color = '#ff0000';
        style.weight = 3;
        style.opacity = 1.0;
    }

    return style;
}

function bindParcelPopup(layer, parcel) {
    const popupContent = `
        <div class="parcel-popup">
            <div class="popup-header">
                <strong>PIN: ${parcel.pin}</strong>
                <span class="status-badge ${parcel.payment_status}">${parcel.payment_status}</span>
            </div>
            <div class="popup-content">
                <p><strong>Owner:</strong> ${parcel.owner_name}</p>
                <p><strong>TD No:</strong> ${parcel.td_no || 'N/A'}</p>
                <p><strong>Type:</strong> ${parcel.property_type}</p>
                <p><strong>Area:</strong> ${formatArea(parcel.area_sqm)}</p>
                <p><strong>Assessed Value:</strong> ${formatCurrency(parcel.assessed_value)}</p>
            </div>
            <div class="popup-actions">
                <button onclick="selectParcel('${parcel.id}')" class="btn btn-sm btn-primary">
                    Select
                </button>
                <button onclick="viewParcelDetails('${parcel.id}')" class="btn btn-sm btn-info">
                    Details
                </button>
            </div>
        </div>
    `;

    layer.bindPopup(popupContent, {
        maxWidth: 300,
        className: 'enhanced-popup'
    });
}

function bindParcelEvents(layer, parcel) {
    layer.on('click', function(e) {
        selectParcel(parcel.id);
        L.DomEvent.stopPropagation(e);
    });

    layer.on('mouseover', function(e) {
        layer.setStyle({
            weight: 2,
            opacity: 1.0,
            fillOpacity: 0.5
        });
    });

    layer.on('mouseout', function(e) {
        if (!selectedParcel || selectedParcel.id !== parcel.id) {
            layer.setStyle(getParcelStyle(parcel));
        }
    });
}

/* ===================================================================
   PARCEL SELECTION AND DETAILS
   =================================================================== */

async function selectParcel(parcelId) {
    try {
        showMapLoading(true);
        
        const response = await fetch(`${apiUrl}property-details/${parcelId}`);
        const data = await response.json();

        if (data.success) {
            selectedParcel = data.parcel;
            displayParcelDetails(data);
            highlightSelectedParcel(parcelId);
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        console.error('Error loading parcel details:', error);
        showErrorMessage('Failed to load property details');
    } finally {
        showMapLoading(false);
    }
}

function displayParcelDetails(data) {
    const { parcel, images, payment_history, parcel_history, nearby_parcels } = data;
    
    // Show property details panel
    document.getElementById('propertyDetails').style.display = 'block';
    document.querySelector('.no-selection').style.display = 'none';

    // Update basic information
    updatePropertyBasicInfo(parcel);
    updatePropertyOwnership(parcel);
    updatePropertyAssessment(parcel);
    updatePropertyImages(images);
    updatePropertyPayments(payment_history);
    updatePropertySpatial(parcel);

    // Show the property details tab
    showPropertyTab('basic');
}

function updatePropertyBasicInfo(parcel) {
    document.getElementById('propertyTitle').textContent = `${parcel.owner_name} - ${parcel.pin}`;
    document.getElementById('propertyPIN').textContent = parcel.pin;
    document.getElementById('propertyTD').textContent = parcel.td_no || 'N/A';
    document.getElementById('propertyTitle').textContent = parcel.title_number || 'N/A';
    document.getElementById('propertyType').textContent = parcel.property_type;
    document.getElementById('propertyLandUse').textContent = parcel.land_use;
    document.getElementById('propertyZoning').textContent = parcel.zoning_classification || 'N/A';
    document.getElementById('propertyArea').textContent = formatArea(parcel.area_sqm);
    document.getElementById('propertyPerimeter').textContent = formatDistance(parcel.perimeter_m);
    document.getElementById('propertyAddress').textContent = parcel.street_address || 'N/A';
    document.getElementById('propertyBarangay').textContent = getBarangayName(parcel.barangay_code);
}

function updatePropertyOwnership(parcel) {
    document.getElementById('ownerName').textContent = parcel.owner_name;
    document.getElementById('ownerType').textContent = parcel.owner_type;
    document.getElementById('ownerContact').textContent = parcel.contact_number || 'N/A';
    document.getElementById('ownerEmail').textContent = parcel.email || 'N/A';
    document.getElementById('ownerTIN').textContent = parcel.tin || 'N/A';
    document.getElementById('ownerAddress').textContent = parcel.owner_address || 'N/A';
}

function updatePropertyAssessment(parcel) {
    document.getElementById('marketValue').textContent = formatCurrency(parcel.market_value);
    document.getElementById('assessedValue').textContent = formatCurrency(parcel.assessed_value);
    document.getElementById('taxAmount').textContent = formatCurrency(parcel.tax_amount);
    document.getElementById('assessmentLevel').textContent = `${parcel.assessment_level}%`;
    
    const paymentStatusElement = document.getElementById('paymentStatus');
    paymentStatusElement.textContent = parcel.payment_status;
    paymentStatusElement.className = `status-badge ${parcel.payment_status}`;
    
    document.getElementById('yearsUnpaid').textContent = parcel.years_unpaid || '0';
    document.getElementById('delinquentAmount').textContent = formatCurrency(parcel.delinquent_amount);
    document.getElementById('lastPaymentDate').textContent = formatDate(parcel.last_payment_date);
}

function updatePropertyImages(images) {
    const container = document.getElementById('propertyImages');
    container.innerHTML = '';

    if (images && images.length > 0) {
        images.forEach(image => {
            const imageElement = createImageElement(image);
            container.appendChild(imageElement);
        });
    } else {
        container.innerHTML = '<p class="no-data">No images available</p>';
    }
}

function updatePropertyPayments(payments) {
    const container = document.getElementById('paymentHistory');
    container.innerHTML = '';

    if (payments && payments.length > 0) {
        payments.forEach(payment => {
            const paymentElement = createPaymentElement(payment);
            container.appendChild(paymentElement);
        });
    } else {
        container.innerHTML = '<p class="no-data">No payment history available</p>';
    }
}

function updatePropertySpatial(parcel) {
    // Calculate centroid
    if (parcel.geometry) {
        const centroid = turf.centroid(parcel.geometry);
        const coords = centroid.geometry.coordinates;
        document.getElementById('propertyCentroid').textContent = `${coords[1].toFixed(6)}, ${coords[0].toFixed(6)}`;
    }
    
    document.getElementById('boundaryNorth').textContent = parcel.boundaries_north || 'N/A';
    document.getElementById('boundarySouth').textContent = parcel.boundaries_south || 'N/A';
    document.getElementById('boundaryEast').textContent = parcel.boundaries_east || 'N/A';
    document.getElementById('boundaryWest').textContent = parcel.boundaries_west || 'N/A';
}

/* ===================================================================
   THEMATIC MAPPING
   =================================================================== */

async function generateThematicMap() {
    const thematicType = document.getElementById('thematicType').value;
    const barangayFilter = document.getElementById('barangayFilter').value;
    
    if (!thematicType) {
        showErrorMessage('Please select a thematic map type');
        return;
    }

    try {
        showMapLoading(true);
        
        const params = new URLSearchParams({
            type: thematicType,
            barangay_code: barangayFilter
        });

        const response = await fetch(`${apiUrl}thematic-map?${params}`);
        const data = await response.json();

        if (data.success) {
            displayThematicMap(data.geojson, thematicType);
            createThematicLegend(thematicType);
            currentThematicType = thematicType;
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        console.error('Error generating thematic map:', error);
        showErrorMessage('Failed to generate thematic map');
    } finally {
        showMapLoading(false);
    }
}

function displayThematicMap(geojson, type) {
    // Clear existing thematic layer
    clearThematicMap();

    // Create new thematic layer
    thematicLayer = L.geoJSON(geojson, {
        style: function(feature) {
            return feature.properties.style || getDefaultThematicStyle();
        },
        onEachFeature: function(feature, layer) {
            bindThematicPopup(layer, feature, type);
        }
    });

    layerGroups.thematic.addLayer(thematicLayer);
    
    if (!map.hasLayer(layerGroups.thematic)) {
        map.addLayer(layerGroups.thematic);
    }
}

function createThematicLegend(type) {
    const legendContainer = document.getElementById('thematicLegend');
    const legendItems = document.getElementById('legendItems');
    
    legendItems.innerHTML = '';
    
    const colors = THEMATIC_COLORS[type];
    if (colors) {
        Object.entries(colors).forEach(([key, color]) => {
            const legendItem = document.createElement('div');
            legendItem.className = 'legend-item';
            legendItem.innerHTML = `
                <div class="legend-color" style="background-color: ${color}"></div>
                <span class="legend-label">${formatLegendLabel(key)}</span>
            `;
            legendItems.appendChild(legendItem);
        });
    }
    
    legendContainer.style.display = 'block';
}

function clearThematicMap() {
    if (thematicLayer) {
        layerGroups.thematic.removeLayer(thematicLayer);
        thematicLayer = null;
    }
    
    document.getElementById('thematicLegend').style.display = 'none';
    currentThematicType = null;
}

/* ===================================================================
   SEARCH FUNCTIONALITY
   =================================================================== */

async function performSearch() {
    const searchTerm = document.getElementById('propertySearch').value.trim();
    const searchType = document.getElementById('searchType').value;
    
    if (!searchTerm) {
        return;
    }

    try {
        showMapLoading(true);
        
        const params = new URLSearchParams({
            q: searchTerm,
            type: searchType
        });

        const response = await fetch(`${apiUrl}search?${params}`);
        const data = await response.json();

        if (data.success) {
            displaySearchResults(data.results);
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        console.error('Error performing search:', error);
        showErrorMessage('Search failed');
    } finally {
        showMapLoading(false);
    }
}

function displaySearchResults(results) {
    const container = document.getElementById('searchResults');
    container.innerHTML = '';
    
    let hasResults = false;
    
    Object.entries(results).forEach(([type, items]) => {
        if (items && items.length > 0) {
            hasResults = true;
            const section = createSearchResultSection(type, items);
            container.appendChild(section);
        }
    });
    
    if (hasResults) {
        container.style.display = 'block';
    } else {
        container.innerHTML = '<div class="no-results">No results found</div>';
        container.style.display = 'block';
    }
}

function createSearchResultSection(type, items) {
    const section = document.createElement('div');
    section.className = 'search-section';
    
    const header = document.createElement('div');
    header.className = 'search-section-header';
    header.textContent = formatSectionTitle(type);
    section.appendChild(header);
    
    items.forEach(item => {
        const resultItem = createSearchResultItem(type, item);
        section.appendChild(resultItem);
    });
    
    return section;
}

/* ===================================================================
   IMAGE UPLOAD FUNCTIONALITY
   =================================================================== */

function uploadPropertyImages() {
    if (!selectedParcel) {
        showErrorMessage('Please select a property first');
        return;
    }
    
    showModal('imageUploadModal');
}

async function submitImageUpload() {
    const form = document.getElementById('imageUploadForm');
    const formData = new FormData(form);
    
    if (!selectedParcel) {
        showErrorMessage('No property selected');
        return;
    }

    try {
        showMapLoading(true);
        
        const response = await fetch(`${apiUrl}upload-property-images/${selectedParcel.id}`, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showSuccessMessage(data.message);
            closeModal('imageUploadModal');
            // Refresh property details
            selectParcel(selectedParcel.id);
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        console.error('Error uploading images:', error);
        showErrorMessage('Failed to upload images');
    } finally {
        showMapLoading(false);
    }
}

/* ===================================================================
   STATISTICAL ANALYSIS
   =================================================================== */

function updateStatisticsDisplay(data) {
    // Overview statistics
    if (data.overall) {
        document.getElementById('totalParcels').textContent = formatNumber(data.overall.total_parcels);
        document.getElementById('totalArea').textContent = formatArea(data.overall.total_area_sqm, 'hectares');
        document.getElementById('totalMarketValue').textContent = formatCurrency(data.overall.total_market_value);
        document.getElementById('totalAssessedValue').textContent = formatCurrency(data.overall.total_assessed_value);
        document.getElementById('averageArea').textContent = formatArea(data.overall.avg_area_sqm);
    }

    // Collection statistics
    if (data.overall) {
        document.getElementById('paidParcels').textContent = formatNumber(data.overall.paid_parcels);
        document.getElementById('delinquentParcels').textContent = formatNumber(data.overall.delinquent_parcels);
        document.getElementById('totalDelinquentAmount').textContent = formatCurrency(data.overall.total_delinquent_amount);
        
        const collectionRate = (data.overall.paid_parcels / data.overall.total_parcels) * 100;
        document.getElementById('collectionPercentage').textContent = `${collectionRate.toFixed(1)}%`;
        updateCollectionProgressCircle(collectionRate);
    }

    // Barangay statistics
    if (data.by_barangay) {
        updateBarangayStatistics(data.by_barangay);
    }
}

function updateBarangayStatistics(barangayStats) {
    const container = document.getElementById('barangayStatsList');
    container.innerHTML = '';
    
    barangayStats.forEach(barangay => {
        const statItem = document.createElement('div');
        statItem.className = 'barangay-stat-item';
        statItem.innerHTML = `
            <div class="barangay-name">${barangay.barangay_name}</div>
            <div class="barangay-stats">
                <span class="stat">Parcels: ${barangay.total_parcels}</span>
                <span class="stat">Rate: ${barangay.payment_rate}%</span>
            </div>
        `;
        container.appendChild(statItem);
    });
}

/* ===================================================================
   SPATIAL ANALYSIS TOOLS
   =================================================================== */

async function findOverlappingParcels() {
    try {
        showMapLoading(true);
        
        const response = await fetch(`${apiUrl}overlapping-parcels`);
        const data = await response.json();

        if (data.success && data.overlaps.length > 0) {
            displayOverlappingParcels(data.overlaps);
            showInfoMessage(`Found ${data.overlaps.length} overlapping parcel pairs`);
        } else {
            showInfoMessage('No overlapping parcels found');
        }
    } catch (error) {
        console.error('Error finding overlapping parcels:', error);
        showErrorMessage('Failed to analyze overlapping parcels');
    } finally {
        showMapLoading(false);
    }
}

function spatialQuery() {
    // Enable drawing mode for spatial query
    showInfoMessage('Draw a polygon on the map to perform spatial query');
    enableDrawMode('polygon');
    currentTool = 'spatial-query';
}

function bufferAnalysis() {
    if (!selectedParcel) {
        showErrorMessage('Please select a property first');
        return;
    }
    
    const distance = prompt('Enter buffer distance in meters:', '100');
    if (distance && !isNaN(distance)) {
        performBufferAnalysis(selectedParcel.id, parseFloat(distance));
    }
}

async function performBufferAnalysis(parcelId, distance) {
    try {
        showMapLoading(true);
        
        const response = await fetch(`${apiUrl}buffer-analysis/${parcelId}?distance=${distance}`);
        const data = await response.json();

        if (data.success) {
            displayBufferResults(data.buffer, data.parcels_within);
            showInfoMessage(`Found ${data.parcels_within.length} parcels within ${distance}m buffer`);
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        console.error('Error performing buffer analysis:', error);
        showErrorMessage('Buffer analysis failed');
    } finally {
        showMapLoading(false);
    }
}

/* ===================================================================
   UTILITY FUNCTIONS
   =================================================================== */

function formatCurrency(amount) {
    if (!amount || isNaN(amount)) return '₱0';
    return '₱' + Number(amount).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function formatArea(area, unit = 'sqm') {
    if (!area || isNaN(area)) return '0 sq.m';
    
    if (unit === 'hectares') {
        const hectares = area / 10000;
        return hectares.toFixed(2) + ' ha';
    }
    
    return Number(area).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' sq.m';
}

function formatDistance(distance) {
    if (!distance || isNaN(distance)) return '0 m';
    
    if (distance >= 1000) {
        return (distance / 1000).toFixed(2) + ' km';
    }
    
    return distance.toFixed(2) + ' m';
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    
    const date = new Date(dateString);
    return date.toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function formatNumber(number) {
    if (!number || isNaN(number)) return '0';
    return Number(number).toLocaleString('en-PH');
}

function getBarangayName(code) {
    // Implementation to get barangay name from code
    // This would typically use a lookup table or API call
    return code; // Placeholder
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

/* ===================================================================
   UI HELPER FUNCTIONS
   =================================================================== */

function showPropertyTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab content
    document.getElementById(`tab-${tabName}`).style.display = 'block';
    
    // Add active class to selected tab button
    document.querySelector(`[onclick="showPropertyTab('${tabName}')"]`).classList.add('active');
}

function showStatsTab(tabName) {
    // Similar implementation for statistics tabs
    document.querySelectorAll('#stats-overview, #stats-collection, #stats-barangay, #stats-trends').forEach(tab => {
        tab.style.display = 'none';
    });
    
    document.getElementById(`stats-${tabName}`).style.display = 'block';
    
    // Update tab buttons
    document.querySelectorAll('.stats-tabs .tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[onclick="showStatsTab('${tabName}')"]`).classList.add('active');
}

function showModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function showLoadingScreen() {
    document.getElementById('loadingScreen').style.display = 'flex';
}

function hideLoadingScreen() {
    document.getElementById('loadingScreen').style.display = 'none';
}

function showMapLoading(show) {
    document.getElementById('mapLoading').style.display = show ? 'flex' : 'none';
}

function showErrorMessage(message) {
    // Implementation for error notifications
    console.error(message);
    alert('Error: ' + message); // Placeholder - should use a proper notification system
}

function showSuccessMessage(message) {
    // Implementation for success notifications
    console.log('Success:', message);
    alert('Success: ' + message); // Placeholder - should use a proper notification system
}

function showInfoMessage(message) {
    // Implementation for info notifications
    console.info(message);
    alert('Info: ' + message); // Placeholder - should use a proper notification system
}

/* ===================================================================
   EVENT HANDLERS
   =================================================================== */

function onMapClick(e) {
    // Handle map click events
    if (currentTool === 'spatial-query') {
        // Handle spatial query click
    }
}

function onMapMoveEnd(e) {
    // Reload parcels when map bounds change significantly
    const currentZoom = map.getZoom();
    if (currentZoom >= 15) { // Only reload at detailed zoom levels
        debounce(loadParcels, 500)();
    }
}

function onSearchInput(e) {
    const value = e.target.value.trim();
    if (value.length >= 3) {
        performSearch();
    } else if (value.length === 0) {
        document.getElementById('searchResults').style.display = 'none';
    }
}

function onShapeCreated(e) {
    const layer = e.layer;
    drawnItems.addLayer(layer);
    
    if (currentTool === 'spatial-query') {
        performSpatialQuery(layer);
    }
}

function onShapeEdited(e) {
    // Handle shape editing
    console.log('Shape edited:', e);
}

function onShapeDeleted(e) {
    // Handle shape deletion
    console.log('Shape deleted:', e);
}

function updateCoordinateDisplay(e) {
    const lat = e.latlng.lat.toFixed(6);
    const lng = e.latlng.lng.toFixed(6);
    document.getElementById('coordinateDisplay').textContent = `Lat: ${lat}, Lng: ${lng}`;
    document.getElementById('mapCoordinates').textContent = `${lat}°N, ${lng}°E`;
}

function updateScale() {
    // Update scale display based on current zoom level
    const zoom = map.getZoom();
    const scale = Math.round(591657527.591555 / Math.pow(2, zoom));
    document.querySelector('.scale-text').textContent = `1:${scale.toLocaleString()}`;
}

/* ===================================================================
   INITIALIZATION CALL
   =================================================================== */

/* ===================================================================
   MISSING UTILITY FUNCTIONS
   =================================================================== */

// Add missing utility functions that are called but not defined
function updateParcelCount(count) {
    const element = document.getElementById('totalParcels');
    if (element) {
        element.textContent = formatNumber(count);
    }
}

function updateMapAttribution(layerName) {
    // Update map attribution based on selected layer
    console.log('Map layer changed to:', layerName);
}

function initializeTabs() {
    // Initialize tab functionality - basic implementation
    console.log('Tabs initialized');
}

function initializeDropdowns() {
    // Initialize dropdown functionality
    console.log('Dropdowns initialized');
}

function initializeModals() {
    // Initialize modal functionality
    console.log('Modals initialized');
}

function loadBarangayOptions() {
    // Load barangay options for dropdowns
    const barangaySelects = document.querySelectorAll('#barangayFilter, #exportBarangay');
    const barangays = [
        { code: '001', name: 'Antipolo' },
        { code: '002', name: 'Cristo Rey' },
        { code: '003', name: 'Del Rosario' },
        // Add more barangays as needed
    ];
    
    barangaySelects.forEach(select => {
        if (select) {
            barangays.forEach(barangay => {
                const option = document.createElement('option');
                option.value = barangay.code;
                option.textContent = barangay.name;
                select.appendChild(option);
            });
        }
    });
}

function loadUserPreferences() {
    // Load user preferences from localStorage or server
    console.log('User preferences loaded');
}

function toggleParcelLayer() {
    // Toggle parcel layer visibility
    const checked = document.getElementById('propertyBoundaries').checked;
    if (layerGroups.parcels) {
        if (checked) {
            map.addLayer(layerGroups.parcels);
        } else {
            map.removeLayer(layerGroups.parcels);
        }
    }
}

function toggleBarangayBoundaries() {
    // Toggle barangay boundaries visibility
    const checked = document.getElementById('barangayBoundaries').checked;
    if (layerGroups.boundaries) {
        if (checked) {
            map.addLayer(layerGroups.boundaries);
        } else {
            map.removeLayer(layerGroups.boundaries);
        }
    }
}

function togglePropertyLabels() {
    // Toggle property labels visibility
    const checked = document.getElementById('propertyLabels').checked;
    if (layerGroups.labels) {
        if (checked) {
            map.addLayer(layerGroups.labels);
        } else {
            map.removeLayer(layerGroups.labels);
        }
    }
}

function changeBaseMap(mapType) {
    // Change base map
    Object.values(baseMaps).forEach(layer => {
        if (map.hasLayer(layer)) {
            map.removeLayer(layer);
        }
    });
    
    if (baseMaps[mapType]) {
        baseMaps[mapType].addTo(map);
    }
}

function updateThematicOptions() {
    // Update thematic mapping options based on selected type
    const type = document.getElementById('thematicType').value;
    const valueRangeGroup = document.getElementById('valueRangeGroup');
    
    if (type === 'assessed_value' || type === 'market_value') {
        if (valueRangeGroup) {
            valueRangeGroup.style.display = 'block';
        }
    } else {
        if (valueRangeGroup) {
            valueRangeGroup.style.display = 'none';
        }
    }
}

function onFilterChange() {
    // Handle filter changes
    console.log('Filters changed');
}

// Initialize when DOM is ready - but only once
let initialized = false;
document.addEventListener('DOMContentLoaded', function() {
    if (!initialized) {
        console.log('DOM ready, initializing Enhanced Tax Mapping System...');
        initialized = true;
        initializeEnhancedTaxMapping();
    }
}); 