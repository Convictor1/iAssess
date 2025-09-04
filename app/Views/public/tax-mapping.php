<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess Mapping</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/favicon.ico') ?>">

    <!-- Local Leaflet CSS (optional; falls back to CDN if missing) -->
    <link rel="stylesheet" href="<?= base_url('public/asset/leaflet/dist/leaflet.css') ?>" />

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

    <!-- Page CSS (extracted from inline styles) -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-page.css') ?>">


    <script>
        // Expose base URL for dynamic asset loading fallbacks
        window.BASE_URL = '<?= base_url() ?>';
    </script>

    <!-- Mapbox GL JS (for migration and feature parity) -->
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet" />
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    <script
        src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-supported/v1.5.4/mapbox-gl-supported.js"></script>
    <script>
        // Expose Mapbox env to JS (used by upcoming Mapbox migration code)
        window.MAPBOX_TOKEN = '<?= htmlspecialchars(getenv('MAPBOX_ACCESS_TOKEN') ?: '', ENT_QUOTES, 'UTF-8') ?>';
        window.MAPBOX_STYLE_URL = '<?= htmlspecialchars(getenv('MAPBOX_STYLE_URL') ?: '', ENT_QUOTES, 'UTF-8') ?>';
        // Google Maps API key (optional basemaps)
        window.GOOGLE_KEY = '<?= htmlspecialchars(getenv('GOOGLE_MAPS_API_KEY') ?: '', ENT_QUOTES, 'UTF-8') ?>';
        // Bing Maps key (optional basemaps)
        window.BING_KEY = '<?= htmlspecialchars(getenv('BING_MAPS_KEY') ?: '', ENT_QUOTES, 'UTF-8') ?>';
        // Default basemap name from env (e.g., 'Google Satellite', 'Satellite', 'Streets')
        window.DEFAULT_BASEMAP = '<?= htmlspecialchars(getenv('MAP_DEFAULT_BASEMAP') ?: '', ENT_QUOTES, 'UTF-8') ?>';
        // Detect WebGL support for Mapbox GL; keep Leaflet as fallback when not supported
        window.MAPBOX_SUPPORTED = (typeof mapboxgl !== 'undefined') && mapboxgl.supported({
            failIfMajorPerformanceCaveat: true
        });
        if (window.MAPBOX_SUPPORTED && window.MAPBOX_TOKEN) {
            mapboxgl.accessToken = window.MAPBOX_TOKEN;
        }
        // Prefer Leaflet by default for stability. Enable Mapbox GL only when explicitly requested.
        (function() {
            const params = new URLSearchParams(window.location.search);
            const wantsGL = (localStorage.getItem('use_mapbox_gl') === '1') || (params.get('mapengine') === 'mapbox');
            window.USE_MAPBOX_GL = !!(wantsGL && window.MAPBOX_SUPPORTED && window.MAPBOX_TOKEN);
            if (wantsGL && !window.USE_MAPBOX_GL) {
                console.warn('Mapbox GL requested but not available (token or WebGL missing). Falling back to Leaflet.');
            }
        })();
        // Note: We are NOT initializing Mapbox here yet; Leaflet remains the active map until migration phases apply.
    </script>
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
    <div class="header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('public/owner') ?>" class="btn btn-outline-light btn-sm me-2">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" alt="iAssess" style="height:28px;width:auto;" />
            <h1 class="m-0 fs-5">iAssess Mapping</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Header quick tools -->
            <div class="btn-group me-2" role="group" aria-label="Header Tools">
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
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                    <?= esc($initials ?: 'U') ?>
                </div>
                <span class="fw-semibold"><i class="fas fa-user me-1"></i> <?= esc($un) ?></span>
            </div>
        </div>
    </div>



    <!-- Main Container -->
    <div class="tax-mapping-container">
        <!-- Control Panel -->
        <div class="control-panel">
            <div class="d-flex align-items-center justify-content-end mb-2">
                <button id="toggleSidebar" class="btn btn-sm btn-outline-secondary" title="Collapse/Expand Sidebar"><i class="fas fa-bars"></i></button>
            </div>

            <!-- Tools Menu -->
            <div class="control-section control-menu">
                <div class="d-grid gap-2">
                    <button class="btn btn-light btn-sm tool-open-btn" data-target="#section-search"
                        data-title="Property Search" title="Property Search"><i class="fas fa-search me-1"></i><span
                            class="btn-label">Search</span></button>
                    <button class="btn btn-light btn-sm tool-open-btn" data-target="#section-layers"
                        data-title="Map Layers" title="Map Layers"><i class="fas fa-layer-group me-1"></i><span
                            class="btn-label">Layers</span></button>
                    <button class="btn btn-light btn-sm tool-open-btn" data-target="#section-drawing"
                        data-title="Draw Shapes" title="Draw Shapes"><i class="fas fa-shapes me-1"></i><span
                            class="btn-label">Draw Shapes</span></button>

                    <button class="btn btn-light btn-sm tool-open-btn" data-target="#section-display"
                        data-title="Display Mode" title="Display Mode"><i class="fas fa-palette me-1"></i><span
                            class="btn-label">Display</span></button>


                </div>
            </div>

            <!-- Settings in sidebar -->
            <div class="control-section" id="section-settings">
                <h5><i class="fas fa-gear"></i> Settings</h5>
                <div class="d-flex flex-column gap-2">
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" id="brgyShowDetails">
                        <label class="form-check-label small" for="brgyShowDetails">Show barangay details on click</label>
                    </div>
                    <!-- Lot Mapping related toggles can be added here as needed -->
                </div>
            </div>

            <!-- Search Section (Hidden; opens as dialog) -->
            <div class="control-section" id="section-search" style="display:none;">
                <h5><i class="fas fa-search"></i> Property Search</h5>
                <div class="search-box">
                    <input type="text" id="propertySearch" class="form-control"
                        placeholder="Search barangay by name">
                    <i class="fas fa-search"></i>
                </div>
                <div class="search-box">
                    <select id="searchCategory" class="form-select" disabled title="Barangay search only">
                        <option value="all">All Properties</option>
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="agricultural">Agricultural</option>
                        <option value="industrial">Industrial</option>
                    </select>
                </div>
                <div class="search-box">
                    <select id="barangayJump" class="form-select" disabled>
                        <option value="">Go to Barangay…</option>
                    </select>
                </div>
            </div>

            <!-- Layer Controls (Hidden; opens as dialog) -->
            <div class="control-section" id="section-layers" style="display:none;">
                <h5><i class="fas fa-layers"></i> Map Layers</h5>
                <div class="d-grid gap-2">
                    <!-- Quick actions -->
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-outline-primary" id="btnShowAllLayers"
                            title="Show all core layers"><i class="fas fa-eye"></i> Show All</button>
                        <button class="btn btn-sm btn-outline-secondary" id="btnHideAllLayers"
                            title="Hide all core layers"><i class="fas fa-eye-slash"></i> Hide All</button>
                    </div>

                    <!-- Core layer toggles as buttons with actions -->
                    <div id="coreLayerButtons" class="d-flex flex-wrap gap-1">
                        <div class="btn-group" role="group" aria-label="Parcels">
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-btn active"
                                data-layer="propertyParcels"><i class="fas fa-draw-polygon me-1"></i> Parcels</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-focus-btn"
                                data-layer="propertyParcels" title="Zoom to Parcels"><i
                                    class="fas fa-magnifying-glass"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-solo-btn"
                                data-layer="propertyParcels" title="Solo Parcels"><i
                                    class="fas fa-bullseye"></i></button>
                        </div>
                        <div class="btn-group" role="group" aria-label="Subdivisions">
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-btn"
                                data-layer="subdivisionBoundaries"><i class="fas fa-vector-square me-1"></i>
                                Subdivisions</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-focus-btn"
                                data-layer="subdivisionBoundaries" title="Zoom to Subdivisions"><i
                                    class="fas fa-magnifying-glass"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-solo-btn"
                                data-layer="subdivisionBoundaries" title="Solo Subdivisions"><i
                                    class="fas fa-bullseye"></i></button>
                        </div>
                        <div class="btn-group" role="group" aria-label="City">
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-btn active"
                                data-layer="cityBoundary"><i class="fas fa-city me-1"></i> City</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-focus-btn"
                                data-layer="cityBoundary" title="Zoom to City"><i
                                    class="fas fa-magnifying-glass"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-solo-btn"
                                data-layer="cityBoundary" title="Solo City"><i class="fas fa-bullseye"></i></button>
                        </div>
                        <div class="btn-group" role="group" aria-label="Labels">
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-btn"
                                data-layer="streetLabels"><i class="fas fa-tag me-1"></i> Labels</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-focus-btn"
                                data-layer="streetLabels" title="Zoom to Labels"><i
                                    class="fas fa-magnifying-glass"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-solo-btn"
                                data-layer="streetLabels" title="Solo Labels"><i class="fas fa-bullseye"></i></button>
                        </div>
                        <div class="btn-group" role="group" aria-label="Custom Labels">
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-btn"
                                data-layer="customStreetLabels"><i class="fas fa-font me-1"></i> Custom Labels</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-focus-btn"
                                data-layer="customStreetLabels" title="Zoom to Custom Labels"><i
                                    class="fas fa-magnifying-glass"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary layer-solo-btn"
                                data-layer="customStreetLabels" title="Solo Custom Labels"><i
                                    class="fas fa-bullseye"></i></button>
                        </div>
                    </div>

                    <!-- Barangays -->
                    <div class="mt-2 p-2 border rounded bg-light-subtle">
                        <div class="text-muted small mb-1"><i class="fas fa-border-all me-1"></i> Barangays</div>
                        <div id="brgyToggles" class="d-flex flex-wrap gap-2"></div>
                    </div>

                    <!-- Layer color pickers -->
                    <div class="mt-2">
                        <div class="text-muted small mb-1">Layer Colors</div>
                        <div class="d-flex flex-column gap-1" id="layerColorPickers">
                            <div class="d-flex align-items-center gap-2">
                                <label class="small mb-0" style="width:140px;">Parcels</label>
                                <input type="color" id="color-propertyParcels" data-layer="propertyParcels" value="#3498db" class="form-control form-control-color form-control-sm" title="Pick color for Parcels">
                                <button type="button" class="btn btn-link btn-sm p-0 reset-color" data-layer="propertyParcels">Reset</button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <label class="small mb-0" style="width:140px;">Barangays</label>
                                <input type="color" id="color-barangayBoundaries" data-layer="barangayBoundaries" class="form-control form-control-color form-control-sm" title="Pick color for Barangays (overrides per-barangay colors)">
                                <button type="button" class="btn btn-link btn-sm p-0 reset-color" data-layer="barangayBoundaries">Reset</button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <label class="small mb-0" style="width:140px;">Subdivisions</label>
                                <input type="color" id="color-subdivisionBoundaries" data-layer="subdivisionBoundaries" value="#8e44ad" class="form-control form-control-color form-control-sm" title="Pick color for Subdivisions">
                                <button type="button" class="btn btn-link btn-sm p-0 reset-color" data-layer="subdivisionBoundaries">Reset</button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <label class="small mb-0" style="width:140px;">City Boundary</label>
                                <input type="color" id="color-cityBoundary" data-layer="cityBoundary" value="#111827" class="form-control form-control-color form-control-sm" title="Pick color for City Boundary">
                                <button type="button" class="btn btn-link btn-sm p-0 reset-color" data-layer="cityBoundary">Reset</button>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Layers -->
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <div class="text-muted small">Custom Layers</div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary" id="saveCustomLayerBtn"
                                title="Save drawings or selected features as a new custom layer"><i
                                    class="fas fa-save"></i> Save Custom</button>
                            <button class="btn btn-sm btn-outline-primary" id="addLayerBtn"><i class="fas fa-plus"></i>
                                Add Layer</button>
                        </div>
                    </div>
                    <div id="customLayersContainer" class="d-flex flex-wrap gap-2"></div>

                    <!-- File & Analysis -->
                    <div class="mt-3">
                        <div class="text-muted small mb-1">File & Analysis</div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-sm btn-outline-secondary" id="importGeoJSONBtn">
                                <i class="fas fa-file-upload"></i> Import GeoJSON
                            </button>
                            <input type="file" id="importGeoJSONInput" accept=".json,.geojson" style="display:none;" />
                            <button class="btn btn-sm btn-outline-dark" id="openBufferTool">
                                <i class="fas fa-draw-polygon"></i> Buffer Tool
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" id="openDrawShapesPanel">
                                <i class="fas fa-shapes"></i> Draw Shapes
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Draw Shapes (Hidden; opens as dialog) -->
            <div class="control-section" id="section-drawing" style="display:none;">
                <h5><i class="fas fa-shapes"></i> Draw Shapes</h5>
                <div class="mb-2">
                    <label for="drawTargetSelect" class="form-label mb-1 small">Draw into layer</label>
                    <select id="drawTargetSelect" class="form-select form-select-sm">
                        <option value="propertyParcels" selected>Property Parcels</option>
                        <option value="barangayBoundaries">Barangay Boundaries</option>
                        <option value="subdivisionBoundaries">Subdivision Boundaries</option>
                        <option value="cityBoundary">City Boundary</option>
                        <option value="customStreetLabels">Street Labels (Custom)</option>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-sm btn-primary" id="startDrawBtn"><i class="fas fa-draw-polygon"></i> Draw
                        Polygon</button>
                    <button class="btn btn-sm btn-secondary" id="placeLabelBtn"><i class="fas fa-font"></i> Place
                        Label</button>
                </div>
                <div class="form-text mt-2">Choose a target layer, then draw polygons for boundaries/parcels, or place
                    labels.</div>
            </div>



            <!-- Display Mode (Hidden; opens as dialog) -->
            <div class="control-section" id="section-display" style="display:none;">
                <h5><i class="fas fa-palette"></i> Display Mode</h5>
                <select id="viewMode" class="form-select">
                    <option value="property_type">Property Type</option>
                    <option value="assessed_value">Assessed Value Range</option>

                    <option value="land_use">Land Use Classification</option>
                </select>
            </div>



            <!-- Tools dialog removed: features available in header and sidebar -->
        </div>

        <!-- Map Container -->
        <div class="map-container">
            <div id="map"></div>
            <div id="coordReadout" class="coord-readout small text-bg-light border rounded px-2 py-1" style="position:absolute;left:10px;bottom:10px;z-index:500;display:none;pointer-events:none;">
                <span id="coordLat">0.00000</span>, <span id="coordLng">0.00000</span>
                <span class="text-muted ms-2">|</span>
                <span class="text-muted ms-2">~<span id="coordScale">0</span> m / 100 px</span>
            </div>

            <!-- Draw Shapes Floating Panel -->
            <div id="drawShapesPanel" class="draw-shapes-panel" style="display:none;">
                <div class="draw-shapes-header" id="drawShapesHeader">
                    <strong>Draw Shapes</strong>
                    <div>
                        <button class="btn btn-sm btn-light" id="closeDrawShapesPanel" title="Close"><i
                                class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="draw-shapes-body">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                        <!-- draw tools -->
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-outline-dark" data-draw="Marker" title="Point"><i
                                    class="fas fa-map-marker-alt"></i></button>
                            <button class="btn btn-sm btn-outline-dark" data-draw="Line" title="Line"><i
                                    class="fas fa-slash"></i></button>
                            <button class="btn btn-sm btn-outline-dark" data-draw="Rectangle" title="Rectangle"><i
                                    class="far fa-square"></i></button>
                            <button class="btn btn-sm btn-outline-dark" data-draw="Circle" title="Circle"><i
                                    class="far fa-circle"></i></button>
                            <button class="btn btn-sm btn-outline-dark" data-draw="Polygon" title="Polygon"><i
                                    class="fas fa-draw-polygon"></i></button>
                        </div>
                        <div class="vr"></div>
                        <!-- edit tools -->
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-outline-secondary" id="btnEditMode" title="Edit Mode"><i
                                    class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-outline-secondary" id="btnFinishMode" title="Finish Edit"><i
                                    class="fas fa-check"></i></button>
                            <button class="btn btn-sm btn-outline-danger" id="btnDeleteSelected"
                                title="Delete Selected"><i class="fas fa-trash"></i></button>
                            <button class="btn btn-sm btn-outline-danger" id="btnDeleteAll" title="Delete All">Delete
                                All</button>
                        </div>
                        <div class="vr"></div>
                        <!-- style controls -->
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <div class="input-group input-group-sm" style="width:110px;">
                                <span class="input-group-text">Width</span>
                                <input type="number" id="strokeWidthInput" class="form-control" min="1" value="3" />
                            </div>
                            <div class="input-group input-group-sm" style="width:160px;">
                                <span class="input-group-text">Dash</span>
                                <input type="text" id="dashArrayInput" class="form-control" placeholder="e.g. 6,4" />
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <label class="small me-1">Stroke</label>
                                <input id="strokeColorInput" type="color"
                                    class="form-control form-control-color color-input" value="#00aaff" />
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <label class="small me-1">Fill</label>
                                <input id="fillColorInput" type="color"
                                    class="form-control form-control-color color-input" value="#00aaff" />
                            </div>
                            <div class="input-group input-group-sm" style="width:170px;">
                                <span class="input-group-text">Transparency</span>
                                <input type="range" id="fillOpacityInput" class="form-range" min="0" max="1" step="0.05"
                                    value="0.2" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="draw-shapes-footer">
                    <button class="btn btn-sm btn-outline-secondary" id="btnLoadKml">Load KML</button>
                    <button class="btn btn-sm btn-outline-secondary" id="btnSaveKml">Save KML</button>
                    <input type="file" id="kmlFileInput" accept=".kml,.kmz" style="display:none;" />
                    <div class="ms-auto small text-muted">Click tool, then draw on map. Double‑click to finish polygon.
                    </div>
                </div>
            </div>

            <!-- Draggable Floating Dialog -->
            <div id="floatingDialog" class="floating-dialog" style="display:none;">
                <div class="floating-dialog-header" id="floatingDialogHeader">
                    <div class="floating-dialog-title"><i class="fas fa-vector-square me-1"></i> Buffer</div>
                    <div class="floating-dialog-controls">
                        <button type="button" id="minimizeDialog" title="Minimize"><i
                                class="fas fa-window-minimize"></i></button>
                        <button type="button" id="closeDialog" title="Close"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="floating-dialog-body">
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <label class="form-label mb-0">Distance</label>
                        <input type="number" id="bufferDistance" class="form-control form-control-sm"
                            style="width:100px" value="10" min="0" step="1" />
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bufferUnits" id="bufFeet" value="feet"
                                checked>
                            <label class="form-check-label" for="bufFeet">Feet</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bufferUnits" id="bufMeters"
                                value="meters">
                            <label class="form-check-label" for="bufMeters">Meters</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bufferUnits" id="bufMiles" value="miles">
                            <label class="form-check-label" for="bufMiles">Miles</label>
                        </div>
                    </div>

                    <div class="mb-2 d-flex align-items-center gap-3 flex-wrap">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="selectionModeToggle">
                            <label class="form-check-label" for="selectionModeToggle">Selection Mode</label>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm" id="clearSelectionBtn">Clear Selection</button>
                        <span class="text-muted small" id="selectedCountLabel">Selected: 0</span>
                    </div>

                    <div class="mb-2">
                        <label class="form-label mb-1">Mode</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bufferMode" id="bufInteractive"
                                    value="interactive" checked>
                                <label class="form-check-label" for="bufInteractive">Interactive</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bufferMode" id="bufSelected"
                                    value="selected">
                                <label class="form-check-label" for="bufSelected">Selected Features</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mb-2">
                        <select id="bufferSelectionLayer" class="form-select form-select-sm" style="max-width: 320px;">
                            <option value="propertyParcels">Property Parcels</option>
                            <option value="barangayBoundaries">Barangay Boundaries</option>
                            <option value="subdivisionBoundaries">Subdivision Boundaries</option>
                        </select>
                        <button class="btn btn-primary btn-sm" id="runBuffer">Buffer</button>
                        <button class="btn btn-outline-secondary btn-sm" id="clearBuffer">Clear</button>
                    </div>

                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted small">Drawing tools</div>
                        <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                            <button class="btn btn-sm btn-outline-dark" id="drawPointBtn" title="Point"><i
                                    class="fas fa-circle-dot"></i></button>
                            <button class="btn btn-sm btn-outline-dark" id="drawLineBtn" title="Line"><i
                                    class="fas fa-slash"></i></button>
                            <button class="btn btn-sm btn-outline-dark" id="drawPolyBtn" title="Polygon"><i
                                    class="fas fa-draw-polygon"></i></button>
                            <button class="btn btn-sm btn-outline-danger" id="deleteSketchBtn" title="Delete"><i
                                    class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>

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

    pano: null,
    clickHandler: null,
    pickingFromMap: false,
    resizeObs: null

    <!-- Leaflet Plugins (Load after Leaflet) -->
    <script>
        // Wait for Leaflet to be available, then load plugins; otherwise fall back to CDN
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof L !== 'undefined' && L && L.version) {
                console.log('Leaflet loaded successfully, version:', L.version);
                loadLeafletPlugins();
            } else {
                console.error('Leaflet not found, loading from CDN...');
                loadLeafletFromCDN();
            }
        });

        function loadLeafletFromCDN() {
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
            leafletJS.onerror = function() {
                console.error('Failed to load Leaflet from CDN');
            };
            document.head.appendChild(leafletJS);
        }

        function loadLeafletPlugins() {
            // Create script elements for plugins with per-plugin fallbacks
            const sources = [];
            // Core plugins
            sources.push(['https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js']);
            sources.push(['https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.js']);
            sources.push(['https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js']);
            // Turf
            sources.push(['https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js']);
            // Optional: Bing plugin only if key available
            if (window.BING_KEY) {
                sources.push([
                    'https://cdn.jsdelivr.net/npm/leaflet-bing-layer@3.5.0/leaflet-bing-layer.min.js',
                    'https://unpkg.com/leaflet-bing-layer@3.5.0/leaflet-bing-layer.min.js'
                ]);
            }
            // Optional: Google Maps + GoogleMutant plugin if key provided
            if (window.GOOGLE_KEY) {
                sources.push([`https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(window.GOOGLE_KEY)}&libraries=places&v=weekly`]);
                sources.push([
                    'https://unpkg.com/leaflet.gridlayer.googlemutant@0.13.2/dist/Leaflet.GoogleMutant.js',
                    'https://cdn.jsdelivr.net/npm/leaflet.gridlayer.googlemutant@0.13.2/dist/Leaflet.GoogleMutant.min.js'
                ]);
            }
            // Esri Leaflet
            sources.push(['https://unpkg.com/esri-leaflet@3.0.11/dist/esri-leaflet.js']);

            let loadedPlugins = 0;
            const total = sources.length;

            const loadFromList = (urlList, idx, attempt = 0) => {
                const url = urlList[attempt];
                if (!url) {
                    console.warn(`All fallbacks failed for plugin #${idx + 1}`);
                    loadedPlugins++;
                    if (loadedPlugins === total) setTimeout(() => TaxMapping.init(), 100);
                    return;
                }
                const script = document.createElement('script');
                script.src = url;
                script.onload = function() {
                    loadedPlugins++;
                    console.log(`Plugin ${idx + 1} loaded:`, url);
                    if (loadedPlugins === total) setTimeout(() => TaxMapping.init(), 100);
                };
                script.onerror = function() {
                    console.warn(`Failed to load: ${url}. Trying fallback...`);
                    // Try next fallback
                    loadFromList(urlList, idx, attempt + 1);
                };
                document.head.appendChild(script);
            };

            sources.forEach((urlList, i) => loadFromList(urlList, i, 0));

            // Inject a minimal basemap control plugin implementation
            const inlinePlugin = document.createElement('script');
            inlinePlugin.type = 'text/javascript';
            inlinePlugin.text = `
                (function(factory){ if(typeof define==='function' && define.amd){ define(['leaflet'], factory);} else if(typeof module!=='undefined'){ module.exports = factory(require('leaflet')); } else { factory(L); } })(function(L){
                    if(!L) return;
                    L.Control.BasemapControl = L.Control.extend({
                        options: { position: 'bottomleft', layers: [] },
                        initialize: function(opts){ L.setOptions(this, opts || {}); this._idx = 0; },
                        onAdd: function(map){ this._map = map; this._container = L.DomUtil.create('div','leaflet-control basemap-control');
                            L.DomEvent.disableClickPropagation(this._container);
                            this._render(); return this._container; },
                        _render: function(){ const cont=this._container; cont.innerHTML='';
                            const header = L.DomUtil.create('div','bm-header', cont);
                            this._label = L.DomUtil.create('div','bm-label', header); this._label.title='Basemap';
                            const nextBtn = L.DomUtil.create('button','bm-next', header); nextBtn.type='button'; nextBtn.innerHTML='Next';
                            nextBtn.addEventListener('click', ()=> this.next());
                            const prev = L.DomUtil.create('div','bm-preview', cont);
                            // Click preview to switch to the next basemap
                            prev.addEventListener('click', ()=> this.next());
                            this._error = L.DomUtil.create('div','bm-error', prev); this._error.textContent='Error';
                            this._mini = L.map(prev, { attributionControl:false, zoomControl:false, interactive:false, dragging:false, scrollWheelZoom:false, doubleClickZoom:false, boxZoom:false, keyboard:false, tap:false });
                            // Prevent events from bubbling to main map
                            L.DomEvent.disableClickPropagation(prev);
                            // Initial sync once attached to main map
                            if(this._map){
                                const sync = ()=> { try{ const c=this._map.getCenter(); const z=this._map.getZoom(); this._mini.setView(c,z); }catch(e){} };
                                this._map.on('move zoom', sync);
                                setTimeout(sync, 50);
                            }
                            this._applyLayers();
                        },
                        _applyLayers: function(){
                            const list=this.options.layers||[]; if(list.length===0) return;
                            // Ensure index in range
                            this._idx = (this._idx % list.length + list.length) % list.length;
                            // Active layer to main map
                            const active = list[this._idx];
                            if(!active || !active.layer) return;
                            this._setMain(active);
                            // Preview shows next layer
                            const next = list[(this._idx+1)%list.length];
                            this._setPreview(next);
                            this._label.textContent = active.name || 'Basemap';
                        },
                        _setMain: function(entry){
                            // Remove existing base tile layers if tracked
                            if(this._activeMain && this._map.hasLayer(this._activeMain)) this._map.removeLayer(this._activeMain);
                            this._activeMain = entry.layer;
                            try{ this._activeMain.addTo(this._map); this._error.style.display='none';
                                // Notify listeners for sync with external controls; include name when available
                                try{ this._map.fire('baselayerchange', { layer: this._activeMain, name: (this._label && this._label.textContent) || undefined }); }catch(_){ }
                            }
                            catch(e){ this._error.style.display='block'; }
                        },
                        _setPreview: function(entry){
                            if(!this._mini) return;
                            if(this._activePrev && this._mini.hasLayer(this._activePrev)) this._mini.removeLayer(this._activePrev);
                            this._activePrev = entry && entry.layer ? entry.layer : null;
                            if(this._activePrev){ try{ this._activePrev.addTo(this._mini); this._error.style.display='none'; } catch(e){ this._error.style.display='block'; } }
                        },
                        next: function(){ const list=this.options.layers||[]; if(list.length<2) return; this._idx=(this._idx+1)%list.length; this._applyLayers(); },
                        prev: function(){ const list=this.options.layers||[]; if(list.length<2) return; this._idx=(this._idx-1+list.length)%list.length; this._applyLayers(); },
                        setIndex: function(i){ this._idx = i|0; this._applyLayers(); },
                        setLayers: function(layers){ this.options.layers = layers||[]; this._idx=0; this._applyLayers(); }
                    });
                    L.basemapControl = function(options){ return new L.Control.BasemapControl(options); };
                });`;
            document.head.appendChild(inlinePlugin);
        }
    </script>

    <!-- Custom Tax Mapping JavaScript -->
    <script>
        // Floating Dialog Manager (multi-instance)
        const Dialogs = {
            _z: 10000,
            _instances: {},
            open: function(id, title, contentEl) {
                let dlg = this._instances[id];
                if (!dlg) {
                    dlg = this._create(id, title);
                    this._instances[id] = dlg;
                } else {
                    this._setTitle(dlg, title);
                }
                if (contentEl && dlg.body && !dlg.body.contains(contentEl)) {
                    dlg.body.innerHTML = '';
                    dlg.body.appendChild(contentEl);
                    contentEl.style.display = '';
                }
                dlg.root.style.display = 'block';
                this._bringToFront(dlg.root);
                this._restoreState(id, dlg.root);
                return dlg;
            },
            close: function(id) {
                const dlg = this._instances[id];
                if (!dlg) return;
                this._persistState(id, dlg.root);
                dlg.root.style.display = 'none';

            },
            _create: function(id, title) {
                const root = document.createElement('div');
                root.className = 'floating-dialog resizable';
                root.style.left = '80px';
                root.style.top = '80px';
                root.style.width = '420px';
                root.style.display = 'none';
                root.dataset.dlgId = id;

                const header = document.createElement('div');
                header.className = 'floating-dialog-header';
                const titleDiv = document.createElement('div');
                titleDiv.className = 'floating-dialog-title';
                titleDiv.innerHTML = `<i class="fas fa-window-maximize me-1"></i> ${title}`;
                const controls = document.createElement('div');
                controls.className = 'floating-dialog-controls';
                const btnMin = document.createElement('button');
                btnMin.type = 'button';
                btnMin.title = 'Minimize';
                btnMin.innerHTML = '<i class="fas fa-window-minimize"></i>';
                const btnFull = document.createElement('button');
                btnFull.type = 'button';
                btnFull.title = 'Fullscreen';
                btnFull.innerHTML = '<i class="fas fa-up-right-and-down-left-from-center"></i>';
                const btnClose = document.createElement('button');
                btnClose.type = 'button';
                btnClose.title = 'Close';
                btnClose.innerHTML = '<i class="fas fa-times"></i>';
                controls.append(btnMin, btnFull, btnClose);
                header.append(titleDiv, controls);

                const body = document.createElement('div');
                body.className = 'floating-dialog-body';

                const handle = document.createElement('div');
                handle.className = 'resize-handle';

                root.append(header, body, handle);
                document.body.appendChild(root);

                // Dragging
                let dragging = false,
                    sx = 0,
                    sy = 0,
                    sl = 0,
                    st = 0;
                header.onmousedown = (ev) => {
                    if (root.classList.contains('collapsed')) return;
                    ev.preventDefault();
                    // Normalize current position to absolute px before drag to avoid jump
                    const rect = root.getBoundingClientRect();
                    const curLeft = rect.left + window.scrollX;
                    const curTop = rect.top + window.scrollY;
                    root.style.left = curLeft + 'px';
                    root.style.top = curTop + 'px';
                    dragging = true;
                    sx = ev.clientX;
                    sy = ev.clientY;
                    sl = curLeft;
                    st = curTop;
                    document.addEventListener('mousemove', onMove);
                    document.addEventListener('mouseup', onUp);
                    this._bringToFront(root);
                };
                const onMove = (ev) => {
                    if (!dragging) return;
                    root.style.left = Math.max(10, sl + (ev.clientX - sx)) + 'px';
                    root.style.top = Math.max(10, st + (ev.clientY - sy)) + 'px';
                };
                const onUp = () => {
                    dragging = false;
                    document.removeEventListener('mousemove', onMove);
                    document.removeEventListener('mouseup', onUp);
                    this._persistState(id, root);
                };

                // Resizing
                let resizing = false,
                    rw = 0,
                    rh = 0,
                    rsx = 0,
                    rsy = 0;
                handle.onmousedown = (ev) => {
                    resizing = true;
                    rsx = ev.clientX;
                    rsy = ev.clientY;
                    const rect = root.getBoundingClientRect();
                    rw = rect.width;
                    rh = rect.height;
                    document.addEventListener('mousemove', onRMove);
                    document.addEventListener('mouseup', onRUp);
                    ev.preventDefault();
                    this._bringToFront(root);
                };
                const onRMove = (ev) => {
                    if (!resizing) return;
                    const nw = Math.max(280, rw + (ev.clientX - rsx));
                    const nh = Math.max(180, rh + (ev.clientY - rsy));
                    root.style.width = nw + 'px';
                    root.style.height = nh + 'px';
                };
                const onRUp = () => {
                    resizing = false;
                    document.removeEventListener('mousemove', onRMove);
                    document.removeEventListener('mouseup', onRUp);
                    this._persistState(id, root);
                };

                // Controls
                btnClose.onclick = () => this.close(id);
                btnMin.onclick = () => {
                    root.classList.toggle('collapsed');
                    this._persistState(id, root);
                };
                btnFull.onclick = () => {
                    // Toggle a simple fullscreen mode by fixing to the viewport
                    const isFs = root.classList.toggle('fullscreen');
                    if (isFs) {
                        // Save previous position/size
                        root.dataset.prevLeft = root.style.left || '';
                        root.dataset.prevTop = root.style.top || '';
                        root.dataset.prevWidth = root.style.width || '';
                        root.dataset.prevHeight = root.style.height || '';
                        root.dataset.prevPosition = root.style.position || '';
                        root.style.position = 'fixed';
                        root.style.left = '0';
                        root.style.top = '0';
                        root.style.width = '100vw';
                        root.style.height = '100vh';
                        // If content contains resizable views (e.g., Street View), they should observe size changes
                    } else {
                        // Restore
                        root.style.position = root.dataset.prevPosition || '';
                        root.style.left = root.dataset.prevLeft || '';
                        root.style.top = root.dataset.prevTop || '';
                        root.style.width = root.dataset.prevWidth || '';
                        root.style.height = root.dataset.prevHeight || '';
                        // Persist normal state
                        this._persistState(id, root);
                    }
                };
                root.addEventListener('mousedown', () => this._bringToFront(root));

                return {
                    root,
                    header,
                    body
                };
            },
            _bringToFront: function(el) {
                this._z += 1;
                el.style.zIndex = String(this._z);
            },
            _persistState: function(id, el) {
                const rect = el.getBoundingClientRect();
                const s = {
                    left: rect.left + window.scrollX,
                    top: rect.top + window.scrollY,
                    width: rect.width,
                    height: rect.height,
                    collapsed: el.classList.contains('collapsed')
                };
                localStorage.setItem('dlg_' + id, JSON.stringify(s));
            },
            _restoreState: function(id, el) {
                try {
                    const raw = localStorage.getItem('dlg_' + id);
                    if (!raw) return;
                    const s = JSON.parse(raw);
                    if (s.left) el.style.left = s.left + 'px';
                    if (s.top) el.style.top = s.top + 'px';
                    if (s.width) el.style.width = s.width + 'px';
                    if (s.height) el.style.height = s.height + 'px';
                    el.classList.toggle('collapsed', !!s.collapsed);
                } catch (_) {}
            },
            _setTitle: function(dlg, title) {
                if (!dlg) return;
                dlg.header.querySelector('.floating-dialog-title').innerHTML = `<i class=\"fas fa-window-maximize me-1\"></i> ${title}`;
            }
        };

        // Global helper to open tool dialogs by name (e.g., 'layers') or selector (e.g., '#section-layers')
        window.showTool = function(nameOrSelector, title) {
            const sel = (nameOrSelector && nameOrSelector.startsWith('#')) ?
                nameOrSelector :
                `#section-${String(nameOrSelector || '').replace(/^#/, '')}`;
            if (window.TaxMapping && typeof TaxMapping.openToolDialog === 'function') {
                return TaxMapping.openToolDialog(sel, title);
            }
            const sec = document.querySelector(sel);
            if (sec) return Dialogs.open(sel, title || 'Tool', sec);
            console.warn('Tool section not found:', sel);
            return null;
        };

        // Add-Layer Modal Markup
        const addLayerModalHtml = `
                <div class="modal fade" id="addLayerModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-layer-group me-2"></i>Add Custom Layer</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-2">
                                    <label class="form-label">Layer Name</label>
                                    <input type="text" id="newLayerName" class="form-control" placeholder="e.g., Subdivision A" />
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">GeoJSON File (FeatureCollection)</label>
                                    <input type="file" id="newLayerFile" class="form-control" accept=".geojson,.json" />
                                </div>
                                <div class="form-text">Only Polygon/MultiPolygon features are supported.</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="saveNewLayerBtn">Add Layer</button>
                            </div>
                        </div>
                    </div>
                </div>`;
        document.addEventListener('DOMContentLoaded', () => {
            const wrap = document.createElement('div');
            wrap.innerHTML = addLayerModalHtml;
            document.body.appendChild(wrap.firstElementChild);
        });
        // Save-Custom-Layer Modal
        const saveLayerModalHtml = `
                <div class="modal fade" id="saveLayerModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-save me-2"></i>Save Custom Layer</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-2">
                                    <label class="form-label">Layer Name</label>
                                    <input type="text" id="saveLayerName" class="form-control" placeholder="e.g., My Selection" />
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Source</label>
                                    <select id="saveLayerSource" class="form-select">
                                        <option value="selected">Selected Features</option>
                                        <option value="drawings">Current Drawings</option>
                                    </select>
                                </div>
                                <div class="form-text">Selected Features uses your current selections (Selection Mode). Drawings uses shapes you drew but haven’t saved to parcels/boundaries.</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="saveLayerConfirmBtn">Save Layer</button>
                            </div>
                        </div>
                    </div>
                </div>`;
        document.addEventListener('DOMContentLoaded', () => {
            const wrap = document.createElement('div');
            wrap.innerHTML = saveLayerModalHtml;
            document.body.appendChild(wrap.firstElementChild);
        });
        // Parcel Attribute Modal Markup (injected at runtime)
        const parcelFormModalHtml = `
                <div class="modal fade" id="parcelFormModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-draw-polygon me-2"></i>Parcel Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="parcelForm">
                                    <input type="hidden" id="parcelFormMode" value="create" />
                                    <input type="hidden" id="parcelFormId" />
                                    <div class="mb-2">
                                        <label class="form-label">PIN</label>
                                        <input type="text" id="parcelPin" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Owner</label>
                                        <input type="text" id="parcelOwner" class="form-control form-control-sm" />
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label">Type</label>
                                            <select id="parcelType" class="form-select form-select-sm">
                                                <option value="residential">Residential</option>
                                                <option value="commercial">Commercial</option>
                                                <option value="agricultural">Agricultural</option>
                                                <option value="industrial">Industrial</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="row g-2 mt-1">
                                        <div class="col-6">
                                            <label class="form-label">Assessed Value (₱)</label>
                                            <input type="number" id="parcelAssessed" class="form-control form-control-sm" min="0" step="1" />
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Address</label>
                                            <input type="text" id="parcelAddress" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                </form>
                                <div class="small text-muted mt-2" id="parcelGeomHint">Polygon geometry captured from your drawing.</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="parcelFormSaveBtn">Save</button>
                            </div>
                        </div>
                    </div>
                </div>`;
        document.addEventListener('DOMContentLoaded', () => {
            try {
                const wrap = document.createElement('div');
                wrap.innerHTML = parcelFormModalHtml;
                document.body.appendChild(wrap.firstElementChild);
            } catch (_) {}
        });

        // Sidebar/menu behaviors
        document.addEventListener('DOMContentLoaded', () => {
            const panel = document.querySelector('.control-panel');
            const btn = document.getElementById('toggleSidebar');
            if (btn && panel) {
                const saved = localStorage.getItem('sidebar_collapsed');
                if (saved === '1') panel.classList.add('collapsed');
                btn.onclick = () => {
                    panel.classList.toggle('collapsed');
                    localStorage.setItem('sidebar_collapsed', panel.classList.contains('collapsed') ? '1' : '0');
                };
            }
            document.querySelectorAll('.tool-open-btn').forEach(b => {
                b.addEventListener('click', () => {
                    const targetSel = b.getAttribute('data-target');
                    const title = b.getAttribute('data-title') || 'Tool';
                    if (window.TaxMapping && typeof TaxMapping.openToolDialog === 'function') {
                        TaxMapping.openToolDialog(targetSel, title);
                    } else {
                        const sec = document.querySelector(targetSel);
                        if (sec) Dialogs.open(targetSel, title, sec);
                    }

                });
            });
        });
        // Tax Mapping System Configuration
        const TaxMapping = {
            // Configuration
            config: {
                baseUrl: '<?= base_url() ?>',
                apiUrl: '<?= base_url('tax-mapping/') ?>',
                defaultCenter: [13.431197, 123.415946], // Iriga City center (updated)
                defaultZoom: 13,
                maxZoom: 22,
                minZoom: 10,
                // Cap Mapbox GL a bit lower to avoid "data not available" at extreme zoom
                mapboxMaxZoom: 20,
                // Mock mode: skip API calls and use in-browser data + localStorage
                mockMode: true,
                storageKey: 'taxmap_mock_properties_v1',

                // Scale-based visibility (meters across a sample pixel span)
                scaleVisibility: {
                    samplePixels: 100, // measure ground meters across this many screen pixels
                    hideBarangayBelowMeters: 50, // when <= this, hide barangay polygons
                    hideBarangayLabelsBelowMeters: 200, // when <= this, hide barangay name labels
                    hideParcelsAboveMeters: 100 // when >= this, hide parcels
                }
            },
            // Mapbox GL initialization (phase 1)
            initMapbox: function() {
                try {
                    if (!window.USE_MAPBOX_GL) {
                        console.warn('Mapbox GL not enabled; aborting initMapbox');
                        return;
                    }
                    const center = this.config.defaultCenter;
                    const style = (window.MAPBOX_STYLE_URL && window.MAPBOX_STYLE_URL.trim()) || 'mapbox://styles/mapbox/satellite-streets-v12';
                    this._mb = new mapboxgl.Map({
                        container: 'map',
                        style,
                        center: [center[1], center[0]], // lng, lat
                        zoom: this.config.defaultZoom,
                        maxZoom: this.config.mapboxMaxZoom || this.config.maxZoom,
                        pitchWithRotate: false,
                        dragRotate: false
                    });
                    this._mb.addControl(new mapboxgl.NavigationControl({
                        visualizePitch: false
                    }), 'top-right');
                    this._mb.on('load', () => {
                        console.log('Mapbox GL map loaded.');
                        try {
                            // Kick off data loading and initial GL rendering
                            this.loadMapData();
                        } catch (e) {
                            console.warn('Failed to load data in Mapbox mode:', e);
                        }
                    });
                } catch (e) {
                    console.error('Mapbox GL initialization error:', e);
                    // Fallback to Leaflet path if Mapbox fails
                    window.USE_MAPBOX_GL = false;
                    setTimeout(() => {
                        if (typeof L !== 'undefined') {
                            loadLeafletPlugins();
                        } else {
                            loadLeafletFromCDN();
                        }
                    }, 0);
                }
            },
            // Open any hidden control section as a floating dialog
            openToolDialog: function(selector, title) {
                const sec = document.querySelector(selector);
                if (!sec) {
                    try {
                        this.showNotification('Panel not found: ' + selector, 'error');
                    } catch (_) {
                        console.warn('Panel not found', selector);
                    }
                    return null;
                }
                return Dialogs.open(selector, title || 'Tool', sec);
            },
            // Close a dialog opened for a section
            closeToolDialog: function(selector) {
                Dialogs.close(selector);
            },
            // Restore any custom-drawn features
            restoreCustomDrawn: function() {
                try {
                    const b = localStorage.getItem('taxmap_custom_barangays');
                    const s = localStorage.getItem('taxmap_custom_subdivisions');
                    const c = localStorage.getItem('taxmap_custom_city');
                    const l = localStorage.getItem('taxmap_custom_labels');
                    this.customBarangays = b ? JSON.parse(b) : [];
                    this.customSubdivisions = s ? JSON.parse(s) : [];
                    this.customCityBoundary = c ? JSON.parse(c) : null;
                    this.customLabels = l ? JSON.parse(l) : [];
                } catch (_) {}
                this.renderCustomBoundaries();
                this.renderCustomLabels();
            },

            // Boundary/Label forms
            openBoundaryForm: function(kind, coords) {
                const name = prompt(`Enter ${kind === 'barangay' ? 'Barangay' : kind === 'subdivision' ? 'Subdivision' : 'City'} name:`);
                if (!name) return;
                if (kind === 'barangay') {
                    const id = Date.now();
                    this.customBarangays.push({
                        id,
                        name,
                        coords
                    });
                    this.persistCustomDrawn();
                    this.renderCustomBoundaries();
                    this.showNotification('Barangay saved', 'success');
                } else if (kind === 'subdivision') {
                    const id = Date.now();
                    this.customSubdivisions.push({
                        id,
                        name,
                        coords
                    });
                    this.persistCustomDrawn();
                    this.renderCustomBoundaries();
                    this.showNotification('Subdivision saved', 'success');
                } else if (kind === 'city') {
                    this.customCityBoundary = {
                        name,
                        coords
                    };
                    this.persistCustomDrawn();
                    this.renderCustomBoundaries();
                    this.showNotification('City boundary saved', 'success');
                }
            },

            openLabelForm: function() {
                const text = prompt('Label text:');
                if (!text) return;
                const id = Date.now();
                this.customLabels.push({
                    id,
                    text,
                    latlng: this._pendingLabelLatLng
                });
                this._pendingLabelLatLng = null;
                this.persistCustomDrawn();
                this.renderCustomLabels();
                this.showNotification('Label added', 'success');
            },

            // Persistence for custom drawn features
            persistCustomDrawn: function() {
                try {
                    localStorage.setItem('taxmap_custom_barangays', JSON.stringify(this.customBarangays));
                    localStorage.setItem('taxmap_custom_subdivisions', JSON.stringify(this.customSubdivisions));
                    localStorage.setItem('taxmap_custom_city', JSON.stringify(this.customCityBoundary));
                    localStorage.setItem('taxmap_custom_labels', JSON.stringify(this.customLabels));
                } catch (e) {
                    console.warn('Persist custom drawn failed', e);
                }
            },

            // Renderers for custom drawn features
            renderCustomBoundaries: function() {
                // clear custom from groups (kept as separate subgroups)
                (this._customBarangayLayer || (this._customBarangayLayer = L.layerGroup().addTo(this.layers.barangayBoundaries))).clearLayers();
                (this._customSubdivisionLayer || (this._customSubdivisionLayer = L.layerGroup().addTo(this.layers.subdivisionBoundaries))).clearLayers();
                (this._customCityLayer || (this._customCityLayer = L.layerGroup().addTo(this.layers.cityBoundary))).clearLayers();

                this.customBarangays.forEach(b => {
                    const selected = this._selectedIds && this._selectedIds.has(String(b.id));
                    const poly = L.polygon(b.coords, {
                            color: selected ? '#0d6efd' : '#b91c1c',
                            weight: selected ? 3 : 2,
                            fill: true,
                            fillOpacity: 0
                        })
                        .addTo(this._customBarangayLayer);
                    poly.on('mouseover', () => {
                        poly.setStyle({
                            weight: 4,
                            color: '#0d6efd'
                        });
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    poly.on('mouseout', () => {
                        poly.setStyle({
                            weight: selected ? 3 : 2,
                            color: selected ? '#0d6efd' : '#b91c1c'
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });
                    poly.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        if (this._selectMode) {
                            const key = String(b.id);
                            if (this._selectedIds.has(key)) this._selectedIds.delete(key);
                            else this._selectedIds.add(key);
                            this.updateSelectionStyles();
                        }
                    });
                });
                this.customSubdivisions.forEach(s => {
                    const selected = this._selectedIds && this._selectedIds.has(String(s.id));
                    const poly = L.polygon(s.coords, {
                            color: selected ? '#0d6efd' : '#495057',
                            weight: selected ? 3 : 1.5,
                            dashArray: '4,3',
                            fill: true,
                            fillOpacity: 0
                        })
                        .addTo(this._customSubdivisionLayer);
                    poly.on('mouseover', () => {
                        poly.setStyle({
                            weight: 3,
                            color: '#0d6efd'
                        });
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    poly.on('mouseout', () => {
                        poly.setStyle({
                            weight: selected ? 3 : 1.5,
                            color: selected ? '#0d6efd' : '#495057'
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });
                    poly.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        if (this._selectMode) {
                            const key = String(s.id);
                            if (this._selectedIds.has(key)) this._selectedIds.delete(key);
                            else this._selectedIds.add(key);
                            this.updateSelectionStyles();
                        }
                    });
                });
                if (this.customCityBoundary && Array.isArray(this.customCityBoundary.coords)) {
                    const poly = L.polygon(this.customCityBoundary.coords, {
                            color: '#7c3aed',
                            weight: 3,
                            fill: true,
                            fillOpacity: 0
                        })
                        .bindPopup(`<strong>City:</strong> ${this.customCityBoundary.name}`)
                        .addTo(this._customCityLayer);
                    // City boundary not selectable (single boundary), but stop propagation so it doesn't interfere
                    poly.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                    });
                }
            },

            renderCustomLabels: function() {
                if (!this.layers.customStreetLabels) return;
                this.layers.customStreetLabels.clearLayers();
                this.customLabels.forEach(lbl => {
                    const icon = L.divIcon({
                        className: 'custom-street-label',
                        html: `<div style="background: rgba(255,255,255,0.85); border: 1px solid #adb5bd; border-radius: 4px; padding: 2px 6px; font-size: 12px; color:#212529;">${lbl.text}</div>`
                    });
                    L.marker(lbl.latlng, {
                            icon,
                            draggable: true
                        })
                        .on('dragend', (e) => {
                            lbl.latlng = [e.target.getLatLng().lat, e.target.getLatLng().lng];
                            this.persistCustomDrawn();
                        })
                        .addTo(this.layers.customStreetLabels);
                });
            },

            // Map instance and layers
            map: null,

            layers: {
                propertyParcels: null,
                barangayBoundaries: null,
                cityBoundary: null,
                streetLabels: null,
                subdivisionBoundaries: null,
                customOverlays: {},
                customStreetLabels: null
            },

            // Data storage
            propertyData: [],
            currentViewMode: 'property_type',
            customProperties: [], // persisted user-drawn parcels
            customBarangays: [], // persisted user-drawn barangay polygons
            customSubdivisions: [], // persisted user-drawn subdivision polygons
            customCityBoundary: null, // single polygon for custom city boundary
            customLabels: [], // persisted custom street labels
            _pendingDrawCoords: null, // holds coords during create
            _pendingLabelLatLng: null,
            _drawTarget: 'propertyParcels',
            _selectMode: false,
            _selectedIds: new Set(),
            _bufferLayer: null,
            _barangayColorMap: null, // name -> color
            _legendControl: null,
            _layerColorOverrides: {}, // layerKey -> hex color
            _defaultLayerColors: {
                propertyParcels: '#3498db',
                barangayBoundaries: '', // blank means per-barangay colors
                subdivisionBoundaries: '#8e44ad',
                cityBoundary: '#111827'
            },
            // Barangay UX settings
            _brgySettings: {
                showDetails: false,
                isolation: false
            },
            _brgyNameByLayerId: new Map(), // layer._leaflet_id -> name
            _brgyLayerByName: new Map(), // name -> L.Layer
            _brgyLabelsLayer: null, // LayerGroup for name labels
            _excludedBarangaySignatures: new Set(), // persisted identifiers for hidden barangays
            _brgyNameCache: {}, // centerKey -> name from Google
            _geocodeQueue: [],
            _geocodeWaiters: {}, // centerKey -> [callbacks]
            _geocodeBusy: false,
            _geocoder: null,

            // Initialize the mapping system
            init: function() {
                this.showLoading(true);
                this.initIconPaths();
                this.initMap();
                this.initControls();

                this.initDrawingTools();
                this.initImportHandler();
                this.restoreExcludedBarangays();
                this.restoreBarangayNameCache();
                this.loadMapData();
                console.log('Tax Mapping System initialized successfully');
            },
            // Build a stable-ish signature for a polygon to support exclusion persistence
            _signatureForLayer: function(layer) {
                try {
                    const b = layer.getBounds && layer.getBounds();
                    if (!b || !b.isValid()) return null;
                    const sw = b.getSouthWest();
                    const ne = b.getNorthEast();
                    const clat = ((sw.lat + ne.lat) / 2).toFixed(4);
                    const clng = ((sw.lng + ne.lng) / 2).toFixed(4);
                    const dh = (ne.lat - sw.lat).toFixed(4);
                    const dw = (ne.lng - sw.lng).toFixed(4);
                    return `${clat},${clng}|${dh}x${dw}`;
                } catch (_) {
                    return null;
                }
            },
            excludeBarangayLayer: function(layer) {
                try {
                    const sig = this._signatureForLayer(layer);
                    if (sig) this._excludedBarangaySignatures.add(sig);
                    try {
                        this.persistExcludedBarangays();
                    } catch (_) {}
                    try {
                        this.layers.barangayBoundaries.removeLayer(layer);
                    } catch (_) {}
                    try {
                        if (layer.closePopup) layer.closePopup();
                    } catch (_) {}
                    // Refresh UI bits that depend on visible barangays
                    try {
                        this.buildBarangayToggleChips();
                    } catch (_) {}
                    try {
                        this.updateBarangayNameLabels();
                    } catch (_) {}
                } catch (_) {}
            },
            persistExcludedBarangays: function() {
                try {
                    localStorage.setItem('taxmap_excluded_brgy', JSON.stringify(Array.from(this._excludedBarangaySignatures)));
                } catch (_) {}
            },
            restoreExcludedBarangays: function() {
                try {
                    const raw = localStorage.getItem('taxmap_excluded_brgy');
                    if (raw) {
                        const arr = JSON.parse(raw);
                        this._excludedBarangaySignatures = new Set(Array.isArray(arr) ? arr : []);
                    }
                } catch (_) {}
            },

            // Set up icon paths for local Leaflet
            initIconPaths: function() {
                L.Icon.Default.mergeOptions({
                    iconRetinaUrl: this.config.baseUrl + 'public/asset/leaflet/dist/images/marker-icon-2x.png',
                    iconUrl: this.config.baseUrl + 'public/asset/leaflet/dist/images/marker-icon.png',
                    shadowUrl: this.config.baseUrl + 'public/asset/leaflet/dist/images/marker-shadow.png',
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
                    preferCanvas: true,
                    zoomSnap: 0,
                    zoomControl: true,
                    attributionControl: true
                });

                // Add base layers
                this.addBaseLayers();

                // Initialize layer groups
                this.initLayerGroups();
                // Add overlays to the layers control
                this.addOverlaysToLayerControl();
                // Restore overlay visibility preferences
                this.restoreOverlayVisibility();

                // Restore barangay settings
                this.restoreBarangaySettings();

                // Add map controls
                this.addMapControls();

                // Add map legend
                this.addMapLegend();

                // Apply initial scale-based visibility
                this.applyScaleVisibility();

                // Add event listeners
                this.addMapEvents();
            },

            // Add base tile layers
            addBaseLayers: function() {
                // High-zoom basemaps. Some sources cut out at z19; use maxNativeZoom to allow overscaling to z22.
                const baseLayers = {};

                // Esri World Imagery (typical native up to z19)
                baseLayers.Satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 19
                });

                // OpenStreetMap Standard
                baseLayers.Streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 19
                });

                // CARTO Voyager (good labels; overscales)
                baseLayers.Voyager = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                    attribution: '© OpenStreetMap contributors, © CARTO',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 20
                });

                // OpenTopoMap
                baseLayers.OpenTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                    attribution: 'Map data: © OpenStreetMap, SRTM | Map style: © OpenTopoMap (CC-BY-SA)',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 17
                });

                // Stamen Toner Lite (if available via tiles.stadiamaps.com)
                baseLayers['Light Gray Canvas'] = L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth/{z}/{x}/{y}{r}.png', {
                    attribution: '© OpenMapTiles © OpenStreetMap contributors',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 20
                });

                // Optional: Mapbox Satellite if token defined in window.MAPBOX_TOKEN
                if (window.MAPBOX_TOKEN) {
                    baseLayers['Mapbox Satellite'] = L.tileLayer(
                        'https://api.mapbox.com/styles/v1/mapbox/satellite-v9/tiles/{z}/{x}/{y}?access_token=' + window.MAPBOX_TOKEN, {
                            attribution: '© Mapbox © OpenStreetMap',
                            tileSize: 512,
                            zoomOffset: -1,
                            maxZoom: this.config.maxZoom,
                            maxNativeZoom: 20
                        }
                    );
                }

                // Optional: Bing Aerial if key defined (plugin loaded above)
                if (window.BING_KEY && L.bingLayer) {
                    baseLayers['Bing Aerial'] = L.bingLayer(window.BING_KEY, {
                        type: 'Aerial',
                        maxZoom: this.config.maxZoom
                    });
                }

                // Esri basemaps (no API key required)
                baseLayers['Dark Gray Canvas'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 19
                });
                baseLayers['Light Gray Canvas (Esri)'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 19
                });
                baseLayers['National Geographic'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 16
                });
                baseLayers['Terrain'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Terrain_Base/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 13
                });
                baseLayers['Oceans'] = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri',
                    maxZoom: this.config.maxZoom,
                    maxNativeZoom: 13
                });

                // Google Map Tiles API (2D) integration when session token is available
                try {
                    if (window.GOOGLE_TILES && window.GOOGLE_TILES.session && window.GOOGLE_TILES.url && window.GOOGLE_TILES.mapType) {
                        const s = window.GOOGLE_TILES;
                        // URL template from session: `${tileUrl}/{z}/{x}/{y}` plus required query params key & session
                        const tUrl = s.url.replace(/\/$/, '') + '/{z}/{x}/{y}';
                        const at = 'Map data © Google';
                        const g2d = L.tileLayer(tUrl + `?session=${encodeURIComponent(s.session)}&key=${encodeURIComponent(window.GOOGLE_KEY)}&orientation=0&language=en-US`, {
                            attribution: at,
                            maxZoom: Math.min(this.config.maxZoom, 22),
                            maxNativeZoom: 22,
                            tileSize: 256
                        });
                        const keyName = `Google ${s.mapType.charAt(0).toUpperCase() + s.mapType.slice(1)}`;
                        baseLayers[keyName] = g2d;
                    }
                } catch (e) {
                    console.warn('Google 2D Tiles init failed:', e);
                }

                // Fallback: Google basemaps (via GoogleMutant) if Google API is loaded
                try {
                    if (window.google && L.gridLayer && L.gridLayer.googleMutant) {
                        baseLayers['Google Roadmap'] = baseLayers['Google Roadmap'] || L.gridLayer.googleMutant({
                            type: 'roadmap',
                            maxZoom: this.config.maxZoom
                        });
                        baseLayers['Google Satellite'] = baseLayers['Google Satellite'] || L.gridLayer.googleMutant({
                            type: 'satellite',
                            maxZoom: this.config.maxZoom
                        });
                        baseLayers['Google Hybrid'] = baseLayers['Google Hybrid'] || L.gridLayer.googleMutant({
                            type: 'hybrid',
                            maxZoom: this.config.maxZoom
                        });
                        baseLayers['Google Terrain'] = baseLayers['Google Terrain'] || L.gridLayer.googleMutant({
                            type: 'terrain',
                            maxZoom: this.config.maxZoom
                        });
                    }
                } catch (e) {
                    console.warn('Google basemap init failed:', e);
                }

                // Set default layer
                this._baseTileLayers = baseLayers; // store for layers control/reference
                let preferred = (window.DEFAULT_BASEMAP && baseLayers[window.DEFAULT_BASEMAP]) ? window.DEFAULT_BASEMAP : null;
                if (!preferred) {
                    // Prefer Google Tiles API layer if present
                    const g2dKey = Object.keys(baseLayers).find(k => k.startsWith('Google ') && !/Mutant/i.test(k));
                    if (g2dKey) preferred = g2dKey;
                    else if (baseLayers['Google Hybrid']) preferred = 'Google Hybrid';
                    else if (baseLayers['Mapbox Satellite']) preferred = 'Mapbox Satellite';
                    else preferred = 'Satellite';
                }
                baseLayers[preferred].addTo(this.map);
                this._activeBaseKey = preferred;

                // Do not add the default Leaflet Layers control. We manage layers via sidebar controls.
                this._layerControl = null;
            },

            // Initialize basemap comparison UI options


            makeBasemapForYear: function(year) {
                const cfg = this.config.tilesByYear[year];
                if (!cfg) return L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap'
                });

                // Support Esri Leaflet sources when available (no WebGL2 required)
                // cfg.type can be 'arcgis-tiled' for REST MapServer tile endpoints, or 'arcgis-item' for portal items
                try {
                    if (typeof L !== 'undefined' && L.esri && cfg.type) {
                        if (cfg.type === 'arcgis-tiled' && cfg.url) {
                            return L.esri.tiledMapLayer({
                                url: cfg.url,
                                attribution: cfg.attribution || '',
                                maxZoom: this.config.maxZoom
                            });
                        }
                        if (cfg.type === 'arcgis-item' && cfg.itemId) {
                            // Esri Leaflet supports creating layers from portal items
                            return L.esri.tiledMapLayer({
                                portalItem: {
                                    id: cfg.itemId
                                },
                                attribution: cfg.attribution || '',
                                maxZoom: this.config.maxZoom
                            });
                        }
                    }
                } catch (_) {
                    /* fall through to XYZ */
                }

                // WMS fallback (OGC), works without WebGL
                try {
                    if (cfg.type === 'wms' && cfg.url && cfg.layers) {
                        return L.tileLayer.wms(cfg.url, {
                            layers: cfg.layers,
                            format: cfg.format || 'image/png',
                            transparent: !!cfg.transparent,
                            attribution: cfg.attribution || ''
                        });
                    }
                } catch (_) {
                    /* continue */
                }

                // Default XYZ template
                return L.tileLayer(cfg.url, {
                    attribution: cfg.attribution || ''
                });
            },



            // Initialize layer groups
            initLayerGroups: function() {
                this.layers.propertyParcels = L.layerGroup().addTo(this.map);
                this.layers.barangayBoundaries = L.layerGroup().addTo(this.map);
                this.layers.cityBoundary = L.layerGroup().addTo(this.map);
                this.layers.streetLabels = L.layerGroup();
                this.layers.subdivisionBoundaries = L.layerGroup();
                this.layers.customStreetLabels = L.layerGroup();
                this._bufferLayer = L.layerGroup().addTo(this.map);
                // freehand sketches live here
                this._sketchLayer = L.featureGroup().addTo(this.map);
            },

            // Add overlay layers to the standard Leaflet Layers control
            addOverlaysToLayerControl: function() {
                if (!this._layerControl) return;
                const overlays = {
                    'Parcels': this.layers.propertyParcels,
                    'Barangays': this.layers.barangayBoundaries,
                    'Subdivisions': this.layers.subdivisionBoundaries,
                    'City Boundary': this.layers.cityBoundary,
                    'Street Labels': this.layers.streetLabels
                };
                Object.keys(overlays).forEach(name => {
                    const layer = overlays[name];
                    if (layer) {
                        try {
                            this._layerControl.addOverlay(layer, name);
                        } catch (_) {}
                    }
                });
            },

            // Update core layer button state
            setLayerButtonActive: function(key, on) {
                const btn = document.querySelector(`#coreLayerButtons .layer-btn[data-layer="${key}"]`);
                if (!btn) return;
                btn.classList.toggle('active', !!on);
                btn.classList.toggle('btn-outline-secondary', !on);
                btn.classList.toggle('btn-secondary', !!on);
            },

            // Persist overlay visibility in localStorage
            saveOverlayVisibility: function() {
                try {
                    const s = {};
                    ['propertyParcels', 'barangayBoundaries', 'subdivisionBoundaries', 'cityBoundary', 'streetLabels'].forEach(k => {
                        if (this.layers[k]) s[k] = this.map.hasLayer(this.layers[k]);
                    });
                    if (this.layers.customOverlays) {
                        Object.entries(this.layers.customOverlays).forEach(([id, layer]) => {
                            s[`custom:${id}`] = this.map.hasLayer(layer);
                        });
                    }
                    localStorage.setItem('taxmap_overlay_visibility', JSON.stringify(s));
                } catch (_) {}
            },

            // Restore overlay visibility from localStorage
            restoreOverlayVisibility: function() {
                try {
                    const raw = localStorage.getItem('taxmap_overlay_visibility');
                    if (!raw) return;
                    const s = JSON.parse(raw);
                    if (!s) return;
                    ['propertyParcels', 'barangayBoundaries', 'subdivisionBoundaries', 'cityBoundary', 'streetLabels'].forEach(k => {
                        if (typeof s[k] === 'boolean') this.toggleLayer(k, s[k]);
                        this.setLayerButtonActive(k, this.layers[k] ? this.map.hasLayer(this.layers[k]) : false);
                    });
                    if (this.layers.customOverlays) {
                        Object.entries(this.layers.customOverlays).forEach(([id, layer]) => {
                            const key = `custom:${id}`;
                            if (typeof s[key] === 'boolean') {
                                if (s[key]) this.map.addLayer(layer);
                                else this.map.removeLayer(layer);
                            }
                        });
                    }
                } catch (_) {}
            },

            // Add map controls
            addMapControls: function() {
                // Scale control (move to bottom-right so it doesn't get covered by the Google logo)
                L.control.scale({
                    position: 'bottomright',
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

                // Basemap gallery launcher
                const bmBtn = L.control({
                    position: 'topright'
                });
                bmBtn.onAdd = () => {
                    const div = L.DomUtil.create('div', 'leaflet-control leaflet-bar');
                    const a = L.DomUtil.create('a', '', div);
                    a.href = '#';
                    a.title = 'Basemaps';
                    a.innerHTML = '<i class="fas fa-layer-group"></i>';
                    a.style.width = '34px';
                    a.style.height = '34px';
                    a.style.display = 'grid';
                    a.style.placeItems = 'center';
                    L.DomEvent.on(a, 'click', L.DomEvent.stop).on(a, 'click', () => this.toggleBasemapGallery());
                    return div;
                };
                bmBtn.addTo(this.map);
            },

            // Toggle basemap gallery panel
            toggleBasemapGallery: function() {
                if (!this._bmPanel) this._createBasemapGallery();
                const el = this._bmPanel;
                el.style.display = (el.style.display === 'none' || !el.style.display) ? 'block' : 'none';
            },

            _createBasemapGallery: function() {
                const el = document.createElement('div');
                el.className = 'bm-gallery-panel';
                el.innerHTML = `
                    <div class="bm-gallery-header">
                        <div class="tabs">
                            <button class="tab active" data-tab="basemaps">Basemaps</button>
                        </div>
                        <div class="bm-header-actions" style="margin-left:auto; display:flex; align-items:center; gap:12px;">
                            <label class="small" style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                                <input type="checkbox" id="bmToggleLabels" /> Labels
                            </label>
                            <label class="small" style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                                <input type="checkbox" id="bmToggle3D" /> 3D
                            </label>
                        </div>
                        <button class="close">×</button>
                    </div>
                    <div class="bm-gallery-content" data-tab="basemaps">
                        <div class="bm-search">
                            <input id="placesSearch" type="text" placeholder="Search address (Google Places)" />
                        </div>
                        <div class="bm-grid" id="bmGrid"></div>
                    </div>
                `;
                document.body.appendChild(el);
                el.querySelector('.close').addEventListener('click', () => el.style.display = 'none');
                this._bmPanel = el;

                // Wire labels toggle
                const lblCb = el.querySelector('#bmToggleLabels');
                if (lblCb) {
                    // Initialize based on current overlay state (street labels or custom labels)
                    try {
                        const on = !!(this.layers && ((this.layers.streetLabels && this.map.hasLayer(this.layers.streetLabels)) || (this.layers.customStreetLabels && this.map.hasLayer(this.layers.customStreetLabels))));
                        lblCb.checked = on;
                    } catch (_) {}
                    lblCb.addEventListener('change', (e) => this._toggleGlobalLabels(!!e.target.checked));
                }
                // Wire 3D toggle
                const cb3d = el.querySelector('#bmToggle3D');
                if (cb3d) {
                    try {
                        cb3d.checked = (localStorage.getItem('use_mapbox_gl') === '1');
                    } catch (_) {}
                    // Disable if not supported or missing token
                    if (!window.MAPBOX_SUPPORTED || !window.MAPBOX_TOKEN) {
                        cb3d.disabled = true;
                        cb3d.title = '3D requires Mapbox GL support and token';
                    }
                    cb3d.addEventListener('change', (e) => this._toggle3D(!!e.target.checked));
                }

                // Build items from _baseTileLayers
                const grid = el.querySelector('#bmGrid');
                const entries = [];
                if (this._baseTileLayers) {
                    Object.keys(this._baseTileLayers).forEach(name => {
                        const thumb = this._thumbnailFor(name);
                        entries.push({
                            name,
                            layer: this._baseTileLayers[name],
                            thumb
                        });
                    });
                }
                entries.forEach(({
                    name,
                    thumb
                }) => {
                    const card = document.createElement('button');
                    card.type = 'button';
                    card.className = 'bm-card';
                    card.innerHTML = `<div class="bm-thumb" style="background-image:url('${thumb}')"></div><div class="bm-title">${name}</div>`;
                    card.addEventListener('click', () => this._switchBasemap(name));
                    grid.appendChild(card);
                });

                // Initialize Google Places Autocomplete if available
                try {
                    if (window.google && google.maps && google.maps.places) {
                        const input = el.querySelector('#placesSearch');
                        if (input) {
                            const ac = new google.maps.places.Autocomplete(input, {
                                fields: ['geometry', 'name', 'formatted_address'],
                                componentRestrictions: {
                                    country: ['ph']
                                }
                            });
                            ac.addListener('place_changed', () => {
                                const place = ac.getPlace();
                                if (place && place.geometry && place.geometry.location) {
                                    const lat = place.geometry.location.lat();
                                    const lng = place.geometry.location.lng();
                                    this.map.setView([lat, lng], Math.max(this.config.defaultZoom, 17));
                                }
                            });
                        }
                    }
                } catch (e) {
                    console.warn('Places init failed:', e);
                }
            },

            _thumbnailFor: function(name) {
                // Provide static sample thumbnails per layer name
                const samples = {
                    'Satellite': 'https://tiles.stadiamaps.com/tiles/alidade_smooth/{z}/{x}/{y}.jpg?sample=10',
                    'Streets': 'https://tile.openstreetmap.org/6/33/22.png',
                    'Voyager': 'https://a.basemaps.cartocdn.com/rastertiles/voyager/6/33/22.png',
                    'OpenTopoMap': 'https://a.tile.opentopomap.org/6/33/22.png',
                    'Light Gray Canvas': 'https://tiles.stadiamaps.com/tiles/alidade_smooth/6/33/22.png',
                    'Light Gray Canvas (Esri)': 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/6/22/33',
                    'Dark Gray Canvas': 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/6/22/33',
                    'National Geographic': 'https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/6/22/33',
                    'Terrain': 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Terrain_Base/MapServer/tile/6/22/33',
                    'Oceans': 'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/6/22/33',
                    // Google previews approximate the look using public sample tiles
                    'Google Roadmap': 'https://tile.openstreetmap.org/6/33/22.png',
                    'Google Satellite': 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/6/22/33',
                    'Google Hybrid': 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/6/22/33',
                    'Google Terrain': 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Terrain_Base/MapServer/tile/6/22/33'
                };
                return samples[name] || 'https://tile.openstreetmap.org/6/33/22.png';
            },

            _switchBasemap: function(name) {
                if (!this._baseTileLayers || !this._baseTileLayers[name]) return;
                Object.values(this._baseTileLayers).forEach(layer => {
                    if (this.map.hasLayer(layer)) this.map.removeLayer(layer);
                });
                this._baseTileLayers[name].addTo(this.map);
                this._activeBaseKey = name;
                try {
                    this.map.fire('baselayerchange', {
                        layer: this._baseTileLayers[name],
                        name
                    });
                } catch (_) {}
                if (this._bmPanel) this._bmPanel.style.display = 'none';
            },



            _toggleGlobalLabels: function(enable) {
                // Toggle built-in street labels and custom labels overlays
                try {
                    if (this.layers.streetLabels) {
                        if (enable && !this.map.hasLayer(this.layers.streetLabels)) this.map.addLayer(this.layers.streetLabels);
                        if (!enable && this.map.hasLayer(this.layers.streetLabels)) this.map.removeLayer(this.layers.streetLabels);
                    }
                } catch (_) {}
                try {
                    if (this.layers.customStreetLabels) {
                        if (enable && !this.map.hasLayer(this.layers.customStreetLabels)) this.map.addLayer(this.layers.customStreetLabels);
                        if (!enable && this.map.hasLayer(this.layers.customStreetLabels)) this.map.removeLayer(this.layers.customStreetLabels);
                    }
                } catch (_) {}
                this.saveOverlayVisibility();
            },

            _toggle3D: function(enable) {
                // Persist preference
                try {
                    localStorage.setItem('use_mapbox_gl', enable ? '1' : '0');
                } catch (_) {}
                if (!enable) {
                    // If currently in GL (future extension), reload to Leaflet
                    if (window.USE_MAPBOX_GL) {
                        window.location.reload();
                        return;
                    }
                    this.showNotification('3D disabled', 'info');
                    return;
                }
                if (!window.MAPBOX_SUPPORTED || !window.MAPBOX_TOKEN) {
                    this.showNotification('3D requires Mapbox GL support and token', 'error');
                    return;
                }
                // Reload page to initialize Mapbox GL path (keeps code simple and stable)
                window.location.reload();
            },

            // ... existing methods continue ...

            // Initialize drawing/editing tools (Leaflet.Geoman)
            initDrawingTools: function() {
                if (!this.map || !this.map.pm) return;
                this.map.pm.addControls({
                    position: 'topleft',
                    drawMarker: false,
                    drawCircleMarker: false,
                    drawCircle: false,
                    drawRectangle: false,
                    drawPolyline: false,
                    drawPolygon: true,
                    editMode: true,
                    dragMode: false,
                    cutPolygon: true,
                    removalMode: true,
                    rotateMode: false
                });

                // Create new feature based on draw target
                this.map.on('pm:create', (e) => {
                    try {
                        if (e.layer && e.layer.getLatLngs) {
                            const coords = this.latLngsToArray(e.layer.getLatLngs());
                            if (this.selfIntersects(coords)) {
                                this.showNotification('Polygon self-intersects. Please draw a valid polygon.', 'error');
                                e.layer.remove();
                                return;
                            }
                            e.layer.remove();
                            switch (this._drawTarget) {
                                case 'propertyParcels':
                                    this._pendingDrawCoords = coords;
                                    this.openParcelForm({
                                        mode: 'create'
                                    });
                                    break;
                                case 'barangayBoundaries':
                                    this.openBoundaryForm('barangay', coords);
                                    break;
                                case 'subdivisionBoundaries':
                                    this.openBoundaryForm('subdivision', coords);
                                    break;
                                case 'cityBoundary':
                                    this.openBoundaryForm('city', coords);
                                    break;
                                default:
                                    this.showNotification('Unsupported drawing target.', 'error');
                            }
                        }
                    } catch (err) {
                        console.error(err);
                    }
                });

                // Map click for placing labels
                this.map.on('click', (e) => {
                    if (this._placingLabel && this._drawTarget === 'customStreetLabels') {
                        this._pendingLabelLatLng = [e.latlng.lat, e.latlng.lng];
                        this._placingLabel = false;
                        this.openLabelForm();
                    }
                });
            },

            // Handle GeoJSON import
            initImportHandler: function() {
                const btn = document.getElementById('importGeoJSONBtn');
                const input = document.getElementById('importGeoJSONInput');
                if (!btn || !input) return;
                btn.addEventListener('click', () => input.click());
                input.addEventListener('change', async (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    try {
                        const text = await file.text();
                        const geo = JSON.parse(text);
                        const feats = Array.isArray(geo.features) ? geo.features : [];
                        let imported = 0;
                        feats.forEach(f => {
                            if (!f || !f.geometry || f.geometry.type !== 'Polygon') return;
                            const coords = (f.geometry.coordinates && f.geometry.coordinates[0]) ? f.geometry.coordinates[0].map(c => [c[1], c[0]]) : null;
                            if (!coords || this.selfIntersects(coords)) return;
                            const props = f.properties || {};
                            const obj = {
                                id: this.nextCustomId(),
                                pin: props.pin || ('PIN-' + Date.now()),
                                owner: props.owner || 'Owner',
                                address: props.address || '',
                                propertyType: (props.property_type || 'residential').toLowerCase(),
                                assessedValue: parseInt(props.assessed_value || '0', 10) || 0,
                                paymentStatus: (props.payment_status || 'current').toLowerCase(),
                                coordinates: coords,
                                source: 'custom'
                            };
                            this.customProperties.push(obj);
                            imported++;
                        });
                        if (imported > 0) {
                            this.saveCustomToStorage();
                            this.mergeAndRender();
                            this.showNotification(`Imported ${imported} parcels`, 'success');
                        } else {
                            this.showNotification('No valid Polygon features found', 'error');
                        }
                    } catch (err) {
                        console.error(err);
                        this.showNotification('Failed to import GeoJSON', 'error');
                    } finally {
                        e.target.value = '';
                    }
                });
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
                    this.applyScaleVisibility();
                });

                // Map move event
                this.map.on('moveend', () => {
                    this.updateVisibleStats();
                    this.applyScaleVisibility();
                });

                // Track active base layer
                this.map.on('baselayerchange', (e) => {
                    try {
                        // e.name is the name as shown in the layer control
                        this._activeBaseKey = e.name || this._activeBaseKey;
                    } catch (_) {}
                });

                // Sync overlay toggles with UI and save state
                const syncOverlay = (layer, on) => {
                    const pairs = [
                        ['propertyParcels', this.layers.propertyParcels],
                        ['barangayBoundaries', this.layers.barangayBoundaries],
                        ['subdivisionBoundaries', this.layers.subdivisionBoundaries],
                        ['cityBoundary', this.layers.cityBoundary],
                        ['streetLabels', this.layers.streetLabels]
                    ];
                    for (const [key, grp] of pairs) {
                        if (grp === layer) {
                            this.setLayerButtonActive(key, on);
                            break;
                        }
                    }
                    this.saveOverlayVisibility();
                };
                this.map.on('overlayadd', (e) => syncOverlay(e.layer, true));
                this.map.on('overlayremove', (e) => syncOverlay(e.layer, false));

                // Live coordinate readout disabled to avoid covering scale; toggle on with Ctrl+Alt+C if needed
                (function(self) {
                    const readout = document.getElementById('coordReadout');
                    const latSpan = document.getElementById('coordLat');
                    const lngSpan = document.getElementById('coordLng');
                    const scaleSpan = document.getElementById('coordScale');
                    if (!readout || !latSpan || !lngSpan || !scaleSpan) return;
                    let enabled = false;
                    const update = (e) => {
                        if (!enabled) return;
                        const c = e && e.latlng ? e.latlng : self.map.getCenter();
                        latSpan.textContent = (c.lat).toFixed(5);
                        lngSpan.textContent = (c.lng).toFixed(5);
                        const meters = self.getMetersAcrossPixels((self.config.scaleVisibility && self.config.scaleVisibility.samplePixels) || 100);
                        scaleSpan.textContent = isFinite(meters) ? Math.round(meters) : '∞';
                    };
                    self.map.on('mousemove', update);
                    self.map.on('move zoom', () => update());
                    document.addEventListener('keydown', (ev) => {
                        if (ev.ctrlKey && ev.altKey && (ev.key === 'c' || ev.key === 'C')) {
                            enabled = !enabled;
                            readout.style.display = enabled ? 'block' : 'none';
                            update();
                        }
                    });
                })(this);

                // Basemap buttons removed: handled by standalone basemap gallery
            },

            // Initialize control panel events
            initControls: function() {
                // Core layer buttons
                const setBtnActive = (btn, on) => {
                    if (!btn) return;
                    btn.classList.toggle('active', !!on);
                    btn.classList.toggle('btn-outline-secondary', !on);
                    btn.classList.toggle('btn-secondary', !!on);
                };
                const coreButtons = document.querySelectorAll('#coreLayerButtons .layer-btn');
                coreButtons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const key = btn.getAttribute('data-layer');
                        const on = !btn.classList.contains('active');
                        this.toggleLayer(key, on);
                        if (key === 'streetLabels' && on) this.updateParcelLabels();
                        setBtnActive(btn, on);
                        this.saveOverlayVisibility();
                    });
                });
                // Focus buttons: zoom to layer extent
                document.querySelectorAll('#coreLayerButtons .layer-focus-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const key = btn.getAttribute('data-layer');
                        this.zoomToLayer(key);
                    });
                });
                // Solo buttons: hide others, show this
                document.querySelectorAll('#coreLayerButtons .layer-solo-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const key = btn.getAttribute('data-layer');
                        this.soloLayer(key);
                        // Update button states
                        document.querySelectorAll('#coreLayerButtons .layer-btn').forEach(b => setBtnActive(b, b.getAttribute('data-layer') === key));
                    });
                });
                // Show/Hide all core layers
                const showAllBtn = document.getElementById('btnShowAllLayers');
                const hideAllBtn = document.getElementById('btnHideAllLayers');
                if (showAllBtn) showAllBtn.onclick = () => {
                    ['propertyParcels', 'barangayBoundaries', 'subdivisionBoundaries', 'cityBoundary', 'streetLabels', 'customStreetLabels'].forEach(k => this.toggleLayer(k, true));
                    document.querySelectorAll('#coreLayerButtons .layer-btn').forEach(b => setBtnActive(b, true));
                    this.updateParcelLabels();
                    this.saveOverlayVisibility();
                };
                if (hideAllBtn) hideAllBtn.onclick = () => {
                    ['propertyParcels', 'barangayBoundaries', 'subdivisionBoundaries', 'cityBoundary', 'streetLabels', 'customStreetLabels'].forEach(k => this.toggleLayer(k, false));
                    document.querySelectorAll('#coreLayerButtons .layer-btn').forEach(b => setBtnActive(b, false));
                    this.saveOverlayVisibility();
                };

                // Street View control (Google)
                try {
                    const StreetViewCtrl = L.Control.extend({
                        options: {
                            position: 'topright'
                        },
                        onAdd: (map) => {
                            const c = L.DomUtil.create('div', 'leaflet-bar');
                            const b = L.DomUtil.create('a', '', c);
                            b.href = '#';
                            b.title = 'Street View';
                            b.textContent = 'SV';
                            L.DomEvent.on(b, 'click', L.DomEvent.stop).on(b, 'click', () => this.toggleStreetView());
                            return c;
                        }
                    });
                    this.map.addControl(new StreetViewCtrl());
                } catch (e) {
                    console.warn('StreetView control add failed:', e);
                }

                // Add new custom layer
                const addBtn = document.getElementById('addLayerBtn');
                if (addBtn) {
                    addBtn.addEventListener('click', () => {
                        const modal = new bootstrap.Modal(document.getElementById('addLayerModal'));
                        modal.show();
                    });
                }

                const saveNewLayerBtn = document.getElementById('saveNewLayerBtn');
                if (saveNewLayerBtn) {
                    saveNewLayerBtn.addEventListener('click', async () => {
                        const nameInput = document.getElementById('newLayerName');
                        const fileInput = document.getElementById('newLayerFile');
                        const name = (nameInput.value || '').trim();
                        const file = fileInput.files && fileInput.files[0];
                        if (!name) return this.showNotification('Layer name required', 'error');
                        if (!file) return this.showNotification('Select a GeoJSON file', 'error');
                        try {
                            const text = await file.text();
                            const geo = JSON.parse(text);
                            const layerId = this.slugify(name);
                            const layer = this.renderCustomGeoJSON(geo, {
                                name
                            });
                            this.layers.customOverlays[layerId] = layer;
                            this.map.addLayer(layer);
                            this.persistCustomLayers();
                            this.addCustomLayerChip(layerId, name, true);
                            try {
                                if (this._layerControl) this._layerControl.addOverlay(layer, name);
                            } catch (_) {}
                            this.saveOverlayVisibility();
                            bootstrap.Modal.getInstance(document.getElementById('addLayerModal')).hide();
                            nameInput.value = '';
                            fileInput.value = '';
                            this.showNotification('Layer added', 'success');
                        } catch (err) {
                            console.error(err);
                            this.showNotification('Invalid GeoJSON', 'error');
                        }
                    });
                }

                // Save current drawings/selected as a custom layer
                const saveBtn = document.getElementById('saveCustomLayerBtn');
                if (saveBtn) {
                    saveBtn.addEventListener('click', () => {
                        const modal = new bootstrap.Modal(document.getElementById('saveLayerModal'));
                        const nameEl = document.getElementById('saveLayerName');
                        if (nameEl) nameEl.value = '';
                        modal.show();
                    });
                }
                const saveConfirm = document.getElementById('saveLayerConfirmBtn');
                if (saveConfirm) {
                    saveConfirm.addEventListener('click', () => {
                        const name = (document.getElementById('saveLayerName')?.value || '').trim();
                        const source = document.getElementById('saveLayerSource')?.value || 'selected';
                        if (!name) return this.showNotification('Layer name is required.', 'error');
                        const geo = this.buildGeoJSONFrom(source);
                        if (!geo || !geo.features || geo.features.length === 0) {
                            this.showNotification('No geometry found to save.', 'error');
                            return;
                        }
                        const id = this.slugify(name);
                        const layer = this.renderCustomGeoJSON(geo, {
                            name
                        });
                        this.layers.customOverlays[id] = layer;
                        this.map.addLayer(layer);
                        this.persistCustomLayers();
                        this.addCustomLayerChip(id, name, true);
                        try {
                            if (this._layerControl) this._layerControl.addOverlay(layer, name);
                        } catch (_) {}
                        this.saveOverlayVisibility();
                        bootstrap.Modal.getInstance(document.getElementById('saveLayerModal')).hide();
                        this.showNotification('Custom layer saved.', 'success');
                    });
                }

                // View mode control
                document.getElementById('viewMode').addEventListener('change', (e) => {
                    this.currentViewMode = e.target.value;
                    this.updatePropertyStyles();
                });

                // Barangay search only
                const searchEl = document.getElementById('propertySearch');
                if (searchEl) searchEl.addEventListener('input', (e) => this.searchBarangays(e.target.value));
                const catEl = document.getElementById('searchCategory');
                if (catEl) catEl.disabled = true;

                // Color pickers
                this.restoreLayerColors();
                this.bindLayerColorPickers();

                // Tool controls
                document.getElementById('measureTool').addEventListener('click', () => {
                    this.toggleMeasureTool();
                });

                document.getElementById('exportData').addEventListener('click', () => {
                    this.exportVisibleData();
                });

                const openBuf = document.getElementById('openBufferTool');
                if (openBuf) openBuf.addEventListener('click', () => this.showFloatingDialog());

                // Draw Shapes panel open/close
                const btnOpenDraw = document.getElementById('openDrawShapesPanel');
                if (btnOpenDraw) btnOpenDraw.addEventListener('click', () => this.toggleDrawShapesPanel(true));
                const btnCloseDraw = document.getElementById('closeDrawShapesPanel');
                if (btnCloseDraw) btnCloseDraw.addEventListener('click', () => this.toggleDrawShapesPanel(false));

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

                // Drawing target selector
                const drawSelect = document.getElementById('drawTargetSelect');
                if (drawSelect) {
                    drawSelect.addEventListener('change', (e) => {
                        this._drawTarget = e.target.value;
                        if (this._drawTarget === 'customStreetLabels') {
                            this.showNotification('Label mode: click "Place Label" then click on the map.', 'info');
                        }
                    });
                }

                // Start polygon drawing
                const startDrawBtn = document.getElementById('startDrawBtn');
                if (startDrawBtn) {
                    startDrawBtn.addEventListener('click', () => {
                        if (!this.map.pm) return;
                        if (this._drawTarget === 'customStreetLabels') {
                            this.showNotification('Switch target to Street Labels (Custom) and use Place Label.', 'info');
                            return;
                        }
                        this.map.pm.enableDraw('Polygon', {
                            snappable: true,
                            snapDistance: 20,
                            finishOn: 'dblclick',
                            pathOptions: {
                                fill: true,
                                fillOpacity: 0
                            }
                        });
                    });
                }

                // Barangay settings bindings
                try {
                    const sDetails = document.getElementById('brgyShowDetails');
                    if (sDetails) {
                        sDetails.checked = !!this._brgySettings.showDetails;
                        sDetails.addEventListener('change', () => {
                            this._brgySettings.showDetails = !!sDetails.checked;
                            this.persistBarangaySettings();
                            this.applyBarangaySettings();
                        });
                    }
                    // Names toggle removed: labels always on
                    // Isolation is now controlled from barangay popup
                } catch (_) {}

                // Place custom label
                const placeLabelBtn = document.getElementById('placeLabelBtn');
                if (placeLabelBtn) {
                    placeLabelBtn.addEventListener('click', () => {
                        if (this._drawTarget !== 'customStreetLabels') {
                            this.showNotification('Switch target to "Street Labels (Custom)" to place labels.', 'info');
                            return;
                        }
                        this.showNotification('Click on the map to place a label.', 'info');
                        this._placingLabel = true;
                    });
                }
            },

            // --- Google Street View integration ---
            _streetView: {
                active: false,
                container: null,
                pano: null,
                clickHandler: null
            },
            toggleStreetView: function() {
                if (!window.google || !google.maps) {
                    alert('Google Maps not loaded');
                    return;
                }
                if (!this._streetView.active) {
                    this._openStreetViewPanel();
                    // Click on map to set panorama position
                    this._streetView.clickHandler = (e) => this._loadStreetViewAt(e.latlng.lat, e.latlng.lng);
                    this.map.on('click', this._streetView.clickHandler);
                    // Initialize at current center
                    const c = this.map.getCenter();
                    this._loadStreetViewAt(c.lat, c.lng);
                    this._streetView.active = true;
                } else {
                    // Turn off
                    if (this._streetView.clickHandler) this.map.off('click', this._streetView.clickHandler);
                    this._streetView.clickHandler = null;
                    this._closeStreetViewPanel();
                    this._streetView.active = false;
                }
            },
            _openStreetViewPanel: function() {
                if (!this._streetView.container) {
                    this._streetView.container = document.createElement('div');
                    this._streetView.container.style.width = '480px';
                    this._streetView.container.style.height = '320px';
                }
                Dialogs.open('streetview_panel', 'Street View', this._streetView.container);
                // Create panorama if missing
                if (!this._streetView.pano) {
                    try {
                        this._streetView.pano = new google.maps.StreetViewPanorama(this._streetView.container, {
                            pov: {
                                heading: 0,
                                pitch: 0
                            },
                            zoom: 1,
                            visible: true,
                        });
                    } catch (e) {
                        console.warn('Failed to init Street View:', e);
                    }
                }
            },
            _closeStreetViewPanel: function() {
                try {
                    // Hide by closing dialog (content remains for reuse)
                    const dlg = document.querySelector('[data-dialog-id="streetview_panel"]');
                    if (dlg && dlg.parentElement) dlg.parentElement.remove();
                } catch (_) {}
            },
            _loadStreetViewAt: function(lat, lng) {
                if (!this._streetView.pano) return;
                try {
                    const svs = new google.maps.StreetViewService();
                    const loc = new google.maps.LatLng(lat, lng);
                    svs.getPanorama({
                        location: loc,
                        radius: 50
                    }, (data, status) => {
                        if (status === 'OK' && data && data.location) {
                            this._streetView.pano.setPano(data.location.pano);
                            this._streetView.pano.setVisible(true);
                        } else {
                            // If not found nearby, just set position (may show blank)
                            this._streetView.pano.setPosition(loc);
                            this._streetView.pano.setVisible(true);
                        }
                    });
                } catch (e) {
                    console.warn('Street View load failed:', e);
                }
            },

            // Compute ground distance in meters across N screen pixels at map center
            getMetersAcrossPixels: function(pxCount) {
                try {
                    const map = this.map;
                    if (!map || typeof map.containerPointToLatLng !== 'function') return Infinity;
                    const size = map.getSize();
                    const centerPt = L.point(Math.floor(size.x / 2), Math.floor(size.y / 2));
                    const half = Math.max(1, Math.floor(pxCount / 2));
                    const p1 = centerPt.subtract([half, 0]);
                    const p2 = centerPt.add([half, 0]);
                    const ll1 = map.containerPointToLatLng(p1);
                    const ll2 = map.containerPointToLatLng(p2);
                    return map.distance(ll1, ll2);
                } catch (_) {
                    return Infinity;
                }
            },

            applyScaleVisibility: function() {
                const cfg = this.config.scaleVisibility || {};
                const sample = cfg.samplePixels || 100;
                const meters = this.getMetersAcrossPixels(sample);
                const hideBrgyBelow = cfg.hideBarangayBelowMeters || 0;
                const hideBrgyLabelsBelow = cfg.hideBarangayLabelsBelowMeters || 0;
                const hideParcelsAbove = cfg.hideParcelsAboveMeters || Infinity;

                // Barangays: hide when very zoomed in (<= 50m across sample)
                const showBarangays = !(meters <= hideBrgyBelow);
                this.toggleLayer('barangayBoundaries', showBarangays);

                // Parcels: hide when zoomed out (>= 100m across sample)
                const showParcels = !(meters >= hideParcelsAbove);
                this.toggleLayer('propertyParcels', showParcels);

                // Barangay labels: hide when zoomed in to 200m or closer (configurable)
                try {
                    if (!this._brgyLabelsLayer) this._brgyLabelsLayer = L.layerGroup().addTo(this.map);
                    const showLabels = !(meters <= hideBrgyLabelsBelow);
                    if (showLabels) this.map.addLayer(this._brgyLabelsLayer);
                    else this.map.removeLayer(this._brgyLabelsLayer);
                } catch (_) {}
            },

            // Load map data
            loadMapData: function() {
                this.showLoading(true);
                const isGL = !!this._mb; // Mapbox mode if map instance exists
                if (this.config.mockMode) {
                    try {
                        this.loadSamplePropertyData();
                        if (typeof this.loadCustomFromStorage === 'function') this.loadCustomFromStorage();
                        // Merge data
                        const merged = [...this.propertyData];
                        const customs = Array.isArray(this.customProperties) ? this.customProperties : [];
                        this._mergedData = [...merged, ...customs];
                        // Render based on map engine
                        if (isGL) {
                            this.renderPropertiesGL();
                            this.renderParcelLabelsGL();
                            // GL boundaries (mock)
                            this.renderCityBoundaryGL();
                            this.renderBarangaysGL();
                        } else {
                            this.renderProperties();
                            this.loadBoundaryData();
                            // Prefer local GeoJSON for barangays, fallback silently
                            this.loadBarangayBoundariesFromGeoJSON().catch(() => this.loadBarangayBoundaries());
                            this.loadSampleSubdivisions();
                            // Apply saved color overrides after initial load
                            try {
                                this.applyLayerColor('propertyParcels');
                            } catch (_) {}
                            try {
                                this.applyLayerColor('subdivisionBoundaries');
                            } catch (_) {}
                            try {
                                this.applyLayerColor('cityBoundary');
                            } catch (_) {}
                            this.restoreCustomLayers();
                            this.restoreCustomDrawn();
                            this.populateBarangayJumpWhenReady();
                        }
                        this.updateStatistics();
                    } finally {
                        this.showLoading(false);
                    }
                } else {
                    if (isGL) {
                        // Real API path for GL: load properties then render GL parcels; skip Leaflet-bound layers for now
                        this.loadRealPropertyData().then(() => {
                            const merged = [...this.propertyData];
                            const customs = Array.isArray(this.customProperties) ? this.customProperties : [];
                            this._mergedData = [...merged, ...customs];
                            this.renderPropertiesGL();
                            this.renderParcelLabelsGL();
                            this.renderCityBoundaryGL();
                            // Barangays from API in GL mode
                            this.renderBarangaysGL();
                            this.updateStatistics();
                            this.showLoading(false);
                        }).catch(err => {
                            console.error('Error loading property data (GL):', err);
                            this.showLoading(false);
                        });
                    } else {
                        // Real API path for Leaflet (original behavior)
                        Promise.all([
                            this.loadRealPropertyData(),
                            this.loadBoundaryData(),
                            // Try local GeoJSON first, then API
                            this.loadBarangayBoundariesFromGeoJSON().catch(() => this.loadBarangayBoundaries())
                        ]).then(() => {
                            this.populateBarangayJumpWhenReady();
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
                    }
                }
            },

            // Populate the barangay jump dropdown once boundaries are present
            populateBarangayJumpWhenReady: function() {
                try {
                    const sel = document.getElementById('barangayJump');
                    if (!sel) return;
                    const layers = this.layers.barangayBoundaries && this.layers.barangayBoundaries.getLayers ? this.layers.barangayBoundaries.getLayers() : [];
                    if (!layers || layers.length === 0) {
                        // try again shortly after async render
                        setTimeout(() => this.populateBarangayJumpWhenReady(), 500);
                        return;
                    }
                    // Collect names and bounds
                    const items = [];
                    layers.forEach(l => {
                        try {
                            const props = (l.feature && l.feature.properties) || {};
                            const name = String(props.name || props.NAME || props.Name || props.barangay || props.brgy || props.BRGY || props.Barangay || '').trim() || null;
                            const b = l.getBounds && l.getBounds();
                            if (name && b && b.isValid()) items.push({
                                name,
                                bounds: b
                            });
                        } catch (_) {}
                    });
                    // If colors map exists, prefer its keys order
                    if (this._barangayColorMap) {
                        const order = Object.keys(this._barangayColorMap);
                        items.sort((a, b) => order.indexOf(a.name) - order.indexOf(b.name));
                    } else {
                        items.sort((a, b) => a.name.localeCompare(b.name));
                    }
                    // Fill select
                    sel.innerHTML = '<option value="">Go to Barangay…</option>' + items.map((it, idx) => `<option value="${idx}">${it.name}</option>`).join('');
                    sel.disabled = false;
                    sel.onchange = () => {
                        const idx = parseInt(sel.value, 10);
                        if (isNaN(idx)) return;
                        const it = items[idx];
                        if (it && it.bounds) this.map.fitBounds(it.bounds.pad(0.05));
                    };
                } catch (_) {}
            },
            // Sample subdivisions layer
            loadSampleSubdivisions: function() {
                const subs = [{
                        name: 'Subdivision A',
                        coords: [
                            [13.429, 123.414],
                            [13.431, 123.414],
                            [13.431, 123.417],
                            [13.429, 123.417]
                        ]
                    },
                    {
                        name: 'Subdivision B',
                        coords: [
                            [13.432, 123.418],
                            [13.434, 123.418],
                            [13.434, 123.421],
                            [13.432, 123.421]
                        ]
                    }
                ];
                subs.forEach(s => {
                    const poly = L.polygon(s.coords, {
                            color: '#6c757d',
                            weight: 1,
                            fill: true,
                            fillOpacity: 0
                        })
                        .bindPopup(`<strong>${s.name}</strong>`);
                    poly.on('mouseover', () => {
                        poly.setStyle({
                            weight: 3,
                            color: '#0d6efd'
                        });
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    poly.on('mouseout', () => {
                        poly.setStyle({
                            weight: 1,
                            color: '#6c757d'
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });
                    poly.addTo(this.layers.subdivisionBoundaries);
                });
            },

            // Render arbitrary GeoJSON into a layer group
            renderCustomGeoJSON: function(geojson, meta = {}) {
                try {
                    const map = this.map;
                    const baseColor = meta.color || '#495057';
                    const baseWeight = meta.weight || 1.5;
                    const layer = L.geoJSON(geojson, {
                        style: () => ({
                            color: baseColor,
                            weight: baseWeight,
                            fill: true,
                            fillOpacity: 0
                        }),
                        onEachFeature: (feat, lyr) => {
                            if (feat && feat.properties) {
                                const title = meta.name || feat.properties.name || 'Custom Layer';
                                const kv = Object.entries(feat.properties).map(([k, v]) => `<div><strong>${k}:</strong> ${String(v)}</div>`).join('');
                                lyr.bindPopup(`<div><strong>${title}</strong></div>${kv}`);
                            }
                            // Hover highlight for polygon/line layers
                            if (lyr && typeof lyr.setStyle === 'function') {
                                lyr.on('mouseover', () => {
                                    try {
                                        lyr.bringToFront && lyr.bringToFront();
                                    } catch (_) {}
                                    lyr.setStyle({
                                        weight: baseWeight + 1.5,
                                        color: '#0d6efd'
                                    });
                                    try {
                                        map && map.getContainer && (map.getContainer().style.cursor = 'pointer');
                                    } catch (_) {}
                                });
                                lyr.on('mouseout', () => {
                                    lyr.setStyle({
                                        weight: baseWeight,
                                        color: baseColor
                                    });
                                    try {
                                        map && map.getContainer && (map.getContainer().style.cursor = '');
                                    } catch (_) {}
                                });
                            }
                        }
                    });
                    return layer;
                } catch (e) {
                    console.error('Failed to render custom GeoJSON', e);
                    throw e;
                }
            },

            // Persist/restore custom overlays (GeoJSON serialized)
            persistCustomLayers: function() {
                try {
                    const store = {};
                    Object.entries(this.layers.customOverlays).forEach(([id, layer]) => {
                        const geo = layer.toGeoJSON();
                        store[id] = geo;
                    });
                    localStorage.setItem('taxmap_custom_overlays', JSON.stringify(store));
                } catch (e) {
                    console.warn('Persist custom overlays failed', e);
                }
            },

            restoreCustomLayers: function() {
                try {
                    const raw = localStorage.getItem('taxmap_custom_overlays');
                    if (!raw) return;
                    const obj = JSON.parse(raw);
                    let vis = {};
                    try {
                        vis = JSON.parse(localStorage.getItem('taxmap_overlay_visibility') || '{}') || {};
                    } catch (_) {}
                    Object.entries(obj).forEach(([id, geo]) => {
                        const layer = this.renderCustomGeoJSON(geo, {
                            name: id
                        });
                        this.layers.customOverlays[id] = layer;
                        const key = `custom:${id}`;
                        const want = (typeof vis[key] === 'boolean') ? vis[key] : true;
                        if (want) this.map.addLayer(layer);
                        else this.map.removeLayer(layer);
                        try {
                            if (this._layerControl) this._layerControl.addOverlay(layer, id);
                        } catch (_) {}
                        this.addCustomLayerChip(id, id, want);
                    });
                } catch (e) {
                    console.warn('Restore custom overlays failed', e);
                }
            },

            addCustomLayerChip: function(id, label, on) {
                const container = document.getElementById('customLayersContainer');
                if (!container) return;
                // Remove existing chip if any
                const existing = container.querySelector(`[data-custom-layer="${id}"]`);
                if (existing) existing.remove();
                const chip = document.createElement('div');
                chip.className = 'badge rounded-pill text-bg-light border d-flex align-items-center gap-2 p-2';
                chip.dataset.customLayer = id;
                chip.innerHTML = `
                    <span class="small"><i class="fas fa-layer-group me-1"></i>${label}</span>
                    <button type="button" class="btn btn-xs btn-outline-secondary toggle" title="Toggle"><i class="fas ${on ? 'fa-eye' : 'fa-eye-slash'}"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-danger remove" title="Remove"><i class="fas fa-times"></i></button>
                `;
                container.appendChild(chip);
                const toggleBtn = chip.querySelector('button.toggle');
                const removeBtn = chip.querySelector('button.remove');
                // Initial visibility
                this.toggleLayer(id, !!on);
                toggleBtn.onclick = () => {
                    const isOn = this.map.hasLayer(this.layers.customOverlays[id]);
                    this.toggleLayer(id, !isOn);
                    toggleBtn.innerHTML = `<i class="fas ${!isOn ? 'fa-eye' : 'fa-eye-slash'}"></i>`;
                    this.saveOverlayVisibility();
                };
                removeBtn.onclick = () => {
                    try {
                        const layerRef = this.layers.customOverlays[id];
                        if (layerRef) {
                            this.map.removeLayer(layerRef);
                            try {
                                if (this._layerControl && this._layerControl.removeLayer) this._layerControl.removeLayer(layerRef);
                            } catch (_) {}
                            delete this.layers.customOverlays[id];
                            chip.remove();
                            this.persistCustomLayers();
                            this.saveOverlayVisibility();
                            this.showNotification('Custom layer removed', 'info');
                        }
                    } catch (_) {}
                };
            },

            slugify: function(str) {
                return String(str).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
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
                            // prepare per-name color map
                            const palette = [
                                '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#46f0f0', '#f032e6',
                                '#bcf60c', '#fabebe', '#008080', '#e6beff', '#9A6324', '#fffac8', '#800000', '#aaffc3',
                                '#808000', '#ffd8b1', '#000075', '#808080', '#0082c8', '#aa6e28', '#e6194B'
                            ];
                            const colorByName = new Map();
                            let colorIdx = 0;
                            const getColorFor = (name) => {
                                if (!colorByName.has(name)) {
                                    colorByName.set(name, palette[colorIdx % palette.length]);
                                    colorIdx++;
                                }
                                return colorByName.get(name);
                            };
                            data.boundaries.forEach(boundary => {
                                if (boundary.geometry) {
                                    const coords = this.parseGeometry(boundary.geometry);
                                    const poly = L.polygon(coords, {
                                        color: '#dc2626',
                                        weight: 2,
                                        fill: false,
                                        fillOpacity: 0
                                    });
                                    // attach feature-like properties so other routines can read the name
                                    const nm = String(boundary.name || 'Barangay');
                                    poly.feature = {
                                        type: 'Feature',
                                        properties: {
                                            name: nm,
                                            code: boundary.code || ''
                                        }
                                    };
                                    const infoHtml = this._buildBarangayPopup({
                                        name: boundary.name,
                                        code: boundary.code
                                    }, poly);
                                    poly.on('mouseover', () => {
                                        poly.setStyle({
                                            weight: 4,
                                            color: '#0d6efd'
                                        });
                                        try {
                                            this.map.getContainer().style.cursor = 'pointer';
                                        } catch (_) {}
                                    });
                                    poly.on('mouseout', () => {
                                        poly.setStyle({
                                            weight: 2,
                                            color: '#dc2626'
                                        });
                                        try {
                                            this.map.getContainer().style.cursor = '';
                                        } catch (_) {}
                                    });
                                    poly.on('click', (e) => {
                                        L.DomEvent.stopPropagation(e);
                                        if (this._brgySettings && this._brgySettings.showDetails) {
                                            poly.bindPopup(infoHtml).openPopup();
                                            this._enrichBarangayPopup(poly);
                                        }
                                    });
                                    // Skip if excluded
                                    const sig = this._signatureForLayer(poly);
                                    if (!sig || !this._excludedBarangaySignatures.has(sig)) {
                                        poly.addTo(this.layers.barangayBoundaries);
                                    }
                                }
                            });
                            // Build color map and reapply any saved override, then update legend
                            this._barangayColorMap = {};
                            // collect unique names from layers
                            const layers = this.layers.barangayBoundaries.getLayers();
                            layers.forEach(l => {
                                const props = (l.feature && l.feature.properties) || {};
                                const n = String(props.name || 'Barangay');
                                const c = getColorFor(n);
                                this._barangayColorMap[n] = c;
                            });
                            try {
                                this.applyLayerColor('barangayBoundaries');
                            } catch (_) {}
                            try {
                                this.addMapLegend();
                            } catch (_) {}
                            try {
                                this.buildBarangayToggleChips();
                            } catch (_) {}
                            try {
                                this.applyBarangaySettings();
                            } catch (_) {}
                        }
                    })
                    .catch(error => {
                        console.warn('Could not load barangay boundaries:', error);
                        // Fallback to sample boundaries
                        this.loadSampleBoundaries();
                    });
            },

            // Prefer loading barangay boundaries from provided local GeoJSON file
            loadBarangayBoundariesFromGeoJSON: function() {
                const fileName = 'iriga city barangays.geojson';
                const url = this.config.baseUrl + 'public/asset/' + encodeURIComponent(fileName);
                return fetch(url)
                    .then(resp => {
                        if (!resp.ok) throw new Error('GeoJSON not found: ' + url);
                        return resp.json();
                    })
                    .then(geo => {
                        // Build a distinct color mapping per barangay name
                        const palette = [
                            '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#46f0f0', '#f032e6',
                            '#bcf60c', '#fabebe', '#008080', '#e6beff', '#9A6324', '#fffac8', '#800000', '#aaffc3',
                            '#808000', '#ffd8b1', '#000075', '#808080', '#0082c8', '#aa6e28', '#e6194B'
                        ];
                        const colorByName = new Map();
                        let colorIdx = 0;
                        const getName = (props) => props?.name || props?.NAME || props?.Name || props?.barangay || props?.brgy || props?.BRGY || props?.Barangay || 'Barangay';
                        const getColor = (props) => {
                            const key = getName(props);
                            if (!colorByName.has(key)) {
                                colorByName.set(key, palette[colorIdx % palette.length]);
                                colorIdx++;
                            }
                            return colorByName.get(key);
                        };

                        const options = {
                            style: (feature) => ({
                                color: getColor(feature && feature.properties),
                                weight: 2.5,
                                opacity: 1,
                                fill: false,
                                fillOpacity: 0
                            }),
                            onEachFeature: (feature, layer) => {
                                const props = (feature && feature.properties) || {};
                                const nm = getName(props);
                                const code = props.code || props.CODE || '';
                                // Build attribute table from all properties
                                const info = this._buildBarangayPopup({
                                    name: nm,
                                    code
                                }, layer);
                                layer.on('click', (e) => {
                                    L.DomEvent.stopPropagation(e);
                                    if (this._brgySettings && this._brgySettings.showDetails) {
                                        layer.bindPopup(info).openPopup();
                                        this._enrichBarangayPopup(layer);
                                    }
                                });
                                layer.on('mouseover', () => {
                                    layer.setStyle({
                                        weight: 4
                                    });
                                    try {
                                        this.map.getContainer().style.cursor = 'pointer';
                                    } catch (_) {}
                                });
                                layer.on('mouseout', () => {
                                    layer.setStyle({
                                        weight: 2.5
                                    });
                                    try {
                                        this.map.getContainer().style.cursor = '';
                                    } catch (_) {}
                                });
                            }
                        };

                        // Clear and render
                        this.layers.barangayBoundaries.clearLayers();
                        const gj = L.geoJSON(geo, options);
                        // Filter out excluded features by skipping add of matching signatures
                        const tmp = L.layerGroup().addTo(this.map);
                        gj.eachLayer(l => {
                            const sig = this._signatureForLayer(l);
                            if (!sig || !this._excludedBarangaySignatures.has(sig)) {
                                l.addTo(this.layers.barangayBoundaries);
                            }
                            // Ensure layer is owned by our group, not tmp
                        });
                        try {
                            this.map.removeLayer(tmp);
                        } catch (_) {}
                        // Persist color mapping and update legend
                        this._barangayColorMap = {};
                        colorByName.forEach((val, key) => {
                            this._barangayColorMap[String(key)] = val;
                        });
                        this.addMapLegend();
                        try {
                            this.buildBarangayToggleChips();
                        } catch (_) {}
                        try {
                            this.applyBarangaySettings();
                        } catch (_) {}
                        // Fit bounds if available
                        try {
                            const b = gj.getBounds();
                            if (b && b.isValid()) this.map.fitBounds(b.pad(0.05));
                        } catch (_) {}
                        // Reapply any saved barangay color override
                        try {
                            this.applyLayerColor('barangayBoundaries');
                        } catch (_) {}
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

                const colorByName = new Map();
                let colorIdx = 0;
                const palette = [
                    '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#46f0f0', '#f032e6',
                    '#bcf60c', '#fabebe', '#008080', '#e6beff', '#9A6324', '#fffac8', '#800000', '#aaffc3',
                    '#808000', '#ffd8b1', '#000075', '#808080', '#0082c8', '#aa6e28', '#e6194B'
                ];
                const getColorFor = (name) => {
                    if (!colorByName.has(name)) {
                        colorByName.set(name, palette[colorIdx % palette.length]);
                        colorIdx++;
                    }
                    return colorByName.get(name);
                };
                barangays.forEach(barangay => {
                    const poly = L.polygon(barangay.coords, {
                        color: '#dc2626',
                        weight: 2,
                        fill: false,
                        fillOpacity: 0
                    });
                    poly.feature = {
                        type: 'Feature',
                        properties: {
                            name: String(barangay.name)
                        }
                    };
                    const infoHtml = this._buildBarangayPopup({
                        name: barangay.name
                    }, poly);
                    poly.on('mouseover', () => {
                        poly.setStyle({
                            weight: 4,
                            color: '#0d6efd'
                        });
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    poly.on('mouseout', () => {
                        poly.setStyle({
                            weight: 2,
                            color: '#dc2626'
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });
                    poly.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        if (this._brgySettings && this._brgySettings.showDetails) {
                            poly.bindPopup(infoHtml).openPopup();
                            this._enrichBarangayPopup(poly);
                        }
                    });
                    poly.addTo(this.layers.barangayBoundaries);
                });
                // Reapply any saved barangay color override
                try {
                    // build and persist color map
                    this._barangayColorMap = {};
                    const layers = this.layers.barangayBoundaries.getLayers();
                    layers.forEach(l => {
                        const props = (l.feature && l.feature.properties) || {};
                        const n = String(props.name || 'Barangay');
                        this._barangayColorMap[n] = getColorFor(n);
                    });
                    this.applyLayerColor('barangayBoundaries');
                } catch (_) {}
                try {
                    this.addMapLegend();
                } catch (_) {}
                try {
                    this.buildBarangayToggleChips();
                } catch (_) {}
                try {
                    this.applyBarangaySettings();
                } catch (_) {}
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

                        coordinates: [
                            [13.432197, 123.416946],
                            [13.432397, 123.416946],
                            [13.432397, 123.417146],
                            [13.432197, 123.417146]
                        ]
                    }
                ];
                // mark as sample
                this.propertyData = sampleProperties.map(p => ({
                    ...p,
                    source: 'sample'
                }));
            },

            // Merge sample + custom and render
            mergeAndRender: function() {
                const merged = [...this.propertyData];
                // Avoid ID collisions: if any custom shares an id, remap it
                const used = new Set(merged.map(p => String(p.id)));
                const customs = this.customProperties.map(c => {
                    if (used.has(String(c.id))) {
                        c = {
                            ...c,
                            id: this.nextCustomId()
                        };
                    }
                    used.add(String(c.id));
                    return c;
                });
                this._mergedData = [...merged, ...customs];
                this.renderProperties();

            },

            // Render properties on map
            renderProperties: function() {
                this.layers.propertyParcels.clearLayers();
                const rows = Array.isArray(this._mergedData) ? this._mergedData : this.propertyData;
                rows.forEach(property => {
                    const selected = this._selectedIds && this._selectedIds.has(String(property.id));
                    const style = {
                        ...this.getPropertyStyle(property)
                    };
                    if (selected) {
                        style.color = '#0d6efd';
                        style.weight = 3;
                    }
                    const polygon = L.polygon(property.coordinates, {
                        ...style,
                        fill: true,
                        fillOpacity: 0,
                        propertyId: property.id
                    });

                    // Do not bind a Leaflet popup to avoid duplicate UI and map auto-pan.
                    // Property details are shown in a fixed overlay panel instead.

                    polygon.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        if (this._selectMode) {
                            const key = String(property.id);
                            if (this._selectedIds.has(key)) this._selectedIds.delete(key);
                            else this._selectedIds.add(key);
                            this.updateSelectionStyles();
                        } else {
                            this.showPropertyInfo(property);
                        }
                    });

                    // Hover highlight
                    polygon.on('mouseover', () => {
                        polygon.setStyle({
                            weight: 4,
                            color: '#0d6efd',
                            opacity: 1
                        });
                        try {
                            polygon.bringToFront();
                        } catch (_) {}
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    polygon.on('mouseout', () => {
                        const style = this.getPropertyStyle(property);
                        polygon.setStyle({
                            ...style,
                            fill: true,
                            fillOpacity: 0
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });

                    // Enable edit/remove only for custom parcels
                    if (this.config.mockMode && property.source === 'custom' && polygon.pm) {
                        polygon.on('pm:edit', () => {
                            try {
                                const id = polygon.options.propertyId;
                                const idx = this.customProperties.findIndex(p => String(p.id) === String(id));
                                const newCoords = this.latLngsToArray(polygon.getLatLngs());
                                if (this.selfIntersects(newCoords)) {
                                    this.showNotification('Polygon self-intersects. Changes not saved.', 'error');
                                    // Re-render to revert to last saved geometry
                                    this.mergeAndRender();
                                    return;
                                }
                                if (idx >= 0) {
                                    this.customProperties[idx].coordinates = newCoords;
                                    this.saveCustomToStorage();
                                    this.showNotification('Parcel updated', 'success');
                                }
                            } catch (err) {
                                console.error(err);
                            }
                        });
                        polygon.on('pm:remove', () => {
                            try {
                                const id = polygon.options.propertyId;
                                const before = this.customProperties.length;
                                this.customProperties = this.customProperties.filter(p => String(p.id) !== String(id));
                                if (this.customProperties.length !== before) {
                                    this.saveCustomToStorage();
                                    this.showNotification('Parcel removed', 'success');
                                }
                            } catch (err) {
                                console.error(err);
                            }
                        });
                    }

                    this.layers.propertyParcels.addLayer(polygon);
                });
                // Update labels after geometry render
                this.updateParcelLabels();
            },

            // Create/update parcel labels (PIN) in labels layer
            updateParcelLabels: function() {
                if (!this.layers.streetLabels) return;
                this.layers.streetLabels.clearLayers();
                const rows = Array.isArray(this._mergedData) ? this._mergedData : this.propertyData;
                rows.forEach(property => {
                    try {
                        const center = this.getPropertyCenter(property.coordinates);
                        const icon = L.divIcon({
                            className: 'parcel-label',
                            html: `<div style="background: rgba(255,255,255,0.8); border: 1px solid #ced4da; border-radius: 4px; padding: 2px 4px; font-size: 11px; line-height: 1; color: #2c3e50; white-space: nowrap;">${(property.pin || '').toString()}</div>`,
                            iconSize: null
                        });
                        const marker = L.marker(center, {
                            icon,
                            interactive: false
                        });
                        this.layers.streetLabels.addLayer(marker);
                    } catch (_) {
                        /* noop */
                    }
                });
            },

            // Helpers: IDs, storage, coords
            nextCustomId: function() {
                const base = 100000;
                const all = [...this.propertyData, ...this.customProperties];
                const maxId = all.reduce((m, p) => Math.max(m, parseInt(p.id, 10) || 0), base);
                return maxId + 1;
            },

            // Build GeoJSON from either selected features or current drawings
            buildGeoJSONFrom: function(source) {
                try {
                    const features = [];
                    if (source === 'drawings') {
                        if (this.map && this.map.pm && this.map.pm.getGeomanLayers) {
                            this.map.pm.getGeomanLayers().forEach(l => {
                                try {
                                    const gj = l.toGeoJSON();
                                    if (!gj) return;
                                    if (gj.type === 'Feature') features.push(gj);
                                    else if (gj.type === 'FeatureCollection') features.push(...gj.features);
                                    else if (gj.type && gj.coordinates) features.push({
                                        type: 'Feature',
                                        geometry: gj,
                                        properties: {}
                                    });
                                } catch (_) {}
                            });
                        }
                    } else {
                        // selected from current internal sets (parcels, barangays, subdivisions)
                        const ids = Array.from(this._selectedIds || []);
                        const addPoly = (coords, props = {}) => {
                            if (!Array.isArray(coords) || coords.length < 3) return;
                            const ring = coords.map(c => [c[1], c[0]]);
                            features.push({
                                type: 'Feature',
                                properties: props,
                                geometry: {
                                    type: 'Polygon',
                                    coordinates: [ring]
                                }
                            });
                        };
                        // parcels first
                        const rows = Array.isArray(this._mergedData) ? this._mergedData : this.propertyData;
                        rows.forEach(p => {
                            if (ids.includes(String(p.id))) addPoly(p.coordinates, {
                                source: 'parcel',
                                id: p.id,
                                pin: p.pin
                            });
                        });
                        // custom barangays/subdivisions
                        (this.customBarangays || []).forEach(b => {
                            if (ids.includes(String(b.id))) addPoly(b.coords, {
                                source: 'barangay',
                                id: b.id,
                                name: b.name
                            });
                        });
                        (this.customSubdivisions || []).forEach(s => {
                            if (ids.includes(String(s.id))) addPoly(s.coords, {
                                source: 'subdivision',
                                id: s.id,
                                name: s.name
                            });
                        });
                    }
                    return {
                        type: 'FeatureCollection',
                        features
                    };
                } catch (e) {
                    console.warn('buildGeoJSONFrom failed', e);
                    return {
                        type: 'FeatureCollection',
                        features: []
                    };
                }
            },

            saveCustomToStorage: function() {
                try {
                    localStorage.setItem(this.config.storageKey, JSON.stringify(this.customProperties || []));
                } catch (e) {
                    console.warn('Failed to save mock parcels:', e);
                }
            },

            loadCustomFromStorage: function() {
                try {
                    const raw = localStorage.getItem(this.config.storageKey);
                    this.customProperties = raw ? JSON.parse(raw) : [];
                } catch (e) {
                    this.customProperties = [];
                }
            },

            latLngsToArray: function(latlngs) {
                // Supports simple Polygon (first ring)
                const ring = Array.isArray(latlngs) && Array.isArray(latlngs[0]) ? latlngs[0] : latlngs;
                return ring.map(ll => [ll.lat, ll.lng]);
            },

            // Open parcel form modal for create/edit
            openParcelForm: function({
                mode,
                id
            } = {}) {
                const modalEl = document.getElementById('parcelFormModal');
                if (!modalEl) return;
                const modeInput = document.getElementById('parcelFormMode');
                const idInput = document.getElementById('parcelFormId');
                const pin = document.getElementById('parcelPin');
                const owner = document.getElementById('parcelOwner');
                const type = document.getElementById('parcelType');

                const assessed = document.getElementById('parcelAssessed');
                const address = document.getElementById('parcelAddress');

                modeInput.value = mode || 'create';
                idInput.value = id || '';
                if (mode === 'edit') {
                    const p = this.customProperties.find(x => String(x.id) === String(id));
                    if (!p) return;
                    pin.value = p.pin || '';
                    owner.value = p.owner || '';
                    type.value = p.propertyType || 'residential';

                    assessed.value = p.assessedValue || '';
                    address.value = p.address || '';
                } else {
                    // defaults for create
                    pin.value = 'PIN-' + Date.now();
                    owner.value = '';
                    type.value = 'residential';
                    assessed.value = '';
                    address.value = '';
                }

                const modal = new bootstrap.Modal(modalEl);
                modal.show();

                const saveBtn = document.getElementById('parcelFormSaveBtn');
                // Reset and set new listener
                saveBtn.onclick = null;
                saveBtn.onclick = () => {
                    if (!pin.value.trim()) {
                        this.showNotification('PIN is required', 'error');
                        return;
                    }
                    const obj = {
                        pin: pin.value.trim(),
                        owner: owner.value.trim(),
                        propertyType: type.value,

                        assessedValue: parseInt(assessed.value || '0', 10) || 0,
                        address: address.value.trim()
                    };
                    if (mode === 'create') {
                        if (!Array.isArray(this._pendingDrawCoords) || this._pendingDrawCoords.length < 3) {
                            this.showNotification('No polygon captured. Please draw again.', 'error');
                            return;
                        }
                        if (this.selfIntersects(this._pendingDrawCoords)) {
                            this.showNotification('Polygon self-intersects. Please redraw.', 'error');
                            return;
                        }
                        const idNew = this.nextCustomId();
                        this.customProperties.push({
                            id: idNew,
                            coordinates: this._pendingDrawCoords,
                            source: 'custom',
                            ...obj
                        });
                        this._pendingDrawCoords = null;
                    } else if (mode === 'edit') {
                        const idx = this.customProperties.findIndex(x => String(x.id) === String(id));
                        if (idx >= 0) {
                            this.customProperties[idx] = {
                                ...this.customProperties[idx],
                                ...obj
                            };
                        }
                    }
                    this.saveCustomToStorage();
                    this.mergeAndRender();
                    modal.hide();
                    this.showNotification('Parcel saved', 'success');
                };
            },

            // Simple self-intersection check for polygon ring
            selfIntersects: function(coords) {
                if (!Array.isArray(coords) || coords.length < 4) return false;
                const segs = [];
                for (let i = 0; i < coords.length; i++) {
                    const a = coords[i];
                    const b = coords[(i + 1) % coords.length];
                    segs.push([a, b]);
                }
                for (let i = 0; i < segs.length; i++) {
                    for (let j = i + 1; j < segs.length; j++) {
                        // skip adjacent or closing pair
                        if (Math.abs(i - j) <= 1 || (i === 0 && j === segs.length - 1)) continue;
                        if (this.segmentsIntersect(segs[i][0], segs[i][1], segs[j][0], segs[j][1])) return true;
                    }
                }
                return false;
            },

            segmentsIntersect: function(p1, p2, p3, p4) {
                function cross(o, a, b) {
                    return (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);
                }

                function onSeg(a, b, c) {
                    return Math.min(a[0], b[0]) <= c[0] && c[0] <= Math.max(a[0], b[0]) && Math.min(a[1], b[1]) <= c[1] && c[1] <= Math.max(a[1], b[1]);
                }
                const d1 = cross(p3, p4, p1);
                const d2 = cross(p3, p4, p2);
                const d3 = cross(p1, p2, p3);
                const d4 = cross(p1, p2, p4);
                if (((d1 > 0 && d2 < 0) || (d1 < 0 && d2 > 0)) && ((d3 > 0 && d4 < 0) || (d3 < 0 && d4 > 0))) return true;
                if (d1 === 0 && onSeg(p3, p4, p1)) return true;
                if (d2 === 0 && onSeg(p3, p4, p2)) return true;
                if (d3 === 0 && onSeg(p1, p2, p3)) return true;
                if (d4 === 0 && onSeg(p1, p2, p4)) return true;
                return false;
            },

            // Get property style based on view mode
            getPropertyStyle: function(property) {
                const overrideColor = this._layerColorOverrides && this._layerColorOverrides.propertyParcels;
                const baseStyle = {
                    weight: 2,
                    opacity: 1,
                    fill: false
                };

                switch (this.currentViewMode) {
                    case 'property_type':
                        const typeColors = overrideColor ? {
                            residential: {
                                color: overrideColor
                            },
                            commercial: {
                                color: overrideColor
                            },
                            agricultural: {
                                color: overrideColor
                            },
                            industrial: {
                                color: overrideColor
                            }
                        } : {
                            residential: {
                                color: '#3498db'
                            },
                            commercial: {
                                color: '#e74c3c'
                            },
                            agricultural: {
                                color: '#27ae60'
                            },
                            industrial: {
                                color: '#f39c12'
                            }
                        };
                        return {
                            ...baseStyle, ...typeColors[property.propertyType]
                        };
                    case 'assessed_value':
                        const value = property.assessedValue;
                        const color = overrideColor || (value > 300000 ? '#8e44ad' : value > 200000 ? '#e74c3c' : value > 100000 ? '#f39c12' : '#27ae60');
                        return {
                            ...baseStyle,
                            color: color
                        };
                    default:
                        return {
                            ...baseStyle, color: (overrideColor || '#3498db')
                        };
                }
            },

            // Create property popup content
            createPropertyPopup: function(property) {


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
                            
                        </div>
                        <div class="popup-actions popup-actions-enhanced">
                            <button class="btn btn-primary btn-enhanced btn-primary-enhanced" onclick="TaxMapping.viewPropertyDetails(${property.id})">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn btn-success btn-enhanced btn-success-enhanced" onclick="TaxMapping.viewPaymentHistory(${property.id})">
                                <i class="fas fa-history"></i> Payment History
                            </button>
                            ${this.config.mockMode && property.source === 'custom' ? `
                            <button class="btn btn-outline-secondary btn-enhanced" onclick="TaxMapping.openParcelForm({ mode: 'edit', id: ${property.id} })">
                                <i class=\"fas fa-pen\"></i> Edit Attributes
                            </button>` : ''}
                        </div>
                    </div>
                `;
            },

            // Show property info panel
            showPropertyInfo: function(property) {
                const panel = document.getElementById('propertyInfo');
                const content = document.getElementById('propertyInfoContent');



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

            // Load boundary data (placeholder)
            loadBoundaryData: function() {
                // Hardcoded Iriga City boundary removed.
                // If a boundary is already present (e.g., imported/custom), fit to it; otherwise no-op.
                try {
                    const bounds = this.getLayerBounds(this.layers.cityBoundary);
                    if (bounds && bounds.isValid && bounds.isValid()) {
                        this.map.fitBounds(bounds, {
                            padding: [20, 20]
                        });
                    }
                } catch (_) {}
            },

            // Toggle layer visibility
            toggleLayer: function(layerName, visible) {
                // Support both core layers and custom overlays by id
                const layerObj = this.layers[layerName] || (this.layers.customOverlays && this.layers.customOverlays[layerName]);
                if (!layerObj) return;
                if (visible) this.map.addLayer(layerObj);
                else this.map.removeLayer(layerObj);
            },

            // Persist/restore barangay settings
            persistBarangaySettings: function() {
                try {
                    localStorage.setItem('taxmap_brgy_settings', JSON.stringify(this._brgySettings));
                } catch (_) {}
            },
            restoreBarangaySettings: function() {
                try {
                    const raw = localStorage.getItem('taxmap_brgy_settings');
                    if (raw) this._brgySettings = Object.assign({}, this._brgySettings, JSON.parse(raw));
                } catch (_) {}
            },
            applyBarangaySettings: function() {
                this.updateBarangayNameLabels();
                this.applyBarangayIsolation();
            },
            // Persist/restore barangay name cache
            persistBarangayNameCache: function() {
                try {
                    localStorage.setItem('taxmap_brgy_name_cache', JSON.stringify(this._brgyNameCache));
                } catch (_) {}
            },
            restoreBarangayNameCache: function() {
                try {
                    const raw = localStorage.getItem('taxmap_brgy_name_cache');
                    if (raw) this._brgyNameCache = Object.assign({}, JSON.parse(raw));
                } catch (_) {
                    this._brgyNameCache = {};
                }
            },
            _centerKey: function(latlng) {
                try {
                    return latlng.lat.toFixed(5) + "," + latlng.lng.toFixed(5);
                } catch (_) {
                    return null;
                }
            },
            _ensureGeocoder: function() {
                if (!this._geocoder && window.google && google.maps) {
                    this._geocoder = new google.maps.Geocoder();
                }
                return this._geocoder;
            },
            _requestGoogleBarangayName: function(centerLatLng, cb) {
                try {
                    const key = this._centerKey(centerLatLng);
                    if (!key) return;
                    if (this._brgyNameCache[key]) {
                        cb && cb(this._brgyNameCache[key]);
                        return;
                    }
                    if (!this._geocodeWaiters[key]) this._geocodeWaiters[key] = [];
                    this._geocodeWaiters[key].push(cb);
                    // Avoid duplicate queue entries
                    if (!this._geocodeQueue.find(it => it.key === key)) {
                        this._geocodeQueue.push({
                            key,
                            latlng: centerLatLng
                        });
                        this._processGeocodeQueue();
                    }
                } catch (_) {}
            },
            _processGeocodeQueue: function() {
                if (this._geocodeBusy) return;
                const item = this._geocodeQueue.shift();
                if (!item) return;
                if (!this._ensureGeocoder()) {
                    /* no google available */
                    return;
                }
                this._geocodeBusy = true;
                this._geocoder.geocode({
                    location: item.latlng
                }, (results, status) => {
                    let out = null;
                    try {
                        if (status === 'OK' && Array.isArray(results)) {
                            out = this._parseBarangayFromGeocode(results);
                        }
                    } catch (_) {}
                    if (out) {
                        this._brgyNameCache[item.key] = out;
                        this.persistBarangayNameCache();
                    }
                    const waiters = this._geocodeWaiters[item.key] || [];
                    waiters.forEach(fn => {
                        try {
                            fn && fn(out);
                        } catch (_) {}
                    });
                    delete this._geocodeWaiters[item.key];
                    this._geocodeBusy = false;
                    setTimeout(() => this._processGeocodeQueue(), 250);
                });
            },
            _parseBarangayFromGeocode: function(results) {
                try {
                    // Prefer address component types commonly mapping to barangays in PH
                    for (const r of results) {
                        const comps = r.address_components || [];
                        const pick = (type) => {
                            const c = comps.find(x => (x.types || []).includes(type));
                            return c && (c.long_name || c.short_name);
                        };
                        // Try sublocality levels first
                        const sl1 = pick('sublocality_level_1') || pick('sublocality');
                        if (sl1) return sl1;
                        // Some datasets use neighborhood
                        const n = pick('neighborhood');
                        if (n) return n;
                        // Fallback: political component containing 'Barangay'
                        const pol = comps.find(c => (c.types || []).includes('political') && /barangay/i.test(c.long_name || ''));
                        if (pol) return pol.long_name;
                    }
                    // Last resort: inspect formatted_address
                    for (const r of results) {
                        const fa = r.formatted_address || '';
                        const m = fa.match(/Barangay\s+[^,]+/i);
                        if (m) return m[0];
                    }
                } catch (_) {}
                return null;
            },
            // Build a compact dropdown to toggle individual barangays (uses Google-fetched names when available)
            buildBarangayToggleChips: function() {
                try {
                    const host = document.getElementById('brgyToggles');
                    if (!host) return;
                    const layers = this.layers.barangayBoundaries && this.layers.barangayBoundaries.getLayers ? this.layers.barangayBoundaries.getLayers() : [];
                    if (!layers.length) {
                        host.innerHTML = '<span class="text-muted small">No barangays</span>';
                        return;
                    }

                    // Prepare entries with preferred Google names
                    const entries = layers.map((l, idx) => {
                        const props = (l.feature && l.feature.properties) || {};
                        const b = l.getBounds && l.getBounds();
                        const c = b && b.getCenter && b.getCenter();
                        const key = c ? this._centerKey(c) : null;
                        let gname = (key && this._brgyNameCache && this._brgyNameCache[key]) ? this._brgyNameCache[key] : null;
                        let pname = String(props.name || props.NAME || props.Name || props.barangay || props.brgy || props.BRGY || props.Barangay || '').trim();
                        const name = (gname && gname.trim()) || (pname || 'Barangay (fetching)');
                        // If no google name known yet but API available, queue request
                        if (!gname && c && window.google && google.maps) {
                            this._requestGoogleBarangayName(c, (resolved) => {
                                if (resolved) this._scheduleBarangayDropdownRefresh();
                            });
                        }
                        return {
                            name,
                            layer: l,
                            idx,
                            colorKey: pname || name
                        };
                    });

                    // Sort entries alphabetically by name
                    entries.sort((a, b) => a.name.localeCompare(b.name));

                    // Count enabled
                    const enabledCount = entries.reduce((t, e) => t + (this.map.hasLayer(e.layer) ? 1 : 0), 0);
                    const total = entries.length;

                    // Build dropdown markup
                    const ddId = 'brgyDropdown';
                    const autoClose = 'false';
                    const buttonHtml = `<div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="${ddId}Btn" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="${autoClose}">
                            <i class="fas fa-border-all me-1"></i> Barangays (${enabledCount}/${total})
                        </button>
                        <div class="dropdown-menu p-2" aria-labelledby="${ddId}Btn" style="max-height:260px;overflow:auto;min-width:260px;">
                            <div class="d-flex gap-2 mb-2">
                                <button class="btn btn-sm btn-outline-primary" data-brgy-action="show-all"><i class="fas fa-eye"></i> Show all</button>
                                <button class="btn btn-sm btn-outline-secondary" data-brgy-action="hide-all"><i class="fas fa-eye-slash"></i> Hide all</button>
                            </div>
                            <div id="${ddId}List"></div>
                        </div>
                    </div>`;
                    host.innerHTML = buttonHtml;

                    const listHost = document.getElementById(`${ddId}List`);
                    entries.forEach((e) => {
                        const color = (this._layerColorOverrides && this._layerColorOverrides.barangayBoundaries) || (this._barangayColorMap && this._barangayColorMap[e.colorKey]) || '#dc2626';
                        const on = this.map.hasLayer(e.layer);
                        const row = document.createElement('label');
                        row.className = 'd-flex align-items-center gap-2 px-2 py-1';
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <input type="checkbox" class="form-check-input m-0" ${on ? 'checked' : ''} data-brgy-idx="${e.idx}">
                            <span style="display:inline-block;width:10px;height:10px;background:${color};border:2px solid ${color};"></span>
                            <span class="flex-grow-1 text-truncate">${e.name}</span>
                        `;
                        listHost.appendChild(row);
                    });

                    // Wire actions
                    const menu = listHost.parentElement;
                    // Prevent dropdown from auto-closing when interacting inside
                    menu.addEventListener('mousedown', (evt) => {
                        evt.stopPropagation();
                    }, {
                        passive: false
                    });
                    menu.addEventListener('click', (evt) => {
                        evt.stopPropagation();
                        const t = evt.target;
                        // Show/Hide all
                        const act = t.closest('[data-brgy-action]');
                        if (act) {
                            const action = act.getAttribute('data-brgy-action');
                            entries.forEach(e => {
                                const has = this.map.hasLayer(e.layer);
                                if (action === 'show-all' && !has) e.layer.addTo(this.layers.barangayBoundaries);
                                if (action === 'hide-all' && has) this.map.removeLayer(e.layer);
                            });
                            // Reflect state in checkboxes without rebuilding
                            const inputs = listHost.querySelectorAll('input[type="checkbox"][data-brgy-idx]');
                            inputs.forEach(inp => {
                                const i = Number(inp.getAttribute('data-brgy-idx'));
                                const e = entries[i];
                                if (e) inp.checked = this.map.hasLayer(e.layer);
                            });
                            const btnEl = document.getElementById(`${ddId}Btn`);
                            if (btnEl) {
                                const count = entries.reduce((t, e) => t + (this.map.hasLayer(e.layer) ? 1 : 0), 0);
                                btnEl.innerHTML = `<i class=\"fas fa-border-all me-1\"></i> Barangays (${count}/${total})`;
                            }
                            evt.preventDefault();
                            return;
                        }
                        // Per-item checkbox
                        if (t && t.matches('input[type="checkbox"][data-brgy-idx]')) {
                            const idx = Number(t.getAttribute('data-brgy-idx'));
                            const entry = entries[idx];
                            if (!entry) return;
                            const on = this.map.hasLayer(entry.layer);
                            if (t.checked && !on) {
                                entry.layer.addTo(this.layers.barangayBoundaries);
                                if (this._brgySettings.isolation) {
                                    entries.forEach(e => {
                                        if (e.layer !== entry.layer) {
                                            try {
                                                this.map.removeLayer(e.layer);
                                            } catch (_) {}
                                        }
                                    });
                                }
                            } else if (!t.checked && on) {
                                this.map.removeLayer(entry.layer);
                            }
                            // Update button count without rebuild
                            const btnEl = document.getElementById(`${ddId}Btn`);
                            if (btnEl) {
                                const count = entries.reduce((t, e) => t + (this.map.hasLayer(e.layer) ? 1 : 0), 0);
                                btnEl.innerHTML = `<i class=\"fas fa-border-all me-1\"></i> Barangays (${count}/${total})`;
                            }
                        }
                    }, {
                        passive: false
                    });

                } catch (_) {}
            },
            _scheduleBarangayDropdownRefresh: function() {
                clearTimeout(this._brgyDropdownRefreshTimer);
                this._brgyDropdownRefreshTimer = setTimeout(() => this.buildBarangayToggleChips(), 200);
            },
            updateBarangayNameLabels: function() {
                try {
                    if (!this._brgyLabelsLayer) this._brgyLabelsLayer = L.layerGroup().addTo(this.map);
                    this._brgyLabelsLayer.clearLayers();
                    const layers = this.layers.barangayBoundaries && this.layers.barangayBoundaries.getLayers ? this.layers.barangayBoundaries.getLayers() : [];
                    layers.forEach(l => {
                        try {
                            if (!this.map.hasLayer(l)) return; // skip hidden when isolating/toggling
                            const b = l.getBounds && l.getBounds();
                            const center = b && b.getCenter && b.getCenter();
                            if (!center) return;
                            const props = (l.feature && l.feature.properties) || {};
                            let name = String(props.name || props.NAME || props.Name || props.barangay || props.brgy || props.BRGY || props.Barangay || '').trim();
                            const lbl = L.marker(center, {
                                interactive: false,
                                keyboard: false,
                                opacity: 0.001
                            });
                            lbl.bindTooltip(name || '…', {
                                permanent: true,
                                direction: 'center',
                                className: 'leaflet-tooltip-own'
                            });
                            lbl.addTo(this._brgyLabelsLayer);
                            // Enrich/override with Google barangay name
                            if (window.google && google.maps) {
                                this._requestGoogleBarangayName(center, (gname) => {
                                    if (gname) {
                                        try {
                                            if (lbl.setTooltipContent) lbl.setTooltipContent(gname);
                                            else {
                                                lbl.unbindTooltip();
                                                lbl.bindTooltip(gname, {
                                                    permanent: true,
                                                    direction: 'center',
                                                    className: 'leaflet-tooltip-own'
                                                });
                                            }
                                        } catch (_) {}
                                    }
                                });
                            }
                        } catch (_) {}
                    });
                } catch (_) {}
            },
            applyBarangayIsolation: function() {
                try {
                    const layers = this.layers.barangayBoundaries && this.layers.barangayBoundaries.getLayers ? this.layers.barangayBoundaries.getLayers() : [];
                    if (!layers.length) return;
                    if (!this._brgySettings.isolation) {
                        layers.forEach(l => {
                            if (!this.map.hasLayer(l)) l.addTo(this.layers.barangayBoundaries);
                        });
                        return;
                    }
                    let visible = layers.filter(l => this.map.hasLayer(l));
                    if (visible.length === 0) {
                        layers[0].addTo(this.layers.barangayBoundaries);
                        visible = [layers[0]];
                    }
                    layers.forEach(l => {
                        if (visible[0] !== l) {
                            try {
                                this.map.removeLayer(l);
                            } catch (_) {}
                        }
                    });
                } catch (_) {}
            },

            // Zoom to bounds of a layer group or geojson
            zoomToLayer: function(layerName) {
                try {
                    const layerObj = this.layers[layerName] || (this.layers.customOverlays && this.layers.customOverlays[layerName]);
                    if (!layerObj) return;
                    // If empty, try refresh labels/parcels first
                    if (layerName === 'streetLabels') this.updateParcelLabels();
                    const bounds = this.getLayerBounds(layerObj);
                    if (bounds && bounds.isValid && bounds.isValid()) this.map.fitBounds(bounds.pad(0.1));
                } catch (e) {
                    console.warn('zoomToLayer failed', e);
                }
            },

            // Hide all core layers and show only the target
            soloLayer: function(layerName) {
                const all = ['propertyParcels', 'barangayBoundaries', 'subdivisionBoundaries', 'cityBoundary', 'streetLabels', 'customStreetLabels'];
                all.forEach(k => this.toggleLayer(k, k === layerName));
                if (this.layers.customOverlays) {
                    Object.keys(this.layers.customOverlays).forEach(id => this.toggleLayer(id, id === layerName));
                }
                this.zoomToLayer(layerName);
            },

            // Compute bounds for a layer container
            getLayerBounds: function(layer) {
                try {
                    if (!layer) return null;
                    if (typeof layer.getBounds === 'function') return layer.getBounds();
                    if (layer.getLayers) {
                        const group = new L.featureGroup(layer.getLayers());
                        return group.getBounds();
                    }
                } catch (_) {}
                return null;
            },

            // Update property styles
            updatePropertyStyles: function() {
                this.renderProperties();
            },

            // Color pickers wiring
            bindLayerColorPickers: function() {
                const container = document.getElementById('layerColorPickers');
                if (!container) return;
                container.querySelectorAll('input[type="color"]').forEach(inp => {
                    const key = inp.getAttribute('data-layer');
                    const saved = this._layerColorOverrides[key];
                    const defVal = this._defaultLayerColors[key] || '#3498db';
                    inp.value = (typeof saved === 'string' && saved.length ? saved : defVal);
                    inp.addEventListener('input', (e) => {
                        const color = e.target.value;
                        this._layerColorOverrides[key] = color;
                        this.persistLayerColors();
                        this.applyLayerColor(key);
                    });
                });
                container.querySelectorAll('button.reset-color').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const key = e.currentTarget.getAttribute('data-layer');
                        if (!key) return;
                        if (key === 'barangayBoundaries') {
                            delete this._layerColorOverrides[key];
                        } else {
                            const defVal = this._defaultLayerColors[key];
                            if (defVal) this._layerColorOverrides[key] = defVal;
                            else delete this._layerColorOverrides[key];
                        }
                        this.persistLayerColors();
                        this.applyLayerColor(key);
                        const inp = document.getElementById(`color-${key}`);
                        if (inp) inp.value = this._layerColorOverrides[key] || this._defaultLayerColors[key] || '#3498db';
                    });
                });
            },

            persistLayerColors: function() {
                try {
                    localStorage.setItem('taxmap_layer_colors', JSON.stringify(this._layerColorOverrides || {}));
                } catch (_) {}
            },

            restoreLayerColors: function() {
                try {
                    const raw = localStorage.getItem('taxmap_layer_colors');
                    this._layerColorOverrides = raw ? JSON.parse(raw) : {};
                } catch (_) {
                    this._layerColorOverrides = {};
                }
            },

            // Apply a color override to a given layer key
            applyLayerColor: function(key) {
                const color = this._layerColorOverrides[key];
                if (key === 'propertyParcels') {
                    this.renderProperties();
                    return;
                }
                if (key === 'barangayBoundaries') {
                    const layers = this.layers.barangayBoundaries && this.layers.barangayBoundaries.getLayers ? this.layers.barangayBoundaries.getLayers() : [];
                    layers.forEach(l => {
                        try {
                            if (color) l.setStyle({
                                color
                            });
                            else {
                                const props = (l.feature && l.feature.properties) || {};
                                const nm = String(props.name || props.NAME || props.Name || props.barangay || props.brgy || props.BRGY || props.Barangay || 'Barangay');
                                const c = (this._barangayColorMap && this._barangayColorMap[nm]) ? this._barangayColorMap[nm] : '#dc2626';
                                l.setStyle({
                                    color: c
                                });
                            }
                        } catch (_) {}
                    });
                    this.updateBarangayLegend();
                    return;
                }
                if (key === 'subdivisionBoundaries') {
                    const grp = this.layers.subdivisionBoundaries;
                    if (grp && grp.getLayers) grp.getLayers().forEach(l => {
                        try {
                            l.setStyle({
                                color: color || this._defaultLayerColors.subdivisionBoundaries
                            });
                        } catch (_) {}
                    });
                    return;
                }
                if (key === 'cityBoundary') {
                    const grp = this.layers.cityBoundary;
                    if (grp && grp.getLayers) grp.getLayers().forEach(l => {
                        try {
                            l.setStyle({
                                color: color || this._defaultLayerColors.cityBoundary
                            });
                        } catch (_) {}
                    });
                    return;
                }
            },

            // Search barangays by name and zoom to it
            searchBarangays: function(term) {
                const layers = this.layers.barangayBoundaries && this.layers.barangayBoundaries.getLayers ? this.layers.barangayBoundaries.getLayers() : [];
                const t = (term || '').toLowerCase();
                if (!t) return;
                const match = layers.find(l => {
                    const props = (l.feature && l.feature.properties) || {};
                    const name = String(props.name || props.NAME || props.Name || props.barangay || props.brgy || props.BRGY || props.Barangay || '').toLowerCase();
                    return name.includes(t);
                });
                if (match && match.getBounds) {
                    const b = match.getBounds();
                    if (b && b.isValid()) this.map.fitBounds(b.pad(0.15));
                }
            },

            // Build barangay popup content focused on nearby streets and subdivisions (clean design)
            _buildBarangayPopup: function(meta, layer) {
                const name = String(meta?.name || 'Barangay');
                const hideId = 'hide_' + Math.random().toString(36).slice(2);
                // Wire the hide action after popup opens
                setTimeout(() => {
                    try {
                        const el = document.getElementById(hideId);
                        if (el) {
                            el.addEventListener('click', (e) => {
                                e.preventDefault();
                                this.excludeBarangayLayer(layer);
                            });
                        }
                    } catch (_) {}
                }, 0);
                return `
                    <div class="brgy-popup">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fa fa-map-marker-alt me-2 text-danger" aria-hidden="true"></i>
                            <strong>${name}</strong>
                        </div>
                        <div class="small mb-2"><a href="#" id="${hideId}" class="text-danger text-decoration-none"><i class="fa fa-eye-slash me-1"></i>Hide this barangay</a></div>
                        <div class="mt-1">
                            <div class="small text-muted mb-1">Nearby streets</div>
                            <div id="gp_streets" class="small">loading…</div>
                        </div>
                        <div class="mt-2">
                            <div class="small text-muted mb-1">Nearby subdivisions</div>
                            <div id="gp_subs" class="small">loading…</div>
                        </div>
                    </div>`;
            },

            // Use Google Places to enrich popup with nearby street and subdivision names inside the polygon bounds
            _enrichBarangayPopup: function(layer) {
                try {
                    if (!window.google || !google.maps || !google.maps.places) return;
                    const bounds = layer.getBounds && layer.getBounds();
                    if (!bounds || !bounds.isValid || !bounds.isValid()) return;
                    const sw = bounds.getSouthWest();
                    const ne = bounds.getNorthEast();
                    const map = new google.maps.Map(document.createElement('div')); // off-DOM map for services
                    const service = new google.maps.places.PlacesService(map);

                    const doTextSearch = (query, cb) => {
                        service.textSearch({
                            query,
                            location: new google.maps.LatLng((sw.lat + ne.lat) / 2, (sw.lng + ne.lng) / 2),
                            radius: Math.max(500, Math.min(5000, bounds.getSouthWest().distanceTo(bounds.getNorthEast()) / 2)),
                        }, (results, status) => {
                            if (status === google.maps.places.PlacesServiceStatus.OK) cb(results);
                            else cb([]);
                        });
                    };
                    // Fetch streets near the barangay by querying “street” and “road”
                    doTextSearch('street', (r1) => {
                        doTextSearch('road', (r2) => {
                            const set = new Set();
                            [...r1, ...r2].forEach(r => {
                                if (r && r.name) set.add(r.name);
                            });
                            const list = Array.from(set).slice(0, 10).join(', ');
                            const el = document.getElementById('gp_streets');
                            if (el) el.textContent = list || '—';
                        });
                    });
                    // Fetch subdivisions near the barangay
                    doTextSearch('subdivision', (res) => {
                        const set = new Set();
                        res.forEach(r => {
                            if (r && r.name) set.add(r.name);
                        });
                        const list = Array.from(set).slice(0, 8).join(', ');
                        const el = document.getElementById('gp_subs');
                        if (el) el.textContent = list || '—';
                    });
                } catch (_) {}
            },

            // Search properties (kept for potential reuse)
            searchProperties: function(searchTerm) {
                const term = (searchTerm || '').trim();
                if (!term) {
                    this.renderProperties();
                    return;
                }
                const rows = Array.isArray(this._mergedData) ? this._mergedData : this.propertyData;
                const t = term.toLowerCase();
                const filtered = rows.filter(p => ((p.pin || '').toLowerCase().includes(t) || (p.owner || '').toLowerCase().includes(t) || (p.address || '').toLowerCase().includes(t)));
                this.drawPropertySet(filtered);
                if (filtered.length > 0) {
                    try {
                        const g = new L.featureGroup(this.layers.propertyParcels.getLayers());
                        this.map.fitBounds(g.getBounds().pad(0.1));
                    } catch (_) {}
                }
            },

            // Helper: draw a specific property set into layer
            drawPropertySet: function(list) {
                this.layers.propertyParcels.clearLayers();
                (list || []).forEach(property => {
                    const polygon = L.polygon(property.coordinates, {
                        ...this.getPropertyStyle(property),
                        fill: true,
                        fillOpacity: 0,
                        propertyId: property.id
                    });
                    // Avoid Leaflet popup; use fixed Property Info panel instead
                    polygon.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        this.showPropertyInfo(property);
                    });
                    polygon.on('mouseover', () => {
                        polygon.setStyle({
                            weight: 4,
                            color: '#0d6efd',
                            opacity: 1
                        });
                        try {
                            polygon.bringToFront();
                        } catch (_) {}
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    polygon.on('mouseout', () => {
                        const style = this.getPropertyStyle(property);
                        polygon.setStyle({
                            ...style,
                            fill: true,
                            fillOpacity: 0
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });
                    this.layers.propertyParcels.addLayer(polygon);
                });
                this.updateParcelLabels();
            },

            // Filter by category
            filterByCategory: function(category) {
                if (category === 'all') {
                    this.renderProperties();
                    return;
                }

                const rows = Array.isArray(this._mergedData) ? this._mergedData : this.propertyData;
                const filteredProperties = rows.filter(property =>
                    property.propertyType === category
                );

                this.layers.propertyParcels.clearLayers();

                filteredProperties.forEach(property => {
                    const polygon = L.polygon(property.coordinates, {
                        ...this.getPropertyStyle(property),
                        fill: true,
                        fillOpacity: 0,
                        propertyId: property.id
                    });

                    // Avoid Leaflet popup; use fixed Property Info panel instead

                    polygon.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        this.showPropertyInfo(property);
                    });

                    // Hover highlight
                    polygon.on('mouseover', () => {
                        polygon.setStyle({
                            weight: 4,
                            color: '#0d6efd',
                            opacity: 1
                        });
                        try {
                            polygon.bringToFront();
                        } catch (_) {}
                        try {
                            this.map.getContainer().style.cursor = 'pointer';
                        } catch (_) {}
                    });
                    polygon.on('mouseout', () => {
                        const style = this.getPropertyStyle(property);
                        polygon.setStyle({
                            ...style,
                            fill: true,
                            fillOpacity: 0
                        });
                        try {
                            this.map.getContainer().style.cursor = '';
                        } catch (_) {}
                    });

                    this.layers.propertyParcels.addLayer(polygon);
                });
            },

            // Update statistics
            updateStatistics: function() {
                const total = this.propertyData.length;
                // Statistics removed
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

            },

            // Toggle measure tool
            toggleMeasureTool: function() {
                try {
                    if (!this.map) return;
                    // Prefer Geoman's measure toggle if present
                    if (this.map.pm && typeof this.map.pm.toggleMeasure === 'function') {
                        this.map.pm.toggleMeasure();
                        this.showNotification('Measure: click on the map to add points. Double-click to finish.', 'info');
                        return;
                    }
                    // Fallback: simple polyline measuring
                    if (this._measure) {
                        // turn off
                        this.map.off('click', this._measure.onClick);
                        this.map.off('dblclick', this._measure.onDbl);
                        if (this._measure.line) this.map.removeLayer(this._measure.line);
                        if (this._measure.tip) this.map.removeLayer(this._measure.tip);
                        this._measure = null;
                        this.showNotification('Measure ended.', 'info');
                        return;
                    }
                    const points = [];
                    const line = L.polyline([], {
                        color: '#0d6efd',
                        weight: 3
                    }).addTo(this.map);
                    const tip = L.marker(this.map.getCenter(), {
                        interactive: false,
                        opacity: 0.001
                    }).addTo(this.map);
                    const fmt = (m) => m > 1000 ? (m / 1000).toFixed(2) + ' km' : Math.round(m) + ' m';
                    const onClick = (e) => {
                        points.push([e.latlng.lat, e.latlng.lng]);
                        line.addLatLng(e.latlng);
                        if (points.length > 1) {
                            const dist = points.reduce((acc, cur, i) => i ? acc + L.latLng(points[i - 1]).distanceTo(L.latLng(cur)) : 0, 0);
                            tip.bindTooltip('Distance: ' + fmt(dist), {
                                permanent: true,
                                direction: 'top',
                                className: 'leaflet-tooltip-own'
                            }).openTooltip();
                            tip.setLatLng(e.latlng);
                        }
                    };
                    const onDbl = () => {
                        this.map.off('click', onClick);
                        this.map.off('dblclick', onDbl);
                        this._measure = null;
                    };
                    this.map.on('click', onClick);
                    this.map.on('dblclick', onDbl);
                    this._measure = {
                        onClick,
                        onDbl,
                        line,
                        tip
                    };
                    this.showNotification('Measure started. Click to add points, double-click to finish.', 'info');
                } catch (_) {}
            },

            // Add map legend
            addMapLegend: function() {
                if (!this.map) return;
                if (!this._legendControl) {
                    const self = this;
                    this._legendControl = L.control({
                        position: 'bottomright'
                    });
                    this._legendControl.onAdd = function() {
                        const div = L.DomUtil.create('div', 'leaflet-control leaflet-bar');
                        div.id = 'barangay-legend';
                        div.style.maxHeight = '220px';
                        div.style.overflowY = 'auto';
                        div.style.background = 'rgba(255,255,255,0.95)';
                        div.style.padding = '8px 10px';
                        div.style.fontSize = '12px';
                        div.style.lineHeight = '16px';
                        div.style.minWidth = '160px';
                        div.innerHTML = '<strong>Barangays</strong><div class="legend-items"></div>';
                        // prevent scroll from zooming the map
                        L.DomEvent.disableClickPropagation(div);
                        L.DomEvent.disableScrollPropagation(div);
                        return div;
                    };
                    this._legendControl.addTo(this.map);
                }
                this.updateBarangayLegend();
            },

            updateBarangayLegend: function() {
                const container = document.getElementById('barangay-legend');
                if (!container) return;
                const itemsHost = container.querySelector('.legend-items') || container;
                const cmap = this._barangayColorMap || {};
                const entries = Object.entries(cmap);
                if (!entries.length) {
                    itemsHost.innerHTML = '<em class="text-muted">No barangays loaded</em>';
                    return;
                }
                // Build legend content
                const override = this._layerColorOverrides && this._layerColorOverrides.barangayBoundaries;
                const rows = entries.map(([name, color]) => {
                    const safeName = String(name).replace(/[&<>]/g, s => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;'
                    } [s]));
                    const c = override || color;
                    return `<div style="display:flex;align-items:center;gap:8px;margin:3px 0;">
                        <span style="display:inline-block;width:14px;height:14px;background:${c};border:2px solid ${c};"></span>
                        <span>${safeName}</span>
                    </div>`;
                }).join('');
                itemsHost.innerHTML = rows;
            },

            // Floating dialog helpers
            showFloatingDialog: function() {
                const dlg = document.getElementById('floatingDialog');
                if (!dlg) return;
                dlg.style.display = 'block';
                try {
                    const saved = JSON.parse(localStorage.getItem('taxmap_floating_dialog') || '{}');
                    if (saved && typeof saved.left === 'number' && typeof saved.top === 'number') {
                        dlg.style.left = saved.left + 'px';
                        dlg.style.top = saved.top + 'px';
                    }
                    dlg.classList.toggle('collapsed', !!saved.collapsed);
                } catch (_) {}
                this.wireFloatingDialog();
            },
            wireFloatingDialog: function() {
                const dlg = document.getElementById('floatingDialog');
                const header = document.getElementById('floatingDialogHeader');
                const btnClose = document.getElementById('closeDialog');
                const btnMin = document.getElementById('minimizeDialog');
                if (!dlg || !header) return;

                let startX = 0,
                    startY = 0,
                    startLeft = 0,
                    startTop = 0,
                    dragging = false;
                const onMouseDown = (ev) => {
                    ev.preventDefault();
                    // Normalize to current px position to prevent teleport
                    const rect = dlg.getBoundingClientRect();
                    const curLeft = rect.left + window.scrollX;
                    const curTop = rect.top + window.scrollY;
                    dlg.style.left = curLeft + 'px';
                    dlg.style.top = curTop + 'px';
                    dragging = true;
                    startX = ev.clientX;
                    startY = ev.clientY;
                    startLeft = curLeft;
                    startTop = curTop;
                    document.addEventListener('mousemove', onMouseMove);
                    document.addEventListener('mouseup', onMouseUp);
                };
                const onMouseMove = (ev) => {
                    if (!dragging) return;
                    const dx = ev.clientX - startX;
                    const dy = ev.clientY - startY;
                    dlg.style.left = Math.max(10, startLeft + dx) + 'px';
                    dlg.style.top = Math.max(10, startTop + dy) + 'px';
                };
                const onMouseUp = () => {
                    if (!dragging) return;
                    dragging = false;
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                    this.persistDialogState();
                };
                header.onmousedown = onMouseDown;

                if (btnClose) btnClose.onclick = () => {
                    dlg.style.display = 'none';
                    this.persistDialogState();
                };
                if (btnMin) btnMin.onclick = () => {
                    dlg.classList.toggle('collapsed');
                    this.persistDialogState();
                };

                // connect sketch buttons to Geoman
                const enable = (tool) => {
                    if (!this.map.pm) return;
                    this.map.pm.disableDraw();
                    if (tool === 'Polygon') {
                        this.map.pm.enableDraw('Polygon', {
                            pathOptions: {
                                fill: true,
                                fillOpacity: 0
                            }
                        });
                    } else {
                        this.map.pm.enableDraw(tool);
                    }
                };
                const pointBtn = document.getElementById('drawPointBtn');
                const lineBtn = document.getElementById('drawLineBtn');
                const polyBtn = document.getElementById('drawPolyBtn');
                const delBtn = document.getElementById('deleteSketchBtn');
                if (pointBtn) pointBtn.onclick = () => enable('Marker');
                if (lineBtn) lineBtn.onclick = () => enable('Line');
                if (polyBtn) polyBtn.onclick = () => enable('Polygon');
                if (delBtn) delBtn.onclick = () => {
                    if (this.map.pm) this.map.pm.removeLayer();
                };

                const runBtn = document.getElementById('runBuffer');
                const clearBtn = document.getElementById('clearBuffer');
                if (runBtn) runBtn.onclick = () => this.runBufferOperation();
                if (clearBtn) clearBtn.onclick = () => this.clearBufferResults();

                // Selection mode toggle and clear selection
                const selToggle = document.getElementById('selectionModeToggle');
                if (selToggle) {
                    selToggle.checked = !!this._selectMode;
                    selToggle.onchange = () => this.toggleSelectionMode(selToggle.checked);
                }
                const clearSelBtn = document.getElementById('clearSelectionBtn');
                if (clearSelBtn) clearSelBtn.onclick = () => {
                    this._selectedIds = new Set();
                    this.updateSelectionStyles();
                };

                // Sync radio buttons to toggle selection mode automatically
                const modeInteractive = document.getElementById('bufInteractive');
                const modeSelected = document.getElementById('bufSelected');
                if (modeInteractive) modeInteractive.onchange = () => {
                    if (modeInteractive.checked) {
                        this.toggleSelectionMode(false);
                        if (selToggle) selToggle.checked = false;
                    }
                };
                if (modeSelected) modeSelected.onchange = () => {
                    if (modeSelected.checked) {
                        this.toggleSelectionMode(true);
                        if (selToggle) selToggle.checked = true;
                    }
                };
            },
            persistDialogState: function() {
                const dlg = document.getElementById('floatingDialog');
                if (!dlg) return;
                const rect = dlg.getBoundingClientRect();
                const state = {
                    left: rect.left + window.scrollX,
                    top: rect.top + window.scrollY,
                    collapsed: dlg.classList.contains('collapsed')
                };
                localStorage.setItem('taxmap_floating_dialog', JSON.stringify(state));
            },
            // Draw Shapes panel logic
            toggleDrawShapesPanel: function(show) {
                const panel = document.getElementById('drawShapesPanel');
                if (!panel) return;
                panel.style.display = show ? 'block' : 'none';
                if (show) this.wireDrawShapesPanel();
            },
            wireDrawShapesPanel: function() {
                if (this._wiredDrawShapes) return;
                this._wiredDrawShapes = true;
                const panel = document.getElementById('drawShapesPanel');
                const header = document.getElementById('drawShapesHeader');
                if (header && panel) {
                    let sx = 0,
                        sy = 0,
                        sl = 0,
                        st = 0,
                        dragging = false;
                    const onDown = (e) => {
                        dragging = true;
                        e.preventDefault();
                        // Compute rects relative to container since panel is positioned inside map-container
                        const container = panel.parentElement;
                        const pr = panel.getBoundingClientRect();
                        const cr = container.getBoundingClientRect();
                        const curLeft = pr.left - cr.left + container.scrollLeft;
                        const curTop = pr.top - cr.top + container.scrollTop;
                        // Lock current pixel size and position to avoid reflow/stretch while dragging
                        panel.style.width = pr.width + 'px';
                        panel.style.transform = 'none';
                        panel.style.left = curLeft + 'px';
                        panel.style.top = curTop + 'px';
                        panel.style.margin = '0';
                        // Start deltas from mouse down point
                        sx = e.clientX;
                        sy = e.clientY;
                        sl = curLeft;
                        st = curTop;
                        document.addEventListener('mousemove', onMove);
                        document.addEventListener('mouseup', onUp);
                    };
                    const onMove = (e) => {
                        if (!dragging) return;
                        const container = panel.parentElement;
                        const maxLeft = Math.max(10, (container.clientWidth || 0) - (panel.offsetWidth || 0) - 10);
                        const maxTop = Math.max(10, (container.clientHeight || 0) - (panel.offsetHeight || 0) - 10);
                        const nextLeft = Math.min(maxLeft, Math.max(10, sl + (e.clientX - sx)));
                        const nextTop = Math.min(maxTop, Math.max(70, st + (e.clientY - sy)));
                        panel.style.left = nextLeft + 'px';
                        panel.style.top = nextTop + 'px';
                    };
                    const onUp = () => {
                        dragging = false;
                        document.removeEventListener('mousemove', onMove);
                        document.removeEventListener('mouseup', onUp);
                    };
                    header.onmousedown = onDown;
                }
                const strokeWidth = document.getElementById('strokeWidthInput');
                const dashArray = document.getElementById('dashArrayInput');
                const strokeColor = document.getElementById('strokeColorInput');
                const fillColor = document.getElementById('fillColorInput');
                const fillOpacity = document.getElementById('fillOpacityInput');
                const currentStyle = () => ({
                    color: strokeColor?.value || '#00aaff',
                    weight: parseInt(strokeWidth?.value || '3', 10) || 3,
                    dashArray: (dashArray?.value || '').trim(),
                    fill: true,
                    fillColor: fillColor?.value || '#00aaff',
                    fillOpacity: parseFloat(fillOpacity?.value || '0.2') || 0,
                });

                const stopDrawing = () => {
                    try {
                        this.map.pm && this.map.pm.disableDraw();
                    } catch (_) {}
                };
                document.querySelectorAll('#drawShapesPanel [data-draw]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const tool = btn.getAttribute('data-draw');
                        stopDrawing();
                        if (!this.map.pm) return;
                        const opts = {
                            pathOptions: currentStyle()
                        };
                        if (tool === 'Marker') this.map.pm.enableDraw('Marker');
                        else if (tool === 'Line') this.map.pm.enableDraw('Line', opts);
                        else if (tool === 'Rectangle') this.map.pm.enableDraw('Rectangle', opts);
                        else if (tool === 'Circle') this.map.pm.enableDraw('Circle', opts);
                        else if (tool === 'Polygon') this.map.pm.enableDraw('Polygon', {
                            ...opts,
                            finishOn: 'dblclick'
                        });
                    });
                });
                const btnEdit = document.getElementById('btnEditMode');
                const btnFinish = document.getElementById('btnFinishMode');
                const btnDelete = document.getElementById('btnDeleteSelected');
                const btnDeleteAll = document.getElementById('btnDeleteAll');
                if (btnEdit) btnEdit.onclick = () => {
                    try {
                        this._sketchLayer.eachLayer(l => {
                            if (l.pm && l.pm.enable) l.pm.enable();
                        });
                    } catch (_) {}
                };
                if (btnFinish) btnFinish.onclick = () => {
                    try {
                        this._sketchLayer.eachLayer(l => {
                            if (l.pm && l.pm.disable) l.pm.disable();
                        });
                    } catch (_) {}
                };
                if (btnDelete) btnDelete.onclick = () => {
                    try {
                        if (this._selectedSketch) {
                            this._sketchLayer.removeLayer(this._selectedSketch);
                            this._selectedSketch = null;
                            return;
                        }
                        // fallback: remove last layer
                        let last = null;
                        this._sketchLayer.eachLayer(l => last = l);
                        if (last) this._sketchLayer.removeLayer(last);
                    } catch (_) {}
                };
                if (btnDeleteAll) btnDeleteAll.onclick = () => {
                    try {
                        this._selectedSketch = null;
                        this._sketchLayer.clearLayers();
                    } catch (_) {}
                };

                // Move new drawings into sketch layer and apply current style
                const applyStyle = (layer, st) => {
                    try {
                        if (layer.setStyle) layer.setStyle(st);
                        layer._baseStyle = {
                            ...(layer._baseStyle || {}),
                            ...st
                        };
                    } catch (_) {}
                };
                const attachSelectable = (layer) => {
                    try {
                        layer.on('click', () => {
                            try {
                                if (this._selectedSketch && this._selectedSketch !== layer) {
                                    if (this._selectedSketch._baseStyle && this._selectedSketch.setStyle) this._selectedSketch.setStyle(this._selectedSketch._baseStyle);
                                }
                                this._selectedSketch = layer;
                                if (layer._baseStyle && layer.setStyle) layer.setStyle({
                                    ...layer._baseStyle,
                                    color: '#ff9800'
                                });
                            } catch (_) {}
                        });
                    } catch (_) {}
                };
                this.map.on('pm:create', (e) => {
                    try {
                        if (!e.layer) return;
                        const st = currentStyle();
                        applyStyle(e.layer, st);
                        attachSelectable(e.layer);
                        this._sketchLayer.addLayer(e.layer);
                    } catch (_) {}
                });

                // Live style updates
                [strokeWidth, dashArray, strokeColor, fillColor, fillOpacity].forEach(inp => {
                    if (!inp) return;
                    const apply = () => {
                        const st = currentStyle();
                        this._sketchLayer.eachLayer(l => {
                            if (l.setStyle) l.setStyle(st);
                        });
                    };
                    inp.addEventListener('input', apply);
                    inp.addEventListener('change', apply);
                });

                // KML import/export (requires togeojson/tokml on page)
                const kmlIn = document.getElementById('kmlFileInput');
                const btnLoad = document.getElementById('btnLoadKml');
                const btnSave = document.getElementById('btnSaveKml');
                if (btnLoad) btnLoad.onclick = () => kmlIn && kmlIn.click();
                if (kmlIn) kmlIn.onchange = async (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    try {
                        const text = await file.text();
                        if (window.toGeoJSON && window.DOMParser) {
                            const dom = new DOMParser().parseFromString(text, 'text/xml');
                            const gj = toGeoJSON.kml(dom);
                            const st = currentStyle();
                            L.geoJSON(gj).eachLayer(l => {
                                applyStyle(l, st);
                                attachSelectable(l);
                                this._sketchLayer.addLayer(l);
                            });
                        } else {
                            this.showNotification('KML import requires togeojson. Skipping.', 'error');
                        }
                    } catch (err) {
                        console.warn(err);
                        this.showNotification('Failed to load KML', 'error');
                    }
                    e.target.value = '';
                };
                if (btnSave) btnSave.onclick = () => {
                    try {
                        const gj = this._sketchLayer.toGeoJSON();
                        const kmlFn = window.toKml || window.tokml || window.toKML || window.toKml;
                        if (kmlFn) {
                            const xml = kmlFn(gj);
                            const blob = new Blob([xml], {
                                type: 'application/vnd.google-earth.kml+xml'
                            });
                            const a = document.createElement('a');
                            a.href = URL.createObjectURL(blob);
                            a.download = 'sketches.kml';
                            a.click();
                        } else {
                            this.showNotification('KML export requires tokml. Falling back to GeoJSON.', 'info');
                            const dataStr = 'data:application/json;charset=utf-8,' + encodeURIComponent(JSON.stringify(gj));
                            const a = document.createElement('a');
                            a.href = dataStr;
                            a.download = 'sketches.geojson';
                            a.click();
                        }
                    } catch (err) {
                        console.warn(err);
                        this.showNotification('Failed to export KML', 'error');
                    }
                };
            },
            runBufferOperation: function() {
                try {
                    if (typeof turf === 'undefined') {
                        this.showNotification('Buffer requires Turf.js. Please check network.', 'error');
                        return;
                    }
                    const dist = parseFloat(document.getElementById('bufferDistance').value || '0');
                    if (!isFinite(dist) || dist <= 0) {
                        this.showNotification('Enter a valid distance.', 'error');
                        return;
                    }
                    const unit = document.querySelector('input[name="bufferUnits"]:checked')?.value || 'meters';
                    const mode = document.querySelector('input[name="bufferMode"]:checked')?.value || 'interactive';
                    const selLayer = document.getElementById('bufferSelectionLayer')?.value || 'propertyParcels';

                    const features = [];
                    if (mode === 'interactive') {
                        // collect current temporary drawings (Geoman layers that are not groups)
                        if (this.map && this.map.pm && this.map.pm.getGeomanLayers) {
                            this.map.pm.getGeomanLayers().forEach(l => {
                                try {
                                    const gj = l.toGeoJSON();
                                    if (gj && (gj.type === 'Feature' || gj.type === 'FeatureCollection')) {
                                        if (gj.type === 'Feature') features.push(gj);
                                        else features.push(...gj.features);
                                    }
                                } catch (_) {}
                            });
                        }
                    } else {
                        // Selected features from one of our layers
                        const ids = Array.from(this._selectedIds || []);
                        if (ids.length === 0) {
                            this.showNotification('No features selected.', 'error');
                            return;
                        }
                        // Build GeoJSON from internal data
                        const rows = selLayer === 'propertyParcels' ? (Array.isArray(this._mergedData) ? this._mergedData : this.propertyData) :
                            selLayer === 'subdivisionBoundaries' ? (this.customSubdivisions || []) :
                            (this.customBarangays || []);
                        ids.forEach(id => {
                            const f = rows.find(r => String(r.id) === String(id));
                            if (!f) return;
                            if (f.coordinates) {
                                const coords = [f.coordinates.map(c => [c[1], c[0]])];
                                features.push({
                                    type: 'Feature',
                                    properties: {
                                        id: f.id
                                    },
                                    geometry: {
                                        type: 'Polygon',
                                        coordinates: coords
                                    }
                                });
                            } else if (f.coords) {
                                const coords = [f.coords.map(c => [c[1], c[0]])];
                                features.push({
                                    type: 'Feature',
                                    properties: {
                                        id: f.id
                                    },
                                    geometry: {
                                        type: 'Polygon',
                                        coordinates: coords
                                    }
                                });
                            }
                        });
                    }

                    if (features.length === 0) {
                        this.showNotification('Nothing to buffer.', 'error');
                        return;
                    }

                    // Run buffer on union of features
                    let out = null;
                    try {
                        const fc = turf.featureCollection(features);
                        const unioned = features.length > 1 ? features.reduce((acc, f) => acc ? turf.union(acc, f) : f, null) : features[0];
                        out = turf.buffer(unioned || fc, dist, {
                            units: unit
                        });
                    } catch (e) {
                        console.warn('Buffer failed', e);
                        this.showNotification('Buffer failed. Check geometry.', 'error');
                        return;
                    }
                    this.renderBufferResult(out);
                    this.showNotification('Buffer created.', 'success');
                } catch (e) {
                    console.error(e);
                    this.showNotification('Buffer error.', 'error');
                }
            },
            clearBufferResults: function() {
                if (this._bufferLayer) this._bufferLayer.clearLayers();
                this._selectedIds = new Set();
                this.updateSelectionStyles();
                this.showNotification('Buffer results cleared.', 'info');
            },
            renderBufferResult: function(geojson) {
                if (!this._bufferLayer) return;
                this._bufferLayer.clearLayers();
                try {
                    L.geoJSON(geojson, {
                        style: {
                            color: '#0d6efd',
                            weight: 2,
                            fill: true,
                            fillOpacity: 0
                        }
                    }).addTo(this._bufferLayer);
                } catch (e) {
                    console.warn(e);
                }
            },
            toggleSelectionMode: function(on) {
                this._selectMode = !!on;
                this._selectedIds = new Set();
                this.updateSelectionStyles();
                this.showNotification(this._selectMode ? 'Selection mode ON. Click features to select.' : 'Selection mode OFF.', 'info');
            },
            updateSelectionStyles: function() {
                // Re-render parcels to reflect selection if needed
                this.renderProperties();
                // For custom barangays/subdivisions, redraw custom layers
                this.renderCustomBoundaries();
                const label = document.getElementById('selectedCountLabel');
                if (label) label.textContent = `Selected: ${this._selectedIds ? this._selectedIds.size : 0}`;
            },

            // Export visible data
            exportVisibleData: function() {
                this.showLoading(true);

                const bounds = this.map.getBounds();
                const rows = Array.isArray(this._mergedData) ? this._mergedData : this.propertyData;
                const visibleProperties = rows.filter(property => {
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

                const exportFileDefaultName = `iriga-tax-map-${new Date().toISOString().slice(0, 10)}-${visibleProperties.length}properties.geojson`;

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
                window.open(`${this.config.baseUrl}tax-mapping/properties/${propertyId}`, '_blank');
            },

            // View payment history
            viewPaymentHistory: function(propertyId) {
                window.open(`${this.config.baseUrl}public/owner/payments/${propertyId}`, '_blank');
            },

            // Show/hide loading spinner
            showLoading: function(show) {
                const el = document.getElementById('loadingSpinner');
                if (!el) return; // no-op when spinner is not present
                el.style.display = show ? 'block' : 'none';
            }
        };

        // Note: Initialization is handled by the plugin loader above
    </script>
</body>

</html>