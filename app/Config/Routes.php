<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// Home page tracking functionality
$routes->post('/home/track', 'Home::track');

// Authentication Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::login_ac');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::register_ac');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('auth/reset-password', 'Auth::resetPassword');
$routes->post('auth/update-password', 'Auth::updatePassword');
// Application routes (public)
$routes->get('application', 'Application::index');
$routes->post('application/submit', 'Application::submit');
$routes->get('application/track', 'Application::track');
$routes->post('application/search', 'Application::searchApplication');
$routes->get('application/download/(:segment)', 'Application::downloadForm/$1');

// Additional routes for form downloads
$routes->get('download/sworn_statement', 'Application::downloadForm/sworn_statement');
$routes->get('download/correction_form', 'Application::downloadForm/correction_form');
$routes->get('download/untagging_form', 'Application::downloadForm/untagging_form');

// API routes for public tracking
$routes->group('api', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('application/(:segment)', 'Application::trackAPI/$1');
});

// Authentication routes
$routes->get('public/owner', 'Owner::index');
$routes->get('public/assessor', 'Assessor::index');
$routes->get('tax-mapping', 'Assessor::taxMapping', ['filter' => 'auth']);
$routes->post('public/owner/update_profile', 'Auth::update_profile', ['filter' => 'auth']);
$routes->post('public/owner/update_settings', 'Auth::update_settings', ['filter' => 'auth']);
$routes->get('public/admin', 'Auth::admin', ['filter' => 'auth']);

// Owner Dashboard API Routes
$routes->group('owner', ['filter' => 'auth'], function ($routes) {
    //properties
    $routes->get('properties', 'Owner::getPropertiesData');
    $routes->get('properties/export', 'Owner::exportProperties');
    $routes->get('property/view/(:num)', 'Owner::viewProperty/$1');
    $routes->get('property/edit/(:num)', 'Owner::editProperty/$1');
    $routes->post('property/update/(:num)', 'Owner::updateProperty/$1');
    $routes->post('property/create', 'Owner::createProperty');
    $routes->get('property/delete/(:num)', 'Owner::deleteProperty/$1');


    //transactions
    $routes->get('transactions', 'Owner::getTransactionsData');
    $routes->get('transactions/list', 'Owner::getRecentTransactions');
    $routes->post('transaction/create', 'Owner::createTransaction');
    $routes->get('transaction/view/(:num)', 'Owner::viewTransaction/$1');
    $routes->post('transaction/update/(:num)', 'Owner::updateTransaction/$1');
    $routes->post('transaction/cancel/(:num)', 'Owner::cancelTransaction/$1');

    // Notifications and Transactions
    $routes->get('notifications', 'Owner::getNotifications');
    $routes->get('notifications/unread', 'Owner::getUnreadNotifications');
    $routes->get('notifications/read', 'Owner::getReadNotifications');
    $routes->post('notification/mark-as-read', 'Owner::markNotificationAsRead');
    $routes->post('notification/mark-all-as-read', 'Owner::markAllNotificationsAsRead');
    $routes->post('notification/delete', 'Owner::deleteNotification');
    // user data
    $routes->get('user-data', 'Owner::getUserData');

    // Profile management
    $routes->post('upload-profile-picture', 'Owner::uploadProfilePicture');
    $routes->post('update-profile', 'Owner::updateProfile');
    $routes->post('settings/update', 'Owner::updateSettings');
    $routes->delete('remove-profile-picture', 'Owner::removeProfilePicture');

    // appointment
    $routes->get('appointments', 'Owner::getAppointmentsData');
    $routes->get('appointments/list', 'Owner::getAppointments');
    $routes->post('appointment/create', 'Owner::createAppointment');
    $routes->post('appointment/cancel/(:num)', 'Owner::cancelAppointment/$1');
    $routes->post('appointment/reschedule', 'Owner::rescheduleAppointment');
    $routes->get('appointment/time-slots', 'Owner::getTimeSlots');
    $routes->get('appointment/(:num)', 'Owner::getAppointmentDetails/$1');
    $routes->get('appointment/view/(:num)', 'Owner::getAppointmentDetails/$1');
    $routes->get('assessors/list', 'Owner::getAssessors');
    $routes->get('properties/list', 'Owner::getPropertiesList');
    $routes->post('notification/read', 'Owner::markNotificationAsRead');
    // documents
    $routes->group('documents', function ($routes) {
        $routes->get('view/(:num)', 'Documents::view/$1');
        $routes->get('serve/(:num)', 'Documents::serve/$1');
        $routes->get('edit/(:num)', 'Documents::edit/$1');
        $routes->get('list', 'Documents::list');
        $routes->get('filter', 'Documents::filter');
        $routes->post('upload', 'Documents::upload');
        $routes->post('update/(:num)', 'Documents::update/$1');
        $routes->post('delete/(:num)', 'Documents::delete/$1');
        $routes->get('download/(:num)', 'Documents::download/$1');
    });

    // API endpoints for assessor access
    $routes->get('profile-for-assessor/(:num)', 'Owner::getOwnerProfileForAssessor/$1');
    $routes->get('transactions-for-assessor/(:num)', 'Owner::getTransactionsForAssessor/$1');
    $routes->get('appointments-for-assessor/(:num)', 'Owner::getAppointmentsForAssessor/$1');
});

// Assessor Dashboard Routes
$routes->group('assessor', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Assessor::index');
    $routes->get('dashboard', 'Assessor::dashboard');

    // Property Owners Management
    $routes->get('property-owners', 'Assessor::getAssignedPropertyOwners');
    $routes->get('property-owner/(:num)', 'Assessor::getPropertyOwnerDetails/$1');

    // Transactions
    $routes->get('transactions', 'Assessor::getTransactions');
    $routes->post('transaction/update-status', 'Assessor::updateTransactionStatus');

    // Appointments
    $routes->get('appointments', 'Assessor::getAppointments');
    $routes->post('appointment/update-status', 'Assessor::updateAppointmentStatus');

    // Documents
    $routes->get('documents', 'Assessor::getDocumentsToVerify');
    $routes->post('document/verify', 'Assessor::verifyDocument');
    $routes->post('document/reject', 'Assessor::rejectDocument');

    // Assessments
    $routes->get('assessments', 'Assessor::getAssessments');
    $routes->post('assessment/create', 'Assessor::createAssessment');
    $routes->post('assessment/update-status', 'Assessor::updateAssessmentStatus');

    // Notifications
    $routes->get('notifications', 'Assessor::getNotifications');

    // Profile & Settings
    $routes->get('profile', 'Assessor::getProfile');
    $routes->post('profile/update', 'Assessor::updateProfile');
    $routes->get('settings', 'Assessor::getSettings');
    $routes->post('settings/update', 'Assessor::updateSettings');
});

// Tax Mapping API Routes
$routes->group('tax-mapping', ['filter' => 'auth'], function ($routes) {
    $routes->get('getProperties', 'TaxMapping::getProperties');
    $routes->get('districts', 'TaxMapping::getDistricts');
    $routes->get('barangays', 'TaxMapping::getBarangays');
    $routes->get('boundaries/(:segment)', 'TaxMapping::getBoundaries/$1');
    $routes->post('property/create', 'TaxMapping::createProperty');
    $routes->post('boundary/register', 'TaxMapping::registerBoundary');
    $routes->post('property/(:num)/update', 'TaxMapping::updateProperty/$1');
    $routes->delete('property/(:num)', 'TaxMapping::deleteProperty/$1');
    $routes->get('search', 'TaxMapping::search');
    $routes->post('export', 'TaxMapping::exportData');
});


// Enhanced Tax Mapping Views
$routes->get('tax-mapping', 'TaxMapping::index');
$routes->get('assessor/tax-mapping', 'Assessor::TaxMapping');

// Transaction API Routes
$routes->group('transactions', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'TransactionController::getTransactions');
    $routes->get('test', 'TransactionController::test');
    $routes->get('stats', 'TransactionController::getStats');
    $routes->get('types', 'TransactionController::getTransactionTypes');
    $routes->get('priorities', 'TransactionController::getTransactionPriorities');
    $routes->get('pending', 'TransactionController::getPendingTransactions');
    $routes->get('(:num)', 'TransactionController::getTransaction/$1');
    $routes->post('update-status', 'TransactionController::updateStatus');
    $routes->post('assign', 'TransactionController::assignTransaction');
});

// Appointment API Routes
$routes->group('api/appointments', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'AppointmentController::getAppointments');
    $routes->get('stats', 'AppointmentController::getAppointmentStats');
    $routes->get('calendar', 'AppointmentController::getCalendarAppointments');
    $routes->get('(:num)', 'AppointmentController::getAppointment/$1');
    $routes->post('create', 'AppointmentController::createAppointment');
    $routes->post('update-status', 'AppointmentController::updateAppointmentStatus');
});

// Admin Dashboard Routes
$routes->group('admin', function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('transactions', 'Admin::getTransactions');
    $routes->post('transaction/assign', 'Admin::assignTransaction');
    $routes->get('users', 'Admin::getUserManagement');
    $routes->post('user/verify', 'Admin::verifyUser');
    $routes->post('user/suspend', 'Admin::suspendUser');
    $routes->post('assessment/approve', 'Admin::approveAssessment');
    $routes->get('analytics', 'Admin::getAnalytics');
    $routes->get('reports', 'Admin::generateReports');
    $routes->get('settings', 'Admin::getSettings');
    $routes->post('settings/update', 'Admin::updateSettings');
});

// Admin API Routes
$routes->group('admin/api', function ($routes) {
    $routes->get('transactions', 'Admin::getTransactions');
    $routes->get('users', 'Admin::getUserManagement');
    $routes->post('assign-transaction', 'Admin::assignTransaction');
    $routes->post('approve-assessment', 'Admin::approveAssessment');
    $routes->get('dashboard-stats', 'Admin::getDashboardStats');
    $routes->get('performance-metrics', 'Admin::getPerformanceMetrics');
    $routes->get('system-alerts', 'Admin::getSystemAlerts');
});
