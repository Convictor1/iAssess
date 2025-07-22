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
        return [
            'transactions' => $this->transactionModel->getAssessorStats($assessorId),
            'appointments' => $this->appointmentModel->getAssessorAppointmentStats($assessorId),
            'assessments' => $this->assessmentModel->getAssessorAssessmentStats($assessorId)
        ];
    }

    /**
     * Get property owners overview for assessor dashboard
     */
    private function getPropertyOwnersOverview($assessorId)
    {
        try {
            // Get property owners with assigned transactions/appointments
            $ownersQuery = $this->db->table('users u')
                ->select('u.id, u.firstname, u.lastname, u.email, u.phone, 
                         COUNT(DISTINCT t.id) as total_transactions,
                         COUNT(DISTINCT a.id) as total_appointments,
                         COUNT(DISTINCT p.id) as total_properties,
                         MAX(t.created_at) as last_transaction_date,
                         MAX(a.created_at) as last_appointment_date')
                ->join('transactions t', 't.user_id = u.id AND t.assigned_to = ' . $assessorId, 'left')
                ->join('appointments a', 'a.user_id = u.id AND a.assigned_to = ' . $assessorId, 'left')
                ->join('properties p', 'p.user_id = u.id', 'left')
                ->where('u.role', 'owner')
                ->groupBy('u.id')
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
            $owners = $this->db->table('users u')
                ->select('u.id, u.firstname, u.lastname, u.email, u.phone, u.created_at,
                         COUNT(DISTINCT t.id) as total_transactions,
                         COUNT(DISTINCT a.id) as total_appointments,
                         COUNT(DISTINCT p.id) as total_properties,
                         SUM(CASE WHEN t.status = "pending" THEN 1 ELSE 0 END) as pending_transactions,
                         SUM(CASE WHEN t.status = "in_progress" THEN 1 ELSE 0 END) as active_transactions,
                         SUM(CASE WHEN a.status = "pending" THEN 1 ELSE 0 END) as pending_appointments')
                ->join('transactions t', 't.user_id = u.id AND t.assigned_to = ' . $assessorId, 'left')
                ->join('appointments a', 'a.user_id = u.id AND a.assigned_to = ' . $assessorId, 'left')
                ->join('properties p', 'p.user_id = u.id', 'left')
                ->where('u.role', 'owner')
                ->groupBy('u.id')
                ->having('total_transactions > 0 OR total_appointments > 0')
                ->orderBy('u.lastname', 'ASC')
                ->get()->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'data' => $owners
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting assigned property owners: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get property owners'
            ]);
        }
    }

    // Transactions
    public function getTransactions()
    {
        $assessorId = $this->session->get('user_id');
        $transactions = $this->transactionModel->getAssignedTransactions($assessorId);
        return $this->response->setJSON(['success' => true, 'data' => $transactions]);
    }

    public function updateTransactionStatus()
    {
        $id = $this->request->getPost('transaction_id');
        $status = $this->request->getPost('status');
        $remarks = $this->request->getPost('remarks');
        $result = $this->transactionModel->updateStatus($id, $status, $remarks);
        return $this->response->setJSON(['success' => $result]);
    }

    // Appointments
    public function getAppointments()
    {
        $assessorId = $this->session->get('user_id');
        $appointments = $this->appointmentModel->getAssignedAppointments($assessorId);
        return $this->response->setJSON(['success' => true, 'data' => $appointments]);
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

        return view('public/enhanced_tax_mapping', $data);
    }
}