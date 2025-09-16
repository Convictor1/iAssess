// Tax Mapping – Google Maps client runtime (API-first, no mocks)
// Initializes Google map, basemap gallery, sidebar wiring, and renders parcels from API

(function () {
    document.addEventListener('DOMContentLoaded', function () {
        ensureGoogleApiLoaded()
            .then(() => { try { boot(); } catch (e) { console.error('Init failed:', e); } })
            .catch(err => console.error('Google API load failed:', err));
    });

    function ensureGoogleApiLoaded() {
        return new Promise((resolve, reject) => {
            if (window.google && window.google.maps && window.google.maps.drawing) return resolve();
            const key = (window.GOOGLE_KEY || '').trim();
            if (!key) return reject(new Error('GOOGLE_KEY missing'));
            const existing = Array.from(document.scripts || []).find(s => (s.src || '').includes('maps.googleapis.com/maps/api/js'));
            if (existing) { existing.addEventListener('load', resolve); existing.addEventListener('error', reject); return; }
            const s = document.createElement('script');
            s.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(key)}&libraries=places,drawing,geometry&v=weekly`;
            s.async = true; s.defer = true; s.onload = resolve; s.onerror = reject; document.head.appendChild(s);
        });
    }

    function boot() {
        try { window.TaxMapping = TaxMapping; } catch (_) { }
        TaxMapping.init();
    }

    const TaxMapping = {
        config: {
            baseUrl: (window.BASE_URL || '/'),
            apiUrl: (window.BASE_URL ? (window.BASE_URL.replace(/\/+$/, '/') + 'tax-mapping/') : '/tax-mapping/'),
            defaultCenter: { lat: 13.431197, lng: 123.415946 },
            defaultZoom: 13,
            minZoom: 10,
            maxZoom: 22,
            staticThumb: { size: '200x110', zoom: 12 },
            endpoints: { barangays: 'barangay-boundaries', city: 'city-boundary', subdivisions: 'subdivision-boundaries' },
            localGeojson: {
                barangays: (window.BASE_URL ? (window.BASE_URL.replace(/\/+$/, '/') + 'public/asset/iriga%20city%20barangays.geojson') : '/public/asset/iriga%20city%20barangays.geojson')
            }
        },

        map: null,
        overlays: { parcels: [], labels: [] },
        _activeBaseKey: null,
        propertyData: [],

        // Google optional layers
        trafficLayer: null,
        transitLayer: null,
        bicyclingLayer: null,

        // Drawing manager and user drawings
        drawingManager: null,
        drawings: [],
        selectedOverlay: null,

        // API data layers (google.maps.Data)
        dataLayers: {},
        legendEl: null,
        infoWindow: null,

        // Styled basemaps
        styles: {
            lightGray: [
                { elementType: 'geometry', stylers: [{ color: '#f5f5f5' }] },
                { elementType: 'labels.icon', stylers: [{ visibility: 'off' }] },
                { elementType: 'labels.text.fill', stylers: [{ color: '#616161' }] },
                { elementType: 'labels.text.stroke', stylers: [{ color: '#f5f5f5' }] },
                { featureType: 'administrative.land_parcel', elementType: 'labels.text.fill', stylers: [{ color: '#bdbdbd' }] },
                { featureType: 'poi', elementType: 'geometry', stylers: [{ color: '#eeeeee' }] },
                { featureType: 'poi', elementType: 'labels.text.fill', stylers: [{ color: '#757575' }] },
                { featureType: 'poi.park', elementType: 'geometry', stylers: [{ color: '#e5e5e5' }] },
                { featureType: 'poi.park', elementType: 'labels.text.fill', stylers: [{ color: '#9e9e9e' }] },
                { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#ffffff' }] },
                { featureType: 'road.arterial', elementType: 'labels.text.fill', stylers: [{ color: '#757575' }] },
                { featureType: 'road.highway', elementType: 'geometry', stylers: [{ color: '#dadada' }] },
                { featureType: 'road.highway', elementType: 'labels.text.fill', stylers: [{ color: '#616161' }] },
                { featureType: 'road.local', elementType: 'labels.text.fill', stylers: [{ color: '#9e9e9e' }] },
                { featureType: 'transit.line', elementType: 'geometry', stylers: [{ color: '#e5e5e5' }] },
                { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#c9c9c9' }] },
                { featureType: 'water', elementType: 'labels.text.fill', stylers: [{ color: '#9e9e9e' }] }
            ],
            darkGray: [
                { elementType: 'geometry', stylers: [{ color: '#242f3e' }] },
                { elementType: 'labels.text.stroke', stylers: [{ color: '#242f3e' }] },
                { elementType: 'labels.text.fill', stylers: [{ color: '#746855' }] },
                { featureType: 'administrative.locality', elementType: 'labels.text.fill', stylers: [{ color: '#d59563' }] },
                { featureType: 'poi', elementType: 'labels.text.fill', stylers: [{ color: '#d59563' }] },
                { featureType: 'poi.park', elementType: 'geometry', stylers: [{ color: '#263c3f' }] },
                { featureType: 'poi.park', elementType: 'labels.text.fill', stylers: [{ color: '#6b9a76' }] },
                { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#38414e' }] },
                { featureType: 'road', elementType: 'geometry.stroke', stylers: [{ color: '#212a37' }] },
                { featureType: 'road', elementType: 'labels.text.fill', stylers: [{ color: '#9ca5b3' }] },
                { featureType: 'road.highway', elementType: 'geometry', stylers: [{ color: '#746855' }] },
                { featureType: 'road.highway', elementType: 'geometry.stroke', stylers: [{ color: '#1f2835' }] },
                { featureType: 'road.highway', elementType: 'labels.text.fill', stylers: [{ color: '#f3d19c' }] },
                { featureType: 'transit', elementType: 'geometry', stylers: [{ color: '#2f3948' }] },
                { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#17263c' }] },
                { featureType: 'water', elementType: 'labels.text.fill', stylers: [{ color: '#515c6d' }] },
                { featureType: 'water', elementType: 'labels.text.stroke', stylers: [{ color: '#17263c' }] }
            ],
            retro: [
                { elementType: 'geometry', stylers: [{ color: '#ebe3cd' }] },
                { elementType: 'labels.text.fill', stylers: [{ color: '#523735' }] },
                { elementType: 'labels.text.stroke', stylers: [{ color: '#f5f1e6' }] },
                { featureType: 'administrative', elementType: 'geometry.stroke', stylers: [{ color: '#c9b2a6' }] },
                { featureType: 'poi.park', elementType: 'geometry.fill', stylers: [{ color: '#a5b076' }] },
                { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#f5f1e6' }] },
                { featureType: 'road.arterial', elementType: 'geometry', stylers: [{ color: '#fdfcf8' }] },
                { featureType: 'road.highway', elementType: 'geometry', stylers: [{ color: '#f8c967' }] },
                { featureType: 'water', elementType: 'geometry.fill', stylers: [{ color: '#b9d3c2' }] }
            ],
            noLabels: [ { elementType: 'labels', stylers: [{ visibility: 'off' }] } ]
        },

        init: function () {
            this.initMap();
            this.initHeaderSearch();
            this.installLegend();
            this.restoreLayerFlags();
            if (typeof this.setupDrawing === 'function') this.setupDrawing();
            this.wireSidebar();
            this.loadMapData();
        },

        initMap: function () {
            // Initialize Leaflet map
            this.map = L.map('map', {
                center: [this.config.defaultCenter.lat, this.config.defaultCenter.lng],
                zoom: this.config.defaultZoom,
                zoomControl: true,
                gestureHandling: true
            });

            // Add Google Maps layers using Leaflet.GridLayer.GoogleMutant
            const type = (window.DEFAULT_BASEMAP || 'satellite').toLowerCase();
            const mapTypeId = ({ satellite: 'satellite', hybrid: 'hybrid', terrain: 'terrain', roadmap: 'roadmap', streets: 'roadmap' })[type] || 'satellite';
            
            const googleLayer = L.gridLayer.googleMutant({
                type: mapTypeId,
                maxZoom: this.config.maxZoom,
                minZoom: this.config.minZoom
            });
            googleLayer.addTo(this.map);

            // Initialize Geoman controls
            this.map.pm.addControls({
                position: 'topleft',
                drawCircle: true,
                drawMarker: true,
                drawPolygon: true,
                drawPolyline: true,
                drawRectangle: true,
                editMode: true,
                dragMode: true,
                cutPolygon: true,
                removalMode: true,
                rotateMode: true,
            });

            // Style options for drawn shapes
            this.map.pm.setGlobalOptions({
                layerStyle: {
                    color: '#00aaff',
                    fillColor: '#00aaff',
                    fillOpacity: 0.2,
                    weight: 2
                },
                templineStyle: {
                    color: '#00aaff',
                },
                hintlineStyle: {
                    color: '#00aaff',
                    dashArray: [5, 5],
                }
            });

            // Event handlers for drawn and edited shapes
            this.map.on('pm:create', (e) => {
                const layer = e.layer;
                this.handleNewShape(layer);
            });

            this.map.on('pm:edit', (e) => {
                const layer = e.layer;
                this.handleShapeEdit(layer);
            });

            // Initialize other controls
            this.addMapControls();

            // Initialize traffic and other layers (if needed)
            this.trafficLayer = null; // Will implement if needed
            this.transitLayer = null;
            this.bicyclingLayer = null;

            // Create info window functionality using Leaflet popup
            this.infoWindow = L.popup();

            // Add double-click handler to show modal
            // Initialize property modal and drawing manager
            this.propertyModal = new bootstrap.Modal(document.getElementById('propertyInfoModal'));
            this.initDrawingManager();

            this.map.addListener('dblclick', (e) => {
                // Update modal content with clicked location info
                const lat = e.latLng.lat();
                const lng = e.latLng.lng();
                document.getElementById('modalCoordinates').textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                
                // Get location info using Geocoding service
                const geocoder = new google.maps.Geocoder();
                geocoder.geocode({ location: e.latLng }, (results, status) => {
                    if (status === 'OK' && results[0]) {
                        document.getElementById('modalLocation').textContent = results[0].formatted_address;
                    } else {
                        document.getElementById('modalLocation').textContent = 'Location information not available';
                    }
                });

                this.updateModalWithShapeInfo();
                this.propertyModal.show();
            });

            // Set up drawing tool buttons
            document.querySelectorAll('[data-draw-tool]').forEach(button => {
                button.addEventListener('click', () => {
                    const drawingType = button.getAttribute('data-draw-tool');
                    this.startDrawing(drawingType);
                    this.propertyModal.hide();
                });
            });

            // Set up style control handlers
            document.getElementById('modalStrokeColor').addEventListener('input', (e) => {
                if (this.selectedOverlay) {
                    this.selectedOverlay.setOptions({ strokeColor: e.target.value });
                }
            });

            document.getElementById('modalStrokeWidth').addEventListener('input', (e) => {
                if (this.selectedOverlay) {
                    this.selectedOverlay.setOptions({ strokeWeight: parseInt(e.target.value) });
                }
            });

            document.getElementById('modalFillColor').addEventListener('input', (e) => {
                if (this.selectedOverlay) {
                    this.selectedOverlay.setOptions({ fillColor: e.target.value });
                }
            });

            document.getElementById('modalFillOpacity').addEventListener('input', (e) => {
                if (this.selectedOverlay) {
                    this.selectedOverlay.setOptions({ fillOpacity: parseFloat(e.target.value) });
                }
            });

            // Delete shape button handler
            document.getElementById('modalDeleteShape').addEventListener('click', () => {
                if (this.selectedOverlay) {
                    this.selectedOverlay.setMap(null);
                    this.selectedOverlay = null;
                    this.propertyModal.hide();
                }
            });
        },

        initDrawingManager: function() {
            if (!this.drawingManager) {
                this.drawingManager = new google.maps.drawing.DrawingManager({
                    drawingMode: null,
                    drawingControl: false,
                    drawingControlOptions: {
                        position: google.maps.ControlPosition.TOP_CENTER,
                        drawingModes: [
                            google.maps.drawing.OverlayType.MARKER,
                            google.maps.drawing.OverlayType.POLYGON,
                            google.maps.drawing.OverlayType.RECTANGLE,
                            google.maps.drawing.OverlayType.CIRCLE
                        ]
                    },
                    markerOptions: { draggable: true },
                    polygonOptions: {
                        strokeColor: '#00aaff',
                        strokeWeight: 2,
                        fillColor: '#00aaff',
                        fillOpacity: 0.2,
                        editable: true,
                        draggable: true
                    },
                    rectangleOptions: {
                        strokeColor: '#00aaff',
                        strokeWeight: 2,
                        fillColor: '#00aaff',
                        fillOpacity: 0.2,
                        editable: true,
                        draggable: true
                    },
                    circleOptions: {
                        strokeColor: '#00aaff',
                        strokeWeight: 2,
                        fillColor: '#00aaff',
                        fillOpacity: 0.2,
                        editable: true,
                        draggable: true
                    }
                });
                
                this.drawingManager.setMap(this.map);

                // Handle completed shapes
                google.maps.event.addListener(this.drawingManager, 'overlaycomplete', (e) => {
                    const shape = e.overlay;
                    this.selectedOverlay = shape;
                    
                    // Add click listener to select shape
                    google.maps.event.addListener(shape, 'click', () => {
                        this.selectShape(shape);
                        this.updateModalWithShapeInfo();
                        this.propertyModal.show();
                    });

                    // Turn off drawing mode after shape is complete
                    this.drawingManager.setDrawingMode(null);
                    
                    // Show shape info in modal
                    this.updateModalWithShapeInfo();
                    this.propertyModal.show();
                });
            }
        },

        startDrawing: function(type) {
            const drawingMode = google.maps.drawing.OverlayType[type.toUpperCase()];
            this.drawingManager.setDrawingMode(drawingMode);
        },

        selectShape: function(shape) {
            if (this.selectedOverlay) {
                this.selectedOverlay.setEditable(false);
            }
            this.selectedOverlay = shape;
            shape.setEditable(true);
        },

        updateModalWithShapeInfo: function() {
            const deleteBtn = document.getElementById('modalDeleteShape');
            const styleControls = document.getElementById('styleControls');

            if (this.selectedOverlay) {
                const type = this.getShapeType(this.selectedOverlay);
                document.getElementById('modalPropertyType').textContent = type;

                // Update area calculation
                const area = this.calculateShapeArea(this.selectedOverlay);
                document.getElementById('modalArea').textContent = area ? `${area.toFixed(2)} hectares` : 'N/A';

                // Show style controls and delete button for shapes
                deleteBtn.style.display = '';
                styleControls.style.display = '';

                // Update style controls with current values
                if (this.selectedOverlay.strokeColor) {
                    document.getElementById('modalStrokeColor').value = this.selectedOverlay.strokeColor;
                }
                if (this.selectedOverlay.strokeWeight) {
                    document.getElementById('modalStrokeWidth').value = this.selectedOverlay.strokeWeight;
                }
                if (this.selectedOverlay.fillColor) {
                    document.getElementById('modalFillColor').value = this.selectedOverlay.fillColor;
                }
                if (this.selectedOverlay.fillOpacity != null) {
                    document.getElementById('modalFillOpacity').value = this.selectedOverlay.fillOpacity;
                }
            } else {
                document.getElementById('modalPropertyType').textContent = 'Unspecified';
                document.getElementById('modalArea').textContent = 'N/A';
                deleteBtn.style.display = 'none';
                styleControls.style.display = 'none';
            }
        },

        getShapeType: function(shape) {
            if (shape instanceof google.maps.Marker) return 'Marker';
            if (shape instanceof google.maps.Polygon) return 'Polygon';
            if (shape instanceof google.maps.Rectangle) return 'Rectangle';
            if (shape instanceof google.maps.Circle) return 'Circle';
            return 'Unknown Shape';
        },

        calculateShapeArea: function(shape) {
            if (shape instanceof google.maps.Polygon) {
                return google.maps.geometry.spherical.computeArea(shape.getPath()) / 10000; // Convert to hectares
            }
            if (shape instanceof google.maps.Rectangle) {
                const bounds = shape.getBounds();
                const ne = bounds.getNorthEast();
                const sw = bounds.getSouthWest();
                const path = [
                    { lat: ne.lat(), lng: ne.lng() },
                    { lat: ne.lat(), lng: sw.lng() },
                    { lat: sw.lat(), lng: sw.lng() },
                    { lat: sw.lat(), lng: ne.lng() }
                ];
                return google.maps.geometry.spherical.computeArea(path) / 10000;
            }
            if (shape instanceof google.maps.Circle) {
                return Math.PI * Math.pow(shape.getRadius(), 2) / 10000;
            }
            return null;
        },

        handleNewShape: function(layer) {
            // Get shape type
            let shapeType = this.getLayerType(layer);
            
            // Calculate area if applicable
            let area = this.calculateLayerArea(layer);
            
            // Add popup with information
            layer.bindPopup(this.createShapePopup(shapeType, area));
            
            // Store the shape in our layers collection
            if (!this.drawnItems) {
                this.drawnItems = new L.FeatureGroup().addTo(this.map);
            }
            this.drawnItems.addLayer(layer);
            
            // Add click handler for shape selection
            layer.on('click', (e) => {
                this.selectShape(layer);
                L.DomEvent.stopPropagation(e);
            });
        },

        handleShapeEdit: function(layer) {
            // Update area calculation and popup content
            let area = this.calculateLayerArea(layer);
            let shapeType = this.getLayerType(layer);
            layer.setPopupContent(this.createShapePopup(shapeType, area));
        },

        getLayerType: function(layer) {
            if (layer instanceof L.Marker) return 'Marker';
            if (layer instanceof L.Polygon) return 'Polygon';
            if (layer instanceof L.Rectangle) return 'Rectangle';
            if (layer instanceof L.Circle) return 'Circle';
            if (layer instanceof L.Polyline) return 'Line';
            return 'Shape';
        },

        calculateLayerArea: function(layer) {
            if (layer instanceof L.Polygon) {
                return L.GeometryUtil.geodesicArea(layer.getLatLngs()[0]) / 10000; // Convert to hectares
            }
            if (layer instanceof L.Circle) {
                return Math.PI * Math.pow(layer.getRadius(), 2) / 10000;
            }
            return null;
        },

        createShapePopup: function(type, area) {
            let content = `<div class="shape-popup">
                <strong>${type}</strong><br>`;
            if (area !== null) {
                content += `Area: ${area.toFixed(2)} hectares<br>`;
            }
            content += `<button class="btn btn-sm btn-outline-primary mt-2" onclick="TaxMapping.editShape(this)">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-outline-danger mt-2 ms-2" onclick="TaxMapping.deleteShape(this)">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>`;
            return content;
        },

        editShape: function(btn) {
            const layer = btn.closest('.leaflet-popup').layer;
            if (layer) {
                layer.pm.enable();
            }
        },

        deleteShape: function(btn) {
            const layer = btn.closest('.leaflet-popup').layer;
            if (layer && this.drawnItems) {
                this.drawnItems.removeLayer(layer);
            }
        },

        selectShape: function(layer) {
            if (this.selectedLayer) {
                this.selectedLayer.pm.disable();
            }
            this.selectedLayer = layer;
            layer.pm.enable();
        },

        addMapControls: function () {
            const ctrlDiv = document.createElement('div');
            ctrlDiv.style.background = '#fff'; ctrlDiv.style.border = '1px solid rgba(0,0,0,0.2)'; ctrlDiv.style.borderRadius = '2px';
            ctrlDiv.style.boxShadow = '0 1px 4px rgba(0,0,0,0.3)'; ctrlDiv.style.width = '40px'; ctrlDiv.style.height = '40px';
            ctrlDiv.style.display = 'grid'; ctrlDiv.style.placeItems = 'center'; ctrlDiv.style.cursor = 'pointer';
            ctrlDiv.style.marginRight = '8px'; ctrlDiv.style.marginBottom = '14px';
            const icon = document.createElement('div'); icon.title = 'Basemaps'; icon.innerHTML = '<i class="fas fa-layer-group"></i>';
            icon.style.fontSize = '16px'; icon.style.lineHeight = '1'; icon.style.pointerEvents = 'none';
            ctrlDiv.appendChild(icon);
            ctrlDiv.addEventListener('click', (e) => { e.preventDefault(); this.openBasemapGallery(); });
            this.map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(ctrlDiv);
        },

        // Styled basemap helper
        setStyledBasemap: function (key, styleArray) {
            if (!this.map.mapTypes.get(key)) {
                const smt = new google.maps.StyledMapType(styleArray, { name: key });
                this.map.mapTypes.set(key, smt);
            }
            this.map.setMapTypeId(key);
            this._activeBaseKey = key;
        },

        // GeoJSON Data layer helper
        _ensureDataLayer: function (key, styleOptions) {
            if (this.dataLayers[key]) return this.dataLayers[key];
            const dl = new google.maps.Data({ map: null });
            if (styleOptions) dl.setStyle(styleOptions);
            dl.addListener('click', (e) => {
                try {
                    const p = e.feature.getProperty || (()=>null);
                    const name = p.call(e.feature, 'ADM4_EN') || p.call(e.feature, 'name') || p.call(e.feature, 'barangay') || p.call(e.feature, 'brgy_name') || p.call(e.feature, 'label') || 'Feature';
                    this.infoWindow.setContent(`<div style="font-size:12px;"><strong>${name}</strong></div>`);
                    this.infoWindow.setPosition(e.latLng);
                    this.infoWindow.open(this.map);
                } catch(_) {}
            });
            const entry = { data: dl, loaded: false };
            this.dataLayers[key] = entry;
            return entry;
        },

        _toggleGeoJsonLayer: async function (key, on, endpointOrUrl, styleOptions) {
            const entry = this._ensureDataLayer(key, styleOptions);
            if (on) {
                try {
                    if (!entry.loaded) {
                        const isAbs = /^(https?:)?\//.test(endpointOrUrl);
                        const url = isAbs ? endpointOrUrl : `${this.config.apiUrl}${endpointOrUrl}`;
                        const res = await fetch(url);
                        if (!res.ok) throw new Error(`Fetch failed ${res.status}`);
                        const gj = await res.json();
                        entry.data.addGeoJson(gj);
                        entry.loaded = true;
                    }
                    entry.data.setMap(this.map);
                } catch (e) { console.warn('Layer load failed:', key, e); }
            } else {
                entry.data.setMap(null);
            }
            this.updateLegendVisibility();
            try { const flags = JSON.parse(localStorage.getItem('layer_flags') || '{}'); flags[key] = !!on; localStorage.setItem('layer_flags', JSON.stringify(flags)); } catch (_) {}
        },

        installLegend: function () {
            const el = document.createElement('div');
            el.style.position = 'absolute'; el.style.left = '10px'; el.style.bottom = '10px'; el.style.background = '#fff';
            el.style.border = '1px solid rgba(0,0,0,0.15)'; el.style.borderRadius = '6px'; el.style.padding = '6px 8px'; el.style.fontSize = '12px';
            el.style.boxShadow = '0 1px 3px rgba(0,0,0,0.2)'; el.style.zIndex = '500'; el.style.display = 'none';
            el.innerHTML = `
                <div class="mb-1 fw-semibold">Legend</div>
                <div class="d-flex align-items-center mb-1"><span style="display:inline-block;width:14px;height:2px;background:#2c7be5;margin-right:6px"></span> Barangay</div>
                <div class="d-flex align-items-center mb-1"><span style="display:inline-block;width:14px;height:2px;background:#6f42c1;margin-right:6px"></span> City Boundary</div>
                <div class="d-flex align-items-center"><span style="display:inline-block;width:14px;height:2px;background:#20c997;margin-right:6px"></span> Subdivision</div>`;
            const mapEl = document.getElementById('map');
            mapEl.appendChild(el);
            this.legendEl = el;
        },

        updateLegendVisibility: function () { const flags = (() => { try { return JSON.parse(localStorage.getItem('layer_flags') || '{}') || {}; } catch(_) { return {}; } })(); const any = !!(flags.brgy || flags.city || flags.subd); if (this.legendEl) this.legendEl.style.display = any ? '' : 'none'; },

        restoreLayerFlags: function () {
            const flags = (() => { try { return JSON.parse(localStorage.getItem('layer_flags') || '{}') || {}; } catch(_) { return {}; } })();
            if (flags.brgy) this._toggleGeoJsonLayer('brgy', true, this.config.localGeojson.barangays, { strokeColor: '#2c7be5', strokeWeight: 1, fillOpacity: 0 });
            if (flags.city) this._toggleGeoJsonLayer('city', true, this.config.endpoints.city, { strokeColor: '#6f42c1', strokeWeight: 2, fillOpacity: 0 });
            if (flags.subd) this._toggleGeoJsonLayer('subd', true, this.config.endpoints.subdivisions, { strokeColor: '#20c997', strokeWeight: 1, fillOpacity: 0 });
            this.updateLegendVisibility();
        },

        // Basemap/Data Layers gallery
        openBasemapGallery: function () {
            const host = document.createElement('div');
            host.style.minWidth = '520px';
            const bmItems = [
                {k:'hybrid', label:'Imagery with Labels'},
                {k:'satellite', label:'Imagery'},
                {k:'roadmap', label:'Streets'},
                {k:'terrain', label:'Topographic'},
                {k:'styled_light', label:'Light Gray Canvas (style)'},
                {k:'styled_dark', label:'Dark Gray Canvas (style)'},
                {k:'styled_retro', label:'National Geographic (style)'},
                {k:'styled_nolabels', label:'No Labels (style)'}
            ];
            host.innerHTML = `
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-basemaps" data-bs-toggle="tab" data-bs-target="#pane-basemaps" type="button" role="tab">Basemaps</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-layers" data-bs-toggle="tab" data-bs-target="#pane-layers" type="button" role="tab">Data Layers</button>
                    </li>
                </ul>
                <div class="tab-content p-2">
                    <div class="tab-pane fade show active" id="pane-basemaps" role="tabpanel">
                        <div class="row g-2">
                            ${bmItems.map(o => `
                            <div class="col-4">
                                <button class="btn w-100 p-0" data-k="${o.k}" style="border:1px solid #dee2e6;border-radius:6px;overflow:hidden;">
                                    <div style="height:86px;${this._thumbStyle(o.k)}display:flex;align-items:flex-end;justify-content:center;">
                                        <div style="background:rgba(255,255,255,.85);color:#212529;border-radius:4px;margin:8px;padding:2px 6px;font-size:12px;">${o.label}</div>
                                    </div>
                                </button>
                            </div>`).join('')}
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pane-layers" role="tabpanel">
                        <div class="list-group">
                            <div class="list-group-item">
                                <div class="fw-semibold mb-1">Google Layers</div>
                                <label class="d-flex align-items-center mb-1" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-traffic"> Traffic</label>
                                <label class="d-flex align-items-center mb-1" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-transit"> Transit</label>
                                <label class="d-flex align-items-center" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-bicycle"> Bicycling</label>
                            </div>
                            <div class="list-group-item mt-2">
                                <div class="fw-semibold mb-1">Administrative Layers</div>
                                <label class="d-flex align-items-center mb-1" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-brgy"> Barangays (Local)</label>
                                <label class="d-flex align-items-center mb-1" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-city"> City Boundary</label>
                                <label class="d-flex align-items-center" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-subd"> Subdivisions</label>
                            </div>
                            <div class="list-group-item mt-2">
                                <label class="d-flex align-items-center" style="cursor:pointer;"><input class="form-check-input me-2" type="checkbox" id="gl-parcels"> Parcels</label>
                            </div>
                        </div>
                    </div>
                </div>`;

            const dlg = Dialogs.open('gm_gallery', 'Map Gallery', host);

            host.querySelectorAll('button[data-k]').forEach(b => b.addEventListener('click', () => {
                const k = b.getAttribute('data-k');
                if (k === 'styled_dark') this.setStyledBasemap(k, this.styles.darkGray);
                else if (k === 'styled_light') this.setStyledBasemap(k, this.styles.lightGray);
                else if (k === 'styled_retro') this.setStyledBasemap(k, this.styles.retro);
                else if (k === 'styled_nolabels') this.setStyledBasemap(k, this.styles.noLabels);
                else { this.map.setMapTypeId(k); this._activeBaseKey = k; }
                Dialogs.close('gm_gallery');
            }));

            const flags = (() => { try { return JSON.parse(localStorage.getItem('layer_flags') || '{}') || {}; } catch(_) { return {}; } })();
            const setChecked = (id, on) => { const el = host.querySelector('#' + id); if (el) el.checked = !!on; };
            setChecked('gl-traffic', !!(this.trafficLayer && this.trafficLayer.getMap()));
            setChecked('gl-transit', !!(this.transitLayer && this.transitLayer.getMap()));
            setChecked('gl-bicycle', !!(this.bicyclingLayer && this.bicyclingLayer.getMap()));
            setChecked('gl-brgy', !!flags.brgy);
            setChecked('gl-city', !!flags.city);
            setChecked('gl-subd', !!flags.subd);
            setChecked('gl-parcels', (this.overlays.parcels || []).some(p => !!p.getMap()));

            host.querySelector('#gl-traffic')?.addEventListener('change', (e) => this.toggleTraffic(e.target.checked));
            host.querySelector('#gl-transit')?.addEventListener('change', (e) => this.toggleTransit(e.target.checked));
            host.querySelector('#gl-bicycle')?.addEventListener('change', (e) => this.toggleBicycling(e.target.checked));

            host.querySelector('#gl-brgy')?.addEventListener('change', (e) => this._toggleGeoJsonLayer('brgy', e.target.checked, this.config.localGeojson.barangays, { strokeColor: '#2c7be5', strokeWeight: 1, fillOpacity: 0 }));
            host.querySelector('#gl-city')?.addEventListener('change', (e) => this._toggleGeoJsonLayer('city', e.target.checked, this.config.endpoints.city, { strokeColor: '#6f42c1', strokeWeight: 2, fillOpacity: 0 }));
            host.querySelector('#gl-subd')?.addEventListener('change', (e) => this._toggleGeoJsonLayer('subd', e.target.checked, this.config.endpoints.subdivisions, { strokeColor: '#20c997', strokeWeight: 1, fillOpacity: 0 }));

            host.querySelector('#gl-parcels')?.addEventListener('change', (e) => this._toggleOverlay('parcels', e.target.checked));

            if (flags.brgy) this._toggleGeoJsonLayer('brgy', true, this.config.localGeojson.barangays, { strokeColor: '#2c7be5', strokeWeight: 1, fillOpacity: 0 });
            if (flags.city) this._toggleGeoJsonLayer('city', true, this.config.endpoints.city, { strokeColor: '#6f42c1', strokeWeight: 2, fillOpacity: 0 });
            if (flags.subd) this._toggleGeoJsonLayer('subd', true, this.config.endpoints.subdivisions, { strokeColor: '#20c997', strokeWeight: 1, fillOpacity: 0 });

            return dlg;
        },

        _previewBg: function (key) {
            switch (key) {
                case 'hybrid': return 'linear-gradient(135deg,#2f3542,#57606f)';
                case 'satellite': return 'linear-gradient(135deg,#233,#466)';
                case 'terrain': return 'linear-gradient(135deg,#86b568,#4e7d3a)';
                case 'styled_dark': return 'linear-gradient(135deg,#1f2a34,#2f3e4e)';
                case 'styled_light': return 'linear-gradient(135deg,#e9ecef,#ced4da)';
                case 'styled_retro': return 'linear-gradient(135deg,#e7ddc8,#d2c2a7)';
                case 'styled_nolabels': return 'linear-gradient(135deg,#f8f9fa,#e9ecef)';
                default: return 'linear-gradient(135deg,#e9ecef,#ced4da)';
            }
        },
        _thumbStyle: function (key) {
            const hasKey = !!(window.GOOGLE_KEY && String(window.GOOGLE_KEY).trim());
            if (!hasKey) return `background:${this._previewBg(key)};`;
            const c = this.config.defaultCenter; const z = this.config.staticThumb.zoom; const size = this.config.staticThumb.size;
            let url = `https://maps.googleapis.com/maps/api/staticmap?center=${encodeURIComponent(c.lat+","+c.lng)}&zoom=${z}&size=${encodeURIComponent(size)}&scale=2`;
            if (key === 'roadmap' || key === 'terrain' || key === 'satellite' || key === 'hybrid') {
                url += `&maptype=${key}`;
            } else {
                url += `&maptype=roadmap`;
                let styleKey = null;
                if (key === 'styled_light') styleKey = 'lightGray';
                else if (key === 'styled_dark') styleKey = 'darkGray';
                else if (key === 'styled_retro') styleKey = 'retro';
                else if (key === 'styled_nolabels') styleKey = 'noLabels';
                if (styleKey && this.styles[styleKey]) {
                    url += this._styleToStaticParams(this.styles[styleKey]);
                }
            }
            url += `&key=${encodeURIComponent(window.GOOGLE_KEY)}`;
            return `background-image:url('${url}');background-size:cover;background-position:center;`;
        },
        _styleToStaticParams: function (styleArray) {
            try {
                return (styleArray || []).map(rule => {
                    const parts = [];
                    if (rule.featureType) parts.push(`feature:${encodeURIComponent(rule.featureType)}`); else parts.push('feature:all');
                    if (rule.elementType) parts.push(`element:${encodeURIComponent(rule.elementType)}`); else parts.push('element:all');
                    (rule.stylers || []).forEach(st => {
                        const k = Object.keys(st)[0]; const v = st[k];
                        if (k === 'color' && typeof v === 'string') { const hex = v.replace('#',''); parts.push(`color:0x${hex}`); }
                        else if (k === 'visibility') { parts.push(`visibility:${encodeURIComponent(v)}`); }
                        else if (['saturation','lightness','gamma','weight'].includes(k)) { parts.push(`${k}:${encodeURIComponent(v)}`); }
                        else if (k === 'hue') { parts.push(`hue:${encodeURIComponent(v)}`); }
                        else if (k === 'invert_lightness') { parts.push(`invert_lightness:${v ? 'true' : 'false'}`); }
                    });
                    return `&style=${parts.join('|')}`;
                }).join('');
            } catch (_) { return ''; }
        },

        // Header search (Google Places Autocomplete)
        initHeaderSearch: function () {
            const input = document.getElementById('gmHeaderSearch');
            if (!input || !window.google || !google.maps.places) return;
            const ac = new google.maps.places.Autocomplete(input, { fields: ['geometry','name','formatted_address'], types: ['geocode'] });
            ac.addListener('place_changed', () => {
                const place = ac.getPlace();
                if (!place || !place.geometry || !place.geometry.location) return;
                const loc = place.geometry.location;
                this.map.panTo(loc);
                if (place.geometry.viewport) this.map.fitBounds(place.geometry.viewport); else this.map.setZoom(Math.max(16, this.map.getZoom()));
            });
            const clearBtn = document.getElementById('gmHeaderClear');
            if (clearBtn) clearBtn.addEventListener('click', () => { input.value = ''; input.focus(); });
        },

        // Data loading (unchanged below)
        loadMapData: function () {
            let filters = {};
            try { filters = JSON.parse(localStorage.getItem('taxmap_filters') || '{}') || {}; } catch(_) {}
            try {
                const b = this.map.getBounds && this.map.getBounds();
                if (b) {
                    const sw = b.getSouthWest(), ne = b.getNorthEast();
                    filters.bounds = JSON.stringify({ sw: { lat: sw.lat(), lng: sw.lng() }, ne: { lat: ne.lat(), lng: ne.lng() } });
                }
            } catch (_) {}
            this.loadRealPropertyData(filters).catch(e => console.warn(e));
        },

        loadRealPropertyData: function (params = {}) {
            const usp = new URLSearchParams();
            Object.entries(params).forEach(([k, v]) => { if (v !== undefined && v !== null && v !== '') usp.append(k, v); });
            const url = `${this.config.apiUrl}getProperties${usp.toString() ? `?${usp.toString()}` : ''}`;
            return fetch(url)
                .then(r => r.json())
                .then(data => {
                    if (!data || !data.success) throw new Error('Failed to load properties');
                    this.propertyData = (data.parcels || []).map(p => ({
                        id: p.id,
                        pin: p.pin,
                        owner: p.owner_name,
                        address: p.street_address,
                        propertyType: p.property_type,
                        assessedValue: Number(p.assessed_value || 0),
                        coordinates: this.parseGeometry(p.geometry)
                    }));
                    this.renderProperties();
                });
        },

        parseGeometry: function (geometry) {
            try {
                if (geometry && geometry.type === 'Polygon' && geometry.coordinates && geometry.coordinates[0]) {
                    return geometry.coordinates[0].map(([lng, lat]) => [lat, lng]);
                }
            } catch (_) { }
            const c = this.config.defaultCenter; return [ [c.lat, c.lng], [c.lat, c.lng+0.001], [c.lat+0.001, c.lng+0.001], [c.lat+0.001, c.lng] ];
        },

        renderProperties: function () {
            (this.overlays.parcels || []).forEach(g => { try { g.setMap(null); } catch(_){} });
            this.overlays.parcels = [];
            (this.propertyData || []).forEach(p => {
                if (!Array.isArray(p.coordinates) || p.coordinates.length < 3) return;
                const path = p.coordinates.map(([lat,lng]) => ({ lat, lng }));
                const poly = new google.maps.Polygon({ paths: path, strokeColor: '#3498db', strokeOpacity: 1, strokeWeight: 2, fillOpacity: 0 });
                poly.setMap(this.map);
                const infowin = new google.maps.InfoWindow({ content: `<div><strong>PIN:</strong> ${p.pin || ''}<br/><strong>Owner:</strong> ${p.owner || ''}</div>` });
                google.maps.event.addListener(poly, 'click', (e) => { infowin.setPosition(e.latLng); infowin.open(this.map); });
                this.overlays.parcels.push(poly);
            });
        },

        updateParcelLabels: function () {},

        // Sidebar wiring (search/filters/tools)
        wireSidebar: function () {
            const panel = document.querySelector('.control-panel');
            const btn = document.getElementById('toggleSidebar');
            if (btn && panel) {
                const saved = localStorage.getItem('sidebar_collapsed');
                if (saved === '1') panel.classList.add('collapsed');
                btn.onclick = () => { panel.classList.toggle('collapsed'); localStorage.setItem('sidebar_collapsed', panel.classList.contains('collapsed') ? '1' : '0'); };
            }
            const apply = () => this.applySearchAndFilters();
            const s = document.getElementById('propertySearch'); if (s) s.addEventListener('keydown', (e) => { if (e.key === 'Enter') apply(); });
            const sBtn = document.getElementById('searchApplyBtn'); if (sBtn) sBtn.addEventListener('click', apply);
            const fApply = document.getElementById('filterApplyBtn'); if (fApply) fApply.addEventListener('click', apply);
            const fReset = document.getElementById('filterResetBtn'); if (fReset) fReset.addEventListener('click', () => this.resetFilters());
            const chk = (id, key) => { const el = document.getElementById(id); if (!el) return; el.addEventListener('change', () => this._toggleOverlay(key, !!el.checked)); };
            chk('layerParcels', 'parcels');
            const on = (id, fn) => { const el = document.getElementById(id); if (el) el.addEventListener('click', fn); };
            on('menuMeasure', () => this.toggleMeasureTool && this.toggleMeasureTool());
            on('menuBuffer', () => this.showFloatingDialog && this.showFloatingDialog());
            on('menuDrawShapes', () => this.showDrawShapesPanel());
            on('menuStreetView', () => this.toggleStreetView && this.toggleStreetView());
            on('menuPrint', () => this.printMap ? this.printMap() : window.print());
            on('menuSaveImage', () => window.print());
        },

        showDrawShapesPanel: function () {
            const panel = document.getElementById('drawShapesPanel'); if (!panel) return;
            panel.style.display = '';
            // center
            const mapEl = document.getElementById('map');
            const mw = mapEl.clientWidth, mh = mapEl.clientHeight;
            const pw = 640, ph = 160; // approx
            panel.style.position = 'absolute';
            panel.style.left = Math.max(10, Math.round((mw - pw) / 2)) + 'px';
            panel.style.top = Math.max(60, Math.round((mh - ph) / 2)) + 'px';
            const closeBtn = document.getElementById('closeDrawShapesPanel');
            if (closeBtn) closeBtn.onclick = () => { panel.style.display = 'none'; };
            const minBtn = document.getElementById('minimizeDrawShapesPanel');
            if (minBtn) minBtn.onclick = () => {
                const body = panel.querySelector('.draw-shapes-body');
                const foot = panel.querySelector('.draw-shapes-footer');
                const isHidden = body.style.display === 'none';
                body.style.display = isHidden ? '' : 'none';
                foot.style.display = isHidden ? '' : 'none';
            };
            // make draggable by header
            const header = document.getElementById('drawShapesHeader');
            if (header) {
                let dragging = false, sx = 0, sy = 0, sl = 0, st = 0;
                const onMove = (e) => { if (!dragging) return; const dx = (e.clientX - sx), dy = (e.clientY - sy); panel.style.left = (sl + dx) + 'px'; panel.style.top = (st + dy) + 'px'; };
                const onUp = () => { dragging = false; document.removeEventListener('mousemove', onMove); document.removeEventListener('mouseup', onUp); };
                header.onmousedown = (e) => { dragging = true; sx = e.clientX; sy = e.clientY; sl = panel.offsetLeft; st = panel.offsetTop; document.addEventListener('mousemove', onMove); document.addEventListener('mouseup', onUp); };
            }
            // wire draw tool buttons
            const tool = (name) => { const el = document.querySelector(`button[data-draw="${name}"]`); if (el) el.onclick = () => this.startDrawing(name); };
            tool('Marker'); tool('Line'); tool('Rectangle'); tool('Circle'); tool('Polygon');
            // edit/delete events
            const editBtn = document.getElementById('btnEditMode'); if (editBtn) editBtn.onclick = () => { if (this.selectedOverlay && this.selectedOverlay.setEditable) this.selectedOverlay.setEditable(true); };
            const finishBtn = document.getElementById('btnFinishMode'); if (finishBtn) finishBtn.onclick = () => { if (this.selectedOverlay && this.selectedOverlay.setEditable) this.selectedOverlay.setEditable(false); };
            const delBtn = document.getElementById('btnDeleteSelected'); if (delBtn) delBtn.onclick = () => this.deleteSelected();
            const delAllBtn = document.getElementById('btnDeleteAll'); if (delAllBtn) delAllBtn.onclick = () => this.deleteAllDrawings();
            // style inputs -> live apply to selected
            const live = (id, ev = 'input') => { const el = document.getElementById(id); if (el) el.addEventListener(ev, () => this.applyStyleToSelected()); };
            live('strokeColorInput'); live('fillColorInput'); live('fillOpacityInput'); live('strokeWidthInput', 'change');
        },

        applySearchAndFilters: function () {
            const q = (document.getElementById('propertySearch')?.value || '').trim();
            let type = (document.getElementById('filterType')?.value || '').trim(); if (type === 'all') type = '';
            const payment = (document.getElementById('filterPayment')?.value || '').trim();
            const min = document.getElementById('filterAssessedMin')?.value || '';
            const max = document.getElementById('filterAssessedMax')?.value || '';
            try { localStorage.setItem('taxmap_filters', JSON.stringify({ q, type, payment, min, max })); } catch (_) {}
            this.loadMapData();
        },

        resetFilters: function () {
            const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
            setVal('filterType', ''); setVal('filterPayment', ''); setVal('filterAssessedMin', ''); setVal('filterAssessedMax', '');
            try { localStorage.removeItem('taxmap_filters'); } catch (_) {}
            this.loadMapData();
        },

        _toggleOverlay: function (key, on) {
            if (key === 'parcels') { (this.overlays.parcels || []).forEach(p => p.setMap(on ? this.map : null)); }
        },

        // Google data layers toggles
        toggleTraffic: function (on) { if (!this.trafficLayer) return; this.trafficLayer.setMap(on ? this.map : null); },
        toggleTransit: function (on) { if (!this.transitLayer) return; this.transitLayer.setMap(on ? this.map : null); },
        toggleBicycling: function (on) { if (!this.bicyclingLayer) return; this.bicyclingLayer.setMap(on ? this.map : null); },

        // Simple Street View toggle
        toggleStreetView: function () { const sv = this.map.getStreetView(); if (sv.getVisible()) { sv.setVisible(false); return; } sv.setPosition(this.map.getCenter()); sv.setVisible(true); }
    };

    // Simple dialog manager used by gallery
    const Dialogs = {
        _z: 10000,
        _store: {},
        open: function (id, title, contentEl) {
            let el = this._store[id];
            if (!el) {
                el = document.createElement('div'); el.className = 'floating-dialog'; el.style.display = 'none'; el.style.left = '50%'; el.style.top = '120px'; el.style.transform = 'translateX(-50%)'; el.style.minWidth = '280px'; el.style.zIndex = ++this._z;
                const head = document.createElement('div'); head.className = 'floating-dialog-header'; head.innerHTML = `<div class="floating-dialog-title">${title}</div>`;
                const ctrls = document.createElement('div'); ctrls.className = 'floating-dialog-controls';
                const btnClose = document.createElement('button'); btnClose.innerHTML = '<i class="fas fa-times"></i>'; btnClose.title = 'Close';
                ctrls.appendChild(btnClose); head.appendChild(ctrls);
                const body = document.createElement('div'); body.className = 'floating-dialog-body';
                el.appendChild(head); el.appendChild(body);
                document.body.appendChild(el);
                btnClose.onclick = () => this.close(id);
                this._store[id] = el;
            }
            const body = el.querySelector('.floating-dialog-body'); body.innerHTML = ''; if (contentEl) body.appendChild(contentEl);
            el.style.display = 'block'; el.style.zIndex = ++this._z;
            return { root: el, body: el.querySelector('.floating-dialog-body') };
        },
        close: function (id) { const el = this._store[id]; if (!el) return; el.style.display = 'none'; }
    };
})();


