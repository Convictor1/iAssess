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

    <!-- Leaflet and Geoman CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.css" />

    <!-- App CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-enhanced.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-page.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/tax-mapping-basemap.css') ?>">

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



            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner"></div>
                <div class="mt-2">Loading map data...</div>
            </div>

            <!-- Property Info Panel removed: using anchored panels instead -->
        </div>
    </div>

    <!-- Property Info Modal -->
    <div class="modal fade" id="propertyInfoModal" tabindex="-1" aria-labelledby="propertyInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="propertyInfoModalLabel">Property Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Location</label>
                                <p id="modalLocation" class="form-control-static mb-0"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Coordinates</label>
                                <p id="modalCoordinates" class="form-control-static mb-0 font-monospace"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Area</label>
                                <p id="modalArea" class="form-control-static mb-0"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Property Type</label>
                                <p id="modalPropertyType" class="form-control-static mb-0"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Drawing Tools -->
                    <div class="mt-3 border-top pt-3">
                        <label class="form-label fw-bold">Drawing Tools</label>
                        <div class="btn-group w-100">
                            <button class="btn btn-outline-secondary btn-sm" data-draw-tool="Marker">
                                <i class="fas fa-map-marker-alt"></i> Marker
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" data-draw-tool="Polygon">
                                <i class="fas fa-draw-polygon"></i> Polygon
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" data-draw-tool="Rectangle">
                                <i class="far fa-square"></i> Rectangle
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" data-draw-tool="Circle">
                                <i class="far fa-circle"></i> Circle
                            </button>
                        </div>
                    </div>

                    <!-- Style Controls -->
                    <div class="mt-3" id="styleControls">
                        <label class="form-label fw-bold">Style Options</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Stroke</span>
                                    <input type="color" class="form-control form-control-color" id="modalStrokeColor" value="#00aaff">
                                    <input type="number" class="form-control" id="modalStrokeWidth" value="2" min="1" max="10">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Fill</span>
                                    <input type="color" class="form-control form-control-color" id="modalFillColor" value="#00aaff">
                                    <input type="range" class="form-range" id="modalFillOpacity" min="0" max="1" step="0.1" value="0.2">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger" id="modalDeleteShape" style="display:none;">Delete Shape</button>
                    <button type="button" class="btn btn-primary" id="modalEditProperty">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@latest/dist/leaflet-geoman.min.js"></script>
    <script src="https://unpkg.com/leaflet.gridlayer.googlemutant@latest/dist/Leaflet.GoogleMutant.js"></script>
    <script src="<?= base_url('public/asset/js/taxmap.js') ?>"></script>

</body>

</html>