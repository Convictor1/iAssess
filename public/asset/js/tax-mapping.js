
        // Global variables
        const base_url = window.location.origin + '/iassess/';
        let map;
        let parcelsLayer;
        let districtsLayer;
        let barangaysLayer;
        let cityBoundaryLayer;
        let drawingLayer;
        let currentViewMode = 'payment';
        let allParcels = [];
        let currentDrawTool = null;
        let measureControl;
        let snapLayer;
        let allTools = []; // Store all available tools
        let currentPropertyId = null; // Track current property being viewed
        let mapStats = {
            total: 0,
            paid: 0,
            delinquent: 0,
            totalValue: 0
        };

        // Iriga City Administrative Data
        const irigaBarangays = [
            'Antipolo', 'Cristo Rey', 'Del Rosario (Banao)', 'Francia', 'La Anunciacion',
            'La Medalla', 'La Purisima', 'La Trinidad', 'Niño Jesus', 'Perpetual Help',
            'Sagrada', 'Salvacion', 'San Agustin', 'San Andres', 'San Antonio',
            'San Francisco', 'San Isidro', 'San Jose', 'San Juan', 'San Miguel',
            'San Nicolas', 'San Pedro', 'San Rafael', 'San Ramon', 'San Roque',
            'Santiago', 'San Vicente Norte', 'San Vicente Sur', 'Santa Cruz Norte',
            'Santa Cruz Sur', 'Santa Elena', 'Santa Isabel', 'Santa Maria',
            'Santa Teresita', 'Santo Domingo', 'Santo Niño'
        ];

        // Property layer visibility states
        let propertyLayerStates = {
            residential: true,
            commercial: true,
            industrial: true,
            agricultural: true,
            institutional: true
        };

        // Boundary layer visibility states
        let boundaryLayerStates = {
            city: true,
            districts: true,
            barangays: true
        };

        // Undo/Redo system
        let actionHistory = [];
        let currentHistoryIndex = -1;
        const maxHistorySize = 50;

        // Initialize map
        function initMap() {
            // Iriga City coordinates
            const irigaCenter = [13.4203, 123.4167];

            map = L.map('map').setView(irigaCenter, 13);

            // Add tile layers
            const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            });

            const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri'
            });

            const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors, Tiles style by HOT'
            });

            // Default layer
            osmLayer.addTo(map);

            // Layer control
            const baseLayers = {
                "OpenStreetMap": osmLayer,
                "Satellite": satelliteLayer,
                "Streets": streetLayer
            };

            L.control.layers(baseLayers).addTo(map);

            // Initialize layer groups
            cityBoundaryLayer = L.layerGroup().addTo(map);
            districtsLayer = L.layerGroup().addTo(map);
            barangaysLayer = L.layerGroup().addTo(map);
            parcelsLayer = L.layerGroup().addTo(map);
            drawingLayer = L.layerGroup().addTo(map);
            snapLayer = L.layerGroup();

            // Load administrative boundaries
            loadAdministrativeBoundaries();

            // Add advanced drawing controls
            addAdvancedDrawingControls();

            // Add measurement control
            addMeasurementControl();

            // Initialize tools
            initializeTools();

            // Initialize undo/redo buttons
            updateUndoRedoButtons();

            // Add keyboard shortcuts
            addKeyboardShortcuts();

            // Populate barangay list in boundary manager
            populateBarangayList();

            // Load initial data
            loadMapData();
        }

        // Add advanced drawing controls
        function addAdvancedDrawingControls() {
            // Enable Leaflet-Geoman
            map.pm.addControls({
                position: 'topleft',
                drawCircle: false,
                drawCircleMarker: false,
                drawPolyline: true,
                drawRectangle: true,
                drawPolygon: true,
                drawMarker: true,
                cutPolygon: true,
                editMode: true,
                dragMode: true,
                removalMode: true,
                rotateMode: false
            });

            // Configure drawing styles
            map.pm.setGlobalOptions({
                pathOptions: {
                    color: '#3498db',
                    fillColor: '#3498db',
                    fillOpacity: 0.4,
                    weight: 3
                }
            });

            // Handle drawing events
            map.on('pm:create', function(e) {
                const layer = e.layer;
                drawingLayer.addLayer(layer);

                // Add to history
                addToHistory('create', layer);

                // Add popup with coordinates and measurements
                addDrawingPopup(layer, e.shape);

                console.log('Created:', e.shape, layer);
            });

            map.on('pm:remove', function(e) {
                // Add to history
                addToHistory('remove', e.layer);
                console.log('Removed:', e.layer);
            });

            map.on('pm:cut', function(e) {
                console.log('Cut:', e);
                // Add to history
                addToHistory('cut', {
                    originalLayer: e.originalLayer,
                    newLayers: e.newLayers
                });

                // Handle the cut pieces
                if (e.newLayers) {
                    e.newLayers.forEach(layer => {
                        drawingLayer.addLayer(layer);
                        addDrawingPopup(layer, 'polygon');
                    });
                }
            });

            map.on('pm:edit', function(e) {
                // Add to history for edits
                addToHistory('edit', e.layer);
                console.log('Edited:', e.layer);
            });
        }

        // Add measurement control
        function addMeasurementControl() {
            measureControl = L.control.measure({
                position: 'topright',
                primaryLengthUnit: 'meters',
                secondaryLengthUnit: 'kilometers',
                primaryAreaUnit: 'sqmeters',
                secondaryAreaUnit: 'hectares',
                activeColor: '#e74c3c',
                completedColor: '#27ae60',
                localization: {
                    'Measure distances and areas': 'Measure distances and areas',
                    'Cancel measuring': 'Cancel measuring',
                    'Start': 'Start',
                    'meter': 'm',
                    'kilometers': 'km',
                    'square meters': 'm²',
                    'hectares': 'ha'
                }
            });

            map.addControl(measureControl);
        }

        // Add popup to drawn features
        function addDrawingPopup(layer, shape) {
            let content = `<div class="measurement-popup">`;
            content += `<strong>Shape:</strong> ${shape}<br>`;

            if (shape === 'Line' || shape === 'polyline') {
                const length = calculateLength(layer);
                content += `<strong>Length:</strong> ${length.toFixed(2)} meters<br>`;
                content += `<strong>Length:</strong> ${(length / 1000).toFixed(3)} km`;
            } else if (shape === 'Polygon' || shape === 'polygon' || shape === 'Rectangle') {
                const area = calculateArea(layer);
                const perimeter = calculatePerimeter(layer);
                content += `<strong>Area:</strong> ${area.toFixed(2)} m²<br>`;
                content += `<strong>Area:</strong> ${(area / 10000).toFixed(4)} hectares<br>`;
                content += `<strong>Perimeter:</strong> ${perimeter.toFixed(2)} meters`;
            } else if (shape === 'Marker') {
                const coords = layer.getLatLng();
                content += `<strong>Coordinates:</strong><br>`;
                content += `Lat: ${coords.lat.toFixed(6)}<br>`;
                content += `Lng: ${coords.lng.toFixed(6)}`;
            }

            content += `<br><button onclick="deleteDrawing(this)" class="btn btn-sm btn-danger mt-1">Delete</button>`;
            content += `</div>`;

            layer.bindPopup(content);
        }

        // Calculate length of a line/polyline
        function calculateLength(layer) {
            const latlngs = layer.getLatLngs();
            let length = 0;

            for (let i = 0; i < latlngs.length - 1; i++) {
                length += latlngs[i].distanceTo(latlngs[i + 1]);
            }

            return length;
        }

        // Calculate area of a polygon
        function calculateArea(layer) {
            const latlngs = layer.getLatLngs()[0]; // Get outer ring
            return L.GeometryUtil.geodesicArea(latlngs);
        }

        // Calculate perimeter of a polygon
        function calculatePerimeter(layer) {
            const latlngs = layer.getLatLngs()[0]; // Get outer ring
            let perimeter = 0;

            for (let i = 0; i < latlngs.length; i++) {
                const next = (i + 1) % latlngs.length;
                perimeter += latlngs[i].distanceTo(latlngs[next]);
            }

            return perimeter;
        }

        // Activate specific drawing tool
        function activateDrawTool(tool) {
            // Clear active states
            $('.tool-btn').removeClass('active');

            // Disable all drawing modes
            map.pm.disableDraw();
            map.pm.disableGlobalEditMode();
            map.pm.disableGlobalDragMode();
            map.pm.disableGlobalRemovalMode();

            currentDrawTool = tool;

            switch (tool) {
                case 'line':
                    map.pm.enableDraw('Line', {
                        pathOptions: {
                            color: '#e74c3c',
                            weight: 4
                        }
                    });
                    $('[onclick="activateDrawTool(\'line\')"]').addClass('active');
                    break;

                case 'polygon':
                    map.pm.enableDraw('Polygon', {
                        pathOptions: {
                            color: '#27ae60',
                            fillColor: '#27ae60',
                            fillOpacity: 0.3
                        }
                    });
                    $('[onclick="activateDrawTool(\'polygon\')"]').addClass('active');
                    break;

                case 'rectangle':
                    map.pm.enableDraw('Rectangle', {
                        pathOptions: {
                            color: '#f39c12',
                            fillColor: '#f39c12',
                            fillOpacity: 0.3
                        }
                    });
                    $('[onclick="activateDrawTool(\'rectangle\')"]').addClass('active');
                    break;

                case 'circle':
                    map.pm.enableDraw('Circle', {
                        pathOptions: {
                            color: '#9b59b6',
                            fillColor: '#9b59b6',
                            fillOpacity: 0.3
                        }
                    });
                    $('[onclick="activateDrawTool(\'circle\')"]').addClass('active');
                    break;

                case 'marker':
                    map.pm.enableDraw('Marker');
                    $('[onclick="activateDrawTool(\'marker\')"]').addClass('active');
                    break;

                case 'measure':
                    measureControl._startMeasure();
                    $('[onclick="activateDrawTool(\'measure\')"]').addClass('active');
                    break;

                case 'cut':
                    map.pm.enableDraw('Cut');
                    $('[onclick="activateDrawTool(\'cut\')"]').addClass('active');
                    break;

                default:
                    currentDrawTool = null;
            }
        }

        // Clear all drawings
        function clearAllDrawings() {
            if (confirm('Are you sure you want to clear all drawings?')) {
                // Add to history before clearing
                const allLayers = [];
                drawingLayer.eachLayer(function(layer) {
                    allLayers.push(layer);
                });
                if (allLayers.length > 0) {
                    addToHistory('clear', allLayers);
                }

                drawingLayer.clearLayers();
                map.pm.disableDraw();
                $('.tool-btn').removeClass('active');
                currentDrawTool = null;
            }
        }

        // Undo/Redo History Management
        function addToHistory(action, data) {
            // Remove any history after current index (when user does something after undoing)
            actionHistory = actionHistory.slice(0, currentHistoryIndex + 1);

            // Add new action
            const historyItem = {
                action: action,
                data: data,
                timestamp: Date.now()
            };

            // Store layer data for recreation
            if (action === 'create' && data) {
                historyItem.layerData = serializeLayer(data);
            } else if (action === 'remove' && data) {
                historyItem.layerData = serializeLayer(data);
            } else if (action === 'clear' && Array.isArray(data)) {
                historyItem.layersData = data.map(layer => serializeLayer(layer));
            }

            actionHistory.push(historyItem);
            currentHistoryIndex++;

            // Limit history size
            if (actionHistory.length > maxHistorySize) {
                actionHistory.shift();
                currentHistoryIndex--;
            }

            updateUndoRedoButtons();
        }

        // Serialize layer for storage
        function serializeLayer(layer) {
            const data = {
                type: null,
                latlngs: null,
                popup: null
            };

            if (layer instanceof L.Marker) {
                data.type = 'marker';
                data.latlngs = layer.getLatLng();
            } else if (layer instanceof L.Polygon) {
                data.type = 'polygon';
                data.latlngs = layer.getLatLngs();
            } else if (layer instanceof L.Polyline) {
                data.type = 'polyline';
                data.latlngs = layer.getLatLngs();
            } else if (layer instanceof L.Rectangle) {
                data.type = 'rectangle';
                data.latlngs = layer.getLatLngs();
            } else if (layer instanceof L.Circle) {
                data.type = 'circle';
                data.latlngs = layer.getLatLng();
                data.radius = layer.getRadius();
            }

            // Store popup content if exists
            if (layer.getPopup()) {
                data.popup = layer.getPopup().getContent();
            }

            return data;
        }

        // Recreate layer from serialized data
        function recreateLayer(layerData) {
            let layer = null;

            switch (layerData.type) {
                case 'marker':
                    layer = L.marker(layerData.latlngs);
                    break;
                case 'polygon':
                    layer = L.polygon(layerData.latlngs);
                    break;
                case 'polyline':
                    layer = L.polyline(layerData.latlngs);
                    break;
                case 'rectangle':
                    layer = L.polygon(layerData.latlngs);
                    break;
                case 'circle':
                    layer = L.circle(layerData.latlngs, {
                        radius: layerData.radius
                    });
                    break;
            }

            if (layer && layerData.popup) {
                layer.bindPopup(layerData.popup);
            }

            return layer;
        }

        // Undo last action
        function undoLastAction() {
            if (currentHistoryIndex < 0) return;

            const historyItem = actionHistory[currentHistoryIndex];

            switch (historyItem.action) {
                case 'create':
                    // Remove the created layer
                    if (historyItem.data && drawingLayer.hasLayer(historyItem.data)) {
                        drawingLayer.removeLayer(historyItem.data);
                    }
                    break;

                case 'remove':
                    // Re-add the removed layer
                    if (historyItem.layerData) {
                        const layer = recreateLayer(historyItem.layerData);
                        if (layer) {
                            drawingLayer.addLayer(layer);
                        }
                    }
                    break;

                case 'clear':
                    // Re-add all cleared layers
                    if (historyItem.layersData) {
                        historyItem.layersData.forEach(layerData => {
                            const layer = recreateLayer(layerData);
                            if (layer) {
                                drawingLayer.addLayer(layer);
                            }
                        });
                    }
                    break;
            }

            currentHistoryIndex--;
            updateUndoRedoButtons();
        }

        // Redo last undone action
        function redoLastAction() {
            if (currentHistoryIndex >= actionHistory.length - 1) return;

            currentHistoryIndex++;
            const historyItem = actionHistory[currentHistoryIndex];

            switch (historyItem.action) {
                case 'create':
                    // Re-add the created layer
                    if (historyItem.layerData) {
                        const layer = recreateLayer(historyItem.layerData);
                        if (layer) {
                            drawingLayer.addLayer(layer);
                        }
                    }
                    break;

                case 'remove':
                    // Remove the layer again
                    if (historyItem.data && drawingLayer.hasLayer(historyItem.data)) {
                        drawingLayer.removeLayer(historyItem.data);
                    }
                    break;

                case 'clear':
                    // Clear all layers again
                    drawingLayer.clearLayers();
                    break;
            }

            updateUndoRedoButtons();
        }

        // Update undo/redo button states
        function updateUndoRedoButtons() {
            const undoBtn = document.getElementById('undoBtn');
            const redoBtn = document.getElementById('redoBtn');

            if (undoBtn) {
                if (currentHistoryIndex >= 0) {
                    undoBtn.classList.remove('disabled');
                    undoBtn.style.opacity = '1';
                } else {
                    undoBtn.classList.add('disabled');
                    undoBtn.style.opacity = '0.5';
                }
            }

            if (redoBtn) {
                if (currentHistoryIndex < actionHistory.length - 1) {
                    redoBtn.classList.remove('disabled');
                    redoBtn.style.opacity = '1';
                } else {
                    redoBtn.classList.add('disabled');
                    redoBtn.style.opacity = '0.5';
                }
            }
        }

        // Add keyboard shortcuts
        function addKeyboardShortcuts() {
            document.addEventListener('keydown', function(e) {
                // Ctrl+Z for undo
                if (e.ctrlKey && e.key === 'z' && !e.shiftKey) {
                    e.preventDefault();
                    undoLastAction();
                }
                // Ctrl+Y or Ctrl+Shift+Z for redo
                else if ((e.ctrlKey && e.key === 'y') || (e.ctrlKey && e.shiftKey && e.key === 'Z')) {
                    e.preventDefault();
                    redoLastAction();
                }
                // Escape to close dialogs
                else if (e.key === 'Escape') {
                    closeToolsSearch();
                    document.getElementById('toolsDropdown').classList.remove('show');
                    document.getElementById('toolsChevron').style.transform = 'rotate(0deg)';
                }
            });
        }

        // Boundary Management Functions
        function loadAdministrativeBoundaries() {
            // Load city boundary
            loadCityBoundary();
            
            // Load district boundaries
            loadDistrictBoundaries();
            
            // Load barangay boundaries
            loadBarangayBoundaries();
        }

        function loadCityBoundary() {
            // Approximate Iriga City boundary coordinates
            const cityBoundary = [
                [13.4500, 123.3800],
                [13.4600, 123.4200],
                [13.4400, 123.4600],
                [13.4000, 123.4500],
                [13.3800, 123.4200],
                [13.3900, 123.3900],
                [13.4200, 123.3700],
                [13.4500, 123.3800]
            ];

            const cityPolygon = L.polygon(cityBoundary, {
                color: '#333333',
                weight: 3,
                opacity: 0.8,
                fillColor: 'transparent',
                fillOpacity: 0
            }).addTo(cityBoundaryLayer);

            cityPolygon.bindPopup('<strong>Iriga City</strong><br>Component City<br>Province: Camarines Sur');
        }

        function loadDistrictBoundaries() {
            // Load district boundaries from server
            $.ajax({
                url: base_url + 'api/boundaries/districts',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.districts) {
                        response.districts.forEach(district => {
                            const districtPolygon = L.polygon(district.coordinates, {
                                color: district.color || '#ff4444',
                                weight: 2,
                                opacity: 0.8,
                                fillColor: district.color || '#ff4444',
                                fillOpacity: 0.1
                            }).addTo(districtsLayer);

                            districtPolygon.bindPopup(`<strong>${district.name}</strong><br>Administrative District`);
                        });
                    }
                },
                error: function() {
                    console.log('No district boundary data available');
                }
            });
        }

        function loadBarangayBoundaries() {
            // Load barangay boundaries from server
            $.ajax({
                url: base_url + 'api/boundaries/barangays',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.barangays) {
                        const barangayColors = ['#e74c3c', '#3498db', '#2ecc71', '#f39c12', '#9b59b6', '#1abc9c'];
                        
                        response.barangays.forEach((barangay, index) => {
                            const color = barangayColors[index % barangayColors.length];
                            
                            const barangayPolygon = L.polygon(barangay.coordinates, {
                                color: color,
                                weight: 1.5,
                                opacity: 0.7,
                                fillColor: color,
                                fillOpacity: 0.05
                            }).addTo(barangaysLayer);

                            barangayPolygon.bindPopup(`
                                <strong>Barangay ${barangay.name}</strong><br>
                                <em>Iriga City, Camarines Sur</em><br>
                                <hr style="margin: 5px 0;">
                                <small>
                                    <i class="fas fa-users"></i> Population: ${barangay.population || 'N/A'}<br>
                                    <i class="fas fa-expand-arrows-alt"></i> Area: ${barangay.area || 'N/A'} km²
                                </small>
                            `);
                        });
                    } else {
                        // Load barangay list for dropdown even if no boundary data
                        console.log('No barangay boundary data available, loading barangay list only');
                    }
                },
                error: function() {
                    console.log('No barangay boundary data available');
                }
            });
        }

        function toggleBoundaryLayer(layerType, show) {
            boundaryLayerStates[layerType] = show;
            
            switch(layerType) {
                case 'city':
                    if (show) {
                        map.addLayer(cityBoundaryLayer);
                    } else {
                        map.removeLayer(cityBoundaryLayer);
                    }
                    break;
                case 'districts':
                    if (show) {
                        map.addLayer(districtsLayer);
                    } else {
                        map.removeLayer(districtsLayer);
                    }
                    break;
                case 'barangays':
                    if (show) {
                        map.addLayer(barangaysLayer);
                    } else {
                        map.removeLayer(barangaysLayer);
                    }
                    break;
            }
        }

        function togglePropertyLayer(propertyType) {
            propertyLayerStates[propertyType] = !propertyLayerStates[propertyType];
            // Refresh property display based on current filters
            displayParcels(allParcels);
        }

        function updateBoundaryStyle(layerType) {
            const districtColor = document.getElementById('districtColor').value;
            const barangayColor = document.getElementById('barangayColor').value;
            const width = document.getElementById('boundaryWidth').value;
            const opacity = document.getElementById('boundaryOpacity').value;

            if (layerType === 'districts' || layerType === 'all') {
                districtsLayer.eachLayer(layer => {
                    layer.setStyle({
                        color: districtColor,
                        weight: width,
                        opacity: opacity
                    });
                });
            }

            if (layerType === 'barangays' || layerType === 'all') {
                barangaysLayer.eachLayer(layer => {
                    layer.setStyle({
                        color: barangayColor,
                        weight: width,
                        opacity: opacity
                    });
                });
            }
        }

        function populateBarangayList() {
            const barangayGrid = document.querySelector('.barangay-grid');
            if (!barangayGrid) return;

            let barangayHtml = `
                <div class="form-check">
                    <input class="form-check-input barangay-checkbox" type="checkbox" id="barangay_all" checked
                        onchange="toggleAllBarangays(this.checked)">
                    <label class="form-check-label" for="barangay_all">
                        <strong>Select All</strong>
                    </label>
                </div>
            `;

            irigaBarangays.forEach((barangay, index) => {
                const barangayId = barangay.toLowerCase().replace(/[^a-z0-9]/g, '_');
                barangayHtml += `
                    <div class="form-check">
                        <input class="form-check-input barangay-checkbox" type="checkbox" 
                               id="barangay_${barangayId}" checked
                               onchange="toggleBarangayVisibility('${barangay}', this.checked)">
                        <label class="form-check-label" for="barangay_${barangayId}">
                            ${barangay}
                        </label>
                    </div>
                `;
            });

            barangayGrid.innerHTML = barangayHtml;
        }

        function toggleAllBarangays(showAll) {
            const checkboxes = document.querySelectorAll('.barangay-checkbox:not(#barangay_all)');
            checkboxes.forEach(checkbox => {
                checkbox.checked = showAll;
            });
            
            // Show/hide all barangay boundaries
            barangaysLayer.eachLayer(layer => {
                if (showAll) {
                    layer.setStyle({ opacity: 0.7, fillOpacity: 0.05 });
                } else {
                    layer.setStyle({ opacity: 0, fillOpacity: 0 });
                }
            });
        }

        function toggleBarangayVisibility(barangayName, show) {
            // This would ideally find the specific barangay layer and toggle it
            // For now, we'll just log the action
            console.log(`Toggle ${barangayName}: ${show}`);
        }

        function openBoundaryManager() {
            closeAllDropdowns();
            openModal('boundaryManagerModal');
        }

        function openPropertyFilter() {
            closeAllDropdowns();
            openModal('propertyFilterModal');
        }

        function filterByPaymentStatus() {
            // Get filter states
            const showPaid = document.getElementById('showPaid').checked;
            const showPartial = document.getElementById('showPartial').checked;
            const showDelinquent = document.getElementById('showDelinquent').checked;
            const showUnpaid = document.getElementById('showUnpaid').checked;

            // Filter and display parcels
            const filteredParcels = allParcels.filter(parcel => {
                switch(parcel.payment_status) {
                    case 'paid': return showPaid;
                    case 'partial': return showPartial;
                    case 'delinquent': return showDelinquent;
                    case 'unpaid': return showUnpaid;
                    default: return true;
                }
            });

            displayParcels(filteredParcels);
        }

        function applyAssessmentFilter() {
            const minValue = parseFloat(document.getElementById('minAssessment').value) || 0;
            const maxValue = parseFloat(document.getElementById('maxAssessment').value) || Infinity;

            const filteredParcels = allParcels.filter(parcel => {
                const assessment = parseFloat(parcel.assessed_value) || 0;
                return assessment >= minValue && assessment <= maxValue;
            });

            displayParcels(filteredParcels);
        }

        // Modal functions
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'flex';
                // Add show class after a small delay for animation
                setTimeout(() => {
                    modal.classList.add('show');
                }, 10);
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('show');
                // Hide after animation completes
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 300);
            }
        }

        // Header dropdown functions
        function toggleHeaderDropdown(dropdownId) {
            // Close all other dropdowns first
            closeAllDropdowns();
            
            // Toggle the clicked dropdown
            const dropdown = document.getElementById(dropdownId + 'Dropdown');
            if (dropdown) {
                dropdown.parentElement.classList.toggle('show');
            }
        }

        function closeAllDropdowns() {
            document.querySelectorAll('.header-dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }

        // Specific modal functions
        function openControlsModal() {
            openModal('controlsModal');
        }

        function openViewModeModal() {
            openModal('viewModeModal');
        }

        function openSearchModal() {
            openModal('searchModal');
        }

        function openStatisticsModal() {
            openModal('statisticsModal');
        }

        function openLegendModal() {
            openModal('legendModal');
        }

        function openToolsSearch() {
            document.getElementById('toolsSearchOverlay').style.display = 'flex';
            document.getElementById('toolSearchInput').focus();
            populateTools();
        }

        function closeToolsSearch() {
            document.getElementById('toolsSearchOverlay').style.display = 'none';
        }

        function populateTools() {
            const grid = document.getElementById('toolsGrid');
            let toolsHtml = '';

            allTools.forEach(tool => {
                toolsHtml += `
                    <div class="tool-card" onclick="executeTool('${tool.id}')">
                        <div class="tool-card-icon">
                            <i class="${tool.icon}"></i>
                        </div>
                        <div class="tool-card-content">
                            <div class="tool-card-title">${tool.name}</div>
                            <div class="tool-card-desc">${tool.description}</div>
                        </div>
                    </div>
                `;
            });

            grid.innerHTML = toolsHtml;
        }

        function filterTools(searchTerm) {
            const filteredTools = allTools.filter(tool => 
                tool.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                tool.description.toLowerCase().includes(searchTerm.toLowerCase()) ||
                tool.keywords.some(keyword => keyword.toLowerCase().includes(searchTerm.toLowerCase()))
            );

            const grid = document.getElementById('toolsGrid');
            let toolsHtml = '';

            filteredTools.forEach(tool => {
                toolsHtml += `
                    <div class="tool-card" onclick="executeTool('${tool.id}')">
                        <div class="tool-card-icon">
                            <i class="${tool.icon}"></i>
                        </div>
                        <div class="tool-card-content">
                            <div class="tool-card-title">${tool.name}</div>
                            <div class="tool-card-desc">${tool.description}</div>
                        </div>
                    </div>
                `;
            });

            grid.innerHTML = toolsHtml || '<p style="text-align: center; color: #666; padding: 20px;">No tools found</p>';
        }

        function executeTool(toolId) {
            // Close the tools search
            closeToolsSearch();
            
            // Execute the tool
            switch(toolId) {
                case 'line':
                case 'polygon':
                case 'rectangle':
                case 'circle':
                case 'marker':
                case 'measure':
                case 'cut':
                    activateDrawTool(toolId);
                    break;
                default:
                    console.log('Executing tool:', toolId);
                    alert(`Tool "${toolId}" functionality will be implemented.`);
            }
        }

        // Delete specific drawing
        function deleteDrawing(button) {
            const popup = button.closest('.leaflet-popup');
            if (popup) {
                // Find the layer associated with this popup and remove it
                drawingLayer.eachLayer(function(layer) {
                    if (layer.getPopup() && layer.getPopup().getElement() === popup) {
                        drawingLayer.removeLayer(layer);
                    }
                });
                map.closePopup();
            }
        }

        // Add drawing controls (legacy - keeping for compatibility)
        function addDrawingControls() {
            // This is now replaced by addAdvancedDrawingControls()
            addAdvancedDrawingControls();
        }

        // Initialize tools
        function initializeTools() {
            allTools = [
                // Drawing Tools
                {
                    id: 'line',
                    name: 'Draw Line',
                    description: 'Create straight lines and polylines for measurements and boundaries',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-minus',
                    keywords: ['line', 'polyline', 'draw', 'boundary', 'path']
                },
                {
                    id: 'polygon',
                    name: 'Draw Polygon',
                    description: 'Create polygon shapes for property boundaries and areas',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-draw-polygon',
                    keywords: ['polygon', 'area', 'boundary', 'property', 'shape']
                },
                {
                    id: 'rectangle',
                    name: 'Draw Rectangle',
                    description: 'Create rectangular areas quickly for zones and properties',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-square',
                    keywords: ['rectangle', 'square', 'zone', 'area', 'quick']
                },
                {
                    id: 'circle',
                    name: 'Draw Circle',
                    description: 'Create circular areas and buffer zones',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-circle',
                    keywords: ['circle', 'round', 'buffer', 'zone', 'radius']
                },
                {
                    id: 'marker',
                    name: 'Add Marker',
                    description: 'Place point markers for specific locations',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-map-marker-alt',
                    keywords: ['marker', 'point', 'location', 'pin', 'place']
                },
                {
                    id: 'cut',
                    name: 'Cut/Split Tool',
                    description: 'Split existing polygons into separate pieces',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-cut',
                    keywords: ['cut', 'split', 'divide', 'separate', 'break']
                },
                {
                    id: 'undo',
                    name: 'Undo',
                    description: 'Undo the last drawing action (Ctrl+Z)',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-undo',
                    keywords: ['undo', 'revert', 'back', 'ctrl+z', 'history']
                },
                {
                    id: 'redo',
                    name: 'Redo',
                    description: 'Redo the last undone action (Ctrl+Y)',
                    category: 'Drawing & Editing',
                    icon: 'fas fa-redo',
                    keywords: ['redo', 'forward', 'ctrl+y', 'history', 'repeat']
                },

                // Measurement Tools
                {
                    id: 'measure',
                    name: 'Measure Distance',
                    description: 'Measure distances, areas, and perimeters on the map',
                    category: 'Measurement',
                    icon: 'fas fa-ruler',
                    keywords: ['measure', 'distance', 'area', 'perimeter', 'length']
                },
                {
                    id: 'area_calculator',
                    name: 'Area Calculator',
                    description: 'Advanced area calculation with unit conversion',
                    category: 'Measurement',
                    icon: 'fas fa-calculator',
                    keywords: ['area', 'calculate', 'hectare', 'square', 'meter']
                },
                {
                    id: 'coordinate_measure',
                    name: 'Coordinate Measure',
                    description: 'Get precise coordinates and measurements',
                    category: 'Measurement',
                    icon: 'fas fa-crosshairs',
                    keywords: ['coordinate', 'gps', 'latitude', 'longitude', 'precise']
                },

                // Navigation Tools
                {
                    id: 'center_iriga',
                    name: 'Center to Iriga',
                    description: 'Reset map view to Iriga City center',
                    category: 'Navigation',
                    icon: 'fas fa-home',
                    keywords: ['center', 'iriga', 'reset', 'home', 'city']
                },
                {
                    id: 'goto_coordinates',
                    name: 'Go to Coordinates',
                    description: 'Navigate to specific latitude/longitude coordinates',
                    category: 'Navigation',
                    icon: 'fas fa-location-arrow',
                    keywords: ['goto', 'navigate', 'coordinates', 'lat', 'lng']
                },
                {
                    id: 'find_property',
                    name: 'Find Property',
                    description: 'Search and locate specific properties by PIN or address',
                    category: 'Navigation',
                    icon: 'fas fa-search-location',
                    keywords: ['find', 'search', 'property', 'pin', 'address']
                },

                // Analysis Tools
                {
                    id: 'buffer_analysis',
                    name: 'Buffer Analysis',
                    description: 'Create buffer zones around properties or features',
                    category: 'Analysis',
                    icon: 'fas fa-circle-notch',
                    keywords: ['buffer', 'zone', 'analysis', 'distance', 'around']
                },
                {
                    id: 'property_analysis',
                    name: 'Property Analysis',
                    description: 'Analyze property values, payment status, and statistics',
                    category: 'Analysis',
                    icon: 'fas fa-chart-area',
                    keywords: ['analysis', 'property', 'value', 'statistics', 'report']
                },
                {
                    id: 'tax_analysis',
                    name: 'Tax Analysis',
                    description: 'Analyze tax collection rates and delinquent properties',
                    category: 'Analysis',
                    icon: 'fas fa-chart-pie',
                    keywords: ['tax', 'collection', 'delinquent', 'revenue', 'analysis']
                },

                // Layer Tools
                {
                    id: 'layer_manager',
                    name: 'Layer Manager',
                    description: 'Manage map layers and their visibility',
                    category: 'Layers',
                    icon: 'fas fa-layer-group',
                    keywords: ['layer', 'manage', 'visibility', 'toggle', 'organize']
                },
                {
                    id: 'basemap_switcher',
                    name: 'Basemap Switcher',
                    description: 'Switch between different map backgrounds',
                    category: 'Layers',
                    icon: 'fas fa-map',
                    keywords: ['basemap', 'background', 'satellite', 'street', 'terrain']
                },

                // Export Tools
                {
                    id: 'export_map',
                    name: 'Export Map',
                    description: 'Export map as image or PDF for reports',
                    category: 'Export',
                    icon: 'fas fa-download',
                    keywords: ['export', 'download', 'image', 'pdf', 'print']
                },
                {
                    id: 'export_data',
                    name: 'Export Data',
                    description: 'Export property data as Excel, CSV, or GeoJSON',
                    category: 'Export',
                    icon: 'fas fa-file-export',
                    keywords: ['export', 'data', 'excel', 'csv', 'geojson']
                }
            ];
        }

        // Toggle tools dropdown
        function toggleToolsDropdown() {
            const dropdown = document.getElementById('toolsDropdown');
            const chevron = document.getElementById('toolsChevron');

            dropdown.classList.toggle('show');

            if (dropdown.classList.contains('show')) {
                chevron.style.transform = 'rotate(180deg)';
                // Close dropdown when clicking outside
                document.addEventListener('click', closeToolsDropdownOutside);
            } else {
                chevron.style.transform = 'rotate(0deg)';
                document.removeEventListener('click', closeToolsDropdownOutside);
            }
        }

        // Close dropdown when clicking outside
        function closeToolsDropdownOutside(event) {
            const dropdown = document.getElementById('toolsDropdown');
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
                document.getElementById('toolsChevron').style.transform = 'rotate(0deg)';
                document.removeEventListener('click', closeToolsDropdownOutside);
            }
        }

        // Activate tool from dropdown
        function activateQuickTool(toolId) {
            // Close dropdown
            document.getElementById('toolsDropdown').classList.remove('show');
            document.getElementById('toolsChevron').style.transform = 'rotate(0deg)';

            // Activate the tool
            switch (toolId) {
                case 'line':
                case 'polygon':
                case 'rectangle':
                case 'circle':
                case 'marker':
                case 'cut':
                case 'measure':
                    // Show drawing panel and activate tool
                    togglePanel('drawing');
                    activateDrawTool(toolId);
                    break;
                case 'undo':
                    undoLastAction();
                    break;
                case 'redo':
                    redoLastAction();
                    break;
                default:
                    // Handle other tools
                    executeSpecialTool(toolId);
            }
        }

        // Execute special tools
        function executeSpecialTool(toolId) {
            switch (toolId) {
                case 'center_iriga':
                    centerToIriga();
                    break;
                case 'goto_coordinates':
                    showCoordinateTool();
                    break;
                case 'buffer_analysis':
                    showBufferTool();
                    break;
                case 'property_analysis':
                    showPropertyAnalysis();
                    break;
                case 'area_calculator':
                    showAreaCalculator();
                    break;
                default:
                    alert(`Tool "${toolId}" will be implemented soon!`);
            }
        }

        // Open tools search dialog
        function openToolsSearch() {
            document.getElementById('toolsSearchOverlay').style.display = 'flex';
            document.getElementById('toolSearchInput').focus();
            renderAllTools();

            // Close tools dropdown
            document.getElementById('toolsDropdown').classList.remove('show');
            document.getElementById('toolsChevron').style.transform = 'rotate(0deg)';

            // Initialize drag functionality
            initializeDialogDrag();
        }

        // Close tools search dialog
        function closeToolsSearch() {
            document.getElementById('toolsSearchOverlay').style.display = 'none';
            document.getElementById('toolSearchInput').value = '';
        }

        // Filter tools based on search
        function filterTools(query) {
            if (query.length === 0) {
                renderAllTools();
                return;
            }

            const filtered = allTools.filter(tool =>
                tool.name.toLowerCase().includes(query.toLowerCase()) ||
                tool.description.toLowerCase().includes(query.toLowerCase()) ||
                tool.category.toLowerCase().includes(query.toLowerCase()) ||
                tool.keywords.some(keyword => keyword.toLowerCase().includes(query.toLowerCase()))
            );

            renderTools(filtered);
        }

        // Render all tools
        function renderAllTools() {
            renderTools(allTools);
        }

        // Render tools in the search dialog
        function renderTools(tools) {
            const toolsGrid = document.getElementById('toolsGrid');
            toolsGrid.innerHTML = '';

            if (tools.length === 0) {
                toolsGrid.innerHTML = '<div style="text-align: center; padding: 40px; color: #7f8c8d;">No tools found matching your search.</div>';
                return;
            }

            tools.forEach(tool => {
                const toolCard = document.createElement('div');
                toolCard.className = 'tool-card';
                toolCard.onclick = () => {
                    closeToolsSearch();
                    activateQuickTool(tool.id);
                };

                toolCard.innerHTML = `
                    <div class="tool-card-icon">
                        <i class="${tool.icon}"></i>
                    </div>
                    <div class="tool-card-content">
                        <div class="tool-card-title">${tool.name}</div>
                        <div class="tool-card-desc">${tool.description}</div>
                    </div>
                `;

                toolsGrid.appendChild(toolCard);
            });
        }

        // Center map to Iriga City
        function centerToIriga() {
            map.setView([13.4203, 123.4167], 13);
        }

        // Show coordinate tool
        function showCoordinateTool() {
            const lat = prompt('Enter Latitude:');
            const lng = prompt('Enter Longitude:');

            if (lat && lng && !isNaN(lat) && !isNaN(lng)) {
                map.setView([parseFloat(lat), parseFloat(lng)], 16);

                // Add a temporary marker
                const marker = L.marker([parseFloat(lat), parseFloat(lng)])
                    .addTo(map)
                    .bindPopup(`<strong>Coordinates:</strong><br>Lat: ${lat}<br>Lng: ${lng}`)
                    .openPopup();

                // Remove marker after 10 seconds
                setTimeout(() => {
                    map.removeLayer(marker);
                }, 10000);
            }
        }

        // Show buffer tool
        function showBufferTool() {
            alert('Buffer Analysis Tool\n\nThis tool will allow you to:\n• Create buffer zones around properties\n• Analyze properties within buffer areas\n• Calculate distances from points\n\nComing soon!');
        }

        // Show property analysis
        function showPropertyAnalysis() {
            alert('Property Analysis Tool\n\nThis tool provides:\n• Property value analysis\n• Payment status reports\n• Tax collection statistics\n• Delinquent property identification\n\nComing soon!');
        }

        // Initialize dialog drag functionality
        function initializeDialogDrag() {
            const dialog = document.querySelector('.tools-search-dialog');
            const header = dialog.querySelector('.dialog-header');
            let isDragging = false;
            let currentX;
            let currentY;
            let initialX;
            let initialY;
            let xOffset = 0;
            let yOffset = 0;

            function dragStart(e) {
                if (e.type === "touchstart") {
                    initialX = e.touches[0].clientX - xOffset;
                    initialY = e.touches[0].clientY - yOffset;
                } else {
                    initialX = e.clientX - xOffset;
                    initialY = e.clientY - yOffset;
                }

                if (e.target === header || header.contains(e.target)) {
                    isDragging = true;
                    dialog.style.transition = 'none';
                }
            }

            function dragEnd(e) {
                initialX = currentX;
                initialY = currentY;
                isDragging = false;
                dialog.style.transition = '';
            }

            function drag(e) {
                if (isDragging) {
                    e.preventDefault();

                    if (e.type === "touchmove") {
                        currentX = e.touches[0].clientX - initialX;
                        currentY = e.touches[0].clientY - initialY;
                    } else {
                        currentX = e.clientX - initialX;
                        currentY = e.clientY - initialY;
                    }

                    xOffset = currentX;
                    yOffset = currentY;

                    dialog.style.transform = `translate(${currentX}px, ${currentY}px)`;
                }
            }

            // Add event listeners
            header.addEventListener('mousedown', dragStart);
            document.addEventListener('mousemove', drag);
            document.addEventListener('mouseup', dragEnd);

            // Touch events for mobile
            header.addEventListener('touchstart', dragStart);
            document.addEventListener('touchmove', drag);
            document.addEventListener('touchend', dragEnd);
        }

        // Show area calculator
        function showAreaCalculator() {
            alert('Area Calculator Tool\n\nFeatures:\n• Precise area calculations\n• Unit conversions (m², hectares, acres)\n• Perimeter measurements\n• Shape analysis\n\nComing soon!');
        }

        // Header dropdown functions
        function toggleHeaderDropdown(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            const isOpen = dropdown.style.display === 'block';

            // Close all dropdowns first
            closeAllDropdowns();

            // Toggle the clicked dropdown
            if (!isOpen) {
                dropdown.style.display = 'block';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';

                setTimeout(() => {
                    dropdown.style.opacity = '1';
                    dropdown.style.transform = 'translateY(0)';
                }, 10);
            }
        }

        function closeAllDropdowns() {
            const dropdowns = document.querySelectorAll('.header-dropdown .dropdown-menu');
            dropdowns.forEach(dropdown => {
                dropdown.style.display = 'none';
            });
        }

        // Modal functions
        function openModal(modalId) {
            closeAllDropdowns();
            const modal = document.getElementById(modalId);
            modal.style.display = 'flex';
            modal.style.opacity = '0';

            setTimeout(() => {
                modal.style.opacity = '1';
            }, 10);
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.style.opacity = '0';

            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // Specific modal functions
        function openControlsModal() {
            openModal('controlsModal');
        }

        function openViewModeModal() {
            openModal('viewModeModal');
        }

        function openSearchModal() {
            openModal('searchModal');
        }

        function openStatisticsModal() {
            openModal('statisticsModal');
            updateStatistics();
        }

        function openLegendModal() {
            openModal('legendModal');
        }

        // Drawing tool functions for header
        function startDrawing(tool) {
            closeAllDropdowns();

            // Enable the corresponding drawing mode
            switch (tool) {
                case 'marker':
                    map.pm.enableDraw('Marker');
                    break;
                case 'circle':
                    map.pm.enableDraw('Circle');
                    break;
                case 'polygon':
                    map.pm.enableDraw('Polygon');
                    break;
                case 'rectangle':
                    map.pm.enableDraw('Rectangle');
                    break;
                case 'line':
                    map.pm.enableDraw('Line');
                    break;
                case 'cut':
                    map.pm.enableDraw('Cut');
                    break;
            }

            // Update UI to show active tool
            updateActiveDrawingTool(tool);
        }

        function updateActiveDrawingTool(activeTool) {
            // Remove active class from all drawing buttons
            document.querySelectorAll('.grid-tool-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Add active class to current tool
            const activeBtn = document.querySelector(`[onclick*="${activeTool}"]`);
            if (activeBtn) {
                activeBtn.classList.add('active');
            }
        }

        function stopDrawing() {
            map.pm.disableDraw();
            updateActiveDrawingTool(null);
            closeAllDropdowns();
        }

        // Layer toggle functions
        function toggleLayer(layerName, show) {
            // Implementation for toggling different layers
            console.log(`Toggling ${layerName}: ${show}`);

            // This would integrate with the actual layer management system
            // For now, we'll just log the action
        }

        function changeViewMode(mode) {
            console.log(`Changing view mode to: ${mode}`);
            // Implementation for changing view modes
            // This would update the map visualization based on the selected mode
        }

        function searchProperties(query) {
            const resultsDiv = document.getElementById('searchResults');

            if (query.length < 2) {
                resultsDiv.innerHTML = '';
                return;
            }

            // Simulate search results
            resultsDiv.innerHTML = `
                <div class="search-result-item">
                    <strong>PIN: 123-456-789</strong><br>
                    <small>Owner: John Doe<br>Address: 123 Main St</small>
                </div>
                <div class="search-result-item">
                    <strong>PIN: 987-654-321</strong><br>
                    <small>Owner: Jane Smith<br>Address: 456 Oak Ave</small>
                </div>
            `;
        }

        function updateStatistics() {
            // Update statistics in the modal
            document.getElementById('totalParcels').textContent = '1,234';
            document.getElementById('paidParcels').textContent = '987';
            document.getElementById('delinquentParcels').textContent = '247';
            document.getElementById('totalValue').textContent = '₱45,678,900';
        }

        // Property Information Modal Functions
        function openPropertyInfoModal(pin) {
            // Find the property data
            const property = allParcels.find(p => p.pin === pin);
            if (!property) {
                alert('Property information not found.');
                return;
            }

            // Set current property ID for editing
            currentPropertyId = property.id || property.pin;

            // Close the map popup
            map.closePopup();

            // Generate the detailed property information content
            const content = generatePropertyInfoContent(property);
            document.getElementById('propertyInfoContent').innerHTML = content;

            // Open the modal
            openModal('propertyInfoModal');
        }

        function generatePropertyInfoContent(property) {
            const statusClass = `status-${property.payment_status}`;
            const paymentHistory = generatePaymentHistory(property);

            return `
                <div class="property-info-content">
                    <!-- Property Header -->
                    <div class="property-header">
                        <div class="property-pin">${property.pin}</div>
                        <div style="opacity: 0.9;">Tax Declaration No: ${property.td_no || 'N/A'}</div>
                        <div class="property-status ${statusClass}">
                            ${property.payment_status.toUpperCase()}
                        </div>
                    </div>

                    <!-- Property Tabs Navigation -->
                    <div class="property-tabs">
                        <button class="property-tab active" onclick="switchPropertyTab(event, 'basic-info')">
                            <i class="fas fa-info-circle"></i> Basic Info
                        </button>
                        <button class="property-tab" onclick="switchPropertyTab(event, 'actions')">
                            <i class="fas fa-tasks"></i> Actions
                        </button>
                        <button class="property-tab" onclick="switchPropertyTab(event, 'documents')">
                            <i class="fas fa-folder"></i> Documents
                        </button>
                        <button class="property-tab" onclick="switchPropertyTab(event, 'timeline')">
                            <i class="fas fa-clock"></i> Timeline
                        </button>
                    </div>

                    <!-- Tab Content: Basic Info -->
                    <div id="basic-info" class="tab-content active">
                        <!-- Property Details Grid -->
                        <div class="property-details">
                            <!-- Owner Information -->
                            <div class="detail-section">
                                <h6><i class="fas fa-user"></i> Owner Information</h6>
                                <div class="detail-row">
                                    <span class="detail-label">Owner Name:</span>
                                    <span class="detail-value">${property.owner_name}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Property Type:</span>
                                    <span class="detail-value">${property.property_type.charAt(0).toUpperCase() + property.property_type.slice(1)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Address:</span>
                                    <span class="detail-value">${property.street_address || 'N/A'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Barangay:</span>
                                    <span class="detail-value">Barangay ${property.barangay_code}</span>
                                </div>
                            </div>

                            <!-- Assessment Information -->
                            <div class="detail-section">
                                <h6><i class="fas fa-calculator"></i> Assessment Information</h6>
                                <div class="detail-row">
                                    <span class="detail-label">Market Value:</span>
                                    <span class="detail-value">₱${Number(property.market_value).toLocaleString()}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Assessed Value:</span>
                                    <span class="detail-value value-highlight">₱${Number(property.assessed_value).toLocaleString()}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Annual Tax:</span>
                                    <span class="detail-value">₱${(Number(property.assessed_value) * 0.02).toLocaleString()}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Assessment Level:</span>
                                    <span class="detail-value">${((Number(property.assessed_value) / Number(property.market_value)) * 100).toFixed(1)}%</span>
                                </div>
                            </div>

                            <!-- Payment Status -->
                            <div class="detail-section">
                                <h6><i class="fas fa-credit-card"></i> Payment Status</h6>
                                <div class="detail-row">
                                    <span class="detail-label">Current Status:</span>
                                    <span class="detail-value">
                                        <span class="property-status ${statusClass}" style="padding: 4px 8px; font-size: 12px;">
                                            ${property.payment_status.toUpperCase()}
                                        </span>
                                    </span>
                                </div>
                                ${property.years_unpaid > 0 ? `
                                <div class="detail-row">
                                    <span class="detail-label">Years Unpaid:</span>
                                    <span class="detail-value value-highlight">${property.years_unpaid} year(s)</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Delinquent Amount:</span>
                                    <span class="detail-value value-highlight">₱${Number(property.delinquent_amount).toLocaleString()}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Penalties & Interest:</span>
                                    <span class="detail-value value-highlight">₱${(Number(property.delinquent_amount) * 0.24).toLocaleString()}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Total Amount Due:</span>
                                    <span class="detail-value value-highlight">₱${(Number(property.delinquent_amount) * 1.24).toLocaleString()}</span>
                                </div>
                                ` : `
                                <div class="detail-row">
                                    <span class="detail-label">Last Payment:</span>
                                    <span class="detail-value value-success">2024</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Next Due:</span>
                                    <span class="detail-value">January 31, 2025</span>
                                </div>
                                `}
                            </div>

                            <!-- Location Information -->
                            <div class="detail-section">
                                <h6><i class="fas fa-map-marker-alt"></i> Location Details</h6>
                                <div class="detail-row">
                                    <span class="detail-label">District:</span>
                                    <span class="detail-value">District ${property.barangay_code.charAt(0)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Zone:</span>
                                    <span class="detail-value">Zone ${Math.floor(Math.random() * 5) + 1}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Land Area:</span>
                                    <span class="detail-value">${(Math.random() * 500 + 100).toFixed(0)} sq.m</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Classification:</span>
                                    <span class="detail-value">${property.property_type.charAt(0).toUpperCase() + property.property_type.slice(1)}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Assessment Chart -->
                        <div class="assessment-chart">
                            <h6><i class="fas fa-chart-pie"></i> Assessment Breakdown</h6>
                            <div class="chart-container">
                                <div class="chart-item">
                                    <div class="chart-bar" style="width: ${(property.assessed_value/property.market_value)*100}%"></div>
                                    <span>Assessed Value: ${((property.assessed_value/property.market_value)*100).toFixed(1)}%</span>
                                </div>
                                <div class="chart-item">
                                    <div class="chart-bar tax" style="width: ${(property.assessed_value * 0.02)/property.market_value*100}%"></div>
                                    <span>Annual Tax: ${((property.assessed_value * 0.02)/property.market_value*100).toFixed(2)}%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Property Images Section -->
                        <div class="property-images-section">
                            <h6><i class="fas fa-camera"></i> Property Images</h6>
                            <div class="images-grid" id="propertyImagesGrid">
                                ${generatePropertyImages(property)}
                            </div>
                            <div class="image-upload-area" onclick="triggerImageUpload()" ondrop="handleImageDrop(event)" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="upload-text">
                                    <strong>Click to upload</strong> or drag and drop images here<br>
                                    <small>Supports: JPG, PNG, GIF (Max 5MB each)</small>
                                </div>
                            </div>
                            <input type="file" id="imageUploadInput" accept="image/*" multiple style="display: none;" onchange="handleImageUpload(event)">
                        </div>

                        <!-- Payment History -->
                        <div class="payment-history">
                            <div class="payment-history-header">
                                <i class="fas fa-history"></i> Payment History (Last 5 Years)
                            </div>
                            <div class="payment-history-content">
                                ${paymentHistory}
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content: Actions -->
                    <div id="actions" class="tab-content">
                        <div class="actions-grid">
                            <div class="action-card" onclick="processPayment('${property.pin}')">
                                <div class="action-icon payment">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="action-content">
                                    <h6>Process Payment</h6>
                                    <p>Record tax payment for this property</p>
                                </div>
                            </div>

                            <div class="action-card" onclick="updateAssessment('${property.pin}')">
                                <div class="action-icon assessment">
                                    <i class="fas fa-calculator"></i>
                                </div>
                                <div class="action-content">
                                    <h6>Update Assessment</h6>
                                    <p>Modify property valuation</p>
                                </div>
                            </div>

                            <div class="action-card" onclick="transferOwnership('${property.pin}')">
                                <div class="action-icon transfer">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <div class="action-content">
                                    <h6>Transfer Ownership</h6>
                                    <p>Change property owner</p>
                                </div>
                            </div>

                            <div class="action-card" onclick="generateTaxDeclaration('${property.pin}')">
                                <div class="action-icon document">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="action-content">
                                    <h6>Tax Declaration</h6>
                                    <p>Generate tax declaration form</p>
                                </div>
                            </div>

                            <div class="action-card" onclick="scheduleInspection('${property.pin}')">
                                <div class="action-icon inspection">
                                    <i class="fas fa-search"></i>
                                </div>
                                <div class="action-content">
                                    <h6>Schedule Inspection</h6>
                                    <p>Plan property inspection</p>
                                </div>
                            </div>

                            <div class="action-card" onclick="addPropertyNote('${property.pin}')">
                                <div class="action-icon note">
                                    <i class="fas fa-sticky-note"></i>
                                </div>
                                <div class="action-content">
                                    <h6>Add Note</h6>
                                    <p>Add property-specific note</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content: Documents -->
                    <div id="documents" class="tab-content">
                        <div class="property-documents">
                            <div class="documents-header">
                                <h6><i class="fas fa-folder-open"></i> Property Documents</h6>
                                <button class="btn-small" onclick="uploadDocument('${property.pin}')">
                                    <i class="fas fa-upload"></i> Upload Document
                                </button>
                            </div>
                            
                            <div class="documents-list">
                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="document-info">
                                        <div class="document-name">Tax Declaration 2024.pdf</div>
                                        <div class="document-meta">PDF • 245 KB • Jan 15, 2024</div>
                                    </div>
                                    <div class="document-actions">
                                        <button onclick="viewDocument('tax-declaration-2024.pdf')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="downloadDocument('tax-declaration-2024.pdf')" title="Download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button onclick="deleteDocument('tax-declaration-2024.pdf')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-image"></i>
                                    </div>
                                    <div class="document-info">
                                        <div class="document-name">Property Survey.jpg</div>
                                        <div class="document-meta">Image • 1.2 MB • Dec 10, 2023</div>
                                    </div>
                                    <div class="document-actions">
                                        <button onclick="viewDocument('property-survey.jpg')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="downloadDocument('property-survey.jpg')" title="Download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button onclick="deleteDocument('property-survey.jpg')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-word"></i>
                                    </div>
                                    <div class="document-info">
                                        <div class="document-name">Assessment Report.docx</div>
                                        <div class="document-meta">Word • 156 KB • Nov 28, 2023</div>
                                    </div>
                                    <div class="document-actions">
                                        <button onclick="viewDocument('assessment-report.docx')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="downloadDocument('assessment-report.docx')" title="Download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button onclick="deleteDocument('assessment-report.docx')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content: Timeline -->
                    <div id="timeline" class="tab-content">
                        <div class="property-timeline">
                            <h6><i class="fas fa-timeline"></i> Property Timeline</h6>
                            
                            <div class="timeline-container">
                                <div class="timeline-item">
                                    <div class="timeline-date">Jan 15, 2024</div>
                                    <div class="timeline-icon payment">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Payment Received</h6>
                                        <p>Real Property Tax payment of ₱${(Number(property.assessed_value) * 0.02).toLocaleString()} received for 2024</p>
                                        <small>By: Tax Collection Office</small>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-date">Dec 10, 2023</div>
                                    <div class="timeline-icon inspection">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Property Inspection</h6>
                                        <p>Annual property inspection completed. No major changes found.</p>
                                        <small>By: Assessment Team</small>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-date">Nov 28, 2023</div>
                                    <div class="timeline-icon assessment">
                                        <i class="fas fa-calculator"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Assessment Updated</h6>
                                        <p>Property assessment revised. Market value updated to ₱${Number(property.market_value).toLocaleString()}</p>
                                        <small>By: Assessment Office</small>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-date">Jan 20, 2023</div>
                                    <div class="timeline-icon transfer">
                                        <i class="fas fa-exchange-alt"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Ownership Transfer</h6>
                                        <p>Property ownership transferred to ${property.owner_name}</p>
                                        <small>By: Property Registration</small>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-date">Mar 15, 2022</div>
                                    <div class="timeline-icon document">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Tax Declaration Issued</h6>
                                        <p>Initial tax declaration issued for property PIN: ${property.pin}</p>
                                        <small>By: Tax Declaration Office</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Property Notes Section -->
                        <div class="property-notes">
                            <div class="notes-header">
                                <h6><i class="fas fa-sticky-note"></i> Property Notes</h6>
                                <button class="btn-small" onclick="addPropertyNote('${property.pin}')">
                                    <i class="fas fa-plus"></i> Add Note
                                </button>
                            </div>
                            <div class="notes-list">
                                <div class="note-item">
                                    <div class="note-content">
                                        <p>Property shows signs of recent renovation. May require reassessment next year.</p>
                                        <div class="note-meta">
                                            <span>Dec 10, 2023</span> • <span>Assessment Team</span>
                                        </div>
                                    </div>
                                    <div class="note-actions">
                                        <button onclick="editNote('note-1')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteNote('note-1')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="note-item">
                                    <div class="note-content">
                                        <p>Owner requested payment plan for delinquent taxes. Approved for 6-month installment.</p>
                                        <div class="note-meta">
                                            <span>Nov 15, 2023</span> • <span>Collection Office</span>
                                        </div>
                                    </div>
                                    <div class="note-actions">
                                        <button onclick="editNote('note-2')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteNote('note-2')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        function generatePaymentHistory(property) {
            const currentYear = new Date().getFullYear();
            let history = '';

            for (let i = 0; i < 5; i++) {
                const year = currentYear - i;
                const isPaid = year > currentYear - property.years_unpaid;
                const amount = Number(property.assessed_value) * 0.02;

                history += `
                    <div class="payment-item">
                        <div>
                            <strong>${year}</strong>
                            <div style="font-size: 12px; color: #6c757d;">Real Property Tax</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: bold;">₱${amount.toLocaleString()}</div>
                            <div style="font-size: 12px;">
                                <span style="color: ${isPaid ? '#27ae60' : '#e74c3c'};">
                                    ${isPaid ? '✓ Paid' : '✗ Unpaid'}
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            }

            return history;
        }

        function printPropertyInfo() {
            const content = document.getElementById('propertyInfoContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Property Information</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .property-header { background: #3498db; color: white; padding: 20px; text-align: center; }
                        .property-details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; }
                        .detail-section { border: 1px solid #ddd; padding: 15px; }
                        .detail-row { display: flex; justify-content: space-between; margin: 5px 0; }
                        .payment-history { border: 1px solid #ddd; margin-top: 20px; }
                        .payment-history-header { background: #f8f9fa; padding: 15px; font-weight: bold; }
                        .payment-item { display: flex; justify-content: space-between; padding: 10px 15px; border-bottom: 1px solid #eee; }
                        @media print { body { margin: 0; } }
                    </style>
                </head>
                <body>
                    ${content}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        function exportPropertyInfo() {
            const property = allParcels.find(p => p.pin === document.querySelector('.property-pin').textContent);
            if (!property) return;

            const data = {
                property_info: property,
                export_date: new Date().toISOString(),
                exported_by: 'Tax Mapping System'
            };

            const dataStr = JSON.stringify(data, null, 2);
            const dataBlob = new Blob([dataStr], {
                type: 'application/json'
            });
            const url = URL.createObjectURL(dataBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `property_${property.pin.replace(/[^a-zA-Z0-9]/g, '_')}.json`;
            link.click();
            URL.revokeObjectURL(url);
        }

        function editPropertyInfo() {
            // Redirect to property edit page
            window.location.href = base_url + 'property/edit/' + currentPropertyId;
        }

        // Property Image Management Functions
        function generatePropertyImages(property) {
            // Load property images from server
            $.ajax({
                url: base_url + 'api/property/' + property.id + '/images',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.images) {
                        let imagesHtml = '';
                        response.images.forEach(image => {
                            imagesHtml += `
                                <div class="image-item" data-image-id="${image.id}">
                                    <img src="${image.url}" alt="${image.name}" onclick="viewImageFullscreen('${image.url}', '${image.name}')">
                                    <div class="image-actions">
                                        <button class="image-action-btn" onclick="editImageName(${image.id}, '${image.name}')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="image-action-btn delete" onclick="deletePropertyImage(${image.id})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            `;
                        });
                        return imagesHtml;
                    }
                },
                error: function() {
                    console.log('No property images available');
                    return '<div class="no-images">No images available for this property</div>';
                }
            });

            return '<div class="loading-images">Loading images...</div>';
        }

        function triggerImageUpload() {
            document.getElementById('imageUploadInput').click();
        }

        function handleImageUpload(event) {
            const files = event.target.files;
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (validateImageFile(file)) {
                    uploadPropertyImage(file);
                }
            }
            // Reset input
            event.target.value = '';
        }

        function handleDragOver(event) {
            event.preventDefault();
            event.currentTarget.classList.add('dragover');
        }

        function handleDragLeave(event) {
            event.currentTarget.classList.remove('dragover');
        }

        function handleImageDrop(event) {
            event.preventDefault();
            event.currentTarget.classList.remove('dragover');

            const files = event.dataTransfer.files;
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (validateImageFile(file)) {
                    uploadPropertyImage(file);
                }
            }
        }

        function validateImageFile(file) {
            // Check file type
            if (!file.type.startsWith('image/')) {
                alert('Please select only image files (JPG, PNG, GIF)');
                return false;
            }

            // Check file size (5MB limit)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return false;
            }

            return true;
        }

        function uploadPropertyImage(file) {
            // Create preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const imageId = Date.now(); // Use timestamp as unique ID
                const imageHtml = `
                    <div class="image-item" data-image-id="${imageId}">
                        <img src="${e.target.result}" alt="${file.name}" onclick="viewImageFullscreen('${e.target.result}', '${file.name}')">
                        <div class="image-actions">
                            <button class="image-action-btn" onclick="editImageName(${imageId}, '${file.name}')" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="image-action-btn delete" onclick="deletePropertyImage(${imageId})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;

                // Add to grid
                const grid = document.getElementById('propertyImagesGrid');
                grid.insertAdjacentHTML('beforeend', imageHtml);
            };
            reader.readAsDataURL(file);

            // In a real application, you would upload to server here
            console.log('Uploading image:', file.name);
        }

        function deletePropertyImage(imageId) {
            if (confirm('Are you sure you want to delete this image?')) {
                const imageItem = document.querySelector(`[data-image-id="${imageId}"]`);
                if (imageItem) {
                    imageItem.remove();
                }

                // In a real application, you would delete from server here
                console.log('Deleted image ID:', imageId);
            }
        }

        function editImageName(imageId, currentName) {
            const newName = prompt('Enter new image name:', currentName);
            if (newName && newName.trim() !== '') {
                // Update the image alt text and data
                const imageItem = document.querySelector(`[data-image-id="${imageId}"]`);
                if (imageItem) {
                    const img = imageItem.querySelector('img');
                    img.alt = newName;

                    // Update the edit button
                    const editBtn = imageItem.querySelector('.image-action-btn');
                    editBtn.setAttribute('onclick', `editImageName(${imageId}, '${newName}')`);
                }

                // In a real application, you would update on server here
                console.log('Updated image name:', imageId, newName);
            }
        }

        function viewImageFullscreen(imageUrl, imageName) {
            // Create fullscreen modal
            const modal = document.createElement('div');
            modal.className = 'image-fullscreen-modal';
            modal.innerHTML = `
                <div class="fullscreen-backdrop" onclick="closeImageFullscreen()">
                    <div class="fullscreen-content" onclick="event.stopPropagation()">
                        <div class="fullscreen-header">
                            <h5>${imageName}</h5>
                            <button onclick="closeImageFullscreen()" class="fullscreen-close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="fullscreen-image-container">
                            <img src="${imageUrl}" alt="${imageName}" class="fullscreen-image">
                        </div>
                    </div>
                </div>
            `;

            // Add styles for fullscreen modal
            const style = document.createElement('style');
            style.textContent = `
                .image-fullscreen-modal {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.9);
                    z-index: 10000;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .fullscreen-backdrop {
                    width: 100%;
                    height: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .fullscreen-content {
                    max-width: 90%;
                    max-height: 90%;
                    background: white;
                    border-radius: 8px;
                    overflow: hidden;
                }
                .fullscreen-header {
                    background: #3498db;
                    color: white;
                    padding: 15px 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                .fullscreen-close {
                    background: none;
                    border: none;
                    color: white;
                    font-size: 20px;
                    cursor: pointer;
                }
                .fullscreen-image-container {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                }
                .fullscreen-image {
                    max-width: 100%;
                    max-height: 70vh;
                    object-fit: contain;
                }
            `;

            document.head.appendChild(style);
            document.body.appendChild(modal);
        }

        function closeImageFullscreen() {
            const modal = document.querySelector('.image-fullscreen-modal');
            if (modal) {
                modal.remove();
            }
        }

        // Load map data
        function loadMapData() {
            showLoading(true);

            // Load parcels data
            $.ajax({
                url: base_url + 'api/tax-mapping/getProperties',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        allParcels = response.parcels || [];
                        displayParcels(allParcels);
                        updateStatistics(allParcels);
                    } else {
                        console.error('Failed to load parcels:', response.message);
                        allParcels = [];
                        displayParcels([]);
                        updateStatistics([]);
                    }
                },
                error: function() {
                    console.error('Error loading property data from server');
                    allParcels = [];
                    displayParcels([]);
                    updateStatistics([]);
                },
                complete: function() {
                    showLoading(false);
                }
            });
        }

        // Display parcels on map
        function displayParcels(parcels) {
            parcelsLayer.clearLayers();

            parcels.forEach(parcel => {
                if (parcel.geometry && parcel.geometry.coordinates) {
                    const coords = parcel.geometry.coordinates[0].map(coord => [coord[0], coord[1]]);
                    const color = getParcelColor(parcel);

                    const polygon = L.polygon(coords, {
                        color: color,
                        fillColor: color,
                        fillOpacity: 0.6,
                        weight: 2
                    });

                    // Add popup
                    const popupContent = createParcelPopup(parcel);
                    polygon.bindPopup(popupContent);

                    // Add click event
                    polygon.on('click', function() {
                        highlightParcel(this);
                    });

                    parcelsLayer.addLayer(polygon);
                }
            });
        }

        // Get parcel color based on current view mode
        function getParcelColor(parcel) {
            switch (currentViewMode) {
                case 'payment':
                    switch (parcel.payment_status) {
                        case 'paid':
                            return '#2ecc71';
                        case 'partial':
                            return '#f39c12';
                        case 'delinquent':
                            return '#e74c3c';
                        default:
                            return '#95a5a6';
                    }
                case 'property_type':
                    switch (parcel.property_type) {
                        case 'residential':
                            return '#3498db';
                        case 'commercial':
                            return '#9b59b6';
                        case 'industrial':
                            return '#e67e22';
                        case 'agricultural':
                            return '#27ae60';
                        default:
                            return '#f1c40f';
                    }
                case 'assessed_value':
                    const value = parseFloat(parcel.assessed_value);
                    if (value > 300000) return '#e74c3c';
                    if (value > 150000) return '#f39c12';
                    if (value > 75000) return '#f1c40f';
                    return '#2ecc71';
                case 'delinquent':
                    return parcel.payment_status === 'delinquent' ? '#e74c3c' : '#95a5a6';
                default:
                    return '#3498db';
            }
        }

        // Create parcel popup content
        function createParcelPopup(parcel) {
            return `
                <div class="property-popup">
                    <h6><i class="fas fa-home"></i> ${parcel.pin}</h6>
                    <div class="detail-row">
                        <span class="label">Owner:</span> ${parcel.owner_name}
                    </div>
                    <div class="detail-row">
                        <span class="label">TD No:</span> ${parcel.td_no || 'N/A'}
                    </div>
                    <div class="detail-row">
                        <span class="label">Type:</span> ${parcel.property_type}
                    </div>
                    <div class="detail-row">
                        <span class="label">Address:</span> ${parcel.street_address || 'N/A'}
                    </div>
                    <div class="detail-row">
                        <span class="label">Assessed Value:</span> ₱${Number(parcel.assessed_value).toLocaleString()}
                    </div>
                    <div class="detail-row">
                        <span class="label">Payment Status:</span> 
                        <span style="color: ${getParcelColor(parcel)}; font-weight: bold;">
                            ${parcel.payment_status.toUpperCase()}
                        </span>
                    </div>
                    ${parcel.years_unpaid > 0 ? `
                    <div class="detail-row">
                        <span class="label">Years Unpaid:</span> ${parcel.years_unpaid}
                    </div>
                    <div class="detail-row">
                        <span class="label">Delinquent Amount:</span> ₱${Number(parcel.delinquent_amount).toLocaleString()}
                    </div>
                    ` : ''}
                    <button class="btn-view-details" onclick="openPropertyInfoModal('${parcel.pin}')">
                        <i class="fas fa-info-circle"></i> View Full Details
                    </button>
                </div>
            `;
        }

        // Highlight selected parcel
        function highlightParcel(layer) {
            // Reset all layers
            parcelsLayer.eachLayer(function(l) {
                l.setStyle({
                    weight: 2,
                    opacity: 0.8
                });
            });

            // Highlight selected
            layer.setStyle({
                weight: 4,
                opacity: 1,
                color: '#2c3e50'
            });
        }

        // Update statistics
        function updateStatistics(parcels) {
            mapStats.total = parcels.length;
            mapStats.paid = parcels.filter(p => p.payment_status === 'paid').length;
            mapStats.delinquent = parcels.filter(p => p.payment_status === 'delinquent').length;
            mapStats.totalValue = parcels.reduce((sum, p) => sum + parseFloat(p.assessed_value || 0), 0);

            $('#totalParcels').text(mapStats.total);
            $('#paidParcels').text(mapStats.paid);
            $('#delinquentParcels').text(mapStats.delinquent);
            $('#totalValue').text('₱' + mapStats.totalValue.toLocaleString());
        }

        // Toggle layer visibility
        function toggleLayer(layerName, show) {
            switch (layerName) {
                case 'parcels':
                    if (show) {
                        map.addLayer(parcelsLayer);
                    } else {
                        map.removeLayer(parcelsLayer);
                    }
                    break;
                case 'districts':
                    if (show) {
                        map.addLayer(districtsLayer);
                        loadDistricts();
                    } else {
                        map.removeLayer(districtsLayer);
                    }
                    break;
                case 'barangays':
                    if (show) {
                        map.addLayer(barangaysLayer);
                        loadBarangays();
                    } else {
                        map.removeLayer(barangaysLayer);
                    }
                    break;
            }
        }

        // Change view mode
        function changeViewMode(mode) {
            currentViewMode = mode;
            displayParcels(allParcels);
            updateLegend(mode);
        }

        // Update legend based on view mode
        function updateLegend(mode) {
            $('#paymentLegend, #propertyTypeLegend').hide();

            switch (mode) {
                case 'payment':
                case 'delinquent':
                    $('#paymentLegend').show();
                    break;
                case 'property_type':
                    $('#propertyTypeLegend').show();
                    break;
            }
        }

        // Search properties
        function searchProperties(query) {
            if (query.length < 2) {
                displayParcels(allParcels);
                return;
            }

            const filtered = allParcels.filter(parcel =>
                parcel.pin.toLowerCase().includes(query.toLowerCase()) ||
                parcel.owner_name.toLowerCase().includes(query.toLowerCase()) ||
                (parcel.street_address && parcel.street_address.toLowerCase().includes(query.toLowerCase()))
            );

            displayParcels(filtered);
            updateStatistics(filtered);
        }

        // Toggle panels
        function togglePanel(panelType) {
            $('.toggle-btn').removeClass('active');
            $('.control-panel, .stats-panel, .legend, .drawing-tools').hide();

            switch (panelType) {
                case 'controls':
                    $('#controlPanel').show();
                    $('[onclick="togglePanel(\'controls\')"]').addClass('active');
                    break;
                case 'stats':
                    $('#statsPanel').show();
                    $('[onclick="togglePanel(\'stats\')"]').addClass('active');
                    break;
                case 'legend':
                    $('#legendPanel').show();
                    $('[onclick="togglePanel(\'legend\')"]').addClass('active');
                    break;
                case 'drawing':
                    $('#drawingTools').show();
                    $('[onclick="togglePanel(\'drawing\')"]').addClass('active');
                    break;
            }
        }

        // Load districts (placeholder)
        function loadDistricts() {
            // Implementation for loading district boundaries
            console.log('Loading districts...');
        }

        // Load barangays (placeholder)
        function loadBarangays() {
            // Implementation for loading barangay boundaries
            console.log('Loading barangays...');
        }

        // Export data
        function exportData() {
            const dataStr = JSON.stringify(allParcels, null, 2);
            const dataBlob = new Blob([dataStr], {
                type: 'application/json'
            });
            const url = URL.createObjectURL(dataBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'tax_mapping_data.json';
            link.click();
            URL.revokeObjectURL(url);
        }

        // Generate report
        function generateReport() {
            window.open(base_url + 'reports/tax-mapping', '_blank');
        }

        // Refresh map
        function refreshMap() {
            showLoading(true);
            loadMapData();
        }

        // Show/hide loading indicator
        function showLoading(show) {
            $('#loading').toggle(show);
        }

        // Initialize when document is ready
        // Enhanced Property Modal Functions
        function switchPropertyTab(event, tabName) {
            // Remove active class from all tabs and content
            document.querySelectorAll('.property-tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Add active class to clicked tab and corresponding content
            event.target.classList.add('active');
            document.getElementById(tabName).classList.add('active');
        }

        // Action Functions
        function processPayment(pin) {
            window.location.href = base_url + 'payments/create?pin=' + pin;
        }

        function updateAssessment(pin) {
            window.location.href = base_url + 'assessments/edit?pin=' + pin;
        }

        function transferOwnership(pin) {
            window.location.href = base_url + 'ownership/transfer?pin=' + pin;
        }

        function generateTaxDeclaration(pin) {
            window.open(base_url + 'reports/tax-declaration?pin=' + pin, '_blank');
        }

        function scheduleInspection(pin) {
            window.location.href = base_url + 'inspections/schedule?pin=' + pin;
        }

        // Document Management Functions
        function uploadDocument(pin) {
            window.location.href = base_url + 'documents/upload?pin=' + pin;
        }

        function viewDocument(filename) {
            window.open(base_url + 'documents/view/' + filename, '_blank');
        }

        function downloadDocument(filename) {
            window.location.href = base_url + 'documents/download/' + filename;
        }

        function deleteDocument(filename) {
            if (confirm(`Are you sure you want to delete ${filename}?`)) {
                $.ajax({
                    url: base_url + 'api/documents/delete',
                    method: 'DELETE',
                    data: { filename: filename },
                    success: function(response) {
                        if (response.success) {
                            alert('Document deleted successfully');
                            // Refresh document list
                            location.reload();
                        } else {
                            alert('Error deleting document: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Error deleting document');
                    }
                });
            }
        }

        // Notes Management Functions
        function addPropertyNote(pin) {
            const noteText = prompt(`Add a note for property PIN: ${pin}\n\nEnter your note:`);
            if (noteText && noteText.trim()) {
                $.ajax({
                    url: base_url + 'api/property/notes/add',
                    method: 'POST',
                    data: {
                        pin: pin,
                        note: noteText
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Note added successfully!');
                            // Refresh notes list
                            location.reload();
                        } else {
                            alert('Error adding note: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Error adding note');
                    }
                });
            }
        }

        function editNote(noteId) {
            const newText = prompt(`Edit note:\n\nEnter updated text:`);
            if (newText && newText.trim()) {
                $.ajax({
                    url: base_url + 'api/property/notes/edit',
                    method: 'PUT',
                    data: {
                        id: noteId,
                        note: newText
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Note updated successfully!');
                            // Refresh notes list
                            location.reload();
                        } else {
                            alert('Error updating note: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Error updating note');
                    }
                });
            }
        }

        function deleteNote(noteId) {
            if (confirm('Are you sure you want to delete this note?')) {
                $.ajax({
                    url: base_url + 'api/property/notes/delete',
                    method: 'DELETE',
                    data: { id: noteId },
                    success: function(response) {
                        if (response.success) {
                            alert('Note deleted successfully!');
                            // Refresh notes list
                            location.reload();
                        } else {
                            alert('Error deleting note: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Error deleting note');
                    }
                });
            }
        }

        $(document).ready(function() {
            initMap();
        });

        // Handle district filter changes
        $('input[name="district"]').change(function() {
            const selectedDistrict = $(this).val();
            if (selectedDistrict === 'all') {
                displayParcels(allParcels);
            } else {
                // Filter parcels by district (this would need actual district mapping)
                console.log('Filtering by district:', selectedDistrict);
                displayParcels(allParcels);
            }
        });

        // Initialize everything when page loads
        $(document).ready(function() {
            // Initialize drag functionality for all dialogs
            initializeDialogDrag();

            // Close dropdowns when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.header-dropdown').length) {
                    closeAllDropdowns();
                }
            });

            // Close modals when clicking outside (except property info modal)
            $(document).on('click', '.modal-overlay', function(e) {
                if (e.target === this && this.id !== 'propertyInfoModal') {
                    closeModal(this.id);
                }
            });
        });
