<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\PropertyModel;
use App\Models\TransactionModel;
use App\Models\AppointmentModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Models\AssessmentModel;
use App\Services\NotificationBroadcastService;
use App\Services\NotificationService;
use CodeIgniter\I18n\Time;
use App\Models\PropertyOwnerImagesModel;

class Owner extends BaseController
{
    protected $userModel;
    protected $propertyModel;
    protected $transactionModel;
    protected $appointmentModel;
    protected $documentModel;
    protected $notificationModel;
    protected $assessmentModel;
    protected $session;
    protected $db;
    protected $notificationBroadcastService;
    protected $notificationService;
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->propertyModel = new PropertyModel();
        $this->transactionModel = new TransactionModel();
        $this->appointmentModel = new AppointmentModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->assessmentModel = new AssessmentModel();
        $this->notificationBroadcastService = new NotificationBroadcastService();
        $this->notificationService = new NotificationService();

        // Initialize session with error handling
        try {
            $this->session = \Config\Services::session();
        } catch (\Exception $e) {
            // If session is corrupted, destroy it and start fresh
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }
            $this->session = \Config\Services::session();
            log_message('warning', 'Session was corrupted and restarted: ' . $e->getMessage());
        }

        $this->db = \Config\Database::connect();
    }
    public function index()
    {
        // Check if user is logged in and has owner role  
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return redirect()->to('/auth/login');
        }
        $userId = $this->session->get('user_id');           // Get user data  
        $user = $this->userModel->getSafeUserData($userId);           // Get dashboard statistics  
        $data = [
            'user' => $user,
            'stats' => $this->getDashboardStats($userId),
            'properties' => $this->getOwnerProperties($userId),
            'transactions' => $this->getRecentTransactions($userId),
            'appointments' => $this->getUpcomingAppointments($userId),
            'upcomingEvents' => $this->getUpcomingEvents($userId),
            'documents' => $this->getRecentDocuments($userId),
            'notifications' => $this->getUnreadNotifications($userId),
            'recentActivity' => $this->getRecentActivity($userId)
        ];
        return view('public/owner', $data);
    }
    /**  
     * Get optimized dashboard stats with single query  
     */
    private function getDashboardStats($userId)
    {
        try {
            // Get properties count and status from assessments table with correct status values
            $propertyStats = $this->db->query("
                SELECT 
                    COUNT(DISTINCT p.id) as total_properties,
                    SUM(CASE WHEN a.status = 'approved' THEN 1 ELSE 0 END) as active_properties,
                    SUM(CASE WHEN a.status IN ('draft', 'pending_approval', 'revised') OR a.status IS NULL THEN 1 ELSE 0 END) as pending_properties
                FROM properties p
                LEFT JOIN (
                    SELECT property_id, status
                    FROM assessments a1
                    WHERE a1.id = (
                        SELECT MAX(a2.id) 
                        FROM assessments a2 
                        WHERE a2.property_id = a1.property_id
                    )
                ) a ON p.id = a.property_id
                WHERE p.user_id = ?
            ", [$userId])->getRowArray();

            // Get transaction stats  
            $transactionStats = $this->db->table('transactions')
                ->select('  
                    COUNT(*) as total_transactions,  
                    SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_transactions,  
                    SUM(CASE WHEN status = "in_progress" THEN 1 ELSE 0 END) as active_transactions,  
                    SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_transactions  
                ')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();

            // Get appointment stats  
            $appointmentStats = $this->db->table('appointments')
                ->select('  
                    COUNT(*) as total_appointments,  
                    SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_appointments,  
                    SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) as confirmed_appointments,  
                    SUM(CASE WHEN appointment_date >= CURDATE() THEN 1 ELSE 0 END) as upcoming_appointments  
                ')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();

            // Get document stats  
            $documentStats = $this->db->table('documents')
                ->select('  
                    COUNT(*) as total_documents,  
                    SUM(CASE WHEN verification_status = "verified" THEN 1 ELSE 0 END) as verified_documents,  
                    SUM(CASE WHEN verification_status = "pending" THEN 1 ELSE 0 END) as pending_documents,  
                    SUM(CASE WHEN verification_status = "rejected" THEN 1 ELSE 0 END) as rejected_documents  
                ')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();

            return [
                'properties_count' => $propertyStats['total_properties'] ?? 0,
                'active_properties' => $propertyStats['active_properties'] ?? 0,
                'pending_properties' => $propertyStats['pending_properties'] ?? 0,
                'total_transactions' => $transactionStats['total_transactions'] ?? 0,
                'pending_transactions' => $transactionStats['pending_transactions'] ?? 0,
                'active_transactions' => $transactionStats['active_transactions'] ?? 0,
                'completed_transactions' => $transactionStats['completed_transactions'] ?? 0,
                'total_appointments' => $appointmentStats['total_appointments'] ?? 0,
                'pending_appointments' => $appointmentStats['pending_appointments'] ?? 0,
                'confirmed_appointments' => $appointmentStats['confirmed_appointments'] ?? 0,
                'upcoming_appointments' => $appointmentStats['upcoming_appointments'] ?? 0,
                'total_documents' => $documentStats['total_documents'] ?? 0,
                'verified_documents' => $documentStats['verified_documents'] ?? 0,
                'pending_documents' => $documentStats['pending_documents'] ?? 0,
                'rejected_documents' => $documentStats['rejected_documents'] ?? 0
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting dashboard stats: ' . $e->getMessage());
            // Return default values if there's an error  
            return [
                'properties_count' => 0,
                'active_properties' => 0,
                'pending_properties' => 0,
                'total_transactions' => 0,
                'pending_transactions' => 0,
                'active_transactions' => 0,
                'completed_transactions' => 0,
                'total_appointments' => 0,
                'pending_appointments' => 0,
                'confirmed_appointments' => 0,
                'upcoming_appointments' => 0,
                'total_documents' => 0,
                'verified_documents' => 0,
                'pending_documents' => 0,
                'rejected_documents' => 0
            ];
        }
    }
    private function getOwnerProperties($userId)
    {
        try {
            // Get properties with their latest assessment data  
            $properties = $this->db->query("  
                SELECT   
                    p.*,  
                    a.status as assessment_status,  
                    a.market_value,  
                    a.assessed_value,  
                    a.land_value,  
                    a.improvement_value,  
                    a.assessment_date,  
                    a.assessment_type,  
                    a.total_value,  
                    a.assessment_level,  
                    a.tax_amount,  
                    a.assessment_method,  
                    a.effectivity_year,  
                    a.next_reassessment_date,  
                    a.assessor_notes,  
                    a.admin_comments,  
                    a.revision_reason  
                FROM properties p  
                LEFT JOIN (  
                    SELECT   
                        property_id,  
                        status,  
                        market_value,  
                        assessed_value,  
                        land_value,  
                        improvement_value,  
                        assessment_date,  
                        assessment_type,  
                        total_value,  
                        assessment_level,  
                        tax_amount,  
                        assessment_method,  
                        effectivity_year,  
                        next_reassessment_date,  
                        assessor_notes,  
                        admin_comments,  
                        revision_reason,  
                        created_at  
                    FROM assessments a1  
                    WHERE a1.id = (  
                        SELECT MAX(a2.id)   
                        FROM assessments a2   
                        WHERE a2.property_id = a1.property_id  
                    )  
                ) a ON a.property_id = p.id  
                WHERE p.user_id = ?  
                AND p.status IN ('active', 'pending', 'under_review', 'disputed')  
                ORDER BY p.created_at DESC  
            ", [$userId])->getResultArray();
            // Process properties to ensure proper data structure  
            foreach ($properties as &$property) {
                if (empty($property['assessment_status'])) {
                    // do not force unsupported 'unassessed' status; leave null to reflect no assessment
                    $property['market_value'] = 0;
                    $property['assessed_value'] = 0;
                    $property['land_value'] = 0;
                    $property['improvement_value'] = 0;
                    $property['assessment_date'] = null;
                    $property['assessment_type'] = null;
                    $property['total_value'] = 0;
                    $property['assessment_level'] = 0;
                    $property['tax_amount'] = 0;
                    $property['assessment_method'] = null;
                    $property['effectivity_year'] = null;
                    $property['next_reassessment_date'] = null;
                    $property['assessor_notes'] = null;
                    $property['admin_comments'] = null;
                    $property['revision_reason'] = null;
                }
            }
            return $properties;
        } catch (\Exception $e) {
            log_message('error', 'Error getting owner properties with assessment data: ' . $e->getMessage());
            // Fallback to basic properties if there's an error  
            return $this->propertyModel
                ->where('user_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }
    }
    public function getPropertiesList()
    {
        // Check if user is logged in  
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not logged in'
            ]);
        }
        $userId = $this->session->get('user_id');
        $properties = $this->propertyModel
            ->where('user_id', $userId)
            ->select('id, tax_declaration_no, street, barangay')
            ->orderBy('created_at', 'DESC')
            ->findAll();
        return $this->response->setJSON([
            'success' => true,
            'properties' => $properties
        ]);
    }
    private function getRecentTransactions($userId, $limit = 5)
    {
        return $this->transactionModel
            ->select('transactions.*,   
                     CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,  
                     assessors.position as assessor_position,  
                     assessors.department as assessor_department')
            ->join('users as assessors', 'assessors.user_id = transactions.assigned_to', 'left')
            ->where('transactions.user_id', $userId)
            ->orderBy('transactions.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
    private function getUpcomingAppointments($userId, $limit = 5)
    {
        return $this->appointmentModel
            ->select('appointments.*,   
                     CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,  
                     assessors.position as assessor_position,  
                     assessors.department as assessor_department,  
                     properties.tax_declaration_no,  
                     properties.title_number,  
                     properties.property_type,  
                     properties.property_classification,  
                     properties.unit_no,  
                     properties.lot_no,  
                     properties.block_no,  
                     properties.street,  
                     properties.barangay,  
                     properties.city_municipality,  
                     properties.full_address')
            ->join('users as assessors', 'assessors.user_id = appointments.assigned_to', 'left')
            ->join('properties', 'properties.id = appointments.property_id', 'left')
            ->where('appointments.user_id', $userId)
            ->where('appointments.appointment_date >=', date('Y-m-d'))
            ->orderBy('appointments.appointment_date', 'ASC')
            ->orderBy('appointments.appointment_time', 'ASC')
            ->limit($limit)
            ->findAll();
    }
    private function getRecentDocuments($userId, $limit = 5)
    {
        return $this->documentModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
    private function getUnreadNotifications($userId, $limit = 10)
    {
        return $this->notificationModel
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
    private function getRecentActivity($userId, $limit = 5)
    {
        // Combine recent transactions, appointments, and documents for activity feed  
        $activities = [];           // Recent transactions  
        $transactions = $this->transactionModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->findAll();
        foreach ($transactions as $transaction) {
            $activities[] = [
                'type' => 'transaction',
                'title' => 'Transaction ' . $transaction['transaction_type'],
                'description' => 'Transaction code: ' . $transaction['transaction_code'],
                'date' => $transaction['created_at'],
                'status' => $transaction['status']
            ];
        }           // Recent appointments  
        $appointments = $this->appointmentModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(2)
            ->findAll();
        foreach ($appointments as $appointment) {
            $activities[] = [
                'type' => 'appointment',
                'title' => 'Appointment Scheduled',
                'description' => $appointment['appointment_type'] . ' on ' . date('M d, Y', strtotime($appointment['appointment_date'])),
                'date' => $appointment['created_at'],
                'status' => $appointment['status']
            ];
        }           // Sort by date  
        usort($activities, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        return array_slice($activities, 0, $limit);
    }
    private function getUpcomingEvents($userId, $limit = 3)
    {
        $events = [];           // Get upcoming appointments  
        $appointments = $this->appointmentModel
            ->where('user_id', $userId)
            ->where('appointment_date >=', date('Y-m-d'))
            ->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
            ->limit($limit)
            ->findAll();
        foreach ($appointments as $appointment) {
            $events[] = [
                'title' => $appointment['title'] ?? 'Appointment',
                'type' => ucwords(str_replace('_', ' ', $appointment['appointment_type'])),
                'date' => $appointment['appointment_date'],
                'time' => $appointment['appointment_time'],
                'status' => $appointment['status']
            ];
        }
        return $events;
    }       // Helper method to check authentication  
    private function checkAuth()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return false;
        }
        return true;
    }       // API endpoints for AJAX requests  
    public function getPropertiesData()
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $properties = $this->getOwnerProperties($userId);
        return $this->response->setJSON([
            'success' => true,
            'data' => $properties
        ]);
    }
    public function getAppointmentsData()
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $appointments = $this->appointmentModel
            ->where('user_id', $userId)
            ->orderBy('appointment_date', 'ASC')
            ->findAll();
        return $this->response->setJSON([
            'success' => true,
            'data' => $appointments
        ]);
    }
    public function viewDocument($id = null)
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get document with property details  
            $document = $this->documentModel
                ->select('documents.*, properties.tax_declaration_no as property_name')
                ->join('properties', 'properties.id = documents.property_id', 'left')
                ->where('documents.id', $id)
                ->where('documents.user_id', $userId)
                ->first();
            if (!$document) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Document not found'
                ]);
            }               // Add file URL for preview if it's an image  
            $document['preview_url'] = null;
            $document['file_url'] = base_url('uploads/documents/' . $document['file_path']);               // If it's an image, use it as preview  
            if (in_array($document['mime_type'], ['image/jpeg', 'image/png', 'image/gif'])) {
                $document['preview_url'] = $document['file_url'];
            }
            return $this->response->setJSON([
                'success' => true,
                'document' => $document
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error viewing document: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load document details'
            ]);
        }
    }
    public function getDocumentsData()
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get user's documents  
            $documents = $this->documentModel
                ->where('user_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->findAll();               // Get document statistics  
            $totalCount = count($documents);
            $verifiedCount = 0;
            $pendingCount = 0;
            $rejectedCount = 0;
            foreach ($documents as $doc) {
                switch ($doc['verification_status']) {
                    case 'verified':
                        $verifiedCount++;
                        break;
                    case 'pending':
                        $pendingCount++;
                        break;
                    case 'rejected':
                        $rejectedCount++;
                        break;
                }
            }
            $stats = [
                'total' => $totalCount,
                'verified' => $verifiedCount,
                'pending' => $pendingCount,
                'rejected' => $rejectedCount
            ];
            return $this->response->setJSON([
                'success' => true,
                'documents' => $documents,
                'stats' => $stats,
                'data' => $stats // Keep for backward compatibility  
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching documents: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch documents'
            ]);
        }
    }
    public function exportProperties()
    {
        if (!$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get user's properties  
            $properties = $this->getOwnerProperties($userId);               // Prepare CSV headers  
            $headers = [
                'Tax Declaration No',
                'Title Number',
                'Property Type',
                'Classification',
                'Unit No',
                'Lot No',
                'Block No',
                'Street',
                'Barangay',
                'City/Municipality',
                'Province',
                'Full Address',
                'Land Area (sq.m)',
                'Floor Area (sq.m)',
                'Market Value',
                'Assessed Value',
                'Tax Amount',
                'Status',
                'Year Constructed',
                'Created Date',
                'Updated Date'
            ];               // Prepare CSV data  
            $csvData = [];
            $csvData[] = $headers;
            foreach ($properties as $property) {
                $csvData[] = [
                    $property['tax_declaration_no'] ?? '',
                    $property['title_number'] ?? '',
                    $property['property_type'] ?? '',
                    $property['property_classification'] ?? '',
                    $property['unit_no'] ?? '',
                    $property['lot_no'] ?? '',
                    $property['block_no'] ?? '',
                    $property['street'] ?? '',
                    $property['barangay'] ?? '',
                    $property['city_municipality'] ?? '',
                    $property['province'] ?? '',
                    $property['full_address'] ?? '',
                    $property['land_area'] ?? '',
                    $property['floor_area'] ?? '',
                    $property['market_value'] ?? '',
                    $property['assessed_value'] ?? '',
                    $property['tax_amount'] ?? '',
                    $property['status'] ?? '',
                    $property['year_constructed'] ?? '',
                    $property['created_at'] ?? '',
                    $property['updated_at'] ?? ''
                ];
            }               // Generate CSV content  
            $output = fopen('php://temp', 'r+');
            foreach ($csvData as $row) {
                fputcsv($output, $row);
            }
            rewind($output);
            $csvContent = stream_get_contents($output);
            fclose($output);               // Set headers for file download  
            $this->response->setHeader('Content-Type', 'text/csv');
            $this->response->setHeader('Content-Disposition', 'attachment; filename="properties-export-' . date('Y-m-d') . '.csv"');
            return $this->response->setBody($csvContent);
        } catch (\Exception $e) {
            log_message('error', 'Error exporting properties: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to export properties'
            ]);
        }
    }

    public function createProperty()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $data = $this->request->getJSON(true);

        // Debug: Log the received data
        log_message('info', 'Property creation request - User ID: ' . $userId . ', Data: ' . json_encode($data));

        // Add user_id to the data  
        $data['user_id'] = $userId;
        // Note: Status is now managed through assessments table, not properties table           
        try {
            $propertyId = $this->propertyModel->insert($data);
            if ($propertyId) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property added successfully',
                    'property_id' => $propertyId
                ]);
            } else {
                $errors = $this->propertyModel->errors();
                $errorMessage = 'Failed to add property';

                if (!empty($errors)) {
                    $errorMessage .= ': ' . implode(', ', $errors);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors' => $errors
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Property creation error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Check if tax declaration number already exists
     */
    public function checkTaxDeclaration($taxDeclarationNo)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $exists = $this->propertyModel->getByTaxDeclarationNo($taxDeclarationNo) !== null;

            return $this->response->setJSON([
                'exists' => $exists
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'exists' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**  
     * Create new transaction (following Application.php structure)  
     */
    public function createTransaction()
    {
        // Check if user is logged in and is a property owner  
        if (!$this->session->get('user_id') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }
        try {
            // Step 1: Validate and extract request data  
            $requestData = $this->validateTransactionRequest();               // Step 2: Process data based on transaction type  
            $transactionData = $this->processTransactionData($requestData);               // Step 3: Validate processed data  
            $this->validateTransactionData($transactionData);               // Step 4: Save to database with retry logic  
            $transactionId = $this->saveTransactionWithRetry($transactionData);               // Step 5: Return success response (email notification removed)  
            return $this->respondTransactionSuccess($transactionData);
        } catch (\InvalidArgumentException $e) {
            log_message('error', 'Transaction validation error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        } catch (\Exception $e) {
            log_message('error', 'Transaction submission error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'An error occurred while processing your transaction. Please try again.']);
        }
    }

    /**  
     * Validate incoming transaction request  
     */
    private function validateTransactionRequest(): array
    {
        // Extract request data (handle both JSON and form data)  
        $requestData = $this->request->getJSON(true) ?: $this->request->getPost();
        if (empty($requestData)) {
            throw new \InvalidArgumentException('No data received');
        }           // Validate required transaction type  
        if (empty($requestData['transaction_type'])) {
            throw new \InvalidArgumentException('Transaction type is required');
        }           // Validate transaction type matches expected values  
        $validTypes = ['Assessment', 'Certification', 'Certificate of No Property'];
        if (!in_array($requestData['transaction_type'], $validTypes)) {
            throw new \InvalidArgumentException('Invalid transaction type');
        }
        log_message('debug', 'Transaction request validated: ' . json_encode($requestData));
        return $requestData;
    }
    /**  
     * Process transaction data following the exact flow  
     */
    private function processTransactionData(array $requestData): array
    {
        // Generate unique transaction code  
        $transactionCode = $this->generateTransactionCode();           // Determine assigned assessor: use provided one or auto-assign  
        $assignedTo = null;
        if (!empty($requestData['assigned_to'])) {
            $assignedTo = $requestData['assigned_to'];
        } else {
            // Auto-assign based on transaction type  
            $assignedTo = $this->getAutoAssignedAssessor(
                $requestData['transaction_type'],
                $requestData['sub_transaction'] ?? ''
            );
        }           // Base transaction data (common to all flows)  
        $transactionData = [
            'user_id' => $this->session->get('user_id'),
            'transaction_code' => $transactionCode,
            'transaction_type' => $requestData['transaction_type'],
            'status' => 'pending',
            'priority' => 'normal',
            'assigned_to' => $assignedTo, // Can be null, manually assigned, or auto-assigned  
            'created_at' => Time::now()->toDateTimeString(),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString()
        ];           // Process based on transaction type  
        switch ($requestData['transaction_type']) {
            case 'Assessment':
                return array_merge($transactionData, $this->processAssessmentTransactionFlow($requestData));
            case 'Certification':
                return array_merge($transactionData, $this->processCertificationTransactionFlow($requestData));
            case 'Certificate of No Property':
                return array_merge($transactionData, $this->processCertificateOfNoPropertyTransactionFlow($requestData));
            default:
                throw new \InvalidArgumentException('Unsupported transaction type');
        }
    }
    /**  
     * Process Assessment Transaction flow  
     */
    private function processAssessmentTransactionFlow(array $requestData): array
    {
        return [
            'sub_transaction' => $requestData['sub_transaction'] ?? '',
            'owner_name' => $requestData['owner_name'] ?? '',
            'tax_declaration_nos' => $requestData['tax_declaration_nos'] ?? '',
            'title_number' => $requestData['title_number'] ?? '',
            'unit_no' => $requestData['unit_no'] ?? '',
            'lot_no' => $requestData['lot_no'] ?? '',
            'block_no' => $requestData['block_no'] ?? '',
            'street' => $requestData['street'] ?? '',
            'location' => $requestData['location'] ?? '',
            'barangay' => $requestData['barangay'] ?? '',
            'requestor_name' => $requestData['requestor_name'] ?? '',
            'requestor_address' => $requestData['requestor_address'] ?? '',
            'contact_number' => $requestData['contact_number'] ?? '',
            'email_address' => $requestData['email_address'] ?? '',
            'purpose' => $requestData['purpose'] ?? '',
            'requirements' => 'Standard requirements as per service type'
        ];
    }
    /**  
     * Process Certification flow  
     */
    private function processCertificationTransactionFlow(array $requestData): array
    {
        return [
            'sub_transaction' => $requestData['sub_transaction'] ?? '',
            'owner_name' => $requestData['owner_name'] ?? '',
            'tax_declaration_nos' => $requestData['tax_declaration_nos'] ?? '',
            'title_number' => $requestData['title_number'] ?? '',
            'unit_no' => $requestData['unit_no'] ?? '',
            'lot_no' => $requestData['lot_no'] ?? '',
            'block_no' => $requestData['block_no'] ?? '',
            'street' => $requestData['street'] ?? '',
            'location' => $requestData['location'] ?? '',
            'barangay' => $requestData['barangay'] ?? '',
            'cert_types' => $requestData['cert_types'] ?? '',
            'cert_copies' => $requestData['cert_copies'] ?? '',
            'traceback_year' => $requestData['traceback_year'] ?? '',
            'requestor_name' => $requestData['requestor_name'] ?? '',
            'requestor_address' => $requestData['requestor_address'] ?? '',
            'contact_number' => $requestData['contact_number'] ?? '',
            'email_address' => $requestData['email_address'] ?? '',
            'purpose' => $requestData['purpose'] ?? '',
            'requirements' => 'Standard requirements as per service type'
        ];
    }
    /**  
     * Process Certificate of No Property flow  
     */
    private function processCertificateOfNoPropertyTransactionFlow(array $requestData): array
    {
        return [
            'sub_transaction' => 'cert_no_property',
            'names_to_search' => $requestData['names_to_search'] ?? '',
            'requestor_name' => $requestData['requestor_name'] ?? '',
            'requestor_address' => $requestData['requestor_address'] ?? '',
            'contact_number' => $requestData['contact_number'] ?? '',
            'email_address' => $requestData['email_address'] ?? '',
            'purpose' => $requestData['purpose'] ?? '',
            'requirements' => 'Standard requirements as per service type'
        ];
    }
    /**  
     * Validate processed transaction data  
     */
    private function validateTransactionData(array $transactionData): void
    {
        // Validate based on transaction type  
        switch ($transactionData['transaction_type']) {
            case 'Assessment':
            case 'Certification':
                $this->validatePropertyTransactionData($transactionData);
                break;
            case 'Certificate of No Property':
                $this->validateCertificateOfNoPropertyTransactionData($transactionData);
                break;
        }           // Common validation for all types  
        $this->validateCommonTransactionData($transactionData);
    }
    /**  
     * Validate property transaction data (Assessment & Certification)  
     */
    private function validatePropertyTransactionData(array $data): void
    {
        $required = ['owner_name', 'location', 'barangay'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required for property transactions");
            }
        }           // Validate either tax declaration or title number exists  
        if (empty($data['tax_declaration_nos']) && empty($data['title_number'])) {
            throw new \InvalidArgumentException('Either Tax Declaration Number or Title Number is required');
        }
    }
    /**  
     * Validate Certificate of No Property data  
     */
    private function validateCertificateOfNoPropertyTransactionData(array $data): void
    {
        $required = ['names_to_search'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required for Certificate of No Property");
            }
        }           // Validate names_to_search format  
        if (strlen(trim($data['names_to_search'])) < 3) {
            throw new \InvalidArgumentException('Names to search must be at least 3 characters long');
        }
    }
    /**  
     * Validate common data for all transaction types  
     */
    private function validateCommonTransactionData(array $data): void
    {
        $required = ['requestor_name', 'requestor_address', 'contact_number', 'email_address', 'purpose'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required");
            }
        }           // Validate email format  
        if (!filter_var($data['email_address'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address format');
        }           // Validate Philippine mobile number format  
        if (!preg_match('/^09[0-9]{9}$/', $data['contact_number'])) {
            throw new \InvalidArgumentException('Invalid contact number format. Use 09XXXXXXXXX format');
        }           // Validate assigned assessor if provided  
        if (!empty($data['assigned_to'])) {
            $this->validateAssignedAssessor($data['assigned_to']);
        }
    }
    /**  
     * Get auto-assigned assessor based on transaction type  
     */
    private function getAutoAssignedAssessor(string $transactionType, string $subTransaction = ''): ?int
    {
        try {
            $department = $this->mapTransactionToDepartment($transactionType, $subTransaction);
            if (!$department) {
                log_message('info', 'Auto-assignment: No department mapped for transaction type: ' . $transactionType);
                return null;
            }

            log_message('info', 'Auto-assignment: Looking for assessors in department: ' . $department);

            // Get available assessors from the mapped department  
            $assessors = $this->userModel
                ->where('role', 'assessor')
                ->where('status', 'active')
                ->where('department', $department)
                ->findAll();

            log_message('info', 'Auto-assignment: Found ' . count($assessors) . ' assessors in department ' . $department);

            if (empty($assessors)) {
                log_message('warning', 'Auto-assignment: No assessors found in department ' . $department);
                return null;
            }

            // Implement workload-based assignment (least busy assessor gets the task)
            $lowestLoadAssessor = null;
            $lowestLoad = PHP_INT_MAX;

            foreach ($assessors as $assessor) {
                $assessorId = $assessor['user_id'];

                // Count pending transactions for this assessor
                $pendingTransactions = $this->transactionModel
                    ->where('assigned_to', $assessorId)
                    ->whereIn('status', ['pending', 'in_progress'])
                    ->countAllResults();

                // Count pending appointments for this assessor
                $pendingAppointments = $this->appointmentModel
                    ->where('assigned_to', $assessorId)
                    ->whereIn('status', ['pending', 'scheduled'])
                    ->countAllResults();

                $totalLoad = $pendingTransactions + $pendingAppointments;

                if ($totalLoad < $lowestLoad) {
                    $lowestLoad = $totalLoad;
                    $lowestLoadAssessor = $assessorId;
                }
            }

            $selectedUserId = $lowestLoadAssessor;

            log_message('info', 'Auto-assignment: Selected assessor ID ' . $selectedUserId . ' with load ' . $lowestLoad . ' for department ' . $department . ' (from ' . count($assessors) . ' assessors)');

            return $selectedUserId;
        } catch (\Exception $e) {
            log_message('error', 'Auto-assignment failed: ' . $e->getMessage());
            return null;
        }
    }
    /**  
     * Map transaction type to appropriate department  
     */
    private function mapTransactionToDepartment(string $transactionType, string $subTransaction = ''): ?string
    {
        $mapping = [
            'Assessment' => 'Assessment & Appraisal Division - Land', // Default to Land for assessments  
            'Certification' => 'Tax Declaration Services',
            'Certificate of No Property' => 'Tax Declaration Services', // Fallback since Records & Documentation doesn't exist  
            'Property Transfer' => 'Property Transfer Services'
        ];           // Special handling for Assessment sub-types  
        if ($transactionType === 'Assessment') {
            // You could add logic here to determine Land vs Building vs Machinery  
            // based on sub_transaction or other criteria  
            if (stripos($subTransaction, 'building') !== false) {
                return 'Assessment & Appraisal Division - Building';
            } elseif (stripos($subTransaction, 'machinery') !== false) {
                return 'Assessment & Appraisal Division - Machinery';
            }
            // Default to Land division  
            return 'Assessment & Appraisal Division - Land';
        }
        return $mapping[$transactionType] ?? null;
    }
    /**  
     * Validate assigned assessor  
     */
    private function validateAssignedAssessor($assessorId): void
    {
        $assessor = $this->userModel
            ->where('user_id', $assessorId)
            ->where('role', 'assessor')
            ->where('status', 'active')
            ->first();
        if (!$assessor) {
            throw new \InvalidArgumentException('Invalid or inactive assessor selected');
        }
    }
    /**  
     * Save transaction with retry logic  
     */
    private function saveTransactionWithRetry(array $transactionData): int
    {
        $maxRetries = 3;
        $attempt = 0;
        while ($attempt < $maxRetries) {
            try {
                $transactionId = $this->transactionModel->insert($transactionData);
                if ($transactionId) {
                    log_message('info', "Transaction saved successfully. ID: {$transactionId}, Code: {$transactionData['transaction_code']}");

                    // Auto-generate appointment for this transaction
                    $this->autoGenerateAppointment($transactionId, $transactionData);

                    return $transactionId;
                }
                throw new \Exception('Database insert returned false');
            } catch (\Exception $e) {
                $attempt++;
                log_message('error', "Database save attempt {$attempt} failed: " . $e->getMessage());
                if ($attempt >= $maxRetries) {
                    throw new \Exception("Failed to save transaction after {$maxRetries} attempts: " . $e->getMessage());
                }                   // Wait before retry (exponential backoff)  
                usleep(100000 * $attempt); // 0.1s, 0.2s, 0.3s  
            }
        }
        throw new \Exception("Failed to save transaction after {$maxRetries} attempts");
    }

    /**
     * Auto-generate appointment for transaction or assessment
     */
    private function autoGenerateAppointment(int $transactionId, array $transactionData): void
    {
        try {
            // Check if appointment already exists for this transaction to prevent duplication
            $existingAppointment = $this->appointmentModel
                ->where('transaction_id', $transactionId)
                ->first();

            if ($existingAppointment) {
                log_message('info', "Appointment already exists for transaction ID: {$transactionId}");
                return;
            }

            // Get the next available appointment slot
            $appointmentSlot = $this->getNextAvailableAppointmentSlot($transactionData['assigned_to'] ?? null);

            if (!$appointmentSlot) {
                log_message('warning', "No available appointment slot found for transaction ID: {$transactionId}");
                return;
            }

            // Determine appointment type based on transaction type
            $appointmentType = $this->mapTransactionToAppointmentType($transactionData['transaction_type']);

            // Create appointment data
            $appointmentData = [
                'user_id' => $transactionData['user_id'],
                'transaction_id' => $transactionId,
                'appointment_type' => $appointmentType,
                'appointment_date' => $appointmentSlot['date'],
                'appointment_time' => $appointmentSlot['time'],
                'duration_minutes' => 60, // Default 1 hour
                'title' => $this->generateAppointmentTitle($transactionData),
                'description' => $this->generateAppointmentDescription($transactionData),
                'assigned_to' => $transactionData['assigned_to'] ?? null,
                'status' => 'pending',
                'priority' => $transactionData['priority'] ?? 'normal'
            ];

            // Insert the appointment
            $appointmentId = $this->appointmentModel->insert($appointmentData);

            if ($appointmentId) {
                log_message('info', "Auto-generated appointment ID: {$appointmentId} for transaction ID: {$transactionId}");

                // Create notification for the user about the auto-generated appointment
                $this->createAppointmentNotification($transactionData['user_id'], $appointmentId, $appointmentData);
            } else {
                log_message('error', "Failed to auto-generate appointment for transaction ID: {$transactionId}");
            }
        } catch (\Exception $e) {
            log_message('error', "Error auto-generating appointment for transaction ID: {$transactionId} - " . $e->getMessage());
        }
    }

    /**
     * Get the next available appointment slot (1 day ahead, avoiding holidays and weekends)
     */
    private function getNextAvailableAppointmentSlot(?int $assessorId = null): ?array
    {
        $schedule = config('Schedule');
        $workingHours = $schedule->workingHours ?? ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];

        // Start from tomorrow (1 day ahead)
        $currentDate = Time::now($schedule->timezone ?? 'Asia/Manila')->addDays(1);
        $maxDaysToCheck = 30; // Check up to 30 days ahead
        $daysChecked = 0;

        while ($daysChecked < $maxDaysToCheck) {
            $dateString = $currentDate->toDateString();

            // Check if this date is available (not weekend/holiday)
            $dayBlackoutReason = $this->getDayBlackoutReason($dateString);

            if ($dayBlackoutReason === null) {
                // Day is available, check for time slots
                foreach ($workingHours as $time) {
                    // Check if this time slot is available
                    $isAvailable = $this->appointmentModel->checkAvailability($dateString, $time, 60);

                    if ($isAvailable) {
                        // If assessor is specified, check their availability
                        if ($assessorId) {
                            $assessorAvailable = $this->checkAssessorAvailability($assessorId, $dateString, $time);
                            if (!$assessorAvailable) {
                                continue; // Try next time slot
                            }
                        }

                        return [
                            'date' => $dateString,
                            'time' => $time
                        ];
                    }
                }
            }

            // Move to next day
            $currentDate = $currentDate->addDays(1);
            $daysChecked++;
        }

        return null; // No available slot found
    }

    /**
     * Check if day is blacked out (weekend/holiday)
     */
    private function getDayBlackoutReason(string $date): ?string
    {
        $schedule = config('Schedule');
        $tz = $schedule->timezone ?? 'Asia/Manila';
        $day = Time::parse($date, $tz);

        if (!$day) {
            return 'blackout'; // invalid date treated as blocked
        }

        // Weekday check (1..7 Mon..Sun)
        $isoDow = (int) $day->format('N');
        if (in_array($isoDow, $schedule->disabledWeekdays ?? [])) {
            return 'weekend';
        }

        // Recurring MD check
        $md = $day->format('m-d');
        if (in_array($md, $schedule->recurringBlackoutMd ?? [])) {
            // Special-case Tinagba comment or local festival label
            if ($md === '02-11') {
                return 'municipal';
            }
            return 'holiday';
        }

        // One-off Y-m-d proclamations
        $ymd = $day->toDateString();
        if (in_array($ymd, $schedule->oneOffBlackoutYmd ?? [])) {
            return 'holiday';
        }

        return null;
    }

    /**
     * Check if assessor is available at specific date/time
     */
    private function checkAssessorAvailability(int $assessorId, string $date, string $time): bool
    {
        // Check if assessor has any conflicting appointments
        $conflictingAppointments = $this->appointmentModel
            ->where('assigned_to', $assessorId)
            ->where('appointment_date', $date)
            ->where('appointment_time', $time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->countAllResults();

        return $conflictingAppointments === 0;
    }

    /**
     * Map transaction type to appointment type
     */
    private function mapTransactionToAppointmentType(string $transactionType): string
    {
        $mapping = [
            'Assessment' => 'property_inspection',
            'Certification' => 'document_submission',
            'Certificate of No Property' => 'consultation',
            'Property Transfer' => 'consultation'
        ];

        return $mapping[$transactionType] ?? 'consultation';
    }

    /**
     * Generate appointment title based on transaction data
     */
    private function generateAppointmentTitle(array $transactionData): string
    {
        $transactionType = $transactionData['transaction_type'];
        $transactionCode = $transactionData['transaction_code'];

        return "Auto-scheduled: {$transactionType} - {$transactionCode}";
    }

    /**
     * Generate appointment description based on transaction data
     */
    private function generateAppointmentDescription(array $transactionData): string
    {
        $transactionType = $transactionData['transaction_type'];
        $transactionCode = $transactionData['transaction_code'];
        $ownerName = $transactionData['owner_name'] ?? $transactionData['requestor_name'] ?? 'N/A';

        $description = "Automatically scheduled appointment for {$transactionType} transaction.\n\n";
        $description .= "Transaction Code: {$transactionCode}\n";
        $description .= "Property Owner: {$ownerName}\n";

        if (!empty($transactionData['location'])) {
            $description .= "Location: {$transactionData['location']}\n";
        }

        if (!empty($transactionData['tax_declaration_nos'])) {
            $description .= "Tax Declaration No: {$transactionData['tax_declaration_nos']}\n";
        }

        $description .= "\nThis appointment was automatically generated. Please contact the office if you need to reschedule.";

        return $description;
    }

    /**
     * Create notification for auto-generated appointment
     */
    private function createAppointmentNotification(int $userId, int $appointmentId, array $appointmentData): void
    {
        try {
            $this->notificationService->appointmentScheduled(
                $userId,
                $appointmentData['appointment_date'],
                $appointmentData['appointment_time'],
                $appointmentId
            );
            log_message('info', "Created notification for auto-generated appointment ID: {$appointmentId}");
        } catch (\Exception $e) {
            log_message('error', "Failed to create notification for auto-generated appointment: " . $e->getMessage());
        }
    }
    /**  
     * Handle email notification without blocking submission  
     */
    private function handleTransactionEmailNotification(array $transactionData): void
    {
        try {
            $this->sendTransactionEmailNotification($transactionData);
            log_message('info', "Transaction email notification sent successfully for: {$transactionData['transaction_code']}");
        } catch (\Exception $e) {
            // Email failure should not block submission  
            log_message('error', "Transaction email notification failed for {$transactionData['transaction_code']}: " . $e->getMessage());
        }
    }
    /**  
     * Send transaction email notification  
     */
    private function sendTransactionEmailNotification(array $transactionData): void
    {
        try {
            $email = \Config\Services::email();               // Configure email settings  
            $fromEmail = 'noreply@irigacity.gov.ph';
            $fromName = "Iriga City Assessor's Office";
            $email->setFrom($fromEmail, $fromName);
            $email->setTo($transactionData['email_address']);
            $email->setSubject('Transaction Submitted - ' . $transactionData['transaction_code']);               // Build email message  
            $message = $this->buildTransactionEmailMessage($transactionData);
            $email->setMessage($message);
            if (!$email->send()) {
                throw new \Exception('Email send failed: ' . $email->printDebugger());
            }
            log_message('info', 'Transaction email notification sent successfully to: ' . $transactionData['email_address']);
        } catch (\Exception $e) {
            log_message('error', 'Transaction email notification failed: ' . $e->getMessage());
            throw $e;
        }
    }
    /**  
     * Build email message for transaction  
     */
    private function buildTransactionEmailMessage(array $transactionData): string
    {
        $transactionType = $transactionData['transaction_type'];
        $transactionCode = $transactionData['transaction_code'];
        $requestorName = $transactionData['requestor_name'];
        $html = '  
        <!DOCTYPE html>  
        <html>  
        <head>  
            <meta charset="utf-8">  
            <title>Transaction Submitted - Iriga City iAssess</title>  
            <style>  
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }  
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }  
                .header { background: #4e73df; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }  
                .content { background: #f8f9fc; padding: 30px; border: 1px solid #e3e6f0; }  
                .footer { background: #5a5c69; color: white; padding: 15px; text-align: center; border-radius: 0 0 8px 8px; font-size: 12px; }  
                .info-box { background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 20px; margin: 20px 0; }  
            </style>  
        </head>  
        <body>  
            <div class="container">  
                <div class="header">  
                    <h2>iAssess - Iriga City</h2>  
                    <p>Transaction Confirmation</p>  
                </div>  
                  
                <div class="content">  
                    <h3>Dear ' . htmlspecialchars($requestorName) . ',</h3>  
                      
                    <p>Thank you for submitting your transaction request. We have successfully received your application with transaction number <strong>' . htmlspecialchars($transactionCode) . '</strong>.</p>  
                      
                    <div class="info-box">  
                        <h4>📋 Transaction Details</h4>  
                        <table style="width: 100%; border-collapse: collapse;">  
                            <tr style="border-bottom: 1px solid #e3e6f0;">  
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Code:</td>  
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionCode) . '</td>  
                            </tr>  
                            <tr style="border-bottom: 1px solid #e3e6f0;">  
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Type:</td>  
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionType) . '</td>  
                            </tr>  
                            <tr style="border-bottom: 1px solid #e3e6f0;">  
                                <td style="padding: 8px 0; font-weight: bold;">Date Submitted:</td>  
                                <td style="padding: 8px 0;">' . date('F j, Y g:i A') . '</td>  
                            </tr>  
                        </table>  
                    </div>  
                      
                    <div class="info-box">  
                        <h4>📅 Next Steps</h4>  
                        <ol>  
                            <li>Keep this tracking number for reference</li>  
                            <li>Monitor your transaction status in the dashboard</li>  
                            <li>You will be notified of any updates</li>  
                            <li>Visit our office if additional documents are required</li>  
                        </ol>  
                    </div>  
                      
                    <p style="color: #5a5c69; font-size: 14px;">  
                        📞 <strong>Need Help?</strong><br>  
                        Contact us at: (054) 299-0000<br>  
                        Email: assessor@irigacity.gov.ph<br>  
                        Office Hours: Monday to Friday, 8:00 AM - 4:00 PM  
                    </p>  
                </div>  
                  
                <div class="footer">  
                    <p>© ' . date('Y') . ' City Government of Iriga. All rights reserved.</p>  
                    <p>This is an automated message. Please do not reply to this email.</p>  
                </div>  
            </div>  
        </body>  
        </html>';
        return $html;
    }
    /**  
     * Return success response  
     */
    private function respondTransactionSuccess(array $transactionData): \CodeIgniter\HTTP\ResponseInterface
    {
        // Business rule: Do not notify owner for self-submitted transactions.
        // Removed creation-time notification here. Prepare enhanced success message for UI overlay instead.
        // Prepare enhanced success message for advanced notification  
        $successMessage = " Transaction submitted successfully!\n\n" .
            " Transaction Code: {$transactionData['transaction_code']}\n" .
            " Type: {$transactionData['transaction_type']}\n" .
            " Requestor: " . ($transactionData['requestor_name'] ?? 'N/A') . "\n\n" .
            " Your request has been received and is being processed.\n" .
            " Track your transaction status in your dashboard.";
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Transaction submitted successfully!',
            'transaction_code' => $transactionData['transaction_code'],
            'data' => [
                'transaction_code' => $transactionData['transaction_code'],
                'transaction_type' => $transactionData['transaction_type'],
                'requestor_name' => $transactionData['requestor_name'] ?? '',
                'appointment_date' => Time::now()->addDays(7)->toDateString() // Estimated processing date (7 days)  
            ],
            // Enhanced notification data for frontend  
            'notification' => [
                'type' => 'success',
                'title' => 'Transaction Submitted Successfully!',
                'message' => $successMessage,
                'duration' => 8000, // Show for 8 seconds  
                'showIcon' => true,
                'allowDismiss' => true
            ]
        ]);
    }       // ===== APPOINTMENT MANAGEMENT METHODS =====       /**  

    public function getTimeSlots()
    {
        $date = $this->request->getGet('date');
        if (!$date) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Date parameter is required'
            ]);
        }           // Validate date format and ensure it's not in the past  
        if (!strtotime($date) || $date < date('Y-m-d')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid date or date is in the past'
            ]);
        }
        try {
            $result = $this->appointmentModel->getAvailableTimeSlots($date);
            return $this->response->setJSON([
                'success' => true,
                'date' => $result['date'] ?? $date,
                'day_unavailable' => $result['day_unavailable'] ?? false,
                'day_reason' => $result['day_reason'] ?? null,
                'time_slots' => $result['slots'] ?? [],
                'all_unavailable' => $result['all_unavailable'] ?? false,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching time slots: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching time slots: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Create a new appointment  
     */
    public function createAppointment()
    {
        $userId = $this->session->get('user_id');
        $input = json_decode($this->request->getBody(), true);           // Validation rules  
        $rules = [
            'appointment_date' => 'required|valid_date',
            'appointment_time' => 'required',
            'appointment_type' => 'required|in_list[consultation,document_submission,property_inspection,meeting,other]',
            'title' => 'required|max_length[255]',
            'description' => 'required|max_length[1000]',
            'priority' => 'permit_empty|in_list[low,normal,high,urgent]',
            'duration_minutes' => 'permit_empty|integer|greater_than[0]'
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }
        try {
            // Block blackout days entirely before slot check
            $dayCheck = $this->appointmentModel->getAvailableTimeSlots($input['appointment_date']);
            if (!empty($dayCheck['day_unavailable'])) {
                $reason = $dayCheck['day_reason'] ?? 'blackout';
                $reasonMap = [
                    'weekend' => 'Weekends are unavailable for scheduling.',
                    'holiday' => 'This date is a holiday and cannot be booked.',
                    'municipal' => 'This date is a local festival/municipal holiday and cannot be booked.',
                    'blackout' => 'This date is unavailable for scheduling.',
                ];
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $reasonMap[$reason] ?? 'Selected date is unavailable for scheduling.'
                ]);
            }

            // Check if the selected time slot is still available  
            $isAvailable = $this->appointmentModel->checkAvailability(
                $input['appointment_date'],
                $input['appointment_time'],
                $input['duration_minutes'] ?? 60
            );
            if (!$isAvailable) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Selected time slot is no longer available'
                ]);
            }               // Prepare appointment data  
            $appointmentData = [
                'user_id' => $userId,
                'appointment_type' => $input['appointment_type'],
                'appointment_date' => $input['appointment_date'],
                'appointment_time' => $input['appointment_time'],
                'duration_minutes' => $input['duration_minutes'] ?? 60,
                'title' => $input['title'],
                'description' => $input['description'],
                'location' => $input['location'] ?? '',
                'priority' => $input['priority'] ?? 'normal',
                'notes' => $input['notes'] ?? '',
                'status' => 'pending'
            ];               // Validate assigned assessor if provided  
            if (!empty($input['assigned_to'])) {
                // Check if assessor exists and is active  
                $assessor = $this->userModel->where('user_id', $input['assigned_to'])
                    ->where('role', 'assessor')
                    ->where('status', 'active')
                    ->first();
                if (!$assessor) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Invalid or inactive assessor selected'
                    ]);
                }
                $appointmentData['assigned_to'] = $assessor['user_id'];
            }               // Add property if provided (optional)  
            if (!empty($input['property_id'])) {
                $appointmentData['property_id'] = $input['property_id'];
            }               // Insert appointment  
            $appointmentId = $this->appointmentModel->insert($appointmentData);
            if ($appointmentId) {
                // Generate appointment reference  
                $appointmentRef = 'APT' . date('Y') . str_pad($appointmentId, 6, '0', STR_PAD_LEFT);

                // Create notification for the scheduled appointment
                $this->notificationService->appointmentScheduled(
                    $userId,
                    $appointmentData['appointment_date'],
                    $appointmentData['appointment_time'],
                    $appointmentId
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Appointment scheduled successfully!',
                    'appointment_id' => $appointmentId,
                    'appointment_ref' => $appointmentRef
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to schedule appointment'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error creating appointment: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Get user's appointments  
     */
    public function getAppointments()
    {
        if (!$this->checkAuth()) {
            return redirect()->to('/login');
        }
        $userId = $this->session->get('user_id');           // Join with users (assessors) and properties tables to get names  
        $appointments = $this->db->table('appointments a')
            ->select('a.*, u.firstname as assessor_firstname, u.lastname as assessor_lastname,   
                     p.tax_declaration_no, p.property_type, p.street, p.barangay')
            ->join('users u', 'u.user_id = a.assigned_to', 'left')
            ->join('properties p', 'p.id = a.property_id', 'left')
            ->where('a.user_id', $userId)
            ->orderBy('a.appointment_date', 'ASC')
            ->get()
            ->getResultArray();
        $data = [
            'appointments' => $appointments
        ];
        if (!$this->request->isAJAX()) {
            return view('sections/appointments', $data);
        }
        $userId = $this->session->get('user_id');
        $status = $this->request->getGet('status');
        $limit = $this->request->getGet('limit') ?? 10;
        try {
            $appointments = $this->appointmentModel->getUserAppointments($userId, $status, $limit);
            return $this->response->setJSON([
                'success' => true,
                'appointments' => $appointments
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching appointments: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Cancel an appointment  
     */
    public function cancelAppointment($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $input = json_decode($this->request->getBody(), true);
        $reason = $input['reason'] ?? 'Cancelled by user';
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Appointment ID is required'
            ]);
        }
        try {
            // Verify the appointment belongs to the user  
            $appointment = $this->appointmentModel
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();
            if (!$appointment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment not found or not authorized'
                ]);
            }               // Check if appointment can be cancelled  
            if (in_array($appointment['status'], ['completed', 'cancelled'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment cannot be cancelled'
                ]);
            }               // Cancel the appointment  
            $cancelled = $this->appointmentModel->cancelAppointment($id, $reason);
            if ($cancelled) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Appointment cancelled successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to cancel appointment'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error cancelling appointment: ' . $e->getMessage()
            ]);
        }
    }

    public function rescheduleAppointment()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $input = json_decode($this->request->getBody(), true);
        $rules = [
            'appointment_id' => 'required|integer',
            'new_date' => 'required|valid_date',
            'new_time' => 'required',
            'reason' => 'permit_empty|max_length[255]'
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }
        try {
            // Verify the appointment belongs to the user  
            $appointment = $this->appointmentModel
                ->where('id', $input['appointment_id'])
                ->where('user_id', $userId)
                ->first();
            if (!$appointment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment not found or not authorized'
                ]);
            }               // Reschedule the appointment  
            $result = $this->appointmentModel->rescheduleAppointment(
                $input['appointment_id'],
                $input['new_date'],
                $input['new_time'],
                $input['reason'] ?? null
            );
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error rescheduling appointment: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Get appointment details  
     */
    public function getAppointmentDetails($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        try {
            $appointment = $this->appointmentModel->getAppointmentWithDetails($id);
            if (!$appointment || $appointment['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment not found or not authorized'
                ]);
            }
            return $this->response->setJSON([
                'success' => true,
                'appointment' => $appointment
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching appointment details: ' . $e->getMessage()
            ]);
        }
    }
    private function getAppointmentStatusColor($status)
    {
        $colors = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
            'rescheduled' => 'secondary',
            'no_show' => 'dark'
        ];
        return $colors[$status] ?? 'secondary';
    }
    public function getUserData()
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $user = $this->userModel->getSafeUserData($userId);
        if ($user) {
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'full_name' => trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')),
                    'email' => $user['email'] ?? '',
                    'phone' => $user['phone'] ?? '',
                    'address' => $user['address'] ?? '' // If address field exists, otherwise empty  
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User data not found'
            ]);
        }
    }
    public function markNotificationAsRead()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $notificationId = $this->request->getPost('notification_id');
        $userId = $this->session->get('user_id');
        try {
            $updated = $this->notificationModel
                ->where('id', $notificationId)
                ->where('user_id', $userId)
                ->set(['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')])
                ->update();
            return $this->response->setJSON([
                'success' => $updated,
                'message' => $updated ? 'Notification marked as read' : 'Failed to update notification'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Generate unique transaction code  
     */
    private function generateTransactionCode()
    {
        $prefix = 'TXN';
        $year = date('Y');
        $month = date('m');
        $day = date('d');
        $time = date('His'); // Hours, minutes, seconds           // Create a more unique code using timestamp  
        $baseCode = $prefix . $year . $month . $day . $time;           // If by chance this exists, add a random suffix  
        $code = $baseCode;
        $counter = 1;
        while ($this->transactionModel->where('transaction_code', $code)->first()) {
            $code = $baseCode . str_pad($counter, 2, '0', STR_PAD_LEFT);
            $counter++;
        }
        return $code;
    }
    /**  
     * Get list of assessors for appointment assignment  
     */
    public function getAssessors()
    {
        try {
            $transactionType = $this->request->getGet('transaction_type');
            $subTransaction = $this->request->getGet('sub_transaction');
            $assessorsQuery = $this->userModel
                ->select('user_id as id, firstname, lastname, email, phone, department, position')
                ->where('role', 'assessor')
                ->where('status', 'active');               // If transaction type is provided, prioritize relevant departments  
            if ($transactionType) {
                $relevantDepartment = $this->mapTransactionToDepartment($transactionType, $subTransaction ?? '');
                if ($relevantDepartment) {
                    // First get assessors from relevant department  
                    $relevantAssessors = $this->userModel
                        ->select('user_id as id, firstname, lastname, email, phone, department, position, 1 as is_preferred')
                        ->where('role', 'assessor')
                        ->where('status', 'active')
                        ->where('department', $relevantDepartment)
                        ->orderBy('position', 'ASC')
                        ->orderBy('lastname', 'ASC')
                        ->findAll();                       // Then get other assessors  
                    $otherAssessors = $this->userModel
                        ->select('user_id as id, firstname, lastname, email, phone, department, position, 0 as is_preferred')
                        ->where('role', 'assessor')
                        ->where('status', 'active')
                        ->where('department !=', $relevantDepartment)
                        ->orderBy('department', 'ASC')
                        ->orderBy('position', 'ASC')
                        ->orderBy('lastname', 'ASC')
                        ->findAll();
                    $assessors = array_merge($relevantAssessors, $otherAssessors);
                } else {
                    // No specific department mapping, get all assessors  
                    $assessors = $assessorsQuery
                        ->orderBy('department', 'ASC')
                        ->orderBy('position', 'ASC')
                        ->orderBy('lastname', 'ASC')
                        ->findAll();                       // Add is_preferred flag as false for all  
                    foreach ($assessors as &$assessor) {
                        $assessor['is_preferred'] = false;
                    }
                }
            } else {
                // No transaction type specified, get all assessors  
                $assessors = $assessorsQuery
                    ->orderBy('department', 'ASC')
                    ->orderBy('position', 'ASC')
                    ->orderBy('lastname', 'ASC')
                    ->findAll();                   // Add is_preferred flag as false for all  
                foreach ($assessors as &$assessor) {
                    $assessor['is_preferred'] = false;
                }
            }
            return $this->response->setJSON([
                'success' => true,
                'assessors' => $assessors,
                'transaction_type' => $transactionType,
                'recommended_department' => $transactionType ? $this->mapTransactionToDepartment($transactionType, $subTransaction ?? '') : null
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching assessors: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching assessors: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Get transactions data for dashboard  
     */
    public function getTransactionsData()
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        try {
            $transactions = $this->transactionModel
                ->where('user_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->findAll();
            return $this->response->setJSON([
                'success' => true,
                'data' => $transactions
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching transactions: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch transactions'
            ]);
        }
    }
    /**  
     * View transaction details  
     */
    public function viewTransaction($id = null)
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction ID is required'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            $transaction = $this->transactionModel
                ->select('transactions.*,   
                         CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,  
                         assessors.position as assessor_position,  
                         assessors.department as assessor_department')
                ->join('users as assessors', 'assessors.user_id = transactions.assigned_to', 'left')
                ->where('transactions.id', $id)
                ->where('transactions.user_id', $userId)
                ->first();
            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ]);
            }
            return $this->response->setJSON([
                'success' => true,
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error viewing transaction: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load transaction details'
            ]);
        }
    }
    /**
     * Get detailed information for a related entity (transaction, appointment, document, etc.)
     */
    public function getRelatedDetails($relatedType, $relatedId)
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }

        if (!$relatedType || !$relatedId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Related type and ID are required'
            ]);
        }

        $userId = $this->session->get('user_id');

        try {
            switch ($relatedType) {
                case 'transaction':
                    return $this->getTransactionDetails($relatedId, $userId);
                case 'appointment':
                    return $this->getRelatedAppointmentDetails($relatedId, $userId);
                case 'document':
                    return $this->getRelatedDocumentDetails($relatedId, $userId);
                case 'property':
                    return $this->getRelatedPropertyDetails($relatedId, $userId);
                case 'assessment':
                    return $this->getRelatedAssessmentDetails($relatedId, $userId);
                default:
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Unsupported related type: ' . $relatedType
                    ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error getting related details: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load details'
            ]);
        }
    }

    /**
     * Get transaction details with all related information
     */
    private function getTransactionDetails($transactionId, $userId)
    {
        $transaction = $this->transactionModel
            ->select('transactions.*, 
                     CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,  
                     assessors.position as assessor_position,  
                     assessors.department as assessor_department,
                     assessors.email as assessor_email,
                     assessors.phone as assessor_phone,
                     properties.tax_declaration_no,
                     properties.title_number,
                     properties.property_type,
                     properties.property_classification,
                     properties.unit_no,
                     properties.lot_no,
                     properties.block_no,
                     properties.street,
                     properties.barangay,
                     properties.city_municipality,
                     properties.full_address,
                     properties.assessed_value,
                     properties.land_area,
                     properties.building_area')
            ->join('users as assessors', 'assessors.user_id = transactions.assigned_to', 'left')
            ->join('properties', 'properties.id = transactions.property_id', 'left')
            ->where('transactions.id', $transactionId)
            ->where('transactions.user_id', $userId)
            ->first();

        if (!$transaction) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction not found'
            ]);
        }

        // Get related documents
        $documents = $this->documentModel
            ->where('transaction_id', $transactionId)
            ->findAll();

        // Get transaction history
        $history = [];
        try {
            $history = $this->db->table('transaction_history')
                ->select('transaction_history.*, CONCAT(users.firstname, " ", users.lastname) as user_name')
                ->join('users', 'users.user_id = transaction_history.user_id', 'left')
                ->where('transaction_id', $transactionId)
                ->orderBy('transaction_history.created_at', 'DESC')
                ->get()
                ->getResultArray();
        } catch (\Exception $e) {
            log_message('info', 'Transaction history not available: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'transaction' => $transaction,
                'documents' => $documents,
                'history' => $history
            ]
        ]);
    }

    /**
     * Get related appointment details
     */
    private function getRelatedAppointmentDetails($appointmentId, $userId)
    {
        $appointment = $this->appointmentModel
            ->select('appointments.*,
                     CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,
                     assessors.position as assessor_position,
                     assessors.department as assessor_department,
                     assessors.email as assessor_email,
                     assessors.phone as assessor_phone,
                     properties.tax_declaration_no,
                     properties.property_type,
                     properties.full_address')
            ->join('users as assessors', 'assessors.user_id = appointments.assigned_to', 'left')
            ->join('properties', 'properties.id = appointments.property_id', 'left')
            ->where('appointments.id', $appointmentId)
            ->where('appointments.user_id', $userId)
            ->first();

        if (!$appointment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Appointment not found'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => ['appointment' => $appointment]
        ]);
    }

    /**
     * Get related document details
     */
    private function getRelatedDocumentDetails($documentId, $userId)
    {
        $document = $this->documentModel
            ->select('documents.*,
                     CONCAT(verifiers.firstname, " ", verifiers.lastname) as verified_by_name,
                     verifiers.position as verified_by_position,
                     properties.tax_declaration_no,
                     properties.property_type,
                     properties.full_address')
            ->join('users as verifiers', 'verifiers.user_id = documents.verified_by', 'left')
            ->join('properties', 'properties.id = documents.property_id', 'left')
            ->where('documents.id', $documentId)
            ->where('documents.user_id', $userId)
            ->first();

        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => ['document' => $document]
        ]);
    }

    /**
     * Get related property details
     */
    private function getRelatedPropertyDetails($propertyId, $userId)
    {
        $property = $this->propertyModel
            ->where('id', $propertyId)
            ->where('user_id', $userId)
            ->first();

        if (!$property) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property not found'
            ]);
        }

        // Get property images
        $images = $this->db->table('property_images')
            ->where('property_id', $propertyId)
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'property' => $property,
                'images' => $images
            ]
        ]);
    }

    /**
     * Get related assessment details
     */
    private function getRelatedAssessmentDetails($assessmentId, $userId)
    {
        $assessment = $this->db->table('assessments a')
            ->select('a.*,
                     CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,
                     assessors.position as assessor_position,
                     assessors.department as assessor_department,
                     properties.tax_declaration_no,
                     properties.property_type,
                     properties.full_address')
            ->join('users as assessors', 'assessors.user_id = a.assessor_id', 'left')
            ->join('properties', 'properties.id = a.property_id', 'left')
            ->where('a.id', $assessmentId)
            ->where('a.user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$assessment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Assessment not found'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => ['assessment' => $assessment]
        ]);
    }

    /**  
     * Update transaction  
     */
    public function updateTransaction($id = null)
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction ID is required'
            ]);
        }
        $userId = $this->session->get('user_id');
        $input = $this->request->getJSON(true);
        try {
            // Check if transaction exists and belongs to user  
            $transaction = $this->transactionModel
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();
            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found or not authorized'
                ]);
            }               // Check if transaction can be updated  
            if (in_array($transaction['status'], ['completed', 'cancelled'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction cannot be updated'
                ]);
            }               // Update allowed fields  
            $allowedFields = [
                'requestor_name',
                'requestor_address',
                'contact_number',
                'email_address',
                'purpose',
                'notes'
            ];
            $updateData = [];
            foreach ($allowedFields as $field) {
                if (isset($input[$field])) {
                    $updateData[$field] = $input[$field];
                }
            }
            if (empty($updateData)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No valid fields to update'
                ]);
            }
            $updateData['updated_at'] = date('Y-m-d H:i:s');
            $updated = $this->transactionModel->update($id, $updateData);
            if ($updated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Transaction updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update transaction'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating transaction: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating transaction: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Cancel transaction  
     */
    public function cancelTransaction($id = null)
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction ID is required'
            ]);
        }
        $userId = $this->session->get('user_id');
        $input = $this->request->getJSON(true);
        $reason = $input['reason'] ?? 'Cancelled by user';
        try {
            // Verify the transaction belongs to the user  
            $transaction = $this->transactionModel
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();
            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found or not authorized'
                ]);
            }               // Check if transaction can be cancelled  
            if (in_array($transaction['status'], ['completed', 'cancelled'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction cannot be cancelled'
                ]);
            }               // Update transaction status  
            $updated = $this->transactionModel->update($id, [
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
                'cancelled_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            if ($updated) {
                // Create notification  
                $this->notificationModel->insert([
                    'user_id' => $userId,
                    'title' => 'Transaction Cancelled',
                    'message' => "Your transaction ({$transaction['transaction_code']}) has been cancelled.",
                    'type' => 'info',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Transaction cancelled successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to cancel transaction'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error cancelling transaction: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error cancelling transaction: ' . $e->getMessage()
            ]);
        }
    }

    /**  
     * View a property by ID (AJAX)  
     */
    public function viewProperty($id = null)
    {
        try {
            $propertyModel = isset($this->propertyModel) ? $this->propertyModel : new \App\Models\PropertyModel();
            $userId = $this->session->get('user_id');
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $id)
                ->first();
            if ($property) {
                return $this->response->setJSON([
                    'success' => true,
                    'property' => $property
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->handleApiError($e, 'Error retrieving property details');
        }
    }

    /**  
     * Edit property (AJAX)  
     */
    public function editProperty($id)
    {
        try {
            $propertyModel = isset($this->propertyModel) ? $this->propertyModel : new \App\Models\PropertyModel();
            $userId = $this->session->get('user_id');
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $id)
                ->first();
            if ($property) {
                return $this->response->setJSON([
                    'success' => true,
                    'property' => $property
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->handleApiError($e, 'Error retrieving property for edit');
        }
    }

    /**  
     * Update property (AJAX)  
     */
    public function updateProperty($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        try {
            $propertyModel = isset($this->propertyModel) ? $this->propertyModel : new \App\Models\PropertyModel();
            $userId = $this->session->get('user_id');
            $input = $this->request->getJSON(true);               // Check if property exists and belongs to owner  
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $id)
                ->first();
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized.'
                ]);
            }

            // Update property fields (only allow fields defined in model)  
            $allowedFields = [
                'tax_declaration_no',
                'title_number',
                'property_type',
                'property_classification',
                'unit_no',
                'lot_no',
                'block_no',
                'street',
                'barangay',
                'city_municipality',
                'province',
                'zip_code',
                'land_area',
                'floor_area',
                'year_constructed',
                'notes'
            ];
            $updateData = [];
            foreach ($allowedFields as $field) {
                if (isset($input[$field])) {
                    $updateData[$field] = $input[$field];
                }
            }

            if (empty($updateData)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No valid fields to update.'
                ]);
            }

            $updated = $propertyModel->update($id, $updateData);
            if ($updated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property updated!'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Update failed.'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating property: ' . $e->getMessage()
            ]);
        }
    }
    public function deleteProperty($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        try {
            $propertyModel = isset($this->propertyModel) ? $this->propertyModel : new \App\Models\PropertyModel();
            $userId = $this->session->get('user_id');
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $id)
                ->first();
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized'
                ]);
            }
            $deleted = $propertyModel->delete($id);
            if ($deleted) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete property'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->handleApiError($e, 'Error deleting property');
        }
    }
    /**  
     * Get current assessment data for a property  
     */
    public function getPropertyAssessment($propertyId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        try {
            $userId = $this->session->get('user_id');               // Verify property ownership  
            $propertyModel = new \App\Models\PropertyModel();
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $propertyId)
                ->first();
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized'
                ]);
            }               // Get latest assessment  
            $assessmentModel = new \App\Models\AssessmentModel();
            $assessment = $assessmentModel->getLatestAssessment($propertyId);
            if ($assessment) {
                // Get assessor information  
                $userModel = new \App\Models\UserModel();
                $assessor = $userModel->getSafeUserData($assessment['assigned_to'] ?? null);
                $assessmentData = [
                    'id' => $assessment['id'],
                    'assessment_number' => $assessment['assessment_number'],
                    'assessment_type' => $assessment['assessment_type'],
                    'market_value' => $assessment['market_value'],
                    'land_value' => $assessment['land_value'],
                    'improvement_value' => $assessment['improvement_value'],
                    'assessed_value' => $assessment['assessed_value'],
                    'total_value' => $assessment['total_value'],
                    'assessment_level' => $assessment['assessment_level'],
                    'tax_amount' => $assessment['tax_amount'],
                    'assessment_date' => $assessment['assessment_date'],
                    'effectivity_year' => $assessment['effectivity_year'],
                    'assessment_method' => $assessment['assessment_method'],
                    'next_reassessment_date' => $assessment['next_reassessment_date'],
                    'status' => $assessment['status'],
                    'assessor_name' => $assessor ? $assessor['firstname'] . ' ' . $assessor['lastname'] : 'N/A',
                    'assessor_role' => $assessor ? $assessor['role'] : 'N/A',
                    'assessor_department' => $assessor ? $assessor['department'] : 'N/A',
                    'assessor_position' => $assessor ? $assessor['position'] : 'N/A'
                ];
                return $this->response->setJSON([
                    'success' => true,
                    'assessment' => $assessmentData
                ]);
            } else {
                // Return property default values if no assessment exists  
                return $this->response->setJSON([
                    'success' => true,
                    'assessment' => [
                        'market_value' => $property['market_value'],
                        'assessed_value' => $property['assessed_value'],
                        'land_value' => $property['land_value'] ?? 0,
                        'improvement_value' => $property['improvement_value'] ?? 0,
                        'assessment_level' => $property['assessment_level'],
                        'tax_amount' => $property['tax_amount'],
                        'status' => 'No Assessment',
                        'assessment_type' => 'N/A',
                        'assessment_date' => 'N/A',
                        'effectivity_year' => 'N/A',
                        'assessment_method' => 'N/A',
                        'next_reassessment_date' => 'N/A'
                    ]
                ]);
            }
        } catch (\Throwable $e) {
            return $this->handleApiError($e, 'Error loading assessment data');
        }
    }
    /**  
     * Get assessment history for a property  
     */
    public function getPropertyAssessments($propertyId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        try {
            $userId = $this->session->get('user_id');               // Verify property ownership  
            $propertyModel = new \App\Models\PropertyModel();
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $propertyId)
                ->first();
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized'
                ]);
            }               // Get assessment history  
            $assessmentModel = new \App\Models\AssessmentModel();
            $assessments = $assessmentModel->getAssessmentHistory($propertyId);
            if ($assessments) {
                // Get assessor information for each assessment  
                $userModel = new \App\Models\UserModel();
                foreach ($assessments as &$assessment) {
                    $assessor = $userModel->getSafeUserData($assessment['assigned_to'] ?? null);
                    $assessment['assessor_name'] = $assessor ? $assessor['firstname'] . ' ' . $assessor['lastname'] : 'N/A';
                    $assessment['assessor_role'] = $assessor ? $assessor['role'] : 'N/A';
                }
                return $this->response->setJSON([
                    'success' => true,
                    'assessments' => $assessments
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => true,
                    'assessments' => []
                ]);
            }
        } catch (\Throwable $e) {
            return $this->handleApiError($e, 'Error loading assessment history');
        }
    }
    private function logError(string $message, array $context = [], \Throwable $exception = null): void
    {
        $logData = [
            'message' => $message,
            'user_id' => $this->session->get('user_id'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent(),
            'timestamp' => date('Y-m-d H:i:s'),
            'context' => $context
        ];
        if ($exception) {
            $logData['exception'] = [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString()
            ];
        }
        log_message('error', json_encode($logData));
    }
    /**  
     * Handle API errors consistently  
     */
    private function handleApiError(\Throwable $exception, string $userMessage = 'An error occurred'): \CodeIgniter\HTTP\Response
    {
        $this->logError($userMessage, [], $exception);
        return $this->response->setJSON([
            'success' => false,
            'message' => $userMessage,
            'debug' => ENVIRONMENT === 'development' ? $exception->getMessage() : null
        ])->setStatusCode(500);
    }
    /**  
     * Secure file upload with validation  
     */
    private function secureFileUpload($file, array $allowedTypes = [], int $maxSize = 5242880): array
    {
        if (!$file->isValid()) {
            throw new \InvalidArgumentException('Invalid file upload');
        }           // Check file size (default 5MB)  
        if ($file->getSize() > $maxSize) {
            throw new \InvalidArgumentException('File size exceeds limit');
        }           // Validate file type  
        $allowedMimes = $allowedTypes ?: [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/gif',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \InvalidArgumentException('File type not allowed');
        }           // Generate secure filename  
        $extension = $file->getExtension();
        $filename = uniqid() . '_' . time() . '.' . $extension;           // Move to secure location  
        $uploadPath = WRITEPATH . 'uploads/documents/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        $file->move($uploadPath, $filename);
        return [
            'original_name' => $file->getClientName(),
            'stored_name' => $filename,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'file_path' => $uploadPath . $filename
        ];
    }
    /**  
     * Get comprehensive owner profile data for assessors  
     */
    public function getOwnerProfileForAssessor($userId = null)
    {
        if (!$this->request->isAJAX() && !$userId) {
            return $this->response->setStatusCode(403);
        }
        $targetUserId = $userId ?: $this->session->get('user_id');
        try {
            // Get user details  
            $user = $this->userModel->getSafeUserData($targetUserId);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }               // Get comprehensive data  
            $data = [
                'user' => $user,
                'stats' => $this->getDashboardStats($targetUserId),
                'properties' => $this->getOwnerProperties($targetUserId),
                'recent_transactions' => $this->getRecentTransactions($targetUserId, 10),
                'upcoming_appointments' => $this->getUpcomingAppointments($targetUserId, 10),
                'recent_documents' => $this->getRecentDocuments($targetUserId, 10),
                'activity_timeline' => $this->getRecentActivity($targetUserId, 15)
            ];
            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting owner profile: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get owner profile'
            ]);
        }
    }
    /**  
     * Get all transactions for assessor view  
     */
    public function getTransactionsForAssessor($userId = null)
    {
        $targetUserId = $userId ?: $this->session->get('user_id');
        try {
            $transactions = $this->transactionModel
                ->select('transactions.*, users.firstname, users.lastname, users.email')
                ->join('users', 'users.id = transactions.user_id')
                ->where('transactions.user_id', $targetUserId)
                ->orderBy('transactions.created_at', 'DESC')
                ->findAll();
            return $this->response->setJSON([
                'success' => true,
                'data' => $transactions
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting transactions for assessor: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get transactions'
            ]);
        }
    }
    /**  
     * Get all appointments for assessor view  
     */
    public function getAppointmentsForAssessor($userId = null)
    {
        $targetUserId = $userId ?: $this->session->get('user_id');
        try {
            $appointments = $this->appointmentModel
                ->select('appointments.*, users.firstname, users.lastname, properties.tax_declaration_no as property_name')
                ->join('users', 'users.id = appointments.user_id')
                ->join('properties', 'properties.id = appointments.property_id', 'left')
                ->where('appointments.user_id', $targetUserId)
                ->orderBy('appointments.appointment_date', 'ASC')
                ->findAll();
            return $this->response->setJSON([
                'success' => true,
                'data' => $appointments
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting appointments for assessor: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get appointments'
            ]);
        }
    }
    /**  
     * Get comprehensive dashboard data for external access (assessor, admin)  
     */
    public function getComprehensiveDashboardData($userId = null)
    {
        $targetUserId = $userId ?: $this->session->get('user_id');
        try {
            return [
                'user' => $this->userModel->getSafeUserData($targetUserId),
                'stats' => $this->getDashboardStats($targetUserId),
                'properties' => $this->getOwnerProperties($targetUserId),
                'transactions' => [
                    'recent' => $this->getRecentTransactions($targetUserId, 5),
                    'pending' => $this->transactionModel->where('user_id', $targetUserId)->where('status', 'pending')->findAll(),
                    'in_progress' => $this->transactionModel->where('user_id', $targetUserId)->where('status', 'in_progress')->findAll()
                ],
                'appointments' => [
                    'upcoming' => $this->getUpcomingAppointments($targetUserId, 5),
                    'pending' => $this->appointmentModel->where('user_id', $targetUserId)->where('status', 'pending')->findAll(),
                    'confirmed' => $this->appointmentModel->where('user_id', $targetUserId)->where('status', 'confirmed')->findAll()
                ],
                'documents' => [
                    'recent' => $this->getRecentDocuments($targetUserId, 5),
                    'pending_verification' => $this->documentModel->where('user_id', $targetUserId)->where('verification_status', 'pending')->findAll(),
                    'verified' => $this->documentModel->where('user_id', $targetUserId)->where('verification_status', 'verified')->findAll()
                ],
                'notifications' => $this->getUnreadNotifications($targetUserId, 10),
                'activity' => $this->getRecentActivity($targetUserId, 10)
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting comprehensive dashboard data: ' . $e->getMessage());
            return null;
        }
    }

    public function uploadProfilePicture()
    {
        // Check if user is logged in  
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            $file = $this->request->getFile('profile_picture');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No valid file uploaded'
                ]);
            }               // Validate file type (only PNG and JPEG)  
            $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Only PNG and JPEG files are allowed'
                ]);
            }               // Validate file size (5MB max)  
            $maxSize = 5 * 1024 * 1024; // 5MB  
            if ($file->getSize() > $maxSize) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'File size must be less than 5MB'
                ]);
            }               // Create upload directory if it doesn't exist  
            $uploadPath = FCPATH . 'uploads/profile_pictures/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }               // Generate unique filename  
            $extension = $file->getExtension();
            $filename = 'profile_' . $userId . '_' . time() . '.' . $extension;               // Remove old profile picture if exists  
            $user = $this->userModel->getSafeUserData($userId);
            if (!empty($user['profile_picture'])) {
                $oldFile = $uploadPath . $user['profile_picture'];
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }               // Move uploaded file  
            if ($file->move($uploadPath, $filename)) {
                // Update user record  
                $updateData = ['profile_picture' => $filename];
                $this->userModel->update($userId, $updateData);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Profile picture uploaded successfully',
                    'filename' => $filename,
                    'url' => base_url('uploads/profile_pictures/' . $filename)
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save uploaded file'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Profile picture upload error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Remove profile picture  
     */
    public function removeProfilePicture()
    {
        // Check if user is logged in  
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            $user = $this->userModel->getSafeUserData($userId);
            if (!empty($user['profile_picture'])) {
                // Remove file from filesystem  
                $uploadPath = FCPATH . 'uploads/profile_pictures/';
                $filePath = $uploadPath . $user['profile_picture'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }                   // Update user record  
                $this->userModel->update($userId, ['profile_picture' => null]);
            }
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profile picture removed successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Profile picture removal error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to remove profile picture: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Update user profile  
     */
    public function updateProfile()
    {
        // Check if user is logged in  
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get input data  
            $data = $this->request->getJSON(true) ?? $this->request->getPost();               // Validate required fields  
            $validation = \Config\Services::validation();
            $validation->setRules([
                'firstName' => 'required|min_length[2]|max_length[255]',
                'lastName' => 'required|min_length[2]|max_length[255]',
                'email' => 'required|valid_email|max_length[255]',
                'phone' => 'permit_empty|max_length[20]',
                'altPhone' => 'permit_empty|max_length[20]',
                'addressLine1' => 'permit_empty|max_length[255]',
                'addressLine2' => 'permit_empty|max_length[255]',
                'barangay' => 'permit_empty|max_length[100]',
                'city' => 'permit_empty|max_length[100]',
                'province' => 'permit_empty|max_length[100]',
                'zip' => 'permit_empty|max_length[10]',
                'language' => 'permit_empty|in_list[en,tl,es]',
                'timezone' => 'permit_empty|max_length[50]',
                'prefEmailNotif' => 'permit_empty|in_list[0,1,true,false]',
                'prefSmsNotif' => 'permit_empty|in_list[0,1,true,false]',
                'prefAppointmentReminder' => 'permit_empty|in_list[0,1,true,false]'
            ]);
            if (!$validation->run($data)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validation->getErrors()
                ]);
            }               // Check if email is already taken by another user  
            $existingUser = $this->userModel->where('email', $data['email'])
                ->where('user_id !=', $userId)
                ->first();
            if ($existingUser) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email address is already in use by another account'
                ]);
            }               // Prepare update data  
            $updateData = [
                'firstname' => $data['firstName'],
                'lastname' => $data['lastName'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'alt_phone' => $data['altPhone'] ?? null,
                'address_line1' => $data['addressLine1'] ?? null,
                'address_line2' => $data['addressLine2'] ?? null,
                'barangay' => $data['barangay'] ?? null,
                'city' => $data['city'] ?? null,
                'province' => $data['province'] ?? null,
                'zip_code' => $data['zip'] ?? null,
                'language' => $data['language'] ?? 'en',
                'timezone' => $data['timezone'] ?? 'Asia/Manila',
                'pref_email_notif' => isset($data['prefEmailNotif']) ? (int) filter_var($data['prefEmailNotif'], FILTER_VALIDATE_BOOLEAN) : 1,
                'pref_sms_notif' => isset($data['prefSmsNotif']) ? (int) filter_var($data['prefSmsNotif'], FILTER_VALIDATE_BOOLEAN) : 0,
                'pref_appointment_reminder' => isset($data['prefAppointmentReminder']) ? (int) filter_var($data['prefAppointmentReminder'], FILTER_VALIDATE_BOOLEAN) : 0,
                'updated_at' => date('Y-m-d H:i:s')
            ];               // Handle profile picture removal if requested  
            if (isset($data['remove_profile_picture']) && $data['remove_profile_picture']) {
                $user = $this->userModel->getSafeUserData($userId);
                if (!empty($user['profile_picture'])) {
                    $uploadPath = FCPATH . 'uploads/profile_pictures/';
                    $filePath = $uploadPath . $user['profile_picture'];
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                $updateData['profile_picture'] = null;
            }               // Handle profile picture upload if provided  
            if (isset($data['profile_picture']) && !empty($data['profile_picture'])) {
                $updateData['profile_picture'] = $data['profile_picture'];
            }               // Update user record  
            $this->userModel->update($userId, $updateData);               // Update session data with new information  
            $this->session->set([
                'firstname' => $updateData['firstname'],
                'lastname' => $updateData['lastname'],
                'email' => $updateData['email']
            ]);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => $this->userModel->getSafeUserData($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Profile update error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Update user settings  
     */
    public function updateSettings()
    {
        // Check if user is logged in  
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get input data  
            $data = $this->request->getJSON(true) ?? $this->request->getPost();               // Prepare notification settings (store as JSON)  
            $notificationSettings = [
                'email_notifications' => isset($data['emailNotifications']) ? (bool) $data['emailNotifications'] : true,
                'sms_notifications' => isset($data['smsNotifications']) ? (bool) $data['smsNotifications'] : false,
                'appointment_reminders' => isset($data['appointmentReminders']) ? (bool) $data['appointmentReminders'] : true,
                'transaction_updates' => isset($data['transactionUpdates']) ? (bool) $data['transactionUpdates'] : true,
                'system_announcements' => isset($data['systemAnnouncements']) ? (bool) $data['systemAnnouncements'] : true
            ];               // Prepare update data  
            $updateData = [
                'notifications' => json_encode($notificationSettings),
                'updated_at' => date('Y-m-d H:i:s')
            ];               // Add other settings if provided  
            if (isset($data['language'])) {
                $updateData['language'] = $data['language'];
            }
            if (isset($data['timezone'])) {
                $updateData['timezone'] = $data['timezone'];
            }               // Update user record  
            $this->userModel->update($userId, $updateData);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Settings updated successfully',
                'settings' => $notificationSettings
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Settings update error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Change user password  
     */
    public function changePassword()
    {
        // Check if user is logged in  
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get input data  
            $data = $this->request->getJSON(true) ?? $this->request->getPost();               // Validate required fields  
            $validation = \Config\Services::validation();
            $validation->setRules([
                'currentPassword' => 'required|min_length[1]',
                'newPassword' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
                'confirmPassword' => 'required|matches[newPassword]'
            ]);
            if (!$validation->run($data)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validation->getErrors()
                ]);
            }               // Get current user  
            $user = $this->userModel->getSafeUserData($userId);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }               // Verify current password  
            if (!password_verify($data['currentPassword'], $user['password'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ]);
            }               // Check if new password is different from current  
            if (password_verify($data['newPassword'], $user['password'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'New password must be different from current password'
                ]);
            }               // Hash new password  
            $hashedPassword = password_hash($data['newPassword'], PASSWORD_DEFAULT);               // Update password  
            $updateData = [
                'password' => $hashedPassword,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->userModel->update($userId, $updateData);               // Log password change  
            log_message('info', "Password changed for user ID: $userId");
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Password change error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to change password: ' . $e->getMessage()
            ]);
        }
    }
    /**  
     * Get notifications for the owner  
     */
    public function getNotifications()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        try {
            $userId = $this->session->get('user_id');
            $limit = $this->request->getGet('limit') ?? 10;
            $includeRead = $this->request->getGet('include_read') ?? false;
            $withDetails = $this->request->getGet('with_details') ?? false;
            $type = $this->request->getGet('type') ?? null; // Filter by notification type
            $priority = $this->request->getGet('priority') ?? null; // Filter by priority

            // Use enhanced method if details are requested
            if ($withDetails) {
                try {
                    $notifications = $this->notificationModel->getUserNotificationsWithDetails($userId, !$includeRead, $limit);
                } catch (\Exception $e) {
                    log_message('error', 'Get notifications with details error: ' . $e->getMessage());
                    $notifications = [];
                }
            } else {
                try {
                    $query = $this->notificationModel->where('user_id', $userId);
                    if (!$includeRead) {
                        $query->where('is_read', 0);
                    }
                    if ($type) {
                        $query->where('type', $type);
                    }
                    if ($priority) {
                        $query->where('priority', $priority);
                    }
                    $notifications = $query
                        ->orderBy('priority', 'DESC')
                        ->orderBy('created_at', 'DESC')
                        ->limit($limit)
                        ->findAll();
                } catch (\Exception $e) {
                    log_message('error', 'Get notifications error: ' . $e->getMessage());
                    // Fallback to direct database query
                    $builder = $this->db->table('notifications')->where('user_id', $userId);
                    if (!$includeRead) {
                        $builder->where('is_read', 0);
                    }
                    if ($type) {
                        $builder->where('type', $type);
                    }
                    if ($priority) {
                        $builder->where('priority', $priority);
                    }
                    $notifications = $builder
                        ->orderBy('priority', 'DESC')
                        ->orderBy('created_at', 'DESC')
                        ->limit($limit)
                        ->get()
                        ->getResultArray();
                }
            }

            // Filter out self-initiated creation notifications (legacy or still queued)
            $notifications = array_values(array_filter($notifications, function ($n) {
                $title = strtolower($n['title'] ?? '');
                $type = strtolower($n['type'] ?? '');
                if ($type === 'appointment_reminder' && strpos($title, 'appointment created') !== false)
                    return false;
                if ($title === 'property assessment created' || strpos($title, 'assessment created') !== false)
                    return false;
                if ($type === 'success' && strpos($title, 'transaction submitted') !== false)
                    return false;
                return true;
            }));

            // Format notifications for frontend  
            $formattedNotifications = array_map(function ($notification) {
                $formatted = [
                    'id' => $notification['id'],
                    'type' => $notification['type'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'is_read' => (bool) $notification['is_read'],
                    'created_at' => $notification['created_at'],
                    'time_ago' => $this->getTimeAgo($notification['created_at']),
                    'priority' => $notification['priority'] ?? 'normal',
                    'related_type' => $notification['related_type'] ?? null,
                    'related_id' => $notification['related_id'] ?? null,
                    'icon' => $this->getNotificationIcon($notification['type']),
                    'color' => $this->getNotificationColor($notification['type'], $notification['priority'] ?? 'normal')
                ];

                // Add related entity details if available
                if (isset($notification['property_address'])) {
                    $formatted['property'] = [
                        'address' => $notification['property_address'],
                        'type' => $notification['property_type'],
                        'status' => $notification['property_status']
                    ];
                }

                if (isset($notification['transaction_code'])) {
                    $formatted['transaction'] = [
                        'code' => $notification['transaction_code'],
                        'type' => $notification['transaction_type'],
                        'status' => $notification['transaction_status'],
                        'progress' => $notification['progress'] ?? null
                    ];
                }

                if (isset($notification['appointment_date'])) {
                    $formatted['appointment'] = [
                        'date' => $notification['appointment_date'],
                        'time' => $notification['appointment_time'],
                        'status' => $notification['appointment_status']
                    ];
                }

                if (isset($notification['assessment_status'])) {
                    $formatted['assessment'] = [
                        'status' => $notification['assessment_status'],
                        'assessed_value' => $notification['assessed_value']
                    ];
                }

                if (isset($notification['document_type'])) {
                    $formatted['document'] = [
                        'type' => $notification['document_type'],
                        'verification_status' => $notification['verification_status']
                    ];
                }

                if (isset($notification['assessor_firstname'])) {
                    $formatted['assessor'] = [
                        'name' => trim($notification['assessor_firstname'] . ' ' . $notification['assessor_lastname'])
                    ];
                }

                // Navigation hint: add target route and params by type
                $formatted['navigate'] = $this->buildNavigateHint($notification);

                return $formatted;
            }, $notifications);

            return $this->response->setJSON([
                'success' => true,
                'notifications' => $formattedNotifications,
                'total' => count($formattedNotifications),
                'unread_count' => $this->getUnreadNotificationCount($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get notifications error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load notifications: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    /**  
     * Get all notifications (including read ones)  
     */
    public function getAllNotifications()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        try {
            $userId = $this->session->get('user_id');
            $filter = $this->request->getGet('filter') ?? 'all';
            $withDetails = true; // Always include details for the full notifications view

            try {
                $notifications = $this->notificationModel->getUserNotificationsWithDetails($userId, false, 100);
            } catch (\Exception $e) {
                log_message('error', 'Get all notifications error: ' . $e->getMessage());
                // Fallback to direct database query
                $notifications = $this->db->table('notifications')
                    ->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit(100)
                    ->get()
                    ->getResultArray();
            }

            // Filter out self-initiated creation notifications
            $notifications = array_values(array_filter($notifications, function ($n) {
                $title = strtolower($n['title'] ?? '');
                $type = strtolower($n['type'] ?? '');
                if ($type === 'appointment_reminder' && strpos($title, 'appointment created') !== false)
                    return false;
                if ($title === 'property assessment created' || strpos($title, 'assessment created') !== false)
                    return false;
                if ($type === 'success' && strpos($title, 'transaction submitted') !== false)
                    return false;
                return true;
            }));

            // Filter based on request
            if ($filter === 'unread') {
                $notifications = array_filter($notifications, function ($n) {
                    return !$n['is_read'];
                });
            } elseif ($filter === 'read') {
                $notifications = array_filter($notifications, function ($n) {
                    return $n['is_read'];
                });
            }

            // Format with full details
            $formattedNotifications = array_map(function ($notification) {
                $formatted = [
                    'id' => $notification['id'],
                    'type' => $notification['type'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'is_read' => (bool) $notification['is_read'],
                    'created_at' => $notification['created_at'],
                    'time_ago' => $this->getTimeAgo($notification['created_at']),
                    'related_type' => $notification['related_type'] ?? null,
                    'related_id' => $notification['related_id'] ?? null
                ];

                // Add comprehensive related entity details
                if (!empty($notification['property_address'])) {
                    $formatted['property'] = [
                        'address' => $notification['property_address'],
                        'type' => $notification['property_type'],
                        'status' => $notification['property_status']
                    ];
                }

                if (!empty($notification['transaction_code'])) {
                    $formatted['transaction'] = [
                        'code' => $notification['transaction_code'],
                        'type' => $notification['transaction_type'],
                        'status' => $notification['transaction_status'],
                        'progress' => $notification['progress'] ?? 0
                    ];
                }

                if (!empty($notification['appointment_date'])) {
                    $formatted['appointment'] = [
                        'date' => $notification['appointment_date'],
                        'time' => $notification['appointment_time'],
                        'status' => $notification['appointment_status']
                    ];
                }

                if (!empty($notification['assessment_status'])) {
                    $formatted['assessment'] = [
                        'status' => $notification['assessment_status'],
                        'assessed_value' => $notification['assessed_value']
                    ];
                }

                if (!empty($notification['document_type'])) {
                    $formatted['document'] = [
                        'type' => $notification['document_type'],
                        'verification_status' => $notification['verification_status']
                    ];
                }

                if (!empty($notification['assessor_firstname'])) {
                    $formatted['assessor'] = [
                        'name' => trim($notification['assessor_firstname'] . ' ' . $notification['assessor_lastname'])
                    ];
                }

                // Navigation hint for full list
                $formatted['navigate'] = $this->buildNavigateHint($notification);

                return $formatted;
            }, $notifications);

            return $this->response->setJSON([
                'success' => true,
                'notifications' => array_values($formattedNotifications), // Re-index after filtering
                'total_count' => count($formattedNotifications),
                'unread_count' => $this->getUnreadNotificationCount($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get all notifications error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load all notifications: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get single notification with full context details
     */
    public function getNotificationDetails($notificationId)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $userId = $this->session->get('user_id');

            // Get notification with full context
            $notification = $this->notificationModel->getNotificationWithContext($notificationId);

            if (!$notification || $notification['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ])->setStatusCode(404);
            }

            return $this->response->setJSON([
                'success' => true,
                'notification' => $notification
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get notification details error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load notification details'
            ]);
        }
    }

    /**  
     * Mark notification as read (enhanced version)  
     */
    public function markNotificationAsReadById($notificationId = null)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        if (!$notificationId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Notification ID is required'
            ]);
        }
        try {
            $userId = $this->session->get('user_id');               // Verify notification belongs to user  
            $notification = $this->notificationModel
                ->where('id', $notificationId)
                ->where('user_id', $userId)
                ->first();
            if (!$notification) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ]);
            }               // Mark as read  
            $this->notificationModel->update($notificationId, [
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ]);

            $unreadCount = $this->getUnreadNotificationCount($userId);

            // Broadcast notification count update via WebSocket
            $this->notificationBroadcastService->updateNotificationCount($userId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notification marked as read',
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Mark notification as read error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ]);
        }
    }

    /**  
     * Mark notification as unread  
     */
    public function markNotificationAsUnreadById($notificationId = null)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        if (!$notificationId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Notification ID is required'
            ]);
        }
        try {
            $userId = $this->session->get('user_id');               // Verify notification belongs to user  
            $notification = $this->notificationModel
                ->where('id', $notificationId)
                ->where('user_id', $userId)
                ->first();
            if (!$notification) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ]);
            }               // Mark as unread  
            $this->notificationModel->update($notificationId, [
                'is_read' => 0,
                'read_at' => null
            ]);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notification marked as unread',
                'unread_count' => $this->getUnreadNotificationCount($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Mark notification as unread error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notification as unread'
            ]);
        }
    }
    /**  
     * Mark all notifications as read  
     */
    public function markAllNotificationsAsRead()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        try {
            $userId = $this->session->get('user_id');               // Mark all unread notifications as read  
            $this->notificationModel
                ->where('user_id', $userId)
                ->where('is_read', 0)
                ->set([
                    'is_read' => 1,
                    'read_at' => date('Y-m-d H:i:s')
                ])
                ->update();

            // Broadcast notification count update via WebSocket
            $this->notificationBroadcastService->updateNotificationCount($userId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'All notifications marked as read',
                'unread_count' => 0
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Mark all notifications as read error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ]);
        }
    }
    /**  
     * Delete notification  
     */
    public function deleteNotification($notificationId = null)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        // Allow ID via route param or request payload for compatibility
        if (!$notificationId) {
            $payload = $this->request->getJSON(true) ?: $this->request->getPost();
            $notificationId = $payload['notification_id'] ?? null;
        }
        if (!$notificationId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Notification ID is required'
            ]);
        }
        try {
            $userId = $this->session->get('user_id');               // Verify notification belongs to user  
            $notification = $this->notificationModel
                ->where('id', $notificationId)
                ->where('user_id', $userId)
                ->first();
            if (!$notification) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ]);
            }               // Delete notification  
            $this->notificationModel->delete($notificationId);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notification deleted',
                'unread_count' => $this->getUnreadNotificationCount($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Delete notification error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete notification'
            ]);
        }
    }
    /**  
     * Get unread notification count  
     */
    public function getNotificationCount()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        try {
            $userId = $this->session->get('user_id');
            $unreadCount = $this->getUnreadNotificationCount($userId);
            return $this->response->setJSON([
                'success' => true,
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get notification count error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get notification count'
            ]);
        }
    }
    /**  
     * Helper method to get unread notification count  
     */
    private function getUnreadNotificationCount($userId)
    {
        try {
            // Use direct database query as fallback
            $result = $this->db->table('notifications')
                ->where('user_id', $userId)
                ->where('is_read', 0)
                ->countAllResults();
            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Get unread count error: ' . $e->getMessage());
            return 0; // Return 0 if there's an error
        }
    }

    /**
     * Server-Sent Events stream for notifications updates (unread count + ping)
     */
    public function notificationsStream()
    {
        // Authenticate owner
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setStatusCode(401);
        }

        $userId = (int) $this->session->get('user_id');

        // Prepare SSE headers (send immediately via native header to avoid framework wrappers)
        if (!headers_sent()) {
            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache, no-transform');
            header('Connection: keep-alive');
        }

        // Increase script execution time for streaming
        @set_time_limit(0);
        ignore_user_abort(true);

        $startTime = time();
        $maxSeconds = 300; // keep stream ~5 minutes per connection
        $lastCount = null;

        // Kickstart the stream (avoid proxies buffering)
        echo ":\n\n"; // SSE comment line
        @ob_flush();
        flush();

        while (!connection_aborted()) {
            // Safety stop
            if ((time() - $startTime) > $maxSeconds) {
                break;
            }

            // Current unread count
            $unread = $this->getUnreadNotificationCount($userId);

            // Emit event when count changes or every 25s as keepalive
            $shouldPing = ($lastCount === null) || ($unread !== $lastCount) || ((time() - $startTime) % 25 === 0);
            if ($shouldPing) {
                $payload = json_encode([
                    'unread_count' => (int) $unread,
                    'timestamp' => date('c')
                ]);
                echo "event: notifications\n";
                echo "data: {$payload}\n\n";
                @ob_flush();
                flush();
                $lastCount = $unread;
            }

            // Sleep briefly to reduce load
            usleep(800000); // 0.8s
        }

        // Ensure no further output gets appended
        exit;
    }
    /**  
     * Helper method to format time ago  
     */
    private function getTimeAgo($dateTime)
    {
        $time = strtotime($dateTime);
        $now = time();
        $diff = $now - $time;
        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return date('M j, Y', $time);
        }
    }

    /**
     * Build navigation hint payload for client deep link handling
     */
    private function buildNavigateHint(array $n): array
    {
        $type = strtolower($n['related_type'] ?? '');
        $id = $n['related_id'] ?? null;
        switch ($type) {
            case 'transaction':
                return [
                    'section' => 'transactions',
                    'route' => base_url('owner/transaction/view/' . $id),
                    'id' => $id,
                ];
            case 'appointment':
                return [
                    'section' => 'appointments',
                    'route' => base_url('owner/appointment/' . $id),
                    'id' => $id,
                ];
            case 'property':
                // Prefer property_id from contexts
                $pid = $n['appointment_property_id'] ?? $n['assessment_property_id'] ?? ($n['related_type'] === 'property' ? $id : null);
                if (!$pid && !empty($n['property_id']))
                    $pid = $n['property_id'];
                return [
                    'section' => 'properties',
                    'route' => $pid ? base_url('owner/property/view/' . $pid) : base_url('owner/properties'),
                    'id' => $pid,
                ];
            case 'assessment':
                return [
                    'section' => 'assessments',
                    'route' => base_url('assessor/assessment/' . $id),
                    'id' => $id,
                ];
            case 'document':
                return [
                    'section' => 'documents',
                    'route' => base_url('owner/documents/view/' . $id),
                    'id' => $id,
                ];
            default:
                return [
                    'section' => 'dashboard',
                    'route' => base_url('public/owner'),
                ];
        }
    }
    /**
     * Create a new notification for the user
     */
    public function createNotification($userId, $type, $title, $message, $relatedId = null, $relatedType = null)
    {
        try {
            $notificationData = [
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];
            if ($relatedId) {
                $notificationData['related_id'] = $relatedId;
            }
            if ($relatedType) {
                $notificationData['related_type'] = $relatedType;
            }
            return $this->notificationModel->insert($notificationData);
        } catch (\Exception $e) {
            log_message('error', 'Create notification error: ' . $e->getMessage());
            return false;
        }
    }
    /**  
     * Create sample notifications for testing (remove in production)  
     */
    public function createSampleNotifications()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return redirect()->to('/auth/login');
        }
        $userId = $this->session->get('user_id');           // Check if samples already exist  
        $existingCount = $this->notificationModel
            ->where('user_id', $userId)
            ->countAllResults();
        if ($existingCount < 5) {
            // Create sample notifications  
            $sampleNotifications = [
                [
                    'type' => 'transaction_update',
                    'title' => 'Property Assessment Complete',
                    'message' => 'Your property assessment has been completed successfully. You can now view the results in your dashboard.',
                    'priority' => 'normal'
                ],
                [
                    'type' => 'appointment_reminder',
                    'title' => 'Upcoming Appointment',
                    'message' => 'You have an appointment scheduled for tomorrow at 2:00 PM with an assessor.',
                    'priority' => 'high'
                ],
                [
                    'type' => 'document_verification',
                    'title' => 'Document Required',
                    'message' => 'Please upload your property deed to complete the verification process.',
                    'priority' => 'normal'
                ],
                [
                    'type' => 'payment_reminder',
                    'title' => 'Payment Due',
                    'message' => 'Your assessment fee payment is due in 3 days. Please make the payment to avoid delays.',
                    'priority' => 'high'
                ],
                [
                    'type' => 'system_announcement',
                    'title' => 'System Maintenance Notice',
                    'message' => 'Our system will undergo maintenance this weekend. Some features may be temporarily unavailable.',
                    'priority' => 'low'
                ]
            ];
            foreach ($sampleNotifications as $notification) {
                $this->notificationModel->insert([
                    'user_id' => $userId,
                    'type' => $notification['type'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'priority' => $notification['priority'],
                    'is_read' => rand(0, 1), // Random read status for testing  
                    'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours'))
                ]);
            }
        }
        return redirect()->to('/public/owner')->with('success', 'Sample notifications created!');
    }
    /**  
     * Get property images for a specific property  
     */
    public function getPropertyImages($propertyId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $userId = $this->session->get('user_id');

        // Check if user is authenticated
        if (!$userId || !$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required',
                'redirect' => '/auth/login'
            ])->setStatusCode(401);
        }

        // Verify property ownership  
        $property = $this->propertyModel->where('id', $propertyId)
            ->where('user_id', $userId)
            ->first();
        if (!$property) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property not found or access denied'
            ]);
        }
        try {
            // Get property images using the model  
            $propertyImagesModel = new \App\Models\PropertyImagesModel();
            $images = $propertyImagesModel->getByProperty($propertyId);               // Log the results for debugging  
            log_message('info', 'Retrieved ' . count($images) . ' images for property ' . $propertyId);               // Get image statistics  
            $stats = [
                'total_images' => count($images),
                'approved_images' => count(array_filter($images, fn($img) => $img['is_approved'])),
                'pending_images' => count(array_filter($images, fn($img) => !$img['is_approved']))
            ];
            return $this->response->setJSON([
                'success' => true,
                'images' => $images,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching property images: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load property images'
            ]);
        }
    }
    /**  
     * Upload property images  
     */
    public function uploadPropertyImages()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        $propertyId = $this->request->getPost('property_id');
        $imageCategory = $this->request->getPost('image_category');           // Debug form data  
        log_message('info', 'Upload request - User ID: ' . $userId . ', Property ID: ' . $propertyId . ', Category: ' . $imageCategory);
        log_message('info', 'All POST data: ' . json_encode($this->request->getPost()));
        // Verify property ownership  
        $property = $this->propertyModel->where('id', $propertyId)
            ->where('user_id', $userId)
            ->first();
        if (!$property) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property not found or access denied'
            ]);
        }           // Validate file uploads  
        $files = $this->request->getFileMultiple('images');
        log_message('info', 'Upload attempt - Files count: ' . count($files) . ', Property ID: ' . $propertyId . ', Category: ' . $imageCategory);
        if (empty($files)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No images selected'
            ]);
        }
        if (count($files) > 10) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Maximum 10 images allowed per upload'
            ]);
        }
        $uploadedImages = [];
        $errors = [];
        foreach ($files as $file) {
            log_message('info', 'Processing file: ' . $file->getName() . ', Size: ' . $file->getSize() . ', Type: ' . $file->getMimeType());
            if (!$file->isValid()) {
                log_message('error', 'File invalid: ' . $file->getName() . ' - Error: ' . $file->getError());
                $errors[] = $file->getError();
                continue;
            }               // Validate file type  
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                $errors[] = 'Invalid file type: ' . $file->getName();
                continue;
            }               // Validate file size (5MB)  
            $fileSize = $file->getSize();
            $maxSize = 5 * 1024 * 1024; // 5MB in bytes  
            if ($fileSize > $maxSize) {
                $errorMsg = 'File too large: ' . $file->getName() . ' (' . number_format($fileSize / 1024 / 1024, 2) . 'MB > 5MB)';
                log_message('error', $errorMsg);
                $errors[] = $errorMsg;
                continue;
            }
            try {
                // Generate unique filename  
                $newName = $file->getRandomName();
                $uploadPath = 'uploads/properties/' . $propertyId . '/';                   // Create directory if it doesn't exist  
                if (!is_dir(FCPATH . $uploadPath)) {
                    $created = mkdir(FCPATH . $uploadPath, 0755, true);
                    if (!$created) {
                        log_message('error', 'Failed to create directory: ' . FCPATH . $uploadPath);
                        $errors[] = 'Failed to create upload directory for: ' . $file->getName();
                        continue;
                    }
                }                   // Check if directory is writable  
                if (!is_writable(FCPATH . $uploadPath)) {
                    log_message('error', 'Directory not writable: ' . FCPATH . $uploadPath);
                    $errors[] = 'Upload directory not writable for: ' . $file->getName();
                    continue;
                }                   // Move file to upload directory  
                $file->move(FCPATH . $uploadPath, $newName);                   // Save to database using the model  
                $propertyImagesModel = new \App\Models\PropertyImagesModel();
                $imageData = [
                    'property_id' => $propertyId,
                    'image_filename' => $newName,
                    'image_path' => $uploadPath . $newName,
                    'original_filename' => $file->getClientName(),
                    'image_category' => $imageCategory,
                    'file_size' => $file->getSize(),
                    'image_dimensions' => null, // Will be set to null for now  
                    'is_approved' => false, // Default to pending approval  
                    'uploaded_by' => $userId
                ];                   // Use the model's insert method with validation  
                $imageId = $propertyImagesModel->insert($imageData);
                if ($imageId) {
                    $imageData['id'] = $imageId;
                    $uploadedImages[] = $imageData;
                    log_message('info', 'Image uploaded successfully: ' . $file->getName() . ' with ID: ' . $imageId);
                } else {
                    // Get validation errors from the model  
                    $validationErrors = $propertyImagesModel->errors();
                    log_message('error', 'Model validation failed for: ' . $file->getName() . ' - Errors: ' . json_encode($validationErrors));
                    $errors[] = 'Failed to save to database: ' . $file->getName() . ' - ' . implode(', ', $validationErrors);
                }
            } catch (\Exception $e) {
                log_message('error', 'Error uploading image: ' . $e->getMessage() . ' File: ' . $file->getName() . ' Trace: ' . $e->getTraceAsString());
                $errors[] = 'Failed to upload: ' . $file->getName() . ' - ' . $e->getMessage();
            }
        }
        if (empty($uploadedImages)) {
            log_message('error', 'Upload failed - No images uploaded. Errors: ' . json_encode($errors));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No images were uploaded successfully',
                'errors' => $errors
            ]);
        }
        return $this->response->setJSON([
            'success' => true,
            'message' => count($uploadedImages) . ' image(s) uploaded successfully',
            'uploaded_images' => $uploadedImages,
            'errors' => $errors
        ]);
    }
    /**  
     * Delete a property image  
     */
    public function deletePropertyImage($imageId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        try {
            // Get image and verify ownership using the model  
            $propertyImagesModel = new \App\Models\PropertyImagesModel();
            $image = $propertyImagesModel->select('property_images.*, properties.user_id')
                ->join('properties', 'properties.id = property_images.property_id')
                ->where('property_images.id', $imageId)
                ->where('properties.user_id', $userId)
                ->get()
                ->getRowArray();
            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found or access denied'
                ]);
            }               // Delete physical file  
            $filePath = FCPATH . $image['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }               // Delete from database using the model  
            $propertyImagesModel->delete($imageId);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error deleting property image: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete image'
            ]);
        }
    }
    /**
     * Get notifications count for the owner
     */
    public function getNotificationsCount()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        $userId = $this->session->get('user_id');
        try {
            $count = $this->notificationModel->where('user_id', $userId)
                ->where('is_read', 0)
                ->countAllResults();
            return $this->response->setJSON([
                'success' => true,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching notifications count: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'count' => 0
            ]);
        }
    }
    /**
     * Get assessment status for a property
     */
    public function getAssessmentStatus($propertyId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $userId = $this->session->get('user_id');

        // Check if user is authenticated
        if (!$userId || !$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required',
                'redirect' => '/auth/login'
            ])->setStatusCode(401);
        }

        // Verify property ownership
        $property = $this->propertyModel->where('id', $propertyId)
            ->where('user_id', $userId)
            ->first();

        if (!$property) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property not found or access denied'
            ]);
        }

        try {
            // Get the latest assessment for this property
            $latestAssessment = $this->db->table('assessments')
                ->where('property_id', $propertyId)
                ->orderBy('created_at', 'DESC')
                ->get()
                ->getRowArray();

            if ($latestAssessment) {
                return $this->response->setJSON([
                    'success' => true,
                    'assessment_status' => $latestAssessment['status']
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => true,
                    'assessment_status' => 'unassessed'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error fetching assessment status: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment status'
            ]);
        }
    }

    /**
     * Get assessment form data for a property
     */
    public function getAssessmentForm($propertyId)
    {
        if (!$this->request->isAJAX()) {

            return $this->response->setStatusCode(403);
        }

        $userId = $this->session->get('user_id');
        // Verify property ownership
        $property = $this->propertyModel->where('id', $propertyId)
            ->where('user_id', $userId)
            ->first();

        if (!$property) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property not found or access denied'

            ]);
        }
        try {
            // Get property data
            $propertyData = [
                'id' => $property['id'],
                'tax_declaration_no' => $property['tax_declaration_no'],
                'title_number' => $property['title_number'],
                'property_type' => $property['property_type'],
                'street' => $property['street'],
                'barangay' => $property['barangay'],
                'city_municipality' => $property['city_municipality'],
                'province' => $property['province'],
                'land_area' => $property['land_area'],
                'floor_area' => $property['floor_area'],
                'market_value' => $property['market_value'] ?? 0,
                'assessed_value' => $property['assessed_value'] ?? 0
            ];
            // Get assessment history
            $assessments = $this->db->table('assessments')
                ->select('assessments.*, users.firstname, users.lastname, users.role')
                ->join('transactions', 'transactions.id = assessments.transaction_id')
                ->join('users', 'users.user_id = transactions.assigned_to')
                ->where('assessments.property_id', $propertyId)
                ->orderBy('assessments.assessment_date', 'DESC')
                ->get()
                ->getResultArray();
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'property' => $propertyData,
                    'assessments' => $assessments
                ]

            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching assessment form data: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment data'
            ]);
        }
    }

    /**
     * Render a property details page for the owner: /public/owner/property/{id}
     */
    public function propertyDetails($id = null)
    {
        // Require login; allow both owner and assessor to view details
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $role = $this->session->get('role');
        if (!in_array($role, ['owner', 'assessor'], true)) {
            return redirect()->to('/auth/login');
        }

        if (!$id || !ctype_digit((string) $id)) {
            $fallback = ($role === 'assessor') ? '/public/assessor' : '/public/owner';
            return redirect()->to($fallback)->with('error', 'Invalid property ID');
        }

        $userId = $this->session->get('user_id');

        // Fetch property: owners restricted to their own; assessors can view any
        $builder = $this->propertyModel->where('id', (int) $id);
        if ($role === 'owner') {
            $builder = $builder->where('user_id', $userId);
        }
        $property = $builder->first();

        if (!$property) {
            $fallback = ($role === 'assessor') ? '/public/assessor' : '/public/owner';
            return redirect()->to($fallback)->with('error', 'Property not found or access denied');
        }

        // Latest assessment (if any)
        $latestAssessment = null;
        try {
            $latestAssessment = $this->assessmentModel->getLatestAssessment((int) $id);
        } catch (\Throwable $e) {
            $latestAssessment = null;
        }

        // Property images (approved and all with stats)
        $imagesModel = new \App\Models\PropertyImagesModel();
        $images = $imagesModel->getByProperty((int) $id);
        $approvedImages = $imagesModel->getByProperty((int) $id, true);
        $imageStats = $imagesModel->getStatistics((int) $id);

        // Owner info
        $owner = $this->userModel->getSafeUserData($userId);

        // Compose data for view
        $data = [
            'property' => $property,
            'owner' => $owner,
            'assessment' => $latestAssessment,
            'images' => $images,
            'approvedImages' => $approvedImages,
            'imageStats' => $imageStats,
            'backTo' => ($role === 'assessor') ? 'public/assessor' : 'public/owner',
        ];

        return view('public/owner_property_details', $data);
    }

    /**
     * Get notification icon based on type
     */
    private function getNotificationIcon($type)
    {
        $icons = [
            'transaction_update' => 'fas fa-exchange-alt',
            'appointment_reminder' => 'fas fa-calendar-check',
            'appointment_update' => 'fas fa-calendar-alt',
            'document_verification' => 'fas fa-file-check',
            'system_announcement' => 'fas fa-bullhorn',
            'payment_reminder' => 'fas fa-credit-card',
            'assessment' => 'fas fa-chart-line',
            'property' => 'fas fa-home',
            'other' => 'fas fa-bell'
        ];
        return $icons[$type] ?? 'fas fa-bell';
    }

    /**
     * Get notification color based on type and priority
     */
    private function getNotificationColor($type, $priority)
    {
        $colors = [
            'urgent' => 'text-danger',
            'high' => 'text-warning',
            'normal' => 'text-primary',
            'low' => 'text-muted'
        ];

        $typeColors = [
            'transaction_update' => 'text-info',
            'appointment_reminder' => 'text-success',
            'appointment_update' => 'text-primary',
            'document_verification' => 'text-warning',
            'system_announcement' => 'text-danger',
            'payment_reminder' => 'text-danger',
            'assessment' => 'text-info',
            'property' => 'text-success'
        ];

        return $typeColors[$type] ?? $colors[$priority] ?? 'text-primary';
    }

    /**
     * Get notification statistics
     */
    public function getNotificationStats()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $userId = $this->session->get('user_id');

            $stats = [
                'total' => $this->notificationModel->where('user_id', $userId)->countAllResults(),
                'unread' => $this->notificationModel->getUnreadCount($userId),
                'by_type' => [],
                'by_priority' => []
            ];

            // Count by type
            $typeCounts = $this->db->table('notifications')
                ->select('type, COUNT(*) as count')
                ->where('user_id', $userId)
                ->groupBy('type')
                ->get()
                ->getResultArray();

            foreach ($typeCounts as $typeCount) {
                $stats['by_type'][$typeCount['type']] = (int) $typeCount['count'];
            }

            // Count by priority
            $priorityCounts = $this->db->table('notifications')
                ->select('priority, COUNT(*) as count')
                ->where('user_id', $userId)
                ->groupBy('priority')
                ->get()
                ->getResultArray();

            foreach ($priorityCounts as $priorityCount) {
                $stats['by_priority'][$priorityCount['priority']] = (int) $priorityCount['count'];
            }

            return $this->response->setJSON([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get notification stats error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load notification statistics'
            ])->setStatusCode(500);
        }
    }

    /**
     * Search notifications
     */
    public function searchNotifications()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $userId = $this->session->get('user_id');
            $query = $this->request->getGet('q') ?? '';
            $type = $this->request->getGet('type') ?? '';
            $priority = $this->request->getGet('priority') ?? '';
            $isRead = $this->request->getGet('is_read') ?? '';
            $limit = $this->request->getGet('limit') ?? 20;

            $builder = $this->db->table('notifications')
                ->where('user_id', $userId);

            if (!empty($query)) {
                $builder->groupStart()
                    ->like('title', $query)
                    ->orLike('message', $query)
                    ->groupEnd();
            }

            if (!empty($type)) {
                $builder->where('type', $type);
            }

            if (!empty($priority)) {
                $builder->where('priority', $priority);
            }

            if ($isRead !== '') {
                $builder->where('is_read', (bool) $isRead);
            }

            $notifications = $builder->orderBy('created_at', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            // Format notifications
            $formattedNotifications = array_map(function ($notification) {
                return [
                    'id' => $notification['id'],
                    'type' => $notification['type'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'is_read' => (bool) $notification['is_read'],
                    'created_at' => $notification['created_at'],
                    'time_ago' => $this->getTimeAgo($notification['created_at']),
                    'priority' => $notification['priority'] ?? 'normal',
                    'icon' => $this->getNotificationIcon($notification['type']),
                    'color' => $this->getNotificationColor($notification['type'], $notification['priority'] ?? 'normal')
                ];
            }, $notifications);

            return $this->response->setJSON([
                'success' => true,
                'notifications' => $formattedNotifications,
                'total' => count($formattedNotifications),
                'query' => $query
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Search notifications error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to search notifications'
            ])->setStatusCode(500);
        }
    }

    /**
     * Archive notification
     */
    public function archiveNotification($notificationId)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $userId = $this->session->get('user_id');

            // Verify notification belongs to user
            $notification = $this->notificationModel->where('id', $notificationId)
                ->where('user_id', $userId)
                ->first();

            if (!$notification) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ])->setStatusCode(404);
            }

            $result = $this->notificationModel->archiveNotification($notificationId);

            return $this->response->setJSON([
                'success' => $result,
                'message' => $result ? 'Notification archived successfully' : 'Failed to archive notification'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Archive notification error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to archive notification'
            ])->setStatusCode(500);
        }
    }

    /**
     * Bulk operations on notifications
     */
    public function bulkNotificationAction()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $userId = $this->session->get('user_id');
            $action = $this->request->getPost('action');
            $notificationIds = $this->request->getPost('notification_ids') ?? [];

            if (empty($notificationIds) || !is_array($notificationIds)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No notifications selected'
                ])->setStatusCode(400);
            }

            $successCount = 0;
            $errors = [];

            foreach ($notificationIds as $notificationId) {
                try {
                    // Verify notification belongs to user
                    $notification = $this->notificationModel->where('id', $notificationId)
                        ->where('user_id', $userId)
                        ->first();

                    if (!$notification) {
                        $errors[] = "Notification {$notificationId} not found";
                        continue;
                    }

                    switch ($action) {
                        case 'mark_read':
                            if ($this->notificationModel->markAsRead($notificationId)) {
                                $successCount++;
                            }
                            break;
                        case 'mark_unread':
                            if ($this->notificationModel->update($notificationId, ['is_read' => 0, 'read_at' => null])) {
                                $successCount++;
                            }
                            break;
                        case 'archive':
                            if ($this->notificationModel->archiveNotification($notificationId)) {
                                $successCount++;
                            }
                            break;
                        case 'delete':
                            if ($this->notificationModel->delete($notificationId)) {
                                $successCount++;
                            }
                            break;
                        default:
                            $errors[] = "Invalid action: {$action}";
                    }
                } catch (\Exception $e) {
                    $errors[] = "Error processing notification {$notificationId}: " . $e->getMessage();
                }
            }

            return $this->response->setJSON([
                'success' => $successCount > 0,
                'message' => "Processed {$successCount} notifications successfully",
                'success_count' => $successCount,
                'errors' => $errors
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Bulk notification action error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to process bulk action'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get notification preferences (placeholder for future implementation)
     */
    public function getNotificationPreferences()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        // For now, return default preferences
        // In the future, this could be stored in user preferences table
        $preferences = [
            'email_notifications' => true,
            'push_notifications' => true,
            'transaction_updates' => true,
            'appointment_reminders' => true,
            'document_verification' => true,
            'system_announcements' => true,
            'quiet_hours' => [
                'enabled' => false,
                'start' => '22:00',
                'end' => '08:00'
            ]
        ];

        return $this->response->setJSON([
            'success' => true,
            'preferences' => $preferences
        ]);
    }

    /**
     * Update notification preferences (placeholder for future implementation)
     */
    public function updateNotificationPreferences()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        // For now, just return success
        // In the future, this would save preferences to database
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Preferences updated successfully'
        ]);
    }

    /**
     * Create a test notification (for debugging)
     */
    public function createTestNotification()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $userId = $this->session->get('user_id');

            // Create a test notification directly in database
            $testNotification = [
                'user_id' => $userId,
                'type' => 'system_announcement',
                'title' => 'Test Notification',
                'message' => 'This is a test notification to verify the system is working.',
                'is_read' => 0,
                'priority' => 'normal',
                'created_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->db->table('notifications')->insert($testNotification);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Test notification created successfully',
                    'notification_id' => $this->db->insertID()
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create test notification'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Create test notification error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create test notification: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}
