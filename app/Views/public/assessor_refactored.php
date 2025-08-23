<?php
/**
 * Assessor Dashboard - Refactored Version
 * This file uses modular components for better organization
 */

// Get assessor data from controller
$assessor_id = $assessor_id ?? null;
$stats = $stats ?? [
    'total_transactions' => 0,
    'pending_assessments' => 0,
    'completed_assessments' => 0,
    'total_properties' => 0
];
$recentAssessments = $recentAssessments ?? [];
$documentsToVerify = $documentsToVerify ?? [];
$upcomingDeadlines = $upcomingDeadlines ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessor Dashboard - iAssess</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/assessor/assessor.css') ?>">
    <!-- Dashboard Components CSS -->
    <link rel="stylesheet" href="<?= base_url('app/Views/includes_2/dashboard.css') ?>">

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=drawing,geometry,places"></script>
    <!-- Marker Clustering -->
    <script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>

    <style>
        /* Additional custom styles */
        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .nav-link.active {
            background-color: #3b82f6 !important;
            color: white !important;
        }

        /* Loading overlay */
        #loadingOverlay {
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

        #loadingOverlay.show {
            display: flex;
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div id="loadingOverlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-text">Loading...</div>
        </div>
    </div>

    <!-- Header -->
    <header class="assessor-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>Assessor Dashboard
                    </h1>
                </div>
                <div class="col-md-6 text-end">
                    <div class="user-info">
                        <span class="me-3">Welcome, Assessor</span>
                        <button class="btn btn-outline-light btn-sm" onclick="logout()">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="assessor-container">
        <!-- Sidebar -->
        <aside class="assessor-sidebar">
            <nav class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showSection('dashboard-section')">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('assessments-section')">
                            <i class="fas fa-clipboard-list me-2"></i>Property Assessments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('transactions-section')">
                            <i class="fas fa-exchange-alt me-2"></i>Transactions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('tools-section')">
                            <i class="fas fa-tools me-2"></i>Assessor Tools
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('appointments-section')">
                            <i class="fas fa-calendar-check me-2"></i>Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('documents-section')">
                            <i class="fas fa-file-alt me-2"></i>Documents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('reports-section')">
                            <i class="fas fa-chart-bar me-2"></i>Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('settings-section')">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('help-section')">
                            <i class="fas fa-question-circle me-2"></i>Help
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="assessor-main">
            <div class="container-fluid">
                <!-- Include Dashboard Component -->
                <?php include 'app/Views/includes_2/dashboard.php'; ?>

                <!-- Include Assessments Component -->
                <?php include 'app/Views/includes_2/assessments.php'; ?>

                <!-- Include Tools Component -->
                <?php include 'app/Views/includes_2/tools.php'; ?>

                <!-- Include Modals Component -->
                <?php include 'app/Views/includes_2/modals.php'; ?>

                <!-- Include Transactions Component -->
                <?php include 'app/Views/includes_2/transactions.php'; ?>

                <!-- Include Appointments Component -->
                <?php include 'app/Views/includes_2/appointments.php'; ?>

                <!-- Include Documents Component -->
                <?php include 'app/Views/includes_2/documents.php'; ?>

                <!-- Include Reports Component -->
                <?php include 'app/Views/includes_2/reports.php'; ?>

                <!-- Include Settings Component -->
                <?php include 'app/Views/includes_2/settings.php'; ?>

                <!-- Include Help Component -->
                <?php include 'app/Views/includes_2/help.php'; ?>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Dashboard Components JavaScript -->
    <script src="<?= base_url('app/Views/includes_2/dashboard.js') ?>"></script>

    <!-- Main Assessor JavaScript -->
    <script>
        // Main navigation function
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });

            // Remove active class from all nav links
            document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
                link.classList.remove('active');
            });

            // Show selected section
            const selectedSection = document.getElementById(sectionId);
            if (selectedSection) {
                selectedSection.classList.add('active');
            }

            // Add active class to corresponding nav link
            const navLink = document.querySelector(`[onclick="showSection('${sectionId}')"]`);
            if (navLink) {
                navLink.classList.add('active');
            }
        }

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '/auth/logout';
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function () {
            // Show dashboard by default
            showSection('dashboard-section');

            // Initialize any additional functionality
            console.log('Assessor dashboard initialized');
        });

        // Placeholder functions for tools
        function openQuickAssessment() {
            alert('Quick Assessment tool will be implemented soon');
        }

        function openPropertySearch() {
            alert('Property Search tool will be implemented soon');
        }

        function openReportGenerator() {
            alert('Report Generator tool will be implemented soon');
        }

        function openDataExport() {
            alert('Data Export tool will be implemented soon');
        }

        function openBatchAssessment() {
            alert('Batch Assessment tool will be implemented soon');
        }

        function openAssessmentHistory() {
            alert('Assessment History tool will be implemented soon');
        }

        function openAssessmentSettings() {
            alert('Assessment Settings tool will be implemented soon');
        }

        function openDocumentManager() {
            alert('Document Manager tool will be implemented soon');
        }

        function openAnalyticsDashboard() {
            alert('Analytics Dashboard tool will be implemented soon');
        }

        function refreshTools() {
            showNotification('Tools refreshed', 'info');
        }
    </script>
</body>

</html>