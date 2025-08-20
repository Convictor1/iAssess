<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\TransactionModel;
use App\Models\AppointmentModel;
use App\Models\AssessmentModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Models\PropertyModel;

class Assessor extends BaseController
{
    protected $userModel;
    protected $transactionModel;
    protected $appointmentModel;
    protected $assessmentModel;
    protected $documentModel;
    protected $notificationModel;
    protected $propertyModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
        $this->appointmentModel = new AppointmentModel();
        $this->assessmentModel = new AssessmentModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->propertyModel = new PropertyModel();
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
    }

    // Main dashboard page
    public function index()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return redirect()->to('/auth/login');
        }

        $assessorId = $this->session->get('user_id');
        $user = $this->userModel->getUser($assessorId);

        // Enhanced dashboard data
        $data = [
            'user' => $user,
            'stats' => $this->getDashboardStats($assessorId),
            'assignedTransactions' => $this->transactionModel->getAssignedTransactions($assessorId, null, 10),
            'pendingTransactions' => $this->transactionModel->getPendingTransactions(10),
            'assignedAppointments' => $this->appointmentModel->getAssignedAppointments($assessorId, null, 10),
            'assessments' => $this->assessmentModel->getAssessorAssessments($assessorId, null, 10),
            'notifications' => $this->notificationModel->getUserNotifications($assessorId, false, 10),
            'recentAssessments' => $this->assessmentModel->getRecentAssessments($assessorId, 5),
            'propertyOwners' => $this->getPropertyOwnersOverview($assessorId),
            'documentsPendingReview' => $this->getDocumentsPendingReview($assessorId),
            'upcomingDeadlines' => $this->getUpcomingDeadlines($assessorId),
            'workloadSummary' => $this->getWorkloadSummary($assessorId)
        ];

        return view('public/assessor', $data);
    }

    // Dashboard stats (AJAX)
    public function dashboard()
    {
        // Same as index, for direct dashboard route
        return $this->index();
    }

    private function getDashboardStats($assessorId)
    {
        try {
            // Get transaction stats
            $transactionStats = $this->db->table('transactions')
                ->where('assigned_to', $assessorId)
                ->select('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()->getResultArray();

            // Get assessment stats
            $assessmentStats = $this->db->table('assessments')
                ->where('assessor_id', $assessorId)
                ->select('status, COUNT(*) as count, DATE(created_at) as date')
                ->groupBy('status, DATE(created_at)')
                ->get()->getResultArray();

            // Get document stats
            $documentStats = $this->db->table('documents d')
                ->join('transactions t', 't.id = d.transaction_id')
                ->where('t.assigned_to', $assessorId)
                ->where('d.verification_status', 'pending')
                ->countAllResults();

            // Calculate metrics
            $pendingAssessments = 0;
            $completedToday = 0;
            $totalAssessments = 0;

            foreach ($transactionStats as $stat) {
                if ($stat['status'] === 'pending') {
                    $pendingAssessments += $stat['count'];
                }
                $totalAssessments += $stat['count'];
            }

            foreach ($assessmentStats as $stat) {
                if ($stat['status'] === 'completed' && $stat['date'] === date('Y-m-d')) {
                    $completedToday += $stat['count'];
                }
            }

            return [
                'pending_assessments' => $pendingAssessments,
                'completed_today' => $completedToday,
                'document_reviews' => $documentStats,
                'total_assessments' => $totalAssessments,
                'avg_processing_time' => '2d:15h', // This would be calculated from actual data
                'performance_change' => [
                    'pending' => '+5.3%',
                    'completed' => '+12.1%',
                    'documents' => '+2.8%',
                    'processing_time' => '-8.5%'
                ]
            ];
        } catch (\Exception $e) {
            log_message('error', 'Dashboard stats error: ' . $e->getMessage());
            return [
                'pending_assessments' => 0,
                'completed_today' => 0,
                'document_reviews' => 0,
                'total_assessments' => 0,
                'avg_processing_time' => '0d:0h',
                'performance_change' => [
                    'pending' => '0%',
                    'completed' => '0%',
                    'documents' => '0%',
                    'processing_time' => '0%'
                ]
            ];
        }
    }

    /**
     * Get property owners overview for assessor dashboard
     */
    private function getPropertyOwnersOverview($assessorId)
    {
        try {
            // Get property owners with assigned transactions/appointments
            $ownersQuery = $this->db->table('users u')
                ->select('u.user_id as id, u.firstname, u.lastname, u.email, u.phone, 
                         COUNT(DISTINCT t.id) as total_transactions,
                         COUNT(DISTINCT a.id) as total_appointments,
                         COUNT(DISTINCT p.id) as total_properties,
                         MAX(t.created_at) as last_transaction_date,
                         MAX(a.created_at) as last_appointment_date')
                ->join('transactions t', 't.user_id = u.user_id AND t.assigned_to = ' . $assessorId, 'left')
                ->join('appointments a', 'a.user_id = u.user_id AND a.assigned_to = ' . $assessorId, 'left')
                ->join('properties p', 'p.user_id = u.user_id', 'left')
                ->where('u.role', 'owner')
                ->groupBy('u.user_id')
                ->having('total_transactions > 0 OR total_appointments > 0')
                ->orderBy('last_transaction_date', 'DESC')
                ->limit(10);

            return $ownersQuery->get()->getResultArray();
        } catch (\Exception $e) {
            log_message('error', 'Error getting property owners overview: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get documents pending review
     */
    private function getDocumentsPendingReview($assessorId)
    {
        try {
            return $this->db->table('documents d')
                ->select('d.*, u.firstname, u.lastname, t.transaction_code')
                ->join('users u', 'u.id = d.user_id')
                ->join('transactions t', 't.id = d.transaction_id', 'left')
                ->where('d.verification_status', 'pending')
                ->where('t.assigned_to', $assessorId)
                ->orderBy('d.created_at', 'ASC')
                ->limit(10)
                ->get()->getResultArray();
        } catch (\Exception $e) {
            log_message('error', 'Error getting documents pending review: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get upcoming deadlines
     */
    private function getUpcomingDeadlines($assessorId)
    {
        try {
            $deadlines = [];

            // Upcoming appointments
            $appointments = $this->db->table('appointments a')
                ->select('a.id, a.appointment_date, a.appointment_time, a.title, u.firstname, u.lastname, "appointment" as type')
                ->join('users u', 'u.id = a.user_id')
                ->where('a.assigned_to', $assessorId)
                ->where('a.appointment_date >=', date('Y-m-d'))
                ->where('a.status', 'confirmed')
                ->orderBy('a.appointment_date', 'ASC')
                ->limit(5)
                ->get()->getResultArray();

            // Transaction deadlines
            $transactions = $this->db->table('transactions t')
                ->select('t.id, t.estimated_completion as deadline, t.transaction_code as title, u.firstname, u.lastname, "transaction" as type')
                ->join('users u', 'u.id = t.user_id')
                ->where('t.assigned_to', $assessorId)
                ->where('t.estimated_completion >=', date('Y-m-d'))
                ->where('t.status', 'in_progress')
                ->orderBy('t.estimated_completion', 'ASC')
                ->limit(5)
                ->get()->getResultArray();

            $deadlines = array_merge($appointments, $transactions);

            // Sort by date
            usort($deadlines, function ($a, $b) {
                $dateA = $a['appointment_date'] ?? $a['deadline'];
                $dateB = $b['appointment_date'] ?? $b['deadline'];
                return strtotime($dateA) - strtotime($dateB);
            });

            return array_slice($deadlines, 0, 10);
        } catch (\Exception $e) {
            log_message('error', 'Error getting upcoming deadlines: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get workload summary
     */
    private function getWorkloadSummary($assessorId)
    {
        try {
            return $this->db->table('transactions t')
                ->select('
                    COUNT(*) as total_assigned,
                    SUM(CASE WHEN t.status = "pending" THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN t.status = "in_progress" THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN t.status = "completed" THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN t.estimated_completion < CURDATE() AND t.status != "completed" THEN 1 ELSE 0 END) as overdue_count
                ')
                ->where('assigned_to', $assessorId)
                ->get()->getRowArray();
        } catch (\Exception $e) {
            log_message('error', 'Error getting workload summary: ' . $e->getMessage());
            return [
                'total_assigned' => 0,
                'pending_count' => 0,
                'in_progress_count' => 0,
                'completed_count' => 0,
                'overdue_count' => 0
            ];
        }
    }

    /**
     * Get detailed property owner information
     */
    public function getPropertyOwnerDetails($ownerId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $assessorId = $this->session->get('user_id');

        try {
            // Verify assessor has access to this owner's data
            $hasAccess = $this->db->table('transactions')
                ->where('user_id', $ownerId)
                ->where('assigned_to', $assessorId)
                ->countAllResults() > 0;

            if (!$hasAccess) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ]);
            }

            // Get comprehensive owner data using Owner controller method
            $ownerController = new \App\Controllers\Owner();
            $ownerData = $ownerController->getComprehensiveDashboardData($ownerId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $ownerData
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting property owner details: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get owner details'
            ]);
        }
    }

    /**
     * Get all property owners assigned to assessor
     */
    public function getAssignedPropertyOwners()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $assessorId = $this->session->get('user_id');

        try {
            // Filters & pagination
            $limit = (int) ($this->request->getGet('limit') ?? 12);
            $page = (int) ($this->request->getGet('page') ?? 1);
            $search = trim($this->request->getGet('search') ?? '');
            $status = trim($this->request->getGet('status') ?? '');
            $barangay = trim($this->request->getGet('barangay') ?? '');
            $viewAll = filter_var($this->request->getGet('all') ?? 'false', FILTER_VALIDATE_BOOLEAN);

            $baseQuery = $this->db->table('users u')
                ->select('u.user_id as id, u.firstname, u.lastname, u.email, u.phone, u.status, u.created_at,
                         COUNT(DISTINCT t.id) as total_transactions,
                         SUM(CASE WHEN t.status IN ("pending","in_progress") THEN 1 ELSE 0 END) as active_transactions,
                         COUNT(DISTINCT a.id) as total_appointments,
                         SUM(CASE WHEN a.status = "pending" THEN 1 ELSE 0 END) as pending_appointments,
                         COUNT(DISTINCT p.id) as total_properties,
                         MAX(t.created_at) as last_transaction_date,
                         MAX(a.created_at) as last_appointment_date')
                ->join('transactions t', 't.user_id = u.user_id' . ($viewAll ? '' : ' AND t.assigned_to = ' . $assessorId), 'left')
                ->join('appointments a', 'a.user_id = u.user_id' . ($viewAll ? '' : ' AND a.assigned_to = ' . $assessorId), 'left')
                ->join('properties p', 'p.user_id = u.user_id', 'left')
                ->where('u.role', 'owner');

            if ($search !== '') {
                $baseQuery->groupStart()
                    ->like('u.firstname', $search)
                    ->orLike('u.lastname', $search)
                    ->orLike('u.email', $search)
                    ->groupEnd();
            }
            if ($status !== '') {
                $baseQuery->where('u.status', $status);
            }
            if ($barangay !== '') {
                $baseQuery->where('p.barangay', $barangay);
            }

            $baseQuery->groupBy('u.user_id');

            // Clone for total count
            $countQuery = clone $baseQuery;
            $total = $countQuery->select('COUNT(DISTINCT u.user_id) as total_count')->get()->getRow('total_count');

            // Page data
            $owners = $baseQuery
                ->orderBy('u.lastname', 'ASC')
                ->limit($limit, ($page - 1) * $limit)
                ->get()->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'data' => $owners,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => max(1, (int) ceil(($total ?? 0) / max(1, $limit))),
                    'total_items' => (int) ($total ?? 0),
                    'items_per_page' => $limit,
                    'has_next' => ($page * $limit) < (int) ($total ?? 0),
                    'has_prev' => $page > 1
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting assigned property owners: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get property owners'
            ]);
        }
    }

    /**
     * Create a new property owner (user with role 'owner')
     */
    public function createPropertyOwner()
    {
        if (!$this->request->isAJAX() || !$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $input = [
            'firstname' => trim($this->request->getPost('firstname') ?? ''),
            'lastname' => trim($this->request->getPost('lastname') ?? ''),
            'email' => trim($this->request->getPost('email') ?? ''),
            'phone' => trim($this->request->getPost('phone') ?? ''),
            'status' => $this->request->getPost('status') ?: 'active',
        ];

        if ($input['firstname'] === '' || $input['lastname'] === '' || $input['email'] === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Firstname, lastname, and email are required.']);
        }

        $tempPassword = bin2hex(random_bytes(4)) . '!Aa1';
        $data = array_merge($input, [
            'username' => '',
            'password' => $tempPassword,
            'role' => 'owner',
        ]);

        try {
            $id = $this->userModel->insert($data);
            if (!$id) {
                return $this->response->setJSON(['success' => false, 'message' => implode('; ', $this->userModel->errors() ?? [])]);
            }
            return $this->response->setJSON(['success' => true, 'id' => $id, 'temp_password' => $tempPassword]);
        } catch (\Throwable $e) {
            log_message('error', 'Create owner error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create owner']);
        }
    }

    /**
     * Update an existing property owner
     */
    public function updatePropertyOwner($ownerId)
    {
        if (!$this->request->isAJAX() || !$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $ownerId = (int) $ownerId;
        if ($ownerId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid owner ID']);
        }

        $data = [];
        foreach (['firstname', 'lastname', 'email', 'phone', 'status'] as $field) {
            if (null !== $this->request->getPost($field)) {
                $data[$field] = trim((string) $this->request->getPost($field));
            }
        }

        if (empty($data)) {
            return $this->response->setJSON(['success' => false, 'message' => 'No changes provided']);
        }

        try {
            $ok = $this->userModel->update($ownerId, $data);
            if (!$ok) {
                return $this->response->setJSON(['success' => false, 'message' => implode('; ', $this->userModel->errors() ?? [])]);
            }
            return $this->response->setJSON(['success' => true]);
        } catch (\Throwable $e) {
            log_message('error', 'Update owner error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update owner']);
        }
    }

    /**
     * Delete (archive) a property owner
     */
    public function deletePropertyOwner($ownerId)
    {
        if (!$this->request->isAJAX() || !$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $ownerId = (int) $ownerId;
        if ($ownerId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid owner ID']);
        }

        // Soft delete to avoid cascading deletions
        try {
            $ok = $this->userModel->update($ownerId, ['status' => 'inactive']);
            return $this->response->setJSON(['success' => (bool) $ok]);
        } catch (\Throwable $e) {
            log_message('error', 'Delete owner error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete owner']);
        }
    }

    // Enhanced Transactions method that combines applications and transactions
    public function getTransactions()
    {
        // Check authentication
        $logged_in = $this->session->get('logged_in');
        $role = $this->session->get('role');
        $user_id = $this->session->get('user_id');

        log_message('debug', "getTransactions called - logged_in: $logged_in, role: $role, user_id: $user_id");

        if (!$logged_in || $role !== 'assessor') {
            log_message('error', "Authentication failed - logged_in: $logged_in, role: $role");
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Unauthorized',
                'debug' => [
                    'logged_in' => $logged_in,
                    'role' => $role,
                    'user_id' => $user_id
                ]
            ])->setStatusCode(401);
        }

        try {
            $assessorId = $this->session->get('user_id');
            log_message('debug', "Processing transactions for assessor ID: $assessorId");

            // Get query parameters with new filters
            $limit = (int) ($this->request->getGet('limit') ?? 10);
            $page = (int) ($this->request->getGet('page') ?? 1);
            $search = $this->request->getGet('search') ?? '';
            $status = $this->request->getGet('status') ?? '';
            $priority = $this->request->getGet('priority') ?? '';
            $transactionType = $this->request->getGet('transaction_type') ?? '';
            $assignedTo = $this->request->getGet('assigned_to') ?? '';

            log_message('debug', "Parameters - limit: $limit, page: $page, search: $search, status: $status, priority: $priority, transactionType: $transactionType, assignedTo: $assignedTo");

            // Build combined query for both applications and transactions
            $combinedData = $this->getCombinedTransactions($limit, $page, $search, $status, $priority, $transactionType, $assignedTo, $assessorId);

            if (empty($combinedData['data'])) {
                log_message('info', 'No transactions found, returning empty data');
                return $this->response->setJSON([
                    'success' => true,
                    'transactions' => [],
                    'pagination' => [
                        'current_page' => 1,
                        'total_pages' => 1,
                        'total_items' => 0,
                        'items_per_page' => $limit,
                        'has_next' => false,
                        'has_prev' => false
                    ],
                    'message' => 'No transactions found'
                ]);
            }

            // Pagination info
            $pagination = [
                'current_page' => (int) $page,
                'total_pages' => max(1, ceil($combinedData['total'] / $limit)),
                'total_items' => $combinedData['total'],
                'items_per_page' => (int) $limit,
                'has_next' => ($page * $limit) < $combinedData['total'],
                'has_prev' => $page > 1
            ];

            log_message('debug', "Returning " . count($combinedData['data']) . " transactions");
            log_message('debug', "Pagination: " . json_encode($pagination));

            return $this->response->setJSON([
                'success' => true,
                'transactions' => $combinedData['data'],
                'pagination' => $pagination
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get transactions error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            log_message('error', 'Parameters: ' . json_encode([
                'limit' => $limit ?? 'not set',
                'page' => $page ?? 'not set',
                'search' => $search ?? 'not set',
                'status' => $status ?? 'not set',
                'priority' => $priority ?? 'not set',
                'transactionType' => $transactionType ?? 'not set',
                'assignedTo' => $assignedTo ?? 'not set',
                'assessorId' => $assessorId ?? 'not set'
            ]));

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage(),
                'debug' => [
                    'assessor_id' => $assessorId ?? 'not set',
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'parameters' => [
                        'transactionType' => $transactionType ?? 'not set',
                        'search' => $search ?? 'not set',
                        'status' => $status ?? 'not set',
                        'priority' => $priority ?? 'not set',
                        'assignedTo' => $assignedTo ?? 'not set'
                    ]
                ]
            ])->setStatusCode(500);
        }
    }

    /**
     * Get combined transactions from both applications and transactions tables
     */
    private function getCombinedTransactions($limit, $page, $search, $status, $priority, $transactionType, $assignedTo, $assessorId)
    {
        $offset = ($page - 1) * $limit;
        $results = [];
        $total = 0;

        // Use CodeIgniter Query Builder instead of raw SQL for better compatibility
        if ($transactionType === 'guest') {
            // Only guest applications
            $query = $this->db->table('applications a')
                ->select("a.id, a.transaction_code, a.transaction_type, a.sub_transaction, 
                         a.requestor_name as owner_name, a.email_address as owner_email, 
                         a.contact_number as owner_phone, a.status, a.priority, a.assigned_to,
                         a.created_at, a.processed_at, a.updated_at, 'guest' as source,
                         a.owner_name as property_owner_name, a.tax_declaration_nos, a.title_number,
                         a.unit_no, a.lot_no, a.block_no, a.street, a.location, a.barangay,
                         a.cert_types, a.cert_copies, a.traceback_year, a.names_to_search,
                         a.requestor_address, a.purpose, a.requirements, a.remarks,
                         a.estimated_completion, a.actual_completion,
                         COALESCE(CONCAT(u_assessor.firstname, ' ', u_assessor.lastname), NULL) as assigned_to_name", false)
                ->join('users u_assessor', 'a.assigned_to = u_assessor.user_id', 'left');

            // Apply filters using Query Builder
            if (!empty($search)) {
                $query->groupStart()
                    ->like('a.requestor_name', $search)
                    ->orLike('a.transaction_code', $search)
                    ->orLike('a.transaction_type', $search)
                    ->groupEnd();
            }

            if (!empty($status)) {
                $query->where('a.status', $status);
            }

            if (!empty($priority)) {
                $query->where('a.priority', $priority);
            }

            if (!empty($assignedTo)) {
                if ($assignedTo === 'mine') {
                    $query->where('a.assigned_to', $assessorId);
                } elseif ($assignedTo === 'unassigned') {
                    $query->groupStart()
                        ->where('a.assigned_to IS NULL')
                        ->orWhere('a.assigned_to', 0)
                        ->groupEnd();
                } else {
                    $query->where('a.assigned_to', $assignedTo);
                }
            }

            // Get total count
            $total = $query->countAllResults(false);

            // Get paginated results
            $results = $query->orderBy('a.created_at', 'DESC')
                ->limit($limit, $offset)
                ->get()
                ->getResultArray();

        } elseif ($transactionType === 'logged_in') {
            // Only logged-in user transactions
            $query = $this->db->table('transactions t')
                ->select("t.id, t.transaction_code, t.transaction_type, t.sub_transaction,
                         COALESCE(CONCAT(u.firstname, ' ', u.lastname), t.owner_name, 'Unknown User') as owner_name,
                         COALESCE(u.email, t.email_address) as owner_email, 
                         COALESCE(u.phone, t.contact_number) as owner_phone, 
                         t.status, t.priority, t.assigned_to, t.created_at, t.processed_at, t.updated_at, 'logged_in' as source,
                         t.owner_name as property_owner_name, t.tax_declaration_nos, t.title_number,
                         t.unit_no, t.lot_no, t.block_no, t.street, t.location, t.barangay,
                         t.cert_types, t.cert_copies, t.traceback_year, t.names_to_search,
                         t.requestor_name, t.requestor_address, t.purpose, t.requirements,
                         COALESCE(CONCAT(u_assessor.firstname, ' ', u_assessor.lastname), NULL) as assigned_to_name", false)
                ->join('users u', 't.user_id = u.user_id', 'left')
                ->join('users u_assessor', 't.assigned_to = u_assessor.user_id', 'left');

            // Apply filters
            if (!empty($search)) {
                $query->groupStart()
                    ->like("CONCAT(u.firstname, ' ', u.lastname)", $search)
                    ->orLike('t.transaction_code', $search)
                    ->orLike('t.transaction_type', $search)
                    ->groupEnd();
            }

            if (!empty($status)) {
                $query->where('t.status', $status);
            }

            if (!empty($priority)) {
                $query->where('t.priority', $priority);
            }

            if (!empty($assignedTo)) {
                if ($assignedTo === 'mine') {
                    $query->where('t.assigned_to', $assessorId);
                } elseif ($assignedTo === 'unassigned') {
                    $query->groupStart()
                        ->where('t.assigned_to IS NULL')
                        ->orWhere('t.assigned_to', 0)
                        ->groupEnd();
                } else {
                    $query->where('t.assigned_to', $assignedTo);
                }
            }

            // Get total count
            $total = $query->countAllResults(false);

            // Get paginated results
            $results = $query->orderBy('t.created_at', 'DESC')
                ->limit($limit, $offset)
                ->get()
                ->getResultArray();

        } else {
            // Both types - get them separately and merge
            // Get guest applications
            $guestQuery = $this->db->table('applications a')
                ->select("a.id, a.transaction_code, a.transaction_type, a.sub_transaction, 
                         a.requestor_name as owner_name, a.email_address as owner_email, 
                         a.contact_number as owner_phone, a.status, a.priority, a.assigned_to,
                         a.created_at, a.processed_at, a.updated_at, 'guest' as source,
                         a.owner_name as property_owner_name, a.tax_declaration_nos, a.title_number,
                         a.unit_no, a.lot_no, a.block_no, a.street, a.location, a.barangay,
                         a.cert_types, a.cert_copies, a.traceback_year, a.names_to_search,
                         a.requestor_address, a.purpose, a.requirements, a.remarks,
                         a.estimated_completion, a.actual_completion,
                         COALESCE(CONCAT(u_assessor.firstname, ' ', u_assessor.lastname), NULL) as assigned_to_name", false)
                ->join('users u_assessor', 'a.assigned_to = u_assessor.user_id', 'left');

            // Get user transactions
            $userQuery = $this->db->table('transactions t')
                ->select("t.id, t.transaction_code, t.transaction_type, t.sub_transaction,
                         COALESCE(CONCAT(u.firstname, ' ', u.lastname), t.owner_name, 'Unknown User') as owner_name,
                         COALESCE(u.email, t.email_address) as owner_email, 
                         COALESCE(u.phone, t.contact_number) as owner_phone, 
                         t.status, t.priority, t.assigned_to, t.created_at, t.processed_at, t.updated_at, 'logged_in' as source,
                         t.owner_name as property_owner_name, t.tax_declaration_nos, t.title_number,
                         t.unit_no, t.lot_no, t.block_no, t.street, t.location, t.barangay,
                         t.cert_types, t.cert_copies, t.traceback_year, t.names_to_search,
                         t.requestor_name, t.requestor_address, t.purpose, t.requirements,
                         COALESCE(CONCAT(u_assessor.firstname, ' ', u_assessor.lastname), NULL) as assigned_to_name", false)
                ->join('users u', 't.user_id = u.user_id', 'left')
                ->join('users u_assessor', 't.assigned_to = u_assessor.user_id', 'left');

            // Apply filters to both queries
            $this->applyFiltersToQuery($guestQuery, $search, $status, $priority, $assignedTo, $assessorId, 'a');
            $this->applyFiltersToQuery($userQuery, $search, $status, $priority, $assignedTo, $assessorId, 't');

            // Get all results and merge
            $guestResults = $guestQuery->get()->getResultArray();
            $userResults = $userQuery->get()->getResultArray();
            $allResults = array_merge($guestResults, $userResults);

            // Sort by created_at
            usort($allResults, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });

            // Apply pagination to merged results
            $total = count($allResults);
            $results = array_slice($allResults, $offset, $limit);

            return [
                'data' => $this->formatTransactionResults($results),
                'total' => $total
            ];
        }

        return [
            'data' => $this->formatTransactionResults($results),
            'total' => $total
        ];
    }

    /**
     * Apply filters to a query builder instance
     */
    private function applyFiltersToQuery($query, $search, $status, $priority, $assignedTo, $assessorId, $tableAlias)
    {
        // Apply search filter
        if (!empty($search)) {
            $query->groupStart();
            if ($tableAlias === 'a') {
                $query->like('a.requestor_name', $search)
                    ->orLike('a.transaction_code', $search)
                    ->orLike('a.transaction_type', $search);
            } else {
                $query->like("CONCAT(u.firstname, ' ', u.lastname)", $search)
                    ->orLike('t.transaction_code', $search)
                    ->orLike('t.transaction_type', $search);
            }
            $query->groupEnd();
        }

        // Apply status filter
        if (!empty($status)) {
            $query->where($tableAlias . '.status', $status);
        }

        // Apply priority filter
        if (!empty($priority)) {
            $query->where($tableAlias . '.priority', $priority);
        }

        // Apply assigned_to filter
        if (!empty($assignedTo)) {
            if ($assignedTo === 'mine') {
                $query->where($tableAlias . '.assigned_to', $assessorId);
            } elseif ($assignedTo === 'unassigned') {
                $query->groupStart()
                    ->where($tableAlias . '.assigned_to IS NULL')
                    ->orWhere($tableAlias . '.assigned_to', 0)
                    ->groupEnd();
            } else {
                $query->where($tableAlias . '.assigned_to', $assignedTo);
            }
        }
    }

    /**
     * Format transaction results to a consistent structure
     */
    private function formatTransactionResults($results)
    {
        $formattedData = [];
        foreach ($results as $row) {
            $formattedData[] = [
                'id' => $row['id'],
                'transaction_id' => $row['transaction_code'] ?? 'TXN-' . $row['id'],
                'transaction_code' => $row['transaction_code'] ?? '',
                'owner_name' => $row['owner_name'] ?? 'Unknown',
                'owner_email' => $row['owner_email'] ?? 'N/A',
                'owner_phone' => $row['owner_phone'] ?? 'N/A',
                'transaction_type' => $row['transaction_type'] ?? 'Assessment',
                'sub_transaction' => $row['sub_transaction'] ?? 'N/A',
                'sub_type' => $row['sub_transaction'] ?? 'N/A',
                'status' => $row['status'] ?? 'pending',
                'priority' => $row['priority'] ?? 'normal',
                'assigned_to' => $row['assigned_to'] ?? null,
                'assigned_to_name' => $row['assigned_to_name'] ?? null,
                'source' => $row['source'] ?? 'unknown',
                'created_at' => $row['created_at'] ?? date('Y-m-d H:i:s'),
                'processed_at' => $row['processed_at'] ?? null,
                'updated_at' => $row['updated_at'] ?? date('Y-m-d H:i:s')
            ];
        }
        return $formattedData;
    }

    /**
     * Debug endpoint for testing queries
     */
    public function debugTransactions()
    {
        try {
            // Test the guest applications query directly
            $testQuery = "
                SELECT 
                    a.id,
                    a.transaction_code,
                    a.transaction_type,
                    a.sub_transaction,
                    a.requestor_name as owner_name,
                    a.email_address as owner_email,
                    a.contact_number as owner_phone,
                    a.status,
                    a.priority,
                    a.assigned_to,
                    a.created_at,
                    a.processed_at,
                    a.updated_at,
                    'guest' as source,
                    COALESCE(CONCAT(u_assessor.firstname, ' ', u_assessor.lastname), NULL) as assigned_to_name
                FROM applications a
                LEFT JOIN users u_assessor ON a.assigned_to = u_assessor.user_id
                LIMIT 5
            ";

            $results = $this->db->query($testQuery)->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Debug query executed successfully',
                'query' => $testQuery,
                'results' => $results,
                'count' => count($results)
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debug query failed: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    }

    /**
     * Simple test endpoint
     */
    public function testTransactions()
    {
        try {
            // Check session
            $logged_in = $this->session->get('logged_in');
            $role = $this->session->get('role');
            $user_id = $this->session->get('user_id');

            if (!$logged_in || $role !== 'assessor') {
                return $this->response->setJSON([
                    'error' => 'Authentication failed',
                    'logged_in' => $logged_in,
                    'role' => $role,
                    'user_id' => $user_id
                ]);
            }

            // Test database connectivity
            $db_test = $this->db->query("SELECT 1 as test")->getRowArray();

            // Test if transactions table exists
            $tables = $this->db->listTables();
            $has_transactions = in_array('transactions', $tables);

            // If transactions table exists, try a simple query
            $transaction_count = 0;
            if ($has_transactions) {
                $transaction_count = $this->db->table('transactions')->countAllResults();
            }

            return $this->response->setJSON([
                'success' => true,
                'session' => [
                    'logged_in' => $logged_in,
                    'role' => $role,
                    'user_id' => $user_id
                ],
                'database' => [
                    'connected' => !empty($db_test),
                    'tables' => $tables,
                    'has_transactions_table' => $has_transactions,
                    'transaction_count' => $transaction_count
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => 'Exception: ' . $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    }

    /**
     * Get sample transactions for testing when no real data exists
     */
    private function getSampleTransactions($limit = 10, $page = 1)
    {
        // Sample transaction data using real user data from the users table
        $users = $this->db->query("SELECT user_id, firstname, lastname, email, phone FROM users WHERE role = 'owner' LIMIT 10")->getResultArray();

        if (empty($users)) {
            // Fallback to any users if no owners found
            $users = $this->db->query("SELECT user_id, firstname, lastname, email, phone FROM users LIMIT 10")->getResultArray();
        }

        $sampleData = [];
        $transactionTypes = ['Property Assessment', 'Tax Declaration', 'Transfer of Ownership', 'Property Valuation', 'Building Permit Assessment'];
        $statuses = ['pending', 'processing', 'completed', 'cancelled'];
        $priorities = ['low', 'normal', 'high', 'urgent'];

        // Create sample transactions using real user data
        foreach ($users as $index => $user) {
            $sampleData[] = [
                'id' => $index + 1,
                'transaction_id' => 'TXN-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                'owner_name' => trim($user['firstname'] . ' ' . $user['lastname']),
                'owner_email' => $user['email'],
                'owner_phone' => $user['phone'] ?? 'N/A',
                'transaction_type' => $transactionTypes[array_rand($transactionTypes)],
                'property_address' => $this->generateSampleAddress(),
                'status' => $statuses[array_rand($statuses)],
                'priority' => $priorities[array_rand($priorities)],
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days')),
                'estimated_completion' => date('Y-m-d H:i:s', strtotime('+' . rand(1, 14) . ' days')),
                'remarks' => 'Sample transaction data for testing',
                'amount' => number_format(rand(5000, 50000) + (rand(0, 99) / 100), 2, '.', ''),
                'description' => 'This is a sample transaction created for testing purposes.'
            ];
        }

        // Paginate the sample data
        $total = count($sampleData);
        $offset = ($page - 1) * $limit;
        $pagedData = array_slice($sampleData, $offset, $limit);

        return $this->response->setJSON([
            'success' => true,
            'transactions' => $pagedData,
            'pagination' => [
                'current_page' => (int) $page,
                'total_pages' => max(1, ceil($total / $limit)),
                'total_items' => $total,
                'items_per_page' => (int) $limit,
                'has_next' => ($page * $limit) < $total,
                'has_prev' => $page > 1
            ],
            'message' => 'Sample data - no real transactions found'
        ]);
    }

    /**
     * Generate sample property address
     */
    private function generateSampleAddress()
    {
        $streets = ['Main Street', 'Oak Avenue', 'Pine Road', 'Elm Drive', 'Maple Lane', 'Cedar Way', 'Park Boulevard'];
        $barangays = ['Barangay Central', 'Barangay Norte', 'Barangay Sur', 'Barangay Este', 'Barangay Oeste'];

        $houseNum = rand(100, 9999);
        $street = $streets[array_rand($streets)];
        $barangay = $barangays[array_rand($barangays)];

        return "$houseNum $street, $barangay, Naga City";
    }

    /**
     * Simple test endpoint without authentication
     */
    public function testEndpoint()
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Endpoint is working',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get property address by property ID
     */
    private function getPropertyAddress($propertyId)
    {
        if (!$propertyId) {
            return 'No Property Assigned';
        }

        try {
            // Check if properties table exists
            $tables = $this->db->listTables();
            if (!in_array('properties', $tables)) {
                return 'Property ID: ' . $propertyId;
            }

            $property = $this->db->table('properties')
                ->select('street_address, barangay, city, province')
                ->where('id', $propertyId)
                ->get()
                ->getRowArray();

            if ($property) {
                $address = [];
                if (!empty($property['street_address']))
                    $address[] = $property['street_address'];
                if (!empty($property['barangay']))
                    $address[] = $property['barangay'];
                if (!empty($property['city']))
                    $address[] = $property['city'];
                if (!empty($property['province']))
                    $address[] = $property['province'];

                return !empty($address) ? implode(', ', $address) : 'Property ID: ' . $propertyId;
            }

            return 'Property ID: ' . $propertyId;
        } catch (\Exception $e) {
            return 'Property ID: ' . $propertyId;
        }
    }

    public function updateTransactionStatus()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $transactionId = $this->request->getPost('transaction_id');
            $status = $this->request->getPost('status');
            $priority = $this->request->getPost('priority');
            $remarks = $this->request->getPost('remarks');

            if (!$transactionId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction ID is required'
                ]);
            }

            $updateData = [];
            if (!empty($status))
                $updateData['status'] = $status;
            if (!empty($priority))
                $updateData['priority'] = $priority;
            if (!empty($remarks))
                $updateData['remarks'] = $remarks;
            $updateData['updated_at'] = date('Y-m-d H:i:s');

            if (empty($updateData) || count($updateData) === 1) { // Only updated_at
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No changes to update'
                ]);
            }

            $result = $this->db->table('transactions')
                ->where('id', $transactionId)
                ->where('assigned_to', $this->session->get('user_id')) // Only update own transactions
                ->update($updateData);

            return $this->response->setJSON([
                'success' => $result,
                'message' => $result ? 'Transaction updated successfully' : 'Failed to update transaction'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Update transaction status error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating transaction'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get single transaction details
     */
    public function getTransactionDetails($transactionId)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $assessorId = $this->session->get('user_id');

            $transaction = $this->db->table('transactions t')
                ->select('t.*, u.firstname, u.lastname, u.email as owner_email, u.phone as owner_phone,
                         p.address as property_address, p.lot_number, p.block_number, 
                         tt.name as transaction_type, tt.description as type_description')
                ->join('users u', 'u.id = t.user_id')
                ->join('properties p', 'p.id = t.property_id', 'left')
                ->join('transaction_types tt', 'tt.id = t.transaction_type_id', 'left')
                ->where('t.id', $transactionId)
                ->where('t.assigned_to', $assessorId) // Only show own transactions
                ->get()->getRowArray();

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ])->setStatusCode(404);
            }

            // Format transaction data
            $formattedTransaction = [
                'id' => $transaction['id'],
                'transaction_id' => $transaction['transaction_code'],
                'owner_name' => $transaction['firstname'] . ' ' . $transaction['lastname'],
                'owner_email' => $transaction['owner_email'],
                'owner_phone' => $transaction['owner_phone'],
                'transaction_type' => $transaction['transaction_type'] ?? 'N/A',
                'type_description' => $transaction['type_description'] ?? '',
                'property_address' => $transaction['property_address'] ?? 'N/A',
                'lot_number' => $transaction['lot_number'] ?? '',
                'block_number' => $transaction['block_number'] ?? '',
                'status' => $transaction['status'],
                'priority' => $transaction['priority'],
                'created_at' => $transaction['created_at'],
                'updated_at' => $transaction['updated_at'],
                'estimated_completion' => $transaction['estimated_completion'],
                'remarks' => $transaction['remarks'] ?? ''
            ];

            return $this->response->setJSON([
                'success' => true,
                'transaction' => $formattedTransaction
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get transaction details error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load transaction details'
            ])->setStatusCode(500);
        }
    }

    // Appointments (paginated + filters)
    public function getAppointments()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $assessorId = (int) $this->session->get('user_id');
        $limit = (int) ($this->request->getGet('limit') ?? 10);
        $page = (int) ($this->request->getGet('page') ?? 1);
        $search = trim($this->request->getGet('search') ?? '');
        $status = trim($this->request->getGet('status') ?? '');
        $type = trim($this->request->getGet('type') ?? '');
        $priority = trim($this->request->getGet('priority') ?? '');
        $dateFrom = trim($this->request->getGet('date_from') ?? '');
        $dateTo = trim($this->request->getGet('date_to') ?? '');

        try {
            $base = $this->db->table('appointments a')
                ->select('a.*, u.firstname, u.lastname, u.email, u.phone, p.full_address')
                ->join('users u', 'u.user_id = a.user_id', 'left')
                ->join('properties p', 'p.id = a.property_id', 'left')
                ->where('a.assigned_to', $assessorId);

            if ($search !== '') {
                $base->groupStart()
                    ->like('a.title', $search)
                    ->orLike("CONCAT(u.firstname, ' ', u.lastname)", $search)
                    ->orLike('p.full_address', $search)
                    ->groupEnd();
            }
            if ($status !== '') {
                $base->where('a.status', $status);
            }
            if ($type !== '') {
                $base->where('a.appointment_type', $type);
            }
            if ($priority !== '') {
                $base->where('a.priority', $priority);
            }
            if ($dateFrom !== '') {
                $base->where('a.appointment_date >=', $dateFrom);
            }
            if ($dateTo !== '') {
                $base->where('a.appointment_date <=', $dateTo);
            }

            // Count total
            $countQuery = clone $base;
            $total = (int) ($countQuery->select('COUNT(*) as total_count')->get()->getRow('total_count') ?? 0);

            // Page
            $rows = $base->orderBy('a.appointment_date', 'ASC')
                ->orderBy('a.appointment_time', 'ASC')
                ->limit($limit, ($page - 1) * $limit)
                ->get()->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'appointments' => array_map(function ($row) {
                    return [
                        'id' => $row['id'],
                        'title' => $row['title'],
                        'appointment_type' => $row['appointment_type'],
                        'appointment_date' => $row['appointment_date'],
                        'appointment_time' => $row['appointment_time'],
                        'duration_minutes' => $row['duration_minutes'],
                        'status' => $row['status'],
                        'priority' => $row['priority'],
                        'location' => $row['location'] ?? '',
                        'owner_name' => trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? '')),
                        'owner_email' => $row['email'] ?? '',
                        'owner_phone' => $row['phone'] ?? '',
                        'full_address' => $row['full_address'] ?? '',
                        'notes' => $row['notes'] ?? ''
                    ];
                }, $rows),
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => max(1, (int) ceil($total / max(1, $limit))),
                    'total_items' => $total,
                    'items_per_page' => $limit,
                    'has_next' => ($page * $limit) < $total,
                    'has_prev' => $page > 1
                ]
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'getAppointments error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to load appointments'])->setStatusCode(500);
        }
    }

    public function updateAppointmentStatus()
    {
        $id = $this->request->getPost('appointment_id');
        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');
        $result = $this->appointmentModel->updateAppointmentStatus($id, $status, $notes);
        return $this->response->setJSON(['success' => $result]);
    }

    // Documents
    public function getDocumentsToVerify()
    {
        $documents = $this->documentModel->getDocumentsByStatus('pending');
        return $this->response->setJSON(['success' => true, 'data' => $documents]);
    }

    public function verifyDocument()
    {
        $id = $this->request->getPost('document_id');
        $verifiedBy = $this->session->get('user_id');
        $notes = $this->request->getPost('notes');
        $result = $this->documentModel->verifyDocument($id, $verifiedBy, $notes);
        return $this->response->setJSON(['success' => $result]);
    }

    public function rejectDocument()
    {
        $id = $this->request->getPost('document_id');
        $verifiedBy = $this->session->get('user_id');
        $reason = $this->request->getPost('reason');
        $result = $this->documentModel->rejectDocument($id, $verifiedBy, $reason);
        return $this->response->setJSON(['success' => $result]);
    }

    // Assessments
    public function getAssessments()
    {
        $assessorId = $this->session->get('user_id');
        $assessments = $this->assessmentModel->getAssessorAssessments($assessorId);
        return $this->response->setJSON(['success' => true, 'data' => $assessments]);
    }

    public function createAssessment()
    {
        $transactionId = $this->request->getPost('transaction_id');
        $assessorId = $this->session->get('user_id');
        $assessmentData = $this->request->getPost();
        $assessmentId = $this->assessmentModel->createFromTransaction($transactionId, $assessorId, $assessmentData);
        return $this->response->setJSON(['success' => (bool) $assessmentId]);
    }

    public function updateAssessmentStatus()
    {
        $id = $this->request->getPost('assessment_id');
        $status = $this->request->getPost('status');
        $approvedBy = $this->session->get('user_id');
        $result = $this->assessmentModel->updateAssessmentStatus($id, $status, $approvedBy);
        return $this->response->setJSON(['success' => $result]);
    }

    // Notifications
    public function getNotifications()
    {
        $assessorId = $this->session->get('user_id');
        $notifications = $this->notificationModel->getUserNotifications($assessorId, false, 50);
        return $this->response->setJSON(['success' => true, 'data' => $notifications]);
    }

    // Profile/Settings
    public function getProfile()
    {
        $assessorId = $this->session->get('user_id');
        $user = $this->userModel->getUser($assessorId);
        return $this->response->setJSON(['success' => (bool) $user, 'data' => $user]);
    }

    public function updateProfile()
    {
        $assessorId = $this->session->get('user_id');
        $data = [
            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone')
        ];
        if ($file = $this->request->getFile('profile_picture')) {
            if ($file->isValid()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $newName);
                $data['profile_picture'] = 'uploads/' . $newName;
            }
        }
        $result = $this->userModel->update($assessorId, $data);
        return $this->response->setJSON(['success' => $result]);
    }

    public function getSettings()
    {
        $assessorId = $this->session->get('user_id');
        $user = $this->userModel->getUser($assessorId);
        $settings = [
            'language' => $user['language'] ?? 'en',
            'notifications' => $user['notifications'] ?? '{}'
        ];
        return $this->response->setJSON(['success' => true, 'data' => $settings]);
    }

    public function updateSettings()
    {
        $assessorId = $this->session->get('user_id');
        $data = [
            'language' => $this->request->getPost('language'),
            'notifications' => json_encode($this->request->getPost('notifications'))
        ];
        $result = $this->userModel->update($assessorId, $data);
        return $this->response->setJSON(['success' => $result]);
    }

    /**
     * Tax Mapping System
     * Interactive mapping interface for property boundaries and assessments
     */
    public function taxMapping()
    {
        // Check if user is logged in and has assessor role
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tax Mapping System - City Assessor',
            'user' => [
                'id' => $this->session->get('user_id'),
                'firstname' => $this->session->get('firstname'),
                'lastname' => $this->session->get('lastname'),
                'role' => $this->session->get('role'),
                'position' => 'City Assessor'
            ]
        ];

        return view('public/tax-mapping', $data);
    }

    /**
     * Enhanced Tax Mapping System
     * Advanced mapping interface with spatial analysis and property management
     */
    public function enhancedTaxMapping()
    {
        // Check if user is logged in and has assessor role
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Enhanced Tax Mapping System - City Assessor',
            'user' => [
                'id' => $this->session->get('user_id'),
                'firstname' => $this->session->get('firstname'),
                'lastname' => $this->session->get('lastname'),
                'role' => $this->session->get('role'),
                'position' => $this->session->get('position') ?? 'City Assessor'
            ]
        ];

        return view('public/tax-mapping', $data);
    }

    /**
     * API endpoint to get dashboard statistics
     */
    public function getDashboardData()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $assessorId = $this->session->get('user_id');

            $data = [
                'stats' => $this->getDashboardStats($assessorId),
                'propertyOwners' => $this->getPropertyOwnersOverview($assessorId),
                'documentsPendingReview' => $this->getDocumentsPendingReview($assessorId),
                'upcomingDeadlines' => $this->getUpcomingDeadlines($assessorId),
                'workloadSummary' => $this->getWorkloadSummary($assessorId),
                'recentAssessments' => $this->assessmentModel->getRecentAssessments($assessorId, 5)
            ];

            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            log_message('error', 'Dashboard data error: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Failed to load dashboard data'])->setStatusCode(500);
        }
    }

    /**
     * API endpoint to get metrics only
     */
    public function getMetrics()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $assessorId = $this->session->get('user_id');
            $stats = $this->getDashboardStats($assessorId);

            // Calculate additional metrics
            $metrics = [
                'pending_assessments' => $stats['assessments']['pending'] ?? 0,
                'completed_today' => $stats['assessments']['completed_today'] ?? 0,
                'document_reviews' => $stats['documents']['pending_review'] ?? 0,
                'total_assessments' => $stats['assessments']['total'] ?? 0,
                'avg_processing_time' => '2d:15h', // This would be calculated from actual data
                'performance_change' => [
                    'pending' => '+5.3%',
                    'completed' => '+12.1%',
                    'documents' => '+2.8%',
                    'processing_time' => '-8.5%'
                ]
            ];

            return $this->response->setJSON($metrics);
        } catch (\Exception $e) {
            log_message('error', 'Metrics data error: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Failed to load metrics'])->setStatusCode(500);
        }
    }

    /**
     * API endpoint to get recent activity
     */
    public function getRecentActivity()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $assessorId = $this->session->get('user_id');

            $data = [
                'recent_transactions' => $this->transactionModel->getAssignedTransactions($assessorId, null, 5),
                'recent_appointments' => $this->appointmentModel->getAssignedAppointments($assessorId, null, 5),
                'recent_assessments' => $this->assessmentModel->getRecentAssessments($assessorId, 5)
            ];

            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            log_message('error', 'Recent activity error: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Failed to load recent activity'])->setStatusCode(500);
        }
    }

    /**
     * Download transaction as PDF
     */
    public function downloadTransaction($id = null)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return redirect()->to('/auth/login');
        }

        if (!$id) {
            return redirect()->to('/assessor')->with('error', 'Transaction ID is required');
        }

        $assessorId = $this->session->get('user_id');

        try {
            // Get transaction details
            $transaction = $this->transactionModel
                ->select('transactions.*, 
                         CONCAT(owners.firstname, " ", owners.lastname) as owner_name,
                         owners.email as owner_email,
                         owners.phone as owner_phone,
                         owners.address as owner_address,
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
                ->join('users as owners', 'owners.user_id = transactions.user_id', 'left')
                ->join('users as assessors', 'assessors.user_id = transactions.assigned_to', 'left')
                ->join('properties', 'properties.id = transactions.property_id', 'left')
                ->where('transactions.id', $id)
                ->where('transactions.assigned_to', $assessorId)
                ->first();

            if (!$transaction) {
                return redirect()->to('/assessor')->with('error', 'Transaction not found or not assigned to you');
            }

            // Get related documents
            $documents = $this->documentModel
                ->where('transaction_id', $id)
                ->findAll();

            // Get transaction history (if available)
            $history = [];
            try {
                $history = $this->db->table('transaction_history')
                    ->select('transaction_history.*, CONCAT(users.firstname, " ", users.lastname) as user_name')
                    ->join('users', 'users.user_id = transaction_history.user_id', 'left')
                    ->where('transaction_id', $id)
                    ->orderBy('transaction_history.created_at', 'DESC')
                    ->get()
                    ->getResultArray();
            } catch (\Exception $e) {
                log_message('info', 'Transaction history not available: ' . $e->getMessage());
            }

            $data = [
                'transaction' => $transaction,
                'documents' => $documents,
                'history' => $history,
                'assessor' => $this->userModel->getUser($assessorId)
            ];

            // Return PDF view
            return view('pdf/transaction_report', $data);
        } catch (\Exception $e) {
            log_message('error', 'Error downloading transaction: ' . $e->getMessage());
            return redirect()->to('/assessor')->with('error', 'Failed to generate transaction report');
        }
    }
}
