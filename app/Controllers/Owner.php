<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\PropertyModel;
use App\Models\TransactionModel;
use App\Models\AppointmentModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;

class Owner extends BaseController
{
    protected $userModel;
    protected $propertyModel;
    protected $transactionModel;
    protected $appointmentModel;
    protected $documentModel;
    protected $notificationModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->propertyModel = new PropertyModel();
        $this->transactionModel = new TransactionModel();
        $this->appointmentModel = new AppointmentModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Check if user is logged in and has owner role
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return redirect()->to('/auth/login');
        }

        $userId = $this->session->get('user_id');

        // Get user data
        $user = $this->userModel->find($userId);

        // Get dashboard statistics
        $data = [
            'user' => $user,
            'stats' => $this->getDashboardStats($userId),
            'properties' => $this->getOwnerProperties($userId),
            'transactions' => $this->getRecentTransactions($userId),
            'appointments' => $this->getUpcomingAppointments($userId),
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
            // Single query to get all stats
            $stats = $this->db->table('properties')
                ->select('
                    COUNT(*) as total_properties,
                    SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active_properties,
                    SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_properties
                ')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();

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
                'properties_count' => $stats['total_properties'] ?? 0,
                'active_properties' => $stats['active_properties'] ?? 0,
                'pending_properties' => $stats['pending_properties'] ?? 0,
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
        return $this->propertyModel
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->findAll();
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
            ->where('status', 'active')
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
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    private function getUpcomingAppointments($userId, $limit = 5)
    {
        return $this->appointmentModel
            ->where('user_id', $userId)
            ->where('appointment_date >=', date('Y-m-d'))
            ->orderBy('appointment_date', 'ASC')
            ->orderBy('appointment_time', 'ASC')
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
        $activities = [];

        // Recent transactions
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
        }

        // Recent appointments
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
        }

        // Sort by date
        usort($activities, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return array_slice($activities, 0, $limit);
    }

    // Helper method to check authentication
    private function checkAuth()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return false;
        }
        return true;
    }

    // API endpoints for AJAX requests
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

    public function getTransactionsData()
    {
        if (!$this->request->isAJAX() || !$this->checkAuth()) {
            return $this->response->setStatusCode(403);
        }

        $userId = $this->session->get('user_id');
        $transactions = $this->transactionModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => $transactions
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
            }

            // Add file URL for preview if it's an image
            $document['preview_url'] = null;
            $document['file_url'] = base_url('uploads/documents/' . $document['file_path']);

            // If it's an image, use it as preview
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
                ->findAll();

            // Get document statistics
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


    public function createProperty()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $userId = $this->session->get('user_id');
        $propertyModel = $this->propertyModel;
        $data = [];
        $imageFile = null;
        $isMultipart = strpos($this->request->getHeaderLine('Content-Type'), 'multipart/form-data') !== false;

        if ($isMultipart) {
            // Handle form-data
            $data = $this->request->getPost();
            $imageFile = $this->request->getFile('property_image');
        } else {
            // Handle JSON
            $data = $this->request->getJSON(true);
        }

        $data['user_id'] = $userId;
        $data['status'] = 'active';

        // Handle image upload if present
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $newName = uniqid('property_', true) . '.' . $imageFile->getExtension();
            $uploadPath = WRITEPATH . 'uploads/properties/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $imageFile->move($uploadPath, $newName);
            $data['property_image'] = $newName;
        }

        try {
            $propertyId = $propertyModel->insert($data);

            if ($propertyId) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property added successfully',
                    'property_id' => $propertyId
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to add property',
                    'errors' => $propertyModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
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
            $requestData = $this->validateTransactionRequest();

            // Step 2: Process data based on transaction type
            $transactionData = $this->processTransactionData($requestData);

            // Step 3: Validate processed data
            $this->validateTransactionData($transactionData);

            // Step 4: Save to database with retry logic
            $transactionId = $this->saveTransactionWithRetry($transactionData);

            // Step 5: Send email notification (non-blocking)
            $this->handleTransactionEmailNotification($transactionData);

            // Step 6: Return success response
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
        // Extract request data
        $requestData = $this->request->getPost();

        if (empty($requestData)) {
            throw new \InvalidArgumentException('No data received');
        }

        // Validate required transaction type
        if (empty($requestData['transaction_type'])) {
            throw new \InvalidArgumentException('Transaction type is required');
        }

        // Validate transaction type matches expected values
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
        $transactionCode = $this->generateTransactionCode();

        // Base transaction data (common to all flows)
        $transactionData = [
            'user_id' => $this->session->get('user_id'),
            'transaction_code' => $transactionCode,
            'transaction_type' => $requestData['transaction_type'],
            'status' => 'pending',
            'priority' => 'normal',
            'created_at' => date('Y-m-d H:i:s'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString()
        ];

        // Process based on transaction type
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
        }

        // Common validation for all types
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
        }

        // Validate either tax declaration or title number exists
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
        }

        // Validate names_to_search format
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
        }

        // Validate email format
        if (!filter_var($data['email_address'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address format');
        }

        // Validate Philippine mobile number format
        if (!preg_match('/^09[0-9]{9}$/', $data['contact_number'])) {
            throw new \InvalidArgumentException('Invalid contact number format. Use 09XXXXXXXXX format');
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
                    return $transactionId;
                }

                throw new \Exception('Database insert returned false');
            } catch (\Exception $e) {
                $attempt++;
                log_message('error', "Database save attempt {$attempt} failed: " . $e->getMessage());

                if ($attempt >= $maxRetries) {
                    throw new \Exception("Failed to save transaction after {$maxRetries} attempts: " . $e->getMessage());
                }

                // Wait before retry (exponential backoff)
                usleep(100000 * $attempt); // 0.1s, 0.2s, 0.3s
            }
        }

        throw new \Exception("Failed to save transaction after {$maxRetries} attempts");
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
            $email = \Config\Services::email();

            // Configure email settings
            $fromEmail = 'noreply@irigacity.gov.ph';
            $fromName = "Iriga City Assessor's Office";

            $email->setFrom($fromEmail, $fromName);
            $email->setTo($transactionData['email_address']);
            $email->setSubject('Transaction Submitted - ' . $transactionData['transaction_code']);

            // Build email message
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
        // Create notification
        $this->notificationModel->insert([
            'user_id' => $transactionData['user_id'],
            'title' => 'Transaction Submitted',
            'message' => "Your transaction request ({$transactionData['transaction_code']}) has been submitted successfully.",
            'type' => 'success',
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Transaction submitted successfully!',
            'transaction_code' => $transactionData['transaction_code'],
            'data' => [
                'transaction_code' => $transactionData['transaction_code'],
                'transaction_type' => $transactionData['transaction_type'],
                'requestor_name' => $transactionData['requestor_name'] ?? ''
            ]
        ]);
    }

    // ===== APPOINTMENT MANAGEMENT METHODS =====

    /**
     * Get available time slots for appointment booking
     */
    public function getTimeSlots()
    {
        $date = $this->request->getGet('date');

        if (!$date) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Date parameter is required'
            ]);
        }

        // Validate date format and ensure it's not in the past
        if (!strtotime($date) || $date < date('Y-m-d')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid date or date is in the past'
            ]);
        }

        try {
            $timeSlots = $this->appointmentModel->getAvailableTimeSlots($date);

            return $this->response->setJSON([
                'success' => true,
                'time_slots' => $timeSlots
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
        $input = json_decode($this->request->getBody(), true);

        // Validation rules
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
            }

            // Prepare appointment data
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
            ];

            // Validate assigned assessor if provided
            if (!empty($input['assigned_assessor'])) {
                // Check if assessor exists and is active
                $assessor = $this->userModel->where('user_id', $input['assigned_assessor'])
                    ->where('role', 'assessor')
                    ->where('status', 'active')
                    ->first();

                if (!$assessor) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Invalid or inactive assessor selected'
                    ]);
                }

                $appointmentData['assigned_assessor'] = $assessor['user_id'];
            }

            // Add property if provided (optional)
            if (!empty($input['property_id'])) {
                $appointmentData['property_id'] = $input['property_id'];
            }

            // Insert appointment
            $appointmentId = $this->appointmentModel->insert($appointmentData);

            if ($appointmentId) {
                // Generate appointment reference
                $appointmentRef = 'APT' . date('Y') . str_pad($appointmentId, 6, '0', STR_PAD_LEFT);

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
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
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
            }

            // Check if appointment can be cancelled
            if (in_array($appointment['status'], ['completed', 'cancelled'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment cannot be cancelled'
                ]);
            }

            // Cancel the appointment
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
    // ...existing code...

    /**
     * Reschedule an appointment
     */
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
            }

            // Reschedule the appointment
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
        $user = $this->userModel->find($userId);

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
        $time = date('His'); // Hours, minutes, seconds

        // Create a more unique code using timestamp
        $baseCode = $prefix . $year . $month . $day . $time;

        // If by chance this exists, add a random suffix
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
            $assessors = $this->userModel
                ->select('user_id as id, firstname, lastname, email, phone, department, position')
                ->where('role', 'assessor')
                ->orderBy('department', 'ASC')
                ->orderBy('position', 'ASC')
                ->orderBy('lastname', 'ASC')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'assessors' => $assessors
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching assessors: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching assessors: ' . $e->getMessage()
            ]);
        }
    }

    public function property($action = '', $id = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        switch ($action) {
            case 'view':
                return $this->viewProperty($id);
            case 'edit':
                return $this->editProperty($id);
            case 'update':
                return $this->updateProperty($id);
            case 'create':
                return $this->createProperty();
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid action'
                ]);
        }
    }

    public function viewProperty($id = null)
    {
        $propertyModel = new \App\Models\PropertyModel();

        try {
            $property = $propertyModel->where('user_id', $this->session->get('user_id'))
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
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving property details'
            ]);
        }
    }

    private function editProperty($id)
    {
        $propertyModel = new \App\Models\PropertyModel();

        try {
            $property = $propertyModel->where('user_id', session()->get('id'))
                ->where('id', $id)
                ->first();

            if ($property) {
                // You may want to return a view for editing, or just the property data for AJAX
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
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving property for edit'
            ]);
        }
    }

    private function updateProperty($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $propertyModel = new \App\Models\PropertyModel();
        $ownerId = session()->get('id');
        $input = $this->request->getJSON(true);

        try {
            // Check if property exists and belongs to owner
            $property = $propertyModel->where('user_id', $ownerId)
                ->where('id', $id)
                ->first();

            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized'
                ]);
            }

            // Update property fields (only allow certain fields)
            $allowedFields = [
                'property_name',
                'address',
                'status',
                'description',
                'type',
                'size',
                'value'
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

            $updated = $propertyModel->update($id, $updateData);

            if ($updated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update property'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating property: ' . $e->getMessage()
            ]);
        }
    }

    // Expose deleteProperty as a public method for usage
    public function deleteProperty($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $propertyModel = $this->propertyModel;
        $ownerId = $this->session->get('user_id');

        try {
            // Check if property exists and belongs to owner
            $property = $propertyModel->where('user_id', $ownerId)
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
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting property: ' . $e->getMessage()
            ]);
        }
    }
    public function transactionview($id = null)
    {
        $TransactionModel = new \App\Models\TransactionModel();

        try {
            $transaction = $TransactionModel->where('user_id', $this->session->get('user_id'))
                ->where('id', $id)
                ->first();

            if ($transaction) {
                return $this->response->setJSON([
                    'success' => true,
                    'transaction' => $transaction
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving transaction details'
            ]);
        }
    }

    function editTransaction($id = null)
    {
        $TransactionModel = new \App\Models\TransactionModel();

        try {
            $transaction = $TransactionModel->where('user_id', $this->session->get('user_id'))
                ->where('id', $id)
                ->first();

            if ($transaction) {
                return $this->response->setJSON([
                    'success' => true,
                    'transaction' => $transaction
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving transaction details'
            ]);
        }
    }

    public function cancelTransaction($transactionID)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $TransactionModel = new \App\Models\TransactionModel();
        $userId = $this->session->get('user_id');

        try {
            $transaction = $TransactionModel->where('user_id', $userId)
                ->where('id', $transactionID)
                ->first();

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found or not authorized'
                ]);
            }

            $deleted = $TransactionModel->delete($transactionID);

            if ($deleted) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Transaction deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete transaction'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting transaction: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Validate and sanitize input data
     */
    private function validateAndSanitizeInput(array $data, array $rules): array
    {
        if (!$this->validate($rules)) {
            throw new \InvalidArgumentException('Validation failed: ' . json_encode($this->validator->getErrors()));
        }

        $sanitized = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = trim(strip_tags($value));
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }

    /**
     * Generate secure response
     */
    private function secureResponse(array $data, int $statusCode = 200): \CodeIgniter\HTTP\Response
    {
        $response = $this->response->setJSON($data);
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'DENY');
        $response->setHeader('X-XSS-Protection', '1; mode=block');
        return $response->setStatusCode($statusCode);
    }

    /**
     * Log errors with context
     */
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
        }

        // Check file size (default 5MB)
        if ($file->getSize() > $maxSize) {
            throw new \InvalidArgumentException('File size exceeds limit');
        }

        // Validate file type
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
        }

        // Generate secure filename
        $extension = $file->getExtension();
        $filename = uniqid() . '_' . time() . '.' . $extension;

        // Move to secure location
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
            $user = $this->userModel->find($targetUserId);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }

            // Get comprehensive data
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
                'user' => $this->userModel->find($targetUserId),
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

    /**
     * Check rate limiting for API endpoints
     */
    private function checkRateLimit(string $action, int $maxAttempts = 10, int $timeWindow = 300): bool
    {
        $userId = $this->session->get('user_id');
        $cacheKey = "rate_limit_{$action}_{$userId}";

        $cache = \Config\Services::cache();
        $attempts = $cache->get($cacheKey) ?: 0;

        if ($attempts >= $maxAttempts) {
            return false;
        }

        $cache->save($cacheKey, $attempts + 1, $timeWindow);
        return true;
    }

    /**
     * Apply rate limiting to sensitive operations
     */
    private function applyRateLimit(string $action): void
    {
        if (!$this->checkRateLimit($action)) {
            throw new \RuntimeException('Rate limit exceeded. Please try again later.');
        }
    }

    /**
     * Add new property (for property owners)
     */
    public function addProperty()
    {
        // Check if user is logged in and is a property owner
        if (!$this->session->get('user_id') || $this->session->get('role') !== 'owner') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $userId = $this->session->get('user_id');

        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'tax_declaration_no' => 'required|is_unique[properties.tax_declaration_no]',
            'address' => 'required|min_length[10]',
            'property_type' => 'required|in_list[residential,commercial,industrial,agricultural]',
            'market_value' => 'permit_empty|decimal',
            'verify_ownership' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validation->getErrors()
            ]);
        }

        try {
            // Check rate limiting
            $this->applyRateLimit('add_property');

            $propertyData = [
                'user_id' => $userId,
                'tax_declaration_no' => $this->request->getPost('tax_declaration_no'),
                'address' => $this->request->getPost('address'),
                'property_type' => $this->request->getPost('property_type'),
                'market_value' => $this->request->getPost('market_value') ?: 0,
                'status' => 'pending_verification',
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Insert property
            $propertyId = $this->propertyModel->insert($propertyData);

            if ($propertyId) {
                // Create notification
                $this->notificationModel->insert([
                    'user_id' => $userId,
                    'title' => 'Property Added',
                    'message' => "Your property ({$propertyData['tax_declaration_no']}) has been added and is pending verification.",
                    'type' => 'info',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property added successfully',
                    'property_id' => $propertyId
                ]);
            } else {
                throw new \Exception('Failed to create property');
            }

        } catch (\Exception $e) {
            log_message('error', 'Property creation error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error adding property: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get service data by service ID
     */
    private function getServiceData($serviceId)
    {
        $services = [
            // Assessment services
            'transfer_ownership' => ['fee' => 100, 'processingTime' => '2-3 days'],
            'building_assessment' => ['fee' => 300, 'processingTime' => '1 week'],
            'annotation_levy' => ['fee' => 100, 'processingTime' => '30 minutes'],
            'cancellation_levy' => ['fee' => 100, 'processingTime' => '30 minutes'],
            'cancellation_building' => ['fee' => 300, 'processingTime' => '8 hours'],

            // Certification services
            'cert_landholding' => ['fee' => 200, 'processingTime' => '15 minutes'],
            'cert_land_improvements' => ['fee' => 200, 'processingTime' => '15 minutes'],
            'cert_latest_existing' => ['fee' => 200, 'processingTime' => '15 minutes'],
            'cert_no_improvement' => ['fee' => 200, 'processingTime' => '15 minutes'],
            'cert_tax_declaration' => ['fee' => 200, 'processingTime' => '15 minutes'],

            // No property services
            'cert_no_property' => ['fee' => 200, 'processingTime' => '15 minutes'],
            'history_trace' => ['fee' => 200, 'processingTime' => '5 days']
        ];

        return $services[$serviceId] ?? null;
    }
}
