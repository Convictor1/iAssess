<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


// API routes for public tracking
$routes->group('api', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('application/(:segment)', 'Application::trackAPI/$1');
    // Authentication API Routes
    $routes->post('auth/login', 'Auth::login_ac');
    $routes->post('auth/register', 'Auth::register_ac');
    // Property Assessment API Routes
    $routes->group('properties', ['filter' => 'auth'], function ($routes) {
        $routes->get('(:num)/assessment', 'Owner::getPropertyAssessment/$1');
        $routes->get('(:num)/assessments', 'Owner::getPropertyAssessments/$1');
    });
});

// Mobile API routes
$routes->group('mobile/auth', ['namespace' => 'App\\Controllers'], function ($routes) {
    $routes->match(['get', 'post', 'options'], 'login', 'MobileAuth::login');
    $routes->match(['get', 'post', 'options'], 'register', 'MobileAuth::register');
    $routes->match(['get', 'post', 'options'], 'logout', 'MobileAuth::logout');
    $routes->match(['get', 'post', 'options'], 'profile', 'MobileAuth::profile');
    $routes->match(['get', 'post', 'options'], 'update-profile', 'MobileAuth::updateProfile');
    $routes->match(['get', 'post', 'options'], 'upload-profile-picture', 'MobileAuth::uploadProfilePicture');
    $routes->match(['get', 'post', 'options'], 'change-password', 'MobileAuth::changePassword');
    $routes->match(['get', 'post', 'options'], 'submit-transaction', 'MobileAuth::submitTransaction');
    $routes->match(['get', 'post', 'options'], 'transactions', 'MobileAuth::getTransactions');
    $routes->match(['get', 'post', 'options'], 'transaction/(:num)', 'MobileAuth::getTransactionDetails/$1');
    $routes->match(['get', 'post', 'options'], 'transaction/(:num)/cancel', 'MobileAuth::cancelTransaction/$1');
    $routes->match(['get', 'post', 'options'], 'transaction/(:num)/confirm', 'MobileAuth::confirmTransaction/$1');
    $routes->match(['get', 'post', 'options'], 'assessors', 'MobileAuth::getAssessors');
    $routes->match(['get', 'post', 'options'], 'appointments', 'MobileAuth::getAppointments');
    $routes->match(['get', 'post', 'options'], 'appointment/create', 'MobileAuth::createAppointment');
    $routes->match(['get', 'post', 'options'], 'appointment/time-slots', 'MobileAuth::getTimeSlots');
    $routes->match(['get', 'post', 'options'], 'appointment/(:num)/status', 'MobileAuth::updateAppointmentStatus/$1');
    $routes->match(['get', 'post', 'options'], 'appointment/options', 'MobileAuth::getAppointmentOptions');
    // Properties routes
    $routes->match(['get', 'post', 'options'], 'properties', 'MobileAuth::getProperties');
    $routes->match(['get', 'post', 'options'], 'property/(:num)', 'MobileAuth::getPropertyDetails/$1');
    $routes->match(['get', 'post', 'options'], 'property/create', 'MobileAuth::createProperty');
    $routes->match(['get', 'post', 'options'], 'property/(:num)/update', 'MobileAuth::updateProperty/$1');
    $routes->match(['get', 'post', 'options'], 'property/(:num)/delete', 'MobileAuth::deleteProperty/$1');
    $routes->match(['get', 'post', 'options'], 'properties/search', 'MobileAuth::searchProperties');
    $routes->match(['get', 'post', 'options'], 'properties/stats', 'MobileAuth::getPropertyStats');
    $routes->match(['get', 'post', 'options'], 'barangays', 'MobileAuth::getBarangays');
    // Property Images routes
    $routes->match(['get', 'post', 'options'], 'property/(:num)/images', 'MobileAuth::getPropertyImages/$1');
    $routes->match(['get', 'post', 'options'], 'property-image/upload', 'MobileAuth::uploadPropertyImage');
    $routes->match(['get', 'post', 'options'], 'property-image/(:num)/delete', 'MobileAuth::deletePropertyImage/$1');
    $routes->match(['get', 'post', 'options'], 'image-categories', 'MobileAuth::getImageCategories');
    // Property Assessments routes
    $routes->match(['get', 'post', 'options'], 'property/(:num)/assessment', 'MobileAuth::getPropertyAssessment/$1');
    $routes->match(['get', 'post', 'options'], 'property/(:num)/assessments', 'MobileAuth::getPropertyAssessments/$1');
    // Map/Parcels for mobile map plotter
    $routes->match(['get', 'post', 'options'], 'owner-parcels', 'MobileAuth::getOwnerParcels');
    // Documents routes
    $routes->match(['get', 'post', 'options'], 'documents', 'MobileAuth::getDocuments');
    $routes->match(['get', 'post', 'options'], 'documents/serve/(:num)', 'MobileAuth::serveDocument/$1');
    $routes->match(['get', 'post', 'options'], 'documents/upload', 'MobileAuth::uploadDocument');
    $routes->match(['get', 'post', 'options'], 'documents/delete/(:num)', 'MobileAuth::deleteDocument/$1');
    // Notifications routes
    $routes->match(['get', 'post', 'options'], 'notifications', 'MobileAuth::getNotifications');
    $routes->match(['get', 'post', 'options'], 'notifications/(:num)', 'MobileAuth::getNotificationDetails/$1');
    $routes->match(['get', 'post', 'options'], 'notifications/(:num)/read', 'MobileAuth::markNotificationAsRead/$1');
    $routes->match(['get', 'post', 'options'], 'notifications/mark-all-read', 'MobileAuth::markAllNotificationsAsRead');
    // Chat/Messaging routes
    $routes->match(['get', 'post', 'options'], 'chat/conversations', 'MobileAuth::getConversations');
    $routes->match(['get', 'post', 'options'], 'chat/conversations/(:num)/messages', 'MobileAuth::getConversationMessages/$1');
    $routes->match(['get', 'post', 'options'], 'chat/conversations/(:num)/send', 'MobileAuth::sendConversationMessage/$1');
    $routes->match(['get', 'post', 'options'], 'chat/conversation/create', 'MobileAuth::createConversation');
    $routes->match(['get', 'post', 'options'], 'chat/assessors', 'MobileAuth::getChatAssessors');
    $routes->match(['get', 'post', 'options'], 'chat/unread-count', 'MobileAuth::getConversationUnreadCount');
    $routes->match(['get', 'post', 'options'], 'chat/conversations/(:num)/read', 'MobileAuth::markConversationAsRead/$1');
});
// Online tracking/ Bulk download as ZIP
$routes->match(['get', 'post'], 'bulk-download', 'Documents::bulkDownload');
$routes->match(['get', 'post'], 'bulk-download/(:segment)', 'Documents::bulkDownload/$1');
// Debug endpoint for troubleshooting
$routes->get('bulk-debug/(:segment)', 'Documents::bulkDownloadDebug/$1');
// Generatorsing functionality
$routes->post('/home/track', 'Home::track');
// Static asset passthrough (fixes /asset/* when base_url lacks /public)
$routes->get('asset/(.*)', 'Asset::serve/$1');
// Authentication Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::login_ac');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::register_ac');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('auth/forgot-password', 'Auth::forgotPassword');
$routes->post('auth/forgot-password', 'Auth::forgotPasswordAction');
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
    $routes->post('change-password', 'Owner::changePassword');
    //Profile picture upload/removal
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
    // Notifications API
    $routes->get('notifications/all', 'Owner::getAllNotifications');
    $routes->get('notifications/details/(:num)', 'Owner::getNotificationDetails/$1');
    $routes->get('notifications/count', 'Owner::getNotificationsCount');
    $routes->get('notifications/stream', 'Owner::notificationsStream');
    $routes->post('notification/mark-as-read', 'Owner::markNotificationAsRead');
    $routes->post('notification/mark-as-read/(:num)', 'Owner::markNotificationAsReadById/$1');
    $routes->post('notification/mark-as-unread/(:num)', 'Owner::markNotificationAsUnreadById/$1');
    $routes->post('notification/mark-all-as-read', 'Owner::markAllNotificationsAsRead');
    $routes->post('notification/delete', 'Owner::deleteNotification');
    $routes->delete('notification/(:num)', 'Owner::deleteNotification/$1');
    // Related entity details API
    $routes->get('details/(:segment)/(:num)', 'Owner::getRelatedDetails/$1/$2');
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
        $routes->get('generate/sworn-statement', 'Application::downloadForm/sworn_statement');
        $routes->get('generate/untagging-form', 'Application::downloadForm/untagging_form');
    });
    // Owner chat API
    $routes->get('chat/conversations', 'OwnerChatController::conversations');
    $routes->post('chat/conversations', 'OwnerChatController::createConversation');
    $routes->get('chat/conversations/(:num)/messages', 'OwnerChatController::messages/$1');
    $routes->post('chat/conversations/(:num)/messages', 'OwnerChatController::sendMessage/$1');
    $routes->post('chat/upload', 'OwnerChatController::upload');
    $routes->get('chat/search', 'OwnerChatController::search');
    $routes->get('chat/assessors', 'OwnerChatController::getAssessors');
    $routes->get('chat/conversations/(:num)/details', 'OwnerChatController::getConversationDetails/$1');
    $routes->delete('chat/conversations/(:num)', 'OwnerChatController::deleteConversation/$1');
    $routes->post('chat/conversations/(:num)/archive', 'OwnerChatController::archiveConversation/$1');
    $routes->post('chat/conversations/(:num)/unarchive', 'OwnerChatController::unarchiveConversation/$1');
    $routes->get('chat/archived', 'OwnerChatController::archivedConversations');
    $routes->delete('chat/messages/(:num)', 'OwnerChatController::deleteMessage/$1');
    $routes->post('chat/conversations/(:num)/read', 'OwnerChatController::markRead/$1');
    $routes->get('chat/unread-count', 'OwnerChatController::getUnreadCount');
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
    $routes->get('test-property-owners', 'Assessor::testPropertyOwners');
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

    // Profile & Settings
    $routes->get('profile', 'Assessor::getProfile');
    $routes->post('profile/update', 'Assessor::updateProfile');
    $routes->get('settings', 'Assessor::getSettings');
    $routes->post('settings/update', 'Assessor::updateSettings');

    // Chat page (removed - now using sidebar integration)

    // Assessor chat API
    $routes->get('chat/conversations', 'AssessorChatController::conversations');
    $routes->post('chat/conversations', 'AssessorChatController::createConversation');
    $routes->get('chat/conversations/(:num)/messages', 'AssessorChatController::messages/$1');
    $routes->post('chat/conversations/(:num)/messages', 'AssessorChatController::sendMessage/$1');
    $routes->post('chat/upload', 'AssessorChatController::upload');
    $routes->get('chat/search', 'AssessorChatController::search');
    $routes->get('chat/owners', 'AssessorChatController::getOwners');
    $routes->get('chat/conversations/(:num)/details', 'AssessorChatController::getConversationDetails/$1');
    $routes->delete('chat/conversations/(:num)', 'AssessorChatController::deleteConversation/$1');
    $routes->post('chat/conversations/(:num)/archive', 'AssessorChatController::archiveConversation/$1');
    $routes->post('chat/conversations/(:num)/unarchive', 'AssessorChatController::unarchiveConversation/$1');
    $routes->get('chat/archived', 'AssessorChatController::archivedConversations');
    $routes->delete('chat/messages/(:num)', 'AssessorChatController::deleteMessage/$1');
    $routes->post('chat/conversations/(:num)/read', 'AssessorChatController::markRead/$1');
    $routes->get('chat/unread-count', 'AssessorChatController::getUnreadCount');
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
    $routes->get('subdivision-boundaries', 'TaxMapping::getSubdivisionBoundaries');
    $routes->get('boundaries/(:segment)', 'TaxMapping::getBoundaries/$1');
    $routes->post('property/create', 'TaxMapping::createProperty');
    $routes->post('boundary/register', 'TaxMapping::registerBoundary');
    $routes->post('property/(:num)/update', 'TaxMapping::updateProperty/$1');
    $routes->delete('property/(:num)', 'TaxMapping::deleteProperty/$1');
    $routes->get('search', 'TaxMapping::search');
    $routes->post('export', 'TaxMapping::exportData');
    // Owners search (users with role='owner')
    $routes->get('owners', 'TaxMapping::owners');
    $routes->get('owners/(:num)', 'TaxMapping::ownerDetail/$1');
    // Properties by owner (user_id)
    $routes->get('owner-properties', 'TaxMapping::ownerProperties');
    // Sample parcels for testing
    $routes->get('sample-parcels', 'TaxMapping::getSampleParcels');
    $routes->get('owner-parcels/(:num)', 'TaxMapping::getOwnerParcels/$1');
    $routes->get('owner-parcels', 'TaxMapping::getOwnerParcels');
    $routes->get('property-details/(:num)', 'TaxMapping::propertyDetails/$1');
    $routes->post('create-default-assessment/(:num)', 'TaxMapping::createDefaultAssessment/$1');
    $routes->post('parcels', 'TaxMapping::saveParcel');
    $routes->put('parcels/(:num)', 'TaxMapping::updateParcel/$1');
    $routes->delete('parcels/(:num)', 'TaxMapping::deleteParcel/$1');
    $routes->post('points', 'TaxMapping::savePoint');
    // Property Images routes
    $routes->post('images/upload', 'PropertyImagesController::upload');
    $routes->get('images/property/(:num)', 'PropertyImagesController::getByProperty/$1');
    $routes->get('images/parcel/(:num)', 'PropertyImagesController::getByParcel/$1');
    $routes->get('images/pending', 'PropertyImagesController::getPendingApproval');
    $routes->post('images/(:num)/approve', 'PropertyImagesController::approve/$1');
    $routes->post('images/(:num)/reject', 'PropertyImagesController::reject/$1');
    $routes->post('images/bulk-approve', 'PropertyImagesController::bulkApprove');
    $routes->post('images/bulk-reject', 'PropertyImagesController::bulkReject');
    $routes->post('images/set-primary', 'PropertyImagesController::setPrimaryImage');
    $routes->post('images/(:num)/update-order', 'PropertyImagesController::updateOrder/$1');
    $routes->delete('images/(:num)', 'PropertyImagesController::delete/$1');
    $routes->get('images/statistics', 'PropertyImagesController::getStatistics');
    $routes->get('images/categories', 'PropertyImagesController::getCategories');
    $routes->post('images/cleanup', 'PropertyImagesController::cleanupOrphaned');
    $routes->get('images/(:num)/details', 'PropertyImagesController::getDetails/$1');
    // Google Map Tiles API session endpoint
    $routes->post('tiles/session', 'MapTiles::createSession');
});
// Reports & Analytics API Routes - with authentication
$routes->group('assessor/reports', ['filter' => 'auth'], function ($routes) {
    $routes->post('overview', 'ReportsController::overview');
    $routes->post('properties', 'ReportsController::properties');
    $routes->post('assessments', 'ReportsController::assessments');
    $routes->post('transactions', 'ReportsController::transactions');
    $routes->post('appointments', 'ReportsController::appointments');
    $routes->post('users', 'ReportsController::users');
    $routes->post('financial', 'ReportsController::financial');

    // Export routes
    $routes->get('export/all', 'ReportsController::exportAll');
    $routes->get('export/chart', 'ReportsController::exportChart');
    $routes->get('export/table', 'ReportsController::exportTable');
});
