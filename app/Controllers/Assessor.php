<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\TransactionModel;
use App\Models\AppointmentModel;
use App\Models\AssessmentModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Services\NotificationService;
use App\Models\PropertyModel;
use App\Models\PropertyImagesModel;

class Assessor extends BaseController
{
    protected $userModel;
    protected $transactionModel;
    protected $appointmentModel;
    protected $assessmentModel;
    protected $documentModel;
    protected $notificationModel;
    protected $notificationService;
    protected $propertyModel;
    protected $propertyImagesModel;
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
        $this->notificationService = new NotificationService();
        $this->propertyModel = new PropertyModel();
        $this->propertyImagesModel = new PropertyImagesModel();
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
        $user = $this->userModel->getSafeUserData($assessorId);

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
            // Transactions + Applications (system-wide) by status
            // Gather transactions grouped by status
            $transactionRows = $this->db->table('transactions')
                ->select('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()->getResultArray();

            // Gather guest applications grouped by status
            $applicationRows = $this->db->table('applications')
                ->select('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()->getResultArray();

            // Merge into a single transactions stats block
            $transactions = [
                'total' => 0,
                'active' => 0,
                'by_status' => []
            ];

            $accumulate = function (array $rows) use (&$transactions) {
                foreach ($rows as $row) {
                    $status = (string) ($row['status'] ?? '');
                    $count = (int) ($row['count'] ?? 0);
                    if ($status === '') {
                        continue;
                    }
                    $transactions['by_status'][$status] = ($transactions['by_status'][$status] ?? 0) + $count;
                    $transactions['total'] += $count;
                }
            };

            $accumulate($transactionRows);
            $accumulate($applicationRows);

            // Finalize active deterministically across merged statuses
            if (array_key_exists('active', $transactions['by_status'])) {
                $transactions['active'] = (int) $transactions['by_status']['active'];
            } else {
                $inflight = 0;
                foreach (['pending', 'in_progress', 'processing'] as $s) {
                    $inflight += (int) ($transactions['by_status'][$s] ?? 0);
                }
                $transactions['active'] = $inflight;
            }

            // Assessments rolled up for this assessor (via assigned transactions)
            $assessmentRows = $this->db->table('assessments a')
                ->join('transactions t', 't.id = a.transaction_id', 'left')
                ->where('t.assigned_to', $assessorId)
                ->select('a.status, COUNT(*) as count, DATE(a.created_at) as date')
                ->groupBy('a.status, DATE(a.created_at)')
                ->get()->getResultArray();

            $assessments = [
                'total' => 0,
                'pending' => 0,
                'completed_today' => 0,
                'by_status' => []
            ];
            $pendingAssessmentStatuses = ['draft', 'pending_approval'];
            foreach ($assessmentRows as $row) {
                $status = (string) ($row['status'] ?? '');
                $count = (int) ($row['count'] ?? 0);
                $date = (string) ($row['date'] ?? '');
                $assessments['by_status'][$status] = ($assessments['by_status'][$status] ?? 0) + $count;
                $assessments['total'] += $count;
                if (in_array($status, $pendingAssessmentStatuses, true)) {
                    $assessments['pending'] += $count;
                }
                if ($status === 'completed' && $date === date('Y-m-d')) {
                    $assessments['completed_today'] += $count;
                }
            }

            // Appointments for this assessor
            $appointmentRows = $this->db->table('appointments')
                ->groupStart()
                ->where('assigned_to', $assessorId)
                ->orWhere('assigned_to', null)
                ->orWhere('assigned_to', 'any')
                ->groupEnd()
                ->select('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()->getResultArray();

            $appointments = [
                'total' => 0,
                'pending' => 0,
                'by_status' => []
            ];
            foreach ($appointmentRows as $row) {
                $status = (string) ($row['status'] ?? '');
                $count = (int) ($row['count'] ?? 0);
                $appointments['by_status'][$status] = $count;
                $appointments['total'] += $count;
                if ($status === 'pending') {
                    $appointments['pending'] += $count;
                }
            }

            // Documents pending review for this assessor
            $documents = [
                'pending_review' => $this->db->table('documents d')
                    ->join('properties p', 'p.id = d.property_id', 'left')
                    ->where('d.verification_status', 'pending')
                    ->countAllResults()
            ];

            // Properties needing assessment = properties with NO assessment records
            $totalProperties = (int) $this->db->table('properties')->countAllResults();
            $assessedPropertyCount = (int) ($this->db->table('assessments')
                ->select('COUNT(DISTINCT property_id) as cnt')
                ->get()->getRow('cnt') ?? 0);
            $propertiesNeedingAssessment = max(0, $totalProperties - $assessedPropertyCount);

            // System-wide pending assessments (robust to different status labels)
            $pendingStatuses = ['pending', 'pending_approval', 'draft', 'for_approval'];
            $pendingAssessmentsCount = (int) $this->db->table('assessments')
                ->whereIn('status', $pendingStatuses)
                ->countAllResults();

            // Totals (system-wide)
            // Only count owners for dashboard "Total Users"
            $users = ['total' => (int) $this->db->table('users')->where('role', 'owner')->countAllResults()];
            $properties = ['total' => (int) $this->db->table('properties')->countAllResults()];

            $result = [
                'transactions' => $transactions,
                'assessments' => $assessments,
                'appointments' => $appointments,
                'documents' => $documents,
                'users' => $users,
                'properties' => $properties,
                // Expose properties needing assessment for KPI tiles
                'properties_needing_assessment' => $propertiesNeedingAssessment,
                // Expose system-wide pending assessments for KPI tiles
                'pending_assessments' => $pendingAssessmentsCount,
            ];

            // Debug logging
            log_message('info', 'Dashboard stats calculated: ' . json_encode($result));

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Dashboard stats error: ' . $e->getMessage());
            return [
                'transactions' => ['total' => 0, 'active' => 0, 'by_status' => []],
                'assessments' => ['total' => 0, 'pending' => 0, 'completed_today' => 0, 'by_status' => []],
                'appointments' => ['total' => 0, 'pending' => 0, 'by_status' => []],
                'documents' => ['pending_review' => 0],
                'users' => ['total' => 0],
                'properties' => ['total' => 0],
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

            $rows = $ownersQuery->get()->getResultArray();
            // Normalize numeric types to integers
            foreach ($rows as &$r) {
                $r['id'] = isset($r['id']) ? (int) $r['id'] : null;
                $r['total_transactions'] = isset($r['total_transactions']) ? (int) $r['total_transactions'] : 0;
                $r['total_appointments'] = isset($r['total_appointments']) ? (int) $r['total_appointments'] : 0;
                $r['total_properties'] = isset($r['total_properties']) ? (int) $r['total_properties'] : 0;
            }
            unset($r);
            return $rows;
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
                ->select('d.*, u.firstname, u.lastname, p.property_code')
                ->join('users u', 'u.user_id = d.user_id')
                ->join('properties p', 'p.id = d.property_id', 'left')
                ->where('d.verification_status', 'pending')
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
                ->join('users u', 'u.user_id = a.user_id')
                ->where('a.assigned_to', $assessorId)
                ->where('a.appointment_date >=', date('Y-m-d'))
                ->where('a.status', 'confirmed')
                ->orderBy('a.appointment_date', 'ASC')
                ->limit(5)
                ->get()->getResultArray();

            // Transaction deadlines
            $transactions = $this->db->table('transactions t')
                ->select('t.id, t.estimated_completion as deadline, t.transaction_code as title, u.firstname, u.lastname, "transaction" as type')
                ->join('users u', 'u.user_id = t.user_id')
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
            $row = $this->db->table('transactions t')
                ->select('
                    COUNT(*) as total_assigned,
                    SUM(CASE WHEN t.status = "pending" THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN t.status = "in_progress" THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN t.status = "completed" THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN t.estimated_completion < CURDATE() AND t.status != "completed" THEN 1 ELSE 0 END) as overdue_count
                ')
                ->where('assigned_to', $assessorId)
                ->get()->getRowArray();

            // Cast to ints for consistency
            return [
                'total_assigned' => (int) ($row['total_assigned'] ?? 0),
                'pending_count' => (int) ($row['pending_count'] ?? 0),
                'in_progress_count' => (int) ($row['in_progress_count'] ?? 0),
                'completed_count' => (int) ($row['completed_count'] ?? 0),
                'overdue_count' => (int) ($row['overdue_count'] ?? 0),
            ];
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
            // Check if the owner exists and is a property owner
            $owner = $this->userModel->getSafeUserData($ownerId);
            if (!$owner || $owner['role'] !== 'owner') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property owner not found'
                ]);
            }

            // Check if assessor has access to this owner (either through transactions or appointments)
            $transactionCount = $this->db->table('transactions')
                ->where('user_id', $ownerId)
                ->where('assigned_to', $assessorId)
                ->countAllResults();

            $appointmentCount = $this->db->table('appointments')
                ->where('user_id', $ownerId)
                ->where('assigned_to', $assessorId)
                ->countAllResults();

            $hasAccess = $transactionCount > 0 || $appointmentCount > 0;

            log_message('info', "Access check for assessor $assessorId, owner $ownerId: transactions=$transactionCount, appointments=$appointmentCount, hasAccess=" . ($hasAccess ? 'true' : 'false'));

            if (!$hasAccess) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Access denied - no assigned transactions ($transactionCount) or appointments ($appointmentCount)"
                ]);
            }

            // Get comprehensive owner data using Owner controller method
            try {
                $ownerController = new \App\Controllers\Owner();
                $ownerData = $ownerController->getComprehensiveDashboardData($ownerId);

                if (!$ownerData) {
                    log_message('error', 'Owner controller returned null for user ID: ' . $ownerId);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Failed to load owner data - controller returned null'
                    ]);
                }
            } catch (\Exception $e) {
                log_message('error', 'Owner controller exception: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load owner data - controller error: ' . $e->getMessage()
                ]);
            }

            // Ensure user data includes all fields needed by frontend
            if (isset($ownerData['user'])) {
                $ownerData['user'] = $this->userModel->getSafeUserData($ownerId);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $ownerData
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting property owner details: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get owner details: ' . $e->getMessage()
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

            $baseQuery->groupBy('u.user_id')
                ->having('total_transactions > 0 OR total_appointments > 0');

            // Clone for total count
            $countQuery = clone $baseQuery;
            $total = $countQuery->select('COUNT(DISTINCT u.user_id) as total_count')->get()->getRow('total_count');

            // Page data
            $owners = $baseQuery
                ->orderBy('u.lastname', 'ASC')
                ->limit($limit, ($page - 1) * $limit)
                ->get()->getResultArray();

            // Normalize numeric types to integers
            foreach ($owners as &$owner) {
                $owner['id'] = isset($owner['id']) ? (int) $owner['id'] : null;
                $owner['total_transactions'] = isset($owner['total_transactions']) ? (int) $owner['total_transactions'] : 0;
                $owner['active_transactions'] = isset($owner['active_transactions']) ? (int) $owner['active_transactions'] : 0;
                $owner['total_appointments'] = isset($owner['total_appointments']) ? (int) $owner['total_appointments'] : 0;
                $owner['pending_appointments'] = isset($owner['pending_appointments']) ? (int) $owner['pending_appointments'] : 0;
                $owner['total_properties'] = isset($owner['total_properties']) ? (int) $owner['total_properties'] : 0;
            }
            unset($owner);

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
     * Get Property Owners Dashboard Statistics
     */
    public function getPropertyOwnersDashboard()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $assessorId = $this->session->get('user_id');

        try {
            // Get total property owners count
            $totalOwnersQuery = $this->db->table('users u')
                ->select('COUNT(DISTINCT u.user_id) as total_owners')
                ->where('u.role', 'owner')
                ->where('u.status', 'active');

            $totalOwners = $totalOwnersQuery->get()->getRow('total_owners') ?? 0;

            // Get owners with properties count
            $ownersWithPropertiesQuery = $this->db->table('users u')
                ->select('COUNT(DISTINCT u.user_id) as owners_with_properties')
                ->join('properties p', 'p.user_id = u.user_id', 'inner')
                ->where('u.role', 'owner')
                ->where('u.status', 'active');

            $ownersWithProperties = $ownersWithPropertiesQuery->get()->getRow('owners_with_properties') ?? 0;

            // Get total transactions count (only from transactions table since applications has no user_id)
            $totalTransactionsQuery = $this->db->table('transactions t')
                ->select('COUNT(DISTINCT t.id) as total_transactions')
                ->join('users u', 'u.user_id = t.user_id', 'inner')
                ->where('u.role', 'owner');

            $totalTransactions = $totalTransactionsQuery->get()->getRow('total_transactions') ?? 0;

            // Get pending transactions count (only from transactions table since applications has no user_id)
            $pendingTransactionsQuery = $this->db->table('transactions t')
                ->select('COUNT(DISTINCT t.id) as pending_transactions')
                ->join('users u', 'u.user_id = t.user_id', 'inner')
                ->where('u.role', 'owner')
                ->where('t.status', 'pending');

            $pendingTransactions = $pendingTransactionsQuery->get()->getRow('pending_transactions') ?? 0;

            // Get total appointments count
            $totalAppointmentsQuery = $this->db->table('appointments a')
                ->select('COUNT(DISTINCT a.id) as total_appointments')
                ->join('users u', 'u.user_id = a.user_id', 'inner')
                ->where('u.role', 'owner');

            $totalAppointments = $totalAppointmentsQuery->get()->getRow('total_appointments') ?? 0;

            // Get pending appointments count
            $pendingAppointmentsQuery = $this->db->table('appointments a')
                ->select('COUNT(DISTINCT a.id) as pending_appointments')
                ->join('users u', 'u.user_id = a.user_id', 'inner')
                ->where('u.role', 'owner')
                ->where('a.status', 'pending');

            $pendingAppointments = $pendingAppointmentsQuery->get()->getRow('pending_appointments') ?? 0;

            // Get total properties count
            $totalPropertiesQuery = $this->db->table('properties p')
                ->select('COUNT(DISTINCT p.id) as total_properties')
                ->join('users u', 'u.user_id = p.user_id', 'inner')
                ->where('u.role', 'owner');

            $totalProperties = $totalPropertiesQuery->get()->getRow('total_properties') ?? 0;

            // Get recent activity stats (last 30 days)
            $recentStatsQuery = $this->db->table('users u')
                ->select('
                    COUNT(DISTINCT CASE WHEN t.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN t.id END) as recent_transactions,
                    COUNT(DISTINCT CASE WHEN a.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN a.id END) as recent_appointments,
                    COUNT(DISTINCT CASE WHEN p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN p.id END) as recent_properties,
                    COUNT(DISTINCT CASE WHEN u.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN u.user_id END) as new_owners
                ')
                ->join('transactions t', 't.user_id = u.user_id', 'left')
                ->join('appointments a', 'a.user_id = u.user_id', 'left')
                ->join('properties p', 'p.user_id = u.user_id', 'left')
                ->where('u.role', 'owner');

            $recentStats = $recentStatsQuery->get()->getRowArray();

            // Get transaction status breakdown
            $transactionStatusQuery = $this->db->table('transactions t')
                ->select('t.status, COUNT(*) as count')
                ->join('users u', 'u.user_id = t.user_id', 'inner')
                ->where('u.role', 'owner')
                ->groupBy('t.status');

            $transactionStatusBreakdown = $transactionStatusQuery->get()->getResultArray();

            // Get appointment status breakdown
            $appointmentStatusQuery = $this->db->table('appointments a')
                ->select('a.status, COUNT(*) as count')
                ->join('users u', 'u.user_id = a.user_id', 'inner')
                ->where('u.role', 'owner')
                ->groupBy('a.status');

            $appointmentStatusBreakdown = $appointmentStatusQuery->get()->getResultArray();

            // Removed barangays section as requested

            return $this->response->setJSON([
                'success' => true,
                'dashboard' => [
                    'summary' => [
                        'total_owners' => (int) $totalOwners,
                        'owners_with_properties' => (int) $ownersWithProperties,
                        'total_properties' => (int) $totalProperties,
                        'total_transactions' => (int) $totalTransactions,
                        'pending_transactions' => (int) $pendingTransactions,
                        'total_appointments' => (int) $totalAppointments,
                        'pending_appointments' => (int) $pendingAppointments
                    ],
                    'recent_activity' => [
                        'new_owners_30_days' => (int) ($recentStats['new_owners'] ?? 0),
                        'recent_transactions_30_days' => (int) ($recentStats['recent_transactions'] ?? 0),
                        'recent_appointments_30_days' => (int) ($recentStats['recent_appointments'] ?? 0),
                        'recent_properties_30_days' => (int) ($recentStats['recent_properties'] ?? 0)
                    ],
                    'breakdowns' => [
                        'transaction_status' => $transactionStatusBreakdown,
                        'appointment_status' => $appointmentStatusBreakdown
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting property owners dashboard: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get dashboard data'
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
            // Temporarily disable validation for updates to prevent email uniqueness conflicts
            $this->userModel->skipValidation(true);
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

    /**
     * Test endpoint to check property owners data
     */
    public function testPropertyOwners()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            // Simple query to get all owners
            $owners = $this->db->table('users')
                ->select('user_id, firstname, lastname, email, phone, status')
                ->where('role', 'owner')
                ->limit(10)
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Test endpoint working',
                'count' => count($owners),
                'data' => $owners
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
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
                'pagination' => $pagination,
                'stats' => $combinedData['stats'] ?? null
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
        $stats = ['total' => 0, 'pending' => 0, 'in_progress' => 0, 'processing' => 0, 'completed' => 0];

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

            // Compute status counts
            $countQ = $this->db->table('applications a')
                ->select('a.status, COUNT(*) as cnt', false)
                ->join('users u_assessor', 'a.assigned_to = u_assessor.user_id', 'left');
            $this->applyFiltersToQuery($countQ, $search, $status, $priority, $assignedTo, $assessorId, 'a');
            $rowsCount = $countQ->groupBy('a.status')->get()->getResultArray();
            foreach ($rowsCount as $rc) {
                $key = strtolower($rc['status'] ?? '');
                if ($key !== '')
                    $stats[$key] = (int) $rc['cnt'];
            }
            $stats['total'] = (int) $total;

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

            // Compute status counts
            $countQ = $this->db->table('transactions t')
                ->select('t.status, COUNT(*) as cnt', false)
                ->join('users u', 't.user_id = u.user_id', 'left')
                ->join('users u_assessor', 't.assigned_to = u_assessor.user_id', 'left');
            $this->applyFiltersToQuery($countQ, $search, $status, $priority, $assignedTo, $assessorId, 't');
            $rowsCount = $countQ->groupBy('t.status')->get()->getResultArray();
            foreach ($rowsCount as $rc) {
                $key = strtolower($rc['status'] ?? '');
                if ($key !== '')
                    $stats[$key] = (int) $rc['cnt'];
            }
            $stats['total'] = (int) $total;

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

            // Compute stats from full set (for accurate dashboard totals across all pages)
            $stats['total'] = (int) $total;
            foreach ($allResults as $r) {
                $k = strtolower($r['status'] ?? '');
                if ($k !== '') {
                    $stats[$k] = ($stats[$k] ?? 0) + 1;
                }
            }

            return [
                'data' => $this->formatTransactionResults($results),
                'total' => $total,
                'stats' => $stats,
            ];
        }

        return [
            'data' => $this->formatTransactionResults($results),
            'total' => $total,
            'stats' => $stats
        ];
    }

    /**
     * Export transactions as CSV based on current filters
     */
    public function exportTransactions()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        $assessorId = $this->session->get('user_id');
        $search = $this->request->getGet('search') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $priority = $this->request->getGet('priority') ?? '';
        $transactionType = $this->request->getGet('transaction_type') ?? '';
        $assignedTo = $this->request->getGet('assigned_to') ?? '';

        // Get ALL matching rows by using a high limit
        $combined = $this->getCombinedTransactions(100000, 1, $search, $status, $priority, $transactionType, $assignedTo, $assessorId);
        $rows = $combined['data'] ?? [];

        $filename = 'active-transactions-' . date('Ymd_His') . '.csv';
        $this->response->setHeader('Content-Type', 'text/csv');
        $this->response->setHeader('Content-Disposition', 'attachment; filename=' . $filename);

        $out = fopen('php://temp', 'w+');
        // Header
        fputcsv($out, ['Transaction ID', 'Owner Name', 'Type', 'Sub Type', 'Status', 'Priority', 'Assigned To', 'Source', 'Created At']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['transaction_code'] ?: $r['transaction_id'] ?: $r['id'],
                $r['owner_name'] ?? '',
                $r['transaction_type'] ?? '',
                $r['sub_transaction'] ?? $r['sub_type'] ?? '',
                $r['status'] ?? '',
                $r['priority'] ?? '',
                $r['assigned_to_name'] ?? '',
                $r['source'] ?? '',
                $r['created_at'] ?? ''
            ]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);
        return $this->response->setBody($csv);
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

            // Get transaction details before update
            $transaction = $this->db->table('transactions')
                ->where('id', $transactionId)
                ->where('assigned_to', $this->session->get('user_id'))
                ->get()
                ->getRowArray();

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found or not assigned to you'
                ]);
            }

            $result = $this->db->table('transactions')
                ->where('id', $transactionId)
                ->where('assigned_to', $this->session->get('user_id')) // Only update own transactions
                ->update($updateData);

            // Send notification to property owner if status changed
            if ($result && isset($updateData['status']) && $updateData['status'] !== $transaction['status']) {
                $this->notificationService->transactionStatusUpdated(
                    $transaction['user_id'],
                    $transaction['transaction_code'] ?? "TXN-{$transactionId}",
                    $updateData['status'],
                    $transactionId
                );
            }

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

            // Query the transactions table directly (based on the database structure shown)
            $transaction = $this->db->table('transactions t')
                ->select('t.*, 
                         COALESCE(CONCAT(u_assessor.firstname, " ", u_assessor.lastname), NULL) as assigned_to_name', false)
                ->join('users u_assessor', 't.assigned_to = u_assessor.user_id', 'left')
                ->where('t.id', $transactionId)
                ->where('t.assigned_to', $assessorId) // Only show own transactions
                ->get()->getRowArray();

            $source = 'transactions';

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ])->setStatusCode(404);
            }

            // Debug: Log the transaction data
            log_message('debug', "Transaction found in $source table: " . json_encode($transaction));

            // Format transaction data based on the actual transactions table structure
            $formattedTransaction = [
                'id' => $transaction['id'] ?? 'N/A',
                'transaction_id' => $transaction['transaction_code'] ?? 'N/A',
                'owner_name' => $transaction['owner_name'] ?? 'N/A',
                'owner_email' => $transaction['email_address'] ?? 'N/A',
                'owner_phone' => $transaction['contact_number'] ?? 'N/A',
                'transaction_type' => $transaction['transaction_type'] ?? 'N/A',
                'sub_transaction' => $transaction['sub_transaction'] ?? 'N/A',
                'requestor_name' => $transaction['requestor_name'] ?? 'N/A',
                'requestor_address' => $transaction['requestor_address'] ?? 'N/A',
                'purpose' => $transaction['purpose'] ?? 'N/A',
                'tax_declaration_nos' => $transaction['tax_declaration_nos'] ?? 'N/A',
                'title_number' => $transaction['title_number'] ?? 'N/A',
                'unit_no' => $transaction['unit_no'] ?? 'N/A',
                'lot_no' => $transaction['lot_no'] ?? 'N/A',
                'block_no' => $transaction['block_no'] ?? 'N/A',
                'street' => $transaction['street'] ?? 'N/A',
                'location' => $transaction['location'] ?? 'N/A',
                'barangay' => $transaction['barangay'] ?? 'N/A',
                'cert_types' => $transaction['cert_types'] ?? 'N/A',
                'cert_copies' => $transaction['cert_copies'] ?? 'N/A',
                'traceback_year' => $transaction['traceback_year'] ?? 'N/A',
                'names_to_search' => $transaction['names_to_search'] ?? 'N/A',
                'requirements' => $transaction['requirements'] ?? 'N/A',
                'status' => $transaction['status'] ?? 'N/A',
                'priority' => $transaction['priority'] ?? 'N/A',
                'created_at' => $transaction['created_at'] ?? 'N/A',
                'updated_at' => $transaction['updated_at'] ?? 'N/A',
                'processed_at' => $transaction['processed_at'] ?? 'N/A',
                'remarks' => $transaction['remarks'] ?? '',
                'assessor_name' => $transaction['assigned_to_name'] ?? 'Unassigned'
            ];

            return $this->response->setJSON([
                'success' => true,
                'transaction' => $formattedTransaction
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get transaction details error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load transaction details: ' . $e->getMessage()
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
        // Scope of results: upcoming (default), past, or all
        $scope = strtolower(trim($this->request->getGet('scope') ?? 'upcoming'));
        $dateFrom = trim($this->request->getGet('date_from') ?? '');
        $dateTo = trim($this->request->getGet('date_to') ?? '');

        try {
            $base = $this->db->table('appointments a')
                ->select('a.*, u.firstname, u.lastname, u.email, u.phone, p.full_address')
                ->join('users u', 'u.user_id = a.user_id', 'left')
                ->join('properties p', 'p.id = a.property_id', 'left')
                ->groupStart()
                ->where('a.assigned_to', $assessorId)
                ->orWhere('a.assigned_to', null)
                ->orWhere('a.assigned_to', 'any')
                ->groupEnd();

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

            // Hide past/expired items by default (scope=upcoming)
            $today = date('Y-m-d');
            $nowTime = date('H:i:s');

            if ($scope === 'upcoming') {
                // Only show appointments that have not ended yet and are not finalized
                $base->groupStart()
                    ->where('a.appointment_date >', $today)
                    ->orGroupStart()
                    ->where('a.appointment_date', $today)
                    ->where('a.appointment_time >=', $nowTime)
                    ->groupEnd()
                    ->groupEnd()
                    ->whereNotIn('a.status', ['completed', 'cancelled', 'no_show']);
            } elseif ($scope === 'past') {
                // Only show past appointments (history)
                $base->groupStart()
                    ->where('a.appointment_date <', $today)
                    ->orGroupStart()
                    ->where('a.appointment_date', $today)
                    ->where('a.appointment_time <', $nowTime)
                    ->groupEnd()
                    ->groupEnd();
            } else {
                // scope=all -> no time-based filter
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
                    // Compute expired flag without schema changes
                    $startDT = $row['appointment_date'] . ' ' . $row['appointment_time'];
                    $endDT = date('Y-m-d H:i:s', strtotime($startDT . ' +' . ((int) ($row['duration_minutes'] ?? 60)) . ' minutes'));
                    $isExpired = (strtotime($endDT) < time()) && in_array(strtolower($row['status']), ['pending', 'confirmed', 'rescheduled']);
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
                        'notes' => $row['notes'] ?? '',
                        'expired' => $isExpired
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

    /**
     * Calendar-friendly events feed
     */
    public function getAppointmentEvents()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $assessorId = (int) $this->session->get('user_id');
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');

        $builder = $this->db->table('appointments a')
            ->select('a.id, a.title, a.appointment_date, a.appointment_time, a.duration_minutes, a.appointment_type, a.status, u.firstname, u.lastname, p.full_address')
            ->join('users u', 'u.user_id = a.user_id', 'left')
            ->join('properties p', 'p.id = a.property_id', 'left')
            ->groupStart()
            ->where('a.assigned_to', $assessorId)
            ->orWhere('a.assigned_to', null)
            ->orWhere('a.assigned_to', 'any')
            ->groupEnd();

        if (!empty($start))
            $builder->where('a.appointment_date >=', $start);
        if (!empty($end))
            $builder->where('a.appointment_date <=', $end);

        $rows = $builder->orderBy('a.appointment_date', 'ASC')->orderBy('a.appointment_time', 'ASC')->get()->getResultArray();

        $colorFor = function (string $status): string {
            switch (strtolower($status)) {
                case 'confirmed':
                    return '#0d6efd';
                case 'pending':
                    return '#ffc107';
                case 'rescheduled':
                    return '#6f42c1';
                case 'completed':
                    return '#198754';
                case 'cancelled':
                    return '#dc3545';
                default:
                    return '#6c757d';
            }
        };

        $events = array_map(function ($r) use ($colorFor) {
            $startDT = $r['appointment_date'] . 'T' . $r['appointment_time'];
            $endDT = date('Y-m-d\TH:i:s', strtotime($startDT . ' +' . ((int) ($r['duration_minutes'] ?? 60)) . ' minutes'));
            return [
                'id' => $r['id'],
                'title' => trim(($r['title'] ?: 'Appointment') . ' — ' . ($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')),
                'start' => $startDT,
                'end' => $endDT,
                'color' => $colorFor($r['status'] ?? ''),
                'extendedProps' => [
                    'type' => $r['appointment_type'] ?? '',
                    'status' => $r['status'] ?? '',
                    'address' => $r['full_address'] ?? '',
                ]
            ];
        }, $rows);

        return $this->response->setJSON($events);
    }

    public function updateAppointmentStatus()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }
        $id = $this->request->getPost('appointment_id');
        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');
        $result = $this->appointmentModel->updateAppointmentStatus($id, $status, $notes);

        // On success, notify the owner about assessor-driven status change
        if ($result) {
            try {
                $appointment = $this->appointmentModel->find($id);
                if (is_array($appointment) && !empty($appointment['user_id'])) {
                    if ($status === 'cancelled') {
                        $this->notificationService->appointmentCancelled(
                            $appointment['user_id'],
                            $appointment['appointment_date'] ?? date('Y-m-d'),
                            $appointment['appointment_time'] ?? '12:00:00',
                            $id,
                            $notes
                        );
                    } else {
                        // For other status changes, create a general appointment update notification
                        $titleMap = [
                            'confirmed' => 'Appointment Confirmed',
                            'rescheduled' => 'Appointment Rescheduled',
                            'completed' => 'Appointment Completed',
                            'pending' => 'Appointment Update',
                        ];
                        $title = $titleMap[$status] ?? 'Appointment Update';
                        $apptTitle = $appointment['title'] ?? 'your appointment';
                        $when = '';
                        if (!empty($appointment['appointment_date'])) {
                            $when = ' on ' . date('M d, Y', strtotime($appointment['appointment_date']));
                            if (!empty($appointment['appointment_time'])) {
                                $when .= ' at ' . date('h:i A', strtotime($appointment['appointment_time']));
                            }
                        }

                        $message = "Your appointment '{$apptTitle}' has been {$status}{$when}.";
                        if (!empty($notes)) {
                            $message .= " Notes: {$notes}";
                        }

                        $this->notificationService->createNotification(
                            $appointment['user_id'],
                            'appointment_update',
                            $title,
                            $message,
                            'appointment',
                            $id,
                            'normal'
                        );
                    }
                }
            } catch (\Throwable $e) {
                log_message('warning', 'Failed to notify owner about appointment status update: ' . $e->getMessage());
            }
        }

        return $this->response->setJSON(['success' => $result]);
    }

    // Documents endpoints removed (getDocuments, verifyDocument, rejectDocument)

    // Assessments
    public function getAssessments()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $userId = (int) $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Allow both assessors and owners to view assessments
        if ($userRole === 'assessor') {
            $assessorId = $userId;
        } elseif ($userRole === 'owner') {
            // For owners, get assessments for properties they own
            $assessorId = null;
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized role'])->setStatusCode(401);
        }
        $limit = (int) ($this->request->getGet('limit') ?? 10);
        $page = (int) ($this->request->getGet('page') ?? 1);
        $search = trim($this->request->getGet('search') ?? '');
        $status = trim($this->request->getGet('status') ?? '');
        $type = trim($this->request->getGet('type') ?? '');
        $dateFrom = trim($this->request->getGet('date_from') ?? '');
        $dateTo = trim($this->request->getGet('date_to') ?? '');

        try {
            $base = $this->db->table('assessments a')
                ->select('a.*, p.tax_declaration_no, p.title_number, p.property_type, p.barangay, p.full_address, u.firstname, u.lastname')
                ->join('properties p', 'p.id = a.property_id', 'left')
                ->join('transactions t', 't.id = a.transaction_id', 'left')
                ->join('users u', 'u.user_id = t.assigned_to', 'left');

            // Apply different filters based on user role
            if ($userRole === 'assessor') {
                $base->where('t.assigned_to', $assessorId);
            } elseif ($userRole === 'owner') {
                // For owners, get assessments for properties they own
                $base->where('p.user_id', $userId);
            }

            if ($search !== '') {
                $base->groupStart()
                    ->like('p.tax_declaration_no', $search)
                    ->orLike('p.title_number', $search)
                    ->orLike('p.full_address', $search)
                    ->orLike('a.assessment_type', $search)
                    ->groupEnd();
            }
            if ($status !== '') {
                $base->where('a.status', $status);
            }
            if ($type !== '') {
                $base->where('a.assessment_type', $type);
            }
            if ($dateFrom !== '') {
                $base->where('a.assessment_date >=', $dateFrom);
            }
            if ($dateTo !== '') {
                $base->where('a.assessment_date <=', $dateTo);
            }

            // Count total
            $countQuery = clone $base;
            $total = (int) ($countQuery->select('COUNT(*) as total_count')->get()->getRow('total_count') ?? 0);

            $rows = $base->orderBy('a.assessment_date', 'DESC')
                ->limit($limit, ($page - 1) * $limit)
                ->get()->getResultArray();

            $data = array_map(function ($row) {
                return [
                    'id' => $row['id'],
                    'assessment_type' => $row['assessment_type'],
                    'assessment_date' => $row['assessment_date'],
                    'status' => $row['status'],
                    'market_value' => $row['market_value'],
                    'assessed_value' => $row['assessed_value'],
                    'property_type' => $row['property_type'],
                    'barangay' => $row['barangay'],
                    'full_address' => $row['full_address'],
                    'tax_declaration_no' => $row['tax_declaration_no'],
                    'title_number' => $row['title_number']
                ];
            }, $rows);

            return $this->response->setJSON([
                'success' => true,
                'assessments' => $data,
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
            log_message('error', 'getAssessments error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to load assessments'])->setStatusCode(500);
        }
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

        // Get assessment details before update
        $assessment = $this->assessmentModel->find($id);
        if (!$assessment) {
            return $this->response->setJSON(['success' => false, 'message' => 'Assessment not found']);
        }

        $result = $this->assessmentModel->updateAssessmentStatus($id, $status, $approvedBy);

        // Send notification to property owner if assessment is completed
        if ($result && $status === 'completed') {
            // Get property details
            $property = $this->propertyModel->find($assessment->property_id ?? $assessment['property_id']);
            if ($property) {
                $this->notificationService->assessmentCompleted(
                    $property->user_id ?? $property['user_id'],
                    $property->full_address ?? $property['full_address'] ?? $property->address ?? $property['address'] ?? 'Your Property',
                    $assessment->assessed_value ?? $assessment['assessed_value'] ?? 0,
                    $id
                );
            }
        }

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

            // Debug logging
            log_message('info', 'Dashboard data requested for assessor ID: ' . $assessorId);

            $stats = $this->getDashboardStats($assessorId);
            $propertyOwners = $this->getPropertyOwnersOverview($assessorId);
            $documentsPendingReview = $this->getDocumentsPendingReview($assessorId);
            $upcomingDeadlines = $this->getUpcomingDeadlines($assessorId);
            $workloadSummary = $this->getWorkloadSummary($assessorId);
            $recentAssessments = $this->assessmentModel->getRecentAssessments($assessorId, 5);
            $dailyAssessmentData = $this->getDailyAssessmentData($assessorId);
            $dailyTransactionData = $this->getDailyTransactionData();
            $dailyAppointmentData = $this->getDailyAppointmentData($assessorId);
            $dailyUserData = $this->getDailyUserData();
            $propertyDistributionData = $this->getPropertyDistributionData();

            $data = [
                'stats' => $stats,
                'propertyOwners' => $propertyOwners,
                'documentsPendingReview' => $documentsPendingReview,
                'upcomingDeadlines' => $upcomingDeadlines,
                'workloadSummary' => $workloadSummary,
                'recentAssessments' => $recentAssessments,
                'dailyAssessmentData' => $dailyAssessmentData,
                'dailyTransactionData' => $dailyTransactionData,
                'dailyAppointmentData' => $dailyAppointmentData,
                'dailyUserData' => $dailyUserData,
                'propertyDistributionData' => $propertyDistributionData
            ];

            // Debug logging
            log_message('info', 'Dashboard data structure: ' . json_encode($data));

            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            log_message('error', 'Dashboard data error: ' . $e->getMessage());
            log_message('error', 'Dashboard data error stack: ' . $e->getTraceAsString());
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
                // Align KPI with dashboard: pending equals properties without any assessment
                'pending_assessments' => $stats['properties_needing_assessment'] ?? 0,
                'properties_needing_assessment' => $stats['properties_needing_assessment'] ?? 0,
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
     * Get daily assessment data for the last 7 days
     */
    private function getDailyAssessmentData($assessorId)
    {
        try {
            // Get last 7 days dates
            $dates = [];
            $labels = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $dates[] = $date;
                $labels[] = date('D', strtotime($date)); // Mon, Tue, Wed, etc.
            }

            // Get assessment counts for each day
            $data = [];
            foreach ($dates as $date) {
                $count = $this->db->table('assessments a')
                    ->join('transactions t', 't.id = a.transaction_id', 'left')
                    ->where('t.assigned_to', $assessorId)
                    ->where('DATE(a.created_at)', $date)
                    ->countAllResults();
                $data[] = $count;
            }

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting daily assessment data: ' . $e->getMessage());
            // Return default data if error
            return [
                'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                'data' => [0, 0, 0, 0, 0, 0, 0]
            ];
        }
    }

    /**
     * Get monthly transaction data for the last 12 months
     */
    private function getDailyTransactionData()
    {
        try {
            $months = [];
            $labels = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = date('Y-m', strtotime("-$i months"));
                $months[] = $date;
                $labels[] = date('M Y', strtotime("-$i months"));
            }

            $data = [];
            foreach ($months as $month) {
                $count = $this->db->table('transactions')
                    ->where('DATE_FORMAT(created_at, "%Y-%m")', $month)
                    ->countAllResults();
                $data[] = $count;
            }

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting monthly transaction data: ' . $e->getMessage());
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'data' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
            ];
        }
    }

    /**
     * Get monthly appointment data for the last 12 months
     */
    private function getDailyAppointmentData($assessorId)
    {
        try {
            $months = [];
            $labels = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = date('Y-m', strtotime("-$i months"));
                $months[] = $date;
                $labels[] = date('M Y', strtotime("-$i months"));
            }

            $data = [];
            foreach ($months as $month) {
                $count = $this->db->table('appointments')
                    ->groupStart()
                    ->where('assigned_to', $assessorId)
                    ->orWhere('assigned_to', null)
                    ->orWhere('assigned_to', 'any')
                    ->groupEnd()
                    ->where('DATE_FORMAT(created_at, "%Y-%m")', $month)
                    ->countAllResults();
                $data[] = $count;
            }

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting monthly appointment data: ' . $e->getMessage());
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'data' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
            ];
        }
    }

    /**
     * Get monthly user registration data for the last 12 months
     */
    private function getDailyUserData()
    {
        try {
            $months = [];
            $labels = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = date('Y-m', strtotime("-$i months"));
                $months[] = $date;
                $labels[] = date('M Y', strtotime("-$i months"));
            }

            $data = [];
            foreach ($months as $month) {
                $count = $this->db->table('users')
                    ->where('role', 'owner')
                    ->where('DATE_FORMAT(created_at, "%Y-%m")', $month)
                    ->countAllResults();
                $data[] = $count;
            }

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting monthly user data: ' . $e->getMessage());
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'data' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
            ];
        }
    }

    /**
     * Get property distribution data by property type
     */
    private function getPropertyDistributionData()
    {
        try {
            // Get property counts grouped by property_type
            $propertyRows = $this->db->table('properties')
                ->select('property_type, COUNT(*) as count')
                ->groupBy('property_type')
                ->get()
                ->getResultArray();

            // Define all possible property types
            $propertyTypes = ['Residential', 'Commercial', 'Industrial', 'Agricultural', 'Institutional', 'Other'];
            $data = [];
            $labels = [];

            // Initialize all types with 0
            $typeCounts = [];
            foreach ($propertyTypes as $type) {
                $typeCounts[strtolower($type)] = 0;
            }

            // Fill in actual counts
            foreach ($propertyRows as $row) {
                $type = strtolower($row['property_type'] ?? 'other');
                if (isset($typeCounts[$type])) {
                    $typeCounts[$type] = (int) ($row['count'] ?? 0);
                } else {
                    $typeCounts['other'] += (int) ($row['count'] ?? 0);
                }
            }

            // Build labels and data arrays (only include types with data > 0)
            foreach ($propertyTypes as $type) {
                $typeKey = strtolower($type);
                $count = $typeCounts[$typeKey] ?? 0;
                if ($count > 0) {
                    $labels[] = $type;
                    $data[] = $count;
                }
            }

            // If no data, return default structure
            if (empty($data)) {
                return [
                    'labels' => ['Residential', 'Commercial', 'Industrial', 'Agricultural'],
                    'data' => [0, 0, 0, 0]
                ];
            }

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error getting property distribution data: ' . $e->getMessage());
            return [
                'labels' => ['Residential', 'Commercial', 'Industrial', 'Agricultural'],
                'data' => [0, 0, 0, 0]
            ];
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

    // ================= Property Assessment Management =================

    /**
     * Get property assessment form data
     */
    public function getAssessmentForm($propertyId = null)
    {
        try {
            $userId = session()->get('user_id');
            $userRole = session()->get('role');

            if (!$propertyId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property ID is required'
                ])->setStatusCode(400);
            }

            // Get property details with owner information, filtered by owner when role is owner
            $propertyQuery = $this->db->table('properties p')
                ->select('p.*, u.firstname, u.lastname, u.email, u.phone AS contact_number')
                ->join('users u', 'u.user_id = p.user_id', 'left')
                ->where('p.id', $propertyId);

            if ($userRole === 'owner') {
                $propertyQuery->where('p.user_id', $userId);
            }

            $property = $propertyQuery->get()->getRowArray();

            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            // Check if user has access to this property
            if ($userRole === 'owner' && $property['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'You can only access assessments for your own properties'
                ])->setStatusCode(403);
            }

            // Get existing assessments for this property
            $assessments = $this->assessmentModel->getAssessmentsByProperty($propertyId);

            // Get property images (approved first, ordered), for this property
            $images = $this->propertyImagesModel
                ->where('property_id', $propertyId)
                ->orderBy('is_approved', 'DESC')
                ->orderBy('image_order', 'ASC')
                ->orderBy('created_at', 'ASC')
                ->findAll();

            // Get assessment types and statuses
            $assessmentTypes = ['initial', 'revaluation', 'appeal'];
            $assessmentStatuses = ['draft', 'pending_approval', 'approved', 'rejected', 'revised'];

            // Get property classification options
            $propertyTypes = ['residential', 'commercial', 'industrial', 'agricultural', 'institutional', 'other'];

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'property' => $property,
                    'assessments' => $assessments,
                    'images' => $images,
                    'assessmentTypes' => $assessmentTypes,
                    'assessmentStatuses' => $assessmentStatuses,
                    'propertyTypes' => $propertyTypes
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'getAssessmentForm error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment form data'
            ])->setStatusCode(500);
        }
    }

    // getPropertiesToAssess removed; will be rebuilt in the new design

    /**
     * Create new property assessment
     */
    public function createPropertyAssessmentOLD()
    {
        try {
            $assessorId = session()->get('user_id');

            // Validate required fields
            $rules = [
                'property_id' => 'required|integer|is_not_unique[properties.id]',
                'assessment_type' => 'required|in_list[initial,revaluation,appeal]',
                'market_value' => 'required|decimal|greater_than[0]',
                'assessment_date' => 'required|valid_date',
                'effectivity_year' => 'required|integer|greater_than[2000]'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ])->setStatusCode(400);
            }

            $data = $this->request->getPost();

            // Calculate values
            $landValue = $data['land_value'] ?? ($data['market_value'] * 0.6);
            $improvementValue = $data['improvement_value'] ?? ($data['market_value'] * 0.4);
            $assessedValue = $data['assessed_value'] ?? ($data['market_value'] * 0.8);
            $totalValue = $landValue + $improvementValue;

            $assessmentData = [
                'property_id' => $data['property_id'],
                'transaction_id' => $data['transaction_id'] ?? null,
                'assessment_type' => $data['assessment_type'],
                'market_value' => $data['market_value'],
                'assessed_value' => $assessedValue,
                'improvement_value' => $improvementValue,
                'land_value' => $landValue,
                'total_value' => $totalValue,
                'assessment_date' => $data['assessment_date'],
                'effectivity_year' => $data['effectivity_year'],
                'status' => 'draft',
                'assessor_notes' => $data['assessor_notes'] ?? null,
                'admin_comments' => $data['admin_comments'] ?? null
            ];

            // Insert assessment
            $assessmentId = $this->assessmentModel->insert($assessmentData);

            if (!$assessmentId) {
                throw new \Exception('Failed to create assessment');
            }

            // Insert assessment items if provided
            if (isset($data['assessment_items']) && is_array($data['assessment_items'])) {
                $this->insertAssessmentItems($assessmentId, $data['assessment_items']);
            }

            // Update property with new values
            $this->updatePropertyValues($data['property_id'], $assessmentData);

            // Log the assessment creation
            $this->logAssessmentAction($assessmentId, 'created', $assessorId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Assessment created successfully',
                'assessment_id' => $assessmentId
            ]);
        } catch (\Exception $e) {
            log_message('error', 'createPropertyAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update existing assessment
     */
    public function updatePropertyAssessment($assessmentId)
    {
        try {
            $assessorId = session()->get('user_id');

            // Check if assessment exists and belongs to assessor
            $assessment = $this->assessmentModel->find($assessmentId);
            if (!$assessment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Assessment not found'
                ])->setStatusCode(404);
            }

            // If assessment belongs to a transaction, ensure this assessor is assigned to that transaction
            $transaction = null;
            if (!empty($assessment['transaction_id'])) {
                $transaction = $this->db->table('transactions')->where('id', $assessment['transaction_id'])->get()->getRowArray();
            }
            $assignedTo = $transaction['assigned_to'] ?? null;
            if ($assignedTo !== null && $assignedTo != $assessorId && session()->get('role') !== 'admin') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Unauthorized to update this assessment'
                ])->setStatusCode(403);
            }

            $data = $this->request->getPost();

            // Calculate values
            $landValue = $data['land_value'] ?? ($data['market_value'] * 0.6);
            $improvementValue = $data['improvement_value'] ?? ($data['market_value'] * 0.4);
            $assessedValue = $data['assessed_value'] ?? ($data['market_value'] * 0.8);
            $totalValue = $landValue + $improvementValue;

            $updateData = [
                'market_value' => $data['market_value'],
                'assessed_value' => $assessedValue,
                'improvement_value' => $improvementValue,
                'land_value' => $landValue,
                'total_value' => $totalValue,
                'assessment_date' => $data['assessment_date'],
                'effectivity_year' => $data['effectivity_year'],
                'assessor_notes' => $data['assessor_notes'] ?? null,
                'revision_reason' => $data['revision_reason'] ?? null
            ];

            // Update assessment
            $result = $this->assessmentModel->update($assessmentId, $updateData);

            if (!$result) {
                throw new \Exception('Failed to update assessment');
            }

            // Update assessment items if provided
            if (isset($data['assessment_items']) && is_array($data['assessment_items'])) {
                $this->updateAssessmentItems($assessmentId, $data['assessment_items']);
            }

            // Update property values
            $this->updatePropertyValues($assessment['property_id'], $updateData);

            // Log the assessment update
            $this->logAssessmentAction($assessmentId, 'updated', $assessorId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Assessment updated successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'updatePropertyAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get assessment details with items (OLD VERSION)
     */
    public function getAssessmentDetailsOLD($assessmentId)
    {
        try {
            $userId = session()->get('user_id');
            $userRole = session()->get('role');

            // Get assessment with property and owner details
            $assessment = $this->db->table('assessments a')
                ->select('a.*, p.tax_declaration_no, p.title_number, p.property_type, p.full_address, 
                         p.land_area, p.floor_area, u.firstname, u.lastname, u.email, u.phone AS contact_number')
                ->join('properties p', 'p.id = a.property_id')
                ->join('users u', 'u.user_id = p.user_id', 'left')
                ->where('a.id', $assessmentId)
                ->get()
                ->getRowArray();

            if (!$assessment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Assessment not found'
                ])->setStatusCode(404);
            }

            // Check if user has access to this assessment
            if ($userRole === 'owner' && $assessment['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'You can only access assessments for your own properties'
                ])->setStatusCode(403);
            }

            // Get assessment items
            $items = $this->db->table('assessment_items')
                ->where('assessment_id', $assessmentId)
                ->get()
                ->getResultArray();

            // Get assessment history
            $history = $this->getAssessmentHistory($assessmentId);

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'assessment' => $assessment,
                    'items' => $items,
                    'history' => $history
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'getAssessmentDetails error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment details'
            ])->setStatusCode(500);
        }
    }

    /**
     * Submit assessment for approval
     */
    public function submitAssessmentForApproval($assessmentId)
    {
        try {
            $assessorId = session()->get('user_id');

            // Check if assessment exists and belongs to assessor
            $assessment = $this->assessmentModel->find($assessmentId);
            if (!$assessment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Assessment not found'
                ])->setStatusCode(404);
            }

            // Ensure the requesting assessor is assigned to the transaction
            $assignedTo = null;
            if (!empty($assessment['transaction_id'])) {
                $txn = $this->db->table('transactions')->select('assigned_to')->where('id', $assessment['transaction_id'])->get()->getRowArray();
                $assignedTo = $txn['assigned_to'] ?? null;
            }
            if ($assignedTo !== null && $assignedTo != $assessorId && $this->session->get('role') !== 'admin') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Unauthorized to submit this assessment'
                ])->setStatusCode(403);
            }

            if ($assessment['status'] !== 'draft') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Assessment must be in draft status to submit'
                ])->setStatusCode(400);
            }

            // Update status to pending approval
            $result = $this->assessmentModel->update($assessmentId, [
                'status' => 'pending_approval'
            ]);

            if (!$result) {
                throw new \Exception('Failed to submit assessment');
            }

            // Log the submission
            $this->logAssessmentAction($assessmentId, 'submitted_for_approval', $assessorId);

            // Create notification for admin
            $this->createAssessmentNotification($assessmentId, 'pending_approval');

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Assessment submitted for approval successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'submitAssessmentForApproval error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get assessment statistics
     */
    public function getAssessmentStatistics()
    {
        try {
            $assessorId = session()->get('user_id');
            $role = session()->get('role');

            $builder = $this->db->table('assessments a')
                ->join('transactions t', 't.id = a.transaction_id', 'left');

            // Filter by assessor if not admin (via assigned_to)
            if ($role !== 'admin') {
                $builder->where('t.assigned_to', $assessorId);
            }

            // Get status counts
            $statusStats = $builder->select('a.status, COUNT(*) as count')
                ->groupBy('a.status')
                ->get()
                ->getResultArray();

            // Get type counts
            $typeStats = $builder->select('a.assessment_type, COUNT(*) as count')
                ->groupBy('a.assessment_type')
                ->get()
                ->getResultArray();

            // Get monthly counts for current year
            $currentYear = date('Y');
            $monthlyStats = $builder->select('MONTH(a.assessment_date) as month, COUNT(*) as count')
                ->where('YEAR(a.assessment_date)', $currentYear)
                ->groupBy('MONTH(a.assessment_date)')
                ->orderBy('month')
                ->get()
                ->getResultArray();

            // Get total values
            $totalValues = $builder->select('SUM(a.total_value) as total_assessed_value, 
                                          SUM(a.market_value) as total_market_value,
                                          AVG(a.assessed_value) as avg_assessed_value')
                ->get()
                ->getRowArray();

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'status_stats' => $statusStats,
                    'type_stats' => $typeStats,
                    'monthly_stats' => $monthlyStats,
                    'total_values' => $totalValues
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'getAssessmentStatistics error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment statistics'
            ])->setStatusCode(500);
        }
    }

    // ================= Helper Methods =================

    /**
     * Insert assessment items
     */
    private function insertAssessmentItems($assessmentId, $items)
    {
        foreach ($items as $item) {
            $itemData = [
                'assessment_id' => $assessmentId,
                'item_type' => $item['item_type'],
                'description' => $item['description'],
                'quantity' => $item['quantity'] ?? null,
                'unit' => $item['unit'] ?? null,
                'unit_value' => $item['unit_value'] ?? null,
                'total_value' => $item['total_value'] ?? null,
                'depreciation_rate' => $item['depreciation_rate'] ?? null,
                'depreciated_value' => $item['depreciated_value'] ?? null,
                'remarks' => $item['remarks'] ?? null
            ];

            $this->db->table('assessment_items')->insert($itemData);
        }
    }

    /**
     * Update assessment items
     */
    private function updateAssessmentItems($assessmentId, $items)
    {
        // Delete existing items
        $this->db->table('assessment_items')->where('assessment_id', $assessmentId)->delete();

        // Insert new items
        $this->insertAssessmentItems($assessmentId, $items);
    }

    /**
     * Update property values
     */
    private function updatePropertyValues($propertyId, $assessmentData)
    {
        $updateData = [
            'market_value' => $assessmentData['market_value'],
            'assessed_value' => $assessmentData['assessed_value'],
            'assessment_level' => ($assessmentData['assessed_value'] / $assessmentData['market_value']) * 100
        ];

        $this->db->table('properties')->where('id', $propertyId)->update($updateData);
    }

    /**
     * Get assessment history
     */
    private function getAssessmentHistory($assessmentId)
    {
        return $this->db->table('audit_logs')
            ->where('table_name', 'assessments')
            ->where('record_id', $assessmentId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Log assessment action
     */
    private function logAssessmentAction($assessmentId, $action, $userId)
    {
        $logData = [
            'user_id' => $userId,
            'action' => $action,
            'table_name' => 'assessments',
            'record_id' => $assessmentId,
            'description' => "Assessment {$action}",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString()
        ];

        $this->db->table('audit_logs')->insert($logData);
    }

    /**
     * Check if a table has a specific column (schema guard)
     */
    private function tableHasColumn(string $table, string $column): bool
    {
        try {
            // Simple approach: try to query the column and catch any errors
            $this->db->query("SELECT `{$column}` FROM `{$table}` LIMIT 0")->getResult();
            return true;
        } catch (\Throwable $e) {
            // Column doesn't exist or query failed
            log_message('debug', "Column '{$column}' not found in table '{$table}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create assessment notification
     */
    private function createAssessmentNotification($assessmentId, $status)
    {
        $notificationData = [
            'user_id' => 1, // Admin user ID
            'title' => 'Assessment Update',
            'message' => "Assessment #{$assessmentId} status changed to {$status}",
            'type' => 'info',
            'is_read' => 0
        ];

        $this->db->table('notifications')->insert($notificationData);
    }

    /**
     * Assess properties based on user_id and property images
     * This method provides automated assessment suggestions based on property characteristics
     */
    public function assessPropertiesByUser($userId = null)
    {
        try {
            if (!$userId) {
                $userId = session()->get('user_id');
            }

            // Get all properties for the user
            $properties = $this->propertyModel->where('user_id', $userId)->findAll();

            if (empty($properties)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No properties found for this user'
                ])->setStatusCode(404);
            }

            $assessmentResults = [];

            foreach ($properties as $property) {
                // Get property images for assessment
                $images = $this->propertyImagesModel
                    ->where('property_id', $property['id'])
                    ->where('is_approved', 1)
                    ->orderBy('image_order', 'ASC')
                    ->findAll();

                // Calculate assessment based on property characteristics and images
                $assessment = $this->calculatePropertyAssessment($property, $images);

                $assessmentResults[] = [
                    'property_id' => $property['id'],
                    'tax_declaration_no' => $property['tax_declaration_no'],
                    'property_type' => $property['property_type'],
                    'full_address' => $property['full_address'],
                    'land_area' => $property['land_area'],
                    'floor_area' => $property['floor_area'],
                    'current_market_value' => $property['market_value'],
                    'current_assessed_value' => $property['assessed_value'],
                    'image_count' => count($images),
                    'assessment_suggestion' => $assessment
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'user_id' => $userId,
                    'total_properties' => count($properties),
                    'assessments' => $assessmentResults
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'assessPropertiesByUser error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to assess properties: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Calculate property assessment based on characteristics and images
     */
    private function calculatePropertyAssessment($property, $images)
    {
        // Base assessment factors
        $baseFactors = [
            'residential' => ['land_rate' => 5000, 'building_rate' => 15000, 'multiplier' => 1.0],
            'commercial' => ['land_rate' => 12000, 'building_rate' => 25000, 'multiplier' => 1.2],
            'industrial' => ['land_rate' => 8000, 'building_rate' => 20000, 'multiplier' => 1.1],
            'agricultural' => ['land_rate' => 2000, 'building_rate' => 8000, 'multiplier' => 0.8],
            'institutional' => ['land_rate' => 6000, 'building_rate' => 18000, 'multiplier' => 1.0]
        ];

        $propertyType = $property['property_type'] ?? 'residential';
        $factors = $baseFactors[$propertyType] ?? $baseFactors['residential'];

        // Calculate land value
        $landArea = (float) ($property['land_area'] ?? 0);
        $landValue = $landArea * $factors['land_rate'];

        // Calculate building value
        $floorArea = (float) ($property['floor_area'] ?? 0);
        $buildingValue = $floorArea * $factors['building_rate'];

        // Image quality factor (more approved images = better condition)
        $imageQualityFactor = $this->calculateImageQualityFactor($images, $property);

        // Property condition factor
        $conditionFactor = $this->getConditionFactor($property['property_condition'] ?? 'good');

        // Construction quality factor
        $constructionFactor = $this->getConstructionFactor($property['construction_quality'] ?? 'medium');

        // Calculate total market value
        $totalMarketValue = ($landValue + $buildingValue) *
            $factors['multiplier'] *
            $imageQualityFactor *
            $conditionFactor *
            $constructionFactor;

        // Calculate assessed value (80% of market value)
        $assessedValue = $totalMarketValue * 0.8;

        // Calculate tax amount (2% of assessed value)
        $taxAmount = $assessedValue * 0.02;

        // Assessment recommendation
        $recommendation = $this->generateAssessmentRecommendation($property, $images, $totalMarketValue);

        return [
            'land_value' => round($landValue, 2),
            'building_value' => round($buildingValue, 2),
            'total_market_value' => round($totalMarketValue, 2),
            'suggested_assessed_value' => round($assessedValue, 2),
            'suggested_tax_amount' => round($taxAmount, 2),
            'assessment_level' => 80.0,
            'image_quality_factor' => round($imageQualityFactor, 3),
            'condition_factor' => round($conditionFactor, 3),
            'construction_factor' => round($constructionFactor, 3),
            'recommendation' => $recommendation,
            'assessment_type' => $this->determineAssessmentType($property),
            'priority' => $this->determineAssessmentPriority($property, $totalMarketValue)
        ];
    }

    /**
     * Calculate image quality factor based on approved images
     */
    private function calculateImageQualityFactor($images, $property)
    {
        if (empty($images)) {
            return 0.9; // Default factor if no images
        }

        $totalImages = count($images);
        $approvedImages = count(array_filter($images, fn($img) => $img['is_approved'] == 1));

        // Base factor starts at 1.0
        $factor = 1.0;

        // Bonus for having multiple approved images
        if ($totalImages >= 3) {
            $factor += 0.1;
        }
        if ($totalImages >= 5) {
            $factor += 0.1;
        }

        // Bonus for approved images
        $approvalRatio = $approvedImages / $totalImages;
        $factor += ($approvalRatio * 0.1);

        // Category bonus (exterior images are more valuable for assessment)
        $exteriorImages = count(array_filter($images, fn($img) => $img['image_category'] == 'exterior'));
        if ($exteriorImages > 0) {
            $factor += 0.05;
        }

        return min($factor, 1.3); // Cap at 1.3
    }

    /**
     * Get condition factor based on property condition
     */
    private function getConditionFactor($condition)
    {
        $factors = [
            'excellent' => 1.3,
            'good' => 1.0,
            'fair' => 0.8,
            'poor' => 0.6
        ];

        return $factors[$condition] ?? 1.0;
    }

    /**
     * Get construction quality factor
     */
    private function getConstructionFactor($quality)
    {
        $factors = [
            'high' => 1.2,
            'medium' => 1.0,
            'low' => 0.8
        ];

        return $factors[$quality] ?? 1.0;
    }

    /**
     * Generate assessment recommendation
     */
    private function generateAssessmentRecommendation($property, $images, $suggestedValue)
    {
        $currentValue = (float) ($property['market_value'] ?? 0);
        $difference = $suggestedValue - $currentValue;
        $percentageChange = $currentValue > 0 ? (($difference / $currentValue) * 100) : 0;

        $recommendations = [];

        if ($currentValue == 0) {
            $recommendations[] = "Initial assessment required - no previous value found";
        } elseif (abs($percentageChange) > 20) {
            if ($percentageChange > 0) {
                $recommendations[] = "Significant value increase detected - revaluation recommended";
            } else {
                $recommendations[] = "Significant value decrease detected - review required";
            }
        }

        if (empty($images)) {
            $recommendations[] = "Property images needed for accurate assessment";
        } elseif (count($images) < 3) {
            $recommendations[] = "Additional property images recommended for better assessment";
        }

        if ($property['last_assessment_date'] === null) {
            $recommendations[] = "First assessment - establish baseline values";
        } else {
            $lastAssessment = new \DateTime($property['last_assessment_date']);
            $yearsSince = (new \DateTime())->diff($lastAssessment)->y;
            if ($yearsSince >= 3) {
                $recommendations[] = "Regular reassessment due - {$yearsSince} years since last assessment";
            }
        }

        return empty($recommendations) ? "Assessment up to date" : implode("; ", $recommendations);
    }

    /**
     * Determine assessment type
     */
    private function determineAssessmentType($property)
    {
        if ($property['market_value'] === null || $property['market_value'] == 0) {
            return 'initial';
        }

        if ($property['last_assessment_date'] !== null) {
            $lastAssessment = new \DateTime($property['last_assessment_date']);
            $yearsSince = (new \DateTime())->diff($lastAssessment)->y;
            if ($yearsSince >= 3) {
                return 'revaluation';
            }
        }

        return 'review';
    }

    /**
     * Determine assessment priority
     */
    private function determineAssessmentPriority($property, $suggestedValue)
    {
        $currentValue = (float) ($property['market_value'] ?? 0);

        if ($currentValue == 0) {
            return 'high'; // No previous assessment
        }

        $difference = abs($suggestedValue - $currentValue);
        $percentageChange = ($difference / $currentValue) * 100;

        if ($percentageChange > 30) {
            return 'high';
        } elseif ($percentageChange > 15) {
            return 'medium';
        } else {
            return 'low';
        }
    }

    /**
     * Create assessment from suggestion
     */
    public function createAssessmentFromSuggestion()
    {
        try {
            $data = $this->request->getPost();

            if (empty($data['property_id'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property ID is required'
                ])->setStatusCode(400);
            }

            $propertyId = $data['property_id'];
            $property = $this->propertyModel->find($propertyId);

            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            // Get assessment suggestion
            $images = $this->propertyImagesModel
                ->where('property_id', $propertyId)
                ->where('is_approved', 1)
                ->findAll();

            $assessment = $this->calculatePropertyAssessment($property, $images);

            // Create assessment record
            $assessmentData = [
                'property_id' => $propertyId,
                'transaction_id' => $data['transaction_id'] ?? null,
                'assessment_type' => $data['assessment_type'] ?? $assessment['assessment_type'],
                'market_value' => $assessment['total_market_value'],
                'assessed_value' => $assessment['suggested_assessed_value'],
                'improvement_value' => $assessment['building_value'],
                'land_value' => $assessment['land_value'],
                'total_value' => $assessment['total_market_value'],
                'assessment_date' => date('Y-m-d'),
                'effectivity_year' => date('Y'),
                'status' => 'draft',
                'assessor_notes' => $data['assessor_notes'] ?? $assessment['recommendation']
            ];

            $assessmentId = $this->assessmentModel->insert($assessmentData);

            if (!$assessmentId) {
                throw new \Exception('Failed to create assessment');
            }

            // Update property with new values
            $this->updatePropertyValues($propertyId, $assessmentData);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Assessment created successfully from suggestion',
                'assessment_id' => $assessmentId,
                'assessment_data' => $assessmentData
            ]);
        } catch (\Exception $e) {
            log_message('error', 'createAssessmentFromSuggestion error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Bulk-create assessments for all properties owned by a specific user (user_id)
     */
    public function bulkCreateAssessmentsByUser(int $userId)
    {
        try {
            // Fetch properties by user_id (or owner_id fallback to support older schema)
            $properties = $this->propertyModel
                ->groupStart()
                ->where('user_id', $userId)
                ->orWhere('owner_id', $userId)
                ->groupEnd()
                ->findAll();

            if (empty($properties)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No properties found for this user/owner',
                    'user_id' => $userId
                ])->setStatusCode(404);
            }

            $created = 0;
            $failed = 0;
            $results = [];

            foreach ($properties as $property) {
                try {
                    $images = $this->propertyImagesModel
                        ->where('property_id', $property['id'])
                        ->where('is_approved', 1)
                        ->findAll();

                    $suggestion = $this->calculatePropertyAssessment($property, $images);

                    $assessmentData = [
                        'property_id' => $property['id'],
                        'transaction_id' => null,
                        'assessment_type' => $suggestion['assessment_type'],
                        'market_value' => $suggestion['total_market_value'],
                        'assessed_value' => $suggestion['suggested_assessed_value'],
                        'improvement_value' => $suggestion['building_value'],
                        'land_value' => $suggestion['land_value'],
                        'total_value' => $suggestion['total_market_value'],
                        'assessment_date' => date('Y-m-d'),
                        'effectivity_year' => date('Y'),
                        'status' => 'draft',
                        'assessor_notes' => $suggestion['recommendation']
                    ];

                    $assessmentId = $this->assessmentModel->insert($assessmentData);
                    if (!$assessmentId) {
                        throw new \Exception('Insert failed');
                    }

                    $this->updatePropertyValues($property['id'], $assessmentData);

                    $created++;
                    $results[] = [
                        'property_id' => $property['id'],
                        'assessment_id' => $assessmentId,
                        'status' => 'created'
                    ];
                } catch (\Throwable $e) {
                    $failed++;
                    $results[] = [
                        'property_id' => $property['id'],
                        'error' => $e->getMessage(),
                        'status' => 'failed'
                    ];
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Bulk assessment completed',
                'user_id' => $userId,
                'summary' => [
                    'total' => count($properties),
                    'created' => $created,
                    'failed' => $failed
                ],
                'results' => $results
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'bulkCreateAssessmentsByUser error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create assessments: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Bulk-create assessments using an owner identifier.
     * If schema uses owner_id (property_owners.id) it will match that;
     * otherwise it will fallback to user_id.
     */
    public function bulkCreateAssessmentsByOwner(int $ownerId)
    {
        // Reuse logic, matching either owner_id or user_id
        return $this->bulkCreateAssessmentsByUser($ownerId);
    }

    // ================== PROPERTY ASSESSMENT METHODS ==================

    /**
     * Create PropertyAssessmentService instance
     */
    private function getPropertyAssessmentService()
    {
        return new \App\Services\PropertyAssessmentService(
            $this->db,
            $this->assessmentModel,
            $this->propertyModel,
            $this->propertyImagesModel,
            $this->transactionModel,
            $this->notificationModel
        );
    }

    /**
     * Get properties that are pending assessment
     */
    public function getPropertiesPendingAssessment()
    {
        try {
            $service = $this->getPropertyAssessmentService();
            $result = $service->getPropertiesPendingAssessment();

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'getPropertiesPendingAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load properties: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get assessment form data for a specific property
     */
    public function getPropertyAssessmentForm($propertyId)
    {
        try {
            $service = $this->getPropertyAssessmentService();
            $result = $service->getPropertyAssessmentFormData($propertyId);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(404);
            }
        } catch (\Throwable $e) {
            log_message('error', 'getPropertyAssessmentForm error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment form: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Create a new property assessment
     */
    public function createPropertyAssessment($propertyId)
    {
        try {
            $input = $this->request->getJSON(true) ?: $this->request->getPost();

            // Validation rules
            $rules = [
                'assessment_type' => 'required|in_list[initial,revaluation,appeal]',
                'market_value' => 'required|decimal|greater_than_equal_to[0]',
                'land_value' => 'required|decimal|greater_than_equal_to[0]',
                'improvement_value' => 'required|decimal|greater_than_equal_to[0]',
                'assessment_method' => 'required|in_list[cost,income,sales_comparison,hybrid]',
                'assessment_date' => 'required|valid_date',
                'effectivity_year' => 'required|integer|greater_than[1900]',
                'assessor_notes' => 'permit_empty|string'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ])->setStatusCode(400);
            }

            $service = $this->getPropertyAssessmentService();
            $result = $service->createAssessment($propertyId, $input);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'createPropertyAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get all assessments for a specific property
     */
    public function getPropertyAssessments($propertyId)
    {
        try {
            $service = $this->getPropertyAssessmentService();
            $result = $service->getPropertyAssessments($propertyId);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'getPropertyAssessments error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessments: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get assessment details
     */
    public function getAssessmentDetails($assessmentId)
    {
        try {
            $service = $this->getPropertyAssessmentService();
            $result = $service->getAssessmentDetails($assessmentId);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(404);
            }
        } catch (\Throwable $e) {
            log_message('error', 'getAssessmentDetails error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update an existing assessment
     */
    public function updateAssessment($assessmentId)
    {
        try {
            $input = $this->request->getJSON(true) ?: $this->request->getPost();

            // Validation rules (same as create)
            $rules = [
                'market_value' => 'permit_empty|decimal|greater_than[0]',
                'land_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
                'improvement_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
                'assessment_method' => 'permit_empty|in_list[cost,income,sales_comparison,hybrid]',
                'assessment_date' => 'permit_empty|valid_date',
                'effectivity_year' => 'permit_empty|integer|greater_than[1900]',
                'assessor_notes' => 'permit_empty|string'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ])->setStatusCode(400);
            }

            $service = $this->getPropertyAssessmentService();
            $result = $service->updateAssessment($assessmentId, $input);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'updateAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Approve an assessment
     */
    public function approveAssessment($assessmentId)
    {
        try {
            $input = $this->request->getJSON(true) ?: $this->request->getPost();
            $input['assessor_id'] = $this->session->get('user')['id'];

            $service = $this->getPropertyAssessmentService();
            $result = $service->approveAssessment($assessmentId, $input);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'approveAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to approve assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Reject an assessment
     */
    public function rejectAssessment($assessmentId)
    {
        try {
            $input = $this->request->getJSON(true) ?: $this->request->getPost();

            // Require rejection reason
            if (empty($input['revision_reason'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Rejection reason is required'
                ])->setStatusCode(400);
            }

            $input['assessor_id'] = $this->session->get('user')['id'];

            $service = $this->getPropertyAssessmentService();
            $result = $service->rejectAssessment($assessmentId, $input);

            if ($result['success']) {
                return $this->response->setJSON($result);
            } else {
                return $this->response->setJSON($result)->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'rejectAssessment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to reject assessment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get properties for mapping/plotting
     */
    public function getPropertiesForMapping()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setStatusCode(403);
            }

            // Apply filters
            $propertyType = $this->request->getGet('property_type');
            $status = $this->request->getGet('status');
            $areaMin = $this->request->getGet('area_min');
            $areaMax = $this->request->getGet('area_max');

            $query = $this->db->table('properties p')
                ->select('
                    p.id,
                    p.title_number,
                    p.lot_no,
                    p.block_no,
                    p.property_type,
                    p.full_address,
                    p.land_area,
                    p.status,
                    p.boundaries_north,
                    p.boundaries_south,
                    p.boundaries_east,
                    p.boundaries_west,
                    p.street,
                    p.barangay,
                    p.city_municipality,
                    p.province,
                    p.coordinates,
                    u.first_name,
                    u.last_name
                ')
                ->join('users u', 'u.id = p.user_id', 'left')
                ->where('p.status !=', 'inactive');

            if ($propertyType) {
                $query->where('p.property_type', $propertyType);
            }

            if ($status) {
                $query->where('p.status', $status);
            }

            if ($areaMin && is_numeric($areaMin)) {
                $query->where('p.land_area >=', $areaMin);
            }

            if ($areaMax && is_numeric($areaMax)) {
                $query->where('p.land_area <=', $areaMax);
            }

            $properties = $query->orderBy('p.title_number', 'ASC')
                ->get()
                ->getResultArray();

            // Process properties to add owner name
            foreach ($properties as &$property) {
                $property['owner_name'] = trim(($property['first_name'] ?? '') . ' ' . ($property['last_name'] ?? ''));
                unset($property['first_name'], $property['last_name']);
            }

            return $this->response->setJSON([
                'success' => true,
                'properties' => $properties
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'getPropertiesForMapping error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load properties: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Search properties for mapping
     */
    public function searchProperties()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setStatusCode(403);
            }

            $searchTerm = $this->request->getGet('q');
            if (empty($searchTerm)) {
                return $this->getPropertiesForMapping();
            }

            $properties = $this->db->table('properties p')
                ->select('
                    p.id,
                    p.title_number,
                    p.lot_no,
                    p.block_no,
                    p.property_type,
                    p.full_address,
                    p.land_area,
                    p.status,
                    p.boundaries_north,
                    p.boundaries_south,
                    p.boundaries_east,
                    p.boundaries_west,
                    p.street,
                    p.barangay,
                    p.city_municipality,
                    p.province,
                    u.first_name,
                    u.last_name
                ')
                ->join('users u', 'u.id = p.user_id', 'left')
                ->where('p.status !=', 'inactive')
                ->groupStart()
                ->like('p.title_number', $searchTerm)
                ->orLike('p.lot_no', $searchTerm)
                ->orLike('p.block_no', $searchTerm)
                ->orLike('p.full_address', $searchTerm)
                ->orLike('p.street', $searchTerm)
                ->orLike('p.barangay', $searchTerm)
                ->orLike('p.city_municipality', $searchTerm)
                ->orLike('p.province', $searchTerm)
                ->orLike('u.first_name', $searchTerm)
                ->orLike('u.last_name', $searchTerm)
                ->groupEnd()
                ->orderBy('p.title_number', 'ASC')
                ->get()
                ->getResultArray();

            // Process properties to add owner name
            foreach ($properties as &$property) {
                $property['owner_name'] = trim(($property['first_name'] ?? '') . ' ' . ($property['last_name'] ?? ''));
                unset($property['first_name'], $property['last_name']);
            }

            return $this->response->setJSON([
                'success' => true,
                'properties' => $properties
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'searchProperties error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Search failed: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Save lot plotting data
     */
    public function saveLotPlotting()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setStatusCode(403);
            }

            $input = $this->request->getJSON(true) ?: $this->request->getPost();

            // Validation rules
            $rules = [
                'title_number' => 'required|max_length[100]',
                'lot_number' => 'required|max_length[50]',
                'block_number' => 'required|max_length[50]',
                'property_type' => 'required|in_list[residential,commercial,industrial,agricultural,institutional,other]',
                'coordinates' => 'permit_empty|string'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ])->setStatusCode(400);
            }

            // Check if property already exists
            $existingProperty = $this->propertyModel->where('title_number', $input['title_number'])->first();
            if ($existingProperty) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property with this title number already exists'
                ])->setStatusCode(400);
            }

            // Create new property
            $propertyData = [
                'user_id' => $this->session->get('user_id'),
                'title_number' => $input['title_number'],
                'lot_no' => $input['lot_number'],
                'block_no' => $input['block_number'],
                'property_type' => $input['property_type'],
                'status' => 'active',
                'full_address' => $input['address'] ?? '',
                'land_area' => $input['land_area'] ?? 0,
                'coordinates' => $input['coordinates'] ?? null
            ];

            $propertyId = $this->propertyModel->insert($propertyData);

            if ($propertyId) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Lot plotted successfully',
                    'property_id' => $propertyId
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save lot'
                ])->setStatusCode(500);
            }
        } catch (\Throwable $e) {
            log_message('error', 'saveLotPlotting error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save lot: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Delete a transaction
     */
    public function deleteTransaction($transactionId = null)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            // Get transaction ID and check for admin override
            $input = $this->request->getJSON();
            $adminOverride = false;
            $pinVerified = false;

            if (!$transactionId) {
                $transactionId = $input->transaction_id ?? $this->request->getPost('transaction_id') ?? $this->request->getGet('transaction_id');
            }

            // Check for admin override (PIN verification) 
            if ($input) {
                $adminOverride = $input->admin_override ?? false;
                $pinVerified = $input->pin_verified ?? false;
            }

            if (!$transactionId) {
                return $this->response->setJSON(['success' => false, 'message' => 'Transaction ID is required'])->setStatusCode(400);
            }

            $assessorId = $this->session->get('user_id');

            // Check if transaction exists - different logic for admin override
            if ($adminOverride && $pinVerified) {
                // Admin override: allow deletion of any transaction (including unassigned)
                $transaction = $this->db->table('transactions')
                    ->where('id', $transactionId)
                    ->get()
                    ->getRowArray();

                if (!$transaction) {
                    // Also check applications table for guest transactions
                    $transaction = $this->db->table('applications')
                        ->where('id', $transactionId)
                        ->get()
                        ->getRowArray();

                    if (!$transaction) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Transaction not found'])->setStatusCode(404);
                    }

                    // Delete from applications table
                    $this->db->transStart();

                    // Delete the application
                    $this->db->table('applications')
                        ->where('id', $transactionId)
                        ->delete();

                    $this->db->transComplete();

                    if ($this->db->transStatus() === FALSE) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete transaction'])->setStatusCode(500);
                    }

                    return $this->response->setJSON(['success' => true, 'message' => 'Transaction deleted successfully']);
                }
            } else {
                // Normal operation: only allow deletion of transactions assigned to current assessor
                $transaction = $this->db->table('transactions')
                    ->where('id', $transactionId)
                    ->where('assigned_to', $assessorId)
                    ->get()
                    ->getRowArray();

                if (!$transaction) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Transaction not found or not assigned to you'])->setStatusCode(404);
                }
            }

            // Start transaction for data integrity
            $this->db->transStart();

            // Delete related assessments first
            $this->db->table('assessments')
                ->where('transaction_id', $transactionId)
                ->delete();

            // Delete related documents
            $this->db->table('documents')
                ->where('transaction_id', $transactionId)
                ->delete();

            // Delete the transaction
            $this->db->table('transactions')
                ->where('id', $transactionId)
                ->delete();

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete transaction'])->setStatusCode(500);
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Transaction deleted successfully']);
        } catch (\Exception $e) {
            log_message('error', 'Delete transaction error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'An error occurred while deleting the transaction'])->setStatusCode(500);
        }
    }

    /**
     * Bulk update transaction status
     */
    public function bulkUpdateStatus()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $input = $this->request->getJSON();

            if (!$input) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid request data'])->setStatusCode(400);
            }

            $transactionIds = $input->transaction_ids ?? [];
            $newStatus = $input->new_status ?? null;
            $newPriority = $input->new_priority ?? null;
            $remarks = $input->remarks ?? null;
            $adminOverride = $input->admin_override ?? false;
            $pinVerified = $input->pin_verified ?? false;

            if (empty($transactionIds)) {
                return $this->response->setJSON(['success' => false, 'message' => 'No transaction IDs provided'])->setStatusCode(400);
            }

            if (!$newStatus) {
                return $this->response->setJSON(['success' => false, 'message' => 'New status is required'])->setStatusCode(400);
            }

            // Validate status
            $validStatuses = ['pending', 'processing', 'approved', 'completed', 'rejected', 'on_hold'];
            if (!in_array($newStatus, $validStatuses)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid status provided'])->setStatusCode(400);
            }

            // Validate priority if provided
            if ($newPriority && !in_array($newPriority, ['low', 'normal', 'high', 'urgent'])) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid priority provided'])->setStatusCode(400);
            }

            $assessorId = $this->session->get('user_id');
            $updatedCount = 0;
            $errors = [];

            // Start transaction for data integrity
            try {
                $this->db->transStart();
            } catch (\Exception $e) {
                log_message('error', 'Failed to start database transaction: ' . $e->getMessage());
                return $this->response->setJSON(['success' => false, 'message' => 'Database connection error'])->setStatusCode(500);
            }

            foreach ($transactionIds as $transactionId) {
                try {
                    $updated = false;

                    if ($adminOverride && $pinVerified) {
                        // Admin override: allow updating any transaction (including unassigned)
                        log_message('info', "Using admin override for transaction update $transactionId");

                        $transaction = $this->db->table('transactions')
                            ->where('id', $transactionId)
                            ->get()
                            ->getRowArray();

                        if ($transaction) {
                            // Update transaction status
                            $updateData = ['status' => $newStatus];

                            // Update priority if provided
                            if ($newPriority) {
                                $updateData['priority'] = $newPriority;
                            }

                            $this->db->table('transactions')
                                ->where('id', $transactionId)
                                ->update($updateData);

                            // Send notification to property owner if status changed
                            if ($newStatus !== $transaction['status']) {
                                $this->notificationService->transactionStatusUpdated(
                                    $transaction['user_id'],
                                    $transaction['transaction_code'] ?? "TXN-{$transactionId}",
                                    $newStatus,
                                    $transactionId
                                );
                            }

                            $updated = true;
                            log_message('info', "Transaction $transactionId updated successfully with admin override");
                        } else {
                            $errors[] = "Transaction ID $transactionId: Not found";
                            continue;
                        }
                    } else {
                        // Normal operation: only allow updating transactions assigned to current assessor
                        $transaction = $this->db->table('transactions')
                            ->where('id', $transactionId)
                            ->where('assigned_to', $assessorId)
                            ->get()
                            ->getRowArray();

                        if (!$transaction) {
                            $errors[] = "Transaction ID $transactionId: Not found or not assigned to you";
                            continue;
                        }

                        // Update transaction status
                        $updateData = ['status' => $newStatus];

                        // Update priority if provided
                        if ($newPriority) {
                            $updateData['priority'] = $newPriority;
                        }

                        $this->db->table('transactions')
                            ->where('id', $transactionId)
                            ->update($updateData);

                        // Send notification to property owner if status changed
                        if ($newStatus !== $transaction['status']) {
                            $this->notificationService->transactionStatusUpdated(
                                $transaction['user_id'],
                                $transaction['transaction_code'] ?? "TXN-{$transactionId}",
                                $newStatus,
                                $transactionId
                            );
                        }

                        $updated = true;
                    }

                    if ($updated) {
                        // Log for debugging
                        log_message('info', "Processing transaction ID: $transactionId, New status: $newStatus");

                        // Log the status change (optional - table might not exist)
                        if ($this->db->tableExists('transaction_logs')) {
                            try {
                                $logData = [
                                    'transaction_id' => $transactionId,
                                    'assessor_id' => $assessorId,
                                    'action' => 'bulk_status_update',
                                    'old_status' => $transaction['status'],
                                    'new_status' => $newStatus,
                                    'old_priority' => $transaction['priority'],
                                    'new_priority' => $newPriority,
                                    'remarks' => $remarks,
                                    'created_at' => date('Y-m-d H:i:s')
                                ];

                                $this->db->table('transaction_logs')->insert($logData);
                            } catch (\Exception $e) {
                                // Log table might not exist or have different structure, continue without logging
                                log_message('info', 'Transaction logging not available: ' . $e->getMessage());
                            }
                        } else {
                            log_message('info', 'Transaction logs table does not exist, skipping logging');
                        }

                        $updatedCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Transaction ID $transactionId: " . $e->getMessage();
                    log_message('error', "Bulk update error for transaction $transactionId: " . $e->getMessage());
                }
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON(['success' => false, 'message' => 'Database transaction failed'])->setStatusCode(500);
            }

            $response = [
                'success' => true,
                'updated_count' => $updatedCount,
                'total_requested' => count($transactionIds),
                'message' => "Successfully updated $updatedCount out of " . count($transactionIds) . " transactions"
            ];

            if (!empty($errors)) {
                $response['errors'] = $errors;
                $response['message'] .= '. Some transactions failed to update.';
            }

            return $this->response->setJSON($response);
        } catch (\Exception $e) {
            log_message('error', 'Bulk update status error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'An error occurred while updating transactions'])->setStatusCode(500);
        }
    }

    /**
     * Bulk delete transactions
     */
    public function bulkDeleteTransactions()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        try {
            $input = $this->request->getJSON();

            if (!$input) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid request data'])->setStatusCode(400);
            }

            $transactionIds = $input->transaction_ids ?? [];
            $adminOverride = $input->admin_override ?? false;
            $pinVerified = $input->pin_verified ?? false;

            if (empty($transactionIds)) {
                return $this->response->setJSON(['success' => false, 'message' => 'No transaction IDs provided'])->setStatusCode(400);
            }

            $assessorId = $this->session->get('user_id');

            // Debug logging
            log_message('info', "Bulk delete request - IDs: " . json_encode($transactionIds) . ", Admin Override: " . ($adminOverride ? 'true' : 'false') . ", PIN Verified: " . ($pinVerified ? 'true' : 'false') . ", Current Assessor ID: $assessorId");

            $deletedCount = 0;
            $errors = [];

            // Start database transaction
            $this->db->transStart();

            foreach ($transactionIds as $transactionId) {
                try {
                    $deleted = false;

                    if ($adminOverride && $pinVerified) {
                        // Admin override: allow deletion of any transaction (including unassigned)
                        log_message('info', "Using admin override for transaction $transactionId");

                        // First try transactions table
                        $transaction = $this->db->table('transactions')
                            ->where('id', $transactionId)
                            ->get()
                            ->getRowArray();

                        if ($transaction) {
                            log_message('info', "Found transaction $transactionId in transactions table, assigned to: " . ($transaction['assigned_to'] ?? 'null'));
                            // Delete related records first
                            $this->db->table('assessments')->where('transaction_id', $transactionId)->delete();
                            $this->db->table('documents')->where('transaction_id', $transactionId)->delete();

                            // Delete the transaction
                            $this->db->table('transactions')->where('id', $transactionId)->delete();
                            $deleted = true;
                        } else {
                            // Try applications table
                            $application = $this->db->table('applications')
                                ->where('id', $transactionId)
                                ->get()
                                ->getRowArray();

                            if ($application) {
                                log_message('info', "Found transaction $transactionId in applications table");
                                // Delete the application
                                $this->db->table('applications')->where('id', $transactionId)->delete();
                                $deleted = true;
                            } else {
                                log_message('info', "Transaction $transactionId not found in either table");
                            }
                        }
                    } else {
                        // Normal operation: only allow deletion of transactions assigned to current assessor
                        log_message('info', "Using normal operation for transaction $transactionId, current assessor: $assessorId");
                        $transaction = $this->db->table('transactions')
                            ->where('id', $transactionId)
                            ->where('assigned_to', $assessorId)
                            ->get()
                            ->getRowArray();

                        if ($transaction) {
                            log_message('info', "Found assigned transaction $transactionId");
                            // Delete related records first
                            $this->db->table('assessments')->where('transaction_id', $transactionId)->delete();
                            $this->db->table('documents')->where('transaction_id', $transactionId)->delete();

                            // Delete the transaction
                            $this->db->table('transactions')->where('id', $transactionId)->delete();
                            $deleted = true;
                        } else {
                            log_message('info', "Transaction $transactionId not assigned to current assessor or not found");
                        }
                    }

                    if ($deleted) {
                        $deletedCount++;
                        log_message('info', "Transaction ID $transactionId deleted successfully by assessor $assessorId");
                    } else {
                        $errors[] = "Transaction ID $transactionId: Not found or not authorized to delete";
                    }
                } catch (\Exception $e) {
                    $errors[] = "Transaction ID $transactionId: " . $e->getMessage();
                    log_message('error', "Error deleting transaction $transactionId: " . $e->getMessage());
                }
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON(['success' => false, 'message' => 'Database transaction failed'])->setStatusCode(500);
            }

            $response = [
                'success' => true,
                'deleted_count' => $deletedCount,
                'total_requested' => count($transactionIds),
                'message' => "Successfully deleted $deletedCount out of " . count($transactionIds) . " transactions"
            ];

            if (!empty($errors)) {
                $response['errors'] = $errors;
                $response['message'] .= '. Some transactions failed to delete.';
            }

            return $this->response->setJSON($response);
        } catch (\Exception $e) {
            log_message('error', 'Bulk delete transactions error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'An error occurred while deleting transactions'])->setStatusCode(500);
        }
    }
}
