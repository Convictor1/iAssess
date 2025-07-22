/* ===================================================================
   TAX MAPPING SYSTEM - MAIN JAVASCRIPT
   =================================================================== */

// Global Variables
let map;
let drawnItems;
let drawControl;
let currentTool = null;
let selectedProperty = null;
let measureControl;
let currentMeasurement = null;

// Iriga City Configuration
const IRIGA_CONFIG = {
    center: [13.4234, 123.4567], // Iriga City center coordinates
    zoom: 13,
    maxZoom: 20,
    minZoom: 10,
    bounds: [
        [13.3500, 123.3800], // Southwest
        [13.4900, 123.5300]  // Northeast
    ]
};

// Administrative Boundaries Data (based on the district map)
const IRIGA_DISTRICTS = {
    'district_01': {
        name: 'District 01 (Maharlika Highway Unit)',
        code: '01',
        area: '2,088.2042 HAS',
        barangays: ['026', '021', '019', '004', '017', '022', '018', '014'],
        color: '#e74c3c',
        description: 'Maharlika Highway Unit covering the northern section'
    },
    'district_02': {
        name: 'District 02 (Buhi Road Unit)', 
        code: '02',
        area: '3,291.7761 HAS',
        barangays: ['020', '035', '031', '013', '003', '007', '005'],
        color: '#3498db',
        description: 'Buhi Road Unit covering the central section'
    },
    'district_03': {
        name: 'District 03 (River Unit)',
        code: '03', 
        area: '2,999.1578 HAS',
        barangays: ['030', '012', '028', '008', '016', '006', '036'],
        color: '#2ecc71',
        description: 'River Unit covering the southern section'
    },
    'district_04': {
        name: 'District 04 (Mountain Unit)',
        code: '04',
        area: '8,450.1859 HAS',
        barangays: ['010', '034', '015', '033', '023', '029', '027', '025', '002', '024', '011', '009', '001', '032'],
        color: '#9b59b6',
        description: 'Mountain Unit covering the largest area'
    }
};

const IRIGA_BARANGAYS = {
    '001': { name: 'Antipolo', district: '04' },
    '002': { name: 'Cristo Rey', district: '04' },
    '003': { name: 'Del Rosario', district: '02' },
    '004': { name: 'Francia', district: '01' },
    '005': { name: 'La Anunciacion', district: '02' },
    '006': { name: 'La Medalla', district: '03' },
    '007': { name: 'La Purisima', district: '02' },
    '008': { name: 'La Trinidad', district: '03' },
    '009': { name: 'Niño Jesus', district: '04' },
    '010': { name: 'Perpetual Help', district: '04' },
    '011': { name: 'Sagrada', district: '04' },
    '012': { name: 'Salvacion', district: '03' },
    '013': { name: 'Santiago', district: '02' },
    '014': { name: 'San Agustin', district: '01' },
    '015': { name: 'San Andres', district: '04' },
    '016': { name: 'San Antonio', district: '03' },
    '017': { name: 'San Francisco', district: '01' },
    '018': { name: 'San Isidro', district: '01' },
    '019': { name: 'San Jose', district: '01' },
    '020': { name: 'San Juan', district: '02' },
    '021': { name: 'San Miguel', district: '01' },
    '022': { name: 'San Nicolas', district: '01' },
    '023': { name: 'San Pedro', district: '04' },
    '024': { name: 'San Ramon', district: '04' },
    '025': { name: 'San Rafael', district: '04' },
    '026': { name: 'San Roque', district: '01' },
    '027': { name: 'San Vicente Norte', district: '04' },
    '028': { name: 'San Vicente Sur', district: '03' },
    '029': { name: 'Sta. Cruz Norte', district: '04' },
    '030': { name: 'Sta. Cruz Sur', district: '03' },
    '031': { name: 'Sta. Elena', district: '02' },
    '032': { name: 'Sta. Isabel', district: '04' },
    '033': { name: 'Sta. Maria', district: '04' },
    '034': { name: 'Sta. Teresita', district: '04' },
    '035': { name: 'Sto. Domingo', district: '02' },
    '036': { name: 'Sto. Niño', district: '03' }
};

// Layer Groups
let layerGroups = {
    districts: null,
    barangays: null,
    properties: null,
    roads: null,
    buildings: null,
    measurements: null
};

// Base Maps
const baseMaps = {
    'Streets': null,
    'Satellite': null,
    'Terrain': null
};

// Initialize Tax Mapping System
function initializeTaxMapping() {
    console.log('Initializing Tax Mapping System for Iriga City...');
    
    // Hide loading screen after delay
    setTimeout(() => {
        document.getElementById('loadingScreen').style.opacity = '0';
        setTimeout(() => {
            document.getElementById('loadingScreen').style.display = 'none';
        }, 500);
    }, 2000);

    // Initialize map
    initializeMap();
    
    // Initialize controls
    initializeDrawControls();
    initializeMeasureControls();
    initializeLayerControls();
    
    // Load data
    loadIrigaData();
    
    // Initialize event listeners
    initializeEventListeners();
    
    // Load user preferences
    loadUserPreferences();
    
    console.log('Tax Mapping System initialized successfully');
}

// Initialize Leaflet Map
function initializeMap() {
    // Create map instance
    map = L.map('map', {
        center: IRIGA_CONFIG.center,
        zoom: IRIGA_CONFIG.zoom,
        maxZoom: IRIGA_CONFIG.maxZoom,
        minZoom: IRIGA_CONFIG.minZoom,
        maxBounds: IRIGA_CONFIG.bounds,
        zoomControl: false,
        attributionControl: true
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

    // Set default base map
    baseMaps['Streets'].addTo(map);

    // Initialize layer groups
    layerGroups.districts = L.layerGroup().addTo(map);
    layerGroups.barangays = L.layerGroup().addTo(map);
    layerGroups.properties = L.layerGroup().addTo(map);
    layerGroups.roads = L.layerGroup();
    layerGroups.buildings = L.layerGroup();
    layerGroups.measurements = L.layerGroup().addTo(map);

    // Drawn items layer
    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    // Map event listeners
    map.on('mousemove', updateCoordinateDisplay);
    map.on('click', onMapClick);
    map.on('zoomend', updateScale);
    
    console.log('Map initialized with Iriga City configuration');
}

// Initialize Drawing Controls
function initializeDrawControls() {
    drawControl = new L.Control.Draw({
        draw: {
            polygon: {
                allowIntersection: false,
                showArea: true,
                shapeOptions: {
                    color: '#2563eb',
                    fillOpacity: 0.2
                }
            },
            polyline: {
                shapeOptions: {
                    color: '#dc2626',
                    weight: 3
                }
            },
            rectangle: {
                showArea: true,
                shapeOptions: {
                    color: '#059669',
                    fillOpacity: 0.2
                }
            },
            circle: {
                showArea: true,
                shapeOptions: {
                    color: '#7c3aed',
                    fillOpacity: 0.2
                }
            },
            marker: {
                icon: new L.Icon({
                    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41]
                })
            },
            circlemarker: false
        },
        edit: {
            featureGroup: drawnItems,
            remove: true
        }
    });

    map.addControl(drawControl);

    // Drawing event listeners
    map.on(L.Draw.Event.CREATED, onDrawCreated);
    map.on(L.Draw.Event.EDITED, onDrawEdited);
    map.on(L.Draw.Event.DELETED, onDrawDeleted);
}

// Initialize Measurement Controls
function initializeMeasureControls() {
    // Using Leaflet Measure Path plugin
    if (typeof L.Polyline.Measure !== 'undefined') {
        L.Polyline.Measure.options.showOnHover = true;
        L.Polyline.Measure.options.showTotalDistance = true;
    }
}

// Initialize Layer Controls
function initializeLayerControls() {
    // Add layer control
    const overlayMaps = {
        "District Boundaries": layerGroups.districts,
        "Barangay Boundaries": layerGroups.barangays,
        "Property Boundaries": layerGroups.properties,
        "Road Network": layerGroups.roads,
        "Building Footprints": layerGroups.buildings,
        "Measurements": layerGroups.measurements
    };

    L.control.layers(baseMaps, overlayMaps, {
        position: 'topright',
        collapsed: true
    }).addTo(map);
}

// Load Iriga City Data
function loadIrigaData() {
    console.log('Loading Iriga City administrative data...');
    
    // Load district boundaries
    loadDistrictBoundaries();
    
    // Load barangay boundaries  
    loadBarangayBoundaries();
    
    // Load existing properties
    loadProperties();
    
    // Update statistics
    updateStatistics();
}

// Load District Boundaries
function loadDistrictBoundaries() {
    // This would typically load from a GeoJSON file or API
    // For now, we'll create sample district polygons
    
    Object.keys(IRIGA_DISTRICTS).forEach(districtId => {
        const district = IRIGA_DISTRICTS[districtId];
        
        // Create sample polygon (in real implementation, load from GeoJSON)
        const bounds = getSampleDistrictBounds(districtId);
        const polygon = L.polygon(bounds, {
            color: district.color,
            weight: 3,
            opacity: 0.8,
            fillOpacity: 0.1,
            dashArray: '10, 10'
        });
        
        polygon.bindPopup(`
            <div class="district-popup">
                <h4>${district.name}</h4>
                <p><strong>Code:</strong> ${district.code}</p>
                <p><strong>Area:</strong> ${district.area}</p>
                <p><strong>Barangays:</strong> ${district.barangays.length}</p>
                <p>${district.description}</p>
                <div class="popup-actions">
                    <button onclick="viewDistrictDetails('${districtId}')" class="btn btn-sm btn-primary">View Details</button>
                    <button onclick="editDistrictBoundary('${districtId}')" class="btn btn-sm btn-secondary">Edit Boundary</button>
                </div>
            </div>
        `);
        
        polygon.on('click', () => selectDistrict(districtId));
        
        layerGroups.districts.addLayer(polygon);
    });
}

// Load Barangay Boundaries
function loadBarangayBoundaries() {
    Object.keys(IRIGA_BARANGAYS).forEach(barangayCode => {
        const barangay = IRIGA_BARANGAYS[barangayCode];
        const district = IRIGA_DISTRICTS[`district_0${barangay.district}`];
        
        // Create sample polygon
        const bounds = getSampleBarangayBounds(barangayCode);
        const polygon = L.polygon(bounds, {
            color: district.color,
            weight: 2,
            opacity: 0.6,
            fillOpacity: 0.05,
            dashArray: '5, 5'
        });
        
        polygon.bindPopup(`
            <div class="barangay-popup">
                <h4>Barangay ${barangay.name}</h4>
                <p><strong>Code:</strong> ${barangayCode}</p>
                <p><strong>District:</strong> ${district.name}</p>
                <div class="popup-actions">
                    <button onclick="viewBarangayDetails('${barangayCode}')" class="btn btn-sm btn-primary">View Details</button>
                    <button onclick="editBarangayBoundary('${barangayCode}')" class="btn btn-sm btn-secondary">Edit Boundary</button>
                </div>
            </div>
        `);
        
        polygon.on('click', () => selectBarangay(barangayCode));
        
        layerGroups.barangays.addLayer(polygon);
    });
}

// Load Properties
function loadProperties() {
    // Load properties from backend API
    fetch(`${baseUrl}api/tax-mapping/properties`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.properties) {
            data.properties.forEach(property => {
                addPropertyToMap(property);
            });
        }
    })
    .catch(error => {
        console.error('Error loading properties:', error);
        // Load sample properties for demo
        loadSampleProperties();
    });
}

// Load Sample Properties (for demo)
function loadSampleProperties() {
    const sampleProperties = [
        {
            id: 1,
            tax_declaration_no: 'TD-2024-001',
            owner_name: 'Juan Dela Cruz',
            property_type: 'Residential',
            area: 500,
            assessed_value: 150000,
            barangay: '017',
            coordinates: [[13.4250, 123.4580], [13.4252, 123.4580], [13.4252, 123.4585], [13.4250, 123.4585]]
        },
        {
            id: 2,
            tax_declaration_no: 'TD-2024-002', 
            owner_name: 'Maria Santos',
            property_type: 'Commercial',
            area: 800,
            assessed_value: 400000,
            barangay: '004',
            coordinates: [[13.4280, 123.4600], [13.4285, 123.4600], [13.4285, 123.4610], [13.4280, 123.4610]]
        }
    ];
    
    sampleProperties.forEach(property => {
        addPropertyToMap(property);
    });
}

// Add Property to Map
function addPropertyToMap(property) {
    const polygon = L.polygon(property.coordinates, {
        color: getPropertyColor(property.property_type),
        weight: 2,
        opacity: 0.8,
        fillOpacity: 0.3
    });
    
    polygon.bindPopup(`
        <div class="property-popup">
            <h4>Property ${property.tax_declaration_no}</h4>
            <p><strong>Owner:</strong> ${property.owner_name}</p>
            <p><strong>Type:</strong> ${property.property_type}</p>
            <p><strong>Area:</strong> ${property.area} sq.m</p>
            <p><strong>Assessed Value:</strong> ₱${property.assessed_value.toLocaleString()}</p>
            <p><strong>Barangay:</strong> ${IRIGA_BARANGAYS[property.barangay]?.name || property.barangay}</p>
            <div class="popup-actions">
                <button onclick="viewPropertyDetails(${property.id})" class="btn btn-sm btn-primary">View Details</button>
                <button onclick="editProperty(${property.id})" class="btn btn-sm btn-secondary">Edit</button>
            </div>
        </div>
    `);
    
    polygon.on('click', () => selectProperty(property));
    
    layerGroups.properties.addLayer(polygon);
}

// Get Property Color by Type
function getPropertyColor(type) {
    const colors = {
        'Residential': '#059669',
        'Commercial': '#dc2626', 
        'Industrial': '#7c3aed',
        'Agricultural': '#65a30d',
        'Institutional': '#0891b2'
    };
    return colors[type] || '#6b7280';
}

// Event Listeners
function initializeEventListeners() {
    // Base map change
    document.querySelectorAll('input[name="basemap"]').forEach(radio => {
        radio.addEventListener('change', changeBaseMap);
    });
    
    // Layer toggles
    document.getElementById('propertyBoundaries').addEventListener('change', togglePropertyBoundaries);
    document.getElementById('taxDeclarations').addEventListener('change', toggleTaxDeclarations);
    document.getElementById('buildingFootprints').addEventListener('change', toggleBuildingFootprints);
    document.getElementById('roadNetwork').addEventListener('change', toggleRoadNetwork);
    document.getElementById('barangayBoundaries').addEventListener('change', toggleBarangayBoundaries);
    document.getElementById('zoning').addEventListener('change', toggleZoning);
    
    // Tool buttons
    document.getElementById('drawParcel').addEventListener('click', () => enableDrawMode('polygon'));
    document.getElementById('drawPoint').addEventListener('click', () => enableDrawMode('marker'));
    document.getElementById('drawLine').addEventListener('click', () => enableDrawMode('polyline'));
    document.getElementById('measureDistance').addEventListener('click', () => enableMeasureMode('distance'));
    document.getElementById('measureArea').addEventListener('click', () => enableMeasureMode('area'));
    document.getElementById('editShape').addEventListener('click', enableEditMode);
    document.getElementById('deleteShape').addEventListener('click', enableDeleteMode);
    
    // Search functionality
    document.getElementById('propertySearch').addEventListener('keyup', handleSearch);
    
    // Panel toggles
    document.querySelectorAll('.panel-toggle').forEach(btn => {
        btn.addEventListener('click', function() {
            const panel = this.closest('.sidebar-panel');
            togglePanel(panel.querySelector('.panel-content'));
        });
    });
}

// Drawing Event Handlers
function onDrawCreated(e) {
    const layer = e.layer;
    const type = e.layerType;
    
    drawnItems.addLayer(layer);
    
    // Add popup for identification
    layer.bindPopup(`
        <div class="draw-popup">
            <h4>New ${type.charAt(0).toUpperCase() + type.slice(1)}</h4>
            <p>Click to add property information</p>
            <button onclick="addPropertyInfo(this)" class="btn btn-sm btn-primary">Add Property Info</button>
            <button onclick="registerBoundary(this, '${type}')" class="btn btn-sm btn-secondary">Register Boundary</button>
        </div>
    `);
    
    // Calculate area if polygon
    if (type === 'polygon') {
        const area = turf.area(layer.toGeoJSON());
        console.log(`Polygon area: ${area.toFixed(2)} sq.m`);
    }
    
    // Calculate length if polyline
    if (type === 'polyline') {
        const length = turf.length(layer.toGeoJSON(), {units: 'meters'});
        console.log(`Polyline length: ${length.toFixed(2)} meters`);
    }
}

function onDrawEdited(e) {
    const layers = e.layers;
    layers.eachLayer(layer => {
        console.log('Edited layer:', layer);
        // Update property information if needed
    });
}

function onDrawDeleted(e) {
    const layers = e.layers;
    layers.eachLayer(layer => {
        console.log('Deleted layer:', layer);
        // Remove from database if saved
    });
}

// Map Event Handlers
function onMapClick(e) {
    const latlng = e.latlng;
    updateCoordinateDisplay(e);
    
    // Check if clicking on a property
    const clickedProperties = [];
    layerGroups.properties.eachLayer(layer => {
        if (layer.getBounds && layer.getBounds().contains(latlng)) {
            clickedProperties.push(layer);
        }
    });
    
    if (clickedProperties.length > 0) {
        // Property clicked
        clickedProperties[0].openPopup();
    }
}

function updateCoordinateDisplay(e) {
    const lat = e.latlng.lat.toFixed(6);
    const lng = e.latlng.lng.toFixed(6);
    
    document.getElementById('coordinateDisplay').textContent = `Lat: ${lat}, Lng: ${lng}`;
    document.getElementById('mapCoordinates').textContent = `${lat}°N, ${lng}°E`;
}

function updateScale() {
    // Update scale control based on zoom level
    const zoom = map.getZoom();
    const scale = getScaleFromZoom(zoom);
    document.querySelector('.scale-text').textContent = `1:${scale.toLocaleString()}`;
}

function getScaleFromZoom(zoom) {
    // Approximate scale calculation
    const earthCircumference = 40075016.686; // meters
    const resolution = earthCircumference * Math.cos(IRIGA_CONFIG.center[0] * Math.PI / 180) / Math.pow(2, zoom + 8);
    return Math.round(resolution * 96 / 0.0254); // Convert to scale denominator
}

// Tool Functions
function enableDrawMode(type) {
    disableAllTools();
    currentTool = type;
    
    // Update UI
    document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(`draw${type.charAt(0).toUpperCase() + type.slice(1)}`).classList.add('active');
    
    // Enable draw tool
    switch(type) {
        case 'polygon':
            new L.Draw.Polygon(map, drawControl.options.draw.polygon).enable();
            break;
        case 'marker':
            new L.Draw.Marker(map, drawControl.options.draw.marker).enable();
            break;
        case 'polyline':
            new L.Draw.Polyline(map, drawControl.options.draw.polyline).enable();
            break;
    }
}

function enableMeasureMode(type) {
    disableAllTools();
    currentTool = `measure_${type}`;
    
    // Update UI
    document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(`measure${type.charAt(0).toUpperCase() + type.slice(1)}`).classList.add('active');
    
    // Enable measurement
    if (type === 'distance') {
        new L.Draw.Polyline(map, {
            shapeOptions: {
                color: '#f59e0b',
                weight: 3,
                dashArray: '10, 10'
            }
        }).enable();
    } else if (type === 'area') {
        new L.Draw.Polygon(map, {
            shapeOptions: {
                color: '#f59e0b',
                weight: 3,
                fillOpacity: 0.1,
                dashArray: '10, 10'
            }
        }).enable();
    }
}

function enableEditMode() {
    disableAllTools();
    currentTool = 'edit';
    
    document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById('editShape').classList.add('active');
    
    new L.EditToolbar.Edit(map, {
        featureGroup: drawnItems
    }).enable();
}

function enableDeleteMode() {
    disableAllTools();
    currentTool = 'delete';
    
    document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById('deleteShape').classList.add('active');
    
    new L.EditToolbar.Delete(map, {
        featureGroup: drawnItems
    }).enable();
}

function disableAllTools() {
    // Disable any active drawing tools
    map.off('draw:created draw:edited draw:deleted');
    currentTool = null;
}

function clearAllShapes() {
    drawnItems.clearLayers();
    layerGroups.measurements.clearLayers();
}

// Layer Control Functions
function changeBaseMap(e) {
    const selectedMap = e.target.value;
    
    // Remove current base layer
    Object.values(baseMaps).forEach(layer => {
        if (layer && map.hasLayer(layer)) {
            map.removeLayer(layer);
        }
    });
    
    // Add selected base layer
    if (baseMaps[selectedMap]) {
        baseMaps[selectedMap].addTo(map);
    }
}

function togglePropertyBoundaries(e) {
    if (e.target.checked) {
        map.addLayer(layerGroups.properties);
    } else {
        map.removeLayer(layerGroups.properties);
    }
}

function toggleTaxDeclarations(e) {
    // Toggle tax declaration labels/markers
}

function toggleBuildingFootprints(e) {
    if (e.target.checked) {
        map.addLayer(layerGroups.buildings);
    } else {
        map.removeLayer(layerGroups.buildings);
    }
}

function toggleRoadNetwork(e) {
    if (e.target.checked) {
        map.addLayer(layerGroups.roads);
    } else {
        map.removeLayer(layerGroups.roads);
    }
}

function toggleBarangayBoundaries(e) {
    if (e.target.checked) {
        map.addLayer(layerGroups.barangays);
    } else {
        map.removeLayer(layerGroups.barangays);
    }
}

function toggleZoning(e) {
    // Toggle zoning layer
}

// Search Functions
function handleSearch(e) {
    const query = e.target.value.toLowerCase();
    
    if (query.length < 3) {
        hideSearchResults();
        return;
    }
    
    // Search properties, barangays, etc.
    searchProperties(query);
}

function searchProperty() {
    const query = document.getElementById('propertySearch').value;
    handleSearch({ target: { value: query } });
}

function searchProperties(query) {
    // This would typically query the backend
    // For now, search in loaded data
    
    const results = [];
    
    // Search in properties
    layerGroups.properties.eachLayer(layer => {
        const popup = layer.getPopup();
        if (popup && popup.getContent().toLowerCase().includes(query)) {
            results.push({
                type: 'property',
                layer: layer,
                title: 'Property Match',
                description: 'Property found'
            });
        }
    });
    
    // Search in barangays
    Object.keys(IRIGA_BARANGAYS).forEach(code => {
        const barangay = IRIGA_BARANGAYS[code];
        if (barangay.name.toLowerCase().includes(query) || code.includes(query)) {
            results.push({
                type: 'barangay',
                code: code,
                title: `Barangay ${barangay.name}`,
                description: `Code: ${code}`
            });
        }
    });
    
    displaySearchResults(results);
}

function displaySearchResults(results) {
    const container = document.getElementById('searchResults');
    
    if (results.length === 0) {
        hideSearchResults();
        return;
    }
    
    container.innerHTML = results.map(result => `
        <div class="search-result-item" onclick="selectSearchResult('${result.type}', '${result.code || result.layer._leaflet_id}')">
            <div class="result-title">${result.title}</div>
            <div class="result-description">${result.description}</div>
        </div>
    `).join('');
    
    container.style.display = 'block';
}

function hideSearchResults() {
    document.getElementById('searchResults').style.display = 'none';
}

function selectSearchResult(type, id) {
    hideSearchResults();
    
    if (type === 'barangay') {
        selectBarangay(id);
    } else if (type === 'property') {
        // Find and select property layer
        layerGroups.properties.eachLayer(layer => {
            if (layer._leaflet_id == id) {
                map.setView(layer.getBounds().getCenter(), 17);
                layer.openPopup();
            }
        });
    }
}

// Property Management Functions
function selectProperty(property) {
    selectedProperty = property;
    displayPropertyInfo(property);
}

function displayPropertyInfo(property) {
    const container = document.getElementById('propertyInfo');
    
    container.innerHTML = `
        <div class="property-details">
            <h4>${property.tax_declaration_no}</h4>
            
            <div class="detail-group">
                <label>Owner:</label>
                <span>${property.owner_name}</span>
            </div>
            
            <div class="detail-group">
                <label>Property Type:</label>
                <span>${property.property_type}</span>
            </div>
            
            <div class="detail-group">
                <label>Area:</label>
                <span>${property.area} sq.m</span>
            </div>
            
            <div class="detail-group">
                <label>Assessed Value:</label>
                <span>₱${property.assessed_value.toLocaleString()}</span>
            </div>
            
            <div class="detail-group">
                <label>Barangay:</label>
                <span>${IRIGA_BARANGAYS[property.barangay]?.name || property.barangay}</span>
            </div>
            
            <div class="property-actions">
                <button onclick="editProperty(${property.id})" class="btn btn-sm btn-primary">Edit Property</button>
                <button onclick="viewPropertyHistory(${property.id})" class="btn btn-sm btn-secondary">View History</button>
                <button onclick="generatePropertyReport(${property.id})" class="btn btn-sm btn-success">Generate Report</button>
            </div>
        </div>
    `;
}

// Administrative Functions
function selectDistrict(districtId) {
    const district = IRIGA_DISTRICTS[districtId];
    console.log('Selected district:', district);
    
    // Highlight district
    // Zoom to district bounds
    // Update info panel
}

function selectBarangay(barangayCode) {
    const barangay = IRIGA_BARANGAYS[barangayCode];
    console.log('Selected barangay:', barangay);
    
    // Find barangay layer and zoom to it
    layerGroups.barangays.eachLayer(layer => {
        const popup = layer.getPopup();
        if (popup && popup.getContent().includes(barangayCode)) {
            map.setView(layer.getBounds().getCenter(), 15);
            layer.openPopup();
        }
    });
}

// Boundary Registration Functions
function registerBoundary(button, type) {
    const popup = button.closest('.draw-popup');
    
    // Get the layer from the popup
    const layer = popup._source;
    
    openModal('boundaryRegistrationModal');
    
    // Populate modal with boundary info
    document.getElementById('boundaryType').value = type;
    document.getElementById('boundaryCoordinates').value = JSON.stringify(layer.getLatLngs());
}

function addPropertyInfo(button) {
    openModal('propertyModal');
    
    // Pre-populate with drawn boundary coordinates
    const popup = button.closest('.draw-popup');
    const layer = popup._source;
    
    if (layer.getLatLngs) {
        document.getElementById('propertyCoordinates').value = JSON.stringify(layer.getLatLngs());
    }
}

// Map Control Functions
function zoomIn() {
    map.zoomIn();
}

function zoomOut() {
    map.zoomOut();
}

function fitBounds() {
    const bounds = L.latLngBounds(IRIGA_CONFIG.bounds);
    map.fitBounds(bounds);
}

function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            map.setView([lat, lng], 16);
            
            L.marker([lat, lng])
                .addTo(map)
                .bindPopup('Your current location')
                .openPopup();
        });
    }
}

function goToIrigaCenter() {
    map.setView(IRIGA_CONFIG.center, IRIGA_CONFIG.zoom);
}

function toggle3D() {
    // Toggle 3D view (would require additional plugin)
    console.log('3D view toggle');
}

function toggleFullscreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
    } else {
        document.exitFullscreen();
    }
}

// Panel Functions
function togglePanel(panelId) {
    const panel = typeof panelId === 'string' ? 
        document.querySelector(`#${panelId}`) : 
        panelId;
    
    if (panel.style.display === 'none') {
        panel.style.display = 'block';
        panel.previousElementSibling.querySelector('.panel-toggle i').className = 'fas fa-chevron-up';
    } else {
        panel.style.display = 'none';
        panel.previousElementSibling.querySelector('.panel-toggle i').className = 'fas fa-chevron-down';
    }
}

// Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.add('show');
    modal.style.display = 'flex';
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.remove('show');
    modal.style.display = 'none';
}

// Export Functions
function exportMap() {
    openModal('exportModal');
}

function processExport() {
    const format = document.querySelector('input[name="exportFormat"]:checked').value;
    const includeDetails = document.getElementById('includeDetails').checked;
    const includeAssessments = document.getElementById('includeAssessments').checked;
    const includeImages = document.getElementById('includeImages').checked;
    
    console.log('Exporting map:', {
        format,
        includeDetails,
        includeAssessments,
        includeImages
    });
    
    // Process export based on format
    switch(format) {
        case 'pdf':
            exportToPDF();
            break;
        case 'geojson':
            exportToGeoJSON();
            break;
        case 'excel':
            exportToExcel();
            break;
        case 'image':
            exportToImage();
            break;
    }
    
    closeModal('exportModal');
}

function exportToPDF() {
    // Export map as PDF
    console.log('Exporting to PDF...');
}

function exportToGeoJSON() {
    const features = [];
    
    // Collect all drawn items
    drawnItems.eachLayer(layer => {
        features.push(layer.toGeoJSON());
    });
    
    // Collect property boundaries
    layerGroups.properties.eachLayer(layer => {
        features.push(layer.toGeoJSON());
    });
    
    const geojson = {
        type: 'FeatureCollection',
        features: features
    };
    
    // Download GeoJSON file
    const blob = new Blob([JSON.stringify(geojson, null, 2)], {type: 'application/json'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `iriga-tax-map-${new Date().toISOString().split('T')[0]}.geojson`;
    a.click();
    URL.revokeObjectURL(url);
}

function exportToExcel() {
    // Export property data to Excel
    console.log('Exporting to Excel...');
}

function exportToImage() {
    // Export map as image
    html2canvas(document.getElementById('map')).then(canvas => {
        const link = document.createElement('a');
        link.download = `iriga-tax-map-${new Date().toISOString().split('T')[0]}.png`;
        link.href = canvas.toDataURL();
        link.click();
    });
}

function printMap() {
    window.print();
}

// Utility Functions
function updateStatistics() {
    // Update statistics in the sidebar
    let totalProperties = 0;
    let mappedParcels = 0;
    let totalArea = 0;
    let totalAssessedValue = 0;
    
    layerGroups.properties.eachLayer(layer => {
        totalProperties++;
        mappedParcels++;
        // Calculate area and value from layer data
    });
    
    document.getElementById('totalProperties').textContent = totalProperties;
    document.getElementById('mappedParcels').textContent = mappedParcels;
    document.getElementById('totalArea').textContent = totalArea.toLocaleString();
    document.getElementById('totalAssessedValue').textContent = `₱${totalAssessedValue.toLocaleString()}`;
}

function loadUserPreferences() {
    // Load user preferences from localStorage
    const preferences = JSON.parse(localStorage.getItem('taxMappingPreferences') || '{}');
    
    // Apply saved base map
    if (preferences.baseMap) {
        document.querySelector(`input[value="${preferences.baseMap}"]`).checked = true;
        changeBaseMap({ target: { value: preferences.baseMap } });
    }
    
    // Apply saved layer visibility
    Object.keys(preferences.layers || {}).forEach(layerId => {
        const checkbox = document.getElementById(layerId);
        if (checkbox) {
            checkbox.checked = preferences.layers[layerId];
            checkbox.dispatchEvent(new Event('change'));
        }
    });
}

function saveUserPreferences() {
    const preferences = {
        baseMap: document.querySelector('input[name="basemap"]:checked').value,
        layers: {}
    };
    
    // Save layer visibility
    document.querySelectorAll('.layer-option input[type="checkbox"]').forEach(checkbox => {
        preferences.layers[checkbox.id] = checkbox.checked;
    });
    
    localStorage.setItem('taxMappingPreferences', JSON.stringify(preferences));
}

// Sample Data Generation Functions (for demo)
function getSampleDistrictBounds(districtId) {
    // Generate sample bounds for districts based on the map
    const centerOffset = {
        'district_01': [0.02, 0.02],   // North
        'district_02': [0.00, 0.01],   // Center
        'district_03': [-0.02, 0.00],  // South
        'district_04': [0.01, -0.02]   // West/Mountain
    };
    
    const offset = centerOffset[districtId] || [0, 0];
    const center = [IRIGA_CONFIG.center[0] + offset[0], IRIGA_CONFIG.center[1] + offset[1]];
    
    return [
        [center[0] - 0.015, center[1] - 0.015],
        [center[0] + 0.015, center[1] - 0.015],
        [center[0] + 0.015, center[1] + 0.015],
        [center[0] - 0.015, center[1] + 0.015]
    ];
}

function getSampleBarangayBounds(barangayCode) {
    // Generate smaller bounds within districts
    const baseOffset = parseInt(barangayCode) * 0.003;
    const center = [
        IRIGA_CONFIG.center[0] + (baseOffset % 10) * 0.005,
        IRIGA_CONFIG.center[1] + Math.floor(baseOffset / 10) * 0.005
    ];
    
    return [
        [center[0] - 0.002, center[1] - 0.002],
        [center[0] + 0.002, center[1] - 0.002],
        [center[0] + 0.002, center[1] + 0.002],
        [center[0] - 0.002, center[1] + 0.002]
    ];
}

// Property Detail Functions
function viewPropertyDetails(propertyId) {
    console.log('Viewing property details:', propertyId);
    openModal('propertyModal');
}

function editProperty(propertyId) {
    console.log('Editing property:', propertyId);
}

function generateReport(propertyId) {
    console.log('Generating report for property:', propertyId);
}

function viewPropertyHistory(propertyId) {
    console.log('Viewing property history:', propertyId);
}

function generatePropertyReport(propertyId) {
    console.log('Generating property report:', propertyId);
}

// District and Barangay Detail Functions
function viewDistrictDetails(districtId) {
    console.log('Viewing district details:', districtId);
}

function editDistrictBoundary(districtId) {
    console.log('Editing district boundary:', districtId);
}

function viewBarangayDetails(barangayCode) {
    console.log('Viewing barangay details:', barangayCode);
}

function editBarangayBoundary(barangayCode) {
    console.log('Editing barangay boundary:', barangayCode);
}

function configureLayer(layerId) {
    console.log('Configuring layer:', layerId);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', initializeTaxMapping);

// Auto-save preferences on change
window.addEventListener('beforeunload', saveUserPreferences); 