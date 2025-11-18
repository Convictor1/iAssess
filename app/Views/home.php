<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="iAssess - Modern Property Assessment System for Muntinlupa City">
    <meta name="author" content="iAssess Development Team">

    <title>iAssess - Property Assessment System</title>

    <!-- Custom fonts for this template-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"
        type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template-->

    <style>
        :root {
            --brand-primary: #8B0000;
            /* Maroon like owner theme */
            --brand-red: #6b0f0f;
            /* Darker maroon */
            --brand-yellow: #ffd700;
            /* Gold accent */
            --brand-success: #1cc88a;
            --brand-info: #36b9cc;
            --brand-warning: #f6c23e;
            --brand-danger: #dc3545;
            --brand-light: #f8f9fc;
            --brand-dark: #5a0d0d;
            /* Dark maroon */
        }

        /* Global Styles */
        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--brand-light);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-red) 100%);
        }

        /* Brand Colors */
        .bg-brand-primary {
            background-color: var(--brand-primary) !important;
        }

        .bg-brand-red {
            background-color: var(--brand-red) !important;
        }

        .bg-brand-yellow {
            background-color: var(--brand-yellow) !important;
        }

        .text-brand-primary {
            color: var(--brand-primary) !important;
        }

        .text-brand-red {
            color: var(--brand-red) !important;
        }

        .btn-brand-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: white;
        }

        .btn-brand-primary:hover {
            background-color: #6b0f0f;
            border-color: #6b0f0f;
            color: white;
        }

        .btn-brand-red {
            background-color: var(--brand-red);
            border-color: var(--brand-red);
            color: white;
        }

        .btn-brand-red:hover {
            background-color: #5a0d0d;
            border-color: #5a0d0d;
            color: white;
        }

        .btn-outline-primary {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: white;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 3px solid var(--brand-primary);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--brand-primary) !important;
        }

        .navbar-nav .nav-link {
            font-weight: 600;
            color: var(--brand-dark) !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.35rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: var(--brand-primary);
            color: white !important;
        }

        /* Hero Section */
        .hero-banner {
            background: linear-gradient(rgba(78, 115, 223, 0.7), rgba(231, 74, 59, 0.7)),
                url('<?= base_url('public/asset/img/cityhall.jpg') ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 8rem 0 6rem 0;
            margin-top: 76px;
            position: relative;
            overflow: hidden;
            color: white;
            text-align: center;
        }


        .hero-overlay {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.25);
        }

        .card-header {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-red));
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Buttons */
        .btn {
            border-radius: 0.35rem;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.75rem 1.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            height: 56px;
            /* Match form-control-lg height */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-control-lg {
            height: 56px;
            /* Ensure consistent height */
            font-size: 1.1rem;
            padding: 0.75rem 1rem;
        }

        /* Search Section */
        .search-section {
            background: white;
            border-radius: 15px;
            padding: 3rem;
            margin: -3rem auto 4rem auto;
            max-width: 800px;
            position: relative;
            z-index: 10;
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.15);
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(58, 59, 69, 0.1);
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.15);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem auto;
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-red));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        /* Features Section */
        .features-section {
            background: var(--brand-light);
            padding: 4rem 0;
            margin: 4rem 0;
        }

        .feature-item {
            text-align: center;
            margin-bottom: 2rem;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem auto;
            background: var(--brand-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        /* Footer */
        .footer {
            background: var(--brand-dark);
            color: white;
            padding: 3rem 0 2rem 0;
            margin-top: 4rem;
        }

        /*
         * All modal-related CSS has been removed from this file.
         * If any modal styles are needed elsewhere, move them to public/assets/css/modal-wizard.css.
         */
        /* Transaction Option Cards */
        .transaction-option {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent !important;
        }

        .transaction-option:hover {
            border-color: var(--brand-primary) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
        }

        .transaction-option.border-primary {
            border-color: var(--brand-primary) !important;
        }

        .transaction-option.bg-primary {
            background-color: var(--brand-primary) !important;
        }

        .transaction-option.bg-primary .form-check-label {
            color: white !important;
        }

        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Step Indicator Styles */
        .step-indicator-container {
            padding: 1rem 0;
        }

        .step-indicator {
            display: flex;
            flex-direction: column;
            align-items: center;
            opacity: 0.5;
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            opacity: 1;
        }

        .step-indicator.completed {
            opacity: 1;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e3e6f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .step-indicator.active .step-number {
            background-color: var(--brand-primary);
            color: white;
        }

        .step-indicator.completed .step-number {
            background-color: var(--brand-success);
            color: white;
        }

        .step-title {
            font-size: 0.875rem;
            font-weight: 600;
            text-align: center;
        }

        .step-connector {
            width: 60px;
            height: 2px;
            background-color: #e3e6f0;
            margin: 0 1rem;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .step-connector.completed {
            background-color: var(--brand-success);
        }

        /* Transaction Main Option Cards */
        .transaction-main-option {
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .transaction-main-option:hover {
            border-color: var(--brand-primary);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(78, 115, 223, 0.2);
        }

        .transaction-main-option.selected {
            border-color: var(--brand-primary);
            background: linear-gradient(135deg, #f8f9fc 0%, #e3e9ff 100%);
            box-shadow: 0 8px 25px rgba(78, 115, 223, 0.3);
        }

        .transaction-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-red));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        /* Search Section Tabs */
        .nav-tabs .nav-link {
            border: none;
            background: transparent;
            color: var(--brand-dark);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            border: none;
            background: rgba(78, 115, 223, 0.1);
            color: var(--brand-primary);
        }

        .nav-tabs .nav-link.active {
            background: var(--brand-primary);
            color: white;
            border: none;
        }

        /* Application Status Card */
        #applicationStatus .card {
            border: 1px solid var(--brand-primary);
        }

        .progress {
            height: 8px;
            border-radius: 4px;
        }

        .progress-bar {
            border-radius: 4px;
            transition: width 0.6s ease;
        }

        /* Status badges */
        .badge {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }

        .transaction-detail-option:hover {
            border-color: var(--brand-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(78, 115, 223, 0.2);
        }

        .transaction-detail-option.selected {
            border-color: var(--brand-primary);
            background-color: #f8f9fc;
            box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
        }

        .transaction-detail-icon {
            width: 40px;
            height: 40px;
            background: var(--brand-primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
        }

        /* Assessment Transaction Options */
        .transaction-detail-option {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            border-radius: 0.35rem;
            padding: 1rem;
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .transaction-detail-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.25);
        }

        .transaction-detail-option.selected {
            border-color: var(--brand-primary);
            background-color: rgba(78, 115, 223, 0.1);
        }

        .transaction-detail-icon {
            font-size: 1.5rem;
            color: var(--brand-primary);
            min-width: 2.5rem;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .search-section {
                margin: -2rem 1rem 3rem 1rem;
                padding: 2rem;
            }
        }

        /* Custom Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .animate-delay-1 {
            animation-delay: 0.1s;
        }

        .animate-delay-2 {
            animation-delay: 0.2s;
        }

        .animate-delay-3 {
            animation-delay: 0.3s;
        }

        /* Star Rating Styles */
        .star-rating {
            padding: 1rem 0;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .star {
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #dee2e6;
        }

        .star:hover {
            transform: scale(1.1);
            color: #ffc107;
        }

        .star.text-warning {
            color: #ffc107 !important;
        }

        .star.text-muted {
            color: #dee2e6 !important;
        }

        /* Feedback Modal Specific Styles */
        .success-icon {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .feedback-section {
            border-top: 1px solid #dee2e6;
            padding-top: 1.5rem;
        }

        /* Review Modal Styles */
        .review-section {
            margin-bottom: 1.5rem;
        }

        .review-section h6 {
            border-bottom: 2px solid var(--brand-primary);
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        /* Enhanced Modal Gradient Headers */
        .bg-gradient-success {
            background: linear-gradient(135deg, var(--brand-success) 0%, #17a673 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, var(--brand-info) 0%, #2c9faf 100%);
        }

        /* Modal Animation */
        .modal.fade .modal-dialog {
            transform: scale(0.8);
            transition: transform 0.3s ease-out;
        }

        .modal.show .modal-dialog {
            transform: scale(1);
        }

        /* Mobile Responsiveness for New Modals */
        @media (max-width: 768px) {
            .star {
                font-size: 1.5rem;
            }

            .stars {
                gap: 0.25rem;
            }

            .review-section h6 {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body> <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                <i class="fas fa-home me-2"></i>iAssess
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('/') ?>">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">
                            <i class="fas fa-cogs me-1"></i>Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">
                            <i class="fas fa-envelope me-1"></i>Contact
                        </a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('auth/login') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                    <button class="btn btn-brand-primary" data-bs-toggle="modal" data-bs-target="#privacyModal">
                        <i class="fas fa-file-alt me-1"></i>Start Application
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-banner">
        <div class="hero-overlay">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="hero-title animate-fade-in-up">Welcome to iAssess</h1>
                        <p class="hero-subtitle animate-fade-in-up animate-delay-1">
                            Modern Property Assessment System for Iriga City
                        </p>
                        <p class="mb-4 animate-fade-in-up animate-delay-2">
                            Streamlined, efficient, and transparent property assessment services
                            designed to serve citizens better with digital convenience.
                        </p>
                        <div class="animate-fade-in-up animate-delay-3 d-flex flex-wrap justify-content-center gap-3">
                            <button class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#privacyModal">
                                <i class="fas fa-play me-2"></i>Get Started
                            </button>
                            <button class="btn btn-outline-light btn-lg"
                                onclick="document.getElementById('services').scrollIntoView({behavior: 'smooth'})">
                                <i class="fas fa-info-circle me-2"></i>Learn More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- Search Section -->
    <div class="container">
        <div class="search-section animate-fade-in-up">
            <!-- Track Application Section -->
            <div class="track-application-section">
                <div class="text-center mb-4">
                    <h3 class="text-brand-primary mb-2">Track Your Application</h3>
                    <p class="text-muted">Enter your transaction number to check your application status. Status updates
                        will be sent to the email address used during application submission.</p>
                </div>
                <form class="row g-3 justify-content-center align-items-end" id="trackApplicationForm">
                    <div class="col-md-7"> <input type="text" class="form-control form-control-lg"
                            id="transactionNumber" name="transactionNumber"
                            placeholder="Enter Transaction Number (e.g., IRI202506221234)" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-brand-primary btn-lg w-100">
                            <i class="fas fa-search me-1"></i>Track & Notify
                        </button>
                    </div>
                </form>

                <!-- Loading indicator -->
                <div id="trackingLoader" class="text-center mt-4" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2">Tracking your application...</p>
                </div>

                <!-- Application Status Results -->
                <div id="applicationStatus" class="mt-4" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Application Status</h5>
                        </div>
                        <div class="card-body" id="statusContent">
                            <!-- Status content will be populated here -->
                        </div>
                    </div>
                </div>

                <!-- Email notification success message -->
                <div id="emailNotificationAlert" class="alert alert-success mt-3" style="display: none;" role="alert">
                    <i class="fas fa-envelope-check me-2"></i>
                    Status update has been sent to your email address!
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <section id="services" class="container">
        <div class="text-center mb-5">
            <h2 class="text-brand-primary mb-3">Our Services</h2>
            <p class="text-muted fs-5">Comprehensive property assessment services at your fingertips</p>
        </div>

        <div class="services-grid">
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <h4 class="text-brand-primary mb-3">Property Assessment</h4>
                <p class="text-muted mb-4">
                    Request new property assessments or reassessments for accurate market valuation and tax computation.
                </p>
                <button class="btn btn-brand-primary" data-bs-toggle="modal" data-bs-target="#privacyModal"
                    data-transaction="assessment">
                    Apply Now
                </button>
            </div>

            <div class="service-card animate-fade-in-up animate-delay-1">
                <div class="service-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h4 class="text-brand-primary mb-3">Certifications</h4>
                <p class="text-muted mb-4">
                    Obtain certified true copies of tax declarations, property certifications, and other official
                    documents.
                </p>
                <button class="btn btn-brand-primary" data-bs-toggle="modal" data-bs-target="#privacyModal"
                    data-transaction="certifications">
                    Apply Now
                </button>
            </div>

            <div class="service-card animate-fade-in-up animate-delay-2">
                <div class="service-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h4 class="text-brand-primary mb-3">Property Verification</h4>
                <p class="text-muted mb-4">
                    Verify property ownership, get certificates of no property, or conduct property searches.
                </p>
                <button class="btn btn-brand-primary" data-bs-toggle="modal" data-bs-target="#privacyModal"
                    data-transaction="no_property">
                    Apply Now
                </button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-brand-primary mb-3">Why Choose iAssess?</h2>
                <p class="text-muted fs-5">Experience the benefits of our modern digital platform</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-item animate-fade-in-up">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5 class="text-brand-primary mb-2">24/7 Availability</h5>
                        <p class="text-muted">Submit applications anytime, anywhere. No need to visit during office
                            hours.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-item animate-fade-in-up animate-delay-1">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5 class="text-brand-primary mb-2">Secure & Private</h5>
                        <p class="text-muted">Your data is protected with industry-standard security measures.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-item animate-fade-in-up animate-delay-2">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h5 class="text-brand-primary mb-2">Mobile Friendly</h5>
                        <p class="text-muted">Access our services from any device - desktop, tablet, or smartphone.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-item animate-fade-in-up animate-delay-3">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="text-brand-primary mb-2">Track Progress</h5>
                        <p class="text-muted">Monitor your application status in real-time with our tracking system.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="container mb-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <h2 class="text-brand-primary mb-3">About iAssess</h2>
                <p class="text-muted mb-4">
                    iAssess is the official property assessment system of Iriga City, Camarines Sur. Our platform is
                    designed to make property assessment services more accessible, transparent, and efficient for all
                    Irigueños.
                </p>
                <p class="text-muted mb-4">
                    With iAssess, you can easily track your application status, request certifications, and verify
                    property information online—no need to visit the City Hall for basic transactions. We are committed
                    to providing fast, reliable, and secure digital services for the community.
                </p>
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h3 text-brand-primary fw-bold">Serving Irigueños</div>
                            <div class="text-muted">Modern, digital, and citizen-focused</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h3 text-brand-primary fw-bold">100% Online</div>
                            <div class="text-muted">Accessible anytime, anywhere</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Office Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-map-marker-alt text-brand-primary me-2"></i>
                            <strong>Address:</strong><br>
                            City Assessor's Office<br>
                            Iriga City Hall<br>
                            Sta. Cruz Sur, Iriga City<br>
                            Camarines Sur, Philippines
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-clock text-brand-primary me-2"></i>
                            <strong>Office Hours:</strong><br>
                            Monday - Friday: 8:00 AM - 4:00 PM<br>
                            Saturday, Sunday & Holidays: Closed
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-phone text-brand-primary me-2"></i>
                            <strong>Contact:</strong><br>
                            Phone: (054) 299-1234<br>
                            Email: assessor@irigacity.gov.ph
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="bg-light py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-brand-primary mb-3">Get in Touch</h2>
                <p class="text-muted fs-5">Have questions? We're here to help!</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body p-4">
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="contactName" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="contactName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="contactEmail" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactSubject" class="form-label">Subject</label>
                                        <input type="text" class="form-control" id="contactSubject" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactMessage" class="form-label">Message</label>
                                        <textarea class="form-control" id="contactMessage" rows="5" required></textarea>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-brand-primary btn-lg">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message
                                        </button>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Privacy Policy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyModalLabel">Privacy Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-brand-primary">Introduction</h6>
                    <p class="text-muted">
                        This Privacy Policy outlines the types of personal information that is received and collected by
                        iAssess and how it is used.
                    </p>

                    <h6 class="text-brand-primary">Information We Collect</h6>
                    <p class="text-muted">
                        We collect personal information that you voluntarily provide to us when registering on the
                        iAssess platform, submitting forms, or contacting us. This information may include your name,
                        email address, phone number, and other relevant details.
                    </p>

                    <h6 class="text-brand-primary">How We Use Your Information</h6>
                    <p class="text-muted">
                        The personal information we collect may be used for the following purposes:
                    </p>
                    <ul class="text-muted">
                        <li>To provide and maintain our services</li>
                        <li>To process and manage your applications</li>
                        <li>To communicate with you, including sending updates and notifications</li>
                        <li>To improve our services and user experience</li>
                        <li>To comply with legal obligations and protect our rights</li>
                    </ul>

                    <h6 class="text-brand-primary">Data Security</h6>
                    <p class="text-muted">
                        We implement industry-standard security measures to protect the personal information we collect
                        from unauthorized access, disclosure, alteration, and destruction. However, no method of
                        transmission over the internet or electronic storage is 100% secure, and we cannot guarantee its
                        absolute security.
                    </p>

                    <h6 class="text-brand-primary">Your Rights</h6>
                    <p class="text-muted">
                        You have the right to access, correct, or delete your personal information held by us. You may
                        also object to or restrict the processing of your data, and withdraw your consent at any time
                        where we rely on your consent to process your information.
                    </p>

                    <h6 class="text-brand-primary">Changes to This Privacy Policy</h6>
                    <p class="text-muted">
                        We may update our Privacy Policy from time to time. Any changes will be posted on this page with
                        an updated effective date. We encourage you to review this Privacy Policy periodically for any
                        changes.
                    </p>

                    <h6 class="text-brand-primary">Contact Us</h6>
                    <p class="text-muted">
                        If you have any questions or concerns about this Privacy Policy or our data practices, please
                        contact us at:
                    </p>
                    <p class="text-muted">
                        <i class="fas fa-envelope me-2"></i> assessor@irigacity.gov.ph
                    </p>

                    <hr class="my-4">

                    <!-- Data Consent Disclosure Section -->
                    <div class="mb-4">
                        <h5 class="fw-bold">DISCLOSURE</h5>
                        <p>We will treat your personal information with utmost confidentiality and shall not be
                            disclosed to nor shared with any unauthorized person, unless necessary for any other basis
                            for lawful processing of information under the Data Privacy Act of 2012 and in adherence to
                            the general data principles of transparency, legitimate purpose and proportionality.</p>
                        <p>As our data subject, we assure you that we will exert all reasonable efforts to ensure that
                            the data collected and processed is complete, accurate and up to date. You have the right to
                            access and to ask for a copy of your personal information, as well as to ask for its
                            correction, erasure or blocking, and to file a complaint, if necessary.</p>
                        <p>Exercise of any of the following data subject rights may be coursed through our Data
                            Protection Officer through <b>dpo@irigacity.gov.ph</b>.</p>
                        <div class="border rounded p-3 mb-3 bg-light">
                            <em>"I hereby give consent on using my personal information for purposes related to my
                                transaction."</em>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="consentCheckbox">
                                <label class="form-check-label fw-bold" for="consentCheckbox">
                                    Yes, I give my consent.
                                </label>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                            <a href="<?= base_url('application') ?>" class="btn btn-brand-primary"
                                id="consentContinueBtn" style="display: none; text-decoration: none;">Continue</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <!-- Custom scripts for this template-->
    <script>
        $(document).ready(function () { // Track Application Form Submission
            $('#trackApplicationForm').on('submit', function (e) {
                e.preventDefault();
                const transactionNumber = $('#transactionNumber').val();

                if (transactionNumber) {
                    // Show loading indicator
                    $('#trackingLoader').show();
                    $('#applicationStatus').hide();
                    $('#emailNotificationAlert').hide();

                    // Perform AJAX request to fetch application status and send email
                    $.ajax({
                        url: '<?= base_url('home/track') ?>',
                        method: 'POST',
                        data: {
                            transactionNumber: transactionNumber,
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                        },
                        dataType: 'json',
                        success: function (response) {
                            $('#trackingLoader').hide();

                            if (response.success) {
                                // Update the application status content
                                $('#statusContent').html(response.statusHtml);
                                $('#applicationStatus').show();

                                // Show email notification success message
                                if (response.emailSent) {
                                    $('#emailNotificationAlert').show();
                                }
                            } else {
                                alert(response.message || 'Application not found or invalid transaction number.');
                            }
                        },
                        error: function (xhr, status, error) {
                            $('#trackingLoader').hide();

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                alert(xhr.responseJSON.message);
                            } else {
                                alert('Error tracking application. Please try again later.');
                            }
                        }
                    });
                } else {
                    alert('Please enter a transaction number.');
                }
            }); // Enable Continue button only if consent is checked
            $('#consentCheckbox').on('change', function () {
                if (this.checked) {
                    $('#consentContinueBtn').show().removeClass('disabled');
                } else {
                    $('#consentContinueBtn').hide().addClass('disabled');
                }
            });

            // Simple validation for the continue link
            $('#consentContinueBtn').on('click', function (e) {
                if (!$('#consentCheckbox').is(':checked')) {
                    e.preventDefault();
                    alert('Please give your consent first.');
                    return false;
                }
                // If consent is checked, let the link work normally
                return true;
            });

        });
    </script>
</body>

</html>