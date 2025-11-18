// Professional GIS interface with basemap selection, drawing tools, and property management

(function () {
    // Silence console.log within this module to avoid noisy debug output
    // Keep warnings and errors intact for visibility
    const console = Object.assign({}, window.console, { log: function () {} });
    document.addEventListener('DOMContentLoaded', function () {
        try { 
            boot(); 
        } catch (e) { 
            console.error('Tax Mapping initialization failed:', e); 
        }
    });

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
            },
            
        },

        // Transparency slider handler: applies 0..1 fillOpacity and syncs UI preset
        handleTransparencySlider: function(e) {
            const raw = parseFloat(e?.target?.value ?? '0');
            const value = Math.max(0, Math.min(1, isNaN(raw) ? 0 : raw));
            const layer = this.selectedOverlay || this.selectedLayer || this._shapeForSave?.layer;
            if (layer && typeof layer.setStyle === 'function') {
                try { layer.setStyle({ fillOpacity: value }); } catch(_) {}
            }
            // Old modal reference removed
            // Percentage field removed
            // Update CSS var for track fill percentage
            const pct = Math.round(value * 100);
            // Old modal reference removed
        },

        // Transparency numeric input handler removed
        handleTransparencyNumber: function() {},

        map: null,
        overlays: { parcels: [], labels: [] },
        brgyLayer: null,
        brgyLabelLayer: null,
        loadingEl: null,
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
            // Wait for Bootstrap to be fully loaded
            if (typeof bootstrap === 'undefined') {
                console.warn('Bootstrap not loaded, retrying in 100ms...');
                setTimeout(() => this.init(), 100);
                return;
            }
            // Warn if GOOGLE_KEY missing and fall back to OSM basemap later
            if (!window.GOOGLE_KEY) {
                console.warn('Google Maps API key not configured. Falling back to OSM basemap.');
            }
            this.initMap();
            this.installLegend();
            this.restoreLayerFlags();
            if (typeof this.setupDrawing === 'function') this.setupDrawing();
            this.wireControls();
            this.loadMapData();
        },

        initMap: function () {
            // Initialize Leaflet map
            this.map = L.map('map', {
                center: [this.config.defaultCenter.lat, this.config.defaultCenter.lng],
                zoom: this.config.defaultZoom,
                zoomControl: true,
                gestureHandling: true,
                doubleClickZoom: false
            });

            // Initialize basemap layers
            this.initializeBasemapLayers();
            
            // Add default basemap - always use OpenStreetMap as default
            let type = 'osm'; // Force OpenStreetMap as default
            try {
                this.changeBasemap(type);
            } catch (err) {
                console.warn('Basemap change failed, switching to OSM', err);
                try { this.changeBasemap('osm'); } catch(_) {}
            }

            // Remove duplicate basemap controls: we use the FAB/offcanvas exclusively
            // Previous Leaflet Layers/Basemaps control initialization was removed to prevent duplicates.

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
                },
                // Ignore layers marked with pmIgnore
                ignoreMarkers: true,
                ignorePolylines: true
            });

            // Event handlers for drawn and edited shapes (pm:create handled in initDrawingManager)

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

            // Initialize drawing manager
            this.initDrawingManager();

            // Remove global map dblclick handler to avoid opening modal without a selected shape
            // Property modal is now opened only by dblclick on a drawn layer

            // Set up drawing tool buttons
            document.querySelectorAll('[data-draw-tool]').forEach(button => {
                button.addEventListener('click', () => {
                    const drawingType = button.getAttribute('data-draw-tool');
                    this.startDrawing(drawingType);
                });
            });

            // Cache loading spinner element
            this.loadingEl = document.getElementById('loadingSpinner');

            // Style control handlers removed - using new property registration modal

            // Old modal handlers removed - using new property registration modal


        },


        // handleNewShape defined later in file (single authoritative version)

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
                try { return L.GeometryUtil.geodesicArea(layer.getLatLngs()[0]); } catch(_) { return null; }
            }
            if (layer instanceof L.Circle) {
                return Math.PI * Math.pow(layer.getRadius(), 2);
            }
            return null;
        },

        createShapePopup: function(type, area) {
            let content = `<div class="shape-popup">
                <strong>${type}</strong>`;
            if (area !== null) {
                const sqm = area; const ha = sqm/10000; const ac = sqm*0.000247105;
                content += `<div>Area: ${sqm.toFixed(2)} m² (${ha.toFixed(4)} ha, ${ac.toFixed(4)} ac)</div>`;
            }
            content += `</div>`;
            return content;
        },

        // Old modal function removed - using new property registration modal

        // Naive barangay lookup using current GeoJSON layer bounds
        lookupBarangayByPoint: function(latlng) {
            try {
                const pt = L.latLng(latlng.lat, latlng.lng);
                const brgy = this.ensureBarangayLayer();
                let name = null;
                brgy.eachLayer(poly => { if (name) return; if (poly.getBounds().contains(pt)) { name = poly.feature?.properties?.ADM4_EN || null; } });
                return name;
            } catch(_) { return null; }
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




        // Initialize drawing manager for Leaflet-Geoman
        initDrawingManager: function () {
            if (!this.drawnItems) {
                this.drawnItems = new L.FeatureGroup().addTo(this.map);
            }

            // Ensure created layers go to our feature group and can be selected
            this.map.on('pm:create', (e) => {
                const layer = e.layer;
                // Finish drawing mode immediately to avoid ghost preview
                try { this.map.pm.disableDraw(); } catch(_) {}
                // Route by shape
                if (e.shape === 'Polygon') {
                    this.handleNewShape(e);
                } else if (e.shape === 'Rectangle') {
                    this.handleNewRectangle(layer);
                } else if (e.shape === 'Circle') {
                    this.handleNewCircle(layer);
                } else if (e.shape === 'Line') {
                    this.handleNewPolyline(layer);
                } else if (e.shape === 'CircleMarker') {
                    this.handleNewCircleMarker(layer);
                } else {
                    this.handleNewShape(e);
                }
            });

            // Live measurement while drawing
            this._liveMeasure = { workingLayer: null, shape: null, handlers: [] };

            this.map.on('pm:drawstart', (e) => {
                this._liveMeasure.workingLayer = e.workingLayer;
                this._liveMeasure.shape = e.shape;
                // Bind a permanent tooltip for live readout
                try {
                    e.workingLayer.bindTooltip('…', { permanent: true, direction: 'center', className: 'measure-tooltip' });
                } catch(_) {}

                const update = () => this.updateLiveMeasurement();
                const wl = e.workingLayer;
                const h = [];
                if (wl && wl.on) {
                    wl.on('pm:vertexadded', update); h.push(['pm:vertexadded', update]);
                    wl.on('pm:markerdrag', update); h.push(['pm:markerdrag', update]);
                    wl.on('pm:snap', update); h.push(['pm:snap', update]);
                    wl.on('pm:unsnap', update); h.push(['pm:unsnap', update]);
                    wl.on('update', update); h.push(['update', update]);
                }
                // mousemove also helps for circle/rectangle live radius
                const mm = () => this.updateLiveMeasurement();
                this.map.on('mousemove', mm); h.push(['_mm', mm]);
                this._liveMeasure.handlers = h;
                this.updateLiveMeasurement();
            });

            this.map.on('pm:drawend', () => {
                // Clean up handlers but keep final tooltip for a moment (will be replaced by finalize handlers)
                const { workingLayer: wl, handlers: h } = this._liveMeasure;
                if (h && h.length) {
                    h.forEach(([evt, fn]) => {
                        if (evt === '_mm') this.map.off('mousemove', fn);
                        else if (wl && wl.off) wl.off(evt, fn);
                    });
                }
                this._liveMeasure = { workingLayer: null, shape: null, handlers: [] };
            });
        },

        // Start drawing a specific geometry type using Leaflet-Geoman
        startDrawing: function (type) {
            const mapTypeToPm = {
                'Marker': 'Marker',
                'Line': 'Line',
                'Polyline': 'Line',
                'Rectangle': 'Rectangle',
                'Circle': 'Circle',
                'Polygon': 'Polygon'
            };
            const pmType = mapTypeToPm[type] || 'Polygon';
            if (this.map && this.map.pm && typeof this.map.pm.enableDraw === 'function') {
                this.map.pm.enableDraw(pmType, {
                    snappable: true,
                    snapDistance: 20
                });
            }
        },

        // Enable edit mode for all drawn layers
        enableEditMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.enableGlobalEditMode(); } catch (_) {}
        },

        // Disable edit mode
        disableEditMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.disableGlobalEditMode(); } catch (_) {}
        },

        // Enable drag (move) mode for layers
        enableDragMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.enableGlobalDragMode(); } catch (_) {}
        },

        disableDragMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.disableGlobalDragMode(); } catch (_) {}
        },

        // Enable removal (delete) mode
        enableRemovalMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.enableGlobalRemovalMode(); } catch (_) {}
        },

        disableRemovalMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.disableGlobalRemovalMode(); } catch (_) {}
        },

        // Enable polygon cut mode
        enableCutMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.enableGlobalCutMode(); } catch (_) {}
        },

        disableCutMode: function () {
            if (!this.map || !this.map.pm) return;
            try { this.map.pm.disableGlobalCutMode(); } catch (_) {}
        },

        // Enable rotate mode (if available in Geoman version)
        enableRotateMode: function () {
            if (!this.map || !this.map.pm || !this.map.pm.enableGlobalRotateMode) return;
            try { this.map.pm.enableGlobalRotateMode(); } catch (_) {}
        },

        disableRotateMode: function () {
            if (!this.map || !this.map.pm || !this.map.pm.disableGlobalRotateMode) return;
            try { this.map.pm.disableGlobalRotateMode(); } catch (_) {}
        },

        // Create parcel via API
        createParcel: async function (payload) {
            try {
                const res = await fetch(this.config.baseUrl + 'tax-mapping/parcels', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify(payload)
                });
                return await res.json();
            } catch (e) {
                return { success: false, message: e.message };
            }
        },

        // Persist a geometry change for a given parcel id via API
        saveParcelGeometry: async function (parcelId, geojson) {
            try {
                const res = await fetch(this.config.baseUrl + 'tax-mapping/parcels/' + parcelId, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ geometry: geojson })
                });
                return await res.json();
            } catch (e) { return { success: false, message: e.message }; }
        },

        // Soft-delete a parcel via API
        deleteParcelById: async function (parcelId) {
            try {
                const res = await fetch(this.config.baseUrl + 'tax-mapping/parcels/' + parcelId, { method: 'DELETE', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                return await res.json();
            } catch (e) { return { success: false, message: e.message }; }
        },

        // Wire Geoman edit/cut/remove events to persist
        bindGeomanPersistence: function () {
            if (!this.map || !this.map.pm) return;
            const map = this.map;

            const getParcelId = (layer) => {
                try { return layer?.feature?.properties?.id || layer?.options?.parcelId || null; } catch (_) { return null; }
            };
            const restoreLayerFromGeoJSON = (gj, parcelId) => {
                try {
                    const restored = L.geoJSON(gj);
                    restored.eachLayer((l) => { try { l.options.parcelId = parcelId; } catch (_) {} map.addLayer(l); });
                } catch (_) {}
            };
            const persistGeometry = async (layer) => {
                const parcelId = getParcelId(layer);
                if (!parcelId) return;
                const gj = layer.toGeoJSON();
                const res = await TaxMapping.saveParcelGeometry(parcelId, gj.geometry);
                if (!res?.success) console.warn('Persist geometry failed', res);
            };

            map.on('pm:edit', (e) => void persistGeometry(e.layer));
            map.on('pm:cut', (e) => void persistGeometry(e.originalLayer));
            map.on('pm:remove', async (e) => {
                const layer = e.layer;
                const parcelId = getParcelId(layer);
                if (!parcelId) return;
                const gj = layer.toGeoJSON();
                const confirmed = window.confirm('Delete this parcel permanently? This action cannot be undone.');
                if (!confirmed) { restoreLayerFromGeoJSON(gj, parcelId); return; }
                const res = await TaxMapping.deleteParcelById(parcelId);
                if (!res?.success) console.warn('Persist delete failed', res);
            });
        },

        // Apply current style inputs (if present) to the selected layer
        applyStyleToSelected: function () {
            const layer = this.selectedOverlay || this.selectedLayer;
            if (!layer) return;

            const strokeColor = document.getElementById('strokeColorInput')?.value || '#3388ff';
            const fillColor = document.getElementById('fillColorInput')?.value || '#3388ff';
            const fillOpacity = parseFloat(document.getElementById('fillOpacityInput')?.value || '0.2');
            const weight = parseInt(document.getElementById('strokeWidthInput')?.value || '2', 10);

            if (typeof layer.setStyle === 'function') {
                layer.setStyle({ color: strokeColor, fillColor, fillOpacity, weight });
            }
        },

        // Bind pm:create to persist new geometry when Finish is clicked
        bindCreatePersistence: function () {
            if (!this.map) return;
            const map = this.map;
            map.on('pm:create', async (e) => {
                const layer = e.layer;
                const existingId = (layer?.feature?.properties?.id || layer?.options?.parcelId || null);
                const gj = layer.toGeoJSON();

                if (existingId) {
                    const res = await TaxMapping.saveParcelGeometry(existingId, gj.geometry);
                    if (!res?.success) console.warn('Persist new geometry (existing) failed', res);
                    return;
                }

                if (typeof TaxMapping.onGeometryFinished === 'function') {
                    const meta = await TaxMapping.onGeometryFinished(gj);
                    if (meta && meta.user_id && meta.pin) {
                        const payload = { ...meta, geometry: gj.geometry };
                        const res = await TaxMapping.createParcel(payload);
                        if (res?.success && res?.id) { try { layer.options.parcelId = res.id; } catch (_) {} }
                        else { console.warn('Create parcel failed', res); }
                        return;
                    }
                }

                console.warn('No parcel id or metadata to persist new geometry. Provide TaxMapping.onGeometryFinished(meta).');
            });
        },

        // Delete currently selected drawing
        deleteSelected: function () {
            const layer = this.selectedOverlay || this.selectedLayer;
            if (!layer) return;
            try {
                if (this.drawnItems && this.drawnItems.hasLayer(layer)) {
                    this.drawnItems.removeLayer(layer);
                } else {
                    this.map.removeLayer(layer);
                }
            } catch (_) {}
            this.selectedOverlay = null;
            this.selectedLayer = null;
        },

        // Old save function removed - using new property registration modal

        // Apply stroke color based on selected property type
        applyTypeStyleToSelected: function(type) {
            const layer = this.selectedOverlay || this.selectedLayer || this._shapeForSave?.layer;
            if (!layer || typeof layer.setStyle !== 'function') return;
            const color = this.getTypeStrokeColor(type);
            try { layer.setStyle({ color, weight: 2 }); } catch(_) {}
            // Old modal references removed
        },

        // Populate fill controls from the selected layer's current style
        syncFillControlsFromLayer: function(layer) {
            try {
                const op = (layer?.options?.fillOpacity);
                const col = (layer?.options?.fillColor) || '#000000';
                const opVal = typeof op === 'number' ? Math.max(0, Math.min(1, op)) : 0.2;
                // Old modal references removed
            } catch(_) {}
        },

        getTypeStrokeColor: function(type) {
            const palette = {
                residential: '#2c7be5',
                commercial: '#e74c3c',
                industrial: '#f39c12',
                agricultural: '#27ae60',
                institutional: '#6f42c1',
                other: '#000000'
            };
            return palette[type] || palette.other;
        },

        rgbToHex: function(c) {
            if (!c) return '#000000';
            if (c.startsWith('#')) return c;
            const m = c.match(/rgb\((\d+),\s*(\d+),\s*(\d+)\)/i);
            if (!m) return '#000000';
            const toHex = (n) => ('0' + parseInt(n,10).toString(16)).slice(-2);
            return '#' + toHex(m[1]) + toHex(m[2]) + toHex(m[3]);
        },

        // Delete all user drawings
        deleteAllDrawings: function () {
            if (!this.drawnItems) return;
            try { this.drawnItems.clearLayers(); } catch (_) {}
            this.selectedOverlay = null;
            this.selectedLayer = null;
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
            
            // Set default flags if none exist
            if (!flags.brgy && !flags.city && !flags.subd) {
                flags.brgy = true; // Default barangay boundaries to checked
                flags.labels = true; // Default labels to checked
                localStorage.setItem('layer_flags', JSON.stringify(flags));
            }
            
            // Enable barangay boundaries by default
            if (flags.brgy) {
                this.toggleBarangayBoundaries(true);
            }
            
            // Enable labels by default
            if (flags.labels !== false) {
                this.toggleBarangayLabels(true);
            }
            
            this.updateLegendVisibility();
        },

        // Data loading
        loadMapData: function () {
            let filters = {};
            try { filters = JSON.parse(localStorage.getItem('taxmap_filters') || '{}') || {}; } catch(_) {}
            try {
                const b = this.map.getBounds && this.map.getBounds();
                if (b) {
                    const sw = b.getSouthWest(), ne = b.getNorthEast();
                    // Leaflet LatLng has numeric properties lat/lng
                    filters.bounds = JSON.stringify({ sw: { lat: sw.lat, lng: sw.lng }, ne: { lat: ne.lat, lng: ne.lng } });
                }
            } catch (_) {}
            this.showLoading(true);
            this.loadRealPropertyData(filters)
                .catch(e => { console.warn(e); this.showNotification(`Failed to load properties: ${e.message}`, 'danger'); })
                .finally(() => this.showLoading(false));
        },

        loadRealPropertyData: function (params = {}) {
            const usp = new URLSearchParams();
            Object.entries(params).forEach(([k, v]) => { if (v !== undefined && v !== null && v !== '') usp.append(k, v); });
            const url = `${this.config.apiUrl}getProperties${usp.toString() ? `?${usp.toString()}` : ''}`;
            return fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(async (r) => {
                    const bodyText = await r.text();
                    let data;
                    try { data = JSON.parse(bodyText); } catch (_) {
                        const preview = bodyText.slice(0, 200).replace(/\s+/g, ' ');
                        throw new Error(`Non-JSON response (${r.status}): ${preview}`);
                    }
                    if (!r.ok || !data || data.success === false) {
                        throw new Error(data?.message || `Request failed with status ${r.status}`);
                    }
                    return data;
                })
                .then(data => {
                    this.propertyData = (data.parcels || []).map(p => ({
                        id: p.id,
                        pin: p.pin,
                        pin_no: p.pin, // Alias for search compatibility
                        owner: p.owner_name,
                        owner_name: p.owner_name, // Alias for search compatibility
                        address: p.street_address,
                        property_address: p.street_address, // Alias for search compatibility
                        street: p.street_address, // Alias for search compatibility
                        propertyType: p.property_type,
                        assessedValue: Number(p.assessed_value || 0),
                        marketValue: Number(p.market_value || 0),
                        area: Number(p.area_sqm || 0),
                        barangay: p.barangay || 'N/A',
                        paymentStatus: p.payment_status || 'unknown',
                        taxAmount: Number(p.tax_amount || 0),
                        coordinates: this.parseGeometry(p.geometry),
                        latitude: p.latitude || (p.coordinates && p.coordinates[0] ? p.coordinates[0][0] : null),
                        longitude: p.longitude || (p.coordinates && p.coordinates[0] ? p.coordinates[0][1] : null),
                        lat: p.latitude || (p.coordinates && p.coordinates[0] ? p.coordinates[0][0] : null),
                        lng: p.longitude || (p.coordinates && p.coordinates[0] ? p.coordinates[0][1] : null)
                    }));
                    this.renderProperties();
                });
        },

        parseGeometry: function (geometry) {
            try {
                if (geometry && geometry.type === 'Polygon' && geometry.coordinates && geometry.coordinates[0]) {
                    const coordinates = geometry.coordinates[0].map(([lng, lat]) => [lat, lng]);
                    console.log('Parsed geometry coordinates:', coordinates);
                    return coordinates;
                }
            } catch (e) { 
                console.error('Error parsing geometry:', e, geometry);
            }
            console.warn('No valid geometry found, using default center');
            const c = this.config.defaultCenter; return [ [c.lat, c.lng], [c.lat, c.lng+0.001], [c.lat+0.001, c.lng+0.001], [c.lat+0.001, c.lng] ];
        },

        renderProperties: function () {
            console.log('Rendering properties:', this.propertyData);
            // Remove previous parcel layers
            (this.overlays.parcels || []).forEach(layer => { try { this.map.removeLayer(layer); } catch(_){} });
            this.overlays.parcels = [];
            
            // Render properties directly (skip the failing API call for now)
            this.renderPropertiesWithRegistration([]);
        },

        renderPropertiesWithRegistration: function(registeredIds) {
            // Add new parcel polygons as Leaflet layers with registration indicators
            (this.propertyData || []).forEach(p => {
                console.log('Processing property:', p);
                if (!Array.isArray(p.coordinates) || p.coordinates.length < 3) {
                    console.warn('Invalid coordinates for property:', p.id, p.coordinates);
                    return;
                }
                const latlngs = p.coordinates.map(([lat, lng]) => [lat, lng]);
                console.log('Creating polygon with coordinates:', latlngs);
                
                // Check if property is registered (has PIN)
                const isRegistered = !!(p.pin || p.PIN);
                console.log(`Property ${p.id} is ${isRegistered ? 'registered' : 'unregistered'}`);
                
                // Get color based on property type
                console.log('Property data:', {
                    id: p.id,
                    property_type: p.property_type,
                    land_use: p.land_use,
                    propertyType: p.propertyType  // Check if it's propertyType instead of property_type
                });
                
                // Try both property_type and propertyType (in case of different naming)
                const propertyType = p.property_type || p.propertyType;
                const landUse = p.land_use || p.landUse;
                
                console.log('Using property type:', propertyType, 'land use:', landUse);
                
                const typeColors = this.getPropertyTypeColor(propertyType, landUse);
                console.log('Type colors:', typeColors);
                
                // Style based on property type with registration status as border weight
                const polygonStyle = {
                    color: typeColors.stroke,
                    weight: 2,  // 2px border
                    opacity: 1,
                    fillOpacity: 0,  // No fill
                    fillColor: typeColors.fill,
                    dashArray: typeColors.dashArray  // Add dash pattern for roads
                };
                
                const poly = L.polygon(latlngs, polygonStyle);
                
                // Create enhanced popup content
                const popupContent = this.createPropertyPopup(p, isRegistered);
                poly.bindPopup(popupContent, {
                    maxWidth: 350,
                    className: 'custom-property-popup',
                    closeButton: true,
                    autoClose: true,
                    autoPan: true
                });
                
                // Add event listener to update popup with real assessment data when it opens
                poly.on('popupopen', (e) => {
                    const popup = e.popup;
                    const popupElement = popup.getElement();
                    
                    // Update popup with real assessment data
                    this.updatePopupWithAssessmentData(p.id, popupElement);
                });
                
                // Add hover effects that maintain property type colors
                poly.on('mouseover', function(e) {
                        this.setStyle({
                        color: typeColors.stroke,
                        weight: 4,  // Thicker on hover (2x default)
                        fillOpacity: 0.1,  // Very light fill on hover
                        dashArray: typeColors.dashArray  // Maintain dash pattern
                    });
                });
                
                poly.on('mouseout', function(e) {
                        this.setStyle({
                        color: typeColors.stroke,
                        weight: 2,  // Back to 2px
                        fillOpacity: 0,  // No fill
                        dashArray: typeColors.dashArray  // Maintain dash pattern
                    });
                });
                
                // Add click event to polygon for additional functionality
                poly.on('click', (e) => {
                    console.log('Polygon clicked:', p);
                    // You can add additional click functionality here
                });
                
                poly.addTo(this.map);
                this.overlays.parcels.push(poly);
            });
            console.log('Rendered', this.overlays.parcels.length, 'polygons');
            
            // Add legend to show property type color coding
            this.addPropertyTypeLegend();
        },

        addPropertyTypeLegend: function() {
            // Remove existing legend if any
            const existingLegend = document.getElementById('property-type-legend');
            if (existingLegend) {
                existingLegend.remove();
            }

            // Create legend HTML for property types
            const legendHtml = `
                <div id="property-type-legend" style="
                    position: absolute;
                    bottom: 30px;
                    right: 10px;
                    background: white;
                    padding: 12px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    font-size: 11px;
                    z-index: 1000;
                    max-width: 200px;
                    max-height: 300px;
                    overflow-y: auto;
                ">
                    <div style="font-weight: bold; margin-bottom: 8px; color: #333; border-bottom: 1px solid #eee; padding-bottom: 4px;">
                        <i class="fas fa-palette me-1"></i>Property Types
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #90EE90; border: 1px dashed #000000; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Roads/Rights of Way</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #8A2BE2; border: 1px solid #6A1B9A; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Subdivision</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #FFD700; border: 1px solid #DAA520; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Parcel/Lot</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #32CD32; border: 1px solid #228B22; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Easement/Utility/Common</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #FF6B6B; border: 1px solid #D63031; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Residential</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #74B9FF; border: 1px solid #0984E3; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Commercial</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #FDCB6E; border: 1px solid #E17055; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Industrial</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <div style="display: inline-block; width: 12px; height: 12px; background: #2D3436; border: 1px solid #000000; border-radius: 2px; margin-right: 8px;"></div>
                        <span>Other/Unknown</span>
                    </div>
                    <div style="margin-top: 8px; padding-top: 6px; border-top: 1px solid #eee; font-size: 10px; color: #666;">
                        <i class="fas fa-info-circle me-1"></i>Colors indicate property types
                    </div>
                </div>
            `;

            // Add legend to map container
            const mapContainer = document.querySelector('.leaflet-container');
            if (mapContainer) {
                mapContainer.insertAdjacentHTML('beforeend', legendHtml);
            }
        },

        createPropertyPopup: function(property, isRegistered = false) {
            // Store property data for later use
            this.currentPopupProperty = property;
            
            // Add CSS styles for enhanced popup if not already added
            if (!document.getElementById('popup-styles')) {
                const style = document.createElement('style');
                style.id = 'popup-styles';
                style.textContent = `
                    .custom-property-popup .leaflet-popup-content-wrapper {
                        border-radius: 10px;
                        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                        border: none;
                    }
                    .custom-property-popup .leaflet-popup-content {
                        margin: 0;
                        padding: 0;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    }
                    .property-popup-content {
                        min-width: 280px;
                        max-width: 350px;
                    }
                    .popup-header {
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white;
                        padding: 12px 15px;
                        border-radius: 10px 10px 0 0;
                        margin-bottom: 0;
                    }
                    .popup-title {
                        margin: 0;
                        font-size: 16px;
                        font-weight: 600;
                    }
                    .popup-body {
                        padding: 15px;
                        background: white;
                    }
                    .info-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 6px 0;
                        border-bottom: 1px solid #f0f0f0;
                    }
                    .info-row:last-child {
                        border-bottom: none;
                    }
                    .info-label {
                        font-weight: 500;
                        color: #555;
                        font-size: 13px;
                        min-width: 100px;
                    }
                    .info-value {
                        font-weight: 600;
                        color: #333;
                        font-size: 13px;
                        text-align: right;
                        flex: 1;
                    }
                    .info-value.badge {
                        font-size: 11px;
                        padding: 4px 8px;
                    }
                    .popup-footer {
                        padding: 10px 15px;
                        background: #f8f9fa;
                        border-radius: 0 0 10px 10px;
                        border-top: 1px solid #e9ecef;
                    }
                    .popup-footer .btn {
                        font-size: 13px;
                        padding: 8px 12px;
                        border-radius: 6px;
                    }
                    
                    /* Property dropdown registration indicators */
                    #ownerPropertySelect option[data-registered="true"] {
                        background-color: #d4edda !important;
                        color: #155724 !important;
                        font-weight: 600;
                    }
                    
                    #ownerPropertySelect option[data-registered="false"] {
                        background-color: #f8d7da !important;
                        color: #721c24 !important;
                        font-weight: 500;
                    }
                    
                    #ownerPropertySelect option[value=""] {
                        background-color: #f8f9fa !important;
                        color: #6c757d !important;
                        font-style: italic;
                    }
                    
                    /* Enhanced dropdown styling */
                    #ownerPropertySelect {
                        border: 2px solid #dee2e6;
                        border-radius: 6px;
                        padding: 8px 12px;
                        font-size: 14px;
                        background-color: white;
                        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
                    }
                    
                    #ownerPropertySelect:focus {
                        border-color: #80bdff;
                        outline: 0;
                        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                    }
                    
                    /* Property selection helper text */
                    .property-selection-helper {
                        font-size: 12px;
                        color: #6c757d;
                        margin-top: 5px;
                        display: flex;
                        align-items: center;
                        gap: 15px;
                    }
                    
                    .property-selection-helper .status-indicator {
                        display: flex;
                        align-items: center;
                        gap: 5px;
                    }
                `;
                document.head.appendChild(style);
            }
            const ownerName = property.owner || 'Unknown Owner';
            const pin = property.pin || 'N/A';
            const parcelId = property.id || 'N/A';
            const propertyType = property.propertyType || 'Unknown';
            const assessedValue = property.assessedValue || 0;
            const marketValue = property.marketValue || 0;
            const area = property.area || 0;
            const barangay = property.barangay || 'N/A';
            const address = property.address || 'No address available';
            const paymentStatus = property.paymentStatus || 'unknown';
            const taxAmount = property.taxAmount || 0;
            
            // Format values
            const formatCurrency = (value) => value ? `₱${Number(value).toLocaleString()}` : '₱0';
            const formatArea = (value) => value ? `${Number(value).toLocaleString()} sqm` : '0 sqm';
            
            // Payment status badge
            const getPaymentStatusBadge = (status) => {
                const statusMap = {
                    'paid': '<span class="badge bg-success">Paid</span>',
                    'unpaid': '<span class="badge bg-danger">Unpaid</span>',
                    'partial': '<span class="badge bg-warning">Partial</span>',
                    'unknown': '<span class="badge bg-secondary">Unknown</span>'
                };
                return statusMap[status.toLowerCase()] || statusMap['unknown'];
            };
            
            return `
                <div style="min-width: 300px; font-family: Arial, sans-serif;">
               <h6 style="margin: 0 0 10px 0; padding: 10px; background: #007bff; color: white; text-align: center;">
                            Property Details
                        </h6>
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6; width: 40%;">PIN</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">${pin}</td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Owner</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">${ownerName}</td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Type</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6; background: #e3f2fd;">${propertyType}</td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Barangay</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">${barangay}</td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Area</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">${formatArea(area)}</td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Market Value</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6; color: #28a745; font-weight: bold;">
                                    <span class="loading-text">Loading...</span>
                                    <span class="actual-value" style="display: none;">${formatCurrency(marketValue)}</span>
                            </td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Assessed Value</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6; color: #17a2b8; font-weight: bold;">
                                    <span class="loading-text">Loading...</span>
                                    <span class="actual-value" style="display: none;">${formatCurrency(assessedValue)}</span>
                            </td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Tax Amount</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6; color: #ffc107; font-weight: bold;">
                                    <span class="loading-text">Loading...</span>
                                    <span class="actual-value" style="display: none;">${formatCurrency(taxAmount)}</span>
                            </td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6;">Payment Status</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">${getPaymentStatusBadge(paymentStatus)}</td>
                        </tr>
                        <tr>
                            <th style="background: #f8f9fa; padding: 8px; text-align: left; border: 1px solid #dee2e6; vertical-align: top;">Address</th>
                            <td style="padding: 8px; border: 1px solid #dee2e6; font-size: 12px;">${address}</td>
                        </tr>
                    </table>
                    <div style="padding: 10px; text-align: center; background: #f8f9fa; border-top: 1px solid #dee2e6;">
                        <button onclick="TaxMapping.showPropertyDetailsModal('${property.id || ''}')" 
                                style="background: #007bff; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 12px;">
                            View Full Details
                        </button>
                    </div>
                </div>
            `;
        },

        /**
         * Get color for property type
         */
        getPropertyTypeColor: function(propertyType, landUse) {
            // Normalize property type and land use to lowercase
            const type = (propertyType || '').toLowerCase();
            const use = (landUse || '').toLowerCase();
            const combined = `${type} ${use}`.toLowerCase();
            
            // Property type color mapping based on requirements
            const typeColors = {
                // Roads and Right of Way - dashed line, light green and black
                'road': { fill: '#90EE90', stroke: '#000000', opacity: 0.3, dashArray: '5,5' },
                'right of way': { fill: '#90EE90', stroke: '#000000', opacity: 0.3, dashArray: '5,5' },
                'right-of-way': { fill: '#90EE90', stroke: '#000000', opacity: 0.3, dashArray: '5,5' },
                'highway': { fill: '#90EE90', stroke: '#000000', opacity: 0.3, dashArray: '5,5' },
                'street': { fill: '#90EE90', stroke: '#000000', opacity: 0.3, dashArray: '5,5' },
                'avenue': { fill: '#90EE90', stroke: '#000000', opacity: 0.3, dashArray: '5,5' },
                
                // Subdivision - violet polygon
                'subdivision': { fill: '#8A2BE2', stroke: '#6A1B9A', opacity: 0.3, dashArray: null },
                'subdivision lot': { fill: '#8A2BE2', stroke: '#6A1B9A', opacity: 0.3, dashArray: null },
                
                // Parcel - yellow color
                'parcel': { fill: '#FFD700', stroke: '#DAA520', opacity: 0.3, dashArray: null },
                'lot': { fill: '#FFD700', stroke: '#DAA520', opacity: 0.3, dashArray: null },
                
                // Easement - green
                'easement': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'utility easement': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                
                // Utility - green
                'utility': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'utility line': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'power line': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'sewer': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'water line': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                
                // Common area - green
                'common area': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'common': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'open space': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                'park': { fill: '#32CD32', stroke: '#228B22', opacity: 0.3, dashArray: null },
                
                // Residential
                'residential': { fill: '#FF6B6B', stroke: '#D63031', opacity: 0.3, dashArray: null },
                'single family residence': { fill: '#FF6B6B', stroke: '#D63031', opacity: 0.3, dashArray: null },
                'multi-family': { fill: '#FF6B6B', stroke: '#D63031', opacity: 0.3, dashArray: null },
                'condominium': { fill: '#FF6B6B', stroke: '#D63031', opacity: 0.3, dashArray: null },
                
                // Commercial
                'commercial': { fill: '#74B9FF', stroke: '#0984E3', opacity: 0.3, dashArray: null },
                'retail': { fill: '#74B9FF', stroke: '#0984E3', opacity: 0.3, dashArray: null },
                'office': { fill: '#74B9FF', stroke: '#0984E3', opacity: 0.3, dashArray: null },
                'hotel': { fill: '#74B9FF', stroke: '#0984E3', opacity: 0.3, dashArray: null },
                
                // Industrial
                'industrial': { fill: '#FDCB6E', stroke: '#E17055', opacity: 0.3, dashArray: null },
                'manufacturing': { fill: '#FDCB6E', stroke: '#E17055', opacity: 0.3, dashArray: null },
                'warehouse': { fill: '#FDCB6E', stroke: '#E17055', opacity: 0.3, dashArray: null },
                
                // Agricultural
                'agricultural': { fill: '#55EFC4', stroke: '#00B894', opacity: 0.3, dashArray: null },
                'farm': { fill: '#55EFC4', stroke: '#00B894', opacity: 0.3, dashArray: null },
                'crop': { fill: '#55EFC4', stroke: '#00B894', opacity: 0.3, dashArray: null },
                
                // Institutional
                'institutional': { fill: '#A29BFE', stroke: '#6C5CE7', opacity: 0.3, dashArray: null },
                'school': { fill: '#A29BFE', stroke: '#6C5CE7', opacity: 0.3, dashArray: null },
                'hospital': { fill: '#A29BFE', stroke: '#6C5CE7', opacity: 0.3, dashArray: null },
                'government': { fill: '#A29BFE', stroke: '#6C5CE7', opacity: 0.3, dashArray: null },
                
                // Mixed Use
                'mixed use': { fill: '#FD79A8', stroke: '#E84393', opacity: 0.3, dashArray: null },
                'mixed-use': { fill: '#FD79A8', stroke: '#E84393', opacity: 0.3, dashArray: null },
                
                // Default/Other - black
                'default': { fill: '#2D3436', stroke: '#000000', opacity: 0.3, dashArray: null },
                'unknown': { fill: '#2D3436', stroke: '#000000', opacity: 0.3, dashArray: null },
                'other': { fill: '#2D3436', stroke: '#000000', opacity: 0.3, dashArray: null }
            };
            
            // Try to match property type first
            if (typeColors[type]) {
                return typeColors[type];
            }
            
            // Try to match land use
            if (typeColors[use]) {
                return typeColors[use];
            }
            
            // Check for partial matches in combined text
            for (const [key, color] of Object.entries(typeColors)) {
                if (combined.includes(key) || type.includes(key) || use.includes(key)) {
                    return color;
                }
            }
            
            // Default color for unknown types - black
            return typeColors['default'];
        },

        fetchRegisteredPropertyIds: function() {
            // Fetch all registered property IDs to distinguish them on the map
            const origins = [
                window.location.origin + '/iassess/tax-mapping/owner-properties',
                window.location.origin + '/tax-mapping/owner-properties',
                '/iassess/tax-mapping/owner-properties',
                '/tax-mapping/owner-properties'
            ];

            return new Promise((resolve) => {
                const tryFetch = (idx) => {
                    if (idx >= origins.length) {
                        console.warn('Could not fetch registered properties');
                        resolve([]);
                        return;
                    }

                    fetch(origins[idx], {
                        headers: { 
                            'Accept': 'application/json', 
                            'X-Requested-With': 'XMLHttpRequest' 
                        }
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(data => {
                        if (!data || data.success !== true) {
                            throw new Error('Bad payload');
                        }
                        
                        const properties = data.properties || [];
                        const registeredIds = properties.map(prop => prop.id || prop.parcel_id).filter(id => id);
                        
                        console.log('Registered property IDs:', registeredIds);
                        resolve(registeredIds);
                    })
                    .catch(err => {
                        console.warn(`Failed to fetch from ${origins[idx]}:`, err.message);
                        tryFetch(idx + 1);
                    });
                };

                tryFetch(0);
            });
        },

        addPropertySelectionHelper: function() {
            // Remove existing helper if any
            const existingHelper = document.getElementById('property-selection-helper');
            if (existingHelper) {
                existingHelper.remove();
            }

            // Find the property selection container
            const propertySelect = document.getElementById('ownerPropertySelect');
            if (!propertySelect) return;

            // Create helper text
            const helperHtml = `
                <div id="property-selection-helper" class="property-selection-helper">
                    <div class="status-indicator">
                        <span>✅</span>
                        <span>Registered (has assessment data)</span>
                    </div>
                    <div class="status-indicator">
                        <span>⚠️</span>
                        <span>Unregistered (needs assessment)</span>
                    </div>
                </div>
            `;

            // Insert after the select element
            propertySelect.insertAdjacentHTML('afterend', helperHtml);
        },

        fetchAssessmentData: function(propertyId, callback) {
            const apiUrl = this.config.apiUrl + 'property-details/' + propertyId;
            
            fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch assessment data');
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.property) {
                    callback(data.property);
                } else {
                    console.warn('No assessment data found for property:', propertyId);
                    callback(null);
                }
            })
            .catch(error => {
                console.error('Error fetching assessment data:', error);
                callback(null);
            });
        },

        updatePopupWithAssessmentData: function(propertyId, popupElement) {
            this.fetchAssessmentData(propertyId, (assessmentData) => {
                if (assessmentData) {
                    // Update the popup content with real assessment data
                    const marketValue = assessmentData.assessment?.market_value || assessmentData.market_value || 0;
                    const assessedValue = assessmentData.assessment?.assessed_value || assessmentData.assessed_value || 0;
                    const taxAmount = assessmentData.assessment?.tax_amount || assessmentData.tax_amount || 0;
                    const paymentStatus = assessmentData.payment_status || 'unknown';
                    
                    // Hide loading text and show actual values
                    const loadingTexts = popupElement.querySelectorAll('.loading-text');
                    const actualValues = popupElement.querySelectorAll('.actual-value');
                    
                    loadingTexts.forEach(el => el.style.display = 'none');
                    actualValues.forEach(el => el.style.display = 'inline');
                    
                    // Update the values in the popup
                    const marketValueEl = popupElement.querySelector('.info-value.text-success .actual-value');
                    const assessedValueEl = popupElement.querySelector('.info-value.text-info .actual-value');
                    const taxAmountEl = popupElement.querySelector('.info-value.text-warning .actual-value');
                    
                    if (marketValueEl) {
                        marketValueEl.innerHTML = `₱${Number(marketValue).toLocaleString()}`;
                    }
                    if (assessedValueEl) {
                        assessedValueEl.innerHTML = `₱${Number(assessedValue).toLocaleString()}`;
                    }
                    if (taxAmountEl) {
                        taxAmountEl.innerHTML = `₱${Number(taxAmount).toLocaleString()}`;
                    }
                    
                    // Update payment status badge
                    const paymentStatusEl = popupElement.querySelector('.info-value .badge');
                    if (paymentStatusEl) {
                        const statusMap = {
                            'paid': '<span class="badge bg-success">Paid</span>',
                            'unpaid': '<span class="badge bg-danger">Unpaid</span>',
                            'partial': '<span class="badge bg-warning">Partial</span>',
                            'unknown': '<span class="badge bg-secondary">Unknown</span>'
                        };
                        paymentStatusEl.outerHTML = statusMap[paymentStatus.toLowerCase()] || statusMap['unknown'];
                    }
                    
                    console.log('Updated popup with assessment data:', {
                        marketValue,
                        assessedValue,
                        taxAmount,
                        paymentStatus
                    });
                } else {
                    // Hide loading text and show fallback values
                    const loadingTexts = popupElement.querySelectorAll('.loading-text');
                    const actualValues = popupElement.querySelectorAll('.actual-value');
                    
                    loadingTexts.forEach(el => el.style.display = 'none');
                    actualValues.forEach(el => el.style.display = 'inline');
                }
            });
        },

        showPropertyDetailsModal: function(propertyId) {
            if (!propertyId) {
                this.showNotification('Property ID not found', 'error');
                return;
            }
            
            // Close any open popups
            this.map.closePopup();
            
            // Show loading state
            this.showNotification('Loading property details...', 'info');
            
            // Fetch property details from API
            this.fetchPropertyDetails(propertyId);
        },

        fetchPropertyDetails: function(propertyId) {
            const apiUrl = this.config.apiUrl + 'property-details/' + propertyId;
            
            fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch property details');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    this.displayPropertyDetailsModal(data.property);
                } else {
                    this.showNotification(data.message || 'Failed to load property details', 'error');
                }
            })
            .catch(error => {
                console.error('Error fetching property details:', error);
                this.showNotification('Error loading property details: ' + error.message, 'error');
            });
        },

        displayPropertyDetailsModal: function(property) {
            // Create modal HTML with table layout
            const modalHtml = `
                <div class="modal fade" id="propertyDetailsModal" tabindex="-1" aria-labelledby="propertyDetailsModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="propertyDetailsModalLabel">
                                    <i class="fas fa-home me-2"></i>
                                    Property Details
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-4">
                                    <!-- Basic Information Card -->
                                    <div class="col-md-6">
                                        <div class="card property-details-card">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    Basic Information
                                                </h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <tbody>
                                                            <tr>
                                                                <td class="fw-bold">Property ID</td>
                                                                <td>${property.id || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">PIN</td>
                                                                <td>${property.pin || 'N/A'}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td class="fw-bold">Title Number</td>
                                                                <td>${property.title_number || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Property Type</td>
                                                                <td>
                                                                    <span class="badge bg-primary">${property.property_type || 'N/A'}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Land Use</td>
                                                                <td>${property.land_use || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Zoning Classification</td>
                                                                <td>${property.zoning_classification || 'N/A'}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Owner Information Card -->
                                    <div class="col-md-6">
                                        <div class="card property-details-card">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">
                                                    <i class="fas fa-user me-2"></i>
                                                    Owner Information
                                                </h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <tbody>
                                                            <tr>
                                                                <td class="fw-bold">Owner Name</td>
                                                                <td>${property.owner_name || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Contact Number</td>
                                                                <td>
                                                                    <i class="fas fa-phone me-2"></i>
                                                                    ${property.contact_number || 'N/A'}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Email Address</td>
                                                                <td>
                                                                    <i class="fas fa-envelope me-2"></i>
                                                                    ${property.email || 'N/A'}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Owner Address</td>
                                                                <td>${property.owner_address || 'N/A'}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Property Valuation Card -->
                                    <div class="col-md-6">
                                        <div class="card property-details-card">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">
                                                    <i class="fas fa-chart-line me-2"></i>
                                                    Property Valuation
                                                </h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <tbody>
                                                            <tr>
                                                                <td class="fw-bold">Area (sqm)</td>
                                                                <td>
                                                                    <span class="badge bg-info">${property.area_sqm || 'N/A'}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Market Value</td>
                                                                <td class="text-success fw-bold">₱${(property.market_value || 0).toLocaleString()}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Assessed Value</td>
                                                                <td class="text-primary fw-bold">₱${(property.assessed_value || 0).toLocaleString()}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Assessment Level (%)</td>
                                                                <td>${property.assessment_level || 'N/A'}%</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Tax Amount</td>
                                                                <td class="text-warning fw-bold">₱${(property.tax_amount || 0).toLocaleString()}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Payment Status</td>
                                                                <td>
                                                                    <span class="badge ${property.payment_status === 'paid' ? 'bg-success' : property.payment_status === 'delinquent' ? 'bg-danger' : 'bg-warning'}">
                                                                        ${property.payment_status || 'N/A'}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            ${property.years_unpaid ? `
                                                            <tr>
                                                                <td class="fw-bold">Years Unpaid</td>
                                                                <td>
                                                                    <span class="badge bg-danger">${property.years_unpaid}</span>
                                                                </td>
                                                            </tr>
                                                            ` : ''}
                                                            ${property.delinquent_amount ? `
                                                            <tr>
                                                                <td class="fw-bold">Delinquent Amount</td>
                                                                <td class="text-danger fw-bold">₱${property.delinquent_amount.toLocaleString()}</td>
                                                            </tr>
                                                            ` : ''}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Location & Physical Details Card -->
                                    <div class="col-md-6">
                                        <div class="card property-details-card">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">
                                                    <i class="fas fa-map-marker-alt me-2"></i>
                                                    Location & Physical
                                                </h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <tbody>
                                                            <tr>
                                                                <td class="fw-bold">Street Address</td>
                                                                <td>${property.street_address || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Barangay</td>
                                                                <td>${property.barangay_code || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Lot Number</td>
                                                                <td>${property.lot_number || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Block Number</td>
                                                                <td>${property.block_number || 'N/A'}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Survey Number</td>
                                                                <td>${property.survey_number || 'N/A'}</td>
                                                            </tr>
                                                            ${property.year_constructed ? `
                                                            <tr>
                                                                <td class="fw-bold">Year Constructed</td>
                                                                <td>${property.year_constructed}</td>
                                                            </tr>
                                                            ` : ''}
                                                            ${property.building_area_sqm ? `
                                                            <tr>
                                                                <td class="fw-bold">Building Area (sqm)</td>
                                                                <td>${property.building_area_sqm}</td>
                                                            </tr>
                                                            ` : ''}
                                                            ${property.no_of_floors ? `
                                                            <tr>
                                                                <td class="fw-bold">Number of Floors</td>
                                                                <td>${property.no_of_floors}</td>
                                                            </tr>
                                                            ` : ''}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                        <!-- Property Images Card -->
                                        ${property.images && property.images.all_images && property.images.all_images.length > 0 ? `
                                        <div class="col-12">
                                            <div class="card property-details-card">
                                                <div class="card-header">
                                                    <h6 class="card-title mb-0">
                                                        <i class="fas fa-images me-2"></i>
                                                        Property Images (${property.images.approved_count}/${property.images.total_count})
                                                    </h6>
                                                </div>
                                                <div class="card-body p-3">
                                                    <div class="row g-3" id="property-images-gallery">
                                                        ${this.generateImageGalleryHTML(property.images)}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        ` : ''}

                                        <!-- System Information Card -->
                                        <div class="col-12">
                                            <div class="card property-details-card">
                                                <div class="card-header">
                                                    <h6 class="card-title mb-0">
                                                        <i class="fas fa-cogs me-2"></i>
                                                        System Information
                                                    </h6>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold">Status</td>
                                                                    <td>
                                                                        <span class="badge ${property.status === 'active' ? 'bg-success' : 'bg-secondary'}">
                                                                            ${property.status || 'N/A'}
                                                                        </span>
                                                                    </td>
                                                                    <td class="fw-bold">Assignment Status</td>
                                                                    <td>
                                                                        <span class="badge ${property.assignment_status === 'assigned' ? 'bg-primary' : 'bg-warning'}">
                                                                            ${property.assignment_status || 'N/A'}
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Created At</td>
                                                                    <td>${property.created_at ? new Date(property.created_at).toLocaleString() : 'N/A'}</td>
                                                                    <td class="fw-bold">Updated At</td>
                                                                    <td>${property.updated_at ? new Date(property.updated_at).toLocaleString() : 'N/A'}</td>
                                                                </tr>
                                                                ${property.verified_at ? `
                                                                <tr>
                                                                    <td class="fw-bold">Verified At</td>
                                                                    <td colspan="3">${new Date(property.verified_at).toLocaleString()}</td>
                                                                </tr>
                                                                ` : ''}
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                                <div class="modal-footer">
                                    <div class="d-flex justify-content-between w-100">
                                        <div>
                                            <button type="button" class="btn btn-info me-2" onclick="TaxMapping.openImageUploadModal('${property.id}', '${property.property_id}')">
                                                <i class="fas fa-upload me-1"></i>
                                                Upload Images
                                            </button>
                                            <button type="button" class="btn btn-success me-2" onclick="TaxMapping.openImageManagerModal('${property.id}', '${property.property_id}')">
                                                <i class="fas fa-images me-1"></i>
                                                Manage Images
                                            </button>
                                        </div>
                                        <div>
                                            <button type="button" class="btn btn-danger me-2" onclick="TaxMapping.deleteParcelFromModal('${property.id || ''}')" title="Delete this parcel permanently">
                                                <i class="fas fa-trash me-1"></i>
                                                Delete Parcel
                                            </button>
                                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i>
                                                Close
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="TaxMapping.editProperty('${property.id}')">
                                                <i class="fas fa-edit me-1"></i>
                                                Edit Property
                                            </button>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('propertyDetailsModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('propertyDetailsModal'));
            modal.show();
        },

        editProperty: function(propertyId) {
            // Close the details modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('propertyDetailsModal'));
            if (modal) {
                modal.hide();
            }
            
            // Show edit form or redirect to edit page
            this.showNotification('Edit property functionality coming soon!', 'info');
        },

        deleteParcelFromModal: async function(parcelId) {
            if (!parcelId) {
                this.showNotification('Parcel ID not found', 'error');
                return;
            }

            // Show confirmation modal
            this.showDeleteConfirmationModal(parcelId);
        },

        showDeleteConfirmationModal: function(parcelId) {
            // Remove existing modal if any
            const existingModal = document.getElementById('deleteParcelConfirmationModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Create modal HTML
            const modalHtml = `
                <div class="modal fade" id="deleteParcelConfirmationModal" tabindex="-1" aria-labelledby="deleteParcelConfirmationModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="deleteParcelConfirmationModalLabel">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Confirm Parcel Deletion
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-danger" role="alert">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        Warning: This action cannot be undone!
                                    </h6>
                                    <hr>
                                    <p class="mb-0">
                                        Are you sure you want to delete this parcel?<br>
                                        <strong>This action will permanently delete the parcel from the system.</strong>
                                    </p>
                                </div>
                                <div class="text-muted small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    The parcel will be removed from the map and all associated data will be deleted.
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>
                                    Cancel
                                </button>
                                <button type="button" class="btn btn-danger" id="confirmDeleteParcelBtn">
                                    <i class="fas fa-trash me-1"></i>
                                    Delete Parcel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('deleteParcelConfirmationModal'));
            modal.show();

            // Handle confirm button click
            document.getElementById('confirmDeleteParcelBtn').addEventListener('click', () => {
                modal.hide();
                this.executeDeleteParcel(parcelId);
            });

            // Clean up modal when hidden
            document.getElementById('deleteParcelConfirmationModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        },

        executeDeleteParcel: async function(parcelId) {
            try {
                // Show loading notification
                this.showNotification('Deleting parcel...', 'info');

                // Call delete API
                const result = await this.deleteParcelById(parcelId);

                if (result.success) {
                    // Close the property details modal
                    const propertyModal = bootstrap.Modal.getInstance(document.getElementById('propertyDetailsModal'));
                    if (propertyModal) {
                        propertyModal.hide();
                    }

                    // Remove the parcel from the map
                    this.removeParcelFromMap(parcelId);

                    // Show success notification
                    this.showNotification('Parcel deleted successfully', 'success');

                    // Refresh the map or parcel list if needed
                    if (typeof this.refreshParcels === 'function') {
                        this.refreshParcels();
                    }
                } else {
                    this.showNotification(
                        result.message || 'Failed to delete parcel. Please try again.',
                        'error'
                    );
                }
            } catch (error) {
                console.error('Delete parcel error:', error);
                this.showNotification(
                    'An error occurred while deleting the parcel. Please try again.',
                    'error'
                );
            }
        },

        removeParcelFromMap: function(parcelId) {
            // Remove parcel layer from map
            if (!this.map) return;

            this.map.eachLayer((layer) => {
                try {
                    const layerParcelId = layer?.feature?.properties?.id || 
                                        layer?.options?.parcelId || 
                                        layer?.parcelId;
                    
                    if (layerParcelId && layerParcelId.toString() === parcelId.toString()) {
                        this.map.removeLayer(layer);
                    }
                } catch (e) {
                    // Ignore errors
                }
            });
        },

        generateImageGalleryHTML: function(imagesData) {
            if (!imagesData || !imagesData.all_images || imagesData.all_images.length === 0) {
                return '<div class="col-12 text-center text-muted"><i class="fas fa-image me-2"></i>No images available</div>';
            }

            let html = '';
            imagesData.all_images.forEach((image, index) => {
                const isPrimary = imagesData.primary_image && imagesData.primary_image.id === image.id;
                const isApproved = image.is_approved == 1;
                const statusBadge = isApproved ? 
                    '<span class="badge bg-success position-absolute top-0 end-0 m-1">Approved</span>' : 
                    '<span class="badge bg-warning position-absolute top-0 end-0 m-1">Pending</span>';
                const primaryBadge = isPrimary ? 
                    '<span class="badge bg-primary position-absolute top-0 start-0 m-1">Primary</span>' : '';

                html += `
                    <div class="col-md-3 col-sm-4 col-6">
                        <div class="card image-card position-relative" style="height: 200px; overflow: hidden; cursor: pointer;" onclick="TaxMapping.openImageModal('${image.image_path}', '${image.original_filename}', ${image.id}, ${isPrimary})">
                            <img src="${window.BASE_URL}${image.image_path}" 
                                 class="card-img-top" 
                                 alt="${image.original_filename}"
                                 style="height: 100%; object-fit: cover;"
                                 loading="lazy"
                                 onerror="this.src='${window.BASE_URL}public/asset/img/no-image.png'">
                            ${statusBadge}
                            ${primaryBadge}
                            <div class="card-body p-2 position-absolute bottom-0 w-100" style="background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: white;">
                                <small class="d-block text-truncate" title="${image.original_filename}">${image.original_filename}</small>
                                <small class="text-muted">${image.image_category || 'other'}</small>
                            </div>
                        </div>
                    </div>
                `;
            });

            return html;
        },

        openImageModal: function(imagePath, filename, imageId, isPrimary) {
            const modalHtml = `
                <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="imageModalLabel">
                                    <i class="fas fa-image me-2"></i>
                                    ${filename}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="${window.BASE_URL}${imagePath}" 
                                     class="img-fluid rounded shadow" 
                                     alt="${filename}"
                                     style="max-height: 70vh;"
                                     onerror="this.src='${window.BASE_URL}public/asset/img/no-image.png'">
                            </div>
                            <div class="modal-footer justify-content-between">
                                <div>
                                    ${isPrimary ? '<span class="badge bg-primary me-2">Primary Image</span>' : ''}
                                    <span class="text-muted">Image ID: ${imageId}</span>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        <i class="fas fa-times me-1"></i>
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('imageModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();

            // Clean up when modal is hidden
            document.getElementById('imageModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        },

        openImageUploadModal: function(parcelId, propertyId) {
            const modalHtml = `
                <div class="modal fade" id="imageUploadModal" tabindex="-1" aria-labelledby="imageUploadModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="imageUploadModalLabel">
                                    <i class="fas fa-upload me-2"></i>
                                    Upload Property Images
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="imageUploadForm" enctype="multipart/form-data">
                                    <input type="hidden" id="uploadPropertyId" value="${propertyId}">
                                    <input type="hidden" id="uploadParcelId" value="${parcelId}">
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="imageCategory" class="form-label">Image Category</label>
                                                <select class="form-select" id="imageCategory" required>
                                                    <option value="">Select Category</option>
                                                    <option value="exterior">Exterior</option>
                                                    <option value="interior">Interior</option>
                                                    <option value="documents">Documents</option>
                                                    <option value="aerial">Aerial</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="imageOrder" class="form-label">Display Order</label>
                                                <input type="number" class="form-control" id="imageOrder" min="0" max="9" value="0">
                                                <div class="form-text">Order for display (0-9)</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="imageFiles" class="form-label">Select Images</label>
                                        <input type="file" class="form-control" id="imageFiles" multiple accept="image/*" required>
                                        <div class="form-text">Select multiple images (JPEG, PNG, GIF, WebP). Max 5MB per file.</div>
                                    </div>

                                    <div id="imagePreview" class="row g-2 mb-3" style="display: none;">
                                        <!-- Preview images will be added here -->
                                    </div>

                                    <div id="uploadProgress" class="mb-3" style="display: none;">
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        <small class="text-muted">Uploading images...</small>
                                    </div>

                                    <div id="uploadResults" class="mb-3" style="display: none;">
                                        <!-- Upload results will be shown here -->
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>
                                    Cancel
                                </button>
                                <button type="button" class="btn btn-primary" id="uploadImagesBtn" onclick="TaxMapping.uploadImages()">
                                    <i class="fas fa-upload me-1"></i>
                                    Upload Images
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('imageUploadModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Setup file preview
            document.getElementById('imageFiles').addEventListener('change', TaxMapping.previewImages);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('imageUploadModal'));
            modal.show();

            // Clean up when modal is hidden
            document.getElementById('imageUploadModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        },

        openImageManagerModal: function(parcelId, propertyId) {
            const modalHtml = `
                <div class="modal fade" id="imageManagerModal" tabindex="-1" aria-labelledby="imageManagerModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="imageManagerModalLabel">
                                    <i class="fas fa-images me-2"></i>
                                    Manage Property Images
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="managerPropertyId" value="${propertyId}">
                                <input type="hidden" id="managerParcelId" value="${parcelId}">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="TaxMapping.openImageUploadModal('${parcelId}', '${propertyId}')">
                                            <i class="fas fa-plus me-1"></i>
                                            Add Images
                                        </button>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="TaxMapping.refreshImageManager()">
                                            <i class="fas fa-sync me-1"></i>
                                            Refresh
                                        </button>
                                    </div>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <input type="checkbox" class="btn-check" id="selectAllImages" onchange="TaxMapping.toggleSelectAllImages()">
                                        <label class="btn btn-outline-secondary" for="selectAllImages">
                                            <i class="fas fa-check-square me-1"></i>
                                            Select All
                                        </label>
                                    </div>
                                </div>

                                <div id="imageManagerContent">
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading images...</span>
                                        </div>
                                        <p class="mt-2 text-muted">Loading images...</p>
                                    </div>
                                </div>

                                <div id="imageManagerActions" class="mt-3" style="display: none;">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Bulk Actions</h6>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-success" onclick="TaxMapping.bulkApproveImages()">
                                                    <i class="fas fa-check me-1"></i>
                                                    Approve Selected
                                                </button>
                                                <button type="button" class="btn btn-danger" onclick="TaxMapping.bulkRejectImages()">
                                                    <i class="fas fa-times me-1"></i>
                                                    Reject Selected
                                                </button>
                                                <button type="button" class="btn btn-warning" onclick="TaxMapping.bulkDeleteImages()">
                                                    <i class="fas fa-trash me-1"></i>
                                                    Delete Selected
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('imageManagerModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('imageManagerModal'));
            modal.show();

            // Load images
            TaxMapping.loadImageManager(propertyId);

            // Clean up when modal is hidden
            document.getElementById('imageManagerModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        },

        previewImages: function() {
            const files = document.getElementById('imageFiles').files;
            const preview = document.getElementById('imagePreview');
            
            if (files.length === 0) {
                preview.style.display = 'none';
                return;
            }

            preview.style.display = 'block';
            preview.innerHTML = '';

            Array.from(files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const col = document.createElement('div');
                        col.className = 'col-md-3 col-sm-4 col-6';
                        col.innerHTML = `
                            <div class="card">
                                <img src="${e.target.result}" class="card-img-top" style="height: 120px; object-fit: cover;" alt="Preview">
                                <div class="card-body p-2">
                                    <small class="text-muted d-block text-truncate" title="${file.name}">${file.name}</small>
                                    <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                                </div>
                            </div>
                        `;
                        preview.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                }
            });
        },

        uploadImages: async function() {
            const files = document.getElementById('imageFiles').files;
            const category = document.getElementById('imageCategory').value;
            const order = document.getElementById('imageOrder').value || 0;
            const propertyId = document.getElementById('uploadPropertyId').value;
            
            if (files.length === 0) {
                this.showNotification('Please select images to upload', 'warning');
                return;
            }

            if (!category) {
                this.showNotification('Please select an image category', 'warning');
                return;
            }

            const uploadBtn = document.getElementById('uploadImagesBtn');
            const progressDiv = document.getElementById('uploadProgress');
            const resultsDiv = document.getElementById('uploadResults');
            
            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Uploading...';
            progressDiv.style.display = 'block';
            resultsDiv.style.display = 'none';

            const results = [];
            const totalFiles = files.length;
            let completed = 0;

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                if (!file.type.startsWith('image/')) {
                    results.push({
                        filename: file.name,
                        success: false,
                        message: 'Invalid file type'
                    });
                    completed++;
                    continue;
                }

                const formData = new FormData();
                formData.append('property_id', propertyId);
                formData.append('image', file);
                formData.append('category', category);
                formData.append('order', parseInt(order) + i);

                try {
                    const response = await fetch(`${window.BASE_URL}tax-mapping/images/upload`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    results.push({
                        filename: file.name,
                        success: result.success,
                        message: result.message || (result.success ? 'Uploaded successfully' : 'Upload failed')
                    });
                } catch (error) {
                    results.push({
                        filename: file.name,
                        success: false,
                        message: 'Network error'
                    });
                }

                completed++;
                const progress = (completed / totalFiles) * 100;
                document.querySelector('#uploadProgress .progress-bar').style.width = progress + '%';
            }

            // Show results
            progressDiv.style.display = 'none';
            resultsDiv.style.display = 'block';
            resultsDiv.innerHTML = this.generateUploadResults(results);

            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload Images';

            // If any uploads were successful, refresh property details
            const successCount = results.filter(r => r.success).length;
            if (successCount > 0) {
                this.showNotification(`${successCount} image(s) uploaded successfully`, 'success');
                // Close upload modal and refresh property details
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('imageUploadModal')).hide();
                    this.loadRealPropertyData();
                }, 2000);
            }
        },

        generateUploadResults: function(results) {
            let html = '<h6>Upload Results:</h6><div class="list-group">';
            
            results.forEach(result => {
                const badgeClass = result.success ? 'bg-success' : 'bg-danger';
                const iconClass = result.success ? 'fa-check' : 'fa-times';
                
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas ${iconClass} me-2"></i>
                            <span class="text-truncate" style="max-width: 300px;" title="${result.filename}">${result.filename}</span>
                        </div>
                        <span class="badge ${badgeClass}">${result.message}</span>
                    </div>
                `;
            });
            
            html += '</div>';
            return html;
        },

        loadImageManager: async function(propertyId) {
            const content = document.getElementById('imageManagerContent');
            
            try {
                const response = await fetch(`${window.BASE_URL}tax-mapping/images/property/${propertyId}`);
                const result = await response.json();
                
                if (result.success) {
                    content.innerHTML = this.generateImageManagerHTML(result.images);
                    document.getElementById('imageManagerActions').style.display = result.images.length > 0 ? 'block' : 'none';
                } else {
                    content.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                            <p class="text-muted">Failed to load images</p>
                        </div>
                    `;
                }
            } catch (error) {
                content.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                        <p class="text-muted">Error loading images</p>
                    </div>
                `;
            }
        },

        generateImageManagerHTML: function(images) {
            if (!images || images.length === 0) {
                return `
                    <div class="text-center py-4">
                        <i class="fas fa-images text-muted fa-3x mb-3"></i>
                        <p class="text-muted">No images found for this property</p>
                        <button type="button" class="btn btn-primary" onclick="TaxMapping.openImageUploadModal()">
                            <i class="fas fa-upload me-1"></i>
                            Upload Images
                        </button>
                    </div>
                `;
            }

            let html = '<div class="row g-3">';
            
            images.forEach(image => {
                const isApproved = image.is_approved == 1;
                const statusBadge = isApproved ? 
                    '<span class="badge bg-success">Approved</span>' : 
                    '<span class="badge bg-warning">Pending</span>';
                
                html += `
                    <div class="col-md-4 col-sm-6">
                        <div class="card image-manager-card">
                            <div class="position-relative">
                                <input type="checkbox" class="form-check-input position-absolute top-0 start-0 m-2" 
                                       value="${image.id}" onchange="TaxMapping.updateSelectedImages()">
                                <img src="${window.BASE_URL}${image.image_path}" 
                                     class="card-img-top" 
                                     style="height: 200px; object-fit: cover;"
                                     alt="${image.original_filename}"
                                     onerror="this.src='${window.BASE_URL}public/asset/img/no-image.png'">
                                <div class="position-absolute top-0 end-0 m-2">${statusBadge}</div>
                            </div>
                            <div class="card-body p-2">
                                <h6 class="card-title text-truncate" title="${image.original_filename}">${image.original_filename}</h6>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">${image.image_category || 'other'}</small>
                                    <small class="text-muted">Order: ${image.image_order || 0}</small>
                                </div>
                                <div class="btn-group btn-group-sm w-100" role="group">
                                    <button type="button" class="btn btn-outline-primary" onclick="TaxMapping.viewImage('${image.image_path}', '${image.original_filename}')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="TaxMapping.approveImage(${image.id})" ${isApproved ? 'disabled' : ''}>
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" onclick="TaxMapping.rejectImage(${image.id})" ${!isApproved ? 'disabled' : ''}>
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" onclick="TaxMapping.deleteImage(${image.id})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            return html;
        },

        refreshImageManager: function() {
            // Get property ID from the manager modal
            const propertyId = document.getElementById('managerPropertyId')?.value;
            if (propertyId) {
                this.loadImageManager(propertyId);
            }
        },

        updateSelectedImages: function() {
            const checkboxes = document.querySelectorAll('#imageManagerContent input[type="checkbox"]');
            const selectedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            
            if (selectedCount > 0) {
                document.getElementById('imageManagerActions').style.display = 'block';
            } else {
                document.getElementById('imageManagerActions').style.display = 'none';
            }
        },

        toggleSelectAllImages: function() {
            const selectAll = document.getElementById('selectAllImages');
            const checkboxes = document.querySelectorAll('#imageManagerContent input[type="checkbox"]');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            
            this.updateSelectedImages();
        },

        viewImage: function(imagePath, filename) {
            this.openImageModal(imagePath, filename);
        },

        approveImage: async function(imageId) {
            try {
                const response = await fetch(`${window.BASE_URL}tax-mapping/images/${imageId}/approve`, {
                    method: 'POST'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.showNotification('Image approved successfully', 'success');
                    this.refreshImageManager();
                } else {
                    this.showNotification(result.message || 'Failed to approve image', 'error');
                }
            } catch (error) {
                this.showNotification('Error approving image', 'error');
            }
        },

        rejectImage: async function(imageId) {
            const reason = prompt('Enter rejection reason:');
            if (!reason) return;

            try {
                const formData = new FormData();
                formData.append('rejection_reason', reason);

                const response = await fetch(`${window.BASE_URL}tax-mapping/images/${imageId}/reject`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.showNotification('Image rejected successfully', 'success');
                    this.refreshImageManager();
                } else {
                    this.showNotification(result.message || 'Failed to reject image', 'error');
                }
            } catch (error) {
                this.showNotification('Error rejecting image', 'error');
            }
        },

        deleteImage: async function(imageId) {
            if (!confirm('Are you sure you want to delete this image? This action cannot be undone.')) {
                return;
            }

            try {
                const response = await fetch(`${window.BASE_URL}tax-mapping/images/${imageId}`, {
                    method: 'DELETE'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.showNotification('Image deleted successfully', 'success');
                    this.refreshImageManager();
                } else {
                    this.showNotification(result.message || 'Failed to delete image', 'error');
                }
            } catch (error) {
                this.showNotification('Error deleting image', 'error');
            }
        },

        bulkApproveImages: async function() {
            const selectedIds = this.getSelectedImageIds();
            if (selectedIds.length === 0) {
                this.showNotification('Please select images to approve', 'warning');
                return;
            }

            try {
                const formData = new FormData();
                formData.append('image_ids', JSON.stringify(selectedIds));

                const response = await fetch(`${window.BASE_URL}tax-mapping/images/bulk-approve`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.showNotification(`${selectedIds.length} image(s) approved successfully`, 'success');
                    this.refreshImageManager();
                } else {
                    this.showNotification(result.message || 'Failed to approve images', 'error');
                }
            } catch (error) {
                this.showNotification('Error approving images', 'error');
            }
        },

        bulkRejectImages: async function() {
            const selectedIds = this.getSelectedImageIds();
            if (selectedIds.length === 0) {
                this.showNotification('Please select images to reject', 'warning');
                return;
            }

            const reason = prompt('Enter rejection reason:');
            if (!reason) return;

            try {
                const formData = new FormData();
                formData.append('image_ids', JSON.stringify(selectedIds));
                formData.append('rejection_reason', reason);

                const response = await fetch(`${window.BASE_URL}tax-mapping/images/bulk-reject`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.showNotification(`${selectedIds.length} image(s) rejected successfully`, 'success');
                    this.refreshImageManager();
                } else {
                    this.showNotification(result.message || 'Failed to reject images', 'error');
                }
            } catch (error) {
                this.showNotification('Error rejecting images', 'error');
            }
        },

        bulkDeleteImages: async function() {
            const selectedIds = this.getSelectedImageIds();
            if (selectedIds.length === 0) {
                this.showNotification('Please select images to delete', 'warning');
                return;
            }

            if (!confirm(`Are you sure you want to delete ${selectedIds.length} image(s)? This action cannot be undone.`)) {
                return;
            }

            try {
                // Delete images one by one (since we don't have bulk delete endpoint)
                let successCount = 0;
                let failCount = 0;

                for (const imageId of selectedIds) {
                    try {
                        const response = await fetch(`${window.BASE_URL}tax-mapping/images/${imageId}`, {
                            method: 'DELETE'
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            successCount++;
                        } else {
                            failCount++;
                        }
                    } catch (error) {
                        failCount++;
                    }
                }

                if (successCount > 0) {
                    this.showNotification(`${successCount} image(s) deleted successfully`, 'success');
                }
                if (failCount > 0) {
                    this.showNotification(`${failCount} image(s) failed to delete`, 'warning');
                }

                this.refreshImageManager();
            } catch (error) {
                this.showNotification('Error deleting images', 'error');
            }
        },

        getSelectedImageIds: function() {
            const checkboxes = document.querySelectorAll('#imageManagerContent input[type="checkbox"]:checked');
            return Array.from(checkboxes).map(cb => parseInt(cb.value));
        },

        showNotification: function(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;

            // Add to body
            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        },

        clearMapPolygons: function() {
            // Clear all parcel layers from the map
            (this.overlays.parcels || []).forEach(layer => { 
                try { 
                    this.map.removeLayer(layer); 
                } catch(_){} 
            });
            this.overlays.parcels = [];
            
            // Also clear drawn items if they exist
            if (this.drawnItems) {
                this.drawnItems.clearLayers();
            }
        },

        

        updateParcelLabels: function () {},

        // Wire controls and tools
        wireControls: function () {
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
            
            // Add new button event listeners
            on('lotPlotterBtn', () => this.showLotPlotterModal && this.showLotPlotterModal());
            on('measureTool', () => this.toggleMeasureTool && this.toggleMeasureTool());
            on('exportData', () => this.exportMapData && this.exportMapData());
            on('printMap', () => this.printMap && this.printMap());
            on('resetView', () => this.resetMapView && this.resetMapView());
            on('menuDrawShapes', () => this.showDrawShapesPanel());
            on('menuStreetView', () => this.toggleStreetView && this.toggleStreetView());
            on('menuPrint', () => this.printMap ? this.printMap() : window.print());
            on('menuSaveImage', () => window.print());
            
            // Basemap functionality
            this.wireBasemapControls();
            // Wire tabs in basemap sidebar
            this.wireBasemapTabs();
        },

        wireBasemapControls: function() {
            // Floating basemap button opens custom sidebar
            const basemapFab = document.getElementById('basemapFab');
            const sidebar = document.getElementById('basemapSidebar');
            const backdrop = document.getElementById('basemapBackdrop');
            const closeBtn = document.getElementById('basemapSidebarClose');
            const openSidebar = () => {
                    this.populateBasemapOffcanvas();
                if (sidebar) { sidebar.hidden = false; setTimeout(() => sidebar.classList.add('show'), 0); }
                if (backdrop) { backdrop.hidden = false; setTimeout(() => backdrop.classList.add('show'), 0); }
            };
            const closeSidebar = () => {
                if (sidebar) { sidebar.classList.remove('show'); setTimeout(() => { sidebar.hidden = true; }, 200); }
                if (backdrop) { backdrop.classList.remove('show'); setTimeout(() => { backdrop.hidden = true; }, 200); }
            };
            if (basemapFab) basemapFab.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            // Labels toggles - set as checked by default
            const brgyToggle = document.getElementById('toggleBarangayBoundaries');
            const labelToggle = document.getElementById('toggleBarangayLabels');
            
            // Set checkboxes as checked by default
            if (brgyToggle) {
                brgyToggle.checked = true;
                this.toggleBarangayBoundaries(true); // Enable barangay boundaries
            }
            if (labelToggle) {
                labelToggle.checked = true;
                this.toggleBarangayLabels(true); // Enable barangay labels
            }
            
            // Add event listeners
            if (brgyToggle) brgyToggle.addEventListener('change', (e)=> this.toggleBarangayBoundaries(!!e.target.checked));
            if (labelToggle) labelToggle.addEventListener('change', (e)=> this.toggleBarangayLabels(!!e.target.checked));

            // Layer controls
            const layerControls = {
                'parcelsLayer': 'parcels',
                'barangaysLayer': 'barangays',
                'cityLayer': 'city',
                'trafficLayer': 'traffic',
                'transitLayer': 'transit',
                'bicyclingLayer': 'bicycling'
            };

            Object.entries(layerControls).forEach(([checkboxId, layerKey]) => {
                const checkbox = document.getElementById(checkboxId);
                if (checkbox) {
                    checkbox.addEventListener('change', (e) => {
                        this.toggleLayer(layerKey, e.target.checked);
                    });
                }
            });
        },

        wireBasemapTabs: function() {
            const tabs = document.getElementById('basemapTabs');
            if (!tabs) return;
            tabs.addEventListener('click', (e) => {
                const btn = e.target.closest('.tab-btn');
                if (!btn) return;
                tabs.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
                btn.classList.add('active');
                const tab = btn.getAttribute('data-tab');
                document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('show'));
                const panel = document.getElementById(`tabContent-${tab}`);
                if (panel) panel.classList.add('show');
            });
        },

        populateBasemapOffcanvas: function () {
            const container = document.getElementById('basemapList');
            if (!container) return;
            container.innerHTML = '';
            const titles = {
                'osm': 'OpenStreetMap',
                'osm-transport': 'OSM Transport',
                'carto-light': 'Carto Light',
                'carto-dark': 'Carto Dark',
                'esri-streets': 'Esri Streets',
                'esri-imagery': 'Esri Imagery',
                'esri-topo': 'Esri Topo',
                'esri-gray': 'Esri Gray',
                'stamen-terrain': 'Stamen Terrain',
                'stamen-toner': 'Stamen Toner',
                'google-streets': 'Google Streets',
                'google-satellite': 'Google Satellite',
                'google-hybrid': 'Google Hybrid',
                'google-terrain': 'Google Terrain',
                'mapbox-streets': 'Mapbox Streets',
                'mapbox-satellite': 'Mapbox Satellite',
                'mapbox-light': 'Mapbox Light',
                'mapbox-dark': 'Mapbox Dark'
            };
            const order = [
                'osm','carto-light','carto-dark','esri-streets','esri-imagery','esri-topo','esri-gray',
                'stamen-terrain','stamen-toner','google-streets','google-satellite','google-hybrid','google-terrain',
                'mapbox-streets','mapbox-satellite','mapbox-light','mapbox-dark'
            ];
            order.forEach((key) => {
                if (!this.basemapLayers[key]) return;
                const col = document.createElement('div'); col.className = 'col-12';
                col.innerHTML = `
                    <div class="basemap-card ${this.currentBasemap===key?'active':''}" data-basemap="${key}">
                        <i class="fas fa-layer-group"></i>
                        <span class="basemap-label">${titles[key] || key}</span>
                    </div>
                `;
                container.appendChild(col);
            });

            // Delegate click (persistent). Remove previous handler to avoid duplicates.
            if (this._basemapClickHandler) {
                try { container.removeEventListener('click', this._basemapClickHandler); } catch(_) {}
            }
            this._basemapClickHandler = (e) => {
                const item = e.target.closest('[data-basemap]');
                if (!item) return;
                const key = item.getAttribute('data-basemap');
                this.changeBasemap(key);
                container.querySelectorAll('[data-basemap]').forEach(n => n.classList.remove('active'));
                item.classList.add('active');
            };
            container.addEventListener('click', this._basemapClickHandler);
        },

        // Wrapper to attach all map controls (keeps backward compatibility)
        addMapControls: function () {
            // Currently this wires basemap and layer controls
            this.wireBasemapControls();
            // Add other control initializations here if needed in future
        },

        toggleLayer: function(layerKey, visible) {
            // Layer management implementation
            switch(layerKey) {
                case 'parcels':
                    this._toggleOverlay('parcels', visible);
                    break;
                case 'traffic':
                    this.toggleTraffic(visible);
                    break;
                case 'transit':
                    this.toggleTransit(visible);
                    break;
                case 'bicycling':
                    this.toggleBicycling(visible);
                    break;
                default:
                    console.log(`Layer ${layerKey} toggle not implemented yet`);
            }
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
            if (key === 'parcels') {
                (this.overlays.parcels || []).forEach(p => {
                    try { on ? p.addTo(this.map) : this.map.removeLayer(p); } catch(_){}
                });
            }
        },

        // Basemap management
        currentBasemap: 'osm', // Default to OpenStreetMap
        basemapLayers: {},

        initializeBasemapLayers: function() {
            // Get API keys from environment variables
            const googleKey = window.GOOGLE_KEY || '';
            const mapboxToken = window.MAPBOX_TOKEN || '';

            // OpenStreetMap (default)
            this.basemapLayers.osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            });

            // OpenStreetMap variants
            this.basemapLayers['osm-transport'] = L.tileLayer('https://{s}.tile.thunderforest.com/transport/{z}/{x}/{y}.png?apikey=your_thunderforest_key', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, &copy; <a href="https://www.thunderforest.com/">Thunderforest</a>',
                maxZoom: 19
            });

            // Google Maps layers (if API key is available)
            if (googleKey) {
                this.basemapLayers['google-streets'] = L.gridLayer.googleMutant({
                    type: 'roadmap',
                    maxZoom: 21
                });

                this.basemapLayers['google-satellite'] = L.gridLayer.googleMutant({
                    type: 'satellite',
                    maxZoom: 21
                });

                this.basemapLayers['google-hybrid'] = L.gridLayer.googleMutant({
                    type: 'hybrid',
                    maxZoom: 21
                });

                this.basemapLayers['google-terrain'] = L.gridLayer.googleMutant({
                    type: 'terrain',
                    maxZoom: 21
                });
            }

            // Mapbox layers (if token is available)
            if (mapboxToken) {
                this.basemapLayers['mapbox-streets'] = L.tileLayer(`https://api.mapbox.com/styles/v1/mapbox/streets-v11/tiles/{z}/{x}/{y}?access_token=${mapboxToken}`, {
                    attribution: '&copy; <a href="https://www.mapbox.com/">Mapbox</a>',
                    maxZoom: 22
                });

                this.basemapLayers['mapbox-satellite'] = L.tileLayer(`https://api.mapbox.com/styles/v1/mapbox/satellite-v9/tiles/{z}/{x}/{y}?access_token=${mapboxToken}`, {
                    attribution: '&copy; <a href="https://www.mapbox.com/">Mapbox</a>',
                    maxZoom: 22
                });

                this.basemapLayers['mapbox-light'] = L.tileLayer(`https://api.mapbox.com/styles/v1/mapbox/light-v10/tiles/{z}/{x}/{y}?access_token=${mapboxToken}`, {
                    attribution: '&copy; <a href="https://www.mapbox.com/">Mapbox</a>',
                    maxZoom: 22
                });

                this.basemapLayers['mapbox-dark'] = L.tileLayer(`https://api.mapbox.com/styles/v1/mapbox/dark-v10/tiles/{z}/{x}/{y}?access_token=${mapboxToken}`, {
                    attribution: '&copy; <a href="https://www.mapbox.com/">Mapbox</a>',
                    maxZoom: 22
                });
            }

            // CartoDB variants
            this.basemapLayers['carto-light'] = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20
            });

            this.basemapLayers['carto-dark'] = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20
            });

            // Esri layers
            this.basemapLayers['esri-streets'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; <a href="https://www.esri.com/">Esri</a>',
                maxZoom: 19
            });

            this.basemapLayers['esri-imagery'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; <a href="https://www.esri.com/">Esri</a>',
                maxZoom: 19
            });

            this.basemapLayers['esri-topo'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; <a href="https://www.esri.com/">Esri</a>',
                maxZoom: 19
            });

            this.basemapLayers['esri-gray'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; <a href="https://www.esri.com/">Esri</a>',
                maxZoom: 19
            });

            // Stamen layers
            this.basemapLayers['stamen-terrain'] = L.tileLayer('https://stamen-tiles-{s}.a.ssl.fastly.net/terrain/{z}/{x}/{y}{r}.png', {
                attribution: 'Map tiles by <a href="http://stamen.com">Stamen Design</a>, <a href="http://creativecommons.org/licenses/by/3.0">CC BY 3.0</a> &mdash; Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                subdomains: 'abcd',
                maxZoom: 18
            });

            this.basemapLayers['stamen-toner'] = L.tileLayer('https://stamen-tiles-{s}.a.ssl.fastly.net/toner/{z}/{x}/{y}{r}.png', {
                attribution: 'Map tiles by <a href="http://stamen.com">Stamen Design</a>, <a href="http://creativecommons.org/licenses/by/3.0">CC BY 3.0</a> &mdash; Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                subdomains: 'abcd',
                maxZoom: 20
            });
        },

        // Barangay boundaries from local GeoJSON
        ensureBarangayLayer: function() {
            if (this.brgyLayer) return this.brgyLayer;
            const url = this.config.localGeojson.barangays;
            const randomColor = (seed) => {
                // deterministic hash to color
                let h = 0; for (let i=0; i<seed.length; i++) { h = (h*31 + seed.charCodeAt(i)) >>> 0; }
                const r = 100 + (h & 0x7F); const g = 100 + ((h>>7)&0x7F); const b = 100 + ((h>>14)&0x7F);
                return `rgb(${r},${g},${b})`;
            };
            this.brgyLayer = L.geoJSON(null, {
                style: (feature) => {
                    const name = (feature?.properties?.ADM4_EN || 'Brgy');
                    return { color: randomColor(name), weight: 1.5, fillOpacity: 0 };
                },
                // Make barangay polygons non-editable by Geoman
                pmIgnore: true
            });
            fetch(url).then(r=>r.json()).then(geo=>{ 
                try { 
                    this.brgyLayer.addData(geo);
                    // Ensure all barangay polygons are non-editable
                    this.brgyLayer.eachLayer((layer) => {
                        if (layer.pm) {
                            layer.pm.disable();
                            layer.pm.enable = () => {}; // Override to prevent enabling
                        }
                    });
                } catch(_){} 
            });
            return this.brgyLayer;
        },

        ensureBarangayLabelLayer: function() {
            if (this.brgyLabelLayer) return this.brgyLabelLayer;
            this.brgyLabelLayer = L.layerGroup();
            const layer = this.ensureBarangayLayer();
            const addLabels = () => {
                this.brgyLabelLayer.clearLayers();
                layer.eachLayer((poly) => {
                    try {
                        const f = poly.feature; if (!f) return;
                        const name = f.properties?.ADM4_EN || 'Barangay';
                        const center = poly.getBounds().getCenter();
                        const div = L.divIcon({ className: 'brgy-label', html: name, iconAnchor: [0,0] });
                        L.marker(center, { icon: div, interactive: false }).addTo(this.brgyLabelLayer);
                    } catch(_){}
                });
            };
            layer.on('add', addLabels);
            layer.on('layeradd', addLabels);
            addLabels();
            return this.brgyLabelLayer;
        },

        toggleBarangayBoundaries: function(on) {
            const layer = this.ensureBarangayLayer();
            if (on) {
                layer.addTo(this.map);
                // Ensure barangay polygons remain non-editable when added to map
                layer.eachLayer((brgyPolygon) => {
                    if (brgyPolygon.pm) {
                        brgyPolygon.pm.disable();
                        brgyPolygon.pm.enable = () => {}; // Prevent enabling Geoman tools
                    }
                });
            } else {
                this.map.removeLayer(layer);
            }
            
            // Save state to localStorage
            const flags = (() => { try { return JSON.parse(localStorage.getItem('layer_flags') || '{}') || {}; } catch(_) { return {}; } })();
            flags.brgy = on;
            localStorage.setItem('layer_flags', JSON.stringify(flags));
        },

        toggleBarangayLabels: function(on) {
            const layer = this.ensureBarangayLabelLayer();
            if (on) layer.addTo(this.map); else this.map.removeLayer(layer);
            
            // Save state to localStorage
            const flags = (() => { try { return JSON.parse(localStorage.getItem('layer_flags') || '{}') || {}; } catch(_) { return {}; } })();
            flags.labels = on;
            localStorage.setItem('layer_flags', JSON.stringify(flags));
        },

        changeBasemap: function(basemapType) {
            if (this.basemapLayers[basemapType]) {
                // Remove current basemap
                if (this.basemapLayers[this.currentBasemap]) {
                    this.map.removeLayer(this.basemapLayers[this.currentBasemap]);
                }

                // Add new basemap
                this.basemapLayers[basemapType].addTo(this.map);
                this.currentBasemap = basemapType;

                // Update UI
                document.querySelectorAll('.basemap-card').forEach(card => {
                    card.classList.remove('active');
                });
                const activeCard = document.querySelector(`[data-basemap="${basemapType}"]`);
                if (activeCard) {
                    activeCard.classList.add('active');
                    const currentBasemapEl = document.getElementById('currentBasemapName');
                    if (currentBasemapEl) {
                        currentBasemapEl.textContent = activeCard.querySelector('.basemap-label').textContent;
                    }
                }

                // Removed toast notification per request
            } else {
                this.showNotification(`Basemap ${basemapType} not available`, 'error');
            }
        },

        showNotification: function(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 3000);
        },

        showLoading: function (show) {
            if (!this.loadingEl) this.loadingEl = document.getElementById('loadingSpinner');
            if (!this.loadingEl) return;
            this.loadingEl.style.display = show ? '' : 'none';
        },

        // Google data layers toggles
        toggleTraffic: function (on) { if (!this.trafficLayer) return; this.trafficLayer.setMap(on ? this.map : null); },
        toggleTransit: function (on) { if (!this.transitLayer) return; this.transitLayer.setMap(on ? this.map : null); },
        toggleBicycling: function (on) { if (!this.bicyclingLayer) return; this.bicyclingLayer.setMap(on ? this.map : null); },

        // Simple Street View toggle
        toggleStreetView: function () { const sv = this.map.getStreetView(); if (sv.getVisible()) { sv.setVisible(false); return; } sv.setPosition(this.map.getCenter()); sv.setVisible(true); },

        // Property Registration Modal Functions
        showPropertyRegistrationModal: function(layer, shapeType) {
            // Store current layer and shape type
            this.registrationLayer = layer;
            this.registrationShapeType = shapeType;
            
            // Calculate and populate area and coordinates
            this.populateLocationData(layer);
            
            // Show the modal
            const modalElement = document.getElementById('propertyRegistrationModal');
            if (modalElement) {
                // Check if Bootstrap is available
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    try {
                        // Use Bootstrap 5 modal API
                        const modal = new bootstrap.Modal(modalElement, {
                            backdrop: true,
                            keyboard: true,
                            focus: true
                        });
                        modal.show();
                        
                        // Initialize modal functionality after modal is shown
                        modalElement.addEventListener('shown.bs.modal', () => {
                            this.initializePropertyRegistrationModal();
                        }, { once: true });
                    } catch (error) {
                        console.error('Bootstrap modal error:', error);
                        // Fallback: show modal manually
                        this.showModalManually(modalElement);
                    }
                } else {
                    console.warn('Bootstrap not available, using manual modal display');
                    // Fallback: show modal manually
                    this.showModalManually(modalElement);
                }
            }
        },

        showModalManually: function(modalElement) {
            // Manual modal display fallback
            modalElement.classList.add('show');
            modalElement.style.display = 'block';
            document.body.classList.add('modal-open');
            
            // Create backdrop
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            document.body.appendChild(backdrop);
            
            // Initialize modal functionality
            this.initializePropertyRegistrationModal();
            
            // Handle close button
            const closeBtn = modalElement.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.onclick = () => this.hideModalManually(modalElement);
            }
            
            // Handle backdrop click
            backdrop.onclick = () => this.hideModalManually(modalElement);
        },

        hideModalManually: function(modalElement) {
            modalElement.classList.remove('show');
            modalElement.style.display = 'none';
            document.body.classList.remove('modal-open');
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
        },

        populateLocationData: function(layer) {
            // Calculate area
            const area = this.calculateLayerArea(layer);
            document.getElementById('propertyArea').value = area ? area.toFixed(2) : '0.00';
            
            // Get coordinates
            const bounds = layer.getBounds();
            const center = bounds.getCenter();
            document.getElementById('propertyCoordinates').value = `${center.lat.toFixed(6)}, ${center.lng.toFixed(6)}`;

            // Auto-detect barangay and ZIP using loaded barangay GeoJSON layer if available
            try {
                const brgyLayer = this.layers && this.layers.barangays;
                let barangayName = null;
                if (brgyLayer && typeof brgyLayer.eachLayer === 'function') {
                    // Prefer center-in-polygon due to perf; fallback to bounds containment
                    brgyLayer.eachLayer(poly => {
                        if (barangayName) return;
                        if (poly.getBounds && poly.getBounds().contains(center)) {
                            barangayName = poly.feature?.properties?.ADM4_EN || null;
                        }
                    });
                }

                if (barangayName) {
                    // Fill select if exists
                    const brgySelect = document.getElementById('barangaySelect');
                    if (brgySelect) {
                        const opt = Array.from(brgySelect.options).find(o => (o.text || '').trim().toLowerCase() === barangayName.trim().toLowerCase());
                        if (opt) brgySelect.value = opt.value;
                    }
                    // Fill readonly/input field if exists
                    const brgyInput = document.getElementById('propertyBarangay');
                    if (brgyInput) brgyInput.value = barangayName;

                    // Set default ZIP per city if available; Iriga default 4430 unless specified
                    const zipEl = document.getElementById('propertyZipCode');
                    if (zipEl && !zipEl.value) zipEl.value = '4430';
                }
            } catch(_) { /* non-fatal */ }
        },

        initializePropertyRegistrationModal: function() {
            // Initialize owner search
            this.initializeOwnerSearch();
            
            // Initialize PIN generation
            this.initializePinGeneration();
            // Format PIN field on blur to Iriga style if components exist
            const pinInput = document.getElementById('pin');
            if (pinInput) {
                pinInput.addEventListener('blur', () => {
                    const formatted = this.formatPinFromForm();
                    if (formatted) pinInput.value = formatted;
                });
            }
            
            // Initialize form validation
            this.initializeFormValidation();
        },
        formatPinFromForm: function() {
            const prov = (document.getElementById('province_code')?.value || '').toString().padStart(3,'0');
            const mun = (document.getElementById('municipality_code')?.value || '').toString().padStart(2,'0');
            const brgy = (document.getElementById('barangay_code')?.value || '').toString().padStart(3,'0');
            const sec = (document.getElementById('section_code')?.value || '').toString().padStart(2,'0');
            const parcel = (document.getElementById('parcel_number')?.value || '').toString().padStart(3,'0');
            if (prov && mun && brgy && sec && parcel && ![prov,mun,brgy,sec,parcel].some(x=>x==='000' || x==='')) {
                return `${prov}-${mun}-${brgy}-${sec}-${parcel}`;
            }
            return null;
        },

        initializeOwnerSearch: function() {
            const searchInput = document.getElementById('ownerSearchInput');
            const addNewBtn = document.getElementById('addNewOwnerBtn');
            const newOwnerForm = document.getElementById('newOwnerForm');
            const cancelNewOwnerBtn = document.getElementById('cancelNewOwnerBtn');
            const saveNewOwnerBtn = document.getElementById('saveNewOwnerBtn');
            const ownerSelect = document.getElementById('ownerSelect');
            const ownerPropertySelect = document.getElementById('ownerPropertySelect');

            // Owner search functionality
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    this.searchOwners(e.target.value);
                });
            }

            if (ownerSelect) {
                ownerSelect.addEventListener('change', (e) => {
                    const id = parseInt(e.target.value, 10);
                    if (id) {
                        this.selectOwner(id);
                        const hidden = document.getElementById('ownerIdHidden');
                        if (hidden) hidden.value = String(id);
                        this.fetchOwnerProperties(id);
                    }
                });
            }

            if (ownerPropertySelect) {
                ownerPropertySelect.addEventListener('change', (e) => {
                    const propId = e.target.value;
                    
                    // Store the selected property ID
                    this.selectedOwnerPropertyId = propId || null;
                    
                    // Find the selected property from cache
                    const selectedProperty = (this.ownerPropertiesCache || []).find(x => String(x.property_id) === String(propId));
                    
                    // Update selected property display
                    const disp = document.getElementById('selectedPropertyDisplay');
                    if (disp) {
                        if (!propId || !selectedProperty) {
                            disp.innerHTML = '<span class="text-muted">No property selected</span>';
                            disp.onclick = null;
                        } else {
                            // Create display label with registration status
                            const label = [selectedProperty.pin || ('ID ' + selectedProperty.property_id), 
                                         (selectedProperty.barangay || selectedProperty.barangay_code), 
                                         selectedProperty.street_address].filter(Boolean).join(' • ');
                            
                            // Check if property is registered - only if it has a PIN (exists in parcels table)
                            const isRegistered = !!selectedProperty.pin;
                            const statusIcon = isRegistered ? '✅' : '⚠️';
                            const statusText = isRegistered ? 'Registered' : 'Unregistered';
                            const statusClass = isRegistered ? 'text-success' : 'text-warning';
                            
                            disp.innerHTML = `
                                <div class="d-flex align-items-center">
                                    <span class="me-2">${statusIcon}</span>
                                    <span class="flex-grow-1">${label}</span>
                                    <small class="${statusClass} ms-2">${statusText}</small>
                                </div>
                            `;
                            disp.onclick = () => this.openSelectedPropertyModal(selectedProperty);
                            
                            // Apply property data to form fields
                            this.applySelectedPropertyToForm(selectedProperty);
                        }
                    }
                    
                    // Update hidden input field for form submission
                    const hiddenInput = document.getElementById('ownerIdHidden');
                    if (hiddenInput) {
                        hiddenInput.value = this.selectedOwnerPropertyId || '';
                    }
                });
            }

            // Show new owner form
            if (addNewBtn) {
                addNewBtn.addEventListener('click', () => {
                    newOwnerForm.style.display = 'block';
                    this.clearOwnerSearch();
                });
            }

            // Cancel new owner form
            if (cancelNewOwnerBtn) {
                cancelNewOwnerBtn.addEventListener('click', () => {
                    newOwnerForm.style.display = 'none';
                    this.clearNewOwnerForm();
                });
            }

            // Save new owner
            if (saveNewOwnerBtn) {
                saveNewOwnerBtn.addEventListener('click', () => {
                    this.saveNewOwner();
                });
            }
        },

        applySelectedPropertyToForm: function(p) {
            if (!p) return;
            
            // Store the selected property data for reference
            this.selectedPropertyData = p;
            
            // Auto-fill common fields from selected property record
            const setVal = (id, val) => { 
                const el = document.getElementById(id); 
                if (el && (val !== undefined && val !== null && val !== '')) {
                    el.value = String(val); 
                }
            };
            
            // Fill form fields with property data
            setVal('propertyType', p.property_type);
            setVal('blockNumber', p.block_number || p.block_no);
            setVal('lotNumber', p.lot_number || p.lot_no);
            setVal('titleNumber', p.title_number);
            
            // Address fields
            const composed = [p.street_address, (p.barangay || p.barangay_code)].filter(Boolean).join(', ');
            setVal('propertyAddress', composed);
            
            // Barangay selection
            const brgySel = document.getElementById('propertyBarangay');
            if (brgySel) {
                const b = (p.barangay || p.barangay_code || '').toString();
                // Try to select by visible text or value
                let matched = false;
                for (const opt of brgySel.options) {
                    if (!opt) continue;
                    const txt = (opt.textContent || '').trim().toLowerCase();
                    const val = (opt.value || '').trim().toLowerCase();
                    if (b && (txt === b.toLowerCase() || val === b.toLowerCase())) { 
                        brgySel.value = opt.value; 
                        matched = true; 
                        break; 
                    }
                }
            }
            
            setVal('propertyCity', p.city || p.city_municipality);
            setVal('propertyProvince', p.province);

            // Area handling: prefer polygon-computed area; only backfill if empty
            const areaEl = document.getElementById('propertyArea');
            const currentArea = parseFloat(areaEl ? areaEl.value : '');
            // Only use existing area_sqm as a hint if the polygon hasn't been drawn yet
            if (areaEl && (isNaN(currentArea) || currentArea <= 0)) {
                if (p.area_sqm && parseFloat(p.area_sqm) > 0) {
                    areaEl.value = String(p.area_sqm);
                }
            }
        },

        searchOwners: function(searchTerm) {
            if (!searchTerm || searchTerm.length < 2) {
                document.getElementById('ownerSearchResults').style.display = 'none';
                return;
            }

            const query = '?q=' + encodeURIComponent(searchTerm) + '&include_properties=true';
            const origins = [
                window.location.origin + '/iassess/tax-mapping/owners' + query,
                window.location.origin + '/tax-mapping/owners' + query,
                '/iassess/tax-mapping/owners' + query,
                '/tax-mapping/owners' + query
            ];

            const tryFetch = (idx) => {
                if (idx >= origins.length) {
                    this.displayOwnerSearchResults([]);
                    return;
                }
                fetch(origins[idx], { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }})
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(data => {
                        if (!data || data.success !== true) throw new Error('Bad payload');
                        return data;
                    })
                    .then(data => {
                    if (!data || data.success !== true) {
                        this.displayOwnerSearchResults([]);
                            return;
                        }
                        // Normalize API owners into UI owner shape
                        const owners = (data.owners || []).map(o => ({
                            id: parseInt(o.user_id, 10),
                            user_id: parseInt(o.user_id, 10),
                            name: o.name || '',
                            phone: o.phone || '',
                            email: o.email || '',
                            address: o.address || ''
                        }));

                        this.ownerSearchCache = this.ownerSearchCache || {};
                        owners.forEach(o => { this.ownerSearchCache[o.id] = o; });
                        this.displayOwnerSearchResults(owners);

                        // Populate dropdown
                        const ownerSelect = document.getElementById('ownerSelect');
                        if (ownerSelect) {
                            // preserve placeholder
                            ownerSelect.innerHTML = '<option value="">— Select —</option>' + owners.map(o => (
                                `<option value="${o.id}">${o.name}</option>`
                            )).join('');

                            // Auto-select when exactly one match
                            if (owners.length === 1) {
                                ownerSelect.value = String(owners[0].id);
                                this.selectOwner(owners[0].id);
                                const hidden = document.getElementById('ownerIdHidden');
                                if (hidden) hidden.value = String(owners[0].id);
                            }
                        }
                    })
                    .catch(() => tryFetch(idx + 1));
            };

            tryFetch(0);
        },

        displayOwnerSearchResults: function(owners) {
            const resultsContainer = document.getElementById('ownerSearchResults');
            
            if (owners.length === 0) {
                resultsContainer.innerHTML = '<div class="alert alert-info">No owners found matching your search.</div>';
            } else {
                let html = '<div class="list-group">';
                owners.forEach(owner => {
                    const propertyCount = owner.property_count || 0;
                    const propertyCountText = propertyCount > 0 ? `<span class="badge bg-primary ms-2">${propertyCount} properties</span>` : '';
                    
                    html += `
                        <div class="list-group-item list-group-item-action" onclick="taxMapping.selectOwner(${owner.id})">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">${owner.name} ${propertyCountText}</h6>
                                    <p class="mb-1 text-muted">${owner.address || ''}</p>
                                    <small class="text-muted">${owner.phone || ''} ${owner.email ? '• ' + owner.email : ''}</small>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                resultsContainer.innerHTML = html;
            }
            
            resultsContainer.style.display = 'block';
        },

        selectOwner: function(ownerId) {
            this.ownerSearchCache = this.ownerSearchCache || {};
            const cached = this.ownerSearchCache[ownerId];
            if (cached) {
                // Ensure selectedOwner has a stable id field
                this.selectedOwner = {
                    id: cached.id,
                    name: cached.name,
                    phone: cached.phone,
                    email: cached.email,
                    address: cached.address
                };
                this.displaySelectedOwner(this.selectedOwner);
                
                // Update the owner dropdown to show selected value
                const ownerSelect = document.getElementById('ownerSelect');
                if (ownerSelect) {
                    ownerSelect.value = String(ownerId);
                }
                
                document.getElementById('ownerSearchResults').style.display = 'none';
                document.getElementById('ownerSearchInput').value = '';
                const hidden = document.getElementById('ownerIdHidden');
                if (hidden) hidden.value = String(this.selectedOwner.id);
                this.fetchOwnerProperties(this.selectedOwner.id);
            }
        },

        fetchOwnerProperties: function(userId) {
            const query = '?user_id=' + encodeURIComponent(userId);
            const origins = [
                window.location.origin + '/iassess/tax-mapping/owner-properties' + query,
                window.location.origin + '/tax-mapping/owner-properties' + query,
                '/iassess/tax-mapping/owner-properties' + query,
                '/tax-mapping/owner-properties' + query
            ];

            const ownerPropertySelect = document.getElementById('ownerPropertySelect');
            if (!ownerPropertySelect) return;
            ownerPropertySelect.innerHTML = '<option value="">Loading…</option>';

            const tryFetch = (idx) => {
                if (idx >= origins.length) {
                    ownerPropertySelect.innerHTML = '<option value="">— No properties found —</option>';
                    return;
                }
                fetch(origins[idx], { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }})
                    .then(res => { if (!res.ok) throw new Error('HTTP ' + res.status); return res.json(); })
                    .then(data => {
                        if (!data || data.success !== true) throw new Error('Bad payload');
                        const props = data.properties || [];
                        this.ownerPropertiesCache = props;
                        if (props.length === 0) {
                            ownerPropertySelect.innerHTML = '<option value="">— No properties found —</option>';
                            return;
                        }
                        // Preserve current selection
                        const currentValue = ownerPropertySelect.value;
                        
                        const options = ['<option value="">— No property selected —</option>']
                            .concat(props.map(p => {
                                const barangay = p.barangay || p.barangay_code;
                                const label = [p.pin || ('ID ' + p.property_id), barangay, p.street_address]
                                    .filter(Boolean).join(' • ');
                                
                                // Check if property is registered - only if it has a PIN (exists in parcels table)
                                const isRegistered = !!p.pin;
                                const statusIcon = isRegistered ? '✅' : '⚠️';
                                const statusText = isRegistered ? ' (Registered)' : ' (Unregistered)';
                                
                                return `<option value="${p.property_id}" data-registered="${isRegistered}">${statusIcon} ${label}${statusText}</option>`;
                            }));
                        ownerPropertySelect.innerHTML = options.join('');
                        
                        // Add helper text to explain the indicators
                        this.addPropertySelectionHelper();
                        
                        // Restore previous selection if it still exists
                        if (currentValue && props.some(p => String(p.property_id) === String(currentValue))) {
                            ownerPropertySelect.value = currentValue;
                            // Trigger change event to update displays
                            const event = new Event('change', { bubbles: true });
                            ownerPropertySelect.dispatchEvent(event);
                        }
                    })
                    .catch(() => tryFetch(idx + 1));
            };

            tryFetch(0);
        },

        displaySelectedOwner: function(owner) {
            const displayContainer = document.getElementById('selectedOwnerDisplay');
            displayContainer.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${owner.name}</strong><br>
                        <small class="text-muted">${owner.phone || ''} ${owner.email ? '• ' + owner.email : ''}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="taxMapping.clearSelectedOwner()" tabindex="-1">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            // Bind modal opener
            displayContainer.onclick = (e) => {
                // Prevent clearing the owner when clicking the small X
                const closeBtn = e.target.closest('button');
                if (closeBtn && closeBtn !== displayContainer) return;
                this.openOwnerDetailsModal(owner.id);
            };
        },

        clearSelectedOwner: function() {
            this.selectedOwner = null;
            const ownerBtn = document.getElementById('selectedOwnerDisplay');
            if (ownerBtn) {
                ownerBtn.innerHTML = '<span class="text-muted">No owner selected</span>';
                ownerBtn.onclick = null;
            }
            // Reset hidden field
            const hidden = document.getElementById('ownerIdHidden');
            if (hidden) hidden.value = '';
            // Reset search input and results
            const searchInput = document.getElementById('ownerSearchInput');
            if (searchInput) searchInput.value = '';
            const results = document.getElementById('ownerSearchResults');
            if (results) results.style.display = 'none';
            // Reset owner select
            const ownerSelect = document.getElementById('ownerSelect');
            if (ownerSelect) ownerSelect.value = '';
            // Reset properties dropdown and cache
            this.clearSelectedProperty();
        },

        clearSelectedProperty: function() {
            this.selectedOwnerPropertyId = null;
            this.selectedPropertyData = null;
            
            const ownerPropertySelect = document.getElementById('ownerPropertySelect');
            if (ownerPropertySelect) {
                ownerPropertySelect.innerHTML = '<option value="">— No property selected —</option>';
                ownerPropertySelect.value = '';
            }
            
            this.ownerPropertiesCache = [];
            
            // Reset selected property display
            const spDisp = document.getElementById('selectedPropertyDisplay');
            if (spDisp) {
                spDisp.innerHTML = '<span class="text-muted">No property selected</span>';
                spDisp.onclick = null;
            }
        },

        selectProperty: function(propertyId) {
            const ownerPropertySelect = document.getElementById('ownerPropertySelect');
            if (ownerPropertySelect) {
                ownerPropertySelect.value = String(propertyId);
                // Trigger the change event to update displays
                const event = new Event('change', { bubbles: true });
                ownerPropertySelect.dispatchEvent(event);
            }
        },

        openOwnerDetailsModal: function(userId) {
            if (!userId) return;
            const tryFetch = (urls, idx) => {
                if (idx >= urls.length) { this.fillOwnerDetailsModal(null); return; }
                fetch(urls[idx], { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }})
                    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                    .then(j => { if (!j.success) throw new Error('bad'); this.fillOwnerDetailsModal(j.owner); })
                    .catch(() => tryFetch(urls, idx + 1));
            };
            const urls = [
                window.location.origin + '/iassess/tax-mapping/owners/' + userId,
                window.location.origin + '/tax-mapping/owners/' + userId,
                '/iassess/tax-mapping/owners/' + userId,
                '/tax-mapping/owners/' + userId
            ];
            tryFetch(urls, 0);
            const modalEl = document.getElementById('ownerDetailsModal');
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        },

        fillOwnerDetailsModal: function(owner) {
            const setText = (id, text) => { const el = document.getElementById(id); if (el) el.textContent = text || '—'; };
            if (!owner) {
                setText('ownerFullName', 'Not available');
                return;
            }
            setText('ownerFullName', owner.full_name || owner.name || '—');
            setText('ownerRolePosition', [owner.role, owner.position].filter(Boolean).join(' • '));
            setText('ownerEmail', owner.email);
            setText('ownerPhone', owner.phone);
            setText('ownerAltPhone', owner.alt_phone);
            const addr = [owner.address_line1, owner.address_line2, owner.barangay, owner.city, owner.province, owner.zip_code]
                .filter(Boolean).join(', ');
            setText('ownerAddress', addr);
            setText('ownerStatus', owner.status);
            setText('ownerCreatedAt', owner.created_at);
            const img = document.getElementById('ownerProfilePicture');
            if (img) {
                if (owner.profile_picture) {
                    const candidates = [];
                    if (owner.profile_picture.startsWith('http')) {
                        candidates.push(owner.profile_picture);
                    } else {
                        // Most installs store under /uploads/profile_pictures
                        candidates.push((window.BASE_URL || '/') + 'uploads/profile_pictures/' + owner.profile_picture);
                        // Fallback older path under public/
                        candidates.push((window.BASE_URL || '/') + 'public/uploads/profile_pictures/' + owner.profile_picture);
                    }

                    const trySet = (idx) => {
                        if (idx >= candidates.length) { img.style.display = 'none'; return; }
                        const test = new Image();
                        test.onload = () => { img.src = candidates[idx]; img.style.display = ''; };
                        test.onerror = () => trySet(idx + 1);
                        test.src = candidates[idx];
                    };
                    trySet(0);
                } else {
                    img.style.display = 'none';
                }
            }
        },

        openSelectedPropertyModal: function(p) {
            if (!p) return;
            const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v || '—'; };
            set('spPin', p.pin || '—');
            set('spType', p.property_type || '—');
            set('spUse', p.land_use || '—');
            set('spBarangay', p.barangay || p.barangay_code || '—');
            set('spStreet', p.street_address || '—');
            set('spArea', (p.area_sqm != null ? p.area_sqm : '—'));
            set('spStatus', p.status || '—');
            const modalEl = document.getElementById('selectedPropertyModal');
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        },

        clearOwnerSearch: function() {
            document.getElementById('ownerSearchInput').value = '';
            document.getElementById('ownerSearchResults').style.display = 'none';
        },

        clearNewOwnerForm: function() {
            document.getElementById('newOwnerForm').querySelectorAll('input, select, textarea').forEach(field => {
                field.value = '';
            });
        },

        saveNewOwner: function() {
            const form = document.getElementById('newOwnerForm');
            const formData = new FormData(form);
            
            // Get form values
            const newOwner = {
                name: document.getElementById('newOwnerName').value,
                phone: document.getElementById('newOwnerPhone').value,
                email: document.getElementById('newOwnerEmail').value,
                status: document.getElementById('newOwnerStatus').value,
                address: document.getElementById('newOwnerAddress').value,
                barangay: document.getElementById('newOwnerBarangay').value,
                zipCode: document.getElementById('newOwnerZipCode').value
            };

            // Validate required fields
            if (!newOwner.name) {
                alert('Please enter the owner name');
                return;
            }

            // Persist via API
            const url = `${this.config.apiUrl}owners`;
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify(newOwner)
            })
            .then(async (r) => {
                const data = await r.json().catch(() => ({}));
                if (!r.ok || data.success === false) {
                    throw new Error(data?.message || `Failed to create owner (${r.status})`);
                }
                const created = data.owner || data.data || data;
                this.selectedOwner = created;
                this.displaySelectedOwner(created);
                const formEl = document.getElementById('newOwnerForm');
                if (formEl) formEl.style.display = 'none';
            this.clearNewOwnerForm();
            this.showNotification('Owner registered successfully!', 'success');
            })
            .catch((e) => {
                console.warn(e);
                this.showNotification(`Failed to register owner: ${e.message}`, 'danger');
            });
        },

        initializePinGeneration: function() {
            const generateBtn = document.getElementById('generatePinBtn');
            if (generateBtn) {
                generateBtn.addEventListener('click', () => {
                    const formatted = this.formatPinFromForm();
                    if (formatted) {
                        const pinInput = document.getElementById('pinNumber');
                        if (pinInput) pinInput.value = formatted;
                    } else {
                        this.generatePinNumber();
                    }
                });
            }
        },

        generatePinNumber: function() {
            const pinInput = document.getElementById('pinNumber');
            if (pinInput) {
                // Fallback PIN: 046-20-001-01-XXX (Iriga defaults) if components missing
                const fallback = this.formatPinFromForm() || (function(){
                    const rand = Math.floor(Math.random() * 1000).toString().padStart(3,'0');
                    return `046-20-001-01-${rand}`; // Iriga city default pattern
                })();
                pinInput.value = fallback;
            }
        },


        initializeFormValidation: function() {
            const saveBtn = document.getElementById('savePropertyBtn');
            if (saveBtn) {
                saveBtn.addEventListener('click', () => {
                    this.saveProperty();
                });
            }


            const scope = document.getElementById('registrationScope');
            if (scope) {
                scope.addEventListener('change', () => this.onScopeChanged(scope.value));
                this.onScopeChanged(scope.value);
            }
        },
        onScopeChanged: function(scope) {
            const show = (id, visible) => { const el = document.getElementById(id); if (el) el.style.display = visible ? '' : 'none'; };
            const isSubdivision = scope === 'subdivision';
            show('subdivisionNameGroup', isSubdivision);
            show('subdivisionPhaseGroup', isSubdivision);
            show('subdivisionBlocksGroup', isSubdivision);
            show('subdivisionLotsGroup', isSubdivision);
            const isCorridor = scope === 'row' || scope === 'easement';
            show('corridorTypeGroup', isCorridor);

            // Preselect propertyType for common scopes (non-blocking)
            const typeEl = document.getElementById('propertyType');
            if (typeEl) {
                if (scope === 'row') typeEl.value = 'special';
                else if (scope === 'easement') typeEl.value = 'special';
                else if (scope === 'subdivision') typeEl.value = 'residential';
                
                // Add change listener to handle owner requirement
                typeEl.addEventListener('change', this.handlePropertyTypeChange.bind(this));
                this.handlePropertyTypeChange(); // Initial call
            }
        },

        handlePropertyTypeChange: function() {
            const propertyType = document.getElementById('propertyType')?.value;
            if (!propertyType) return;

            // Property types that don't require traditional property identifiers
            const infrastructureTypes = [
                'road', 'right of way', 'right-of-way', 'highway', 'street', 'avenue',
                'easement', 'utility', 'utility line', 'power line', 'sewer', 'water line',
                'common area', 'common', 'open space', 'park'
            ];

            // Property types that don't require lot/block numbers (but might have other identifiers)
            const noLotBlockTypes = [
                'road', 'right of way', 'right-of-way', 'highway', 'street', 'avenue',
                'easement', 'utility', 'utility line', 'power line', 'sewer', 'water line',
                'common area', 'common', 'open space', 'park'
            ];

            // Property types that don't require title numbers (infrastructure)
            const noTitleTypes = [
                'road', 'right of way', 'right-of-way', 'highway', 'street', 'avenue',
                'easement', 'utility', 'utility line', 'power line', 'sewer', 'water line',
                'common area', 'common', 'open space', 'park'
            ];

            const normalizedPropertyType = propertyType.toLowerCase();
            const requiresOwner = !infrastructureTypes.some(type => normalizedPropertyType.includes(type));
            const requiresLotBlock = !noLotBlockTypes.some(type => normalizedPropertyType.includes(type));
            const requiresTitle = !noTitleTypes.some(type => normalizedPropertyType.includes(type));

            // Toggle owner selection section visibility
            const ownerElements = document.querySelectorAll('[id*="owner"], [class*="owner"], [data-owner]');
            ownerElements.forEach(el => {
                const card = el.closest('.card');
                if (card && card.querySelector('h6')?.textContent?.includes('Property Owner')) {
                    card.style.display = requiresOwner ? 'block' : 'none';
                }
            });

            // Toggle lot/block number fields visibility
            const lotNumberField = document.getElementById('lotNumber');
            const blockNumberField = document.getElementById('blockNumber');
            const titleNumberField = document.getElementById('titleNumber');
            
            if (lotNumberField) {
                const lotRow = lotNumberField.closest('.row, .col-md-4, .col-md-6, .form-group');
                if (lotRow) lotRow.style.display = requiresLotBlock ? 'block' : 'none';
            }
            
            if (blockNumberField) {
                const blockRow = blockNumberField.closest('.row, .col-md-4, .col-md-6, .form-group');
                if (blockRow) blockRow.style.display = requiresLotBlock ? 'block' : 'none';
            }
            
            if (titleNumberField) {
                const titleRow = titleNumberField.closest('.row, .col-md-4, .col-md-6, .form-group');
                if (titleRow) titleRow.style.display = requiresTitle ? 'block' : 'none';
            }

            // Clear values for infrastructure types
            if (!requiresLotBlock) {
                if (lotNumberField) lotNumberField.value = '';
                if (blockNumberField) blockNumberField.value = '';
            }
            
            if (!requiresTitle) {
                if (titleNumberField) titleNumberField.value = '';
            }
        },

        saveProperty: function() {
            // Get property type first to determine if owner is required
            const propertyType = document.getElementById('propertyType').value;
            if (!propertyType) {
                alert('Please select a property type');
                return;
            }

            // Property types that don't require an owner (infrastructure, public spaces)
            const noOwnerRequiredTypes = [
                'road', 'right of way', 'right-of-way', 'highway', 'street', 'avenue',
                'easement', 'utility', 'utility line', 'power line', 'sewer', 'water line',
                'common area', 'common', 'open space', 'park'
            ];

            const normalizedPropertyType = propertyType.toLowerCase();
            const requiresOwner = !noOwnerRequiredTypes.some(type => normalizedPropertyType.includes(type));

            // Only validate owner selection for property types that require it
            if (requiresOwner && !this.selectedOwner) {
                alert('Please select or register a property owner');
                return;
            }

            const propertyAddress = document.getElementById('propertyAddress').value;
            if (!propertyAddress) {
                alert('Please enter the property address');
                return;
            }

            const propertyBarangay = document.getElementById('propertyBarangay').value;
            if (!propertyBarangay) {
                alert('Please select a barangay');
                return;
            }

            // Determine if lot/block and title are required based on registration scope
            const scopeEl = document.getElementById('registrationScope');
            const scope = scopeEl ? scopeEl.value : 'parcel';
            const requiresLotBlock = scope === 'parcel' || scope === 'subdivision';
            const requiresTitle = scope === 'parcel' || scope === 'subdivision';

            // Collect property data
            // Compute area from drawn polygon as source of truth
            let computedArea = 0;
            try {
                if (this.registrationLayer && typeof this.registrationLayer.getLatLngs === 'function') {
                    const rings = this.registrationLayer.getLatLngs()[0] || [];
                    if (rings.length > 2 && L && L.GeometryUtil && typeof L.GeometryUtil.geodesicArea === 'function') {
                        computedArea = L.GeometryUtil.geodesicArea(rings);
                    }
                }
            } catch (_) {}

            const propertyData = {
                id: Date.now(),
                ownerId: requiresOwner ? this.selectedOwner.id : null,
                user_id: requiresOwner ? this.selectedOwner.id : null,
                propertyId: this.selectedOwnerPropertyId || null, // Include selected property ID
                selectedPropertyData: this.selectedPropertyData || null, // Include full property data
                ownerName: requiresOwner ? this.selectedOwner.name : 'Public/Government',
                propertyType: propertyType,
                pinNumber: document.getElementById('pinNumber').value || this.generatePinNumber(),
                blockNumber: requiresLotBlock ? document.getElementById('blockNumber').value : null,
                lotNumber: requiresLotBlock ? document.getElementById('lotNumber').value : null,
                titleNumber: requiresTitle ? document.getElementById('titleNumber').value : null,
                propertyClassification: document.getElementById('propertyClassification').value,
                address: propertyAddress,
                barangay: propertyBarangay,
                zipCode: document.getElementById('propertyZipCode').value,
                city: document.getElementById('propertyCity').value,
                province: document.getElementById('propertyProvince').value,
                area: computedArea > 0 ? Math.round(computedArea * 100) / 100 : (parseFloat(document.getElementById('propertyArea').value) || 0),
                coordinates: document.getElementById('propertyCoordinates').value,
                geometry: this.registrationLayer.toGeoJSON().geometry,
                createdAt: new Date().toISOString()
            };

            // Registration scope extras
            propertyData.registrationScope = scope;
            if (scope === 'subdivision') {
                propertyData.subdivision = {
                    name: document.getElementById('subdivisionName').value || '',
                    phase: document.getElementById('subdivisionPhase').value || '',
                    blocks: parseInt(document.getElementById('subdivisionBlocks').value || '0', 10),
                    lots: parseInt(document.getElementById('subdivisionLots').value || '0', 10)
                };
            } else if (scope === 'row' || scope === 'easement') {
                propertyData.corridor = {
                    type: document.getElementById('corridorType').value || ''
                };
            }

            // Save to backend API
            this.saveParcelToBackend(propertyData)
                .then(response => {
                        if (response.success) {
                            // Close modal first
                            const modalElement = document.getElementById('propertyRegistrationModal');
                            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                                const modal = bootstrap.Modal.getInstance(modalElement);
                                if (modal) {
                                    modal.hide();
                                } else {
                                    this.hideModalManually(modalElement);
                                }
                            } else {
                                this.hideModalManually(modalElement);
                            }

                            // Show success message
                            this.showNotification('Property registered successfully!', 'success');

                            // Reset form
                            this.resetPropertyForm();
                            
                            // Delay to ensure modal is closed before reloading
                            setTimeout(() => {
                                // Clear existing polygons from map
                                this.clearMapPolygons();
                                
                                // Reload all properties from server to show the new one
                                this.loadRealPropertyData()
                                .catch(error => {
                                    this.showNotification('Properties saved but failed to refresh map. Please refresh the page.', 'warning');
                                });
                            }, 500);
                        } else {
                        // Handle specific error types
                        if (response.error_code === 'DUPLICATE_TD') {
                            this.showNotification('Tax Declaration Number already exists. Please generate a new one or use a different number.', 'error');
                            // Auto-generate a new TD number
                            this.generateTaxDeclarationNumber();
                        } else if (response.error_code === 'DUPLICATE_PIN') {
                            this.showNotification('PIN number already exists. Please generate a new one or use a different number.', 'error');
                            // Auto-generate a new PIN
                            this.generatePinNumber();
                        } else {
                            this.showNotification('Failed to save property: ' + (response.message || 'Unknown error'), 'error');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error saving property:', error);
                    this.showNotification('Failed to save property: ' + error.message, 'error');
                });
        },

        saveParcelToBackend: function(propertyData) {
            // Prepare data for backend API
            const parcelData = {
                user_id: propertyData.user_id,
                property_id: propertyData.propertyId || null,
                pin: propertyData.pinNumber,
                title_number: propertyData.titleNumber || null,
                lot_number: propertyData.lotNumber || null,
                block_number: propertyData.blockNumber || null,
                barangay_code: propertyData.barangay,
                street_address: propertyData.address,
                property_type: propertyData.propertyType,
                land_use: propertyData.propertyClassification,
                area_sqm: propertyData.area,
                geometry: propertyData.geometry,
                status: 'active',
                assignment_status: 'unassigned'
            };

            // Extract PIN components for backend
            if (propertyData.pinNumber) {
                const pinParts = propertyData.pinNumber.split('-');
                if (pinParts.length >= 4) {
                    parcelData.province_code = pinParts[0];
                    parcelData.municipality_code = pinParts[1];
                    parcelData.section_code = pinParts[2];
                    parcelData.parcel_number = pinParts[3];
                }
            }

            const url = `${this.config.apiUrl}parcels`;
            
            return fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(parcelData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            });
        },

        addPropertyToMap: function(layer, propertyData) {
            // Add the layer to the map
            if (!this.drawnItems) {
                this.drawnItems = new L.FeatureGroup().addTo(this.map);
            }
            this.drawnItems.addLayer(layer);

            // Add popup with property information
            const popupContent = `
                <div class="property-popup">
                    <h6><i class="fas fa-home me-1"></i>${propertyData.pinNumber}</h6>
                    <p><strong>Owner:</strong> ${propertyData.ownerName}</p>
                    <p><strong>Type:</strong> ${propertyData.propertyType}</p>
                    <p><strong>Area:</strong> ${propertyData.area} sqm</p>
                    <p><strong>Address:</strong> ${propertyData.address}</p>
                    <p><strong>Barangay:</strong> ${propertyData.barangay}</p>
                        </div>
            `;
            layer.bindPopup(popupContent);

            // Add click handler for editing
            layer.on('click', () => {
                this.showPropertyDetails(layer, propertyData);
            });
        },

        showPropertyDetails: function(layer, propertyData) {
            // Show property details in a modal or sidebar
            console.log('Property details:', propertyData);
            // Implementation for showing property details
        },

        resetPropertyForm: function() {
            // Reset all form fields
            document.getElementById('propertyRegistrationForm').reset();
            this.clearSelectedOwner();
            this.clearOwnerSearch();
            document.getElementById('newOwnerForm').style.display = 'none';
        },

        showNotification: function(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 5000);
        },

        // Lot Plotter Functionality for Land Title Data
        showLotPlotterModal: function() {
            // Check if modal already exists
            let modal = document.getElementById('lotPlotterModal');
            let bsModal;
            
            if (modal) {
                // Reuse existing modal
                bsModal = bootstrap.Modal.getInstance(modal);
                if (!bsModal) {
                    bsModal = new bootstrap.Modal(modal);
                }
            } else {
                // Create new modal
                modal = this.createLotPlotterModal();
            document.body.appendChild(modal);
                bsModal = new bootstrap.Modal(modal);
            }
            
            this.lotPlotterModal = bsModal;
            
            // Reset form when modal is shown
            const handleShown = () => {
                this.resetLotPlotterForm();
                this.setupLotPlotterEvents(); // Reattach event listeners
                this.populateTiePointDropdown();
            };
            
            // Remove any existing listeners to avoid duplicates
            modal.removeEventListener('shown.bs.modal', handleShown);
            modal.addEventListener('shown.bs.modal', handleShown);
            
            // Clean up when modal is hidden
            const handleHidden = () => {
                // Reset form for next use
                this.resetLotPlotterForm();
            };
            modal.removeEventListener('hidden.bs.modal', handleHidden);
            modal.addEventListener('hidden.bs.modal', handleHidden);
            
            bsModal.show();
        },
        
        resetLotPlotterForm: function() {
            // Reset boundary lines to initial state (one empty row)
            const container = document.getElementById('boundaryLinesContainer');
            if (container) {
                container.innerHTML = `
                    <tr class="boundary-line">
                        <td>
                            <input type="text" class="form-control form-control-sm" placeholder="1-2" readonly>
                        </td>
                        <td>
                            <select class="form-select form-select-sm">
                                <option value="N">N</option>
                                <option value="S">S</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" placeholder="Deg" min="0" max="360">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" placeholder="Min" min="0" max="59">
                        </td>
                        <td>
                            <select class="form-select form-select-sm">
                                <option value="E">E</option>
                                <option value="W">W</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" placeholder="Distance" step="0.01" min="0">
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-line">×</button>
                        </td>
                    </tr>
                `;
                
                // Reattach remove button listener
                const removeBtn = container.querySelector('.remove-line');
                if (removeBtn) {
                    removeBtn.addEventListener('click', () => {
                        const row = removeBtn.closest('tr');
                        if (row && container.children.length > 1) {
                            row.remove();
                        }
                    });
                }
            }
            
            // Reset tie point selection
            const tiePointSelect = document.getElementById('tiePoint');
            if (tiePointSelect) {
                tiePointSelect.value = ' ';
            }
            
            // Reset province and municipality to defaults
            const provinceInput = document.getElementById('province');
            const municipalityInput = document.getElementById('municipality');
            if (provinceInput) provinceInput.value = 'CAMARINES SUR';
            if (municipalityInput) municipalityInput.value = 'IRIGA CITY';
            
            // Reset data source to manual entry
            const manualRadio = document.getElementById('manualEntry');
            const csvRadio = document.getElementById('csvFile');
            const csvSection = document.getElementById('csvUploadSection');
            if (manualRadio) manualRadio.checked = true;
            if (csvRadio) csvRadio.checked = false;
            if (csvSection) csvSection.style.display = 'none';
            
            // Reset CSV file input
            const csvInput = document.getElementById('csvFileInput');
            if (csvInput) csvInput.value = '';
            
            // Clear stored polygon reference
            this.lotPlotterPolygon = null;
        },
        
        populateTiePointDropdown: function() {
            const tiePointSelect = document.getElementById('tiePoint');
            if (!tiePointSelect) return;
            
            // Clear existing options except the first one
            tiePointSelect.innerHTML = '<option value=" ">Select Tie Point</option>';
            
            // Check if tie points are loaded
            if (typeof window.AllTiePoints === 'undefined' || window.AllTiePoints.length === 0) {
                // Wait for tie points to load
                const checkTiePoints = () => {
                    if (typeof window.AllTiePoints !== 'undefined' && window.AllTiePoints.length > 0) {
                        this.populateTiePointDropdown();
                    } else {
                        setTimeout(checkTiePoints, 100);
                    }
                };
                
                // Listen for tiepointsLoaded event
                window.addEventListener('tiepointsLoaded', () => {
                    this.populateTiePointDropdown();
                }, { once: true });
                
                // Also check periodically as fallback
                setTimeout(checkTiePoints, 100);
                return;
            }
            
            // Get current province and municipality values for filtering
            const provinceInput = document.getElementById('province');
            const municipalityInput = document.getElementById('municipality');
            const currentProvince = provinceInput ? provinceInput.value.trim().toUpperCase() : '';
            const currentMunicipality = municipalityInput ? municipalityInput.value.trim().toUpperCase() : '';
            
            console.log('Filtering tie points:', {
                total: window.AllTiePoints.length,
                province: currentProvince,
                municipality: currentMunicipality
            });
            
            // Filter tie points by province and municipality if specified
            let filteredPoints = window.AllTiePoints;
            
            // If both province and municipality are empty, show all (or limit to first 1000 for performance)
            if (!currentProvince && !currentMunicipality) {
                filteredPoints = filteredPoints.slice(0, 1000); // Limit to first 1000 if no filter
                console.log('No filters applied, showing first 1000 tie points');
            } else {
                // Apply province filter if specified
                if (currentProvince) {
                    const beforeCount = filteredPoints.length;
                    filteredPoints = filteredPoints.filter(p => {
                        const province = (p.Province || '').toUpperCase().trim();
                        // More lenient matching - check if province contains the search term or vice versa
                        return province === currentProvince || 
                               province.includes(currentProvince) || 
                               currentProvince.includes(province) ||
                               province.replace(/\s+/g, ' ').includes(currentProvince.replace(/\s+/g, ' '));
                    });
                    console.log(`Province filter "${currentProvince}": ${beforeCount} -> ${filteredPoints.length} points`);
                }
                
                // Apply municipality filter if specified
                if (currentMunicipality) {
                    const beforeCount = filteredPoints.length;
                    filteredPoints = filteredPoints.filter(p => {
                        const municipality = (p.Municipality || '').toUpperCase().trim();
                        // More lenient matching
                        return municipality === currentMunicipality || 
                               municipality.includes(currentMunicipality) || 
                               currentMunicipality.includes(municipality) ||
                               municipality.replace(/\s+/g, ' ').includes(currentMunicipality.replace(/\s+/g, ' '));
                    });
                    console.log(`Municipality filter "${currentMunicipality}": ${beforeCount} -> ${filteredPoints.length} points`);
                }
            }
            
            // Sort by description for easier browsing
            filteredPoints.sort((a, b) => {
                const descA = (a['Tie Point'] || '').toUpperCase();
                const descB = (b['Tie Point'] || '').toUpperCase();
                return descA.localeCompare(descB);
            });
            
            // Populate dropdown
            if (filteredPoints.length === 0) {
                const option = document.createElement('option');
                option.value = ' ';
                if (window.AllTiePoints.length === 0) {
                    option.textContent = 'Loading tie points... (If this persists, check console for errors)';
                } else {
                    option.textContent = `No tie points found for "${currentProvince || 'All'}" / "${currentMunicipality || 'All'}". Try clearing filters or check spelling.`;
                }
                tiePointSelect.appendChild(option);
                console.warn('No tie points found after filtering', {
                    totalAvailable: window.AllTiePoints.length,
                    province: currentProvince,
                    municipality: currentMunicipality
                });
            } else {
                // Create a map for faster lookup of original indices
                const pointToIndexMap = new Map();
                window.AllTiePoints.forEach((point, index) => {
                    // Use a unique key based on point properties
                    const key = `${point.Province || ''}|${point.Municipality || ''}|${point['Tie Point'] || ''}|${point.X || ''}|${point.Y || ''}`;
                    if (!pointToIndexMap.has(key)) {
                        pointToIndexMap.set(key, index);
                    }
                });
                
                filteredPoints.forEach((point) => {
                    // Find the index using the map
                    const key = `${point.Province || ''}|${point.Municipality || ''}|${point['Tie Point'] || ''}|${point.X || ''}|${point.Y || ''}`;
                    const fullIndex = pointToIndexMap.get(key);
                    
                    if (fullIndex !== undefined && fullIndex >= 0) {
                        const option = document.createElement('option');
                        option.value = fullIndex.toString();
                        const description = point['Tie Point'] || 
                            `${point.Province || ''}, ${point.Municipality || ''}`.trim();
                        option.textContent = description || `Tie Point ${fullIndex}`;
                        tiePointSelect.appendChild(option);
                    }
                });
            }
            
            // Update option count display if exists
            const optionCount = filteredPoints.length;
            const countDisplay = document.getElementById('tiePointCount');
            if (countDisplay) {
                if (window.AllTiePoints.length === 0) {
                    countDisplay.textContent = 'Loading tie points...';
                } else {
                    countDisplay.textContent = `Showing ${optionCount} of ${window.AllTiePoints.length} tie points`;
                }
            }
            console.log(`Populated ${optionCount} tie points in dropdown (filtered from ${window.AllTiePoints.length} total)`);
        },

        createLotPlotterModal: function() {
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.id = 'lotPlotterModal';
            modal.innerHTML = `
                <div class="modal-dialog modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-ruler-combined me-2"></i>Lot Plotter - Land Title Data Entry
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="height: calc(100vh - 120px); overflow-y: auto;">
                            <div class="row h-100">
                                <div class="col-lg-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h6 class="fw-bold mb-0">Property Location</h6>
                                        </div>
                                        <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Tie Point / Benchmark</label>
                                        <select style="overflow:hidden" class="form-control" id="tiePoint">
                                            <option value=" ">Loading tie points...</option>
                                        </select>
                                        <small class="form-text text-muted">Tie points are filtered by selected Province and Municipality</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Province</label>
                                        <input type="text" id="province" class="form-control" value="CAMARINES SUR" placeholder="Enter province name">
                                        <small class="form-text text-muted">Enter province to filter tie points</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Municipality</label>
                                        <input type="text" id="municipality" class="form-control" value="IRIGA CITY" placeholder="Enter municipality name">
                                        <small class="form-text text-muted">Enter municipality to filter tie points</small>
                                    </div>
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="refreshTiePointsBtn">
                                            <i class="fas fa-sync"></i> Refresh Tie Points
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" id="clearFiltersBtn">
                                            <i class="fas fa-times"></i> Clear Filters
                                        </button>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted" id="tiePointCount">Loading tie points...</small>
                                    </div>
                                    
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-8">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h6 class="fw-bold mb-0">Boundary Data Entry</h6>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="fw-bold mb-3">Data Source</h6>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="dataSource" id="csvFile" value="csv">
                                            <label class="form-check-label" for="csvFile">
                                                <i class="fas fa-file-csv me-1"></i> CSV File Upload
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="dataSource" id="manualEntry" value="manual" checked>
                                            <label class="form-check-label" for="manualEntry">
                                                <i class="fas fa-keyboard me-1"></i> Manual Entry (Land Title Format)
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div id="csvUploadSection" class="mb-3" style="display: none;">
                                        <label class="form-label">Upload CSV File</label>
                                        <input type="file" class="form-control" id="csvFileInput" accept=".csv">
                                        <small class="form-text text-muted">CSV format: NS, Deg, Min, EW, Distance</small>
                                    </div>
                                    
                                            <h6 class="fw-bold mb-3">Boundary Lines (Bearing & Distance)</h6>
                                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                                <table class="table table-sm table-bordered table-striped">
                                                    <thead class="table-light sticky-top">
                                                        <tr>
                                                            <th style="width: 12%">Line</th>
                                                            <th style="width: 8%">NS</th>
                                                            <th style="width: 12%">Degrees</th>
                                                            <th style="width: 12%">Minutes</th>
                                                            <th style="width: 8%">EW</th>
                                                            <th style="width: 15%">Distance (m)</th>
                                                            <th style="width: 8%">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="boundaryLinesContainer">
                                                        <tr class="boundary-line">
                                                            <td>
                                                                <input type="text" class="form-control form-control-sm" placeholder="1-2" readonly>
                                                            </td>
                                                            <td>
                                                                <select class="form-select form-select-sm">
                                                                    <option value="N">N</option>
                                                                    <option value="S">S</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm" placeholder="Deg" min="0" max="360">
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm" placeholder="Min" min="0" max="59">
                                                            </td>
                                                            <td>
                                                                <select class="form-select form-select-sm">
                                                                    <option value="E">E</option>
                                                                    <option value="W">W</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm" placeholder="Distance" step="0.01" min="0">
                                                            </td>
                                                            <td>
                                                                <button type="button" class="btn btn-sm btn-outline-danger remove-line">×</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="addBoundaryLineBtn">
                                                    <i class="fas fa-plus"></i> Add Line
                                                </button>
                        
                                            </div>
                                            
                                           <div class="card mt-4">
                                               <div class="card-header bg-light">
                                                   <h6 class="fw-bold mb-0">
                                                       <i class="fas fa-paint-brush me-2"></i>Polygon Styling
                                                   </h6>
                                               </div>
                                               <div class="card-body">
                                                   <!-- Style Preview Section -->
                                                   <div class="row mb-4">
                                                       <div class="col-12">
                                                           <div class="d-flex align-items-center justify-content-between mb-3">
                                                               <label class="form-label fw-semibold mb-0">Live Preview</label>
                                                               <small class="text-muted">Real-time preview of your polygon style</small>
                                                           </div>
                                                           <div class="preview-container border rounded-3 p-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 80px; position: relative;">
                                                               <div class="d-flex align-items-center justify-content-center h-100">
                                                                   <div id="stylePreview" class="preview-polygon" style="width: 60px; height: 60px; border-radius: 8px; background-color: #3b82f6; border: 3px solid #1e40af; opacity: 0.3; box-shadow: 0 4px 8px rgba(0,0,0,0.1);"></div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                   </div>
                                                   
                                                   <!-- Color Controls -->
                                                   <div class="row g-4 mb-4">
                                                       <div class="col-md-6">
                                                           <div class="color-control-group">
                                                               <label class="form-label fw-semibold">
                                                                   <i class="fas fa-fill-drip me-1"></i>Fill Color
                                                               </label>
                                                               <div class="input-group">
                                                                   <input type="color" class="form-control form-control-color form-control-lg" id="polygonFillColor" value="#3b82f6">
                                                                   <span class="input-group-text bg-light">
                                                                       <i class="fas fa-palette"></i>
                                                                   </span>
                                                               </div>
                                                           </div>
                                                       </div>
                                                       <div class="col-md-6">
                                                           <div class="color-control-group">
                                                               <label class="form-label fw-semibold">
                                                                   <i class="fas fa-border-style me-1"></i>Border Color
                                                               </label>
                                                               <div class="input-group">
                                                                   <input type="color" class="form-control form-control-color form-control-lg" id="polygonStrokeColor" value="#1e40af">
                                                                   <span class="input-group-text bg-light">
                                                                       <i class="fas fa-paint-brush"></i>
                                                                   </span>
                                                               </div>
                                                           </div>
                                                       </div>
                                                   </div>
                                                   
                                                   <!-- Opacity and Width Controls -->
                                                   <div class="row g-4 mb-4">
                                                       <div class="col-md-6">
                                                           <div class="slider-control-group">
                                                               <label class="form-label fw-semibold">
                                                                   <i class="fas fa-adjust me-1"></i>Fill Opacity
                                                                   <span class="badge bg-primary ms-2" id="fillOpacityValue">30%</span>
                                                               </label>
                                                               <div class="slider-container">
                                                                   <input type="range" class="form-range custom-range" id="polygonFillOpacity" min="0" max="100" step="5" value="30">
                                                                   <div class="slider-labels d-flex justify-content-between">
                                                                       <small class="text-muted">Transparent</small>
                                                                       <small class="text-muted">Opaque</small>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                       <div class="col-md-6">
                                                           <div class="slider-control-group">
                                                               <label class="form-label fw-semibold">
                                                                   <i class="fas fa-ruler me-1"></i>Border Width
                                                                   <span class="badge bg-secondary ms-2" id="strokeWidthValue">3px</span>
                                                               </label>
                                                               <div class="slider-container">
                                                                   <input type="range" class="form-range custom-range" id="polygonStrokeWidth" min="1" max="10" step="1" value="3">
                                                                   <div class="slider-labels d-flex justify-content-between">
                                                                       <small class="text-muted">Thin</small>
                                                                       <small class="text-muted">Thick</small>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                   </div>
                                                   
                                                   <!-- Quick Style Presets removed intentionally -->
                                               </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="plotLotBtn">
                                <i class="fas fa-map"></i> Plot on Map
                            </button>
                           <!-- Register button moved to polygon Quick View modal -->
                        </div>
                        </div>
                    </div>
                `;
            
            // Event listeners will be set up in showLotPlotterModal after modal is created
            // Setup events immediately for first time
            setTimeout(() => {
                this.setupLotPlotterEvents();
            }, 100);
            
            return modal;
        },

        setupLotPlotterEvents: function() {
            // Store event handlers to avoid duplicates
            if (!this._lotPlotterEventHandlers) {
                this._lotPlotterEventHandlers = {};
            }
            
            // Data source radio buttons
            const csvRadio = document.getElementById('csvFile');
            const manualRadio = document.getElementById('manualEntry');
            const csvSection = document.getElementById('csvUploadSection');
            
            if (csvRadio && manualRadio && csvSection) {
                // Remove old listeners if they exist
                if (this._lotPlotterEventHandlers.csvRadio) {
                    csvRadio.removeEventListener('change', this._lotPlotterEventHandlers.csvRadio);
                }
                if (this._lotPlotterEventHandlers.manualRadio) {
                    manualRadio.removeEventListener('change', this._lotPlotterEventHandlers.manualRadio);
                }
                
                // Create new handlers
                this._lotPlotterEventHandlers.csvRadio = () => {
                    csvSection.style.display = 'block';
                };
                this._lotPlotterEventHandlers.manualRadio = () => {
                    csvSection.style.display = 'none';
                };
                
                csvRadio.addEventListener('change', this._lotPlotterEventHandlers.csvRadio);
                manualRadio.addEventListener('change', this._lotPlotterEventHandlers.manualRadio);
            }
            
            // Refresh tie points button
            const refreshTiePointsBtn = document.getElementById('refreshTiePointsBtn');
            if (refreshTiePointsBtn) {
                if (this._lotPlotterEventHandlers.refreshBtn) {
                    refreshTiePointsBtn.removeEventListener('click', this._lotPlotterEventHandlers.refreshBtn);
                }
                this._lotPlotterEventHandlers.refreshBtn = () => {
                    this.populateTiePointDropdown();
                };
                refreshTiePointsBtn.addEventListener('click', this._lotPlotterEventHandlers.refreshBtn);
            }
            
            // Clear filters button
            const clearFiltersBtn = document.getElementById('clearFiltersBtn');
            if (clearFiltersBtn) {
                if (this._lotPlotterEventHandlers.clearBtn) {
                    clearFiltersBtn.removeEventListener('click', this._lotPlotterEventHandlers.clearBtn);
                }
                this._lotPlotterEventHandlers.clearBtn = () => {
                    const provinceInput = document.getElementById('province');
                    const municipalityInput = document.getElementById('municipality');
                    if (provinceInput) provinceInput.value = '';
                    if (municipalityInput) municipalityInput.value = '';
                    this.populateTiePointDropdown();
                };
                clearFiltersBtn.addEventListener('click', this._lotPlotterEventHandlers.clearBtn);
            }
            
            // Auto-refresh tie points when province or municipality changes
            const provinceInput = document.getElementById('province');
            const municipalityInput = document.getElementById('municipality');
            
            if (provinceInput) {
                if (this._lotPlotterEventHandlers.provinceChange) {
                    provinceInput.removeEventListener('change', this._lotPlotterEventHandlers.provinceChange);
                    provinceInput.removeEventListener('blur', this._lotPlotterEventHandlers.provinceBlur);
                }
                this._lotPlotterEventHandlers.provinceChange = () => {
                    this.populateTiePointDropdown();
                };
                this._lotPlotterEventHandlers.provinceBlur = () => {
                    this.populateTiePointDropdown();
                };
                provinceInput.addEventListener('change', this._lotPlotterEventHandlers.provinceChange);
                provinceInput.addEventListener('blur', this._lotPlotterEventHandlers.provinceBlur);
            }
            
            if (municipalityInput) {
                if (this._lotPlotterEventHandlers.municipalityChange) {
                    municipalityInput.removeEventListener('change', this._lotPlotterEventHandlers.municipalityChange);
                    municipalityInput.removeEventListener('blur', this._lotPlotterEventHandlers.municipalityBlur);
                }
                this._lotPlotterEventHandlers.municipalityChange = () => {
                    this.populateTiePointDropdown();
                };
                this._lotPlotterEventHandlers.municipalityBlur = () => {
                    this.populateTiePointDropdown();
                };
                municipalityInput.addEventListener('change', this._lotPlotterEventHandlers.municipalityChange);
                municipalityInput.addEventListener('blur', this._lotPlotterEventHandlers.municipalityBlur);
            }
            
            // Add boundary line button
            const addLineBtn = document.getElementById('addBoundaryLineBtn');
            if (addLineBtn) {
                if (this._lotPlotterEventHandlers.addLineBtn) {
                    addLineBtn.removeEventListener('click', this._lotPlotterEventHandlers.addLineBtn);
                }
                this._lotPlotterEventHandlers.addLineBtn = () => {
                    this.addBoundaryLine();
                };
                addLineBtn.addEventListener('click', this._lotPlotterEventHandlers.addLineBtn);
            }
            
            // Plot lot button
            const plotBtn = document.getElementById('plotLotBtn');
            if (plotBtn) {
                if (this._lotPlotterEventHandlers.plotBtn) {
                    plotBtn.removeEventListener('click', this._lotPlotterEventHandlers.plotBtn);
                }
                this._lotPlotterEventHandlers.plotBtn = () => {
                    this.plotLotFromData();
                };
                plotBtn.addEventListener('click', this._lotPlotterEventHandlers.plotBtn);
            }
            
            // Registration is triggered from polygon quick view modal
            
            // Sample data UI removed
            
            // CSV file upload
            const csvInput = document.getElementById('csvFileInput');
            if (csvInput) {
                csvInput.addEventListener('change', (e) => {
                    this.handleCsvUpload(e.target.files[0]);
                });
            }
            
            // Polygon styling controls
            const fillColorInput = document.getElementById('polygonFillColor');
            const strokeColorInput = document.getElementById('polygonStrokeColor');
            const fillOpacitySlider = document.getElementById('polygonFillOpacity');
            const strokeWidthSlider = document.getElementById('polygonStrokeWidth');
            const fillOpacityValue = document.getElementById('fillOpacityValue');
            const strokeWidthValue = document.getElementById('strokeWidthValue');
            const stylePreview = document.getElementById('stylePreview');
            
            // Update preview function
            const updatePreview = () => {
                if (stylePreview) {
                    const fillColor = fillColorInput ? fillColorInput.value : '#3b82f6';
                    const strokeColor = strokeColorInput ? strokeColorInput.value : '#1e40af';
                    const fillOpacity = fillOpacitySlider ? (fillOpacitySlider.value / 100) : 0.3;
                    const strokeWidth = strokeWidthSlider ? strokeWidthSlider.value : '3';
                    
                    stylePreview.style.backgroundColor = fillColor;
                    stylePreview.style.borderColor = strokeColor;
                    stylePreview.style.opacity = fillOpacity;
                    stylePreview.style.borderWidth = strokeWidth + 'px';
                }
            };
            
            // Update opacity display and preview
            if (fillOpacitySlider && fillOpacityValue) {
                fillOpacitySlider.addEventListener('input', (e) => {
                    fillOpacityValue.textContent = e.target.value + '%';
                    updatePreview();
                });
            }
            
            // Update stroke width display and preview
            if (strokeWidthSlider && strokeWidthValue) {
                strokeWidthSlider.addEventListener('input', (e) => {
                    strokeWidthValue.textContent = e.target.value + 'px';
                    updatePreview();
                });
            }
            
            // Update preview on color changes
            if (fillColorInput) {
                fillColorInput.addEventListener('change', updatePreview);
            }
            
            if (strokeColorInput) {
                strokeColorInput.addEventListener('change', updatePreview);
            }
            
            // Quick style buttons
            const styleButtons = {
                'styleDefault': { fill: '#3b82f6', stroke: '#1e40af', opacity: 30, width: 3 },
                'styleGreen': { fill: '#10b981', stroke: '#047857', opacity: 40, width: 3 },
                'styleYellow': { fill: '#f59e0b', stroke: '#d97706', opacity: 50, width: 4 },
                'styleRed': { fill: '#ef4444', stroke: '#dc2626', opacity: 40, width: 3 },
                'styleCyan': { fill: '#06b6d4', stroke: '#0891b2', opacity: 30, width: 3 },
                'stylePurple': { fill: '#8b5cf6', stroke: '#7c3aed', opacity: 35, width: 3 }
            };
            
            Object.keys(styleButtons).forEach(buttonId => {
                const button = document.getElementById(buttonId);
                if (button) {
                    button.addEventListener('click', () => {
                        const style = styleButtons[buttonId];
                        if (fillColorInput) fillColorInput.value = style.fill;
                        if (strokeColorInput) strokeColorInput.value = style.stroke;
                        if (fillOpacitySlider) {
                            fillOpacitySlider.value = style.opacity;
                            if (fillOpacityValue) fillOpacityValue.textContent = style.opacity + '%';
                        }
                        if (strokeWidthSlider) {
                            strokeWidthSlider.value = style.width;
                            if (strokeWidthValue) strokeWidthValue.textContent = style.width + 'px';
                        }
                        updatePreview();
                    });
                }
            });
            
            // Initialize preview
            updatePreview();
        },

        addBoundaryLine: function() {
            const container = document.getElementById('boundaryLinesContainer');
            if (!container) return;

            const lineCount = container.children.length + 1;
            const newRow = document.createElement('tr');
            newRow.className = 'boundary-line';
            newRow.innerHTML = `
                <td>
                    <input type="text" class="form-control form-control-sm" placeholder="${lineCount}-${lineCount + 1}" readonly>
                </td>
                <td>
                    <select class="form-select form-select-sm">
                        <option value="N">N</option>
                        <option value="S">S</option>
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm" placeholder="Deg" min="0" max="360">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm" placeholder="Min" min="0" max="59">
                </td>
                <td>
                    <select class="form-select form-select-sm">
                        <option value="E">E</option>
                        <option value="W">W</option>
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm" placeholder="Distance" step="0.01" min="0">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-line">×</button>
                </td>
            `;

            // Add remove functionality
            const removeBtn = newRow.querySelector('.remove-line');
            removeBtn.addEventListener('click', () => {
                newRow.remove();
            });

            container.appendChild(newRow);
        },

        handleCsvUpload: function(file) {
            if (!file) return;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                const csv = e.target.result;
                this.parseCsvData(csv);
            };
            reader.readAsText(file);
        },

        parseCsvData: function(csv) {
            const lines = csv.split('\n');
            const container = document.getElementById('boundaryLinesContainer');
            
            if (!container) {
                console.error('Boundary lines container not found');
                return;
            }
            
            // Clear existing lines
            container.innerHTML = '';
            
            lines.forEach((line, index) => {
                const trimmedLine = line.trim();
                if (!trimmedLine) return; // Skip empty lines
                
                // Check if this is a header line
                const firstLineLower = trimmedLine.toLowerCase();
                const isHeader = firstLineLower.includes('ns') || firstLineLower.includes('deg') || firstLineLower.includes('easting');
                
                if (isHeader) return; // Skip header row
                
                const values = trimmedLine.split(',').map(v => v.trim());
                
                if (values.length >= 5) {
                    const ns = values[0];
                    const degrees = values[1];
                    const minutes = values[2];
                    const ew = values[3];
                    const distance = values[4];
                    
                    // Create table row (<tr> element)
                    const row = document.createElement('tr');
                    row.className = 'boundary-line';
                    
                    // Get the line number
                    const lineNumber = container.children.length + 1;
                    
                    row.innerHTML = `
                        <td>
                            <input type="text" class="form-control form-control-sm" placeholder="${lineNumber}-${lineNumber + 1}" readonly>
                        </td>
                        <td>
                            <select class="form-select form-select-sm">
                                <option value="N" ${ns === 'N' || ns === 'n' ? 'selected' : ''}>N</option>
                                <option value="S" ${ns === 'S' || ns === 's' ? 'selected' : ''}>S</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" placeholder="Deg" min="0" max="360" value="${degrees || ''}">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" placeholder="Min" min="0" max="59" value="${minutes || ''}">
                        </td>
                        <td>
                            <select class="form-select form-select-sm">
                                <option value="E" ${ew === 'E' || ew === 'e' ? 'selected' : ''}>E</option>
                                <option value="W" ${ew === 'W' || ew === 'w' ? 'selected' : ''}>W</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" placeholder="Distance" step="0.01" min="0" value="${distance || ''}">
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-line">×</button>
                        </td>
                    `;

                    // Add remove functionality
                    const removeBtn = row.querySelector('.remove-line');
                    if (removeBtn) {
                        removeBtn.addEventListener('click', () => {
                            row.remove();
                        });
                    }

                    container.appendChild(row);
                }
            });
            
            // Show success message
            if (container.children.length > 0) {
                alert(`Successfully loaded ${container.children.length} boundary lines from CSV`);
            }
        },

        plotLotFromData: function() {
            // Calculate polygon from boundary lines
            const boundaryData = this.getBoundaryData();
            if (boundaryData.length === 0) {
                alert('Please add at least one boundary line');
                return;
            }
            
            // Calculate polygon coordinates
            const coordinates = this.calculatePolygonFromBoundaries(boundaryData);
            if (coordinates.length < 3) {
                alert('Invalid boundary data. Need at least 3 points to form a polygon.');
                return;
            }
            
            // Get styling values from controls
            const fillColor = document.getElementById('polygonFillColor').value || '#3b82f6';
            const strokeColor = document.getElementById('polygonStrokeColor').value || '#1e40af';
            const fillOpacity = parseFloat(document.getElementById('polygonFillOpacity').value) / 100 || 0.3;
            const strokeWidth = parseInt(document.getElementById('polygonStrokeWidth').value) || 3;
            
            // Create polygon on map with custom styling
            const polygon = L.polygon(coordinates, {
                color: strokeColor,
                fillColor: fillColor,
                fillOpacity: fillOpacity,
                weight: strokeWidth,
                opacity: 0.8
            });
            
            // Add to map
            if (!this.drawnItems) {
                this.drawnItems = new L.FeatureGroup().addTo(this.map);
            }
            this.drawnItems.addLayer(polygon);
            
            // Attach metadata from the form for modal display
            const tiePointEl = document.getElementById('tiePoint');
            const tiePointText = tiePointEl && tiePointEl.options && tiePointEl.selectedIndex >= 0
                ? tiePointEl.options[tiePointEl.selectedIndex].text
                : '';
            const area = this.calculateLayerArea(polygon);

            // Temporary PIN and owner placeholders (replace when wired to API)
            const generatedPin = this.generatePinNumber ? this.generatePinNumber() : `TMP-${Date.now().toString().slice(-6)}`;
            // Do not mark as registered; leave owner empty until actual registration
            const ownerName = (this.selectedOwner && this.selectedOwner.name) ? this.selectedOwner.name : '';

            polygon.feature = polygon.feature || { properties: {} };
            polygon.feature.properties = {
                ownerName,
                pin: generatedPin,
                areaSqm: Number(area.toFixed(2)),
                tiePoint: tiePointText
            };

            // Bind interactions: double click to open registration (or details if registered)
            polygon.on('dblclick', (e) => {
                L.DomEvent.stop(e);
                if (
                    this.map.pm.globalEditModeEnabled() ||
                    this.map.pm.globalDrawModeEnabled() ||
                    this.map.pm.globalRemovalModeEnabled() ||
                    this.map.pm.globalDragModeEnabled() ||
                    (this.map.pm.globalRotateModeEnabled && this.map.pm.globalRotateModeEnabled())
                ) {
                    return;
                }
                const props = (polygon && polygon.feature && polygon.feature.properties) ? polygon.feature.properties : {};
                // Consider registered only if PIN exists
                const isRegistered = !!(props && props.pin);
                if (isRegistered) {
                    this.showPropertyDetails(polygon);
                } else {
                    this.showPropertyRegistrationModal(polygon, 'Polygon');
                }
            });
            // Disable details on dblclick; use registration flow only

            // Store for registration
            this.lotPlotterPolygon = polygon;
            
            this.showNotification('Lot plotted successfully on map!', 'success');

            // Navigate to the plotted polygon with smooth pan and zoom
            setTimeout(() => {
                try {
                    const bounds = polygon.getBounds();
                    // Add padding to the bounds for better view
                    const boundsWithPadding = bounds.pad(0.1);
                    this.map.fitBounds(boundsWithPadding, {
                        animate: true,
                        duration: 1.0,
                        easeLinearity: 0.5,
                        padding: [100, 100] // padding in pixels
                    });
                } catch (error) {
                    console.error('Error navigating to polygon:', error);
                }
            }, 100);
        },

        // Quick view removed: clicking polygon opens Registration (if new) or Details (if registered)

        // Details modal removed; no-op to avoid errors if referenced
        showPropertyDetails: function(layer) { return; },

        // Update the tooltip with live measurements for the current drawing
        updateLiveMeasurement: function() {
            const m = this._liveMeasure || {};
            const wl = m.workingLayer; if (!wl) return;
            let text = '';
            try {
                if (m.shape === 'Circle') {
                    const r = wl.getRadius();
                    const area = Math.PI * r * r;
                    text = `R: ${r.toFixed(1)} m\nA: ${area.toFixed(1)} m²`;
                } else if (m.shape === 'Rectangle') {
                    const b = wl.getBounds();
                    const sw = b.getSouthWest();
                    const ne = b.getNorthEast();
                    const w = this.map.distance([sw.lat, sw.lng], [sw.lat, ne.lng]);
                    const h = this.map.distance([sw.lat, sw.lng], [ne.lat, sw.lng]);
                    const a = w * h;
                    text = `W: ${w.toFixed(1)} m\nH: ${h.toFixed(1)} m\nA: ${a.toFixed(1)} m²`;
                } else if (m.shape === 'Line') {
                    const latlngs = wl.getLatLngs();
                    let total = 0; for (let i=1;i<latlngs.length;i++) total += this.map.distance(latlngs[i-1], latlngs[i]);
                    text = `L: ${total.toFixed(1)} m`;
                } else if (m.shape === 'Polygon') {
                    const rings = wl.getLatLngs()[0] || [];
                    if (rings.length >= 3 && L && L.GeometryUtil && typeof L.GeometryUtil.geodesicArea === 'function') {
                        const a = L.GeometryUtil.geodesicArea(rings);
                        text = `A: ${a.toFixed(1)} m²`;
                    } else {
                        text = 'A: …';
                    }
                }
                if (wl.getTooltip && wl.getTooltip()) wl.setTooltipContent(text);
            } catch(_) {}
        },

        // Rectangle: add to map and show basic bounds/area tooltip
        handleNewRectangle: function(layer) {
            layer.addTo(this.map);
            const b = layer.getBounds();
            const sw = b.getSouthWest();
            const ne = b.getNorthEast();
            // Approximate area using projected distance (rough; for quick info)
            const width = this.map.distance([sw.lat, sw.lng], [sw.lat, ne.lng]);
            const height = this.map.distance([sw.lat, sw.lng], [ne.lat, sw.lng]);
            const area = Math.round(width * height);
            layer.bindTooltip(`Rectangle\nW: ${width.toFixed(1)} m\nH: ${height.toFixed(1)} m\nArea: ${area.toLocaleString()} m²`, {sticky: true});
            layer.on('dblclick', (e) => {
                L.DomEvent.stop(e);
                if (this.map.pm.globalEditModeEnabled() || this.map.pm.globalDrawModeEnabled()) return;
                // Could open a generic AOI modal; for now just keep tooltip
            });
        },

        // Circle: add to map and show radius/area tooltip
        handleNewCircle: function(layer) {
            layer.addTo(this.map);
            const r = layer.getRadius();
            const area = Math.PI * r * r;
            const circ = 2 * Math.PI * r;
            layer.bindTooltip(`Circle\nRadius: ${r.toFixed(1)} m\nCircumference: ${circ.toFixed(1)} m\nArea: ${area.toFixed(1)} m²`, {sticky: true});
            layer.on('dblclick', (e) => {
                L.DomEvent.stop(e);
                if (this.map.pm.globalEditModeEnabled() || this.map.pm.globalDrawModeEnabled()) return;
            });
        },

        // Polyline: add to map and show total length tooltip
        handleNewPolyline: function(layer) {
            layer.addTo(this.map);
            const latlngs = layer.getLatLngs();
            let total = 0;
            for (let i = 1; i < latlngs.length; i++) {
                total += this.map.distance(latlngs[i-1], latlngs[i]);
            }
            layer.bindTooltip(`Length: ${total.toFixed(1)} m`, {sticky: true});
            layer.on('dblclick', (e) => {
                L.DomEvent.stop(e);
                if (this.map.pm.globalEditModeEnabled() || this.map.pm.globalDrawModeEnabled()) return;
            });
        },

        // CircleMarker: add to map and show lat/lng and optional buffer suggestion
        handleNewCircleMarker: function(layer) {
            layer.addTo(this.map);
            const ll = layer.getLatLng();
            const txt = `Point\nLat: ${ll.lat.toFixed(6)}\nLng: ${ll.lng.toFixed(6)}`;
            layer.bindTooltip(txt, {sticky: true});
            layer.on('dblclick', (e) => {
                L.DomEvent.stop(e);
                if (this.map.pm.globalEditModeEnabled() || this.map.pm.globalDrawModeEnabled()) return;
            });
        },

        checkPolygonRegistration: function(layer) {
            // Hit backend to see if polygon intersects an existing property
            try {
                const latlngs = layer.getLatLngs()[0]?.map(ll => [ll.lat, ll.lng]) || [];
                const url = `${this.config.apiUrl}search`;
                return fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        geometry: latlngs,
                        mode: 'intersects'
                    })
                })
                .then(async (r) => {
                    const text = await r.text();
                    let data; try { data = JSON.parse(text); } catch(_) { return null; }
                    if (!r.ok || data?.success === false) return null;
                    const match = (data.parcels || [])[0];
                    if (!match) return null;
                    return {
                        properties: {
                            ownerName: match.owner_name || match.owner || '',
                            pin: match.pin || match.pin_no || '',
                            lotNumber: match.lot_number || '',
                            blockNumber: match.block_number || '',
                            areaSqm: Number(match.lot_area || match.area || 0),
                            barangay: match.barangay || '',
                            tiePoint: match.tie_point || ''
                        }
                    };
                })
                .catch(() => null);
            } catch (_) {
                return Promise.resolve(null);
            }
        },

        getBoundaryData: function() {
            const rows = document.querySelectorAll('#boundaryLinesContainer .boundary-line');
            const data = [];
            
            rows.forEach(row => {
                const inputs = row.querySelectorAll('input, select');
                if (inputs.length >= 6) {
                    const ns = inputs[1].value;
                    const deg = parseFloat(inputs[2].value) || 0;
                    const min = parseFloat(inputs[3].value) || 0;
                    const ew = inputs[4].value;
                    const distance = parseFloat(inputs[5].value) || 0;
                    
                    // Only add if we have valid data (not empty rows)
                    if (ns && ew && (deg > 0 || min > 0) && distance > 0) {
                        const lineData = {
                            line: inputs[0].value,
                            ns: ns,
                            deg: deg,
                            min: min,
                            ew: ew,
                            distance: distance
                        };
                        data.push(lineData);
                    }
                }
            });
            
            return data;
        },

        calculatePolygonFromBoundaries: function(boundaryData) {
            // Enhanced calculation for land title bearing and distance data
            const coordinates = [];
            
            // Get tie point coordinates if selected
            const tiePointId = document.getElementById('tiePoint')?.value?.trim();
            let currentLat = 13.4200;
            let currentLng = 123.4100;
            
            // Try to use tie point coordinates first
            if (tiePointId && tiePointId.trim() && tiePointId !== ' ' && typeof window.IrigaTiePoints !== 'undefined' && window.IrigaTiePoints[tiePointId]) {
                const tiePoint = window.IrigaTiePoints[tiePointId];
                // Use WGS84 coordinates directly if available (more accurate)
                if (tiePoint.lat && tiePoint.lon && tiePoint.lat !== 0 && tiePoint.lon !== 0) {
                    currentLat = tiePoint.lat;
                    currentLng = tiePoint.lon;
                } else if (tiePoint.northing && tiePoint.easting && tiePoint.northing !== 0 && tiePoint.easting !== 0) {
                    // Fallback: Convert PRS92 coordinates to WGS84 (approximate conversion)
                // This is a simplified conversion - for production, use a proper datum transformation library
                currentLat = 13.4200 + (tiePoint.northing - 1480000) / 111320;
                currentLng = 123.4100 + (tiePoint.easting - 760000) / 111320;
                }
            } else if (this.map) {
                // Fallback to map center
                const center = this.map.getCenter();
                currentLat = center.lat;
                currentLng = center.lng;
            }
            
            // Add starting point
            coordinates.push([currentLat, currentLng]);
            
            boundaryData.forEach((line, index) => {
                if (line.distance > 0 && line.deg !== undefined && line.min !== undefined) {
                    // Convert bearing to radians using proper surveying calculation
                    const bearing = this.convertBearingToRadians(line.deg, line.min, line.ns, line.ew);
                    
                    // Calculate new position using proper geodetic calculations
                    const newPosition = this.calculateNewPosition(currentLat, currentLng, bearing, line.distance);
                    
                    coordinates.push([newPosition.lat, newPosition.lng]);
                    
                    // Update current position for next calculation
                    currentLat = newPosition.lat;
                    currentLng = newPosition.lng;
                }
            });
            
            return coordinates;
        },

        convertBearingToRadians: function(deg, min, ns, ew) {
            let angle = deg + (min / 60);
            
            if (ns === 'S') angle = 180 - angle;
            if (ew === 'W') angle = -angle;
            
            return angle * Math.PI / 180;
        },

        calculateNewPosition: function(lat, lng, bearing, distance) {
            // More accurate calculation for Philippines coordinates
            const earthRadius = 6371000; // Earth's radius in meters
            
            // Convert bearing to proper azimuth (0° = North, 90° = East, etc.)
            let azimuth = bearing;
            if (bearing < 0) azimuth += 2 * Math.PI;
            
            // Calculate new position using proper geodetic formulas
            const latRad = lat * Math.PI / 180;
            const lngRad = lng * Math.PI / 180;
            
            const newLatRad = Math.asin(
                Math.sin(latRad) * Math.cos(distance / earthRadius) +
                Math.cos(latRad) * Math.sin(distance / earthRadius) * Math.cos(azimuth)
            );
            
            const newLngRad = lngRad + Math.atan2(
                Math.sin(azimuth) * Math.sin(distance / earthRadius) * Math.cos(latRad),
                Math.cos(distance / earthRadius) - Math.sin(latRad) * Math.sin(newLatRad)
            );
            
            return {
                lat: newLatRad * 180 / Math.PI,
                lng: newLngRad * 180 / Math.PI
            };
        },

        registerLotProperty: function() {
            if (!this.lotPlotterPolygon) {
                alert('Please plot the lot on the map first');
                return;
            }
            
            // Get lot information
            const tiePointEl = document.getElementById('tiePoint');
            const tiePointValue = tiePointEl ? tiePointEl.value : '';
            const tiePointText = tiePointEl && tiePointEl.selectedOptions && tiePointEl.selectedOptions.length > 0
                ? tiePointEl.selectedOptions[0].text
                : '';
            
            const lotData = {
                tiePoint: tiePointValue,
                tiePointText: tiePointText,
                province: document.getElementById('province')?.value || '',
                municipality: document.getElementById('municipality')?.value || '',
                boundaryData: this.getBoundaryData(),
                geometry: this.lotPlotterPolygon.toGeoJSON().geometry
            };
            
            // Start the property registration flow with lot data
            this.lotPlotterModal.hide();
            this.startLotPropertyRegistration(lotData);
        },

        startLotPropertyRegistration: function(lotData) {
            // Store lot data for the registration process
            this.lotData = lotData;
            
            // Start with owner selection (same as draw polygon flow)
            this.showOwnerSelectionModal(this.lotPlotterPolygon, 'polygon');
        },

        

        // Missing core functions that are referenced but not implemented
        togglePolygonDrawing: function() {
            if (!this.pm) {
                this.setupDrawing();
            }
            
            if (this.pm) {
                if (this.pm.isEnabled()) {
                    this.pm.disable();
                    this.showNotification('Polygon drawing disabled', 'info');
                } else {
                    this.pm.enable();
                    this.showNotification('Polygon drawing enabled - Click to start drawing', 'info');
                }
            }
        },

        clearMap: function() {
            if (this.drawnItems) {
                this.drawnItems.clearLayers();
            }
            if (this.pm) {
                this.pm.disable();
            }
            this.showNotification('Map cleared', 'info');
        },

        setupDrawing: function() {
            if (typeof L.PM === 'undefined') {
                console.warn('Leaflet-Geoman not loaded');
                return;
            }

            // Use controls and event bindings configured in initMap/initDrawingManager only
            this.pm = this.map.pm;
        },

        handleNewShape: function(e) {
            const layer = e.layer;
            const shapeType = layer.pm.getShape();
            
            if (shapeType === 'Polygon') {
                // Store the drawn polygon
                this.drawnPolygon = layer;

                // Bind interactions for user-initiated viewing: use double click to open registration
                layer.on('dblclick', (e) => {
                    L.DomEvent.stop(e);
                    // Respect Geoman modes
                    if (
                        this.map.pm.globalEditModeEnabled() ||
                        this.map.pm.globalDrawModeEnabled() ||
                        this.map.pm.globalRemovalModeEnabled() ||
                        this.map.pm.globalDragModeEnabled() ||
                        (this.map.pm.globalRotateModeEnabled && this.map.pm.globalRotateModeEnabled())
                    ) {
                        return;
                    }
                    this.showPropertyRegistrationModal(layer);
                });

                // Do not auto-open on create; user will double-click to open

                // In the background, check if this polygon is already registered
                // Overlap check endpoint removed (404); registration proceeds directly
            }
        },

        handleShapeEdit: function(e) {
            console.log('Shape edited:', e);
        },

        handleShapeRemove: function(e) {
            console.log('Shape removed:', e);
        },

        toggleMeasureTool: function() {
            this.showNotification('Measure tool - Click to start measuring', 'info');
        },

        exportMapData: function() {
            this.showNotification('Export functionality coming soon', 'info');
        },

        printMap: function() {
            window.print();
        },

        resetMapView: function() {
            this.map.setView([this.config.defaultCenter.lat, this.config.defaultCenter.lng], this.config.defaultZoom);
        },

        calculateLayerArea: function(layer) {
            // Calculate area in square meters
            const latLngs = layer.getLatLngs()[0];
            if (latLngs.length < 3) return 0;
            
            let area = 0;
            const R = 6371000; // Earth's radius in meters
            
            for (let i = 0; i < latLngs.length; i++) {
                const j = (i + 1) % latLngs.length;
                const lat1 = latLngs[i].lat * Math.PI / 180;
                const lng1 = latLngs[i].lng * Math.PI / 180;
                const lat2 = latLngs[j].lat * Math.PI / 180;
                const lng2 = latLngs[j].lng * Math.PI / 180;
                
                area += (lng2 - lng1) * (2 + Math.sin(lat1) + Math.sin(lat2));
            }
            
            return Math.abs(area * R * R / 2);
        },

    };

    // Expose globally for inline onclick handlers
    window.taxMapping = TaxMapping;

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


