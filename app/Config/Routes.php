<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Online t    // Bulk download as ZIP
$routes->match(['get', 'post'], 'bulk-download', 'Documents::bulkDownload');
$routes->match(['get', 'post'], 'bulk-download/(:segment)', 'Documents::bulkDownload/$1');
// Debug endpoint for troubleshooting
$routes->get('bulk-debug/(:segment)', 'Documents::bulkDownloadDebug/$1');
// Generatorsing functionality
$routes->post('/home/track', 'Home::track');

// Authentication Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::login_ac');
$routes->post('api/auth/login', 'Auth::login_ac'); // API-specific login endpoint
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

    // Property Assessment API Routes
    $routes->group('properties', ['filter' => 'auth'], function ($routes) {
        $routes->get('(:num)/assessment', 'Owner::getPropertyAssessment/$1');
        $routes->get('(:num)/assessments', 'Owner::getPropertyAssessments/$1');
    });
});

// Authentication routes
$routes->get('public/owner', 'Owner::index');
$routes->get('public/owner/property/(:num)', 'Owner::propertyDetails/$1');
// New friendly URL for property details from Tax Mapping
$routes->get('tax-mapping/properties/(:num)', 'Owner::propertyDetails/$1');
$routes->get('public/assessor', 'Assessor::index');
$routes->get('tax-mapping', 'Assessor::taxMapping', ['filter' => 'auth']);
$routes->post('public/owner/update_profile', 'Auth::update_profile', ['filter' => 'auth']);
$routes->post('public/owner/update_settings', 'Auth::update_settings', ['filter' => 'auth']);
$routes->get('public/admin', 'Auth::admin', ['filter' => 'auth']);

// Owner Dashboard API Routes
$routes->group('owner', ['filter' => 'auth'], function ($routes) {
    $routes->post('update-profile', 'Auth::update_profile');
    $routes->post('profile/update', 'Auth::update_profile');
    // Profile picture upload/removal
    $routes->post('upload-profile-picture', 'Owner::uploadProfilePicture');
    $routes->post('remove-profile-picture', 'Owner::removeProfilePicture');
    //properties
    $routes->get('properties', 'Owner::getPropertiesData');
    $routes->get('properties/export', 'Owner::exportProperties');
    $routes->get('property/view/(:num)', 'Owner::viewProperty/$1');
    $routes->get('property/edit/(:num)', 'Owner::editProperty/$1');
    $routes->post('property/update/(:num)', 'Owner::updateProperty/$1');
    $routes->post('property/create', 'Owner::createProperty');
    $routes->get('property/delete/(:num)', 'Owner::deleteProperty/$1');

    // Property Images
    $routes->get('property-images/property/(:num)', 'Owner::getPropertyImages/$1');
    $routes->post('property-images/upload', 'Owner::uploadPropertyImages');
    $routes->delete('property-images/image/(:num)', 'Owner::deletePropertyImage/$1');


    // Assessment Form and Property Assessment APIs
    $routes->get('assessor/assessment/form/(:num)', 'Owner::getAssessmentForm/$1');
    $routes->get('api/properties/(:num)/assessment', 'Owner::getPropertyAssessment/$1');
    $routes->get('api/properties/(:num)/assessments', 'Owner::getPropertyAssessments/$1');
    // Owner property assessment status (for properties section)
    $routes->get('property/assessment-status/(:num)', 'Owner::getAssessmentStatus/$1');

    //transactions
    $routes->get('transactions', 'Owner::getTransactionsData');
    $routes->get('transactions/list', 'Owner::getRecentTransactions');
    $routes->post('transaction/create', 'Owner::createTransaction');
    $routes->get('transaction/view/(:num)', 'Owner::viewTransaction/$1');
    $routes->post('transaction/update/(:num)', 'Owner::updateTransaction/$1');
    $routes->post('transaction/cancel/(:num)', 'Owner::cancelTransaction/$1');

    // Notifications and Transactions
    $routes->get('notifications', 'Owner::getNotifications');
    $routes->get('notifications/all', 'Owner::getAllNotifications');
    $routes->get('notifications/details/(:num)', 'Owner::getNotificationDetails/$1');
    $routes->get('notifications/count', 'Owner::getNotificationsCount');
    $routes->get('notifications/unread', 'Owner::getUnreadNotifications');
    $routes->get('notifications/read', 'Owner::getReadNotifications');
    $routes->post('notification/mark-as-read/(:num)', 'Owner::markNotificationAsReadById/$1');
    $routes->post('notification/mark-as-read', 'Owner::markNotificationAsRead');
    $routes->post('notification/mark-all-as-read', 'Owner::markAllNotificationsAsRead');
    $routes->post('notification/delete', 'Owner::deleteNotification');
    $routes->delete('notification/(:num)', 'Owner::deleteNotification/$1');
    // user data
    $routes->get('user-data', 'Owner::getUserData');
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
        $routes->get('debug/(:num)', 'Documents::debug/$1');
        $routes->get('convert-to-pdf/(:num)', 'Documents::convertToPdf/$1');
        $routes->get('converted/(:num)', 'Documents::converted/$1');
        $routes->get('edit/(:num)', 'Documents::edit/$1');
        $routes->get('list', 'Documents::list');
        $routes->get('filter', 'Documents::filter');
        $routes->post('upload', 'Documents::upload');
        $routes->post('update/(:num)', 'Documents::update/$1');
        $routes->post('delete/(:num)', 'Documents::delete/$1');
        $routes->get('download/(:num)', 'Documents::download/$1');
        // Bulk download as ZIP
        $routes->match(['get', 'post'], 'bulk-download', 'Documents::bulkDownload');
        $routes->match(['get', 'post'], 'bulk-download/(:segment)', 'Documents::bulkDownload/$1');
        // Generators
        $routes->get('generate/sworn-statement/html', 'Documents::swornStatementHtml');
        $routes->get('generate/sworn-statement/raw', 'Documents::swornStatementRaw');
        $routes->get('generate/sworn-statement', 'Documents::generateSwornStatement');
        $routes->get('generate/untagging-form', 'Documents::generateUntaggingForm');
        $routes->get('generate/correction-form', 'Documents::generateCorrectionForm');
    });
});

// Assessor Dashboard Routes
$routes->group('assessor', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Assessor::index');
    $routes->get('dashboard', 'Assessor::dashboard');

    // Dashboard API endpoints
    $routes->get('dashboard-data', 'Assessor::getDashboardData');
    $routes->get('metrics', 'Assessor::getMetrics');
    $routes->get('recent-activity', 'Assessor::getRecentActivity');

    $routes->post('delete-transaction', 'Assessor::deleteTransaction');

    // Property Owners Management
    $routes->get('property-owners', 'Assessor::getAssignedPropertyOwners');
    $routes->get('property-owners/dashboard', 'Assessor::getPropertyOwnersDashboard');
    $routes->post('property-owner/create', 'Assessor::createPropertyOwner');
    $routes->post('property-owner/update/(:num)', 'Assessor::updatePropertyOwner/$1');
    $routes->post('property-owner/delete/(:num)', 'Assessor::deletePropertyOwner/$1');
    $routes->get('property-owner/(:num)', 'Assessor::getPropertyOwnerDetails/$1');

    // Transactions
    $routes->get('transactions', 'Assessor::getTransactions');
    $routes->get('transaction/(:num)', 'Assessor::getTransactionDetails/$1');
    $routes->get('transactions/(:num)/download', 'Assessor::downloadTransaction/$1');
    $routes->get('transactions/export', 'Assessor::exportTransactions');
    $routes->post('transaction/update-status', 'Assessor::updateTransactionStatus');
    $routes->post('bulk-update-status', 'Assessor::bulkUpdateStatus');
    $routes->post('bulk-delete-transactions', 'Assessor::bulkDeleteTransactions');
    $routes->get('test-bulk-update', 'Assessor::testBulkUpdate');

    // Appointments
    $routes->get('appointments', 'Assessor::getAppointments');
    $routes->get('appointments/events', 'Assessor::getAppointmentEvents');
    $routes->post('appointment/update-status', 'Assessor::updateAppointmentStatus');

    // Documents (new lightweight controller)
    $routes->get('documents', 'AssessorDocuments::getDocuments');
    $routes->post('document/verify', 'AssessorDocuments::verify');
    $routes->post('document/reject', 'AssessorDocuments::reject');
    $routes->get('test-documents', 'AssessorDocuments::test');

    // Property Assessments
    $routes->get('properties/pending-assessment', 'Assessor::getPropertiesPendingAssessment');
    $routes->get('property/(:num)/assessment-form', 'Assessor::getPropertyAssessmentForm/$1');
    $routes->get('property/(:num)/view-details', 'Assessor::getPropertyViewDetails/$1');
    $routes->post('property/(:num)/assess', 'Assessor::createPropertyAssessment/$1');
    $routes->get('property/(:num)/assessments', 'Assessor::getPropertyAssessments/$1');
    $routes->get('assessment/(:num)', 'Assessor::getAssessmentDetails/$1');
    $routes->post('assessment/(:num)/update', 'Assessor::updateAssessment/$1');
    $routes->post('assessment/(:num)/approve', 'Assessor::approveAssessment/$1');
    $routes->post('assessment/(:num)/reject', 'Assessor::rejectAssessment/$1');

    // Lot Plotter & Mapping
    $routes->get('properties-for-mapping', 'Assessor::getPropertiesForMapping');
    $routes->get('search-properties', 'Assessor::searchProperties');
    $routes->post('save-lot-plotting', 'Assessor::saveLotPlotting');

    // Assessments
    $routes->get('assessments', 'Assessor::getAssessments');
    $routes->post('assessment/create', 'Assessor::createAssessment');
    $routes->post('assessment/update-status', 'Assessor::updateAssessmentStatus');

    // Property Assessment Management (removed; rebuilding later)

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
    $routes->get('sample-parcels', 'TaxMapping::getSampleParcels');
    $routes->get('districts', 'TaxMapping::getDistricts');
    $routes->get('barangays', 'TaxMapping::getBarangays');
    $routes->get('barangay-boundaries', 'TaxMapping::getBarangayBoundaries');
    $routes->get('neighborhoods', 'TaxMapping::getIrigaNeighborhoods');
    $routes->get('city-boundary', 'TaxMapping::getIrigaCityBoundary');
    $routes->get('boundaries/(:segment)', 'TaxMapping::getBoundaries/$1');
    $routes->post('property/create', 'TaxMapping::createProperty');
    $routes->post('boundary/register', 'TaxMapping::registerBoundary');
    $routes->post('property/(:num)/update', 'TaxMapping::updateProperty/$1');
    $routes->delete('property/(:num)', 'TaxMapping::deleteProperty/$1');
    $routes->get('search', 'TaxMapping::search');
    $routes->post('export', 'TaxMapping::exportData');
    // Google Map Tiles API session endpoint
    $routes->post('tiles/session', 'MapTiles::createSession');
});


// Property Images Management - Moved to owner group to avoid conflicts
// $routes->group('property-images', ['filter' => 'auth'], function ($routes) {
//     $routes->post('upload', 'PropertyImages::uploadImages');
//     $routes->get('property/(:num)', 'PropertyImages::getPropertyImages/$1');
//     $routes->delete('image/(:num)', 'PropertyImages::deleteImage/$1');
//     $routes->post('image/order', 'PropertyImages::updateImageOrder');
//     $routes->post('image/(:num)/approve', 'PropertyImages::approveImage/$1');
//     $routes->get('pending-approval', 'PropertyImages::getPendingApprovalImages');
// });

// Enhanced Tax Mapping Views (single route defined above)
// $routes->get('tax-mapping', 'TaxMapping::index', ['filter' => 'auth']);
// $routes->get('assessor/tax-mapping', 'Assessor::TaxMapping');
