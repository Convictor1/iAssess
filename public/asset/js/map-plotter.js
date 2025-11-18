/**
 * Map Plotter - Enterprise-Grade Google Maps Implementation
 * 
 * Architecture:
 * - Modular design with separate concerns
 * - Event-driven architecture
 * - Performance optimizations
 * - Error resilience
 * - Accessibility support
 * 
 * Features:
 * - Full-screen modal with Google Maps
 * - Property type color coding and filtering
 * - Interactive polygon selection with info windows
 * - Property filtering and zoom functionality
 * - Responsive design with mobile support
 * - Comprehensive error handling
 * - Loading states and user feedback
 */

class MapPlotter {
    constructor(options = {}) {
        // Initialize core properties
        this.state = {
            isInitialized: false,
            isLoading: false,
            currentUserId: null,
            parcels: [],
            selectedPropertyId: null,
            activeFilters: new Set(),
            isExporting: false
        };

        // Initialize configuration
        this.config = this.initializeConfig(options);
        
        // Initialize components
        this.components = this.initializeComponents();
        
        // Initialize event system
        this.events = new EventManager();
        
        // Initialize API client
        this.api = new MapPlotterAPI(this.config);
        
        // Initialize UI manager
        this.ui = new MapPlotterUI(this.config, this.events);
        
        // Initialize map manager
        this.mapManager = new MapPlotterMap(this.config, this.events);
        
        // Bind methods
        this.bindMethods();
        
        // Initialize
        this.initialize();
    }

    /**
     * Initialize configuration with defaults and overrides
     */
    initializeConfig(options) {
        const defaults = {
            // Map settings
            defaultCenter: { lat: 13.4200, lng: 123.4120 }, // Iriga City
            defaultZoom: 15,
            minZoom: 10,
            maxZoom: 20,
            
            // API settings
            apiEndpoint: this.getApiEndpoint(),
            requestTimeout: 10000,
            retryAttempts: 3,
            
            // UI settings
            modalId: 'mapPlotterModal',
            containerId: 'mapPlotterContainer',
            
            // Property type colors
            propertyColors: {
                'residential': '#3498db',
                'commercial': '#e74c3c',
                'agricultural': '#27ae60',
                'industrial': '#f39c12',
                'institutional': '#9b59b6',
                'special': '#e67e22',
                'default': '#95a5a6'
            },
            
            // Performance settings
            maxPolygons: 1000,
            clusterThreshold: 50,
            debounceDelay: 300,
            
            // Accessibility settings
            enableKeyboardNavigation: true,
            announceChanges: true
        };

        return { ...defaults, ...options };
    }

    /**
     * Initialize component references
     */
    initializeComponents() {
        return {
            modal: null,
            container: null,
            legend: null,
            propertySelector: null,
            spinner: null,
            errorDisplay: null
        };
    }

    /**
     * Bind methods to preserve context
     */
    bindMethods() {
        this.openMapPlotter = this.openMapPlotter.bind(this);
        this.closeMapPlotter = this.closeMapPlotter.bind(this);
        this.refreshMap = this.refreshMap.bind(this);
        this.fitToBounds = this.fitToBounds.bind(this);
        this.handlePropertySelection = this.handlePropertySelection.bind(this);
    }

    /**
     * Initialize the Map Plotter
     */
    async initialize() {
        try {
            await this.detectUser();
            this.setupEventListeners();
            this.createModal();
            this.handleDebugToolbar();
            
            this.state.isInitialized = true;
            this.events.emit('initialized');
            
        } catch (error) {
            console.error('Map Plotter initialization failed:', error);
            this.events.emit('error', { type: 'initialization', error });
        }
    }

    /**
     * Detect current user from various sources
     */
    async detectUser() {
        const sources = [
            window.currentUserId,
            document.querySelector('meta[name="user-id"]')?.content,
            document.body.dataset.userId,
            window.userSession?.user_id,
            new URLSearchParams(window.location.search).get('user_id')
        ];

        this.state.currentUserId = sources.find(id => 
            id && id !== '0' && id !== 'null' && !isNaN(id)
        ) || null;
        
        if (!this.state.currentUserId) {
            throw new Error('No valid user ID found');
        }
        
        this.events.emit('userDetected', { userId: this.state.currentUserId });
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Map Plotter buttons
        const mapPlotterBtn = document.getElementById('mapPlotterBtn');
        if (mapPlotterBtn) {
            mapPlotterBtn.addEventListener('click', this.openMapPlotter);
        }

        // Alternative property map plotter button
        const propertyMapPlotterBtn = document.querySelector('[onclick*="showPropertyMapPlotter"]');
        if (propertyMapPlotterBtn) {
            propertyMapPlotterBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.openMapPlotter();
            });
        }

        // Internal event listeners
        this.events.on('parcelsLoaded', this.handleParcelsLoaded.bind(this));
        this.events.on('polygonClicked', this.handlePolygonClick.bind(this));
        this.events.on('propertyFiltered', this.handlePropertyFilter.bind(this));
        this.events.on('propertySelected', this.handlePropertySelection.bind(this));
        this.events.on('error', this.handleError.bind(this));
    }

    /**
     * Create modal HTML structure
     */
    createModal() {
        if (document.getElementById(this.config.modalId)) {
            return; // Modal already exists
        }

        const modalHTML = `
            <div class="modal fade" id="${this.config.modalId}" tabindex="-1" 
                 aria-labelledby="mapPlotterModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="mapPlotterModalLabel">
                                <i class="fas fa-map-marked-alt me-2"></i>Map Plotter
                                <small class="ms-2 opacity-75 d-none" id="mapPlotterSubtitle"></small>
                            </h5>
                            <div class="d-flex gap-2 align-items-center">
                                <div class="spinner-border spinner-border-sm text-white d-none" 
                                     id="mapPlotterSpinner" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <select id="propertySelector" class="form-select form-select-sm" style="width: 280px;">
                                    <option value="">— Default Property —</option>
                                </select>
                                <button type="button" class="btn btn-sm btn-light" id="exportPdfBtn" title="Export PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </button>
                            </div>
                            <button type="button" class="btn-close btn-close-white" 
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0 position-relative">
                            <div id="${this.config.containerId}" 
                                 style="width: 100%; height: calc(100vh - 120px);"></div>
                            <div id="mapPlotterLoading" class="position-absolute top-50 start-50 translate-middle d-none" style="z-index: 1040;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                            <div id="mapPlotterError" 
                                 class="position-absolute top-50 start-50 translate-middle text-center d-none">
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                    <h5>Map Loading Error</h5>
                                    <p id="mapPlotterErrorMessage">Unable to load the map.</p>
                                    <button class="btn btn-primary" onclick="mapPlotter.retryMapLoad()">
                                        Retry
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
        this.cacheElements();
    }

    /**
     * Cache DOM elements for performance
     */
    cacheElements() {
        this.components.modal = document.getElementById(this.config.modalId);
        this.components.container = document.getElementById(this.config.containerId);
        this.components.propertySelector = document.getElementById('propertySelector');
        this.components.exportPdfBtn = document.getElementById('exportPdfBtn');
        this.components.spinner = document.getElementById('mapPlotterSpinner');
        this.components.errorDisplay = document.getElementById('mapPlotterError');
    }

    /**
     * Open the Map Plotter modal
     */
    async openMapPlotter() {
        if (!this.state.currentUserId) {
            this.ui.showNotification('Unable to identify user. Please refresh the page.', 'error');
            return;
        }

        if (!this.components.modal) {
            this.ui.showNotification('Map Plotter not properly initialized.', 'error');
            return;
        }

        // Show modal
        const bsModal = new bootstrap.Modal(this.components.modal);
        bsModal.show();
        
        // Initialize map when modal is shown
        this.components.modal.addEventListener('shown.bs.modal', async () => {
            await this.initializeMap();
        }, { once: true });

        // PDF export click
        if (this.components.exportPdfBtn) {
            this.components.exportPdfBtn.addEventListener('click', () => this.exportParcelPdf());
        }
    }

    /**
     * Close the Map Plotter modal
     */
    closeMapPlotter() {
        if (!this.components.modal) return;
        const instance = bootstrap.Modal.getInstance(this.components.modal) || new bootstrap.Modal(this.components.modal);
        instance.hide();
    }

    /**
     * Initialize the Google Map
     */
    async initializeMap() {
        if (this.mapManager.isInitialized) {
            await this.loadParcels();
            return;
        }

        try {
            await this.mapManager.initialize(this.components.container);
            await this.loadParcels();
            
        } catch (error) {
            console.error('Error initializing map:', error);
            this.ui.showMapError('Failed to create map: ' + error.message);
        }
    }

    /**
     * Load parcels from the API
     */
    async loadParcels(propertyId = null) {
        if (this.state.isLoading) return;
        
        try {
            this.state.isLoading = true;
            // Use global overlay if available, else fall back to center spinner
            if (window.ownerLoading && typeof window.ownerLoading.show === 'function') window.ownerLoading.show();
            else this.ui.showLoading(true);
            
            const parcels = await this.api.fetchParcels(this.state.currentUserId, propertyId);
            
            this.state.parcels = parcels;
            this.events.emit('parcelsLoaded', { parcels, propertyId });
            
        } catch (error) {
            console.error('Error loading parcels:', error);
            this.events.emit('error', { type: 'parcelLoading', error });
            
        } finally {
            this.state.isLoading = false;
            if (window.ownerLoading && typeof window.ownerLoading.hide === 'function') window.ownerLoading.hide();
            else this.ui.showLoading(false);
        }
    }

    /**
     * Handle parcels loaded event
     */
    handleParcelsLoaded({ parcels, propertyId }) {
        this.mapManager.renderPolygons(parcels);
        this.ui.updateSubtitle(parcels.length);
        this.ui.populatePropertySelector(this.components.propertySelector, parcels, this.events);
        
        if (propertyId) {
            this.mapManager.focusOnProperty(propertyId);
        } else {
            this.mapManager.fitToPolygons();
        }
    }

    /**
     * Handle polygon click events
     */
    handlePolygonClick({ parcel, position }) {
        this.ui.showInfoWindow(position, parcel);
    }

    /**
     * Handle property filtering
     */
    handlePropertyFilter({ propertyType }) {
        this.state.activeFilters.add(propertyType);
        this.mapManager.filterByPropertyType(propertyType);
    }

    // From selector change
    handlePropertySelection({ propertyId }) {
        this.state.selectedPropertyId = propertyId;
        if (propertyId) this.mapManager.focusOnProperty(propertyId);
        else this.mapManager.fitToPolygons();
    }

    /**
     * Handle errors
     */
    handleError({ type, error }) {
        switch (type) {
            case 'initialization':
                this.ui.showNotification('Failed to initialize Map Plotter.', 'error');
                break;
            case 'parcelLoading':
                this.ui.showNotification('Error loading parcels: ' + error.message, 'error');
                break;
            default:
                this.ui.showNotification('An unexpected error occurred.', 'error');
        }
    }

    /**
     * Refresh the map
     */
    async refreshMap() {
        await this.loadParcels(this.state.selectedPropertyId);
    }

    /**
     * Toggle legend display
     */
    // Legend removed from owner side

    /**
     * Fit map to show all polygons
     */
    fitToBounds() {
        this.mapManager.fitToPolygons();
    }

    /**
     * Handle property selection from dropdown
     */
    // Property selection removed from owner side

    /**
     * Retry map loading
     */
    retryMapLoad() {
        this.mapManager.reset();
        this.initializeMap();
    }

    // Export PDF: aggregate data, capture map (Static Maps preferred), and build PDF
    async exportParcelPdf() {
        try {
            if (this.state.isExporting) {
                this.ui.showNotification('An export is already in progress.', 'warning');
                return;
            }
            this.state.isExporting = true;
            const propertyId = this.components.propertySelector?.value || null;
            if (!propertyId) {
                this.ui.showNotification('Select a property first to export.', 'warning');
                this.state.isExporting = false;
                return;
            }
            if (window.ownerLoading) window.ownerLoading.show(); else this.ui.showLoading(true);

            // Fetch data from APIs
            const [parcels, properties, assessment] = await Promise.all([
                this.api.fetchParcels(this.state.currentUserId, propertyId),
                this.fetchOwnerProperties(this.state.currentUserId),
                this.fetchAssessmentSummary(propertyId)
            ]);
            const parcel = Array.isArray(parcels) && parcels.length ? parcels[0] : null;
            if (!parcel) throw new Error('Parcel not found for selected property');

            const property = (properties || []).find(p => String(p.property_id || p.id) === String(propertyId)) || null;

            // Ensure map focuses the parcel before capture
            this.mapManager.focusOnProperty(propertyId);

            // Prefer Static Maps image (crisp and CORS-free); fall back to html2canvas
            let imageDataUrl = await this.captureStaticMap(parcel);
            if (!imageDataUrl) imageDataUrl = await this.captureMapImage();

            await this.buildPdf({ parcel, property, assessment }, imageDataUrl);
            this.ui.showNotification('PDF exported successfully.', 'success');
        } catch (e) {
            this.ui.showNotification('Export failed: ' + e.message, 'error');
        } finally {
            if (window.ownerLoading) window.ownerLoading.hide(); else this.ui.showLoading(false);
            this.state.isExporting = false;
        }
    }

    async captureMapImage() {
        // Try html2canvas if available; otherwise return null and caller can decide
        const container = this.components.container;
        if (window.html2canvas && container) {
            const canvas = await window.html2canvas(container, { useCORS: true, logging: false, scale: 2 });
            return canvas.toDataURL('image/png');
        }
        return null;
    }

    async buildPdf(reportData, imageDataUrl) {
        // Load jsPDF and autoTable
        if (!window.jspdf) {
            await new Promise((resolve, reject) => { const s = document.createElement('script'); s.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'; s.onload = resolve; s.onerror = () => reject(new Error('Failed to load jsPDF')); document.head.appendChild(s); });
        }
        if (!window.jspdf || !window.jspdf.jsPDF) throw new Error('jsPDF not available');
        if (!window.jspdf?.autoTable && !window.jspdf?.jspdf?.autotable && !window.jspdfAutoTableLoaded) {
            await new Promise((resolve, reject) => { const s = document.createElement('script'); s.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js'; s.onload = () => { window.jspdfAutoTableLoaded = true; resolve(); }; s.onerror = () => reject(new Error('Failed to load autoTable')); document.head.appendChild(s); });
        }
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'p', unit: 'pt', format: 'a4' });

        const parcel = reportData.parcel || {};
        const property = reportData.property || {};
        const assessment = reportData.assessment || {};
        
        // Create a local reference to formatPin method
        const formatPin = (obj) => {
            const prov = (obj.province_code ?? '').toString().padStart(3, '0');
            const mun = (obj.municipality_code ?? '').toString().padStart(2, '0');
            const brgy = (obj.barangay_code ?? '').toString().padStart(3, '0');
            const sec = (obj.section_code ?? '').toString().padStart(2, '0');
            const parcel = (obj.parcel_number ?? '').toString().padStart(3, '0');
            if (prov && mun && brgy && sec && parcel && ![prov,mun,brgy,sec,parcel].some(x=>x==='000' || x==='')) {
                return `${prov}-${mun}-${brgy}-${sec}-${parcel}`;
            }
            return null;
        };

        const left = 40, top = 40, line = 18, gap = 10; let y = top;

        // Header
        doc.setFont('helvetica', 'bold'); doc.setFontSize(14); doc.text('Property Map & Parcel Details', left, y); y += line;
        doc.setFontSize(10); doc.setFont('helvetica', 'normal');

        // Map Image first for visual impact
        if (imageDataUrl) {
            const imgW = 515, imgH = 290; doc.addImage(imageDataUrl, 'PNG', left, y, imgW, imgH, undefined, 'FAST'); y += imgH + gap;
        }

        // Owner/Identifiers table
        doc.autoTable({
            startY: y,
            margin: { left },
            styles: { fontSize: 9, cellPadding: 4, lineColor: [220,220,220], lineWidth: 0.5 },
            headStyles: { fillColor: [240,240,240], textColor: 20 },
            head: [['Owner', 'PIN', 'TD No.', 'Barangay']],
            body: [[
                parcel.owner_name || property.owner_name || 'N/A',
                (formatPin(parcel) || parcel.pin || 'N/A'),
                parcel.td_no || 'N/A',
                parcel.barangay_code || property.barangay || 'N/A'
            ]]
        });
        y = doc.lastAutoTable.finalY + gap;

        // Parcel table
        doc.autoTable({
            startY: y,
            margin: { left },
            styles: { fontSize: 9, cellPadding: 4 },
            headStyles: { fillColor: [240,240,240] },
            head: [['Property Type', 'Land Use', 'Area (sqm)', 'Street Address']],
            body: [[
                parcel.property_type || property.property_type || 'N/A',
                parcel.land_use || 'N/A',
                parcel.area_sqm || 'N/A',
                parcel.street_address || property.street_address || 'N/A'
            ]]
        });
        y = doc.lastAutoTable.finalY + gap;

        // Assessment table
        doc.autoTable({
            startY: y,
            margin: { left },
            styles: { fontSize: 9, cellPadding: 4 },
            headStyles: { fillColor: [240,240,240] },
            head: [['Market Value', 'Assessed Value', 'Assessment Level', 'Tax Amount', 'Last Payment', 'Years Unpaid']],
            body: [[
                (assessment.market_value ?? parcel.market_value ?? 'N/A'),
                (assessment.assessed_value ?? parcel.assessed_value ?? 'N/A'),
                (assessment.assessment_level ?? 'N/A'),
                (assessment.tax_amount ?? 'N/A'),
                (assessment.last_payment_date ?? 'N/A'),
                (assessment.years_unpaid ?? 'N/A')
            ]]
        });

        // Footer
        doc.setFont('helvetica', 'italic'); doc.text('Generated by iAssess', left, 812);
        doc.save(`${parcel.pin || 'parcel'}-details.pdf`);
    }

    // Build Static Maps URL and return DataURL image
    async captureStaticMap(parcel) {
        try {
            const apiKey = this.mapManager.getGoogleMapsKey ? this.mapManager.getGoogleMapsKey() : (window.GOOGLE_MAPS_API_KEY || window.GOOGLE_KEY);
            if (!apiKey) return null;
            const geom = parcel && parcel.geometry;
            if (!geom || geom.type !== 'Polygon' || !geom.coordinates || !geom.coordinates[0]) return null;
            let ring = geom.coordinates[0]; // [ [lng,lat], ... ]
            // ensure closed ring
            if (ring.length && (ring[0][0] !== ring[ring.length-1][0] || ring[0][1] !== ring[ring.length-1][1])) {
                ring = [...ring, ring[0]];
            }
            const latlngs = ring.map(([lng,lat]) => ({ lat, lng }));
            const enc = this.encodePolyline(latlngs);

            // compute center/zoom to fit polygon
            const bounds = this.computeBoundsFromRing(ring);
            const center = { lat: (bounds.minLat + bounds.maxLat) / 2, lng: (bounds.minLng + bounds.maxLng) / 2 };
            const sizeW = 1024, sizeH = 576, padding = 30; // px
            const zoom = this.computeStaticMapZoom(bounds, sizeW, sizeH, padding);

            const path = `path=fillcolor:0x00000000|color:0x00FF00FF|weight:2|enc:${enc}`;
            const url = `https://maps.googleapis.com/maps/api/staticmap?scale=2&size=${sizeW}x${sizeH}&maptype=satellite&center=${center.lat},${center.lng}&zoom=${zoom}&${path}&key=${apiKey}`;
            return await this.fetchImageAsDataURL(url);
        } catch (_) { return null; }
    }

    computeBoundsFromRing(ring) {
        let minLat = 90, maxLat = -90, minLng = 180, maxLng = -180;
        for (let i = 0; i < ring.length; i++) {
            const lng = Number(ring[i][0]);
            const lat = Number(ring[i][1]);
            if (!isFinite(lat) || !isFinite(lng)) continue;
            if (lat < minLat) minLat = lat; if (lat > maxLat) maxLat = lat;
            if (lng < minLng) minLng = lng; if (lng > maxLng) maxLng = lng;
        }
        return { minLat, maxLat, minLng, maxLng };
    }

    computeStaticMapZoom(bounds, widthPx, heightPx, paddingPx) {
        const WORLD_DIM = { width: 256, height: 256 };
        const ZOOM_MAX = 21;
        function latRad(lat) {
            const s = Math.sin(lat * Math.PI / 180);
            const y = Math.log((1 + s) / (1 - s)) / 2;
            return Math.max(Math.min(y, Math.PI), -Math.PI);
        }
        function zoom(mapPx, worldPx, fraction) {
            return Math.floor(Math.log(mapPx / worldPx / fraction) / Math.LN2);
        }
        const padW = Math.max(0, widthPx - 2 * paddingPx);
        const padH = Math.max(0, heightPx - 2 * paddingPx);
        const latFraction = (latRad(bounds.maxLat) - latRad(bounds.minLat)) / Math.PI || 1e-12;
        const lngDiff = bounds.maxLng - bounds.minLng;
        const lngFraction = ((lngDiff < 0) ? (lngDiff + 360) : lngDiff) / 360 || 1e-12;
        const zoomLat = zoom(padH, WORLD_DIM.height, latFraction);
        const zoomLng = zoom(padW, WORLD_DIM.width, lngFraction);
        const z = Math.min(zoomLat, zoomLng, ZOOM_MAX);
        return Math.max(0, z);
    }

    async fetchOwnerProperties(userId) {
        try {
            const url = `${this.config.apiEndpoint.replace(/owner-parcels\/?$/, '')}owner-properties?user_id=${encodeURIComponent(userId)}`;
            const r = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            const j = await r.json();
            return j.properties || [];
        } catch (_) { return []; }
    }

    async fetchAssessmentSummary(propertyId) {
        try {
            const url = `${(window.BASE_URL || '/') }assessor/getAssessments?property_id=${encodeURIComponent(propertyId)}&limit=1`;
            const r = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            const j = await r.json();
            const list = j.assessments || j.data || [];
            return Array.isArray(list) && list.length ? list[0] : {};
        } catch (_) { return {}; }
    }

    // Lightweight polyline encoder (Google algorithm)
    encodePolyline(points) {
        let lastLat = 0, lastLng = 0, result = '';
        for (let i = 0; i < points.length; i++) {
            const lat = Math.round(points[i].lat * 1e5);
            const lng = Math.round(points[i].lng * 1e5);
            result += this._encodeSigned(lat - lastLat) + this._encodeSigned(lng - lastLng);
            lastLat = lat; lastLng = lng;
        }
        return result;
    }
    _encodeSigned(num) { let s = num << 1; if (num < 0) s = ~s; return this._encodeUnsigned(s); }
    _encodeUnsigned(num) {
        let output = '';
        while (num >= 0x20) { output += String.fromCharCode((0x20 | (num & 0x1f)) + 63); num >>= 5; }
        output += String.fromCharCode(num + 63); return output;
    }

    async fetchImageAsDataURL(url) {
        return await new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width; canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0);
                    resolve(canvas.toDataURL('image/png'));
                } catch (e) { resolve(null); }
            };
            img.onerror = () => resolve(null);
            img.src = url;
        });
    }

    /**
     * Get API endpoint with proper base URL
     */
    getApiEndpoint() {
        const rawBase = window.BASE_URL || window.__APP_BASE__ || (window.location.origin + '/iassess/');
        const baseUrl = rawBase.endsWith('/') ? rawBase : (rawBase + '/');
        // Always return with trailing slash so consumers can safely append ids
        return `${baseUrl}tax-mapping/owner-parcels/`;
    }

    /**
     * Handle CodeIgniter Debug Toolbar conflicts
     */
    handleDebugToolbar() {
        if (window.CI_DEBUG && window.CI_DEBUG.toolbar) {
            console.warn('CodeIgniter Debug Toolbar detected. Some features may be affected.');
        }
        
        window.addEventListener('error', (event) => {
            if (event.message && (
                event.message.includes('hp') || 
                event.message.includes('rN') ||
                event.message.includes('parentNode')
            )) {
                event.preventDefault();
                console.warn('Suppressed debug toolbar error:', event.message);
                return false;
            }
        });
    }
}

/**
 * Event Manager for handling internal events
 */
class EventManager {
    constructor() {
        this.events = new Map();
    }

    on(event, callback) {
        if (!this.events.has(event)) {
            this.events.set(event, []);
        }
        this.events.get(event).push(callback);
    }

    emit(event, data = {}) {
        if (this.events.has(event)) {
            this.events.get(event).forEach(callback => {
                try {
                    callback(data);
                } catch (error) {
                    console.error(`Error in event handler for ${event}:`, error);
                }
            });
        }
    }

    off(event, callback) {
        if (this.events.has(event)) {
            const handlers = this.events.get(event);
            const index = handlers.indexOf(callback);
            if (index > -1) {
                handlers.splice(index, 1);
            }
        }
    }
}

/**
 * API Client for handling HTTP requests
 */
class MapPlotterAPI {
    constructor(config) {
        this.config = config;
    }

    async fetchParcels(userId, propertyId = null) {
        const url = propertyId ? 
            `${this.config.apiEndpoint}/${userId}?property_id=${propertyId}` :
            `${this.config.apiEndpoint}/${userId}`;

        const response = await this.makeRequest(url);
        
        if (!response.success || !Array.isArray(response.parcels)) {
            throw new Error(response.message || 'Invalid response format');
        }

        return response.parcels;
    }

    async makeRequest(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin',
            cache: 'no-cache'
        };

        const requestOptions = { ...defaultOptions, ...options };
        
        try {
            const response = await fetch(url, requestOptions);
            
            if (!response.ok) {
                await this.handleErrorResponse(response);
            }

            return await response.json();
            
        } catch (error) {
            console.error('API request failed:', error);
            throw error;
        }
    }

    async handleErrorResponse(response) {
        const errorText = await response.text();
        
        // Handle authentication errors
        if (response.status === 401 || response.status === 403) {
            try {
                const errorData = JSON.parse(errorText);
                if (errorData.redirect) {
                    window.location.href = errorData.redirect;
                    return;
                }
            } catch (e) {
                // Ignore JSON parse errors
            }
            throw new Error('Authentication required. Please log in.');
        }
        
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
    }
}

/**
 * UI Manager for handling user interface
 */
class MapPlotterUI {
    constructor(config, events) {
        this.config = config;
        this.events = events;
    }

    showLoading(show) {
        const headerSpinner = document.getElementById('mapPlotterSpinner');
        const centerSpinner = document.getElementById('mapPlotterLoading');
        if (headerSpinner) headerSpinner.classList.add('d-none');
        if (centerSpinner) centerSpinner.classList.toggle('d-none', !show);
    }

    showNotification(message, type = 'info') {
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        }[type] || 'alert-info';

        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 500px;';
        notification.innerHTML = `
            <i class="fas fa-${this.getIconForType(type)} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    getIconForType(type) {
        const icons = {
            'success': 'check-circle',
            'error': 'exclamation-triangle',
            'warning': 'exclamation-circle',
            'info': 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    updatePropertySelector(parcels) {
        const selector = document.getElementById('propertySelector');
        if (!selector) return;

        // Clear existing options
        selector.innerHTML = '<option value="">All Properties</option>';

        // Add property options
        parcels.forEach(parcel => {
            const option = document.createElement('option');
            option.value = parcel.property_id || parcel.id;
            option.textContent = `${parcel.pin} - ${parcel.property_type || 'Unknown'} (${parcel.barangay_code || 'N/A'})`;
            selector.appendChild(option);
        });

        selector.disabled = false;
        selector.addEventListener('change', (e) => {
            const propertyId = e.target.value || null;
            this.events.emit('propertySelected', { propertyId });
        });
    }

    updateSubtitle(count) { /* subtitle hidden per request */ }

    showMapError(message) {
        const errorDiv = document.getElementById('mapPlotterError');
        const errorMessage = document.getElementById('mapPlotterErrorMessage');
        
        if (errorDiv && errorMessage) {
            errorMessage.textContent = message;
            errorDiv.classList.remove('d-none');
        }
        
        this.showLoading(false);
    }

    populatePropertySelector(selectorEl, parcels, events) {
        if (!selectorEl) return;
        const current = selectorEl.value;
        const options = ['<option value="">— Default Property —</option>'];
        const seen = new Set();
        parcels.forEach(p => {
            const pid = p.property_id || p.id;
            if (!pid || seen.has(String(pid))) return;
            seen.add(String(pid));
            const label = [p.pin || p.td_no || `ID ${pid}`, p.barangay_code, p.street_address]
                .filter(Boolean).join(' • ');
            options.push(`<option value="${pid}">${label}</option>`);
        });
        selectorEl.innerHTML = options.join('');
        // Default to first property if available
        if (!current && selectorEl.options.length > 1) {
            selectorEl.selectedIndex = 1;
            const propertyId = selectorEl.value || null;
            events.emit('propertySelected', { propertyId });
        } else if (current && [...selectorEl.options].some(o => o.value === current)) {
            selectorEl.value = current;
        }
        selectorEl.onchange = (e) => {
            const propertyId = e.target.value || null;
            events.emit('propertySelected', { propertyId });
        };
    }

    showInfoWindow(position, parcel) {
        // Implementation for info window
        console.log('Show info window for parcel:', parcel.id, 'at position:', position);
    }
}

/**
 * Map Manager for handling Google Maps functionality
 */
class MapPlotterMap {
    constructor(config, events) {
        this.config = config;
        this.events = events;
        this.map = null;
        this.popup = null;
        this.sourceId = 'parcels';
        this.lineLayerId = 'parcels-line';
        this.fillLayerId = 'parcels-fill';
        this.featureCollection = { type: 'FeatureCollection', features: [] };
        this.isInitialized = false;
    }

    async initialize(container) {
        const token = this.getMapboxToken();
        if (!token) throw new Error('Mapbox token not found');

        this._containerEl = container;
        await this.loadMapboxGL(token);
        this.createMap(this._containerEl);
    }

    getMapboxToken() {
        return window.MAPBOX_TOKEN || document.querySelector('meta[name="mapbox-token"]')?.content || '';
    }

    async loadMapboxGL(token) {
        return new Promise((resolve, reject) => {
            // CSS
            const existingCss = document.querySelector('link[href*="mapbox-gl.css"]');
            if (!existingCss) {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = 'https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css';
                document.head.appendChild(link);
            }

            // JS
            if (window.mapboxgl) {
                mapboxgl.accessToken = token;
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = 'https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js';
            script.async = true;
            script.defer = true;
            script.onload = () => { try { mapboxgl.accessToken = token; resolve(); } catch (e) { reject(e); } };
            script.onerror = () => reject(new Error('Failed to load Mapbox GL JS'));
            document.head.appendChild(script);
        });
    }

    createMap(container) {
        this.map = new mapboxgl.Map({
            container: container,
            style: 'mapbox://styles/mapbox/satellite-streets-v12',
            center: [this.config.defaultCenter.lng, this.config.defaultCenter.lat],
            zoom: this.config.defaultZoom,
            minZoom: this.config.minZoom,
            maxZoom: this.config.maxZoom,
            attributionControl: true
        });

        this.popup = new mapboxgl.Popup({ closeButton: true, closeOnClick: true });

        this.isInitialized = true;
    }

    renderPolygons(parcels) {
        // Build GeoJSON
        this.featureCollection = {
            type: 'FeatureCollection',
            features: (parcels || [])
                .map(p => {
                    const cleaned = this.sanitizePolygonGeometry(p.geometry);
                    if (!cleaned) return null;
                    return {
                        type: 'Feature',
                        geometry: cleaned,
                        properties: {
                            id: String(p.id),
                            property_id: p.property_id ? String(p.property_id) : String(p.id),
                            pin: p.pin || '',
                            barangay: p.barangay_code || '',
                            property_type: p.property_type || 'default',
                            td_no: p.td_no || '',
                            owner_name: p.owner_name || ''
                        }
                    };
                })
                .filter(Boolean)
        };

        const addOrUpdate = () => {
            if (this.map.getSource(this.sourceId)) {
                this.map.getSource(this.sourceId).setData(this.featureCollection);
            } else {
                this.map.addSource(this.sourceId, { type: 'geojson', data: this.featureCollection });

                // Line layer (stroke 1px)
                this.map.addLayer({
                    id: this.lineLayerId,
                    type: 'line',
                    source: this.sourceId,
                    paint: {
                        'line-color': ['match', ['get', 'property_type'],
                            'residential', this.getPropertyTypeColor('residential'),
                            'commercial', this.getPropertyTypeColor('commercial'),
                            'agricultural', this.getPropertyTypeColor('agricultural'),
                            'industrial', this.getPropertyTypeColor('industrial'),
                            'institutional', this.getPropertyTypeColor('institutional'),
                            'special', this.getPropertyTypeColor('special'),
                            this.getPropertyTypeColor('default')
                        ],
                        'line-width': 1,
                        'line-opacity': 1
                    }
                });

                // Fill layer (no fill opacity per requirement)
                this.map.addLayer({
                    id: this.fillLayerId,
                    type: 'fill',
                    source: this.sourceId,
                    paint: {
                        'fill-color': ['match', ['get', 'property_type'],
                            'residential', this.getPropertyTypeColor('residential'),
                            'commercial', this.getPropertyTypeColor('commercial'),
                            'agricultural', this.getPropertyTypeColor('agricultural'),
                            'industrial', this.getPropertyTypeColor('industrial'),
                            'institutional', this.getPropertyTypeColor('institutional'),
                            'special', this.getPropertyTypeColor('special'),
                            this.getPropertyTypeColor('default')
                        ],
                        'fill-opacity': 0
                    }
                });

                // Click interaction
                this.map.on('click', this.lineLayerId, (e) => this.handleClick(e));
                this.map.on('click', this.fillLayerId, (e) => this.handleClick(e));
                this.map.on('mouseenter', this.lineLayerId, () => this.map.getCanvas().style.cursor = 'pointer');
                this.map.on('mouseleave', this.lineLayerId, () => this.map.getCanvas().style.cursor = '');
            }

            this.fitToPolygons();
        };

        if (this.map.isStyleLoaded()) addOrUpdate();
        else this.map.once('styledata', addOrUpdate);
    }

    handleClick(e) {
        const feature = e.features && e.features[0];
        if (!feature) return;
        const props = feature.properties ? Object.fromEntries(Object.entries(feature.properties).map(([k,v])=>[k, typeof v === 'string' ? v : String(v)])) : {};
        const ring = feature.geometry && feature.geometry.coordinates && feature.geometry.coordinates[0] ? feature.geometry.coordinates[0] : [];
        const centroid = this.computeCentroidLngLat(ring);
        const areaSqm = this.computeAreaSqmApprox(ring);
        const html = this.buildInfoContent({
            pin: props.pin, td_no: props.td_no, property_type: props.property_type,
            owner_name: props.owner_name, area_sqm: areaSqm, centroid: { lat: centroid.lat, lng: centroid.lng },
            barangay: props.barangay
        });
        const at = centroid.lat ? centroid : e.lngLat;
        this.popup
            .setLngLat(at)
            .setHTML(html)
            .addTo(this.map);
        this.events.emit('polygonClicked', { parcel: props, position: coords });
    }

    parseGeometry(geometry) {
        if (!geometry || !geometry.coordinates || !geometry.coordinates[0]) {
            return null;
        }
        return geometry.coordinates[0].map(coord => [coord[1], coord[0]]);
    }

    getPropertyTypeColor(propertyType) {
        return this.config.propertyColors[propertyType] || this.config.propertyColors.default;
    }

    buildInfoContent(props) {
        const fmt = (n) => (typeof n === 'number' && isFinite(n)) ? n.toFixed(2) : 'N/A';
        const center = props.centroid || {};
        const pin = this.formatPin(props) || props.pin || '';
        const td = props.td_no || '';
        const title = pin || td || (props.id || 'Parcel');
        return `<div class="parcel-info" style="min-width:260px">
            <div class="fw-bold">${title}</div>
            <div class="text-muted small">${props.barangay || ''}</div>
            <hr class="my-2"/>
            <div class="small"><strong>Property Type:</strong> ${props.property_type || 'N/A'}</div>
            <div class="small"><strong>Owner:</strong> ${props.owner_name || 'N/A'}</div>
            <div class="small"><strong>PIN:</strong> ${pin || 'N/A'}</div>
            <div class="small"><strong>TD No.:</strong> ${td || 'N/A'}</div>
            <div class="small"><strong>Area:</strong> ${fmt(props.area_sqm)} sqm</div>
            <div class="small"><strong>Center:</strong> ${center.lat ? Number(center.lat).toFixed(5) : 'N/A'}, ${center.lng ? Number(center.lng).toFixed(5) : 'N/A'}</div>
        </div>`;
    }

    formatPin(obj) {
        const prov = (obj.province_code ?? '').toString().padStart(3, '0');
        const mun = (obj.municipality_code ?? '').toString().padStart(2, '0');
        const brgy = (obj.barangay_code ?? '').toString().padStart(3, '0');
        const sec = (obj.section_code ?? '').toString().padStart(2, '0');
        const parcel = (obj.parcel_number ?? '').toString().padStart(3, '0');
        if (prov && mun && brgy && sec && parcel && ![prov,mun,brgy,sec,parcel].some(x=>x==='000' || x==='')) {
            return `${prov}-${mun}-${brgy}-${sec}-${parcel}`;
        }
        return null;
    }

    // Remove invalid coords, enforce [lng, lat], and close ring
    sanitizePolygonGeometry(geometry) {
        if (!geometry || geometry.type !== 'Polygon' || !Array.isArray(geometry.coordinates)) return null;
        const ring = geometry.coordinates[0];
        if (!Array.isArray(ring) || ring.length < 3) return null;

        const cleaned = [];
        for (let i = 0; i < ring.length; i++) {
            const pair = ring[i];
            if (!Array.isArray(pair) || pair.length < 2) continue;
            let lng = Number(pair[0]);
            let lat = Number(pair[1]);
            if (!isFinite(lng) || !isFinite(lat)) continue;
            if (lat < -90 || lat > 90 || lng < -180 || lng > 180) continue;
            cleaned.push([lng, lat]);
        }
        if (cleaned.length < 3) return null;
        const first = cleaned[0];
        const last = cleaned[cleaned.length - 1];
        if (first[0] !== last[0] || first[1] !== last[1]) cleaned.push([first[0], first[1]]);
        return { type: 'Polygon', coordinates: [cleaned] };
    }

    // Approximate centroid from lng/lat ring
    computeCentroidLngLat(ring) {
        if (!Array.isArray(ring) || ring.length === 0) return { lat: null, lng: null };
        let sx = 0, sy = 0, n = 0;
        for (let i = 0; i < ring.length; i++) {
            const pt = ring[i];
            if (!Array.isArray(pt) || pt.length < 2) continue;
            sx += Number(pt[1]);
            sy += Number(pt[0]);
            n++;
        }
        if (!n) return { lat: null, lng: null };
        return { lat: sx / n, lng: sy / n };
    }

    // Approximate polygon area in sqm using shoelace with degree->meter conversion at mean latitude
    computeAreaSqmApprox(ring) {
        if (!Array.isArray(ring) || ring.length < 3) return null;
        const pts = ring.map(([lng, lat]) => ({ lng: Number(lng), lat: Number(lat) })).filter(p => isFinite(p.lng) && isFinite(p.lat));
        if (pts.length < 3) return null;
        const meanLatRad = (pts.reduce((s,p)=>s+p.lat,0)/pts.length) * Math.PI/180;
        const mPerDegLat = 111320;
        const mPerDegLng = 111320 * Math.cos(meanLatRad);
        const xy = pts.map(p => ({ x: p.lng * mPerDegLng, y: p.lat * mPerDegLat }));
        let sum = 0;
        for (let i = 0; i < xy.length; i++) {
            const a = xy[i];
            const b = xy[(i+1) % xy.length];
            sum += (a.x * b.y - b.x * a.y);
        }
        return Math.abs(sum) / 2;
    }

    fitToPolygons() {
        if (!this.featureCollection.features.length) return;
        const bounds = new mapboxgl.LngLatBounds();
        this.featureCollection.features.forEach(f => {
            (f.geometry.coordinates[0] || []).forEach(([lng, lat]) => bounds.extend([lng, lat]));
        });
        if (bounds.isEmpty()) return;
        this.map.fitBounds(bounds, { padding: 40, duration: 500 });
    }

    focusOnProperty(propertyId) {
        // When using Google Maps (polygons Map) or Mapbox (featureCollection)
        if (this.polygons && this.polygons.size > 0) {
            if (!propertyId) return;
            const target = [...this.polygons.values()].find(poly => {
                const pid = poly.parcelProps && (poly.parcelProps.property_id || poly.parcelProps.id);
                return String(pid) === String(propertyId);
            });
            if (!target) return;
            const bounds = new google.maps.LatLngBounds();
            const paths = target.getPaths();
            paths.forEach(path => { for (let i = 0; i < path.getLength(); i++) bounds.extend(path.getAt(i)); });
            this.map.fitBounds(bounds, 0);
            // Popup disabled per request
            try {
                const center = bounds.getCenter();
                // intentionally not opening infoWindow to avoid duplicate popup
            } catch (_) {}
            return;
        }

        if (!propertyId || !this.featureCollection || !this.featureCollection.features || !this.featureCollection.features.length) return;
        const feature = this.featureCollection.features.find(f => {
            const pid = f.properties && (f.properties.property_id || f.properties.id);
            return String(pid) === String(propertyId);
        });
        if (!feature) return;
        const bounds = new mapboxgl.LngLatBounds();
        (feature.geometry.coordinates[0] || []).forEach(([lng, lat]) => bounds.extend([lng, lat]));
        if (!bounds.isEmpty()) {
            this.map.fitBounds(bounds, { padding: 80, duration: 600 });
            try {
                const center = bounds.getCenter();
                if (this.popup && center) {
                    const props = feature.properties || {};
                    this.popup.setLngLat(center).setHTML(`<div class=\"parcel-info\"><h6 class=\"mb-1\">${props.pin || ''}</h6><div class=\"small text-muted\">${props.barangay || ''}</div></div>`).addTo(this.map);
                }
            } catch (_) {}
        }
    }

    filterByPropertyType(propertyType) {
        if (!this.map.getLayer(this.lineLayerId)) return;
        const filter = ['==', ['get', 'property_type'], propertyType];
        this.map.setFilter(this.lineLayerId, filter);
        this.map.setFilter(this.fillLayerId, filter);
    }

    showAllProperties() {
        if (!this.map.getLayer(this.lineLayerId)) return;
        this.map.setFilter(this.lineLayerId, null);
        this.map.setFilter(this.fillLayerId, null);
    }

    clearPolygons() {
        if (this.map) {
            if (this.map.getLayer(this.lineLayerId)) this.map.removeLayer(this.lineLayerId);
            if (this.map.getLayer(this.fillLayerId)) this.map.removeLayer(this.fillLayerId);
            if (this.map.getSource(this.sourceId)) this.map.removeSource(this.sourceId);
        }
        this.featureCollection = { type: 'FeatureCollection', features: [] };
        if (this.popup) this.popup.remove();
    }

    reset() {
        this.clearPolygons();
        this.isInitialized = false;
    }
}

// Initialize Map Plotter when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.mapPlotter = new MapPlotter();
});