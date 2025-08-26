<?php /* @var array $user @var array $stats @var array $assignedTransactions @var array $assignedAppointments @var array $assessments @var array $notifications @var array $recentAssessments @var array $documentsToVerify @var array $transactionTypes */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office of the City Assessor - iAssess</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/assessor.css') ?>">

    <!-- Mapbox API -->
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet" />
    <!-- Mapbox Drawing Tools -->
    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-draw/v1.4.6/mapbox-gl-draw.js"></script>
    <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-draw/v1.4.6/mapbox-gl-draw.css"
        type="text/css">
    <!-- Turf.js for geometric calculations -->
    <script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>
    <!-- Mapbox GL Supported plugin for better error handling -->
    <script
        src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-supported/v1.5.4/mapbox-gl-supported.js"></script>
    <!-- Chart.js for dashboard charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- FullCalendar for appointments calendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <style>
        .clickable-row:hover {
            background-color: #f8f9fa !important;
        }

        .transaction-details-row {
            background-color: #f8f9fa;
        }

        .transaction-details-row .card {
            border: none;
            box-shadow: none;
        }

        .transaction-details-row .card-body {
            padding: 1rem;
        }

        .transaction-details-row h6 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .transaction-details-row .table-sm td {
            padding: 0.25rem 0.5rem;
            border: none;
            font-size: 0.875rem;
        }

        /* Global Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }

        .loading-overlay.show {
            display: flex;
        }

        .loading-content {
            background: white;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 300px;
            width: 90%;
        }


        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* Property Assessment Enhancements */
        .hover-shadow:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
            transition: all 0.3s ease;
        }

        .property-info-header {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            transition: background-color 0.3s ease;
        }

        .assessment-form-section {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-label.fw-bold {
            color: #495057;
            font-size: 0.9rem;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
        }

        .assessment-status-badge {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
        }

        /* Enhanced Dashboard Cards */
        .card.border-0.shadow-sm {
            transition: all 0.3s ease;
        }

        .card.border-0.shadow-sm:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
        }

        /* Property Grid Enhancements */
        .property-type-badge .badge {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .property-location,
        .property-owner,
        .property-details,
        .property-values {
            border-left: 3px solid transparent;
            padding-left: 0.5rem;
        }

        .property-location {
            border-left-color: #dc3545;
        }

        .property-owner {
            border-left-color: #007bff;
        }

        .property-details {
            border-left-color: #17a2b8;
        }

        .property-values {
            border-left-color: #28a745;
        }

        .loading-subtext {
            color: #666;
            font-size: 14px;
            line-height: 1.4;
        }

        /* Enhanced Property View Modal Styles */
        .property-view-carousel {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }



        /* Dashboard Tab Styles */
        .dashboard-tab-content {
            display: none;
        }

        .dashboard-tab-content.active {
            display: block;
        }

        .nav-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }

        .nav-tab {
            background: none;
            border: none;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            color: #6c757d;
            cursor: pointer;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-tab:hover {
            color: #495057;
            background-color: #f8f9fa;
        }

        .nav-tab.active {
            color: #007bff;
            background-color: #fff;
            border-bottom: 3px solid #007bff;
        }

        /* Tab Content Styles */
        .tab-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }

        .tab-header h3 {
            margin: 0;
            color: #495057;
            font-weight: 600;
        }

        .tab-actions {
            display: flex;
            gap: 10px;
        }

        /* Assessment, Document, Transaction, and Appointment Stats Grid */
        .assessment-stats-grid,
        .document-stats-grid,
        .transaction-stats-grid,
        .appointment-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        /* Detail Cards */
        .detail-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .detail-card h4 {
            margin: 0 0 20px 0;
            color: #495057;
            font-weight: 600;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }

        /* Document Types Grid */
        .document-types-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .document-type-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .document-type-card:hover {
            border-color: #007bff;
            background: #fff;
        }

        .document-type-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #007bff;
        }

        .document-type-name {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }

        .document-type-count {
            font-size: 1.5rem;
            font-weight: 700;
            color: #007bff;
        }

        /* KPI Grid - Multi-channel Style */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .kpi-card {
            background: white;
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .kpi-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 8px;
            line-height: 1;
        }

        .kpi-label {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Chart and Data Table Row */
        .chart-data-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .chart-panel {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .chart-header h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #495057;
            margin: 0 0 8px 0;
        }

        .chart-header p {
            color: #6c757d;
            margin: 0 0 25px 0;
            font-size: 0.9rem;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        .data-panel {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .data-header h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #495057;
            margin: 0 0 8px 0;
        }

        .data-header p {
            color: #6c757d;
            margin: 0 0 25px 0;
            font-size: 0.9rem;
        }

        .data-table {
            max-height: 300px;
            overflow-y: auto;
        }

        .data-table .table {
            margin: 0;
        }

        .data-table .table th {
            border: none;
            padding: 12px 8px;
            font-weight: 600;
            color: #495057;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .data-table .table td {
            border: none;
            padding: 12px 8px;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .data-table .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .chart-header h3 {
            margin: 0 0 10px 0;
            color: #495057;
            font-weight: 600;
        }

        .chart-header p {
            color: #6c757d;
            margin: 0 0 20px 0;
            font-size: 14px;
        }

        .market-value {
            margin-bottom: 20px;
            text-align: center;
        }

        .market-value .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #007bff;
            margin-right: 10px;
        }

        .market-value .change {
            font-size: 14px;
            font-weight: 500;
        }

        /* Bottom Row */
        .bottom-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 25px;
        }

        .status-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .status-header h3 {
            margin: 0;
            color: #495057;
            font-weight: 600;
        }

        .status-actions {
            display: flex;
            gap: 10px;
        }

        .status-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 20px;
        }

        .visitor-charts {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .visitor-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .visitor-card h4 {
            margin: 0 0 15px 0;
            color: #495057;
            font-weight: 600;
        }

        .donut-chart {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto;
        }

        .chart-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .percentage,
        .visits {
            font-size: 1.2rem;
            font-weight: 700;
            color: #007bff;
        }

        .todo-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .todo-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .todo-header h3 {
            margin: 0;
            color: #495057;
            font-weight: 600;
        }

        .todo-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .todo-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #dee2e6;
        }

        .todo-item.completed {
            border-left-color: #28a745;
            background: #f8fff9;
        }

        .todo-item.pending {
            border-left-color: #ffc107;
            background: #fffdf8;
        }

        .todo-item input[type="checkbox"] {
            margin: 0;
        }

        .todo-text {
            flex: 1;
            color: #495057;
            font-weight: 500;
        }

        .todo-date {
            color: #6c757d;
            font-size: 14px;
            min-width: 80px;
        }

        .todo-status {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .todo-status.done {
            background: #d4edda;
            color: #155724;
        }

        .todo-status.due {
            background: #fff3cd;
            color: #856404;
        }

        /* Reports Grid */
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .report-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .report-header h4 {
            margin: 0;
            color: #495057;
            font-weight: 600;
        }

        .report-header i {
            font-size: 1.5rem;
        }

        .report-content p {
            color: #6c757d;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .report-actions {
            display: flex;
            gap: 10px;
        }

        /* Report Charts */
        .report-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
        }

        .report-charts .chart-container {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .report-charts .chart-container h4 {
            margin: 0 0 20px 0;
            color: #495057;
            font-weight: 600;
            text-align: center;
        }

        /* Loading States */
        .loading-item {
            text-align: center;
            color: #6c757d;
            padding: 20px;
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-data-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {

            .kpi-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .kpi-card {
                padding: 20px 16px;
            }

            .kpi-value {
                font-size: 2rem;
            }

            .chart-panel,
            .data-panel {
                padding: 20px;
            }

            .assessment-stats-grid,
            .document-stats-grid,
            .reports-grid {
                grid-template-columns: 1fr;
            }

            .nav-tabs {
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav-tab {
                padding: 8px 16px;
                font-size: 13px;
            }

            .tab-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        .property-view-carousel .carousel-item {
            height: 350px;
        }

        .property-view-image {
            transition: transform 0.3s ease;
        }

        .property-view-carousel:hover .property-view-image {
            transform: scale(1.02);
        }

        .property-view-carousel .carousel-control-prev,
        .property-view-carousel .carousel-control-next {
            width: 45px;
            height: 45px;
            background: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 15px;
        }

        .property-view-carousel .carousel-control-prev-icon,
        .property-view-carousel .carousel-control-next-icon {
            width: 20px;
            height: 20px;
        }

        .info-section {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #dee2e6;
        }

        .info-section:hover {
            background: #e9ecef;
            border-left-color: #007bff;
        }

        .assessment-history {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
        }

        .assessment-item {
            background: white;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .assessment-item:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .property-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 15px;
        }

        .image-section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .property-info {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Property Card Image Carousel Styles */
        .property-image-display {
            position: relative;
        }

        .property-image-display .carousel {
            height: 180px;
        }

        .property-image-display .carousel-item {
            height: 180px;
        }

        .property-card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .property-image-display:hover .property-card-image {
            transform: scale(1.05);
        }

        .property-image-display .carousel-control-prev,
        .property-image-display .carousel-control-next {
            width: 35px;
            height: 35px;
            background: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 8px;
        }

        .property-image-display .carousel-control-prev-icon,
        .property-image-display .carousel-control-next-icon {
            width: 16px;
            height: 16px;
        }

        .image-counter {
            z-index: 10;
        }

        /* Enhanced card hover effects */
        .card.hover-shadow:hover .property-image-display .carousel-control-prev,
        .card.hover-shadow:hover .property-image-display .carousel-control-next {
            background: rgba(0, 0, 0, 0.8);
        }
    </style>

    <style>
        /* Card/tile styling for property view modal */
        .view-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        }

        .tile-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .metric-tile {
            background: #f8f9fc;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .metric-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: #212529;
        }

        .metric-label {
            font-size: .8rem;
            color: #6c757d;
            margin-top: 2px;
        }

        @media (max-width: 768px) {
            .tile-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>
    <div class="notification-center" id="notificationCenter"></div>

    <!-- Global Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-text">Loading...</div>
            <div class="loading-subtext">Please wait while we process your request.</div>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Header -->
        <header class="assessor-header">
            <div>
                <h1> Office of the City Assessor</h1>
                <div class="office-info">
                    <div class="office-name">Iriga City Government</div>
                    <div class="office-subtitle">Transaction Management Division</div>
                </div>
            </div>
            <div class="header-center">
                <div class="header-clock" id="headerClock">Loading...</div>
            </div>
            <div class="header-actions">
                <div class="notification-dropdown">
                    <button class="notification-btn" onclick="toggleNotificationDropdown()">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge"
                            id="notificationCount"><?= count($notifications ?? []) ?></span>
                    </button>
                    <div class="notification-dropdown-menu" id="notificationDropdownMenu">
                        <div class="notification-header">
                            <h4>Notifications</h4>
                            <button class="mark-all-read" onclick="markAllAsRead()">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <?php if (!empty($notifications)): ?>
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="notification-item <?= $notification['type'] ?? 'info' ?> <?= $notification['is_read'] ? '' : 'unread' ?>"
                                        onclick="showAdvancedNotification('<?= esc($notification['title']) ?>', '<?= esc($notification['message']) ?>', '<?= esc($notification['type']) ?>')">
                                        <div class="notification-icon">
                                            <i
                                                class="fas fa-<?= $notification['type'] === 'success' ? 'check-circle' : ($notification['type'] === 'warning' ? 'exclamation-triangle' : ($notification['type'] === 'error' ? 'exclamation-circle' : 'info-circle')) ?>"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title"><?= esc($notification['title']) ?></div>
                                            <div class="notification-message"><?= esc($notification['message']) ?></div>
                                            <div class="notification-time">
                                                <?= time_elapsed_string($notification['created_at']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notification-item info">
                                    <div class="notification-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">No Notifications</div>
                                        <div class="notification-message">You have no notifications at this time.</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="notification-footer">
                            <a href="#" onclick="viewAllNotifications()">View all notifications</a>
                        </div>
                    </div>
                </div>
                <button class="tax-mapping-btn" onclick="openTaxMapping()" title="Tax Mapping">
                    <i class="fas fa-map"></i>
                </button>
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>
                <div class="profile-dropdown">
                    <div class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar">
                            <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                            <div class="user-status online" id="userStatus"></div>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?></div>
                            <div class="user-role"><?= esc($user['position'] ?? 'Assessor') ?></div>
                        </div>
                        <i class="fas fa-chevron-down profile-dropdown-arrow"></i>
                    </div>
                    <div class="profile-dropdown-menu" id="profileDropdownMenu">
                        <div class="dropdown-item" onclick="openModal('profileEditModal')">
                            <i class="fas fa-edit"></i>
                            <span>Edit Profile</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-item" onclick="showHelp()">
                            <i class="fas fa-question-circle"></i>
                            <span>Help & Support</span>
                        </div>
                        <div class="dropdown-item" onclick="logout()">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Sidebar -->
        <nav class="sidebar assessor-sidebar">
            <div class="sidebar-header">
                <h2></i> iAssess</h2>
                <p>City Assessor Office</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('dashboard-section')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>

                <!-- ASSESSOR FUNCTIONS Section -->
                <div class="nav-section">
                    <div class="nav-section-title">ASSESSOR FUNCTIONS</div>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('transactions-section')">
                            <i class="fas fa-exchange-alt"></i>
                            Active Transactions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('property-owners-section')">
                            <i class="fas fa-users"></i>
                            Property Owners
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('appointments-section')">
                            <i class="fas fa-calendar-check"></i>
                            Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('documents-section')">
                            <i class="fas fa-file-alt"></i>
                            Document Verification
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('assessments-section')">
                            <i class="fas fa-balance-scale"></i>
                            Property Assessments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('tools-section')">
                            <i class="fas fa-tools"></i>
                            Assessor Tools
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('reports-section')">
                            <i class="fas fa-chart-bar"></i>
                            Reports & Analytics
                        </a>
                    </li>
                </div>

                <!-- SYSTEM MANAGEMENT Section -->
                <div class="nav-section">
                    <div class="nav-section-title">SYSTEM MANAGEMENT</div>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('settings-section')">
                            <i class="fas fa-cog"></i>
                            Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('profile-section')">
                            <i class="fas fa-user-edit"></i>
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('help-section')">
                            <i class="fas fa-question-circle"></i>
                            Help & Support
                        </a>
                    </li>
                </div>
            </ul>
        </nav>
        <!-- Main Content -->
        <main class="main-content assessor-main">
            <!-- Dashboard Section -->
            <section id="dashboard-section" class="content-section active">




                <!-- Navigation Tabs -->
                <div class="nav-tabs">
                    <button class="nav-tab active" onclick="showDashboardTab('overview')">Overview</button>
                    <button class="nav-tab" onclick="showDashboardTab('assessments')">Assessments</button>
                    <button class="nav-tab" onclick="showDashboardTab('transactions')">Transactions</button>
                    <button class="nav-tab" onclick="showDashboardTab('appointments')">Appointments</button>
                    <button class="nav-tab" onclick="showDashboardTab('documents')">Documents</button>
                    <button class="nav-tab" onclick="showDashboardTab('reports')">Reports</button>
                </div>

                <!-- Overview Tab Content -->
                <div id="overview-tab" class="dashboard-tab-content active">
                    <!-- Key Performance Indicators (KPIs) -->
                    <div class="kpi-grid">
                        <div class="kpi-card">
                            <div class="kpi-value" id="pendingAssessments">Loading...</div>
                            <div class="kpi-label">Pending Assessments</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-value" id="activeTransactions">Loading...</div>
                            <div class="kpi-label">Active Transactions</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-value" id="pendingAppointments">Loading...</div>
                            <div class="kpi-label">Pending Appointments</div>
                        </div>
                        <div class="kpi-card">
                            <div class="kpi-value" id="totalUsers">Loading...</div>
                            <div class="kpi-label">Total Users</div>
                        </div>
                    </div>

                    <!-- Main Chart and Data Table Row -->
                    <div class="chart-data-row">
                        <!-- Main Chart (Left Panel) -->
                        <div class="chart-panel">
                            <div class="chart-header">
                                <h3>Assessment Performance Overview</h3>
                                <p>Daily assessment processing and completion rates</p>
                            </div>
                            <div class="chart-container">
                                <canvas id="assessmentChart" width="400" height="200"></canvas>
                            </div>
                        </div>

                        <!-- Data Table (Right Panel) -->
                        <div class="data-panel">
                            <div class="data-header">
                                <h3>Recent Activity</h3>
                                <p>Latest assessments and transactions</p>
                            </div>
                            <div class="data-table">
                                <table class="table table-hover" id="recentActivityTable">
                                    <thead>
                                        <tr>
                                            <th>Activity</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentActivityTableBody">
                                        <tr>
                                            <td colspan="4" class="text-center">Loading recent activity...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Charts and Analytics Row -->
                    <div class="charts-row">
                        <!-- Assessment Performance Chart -->
                        <div class="chart-card">
                            <div class="chart-header">
                                <h3>Assessment Performance</h3>
                                <p>Weekly Assessment Processing for City Assessor Team</p>
                            </div>
                            <div class="chart-container">
                                <canvas id="assessmentChart" width="400" height="200"></canvas>
                            </div>
                        </div>

                        <!-- Property Overview -->
                        <div class="chart-card">
                            <div class="chart-header">
                                <h3>Property Overview</h3>
                                <p>Assessment Trends by Property Type</p>
                            </div>
                            <div class="market-value">
                                <span class="value" id="totalMarketValue">₱0.00</span>
                                <span class="change text-success" id="marketValueChange">--</span>
                            </div>
                            <div class="chart-container">
                                <canvas id="propertyChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Status Summary and Todo Row -->
                    <div class="bottom-row">
                        <!-- Assessment Summary -->
                        <div class="status-card">
                            <div class="status-header">
                                <h3>Total Assessments</h3>
                                <div class="status-actions">
                                    <button class="btn btn-sm btn-outline-secondary"
                                        onclick="exportDashboardData('assessments')">Export</button>
                                    <button class="btn btn-sm btn-outline-secondary"
                                        onclick="printDashboardData('assessments')">Print</button>
                                </div>
                            </div>
                            <div class="status-value" id="totalAssessments">Loading...</div>
                            <div class="status-chart">
                                <canvas id="summaryChart" width="300" height="100"></canvas>
                            </div>
                        </div>

                        <!-- Assessment Types -->
                        <div class="visitor-charts">
                            <div class="visitor-card">
                                <h4>Residential</h4>
                                <div class="donut-chart">
                                    <canvas id="residentialChart" width="150" height="150"></canvas>
                                    <div class="chart-center">
                                        <span class="percentage" id="residentialPercentage">--</span>
                                    </div>
                                </div>
                            </div>
                            <div class="visitor-card">
                                <h4>Commercial</h4>
                                <div class="donut-chart">
                                    <canvas id="commercialChart" width="150" height="150"></canvas>
                                    <div class="chart-center">
                                        <span class="visits" id="commercialPercentage">--</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="todo-card">
                            <div class="todo-header">
                                <h3>Recent Activity</h3>
                                <button class="btn btn-sm btn-primary" onclick="refreshRecentActivity()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <div class="todo-list" id="recentActivityList">
                                <div class="loading-item">Loading recent activity...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assessments Tab Content -->
                <div id="assessments-tab" class="dashboard-tab-content">
                    <div class="tab-header">
                        <h3>Assessment Overview</h3>
                        <div class="tab-actions">
                            <button class="btn btn-primary" onclick="exportAssessmentData()">
                                <i class="fas fa-download"></i> Export Data
                            </button>
                        </div>
                    </div>

                    <div class="assessment-stats-grid">
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Pending Approval</h3>
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="metric-value" id="pendingApprovalCount">--</div>
                            <div class="metric-change text-warning">Awaiting approval</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Approved</h3>
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div class="metric-value" id="approvedCount">--</div>
                            <div class="metric-change text-success">Successfully completed</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Rejected</h3>
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                            </div>
                            <div class="metric-value" id="rejectedCount">--</div>
                            <div class="metric-change text-danger">Requires revision</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>This Month</h3>
                                <i class="fas fa-calendar-alt text-info"></i>
                            </div>
                            <div class="metric-value" id="monthlyCount">--</div>
                            <div class="metric-change text-info">New assessments</div>
                        </div>
                    </div>

                    <div class="assessment-details">
                        <div class="detail-card">
                            <h4>Recent Assessments</h4>
                            <div class="table-responsive">
                                <table class="table table-hover" id="recentAssessmentsTable">
                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Owner</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentAssessmentsBody">
                                        <tr>
                                            <td colspan="5" class="text-center">Loading assessments...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transactions Tab Content -->
                <div id="transactions-tab" class="dashboard-tab-content">
                    <div class="tab-header">
                        <h3>Transaction Overview</h3>
                        <div class="tab-actions">
                            <button class="btn btn-primary" onclick="exportTransactionData()">
                                <i class="fas fa-download"></i> Export Data
                            </button>
                        </div>
                    </div>

                    <div class="transaction-stats-grid">
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Active Transactions</h3>
                                <i class="fas fa-exchange-alt text-primary"></i>
                            </div>
                            <div class="metric-value" id="activeTransactionsCount">--</div>
                            <div class="metric-change text-primary">Currently processing</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Pending</h3>
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="metric-value" id="pendingTransactionsCount">--</div>
                            <div class="metric-change text-warning">Awaiting action</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Completed</h3>
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div class="metric-value" id="completedTransactionsCount">--</div>
                            <div class="metric-change text-success">Successfully finished</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Total</h3>
                                <i class="fas fa-list-alt text-info"></i>
                            </div>
                            <div class="metric-value" id="totalTransactionsCount">--</div>
                            <div class="metric-change text-info">All transactions</div>
                        </div>
                    </div>

                    <div class="transaction-details">
                        <div class="detail-card">
                            <h4>Recent Transactions</h4>
                            <div class="table-responsive">
                                <table class="table table-hover" id="recentTransactionsTable">
                                    <thead>
                                        <tr>
                                            <th>Transaction ID</th>
                                            <th>User</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentTransactionsBody">
                                        <tr>
                                            <td colspan="6" class="text-center">Loading transactions...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appointments Tab Content -->
                <div id="appointments-tab" class="dashboard-tab-content">
                    <div class="tab-header">
                        <h3>Appointment Overview</h3>
                        <div class="tab-actions">
                            <button class="btn btn-primary" onclick="exportAppointmentData()">
                                <i class="fas fa-download"></i> Export Data
                            </button>
                        </div>
                    </div>

                    <div class="appointment-stats-grid">
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Pending</h3>
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="metric-value" id="pendingAppointmentsCount">--</div>
                            <div class="metric-change text-warning">Awaiting confirmation</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Confirmed</h3>
                                <i class="fas fa-calendar-check text-success"></i>
                            </div>
                            <div class="metric-value" id="confirmedAppointmentsCount">--</div>
                            <div class="metric-change text-success">Scheduled</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Completed</h3>
                                <i class="fas fa-check-circle text-primary"></i>
                            </div>
                            <div class="metric-value" id="completedAppointmentsCount">--</div>
                            <div class="metric-change text-primary">Finished</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Total</h3>
                                <i class="fas fa-calendar-alt text-info"></i>
                            </div>
                            <div class="metric-value" id="totalAppointmentsCount">--</div>
                            <div class="metric-change text-info">All appointments</div>
                        </div>
                    </div>

                    <div class="appointment-details">
                        <div class="detail-card">
                            <h4>Recent Appointments</h4>
                            <div class="table-responsive">
                                <table class="table table-hover" id="recentAppointmentsTable">
                                    <thead>
                                        <tr>
                                            <th>Appointment ID</th>
                                            <th>User</th>
                                            <th>Purpose</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentAppointmentsBody">
                                        <tr>
                                            <td colspan="6" class="text-center">Loading appointments...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Tab Content -->
                <div id="documents-tab" class="dashboard-tab-content">
                    <div class="tab-header">
                        <h3>Document Management</h3>
                        <div class="tab-actions">
                            <button class="btn btn-primary" onclick="exportDocumentData()">
                                <i class="fas fa-download"></i> Export Data
                            </button>
                        </div>
                    </div>

                    <div class="document-stats-grid">
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Pending Review</h3>
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="metric-value" id="pendingReviewCount">--</div>
                            <div class="metric-change text-warning">Awaiting verification</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Verified</h3>
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div class="metric-value" id="verifiedCount">--</div>
                            <div class="metric-change text-success">Successfully verified</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Rejected</h3>
                                <i class="fas fa-times-circle text-danger"></i>
                            </div>
                            <div class="metric-value" id="rejectedDocCount">--</div>
                            <div class="metric-change text-danger">Requires resubmission</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-header">
                                <h3>Total Documents</h3>
                                <i class="fas fa-file-alt text-info"></i>
                            </div>
                            <div class="metric-value" id="totalDocumentsCount">--</div>
                            <div class="metric-change text-info">All document types</div>
                        </div>
                    </div>

                    <div class="document-details">
                        <div class="detail-card">
                            <h4>Document Types Overview</h4>
                            <div class="document-types-grid" id="documentTypesGrid">
                                <div class="loading-item">Loading document types...</div>
                            </div>
                        </div>

                        <div class="detail-card">
                            <h4>Recent Document Activity</h4>
                            <div class="table-responsive">
                                <table class="table table-hover" id="recentDocumentsTable">
                                    <thead>
                                        <tr>
                                            <th>Document</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentDocumentsBody">
                                        <tr>
                                            <td colspan="5" class="text-center">Loading documents...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reports Tab Content -->
                <div id="reports-tab" class="dashboard-tab-content">
                    <div class="tab-header">
                        <h3>Reports & Analytics</h3>
                        <div class="tab-actions">
                            <button class="btn btn-primary" onclick="generateReport()">
                                <i class="fas fa-chart-bar"></i> Generate Report
                            </button>
                        </div>
                    </div>

                    <div class="reports-grid">
                        <div class="report-card">
                            <div class="report-header">
                                <h4>Assessment Summary Report</h4>
                                <i class="fas fa-chart-pie text-primary"></i>
                            </div>
                            <div class="report-content">
                                <p>Comprehensive overview of all property assessments</p>
                                <div class="report-actions">
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="generateAssessmentReport()">Generate</button>
                                    <button class="btn btn-sm btn-outline-secondary"
                                        onclick="downloadReport('assessment')">Download</button>
                                </div>
                            </div>
                        </div>

                        <div class="report-card">
                            <div class="report-header">
                                <h4>Document Verification Report</h4>
                                <i class="fas fa-file-check text-success"></i>
                            </div>
                            <div class="report-content">
                                <p>Status of all document verifications</p>
                                <div class="report-actions">
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="generateDocumentReport()">Generate</button>
                                    <button class="btn btn-sm btn-outline-secondary"
                                        onclick="downloadReport('document')">Download</button>
                                </div>
                            </div>
                        </div>

                        <div class="report-card">
                            <div class="report-header">
                                <h4>Performance Analytics</h4>
                                <i class="fas fa-tachometer-alt text-info"></i>
                            </div>
                            <div class="report-content">
                                <p>Assessor performance metrics and trends</p>
                                <div class="report-actions">
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="generatePerformanceReport()">Generate</button>
                                    <button class="btn btn-sm btn-outline-secondary"
                                        onclick="downloadReport('performance')">Download</button>
                                </div>
                            </div>
                        </div>

                        <div class="report-card">
                            <div class="report-header">
                                <h4>Property Valuation Report</h4>
                                <i class="fas fa-home text-warning"></i>
                            </div>
                            <div class="report-content">
                                <p>Property values and market analysis</p>
                                <div class="report-actions">
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="generateValuationReport()">Generate</button>
                                    <button class="btn btn-sm btn-outline-secondary"
                                        onclick="downloadReport('valuation')">Download</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="report-charts">
                        <div class="chart-container">
                            <h4>Monthly Assessment Trends</h4>
                            <canvas id="monthlyTrendsChart" width="400" height="200"></canvas>
                        </div>
                        <div class="chart-container">
                            <h4>Document Processing Time</h4>
                            <canvas id="processingTimeChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Transactions Section -->
            <section id="transactions-section" class="content-section">
                <div class="section-header">

                    <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
                        <div class="search-box">
                            <input type="text" id="transactionSearch" placeholder="Search transactions..."
                                class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                        <select class="form-select w-auto" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="form-select w-auto" id="priorityFilter">
                            <option value="">All Priority</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                        <select class="form-select w-auto" id="transactionTypeFilter">
                            <option value="">All Transaction Types</option>
                            <option value="guest">Guest Applications</option>
                            <option value="logged_in">User Transactions</option>
                        </select>
                        <select class="form-select w-auto" id="assignedToFilter">
                            <option value="">All Assessors</option>
                            <option value="unassigned">Unassigned</option>
                            <option value="mine">Assigned to Me</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-2" id="transactionsActionsSecondary">
                    <div class="btn-group" role="group">
                        <button class="btn btn-primary" onclick="refreshTransactions()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <!-- Export button will be appended here -->
                    </div>
                </div>

                <!-- Transactions Dashboard Cards -->
                <div id="transactionsDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Total Transactions</div>
                                    <div id="txTotal" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-exchange-alt fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Pending</div>
                                    <div id="txPending" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">In Progress</div>
                                    <div id="txInProgress" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-tasks fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Completed</div>
                                    <div id="txCompleted" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="transactions-container">
                    <!-- Bulk Actions Toolbar -->
                    <div id="bulkActionsToolbar" class="bulk-actions-toolbar mb-3" style="display: none;">
                        <div class="d-flex align-items-center justify-content-between p-3 bg-light border rounded">
                            <div class="d-flex align-items-center">
                                <span class="me-3">
                                    <i class="fas fa-check-square text-primary me-2"></i>
                                    <span id="selectedCount">0</span> transaction(s) selected
                                </span>
                            </div>
                            <div class="bulk-actions">
                                <button class="btn btn-outline-primary btn-sm me-2" onclick="bulkUpdateStatus()"
                                    title="Update Status for Selected">
                                    <i class="fas fa-edit me-1"></i>Update Status
                                </button>
                                <button class="btn btn-outline-danger btn-sm me-2" onclick="bulkDeleteTransactions()"
                                    title="Delete Selected Transactions">
                                    <i class="fas fa-trash me-1"></i>Delete Selected
                                </button>
                                <button class="btn btn-outline-info btn-sm me-2" onclick="bulkExportTransactions()"
                                    title="Export Selected">
                                    <i class="fas fa-download me-1"></i>Export Selected
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="clearSelection()"
                                    title="Clear Selection">
                                    <i class="fas fa-times me-1"></i>Clear
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="loading-spinner text-center" id="transactionsLoading" style="display: none;">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                    </div>

                    <!-- Enhanced Transactions Table with Tabbed View -->
                    <div class="transactions-table-container" id="transactionsTable">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    id="selectAllTransactions" onchange="toggleSelectAll()">
                                                <label class="form-check-label text-white"
                                                    for="selectAllTransactions"></label>
                                            </div>
                                        </th>
                                        <th width="12%" class="sortable" data-sort="transaction_id"
                                            onclick="sortTable('transaction_id')">
                                            Transaction ID <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="15%" class="sortable" data-sort="owner_name"
                                            onclick="sortTable('owner_name')">
                                            Property Owner <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="12%" class="sortable" data-sort="transaction_type"
                                            onclick="sortTable('transaction_type')">
                                            Transaction Type <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="12%" class="sortable" data-sort="sub_transaction"
                                            onclick="sortTable('sub_transaction')">
                                            Sub Transaction <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="8%" class="sortable" data-sort="source"
                                            onclick="sortTable('source')">
                                            Source <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="12%" class="sortable" data-sort="assigned_to_name"
                                            onclick="sortTable('assigned_to_name')">
                                            Assigned To <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="10%" class="sortable" data-sort="status"
                                            onclick="sortTable('status')">
                                            Status <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="8%" class="sortable" data-sort="priority"
                                            onclick="sortTable('priority')">
                                            Priority <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="11%" class="sortable" data-sort="created_at"
                                            onclick="sortTable('created_at')">
                                            Created Date <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="transactionsTableBody">
                                    <!-- Transactions will be loaded here via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="no-transactions" id="noTransactions" style="display: none;">
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5>No Transactions Found</h5>
                            <p class="text-muted">There are no transactions matching your criteria.</p>
                        </div>
                    </div>

                    <div class="error-message" id="transactionsError" style="display: none;">
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Error!</strong> <span id="errorText">Failed to load transactions.</span>
                            <button class="btn btn-sm btn-outline-danger ms-2" onclick="loadTransactions()">Try
                                Again</button>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <nav aria-label="Transactions pagination" id="transactionsPagination" style="display: none;">
                    <ul class="pagination justify-content-center">
                        <!-- Pagination will be generated dynamically -->
                    </ul>
                </nav>
            </section>
            <!-- Document Verification Section -->
            <section id="documents-section" class="content-section">
                <div class="section-header">
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-file-alt"></i>
                        Document Verification
                    </div>
                    <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="docSearch" class="form-control"
                                placeholder="Search by name, code or type">
                        </div>
                        <select id="docStatusFilter" class="form-select">
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-2">
                    <div class="btn-group">
                        <button id="docListBtn" class="btn btn-outline-secondary"><i class="fas fa-list"></i></button>
                        <button id="docGridBtn" class="btn btn-outline-secondary active"><i
                                class="fas fa-th"></i></button>
                    </div>
                </div>

                <!-- Documents Dashboard Cards -->
                <div id="documentsDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Pending</div>
                                    <div id="docPending" class="h4 mb-0">0</div>
                                </div><i class="fas fa-hourglass-half fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Verified</div>
                                    <div id="docVerified" class="h4 mb-0">0</div>
                                </div><i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Rejected</div>
                                    <div id="docRejected" class="h4 mb-0">0</div>
                                </div><i class="fas fa-times-circle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Expired</div>
                                    <div id="docExpired" class="h4 mb-0">0</div>
                                </div><i class="fas fa-exclamation-circle fa-2x text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="documentsLoading" class="text-center my-4" style="display:none;">
                    <div class="spinner-border" role="status"></div>
                    <div class="mt-2">Loading documents...</div>
                </div>

                <div id="documentsListWrapper" style="display: none;">
                    <div class="table-responsive">
                        <table class="table" id="documentsTable">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Owner</th>
                                    <th>Related</th>
                                    <th>Status</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="documentsTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <div id="documentsGridWrapper">
                    <div class="row" id="documentsGrid"></div>
                </div>
            </section>
            <!-- Property Owners Section -->
            <section id="property-owners-section" class="content-section">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-users me-2"></i>
                        Property Owners
                    </div>
                    <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
                        <div class="search-box">
                            <input type="text" id="ownersSearch" placeholder="Search owners by name or email"
                                class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                        <select id="ownersStatusFilter" class="form-select w-auto">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <input type="text" id="ownersBarangayFilter" class="form-control"
                            placeholder="Filter by Barangay" style="width: 220px;">
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <button id="addOwnerBtn" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Add
                        Owner</button>
                    <div class="btn-group" role="group">
                        <button id="ownersListBtn" class="btn btn-outline-secondary"><i
                                class="fas fa-list"></i></button>
                        <button id="ownersGridBtn" class="btn btn-outline-secondary active"><i
                                class="fas fa-th"></i></button>
                    </div>
                </div>

                <div id="addOwnerForm" class="card mb-3" style="display: none;">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-3"><input type="text" id="newOwnerFirstname" class="form-control"
                                    placeholder="First name"></div>
                            <div class="col-md-3"><input type="text" id="newOwnerLastname" class="form-control"
                                    placeholder="Last name"></div>
                            <div class="col-md-3"><input type="email" id="newOwnerEmail" class="form-control"
                                    placeholder="Email"></div>
                            <div class="col-md-2"><input type="text" id="newOwnerPhone" class="form-control"
                                    placeholder="Phone"></div>
                            <div class="col-md-1 d-grid"><button id="createOwnerSubmit"
                                    class="btn btn-success">Save</button></div>
                        </div>
                        <small class="text-muted">A temporary password will be generated automatically.</small>
                    </div>
                </div>

                <div id="ownersDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">Total Owners</div>
                                        <div id="ownersTotal" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-users fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">With Properties</div>
                                        <div id="ownersWithProperties" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-home fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">Active Transactions</div>
                                        <div id="ownersActiveTransactions" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-exchange-alt fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">Pending Appointments</div>
                                        <div id="ownersPendingAppointments" class="h4 mb-0">0</div>
                                    </div>
                                    <i class="fas fa-calendar-check fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="ownersLoading" class="text-center my-4" style="display:none;">
                    <div class="spinner-border" role="status"></div>
                    <div class="mt-2">Loading property owners...</div>
                </div>

                <div id="ownersListWrapper" style="display: none;">
                    <div class="table-responsive">
                        <table class="table" id="ownersTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Properties</th>
                                    <th>Transactions</th>
                                    <th>Appointments</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ownersTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <div id="ownersGridWrapper">
                    <div class="row" id="ownersGrid"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted" id="ownersPaginationInfo"></div>
                    <nav>
                        <ul class="pagination mb-0" id="ownersPagination"></ul>
                    </nav>
                </div>
            </section>


            <!-- Appointments Section -->
            <section id="appointments-section" class="content-section">
                <div class="section-header">
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-calendar-check"></i>
                        Appointments
                    </div>
                    <div class="section-actions d-flex align-items-center gap-2 flex-wrap">
                        <div class="input-group" style="flex: 0 0 250px;">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="apptSearch" class="form-control"
                                placeholder="Search title, owner, or address">
                        </div>
                        <select id="apptStatusFilter" class="form-select" style="flex: 0 0 140px;">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rescheduled">Rescheduled</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="no_show">No Show</option>
                        </select>
                        <select id="apptTypeFilter" class="form-select" style="flex: 0 0 160px;">
                            <option value="">All Types</option>
                            <option value="consultation">Consultation</option>
                            <option value="document_submission">Document Submission</option>
                            <option value="property_inspection">Property Inspection</option>
                            <option value="meeting">Meeting</option>
                            <option value="other">Other</option>
                        </select>
                        <select id="apptPriorityFilter" class="form-select" style="flex: 0 0 130px;">
                            <option value="">All Priority</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                        <input type="date" id="apptDateFrom" class="form-control" style="flex: 0 0 140px;">
                        <input type="date" id="apptDateTo" class="form-control" style="flex: 0 0 140px;">

                    </div>
                </div>

                <!-- Appointments Dashboard Cards -->
                <div id="appointmentsDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Total Appointments</div>
                                    <div id="apptTotal" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Pending/Confirmed</div>
                                    <div id="apptActive" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Completed</div>
                                    <div id="apptCompleted" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-check fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Cancelled/No Show</div>
                                    <div id="apptCancelled" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-times-circle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendar / List Toggle -->
                <div class="d-flex justify-content-end mb-2">
                    <div class="btn-group">
                        <button id="apptListBtn" class="btn btn-outline-secondary"><i class="fas fa-list"></i></button>
                        <button id="apptGridBtn" class="btn btn-outline-secondary active"><i
                                class="fas fa-th"></i></button>
                        <button id="apptCalendarBtn" class="btn btn-outline-secondary"><i
                                class="fas fa-calendar-alt"></i></button>
                    </div>
                </div>

                <div id="appointmentsCalendarWrapper" style="display: none;">
                    <div class="calendar-header mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-outline-secondary btn-sm" onclick="changeCalendarMonth(-1)">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <h5 class="mb-0" id="currentMonthYear"></h5>
                            <button class="btn btn-outline-secondary btn-sm" onclick="changeCalendarMonth(1)">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    <div id="appointmentsCalendar"></div>
                    <div class="selected-day-appointments mt-4" id="selectedDayAppointments" style="display: none;">
                        <h6 id="selectedDayTitle"></h6>
                        <div id="selectedDayAppointmentsList">
                            <!-- Selected day appointments will be shown here -->
                        </div>
                    </div>
                </div>

                <div id="appointmentsListWrapper" style="display: none;">
                    <div class="table-responsive">
                        <table class="table" id="appointmentsTable">
                            <thead>
                                <tr>
                                    <th>Date/Time</th>
                                    <th>Title</th>
                                    <th>Owner</th>
                                    <th>Type</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="appointmentsTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <div id="appointmentsGridWrapper">
                    <div class="row" id="appointmentsGrid"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted" id="appointmentsPaginationInfo"></div>
                    <nav>
                        <ul class="pagination mb-0" id="appointmentsPagination"></ul>
                    </nav>
                </div>
            </section>
            <style>
                /* Appointments Filter Styles */
                .section-actions {
                    gap: 0.75rem !important;
                }

                .section-actions .input-group,
                .section-actions .form-select,
                .section-actions .form-control {
                    min-width: 0;
                }

                @media (max-width: 768px) {
                    .section-actions {
                        flex-direction: column;
                        align-items: stretch;
                        gap: 0.5rem !important;
                    }

                    .section-actions .input-group,
                    .section-actions .form-select,
                    .section-actions .form-control {
                        flex: 1 1 auto !important;
                    }
                }

                /* Calendar Styles */
                .calendar-header {
                    background: #f8f9fa;
                    border-radius: 8px;
                    padding: 15px;
                    border: 1px solid #dee2e6;
                }

                .selected-day-appointments {
                    background: #f8f9fa;
                    border-radius: 8px;
                    padding: 20px;
                    border: 1px solid #dee2e6;
                }

                .selected-day-appointment {
                    background: white;
                    border-radius: 6px;
                    padding: 15px;
                    margin-bottom: 10px;
                    border: 1px solid #e9ecef;
                    transition: box-shadow 0.2s ease;
                }

                .selected-day-appointment:hover {
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                }

                #appointmentsCalendar {
                    background: white;
                    border-radius: 8px;
                    border: 1px solid #dee2e6;
                    padding: 20px;
                }

                .fc-event {
                    cursor: pointer;
                    border-radius: 4px;
                    font-size: 12px;
                    padding: 2px 4px;
                }

                .fc-event-title {
                    font-weight: 500;
                }

                .fc-daygrid-event {
                    margin: 1px 0;
                }

                /* Modern Transaction Dropdown Styles */
                .transaction-dropdown-container {
                    background: #ffffff;
                    border-radius: 12px;
                    padding: 24px;
                    margin: 12px 0;
                    border: 1px solid #e3e6f0;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                    transition: all 0.3s ease;
                }

                /* Smooth dropdown transitions */
                .transaction-details-row {
                    display: none;
                    background-color: #f8f9fa;
                }

                .transaction-details-row.show {
                    display: table-row;
                    background-color: #f8f9fa;
                }

                /* Smooth chevron rotation */
                .fas.fa-chevron-down,
                .fas.fa-chevron-up {
                    transition: transform 0.3s ease;
                    cursor: pointer;
                    padding: 8px;
                    border-radius: 4px;
                    transition: all 0.3s ease;
                }

                .fas.fa-chevron-down:hover,
                .fas.fa-chevron-up:hover {
                    background-color: #f8f9fa;
                    color: #495057 !important;
                }

                .dropdown-header {
                    border-bottom: 2px solid #dee2e6;
                    padding-bottom: 16px;
                    margin-bottom: 24px;
                }

                .transaction-info h5 {
                    font-weight: 600;
                    letter-spacing: -0.5px;
                }

                .status-badge {
                    font-size: 0.875rem;
                    padding: 6px 12px;
                    border-radius: 20px;
                    font-weight: 500;
                    letter-spacing: 0.3px;
                }

                .action-buttons .btn {
                    border-radius: 8px;
                    font-weight: 500;
                    padding: 8px 16px;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                    transition: all 0.3s ease;
                }

                .action-buttons .btn:hover {
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
                }

                .info-section {
                    background: white;
                    border-radius: 10px;
                    margin-bottom: 20px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
                    border: 1px solid #f0f0f0;
                    overflow: hidden;
                }

                .section-header {
                    background: #f8f9fc;
                    padding: 12px 18px;
                    border-bottom: 1px solid #e9ecef;
                    transition: background-color 0.3s ease;
                }

                .section-title {
                    margin: 0;
                    font-weight: 600;
                    font-size: 0.9rem;
                    color: #495057;
                    letter-spacing: 0.3px;
                }

                .section-content {
                    padding: 18px;
                }

                .info-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    margin-bottom: 12px;
                    padding: 8px 0;
                    border-bottom: 1px solid #f8f9fa;
                }

                .info-row:last-child {
                    margin-bottom: 0;
                    border-bottom: none;
                }

                .info-label {
                    font-weight: 600;
                    color: #6c757d;
                    font-size: 0.85rem;
                    min-width: 140px;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }

                .info-value {
                    color: #212529;
                    font-weight: 500;
                }

                /* Dark Theme Variables */
                :root {
                    --dark-bg-primary: #1a1a1a;
                    --dark-bg-secondary: #2d2d2d;
                    --dark-bg-tertiary: #3a3a3a;
                    --dark-text-primary: #ffffff;
                    --dark-text-secondary: #b0b0b0;
                    --dark-text-muted: #888888;
                    --dark-border: #404040;
                    --dark-hover: #4a4a4a;
                    --dark-shadow: rgba(0, 0, 0, 0.3);
                }

                /* Dark Theme Styles */
                [data-bs-theme="dark"] .transactions-table-container .table {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                }

                [data-bs-theme="dark"] .transactions-table-container .table-dark th {
                    background: var(--dark-bg-primary);
                    color: var(--dark-text-primary);
                    border-color: var(--dark-border);
                }

                [data-bs-theme="dark"] .transactions-table-container .table-hover tbody tr {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .transactions-table-container .table-hover tbody tr:hover {
                    background-color: var(--dark-hover);
                    box-shadow: 0 2px 4px var(--dark-shadow);
                }

                [data-bs-theme="dark"] .transaction-dropdown-container {
                    background: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .dropdown-header {
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .info-section {
                    background: var(--dark-bg-tertiary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .section-header {
                    background: var(--dark-bg-primary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .section-title {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .info-row {
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .info-label {
                    color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .info-value {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .info-value a {
                    color: #4dabf7;
                }

                [data-bs-theme="dark"] .info-value a:hover {
                    color: #74c0fc;
                }

                [data-bs-theme="dark"] .transaction-code {
                    background: var(--dark-bg-primary);
                    color: var(--dark-text-primary);
                    border-color: var(--dark-border);
                }

                [data-bs-theme="dark"] .badge {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .text-muted {
                    color: var(--dark-text-muted) !important;
                }

                [data-bs-theme="dark"] .text-primary {
                    color: #4dabf7 !important;
                }

                [data-bs-theme="dark"] .text-success {
                    color: #51cf66 !important;
                }

                [data-bs-theme="dark"] .text-warning {
                    color: #ffd43b !important;
                }

                [data-bs-theme="dark"] .text-info {
                    color: #4dabf7 !important;
                }

                [data-bs-theme="dark"] .text-secondary {
                    color: #adb5bd !important;
                }

                [data-bs-theme="dark"] .text-danger {
                    color: #ff6b6b !important;
                }

                [data-bs-theme="dark"] .action-buttons .btn {
                    background-color: var(--dark-bg-tertiary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .action-buttons .btn:hover {
                    background-color: var(--dark-hover);
                    border-color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .btn-outline-success {
                    color: #51cf66;
                    border-color: #51cf66;
                }

                [data-bs-theme="dark"] .btn-outline-success:hover {
                    background-color: #51cf66;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .btn-outline-danger {
                    color: #ff6b6b;
                    border-color: #ff6b6b;
                }

                [data-bs-theme="dark"] .btn-outline-danger:hover {
                    background-color: #ff6b6b;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .btn-outline-info {
                    color: #4dabf7;
                    border-color: #4dabf7;
                }

                [data-bs-theme="dark"] .btn-outline-info:hover {
                    background-color: #4dabf7;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .btn-success {
                    background-color: #51cf66;
                    border-color: #51cf66;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .btn-danger {
                    background-color: #ff6b6b;
                    border-color: #ff6b6b;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .btn-info {
                    background-color: #4dabf7;
                    border-color: #4dabf7;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .fas.fa-chevron-down,
                [data-bs-theme="dark"] .fas.fa-chevron-up {
                    color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .fas.fa-chevron-down:hover,
                [data-bs-theme="dark"] .fas.fa-chevron-up:hover {
                    background-color: var(--dark-hover);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .status-badge {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .transaction-id {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .owner-info strong {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .owner-info small {
                    color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .sub-transaction {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .status-update-section .alert {
                    background-color: var(--dark-bg-tertiary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .status-update-section .form-select {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .status-update-section .form-select:focus {
                    background-color: var(--dark-bg-secondary);
                    border-color: #4dabf7;
                    color: var(--dark-text-primary);
                    box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25);
                }

                [data-bs-theme="dark"] .status-update-section .form-select option {
                    background-color: var(--dark-bg-secondary);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .form-label {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .clickable-row:hover {
                    background-color: var(--dark-hover) !important;
                }

                [data-bs-theme="dark"] .transaction-details-row {
                    background-color: var(--dark-bg-secondary);
                }

                [data-bs-theme="dark"] .transaction-details-row.show {
                    background-color: var(--dark-bg-secondary);
                }

                /* Dark theme for search and filters */
                [data-bs-theme="dark"] .search-box input {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .search-box input:focus {
                    background-color: var(--dark-bg-secondary);
                    border-color: #4dabf7;
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .search-box i {
                    color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .form-select {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .form-select:focus {
                    background-color: var(--dark-bg-secondary);
                    border-color: #4dabf7;
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .form-select option {
                    background-color: var(--dark-bg-secondary);
                    color: var(--dark-text-primary);
                }

                /* Dark theme classes for dynamically generated content */
                .dark-theme-card {
                    background-color: var(--dark-bg-secondary) !important;
                    border-color: var(--dark-border) !important;
                    color: var(--dark-text-primary) !important;
                }

                .dark-theme-text {
                    color: var(--dark-text-primary) !important;
                }

                .dark-theme-bg {
                    background-color: var(--dark-bg-secondary) !important;
                }

                .dark-theme-border {
                    border-color: var(--dark-border) !important;
                }

                /* Override for specific elements when dark theme is active */
                [data-bs-theme="dark"] .dark-theme-card {
                    background-color: var(--dark-bg-secondary) !important;
                    border-color: var(--dark-border) !important;
                    color: var(--dark-text-primary) !important;
                }

                [data-bs-theme="dark"] .dark-theme-text {
                    color: var(--dark-text-primary) !important;
                }

                [data-bs-theme="dark"] .dark-theme-bg {
                    background-color: var(--dark-bg-secondary) !important;
                }

                [data-bs-theme="dark"] .dark-theme-border {
                    border-color: var(--dark-border) !important;
                }

                /* Dark theme for transaction summary cards */
                [data-bs-theme="dark"] .card {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .card-body {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .h4 {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .loading-spinner {
                    color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .no-transactions {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .no-transactions h5 {
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .no-transactions .text-muted {
                    color: var(--dark-text-secondary);
                }

                [data-bs-theme="dark"] .error-message .alert-danger {
                    background-color: rgba(255, 107, 107, 0.1);
                    border-color: #ff6b6b;
                    color: #ff6b6b;
                }

                [data-bs-theme="dark"] .error-message .btn-outline-danger {
                    color: #ff6b6b;
                    border-color: #ff6b6b;
                }

                [data-bs-theme="dark"] .error-message .btn-outline-danger:hover {
                    background-color: #ff6b6b;
                    color: var(--dark-bg-primary);
                }

                /* Dark theme for pagination */
                [data-bs-theme="dark"] .pagination .page-link {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .pagination .page-link:hover {
                    background-color: var(--dark-hover);
                    border-color: var(--dark-text-secondary);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .pagination .page-item.active .page-link {
                    background-color: #4dabf7;
                    border-color: #4dabf7;
                    color: var(--dark-bg-primary);
                }

                [data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
                    background-color: var(--dark-bg-tertiary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-muted);
                }

                /* Sorting and Bulk Actions Styles */
                .sortable {
                    cursor: pointer;
                    user-select: none;
                    transition: background-color 0.2s ease;
                }

                .sortable:hover {
                    background-color: rgba(255, 255, 255, 0.1);
                }

                .sortable i {
                    transition: transform 0.2s ease;
                }

                .sortable:hover i {
                    color: #fff !important;
                }

                .bulk-actions-toolbar {
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    border: 1px solid #dee2e6;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                }

                .bulk-actions-toolbar .bulk-actions .btn {
                    transition: all 0.2s ease;
                }

                .bulk-actions-toolbar .bulk-actions .btn:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
                }

                .form-check-input:checked {
                    background-color: #0d6efd;
                    border-color: #0d6efd;
                }

                .form-check-input:focus {
                    border-color: #86b7fe;
                    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
                }

                /* Dark theme for sorting and bulk actions */
                [data-bs-theme="dark"] .sortable:hover {
                    background-color: rgba(255, 255, 255, 0.1);
                }

                [data-bs-theme="dark"] .bulk-actions-toolbar {
                    background: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] .bulk-actions-toolbar .text-primary {
                    color: #4dabf7 !important;
                }

                [data-bs-theme="dark"] .form-check-input:checked {
                    background-color: #4dabf7;
                    border-color: #4dabf7;
                }

                [data-bs-theme="dark"] .form-check-input:focus {
                    border-color: #4dabf7;
                    box-shadow: 0 0 0 0.25rem rgba(77, 171, 247, 0.25);
                }

                /* Bulk Status Update Modal Styles */
                #bulkStatusUpdateModal .modal-content {
                    border: none;
                    border-radius: 12px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                }

                #bulkStatusUpdateModal .modal-header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    border-radius: 12px 12px 0 0;
                    border: none;
                }

                #bulkStatusUpdateModal .modal-header .btn-close {
                    filter: invert(1);
                }

                #bulkStatusUpdateModal .alert-info {
                    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                    border: 1px solid #90caf9;
                    color: #1565c0;
                }

                #bulkStatusUpdateModal .alert-warning {
                    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
                    border: 1px solid #ffcc80;
                    color: #ef6c00;
                }

                #bulkStatusUpdateModal .table {
                    border-radius: 8px;
                    overflow: hidden;
                }

                #bulkStatusUpdateModal .table thead th {
                    background: #f8f9fa;
                    border-bottom: 2px solid #dee2e6;
                    font-weight: 600;
                }

                #bulkStatusUpdateModal .form-select:focus,
                #bulkStatusUpdateModal .form-control:focus {
                    border-color: #667eea;
                    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
                }

                #bulkStatusUpdateModal .btn-primary {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    border: none;
                    border-radius: 8px;
                    padding: 10px 24px;
                    font-weight: 600;
                    transition: all 0.3s ease;
                }

                #bulkStatusUpdateModal .btn-primary:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
                }

                #bulkStatusUpdateModal .btn-secondary {
                    border-radius: 8px;
                    padding: 10px 24px;
                    font-weight: 600;
                }

                /* Dark theme for bulk status update modal */
                [data-bs-theme="dark"] #bulkStatusUpdateModal .modal-content {
                    background-color: var(--dark-bg-primary);
                    border-color: var(--dark-border);
                }

                [data-bs-theme="dark"] #bulkStatusUpdateModal .modal-header {
                    background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
                }

                [data-bs-theme="dark"] #bulkStatusUpdateModal .alert-info {
                    background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] #bulkStatusUpdateModal .alert-warning {
                    background: linear-gradient(135deg, #744210 0%, #975a16 100%);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] #bulkStatusUpdateModal .table thead th {
                    background-color: var(--dark-bg-secondary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                [data-bs-theme="dark"] #bulkStatusUpdateModal .table tbody td {
                    background-color: var(--dark-bg-primary);
                    border-color: var(--dark-border);
                    color: var(--dark-text-primary);
                }

                /* Enhanced Transaction Table Styles */
                .transactions-table-container .table {
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                }

                .transactions-table-container .table-dark th {
                    background: #495057;
                    border: none;
                    color: white;
                    font-weight: 600;
                    padding: 15px 12px;
                    transition: background-color 0.3s ease;
                }

                .transactions-table-container .table-hover tbody tr:hover {
                    background-color: #f8f9fa;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                    transition: all 0.3s ease;
                }



                /* Timeline Styles */
                .timeline {
                    position: relative;
                    padding-left: 30px;
                }

                .timeline::before {
                    content: '';
                    position: absolute;
                    left: 15px;
                    top: 0;
                    bottom: 0;
                    width: 2px;
                    background: #e9ecef;
                }

                .timeline-item {
                    position: relative;
                    margin-bottom: 25px;
                }

                .timeline-marker {
                    position: absolute;
                    left: -22px;
                    top: 5px;
                    width: 12px;
                    height: 12px;
                    border-radius: 50%;
                    border: 3px solid #fff;
                    box-shadow: 0 0 0 3px #e9ecef;
                }

                .timeline-content {
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 8px;
                    border-left: 4px solid #667eea;
                }

                .timeline-title {
                    margin: 0 0 8px 0;
                    color: #495057;
                    font-weight: 600;
                }

                .timeline-text {
                    margin: 0 0 8px 0;
                    color: #6c757d;
                }

                /* Enhanced Action Buttons */
                .btn-group .btn {
                    border-radius: 6px;
                    margin-right: 5px;
                    font-size: 0.875rem;
                    padding: 6px 12px;
                }

                .btn-group .btn:last-child {
                    margin-right: 0;
                }

                font-size: 0.9rem;
                flex: 1;
                text-align: right;
                word-break: break-word;
                }

                .info-value a {
                    color: #0d6efd;
                    font-weight: 500;
                }

                .info-value a:hover {
                    color: #0b5ed7;
                    text-decoration: underline !important;
                }

                .transaction-code {
                    background: #f8f9fa;
                    color: #495057 !important;
                    padding: 6px 12px;
                    border-radius: 6px;
                    font-size: 0.85rem;
                    font-weight: 600;
                    border: 1px solid #dee2e6;
                    letter-spacing: 0.5px;
                    transition: background-color 0.3s ease;
                }

                .info-value.amount {
                    font-weight: 700;
                    color: #198754;
                    font-size: 1rem;
                }

                .status-update-section {
                    margin-top: 20px;
                    animation: slideDown 0.3s ease-out;
                }

                @keyframes slideDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .status-update-section .alert {
                    border-radius: 10px;
                    border: 2px solid #e9ecef;
                    background: white;
                }

                .status-update-section .form-select {
                    border-radius: 8px;
                    border: 2px solid #e9ecef;
                    padding: 10px 16px;
                    font-weight: 500;
                }

                .status-update-section .form-select:focus {
                    border-color: #0d6efd;
                    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
                }

                .status-update-section .btn {
                    border-radius: 8px;
                    font-weight: 600;
                    padding: 10px 20px;
                }

                /* Status color system */
                .bg-pending {
                    background-color: #ffc107 !important;
                }

                .bg-processing {
                    background-color: #0dcaf0 !important;
                }

                .bg-approved {
                    background-color: #198754 !important;
                }

                .bg-completed {
                    background-color: #20c997 !important;
                }

                .bg-rejected {
                    background-color: #dc3545 !important;
                }

                .bg-on_hold {
                    background-color: #fd7e14 !important;
                }

                /* Responsive design */
                @media (max-width: 768px) {
                    .transaction-dropdown-container {
                        padding: 16px;
                        margin: 8px 0;
                    }

                    .dropdown-header .d-flex {
                        flex-direction: column;
                        gap: 16px;
                    }

                    .action-buttons {
                        display: flex;
                        gap: 8px;
                        width: 100%;
                    }

                    .action-buttons .btn {
                        flex: 1;
                        font-size: 0.8rem;
                        padding: 6px 12px;
                    }

                    .info-row {
                        flex-direction: column;
                        align-items: flex-start;
                        gap: 4px;
                    }

                    .info-label {
                        min-width: auto;
                    }

                    .info-value {
                        text-align: left;
                    }

                    .status-update-section .row {
                        flex-direction: column;
                        gap: 12px;
                    }

                    .status-update-section .text-end {
                        text-align: left !important;
                    }
                }

                /* Hover effects */
                .info-section {
                    transition: box-shadow 0.3s ease;
                }

                .info-section:hover {
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                }

                /* Enhanced typography */
                .transaction-dropdown-container {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                }

                /* Search Box Styles */
                .search-box {
                    position: relative;
                    display: inline-block;
                }

                .search-box input {
                    padding-right: 35px;
                    border-radius: 20px;
                    border: 1px solid #dee2e6;
                    transition: all 0.3s ease;
                }

                .search-box input:focus {
                    border-color: #007bff;
                    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                }

                .search-box i {
                    position: absolute;
                    right: 12px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #6c757d;
                    pointer-events: none;
                }

                /* Loading Spinner Styles */
                .loading-spinner {
                    padding: 40px 20px;
                    color: #6c757d;
                }

                .loading-spinner i {
                    margin-bottom: 15px;
                }

                /* Assessment Container Styles */
                .assessment-container {
                    position: relative;
                }

                .assessment-table-container {
                    overflow-x: auto;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                }

                .assessment-table-container table {
                    margin-bottom: 0;
                }

                .assessment-table-container th {
                    background-color: #f8f9fa;
                    border-bottom: 2px solid #dee2e6;
                    font-weight: 600;
                    color: #495057;
                }

                .assessment-table-container td {
                    vertical-align: middle;
                }

                /* Dashboard Card Enhancements */
                #assessmentDashboard .card {
                    transition: all 0.3s ease;
                    border: 1px solid #e9ecef;
                }

                #assessmentDashboard .card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                }

                #assessmentDashboard .card-body {
                    padding: 1.25rem;
                }

                #assessmentDashboard .h4 {
                    font-weight: 600;
                    color: #495057;
                }

                #assessmentDashboard .text-muted {
                    font-size: 0.875rem;
                    font-weight: 500;
                }

                #assessmentDashboard .fa-2x {
                    opacity: 0.8;
                }

                /* Section Actions Enhancement */
                #assessments-section .section-actions {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                    flex-wrap: wrap;
                }

                #assessments-section .section-actions .form-select {
                    border-radius: 6px;
                    border: 1px solid #dee2e6;
                    transition: border-color 0.3s ease;
                }

                #assessments-section .section-actions .form-select:focus {
                    border-color: #007bff;
                    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                }

                #assessments-section .section-actions .btn-group .btn {
                    border-radius: 6px;
                }

                #assessments-section .section-actions .btn-group .btn.active {
                    background-color: #6c757d;
                    border-color: #6c757d;
                    color: white;
                }
            </style>

            <script>
                // Dashboard data loading functions
                let dashboardData = null;

                // Load dashboard data when page loads
                document.addEventListener('DOMContentLoaded', function () {
                    loadDashboardData();
                });

                /**
* Load dashboard data using fetch API
*/
                function loadDashboardData() {
                    // Show loading state
                    showDashboardLoading(true);

                    fetch(`<?= base_url('assessor/dashboard-data') ?>`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            dashboardData = data;
                            updateDashboardMetrics(data.stats);
                            updatePropertyOwners(data.propertyOwners);
                            updatePendingDocuments(data.documentsPendingReview);
                            updateUpcomingDeadlines(data.upcomingDeadlines);
                            updateRecentAssessments(data.recentAssessments);
                            showDashboardLoading(false);
                        })
                        .catch(error => {
                            console.error('Error loading dashboard data:', error);
                            showNotification('Failed to load dashboard data', 'error');
                            showDashboardLoading(false);
                        });
                }

                /**
                 * Show/hide dashboard loading state
                 */
                function showDashboardLoading(show) {
                    const metricCards = document.querySelectorAll('.metric-card .metric-value');
                    metricCards.forEach(card => {
                        if (show) {
                            card.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        }
                    });
                }

                /**
                 * Load metrics data specifically
                 */
                function loadMetrics() {
                    fetch(`<?= base_url('assessor/metrics') ?>`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            updateDashboardMetrics(data);
                        })
                        .catch(error => {
                            console.error('Error loading metrics:', error);
                        });
                }

                /**
                 * Update dashboard metric cards
                 */
                function updateDashboardMetrics(stats) {
                    // Update metric cards with real data using IDs
                    const pendingElement = document.getElementById('pendingAssessments');
                    const completedElement = document.getElementById('completedToday');
                    const documentsElement = document.getElementById('documentReviews');
                    const processingElement = document.getElementById('processingTime');
                    const totalElement = document.querySelector('.status-value');

                    if (pendingElement) pendingElement.textContent = stats.pending_assessments || 0;
                    if (completedElement) completedElement.textContent = stats.completed_today || 0;
                    if (documentsElement) documentsElement.textContent = stats.document_reviews || 0;
                    if (processingElement) processingElement.textContent = stats.avg_processing_time || '2d:15h';
                    if (totalElement) totalElement.textContent = stats.total_assessments || 0;

                    // Update performance changes if available
                    if (stats.performance_change) {
                        const pendingChange = document.getElementById('pendingChange');
                        const completedChange = document.getElementById('completedChange');
                        const documentsChange = document.getElementById('documentsChange');
                        const processingChange = document.getElementById('processingChange');

                        if (pendingChange) pendingChange.textContent = stats.performance_change.pending || '+5.3%';
                        if (completedChange) completedChange.textContent = stats.performance_change.completed || '+12.1%';
                        if (documentsChange) documentsChange.textContent = stats.performance_change.documents || '+2.8%';
                        if (processingChange) processingChange.textContent = stats.performance_change.processing_time || '-8.5%';
                    }
                }

                /**
                 * Show notification to user
                 */
                function showNotification(message, type = 'info') {
                    // Create notification element
                    const notification = document.createElement('div');
                    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
                    notification.style.position = 'fixed';
                    notification.style.top = '20px';
                    notification.style.right = '20px';
                    notification.style.zIndex = '9999';
                    notification.style.minWidth = '300px';

                    notification.innerHTML = `
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;

                    document.body.appendChild(notification);

                    // Auto remove after 5 seconds
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.remove();
                        }
                    }, 5000);
                }

                // Section loading toggles
                function setLoading(section, on) {
                    const ids = {
                        owners: 'ownersLoading',
                        documents: 'documentsLoading',
                        transactions: 'transactionsLoading2',
                        appointments: 'appointmentsLoading'
                    };
                    const el = document.getElementById(ids[section]);
                    if (el) el.style.display = on ? '' : 'none';
                }

                /**
                 * Update property owners section
                 */
                function updatePropertyOwners(owners) {
                    // reserved for dashboard snapshot, full rendering handled by loadOwners()
                }

                /**
                 * Update pending documents
                 */
                function updatePendingDocuments(documents) {
                    // This can be used to populate pending documents
                    console.log('Pending documents:', documents);
                }

                /**
                 * Update upcoming deadlines
                 */
                function updateUpcomingDeadlines(deadlines) {
                    // This can be used to populate upcoming deadlines
                    console.log('Upcoming deadlines:', deadlines);
                }

                /**
                 * Update recent assessments
                 */
                function updateRecentAssessments(assessments) {
                    // This can be used to populate recent assessments
                    console.log('Recent assessments:', assessments);
                }

                /**
                 * Refresh dashboard data
                 */
                function refreshDashboard() {
                    loadDashboardData();
                    loadMetrics();
                    loadRecentActivity();
                    showNotification('Dashboard refreshed', 'success');
                }

                /**
                 * Show dashboard tab content
                 */
                function showDashboardTab(tabName) {
                    // Hide all tab contents
                    const tabContents = document.querySelectorAll('.dashboard-tab-content');
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Remove active class from all tabs
                    const tabs = document.querySelectorAll('.nav-tab');
                    tabs.forEach(tab => tab.classList.remove('active'));

                    // Show selected tab content
                    const selectedContent = document.getElementById(tabName + '-tab');
                    if (selectedContent) {
                        selectedContent.classList.add('active');
                    }

                    // Add active class to clicked tab
                    const clickedTab = event.target;
                    clickedTab.classList.add('active');

                    // Load specific tab data
                    switch (tabName) {
                        case 'overview':
                            loadDashboardData();
                            loadMetrics();
                            loadRecentActivity();
                            break;
                        case 'assessments':
                            loadAssessmentData();
                            break;
                        case 'transactions':
                            loadTransactionData();
                            break;
                        case 'appointments':
                            loadAppointmentData();
                            break;
                        case 'documents':
                            loadDocumentData();
                            break;
                        case 'reports':
                            loadReportData();
                            break;
                    }
                }

                /**
                 * Load dashboard data from API
                 */
                function loadDashboardData() {
                    fetch('<?= base_url('assessor/dashboard-data') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Dashboard data error:', data.error);
                                return;
                            }

                            // Update metrics
                            updateDashboardMetrics(data.stats);

                            // Update charts
                            updateDashboardCharts(data);
                        })
                        .catch(error => {
                            console.error('Error loading dashboard data:', error);
                            showNotification('Failed to load dashboard data', 'error');
                        });
                }

                /**
                 * Load metrics data
                 */
                function loadMetrics() {
                    fetch('<?= base_url('assessor/metrics') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Metrics error:', data.error);
                                return;
                            }

                            updateMetricsDisplay(data);
                        })
                        .catch(error => {
                            console.error('Error loading metrics:', error);
                        });
                }

                /**
 * Load assessment data for assessments tab
 */
                function loadAssessmentData() {
                    // Load assessment statistics
                    fetch('<?= base_url('assessor/assessment-stats') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Assessment data error:', data.error);
                                return;
                            }

                            updateAssessmentStats(data);
                            updateRecentAssessmentsTable(data.recent || []);
                        })
                        .catch(error => {
                            console.error('Error loading assessment data:', error);
                        });
                }

                /**
 * Load document data for documents tab
 */
                function loadDocumentData() {
                    fetch('<?= base_url('assessor/document-stats') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Document data error:', data.error);
                                return;
                            }

                            updateDocumentStats(data);
                            updateDocumentTypesGrid(data);
                            updateRecentDocumentsTable(data.recent || []);
                        })
                        .catch(error => {
                            console.error('Error loading document data:', error);
                        });
                }

                /**
 * Load transaction data for transactions tab
 */
                function loadTransactionData() {
                    // Load transaction statistics from dashboard data
                    fetch('<?= base_url('assessor/dashboard-data') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Transaction data error:', data.error);
                                return;
                            }

                            updateTransactionStats(data.stats);
                        })
                        .catch(error => {
                            console.error('Error loading transaction data:', error);
                        });

                    // Load recent transactions from dedicated endpoint
                    fetch('<?= base_url('assessor/recent-transactions') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Recent transactions error:', data.error);
                                return;
                            }

                            updateRecentTransactionsTable(data.transactions || []);
                        })
                        .catch(error => {
                            console.error('Error loading recent transactions:', error);
                        });
                }

                /**
 * Load appointment data for appointments tab
 */
                function loadAppointmentData() {
                    // Load appointment statistics from dashboard data
                    fetch('<?= base_url('assessor/dashboard-data') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Appointment data error:', data.error);
                                return;
                            }

                            updateAppointmentStats(data.stats);
                        })
                        .catch(error => {
                            console.error('Error loading appointment data:', error);
                        });

                    // Load recent appointments from dedicated endpoint
                    fetch('<?= base_url('assessor/recent-appointments') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Recent appointments error:', data.error);
                                return;
                            }

                            updateRecentAppointmentsTable(data.appointments || []);
                        })
                        .catch(error => {
                            console.error('Error loading recent appointments:', error);
                        });
                }

                /**
                 * Load report data for reports tab
                 */
                function loadReportData() {
                    // Initialize report charts
                    initializeReportCharts();
                }

                /**
                 * Load recent activity
                 */
                function loadRecentActivity() {
                    fetch('<?= base_url('assessor/recent-activity') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                console.error('Recent activity error:', data.error);
                                return;
                            }

                            updateRecentActivityList(data);
                        })
                        .catch(error => {
                            console.error('Error loading recent activity:', error);
                        });
                }

                /**
 * Update dashboard metrics display
 */
                function updateDashboardMetrics(stats) {
                    const elements = {
                        'pendingAssessments': stats.assessments?.pending || 0,
                        'activeTransactions': stats.transactions?.active || 0,
                        'pendingAppointments': stats.appointments?.pending || 0,
                        'totalUsers': stats.users?.total || 0,
                        'documentReviews': stats.documents?.pending_review || 0,
                        'totalProperties': stats.properties?.total || 0,
                        'completedToday': stats.assessments?.completed_today || 0,
                        'totalAssessments': stats.assessments?.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update metrics display
                 */
                function updateMetricsDisplay(metrics) {
                    const elements = {
                        'pendingChange': metrics.performance_change?.pending || '--',
                        'completedChange': metrics.performance_change?.completed || '--',
                        'documentsChange': metrics.performance_change?.documents || '--',
                        'propertiesChange': metrics.performance_change?.properties || '--'
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update assessment statistics
                 */
                function updateAssessmentStats(data) {
                    const stats = data.stats || {};
                    const elements = {
                        'pendingApprovalCount': stats.pending_approval || 0,
                        'approvedCount': stats.approved || 0,
                        'rejectedCount': stats.rejected || 0,
                        'monthlyCount': stats.this_month || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
 * Update document statistics
 */
                function updateDocumentStats(data) {
                    const stats = data.stats || {};
                    const elements = {
                        'pendingReviewCount': stats.pending_review || 0,
                        'verifiedCount': stats.verified || 0,
                        'rejectedDocCount': stats.rejected || 0,
                        'totalDocumentsCount': stats.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update transaction statistics
                 */
                function updateTransactionStats(stats) {
                    const elements = {
                        'activeTransactionsCount': stats.transactions?.active || 0,
                        'pendingTransactionsCount': stats.transactions?.pending || 0,
                        'completedTransactionsCount': stats.transactions?.completed || 0,
                        'totalTransactionsCount': stats.transactions?.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update appointment statistics
                 */
                function updateAppointmentStats(stats) {
                    const elements = {
                        'pendingAppointmentsCount': stats.appointments?.pending || 0,
                        'confirmedAppointmentsCount': stats.appointments?.confirmed || 0,
                        'completedAppointmentsCount': stats.appointments?.completed || 0,
                        'totalAppointmentsCount': stats.appointments?.total || 0
                    };

                    Object.keys(elements).forEach(id => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = elements[id];
                        }
                    });
                }

                /**
                 * Update document types grid
                 */
                function updateDocumentTypesGrid(data) {
                    const grid = document.getElementById('documentTypesGrid');
                    if (!grid) return;

                    const documentTypes = data.document_types || [];
                    if (documentTypes.length === 0) {
                        grid.innerHTML = '<div class="loading-item">No document types found</div>';
                        return;
                    }

                    grid.innerHTML = documentTypes.map(type => `
                        <div class="document-type-card">
                            <div class="document-type-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="document-type-name">${type.name}</div>
                            <div class="document-type-count">${type.count}</div>
                        </div>
                    `).join('');
                }

                /**
                 * Update recent assessments table
                 */
                function updateRecentAssessmentsTable(assessments) {
                    const tbody = document.getElementById('recentAssessmentsBody');
                    if (!tbody) return;

                    if (assessments.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No recent assessments found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = assessments.map(assessment => `
                        <tr>
                            <td>${assessment.property_name || 'N/A'}</td>
                            <td>${assessment.owner_name || 'N/A'}</td>
                            <td><span class="badge bg-${getStatusColor(assessment.status)}">${assessment.status}</span></td>
                            <td>${formatDate(assessment.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewAssessment(${assessment.id})">View</button>
                            </td>
                        </tr>
                    `).join('');
                }

                /**
 * Update recent documents table
 */
                function updateRecentDocumentsTable(documents) {
                    const tbody = document.getElementById('recentDocumentsBody');
                    if (!tbody) return;

                    if (documents.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No recent documents found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = documents.map(doc => `
                        <tr>
                            <td>${doc.document_name || 'N/A'}</td>
                            <td><span class="badge bg-primary">${doc.document_type}</span></td>
                            <td><span class="badge bg-${getDocStatusColor(doc.verification_status)}">${doc.verification_status}</span></td>
                            <td>${formatDate(doc.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewDocument(${doc.id})">View</button>
                            </td>
                        </tr>
                    `).join('');
                }

                /**
                 * Update recent transactions table
                 */
                function updateRecentTransactionsTable(transactions) {
                    const tbody = document.getElementById('recentTransactionsBody');
                    if (!tbody) return;

                    if (transactions.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent transactions found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = transactions.map(txn => `
                        <tr>
                            <td>#${txn.id}</td>
                            <td>${txn.user_name || 'N/A'}</td>
                            <td><span class="badge bg-primary">${txn.transaction_type || 'N/A'}</span></td>
                            <td><span class="badge bg-${getStatusColor(txn.status)}">${txn.status}</span></td>
                            <td>${formatDate(txn.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewTransaction(${txn.id})">View</button>
                            </td>
                        </tr>
                    `).join('');
                }

                /**
                 * Update recent appointments table
                 */
                function updateRecentAppointmentsTable(appointments) {
                    const tbody = document.getElementById('recentAppointmentsBody');
                    if (!tbody) return;

                    if (appointments.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent appointments found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = appointments.map(apt => `
                        <tr>
                            <td>#${apt.id}</td>
                            <td>${apt.user_name || 'N/A'}</td>
                            <td>${apt.purpose || 'N/A'}</td>
                            <td><span class="badge bg-${getStatusColor(apt.status)}">${apt.status}</span></td>
                            <td>${formatDate(apt.appointment_date || apt.created_at)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment(${apt.id})">View</button>
                            </td>
                        </tr>
                    `).join('');
                }

                /**
                 * Update recent activity list
                 */
                function updateRecentActivityList(data) {
                    const list = document.getElementById('recentActivityList');
                    if (!list) return;

                    const activities = [];

                    // Combine recent data
                    if (data.recent_transactions) {
                        activities.push(...data.recent_transactions.map(t => ({
                            type: 'transaction',
                            text: `Transaction #${t.id} - ${t.status}`,
                            date: t.created_at,
                            status: t.status
                        })));
                    }

                    if (data.recent_appointments) {
                        activities.push(...data.recent_appointments.map(a => ({
                            type: 'appointment',
                            text: `Appointment #${a.id} - ${a.status}`,
                            date: a.created_at,
                            status: a.status
                        })));
                    }

                    if (data.recent_assessments) {
                        activities.push(...data.recent_assessments.map(ass => ({
                            type: 'assessment',
                            text: `Assessment #${ass.id} - ${ass.status}`,
                            date: ass.created_at,
                            status: ass.status
                        })));
                    }

                    // Sort by date
                    activities.sort((a, b) => new Date(b.date) - new Date(a.date));

                    if (activities.length === 0) {
                        list.innerHTML = '<div class="loading-item">No recent activity found</div>';
                        return;
                    }

                    list.innerHTML = activities.slice(0, 5).map(activity => `
                        <div class="todo-item ${activity.status === 'completed' ? 'completed' : 'pending'}">
                            <input type="checkbox" ${activity.status === 'completed' ? 'checked' : ''}>
                            <span class="todo-text">${activity.text}</span>
                            <span class="todo-date">${formatDate(activity.date)}</span>
                            <span class="todo-status ${activity.status === 'completed' ? 'done' : 'due'}">${activity.status}</span>
                        </div>
                    `).join('');
                }

                /**
                 * Refresh recent activity
                 */
                function refreshRecentActivity() {
                    loadRecentActivity();
                }

                /**
                 * Update recent activity table in overview tab
                 */
                function updateRecentActivityTable(activities) {
                    const tbody = document.getElementById('recentActivityTableBody');
                    if (!tbody) return;

                    if (activities.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center">No recent activity found</td></tr>';
                        return;
                    }

                    tbody.innerHTML = activities.map(activity => `
                        <tr>
                            <td>${activity.title || 'N/A'}</td>
                            <td><span class="badge bg-primary">${activity.type || 'N/A'}</span></td>
                            <td><span class="badge bg-${getStatusColor(activity.status)}">${activity.status || 'N/A'}</span></td>
                            <td>${formatDate(activity.created_at)}</td>
                        </tr>
                    `).join('');
                }

                /**
                 * Export dashboard data
                 */
                function exportDashboardData(type) {
                    showNotification(`Exporting ${type} data...`, 'info');
                    // Implementation for data export
                }

                /**
                 * Print dashboard data
                 */
                function printDashboardData(type) {
                    showNotification(`Printing ${type} data...`, 'info');
                    // Implementation for printing
                }

                /**
                 * Export assessment data
                 */
                function exportAssessmentData() {
                    showNotification('Exporting assessment data...', 'info');
                    // Implementation for assessment export
                }

                /**
                 * Export document data
                 */
                function exportDocumentData() {
                    showNotification('Exporting document data...', 'info');
                    // Implementation for document export
                }

                /**
                 * Export transaction data
                 */
                function exportTransactionData() {
                    showNotification('Exporting transaction data...', 'info');
                    // Implementation for transaction export
                }

                /**
                 * Export appointment data
                 */
                function exportAppointmentData() {
                    showNotification('Exporting appointment data...', 'info');
                    // Implementation for appointment export
                }

                /**
                 * Generate report
                 */
                function generateReport() {
                    showNotification('Generating report...', 'info');
                    // Implementation for report generation
                }

                /**
                 * Generate specific reports
                 */
                function generateAssessmentReport() {
                    showNotification('Generating assessment report...', 'info');
                }

                function generateDocumentReport() {
                    showNotification('Generating document report...', 'info');
                }

                function generatePerformanceReport() {
                    showNotification('Generating performance report...', 'info');
                }

                function generateValuationReport() {
                    showNotification('Generating valuation report...', 'info');
                }

                /**
                 * Download report
                 */
                function downloadReport(type) {
                    showNotification(`Downloading ${type} report...`, 'info');
                    // Implementation for report download
                }

                /**
                 * Initialize report charts
                 */
                function initializeReportCharts() {
                    // Initialize monthly trends chart
                    const monthlyCtx = document.getElementById('monthlyTrendsChart');
                    if (monthlyCtx) {
                        new Chart(monthlyCtx, {
                            type: 'line',
                            data: {
                                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                                datasets: [{
                                    label: 'Assessments',
                                    data: [12, 19, 3, 5, 2, 3],
                                    borderColor: 'rgb(75, 192, 192)',
                                    tension: 0.1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                        });
                    }

                    // Initialize processing time chart
                    const processingCtx = document.getElementById('processingTimeChart');
                    if (processingCtx) {
                        new Chart(processingCtx, {
                            type: 'bar',
                            data: {
                                labels: ['Pending', 'Processing', 'Completed'],
                                datasets: [{
                                    label: 'Documents',
                                    data: [5, 3, 12],
                                    backgroundColor: [
                                        'rgba(255, 99, 132, 0.2)',
                                        'rgba(54, 162, 235, 0.2)',
                                        'rgba(75, 192, 192, 0.2)'
                                    ],
                                    borderColor: [
                                        'rgb(255, 99, 132)',
                                        'rgb(54, 162, 235)',
                                        'rgb(75, 192, 192)'
                                    ],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                        });
                    }
                }

                /**
                 * Update dashboard charts
                 */
                function updateDashboardCharts(data) {
                    // Update assessment performance chart
                    updateAssessmentChart(data);

                    // Update property overview chart
                    updatePropertyChart(data);

                    // Update summary chart
                    updateSummaryChart(data);

                    // Update residential and commercial charts
                    updatePropertyTypeCharts(data);
                }

                /**
                 * Update assessment chart
                 */
                function updateAssessmentChart(data) {
                    const ctx = document.getElementById('assessmentChart');
                    if (!ctx) return;

                    // Implementation for assessment chart update
                }

                /**
                 * Update property chart
                 */
                function updatePropertyChart(data) {
                    const ctx = document.getElementById('propertyChart');
                    if (!ctx) return;

                    // Implementation for property chart update
                }

                /**
                 * Update summary chart
                 */
                function updateSummaryChart(data) {
                    const ctx = document.getElementById('summaryChart');
                    if (!ctx) return;

                    // Implementation for summary chart update
                }

                /**
                 * Initialize assessment performance chart
                 */
                function initializeAssessmentChart() {
                    const ctx = document.getElementById('assessmentChart');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                                datasets: [
                                    {
                                        label: 'Assessments Completed',
                                        data: [12, 19, 15, 25, 22, 18, 14],
                                        backgroundColor: '#007bff',
                                        borderColor: '#0056b3',
                                        borderWidth: 2,
                                        borderRadius: 8,
                                        borderSkipped: false,
                                    },
                                    {
                                        label: 'Processing Time (hours)',
                                        data: [2.5, 3.1, 2.8, 1.9, 2.2, 2.7, 3.0],
                                        backgroundColor: '#ffc107',
                                        borderColor: '#e0a800',
                                        borderWidth: 2,
                                        type: 'line',
                                        yAxisID: 'y1'
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false,
                                },
                                scales: {
                                    x: {
                                        display: true,
                                        title: {
                                            display: true,
                                            text: 'Day of Week'
                                        }
                                    },
                                    y: {
                                        type: 'linear',
                                        display: true,
                                        position: 'left',
                                        title: {
                                            display: true,
                                            text: 'Assessments Completed'
                                        }
                                    },
                                    y1: {
                                        type: 'linear',
                                        display: true,
                                        position: 'right',
                                        title: {
                                            display: true,
                                            text: 'Processing Time (hours)'
                                        },
                                        grid: {
                                            drawOnChartArea: false,
                                        },
                                    }
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            usePointStyle: true,
                                            padding: 20
                                        }
                                    }
                                }
                            }
                        });
                    }
                }

                /**
                 * Update property type charts
                 */
                function updatePropertyTypeCharts(data) {
                    const residentialEl = document.getElementById('residentialPercentage');
                    const commercialEl = document.getElementById('commercialPercentage');

                    if (residentialEl) {
                        residentialEl.textContent = data.property_types?.residential || '--';
                    }

                    if (commercialEl) {
                        commercialEl.textContent = data.property_types?.commercial || '--';
                    }
                }

                /**
                 * Get status color for badges
                 */
                function getStatusColor(status) {
                    const colors = {
                        'pending': 'warning',
                        'approved': 'success',
                        'rejected': 'danger',
                        'completed': 'success',
                        'active': 'primary',
                        'cancelled': 'secondary'
                    };
                    return colors[status] || 'secondary';
                }

                /**
                 * Get document status color
                 */
                function getDocStatusColor(status) {
                    const colors = {
                        'pending': 'warning',
                        'verified': 'success',
                        'rejected': 'danger',
                        'expired': 'secondary'
                    };
                    return colors[status] || 'secondary';
                }

                /**
                 * Format date for display
                 */
                function formatDate(dateString) {
                    if (!dateString) return 'N/A';
                    const date = new Date(dateString);
                    return date.toLocaleDateString();
                }

                /**
                 * View assessment details
                 */
                function viewAssessment(id) {
                    showNotification(`Viewing assessment #${id}`, 'info');
                    // Implementation for viewing assessment
                }

                /**
                 * View document details
                 */
                function viewDocument(id) {
                    showNotification(`Viewing document #${id}`, 'info');
                    // Implementation for viewing document
                }

                /**
                 * View transaction details
                 */
                function viewTransaction(id) {
                    showNotification(`Viewing transaction #${id}`, 'info');
                    // Implementation for viewing transaction
                }

                /**
                 * View appointment details
                 */
                function viewAppointment(id) {
                    showNotification(`Viewing appointment #${id}`, 'info');
                    // Implementation for viewing appointment
                }



                // ================= Documents: Listing, Filters, Verify/Reject =================
                let docView = 'grid';

                document.addEventListener('DOMContentLoaded', function () {
                    // Initialize dashboard
                    console.log('Initializing dashboard...');
                    loadDashboardData();
                    loadMetrics();
                    loadRecentActivity();

                    // Initialize charts
                    initializeAssessmentChart();

                    // Initialize document management
                    const listBtn = document.getElementById('docListBtn');
                    const gridBtn = document.getElementById('docGridBtn');
                    const statusSel = document.getElementById('docStatusFilter');
                    const searchInput = document.getElementById('docSearch');

                    if (listBtn && gridBtn) {
                        listBtn.addEventListener('click', function () {
                            docView = 'list';
                            const lw = document.getElementById('documentsListWrapper');
                            const gw = document.getElementById('documentsGridWrapper');
                            if (lw) lw.style.display = '';
                            if (gw) gw.style.display = 'none';
                            listBtn.classList.add('active');
                            gridBtn.classList.remove('active');
                        });
                        gridBtn.addEventListener('click', function () {
                            docView = 'grid';
                            const lw = document.getElementById('documentsListWrapper');
                            const gw = document.getElementById('docGridWrapper');
                            if (lw) lw.style.display = 'none';
                            if (gw) gw.style.display = '';
                            gridBtn.classList.add('active');
                            listBtn.classList.remove('active');
                        });
                    }

                    if (statusSel) statusSel.addEventListener('change', loadDocuments);
                    if (searchInput) searchInput.addEventListener('input', debounce(loadDocuments, 300));

                    loadDocuments();
                });

                function loadDocuments() {
                    setLoading('documents', true);
                    const tbody = document.getElementById('documentsTableBody');
                    const grid = document.getElementById('documentsGrid');
                    const status = document.getElementById('docStatusFilter')?.value || 'pending';
                    const search = document.getElementById('docSearch')?.value || '';

                    // For now we load pending from API and filter client-side; extend later with params
                    fetch('<?= base_url('assessor/documents') ?>', { method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(r => r.json())
                        .then(res => {
                            setLoading('documents', false);
                            if (!res.success) { showNotification('Failed to load documents', 'error'); return; }
                            let docs = res.data || [];
                            if (status) docs = docs.filter(d => (d.verification_status || '').toLowerCase() === status.toLowerCase());
                            if (search) {
                                const s = search.toLowerCase();
                                docs = docs.filter(d => (d.document_name || '').toLowerCase().includes(s) || (d.document_type || '').toLowerCase().includes(s));
                            }

                            // Update dashboard cards (basic: pending only available from this endpoint)
                            try {
                                const pending = docs.filter(d => (d.verification_status || '').toLowerCase() === 'pending').length;
                                const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                                el('docPending', pending);
                            } catch (_) { }

                            // keep a reference for preview lookup
                            window.lastDocuments = docs;

                            if (tbody) tbody.innerHTML = docs.map(d => `
                                <tr>
                                    <td><span class=\"badge bg-primary\">${d.document_type}</span></td>
                                    <td>${d.document_name}</td>
                                    <td>${d.user_id || ''}</td>
                                    <td>${d.transaction_id ? ('TXN #' + d.transaction_id) : (d.appointment_id ? ('APPT #' + d.appointment_id) : '')}</td>
                                    <td><span class=\"badge bg-${getDocStatusColor(d.verification_status)}\">${d.verification_status}</span></td>
                                    <td>${formatDate(d.created_at || '')}</td>
                                    <td>
                                        <div class=\"btn-group btn-group-sm\">
                                            <button class=\"btn btn-outline-primary\" onclick=\"openDocPreview(${d.id})\">View</button>
                                            <button class=\"btn btn-outline-success\" onclick=\"verifyDocument(${d.id})\">Verify</button>
                                            <button class=\"btn btn-outline-danger\" onclick=\"rejectDocument(${d.id})\">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                            `).join('');

                            if (grid) grid.innerHTML = docs.map(d => `
                                <div class=\"col-md-3 mb-3\">
                                    <div class=\"card h-100\">
                                        <div class=\"card-body\">
                                            <div class=\"d-flex justify-content-between align-items-start\">
                                                <div>
                                                    <div class=\"fw-bold\">${d.document_name}</div>
                                                    <div class=\"text-muted small\">${d.document_type}</div>
                                                </div>
                                                    <span class=\"badge bg-${getDocStatusColor(d.verification_status)}\">${d.verification_status}</span>
                                            </div>
                                            <div class=\"mt-2 text-muted small\">Uploaded: ${formatDate(d.created_at || '')}</div>
                                        </div>
                                        <div class=\"card-footer d-flex justify-content-end gap-2\">
                                            <button class=\"btn btn-sm btn-outline-primary\" onclick=\"openDocPreview(${d.id})\">View</button>
                                            <button class=\"btn btn-sm btn-outline-success\" onclick=\"verifyDocument(${d.id})\">Verify</button>
                                            <button class=\"btn btn-sm btn-outline-danger\" onclick=\"rejectDocument(${d.id})\">Reject</button>
                                        </div>
                                    </div>
                                </div>
                            `).join('');
                        })
                        .catch(() => { setLoading('documents', false); showNotification('Failed to load documents', 'error'); });
                }

                function getDocStatusColor(s) {
                    const m = { pending: 'warning', verified: 'success', rejected: 'danger', expired: 'secondary' };
                    return m[(s || '').toLowerCase()] || 'secondary';
                }

                function verifyDocument(id) {
                    const payload = new URLSearchParams({ document_id: id, notes: '' });
                    fetch('<?= base_url('assessor/document/verify') ?>', { method: 'POST', headers: { 'X - Requested - With': 'XMLHttpRequest', 'Content - Type': 'application / x - www - form - urlencoded' }, body: payload.toString() })
                        .then(r => r.json()).then(res => { if (res.success) { showNotification('Document verified', 'success'); loadDocuments(); } else { showNotification('Failed to verify', 'error'); } })
                        .catch(() => showNotification('Failed to verify', 'error'));
                }

                function rejectDocument(id) {
                    const reason = prompt('Reason for rejection:') || '';
                    const payload = new URLSearchParams({ document_id: id, reason });
                    fetch('<?= base_url('assessor/document/reject') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' }, body: payload.toString() })
                        .then(r => r.json()).then(res => { if (res.success) { showNotification('Document rejected', 'success'); loadDocuments(); } else { showNotification('Failed to reject', 'error'); } })
                        .catch(() => showNotification('Failed to reject', 'error'));
                }

                function openDocPreview(id) {
                    const docs = window.lastDocuments || [];
                    const d = docs.find(x => String(x.id) === String(id)) || {};
                    const mime = (d.file_type || '').toLowerCase();
                    const rawUrl = '<?= base_url('owner/documents/serve') ?>/' + id;

                    // PDF -> PDF.js viewer if available; otherwise open raw
                    if (mime === 'application/pdf' || rawUrl.toLowerCase().endsWith('.pdf')) {
                        const viewer = '<?= base_url('pdfjs/web/viewer.html') ?>';
                        if (viewer && viewer.indexOf('undefined') === -1) {
                            const viewerUrl = viewer + '?file=' + encodeURIComponent(rawUrl);
                            window.open(viewerUrl, '_blank');
                        } else {
                            window.open(rawUrl, '_blank');
                        }
                        return;
                    }

                    // Images -> GLightbox (no auto-destroy, full overlay)
                    if (mime.startsWith('image/') || /\.(png|jpe?g|gif|webp|bmp|svg)$/i.test((d.original_filename || ''))) {
                        try {
                            // Reuse a single instance with dynamic elements
                            if (!window.__glightbox) {
                                window.__glightbox = GLightbox({ zoomable: true, touchNavigation: true });
                            }
                            window.__glightbox.setElements([{ href: rawUrl, type: 'image' }]);
                            window.__glightbox.open();
                        } catch (e) {
                            // Fallback
                            window.open(rawUrl, '_blank');
                        }
                        return;
                    }

                    // Other types -> open in new tab
                    window.open(rawUrl, '_blank');
                }

                let currentZoom = 1;
                document.getElementById('zoomInBtn')?.addEventListener('click', () => { currentZoom = Math.min(4, currentZoom + 0.1); document.getElementById('imagePreview').style.transform = 'scale(' + currentZoom + ')'; });
                document.getElementById('zoomOutBtn')?.addEventListener('click', () => { currentZoom = Math.max(0.2, currentZoom - 0.1); document.getElementById('imagePreview').style.transform = 'scale(' + currentZoom + ')'; });
                document.getElementById('zoomResetBtn')?.addEventListener('click', () => { currentZoom = 1; document.getElementById('imagePreview').style.transform = 'scale(1)'; });

                // (Property Assessments section removed)

                // Transaction management functions
                let itemsPerPage = 10;
                let currentPage = 1;
                let currentFilters = {
                    search: '',
                    status: '',
                    priority: '',
                    transaction_type: '',
                    assigned_to: ''
                };

                // Load transactions when page loads
                document.addEventListener('DOMContentLoaded', function () {
                    loadAssessors(); // Load assessors for the filter
                    loadTransactions();

                    // Add event listeners for filters
                    document.getElementById('transactionSearch').addEventListener('input', debounce(function (e) {
                        currentFilters.search = e.target.value;
                        currentPage = 1;
                        loadTransactions();
                    }, 300));

                    document.getElementById('statusFilter').addEventListener('change', function (e) {
                        currentFilters.status = e.target.value;
                        currentPage = 1;
                        loadTransactions();
                    });

                    document.getElementById('priorityFilter').addEventListener('change', function (e) {
                        currentFilters.priority = e.target.value;
                        currentPage = 1;
                        loadTransactions();
                    });

                    // Add event listeners for new filters
                    document.getElementById('transactionTypeFilter').addEventListener('change', function (e) {
                        currentFilters.transaction_type = e.target.value;
                        currentPage = 1;
                        loadTransactions();
                    });

                    document.getElementById('assignedToFilter').addEventListener('change', function (e) {
                        currentFilters.assigned_to = e.target.value;
                        currentPage = 1;
                        loadTransactions();
                    });
                });

                // Load assessors for the assigned_to filter
                function loadAssessors() {
                    fetch('<?= base_url("owner/assessors/list") ?>', {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.assessors) {
                                const select = document.getElementById('assignedToFilter');
                                // Keep the default options
                                const defaultOptions = select.innerHTML;

                                // Add assessor options
                                data.assessors.forEach(assessor => {
                                    const option = document.createElement('option');
                                    option.value = assessor.user_id;
                                    option.textContent = `${assessor.firstname} ${assessor.lastname}`;
                                    select.appendChild(option);
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error loading assessors:', error);
                        });
                }
                function loadTransactions() {
                    setLoading('transactions', true);
                    console.log('Starting loadTransactions...');
                    console.log('Current page:', currentPage, 'Items per page:', itemsPerPage);
                    console.log('Current filters:', currentFilters);

                    // Show global loading overlay for major operations
                    showLoading('Loading Transactions...', 'Fetching transaction data from the server.');

                    // Also show local loading for immediate feedback
                    showTransactionsLoading();

                    // Build query parameters
                    const params = new URLSearchParams({
                        limit: itemsPerPage,
                        page: currentPage,
                        search: currentFilters.search,
                        status: currentFilters.status,
                        priority: currentFilters.priority,
                        transaction_type: currentFilters.transaction_type,
                        assigned_to: currentFilters.assigned_to
                    });

                    console.log('Request parameters:', params.toString());

                    const url = `<?= base_url('assessor/transactions') ?>?${params}`;
                    console.log('Fetching transactions from URL:', url);

                    fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    })
                        .then(response => {
                            console.log('Response received:', response.status, response.statusText);
                            console.log('Response headers:', response.headers);
                            if (!response.ok) {
                                throw new Error(`Network response was not ok: ${response.status} ${response.statusText}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log('Data received:', data);

                            // Hide all loading states
                            hideLoading();
                            hideTransactionsLoading();

                            if (data.success) {
                                console.log('Rendering transactions:', data.transactions);
                                console.log('Pagination data:', data.pagination);
                                // Update dashboard using backend stats when available
                                if (data.stats) {
                                    const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                                    el('txTotal', data.stats.total ?? 0);
                                    el('txPending', (data.stats.pending ?? 0));
                                    const inProg = (data.stats.in_progress ?? 0) + (data.stats.processing ?? 0);
                                    el('txInProgress', inProg);
                                    el('txCompleted', (data.stats.completed ?? 0));
                                }
                                renderTransactions(data.transactions);
                                if (data.pagination) {
                                    renderPagination(data.pagination);
                                }
                            } else {
                                console.error('API Error:', data.message);
                                showError(data.message || 'Failed to load transactions');
                            }
                        })
                        .catch(error => {
                            console.error('Error loading transactions:', error);

                            // Hide all loading states
                            hideLoading();
                            hideTransactionsLoading();

                            showError('Failed to connect to server. Please try again.');
                        });
                }

                function addExportButton() {
                    const container = document.querySelector('#transactionsActionsSecondary .btn-group');
                    if (!container || document.getElementById('txExportBtn')) return;
                    const btn = document.createElement('button');
                    btn.id = 'txExportBtn';
                    btn.className = 'btn btn-outline-secondary';
                    btn.innerHTML = '<i class="fas fa-file-export me-1"></i>Export CSV';
                    btn.onclick = () => {
                        const params = new URLSearchParams({
                            limit: itemsPerPage,
                            page: currentPage,
                            search: currentFilters.search,
                            status: currentFilters.status,
                            priority: currentFilters.priority,
                            transaction_type: currentFilters.transaction_type,
                            assigned_to: currentFilters.assigned_to
                        });
                        window.open('<?= base_url('assessor/transactions/export') ?>?' + params.toString(), '_blank');
                    };
                    container.appendChild(btn);
                }

                // Ensure export button exists on load
                document.addEventListener('DOMContentLoaded', addExportButton);

                // Listen for theme changes and re-render transactions
                document.addEventListener('DOMContentLoaded', function () {
                    // Create a mutation observer to watch for theme changes
                    const observer = new MutationObserver(function (mutations) {
                        mutations.forEach(function (mutation) {
                            if (mutation.type === 'attributes' && mutation.attributeName === 'data-bs-theme') {
                                // Theme changed, re-render transactions if they exist
                                if (window.currentTransactions && window.currentTransactions.length > 0) {
                                    renderTransactions(window.currentTransactions);
                                }
                            }
                        });
                    });

                    // Start observing the document element for theme changes
                    observer.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['data-bs-theme']
                    });
                });

                // Function to get current theme and apply dark theme classes
                function getThemeClasses() {
                    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                    return {
                        isDark: isDark,
                        cardClass: isDark ? 'dark-theme-card' : '',
                        textClass: isDark ? 'dark-theme-text' : '',
                        bgClass: isDark ? 'dark-theme-bg' : '',
                        borderClass: isDark ? 'dark-theme-border' : ''
                    };
                }

                function renderTransactions(transactions) {
                    const tbody = document.getElementById('transactionsTableBody');
                    const table = document.getElementById('transactionsTable');
                    const noTransactions = document.getElementById('noTransactions');
                    const theme = getThemeClasses();

                    if (!transactions || transactions.length === 0) {
                        table.style.display = 'none';
                        noTransactions.style.display = 'block';
                        return;
                    }

                    table.style.display = 'block';
                    noTransactions.style.display = 'none';

                    // Update dashboard cards for transactions
                    try {
                        const total = transactions.length;
                        const countByStatus = (s) => transactions.filter(t => (t.status || '').toLowerCase() === s).length;
                        const pending = countByStatus('pending');
                        const inProgress = countByStatus('in_progress') + countByStatus('processing');
                        const completed = countByStatus('completed');
                        const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                        el('txTotal', total);
                        el('txPending', pending);
                        el('txInProgress', inProgress);
                        el('txCompleted', completed);
                    } catch (_) { }

                    tbody.innerHTML = transactions.map((transaction, index) => `
                        <tr class="transaction-row clickable-row ${theme.bgClass}" data-transaction-id="${transaction.id}" onclick="toggleTransactionDetails(${index})" style="cursor: pointer;">
                            <td onclick="event.stopPropagation();">
                                <div class="form-check">
                                    <input class="form-check-input transaction-checkbox" type="checkbox" 
                                           value="${transaction.id}" 
                                           id="transaction-${transaction.id}"
                                           onchange="updateBulkActions()">
                                    <label class="form-check-label" for="transaction-${transaction.id}"></label>
                                </div>
                            </td>
                            <td>
                                <span class="transaction-id ${theme.textClass}">${transaction.transaction_id || '-'}</span>
                            </td>
                            <td>
                                <div class="owner-info">
                                    <strong class="${theme.textClass}">${transaction.owner_name || '-'}</strong>
                                    <small class="d-block text-muted ${theme.textClass}">${transaction.owner_email || ''}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">${transaction.transaction_type || '-'}</span>
                            </td>
                            <td>
                                <div class="sub-transaction ${theme.textClass}">
                                    ${transaction.sub_transaction || transaction.sub_type || 'Certification'}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-${transaction.source === 'guest' ? 'secondary' : 'primary'}" title="${transaction.source === 'guest' ? 'Guest Application (Public)' : 'User Transaction (Logged-in)'}">
                                    <i class="fas fa-${transaction.source === 'guest' ? 'user-alt' : 'user-check'} me-1"></i>
                                    ${transaction.source === 'guest' ? 'Guest' : 'User'}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted ${theme.textClass}">${transaction.assigned_to_name || 'Unassigned'}</small>
                            </td>
                            <td>
                                <span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status || '-'}</span>
                            </td>
                            <td>
                                <span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority || '-'}</span>
                            </td>
                            <td>
                                <small class="${theme.textClass}">${formatDate(transaction.created_at)}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="btn-group btn-group-sm me-2">
                                        <button class="btn btn-outline-success btn-sm" onclick="event.stopPropagation(); updateTransactionStatus('${transaction.id}')" title="Update Status">
                                            <i class="fas fa-edit me-1"></i>Update
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm individual-delete-btn" onclick="event.stopPropagation(); deleteTransaction('${transaction.id}')" title="Delete Transaction">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                        <button class="btn btn-outline-info btn-sm" onclick="event.stopPropagation(); downloadTransaction('${transaction.id}')" title="Download">
                                            <i class="fas fa-download me-1"></i>Download
                                        </button>
                                    </div>
                                    <i class="fas fa-chevron-down text-muted ${theme.textClass}" id="chevron-${index}" style="font-size: 14px; cursor: pointer;" onclick="event.stopPropagation(); toggleTransactionDetails(${index})" title="Toggle Details"></i>
                                </div>
                            </td>
                        </tr>
                                                <tr class="transaction-details-row ${theme.bgClass}" id="details-${index}">
                            <td colspan="10">
                                <div class="transaction-dropdown-container ${theme.bgClass} ${theme.borderClass}">
                                    <!-- Enhanced Header with Status and Actions -->
                                    <div class="dropdown-header ${theme.borderClass}">
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <div class="transaction-info">
                                                <h5 class="mb-1 text-primary ${theme.textClass}">
                                                    <i class="fas fa-file-alt me-2"></i>
                                                    ${transaction.transaction_id || 'N/A'}
                                                </h5>
                                                <span class="badge bg-${getStatusColor(transaction.status)} status-badge">
                                                    <i class="fas fa-${getStatusIcon(transaction.status)} me-1"></i>
                                                    ${transaction.status || 'Pending'}
                                                </span>
                                            </div>
                                            <div class="action-buttons">
                                                <button class="btn btn-success btn-sm me-2" onclick="event.stopPropagation(); updateTransactionStatus('${transaction.id}', '${index}')" title="Update Status">
                                                    <i class="fas fa-edit me-1"></i>Update Status
                                                </button>
                                                <button class="btn btn-danger btn-sm me-2" onclick="event.stopPropagation(); deleteTransaction('${transaction.id}')" title="Delete Transaction">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                                <button class="btn btn-info btn-sm" onclick="event.stopPropagation(); downloadTransactionPDF('${transaction.id}')" title="Download PDF">
                                                    <i class="fas fa-file-pdf me-1"></i>Download PDF
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Transaction Information Display -->
                                    <div class="mb-4">
                                        <h6 class="text-muted mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Transaction Information
                                        </h6>
                                    </div>

                                    <!-- Transaction Information Content -->
                                    <div class="row g-4">
                                        <!-- Left Column -->
                                        <div class="col-lg-6">
                                            <!-- Owner Information Card -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-user text-primary me-2"></i>
                                                        Owner Information
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    <div class="info-row">
                                                        <span class="info-label">Full Name:</span>
                                                        <span class="info-value">${transaction.owner_name || 'N/A'}</span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Email:</span>
                                                        <span class="info-value">
                                                            ${transaction.owner_email ?
                            `<a href="mailto:${transaction.owner_email}" class="text-decoration-none">${transaction.owner_email}</a>` :
                            'N/A'
                        }
                                                        </span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Phone:</span>
                                                        <span class="info-value">
                                                            ${transaction.owner_phone ?
                            `<a href="tel:${transaction.owner_phone}" class="text-decoration-none">${transaction.owner_phone}</a>` :
                            'N/A'
                        }
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Property Information Card -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-home text-success me-2"></i>
                                                        Property Information
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    ${transaction.property_owner_name ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Property Owner:</span>
                                                        <span class="info-value">${transaction.property_owner_name}</span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.tax_declaration_nos ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Tax Declaration No:</span>
                                                        <span class="info-value"><strong>${transaction.tax_declaration_nos}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.title_number ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Title Number:</span>
                                                        <span class="info-value"><strong>${transaction.title_number}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Complete Address:</span>
                                                        <span class="info-value">${getCompleteAddress(transaction)}</span>
                                                    </div>
                                                    ${(transaction.unit_no || transaction.lot_no || transaction.block_no) ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Unit/Lot/Block:</span>
                                                        <span class="info-value">
                                                            ${transaction.unit_no ? `Unit ${transaction.unit_no}` : ''}
                                                            ${transaction.lot_no ? `Lot ${transaction.lot_no}` : ''}
                                                            ${transaction.block_no ? `Block ${transaction.block_no}` : ''}
                                                        </span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.barangay ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Barangay:</span>
                                                        <span class="info-value">${transaction.barangay}</span>
                                                    </div>
                                                    ` : ''}
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-lg-6">
                                            <!-- Transaction Details Card -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-info-circle text-info me-2"></i>
                                                        Transaction Details
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    <div class="info-row">
                                                        <span class="info-label">Transaction Code:</span>
                                                        <span class="info-value">
                                                            <code class="transaction-code">${transaction.transaction_code || 'N/A'}</code>
                                                        </span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Transaction Type:</span>
                                                        <span class="info-value">
                                                            <span class="badge bg-info">${transaction.transaction_type || 'N/A'}</span>
                                                        </span>
                                                    </div>
                                                    ${transaction.sub_transaction ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Sub-Transaction:</span>
                                                        <span class="info-value"><em>${transaction.sub_transaction}</em></span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.purpose ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Purpose:</span>
                                                        <span class="info-value">${transaction.purpose}</span>
                                                    </div>
                                                    ` : ''}
                                                    ${(transaction.cert_types || transaction.cert_copies) ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Certificate:</span>
                                                        <span class="info-value">
                                                            ${transaction.cert_types || 'N/A'} 
                                                            ${transaction.cert_copies ? `(${transaction.cert_copies} copies)` : ''}
                                                        </span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.names_to_search ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Names to Search:</span>
                                                        <span class="info-value"><strong>${transaction.names_to_search}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.traceback_year ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Traceback Year:</span>
                                                        <span class="info-value"><strong>${transaction.traceback_year}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Source:</span>
                                                        <span class="info-value">
                                                            <span class="badge bg-${transaction.source === 'guest' ? 'secondary' : 'primary'}">
                                                                ${transaction.source === 'guest' ? 'Guest Application' : 'User Transaction'}
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div class="info-row">
                                                        <span class="info-label">Priority:</span>
                                                        <span class="info-value">
                                                            <span class="badge bg-${getPriorityColor(transaction.priority)}">
                                                                ${transaction.priority || 'Normal'}
                                                            </span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Timeline & Additional Info -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-clock text-warning me-2"></i>
                                                        Timeline
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    <div class="info-row">
                                                        <span class="info-label">Submitted:</span>
                                                        <span class="info-value">${formatDate(transaction.created_at)}</span>
                                                    </div>
                                                    ${transaction.processed_at ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Last Processed:</span>
                                                        <span class="info-value">${formatDate(transaction.processed_at)}</span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Estimated Completion:</span>
                                                        <span class="info-value">${transaction.estimated_completion ? formatDate(transaction.estimated_completion) : 'Not set'}</span>
                                                    </div>
                                                    ${transaction.actual_completion ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Actual Completion:</span>
                                                        <span class="info-value text-success"><strong>${formatDate(transaction.actual_completion)}</strong></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Assigned To:</span>
                                                        <span class="info-value">
                                                            ${transaction.assigned_to_name ?
                            `<span class="badge bg-primary">${transaction.assigned_to_name}</span>` :
                            '<span class="badge bg-secondary">Unassigned</span>'
                        }
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Additional Information -->
                                            <div class="info-section">
                                                <div class="section-header">
                                                    <h6 class="section-title">
                                                        <i class="fas fa-comment text-secondary me-2"></i>
                                                        Additional Information
                                                    </h6>
                                                </div>
                                                <div class="section-content">
                                                    ${transaction.requestor_address ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Requestor Address:</span>
                                                        <span class="info-value">${transaction.requestor_address}</span>
                                                    </div>
                                                    ` : ''}
                                                    ${transaction.requirements ? `
                                                    <div class="info-row">
                                                        <span class="info-label">Requirements:</span>
                                                        <span class="info-value"><small>${transaction.requirements}</small></span>
                                                    </div>
                                                    ` : ''}
                                                    <div class="info-row">
                                                        <span class="info-label">Remarks:</span>
                                                        <span class="info-value">${transaction.remarks || 'No remarks'}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>







                                <!-- Status Update Modal Trigger (Hidden, for inline editing) -->
                                <div class="status-update-section" id="status-update-${index}" style="display: none;">
                                    <div class="alert alert-light border mt-3">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <label class="form-label fw-bold mb-2">Update Transaction Status:</label>
                                                <select class="form-select" id="status-select-${index}">
                                                    <option value="">Choose new status...</option>
                                                    <option value="pending" ${transaction.status === 'pending' ? 'selected' : ''}>Pending</option>
                                                    <option value="processing" ${transaction.status === 'processing' ? 'selected' : ''}>Processing</option>
                                                    <option value="approved" ${transaction.status === 'approved' ? 'selected' : ''}>Approved</option>
                                                    <option value="completed" ${transaction.status === 'completed' ? 'selected' : ''}>Completed</option>
                                                    <option value="rejected" ${transaction.status === 'rejected' ? 'selected' : ''}>Rejected</option>
                                                    <option value="on_hold" ${transaction.status === 'on_hold' ? 'selected' : ''}>On Hold</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <button class="btn btn-success me-2" onclick="saveStatusUpdate('${transaction.id}', '${index}')">
                                                    <i class="fas fa-check me-1"></i>Save
                                                </button>
                                                <button class="btn btn-secondary" onclick="cancelStatusUpdate('${index}')">
                                                    <i class="fas fa-times me-1"></i>Cancel
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    `).join('');

                    // Store transactions data for toggle function
                    window.currentTransactions = transactions;
                }

                function renderPagination(pagination) {
                    const paginationContainer = document.getElementById('transactionsPagination');

                    if (!pagination || pagination.total_pages <= 1) {
                        paginationContainer.style.display = 'none';
                        return;
                    }

                    paginationContainer.style.display = 'block';
                    const ul = paginationContainer.querySelector('ul');

                    let paginationHTML = '';

                    // Previous button
                    paginationHTML += `
                        <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                            <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${pagination.current_page - 1}); return false;">Previous</a>
                        </li>
                    `;

                    // Page numbers
                    for (let i = 1; i <= pagination.total_pages; i++) {
                        if (i === pagination.current_page ||
                            i === 1 ||
                            i === pagination.total_pages ||
                            (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
                            paginationHTML += `
                                <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                                    <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${i}); return false;">${i}</a>
                                </li>
                            `;
                        } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
                            paginationHTML += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }

                    // Next button
                    paginationHTML += `
                        <li class="page-item ${pagination.current_page === pagination.total_pages ? 'disabled' : ''}">
                            <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${pagination.current_page + 1}); return false;">Next</a>
                        </li>
                    `;

                    ul.innerHTML = paginationHTML;
                }

                function changePage(page) {
                    console.log('Changing page from', currentPage, 'to', page);
                    if (page < 1) {
                        console.warn('Invalid page number:', page);
                        return;
                    }
                    currentPage = parseInt(page);
                    console.log('Current page set to:', currentPage);
                    loadTransactions();
                }

                function refreshTransactions() {
                    currentPage = 1;
                    loadTransactions();
                }

                // Helper functions for transaction dropdown
                function getStatusColor(status) {
                    const colors = {
                        'pending': 'pending',
                        'processing': 'processing',
                        'approved': 'approved',
                        'completed': 'completed',
                        'rejected': 'rejected',
                        'on_hold': 'on_hold'
                    };
                    return colors[status] || 'pending';
                }

                function getStatusIcon(status) {
                    const icons = {
                        'pending': 'clock',
                        'processing': 'cog',
                        'approved': 'check',
                        'completed': 'check-circle',
                        'rejected': 'times',
                        'on_hold': 'pause'
                    };
                    return icons[status] || 'clock';
                }

                // Delete transaction functionality
                function deleteTransaction(transactionId) {
                    if (!confirm('Are you sure you want to delete this transaction? This action cannot be undone.')) {
                        return;
                    }

                    showLoading('Deleting Transaction...', 'Please wait while we process your request.');

                    fetch(`<?= base_url('assessor/delete-transaction') ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            transaction_id: transactionId
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            hideLoading();

                            if (data.success) {
                                showNotification('Transaction deleted successfully!', 'success');
                                // Refresh the transactions list
                                loadTransactions();
                            } else {
                                showNotification(data.message || 'Failed to delete transaction', 'error');
                            }
                        })
                        .catch(error => {
                            hideLoading();
                            console.error('Error deleting transaction:', error);
                            showNotification('Failed to delete transaction. Please try again.', 'error');
                        });
                }

                // Status update functionality
                function updateTransactionStatus(transactionId, index) {
                    console.log('Opening status update for transaction:', transactionId);
                    const statusSection = document.getElementById(`status-update-${index}`);

                    if (statusSection) {
                        statusSection.style.display = statusSection.style.display === 'none' ? 'block' : 'none';
                    }
                }

                function saveStatusUpdate(transactionId, index) {
                    const statusSelect = document.getElementById(`status-select-${index}`);
                    const newStatus = statusSelect.value;

                    if (!newStatus) {
                        showAlert('Please select a new status', 'warning');
                        return;
                    }

                    console.log('Saving status update:', { transactionId, newStatus });

                    // Show loading state
                    const saveBtn = event.target;
                    const originalText = saveBtn.innerHTML;
                    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
                    saveBtn.disabled = true;

                    // TODO: Make API call to update transaction status
                    // For now, simulate API call
                    setTimeout(() => {
                        // Reset button
                        saveBtn.innerHTML = originalText;
                        saveBtn.disabled = false;

                        // Hide status update section
                        cancelStatusUpdate(index);

                        // Show success message
                        showAlert('Transaction status updated successfully!', 'success');

                        // Refresh transactions to show updated status
                        loadTransactions();
                    }, 1000);
                }

                function cancelStatusUpdate(index) {
                    const statusSection = document.getElementById(`status-update-${index}`);
                    if (statusSection) {
                        statusSection.style.display = 'none';
                    }
                }

                // PDF download functionality
                function downloadTransactionPDF(transactionId) {
                    console.log('Downloading PDF for transaction:', transactionId);

                    const downloadBtn = event.target.closest('button');
                    const originalText = downloadBtn.innerHTML;

                    // Show loading state
                    downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating PDF...';
                    downloadBtn.disabled = true;

                    // TODO: Make API call to generate and download PDF
                    // For now, simulate PDF generation
                    setTimeout(() => {
                        // Reset button
                        downloadBtn.innerHTML = originalText;
                        downloadBtn.disabled = false;

                        // Show success message
                        showAlert('PDF generated successfully! Download will start shortly.', 'success');

                        // TODO: Trigger actual file download
                        // window.location.href = `/assessor/download-pdf/${transactionId}`;
                    }, 2000);
                }

                // Alert notification system
                function showAlert(message, type = 'info') {
                    // Remove existing alerts
                    const existingAlerts = document.querySelectorAll('.custom-alert');
                    existingAlerts.forEach(alert => alert.remove());

                    // Create new alert
                    const alertDiv = document.createElement('div');
                    alertDiv.className = `alert alert-${type} alert-dismissible fade show custom-alert position-fixed`;
                    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 350px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);';

                    alertDiv.innerHTML = `
                        <i class="fas fa-${getAlertIcon(type)} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;

                    document.body.appendChild(alertDiv);

                    // Auto-remove after 4 seconds
                    setTimeout(() => {
                        if (alertDiv && alertDiv.parentNode) {
                            alertDiv.remove();
                        }
                    }, 4000);
                }

                function getAlertIcon(type) {
                    const icons = {
                        'success': 'check-circle',
                        'warning': 'exclamation-triangle',
                        'danger': 'exclamation-circle',
                        'info': 'info-circle'
                    };
                    return icons[type] || 'info-circle';
                }
                // Helper function to build complete address
                function getCompleteAddress(transaction) {
                    const parts = [];

                    // Add unit/lot/block if available
                    if (transaction.unit_no) parts.push(`Unit ${transaction.unit_no}`);
                    if (transaction.lot_no) parts.push(`Lot ${transaction.lot_no}`);
                    if (transaction.block_no) parts.push(`Block ${transaction.block_no}`);

                    // Add street and location
                    if (transaction.street) parts.push(transaction.street);
                    if (transaction.location) parts.push(transaction.location);

                    // Add barangay
                    if (transaction.barangay) parts.push(`Brgy. ${transaction.barangay}`);

                    return parts.length > 0 ? parts.join(', ') : 'Address not specified';
                }

                // Transaction-specific UI state functions
                function showTransactionsLoading() {
                    const localLoading = document.getElementById('transactionsLoading');
                    const tableElement = document.getElementById('transactionsTable');
                    const noTransactions = document.getElementById('noTransactions');
                    const transactionsError = document.getElementById('transactionsError');

                    if (localLoading) localLoading.style.display = 'block';
                    if (tableElement) tableElement.style.display = 'none';
                    if (noTransactions) noTransactions.style.display = 'none';
                    if (transactionsError) transactionsError.style.display = 'none';
                }

                function hideTransactionsLoading() {
                    const localLoading = document.getElementById('transactionsLoading');
                    if (localLoading) localLoading.style.display = 'none';
                }

                function showError(message) {
                    const transactionsError = document.getElementById('transactionsError');
                    const errorText = document.getElementById('errorText');
                    const transactionsTable = document.getElementById('transactionsTable');
                    const noTransactions = document.getElementById('noTransactions');

                    if (transactionsError) transactionsError.style.display = 'block';
                    if (errorText) errorText.textContent = message;
                    if (transactionsTable) transactionsTable.style.display = 'none';
                    if (noTransactions) noTransactions.style.display = 'none';
                }

                function getPriorityColor(priority) {
                    const colors = {
                        'low': 'secondary',
                        'normal': 'primary',
                        'high': 'warning',
                        'urgent': 'danger'
                    };
                    return colors[priority] || 'secondary';
                }

                function formatDate(dateString) {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }

                function viewTransaction(transactionId) {
                    // Open transaction detail modal with the ID
                    openTransactionDetail(transactionId);
                }

                function updateTransactionStatus(transactionId) {
                    // Open status update modal
                    openTransactionStatusModal(transactionId);
                }

                function downloadTransaction(transactionId) {
                    // Download transaction document
                    window.location.href = `<?= base_url('assessor/transactions/') ?>${transactionId}/download`;
                }

                /**
                 * Toggle transaction details dropdown
                 */
                function toggleTransactionDetails(index) {
                    console.log('toggleTransactionDetails called with index:', index);
                    const detailsRow = document.getElementById(`details-${index}`);
                    const chevron = document.getElementById(`chevron-${index}`);

                    console.log('detailsRow:', detailsRow);
                    console.log('chevron:', chevron);

                    if (!detailsRow.classList.contains('show')) {
                        console.log('Opening dropdown for index:', index);
                        // Close all other open details
                        document.querySelectorAll('.transaction-details-row').forEach(row => {
                            row.classList.remove('show');
                        });
                        document.querySelectorAll('[id^="chevron-"]').forEach(icon => {
                            icon.className = 'fas fa-chevron-down text-muted';
                        });

                        // Open this one
                        detailsRow.classList.add('show');
                        chevron.className = 'fas fa-chevron-up text-muted';
                    } else {
                        console.log('Closing dropdown for index:', index);
                        // Close this one
                        detailsRow.classList.remove('show');
                        chevron.className = 'fas fa-chevron-down text-muted';
                    }
                }

                /**
                 * Open transaction detail modal
                 */
                function openTransactionDetail(transactionId) {
                    const modal = new bootstrap.Modal(document.getElementById('transactionDetailModal'));
                    const modalContent = document.getElementById('transactionDetailContent');

                    // Show loading
                    modalContent.innerHTML = `
                        <div class="loading-spinner text-center">
                            <i class="fas fa-spinner fa-spin"></i>
                           
                        </div>
                    `;

                    modal.show();

                    // Fetch transaction details
                    fetch(`<?= base_url('assessor/transaction/') ?>${transactionId}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                renderTransactionDetail(data.transaction);
                            } else {
                                modalContent.innerHTML = `
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Failed to load transaction details.
                                </div>
                            `;
                            }
                        })
                        .catch(error => {
                            console.error('Error loading transaction details:', error);
                            modalContent.innerHTML = `
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                Error loading transaction details.
                            </div>
                        `;
                        });
                }

                /**
                 * Render transaction details in modal
                 */
                function renderTransactionDetail(transaction) {
                    const modalContent = document.getElementById('transactionDetailContent');
                    modalContent.innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Transaction Information</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Transaction ID:</strong></td><td>${transaction.transaction_id}</td></tr>
                                    <tr><td><strong>Type:</strong></td><td>${transaction.transaction_type}</td></tr>
                                    <tr><td><strong>Status:</strong></td><td><span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status}</span></td></tr>
                                    <tr><td><strong>Priority:</strong></td><td><span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority}</span></td></tr>
                                    <tr><td><strong>Created:</strong></td><td>${formatDate(transaction.created_at)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Property Owner</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Name:</strong></td><td>${transaction.owner_name}</td></tr>
                                    <tr><td><strong>Email:</strong></td><td>${transaction.owner_email}</td></tr>
                                    <tr><td><strong>Property:</strong></td><td>${transaction.property_address}</td></tr>
                                </table>
                            </div>
                        </div>
                        ${transaction.remarks ? `
                            <div class="mt-3">
                                <h6>Remarks</h6>
                                <p class="text-muted">${transaction.remarks}</p>
                            </div>
                        ` : ''}
                    `;
                }

                /**
                 * Open transaction status update modal
                 */
                function openTransactionStatusModal(transactionId) {
                    const modal = new bootstrap.Modal(document.getElementById('transactionStatusModal'));

                    // Store transaction ID for later use
                    window.currentTransactionId = transactionId;

                    // Reset form
                    document.getElementById('statusSelect').value = '';
                    document.getElementById('prioritySelect').value = '';
                    document.getElementById('remarksText').value = '';

                    modal.show();
                }

                /**
                 * Submit transaction status update
                 */
                function submitTransactionUpdate() {
                    const transactionId = window.currentTransactionId;
                    const status = document.getElementById('statusSelect').value;
                    const priority = document.getElementById('prioritySelect').value;
                    const remarks = document.getElementById('remarksText').value;

                    if (!status && !priority && !remarks.trim()) {
                        showNotification('Please make at least one change', 'warning');
                        return;
                    }

                    const updateData = new FormData();
                    updateData.append('transaction_id', transactionId);
                    if (status) updateData.append('status', status);
                    if (priority) updateData.append('priority', priority);
                    if (remarks.trim()) updateData.append('remarks', remarks);

                    fetch(`<?= base_url('assessor/transaction/update-status') ?>`, {
                        method: 'POST',
                        body: updateData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification('Transaction updated successfully', 'success');
                                bootstrap.Modal.getInstance(document.getElementById('transactionStatusModal')).hide();
                                loadTransactions(); // Refresh the table
                            } else {
                                showNotification(data.message || 'Failed to update transaction', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error updating transaction:', error);
                            showNotification('Error updating transaction', 'error');
                        });
                }

                // Debounce function for search input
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

                // ================= Property Owners: Listing, Filters, Pagination, CRUD =================
                let ownersPage = 1;
                let ownersLimit = 12;
                let ownersViewMode = 'grid';
                let ownersFilters = { search: '', status: '', barangay: '' };

                document.addEventListener('DOMContentLoaded', function () {
                    const listBtn = document.getElementById('ownersListBtn');
                    const gridBtn = document.getElementById('ownersGridBtn');
                    const addBtn = document.getElementById('addOwnerBtn');
                    const addForm = document.getElementById('addOwnerForm');

                    if (listBtn && gridBtn) {
                        listBtn.addEventListener('click', function () {
                            ownersViewMode = 'list';
                            const listWrap = document.getElementById('ownersListWrapper');
                            const gridWrap = document.getElementById('ownersGridWrapper');
                            if (listWrap && gridWrap) {
                                listWrap.style.display = '';
                                gridWrap.style.display = 'none';
                            }
                            listBtn.classList.add('active');
                            gridBtn.classList.remove('active');
                        });
                        gridBtn.addEventListener('click', function () {
                            ownersViewMode = 'grid';
                            const listWrap = document.getElementById('ownersListWrapper');
                            const gridWrap = document.getElementById('ownersGridWrapper');
                            if (listWrap && gridWrap) {
                                listWrap.style.display = 'none';
                                gridWrap.style.display = '';
                            }
                            gridBtn.classList.add('active');
                            listBtn.classList.remove('active');
                        });
                    }

                    if (addBtn && addForm) {
                        addBtn.addEventListener('click', function () {
                            addForm.style.display = addForm.style.display === 'none' ? '' : 'none';
                        });
                    }

                    const searchEl = document.getElementById('ownersSearch');
                    const statusEl = document.getElementById('ownersStatusFilter');
                    const brgyEl = document.getElementById('ownersBarangayFilter');
                    if (searchEl) searchEl.addEventListener('input', debounce(function (e) {
                        ownersFilters.search = e.target.value;
                        ownersPage = 1;
                        loadOwners();
                    }, 300));
                    if (statusEl) statusEl.addEventListener('change', function (e) {
                        ownersFilters.status = e.target.value;
                        ownersPage = 1;
                        loadOwners();
                    });
                    if (brgyEl) brgyEl.addEventListener('input', debounce(function (e) {
                        ownersFilters.barangay = e.target.value;
                        ownersPage = 1;
                        loadOwners();
                    }, 300));

                    const createBtn = document.getElementById('createOwnerSubmit');
                    if (createBtn) createBtn.addEventListener('click', function () {
                        const payload = new URLSearchParams({
                            firstname: (document.getElementById('newOwnerFirstname')?.value || ''),
                            lastname: (document.getElementById('newOwnerLastname')?.value || ''),
                            email: (document.getElementById('newOwnerEmail')?.value || ''),
                            phone: (document.getElementById('newOwnerPhone')?.value || ''),
                            status: 'active'
                        });
                        fetch('<?= base_url('assessor/property-owner/create') ?>', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: payload.toString()
                        })
                            .then(r => r.json())
                            .then(res => {
                                if (res.success) {
                                    showNotification('Owner created. Temporary password: ' + (res.temp_password || ''), 'success');
                                    ownersPage = 1;
                                    loadOwners();
                                    const fn = document.getElementById('newOwnerFirstname'); if (fn) fn.value = '';
                                    const ln = document.getElementById('newOwnerLastname'); if (ln) ln.value = '';
                                    const em = document.getElementById('newOwnerEmail'); if (em) em.value = '';
                                    const ph = document.getElementById('newOwnerPhone'); if (ph) ph.value = '';
                                    if (addForm) addForm.style.display = 'none';
                                } else {
                                    showNotification(res.message || 'Failed to create owner', 'error');
                                }
                            })
                            .catch(() => showNotification('Failed to create owner', 'error'));
                    });

                    // Initial load
                    loadOwners();
                });

                function loadOwners() {
                    setLoading('owners', true);
                    const params = new URLSearchParams({
                        limit: ownersLimit,
                        page: ownersPage,
                        search: ownersFilters.search,
                        status: ownersFilters.status,
                        barangay: ownersFilters.barangay,
                        all: 'true'
                    });
                    fetch('<?= base_url('assessor/property-owners') ?>?' + params.toString(), {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            setLoading('owners', false);
                            if (!res.success) { showNotification(res.message || 'Failed to load owners', 'error'); return; }
                            renderOwners(res.data || []);
                            renderOwnersPagination(res.pagination);
                            updateOwnersDashboard(res.data || [], res.pagination);
                        })
                        .catch(() => { setLoading('owners', false); showNotification('Failed to load owners', 'error'); });
                }

                function renderOwners(owners) {
                    // List view
                    const tbody = document.getElementById('ownersTableBody');
                    if (tbody) tbody.innerHTML = (owners || []).map(o => `
                        <tr>
                            <td><strong>${o.firstname || ''} ${o.lastname || ''}</strong></td>
                            <td>${o.email || ''}</td>
                            <td>${o.phone || ''}</td>
                            <td>${o.total_properties || 0}</td>
                            <td>${o.total_transactions || 0}</td>
                            <td>${o.total_appointments || 0}</td>
                            <td><span class="badge bg-${o.status === 'active' ? 'success' : 'secondary'}">${o.status || ''}</span></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="editOwner(${o.id})">Edit</button>
                                    <button class="btn btn-outline-danger" onclick="deleteOwner(${o.id})">Delete</button>
                                </div>
                            </td>
                        </tr>
                    `).join('');

                    // Grid view
                    const grid = document.getElementById('ownersGrid');
                    if (grid) grid.innerHTML = (owners || []).map(o => `
                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold">${o.firstname || ''} ${o.lastname || ''}</div>
                                            <div class="text-muted small">${o.email || ''}</div>
                                        </div>
                                        <span class="badge bg-${o.status === 'active' ? 'success' : 'secondary'}">${o.status || ''}</span>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-between text-center">
                                        <div>
                                            <div class="h5 mb-0">${o.total_properties || 0}</div>
                                            <div class="text-muted small">Properties</div>
                                        </div>
                                        <div>
                                            <div class="h5 mb-0">${o.total_transactions || 0}</div>
                                            <div class="text-muted small">Transactions</div>
                                        </div>
                                        <div>
                                            <div class="h5 mb-0">${o.total_appointments || 0}</div>
                                            <div class="text-muted small">Appts</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editOwner(${o.id})"><i class="fas fa-edit me-1"></i>Edit</button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteOwner(${o.id})"><i class="fas fa-trash me-1"></i>Delete</button>
                                </div>
                            </div>
                        </div>
                    `).join('');

                    // Respect current view
                    const listWrap = document.getElementById('ownersListWrapper');
                    const gridWrap = document.getElementById('ownersGridWrapper');
                    if (ownersViewMode === 'grid') {
                        if (listWrap) listWrap.style.display = 'none';
                        if (gridWrap) gridWrap.style.display = '';
                    } else {
                        if (listWrap) listWrap.style.display = '';
                        if (gridWrap) gridWrap.style.display = 'none';
                    }
                }

                function renderOwnersPagination(p) {
                    const info = document.getElementById('ownersPaginationInfo');
                    const ul = document.getElementById('ownersPagination');
                    if (!p) { if (info) info.textContent = ''; if (ul) ul.innerHTML = ''; return; }
                    if (info) info.textContent = `Page ${p.current_page} of ${p.total_pages} • ${p.total_items} owners`;
                    const items = [];
                    const prevDisabled = p.current_page <= 1 ? ' disabled' : '';
                    items.push(`<li class="page-item${prevDisabled}"><a class="page-link" href="#" onclick="changeOwnersPage(${p.current_page - 1}); return false;">Prev</a></li>`);
                    const start = Math.max(1, p.current_page - 2);
                    const end = Math.min(p.total_pages, p.current_page + 2);
                    for (let i = start; i <= end; i++) {
                        items.push(`<li class="page-item ${i === p.current_page ? 'active' : ''}"><a class="page-link" href="#" onclick="changeOwnersPage(${i}); return false;">${i}</a></li>`);
                    }
                    const nextDisabled = p.current_page >= p.total_pages ? ' disabled' : '';
                    items.push(`<li class="page-item${nextDisabled}"><a class="page-link" href="#" onclick="changeOwnersPage(${p.current_page + 1}); return false;">Next</a></li>`);
                    if (ul) ul.innerHTML = items.join('');
                }

                function changeOwnersPage(p) {
                    if (p < 1) return;
                    ownersPage = p;
                    loadOwners();
                }

                function editOwner(id) {
                    const firstname = prompt('First name'); if (firstname === null) return;
                    const lastname = prompt('Last name'); if (lastname === null) return;
                    const email = prompt('Email'); if (email === null) return;
                    const phone = prompt('Phone'); if (phone === null) return;
                    const payload = new URLSearchParams({ firstname, lastname, email, phone });
                    fetch('<?= base_url('assessor/property-owner/update') ?>/' + id, {
                        method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' }, body: payload.toString()
                    }).then(r => r.json()).then(res => {
                        if (res.success) { showNotification('Owner updated', 'success'); loadOwners(); } else { showNotification(res.message || 'Update failed', 'error'); }
                    }).catch(() => showNotification('Update failed', 'error'));
                }

                function deleteOwner(id) {
                    if (!confirm('Mark this owner as inactive?')) return;
                    fetch('<?= base_url('assessor/property-owner/delete') ?>/' + id, {
                        method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(r => r.json()).then(res => {
                        if (res.success) { showNotification('Owner marked inactive', 'success'); loadOwners(); } else { showNotification(res.message || 'Delete failed', 'error'); }
                    }).catch(() => showNotification('Delete failed', 'error'));
                }

                function updateOwnersDashboard(owners, pagination) {
                    try {
                        const total = (pagination && pagination.total_items) ? pagination.total_items : (owners ? owners.length : 0);
                        const withProps = (owners || []).reduce((acc, o) => acc + ((o.total_properties || 0) > 0 ? 1 : 0), 0);
                        const activeTx = (owners || []).reduce((acc, o) => acc + (o.active_transactions || 0), 0);
                        const pendingAppt = (owners || []).reduce((acc, o) => acc + (o.pending_appointments || 0), 0);
                        const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                        el('ownersTotal', total);
                        el('ownersWithProperties', withProps);
                        el('ownersActiveTransactions', activeTx);
                        el('ownersPendingAppointments', pendingAppt);
                    } catch (e) { }
                }

                // ================= Appointments: Listing, Filters, Pagination =================
                let apptPage = 1;
                let apptLimit = 12;
                let apptView = 'grid';
                let apptFilters = { search: '', status: '', type: '', priority: '', date_from: '', date_to: '' };
                let calendar = null;
                let currentCalendarDate = new Date();

                document.addEventListener('DOMContentLoaded', function () {
                    const listBtn = document.getElementById('apptListBtn');
                    const gridBtn = document.getElementById('apptGridBtn');
                    const calendarBtn = document.getElementById('apptCalendarBtn');

                    if (listBtn && gridBtn && calendarBtn) {
                        listBtn.addEventListener('click', function () {
                            switchAppointmentView('list');
                        });
                        gridBtn.addEventListener('click', function () {
                            switchAppointmentView('grid');
                        });
                        calendarBtn.addEventListener('click', function () {
                            switchAppointmentView('calendar');
                        });
                    }

                    const qs = (id) => document.getElementById(id);
                    const s = qs('apptSearch');
                    const st = qs('apptStatusFilter');
                    const ty = qs('apptTypeFilter');
                    const pr = qs('apptPriorityFilter');
                    const df = qs('apptDateFrom');
                    const dt = qs('apptDateTo');
                    if (s) s.addEventListener('input', debounce(e => { apptFilters.search = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); }, 300));
                    if (st) st.addEventListener('change', e => { apptFilters.status = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
                    if (ty) ty.addEventListener('change', e => { apptFilters.type = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
                    if (pr) pr.addEventListener('change', e => { apptFilters.priority = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
                    if (df) df.addEventListener('change', e => { apptFilters.date_from = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive(); });
                    if (dt) dt.addEventListener('change', e => {
                        apptFilters.date_to = e.target.value; apptPage = 1; loadAppointments(); refreshCalendarIfActive();
                    });

                    loadAppointments();
                });

                function loadAppointments() {
                    setLoading('appointments', true);
                    const params = new URLSearchParams({
                        limit: apptLimit,
                        page: apptPage,
                        search: apptFilters.search,
                        status: apptFilters.status,
                        type: apptFilters.type,
                        priority: apptFilters.priority,
                        date_from: apptFilters.date_from,
                        date_to: apptFilters.date_to
                    });
                    fetch('<?= base_url('assessor/appointments') ?>?' + params.toString(), { method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(r => r.json())
                        .then(res => {
                            setLoading('appointments', false);
                            if (!res.success) { showNotification(res.message || 'Failed to load appointments', 'error'); return; }
                            renderAppointments(res.appointments || []);
                            renderAppointmentsPagination(res.pagination);
                        })
                        .catch(() => { setLoading('appointments', false); showNotification('Failed to load appointments', 'error'); });
                }

                function renderAppointments(appointments) {
                    const tbody = document.getElementById('appointmentsTableBody');
                    if (tbody) tbody.innerHTML = (appointments || []).map(a => `
                        <tr>
                            <td><div>${formatDate(a.appointment_date)} ${a.appointment_time}</div></td>
                            <td>${a.title || ''}</td>
                            <td><strong>${a.owner_name || ''}</strong><div class=\"text-muted small\">${a.owner_email || ''}</div></td>
                            <td><span class=\"badge bg-info\">${a.appointment_type}</span></td>
                            <td>${a.full_address || a.location || ''}</td>
                            <td><span class=\"badge bg-${getStatusColor(a.status)}\">${a.status}</span></td>
                            <td><span class=\"badge bg-${getPriorityColor(a.priority)}\">${a.priority || 'normal'}</span></td>
                            <td>
                                <div class=\"btn-group btn-group-sm\">
                                    <button class=\"btn btn-outline-success\" onclick=\"updateAppointmentStatus(${a.id}, 'confirmed')\">Confirm</button>
                                    <button class=\"btn btn-outline-secondary\" onclick=\"updateAppointmentStatus(${a.id}, 'completed')\">Complete</button>
                                    <button class=\"btn btn-outline-danger\" onclick=\"updateAppointmentStatus(${a.id}, 'cancelled')\">Cancel</button>
                                </div>
                            </td>
                        </tr>
                    `).join('');

                    const grid = document.getElementById('appointmentsGrid');
                    if (grid) grid.innerHTML = (appointments || []).map(a => `
                        <div class=\"col-md-4 mb-3\">
                            <div class=\"card h-100\">
                                <div class=\"card-body\">
                                    <div class=\"d-flex justify-content-between align-items-start\">
                                        <div>
                                            <div class=\"fw-bold\">${a.title || ''}</div>
                                            <div class=\"text-muted small\">${formatDate(a.appointment_date)} ${a.appointment_time}</div>
                                        </div>
                                        <span class=\"badge bg-${getStatusColor(a.status)}\">${a.status}</span>
                                    </div>
                                    <div class=\"mt-2\"><i class=\"fas fa-user me-1\"></i>${a.owner_name || ''}</div>
                                    <div class=\"text-muted small\">${a.owner_email || ''}</div>
                                    <div class=\"mt-2\"><i class=\"fas fa-map-marker-alt me-1\"></i>${a.full_address || a.location || ''}</div>
                                    <div class=\"mt-2\"><span class=\"badge bg-${getPriorityColor(a.priority)}\">${a.priority || 'normal'}</span> • <span class=\"badge bg-info\">${a.appointment_type}</span></div>
                                </div>
                                <div class=\"card-footer d-flex justify-content-end gap-2\">
                                    <button class=\"btn btn-sm btn-outline-success\" onclick=\"updateAppointmentStatus(${a.id}, 'confirmed')\">Confirm</button>
                                    <button class=\"btn btn-sm btn-outline-secondary\" onclick=\"updateAppointmentStatus(${a.id}, 'completed')\">Complete</button>
                                    <button class=\"btn btn-sm btn-outline-danger\" onclick=\"updateAppointmentStatus(${a.id}, 'cancelled')\">Cancel</button>
                                </div>
                            </div>
                        </div>
                    `).join('');

                    const lw = document.getElementById('appointmentsListWrapper');
                    const gw = document.getElementById('appointmentsGridWrapper');
                    if (apptView === 'grid') { if (lw) lw.style.display = 'none'; if (gw) gw.style.display = ''; }
                    else { if (lw) lw.style.display = ''; if (gw) gw.style.display = 'none'; }

                    // Update dashboard cards for appointments
                    try {
                        const total = (appointments || []).length;
                        const count = (pred) => (appointments || []).filter(pred).length;
                        const active = count(a => ['pending', 'confirmed'].includes((a.status || '').toLowerCase()));
                        const completed = count(a => (a.status || '').toLowerCase() === 'completed');
                        const cancelled = count(a => ['cancelled', 'no_show'].includes((a.status || '').toLowerCase()));
                        const el = (id, val) => { const e = document.getElementById(id); if (e) e.textContent = val; };
                        el('apptTotal', total);
                        el('apptActive', active);
                        el('apptCompleted', completed);
                        el('apptCancelled', cancelled);
                    } catch (_) { }
                }

                function renderAppointmentsPagination(p) {
                    const info = document.getElementById('appointmentsPaginationInfo');
                    const ul = document.getElementById('appointmentsPagination');
                    if (!p) { if (info) info.textContent = ''; if (ul) ul.innerHTML = ''; return; }
                    if (info) info.textContent = `Page ${p.current_page} of ${p.total_pages} • ${p.total_items} appointments`;
                    const items = [];
                    const prevDisabled = p.current_page <= 1 ? ' disabled' : '';
                    items.push(`<li class=\"page-item${prevDisabled}\"><a class=\"page-link\" href=\"#\" onclick=\"changeApptPage(${p.current_page - 1}); return false;\">Prev</a></li>`);
                    const start = Math.max(1, p.current_page - 2);
                    const end = Math.min(p.total_pages, p.current_page + 2);
                    for (let i = start; i <= end; i++) {
                        items.push(`<li class=\"page-item ${i === p.current_page ? 'active' : ''}\"><a class=\"page-link\" href=\"#\" onclick=\"changeApptPage(${i}); return false;\">${i}</a></li>`);
                    }
                    const nextDisabled = p.current_page >= p.total_pages ? ' disabled' : '';
                    items.push(`<li class=\"page-item${nextDisabled}\"><a class=\"page-link\" href=\"#\" onclick=\"changeApptPage(${p.current_page + 1}); return false;\">Next</a></li>`);
                    if (ul) ul.innerHTML = items.join('');
                }

                function changeApptPage(p) { if (p < 1) return; apptPage = p; loadAppointments(); }

                // Calendar Functions
                function switchAppointmentView(view) {
                    apptView = view;
                    const listWrapper = document.getElementById('appointmentsListWrapper');
                    const gridWrapper = document.getElementById('appointmentsGridWrapper');
                    const calendarWrapper = document.getElementById('appointmentsCalendarWrapper');
                    const listBtn = document.getElementById('apptListBtn');
                    const gridBtn = document.getElementById('apptGridBtn');
                    const calendarBtn = document.getElementById('apptCalendarBtn');

                    // Hide all wrappers
                    if (listWrapper) listWrapper.style.display = 'none';
                    if (gridWrapper) gridWrapper.style.display = 'none';
                    if (calendarWrapper) calendarWrapper.style.display = 'none';

                    // Remove active class from all buttons
                    if (listBtn) listBtn.classList.remove('active');
                    if (gridBtn) gridBtn.classList.remove('active');
                    if (calendarBtn) calendarBtn.classList.remove('active');

                    // Show selected wrapper and activate button
                    switch (view) {
                        case 'list':
                            if (listWrapper) listWrapper.style.display = '';
                            if (listBtn) listBtn.classList.add('active');
                            break;
                        case 'grid':
                            if (gridWrapper) gridWrapper.style.display = '';
                            if (gridBtn) gridBtn.classList.add('active');
                            break;
                        case 'calendar':
                            if (calendarWrapper) calendarWrapper.style.display = '';
                            if (calendarBtn) calendarBtn.classList.add('active');
                            initializeCalendar();
                            break;
                    }
                }

                function initializeCalendar() {
                    if (calendar) {
                        calendar.destroy();
                    }

                    const calendarEl = document.getElementById('appointmentsCalendar');
                    if (!calendarEl) return;

                    calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        initialDate: currentCalendarDate,
                        headerToolbar: false, // We'll use custom header
                        height: 'auto',
                        dayMaxEvents: 3,
                        eventClick: function (info) {
                            showDayAppointments(info.event.start);
                        },
                        events: function (info, successCallback, failureCallback) {
                            // Load appointments for the visible date range
                            loadCalendarAppointments(info.start, info.end, successCallback);
                        }
                    });

                    calendar.render();
                    updateCalendarHeader();
                }

                function loadCalendarAppointments(start, end, successCallback) {
                    const params = new URLSearchParams({
                        start: start.toISOString().split('T')[0],
                        end: end.toISOString().split('T')[0],
                        search: apptFilters.search,
                        status: apptFilters.status,
                        type: apptFilters.type,
                        priority: apptFilters.priority
                    });

                    fetch('<?= base_url('assessor/appointments') ?>?' + params.toString(), {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success && res.appointments) {
                                const events = res.appointments.map(apt => ({
                                    id: apt.id,
                                    title: apt.title || 'Appointment',
                                    start: apt.appointment_date + 'T' + (apt.appointment_time || '00:00:00'),
                                    end: apt.appointment_date + 'T' + (apt.appointment_time || '00:00:00'),
                                    backgroundColor: getStatusColor(apt.status),
                                    borderColor: getStatusColor(apt.status),
                                    extendedProps: {
                                        status: apt.status,
                                        type: apt.appointment_type,
                                        priority: apt.priority,
                                        owner: apt.owner_name,
                                        description: apt.description
                                    }
                                }));
                                successCallback(events);
                            } else {
                                successCallback([]);
                            }
                        })
                        .catch(() => {
                            successCallback([]);
                        });
                }

                function changeCalendarMonth(delta) {
                    currentCalendarDate.setMonth(currentCalendarDate.getMonth() + delta);
                    if (calendar) {
                        calendar.gotoDate(currentCalendarDate);
                        updateCalendarHeader();
                    }
                }

                function updateCalendarHeader() {
                    const monthYearEl = document.getElementById('currentMonthYear');
                    if (monthYearEl) {
                        monthYearEl.textContent = currentCalendarDate.toLocaleDateString('en-US', {
                            month: 'long',
                            year: 'numeric'
                        });
                    }
                }
                function showDayAppointments(date) {
                    const selectedDayAppointments = document.getElementById('selectedDayAppointments');
                    const selectedDayTitle = document.getElementById('selectedDayTitle');
                    const selectedDayList = document.getElementById('selectedDayAppointmentsList');

                    if (!selectedDayAppointments || !selectedDayTitle || !selectedDayList) return;

                    const dateStr = date.toISOString().split('T')[0];
                    selectedDayTitle.textContent = date.toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });

                    // Get appointments for the selected day
                    const params = new URLSearchParams({
                        start: dateStr,
                        end: dateStr,
                        search: apptFilters.search,
                        status: apptFilters.status,
                        type: apptFilters.type,
                        priority: apptFilters.priority
                    });

                    fetch('<?= base_url('assessor/appointments') ?>?' + params.toString(), {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success && res.appointments && res.appointments.length > 0) {
                                selectedDayList.innerHTML = res.appointments.map(apt => `
                                <div class="selected-day-appointment">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">${apt.title || 'Untitled Appointment'}</h6>
                                            <p class="mb-1 text-muted small">${apt.description || ''}</p>
                                            <div class="small">
                                                <i class="fas fa-clock me-1"></i>
                                                ${apt.appointment_time ?
                                        new Date('2000-01-01 ' + apt.appointment_time).toLocaleTimeString('en-US', {
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            hour12: true
                                        }) :
                                        'All Day'
                                    }
                                                ${apt.duration_minutes ? `(${apt.duration_minutes} mins)` : ''}
                                            </div>
                                            <div class="small text-muted">
                                                <i class="fas fa-user me-1"></i>Owner: ${apt.owner_name || 'Unknown'}
                                            </div>
                                        </div>
                                        <div class="ms-2">
                                            <span class="badge bg-${getStatusColor(apt.status)}">${apt.status}</span>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-outline-success btn-sm me-2" onclick="updateAppointmentStatus(${apt.id}, 'confirmed')">
                                            <i class="fas fa-check me-1"></i>Confirm
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm me-2" onclick="updateAppointmentStatus(${apt.id}, 'cancelled')">
                                            <i class="fas fa-ban me-1"></i>Cancel
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm" onclick="updateAppointmentStatus(${apt.id}, 'completed')">
                                            <i class="fas fa-flag-checkered me-1"></i>Complete
                                        </button>
                                    </div>
                                </div>
                            `).join('');
                            } else {
                                selectedDayList.innerHTML = '<p class="text-muted">No appointments scheduled for this day.</p>';
                            }
                            selectedDayAppointments.style.display = 'block';
                        })
                        .catch(() => {
                            selectedDayList.innerHTML = '<p class="text-muted">Failed to load appointments for this day.</p>';
                            selectedDayAppointments.style.display = 'block';
                        });
                }

                function refreshCalendarIfActive() {
                    if (apptView === 'calendar' && calendar) {
                        calendar.refetchEvents();
                    }
                }

                function updateAppointmentStatus(id, status) {
                    const payload = new URLSearchParams({ appointment_id: id, status });
                    fetch('<?= base_url('assessor/appointment/update-status') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' }, body: payload.toString() })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) { showNotification('Appointment updated', 'success'); loadAppointments(); }
                            else { showNotification(res.message || 'Failed to update', 'error'); }
                        })
                        .catch(() => showNotification('Failed to update', 'error'));
                }

                // ================= PROPERTY ASSESSMENTS MANAGEMENT =================
                let assessmentView = 'grid';
                let assessmentFilters = { search: '', status: '' };
                let currentAssessmentData = null;

                // Auto-load properties on page load
                document.addEventListener('DOMContentLoaded', function () {
                    try { loadAssessmentProperties(); } catch (_) { }
                    const modalEl = document.getElementById('assessorPropertyViewModal');
                    if (modalEl) {
                        modalEl.addEventListener('hidden.bs.modal', function () {
                            // Refresh grid after closing the view modal to reflect any changes
                            try { loadAssessmentProperties(); } catch (_) { }
                        });
                    }

                    // Add search and filter functionality
                    const searchInput = document.getElementById('assessmentSearch');
                    const statusFilter = document.getElementById('assessmentStatusFilter');
                    const typeFilter = document.getElementById('assessmentTypeFilter');

                    if (searchInput) {
                        searchInput.addEventListener('input', debounce(filterAssessmentProperties, 300));
                    }

                    if (statusFilter) {
                        statusFilter.addEventListener('change', filterAssessmentProperties);
                    }

                    if (typeFilter) {
                        typeFilter.addEventListener('change', filterAssessmentProperties);
                    }
                });

                // Debounce function for search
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

                // Filter properties based on search, status, and type
                function filterAssessmentProperties() {
                    const searchTerm = document.getElementById('assessmentSearch')?.value?.toLowerCase() || '';
                    const statusFilter = document.getElementById('assessmentStatusFilter')?.value || '';
                    const typeFilter = document.getElementById('assessmentTypeFilter')?.value || '';

                    // Filter grid view
                    const propertyCards = document.querySelectorAll('#assessmentGrid .col-md-4');
                    propertyCards.forEach(card => {
                        const propertyText = card.textContent.toLowerCase();
                        const statusMatch = !statusFilter || card.querySelector('.badge').textContent.toLowerCase().includes(statusFilter);
                        const searchMatch = !searchTerm || propertyText.includes(searchTerm);
                        const typeMatch = !typeFilter || card.querySelector('.property-type-badge')?.textContent.toLowerCase().includes(typeFilter);

                        if (statusMatch && searchMatch && typeMatch) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    // Filter table view
                    const tableRows = document.querySelectorAll('#assessmentTableBody tr');
                    tableRows.forEach(row => {
                        const rowText = row.textContent.toLowerCase();
                        const statusMatch = !statusFilter || row.querySelector('.badge').textContent.toLowerCase().includes(statusFilter);
                        const searchMatch = !searchTerm || rowText.includes(searchTerm);
                        const typeMatch = !typeFilter || row.querySelector('.property-type-badge')?.textContent.toLowerCase().includes(typeFilter);

                        if (statusMatch && searchMatch && typeMatch) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                }

                function loadAssessmentProperties() {
                    const loading = document.getElementById('assessmentLoading');
                    const noProperties = document.getElementById('noAssessmentProperties');
                    if (loading) loading.style.display = 'block';
                    if (noProperties) noProperties.style.display = 'none';

                    fetch('<?= base_url('assessor/properties/pending-assessment') ?>', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            if (loading) loading.style.display = 'none';
                            if (!res.success) {
                                showNotification(res.message || 'Failed to load properties', 'error');
                                return;
                            }

                            let properties = res.properties || [];
                            renderAssessmentProperties(properties);
                            renderAssessmentTable(properties);
                            updateAssessmentDashboard(res.stats);
                        })
                        .catch(error => {
                            if (loading) loading.style.display = 'none';
                            console.error('Error loading assessment properties:', error);
                            showNotification('Failed to load properties', 'error');
                        });
                }

                // Generate property card images
                function generatePropertyCardImages(property) {
                    if (!property.image_paths || property.image_count === 0) {
                        return `
                            <div class="carousel-item active">
                                <div class="d-flex align-items-center justify-content-center h-100" style="background: #f8f9fa;">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <div class="small">No Images</div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    const imagePaths = property.image_paths.split('|');
                    const imageFilenames = property.image_filenames ? property.image_filenames.split('|') : [];

                    return imagePaths.map((imagePath, index) => `
                        <div class="carousel-item ${index === 0 ? 'active' : ''}">
                            <img src="<?= base_url() ?>/${imagePath}" 
                                 class="d-block w-100 property-card-image" 
                                 style="height: 180px; object-fit: cover;" 
                                 alt="${imageFilenames[index] || 'Property Image'}"
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 bg-light\'><div class=\'text-center text-muted\'><i class=\'fas fa-exclamation-triangle fa-2x mb-2\'></i><div class=\'small\'>Image Error</div></div></div>';">
                        </div>
                    `).join('');
                }

                function renderAssessmentProperties(properties) {
                    const grid = document.getElementById('assessmentGrid');

                    if (grid) {
                        grid.innerHTML = properties.map(p => {
                            const statusColors = {
                                'unassessed': 'warning',
                                'draft': 'secondary',
                                'pending_approval': 'info',
                                'assessed': 'success'
                            };
                            const statusColor = statusColors[p.assessment_status || 'unassessed'];

                            return `
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <!-- Property Image Display -->
                                        <div class="property-image-display position-relative" style="height: 180px; border-radius: 8px 8px 0 0; overflow: hidden;">
                                            ${p.image_count > 0 ? `
                                                <div id="propertyCardCarousel-${p.id}" class="carousel slide" data-bs-ride="false">
                                                    <div class="carousel-inner">
                                                        ${generatePropertyCardImages(p)}
                                                    </div>
                                                    ${p.image_count > 1 ? `
                                                        <button class="carousel-control-prev" type="button" data-bs-target="#propertyCardCarousel-${p.id}" data-bs-slide="prev">
                                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                            <span class="visually-hidden">Previous</span>
                                                        </button>
                                                        <button class="carousel-control-next" type="button" data-bs-target="#propertyCardCarousel-${p.id}" data-bs-slide="next">
                                                            <span class="visually-hidden">Next</span>
                                                        </button>
                                                    ` : ''}
                                                </div>
                                                <div class="image-counter position-absolute top-0 end-0 m-2">
                                                    <span class="badge bg-dark bg-opacity-75 text-white">
                                                        <i class="fas fa-camera me-1"></i>${p.image_count}
                                                    </span>
                                                </div>
                                            ` : `
                                                <div class="d-flex align-items-center justify-content-center h-100" style="background: #f8f9fa;">
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <div class="small">No Images</div>
                                                    </div>
                                                </div>
                                            `}
                                        </div>
                                        
                                        <div class="card-header bg-transparent border-0 pb-0">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="property-type-badge">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                                        <i class="fas fa-home me-1"></i>${p.property_type || 'Property'}
                                                    </span>
                                                </div>
                                                <span class="badge bg-${statusColor} px-3 py-2 fw-semibold">
                                                    ${(p.assessment_status || 'unassessed').replace('_', ' ').toUpperCase()}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="card-body pt-2">
                                            <div class="property-location mb-3">
                                                <div class="d-flex align-items-center text-muted mb-1">
                                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                                    <small class="fw-semibold">Location</small>
                                                </div>
                                                <div class="ps-4">
                                                    <strong>${p.street || 'No street address'}</strong><br>
                                                    <span class="text-muted">${p.barangay || 'No barangay'}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="property-owner mb-3">
                                                <div class="d-flex align-items-center text-muted mb-1">
                                                    <i class="fas fa-user me-2 text-primary"></i>
                                                    <small class="fw-semibold">Owner</small>
                                                </div>
                                                <div class="ps-4">
                                                    <strong>${p.firstname || ''} ${p.lastname || ''}</strong>
                                                </div>
                                            </div>
                                            
                                            <div class="property-details mb-3">
                                                <div class="d-flex align-items-center text-muted mb-1">
                                                    <i class="fas fa-file-alt me-2 text-info"></i>
                                                    <small class="fw-semibold">Details</small>
                                                </div>
                                                <div class="ps-4">
                                                    <div class="row g-2">
                                                        <div class="col-6">
                                                            <small class="text-muted">Tax Declaration</small><br>
                                                            <span class="badge bg-info bg-opacity-10 text-info">${p.tax_declaration_no || 'N/A'}</span>
                                                        </div>
                                                        <div class="col-6">
                                                            <small class="text-muted">Images</small><br>
                                                            <span class="badge bg-${p.image_count > 0 ? 'success' : 'secondary'} bg-opacity-10 text-${p.image_count > 0 ? 'success' : 'secondary'}">
                                                                <i class="fas fa-camera me-1"></i>${p.image_count || 0}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            ${p.market_value ? `
                                                <div class="property-values mb-3">
                                                    <div class="d-flex align-items-center text-muted mb-1">
                                                        <i class="fas fa-chart-line me-2 text-success"></i>
                                                        <small class="fw-semibold">Current Values</small>
                                                    </div>
                                                    <div class="ps-4">
                                                        <div class="row g-2">
                                                            <div class="col-6">
                                                                <small class="text-muted">Market Value</small><br>
                                                                <strong class="text-success">₱${Number(p.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-muted">Assessed Value</small><br>
                                                                <strong class="text-primary">₱${Number(p.assessed_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            ` : ''}
                                        </div>
                                        
                                        <div class="card-footer bg-transparent border-0 pt-0">
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-outline-info btn-sm flex-fill" onclick="viewPropertyDetails(${p.id})">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </button>
                                                <button class="btn btn-primary btn-sm flex-fill" onclick="openAssessmentModal(${p.id})">
                                                    <i class="fas fa-balance-scale me-1"></i>Assess
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    }
                }

                // Render assessment properties in table format
                function renderAssessmentTable(properties) {
                    const tableBody = document.getElementById('assessmentTableBody');

                    if (tableBody) {
                        tableBody.innerHTML = properties.map(p => {
                            const statusColors = {
                                'unassessed': 'warning',
                                'draft': 'secondary',
                                'pending_approval': 'info',
                                'assessed': 'success'
                            };
                            const statusColor = statusColors[p.assessment_status || 'unassessed'];

                            return `
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <span class="badge bg-primary bg-opacity-10 text-primary property-type-badge">
                                                    ${p.property_type || 'N/A'}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">${p.full_address || 'N/A'}</div>
                                                <small class="text-muted">Unit ${p.unit_no || 'N/A'}, Block ${p.block_no || 'N/A'}, Lot ${p.lot_no || 'N/A'}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">${p.firstname || ''} ${p.lastname || ''}</div>
                                            <small class="text-muted">${p.contact_no || 'N/A'}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info">${p.tax_declaration_no || 'N/A'}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-${statusColor}">${p.assessment_status || 'unassessed'}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-${p.image_count > 0 ? 'success' : 'secondary'} bg-opacity-10 text-${p.image_count > 0 ? 'success' : 'secondary'}">
                                            <i class="fas fa-camera me-1"></i>${p.image_count || 0}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">${p.last_assessment_date || 'Never'}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-info btn-sm" onclick="viewPropertyDetails(${p.id})" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="openAssessmentModal(${p.id})" title="Assess">
                                                <i class="fas fa-balance-scale"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="deletePropertyAssessment(${p.id})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        }).join('');
                    }
                }

                function updateAssessmentDashboard(stats) {
                    const updateStat = (id, value) => {
                        const el = document.getElementById(id);
                        if (el) el.textContent = value || 0;
                    };

                    updateStat('assessmentTotal', stats.total);
                    updateStat('assessmentUnassessed', stats.unassessed);
                    updateStat('assessmentPending', stats.pending_approval);
                    updateStat('assessmentWithImages', stats.with_images);
                }

                function refreshAssessments() {
                    loadAssessmentProperties();
                    showNotification('Properties refreshed', 'success');
                }

                function switchAssessmentView(viewType) {
                    const listBtn = document.getElementById('assessmentListBtn');
                    const gridBtn = document.getElementById('assessmentGridBtn');
                    const gridWrapper = document.getElementById('assessmentGridWrapper');
                    const listWrapper = document.getElementById('assessmentListWrapper');

                    if (viewType === 'list') {
                        listBtn.classList.add('active');
                        gridBtn.classList.remove('active');
                        if (gridWrapper) gridWrapper.style.display = 'none';
                        if (listWrapper) listWrapper.style.display = 'block';
                    } else {
                        gridBtn.classList.add('active');
                        listBtn.classList.remove('active');
                        if (gridWrapper) gridWrapper.style.display = 'block';
                        if (listWrapper) listWrapper.style.display = 'none';
                    }
                }

                function openAssessmentModal(propertyId) {
                    const modal = new bootstrap.Modal(document.getElementById('assessmentModal'));
                    modal.show();
                    const body = document.getElementById('assessmentModalBody');
                    body.innerHTML = `
                        <div class="text-center py-4">
                            <div class="spinner-border" role="status"></div>
                            <div class="mt-2">Loading assessment form...</div>
                        </div>
                    `;

                    fetch(`<?= base_url('assessor/property') ?>/${propertyId}/assessment-form`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.success) {
                                body.innerHTML = `<div class=\"alert alert-danger m-3\"><i class=\"fas fa-exclamation-triangle me-1\"></i>${res.message || 'Failed to load form'}</div>`;
                                return;
                            }
                            currentAssessmentData = res.data || {};
                            body.innerHTML = buildAssessmentForm(currentAssessmentData);
                            // Toggle Approve btn based on status
                            const latest = (currentAssessmentData.assessments || [])[0];
                            const approveBtn = document.getElementById('approveAssessmentBtn');
                            if (approveBtn) approveBtn.style.display = latest && latest.status !== 'approved' ? '' : 'none';
                        })
                        .catch(() => {
                            body.innerHTML = `<div class=\"alert alert-danger m-3\"><i class=\"fas fa-exclamation-triangle me-1\"></i>Failed to load form</div>`;
                        });
                }

                function buildAssessmentForm(data) {
                    const p = data.property || {};
                    const latest = (data.assessments || [])[0] || {};
                    const v = (key, def = '') => (latest[key] ?? def);

                    return `
                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs mb-4" id="assessmentTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="property-tab" data-bs-toggle="tab" data-bs-target="#property-tab-pane" type="button" role="tab">
                                    <i class="fas fa-home me-2"></i>Property Information
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="values-tab" data-bs-toggle="tab" data-bs-target="#values-tab-pane" type="button" role="tab">
                                    <i class="fas fa-chart-line me-2"></i>Market Values
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment-tab-pane" type="button" role="tab">
                                    <i class="fas fa-balance-scale me-2"></i>Assessment Details
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="assessmentTabContent">
                            <!-- Property Information Tab -->
                            <div class="tab-pane fade show active" id="property-tab-pane" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Tax Declaration Number</label>
                                            <div class="form-control-plaintext bg-light">${p.tax_declaration_no || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Property Type</label>
                                            <div class="form-control-plaintext bg-light">${p.property_type || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Property Classification</label>
                                            <div class="form-control-plaintext bg-light">${p.property_classification || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Status</label>
                                            <div class="form-control-plaintext bg-light">
                                                <span class="badge bg-${p.status === 'active' ? 'success' : p.status === 'under_review' ? 'warning' : 'secondary'}">${p.status || 'N/A'}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Full Address</label>
                                            <div class="form-control-plaintext bg-light">${p.full_address || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Land Area (sq.m)</label>
                                            <div class="form-control-plaintext bg-light">${Number(p.land_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Floor Area (sq.m)</label>
                                            <div class="form-control-plaintext bg-light">${Number(p.floor_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Year Constructed</label>
                                            <div class="form-control-plaintext bg-light">${p.year_constructed || 'N/A'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label class="form-label fw-bold">Owner</label>
                                            <div class="form-control-plaintext bg-light">${p.firstname || ''} ${p.lastname || ''}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Market Values Tab -->
                            <div class="tab-pane fade" id="values-tab-pane" role="tabpanel">
                        <form id="assessmentForm" class="p-3">
                            <input type="hidden" name="property_id" value="${p.id || ''}">
                            <input type="hidden" name="assessment_id" value="${latest.id || ''}">
                                    
                            <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Market Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="market_value" value="${v('market_value', p.market_value || '')}" required>
                                </div>
                                            <div class="form-text">Total market value of the property</div>
                                </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Land Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="land_value" value="${v('land_value', p.land_value || '')}" required>
                                </div>
                                            <div class="form-text">Value of the land only</div>
                                </div>
                                </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Improvement Value <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="improvement_value" value="${v('improvement_value', p.improvement_value || '')}" required>
                                            </div>
                                            <div class="form-text">Value of buildings/structures</div>
                                </div>
                                <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Level (%)</label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" min="0" max="100" class="form-control" name="assessment_level" value="${v('assessment_level', '80')}">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            <div class="form-text">Percentage for tax assessment</div>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-12">
                                            <div class="alert alert-info">
                                                <i class="fas fa-calculator me-2"></i>
                                                <strong>Auto-calculation:</strong> Assessed Value = Market Value × Assessment Level
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Assessment Details Tab -->
                            <div class="tab-pane fade" id="assessment-tab-pane" role="tabpanel">
                                <form id="assessmentDetailsForm" class="p-3">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Type <span class="text-danger">*</span></label>
                                            <select class="form-select" name="assessment_type" required>
                                                <option value="">Select Type</option>
                                                ${['initial', 'revaluation', 'appeal'].map(t => `<option value="${t}" ${v('assessment_type') === t ? 'selected' : ''}>${t.charAt(0).toUpperCase() + t.slice(1)}</option>`).join('')}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Method <span class="text-danger">*</span></label>
                                    <select class="form-select" name="assessment_method" required>
                                                <option value="">Select Method</option>
                                                ${['cost', 'income', 'sales_comparison', 'hybrid'].map(m => `<option value="${m}" ${v('assessment_method') === m ? 'selected' : ''}>${m.replace('_', ' ').replace(/\\b\\w/g, c => c.toUpperCase())}</option>`).join('')}
                                    </select>
                                </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                            <label class="form-label fw-bold">Assessment Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="assessment_date" value="${v('assessment_date', new Date().toISOString().split('T')[0]).split(' ')[0] || new Date().toISOString().split('T')[0]}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Effectivity Year <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="effectivity_year" value="${v('effectivity_year', new Date().getFullYear())}" min="2000" max="2030" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" name="status" required>
                                                <option value="">Select Status</option>
                                                ${['draft', 'pending_approval', 'approved', 'rejected', 'revised'].map(s => `<option value="${s}" ${v('status', 'draft') === s ? 'selected' : ''}>${s.replace('_', ' ').replace(/\\b\\w/g, c => c.toUpperCase())}</option>`).join('')}
                                    </select>
                                </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Next Reassessment Date</label>
                                            <input type="date" class="form-control" name="next_reassessment_date" value="${v('next_reassessment_date', '').split(' ')[0] || ''}">
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                <div class="col-12">
                                            <label class="form-label fw-bold">Assessor Notes</label>
                                            <textarea class="form-control" name="assessor_notes" rows="4" placeholder="Enter detailed notes about the assessment...">${v('assessor_notes', '')}</textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-3">
                                        <div class="col-12">
                                            <div class="alert alert-warning">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                <strong>Important:</strong> All fields marked with <span class="text-danger">*</span> are required. 
                                                Review all information before saving.
                                            </div>
                                </div>
                            </div>
                        </form>
                            </div>
                        </div>
                    `;
                }

                function collectAssessmentPayload() {
                    // Collect data from both forms
                    const valuesForm = document.getElementById('assessmentForm');
                    const detailsForm = document.getElementById('assessmentDetailsForm');

                    const payload = {};

                    // Collect from values form (Market Values tab)
                    if (valuesForm) {
                        const fd1 = new FormData(valuesForm);
                        fd1.forEach((val, key) => payload[key] = val);
                    }

                    // Collect from details form (Assessment Details tab)
                    if (detailsForm) {
                        const fd2 = new FormData(detailsForm);
                        fd2.forEach((val, key) => payload[key] = val);
                    }

                    // Coerce numeric fields and provide defaults for empty values
                    ['market_value', 'land_value', 'improvement_value', 'effectivity_year', 'assessment_level'].forEach(k => {
                        if (payload[k] !== '' && payload[k] !== undefined && payload[k] !== null) {
                            payload[k] = Number(payload[k]);
                        } else {
                            // Provide default values for required numeric fields
                            if (k === 'effectivity_year') {
                                payload[k] = new Date().getFullYear();
                            } else if (k === 'assessment_level') {
                                payload[k] = 80; // Default assessment level
                            } else {
                                payload[k] = 0;
                            }
                        }
                    });

                    // Ensure assessment_date has a default if empty
                    if (!payload.assessment_date || payload.assessment_date === '') {
                        payload.assessment_date = new Date().toISOString().split('T')[0];
                    }

                    // Calculate assessed_value if not provided
                    if (payload.market_value && payload.assessment_level) {
                        payload.assessed_value = (payload.market_value * payload.assessment_level) / 100;
                    }

                    // Calculate total_value
                    if (payload.land_value && payload.improvement_value) {
                        payload.total_value = Number(payload.land_value) + Number(payload.improvement_value);
                    }

                    return payload;
                }
                function saveAssessment() {
                    const payload = collectAssessmentPayload();
                    if (!payload.property_id) return showNotification('Missing property id', 'error');

                    const latest = (currentAssessmentData?.assessments || [])[0] || {};
                    const isUpdate = !!payload.assessment_id;
                    const url = isUpdate
                        ? `<?= base_url('assessor/assessment') ?>/${payload.assessment_id}/update`
                        : `<?= base_url('assessor/property') ?>/${payload.property_id}/assess`;

                    // Remove ids from body except property_id for create
                    const body = { ...payload };
                    delete body.assessment_id;

                    // UI state
                    const btn = document.getElementById('saveAssessmentBtn');
                    const original = btn ? btn.innerHTML : '';
                    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...'; }

                    fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body) })
                        .then(response => {
                            console.log('Assessment save response status:', response.status);
                            if (!response.ok) {
                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                            }
                            return response.json();
                        })
                        .then(res => {
                            console.log('Assessment save result:', res);
                            if (!res.success) {
                                showNotification(res.message || 'Failed to save', 'error');
                                return;
                            }
                            showNotification('Assessment saved', 'success');
                            // Close modal and refresh grid
                            try { bootstrap.Modal.getInstance(document.getElementById('assessmentModal')).hide(); } catch (_) { }
                            loadAssessmentProperties();
                        })
                        .catch(error => {
                            console.error('Assessment save error:', error);
                            let errorMessage = 'Failed to save assessment';

                            if (error.message.includes('500')) {
                                errorMessage = 'Server error occurred. This might be due to duplicate data. Please contact administrator.';
                            } else if (error.message.includes('404')) {
                                errorMessage = 'Assessment not found. It may have been deleted.';
                            } else if (error.message.includes('403')) {
                                errorMessage = 'Access denied. You may not have permission to save this assessment.';
                            } else if (error.message.includes('400')) {
                                errorMessage = 'Invalid data provided. Please check your input.';
                            }

                            showNotification(errorMessage, 'error');
                        })
                        .finally(() => { if (btn) { btn.disabled = false; btn.innerHTML = original; } });
                }

                function approveAssessment() {
                    const latest = (currentAssessmentData?.assessments || [])[0];
                    if (!latest || !latest.id) { showNotification('No draft/pending assessment to approve', 'warning'); return; }

                    const btn = document.getElementById('approveAssessmentBtn');
                    const original = btn ? btn.innerHTML : '';
                    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Approving...'; }

                    fetch(`<?= base_url('assessor/assessment') ?>/${latest.id}/approve`, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' }, body: JSON.stringify({}) })
                        .then(response => {
                            console.log('Assessment approve response status:', response.status);
                            if (!response.ok) {
                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                            }
                            return response.json();
                        })
                        .then(res => {
                            console.log('Assessment approve result:', res);
                            if (!res.success) {
                                showNotification(res.message || 'Failed to approve', 'error');
                                return;
                            }
                            showNotification('Assessment approved', 'success');
                            try { bootstrap.Modal.getInstance(document.getElementById('assessmentModal')).hide(); } catch (_) { }
                            loadAssessmentProperties();
                        })
                        .catch(error => {
                            console.error('Assessment approve error:', error);
                            let errorMessage = 'Failed to approve assessment';

                            if (error.message.includes('500')) {
                                errorMessage = 'Server error occurred. This might be due to duplicate data. Please contact administrator.';
                            } else if (error.message.includes('404')) {
                                errorMessage = 'Assessment not found. It may have been deleted.';
                            } else if (error.message.includes('403')) {
                                errorMessage = 'Access denied. You may not have permission to approve this assessment.';
                            } else if (error.message.includes('400')) {
                                errorMessage = 'Invalid data provided. Please check your input.';
                            }

                            showNotification(errorMessage, 'error');
                        })
                        .finally(() => {
                            if (btn) {
                                btn.disabled = false; btn.innerHTML = original;
                            }
                        });
                }

                function viewPropertyDetails(propertyId) {
                    const modalEl = document.getElementById('assessorPropertyViewModal');
                    const modal = new bootstrap.Modal(modalEl);
                    const body = document.getElementById('assessorPropertyViewBody');
                    if (body) {
                        body.innerHTML = `
                            <div class="text-center py-5">
                                <div class="spinner-border" role="status"></div>
                                <div class="mt-2">Loading property...</div>
                            </div>
                        `;
                    }
                    modal.show();

                    fetch(`<?= base_url('assessor/property') ?>/${propertyId}/assessment-form`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.success) {
                                body.innerHTML = `<div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i>${res.message || 'Failed to load property'}</div>`;
                                return;
                            }
                            body.innerHTML = renderAssessorPropertyView(res.data);
                        })
                        .catch(() => {
                            body.innerHTML = `<div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i>Failed to load property</div>`;
                        });
                }

                function renderAssessorPropertyView(data) {
                    const p = data.property || {};
                    const images = data.images || [];
                    const latestAssessment = (data.assessments || [])[0] || {};
                    const assessmentHistory = data.assessments || [];

                    return `
                        <div class="property-view-container">
                            <!-- Property Header -->
                            <div class="property-header bg-primary text-white p-4 rounded-top">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h4 class="mb-2">
                                            <i class="fas fa-home me-2"></i>${p.property_type || 'Property'} Assessment
                                        </h4>
                                        <p class="mb-1"><strong>Tax Declaration:</strong> ${p.tax_declaration_no || 'N/A'}</p>
                                        <p class="mb-0"><strong>Owner:</strong> ${p.firstname || ''} ${p.lastname || ''}</p>
                        </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-${p.status === 'active' ? 'success' : p.status === 'under_review' ? 'warning' : 'secondary'} fs-6">
                                            ${p.status || 'N/A'}
                                        </span>
                        </div>
                                </div>
                            </div>

                            <!-- Tab Navigation -->
                            <ul class="nav nav-tabs" id="propertyViewTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview-tab-pane" type="button" role="tab">
                                        <i class="fas fa-eye me-2"></i>Overview
                                        </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images-tab-pane" type="button" role="tab">
                                        <i class="fas fa-images me-2"></i>Images (${images.length})
                                        </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment-tab-pane" type="button" role="tab">
                                        <i class="fas fa-balance-scale me-2"></i>Assessment History
                                    </button>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content p-4" id="propertyViewTabContent">
                                <!-- Overview Tab -->
                                <div class="tab-pane fade show active" id="overview-tab-pane" role="tabpanel">
                                    <div class="row g-4">
                                        <!-- Property Details -->
                                        <div class="col-md-6">
                                            <div class="card h-100">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Property Details</h6>
                                </div>
                                                <div class="card-body">
                                                    <div class="info-grid">
                                                        <div class="info-group">
                                                            <label>Property Type</label>
                                                            <span>${p.property_type || 'N/A'}</span>
                                </div>
                                                        <div class="info-group">
                                                            <label>Classification</label>
                                                            <span>${p.property_classification || 'N/A'}</span>
                                    </div>
                                                        <div class="info-group">
                                                            <label>Unit/Block/Lot</label>
                                                            <span>Unit ${p.unit_no || 'N/A'}, Block ${p.block_no || 'N/A'}, Lot ${p.lot_no || 'N/A'}</span>
                                    </div>
                                                        <div class="info-group">
                                                            <label>Address</label>
                                                            <span>${p.street || ''}, ${p.barangay || ''}, ${p.city_municipality || ''}, ${p.province || ''}</span>
                                        </div>
                                                        <div class="info-group">
                                                            <label>Land Area</label>
                                                            <span>${Number(p.land_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })} sq.m</span>
                                        </div>
                                                        <div class="info-group">
                                                            <label>Floor Area</label>
                                                            <span>${Number(p.floor_area || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })} sq.m</span>
                                        </div>
                                                        <div class="info-group">
                                                            <label>Year Constructed</label>
                                                            <span>${p.year_constructed || 'N/A'}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Current Values -->
                                        <div class="col-md-6">
                                            <div class="card h-100">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Current Values</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="values-display">
                                                        <div class="value-item">
                                                            <span class="value-label">Market Value:</span>
                                                            <span class="value-amount">₱${Number(p.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                        <div class="value-item">
                                                            <span class="value-label">Land Value:</span>
                                                            <span class="value-amount">₱${Number(p.land_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                        <div class="value-item">
                                                            <span class="value-label">Improvement Value:</span>
                                                            <span class="value-amount">₱${Number(p.improvement_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                        <div class="value-item">
                                                            <span class="value-label">Total Value:</span>
                                                            <span class="value-amount total">₱${Number((p.land_value || 0) + (p.improvement_value || 0)).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Latest Assessment Status -->
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Latest Assessment Status</h6>
                                                </div>
                                                <div class="card-body">
                                                    ${latestAssessment.id ? `
                                                        <div class="assessment-status">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <strong>Status:</strong>
                                                                    <span class="badge bg-${getAssessmentStatusColor(latestAssessment.status)} ms-2">${latestAssessment.status || 'N/A'}</span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <strong>Type:</strong>
                                                                    <span class="ms-2">${latestAssessment.assessment_type || 'N/A'}</span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <strong>Date:</strong>
                                                                    <span class="ms-2">${latestAssessment.assessment_date || 'N/A'}</span>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <strong>Method:</strong>
                                                                    <span class="ms-2">${latestAssessment.assessment_method || 'N/A'}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    ` : `
                                                        <div class="text-center text-muted py-3">
                                                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                                                            <p>No assessment has been created yet for this property.</p>
                                                        </div>
                                                    `}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Images Tab -->
                                <div class="tab-pane fade" id="images-tab-pane" role="tabpanel">
                                    ${images.length > 0 ? `
                                        <div class="property-images-gallery">
                                            <div class="row g-3">
                                                ${images.map((img, index) => `
                                                    <div class="col-md-4 col-sm-6">
                                                        <div class="image-card">
                                                            <div class="image-container" onclick="viewImage('${img.image_path}', '${img.original_filename}')">
                                                                <img src="<?= base_url() ?>${img.image_path}" alt="${img.original_filename}" class="img-fluid">
                                                                <div class="image-overlay">
                                                                    <i class="fas fa-search-plus"></i>
                                                                </div>
                                                            </div>
                                                            <div class="image-info">
                                                                <small class="text-muted">${img.original_filename}</small>
                                                                <span class="badge bg-${img.is_approved ? 'success' : 'warning'} ms-2">${img.is_approved ? 'Approved' : 'Pending'}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-images fa-3x mb-3"></i>
                                            <h5>No Images Available</h5>
                                            <p>This property doesn't have any uploaded images yet.</p>
                                        </div>
                                    `}
                                </div>

                                <!-- Assessment History Tab -->
                                <div class="tab-pane fade" id="assessment-tab-pane" role="tabpanel">
                                    ${assessmentHistory.length > 0 ? `
                                        <div class="assessment-history">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Type</th>
                                                            <th>Status</th>
                                                            <th>Market Value</th>
                                                            <th>Assessed Value</th>
                                                            <th>Method</th>
                                                            <th>Notes</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${assessmentHistory.map(assessment => `
                                                            <tr>
                                                                <td>${assessment.assessment_date || 'N/A'}</td>
                                                                <td>
                                                                    <span class="badge bg-info">${assessment.assessment_type || 'N/A'}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-${getAssessmentStatusColor(assessment.status)}">${assessment.status || 'N/A'}</span>
                                                                </td>
                                                                <td>₱${Number(assessment.market_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                                                                <td>₱${Number(assessment.assessed_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                                                                <td>${assessment.assessment_method || 'N/A'}</td>
                                                                <td>
                                                                    <small class="text-muted">${assessment.assessor_notes || 'No notes'}</small>
                                                                </td>
                                                            </tr>
                                                        `).join('')}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-history fa-3x mb-3"></i>
                                            <h5>No Assessment History</h5>
                                            <p>This property hasn't been assessed yet.</p>
                                        </div>
                                    `}
                                </div>
                            </div>
                        </div>
                    `;
                }

                function getAssessmentStatusColor(status) {
                    switch (status) {
                        case 'draft': return 'secondary';
                        case 'pending_approval': return 'warning';
                        case 'approved': return 'success';
                        case 'rejected': return 'danger';
                        case 'revised': return 'info';
                        default: return 'secondary';
                    }
                }

                function viewImage(imagePath, filename) {
                    // Create a lightbox modal for image viewing
                    const modal = document.createElement('div');
                    modal.className = 'modal fade';
                    modal.id = 'imageLightboxModal';
                    modal.innerHTML = `
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">${filename}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="<?= base_url() ?>${imagePath}" alt="${filename}" class="img-fluid" style="max-height: 70vh;">
                                </div>
                            </div>
                        </div>
                    `;

                    document.body.appendChild(modal);
                    const bsModal = new bootstrap.Modal(modal);
                    bsModal.show();

                    modal.addEventListener('hidden.bs.modal', function () {
                        document.body.removeChild(modal);
                    });
                }

            </script>

            <!-- Property Assessments Section -->
            <section id="assessments-section" class="content-section">
                <div class="section-header">
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-balance-scale text-primary"></i>
                        <h4 class="mb-0">Property Assessments</h4>
                    </div>
                    <div class="section-actions">
                        <div class="search-box">
                            <input type="text" id="assessmentSearch"
                                placeholder="Search by tax declaration, address or owner" class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                        <select id="assessmentStatusFilter" class="form-select" style="width: 150px;">
                            <option value="">All Status</option>
                            <option value="unassessed">Unassessed</option>
                            <option value="draft">Draft</option>
                            <option value="pending_approval">Pending Approval</option>
                            <option value="assessed">Assessed</option>
                        </select>
                        <select id="assessmentTypeFilter" class="form-select" style="width: 150px;">
                            <option value="">All Types</option>
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                            <option value="industrial">Industrial</option>
                            <option value="agricultural">Agricultural</option>
                        </select>
                        <div class="btn-group">
                            <button id="apptListBtn" class="btn btn-outline-secondary"><i
                                    class="fas fa-list"></i></button>
                            <button id="apptGridBtn" class="btn btn-outline-secondary active"><i
                                    class="fas fa-th"></i></button>
                        </div>div>

                        <button class="btn btn-primary" onclick="refreshAssessments()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>

                <!-- Assessment Dashboard Cards -->
                <div id="assessmentDashboard" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Total Properties</div>
                                    <div id="assessmentTotal" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-home fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Unassessed</div>
                                    <div id="assessmentUnassessed" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">Pending Approval</div>
                                    <div id="assessmentPending" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-clock fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">With Images</div>
                                    <div id="assessmentWithImages" class="h4 mb-0">0</div>
                                </div>
                                <i class="fas fa-camera fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="assessment-container">
                    <div class="loading-spinner text-center" id="assessmentLoading" style="display: none;">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                    </div>

                    <div id="assessmentListWrapper" style="display: none;">
                        <div class="assessment-table-container" id="assessmentTable">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Property</th>
                                        <th>Owner</th>
                                        <th>Tax Declaration</th>
                                        <th>Status</th>
                                        <th>Images</th>
                                        <th>Last Assessment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="assessmentTableBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="assessmentGridWrapper">
                        <div class="row" id="assessmentGrid"></div>
                    </div>

                    <div id="noAssessmentProperties" class="text-center py-5" style="display: none;">
                        <i class="fas fa-home fa-3x text-muted mb-3"></i>
                        <h5>No Properties Found</h5>
                        <p class="text-muted">There are no properties matching your criteria.</p>
                    </div>
                </div>
            </section>

            <!-- Property Assessment Modal -->
            <div class="modal fade" id="assessmentModal" tabindex="-1" aria-labelledby="assessmentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="assessmentModalLabel">
                                <i class="fas fa-balance-scale me-2"></i>Property Assessment
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="assessmentModalBody">
                            <div class="text-center py-4">
                                <div class="spinner-border" role="status"></div>
                                <div class="mt-2">Loading assessment form...</div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="text-muted small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Assessment will be saved with current status
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        <i class="fas fa-times me-1"></i>Cancel
                                    </button>
                                    <button type="button" class="btn btn-success" id="saveAssessmentBtn"
                                        onclick="saveAssessment()">
                                        <i class="fas fa-save me-1"></i>Save Assessment
                                    </button>
                                    <button type="button" class="btn btn-primary" id="approveAssessmentBtn"
                                        onclick="approveAssessment()" style="display: none;">
                                        <i class="fas fa-check me-1"></i>Approve Assessment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assessor Property View Modal (headerless card style) -->
            <div class="modal fade" id="assessorPropertyViewModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content" style="border:1px solid #e9ecef; border-radius:12px; overflow:hidden;">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-2"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="modal-body p-0" id="assessorPropertyViewBody">
                            <div class="text-center py-5">
                                <div class="spinner-border" role="status"></div>
                                <div class="mt-2">Loading property...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assessor Tools Section -->
            <section id="tools-section" class="content-section">
                <div class="section-header">
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-tools text-primary"></i>
                        <h4 class="mb-0">Assessor Tools</h4>
                    </div>
                    <div class="section-actions">
                        <button class="btn btn-outline-secondary" onclick="refreshTools()">
                            <i class="fas fa-sync-alt me-1"></i> Refresh
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Quick Assessment Tool -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-calculator fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title mb-3">Quick Assessment</h5>
                                <p class="card-text text-muted mb-4">Calculate property values quickly using our
                                    assessment calculator tool</p>
                                <button class="btn btn-primary" onclick="openQuickAssessment()">
                                    <i class="fas fa-play me-2"></i>Open Tool
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Property Search Tool -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-search fa-3x text-info"></i>
                                </div>
                                <h5 class="card-title mb-3">Property Search</h5>
                                <p class="card-text text-muted mb-4">Find properties by various criteria and filters</p>
                                <button class="btn btn-info text-white" onclick="openPropertySearch()">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Report Generator -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-file-alt fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title mb-3">Report Generator</h5>
                                <p class="card-text text-muted mb-4">Generate comprehensive assessment reports and
                                    analytics</p>
                                <button class="btn btn-success" onclick="openReportGenerator()">
                                    <i class="fas fa-file-alt me-2"></i>Generate
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Data Export Tool -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-download fa-3x text-warning"></i>
                                </div>
                                <h5 class="card-title mb-3">Data Export</h5>
                                <p class="card-text text-muted mb-4">Export assessment data in various formats</p>
                                <button class="btn btn-warning text-white" onclick="openDataExport()">
                                    <i class="fas fa-download me-2"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Batch Assessment -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-layer-group fa-3x text-secondary"></i>
                                </div>
                                <h5 class="card-title mb-3">Batch Assessment</h5>
                                <p class="card-text text-muted mb-4">Process multiple properties simultaneously</p>
                                <button class="btn btn-secondary" onclick="openBatchAssessment()">
                                    <i class="fas fa-layer-group me-2"></i>Process Batch
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Assessment History -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-history fa-3x text-dark"></i>
                                </div>
                                <h5 class="card-title mb-3">Assessment History</h5>
                                <p class="card-text text-muted mb-4">View and track assessment records over time</p>
                                <button class="btn btn-dark" onclick="openAssessmentHistory()">
                                    <i class="fas fa-history me-2"></i>View History
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Assessment Settings -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-cog fa-3x text-muted"></i>
                                </div>
                                <h5 class="card-title mb-3">Assessment Settings</h5>
                                <p class="card-text text-muted mb-4">Configure assessment parameters and preferences</p>
                                <button class="btn btn-outline-secondary" onclick="openAssessmentSettings()">
                                    <i class="fas fa-cog me-2"></i>Configure
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Lot Plotter -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-map-marked-alt fa-3x text-danger"></i>
                                </div>
                                <h5 class="card-title mb-3">Lot Plotter</h5>
                                <p class="card-text text-muted mb-4">Plot property lots and view titles on Google Maps
                                </p>
                                <button class="btn btn-danger" onclick="openLotPlotter()">
                                    <i class="fas fa-map-marked-alt me-2"></i>Open Plotter
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Document Manager -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-folder-open fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title mb-3">Document Manager</h5>
                                <p class="card-text text-muted mb-4">Manage property documents and certificates</p>
                                <button class="btn btn-outline-primary" onclick="openDocumentManager()">
                                    <i class="fas fa-folder-open me-2"></i>Manage
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Analytics Dashboard -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-chart-bar fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title mb-3">Analytics Dashboard</h5>
                                <p class="card-text text-muted mb-4">View assessment statistics and trends</p>
                                <button class="btn btn-outline-success" onclick="openAnalyticsDashboard()">
                                    <i class="fas fa-chart-bar me-2"></i>View Analytics
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Notifications Section -->
            <section id="notifications-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="markAllAsRead()">
                            <i class="fas fa-check-double me-2"></i>Mark All Read
                        </button>
                        <div class="search-box">
                            <input type="text" placeholder="Search notifications..." class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
                <ul class="list-group">
                    <?php if (!empty($notifications)): ?>
                        <?php foreach ($notifications as $notif): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= esc($notif['message'] ?? '-') ?>
                                <span class="badge bg-primary rounded-pill">
                                    <?= esc($notif['created_at'] ?? '') ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center">No notifications.</li>
                    <?php endif; ?>
                </ul>
            </section>


        </main>
    </div>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <div class="mobile-nav-menu">
            <a href="#" class="mobile-nav-item active" onclick="showSection('dashboard-section')">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="mobile-nav-item" onclick="showSection('services-section')">
                <i class="fas fa-list-alt"></i>
                <span>Services</span>
            </a>
            <a href="#" class="mobile-nav-item" onclick="showSection('transactions-section')">
                <i class="fas fa-exchange-alt"></i>
                <span>Transactions</span>
            </a>
            <a href="#" class="mobile-nav-item" onclick="showSection('appointments-section')">
                <i class="fas fa-calendar-check"></i>
                <span>Appointments</span>
            </a>
        </div>
    </nav>

    <!-- Transaction Detail Modal -->
    <div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-labelledby="transactionDetailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionDetailModalLabel">Transaction Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="transactionDetailContent">
                    <div class="loading-spinner text-center">
                        <i class="fas fa-spinner fa-spin"></i>
                        Loading transaction details...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateTransactionBtn"
                        onclick="updateTransaction()">Update Status</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Status Update Modal -->
    <div class="modal fade" id="transactionStatusModal" tabindex="-1" aria-labelledby="transactionStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionStatusModalLabel">Update Transaction Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="transactionStatusForm">
                        <div class="mb-3">
                            <label for="statusSelect" class="form-label">Status</label>
                            <select class="form-select" id="statusSelect" required>
                                <option value="">Select Status</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="prioritySelect" class="form-label">Priority</label>
                            <select class="form-select" id="prioritySelect">
                                <option value="">Keep Current</option>
                                <option value="low">Low</option>
                                <option value="normal">Normal</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="remarksText" class="form-label">Remarks</label>
                            <textarea class="form-control" id="remarksText" rows="3"
                                placeholder="Add any remarks or notes..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitTransactionUpdate()">Update
                        Transaction</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // Global Loading Functions (consistent with other files)
        function showLoading(text = 'Loading...', subtext = 'Please wait while we process your request.') {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                const loadingText = loadingOverlay.querySelector('.loading-text');
                const loadingSubtext = loadingOverlay.querySelector('.loading-subtext');

                if (loadingText) loadingText.textContent = text;
                if (loadingSubtext) loadingSubtext.textContent = subtext;

                loadingOverlay.style.display = 'flex';
            }
        }

        function hideLoading() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
        }

        // Alternative function names for consistency with other files
        window.showLoadingOverlay = showLoading;
        window.hideLoadingOverlay = hideLoading;

        // Assessor Tools Functions
        function openQuickAssessment() {
            showNotification('Quick Assessment tool will be available soon', 'info');
        }

        function openPropertySearch() {
            showNotification('Property Search tool will be available soon', 'info');
        }

        function openReportGenerator() {
            showNotification('Report Generator tool will be available soon', 'info');
        }

        function openDataExport() {
            showNotification('Data Export tool will be available soon', 'info');
        }

        function openBatchAssessment() {
            showNotification('Batch Assessment tool will be available soon', 'info');
        }

        function openAssessmentHistory() {
            showNotification('Assessment History tool will be available soon', 'info');
        }

        function openAssessmentSettings() {
            showNotification('Assessment Settings tool will be available soon', 'info');
        }

        function refreshTools() {
            showNotification('Tools refreshed successfully', 'success');
        }

        function openPropertyMapping() {
            showNotification('Property Mapping tool will be available soon', 'info');
        }

        function openLotPlotter() {
            $('#lotPlotterModal').modal('show');
            initializeLotPlotter();
        }

        // Lot Plotter Functions
        let lotMap, lotMarkers = [], lotPolygons = [], lotDrawingManager, currentDrawing = null;
        let markerCluster = null;

        function initializeLotPlotter() {
            // Check if required endpoints exist first
            checkRequiredEndpoints().then(() => {
                // Load properties data
                loadLotProperties();

                //  I nitialize Mapbox(you ' ll need to add your API key)
                setTimeout(() => {
                    initMapboxMap();
                }, 500);
            }).catch(error => {
                console.error('Required endpoints not available:', error);
                showNotification('Some features may not work properly. Please check server configuration.', 'warning');

                // Still try to initialize the map
                setTimeout(() => {
                    initMapboxMap();
                }, 500);
            });
        }

        function checkRequiredEndpoints() {
            const endpoints = [
                '<?= base_url('assessor/properties-for-mapping') ?>',
                '<?= base_url('assessor/search-properties') ?>'
            ];

            const checks = endpoints.map(endpoint =>
                fetch(endpoint, { method: 'HEAD' })
                    .then(response => ({ endpoint, status: response.status, ok: response.ok }))
                    .catch(error => ({ endpoint, status: 0, ok: false, error: error.message }))
            );

            return Promise.all(checks).then(results => {
                const failed = results.filter(r => !r.ok);
                if (failed.length > 0) {
                    console.warn('Some endpoints are not available:', failed);
                }
                return results;
            });
        }

        function initMapboxMap() {
            // Set Mapbox access token from environment variable
            mapboxgl.accessToken = '<?= getenv("MAPBOX_ACCESS_TOKEN") ?: "pk.eyJ1IjoiY29udmljdG9yIiwiYSI6ImNtYmlheWQ5ZDAza2UybHBvYmc1MGhkZ3MifQ.kPCgvbZrZGq302B5PdM7Sg" ?>';

            // Default center (Philippines)
            const defaultCenter = [120.9842, 14.5995]; // [lng, lat] for Mapbox

            // Clear the map container first
            const mapContainer = document.getElementById('mapboxMap');
            if (mapContainer) {
                mapContainer.innerHTML = '';
            }

            // Create map
            lotMap = new mapboxgl.Map({
                container: 'mapboxMap',
                style: '<?= getenv("MAPBOX_STYLE_URL") ?: "mapbox://styles/mapbox/streets-v11" ?>',
                center: defaultCenter,
                zoom: 12,
                attributionControl: true,
                customAttribution: '© Mapbox © OpenStreetMap'
            });

            // Add navigation controls
            lotMap.addControl(new mapboxgl.NavigationControl(), 'top-right');
            lotMap.addControl(new mapboxgl.FullscreenControl(), 'top-right');

            // Initialize drawing tools when map loads
            lotMap.on('load', () => {
                // Check if MapboxDraw is available
                if (typeof MapboxDraw !== 'undefined') {
                    // Add drawing controls
                    lotDrawingManager = new MapboxDraw({
                        displayControlsDefault: false,
                        controls: {
                            polygon: true,
                            point: true,
                            line: false,
                            trash: true
                        },
                        styles: getMapboxDrawStyles()
                    });

                    lotMap.addControl(lotDrawingManager, 'top-center');

                    // Handle drawing complete
                    lotMap.on('draw.create', handleMapboxDrawingComplete);
                    lotMap.on('draw.update', handleMapboxDrawingUpdate);
                    lotMap.on('draw.delete', handleMapboxDrawingDelete);
                } else {
                    console.warn('MapboxDraw plugin not loaded, drawing features disabled');
                    // Add a simple fallback drawing control
                    addSimpleDrawingControls();
                }

                // Initialize marker clustering
                initializeMapboxMarkerClustering();

                // Load existing properties on map
                plotExistingLots();
            });
        }

        function loadLotProperties() {
            // Fetch properties from the database
            fetch('<?= base_url('assessor/properties-for-mapping') ?>')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        renderLotPropertiesTable(data.properties);
                        plotExistingLots(data.properties);
                    } else {
                        console.warn('Properties loaded but success is false:', data);
                        showNotification(data.message || 'Failed to load properties', 'warning');
                    }
                })
                .catch(error => {
                    console.error('Error loading properties:', error);
                    showNotification('Failed to load properties. Please check if the endpoint exists.', 'error');
                });
        }

        function renderLotPropertiesTable(properties) {
            const tbody = document.getElementById('lotPropertiesTable');
            tbody.innerHTML = '';

            properties.forEach(property => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><strong>${property.title_number || 'N/A'}</strong></td>
                    <td>Lot ${property.lot_no || 'N/A'}, Block ${property.block_no || 'N/A'}</td>
                    <td><span class="badge bg-${getPropertyTypeColor(property.property_type)}">${property.property_type}</span></td>
                    <td>${property.full_address || 'N/A'}</td>
                    <td>${property.land_area ? property.land_area + ' sqm' : 'N/A'}</td>
                    <td><span class="badge bg-${getStatusColor(property.status)}">${property.status}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewLotOnMap(${property.id})">
                            <i class="fas fa-map-marker-alt"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-info" onclick="editLotDetails(${property.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function plotExistingLots(properties) {
            if (!lotMap || !properties) return;

            // Clear existing markers and polygons
            lotMarkers.forEach(marker => lotMap.removeLayer(marker));
            lotPolygons.forEach(polygon => lotMap.removeLayer(polygon));
            lotMarkers = [];
            lotPolygons = [];

            properties.forEach(property => {
                if (property.boundaries_north && property.boundaries_south &&
                    property.boundaries_east && property.boundaries_west) {
                    // Create polygon from boundaries
                    const polygon = createLotPolygon(property);
                    lotPolygons.push(polygon);
                } else if (property.full_address) {
                    // Geocode address and create marker
                    geocodeAddress(property.full_address, property);
                }
            });
        }

        function createLotPolygon(property) {
            // Create a simple rectangular polygon from boundaries
            // In a real implementation, you'd use actual coordinates
            const center = [120.9842, 14.5995]; // [lng, lat] for Mapbox
            const size = 0.001; // Small offset for demo

            // Create polygon coordinates for Mapbox
            const coordinates = [
                [
                    [center[0] - size, center[1] - size],
                    [center[0] - size, center[1] + size],
                    [center[0] + size, center[1] + size],
                    [center[0] + size, center[1] - size],
                    [center[0] - size, center[1] - size] // Close the polygon
                ]
            ];

            // Add polygon source to map
            const sourceId = `polygon-${property.id || Date.now()}`;
            lotMap.addSource(sourceId, {
                type: 'geojson',
                data: {
                    type: 'Feature',
                    geometry: {
                        type: 'Polygon',
                        coordinates: coordinates
                    },
                    properties: property
                }
            });

            // Add polygon layer
            lotMap.addLayer({
                id: sourceId,
                type: 'fill',
                source: sourceId,
                paint: {
                    'fill-color': getPropertyTypeColor(property.property_type),
                    'fill-opacity': 0.35
                }
            });

            // Add polygon outline layer
            lotMap.addLayer({
                id: `${sourceId}-outline`,
                type: 'line',
                source: sourceId,
                paint: {
                    'line-color': getPropertyTypeColor(property.property_type),
                    'line-width': 2,
                    'line-opacity': 0.8
                }
            });

            // Add click event
            lotMap.on('click', sourceId, () => {
                showLotInfoWindow(property, center);
            });

            return sourceId;
        }

        function showLotInfoWindow(property, position) {
            // Create popup content
            const popupContent = `
                <div class="lot-info-window">
                    <h6><strong>${property.title_number || 'N/A'}</strong></h6>
                    <p><strong>Lot:</strong> ${property.lot_no || 'N/A'}</p>
                    <p><strong>Block:</strong> ${property.block_no || 'N/A'}</p>
                    <p><strong>Type:</strong> ${property.property_type}</p>
                    <p><strong>Address:</strong> ${property.full_address || 'N/A'}</p>
                    <p><strong>Land Area:</strong> ${property.land_area ? property.land_area + ' sqm' : 'N/A'}</p>
                    <p><strong>Status:</strong> ${property.status}</p>
                </div>
            `;

            // Create and show popup
            const popup = new mapboxgl.Popup({ closeButton: true })
                .setLngLat(position)
                .setHTML(popupContent)
                .addTo(lotMap);
        }

        function addSimpleDrawingControls() {
            // Create a simple drawing control panel
            const controlPanel = document.createElement('div');
            controlPanel.className = 'mapboxgl-ctrl mapboxgl-ctrl-group';
            controlPanel.style.position = 'absolute';
            controlPanel.style.top = '10px';
            controlPanel.style.left = '50%';
            controlPanel.style.transform = 'translateX(-50%)';
            controlPanel.style.zIndex = '1000';
            controlPanel.style.background = 'white';
            controlPanel.style.border = '1px solid #ccc';
            controlPanel.style.borderRadius = '4px';
            controlPanel.style.padding = '5px';
            controlPanel.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';

            controlPanel.innerHTML = `
                <button class="btn btn-sm btn-outline-primary me-1" onclick="enableSimpleDrawing('polygon')" title="Draw Polygon">
                    <i class="fas fa-draw-polygon"></i>
                </button>
                <button class="btn btn-sm btn-outline-success me-1" onclick="enableSimpleDrawing('point')" title="Add Point">
                    <i class="fas fa-map-marker-alt"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="clearSimpleDrawing()" title="Clear All">
                    <i class="fas fa-trash"></i>
                </button>
            `;

            // Add to map container
            const mapContainer = document.getElementById('mapboxMap');
            if (mapContainer) {
                mapContainer.appendChild(controlPanel);
            }
        }

        function enableSimpleDrawing(mode) {
            console.log(`Simple drawing mode: ${mode}`);
            showNotification(`Simple ${mode} drawing enabled. Click on the map to add ${mode === 'polygon' ? 'polygon points' : 'markers'}.`, 'info');
        }

        function clearSimpleDrawing() {
            console.log('Clearing simple drawings');
            showNotification('Simple drawings cleared', 'info');
        }

        function calculateSimpleArea(coordinates) {
            // Simple shoelace formula for polygon area
            let area = 0;
            const n = coordinates.length;

            for (let i = 0; i < n; i++) {
                const j = (i + 1) % n;
                area += coordinates[i][0] * coordinates[j][1];
                area -= coordinates[j][0] * coordinates[i][1];
            }

            // Convert to square meters (approximate)
            return Math.abs(area) * 111320 * 111320; // 1 degree ≈ 111.32 km
        }

        function geocodeAddress(address, property) {
            // Use Mapbox Geocoding API
            const accessToken = '<?= getenv("MAPBOX_ACCESS_TOKEN") ?: "your_mapbox_access_token_here" ?>';
            const url = `https://api.mapbox.com/geocoding/v5/mapbox.places/${encodeURIComponent(address)}.json?access_token=${accessToken}&country=PH`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.features && data.features.length > 0) {
                        const location = data.features[0].center; // [lng, lat]
                        createLotMarker(location, property);
                    }
                })
                .catch(error => {
                    console.error('Geocoding error:', error);
                });
        }

        function createLotMarker(position, property) {
            // Create marker element
            const el = document.createElement('div');
            el.className = 'lot-marker';
            el.style.width = '32px';
            el.style.height = '32px';
            el.style.borderRadius = '50%';
            el.style.backgroundColor = getPropertyTypeColor(property.property_type);
            el.style.border = '3px solid white';
            el.style.boxShadow = '0 2px 8px rgba(0,0,0,0.3)';
            el.style.cursor = 'pointer';
            el.title = property.title_number || property.lot_no;

            // Add marker to map
            const marker = new mapboxgl.Marker(el)
                .setLngLat(position)
                .addTo(lotMap);

            // Add click event
            marker.getElement().addEventListener('click', () => {
                showLotInfoWindow(property, position);
            });

            lotMarkers.push(marker);
            return marker;
        }

        function searchLots() {
            const searchTerm = document.getElementById('lotSearchInput').value;
            if (!searchTerm.trim()) {
                loadLotProperties();
                return;
            }

            // Filter properties based on search term
            fetch(`<?= base_url('assessor/search-properties') ?>?q=${encodeURIComponent(searchTerm)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        renderLotPropertiesTable(data.properties);
                        plotExistingLots(data.properties);
                    } else {
                        console.warn('Search completed but success is false:', data);
                        showNotification(data.message || 'Search completed with no results', 'info');
                    }
                })
                .catch(error => {
                    console.error('Error searching properties:', error);
                    showNotification('Search failed. Please check if the endpoint exists.', 'error');
                });
        }

        function toggleLotView(viewType) {
            if (viewType === 'map') {
                document.getElementById('map-tab').click();
            } else {
                document.getElementById('properties-tab').click();
            }
        }

        function exportLotData() {
            // Export lot data to CSV/Excel
            showNotification('Export functionality will be available soon', 'info');
        }

        function saveLotPlotterSettings() {
            // Save user preferences
            showNotification('Settings saved successfully', 'success');
        }

        function viewLotOnMap(propertyId) {
            // Switch to map view and highlight the property
            document.getElementById('map-tab').click();
            // You can implement property highlighting here
        }

        function editLotDetails(propertyId) {
            // Open edit modal for lot details
            showNotification('Edit functionality will be available soon', 'info');
        }

        // Utility functions
        function getPropertyTypeColor(propertyType) {
            const colors = {
                'residential': 'primary',
                'commercial': 'success',
                'industrial': 'warning',
                'agricultural': 'info',
                'institutional': 'secondary',
                'other': 'dark'
            };
            return colors[propertyType] || 'dark';
        }

        function getStatusColor(status) {
            const colors = {
                'active': 'success',
                'inactive': 'secondary',
                'disputed': 'warning',
                'under_review': 'info'
            };
            return colors[status] || 'secondary';
        }

        function getPropertyTypeIcon(propertyType) {
            // Return appropriate icon for property type
            return 'http://maps.google.com/mapfiles/ms/icons/red-dot.png';
        }

        function getPropertyTypeColor(propertyType) {
            const colors = {
                'residential': '#3b82f6',      // Blue
                'commercial': '#10b981',       // Green
                'industrial': '#f59e0b',       // Yellow
                'agricultural': '#06b6d4',     // Cyan
                'institutional': '#8b5cf6',    // Purple
                'other': '#ef4444'             // Red
            };
            return colors[propertyType] || colors['other'];
        }

        function getStatusColor(status) {
            const colors = {
                'active': 'success',
                'inactive': 'secondary',
                'disputed': 'warning',
                'under_review': 'info',
                'pending': 'warning',
                'completed': 'success',
                'cancelled': 'danger'
            };
            return colors[status] || 'secondary';
        }

        function getMapboxDrawStyles() {
            // Custom drawing styles for Mapbox
            return [
                // Active (being drawn) polygon
                {
                    "id": "gl-draw-polygon-fill-active",
                    "type": "fill",
                    "filter": ["all", ["==", "active", "true"], ["==", "$type", "Polygon"]],
                    "paint": {
                        "fill-color": "#3b82f6",
                        "fill-outline-color": "#3b82f6",
                        "fill-opacity": 0.3
                    }
                },
                // Active polygon outline
                {
                    "id": "gl-draw-polygon-stroke-active",
                    "type": "line",
                    "filter": ["all", ["==", "active", "true"], ["==", "$type", "Polygon"]],
                    "layout": {
                        "line-cap": "round",
                        "line-join": "round"
                    },
                    "paint": {
                        "line-color": "#3b82f6",
                        "line-dasharray": [0.2, 2],
                        "line-width": 2
                    }
                },
                // Inactive polygon
                {
                    "id": "gl-draw-polygon-fill-inactive",
                    "type": "fill",
                    "filter": ["all", ["==", "active", "false"], ["==", "$type", "Polygon"]],
                    "paint": {
                        "fill-color": "#3b82f6",
                        "fill-outline-color": "#3b82f6",
                        "fill-opacity": 0.2
                    }
                },
                // Inactive polygon outline
                {
                    "id": "gl-draw-polygon-stroke-inactive",
                    "type": "line",
                    "filter": ["all", ["==", "active", "false"], ["==", "$type", "Polygon"]],
                    "layout": {
                        "line-cap": "round",
                        "line-join": "round"
                    },
                    "paint": {
                        "line-color": "#3b82f6",
                        "line-width": 2
                    }
                },
                // Point markers
                {
                    "id": "gl-draw-point-active",
                    "type": "circle",
                    "filter": ["all", ["==", "active", "true"], ["==", "$type", "Point"]],
                    "paint": {
                        "circle-radius": 6,
                        "circle-color": "#3b82f6",
                        "circle-stroke-color": "#ffffff",
                        "circle-stroke-width": 2
                    }
                }
            ];
        }

        // Advanced Lot Plotter Functions
        function initializeMapboxMarkerClustering() {
            // Mapbox has built-in clustering support
            // We'll implement custom clustering if needed
            console.log('Mapbox marker clustering initialized');
        }

        function handleMapboxDrawingComplete(event) {
            const feature = event.features[0];
            currentDrawing = feature;

            if (feature.geometry.type === 'Polygon') {
                const coordinates = feature.geometry.coordinates[0];
                const coordString = coordinates.map(coord => `${coord[1]},${coord[0]}`).join(';');
                document.getElementById('plotCoordinates').value = coordString;

                // Calculate area using Turf.js or fallback
                let area = 0;
                if (typeof turf !== 'undefined' && turf.area) {
                    area = turf.area(feature);
                } else {
                    // Simple fallback area calculation for polygon
                    console.warn('Turf.js not available, using fallback area calculation');
                    area = calculateSimpleArea(feature.geometry.coordinates[0]);
                }
                document.getElementById('plotLandArea').value = Math.round(area);

                showNotification('Polygon drawn! Coordinates and area updated.', 'success');
            } else if (feature.geometry.type === 'Point') {
                const position = feature.geometry.coordinates;
                document.getElementById('plotCoordinates').value = `${position[1]},${position[0]}`;

                // Try to get address from coordinates
                geocodeMapboxLatLng([position[1], position[0]]);
            }
        }
        function handleMapboxDrawingUpdate(event) {
            if (event.features && event.features.length > 0) {
                const feature = event.features[0];
                if (feature.geometry.type === 'Polygon') {
                    const coordinates = feature.geometry.coordinates[0];
                    const coordString = coordinates.map(coord => `${coord[1]},${coord[0]}`).join(';');
                    document.getElementById('plotCoordinates').value = coordString;

                    // Recalculate area
                    let area = 0;
                    if (typeof turf !== 'undefined' && turf.area) {
                        area = turf.area(feature);
                    } else {
                        area = calculateSimpleArea(feature.geometry.coordinates[0]);
                    }
                    document.getElementById('plotLandArea').value = Math.round(area);
                }
            }
        }

        function handleMapboxDrawingDelete(event) {
            currentDrawing = null;
            document.getElementById('plotCoordinates').value = '';
            document.getElementById('plotLandArea').value = '';
        }

        function geocodeMapboxLatLng(position) {
            // Use Mapbox Geocoding API
            const [lng, lat] = position;
            const accessToken = '<?= getenv("MAPBOX_ACCESS_TOKEN") ?: "your_mapbox_access_token_here" ?>';
            const url = `https://api.mapbox.com/geocoding/v5/mapbox.places/${lng},${lat}.json?access_token=${accessToken}&types=address`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.features && data.features.length > 0) {
                        document.getElementById('plotAddress').value = data.features[0].place_name;
                    }
                })
                .catch(error => {
                    console.error('Geocoding error:', error);
                });
        }

        function enableDrawingMode(mode) {
            if (!lotDrawingManager) return;

            // Clear current drawing
            clearDrawing();

            switch (mode) {
                case 'polygon':
                    lotDrawingManager.changeMode('draw_polygon');
                    break;
                case 'marker':
                    lotDrawingManager.changeMode('draw_point');
                    break;
                default:
                    lotDrawingManager.changeMode('simple_select');
            }
        }

        function clearDrawing() {
            if (currentDrawing) {
                lotDrawingManager.remove(currentDrawing);
                currentDrawing = null;
            }
            // Clear all drawings
            lotDrawingManager.deleteAll();

            // Clear form fields
            document.getElementById('plotCoordinates').value = '';
            document.getElementById('plotLandArea').value = '';
        }

        function clearPlottingForm() {
            document.getElementById('lotPlottingForm').reset();
            clearDrawing();
            showNotification('Form cleared', 'info');
        }

        function parseCoordinates(coordString) {
            if (!coordString.trim()) return null;

            try {
                const coords = coordString.split(';').map(coord => {
                    const [lat, lng] = coord.trim().split(',').map(parseFloat);
                    return { lat, lng };
                });

                // Validate coordinates
                for (let coord of coords) {
                    if (isNaN(coord.lat) || isNaN(coord.lng) ||
                        coord.lat < -90 || coord.lat > 90 ||
                        coord.lng < -180 || coord.lng > 180) {
                        throw new Error('Invalid coordinate range');
                    }
                }

                return coords;
            } catch (error) {
                showNotification('Invalid coordinate format. Use: lat,lng;lat,lng;...', 'error');
                return null;
            }
        }

        function exportLotData() {
            // Get all property data
            fetch('<?= base_url('assessor/properties-for-mapping') ?>')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        exportToCSV(data.properties);
                    } else {
                        console.warn('Export failed - success is false:', data);
                        showNotification(data.message || 'Export failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Export error:', error);
                    showNotification('Export failed. Please check if the endpoint exists.', 'error');
                });
        }

        function exportToCSV(properties) {
            const headers = ['Title Number', 'Lot No', 'Block No', 'Property Type', 'Address', 'Land Area', 'Status', 'Owner', 'Coordinates'];
            const csvContent = [
                headers.join(','),
                ...properties.map(prop => [
                    `"${prop.title_number || ''}"`,
                    `"${prop.lot_no || ''}"`,
                    `"${prop.block_no || ''}"`,
                    `"${prop.property_type || ''}"`,
                    `"${prop.full_address || ''}"`,
                    `"${prop.land_area || ''}"`,
                    `"${prop.status || ''}"`,
                    `"${prop.owner_name || ''}"`,
                    `"${prop.coordinates || ''}"`
                ].join(','))
            ].join('\n');

            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `property_lots_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            showNotification('Data exported successfully', 'success');
        }

        // Enhanced form submission
        document.addEventListener('DOMContentLoaded', function () {
            const lotForm = document.getElementById('lotPlottingForm');
            if (lotForm) {
                lotForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitLotPlotting();
                });
            }
        });

        function submitLotPlotting() {
            const formData = {
                title_number: document.getElementById('plotTitleNumber').value,
                lot_number: document.getElementById('plotLotNumber').value,
                block_number: document.getElementById('plotBlockNumber').value,
                property_type: document.getElementById('plotPropertyType').value,
                coordinates: document.getElementById('plotCoordinates').value,
                land_area: document.getElementById('plotLandArea').value,
                address: document.getElementById('plotAddress').value
            };

            // Validation
            if (!formData.title_number || !formData.lot_number || !formData.block_number || !formData.property_type) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }

            // Validate coordinates if provided
            if (formData.coordinates && !parseCoordinates(formData.coordinates)) {
                return; // parseCoordinates will show error message
            }

            showLoading('Saving lot...');

            fetch('/assessor/save-lot-plotting', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showNotification('Lot saved successfully!', 'success');
                        clearPlottingForm();
                        // Refresh property list and map
                        loadLotProperties();
                    } else {
                        showNotification(data.message || 'Failed to save lot', 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showNotification('Failed to save lot', 'error');
                });
        }

        // Filter Functions
        function toggleFilters() {
            const filterPanel = document.getElementById('filterPanel');
            if (filterPanel.style.display === 'none') {
                filterPanel.style.display = 'block';
                showNotification('Filter panel opened', 'info');
            } else {
                filterPanel.style.display = 'none';
            }
        }

        function applyFilters() {
            const filters = {
                property_type: document.getElementById('filterPropertyType').value,
                status: document.getElementById('filterStatus').value,
                area_min: document.getElementById('filterAreaMin').value,
                area_max: document.getElementById('filterAreaMax').value
            };

            // Build query string
            const queryParams = new URLSearchParams();
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    queryParams.append(key, filters[key]);
                }
            });

            showLoading('Applying filters...');

            fetch(`/assessor/properties-for-mapping?${queryParams.toString()}`)
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        renderLotPropertiesTable(data.properties);
                        plotExistingLots(data.properties);
                        showNotification(`Found ${data.properties.length} properties`, 'success');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Filter error:', error);
                    showNotification('Filter failed', 'error');
                });
        }

        function clearFilters() {
            document.getElementById('filterPropertyType').value = '';
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterAreaMin').value = '';
            document.getElementById('filterAreaMax').value = '';
            document.getElementById('lotSearchInput').value = '';

            // Reload all properties
            loadLotProperties();
            showNotification('Filters cleared', 'info');
        }

        function openDocumentManager() {
            showNotification('Document Manager tool will be available soon', 'info');
        }

        function openAnalyticsDashboard() {
            showNotification('Analytics Dashboard tool will be available soon', 'info');
        }
    </script>

    <!-- Image lightbox for image documents -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <style>
        /* Grid View Enhancements */
        #assessmentGrid .card.hover-shadow {
            transition: all 0.3s ease;
            border: 1px solid #e6e8ec;
        }

        #assessmentGrid .card.hover-shadow:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12) !important;
            border-color: #3b82f6;
        }

        #assessmentGrid .property-image-display img {
            transition: transform 0.3s ease;
        }

        #assessmentGrid .card:hover .property-image-display img {
            transform: scale(1.05);
        }

        #assessmentGrid .carousel-control-prev,
        #assessmentGrid .carousel-control-next {
            width: 30px;
            height: 30px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        #assessmentGrid .card:hover .carousel-control-prev,
        #assessmentGrid .card:hover .carousel-control-next {
            opacity: 1;
        }

        #assessmentGrid .carousel-control-prev {
            left: 10px;
        }

        #assessmentGrid .carousel-control-next {
            right: 10px;
        }

        #assessmentGrid .image-counter {
            background: rgba(0, 0, 0, 0.7);
            border-radius: 12px;
            padding: 4px 8px;
        }

        #assessmentGrid .property-location,
        #assessmentGrid .property-owner,
        #assessmentGrid .property-details,
        #assessmentGrid .property-values {
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
            background: rgba(248, 250, 252, 0.5);
            border: 1px solid rgba(226, 232, 240, 0.5);
        }

        #assessmentGrid .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        #assessmentGrid .btn-outline-info:hover {
            background: #0ea5e9;
            border-color: #0ea5e9;
            transform: translateY(-1px);
        }

        #assessmentGrid .btn-primary:hover {
            background: #2563eb;
            border-color: #2563eb;
            transform: translateY(-1px);
        }

        /* Lot Plotter Styles */
        .legend-marker {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
        }

        .legend-marker.residential {
            background-color: #3b82f6;
        }

        .legend-marker.commercial {
            background-color: #10b981;
        }

        .legend-marker.agricultural {
            background-color: #06b6d4;
        }

        .legend-marker.industrial {
            background-color: #f59e0b;
        }

        .legend-marker.institutional {
            background-color: #6b7280;
        }

        .lot-info-window {
            padding: 10px;
            max-width: 300px;
        }

        .lot-info-window h6 {
            color: #1f2937;
            margin-bottom: 10px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 5px;
        }

        .lot-info-window p {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .lot-info-window strong {
            color: #374151;
        }

        #lotPlotterModal .modal-xl {
            max-width: 95%;
        }

        #mapboxMap {
            border: 2px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        #mapboxMap:empty::before {
            content: 'Loading Map...';
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #6c757d;
            font-style: italic;
        }

        .lot-marker {
            transition: all 0.3s ease;
        }

        .lot-marker:hover {
            transform: scale(1.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .lot-info-window {
            padding: 10px;
            max-width: 300px;
        }

        .lot-info-window h6 {
            color: #1f2937;
            margin-bottom: 10px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 5px;
        }

        .lot-info-window p {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .lot-info-window strong {
            color: #374151;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            color: #6b7280;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: #3b82f6;
            border-bottom-color: #3b82f6;
            background: none;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #374151;
        }
    </style>

    <!-- Bulk Status Update Modal -->
    <div class="modal fade" id="bulkStatusUpdateModal" tabindex="-1" aria-labelledby="bulkStatusUpdateModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkStatusUpdateModalLabel">
                        <i class="fas fa-edit me-2"></i>Bulk Status Update
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Selected Transactions:</strong> <span id="bulkStatusSelectedCount">0</span>
                        transaction(s)
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulkStatusSelect" class="form-label">New Status</label>
                                <select class="form-select" id="bulkStatusSelect" required>
                                    <option value="">Select new status</option>
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="approved">Approved</option>
                                    <option value="completed">Completed</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="on_hold">On Hold</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulkPrioritySelect" class="form-label">Priority (Optional)</label>
                                <select class="form-select" id="bulkPrioritySelect">
                                    <option value="">Keep current priority</option>
                                    <option value="low">Low</option>
                                    <option value="normal">Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bulkStatusRemarks" class="form-label">Remarks (Optional)</label>
                        <textarea class="form-control" id="bulkStatusRemarks" rows="3"
                            placeholder="Enter any additional notes or remarks for this status update"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Selected Transaction Details</label>
                        <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Owner</th>
                                        <th>Current Status</th>
                                        <th>Current Priority</th>
                                    </tr>
                                </thead>
                                <tbody id="bulkStatusTransactionList">
                                    <!-- Transaction details will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Note:</strong> This action will update the status and priority of all selected
                        transactions.
                        The change will be logged and cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="bulkStatusUpdateBtn"
                        onclick="executeBulkStatusUpdate()">
                        <i class="fas fa-save me-1"></i>Update Status
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Lot Plotter Modal -->
    <div class="modal fade" id="lotPlotterModal" tabindex="-1" aria-labelledby="lotPlotterModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lotPlotterModalLabel">
                        <i class="fas fa-map-marked-alt me-2 text-danger"></i>Lot Plotter - Property Mapping
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Toolbar -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="lotSearchInput"
                                    placeholder="Search properties by title, lot number, or address...">
                                <button class="btn btn-outline-primary" type="button" onclick="searchLots()">
                                    <i class="fas fa-search me-1"></i>Search
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleLotView('list')">
                                    <i class="fas fa-list me-1"></i>List View
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleLotView('map')">
                                    <i class="fas fa-map me-1"></i>Map View
                                </button>
                            </div>
                            <button class="btn btn-outline-info ms-2" onclick="toggleFilters()">
                                <i class="fas fa-filter me-1"></i>Filters
                            </button>
                            <button class="btn btn-success ms-2" onclick="exportLotData()">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>

                    <!-- Advanced Filters Panel -->
                    <div class="row mb-3" id="filterPanel" style="display: none;">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label">Property Type</label>
                                            <select class="form-select" id="filterPropertyType">
                                                <option value="">All Types</option>
                                                <option value="residential">Residential</option>
                                                <option value="commercial">Commercial</option>
                                                <option value="industrial">Industrial</option>
                                                <option value="agricultural">Agricultural</option>
                                                <option value="institutional">Institutional</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="filterStatus">
                                                <option value="">All Status</option>
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                                <option value="disputed">Disputed</option>
                                                <option value="under_review">Under Review</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Land Area Range (sqm)</label>
                                            <div class="row">
                                                <div class="col-6">
                                                    <input type="number" class="form-control" id="filterAreaMin"
                                                        placeholder="Min">
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" class="form-control" id="filterAreaMax"
                                                        placeholder="Max">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Actions</label>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-primary" onclick="applyFilters()">
                                                    <i class="fas fa-check me-1"></i>Apply
                                                </button>
                                                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                                    <i class="fas fa-times me-1"></i>Clear
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Tabs -->
                    <ul class="nav nav-tabs" id="lotPlotterTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="map-tab" data-bs-toggle="tab"
                                data-bs-target="#map-content" type="button" role="tab">
                                <i class="fas fa-map me-1"></i>Google Map
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="properties-tab" data-bs-toggle="tab"
                                data-bs-target="#properties-content" type="button" role="tab">
                                <i class="fas fa-list me-1"></i>Property List
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="plotting-tab" data-bs-toggle="tab"
                                data-bs-target="#plotting-content" type="button" role="tab">
                                <i class="fas fa-draw-polygon me-1"></i>Lot Plotting
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="lotPlotterTabContent">
                        <!-- Map Tab -->
                        <div class="tab-pane fade show active" id="map-content" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8">
                                    <div id="mapboxMap"
                                        style="height: 500px; width: 100%; border-radius: 8px; border: 1px solid #dee2e6;">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-info-circle me-1"></i>Map Legend</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker residential me-2"></div>
                                                <small>Residential</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker commercial me-2"></div>
                                                <small>Commercial</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker agricultural me-2"></div>
                                                <small>Agricultural</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker industrial me-2"></div>
                                                <small>Industrial</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="legend-marker institutional me-2"></div>
                                                <small>Institutional</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Properties Tab -->
                        <div class="tab-pane fade" id="properties-content" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Title Number</th>
                                            <th>Lot/Block</th>
                                            <th>Property Type</th>
                                            <th>Address</th>
                                            <th>Land Area</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lotPropertiesTable">
                                        <!-- Properties will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Plotting Tab -->
                        <div class="tab-pane fade" id="plotting-content" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-draw-polygon me-1"></i>Plot New Lot</h6>
                                        </div>
                                        <div class="card-body">
                                            <form id="lotPlottingForm">
                                                <div class="mb-3">
                                                    <label class="form-label">Title Number</label>
                                                    <input type="text" class="form-control" id="plotTitleNumber"
                                                        placeholder="Enter title number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Lot Number</label>
                                                    <input type="text" class="form-control" id="plotLotNumber"
                                                        placeholder="Enter lot number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Block Number</label>
                                                    <input type="text" class="form-control" id="plotBlockNumber"
                                                        placeholder="Enter block number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Property Type</label>
                                                    <select class="form-select" id="plotPropertyType">
                                                        <option value="">Select property type</option>
                                                        <option value="residential">Residential</option>
                                                        <option value="commercial">Commercial</option>
                                                        <option value="industrial">Industrial</option>
                                                        <option value="agricultural">Agricultural</option>
                                                        <option value="institutional">Institutional</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Boundary Coordinates</label>
                                                    <textarea class="form-control" id="plotCoordinates" rows="3"
                                                        placeholder="Enter coordinates (lat,lng format) or draw on map"></textarea>
                                                    <small class="form-text text-muted">Format:
                                                        lat1,lng1;lat2,lng2;lat3,lng3 or draw on map</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Land Area (sqm)</label>
                                                    <input type="number" class="form-control" id="plotLandArea"
                                                        placeholder="Enter land area" step="0.01">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Address</label>
                                                    <input type="text" class="form-control" id="plotAddress"
                                                        placeholder="Enter property address">
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button type="submit" class="btn btn-primary w-100">
                                                            <i class="fas fa-save me-1"></i>Save Lot
                                                        </button>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <button type="button" class="btn btn-outline-secondary w-100"
                                                            onclick="clearPlottingForm()">
                                                            <i class="fas fa-times me-1"></i>Clear Form
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-map me-1"></i>Drawing Instructions</h6>
                                        </div>
                                        <div class="card-body">
                                            <ol class="mb-0">
                                                <li><strong>Drawing Mode:</strong> Use polygon tool to draw lot
                                                    boundaries</li>
                                                <li><strong>Manual Input:</strong> Enter coordinates in lat,lng format
                                                    separated by semicolons</li>
                                                <li><strong>Geocoding:</strong> Enter address to auto-locate property
                                                </li>
                                                <li><strong>Validation:</strong> System validates coordinate format and
                                                    property data</li>
                                                <li><strong>Save:</strong> Click "Save Lot" to add to database</li>
                                            </ol>
                                            <div class="mt-3">
                                                <h6><small class="text-muted">Drawing Tools:</small></h6>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                        onclick="enableDrawingMode('polygon')">
                                                        <i class="fas fa-draw-polygon"></i> Polygon
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-success"
                                                        onclick="enableDrawingMode('marker')">
                                                        <i class="fas fa-map-marker-alt"></i> Marker
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-warning"
                                                        onclick="clearDrawing()">
                                                        <i class="fas fa-trash"></i> Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveLotPlotterSettings()">
                        <i class="fas fa-save me-1"></i>Save Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('public/asset/js/assessor.js') ?>"></script>

    <script>
        // Sorting and Bulk Actions Functions
        let currentSort = { field: null, direction: 'asc' };
        let selectedTransactions = new Set();

        // Sorting functionality
        function sortTable(field) {
            const tbody = document.getElementById('transactionsTableBody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            // Update sort direction
            if (currentSort.field === field) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.field = field;
                currentSort.direction = 'asc';
            }

            // Update sort indicators
            updateSortIndicators(field);

            // Sort rows
            rows.sort((a, b) => {
                const aValue = getCellValue(a, field);
                const bValue = getCellValue(b, field);

                let comparison = 0;
                if (aValue < bValue) comparison = -1;
                if (aValue > bValue) comparison = 1;

                return currentSort.direction === 'asc' ? comparison : -comparison;
            });

            // Re-append sorted rows
            rows.forEach(row => tbody.appendChild(row));
        }

        function getCellValue(row, field) {
            const cellIndex = getCellIndex(field);
            if (cellIndex === -1) return '';

            const cell = row.cells[cellIndex];
            if (!cell) return '';

            // Handle different cell content types
            if (field === 'created_at') {
                return new Date(cell.textContent || cell.innerText);
            }

            return (cell.textContent || cell.innerText).toLowerCase();
        }

        function getCellIndex(field) {
            const fieldMap = {
                'transaction_id': 1,
                'owner_name': 2,
                'transaction_type': 3,
                'sub_transaction': 4,
                'source': 5,
                'assigned_to_name': 6,
                'status': 7,
                'priority': 8,
                'created_at': 9
            };
            return fieldMap[field] || -1;
        }

        function updateSortIndicators(field) {
            // Remove all sort indicators
            document.querySelectorAll('.sortable i').forEach(icon => {
                icon.className = 'fas fa-sort ms-1';
            });

            // Add sort indicator to current field
            const currentHeader = document.querySelector(`[data-sort="${field}"] i`);
            if (currentHeader) {
                currentHeader.className = currentSort.direction === 'asc'
                    ? 'fas fa-sort-up ms-1'
                    : 'fas fa-sort-down ms-1';
            }
        }

        // Checkbox and bulk actions functionality
        function toggleSelectAll() {
            const selectAllCheckbox = document.getElementById('selectAllTransactions');
            const transactionCheckboxes = document.querySelectorAll('.transaction-checkbox');

            transactionCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
                if (checkbox.checked) {
                    selectedTransactions.add(checkbox.value);
                } else {
                    selectedTransactions.delete(checkbox.value);
                }
            });

            updateBulkActions();
        }

        function updateBulkActions() {
            const checkboxes = document.querySelectorAll('.transaction-checkbox:checked');
            const bulkToolbar = document.getElementById('bulkActionsToolbar');
            const selectedCount = document.getElementById('selectedCount');
            const individualDeleteBtns = document.querySelectorAll('.individual-delete-btn');

            selectedTransactions.clear();
            checkboxes.forEach(checkbox => {
                selectedTransactions.add(checkbox.value);
            });

            const hasSelection = selectedTransactions.size > 0;

            // Show/hide bulk toolbar
            bulkToolbar.style.display = hasSelection ? 'block' : 'none';

            // Update selected count
            selectedCount.textContent = selectedTransactions.size;

            // Hide/show individual delete buttons
            individualDeleteBtns.forEach(btn => {
                btn.style.display = hasSelection ? 'none' : 'inline-block';
            });

            // Update select all checkbox
            const selectAllCheckbox = document.getElementById('selectAllTransactions');
            const allCheckboxes = document.querySelectorAll('.transaction-checkbox');
            selectAllCheckbox.checked = allCheckboxes.length > 0 &&
                allCheckboxes.length === checkboxes.length;
            selectAllCheckbox.indeterminate = checkboxes.length > 0 &&
                checkboxes.length < allCheckboxes.length;
        }

        function clearSelection() {
            const selectAllCheckbox = document.getElementById('selectAllTransactions');
            const transactionCheckboxes = document.querySelectorAll('.transaction-checkbox');

            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;

            transactionCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });

            selectedTransactions.clear();
            updateBulkActions();
        }

        function bulkDeleteTransactions() {
            if (selectedTransactions.size === 0) {
                showAlert('No transactions selected', 'warning');
                return;
            }

            if (!confirm(`Are you sure you want to delete ${selectedTransactions.size} selected transaction(s)? This action cannot be undone.`)) {
                return;
            }

            showLoading(`Deleting ${selectedTransactions.size} transactions...`, 'Please wait while we process your request.');

            // Convert Set to Array for API call
            const transactionIds = Array.from(selectedTransactions);

            // Delete transactions one by one (or implement bulk delete API)
            Promise.all(transactionIds.map(id =>
                fetch(`<?= base_url('assessor/delete-transaction') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ transaction_id: id })
                }).then(response => response.json())
            )).then(results => {
                hideLoading();

                const successCount = results.filter(r => r.success).length;
                const failCount = results.length - successCount;

                if (failCount === 0) {
                    showAlert(`Successfully deleted ${successCount} transaction(s)!`, 'success');
                } else {
                    showAlert(`Deleted ${successCount} transaction(s), ${failCount} failed`, 'warning');
                }

                // Clear selection and refresh
                clearSelection();
                loadTransactions();
            }).catch(error => {
                hideLoading();
                console.error('Error in bulk delete:', error);
                showAlert('An error occurred during bulk delete', 'error');
            });
        }

        function bulkUpdateStatus() {
            if (selectedTransactions.size === 0) {
                showAlert('No transactions selected', 'warning');
                return;
            }

            // Populate modal with selected transaction details
            populateBulkStatusModal();

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('bulkStatusUpdateModal'));
            modal.show();
        }

        function populateBulkStatusModal() {
            const selectedCount = document.getElementById('bulkStatusSelectedCount');
            const transactionList = document.getElementById('bulkStatusTransactionList');

            // Update selected count
            selectedCount.textContent = selectedTransactions.size;

            // Clear existing list
            transactionList.innerHTML = '';

            // Get current transactions data
            if (window.currentTransactions) {
                const selectedTransactionsData = window.currentTransactions.filter(t =>
                    selectedTransactions.has(t.id.toString())
                );

                // Populate transaction list
                selectedTransactionsData.forEach(transaction => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${transaction.transaction_id || '-'}</td>
                        <td>${transaction.owner_name || '-'}</td>
                        <td><span class="badge bg-${getStatusColor(transaction.status)}">${transaction.status || '-'}</span></td>
                        <td><span class="badge bg-${getPriorityColor(transaction.priority)}">${transaction.priority || '-'}</span></td>
                    `;
                    transactionList.appendChild(row);
                });
            }

            // Reset form fields
            document.getElementById('bulkStatusSelect').value = '';
            document.getElementById('bulkPrioritySelect').value = '';
            document.getElementById('bulkStatusRemarks').value = '';
        }

        function bulkExportTransactions() {
            if (selectedTransactions.size === 0) {
                showAlert('No transactions selected', 'warning');
                return;
            }

            // TODO: Implement bulk export functionality
            showAlert('Bulk export functionality will be implemented here', 'info');
        }

        function executeBulkStatusUpdate() {
            const newStatus = document.getElementById('bulkStatusSelect').value;
            const newPriority = document.getElementById('bulkPrioritySelect').value;
            const remarks = document.getElementById('bulkStatusRemarks').value;

            if (!newStatus) {
                showAlert('Please select a new status', 'warning');
                return;
            }

            if (!confirm(`Are you sure you want to update the status of ${selectedTransactions.size} selected transaction(s)?`)) {
                return;
            }

            // Show loading state
            const updateBtn = document.getElementById('bulkStatusUpdateBtn');
            const originalText = updateBtn.innerHTML;
            updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...';
            updateBtn.disabled = true;

            // Prepare update data
            const updateData = {
                transaction_ids: Array.from(selectedTransactions),
                new_status: newStatus,
                new_priority: newPriority || null,
                remarks: remarks || null
            };

            // Make API call to update status
            fetch(`<?= base_url('assessor/bulk-update-status') ?>`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(updateData)
            })
                .then(response => response.json())
                .then(data => {
                    // Reset button
                    updateBtn.innerHTML = originalText;
                    updateBtn.disabled = false;

                    if (data.success) {
                        showAlert(`Successfully updated ${data.updated_count || selectedTransactions.size} transaction(s)!`, 'success');

                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('bulkStatusUpdateModal'));
                        modal.hide();

                        // Clear selection and refresh
                        clearSelection();
                        loadTransactions();
                    } else {
                        showAlert(data.message || 'Failed to update transactions', 'error');
                    }
                })
                .catch(error => {
                    // Reset button
                    updateBtn.innerHTML = originalText;
                    updateBtn.disabled = false;

                    console.error('Error updating transactions:', error);
                    showAlert('An error occurred while updating transactions', 'error');
                });
        }

        // Add event listeners for checkboxes
        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('transaction-checkbox')) {
                updateBulkActions();
            }
        });
    </script>
</body>

</html>