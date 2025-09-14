<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAssess Mapping</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/favicon.ico') ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- App CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-enhanced.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-page.css') ?>">

    <script>
        // Runtime config
        window.BASE_URL = '<?= base_url() ?>';
        window.GOOGLE_KEY = '<?= htmlspecialchars(getenv('GOOGLE_MAPS_API_KEY') ?: '', ENT_QUOTES, 'UTF-8') ?>';
        window.DEFAULT_BASEMAP = '<?= htmlspecialchars(getenv('MAP_DEFAULT_BASEMAP') ?: '', ENT_QUOTES, 'UTF-8') ?>';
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
            <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" alt="iAssess"
                style="height:28px;width:auto;" />
            <h1 class="m-0 fs-5">iAssess Mapping</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Header search (Google Places) -->
            <div class="me-2" style="min-width:360px;">
                <div class="input-group input-group-sm" id="gmHeaderSearchGroup">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" id="gmHeaderSearch" class="form-control" placeholder="Search place or address"
                        autocomplete="off">
                    <button class="btn btn-outline-light" id="gmHeaderClear" type="button" title="Clear"><i
                            class="fas fa-times"></i></button>
                </div>
            </div>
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
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                    style="width:32px;height:32px;">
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
                <button id="toggleSidebar" class="btn btn-sm btn-outline-secondary" title="Collapse/Expand Sidebar"><i
                        class="fas fa-bars"></i></button>
            </div>

            <div class="d-grid gap-2">
                <button id="menuDrawShapes" class="btn btn-primary btn-sm"><i class="fas fa-draw-polygon me-1"></i> Draw
                    Shapes</button>
            </div>

        </div>

        <!-- Map Container -->
        <div class="map-container">
            <div id="map"></div>
            <div id="coordReadout" class="coord-readout small text-bg-light border rounded px-2 py-1"
                style="position:absolute;left:10px;bottom:10px;z-index:500;display:none;pointer-events:none;">
                <span id="coordLat">0.00000</span>, <span id="coordLng">0.00000</span>
                <span class="text-muted ms-2">|</span>
                <span class="text-muted ms-2">~<span id="coordScale">0</span> m / 100 px</span>
            </div>

            <!-- Draw Shapes Floating Panel -->
            <div id="drawShapesPanel" class="draw-shapes-panel" style="display:none;">
                <div class="draw-shapes-header" id="drawShapesHeader">
                    <strong>Draw Shapes</strong>
                    <div class="d-flex align-items-center gap-1">
                        <button class="btn btn-sm btn-light" id="minimizeDrawShapesPanel" title="Minimize"><i
                                class="fas fa-window-minimize"></i></button>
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



            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner"></div>
                <div class="mt-2">Loading map data...</div>
            </div>

            <!-- Property Info Panel removed: using anchored panels instead -->
        </div>
    </div>

    <!-- JavaScript Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<script src="<?= base_url('public/asset/js/taxmap.js') ?>"></script>