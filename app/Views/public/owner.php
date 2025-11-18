<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="X-CSRF-TOKEN">
    <title>iAssess - Property Owner Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Import all modular CSS files directly -->
    <link rel="stylesheet" href="<?= base_url('public/asset/css/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/transactions.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/appointments.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner/documents.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/modal-assessor.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/notifications.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/transaction-modal.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/theme-maroon.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/chat-sidebar.css') ?>">

    <script src="<?= base_url('public/asset/js/no-console.js') ?>?v=<?= time() ?>"></script>

</head>

<body class="owner-page" data-user-id="<?= session()->get('user_id') ?? 0 ?>">

    <script>
        // Inject explicit app base for client-side API URL construction
        try {
            window.__APP_BASE__ = '<?= rtrim(base_url(), "/") ?>';
        } catch (e) { }

        // Google Maps API Key and Mapbox token
        window.GOOGLE_MAPS_API_KEY = '<?= htmlspecialchars(env('GOOGLE_MAPS_API_KEY', ''), ENT_QUOTES, 'UTF-8') ?>';
        window.MAPBOX_TOKEN = '<?= htmlspecialchars(env('MAPBOX_ACCESS_TOKEN', ''), ENT_QUOTES, 'UTF-8') ?>';

        // Current user ID for map plotter
        window.currentUserId = <?= isset($user['user_id']) ? (int) $user['user_id'] : (int) (session()->get('user_id') ?? 0) ?>;
        window.userSession = { user_id: window.currentUserId };

        // Silence console logs in production unless DEBUG_LOG is explicitly enabled
        if (!window.DEBUG_LOG) {
            try {
                const noop = function () { };
                console.log = noop;
                console.info = noop;
                console.debug = noop;
                console.table = noop;
                console.trace = noop;
            } catch (e) { }
        }

        // Removed unsafe console log of user data
    </script>


    <!-- Profile Dropdown Styles -->
    <style>
        /* Profile Dropdown Styles */
        .profile-dropdown {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
        }

        .user-profile:hover {
            background: var(--bg-tertiary);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px var(--shadow-hover);
        }

        .user-avatar {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8e1616, #6b0f0f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
            overflow: hidden;
        }

        .user-avatar .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .user-avatar.active-ring {
            border: 2px solid #10b981;
        }

        /* Header actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Badge positioning - moved to external CSS files */

        /* Ensure conversation items have relative positioning for badges */
        .conversation-item-sidebar {
            position: relative !important;
        }

        .conversation-meta-sidebar {
            position: relative !important;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Close button fix */
        .btn-close {
            background-color: transparent;
            /* preserve Bootstrap's default close icon background-image */
            border: none;
            width: 1em;
            height: 1em;
            padding: 0.5rem;
            opacity: .85;
        }

        .btn-close:hover {
            opacity: 1;
        }

        /* Hide any inner <i> icons to avoid conflicts; rely on Bootstrap's close icon */
        .btn-close i {
            display: none;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: var(--text-muted);
        }

        .profile-dropdown-arrow {
            color: var(--text-muted);
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        /* Dropdown Menu */
        .profile-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            min-width: 280px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .profile-dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dropdown-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8e1616, #6b0f0f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
            overflow: hidden;
        }

        .dropdown-avatar .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .dropdown-user-info {
            flex: 1;
        }

        .dropdown-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 16px;
        }

        .dropdown-email {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 2px;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border-light);
            margin: 8px 0;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: var(--text-primary);
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .dropdown-item:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
            text-decoration: none;
        }

        .dropdown-item i {
            width: 18px;
            color: var(--text-muted);
            font-size: 16px;
        }

        .dropdown-item span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Owner Chat Theme - Messages button styling */
        .messages-btn {
            position: relative;
            background: none;
            border: none;
            color: #6c757d;
            font-size: 1.2rem;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .messages-btn:hover {
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .messages-btn i {
            font-size: 1.1rem;
        }

        /* Owner Chat Badge Styling */
        .unread-badge-main {
            position: absolute;
            top: -8px;
            right: 8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7em;
            font-weight: 600;
            z-index: 1002;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            line-height: 1;
        }

        /* Owner Chat Sidebar Theme - Maroon Style */
        .chat-sidebar-owner {
            --chat-bg-primary: #ffffff;
            --chat-bg-secondary: #f8f9fa;
            --chat-text-primary: #212529;
            --chat-text-secondary: #6c757d;
            --chat-border: #dee2e6;
            --chat-accent: #8B0000;
            --chat-accent-light: rgba(139, 0, 0, 0.1);
            --chat-success: #28a745;
            --chat-danger: #dc3545;
            --chat-warning: #ffc107;
        }

        /* Owner Messages Button - Matching Notification Style */
        .messages-btn {
            background: #8e1616 !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            color: #ffffff !important;
            padding: 0.75rem !important;
            border-radius: 50% !important;
            cursor: pointer !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            width: 48px !important;
            height: 48px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            position: relative !important;
            margin-right: 0.5rem !important;
            font-size: 1.1rem !important;
            box-shadow: 0 2px 8px rgba(142, 22, 22, 0.2) !important;
        }

        .messages-btn:hover {
            background: #6b0f0f !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(142, 22, 22, 0.3) !important;
            border-color: rgba(255, 255, 255, 0.6) !important;
        }

        .messages-btn:focus {
            outline: none !important;
            border-color: #ffd700 !important;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.3) !important;
        }

        .messages-btn i {
            font-size: 1.1rem !important;
            transition: all 0.3s ease !important;
        }

        .messages-btn:hover i {
            transform: scale(1.1) !important;
            color: #ffd700 !important;
        }

        .chat-sidebar-owner .conversation-item-sidebar {
            background: var(--chat-bg-primary);
            border: 1px solid var(--chat-border);
            color: var(--chat-text-primary);
        }

        .chat-sidebar-owner .conversation-item-sidebar:hover {
            background: var(--chat-accent-light);
            border-color: var(--chat-accent);
        }

        .chat-sidebar-owner .conversation-item-sidebar.unread {
            background: var(--chat-accent-light);
            border-color: var(--chat-accent);
            font-weight: 500;
        }

        .chat-sidebar-owner .conversation-item-sidebar.unread .conversation-name-sidebar {
            font-weight: 600;
            color: var(--chat-accent);
        }

        .chat-sidebar-owner .unread-badge-sidebar {
            background: var(--chat-accent);
            color: white;
        }

        .chat-sidebar-owner .unread-badge-main {
            background-color: #ffd700 !important;
            color: #2d5016 !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            z-index: 1002 !important;
            min-width: 18px !important;
            height: 18px !important;
            padding: 0.2em 0.4em !important;
            font-size: 0.7em !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
            position: absolute !important;
            top: -8px !important;
            right: -8px !important;
            border-radius: 50% !important;
        }

        /* Dark theme for owner chat - Maroon Style */
        [data-theme="dark"] .chat-sidebar-owner {
            --chat-bg-primary: #2d3748;
            --chat-bg-secondary: #1a202c;
            --chat-text-primary: #e2e8f0;
            --chat-text-secondary: #a0aec0;
            --chat-border: #4a5568;
            --chat-accent: #d2691e;
            --chat-accent-light: rgba(210, 105, 30, 0.1);
        }



        /* old .notification-count removed in favor of header icon badges */

        .logout-item {
            color: #ef4444 !important;
        }

        .logout-item:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        .logout-item i {
            color: #ef4444 !important;
        }

        /* Settings Modal Enhancements */
        .settings-section {
            margin-bottom: 20px;
        }

        .settings-section h6 {
            margin-bottom: 15px;
            color: var(--text-primary);
            font-weight: 600;
        }

        .form-check-label {
            color: var(--text-secondary);
            margin-left: 8px;
        }

        .help-section {
            margin-bottom: 20px;
        }

        .help-section h6 {
            color: var(--text-primary);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .help-section ul li {
            margin-bottom: 5px;
        }

        .help-section ul li a {
            color: var(--bg-accent);
            font-size: 14px;
        }

        .help-section ul li a:hover {
            color: var(--bg-accent-hover);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .user-info {
                display: none;
            }

            .profile-dropdown-menu {
                min-width: 250px;
                right: -20px;
            }

            .dropdown-header {
                padding: 15px;
            }

            .dropdown-item {
                padding: 10px 15px;
            }
        }

        /* Profile Picture Upload Styles */
        .profile-picture-section {
            background: var(--bg-secondary);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .profile-picture-container {
            display: inline-block;
            position: relative;
            margin-bottom: 15px;
        }

        .current-profile-picture {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 4px solid var(--border-color);
        }

        .current-profile-picture:hover {
            transform: scale(1.05);
            border-color: var(--bg-accent);
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-avatar-large {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #8e1616, #6b0f0f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 36px;
            border-radius: 50%;
        }

        .profile-avatar-large.loading {
            background: var(--bg-primary);
            color: var(--bg-accent);
        }

        .profile-picture-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 50%;
            color: white;
        }

        .current-profile-picture:hover .profile-picture-overlay {
            opacity: 1;
        }

        .profile-picture-overlay i {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .profile-picture-overlay span {
            font-size: 12px;
            font-weight: 500;
        }

        .profile-picture-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .profile-picture-actions .btn {
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
        }

        /* Form Section Styling */
        .modal-body h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--border-light);
        }

        .modal-body h6 i {
            color: var(--bg-accent);
            margin-right: 8px;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--bg-accent);
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        }

        /* Loading states */
        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        /* Notification Bell Styles - moved to owner.css */


        .notification-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--bg-primary, #ffffff);
            border: 1px solid var(--border-color, #dee2e6);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            width: 450px;
            max-height: 500px;
            margin-top: 8px;
            z-index: 1050;
            backdrop-filter: blur(10px);
            overflow: hidden;
            /* Transition-friendly hidden state */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity .2s ease, transform .2s ease, visibility 0s linear .2s;
        }

        .notification-dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            transition: opacity .2s ease, transform .2s ease, visibility 0s;
        }

        .notification-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color, #dee2e6);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%);
            color: white;
        }

        .notification-header h6 {
            margin: 0;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .notification-header .btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .notification-header .btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            transform: translateY(-1px);
        }

        .notification-list {
            max-height: 350px;
            overflow-y: auto;
            padding: 12px 0;
            background: #fafafa;
        }

        /* Custom scrollbar for notification list */
        .notification-list::-webkit-scrollbar {
            width: 6px;
        }

        .notification-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .notification-list::-webkit-scrollbar-thumb {
            background: #8B0000;
            border-radius: 3px;
        }

        .notification-list::-webkit-scrollbar-thumb:hover {
            background: #A52A2A;
        }

        .notification-item {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-light, #f1f3f4);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            gap: 16px;
            align-items: flex-start;
            position: relative;
            min-height: 80px;
        }

        .notification-item:hover {
            background: var(--bg-secondary, #f8f9fa);
            transform: translateX(2px);
        }

        .notification-item.unread {
            background: rgba(139, 0, 0, 0.05);
            border-left: 4px solid #8B0000;
        }

        .notification-item.unread::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            background: #8B0000;
            border-radius: 50%;
        }

        .notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-primary, #212529);
            margin-bottom: 4px;
        }

        .notification-message {
            font-size: 13px;
            color: var(--text-secondary, #6c757d);
            line-height: 1.4;
            margin-bottom: 4px;
        }

        .notification-time {
            font-size: 11px;
            color: var(--text-muted, #868e96);
        }

        /* Notification Action Buttons */
        .notification-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .notification-item:hover .notification-actions {
            opacity: 1;
        }

        /* Notification Detail Modal */
        .notification-modal .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .notification-modal .modal-header {
            background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            border-bottom: none;
            padding: 20px 24px;
        }

        .notification-modal .modal-header .btn-close {
            filter: invert(1);
        }

        .notification-modal .modal-title {
            font-weight: 600;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-modal .modal-body {
            padding: 24px;
        }

        .notification-detail-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .notification-detail-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-primary, #212529);
            margin-bottom: 12px;
        }

        .notification-detail-message {
            font-size: 16px;
            color: var(--text-secondary, #6c757d);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .notification-detail-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .notification-detail-meta-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .notification-detail-meta-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted, #868e96);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .notification-detail-meta-value {
            font-size: 14px;
            color: var(--text-primary, #212529);
            font-weight: 500;
        }

        .notification-detail-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding-top: 20px;
            border-top: 1px solid var(--border-light, #f1f3f4);
        }

        .notification-detail-actions .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 20px;
        }

        /* Related Details Styling */
        .notification-related-details {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border-light, #f1f3f4);
        }

        .related-details-section {
            background: var(--bg-secondary, #f8f9fa);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary-color, #8B0000);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .subsection-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary, #212529);
            margin-bottom: 12px;
            margin-top: 16px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-item label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted, #868e96);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-item span {
            font-size: 14px;
            color: var(--text-primary, #212529);
            font-weight: 500;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.status-pending {
            background: rgb(165, 3, 3);
            color: rgb(230, 230, 230);
        }

        .status-badge.status-processing {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-badge.status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-badge.status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status-badge.status-verified {
            background: #d4edda;
            color: #155724;
        }

        .priority-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .priority-badge.priority-low {
            background: #e2e3e5;
            color: #383d41;
        }

        .priority-badge.priority-normal {
            background: #d1ecf1;
            color: #0c5460;
        }

        .priority-badge.priority-high {
            background: #fff3cd;
            color: #856404;
        }

        .priority-badge.priority-urgent {
            background: #f8d7da;
            color: #721c24;
        }

        .documents-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .document-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: white;
            border-radius: 8px;
            border: 1px solid var(--border-light, #f1f3f4);
        }

        .document-item i {
            color: var(--text-muted, #868e96);
            width: 16px;
        }

        .document-item span:first-of-type {
            flex: 1;
            font-weight: 500;
        }

        .document-status {
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .detail-section {
            margin-top: 16px;
        }

        .appointment-notes,
        .document-notes {
            background: white;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-light, #f1f3f4);
            font-style: italic;
            color: var(--text-secondary, #6c757d);
        }

        .notification-action-btn {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12px;
        }

        .notification-action-btn.mark-read {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .notification-action-btn.mark-read:hover {
            background: #28a745;
            color: white;
            transform: scale(1.1);
        }

        .notification-action-btn.delete {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .notification-action-btn.delete:hover {
            background: #dc3545;
            color: white;
            transform: scale(1.1);
        }

        .notification-action-btn:active {
            transform: scale(0.95);
        }

        /* Notification Footer */
        .notification-footer {
            padding: 12px 24px;
            border-top: 1px solid var(--border-color, #dee2e6);
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-footer .btn {
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .notification-footer .btn-outline-secondary {
            color: #6c757d;
            border-color: #dee2e6;
        }

        .notification-footer .btn-outline-secondary:hover {
            background: #6c757d;
            border-color: #6c757d;
            color: white;
            transform: translateY(-1px);
        }

        /* Enhanced Bootstrap Toast Styling */
        .toast-container {
            z-index: 1055;
        }

        .toast {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            min-width: 320px;
            max-width: 400px;
        }

        .toast-header {
            border-radius: 12px 12px 0 0;
            padding: 12px 16px;
            font-weight: 600;
        }

        .toast-body {
            padding: 12px 16px 16px;
            font-size: 14px;
            line-height: 1.4;
        }

        /* Custom toast types for theme */
        .toast.bg-primary {
            background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%) !important;
        }

        .toast.bg-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
        }

        .toast.bg-danger {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%) !important;
        }

        .toast.bg-warning {
            background: linear-gradient(135deg, #ffc107 0%, #f39c12 100%) !important;
            color: #212529 !important;
        }

        .toast.bg-warning .toast-header {
            color: #212529 !important;
        }

        .toast.bg-warning .text-white-50 {
            color: rgba(33, 37, 41, 0.5) !important;
        }

        .toast.bg-info {
            background: linear-gradient(135deg, #17a2b8 0%, #3498db 100%) !important;
        }

        /* Toast animations */
        .toast {
            animation: slideInRight 0.3s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Toast close button enhancement */
        .btn-close {
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        .btn-close:hover {
            opacity: 1;
        }

        /* Toast progress indicator */
        .toast::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 0 0 12px 12px;
            animation: toastProgress 6s linear forwards;
        }

        @keyframes toastProgress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }
    </style>


    <!-- Removed duplicate <body> tag -->
    <!-- Notification Center -->
    <div class="notification-center" id="notificationCenter"></div>

    <!-- Chat Sidebar -->
    <?= view('includes/chat_sidebar_owner') ?>

    <!-- Global Owner Loading Overlay -->
    <div id="ownerLoadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-none"
        style="z-index: 2050; background: rgba(0,0,0,0.35);">
        <div class="position-absolute top-50 start-50 translate-middle text-center">
            <div class="spinner-border text-light" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="mt-2 text-light small">Please wait…</div>
        </div>
    </div>

    <script>
        // Reusable owner loading overlay API
        (function () {
            const overlay = document.getElementById('ownerLoadingOverlay');
            window.ownerLoading = {
                show() { if (overlay) overlay.classList.remove('d-none'); },
                hide() { if (overlay) overlay.classList.add('d-none'); }
            };
        })();
    </script>

    <div class="dashboard-container fixed-layout">
        <!-- Header -->
        <header class="header">

            <!-- Header Left: page title -->
            <div class="header-left">
                <div class="header-title">
                    <h2 class="brand-title">Owner Dashboard</h2>
                </div>
            </div>

            <div class="header-center">
                <div class="header-clock" id="headerClock">
                    Loading...
                </div>
            </div>
            <div class="header-actions">
                <!-- Messages Button -->
                <button class="messages-btn" onclick="toggleChatSidebar()" title="Messages">
                    <i class="fas fa-comment-dots"></i>
                    <span class="unread-badge-main visually-hidden" id="messagesUnreadBadge">0</span>
                </button>

                <!-- Notifications -->
                <div class="notification-dropdown" id="ownerNotificationDropdown">
                    <button class="notification-btn" id="ownerNotificationBtn" onclick="toggleOwnerNotifications()"
                        title="Notifications">
                        <i class="fas fa-bell"></i>
                        <span class="badge rounded-pill visually-hidden" id="ownerNotificationBadge"
                            style="background-color: #ffd700; color: #2d5016; border: 1px solid rgba(255, 255, 255, 0.4);">0</span>
                    </button>
                    <div class="notification-dropdown-menu" id="ownerNotificationMenu" aria-hidden="true">
                        <div class="notification-header">
                            <h6>Notifications</h6>
                            <button class="btn btn-sm btn-outline-primary"
                                onclick="markAllOwnerNotificationsRead()">Mark all read</button>
                        </div>
                        <div class="notification-list" id="ownerNotificationList">
                            <div class="p-3 text-muted">No notifications</div>
                        </div>
                        <div class="notification-footer">
                            <div style="font-size: 12px; color: #6c757d;">
                                <i class="fas fa-info-circle"></i> Hover over notifications to see actions
                            </div>
                            <button class="btn btn-sm btn-outline-secondary"
                                onclick="window.refreshOwnerNotifications && window.refreshOwnerNotifications()">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notification Detail Modal -->
                <div class="modal fade notification-modal" id="notificationDetailModal" tabindex="-1"
                    aria-labelledby="notificationDetailModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="notificationDetailModalLabel">
                                    <i id="notificationModalIcon" class="fas fa-bell"></i>
                                    <span id="notificationModalTitle">Notification Details</span>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="notification-detail-icon" id="notificationDetailIconContainer">
                                    <i id="notificationDetailIcon" class="fas fa-bell"></i>
                                </div>
                                <h4 class="notification-detail-title" id="notificationDetailTitle">Notification Title
                                </h4>
                                <p class="notification-detail-message" id="notificationDetailMessage">Notification
                                    message content goes here.</p>

                                <div class="notification-detail-meta" id="notificationDetailMeta">
                                    <div class="notification-detail-meta-item">
                                        <span class="notification-detail-meta-label">Type</span>
                                        <span class="notification-detail-meta-value"
                                            id="notificationDetailType">-</span>
                                    </div>
                                    <div class="notification-detail-meta-item">
                                        <span class="notification-detail-meta-label">Status</span>
                                        <span class="notification-detail-meta-value"
                                            id="notificationDetailStatus">-</span>
                                    </div>
                                    <div class="notification-detail-meta-item">
                                        <span class="notification-detail-meta-label">Date</span>
                                        <span class="notification-detail-meta-value"
                                            id="notificationDetailDate">-</span>
                                    </div>
                                    <div class="notification-detail-meta-item">
                                        <span class="notification-detail-meta-label">Time</span>
                                        <span class="notification-detail-meta-value"
                                            id="notificationDetailTime">-</span>
                                    </div>
                                </div>

                                <!-- Related Details Container -->
                                <div id="notificationRelatedDetails" class="notification-related-details"
                                    style="display: none;">
                                    <!-- Related details will be loaded here -->
                                </div>

                                <div class="notification-detail-actions">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        <i class="fas fa-times"></i> Close
                                    </button>
                                    <button type="button" class="btn btn-outline-primary"
                                        id="notificationDetailMarkRead" style="display: none;">
                                        <i class="fas fa-check"></i> Mark as Read
                                    </button>
                                    <button type="button" class="btn btn-danger" id="notificationDetailDelete"
                                        style="display: none;">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    (function () {
                        const OWNER_API = '<?= base_url('owner') ?>';
                        const dropdown = document.getElementById('ownerNotificationDropdown');
                        const btn = document.getElementById('ownerNotificationBtn');
                        const menu = document.getElementById('ownerNotificationMenu');
                        const listEl = document.getElementById('ownerNotificationList');
                        const badgeEl = document.getElementById('ownerNotificationBadge');

                        function setBadge(count) {
                            const n = Number(count) || 0;
                            if (!badgeEl) return;
                            badgeEl.textContent = n;
                            // Use Bootstrap visibility classes
                            if (n > 0) {
                                badgeEl.classList.remove('visually-hidden');
                                badgeEl.classList.add('d-inline-block');
                            } else {
                                badgeEl.classList.add('visually-hidden');
                                badgeEl.classList.remove('d-inline-block');
                            }
                        }

                        async function updateCount(fromValue) {
                            if (typeof fromValue === 'number') {
                                setBadge(fromValue);
                                return;
                            }
                            try {
                                const res = await fetch(`${OWNER_API}/notifications/count`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                const data = await res.json();
                                setBadge(data?.count || 0);
                            } catch (_) {
                                // ignore
                            }
                        }

                        function typeToIcon(type) {
                            const t = String(type || '').toLowerCase();

                            // Document verification types
                            if (t.includes('document_verification')) return { icon: 'fas fa-file-check', bg: 'notification-bg-success', color: '#28a745' };

                            // Payment types
                            if (t.includes('payment_required')) return { icon: 'fas fa-credit-card', bg: 'notification-bg-warning', color: '#ffc107' };
                            if (t.includes('payment_received')) return { icon: 'fas fa-check-circle', bg: 'notification-bg-success', color: '#28a745' };

                            // Transaction types
                            if (t.includes('transaction_update')) return { icon: 'fas fa-file-invoice', bg: 'notification-bg-info', color: '#17a2b8' };

                            // Assessment types
                            if (t.includes('assessment_completed')) return { icon: 'fas fa-clipboard-check', bg: 'notification-bg-success', color: '#28a745' };

                            // Appointment types
                            if (t.includes('appointment_scheduled')) return { icon: 'fas fa-calendar-plus', bg: 'notification-bg-info', color: '#007bff' };
                            if (t.includes('appointment_cancelled')) return { icon: 'fas fa-calendar-times', bg: 'notification-bg-error', color: '#dc3545' };

                            // System types
                            if (t.includes('system_maintenance')) return { icon: 'fas fa-tools', bg: 'notification-bg-warning', color: '#ffc107' };
                            if (t.includes('announcement')) return { icon: 'fas fa-bullhorn', bg: 'notification-bg-info', color: '#6c757d' };

                            // Legacy types (for backward compatibility)
                            if (t.includes('success')) return { icon: 'fas fa-check-circle', bg: 'notification-bg-success', color: '#28a745' };
                            if (t.includes('warning')) return { icon: 'fas fa-exclamation-triangle', bg: 'notification-bg-warning', color: '#ffc107' };
                            if (t.includes('error') || t.includes('failed')) return { icon: 'fas fa-times-circle', bg: 'notification-bg-error', color: '#dc3545' };
                            if (t.includes('appointment') || t.includes('calendar')) return { icon: 'fas fa-calendar-alt', bg: 'notification-bg-calendar', color: '#007bff' };
                            if (t.includes('transaction')) return { icon: 'fas fa-file-invoice', bg: 'notification-bg-info', color: '#17a2b8' };
                            if (t.includes('assessment')) return { icon: 'fas fa-clipboard-check', bg: 'notification-bg-info', color: '#6f42c1' };
                            if (t.includes('document')) return { icon: 'fas fa-file-alt', bg: 'notification-bg-info', color: '#fd7e14' };
                            if (t.includes('property')) return { icon: 'fas fa-home', bg: 'notification-bg-info', color: '#20c997' };

                            // Default
                            return { icon: 'fas fa-bell', bg: 'notification-bg-info', color: '#6c757d' };
                        }

                        // Enhanced Notification Detail Modal Functions
                        function showNotificationDetail(notification) {
                            if (!notification) return;


                            // Show loading state
                            showModalLoading();

                            // Get icon configuration
                            const iconConfig = typeToIcon[notification.type] || typeToIcon['default'];

                            // Set modal title and icon
                            document.getElementById('notificationModalIcon').className = iconConfig.icon;
                            document.getElementById('notificationModalTitle').textContent = notification.title || 'Notification Details';
                            document.getElementById('notificationDetailIcon').className = iconConfig.icon;

                            // Set main content
                            document.getElementById('notificationDetailTitle').textContent = notification.title || 'No Title';
                            document.getElementById('notificationDetailMessage').textContent = notification.message || 'No message available';

                            // Set basic metadata
                            document.getElementById('notificationDetailType').textContent = notification.type || '-';
                            document.getElementById('notificationDetailStatus').textContent = notification.is_read ? 'Read' : 'Unread';

                            // Format date and time
                            const createdAt = new Date(notification.created_at);
                            const dateStr = createdAt.toLocaleDateString();
                            const timeStr = createdAt.toLocaleTimeString();
                            document.getElementById('notificationDetailDate').textContent = dateStr;
                            document.getElementById('notificationDetailTime').textContent = timeStr;

                            // Set icon color and background
                            const iconContainer = document.getElementById('notificationDetailIconContainer');
                            iconContainer.style.background = iconConfig.color;
                            iconContainer.style.color = 'white';

                            // Show/hide action buttons based on read status
                            const markReadBtn = document.getElementById('notificationDetailMarkRead');
                            const deleteBtn = document.getElementById('notificationDetailDelete');

                            if (!notification.is_read) {
                                markReadBtn.style.display = 'inline-block';
                                markReadBtn.onclick = () => {
                                    markRead(notification.id);
                                    bootstrap.Modal.getInstance(document.getElementById('notificationDetailModal')).hide();
                                };
                            } else {
                                markReadBtn.style.display = 'none';
                            }

                            deleteBtn.style.display = 'inline-block';
                            deleteBtn.onclick = () => {
                                deleteItem(notification.id);
                                bootstrap.Modal.getInstance(document.getElementById('notificationDetailModal')).hide();
                            };

                            // Fetch detailed information if related_id and related_type exist
                            if (notification.related_id && notification.related_type) {
                                fetchRelatedDetails(notification.related_type, notification.related_id)
                                    .then(data => {
                                        hideModalLoading();
                                        displayRelatedDetails(data, notification.related_type);
                                    })
                                    .catch(error => {
                                        console.error('Error fetching related details:', error);
                                        hideModalLoading();
                                        showModalError('Failed to load detailed information');
                                    });
                            } else {
                                hideModalLoading();
                            }

                            // Show the modal
                            const modal = new bootstrap.Modal(document.getElementById('notificationDetailModal'));
                            modal.show();
                        }

                        // Fetch related entity details from API
                        async function fetchRelatedDetails(relatedType, relatedId) {

                            const response = await fetch(`<?= base_url('owner/details/') ?>${relatedType}/${relatedId}`, {
                                method: 'GET',
                                headers: getCsrfHeaders({
                                    'Content-Type': 'application/json'
                                })
                            });


                            refreshCsrfFromResponse(response);
                            const data = await response.json();

                            if (!data.success) {
                                throw new Error(data.message || 'Failed to fetch details');
                            }

                            return data.data;
                        }

                        // Display related details in the modal
                        function displayRelatedDetails(data, relatedType) {
                            const detailsContainer = document.getElementById('notificationRelatedDetails');
                            if (!detailsContainer) return;

                            let detailsHtml = '';

                            switch (relatedType) {
                                case 'transaction':
                                    detailsHtml = renderTransactionDetails(data.transaction, data.documents, data.history);
                                    break;
                                case 'appointment':
                                    detailsHtml = renderAppointmentDetails(data.appointment);
                                    break;
                                case 'document':
                                    detailsHtml = renderDocumentDetails(data.document);
                                    break;
                                case 'property':
                                    detailsHtml = renderPropertyDetails(data.property, data.images);
                                    break;
                                case 'assessment':
                                    detailsHtml = renderAssessmentDetails(data.assessment);
                                    break;
                                default:
                                    detailsHtml = '<p class="text-muted">No additional details available.</p>';
                            }

                            detailsContainer.innerHTML = detailsHtml;
                            detailsContainer.style.display = 'block';
                        }

                        // Render transaction details
                        function renderTransactionDetails(transaction, documents, history) {
                            if (!transaction) return '<p class="text-muted">Transaction details not available.</p>';

                            let html = `
                                <div class="related-details-section">
                                    <h6 class="section-title"><i class="fas fa-exchange-alt"></i> Transaction Details</h6>
                                    <div class="details-grid">
                                        <div class="detail-item">
                                            <label>Transaction ID</label>
                                            <span>#${transaction.id}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Status</label>
                                            <span class="status-badge status-${transaction.status}">${transaction.status}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Priority</label>
                                            <span class="priority-badge priority-${transaction.priority}">${transaction.priority}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Assigned To</label>
                                            <span>${transaction.assessor_name || 'Unassigned'}</span>
                                        </div>
                                    </div>
                            `;

                            if (transaction.full_address) {
                                html += `
                                    <div class="detail-section">
                                        <h6 class="subsection-title">Property Information</h6>
                                        <div class="details-grid">
                                            <div class="detail-item">
                                                <label>Address</label>
                                                <span>${transaction.full_address}</span>
                                            </div>
                                            <div class="detail-item">
                                                <label>Property Type</label>
                                                <span>${transaction.property_type || 'N/A'}</span>
                                            </div>
                                            <div class="detail-item">
                                                <label>Tax Declaration</label>
                                                <span>${transaction.tax_declaration_no || 'N/A'}</span>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }

                            if (documents && documents.length > 0) {
                                html += `
                                    <div class="detail-section">
                                        <h6 class="subsection-title">Related Documents</h6>
                                        <div class="documents-list">
                                            ${documents.map(doc => `
                                                <div class="document-item">
                                                    <i class="fas fa-file"></i>
                                                    <span>${doc.filename}</span>
                                                    <span class="document-status status-${doc.status}">${doc.status}</span>
                                                </div>
                                            `).join('')}
                                        </div>
                                    </div>
                                `;
                            }

                            html += '</div>';
                            return html;
                        }

                        // Render appointment details
                        function renderAppointmentDetails(appointment) {
                            if (!appointment) return '<p class="text-muted">Appointment details not available.</p>';

                            return `
                                <div class="related-details-section">
                                    <h6 class="section-title"><i class="fas fa-calendar-check"></i> Appointment Details</h6>
                                    <div class="details-grid">
                                        <div class="detail-item">
                                            <label>Appointment ID</label>
                                            <span>#${appointment.id}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Date</label>
                                            <span>${new Date(appointment.date).toLocaleDateString()}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Time</label>
                                            <span>${appointment.time}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Status</label>
                                            <span class="status-badge status-${appointment.status}">${appointment.status}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Assigned Assessor</label>
                                            <span>${appointment.assessor_name || 'Unassigned'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Property</label>
                                            <span>${appointment.full_address || 'N/A'}</span>
                                        </div>
                                    </div>
                                    ${appointment.notes ? `
                                        <div class="detail-section">
                                            <h6 class="subsection-title">Notes</h6>
                                            <p class="appointment-notes">${appointment.notes}</p>
                                        </div>
                                    ` : ''}
                                </div>
                            `;
                        }

                        // Render document details
                        function renderDocumentDetails(document) {
                            if (!document) return '<p class="text-muted">Document details not available.</p>';

                            return `
                                <div class="related-details-section">
                                    <h6 class="section-title"><i class="fas fa-file-check"></i> Document Details</h6>
                                    <div class="details-grid">
                                        <div class="detail-item">
                                            <label>Document ID</label>
                                            <span>#${document.id}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Filename</label>
                                            <span>${document.filename}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Type</label>
                                            <span>${document.type}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Status</label>
                                            <span class="status-badge status-${document.status}">${document.status}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Verified By</label>
                                            <span>${document.verified_by_name || 'Not verified'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Property</label>
                                            <span>${document.full_address || 'N/A'}</span>
                                        </div>
                                    </div>
                                    ${document.notes ? `
                                        <div class="detail-section">
                                            <h6 class="subsection-title">Notes</h6>
                                            <p class="document-notes">${document.notes}</p>
                                        </div>
                                    ` : ''}
                                </div>
                            `;
                        }

                        // Render property details
                        function renderPropertyDetails(property, images) {
                            if (!property) return '<p class="text-muted">Property details not available.</p>';

                            return `
                                <div class="related-details-section">
                                    <h6 class="section-title"><i class="fas fa-home"></i> Property Details</h6>
                                    <div class="details-grid">
                                        <div class="detail-item">
                                            <label>Property ID</label>
                                            <span>#${property.id}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Address</label>
                                            <span>${property.full_address || 'N/A'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Property Type</label>
                                            <span>${property.property_type || 'N/A'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Assessed Value</label>
                                            <span>₱${property.assessed_value ? property.assessed_value.toLocaleString() : 'N/A'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Land Area</label>
                                            <span>${property.land_area ? property.land_area + ' sq.m' : 'N/A'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Building Area</label>
                                            <span>${property.building_area ? property.building_area + ' sq.m' : 'N/A'}</span>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }

                        // Render assessment details
                        function renderAssessmentDetails(assessment) {
                            if (!assessment) return '<p class="text-muted">Assessment details not available.</p>';

                            return `
                                <div class="related-details-section">
                                    <h6 class="section-title"><i class="fas fa-clipboard-check"></i> Assessment Details</h6>
                                    <div class="details-grid">
                                        <div class="detail-item">
                                            <label>Assessment ID</label>
                                            <span>#${assessment.id}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Status</label>
                                            <span class="status-badge status-${assessment.status}">${assessment.status}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Assessor</label>
                                            <span>${assessment.assessor_name || 'Unassigned'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Property</label>
                                            <span>${assessment.full_address || 'N/A'}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Assessment Date</label>
                                            <span>${new Date(assessment.assessment_date).toLocaleDateString()}</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Assessed Value</label>
                                            <span>₱${assessment.assessed_value ? assessment.assessed_value.toLocaleString() : 'N/A'}</span>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }

                        // Show modal loading state
                        function showModalLoading() {
                            const detailsContainer = document.getElementById('notificationRelatedDetails');
                            if (detailsContainer) {
                                detailsContainer.innerHTML = `
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2 text-muted">Loading detailed information...</p>
                                    </div>
                                `;
                                detailsContainer.style.display = 'block';
                            }
                        }

                        // Hide modal loading state
                        function hideModalLoading() {
                            // Loading will be replaced by actual content
                        }

                        // Show modal error state
                        function showModalError(message) {
                            const detailsContainer = document.getElementById('notificationRelatedDetails');
                            if (detailsContainer) {
                                detailsContainer.innerHTML = `
                                    <div class="text-center py-4">
                                        <i class="fas fa-exclamation-triangle text-warning fa-2x mb-2"></i>
                                        <p class="text-muted">${message}</p>
                                    </div>
                                `;
                                detailsContainer.style.display = 'block';
                            }
                        }

                        function renderList(items) {
                            if (!listEl) return;
                            if (!items || items.length === 0) {
                                listEl.innerHTML = '<div class="p-3 text-muted">No notifications</div>';
                                return;
                            }
                            const html = items.map(n => {
                                const meta = typeToIcon(n.type);
                                const unreadCls = n.is_read ? '' : 'unread';
                                const title = n.title ? String(n.title) : 'Notification';
                                const message = n.message ? String(n.message) : '';
                                const timeAgo = n.time_ago ? String(n.time_ago) : '';
                                const navigate = n.navigate && n.navigate.route ? `data-route="${n.navigate.route}"` : '';
                                return `
                                <div class="notification-item ${unreadCls}" data-id="${n.id}" ${navigate}>
                                    <div class="notification-icon ${meta.bg}" style="color: ${meta.color}; background-color: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                        <i class="${meta.icon}" style="font-size: 18px;"></i>
                                    </div>
                                    <div class="notification-content" style="flex: 1; min-width: 0;">
                                        <div class="notification-title" style="font-weight: 600; font-size: 14px; color: #2c3e50; margin-bottom: 4px; line-height: 1.3;">${title}</div>
                                        ${message ? `<div class="notification-message" style="font-size: 13px; color: #6c757d; line-height: 1.4; margin-bottom: 4px;">${message}</div>` : ''}
                                        ${timeAgo ? `<div class="notification-time" style="font-size: 11px; color: #868e96; font-weight: 500;">${timeAgo}</div>` : ''}
                                    </div>
                                    <div class="notification-actions">
                                        <button class="notification-action-btn mark-read" data-action="mark-read" title="Mark as read">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="notification-action-btn delete" data-action="delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>`;
                            }).join('');
                            listEl.innerHTML = html;
                        }

                        async function fetchList() {
                            const url = `${OWNER_API}/notifications/all?filter=all&_=${Date.now()}`;
                            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                            const data = await res.json();
                            if (!data?.success) throw new Error(data?.message || 'Failed to load notifications');
                            return { list: data.notifications || [], unread: data.unread_count || 0 };
                        }

                        async function refreshList() {
                            try {
                                const { list, unread } = await fetchList();
                                renderList(list);
                                setBadge(unread);
                            } catch (e) {
                                if (listEl) listEl.innerHTML = `<div class="p-3 text-danger">${(e && e.message) || 'Failed to load notifications'}</div>`;
                            }
                        }

                        async function markRead(id) {
                            try {
                                const res = await fetch(`${OWNER_API}/notification/mark-as-read/${id}`, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                const data = await res.json();
                                if (data?.success) {
                                    setBadge(data.unread_count ?? undefined);
                                    const row = listEl?.querySelector(`[data-id="${id}"]`);
                                    row && row.classList.remove('unread');
                                }
                            } catch (_) { }
                        }

                        async function deleteItem(id) {
                            try {
                                const res = await fetch(`${OWNER_API}/notification/${id}`, { method: 'DELETE', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                const data = await res.json();
                                if (data?.success) {
                                    listEl?.querySelector(`[data-id="${id}"]`)?.remove();
                                    setBadge(data.unread_count ?? undefined);
                                    if (listEl && !listEl.children.length) {
                                        listEl.innerHTML = '<div class="p-3 text-muted">No notifications</div>';
                                    }
                                }
                            } catch (_) { }
                        }

                        window.toggleOwnerNotifications = function () {
                            if (!menu) return;
                            const willShow = !menu.classList.contains('show');
                            menu.classList.toggle('show', willShow);
                            menu.setAttribute('aria-hidden', (!willShow).toString());
                            if (willShow) {
                                refreshList();
                                // Close on ESC
                                const escHandler = function (e) {
                                    if (e.key === 'Escape') {
                                        menu.classList.remove('show');
                                        menu.setAttribute('aria-hidden', 'true');
                                        document.removeEventListener('keydown', escHandler);
                                        btn && btn.focus();
                                    }
                                };
                                document.addEventListener('keydown', escHandler);
                            }
                        };

                        window.markAllOwnerNotificationsRead = async function () {
                            try {
                                const res = await fetch(`${OWNER_API}/notification/mark-all-as-read`, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                const data = await res.json();
                                if (data?.success) {
                                    setBadge(0);
                                    listEl?.querySelectorAll('.notification-item.unread')?.forEach(el => el.classList.remove('unread'));
                                }
                            } catch (_) { }
                        };

                        window.refreshOwnerNotifications = refreshList;

                        // Delegate clicks inside the list
                        listEl?.addEventListener('click', function (e) {
                            const target = e.target.closest('button, .notification-item');
                            if (!target) return;
                            const item = e.target.closest('.notification-item');
                            if (!item) return;
                            const id = item.getAttribute('data-id');
                            const action = target.getAttribute('data-action');
                            if (action === 'mark-read') {
                                markRead(id);
                                return;
                            }
                            if (action === 'delete') {
                                deleteItem(id);
                                return;
                            }
                            // Default click on item: mark read and navigate if provided
                            markRead(id);
                            const route = item.getAttribute('data-route');
                            if (route) {
                                window.location.href = route;
                            }
                        });

                        // Close when clicking outside
                        document.addEventListener('click', function (evt) {
                            if (!dropdown) return;
                            if (!dropdown.contains(evt.target)) {
                                menu?.classList.remove('show');
                                menu?.setAttribute('aria-hidden', 'true');
                            }
                        });

                        let ws = null;
                        let reconnectAttempts = 0;
                        const maxReconnectAttempts = 5;
                        const reconnectDelay = 5000;
                        let pingInterval = null;

                        function initWebSocket() {
                            // Check if WebSocket is supported
                            if (typeof WebSocket === 'undefined') {
                                console.log('⚠️ WebSocket not supported, using polling fallback');
                                setInterval(updateCount, 30000);
                                return;
                            }

                            // Set a timeout for WebSocket connection
                            const connectionTimeout = setTimeout(() => {
                                if (ws && ws.readyState === WebSocket.CONNECTING) {
                                    console.log('⚠️ WebSocket connection timeout, using polling fallback');
                                    ws.close();
                                    setInterval(updateCount, 30000);
                                }
                            }, 5000); // 5 second timeout

                            try {
                                const wsUrl = `ws://localhost:8082`;
                                ws = new WebSocket(wsUrl);

                                ws.onopen = function () {
                                    clearTimeout(connectionTimeout);
                                    console.log('✅ WebSocket connected to server');
                                    reconnectAttempts = 0;

                                    // Authenticate with user info
                                    const userId = <?= json_encode($user['user_id'] ?? null) ?>;
                                    const role = <?= json_encode($user['role'] ?? 'owner') ?>;

                                    if (userId) {
                                        ws.send(JSON.stringify({
                                            type: 'authenticate',
                                            userId: userId,
                                            role: role
                                        }));
                                        console.log('🔐 Authentication sent for user:', userId);
                                    }

                                    // Start ping interval to keep connection alive
                                    pingInterval = setInterval(() => {
                                        if (ws && ws.readyState === WebSocket.OPEN) {
                                            ws.send(JSON.stringify({ type: 'ping' }));
                                        }
                                    }, 30000); // Ping every 30 seconds
                                };

                                ws.onmessage = function (event) {
                                    try {
                                        const message = JSON.parse(event.data);
                                        handleWebSocketMessage(message);
                                    } catch (error) {
                                        console.error('Error parsing WebSocket message:', error);
                                    }
                                };

                                ws.onclose = function () {
                                    clearTimeout(connectionTimeout);
                                    console.log('❌ WebSocket disconnected');
                                    ws = null;

                                    // Clear ping interval
                                    if (pingInterval) {
                                        clearInterval(pingInterval);
                                        pingInterval = null;
                                    }

                                    // Attempt to reconnect
                                    if (reconnectAttempts < maxReconnectAttempts) {
                                        reconnectAttempts++;
                                        console.log(`🔄 Attempting to reconnect... (${reconnectAttempts}/${maxReconnectAttempts})`);
                                        setTimeout(initWebSocket, reconnectDelay);
                                    } else {
                                        console.log('⚠️ Max reconnection attempts reached, falling back to polling');
                                        setInterval(updateCount, 30000);
                                    }
                                };

                                ws.onerror = function (error) {
                                    clearTimeout(connectionTimeout);
                                    console.log('⚠️ WebSocket connection failed, using polling fallback');
                                    // Don't show error to user, just fall back to polling
                                    setInterval(updateCount, 30000);
                                };

                            } catch (error) {
                                console.log('⚠️ WebSocket initialization failed, using polling fallback:', error.message);
                                // Fallback to polling - don't show error to user
                                setInterval(updateCount, 30000);
                            }
                        }

                        function handleWebSocketMessage(message) {
                            console.log('WebSocket message received:', message.type, message);

                            switch (message.type) {
                                case 'connected':
                                    console.log('✅ WebSocket server connected');
                                    break;

                                case 'authenticated':
                                    console.log('✅ WebSocket authentication successful for user:', message.userId);
                                    break;

                                case 'notification_count':
                                    console.log('📊 Notification count updated:', message.count);
                                    setBadge(message.count);
                                    break;

                                case 'notification_count_update':
                                    console.log('🔄 Notification count refreshed:', message.count);
                                    setBadge(message.count);
                                    break;

                                case 'new_notification':
                                    console.log('🔔 New notification received:', message.notification);
                                    // Add new notification to the top of the list
                                    if (message.notification) {
                                        addNotificationToList(message.notification);
                                        // Increment badge count
                                        const currentCount = parseInt(badgeEl?.textContent || '0');
                                        setBadge(currentCount + 1);

                                        // Show a subtle notification that a new notification arrived
                                        if (message.notification.title) {
                                            console.log('📢 New notification:', message.notification.title);
                                            showNotificationToast(message.notification.title, message.notification.message);
                                        }
                                    }
                                    break;

                                case 'error':
                                    console.error('❌ WebSocket server error:', message.message);
                                    break;

                                case 'pong':
                                    console.log('🏓 WebSocket ping response received');
                                    break;

                                case 'new_chat_message':
                                    console.log('💬 New chat message received:', message.message);
                                    // Refresh chat conversations to update unread count
                                    loadChatConversations();
                                    break;

                                case 'chat_message_count_update':
                                    console.log('📊 Chat message count updated:', message.count);
                                    // Update messages badge directly
                                    break;

                                default:
                                    console.log('❓ Unknown WebSocket message type:', message.type, message);
                            }
                        }

                        function showNotificationToast(title, message) {
                            // Use the enhanced Bootstrap toast system
                            showToast(message, 'primary', title, 6000);
                        }

                        function addNotificationToList(notification) {
                            if (!listEl) return;

                            const meta = typeToIcon(notification.type);
                            const unreadCls = notification.is_read ? '' : 'unread';
                            const title = notification.title ? String(notification.title) : 'Notification';
                            const message = notification.message ? String(notification.message) : '';
                            const timeAgo = notification.time_ago ? String(notification.time_ago) : 'Just now';
                            const navigate = notification.navigate && notification.navigate.route ? `data-route="${notification.navigate.route}"` : '';

                            const notificationHtml = `
                                <div class="notification-item ${unreadCls}" data-id="${notification.id}" ${navigate} onclick="handleNotificationClick(${notification.id})">
                                    <div class="notification-icon ${meta.bg}" style="color: ${meta.color}; background-color: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                        <i class="${meta.icon}" style="font-size: 18px;"></i>
                                    </div>
                                    <div class="notification-content" style="flex: 1; min-width: 0;">
                                        <div class="notification-title" style="font-weight: 600; font-size: 14px; color: #2c3e50; margin-bottom: 4px; line-height: 1.3;">${title}</div>
                                        ${message ? `<div class="notification-message" style="font-size: 13px; color: #6c757d; line-height: 1.4; margin-bottom: 4px;">${message}</div>` : ''}
                                        ${timeAgo ? `<div class="notification-time" style="font-size: 11px; color: #868e96; font-weight: 500;">${timeAgo}</div>` : ''}
                                    </div>
                                    <div class="notification-actions">
                                        <button class="notification-action-btn mark-read" data-action="mark-read" title="Mark as read">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="notification-action-btn delete" data-action="delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>`;

                            // Add to top of list
                            const noNotificationsDiv = listEl.querySelector('.p-3.text-muted');
                            if (noNotificationsDiv) {
                                noNotificationsDiv.remove();
                            }

                            listEl.insertAdjacentHTML('afterbegin', notificationHtml);

                            // Limit to 20 notifications to prevent UI issues
                            const notifications = listEl.querySelectorAll('.notification-item');
                            if (notifications.length > 20) {
                                for (let i = 20; i < notifications.length; i++) {
                                    notifications[i].remove();
                                }
                            }
                        }

                        document.addEventListener('DOMContentLoaded', function () {
                            updateCount();
                            initWebSocket();
                        });
                    })();
                </script>
                <div class="profile-dropdown">
                    <div class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar active-ring" id="headerProfileAvatar">
                            <?php if (!empty($user['profile_picture'])): ?>
                                <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>"
                                    alt="Profile Picture" class="avatar-img">
                            <?php else: ?>
                                <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?></div>
                            <div class="user-role">Property Owner</div>
                        </div>
                        <i class="fas fa-chevron-down profile-dropdown-arrow"></i>
                    </div>
                    <div class="profile-dropdown-menu modern-dropdown" id="profileDropdownMenu">
                        <!-- Profile Header -->
                        <div class="dropdown-header">
                            <div class="dropdown-avatar" id="dropdownProfileAvatar">
                                <?php if (!empty($user['profile_picture'])): ?>
                                    <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>"
                                        alt="Profile Picture" class="avatar-img">
                                <?php else: ?>
                                    <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown-user-info">
                                <div class="dropdown-name"><?= esc($user['firstname'] . ' ' . $user['lastname']) ?>
                                </div>
                                <div class="dropdown-email"><?= esc($user['email']) ?></div>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" onclick="openProfileSettings()">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profile</span>
                        </a>
                        <a href="#" class="dropdown-item" onclick="openSettings()">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>

                        <a href="#" class="dropdown-item" onclick="openHelp()">
                            <i class="fas fa-question-circle"></i>
                            <span>Help & Support</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" onclick="logout()">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <nav class="sidebar">
            <!-- Brand Logo -->
            <div class="sidebar-brand">
                <a href="<?= base_url('/') ?>" class="brand" aria-label="iAssess Home">
                    <img src="<?= base_url('public/asset/img/iassess_icon.png') ?>" alt="iAssess" class="brand-logo" />
                </a>
            </div>

            <!-- <div class="sidebar-header">
                <h2>Welcome, <?= esc($user['firstname']) ?></h2>
                <p>Manage your properties</p>
            </div> -->
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('transactions')">
                        <i class="fas fa-file-alt"></i>
                        Transactions
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('properties')">
                        <i class="fas fa-home"></i>
                        My Properties
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('appointments')">
                        <i class="fas fa-calendar"></i>
                        Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('documents')">
                        <i class="fas fa-file-alt"></i>
                        Documents
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <?php /* Dashboard removed intentionally */ // include APPPATH . 'Views/sections/dashboard.php'; 
            ?>

            <?php include APPPATH . 'Views/sections/properties.php'; ?>

            <?php include APPPATH . 'Views/sections/transactions.php'; ?>

            <?php include APPPATH . 'Views/sections/appointments.php'; ?>

            <?php include APPPATH . 'Views/sections/documents.php'; ?>
        </main>
    </div>

    <!-- Include modals and JavaScript from the original file -->
    <?php include APPPATH . 'Views/includes/modals.php'; ?>
    <?php include APPPATH . 'Views/includes/javascript.php'; ?>


    <!-- Error Handler (Load First) -->
    <script src="<?= base_url('public/asset/js/error-handler.js') ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('public/asset/js/debugbar-fix.js') ?>"></script>

    <script>
        // Fallback: expose showSection globally if scripts that define it didn't run
        if (typeof window.showSection !== 'function') {
            window.showSection = function (name) {
                try {
                    var sections = document.querySelectorAll('.content-section');
                    sections.forEach(function (el) {
                        el.classList.remove('active');
                    });
                    var el = document.getElementById(name + '-section') || document.getElementById(name);
                    if (el) {
                        el.classList.add('active');
                    }
                } catch (e) {
                    console.error('showSection fallback error:', e);
                }
            };
        }
        // Ensure Transactions section is shown by default after refresh
        document.addEventListener('DOMContentLoaded', function () {
            try {
                if (typeof showSection === 'function') {
                    showSection('transactions');
                }
            } catch (e) { }
        });
        // CSRF and Sanitization Helpers
        const csrfHeaderName = document.querySelector('meta[name="csrf-header"]')?.content || 'X-CSRF-TOKEN';
        let csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        function getCsrfHeaders(extra = {}) {
            return {
                'X-Requested-With': 'XMLHttpRequest',
                [csrfHeaderName]: csrfToken,
                ...extra
            };
        }

        function refreshCsrfFromResponse(res) {
            try {
                const newToken = res.headers.get(csrfHeaderName);
                if (newToken) {
                    csrfToken = newToken;
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', newToken);
                }
            } catch (_) { }
        }

        function escapeHTML(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Simple in-memory cache for notifications
        const notificationCache = {
            ttlMs: 30000,
            lastListAt: 0,
            list: null,
            lastCountAt: 0,
            unreadCount: null,
        };

        // Profile dropdown functionality
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdownMenu');
            const arrow = document.querySelector('.profile-dropdown-arrow');

            if (dropdown) {
                dropdown.classList.toggle('show');
                if (arrow) {
                    arrow.style.transform = dropdown.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
                }
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const dropdown = document.getElementById('profileDropdownMenu');
            const notificationDropdown = document.querySelector('.notification-dropdown');
            const notificationMenu = document.getElementById('notificationDropdownMenu');

            if (profileDropdown && !profileDropdown.contains(event.target) && dropdown) {
                dropdown.classList.remove('show');
                const arrow = document.querySelector('.profile-dropdown-arrow');
                if (arrow) {
                    arrow.style.transform = 'rotate(0deg)';
                }
            }

            // Close notification dropdown when clicking outside
            if (notificationDropdown && !notificationDropdown.contains(event.target) && notificationMenu) {
                notificationMenu.classList.remove('show');
                const bell = document.getElementById('notificationBell');
                if (bell) bell.setAttribute('aria-expanded', 'false');
            }
        });

        // Notification Bell Functions
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notificationDropdownMenu');
            const isVisible = dropdown.classList.contains('show');

            // Close other dropdowns first
            const profileMenu = document.getElementById('profileDropdownMenu');
            if (profileMenu) {
                profileMenu.classList.remove('show');
            }

            dropdown.classList.toggle('show', !isVisible);
            const bell = document.getElementById('notificationBell');
            if (bell) bell.setAttribute('aria-expanded', (!isVisible).toString());

            if (!isVisible) {
                // Load notifications when opening
                loadNotifications();

                // Add ESC to close
                const escHandler = (e) => {
                    if (e.key === 'Escape') {
                        dropdown.classList.remove('show');
                        if (bell) bell.setAttribute('aria-expanded', 'false');
                        document.removeEventListener('keydown', escHandler);
                        bell?.focus();
                    }
                };
                document.addEventListener('keydown', escHandler);
            }
        }

        function loadNotifications() {
            const notificationList = document.getElementById('notificationList');
            if (!notificationList) return;

            // Show loading
            notificationList.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                        <p class="text-muted small">Loading notifications...</p>
                    </div>
                `;

            // Fetch notifications from API with lightweight payload
            fetch('<?= base_url('owner/notifications') ?>', {
                method: 'GET',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayNotifications(data.notifications);
                        updateNotificationCount(data.unread_count);
                    } else {
                        notificationList.innerHTML = `
                            <div class="text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-2x text-muted mb-2"></i>
                                <p class="text-muted">Failed to load notifications</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    showAdvancedNotification('Error', 'Failed to load notifications', 'error', 5000);
                    notificationList.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Error loading notifications</p>
                        </div>
                    `;
                });
        }

        // Keep a fast lookup for the last fetched notifications
        const latestNotifications = new Map();

        function displayNotifications(notifications) {
            const notificationList = document.getElementById('notificationList');
            if (!notificationList) return;

            if (notifications.length === 0) {
                notificationList.innerHTML = `
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <h6>No notifications</h6>
                        <p>You're all caught up!</p>
                    </div>
                `;
                return;
            }

            let html = '';
            notifications.forEach(notification => {
                // Cache for click handling and deep-linking
                try {
                    latestNotifications.set(notification.id, notification);
                } catch (_) { }

                const iconClass = getNotificationTypeIcon(notification.type);
                const iconType = getNotificationIconType(notification.type);

                // Build enhanced message with related entity details
                let enhancedMessage = escapeHTML(notification.message);
                let entityDetails = '';

                if (notification.property) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-map-marker-alt"></i> ${escapeHTML(notification.property.address)}</div>`;
                }

                if (notification.transaction) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-file-alt"></i> ${escapeHTML(notification.transaction.code)} - ${escapeHTML(notification.transaction.status)}`;
                    if (notification.transaction.progress) {
                        entityDetails += ` (${notification.transaction.progress}% complete)`;
                    }
                    entityDetails += `</div>`;
                }

                if (notification.appointment) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-calendar"></i> ${escapeHTML(notification.appointment.date)} at ${escapeHTML(notification.appointment.time)}</div>`;
                }

                if (notification.assessment) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-clipboard-check"></i> Status: ${escapeHTML(notification.assessment.status)}`;
                    if (notification.assessment.assessed_value) {
                        entityDetails += ` - Value: ₱${parseFloat(notification.assessment.assessed_value).toLocaleString()}`;
                    }
                    entityDetails += `</div>`;
                }

                if (notification.document) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-file"></i> ${escapeHTML(notification.document.type)} - ${escapeHTML(notification.document.verification_status)}</div>`;
                }

                if (notification.assessor) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-user"></i> Assessor: ${escapeHTML(notification.assessor.name)}</div>`;
                }

                // Fallback if no embedded details but related_type/id present
                if (!entityDetails && notification.related_type) {
                    const rt = String(notification.related_type);
                    const rid = notification.related_id || '';
                    const typeIcon = {
                        'document': 'fa-file',
                        'transaction': 'fa-file-invoice-dollar',
                        'appointment': 'fa-calendar',
                        'assessment': 'fa-clipboard-check',
                        'property': 'fa-home'
                    }[rt] || 'fa-link';
                    const label = rt.charAt(0).toUpperCase() + rt.slice(1).replace('_', ' ');
                    entityDetails = `<div class="notification-meta"><i class="fas ${typeIcon}"></i> ${label} ${rid ? '#' + rid : ''}</div>`;
                }

                html += `
                    <div class="notification-item ${!notification.is_read ? 'unread' : 'read'}" onclick="handleNotificationClick(${notification.id})">
                        <div class="notification-icon ${iconType}">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="notification-content-wrapper">
                            <div class="notification-title">${escapeHTML(notification.title)}</div>
                            <div class="notification-message">${enhancedMessage}</div>
                            ${entityDetails}
                            <div class="notification-time">${escapeHTML(notification.time_ago)}</div>
                        </div>
                    </div>
                `;
            });

            notificationList.innerHTML = html;
        }

        function getNotificationTypeIcon(type) {
            const map = {
                // Generic
                'success': 'fa-check-circle',
                'info': 'fa-info-circle',
                'warning': 'fa-exclamation-triangle',
                'error': 'fa-times-circle',
                // Domain-specific
                'document_verification': 'fa-file-circle-check',
                'transaction_update': 'fa-file-invoice-dollar',
                'appointment_reminder': 'fa-calendar-check',
                'appointment_update': 'fa-calendar-alt',
                'assessment_update': 'fa-clipboard-check',
                'property_update': 'fa-home'
            };
            return map[type] || 'fa-bell';
        }

        function getNotificationTypeColor(type) {
            const map = {
                // Generic
                'success': '#10b981',
                'info': '#3b82f6',
                'warning': '#f59e0b',
                'error': '#ef4444',
                // Domain-specific accents
                'document_verification': '#0ea5e9',
                'transaction_update': '#8b5cf6',
                'appointment_reminder': '#06b6d4',
                'appointment_update': '#2563eb',
                'assessment_update': '#f59e0b',
                'property_update': '#22c55e'
            };
            return map[type] || '#6b7280';
        }

        function getNotificationIconType(type) {
            const map = {
                // Generic
                'success': 'success',
                'info': 'info',
                'warning': 'warning',
                'error': 'error',
                // Domain-specific
                'document_verification': 'document',
                'transaction_update': 'transaction',
                'appointment_reminder': 'appointment',
                'appointment_update': 'appointment',
                'assessment_update': 'info',
                'property_update': 'success',
                'system_announcement': 'info',
                'payment_reminder': 'warning'
            };
            return map[type] || 'info';
        }

        async function handleNotificationClick(notificationId) {
            console.log('🖱️ Notification clicked:', notificationId);
            try {
                // Get lightweight item for navigation hint (if available)
                const listItem = (typeof latestNotifications !== 'undefined') ? latestNotifications.get(notificationId) : null;

                console.log('📋 Fetching notification details for ID:', notificationId);

                // Fetch full details
                const res = await fetch(`<?= base_url('owner/notifications/details/') ?>${notificationId}`, {
                    method: 'GET',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                });
                refreshCsrfFromResponse(res);
                const data = await res.json();

                console.log('📄 Notification details response:', data);

                if (!data.success) throw new Error(data.message || 'Failed to load notification details');

                // Show the new notification detail modal
                showNotificationDetail(data.notification);
            } catch (err) {
                console.error('❌ Notification click failed:', err);
                showAdvancedNotification('Error', 'Failed to open notification details', 'error', 4000);
            }
        }

        function openNotificationDetailsModal(notification, details) {
            // Build a simple, informative modal
            const title = escapeHTML(notification?.title || details?.title || 'Notification');
            const message = escapeHTML(notification?.message || details?.message || '');
            const timeAgo = escapeHTML(notification?.time_ago || '');

            // contextual fields
            const parts = [];
            if (notification?.property?.address || details?.property?.full_address) {
                const address = escapeHTML(notification?.property?.address || details?.property?.full_address || '');
                parts.push(`<li><i class="fas fa-location-dot me-2"></i>${address}</li>`);
            }
            if (notification?.transaction?.code || details?.transaction?.transaction_code) {
                const code = escapeHTML(notification?.transaction?.code || details?.transaction?.transaction_code || '');
                const status = escapeHTML(notification?.transaction?.status || details?.transaction?.status || '');
                parts.push(`<li><i class="fas fa-file-invoice-dollar me-2"></i>${code} ${status ? '(' + status + ')' : ''}</li>`);
            }
            if (notification?.appointment || details?.appointment) {
                const appt = notification?.appointment || details?.appointment || {};
                const date = escapeHTML(appt.date || appt.appointment_date || '');
                const time = escapeHTML(appt.time || appt.appointment_time || '');
                const status = escapeHTML(appt.status || appt.appointment_status || '');
                parts.push(`<li><i class="fas fa-calendar me-2"></i>${date} ${time ? 'at ' + time : ''} ${status ? '(' + status + ')' : ''}</li>`);
            }
            if (notification?.assessment || details?.assessment) {
                const a = notification?.assessment || details?.assessment || {};
                const status = escapeHTML(a.status || '');
                const val = (a.assessed_value != null) ? ` - ₱${parseFloat(a.assessed_value).toLocaleString()}` : '';
                parts.push(`<li><i class="fas fa-clipboard-check me-2"></i>${status}${val}</li>`);
            }
            if (notification?.document || details?.document) {
                const d = notification?.document || details?.document || {};
                const type = escapeHTML(d.type || d.document_type || 'Document');
                const v = escapeHTML(d.verification_status || d.status || '');
                parts.push(`<li><i class="fas fa-file me-2"></i>${type} ${v ? '(' + v + ')' : ''}</li>`);
            }
            if (notification?.assessor?.name || details?.assessor_name) {
                const name = escapeHTML(notification?.assessor?.name || details?.assessor_name || '');
                parts.push(`<li><i class="fas fa-user-tie me-2"></i>Assessor: ${name}</li>`);
            }

            const metaList = parts.length ? `<ul class="mb-0 small text-secondary">${parts.join('')}</ul>` : '';

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-bell me-2"></i>${title}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2">${message}</div>
                            ${metaList}
                            ${timeAgo ? `<div class="mt-3 small text-muted"><i class=\"far fa-clock me-1\"></i>${timeAgo}</div>` : ''}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            ${buildNavigateButtonHtml(notification)}
                        </div>
                    </div>
                </div>`;
            document.body.appendChild(modal);
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
            modal.addEventListener('hidden.bs.modal', () => {
                document.body.removeChild(modal);
            });
        }

        function buildNavigateButtonHtml(notification) {
            const nav = notification?.navigate;
            if (!nav) return '';
            const label = nav.section ? `Open ${nav.section.charAt(0).toUpperCase() + nav.section.slice(1)}` : 'Open';
            return `<button type="button" class="btn btn-primary" onclick='navigateToNotification(${JSON.stringify({ id: notification?.id || null }).replace(/'/g, "&apos;")})'>${label}</button>`;
        }

        function navigateToNotification(ref) {
            try {
                const n = latestNotifications.get(ref?.id);
                const section = n?.navigate?.section;
                if (section) {
                    // Switch SPA section; avoid full page route until deep links are implemented
                    showSection(section);
                } else {
                    // Fallback to dashboard
                    showSection('dashboard');
                }
            } catch (_) {
                showSection('dashboard');
            }
            // Close any open modals
            const open = document.querySelector('.modal.show');
            if (open) bootstrap.Modal.getInstance(open).hide();
        }

        function markNotificationAsRead(notificationId) {
            // Update UI immediately - mark as read but don't remove
            const notificationItem = document.querySelector(`[onclick="handleNotificationClick(${notificationId})"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
                notificationItem.classList.add('read');
            }

            // Also update in modal if open
            const modalItem = document.querySelector(`[data-id="${notificationId}"]`);
            if (modalItem) {
                modalItem.classList.remove('unread');
                modalItem.classList.add('read');
            }

            // Send to backend
            fetch(`<?= base_url('owner/notification/mark-as-read/') ?>${notificationId}`, {
                method: 'POST',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                })
            })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateNotificationCount(data.unread_count);
                    } else {
                        console.error('Failed to mark notification as read:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
        }

        function markAllNotificationsRead() {
            // Update UI - mark all as read but don't remove
            const unreadNotifications = document.querySelectorAll('.notification-item.unread');
            unreadNotifications.forEach(item => {
                item.classList.remove('unread');
                item.classList.add('read');
            });

            // Send to backend
            fetch('<?= base_url('owner/notification/mark-all-as-read') ?>', {
                method: 'POST',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                })
            })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateNotificationCount(data.unread_count);
                        showAdvancedNotification('Success', 'All notifications marked as read', 'success', 2000);
                    } else {
                        console.error('Failed to mark all notifications as read:', data.message);
                        showAdvancedNotification('Error', 'Failed to mark all notifications as read', 'error', 3000);
                    }
                })
                .catch(error => {
                    console.error('Error marking all notifications as read:', error);
                    showAdvancedNotification('Error', 'Failed to mark all notifications as read', 'error', 3000);
                });
        }

        function updateNotificationCount(count = null) {
            if (count === null) {
                // Fetch count from API
                const now = Date.now();
                if (notificationCache.unreadCount !== null && (now - notificationCache.lastCountAt) < notificationCache.ttlMs) {
                    updateBadge(notificationCache.unreadCount);
                    return;
                }
                fetch('<?= base_url('owner/notifications/count') ?>', {
                    method: 'GET',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                    .then(response => {
                        refreshCsrfFromResponse(response);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            notificationCache.unreadCount = data.unread_count;
                            notificationCache.lastCountAt = Date.now();
                            updateBadge(data.unread_count);
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching notification count:', error);
                    });
            } else {
                updateBadge(count);
            }
        }

        function updateBadge(unreadCount) {
            const badge = document.getElementById('notificationCount');
            if (badge) {
                badge.textContent = unreadCount;
                badge.style.display = unreadCount > 0 ? 'flex' : 'none';
            }
        }

        function openNotificationsModal() {
            // Close notification dropdown
            const ndm = document.getElementById('notificationDropdownMenu');
            if (ndm) ndm.classList.remove('show');

            // Create and show notifications modal
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-bell me-2"></i>All Notifications
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary btn-sm active" onclick="filterNotifications('all')">All</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterNotifications('unread')">Unread</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterNotifications('read')">Read</button>
                                    </div>
                                    <button class="btn btn-sm btn-primary" onclick="markAllNotificationsRead()">
                                        <i class="fas fa-check-double me-1"></i>Mark All Read
                                    </button>
                                </div>
                                <div id="allNotificationsList" class="notification-list" style="max-height: 400px; overflow-y: auto;">
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <p class="text-muted mt-2">Loading all notifications...</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            // Load all notifications
            setTimeout(() => {
                loadAllNotifications();
            }, 500);

            // Remove modal when closed
            modal.addEventListener('hidden.bs.modal', function () {
                document.body.removeChild(modal);
            });
        }

        function loadAllNotifications() {
            // Fetch all notifications with enhanced details from API
            fetch('<?= base_url('owner/notifications/all') ?>?with_details=1', {
                method: 'GET',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                })
            })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displayAllNotifications(data.notifications);
                    } else {
                        document.getElementById('allNotificationsList').innerHTML = `
                            <div class="text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                                <h5>Failed to load notifications</h5>
                                <p class="text-muted">${data.message}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error loading all notifications:', error);
                    document.getElementById('allNotificationsList').innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                            <h5>Error loading notifications</h5>
                            <p class="text-muted">Please try again later</p>
                        </div>
                    `;
                });
        }

        function displayAllNotifications(notifications) {
            const container = document.getElementById('allNotificationsList');
            if (!container) return;

            if (notifications.length === 0) {
                container.innerHTML = `
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <h6>No notifications</h6>
                        <p>You're all caught up!</p>
                    </div>
                `;
                return;
            }

            let html = '';
            notifications.forEach(notification => {
                // Cache for click handling
                try {
                    latestNotifications.set(notification.id, notification);
                } catch (_) { }

                const iconClass = getNotificationTypeIcon(notification.type);
                const iconType = getNotificationIconType(notification.type);
                const title = escapeHTML(notification.title);
                const message = escapeHTML(notification.message);
                const timeAgo = escapeHTML(notification.time_ago);

                // Build enhanced message with related entity details
                let entityDetails = '';
                if (notification.property) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-map-marker-alt"></i> ${escapeHTML(notification.property.address)}</div>`;
                }
                if (notification.transaction) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-file-alt"></i> ${escapeHTML(notification.transaction.code)} - ${escapeHTML(notification.transaction.status)}</div>`;
                }
                if (notification.appointment) {
                    entityDetails += `<div class="notification-meta"><i class="fas fa-calendar"></i> ${escapeHTML(notification.appointment.date)} at ${escapeHTML(notification.appointment.time)}</div>`;
                }

                html += `
                    <div class="notification-item ${!notification.is_read ? 'unread' : 'read'}" data-id="${notification.id}" onclick="handleNotificationClick(${notification.id})">
                        <div class="notification-icon ${iconType}">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="notification-content-wrapper">
                            <div class="notification-title">${title}</div>
                            <div class="notification-message">${message}</div>
                            ${entityDetails}
                            <div class="notification-time">${timeAgo}</div>
                        </div>
                        <div class="notification-actions" onclick="event.stopPropagation()">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    ${!notification.is_read ? '<li><a class="dropdown-item" href="#" onclick="markNotificationAsRead(' + notification.id + ')"><i class="fas fa-check me-2"></i>Mark as read</a></li>' : '<li><a class="dropdown-item" href="#" onclick="markNotificationAsUnread(' + notification.id + ')"><i class="fas fa-envelope me-2"></i>Mark as unread</a></li>'}
                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteNotification(' + notification.id + ')"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function filterNotifications(filter) {
            // Update button states
            document.querySelectorAll('.btn-group .btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filter notifications
            const notifications = document.querySelectorAll('#allNotificationsList .notification-item');
            notifications.forEach(notification => {
                const isUnread = notification.classList.contains('unread');

                switch (filter) {
                    case 'unread':
                        notification.style.display = isUnread ? 'flex' : 'none';
                        break;
                    case 'read':
                        notification.style.display = !isUnread ? 'flex' : 'none';
                        break;
                    default:
                        notification.style.display = 'flex';
                }
            });
        }

        function markNotificationAsUnread(notificationId) {
            // Update UI immediately - mark as unread
            const notificationItem = document.querySelector(`[onclick="handleNotificationClick(${notificationId})"]`);
            if (notificationItem) {
                notificationItem.classList.remove('read');
                notificationItem.classList.add('unread');
            }

            // Also update in modal if open
            const modalItem = document.querySelector(`[data-id="${notificationId}"]`);
            if (modalItem) {
                modalItem.classList.remove('read');
                modalItem.classList.add('unread');
            }

            // Send to backend (we'll need to create this endpoint)
            fetch(`<?= base_url('owner/notification/mark-as-unread/') ?>${notificationId}`, {
                method: 'POST',
                headers: getCsrfHeaders({
                    'Content-Type': 'application/json'
                })
            })
                .then(response => {
                    refreshCsrfFromResponse(response);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateNotificationCount(data.unread_count);
                        showAdvancedNotification('Success', 'Notification marked as unread', 'success', 2000);
                    } else {
                        console.error('Failed to mark notification as unread:', data.message);
                        showAdvancedNotification('Error', 'Failed to mark as unread', 'error', 3000);
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as unread:', error);
                    showAdvancedNotification('Error', 'Failed to mark as unread', 'error', 3000);
                });
        }

        function deleteNotification(notificationId) {
            if (confirm('Are you sure you want to delete this notification?')) {
                // Send to backend
                fetch(`<?= base_url('owner/notification/delete/') ?>${notificationId}`, {
                    method: 'DELETE',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    })
                })
                    .then(response => {
                        refreshCsrfFromResponse(response);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Remove from UI
                            const notifications = document.querySelectorAll(`[data-id="${notificationId}"]`);
                            notifications.forEach(notification => {
                                notification.remove();
                            });

                            // Update count
                            updateNotificationCount(data.unread_count);

                            // Show confirmation
                            showAdvancedNotification('Success', 'Notification deleted', 'success', 2000);
                        } else {
                            showAdvancedNotification('Error', data.message || 'Failed to delete notification', 'error', 3000);
                        }
                    })
                    .catch(error => {
                        console.error('Error deleting notification:', error);
                        showAdvancedNotification('Error', 'Failed to delete notification', 'error', 3000);
                    });
            }
        }

        // Initialize notifications on page load
        document.addEventListener('DOMContentLoaded', function () {
            // Load initial notification count
            updateNotificationCount();

            // Simulate periodic notification checks (every 30 seconds)
            setInterval(() => {
                updateNotificationCount();
            }, 30000);

            const bell = document.getElementById('notificationBell');
            if (bell) bell.addEventListener('click', function (e) {
                // Prevent the global document click handler from immediately closing the menu
                e.stopPropagation();
                toggleNotificationDropdown();
            });

            // Prevent clicks inside the dropdown menu from bubbling to the document and closing it
            const ndm = document.getElementById('notificationDropdownMenu');
            if (ndm) ndm.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        });

        function viewAllNotifications() {
            openNotificationsModal();
        }

        // Profile dropdown functions
        function openProfileSettings() {
            // Close dropdown first
            toggleProfileDropdown();

            // Create and show profile settings modal
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content profile-modal">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-user-edit me-2"></i>Edit Profile
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="profileForm">
                                <!-- Profile Section -->
                                <div class="profile-section mb-4">
                                    <div class="section-header">
                                        <h6 class="section-title">
                                            <i class="fas fa-user text-primary me-2"></i>Profile Information
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-lg-3 text-center">
                                            <div class="profile-picture-section">
                                                <div class="current-profile-picture" id="currentProfilePicture">
                                                    <?php if (!empty($user['profile_picture'])): ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <img src="<?= base_url('uploads/profile_pictures/' . $user['profile_picture']) ?>" alt="Profile Picture" class="profile-img">
                                                    <?php else: ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="profile-avatar-large">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                    <?php endif; ?>
                                                    <div class="profile-picture-overlay">
                                                        <i class="fas fa-camera"></i>
                                                        <span>Change Photo</span>
                                                    </div>
                                                </div>
                                                <input type="file" id="profilePictureInput" accept="image/*" style="display: none;">
                                                <div class="picture-actions mt-2">
                                                    <button type="button" class="btn btn-sm btn-primary" onclick="selectProfilePicture()">
                                                        <i class="fas fa-upload me-1"></i>Upload
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger ms-1" onclick="removeProfilePicture()">
                                                        <i class="fas fa-trash me-1"></i>Remove
                                                    </button>
                                                </div>
                                                <small class="text-muted d-block mt-1">PNG/JPEG, max 5MB</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-9">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">First Name *</label>
                                                    <input type="text" class="form-control" id="firstName" value="<?= esc($user['firstname']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Last Name *</label>
                                                    <input type="text" class="form-control" id="lastName" value="<?= esc($user['lastname']) ?>" required>
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="form-label fw-semibold">Email Address *</label>
                                                    <input type="email" class="form-control" id="email" value="<?= esc($user['email']) ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Username</label>
                                                    <input type="text" class="form-control bg-light" value="<?= esc($user['username'] ?? '') ?>" readonly>
                                                    <small class="text-muted">Cannot be changed</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Role</label>
                                                    <div class="form-control bg-light d-flex align-items-center">
                                                        <span class="badge bg-primary"><?= esc(ucfirst($user['role'] ?? 'owner')) ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Status</label>
                                                    <div class="form-control bg-light d-flex align-items-center">
                                                        <span class="badge bg-success"><?= esc(ucfirst($user['status'] ?? 'active')) ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Member Since</label>
                                                    <div class="form-control bg-light">
                                                        <?= !empty($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : 'N/A' ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Section -->
                                <div class="profile-section mb-4">
                                    <div class="section-header">
                                        <h6 class="section-title">
                                            <i class="fas fa-address-book text-info me-2"></i>Contact Information
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Primary Phone</label>
                                            <input type="tel" class="form-control" id="phone" value="<?= esc($user['phone'] ?? '') ?>" placeholder="+63 9XX XXX XXXX">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Alternate Phone</label>
                                            <input type="tel" class="form-control" id="altPhone" value="<?= esc($user['alt_phone'] ?? '') ?>" placeholder="Optional alternate number">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Address Line 1</label>
                                            <input type="text" class="form-control" id="addressLine1" value="<?= esc($user['address_line1'] ?? '') ?>" placeholder="House/Unit Number, Street Name">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Address Line 2</label>
                                            <input type="text" class="form-control" id="addressLine2" value="<?= esc($user['address_line2'] ?? '') ?>" placeholder="Subdivision, Village, etc. (Optional)">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Barangay</label>
                                            <input type="text" class="form-control" id="barangay" value="<?= esc($user['barangay'] ?? '') ?>" placeholder="Barangay">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">City/Municipality</label>
                                            <input type="text" class="form-control" id="city" value="<?= esc($user['city'] ?? 'Iriga City') ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold">Province</label>
                                            <input type="text" class="form-control" id="province" value="<?= esc($user['province'] ?? 'Camarines Sur') ?>">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label fw-semibold">ZIP</label>
                                            <input type="text" class="form-control" id="zip" value="<?= esc($user['zip'] ?? '') ?>" placeholder="4431">
                                        </div>
                                    </div>
                                </div>

                                <!-- Preferences Section -->
                                <div class="profile-section">
                                    <div class="section-header">
                                        <h6 class="section-title">
                                            <i class="fas fa-cog text-warning me-2"></i>Preferences & Settings
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Language Preference</label>
                                            <select class="form-select" id="language">
                                                <option value="en" <?= ($user['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                                                <option value="tl" <?= ($user['language'] ?? 'en') === 'tl' ? 'selected' : '' ?>>Filipino (Tagalog)</option>
                                                <option value="es" <?= ($user['language'] ?? 'en') === 'es' ? 'selected' : '' ?>>Español (Spanish)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Time Zone</label>
                                            <select class="form-select" id="timezone">
                                                <option value="Asia/Manila" selected>Philippines (GMT+8)</option>
                                                <option value="UTC">UTC (GMT+0)</option>
                                                <option value="Asia/Tokyo">Japan (GMT+9)</option>
                                                <option value="America/New_York">Eastern US (GMT-5)</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold mb-3">Notification Preferences</label>
                                            <div class="notification-settings">
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" id="prefEmailNotif" <?= !isset($user['pref_email_notif']) || $user['pref_email_notif'] ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="prefEmailNotif">
                                                        <strong>Email Notifications</strong>
                                                        <small class="d-block text-muted">Receive updates via email</small>
                                                    </label>
                                                </div>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" id="prefSmsNotif" <?= !empty($user['pref_sms_notif']) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="prefSmsNotif">
                                                        <strong>SMS Notifications</strong>
                                                        <small class="d-block text-muted">Receive critical updates via SMS</small>
                                                    </label>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="prefAppointmentReminder" <?= !empty($user['pref_appointment_reminder']) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="prefAppointmentReminder">
                                                        <strong>Appointment Reminders</strong>
                                                        <small class="d-block text-muted">Get reminded about upcoming appointments</small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="saveProfileChanges()">
                                <i class="fas fa-save me-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            // Add click event listener to profile picture after modal is shown
            setTimeout(() => {
                const profilePictureContainer = document.getElementById('currentProfilePicture');
                if (profilePictureContainer) {
                    profilePictureContainer.addEventListener('click', selectProfilePicture);
                }
            }, 100);

            // Remove modal from DOM when closed
            modal.addEventListener('hidden.bs.modal', function () {
                document.body.removeChild(modal);
            });
        }

        function openSettings() {
            toggleProfileDropdown();

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-cog me-2"></i>Settings
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="settings-section">
                                <h6>Notification Preferences</h6>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                    <label class="form-check-label" for="emailNotifications">Email Notifications</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="smsNotifications">
                                    <label class="form-check-label" for="smsNotifications">SMS Notifications</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="appointmentReminders" checked>
                                    <label class="form-check-label" for="appointmentReminders">Appointment Reminders</label>
                                </div>
                            </div>
                            <hr>
                            <div class="settings-section">
                                <h6>Privacy Settings</h6>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="publicProfile">
                                    <label class="form-check-label" for="publicProfile">Public Profile</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="shareData">
                                    <label class="form-check-label" for="shareData">Share Data for Analytics</label>
                                </div>
                            </div>
                            <hr>
                            <div class="settings-section">
                                <h6><i class="fas fa-shield-alt me-2"></i>Security</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <button class="btn btn-outline-primary w-100 mb-2" onclick="openChangePasswordModal()">
                                            <i class="fas fa-key me-2"></i>Change Password
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-outline-success w-100 mb-2" onclick="enable2FA()">
                                            <i class="fas fa-mobile-alt me-2"></i>Enable 2FA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="saveSettings()">Save Settings</button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            modal.addEventListener('hidden.bs.modal', function () {
                document.body.removeChild(modal);
            });
        }

        function openChangePasswordModal() {
            toggleProfileDropdown();

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-key me-2"></i>Change Password
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="changePasswordForm">
                                <div class="row g-4">
                                    <div class="col-md-7">
                                        <div class="mb-3">
                                            <label for="currentPassword" class="form-label">
                                                <i class="fas fa-lock me-1"></i>Current Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="currentPassword" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('currentPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="newPassword" class="form-label">
                                                <i class="fas fa-key me-1"></i>New Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="newPassword" required 
                                                       minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[@$!%*?&])[A-Za-z\\d@$!%*?&]{8,}$">
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('newPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="password-strength mt-2">
                                                <div class="progress" style="height: 6px;">
                                                    <div id="passwordStrengthBar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                                </div>
                                                <small id="passwordStrengthText" class="text-muted">Enter a password to see strength</small>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">
                                                <i class="fas fa-check-circle me-1"></i>Confirm New Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="confirmPassword" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('confirmPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div id="passwordMatchMessage" class="form-text"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="p-3 border rounded-3" style="background: var(--bg-secondary);">
                                            <h6 class="mb-2"><i class="fas fa-shield-alt me-2"></i>Password requirements</h6>
                                            <ul class="list-unstyled small mb-0" id="passwordRequirements">
                                                <li class="mb-1" data-req="length"><i class="far fa-circle me-2"></i>At least 8 characters</li>
                                                <li class="mb-1" data-req="lower"><i class="far fa-circle me-2"></i>One lowercase letter</li>
                                                <li class="mb-1" data-req="upper"><i class="far fa-circle me-2"></i>One uppercase letter</li>
                                                <li class="mb-1" data-req="number"><i class="far fa-circle me-2"></i>One number</li>
                                                <li class="mb-1" data-req="special"><i class="far fa-circle me-2"></i>One special character (@$!%*?&)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button id="changePasswordSubmit" type="button" class="btn btn-primary" onclick="submitPasswordChange()" disabled>
                                <i class="fas fa-save me-1"></i>Change Password
                            </button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            // Add password validation listeners
            const newPasswordInput = modal.querySelector('#newPassword');
            const confirmPasswordInput = modal.querySelector('#confirmPassword');
            const currentPasswordInput = modal.querySelector('#currentPassword');
            const submitBtn = modal.querySelector('#changePasswordSubmit');

            newPasswordInput.addEventListener('input', function () {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
                updateSubmitState();
            });

            confirmPasswordInput.addEventListener('input', function () {
                checkPasswordMatch();
                updateSubmitState();
            });

            currentPasswordInput.addEventListener('input', updateSubmitState);

            modal.addEventListener('hidden.bs.modal', function () {
                document.body.removeChild(modal);
            });
        }

        function openHelp() {
            toggleProfileDropdown();

            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-question-circle me-2"></i>Help & Support
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="help-section">
                                        <h6><i class="fas fa-book me-2"></i>User Guide</h6>
                                        <ul class="list-unstyled">
                                            <li><a href="#" class="text-decoration-none">Getting Started</a></li>
                                            <li><a href="#" class="text-decoration-none">Managing Properties</a></li>
                                            <li><a href="#" class="text-decoration-none">Booking Appointments</a></li>
                                            <li><a href="#" class="text-decoration-none">Tracking Applications</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="help-section">
                                        <h6><i class="fas fa-phone me-2"></i>Contact Information</h6>
                                        <p><strong>City Assessor's Office</strong><br>
                                        Iriga City Hall<br>
                                        Phone: (054) 299-8888<br>
                                        Email: assessor@irigacity.gov.ph</p>
                                        
                                        <h6><i class="fas fa-clock me-2"></i>Office Hours</h6>
                                        <p>Monday - Friday: 8:00 AM - 5:00 PM<br>
                                        Saturday: 8:00 AM - 12:00 PM</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="help-section">
                                <h6><i class="fas fa-envelope me-2"></i>Send us a Message</h6>
                                <form id="helpForm">
                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <select class="form-select">
                                            <option>General Inquiry</option>
                                            <option>Technical Support</option>
                                            <option>Property Assessment</option>
                                            <option>Account Issues</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message</label>
                                        <textarea class="form-control" rows="4" placeholder="Describe your issue or question..."></textarea>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="sendHelpMessage()">Send Message</button>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();

            modal.addEventListener('hidden.bs.modal', function () {
                document.body.removeChild(modal);
            });
        }

        function confirmLogout() {
            toggleProfileDropdown();

            if (confirm('Are you sure you want to logout?')) {
                // Show loading state
                const loadingToast = document.createElement('div');
                loadingToast.className = 'toast position-fixed top-0 end-0 m-3';
                loadingToast.innerHTML = `
                    <div class="toast-body d-flex align-items-center">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        Logging out...
                    </div>
                `;
                document.body.appendChild(loadingToast);
                const toast = new bootstrap.Toast(loadingToast);
                toast.show();

                // Redirect to logout
                setTimeout(() => {
                    window.location.href = '<?= base_url('auth/logout') ?>';
                }, 1000);
            }
        }

        // Profile picture functions
        function selectProfilePicture() {
            const input = document.getElementById('profilePictureInput');
            input.onchange = function (event) {
                const file = event.target.files[0];
                if (file) {
                    handleProfilePictureUpload(file);
                }
            };
            input.click();
        }

        function handleProfilePictureUpload(file) {
            // Validate file type - only PNG and JPEG allowed
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                showAdvancedNotification(
                    'Invalid File Format',
                    'Please select a PNG or JPEG image file only.',
                    'error',
                    4000
                );
                return;
            }

            // Validate file size (5MB max)
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes
            if (file.size > maxSize) {
                showAdvancedNotification(
                    'File Too Large',
                    'Profile picture must be less than 5MB in size.',
                    'error',
                    4000
                );
                return;
            }

            // Show success notification for valid file
            showAdvancedNotification(
                'Processing Image',
                'Preparing your profile picture for upload...',
                'info',
                2000
            );

            // Show loading state
            const container = document.getElementById('currentProfilePicture');
            const originalContent = container.innerHTML;

            container.innerHTML = `
                <div class="profile-avatar-large loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;

            // Create preview
            const reader = new FileReader();
            reader.onload = function (e) {
                // Update preview
                container.innerHTML = `
                    <img src="${e.target.result}" alt="Profile Picture" class="profile-img">
                    <div class="profile-picture-overlay">
                        <i class="fas fa-camera"></i>
                        <span>Change Photo</span>
                    </div>
                `;

                // Store the file data for later upload
                window.pendingProfilePicture = {
                    file: file,
                    dataUrl: e.target.result
                };

                showAdvancedNotification(
                    'Image Ready',
                    'Profile picture is ready for upload. Click "Save Changes" to confirm.',
                    'success',
                    3000
                );
            };

            reader.onerror = function () {
                container.innerHTML = originalContent;
                showAdvancedNotification(
                    'Upload Error',
                    'Failed to process the image file. Please try again.',
                    'error',
                    3000
                );
            };

            reader.readAsDataURL(file);
        }

        async function removeProfilePicture() {
            if (confirm('Are you sure you want to remove your profile picture?')) {
                try {
                    showAdvancedNotification(
                        'Removing Picture',
                        'Please wait while we remove your profile picture...',
                        'info',
                        2000
                    );

                    const response = await fetch('<?= base_url('owner/remove-profile-picture') ?>', {
                        method: 'DELETE',
                        headers: getCsrfHeaders({
                            'Content-Type': 'application/json'
                        })
                    });
                    refreshCsrfFromResponse(response);
                    const data = await response.json();

                    if (data.success) {
                        // Update profile picture display to show initials
                        updateProfilePictureDisplay(null);

                        showAdvancedNotification(
                            'Picture Removed',
                            'Your profile picture has been removed successfully!',
                            'success',
                            3000
                        );
                    } else {
                        throw new Error(data.message || 'Failed to remove profile picture');
                    }
                } catch (error) {
                    console.error('Remove profile picture error:', error);
                    showAdvancedNotification(
                        'Removal Failed',
                        `Failed to remove profile picture: ${error.message}`,
                        'error',
                        4000
                    );
                }
            }
        }

        // Function to update profile picture display across all UI elements
        function updateProfilePictureDisplay(filename) {
            const baseUrl = '<?= base_url("uploads/profile_pictures/") ?>';
            const imageUrl = filename ? `${baseUrl}${filename}` : null;
            const initials = '<?= strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)) ?>';

            // Update header avatar
            const headerAvatar = document.getElementById('headerProfileAvatar');
            if (headerAvatar) {
                if (imageUrl) {
                    headerAvatar.innerHTML = `<img src="${imageUrl}" alt="Profile Picture" class="avatar-img">`;
                } else {
                    headerAvatar.innerHTML = `${initials}`;
                }
            }

            // Update dropdown avatar
            const dropdownAvatar = document.getElementById('dropdownProfileAvatar');
            if (dropdownAvatar) {
                if (imageUrl) {
                    dropdownAvatar.innerHTML = `<img src="${imageUrl}" alt="Profile Picture" class="avatar-img">`;
                } else {
                    dropdownAvatar.innerHTML = initials;
                }
            }

            // Update profile settings modal
            const currentProfilePicture = document.getElementById('currentProfilePicture');
            if (currentProfilePicture) {
                if (imageUrl) {
                    currentProfilePicture.innerHTML = `
                        <img src="${imageUrl}" alt="Profile Picture" class="profile-img">
                        <div class="profile-picture-overlay">
                            <i class="fas fa-camera"></i>
                            <span>Change Photo</span>
                        </div>
                    `;
                } else {
                    currentProfilePicture.innerHTML = `
                        <div class="profile-avatar-large">
                            ${initials}
                        </div>
                        <div class="profile-picture-overlay">
                            <i class="fas fa-camera"></i>
                            <span>Change Photo</span>
                        </div>
                    `;
                }
            }
        }

        async function uploadProfilePicture(file) {
            const formData = new FormData();
            formData.append('profile_picture', file);
            formData.append('user_id', '<?= $user['user_id'] ?? '' ?>');

            try {
                showAdvancedNotification(
                    'Uploading Image',
                    'Please wait while we upload your profile picture...',
                    'info',
                    2000
                );

                const response = await fetch('<?= base_url('owner/upload-profile-picture') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: getCsrfHeaders()
                });
                refreshCsrfFromResponse(response);
                const data = await response.json();

                if (data.success) {
                    // Update profile picture display across all UI elements
                    updateProfilePictureDisplay(data.filename);

                    showAdvancedNotification(
                        'Upload Successful',
                        'Your profile picture has been updated successfully!',
                        'success',
                        3000
                    );
                    return data.filename;
                } else {
                    throw new Error(data.message || 'Upload failed');
                }
            } catch (error) {
                console.error('Upload error:', error);
                showAdvancedNotification(
                    'Upload Failed',
                    `Failed to upload profile picture: ${error.message}`,
                    'error',
                    4000
                );
                return null;
            }
        }

        // Helper functions for settings modal
        function saveProfileChanges() {
            // Collect all form data
            const formData = {
                // Profile Information
                firstName: document.getElementById('firstName').value.trim(),
                lastName: document.getElementById('lastName').value.trim(),
                email: document.getElementById('email').value.trim(),

                // Contact Information
                phone: document.getElementById('phone')?.value.trim() || '',
                altPhone: document.getElementById('altPhone')?.value.trim() || '',
                addressLine1: document.getElementById('addressLine1')?.value.trim() || '',
                addressLine2: document.getElementById('addressLine2')?.value.trim() || '',
                barangay: document.getElementById('barangay')?.value.trim() || '',
                city: document.getElementById('city')?.value.trim() || '',
                province: document.getElementById('province')?.value.trim() || '',
                zip: document.getElementById('zip')?.value.trim() || '',

                // Preferences
                language: document.getElementById('language')?.value || 'en',
                timezone: document.getElementById('timezone')?.value || 'Asia/Manila',
                prefEmailNotif: document.getElementById('prefEmailNotif')?.checked ?? true,
                prefSmsNotif: document.getElementById('prefSmsNotif')?.checked ?? false,
                prefAppointmentReminder: document.getElementById('prefAppointmentReminder')?.checked ?? false
            };

            // Validate required fields
            const requiredFields = [{
                field: 'firstName',
                name: 'First Name'
            },
            {
                field: 'lastName',
                name: 'Last Name'
            },
            {
                field: 'email',
                name: 'Email Address'
            }
            ];

            for (const {
                field,
                name
            }
                of requiredFields) {
                if (!formData[field]) {
                    showAdvancedNotification(
                        'Validation Error',
                        `${name} is required and cannot be empty.`,
                        'error',
                        4000
                    );
                    return;
                }
            }

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(formData.email)) {
                showAdvancedNotification(
                    'Invalid Email',
                    'Please enter a valid email address format.',
                    'error',
                    4000
                );
                return;
            }

            // Validate phone number format if provided
            if (formData.phone) {
                const phoneRegex = /^(\+63|63|0)?[9]\d{9}$/;
                if (!phoneRegex.test(formData.phone.replace(/[\s\-\(\)]/g, ''))) {
                    showAdvancedNotification(
                        'Invalid Phone Number',
                        'Please enter a valid Philippine mobile number (e.g., +639XXXXXXXXX).',
                        'error',
                        4000
                    );
                    return;
                }
            }

            // Show loading state
            const saveButton = document.querySelector('.modal-footer .btn-primary');
            const originalText = saveButton.innerHTML;
            saveButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving Changes...';
            saveButton.disabled = true;

            // Handle profile picture upload and form submission
            const handleProfileUpdate = async () => {
                try {
                    // Handle profile picture upload if there's a pending upload
                    if (window.pendingProfilePicture) {
                        const filename = await uploadProfilePicture(window.pendingProfilePicture.file);
                        if (filename) {
                            formData.profile_picture = filename;
                        }
                    } else if (window.removeProfilePicture) {
                        formData.remove_profile_picture = true;
                    }

                    // Send profile data to backend
                    const response = await fetch('<?= base_url('owner/update-profile') ?>', {
                        method: 'POST',
                        headers: getCsrfHeaders({
                            'Content-Type': 'application/json'
                        }),
                        body: JSON.stringify(formData)
                    });
                    refreshCsrfFromResponse(response);
                    const data = await response.json();

                    if (data.success) {
                        // Clear pending uploads
                        window.pendingProfilePicture = null;
                        window.removeProfilePicture = false;

                        // Show success message
                        showAdvancedNotification(
                            'Profile Updated Successfully',
                            'Your profile information has been saved and updated across the system.',
                            'success',
                            5000
                        );

                        // Close modal
                        const modal = document.querySelector('.modal.show');
                        if (modal) {
                            bootstrap.Modal.getInstance(modal).hide();
                        }

                        // Update header profile info
                        updateHeaderProfile(formData);

                    } else {
                        throw new Error(data.message || 'Failed to update profile');
                    }
                } catch (error) {
                    console.error('Profile update error:', error);
                    showAdvancedNotification(
                        'Update Failed',
                        `Failed to update profile: ${error.message}. Please try again.`,
                        'error',
                        6000
                    );
                } finally {
                    // Reset button state
                    saveButton.innerHTML = originalText;
                    saveButton.disabled = false;
                }
            };

            handleProfileUpdate();
        }

        function updateHeaderProfile(profileData) {
            // Update header user info
            const userNameElements = document.querySelectorAll('.user-name, .dropdown-name');
            userNameElements.forEach(element => {
                element.textContent = `${profileData.firstName} ${profileData.lastName}`;
            });

            // Update email in dropdown
            const emailElement = document.querySelector('.dropdown-email');
            if (emailElement) {
                emailElement.textContent = profileData.email;
            }

            // Update avatars if profile picture was changed
            if (profileData.profile_picture) {
                const avatars = document.querySelectorAll('.user-avatar, .dropdown-avatar');
                const uploadsBase = '<?= rtrim(base_url("uploads/profile_pictures/"), "/") ?>/';
                avatars.forEach(avatar => {
                    avatar.innerHTML = `<img src="${uploadsBase}${profileData.profile_picture}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
                });
            } else if (profileData.remove_profile_picture) {
                const avatars = document.querySelectorAll('.user-avatar, .dropdown-avatar');
                const initials = profileData.firstName.charAt(0).toUpperCase() + profileData.lastName.charAt(0).toUpperCase();
                avatars.forEach(avatar => {
                    avatar.innerHTML = initials;
                });
            }
        }

        function saveSettings() {
            const settings = {
                emailNotifications: document.getElementById('emailNotifications').checked,
                smsNotifications: document.getElementById('smsNotifications').checked,
                appointmentReminders: document.getElementById('appointmentReminders').checked,
                publicProfile: document.getElementById('publicProfile').checked,
                shareData: document.getElementById('shareData').checked
            };

            // Settings saved - debug info removed for production
            showToast('Settings saved successfully!', 'success');

            const modal = document.querySelector('.modal.show');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        function changePassword() {
            // Implementation for password change
            // Password change dialog initiated
            showToast('Password change feature coming soon!', 'info');
        }

        function enable2FA() {
            // Implementation for 2FA setup
            // 2FA setup initiated
            showToast('Two-factor authentication setup coming soon!', 'info');
        }

        function sendHelpMessage() {
            // Implementation for sending help message
            // Help message being sent
            showToast('Message sent successfully! We will respond within 24 hours.', 'success');

            const modal = document.querySelector('.modal.show');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        // Enhanced Bootstrap Toast notification helper
        function showToast(message, type = 'info', title = null, duration = 5000) {
            const toastId = 'toast-' + Date.now();
            const toastContainer = document.getElementById('toast-container') || createToastContainer();

            const typeConfig = {
                success: { bg: 'bg-success', icon: 'fas fa-check-circle', color: '#28a745' },
                error: { bg: 'bg-danger', icon: 'fas fa-exclamation-circle', color: '#dc3545' },
                warning: { bg: 'bg-warning', icon: 'fas fa-exclamation-triangle', color: '#ffc107' },
                info: { bg: 'bg-info', icon: 'fas fa-info-circle', color: '#17a2b8' },
                primary: { bg: 'bg-primary', icon: 'fas fa-bell', color: '#007bff' }
            };

            const config = typeConfig[type] || typeConfig.info;

            const toastHtml = `
                <div class="toast ${config.bg} text-white" id="${toastId}" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header ${config.bg} text-white border-0">
                        <i class="${config.icon} me-2" style="color: white;"></i>
                        <strong class="me-auto">${title || type.charAt(0).toUpperCase() + type.slice(1)}</strong>
                        <small class="text-white-50">Just now</small>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                <div class="toast-body">
                    ${message}
                    </div>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHtml);

            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                autohide: true,
                delay: duration
            });

            toast.show();

            toastElement.addEventListener('hidden.bs.toast', function () {
                this.remove();
            });
        }

        // Create toast container if it doesn't exist
        function createToastContainer() {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '1055';
            document.body.appendChild(container);
            return container;
        }

        // Enhanced notification system using Bootstrap toasts
        function showAdvancedNotification(title, message, type = 'info', duration = 5000) {
            showToast(message, type, title, duration);
        }

        function createNotificationCenter() {
            const center = document.createElement('div');
            center.id = 'notificationCenter';
            center.style.cssText = `
                position: fixed;
                top: 1rem;
                right: 1rem;
                z-index: 1050;
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                max-width: 400px;
                pointer-events: none;
            `;
            document.body.appendChild(center);
            return center;
        }

        function getNotificationIcon(type) {
            const icons = {
                'success': 'fa-check-circle',
                'error': 'fa-exclamation-circle',
                'warning': 'fa-exclamation-triangle',
                'info': 'fa-info-circle'
            };
            return icons[type] || icons.info;
        }

        function getNotificationColor(type) {
            const colors = {
                'success': '#10b981',
                'error': '#ef4444',
                'warning': '#f59e0b',
                'info': '#3b82f6'
            };
            return colors[type] || colors.info;
        }

        // Initialize theme from localStorage
        // ============================================================================
        // Additional security functions for settings
        function enable2FA() {
            showAdvancedNotification('Feature Coming Soon', '2FA setup will be implemented in the next version', 'info', 5000);
        }

        // ============================================================================
        // CHANGE PASSWORD MODAL FUNCTIONS
        // ============================================================================

        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const button = input.nextElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');

            let strength = 0;
            let strengthLabel = '';
            let color = '';

            // Check password criteria
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[@$!%*?&]/.test(password)) strength++;

            // Set strength label and color
            switch (strength) {
                case 0:
                case 1:
                    strengthLabel = 'Very Weak';
                    color = '#dc3545';
                    break;
                case 2:
                    strengthLabel = 'Weak';
                    color = '#fd7e14';
                    break;
                case 3:
                    strengthLabel = 'Fair';
                    color = '#ffc107';
                    break;
                case 4:
                    strengthLabel = 'Good';
                    color = '#20c997';
                    break;
                case 5:
                    strengthLabel = 'Strong';
                    color = '#198754';
                    break;
            }

            const percentage = (strength / 5) * 100;
            strengthBar.style.width = percentage + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = strengthLabel;
            strengthText.style.color = color;

            // Update requirements checklist icons/colors if present
            const reqMap = {
                length: password.length >= 8,
                lower: /[a-z]/.test(password),
                upper: /[A-Z]/.test(password),
                number: /\d/.test(password),
                special: /[@$!%*?&]/.test(password)
            };
            Object.entries(reqMap).forEach(([key, ok]) => {
                const li = document.querySelector(`#passwordRequirements [data-req="${key}"]`);
                if (!li) return;
                const icon = li.querySelector('i');
                if (ok) {
                    icon.className = 'far fa-check-circle text-success me-2';
                    li.classList.add('text-success');
                } else {
                    icon.className = 'far fa-circle me-2';
                    li.classList.remove('text-success');
                }
            });
        }

        function checkPasswordMatch() {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const messageElement = document.getElementById('passwordMatchMessage');

            if (confirmPassword === '') {
                messageElement.textContent = '';
                return;
            }

            if (newPassword === confirmPassword) {
                messageElement.textContent = '✓ Passwords match';
                messageElement.style.color = '#198754';
            } else {
                messageElement.textContent = '✗ Passwords do not match';
                messageElement.style.color = '#dc3545';
            }
        }

        function updateSubmitState() {
            const currentPassword = document.getElementById('currentPassword')?.value || '';
            const newPassword = document.getElementById('newPassword')?.value || '';
            const confirmPassword = document.getElementById('confirmPassword')?.value || '';
            const submitBtn = document.getElementById('changePasswordSubmit');

            const valid = Boolean(
                currentPassword &&
                newPassword &&
                confirmPassword &&
                newPassword === confirmPassword &&
                newPassword.length >= 8 &&
                /[a-z]/.test(newPassword) &&
                /[A-Z]/.test(newPassword) &&
                /\d/.test(newPassword) &&
                /[@$!%*?&]/.test(newPassword)
            );
            if (submitBtn) submitBtn.disabled = !valid;
        }

        async function submitPasswordChange() {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Validate inputs
            if (!currentPassword || !newPassword || !confirmPassword) {
                showAdvancedNotification('Validation Error', 'Please fill in all password fields', 'warning', 5000);
                return;
            }

            if (newPassword !== confirmPassword) {
                showAdvancedNotification('Validation Error', 'New password and confirmation do not match', 'warning', 5000);
                return;
            }

            // Check password strength
            if (newPassword.length < 8 ||
                !/[a-z]/.test(newPassword) ||
                !/[A-Z]/.test(newPassword) ||
                !/\d/.test(newPassword) ||
                !/[@$!%*?&]/.test(newPassword)) {
                showAdvancedNotification('Validation Error', 'Password does not meet strength requirements', 'warning', 5000);
                return;
            }

            try {
                const response = await fetch('<?= base_url('owner/change-password') ?>', {
                    method: 'POST',
                    headers: getCsrfHeaders({
                        'Content-Type': 'application/json'
                    }),
                    body: JSON.stringify({
                        currentPassword: currentPassword,
                        newPassword: newPassword,
                        confirmPassword: confirmPassword
                    })
                });

                refreshCsrfFromResponse(response);
                const data = await response.json();

                if (data.success) {
                    showAdvancedNotification('Success', 'Password changed successfully!', 'success', 5000);

                    // Close modal
                    const modal = document.querySelector('.modal.show');
                    if (modal) {
                        bootstrap.Modal.getInstance(modal).hide();
                    }
                } else {
                    throw new Error(data.message || 'Failed to change password');
                }
            } catch (error) {
                showAdvancedNotification('Password Change Error', `Failed to change password: ${error.message}`, 'error', 5000);
            }
        }

        // ============================================================================
        // MODAL STYLING
        // ============================================================================

        // Add notification modal styles
        const notificationStyles = `
            <style>
                /* Notification List Styles */
                .notification-list {
                    max-height: 500px;
                    overflow-y: auto;
                }

                .notification-item {
                    display: flex;
                    align-items: flex-start;
                    padding: 16px;
                    border: 1px solid var(--border-color);
                    border-radius: 8px;
                    margin-bottom: 12px;
                    background: var(--bg-primary);
                    transition: all 0.2s ease;
                }

                .notification-item:hover {
                    border-color: var(--primary-blue);
                    box-shadow: 0 2px 8px var(--shadow);
                }

                .notification-item.unread {
                    /* Avoid left borders; use subtle inset outline */
                    background: var(--bg-secondary);
                    box-shadow: inset 0 0 0 2px var(--primary-blue-100);
                }

                .notification-item.read {
                    opacity: 0.7;
                }

                .notification-icon {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 16px;
                    flex-shrink: 0;
                    font-size: 18px;
                    color: white;
                }

                .notification-icon.success {
                    background: var(--accent-green);
                }

                .notification-icon.info {
                    background: var(--accent-teal);
                }

                .notification-icon.warning {
                    background: var(--accent-orange);
                }

                .notification-icon.error {
                    background: var(--accent-red);
                }

                .notification-content {
                    flex: 1;
                    margin-right: 16px;
                }

                .notification-title {
                    font-weight: 600;
                    color: var(--text-primary);
                    margin-bottom: 4px;
                    font-size: 14px;
                }

                .notification-message {
                    color: var(--text-secondary);
                    margin-bottom: 8px;
                    font-size: 13px;
                    line-height: 1.4;
                }

                .notification-time {
                    color: var(--text-muted);
                    font-size: 12px;
                }

                .notification-actions {
                    display: flex;
                    gap: 8px;
                    flex-shrink: 0;
                    align-items: flex-start;
                }

                .notification-actions .btn {
                    font-size: 12px;
                    padding: 4px 8px;
                }
                
                .password-strength .progress {
                    height: 8px;
                }

            </style>
        `;

        // Inject styles
        document.head.insertAdjacentHTML('beforeend', notificationStyles);


        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function () {
        });
    </script>

    <!-- Chat Sidebar JavaScript -->
    <script src="<?= base_url('public/asset/js/chat-modal.js') ?>"></script>
    <script>
        // Chat state management
        let currentConversationId = null;
        let currentAssessor = null;
        let conversations = [];
        let assessors = [];

        // Chat sidebar toggle and unread count management
        function toggleChatSidebar() {
            const sidebar = document.getElementById('chatSidebarDropdown');
            if (sidebar) {
                sidebar.classList.toggle('show');
                if (sidebar.classList.contains('show')) {
                    loadChatConversations();
                    loadAssessors();
                }
            }
        }

        // Load conversations for the chat sidebar
        async function loadChatConversations() {
            // Show loading state
            const conversationsContainer = document.getElementById('conversationsListSidebar');
            if (conversationsContainer) {
                conversationsContainer.innerHTML = `
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted small mt-2">Loading conversations...</p>
                    </div>
                `;
            }

            try {
                const response = await fetch('<?= base_url('owner/chat/conversations') ?>', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.success) {
                    conversations = data.conversations || [];
                    updateChatSidebarConversations(conversations);
                    updateUnreadBadge(); // Update badge after loading conversations
                    // Context menu functionality removed - conversations auto-mark as read when opened
                }
            } catch (error) {
                console.error('Failed to load chat conversations:', error);
            }
        }

        // Add context menu for conversation items
        // Note: Right-click functionality removed - conversations auto-mark as read when opened
        function addContextMenuToConversations() {
            // Context menu functionality removed - conversations are automatically marked as read when opened
            console.log('Context menu functionality disabled - conversations auto-mark as read when opened');
        }

        // Show context menu for conversation
        // Note: Right-click functionality removed - conversations auto-mark as read when opened
        function showConversationContextMenu(event, conversationElement) {
            // Context menu functionality removed - conversations are automatically marked as read when opened
            console.log('Context menu functionality disabled');
        }

        // Load assessors for the assessors tab
        async function loadAssessors() {
            const container = document.getElementById('assessorsListSidebar');
            if (container) {
                container.innerHTML = `
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted small mt-2">Loading assessors...</p>
                    </div>
                `;
            }

            try {
                const response = await fetch('<?= base_url('owner/chat/assessors') ?>', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.success) {
                    assessors = data.assessors || [];
                    updateAssessorsList(assessors);
                } else {
                    if (container) {
                        container.innerHTML = '<div class="text-center py-3"><p class="text-muted">Failed to load assessors</p></div>';
                    }
                }
            } catch (error) {
                console.error('Failed to load assessors:', error);
                if (container) {
                    container.innerHTML = '<div class="text-center py-3"><p class="text-muted">Error loading assessors</p></div>';
                }
            }
        }

        // Update chat sidebar conversations list
        function updateChatSidebarConversations(conversations) {
            const container = document.getElementById('conversationsListSidebar');
            if (!container) return;

            if (conversations.length === 0) {
                container.innerHTML = '<div class="text-center py-3"><p class="text-muted">No conversations yet</p></div>';
                return;
            }

            container.innerHTML = conversations.map(conv => {
                // Create display name: use subject if available, otherwise use assessor name
                let displayName = conv.subject;
                if (!displayName && conv.participant) {
                    displayName = `${conv.participant.firstname || ''} ${conv.participant.lastname || ''}`.trim();
                }
                if (!displayName) {
                    displayName = `Conversation #${conv.id}`;
                }

                // Create assessor name for the conversation title
                let assessorName = '';
                if (conv.participant) {
                    assessorName = `${conv.participant.firstname || ''} ${conv.participant.lastname || ''}`.trim();
                }

                const unreadCount = conv.unread_count || 0;
                const unreadClass = unreadCount > 0 ? 'unread' : '';
                const unreadBadge = unreadCount > 0 ? `<span class="unread-badge-sidebar">${unreadCount}</span>` : '';

                return `
                <div class="conversation-item-sidebar ${unreadClass}" data-conversation-id="${conv.id}" onclick="openChatConversation(${conv.id}, '${escapeHtml(displayName)}', ${JSON.stringify(conv.participant || {}).replace(/"/g, '&quot;')})">
                    <div class="conversation-avatar-sidebar">
                        ${conv.participant && conv.participant.profile_picture ?
                        `<img src="<?= base_url('uploads/profile_pictures/') ?>${conv.participant.profile_picture}" alt="${conv.participant.firstname} ${conv.participant.lastname}" class="avatar-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                             <div class="avatar-fallback" style="display: none;">${(conv.participant.firstname?.[0] || '') + (conv.participant.lastname?.[0] || '')}</div>` :
                        `<div class="avatar-fallback">${conv.participant ? (conv.participant.firstname?.[0] || '') + (conv.participant.lastname?.[0] || '') : '?'}</div>`
                    }
                    </div>
                    <div class="conversation-info-sidebar">
                        <div class="conversation-name-sidebar">${escapeHtml(displayName)}</div>
                        <div class="conversation-last-message-sidebar">${conv.last_message ? escapeHtml(conv.last_message.substring(0, 50)) : 'No messages yet'}</div>
                        ${assessorName ? `<div class="conversation-assessor-sidebar text-muted small">with ${escapeHtml(assessorName)}</div>` : ''}
                    </div>
                    <div class="conversation-meta-sidebar">
                        <div class="conversation-time-sidebar">${conv.last_message_at ? formatTime(conv.last_message_at) : ''}</div>
                        ${unreadBadge}
                    </div>
                </div>
            `;
            }).join('');
        }

        // Update assessors list
        function updateAssessorsList(assessors, searchTerm = '') {
            const container = document.getElementById('assessorsListSidebar');
            if (!container) return;

            // Filter assessors based on search term
            const filteredAssessors = assessors.filter(assessor => {
                if (!searchTerm) return true;
                const fullName = `${assessor.firstname} ${assessor.lastname}`.toLowerCase();
                const position = (assessor.position || '').toLowerCase();
                const department = (assessor.department || '').toLowerCase();
                const search = searchTerm.toLowerCase();

                return fullName.includes(search) ||
                    position.includes(search) ||
                    department.includes(search);
            });

            if (filteredAssessors.length === 0) {
                const message = searchTerm ?
                    `<div class="text-center py-3"><p class="text-muted">No assessors found matching "${escapeHtml(searchTerm)}"</p></div>` :
                    '<div class="text-center py-3"><p class="text-muted">No assessors available</p></div>';
                container.innerHTML = message;
                return;
            }

            container.innerHTML = filteredAssessors.map(assessor => `
                <div class="assessor-item" onclick="startConversationWithAssessor(${assessor.user_id}, '${escapeHtml(assessor.firstname + ' ' + assessor.lastname)}', ${JSON.stringify(assessor).replace(/"/g, '&quot;')})">
                    <div class="assessor-avatar">
                        ${(assessor.firstname?.[0] || '') + (assessor.lastname?.[0] || '')}
                    </div>
                    <div class="assessor-info">
                        <div class="assessor-name">${escapeHtml(assessor.firstname + ' ' + assessor.lastname)}</div>
                        <div class="assessor-position">${escapeHtml(assessor.position || 'Assessor')}</div>
                        <div class="assessor-department">${escapeHtml(assessor.department || 'Assessment Department')}</div>
                    </div>
                    <div class="assessor-status">
                        <div class="status-indicator" title="Online"></div>
                    </div>
                </div>
            `).join('');
        }

        // Start conversation with selected assessor
        function startConversationWithAssessor(assessorId, assessorName, assessorData) {
            currentAssessor = assessorData;
            // Populate the new conversation modal
            document.getElementById('assessorSelectSidebar').value = assessorId;
            document.getElementById('conversationSubjectSidebar').value = `Chat with ${assessorName}`;

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('newConversationModalSidebar'));
            modal.show();
        }

        // Open specific conversation in chat area
        function openChatConversation(conversationId, subject, participant) {
            currentConversationId = conversationId;
            currentAssessor = participant;

            // Hide conversations list and show chat messages area
            document.getElementById('conversationsListSidebar').style.display = 'none';
            document.getElementById('chatMessagesSidebar').style.display = 'flex';
            document.getElementById('chatInputSidebar').style.display = 'block';

            // Update conversation title with assessor name
            let title = subject;
            if (participant && participant.firstname && participant.lastname) {
                const assessorName = `${participant.firstname} ${participant.lastname}`.trim();
                if (!subject.includes(assessorName)) {
                    title = `${subject} - ${assessorName}`;
                }
            }
            document.getElementById('conversationTitleSidebar').textContent = title;

            // Optimistic UI: hide unread badge on this conversation immediately
            const item = document.querySelector(`.conversation-item-sidebar[data-conversation-id="${conversationId}"]`);
            if (item) {
                item.classList.remove('unread');
                const badge = item.querySelector('.unread-badge-sidebar');
                if (badge) badge.remove();
            }

            // Load messages for this conversation first (like Messenger)
            loadConversationMessages(conversationId);
        }

        // Load messages for a conversation
        async function loadConversationMessages(conversationId) {
            // Show loading state
            const messagesContainer = document.getElementById('chatMessagesContentSidebar');
            if (messagesContainer) {
                messagesContainer.innerHTML = `
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted small mt-2">Loading messages...</p>
                    </div>
                `;
            }

            try {
                const response = await fetch(`<?= base_url('owner/chat/conversations') ?>/${conversationId}/messages`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.success) {
                    displayMessages(data.messages || []);
                    // Messages are automatically marked as read by the API when conversation is opened
                    console.log('Messages loaded and conversation marked as read automatically');

                    // Refresh conversations list and header badge
                    loadChatConversations();
                    updateUnreadBadge();
                } else {
                    console.error('Failed to load messages:', data.message);
                }
            } catch (error) {
                console.error('Failed to load messages:', error);
            }
        }

        // Mark conversation as read

        // Display messages in chat area
        function displayMessages(messages) {
            const container = document.getElementById('chatMessagesContentSidebar');
            if (!container) return;

            if (messages.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-comment-dots fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No messages yet</p>
                    </div>
                    <button class="scroll-to-bottom-btn" id="scrollToBottomBtn" title="Scroll to bottom">
                        <i class="fas fa-arrow-down"></i>
                    </button>
                `;
                return;
            }

            container.innerHTML = messages.map(msg => {
                const isSent = msg.sender_id == <?= $user['user_id'] ?>;
                const time = formatTime(msg.created_at);

                // Handle multiple attachments
                let attachmentsHtml = '';
                if (msg.attachments && msg.attachments.length > 0) {
                    attachmentsHtml = msg.attachments.map(attachment => `
                        <div class="attachment-preview">
                            <i class="fas fa-paperclip attachment-icon"></i>
                            <div class="attachment-info">
                                <div class="attachment-name">${escapeHtml(attachment.original_name || 'File')}</div>
                                <div class="attachment-size">${formatFileSize(attachment.size || 0)}</div>
                            </div>
                            <a href="${attachment.url}" target="_blank" class="attachment-download">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    `).join('');
                } else if (msg.attachment_url) {
                    // Backward compatibility for single attachment
                    attachmentsHtml = `
                        <div class="attachment-preview">
                            <i class="fas fa-paperclip attachment-icon"></i>
                            <div class="attachment-info">
                                <div class="attachment-name">${escapeHtml(msg.attachment_name || 'File')}</div>
                                <div class="attachment-size">${formatFileSize(msg.attachment_size || 0)}</div>
                            </div>
                            <a href="${msg.attachment_url}" target="_blank" class="attachment-download">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    `;
                }

                // Get sender avatar
                const senderAvatar = msg.profile_picture ?
                    `<img src="<?= base_url('uploads/profile_pictures/') ?>${msg.profile_picture}" alt="${msg.firstname} ${msg.lastname}" class="message-avatar-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                     <div class="message-avatar-fallback" style="display: none;">${(msg.firstname?.[0] || '') + (msg.lastname?.[0] || '')}</div>` :
                    `<div class="message-avatar-fallback">${(msg.firstname?.[0] || '') + (msg.lastname?.[0] || '')}</div>`;

                return `
                    <div class="message-item ${isSent ? 'sent' : 'received'}">
                        ${!isSent ? `<div class="message-avatar">${senderAvatar}</div>` : ''}
                        <div class="message-bubble">
                            ${msg.body ? escapeHtml(msg.body) : ''}
                            ${attachmentsHtml}
                            <div class="message-time">${time}</div>
                            <div class="message-status">${isSent ? 'Sent' : 'Received'}</div>
                        </div>
                        ${isSent ? `<div class="message-avatar">${senderAvatar}</div>` : ''}
                    </div>
                `;
            }).join('') + `
                <button class="scroll-to-bottom-btn" id="scrollToBottomBtn" title="Scroll to bottom">
                    <i class="fas fa-arrow-down"></i>
                </button>
            `;

            // Scroll to bottom
            scrollToBottom();
            setupScrollToBottom();
        }

        // Scroll to bottom function
        function scrollToBottom() {
            const container = document.getElementById('chatMessagesContentSidebar');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        // Setup scroll to bottom functionality
        function setupScrollToBottom() {
            const container = document.getElementById('chatMessagesContentSidebar');
            const scrollBtn = document.getElementById('scrollToBottomBtn');

            if (!container || !scrollBtn) return;

            // Show/hide scroll button based on scroll position
            container.addEventListener('scroll', function () {
                const isAtBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 10;
                if (isAtBottom) {
                    scrollBtn.classList.remove('show');
                } else {
                    scrollBtn.classList.add('show');
                }
            });

            // Scroll to bottom when button is clicked
            scrollBtn.addEventListener('click', function () {
                scrollToBottom();
            });
        }

        // Send message (text only or text + attachment)
        async function sendMessage() {
            const input = document.getElementById('messageInputSidebar');
            const fileInput = document.getElementById('fileInputSidebar');
            const message = input.value.trim();
            const files = fileInput.files;

            console.log('Sending message:', message, 'with files:', files.length, 'to conversation:', currentConversationId);

            if ((!message && files.length === 0) || !currentConversationId) {
                console.log('Message, files, or conversation ID missing');
                return;
            }

            try {
                // If there are files, use FormData for mixed content
                if (files.length > 0) {
                    const formData = new FormData();
                    if (message) {
                        formData.append('body', message);
                    }
                    formData.append('conversation_id', currentConversationId);

                    // Add all selected files
                    for (let i = 0; i < files.length; i++) {
                        formData.append('files[]', files[i]);
                    }

                    const response = await fetch('<?= base_url('owner/chat/upload') ?>', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();
                    console.log('Upload response:', data);

                    if (data.success) {
                        input.value = '';
                        fileInput.value = ''; // Clear file input
                        loadConversationMessages(currentConversationId);
                        setTimeout(() => {
                            scrollToBottom();
                        }, 100);
                        // Refresh conversations to update unread count
                        loadChatConversations();
                    } else {
                        console.error('Failed to send message with files:', data.message);
                        alert('Failed to send message: ' + (data.message || 'Unknown error'));
                    }
                } else {
                    // Text only - use JSON for better performance
                    const response = await fetch(`<?= base_url('owner/chat/conversations') ?>/${currentConversationId}/messages`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ body: message })
                    });

                    const data = await response.json();
                    console.log('Text response:', data);

                    if (data.success) {
                        input.value = '';
                        loadConversationMessages(currentConversationId);
                        setTimeout(() => {
                            scrollToBottom();
                        }, 100);
                        // Refresh conversations to update unread count
                        loadChatConversations();
                    } else {
                        console.error('Failed to send message:', data.message);
                        alert('Failed to send message: ' + (data.message || 'Unknown error'));
                    }
                }
            } catch (error) {
                console.error('Failed to send message:', error);
                alert('Failed to send message: ' + error.message);
            }
        }

        // Send file attachment
        async function sendAttachment(file, conversationId) {
            if (!file || !conversationId) return;

            try {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('conversation_id', conversationId);

                const response = await fetch('<?= base_url('owner/chat/upload') ?>', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    loadConversationMessages(conversationId);
                    setTimeout(() => {
                        scrollToBottom();
                    }, 100);
                } else {
                    console.error('Failed to upload file:', data.message);
                    alert('Failed to upload file: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to upload file:', error);
                alert('Failed to upload file: ' + error.message);
            }
        }

        // Create new conversation
        async function createConversation() {
            const assessorId = document.getElementById('assessorSelectSidebar').value;
            const subject = document.getElementById('conversationSubjectSidebar').value;
            const contextType = document.getElementById('contextTypeSidebar').value;
            const initialMessage = document.getElementById('initialMessageSidebar').value;

            if (!assessorId || !subject) {
                alert('Please select an assessor and enter a subject');
                return;
            }

            try {
                // Use JSON for structured data (better for API consistency)
                const response = await fetch('<?= base_url('owner/chat/conversations') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        assessor_id: assessorId,
                        subject: subject,
                        context_type: contextType,
                        initial_message: initialMessage || ''
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('newConversationModalSidebar'));
                    modal.hide();

                    // Clear form
                    document.getElementById('assessorSelectSidebar').value = '';
                    document.getElementById('conversationSubjectSidebar').value = '';
                    document.getElementById('initialMessageSidebar').value = '';

                    // Get the selected assessor info
                    const selectedAssessor = assessors.find(a => a.user_id == assessorId);

                    // Show loading state briefly
                    const conversationsContainer = document.getElementById('conversationsListSidebar');
                    if (conversationsContainer) {
                        conversationsContainer.innerHTML = `
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted small mt-2">Opening conversation...</p>
                            </div>
                        `;
                    }

                    // Reload conversations first to get the latest data
                    await loadChatConversations();

                    // Automatically open the new conversation
                    if (data.conversation_id && selectedAssessor) {
                        // Create participant object for the conversation
                        const participant = {
                            user_id: selectedAssessor.user_id,
                            firstname: selectedAssessor.firstname,
                            lastname: selectedAssessor.lastname,
                            email: selectedAssessor.email
                        };

                        // Open the conversation directly
                        openChatConversation(data.conversation_id, subject, participant);
                    }
                } else {
                    showNotification('Failed to create conversation: ' + (data.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                console.error('Failed to create conversation:', error);
                alert('Failed to create conversation');
            }
        }

        // Back to conversations list
        function backToConversations() {
            // Show conversations list and hide chat messages area
            document.getElementById('conversationsListSidebar').style.display = 'block';
            document.getElementById('chatMessagesSidebar').style.display = 'none';
            currentConversationId = null;
            currentAssessor = null;
        }

        // Show conversation details
        async function showConversationDetails() {
            if (!currentConversationId) return;

            try {
                const response = await fetch(`<?= base_url('owner/chat/conversations') ?>/${currentConversationId}/details`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.success) {
                    // Populate conversation details
                    document.getElementById('conversationSubject').textContent = data.conversation.subject || 'No subject';
                    document.getElementById('conversationContext').textContent = data.conversation.context_type || 'General';
                    document.getElementById('conversationCreated').textContent = formatTime(data.conversation.created_at);
                    document.getElementById('conversationLastActivity').textContent = formatTime(data.conversation.updated_at);

                    // Populate assessor details
                    if (data.assessor) {
                        document.getElementById('conversationAssessor').textContent = `${data.assessor.firstname} ${data.assessor.lastname}`;
                        document.getElementById('conversationEmail').textContent = data.assessor.email || 'N/A';
                        document.getElementById('conversationPosition').textContent = data.assessor.position || 'N/A';
                        document.getElementById('conversationDepartment').textContent = data.assessor.department || 'N/A';
                    } else {
                        document.getElementById('conversationAssessor').textContent = 'Unknown';
                        document.getElementById('conversationEmail').textContent = 'N/A';
                        document.getElementById('conversationPosition').textContent = 'N/A';
                        document.getElementById('conversationDepartment').textContent = 'N/A';
                    }

                    // Populate statistics
                    document.getElementById('totalMessages').textContent = data.statistics.total_messages;
                    document.getElementById('totalAttachments').textContent = data.statistics.total_attachments;
                    document.getElementById('unreadMessages').textContent = data.statistics.unread_messages;

                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('conversationDetailsModal'));
                    modal.show();
                } else {
                    console.error('Failed to load conversation details:', data.message);
                    alert('Failed to load conversation details: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to load conversation details:', error);
                alert('Failed to load conversation details: ' + error.message);
            }
        }

        // Delete conversation
        async function deleteConversation() {
            if (!currentConversationId) return;

            if (!confirm('Are you sure you want to delete this conversation? This action cannot be undone.')) {
                return;
            }

            try {
                const response = await fetch(`<?= base_url('owner/chat/conversations') ?>/${currentConversationId}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('conversationDetailsModal'));
                    modal.hide();

                    // Go back to conversations list
                    backToConversations();

                    // Reload conversations
                    loadChatConversations();

                    // Show success message
                    showNotification('Conversation deleted successfully', 'success');
                } else {
                    console.error('Failed to delete conversation:', data.message);
                    alert('Failed to delete conversation: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to delete conversation:', error);
                alert('Failed to delete conversation: ' + error.message);
            }
        }


        // Update unread badge in main UI
        async function updateUnreadBadge() {
            try {
                console.log('🔄 Updating unread badge...');
                const response = await fetch('<?= base_url('owner/chat/unread-count') ?>', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                console.log('📊 Unread count response:', data);

                if (data.success) {
                    const unreadCount = data.unread_count || 0;
                    const badge = document.getElementById('messagesUnreadBadge');
                    console.log('🏷️ Badge element:', badge, 'Unread count:', unreadCount);

                    if (badge) {
                        if (unreadCount > 0) {
                            badge.textContent = unreadCount;
                            badge.classList.remove('visually-hidden');
                            console.log('✅ Badge shown with count:', unreadCount);
                        } else {
                            badge.classList.add('visually-hidden');
                            console.log('✅ Badge hidden');
                        }
                    } else {
                        console.error('❌ Badge element not found!');
                    }
                }
            } catch (error) {
                console.error('❌ Failed to update unread badge:', error);
            }
        }

        // Format time helper
        function formatTime(timeStr) {
            if (!timeStr) return '';
            const date = new Date(timeStr);
            const now = new Date();
            const diff = now - date;

            if (diff < 60000) return 'Just now';
            if (diff < 3600000) return `${Math.floor(diff / 60000)}m ago`;
            if (diff < 86400000) return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            return date.toLocaleDateString();
        }

        // Format file size helper
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Escape HTML helper
        function escapeHtml(s) {
            return (s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', '\'': '&#39;' }[c]));
        }

        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;

            // Add to page
            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function () {
            // Send message on Enter key
            document.getElementById('messageInputSidebar')?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            // Send button click
            document.getElementById('sendBtnSidebar')?.addEventListener('click', sendMessage);

            // File input change
            document.getElementById('fileInputSidebar')?.addEventListener('change', function (e) {
                const files = e.target.files;
                if (files.length > 0) {
                    console.log('Files selected:', files.length);

                    // Validate file types before sending
                    const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
                    const invalidFiles = [];

                    for (let i = 0; i < files.length; i++) {
                        if (!allowedTypes.includes(files[i].type)) {
                            invalidFiles.push(files[i].name);
                        }
                    }

                    if (invalidFiles.length > 0) {
                        alert('Invalid file type(s): ' + invalidFiles.join(', ') + '\n\nOnly PDF, DOC, DOCX, JPEG, and PNG files are allowed.');
                        e.target.value = ''; // Clear the input
                        return;
                    }

                    // Auto-send when files are selected
                    sendMessage();
                }
            });

            // Attach button click
            document.getElementById('attachBtnSidebar')?.addEventListener('click', function () {
                document.getElementById('fileInputSidebar').click();
            });

            // Back to conversations button
            document.getElementById('backToConversationsBtn')?.addEventListener('click', backToConversations);

            // Conversation info button
            document.getElementById('conversationInfoBtn')?.addEventListener('click', showConversationDetails);

            // Delete conversation button
            document.getElementById('deleteConversationBtn')?.addEventListener('click', deleteConversation);

            // Create conversation button
            document.getElementById('createConversationBtnSidebar')?.addEventListener('click', createConversation);

            // Assessor search functionality removed - no assessor tab

            // New conversation button
            document.getElementById('newConversationBtn')?.addEventListener('click', function () {
                // Load assessors if not already loaded
                if (assessors.length === 0) {
                    loadAssessors();
                }

                // Populate assessor select
                const select = document.getElementById('assessorSelectSidebar');
                select.innerHTML = '<option value="">Choose an assessor...</option>';
                assessors.forEach(assessor => {
                    const option = document.createElement('option');
                    option.value = assessor.user_id;
                    option.textContent = `${assessor.firstname} ${assessor.lastname} (${assessor.position || 'Assessor'})`;
                    select.appendChild(option);
                });

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('newConversationModalSidebar'));
                modal.show();
            });

            // Refresh button
            document.getElementById('refreshChatBtn')?.addEventListener('click', function () {
                loadChatConversations();
            });

            // Load assessors for modal
            document.getElementById('newConversationModalSidebar')?.addEventListener('show.bs.modal', function () {
                if (assessors.length === 0) {
                    loadAssessors();
                }
                // Populate assessor select
                const select = document.getElementById('assessorSelectSidebar');
                select.innerHTML = '<option value="">Choose an assessor...</option>';
                assessors.forEach(assessor => {
                    const option = document.createElement('option');
                    option.value = assessor.user_id;
                    option.textContent = `${assessor.firstname} ${assessor.lastname} (${assessor.position || 'Assessor'})`;
                    select.appendChild(option);
                });
            });

            // Initial load
            loadChatConversations();
            updateUnreadBadge(); // Initialize badge on page load
        });

        // Poll for new messages every 30 seconds
        setInterval(loadChatConversations, 3000);
    </script>

    <!-- Owner Map Plotter JavaScript -->
    <script src="<?= base_url('public/asset/js/owner-map-plotter.js') ?>"></script>
    <!-- Map Plotter JavaScript -->
    <script src="<?= base_url('public/asset/js/map-plotter.js') ?>"></script>
</body>
</html>