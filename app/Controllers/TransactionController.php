<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class TransactionController extends BaseController
{
    protected $transactionModel;
    protected $userModel;
    protected $notificationModel;
    protected $auditLogModel;
    protected $session;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->userModel = new UserModel();
        $this->notificationModel = new NotificationModel();
        $this->session = \Config\Services::session();
        $this->auditLogModel = new AuditLogModel();
    }

    /**
     * Get all transactions with pagination and filters
     */
    public function getTransactions()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $assessorId = session()->get('user_id');
        $page = $this->request->getGet('page') ?? 1;
        $limit = $this->request->getGet('limit') ?? 10;
        $status = $this->request->getGet('status');
        $priority = $this->request->getGet('priority');
        $type = $this->request->getGet('type');
        $search = $this->request->getGet('search');

        try {
            // Debug information
            log_message('info', "Fetching transactions for assessor: $assessorId");

            $transactions = $this->transactionModel->getAssignedTransactions(
                $assessorId,
                $status,
                $limit,
                ($page - 1) * $limit,
                $priority,
                $type,
                $search
            );

            $total = $this->transactionModel->getAssignedTransactionsCount(
                $assessorId,
                $status,
                $priority,
                $type,
                $search
            );

            $stats = $this->getTransactionStats($assessorId);

            log_message('info', "Found $total transactions, returning " . count($transactions) . " for page $page");

            return $this->response->setJSON([
                'success' => true,
                'data' => $transactions,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'total_pages' => ceil($total / $limit)
                ],
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getTransactions: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching transactions: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction details by ID
     */
    public function getTransaction($id)
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        try {
            $transaction = $this->transactionModel->getTransactionById($id);

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ]);
            }

            // Get related data
            $owner = $this->userModel->getUser($transaction['owner_id']);
            $documents = $this->transactionModel->getTransactionDocuments($id);
            $history = $this->transactionModel->getTransactionHistory($id);

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'transaction' => $transaction,
                    'owner' => $owner,
                    'documents' => $documents,
                    'history' => $history
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching transaction: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update transaction status
     */
    public function updateStatus()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $transactionId = $this->request->getPost('transaction_id');
        $status = $this->request->getPost('status');
        $remarks = $this->request->getPost('remarks');
        $assessorId = session()->get('user_id');

        if (!$transactionId || !$status) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction ID and status are required'
            ]);
        }

        try {
            $result = $this->transactionModel->updateStatus($transactionId, $status, $remarks, $assessorId);

            if ($result) {
                // Audit log
                $this->auditLogModel->logWithRequestContext(
                    (int) $assessorId,
                    'update',
                    'transactions',
                    (int) $transactionId,
                    null,
                    ['status' => $status, 'remarks' => $remarks],
                    ['status', 'remarks'],
                    "Transaction status set to {$status}",
                    'medium',
                    'data_modification',
                    ['action' => 'transaction_status_update']
                );

                // Create notification for property owner
                $transaction = $this->transactionModel->getTransactionById($transactionId);
                if ($transaction) {
                    $this->notificationModel->createNotification([
                        'user_id' => $transaction['owner_id'],
                        'title' => 'Transaction Status Updated',
                        'message' => "Your transaction {$transaction['transaction_code']} status has been updated to {$status}",
                        'type' => 'transaction_update',
                        'related_id' => $transactionId
                    ]);
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Transaction status updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update transaction status'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating transaction: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Assign transaction to assessor
     */
    public function assignTransaction()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $transactionId = $this->request->getPost('transaction_id');
        $assessorId = session()->get('user_id');

        if (!$transactionId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Transaction ID is required'
            ]);
        }

        try {
            $result = $this->transactionModel->assignToAssessor($transactionId, $assessorId);

            if ($result) {
                // Audit log
                $this->auditLogModel->logWithRequestContext(
                    (int) $assessorId,
                    'update',
                    'transactions',
                    (int) $transactionId,
                    null,
                    ['assigned_to' => $assessorId],
                    ['assigned_to'],
                    'Assigned transaction to assessor',
                    'low',
                    'authorization',
                    ['action' => 'transaction_assign']
                );
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Transaction assigned successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to assign transaction'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error assigning transaction: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction statistics
     */
    public function getStats()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $assessorId = session()->get('user_id');

        try {
            $stats = $this->getTransactionStats($assessorId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching statistics: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get pending transactions (unassigned)
     */
    public function getPendingTransactions()
    {
        // Check if user is logged in and is an assessor
        if (!session()->get('user_id') || session()->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $page = $this->request->getGet('page') ?? 1;
        $limit = $this->request->getGet('limit') ?? 10;
        $type = $this->request->getGet('type');
        $priority = $this->request->getGet('priority');

        try {
            $transactions = $this->transactionModel->getPendingTransactions(
                $limit,
                ($page - 1) * $limit,
                $type,
                $priority
            );

            $total = $this->transactionModel->getPendingTransactionsCount($type, $priority);

            return $this->response->setJSON([
                'success' => true,
                'data' => $transactions,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'total_pages' => ceil($total / $limit)
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching pending transactions: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction types
     */
    public function getTransactionTypes()
    {
        try {
            $types = $this->transactionModel->getTransactionTypes();

            return $this->response->setJSON([
                'success' => true,
                'data' => $types
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching transaction types: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction priorities
     */
    public function getTransactionPriorities()
    {
        try {
            $priorities = [
                ['value' => 'low', 'label' => 'Low'],
                ['value' => 'normal', 'label' => 'Normal'],
                ['value' => 'high', 'label' => 'High'],
                ['value' => 'urgent', 'label' => 'Urgent']
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $priorities
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching priorities: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Test method to check API connectivity
     */
    public function test()
    {
        try {
            $sessionData = [
                'user_id' => session()->get('user_id'),
                'role' => session()->get('role'),
                'logged_in' => session()->get('logged_in')
            ];

            $dbTest = $this->transactionModel->countAllResults();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'API is working',
                'session' => $sessionData,
                'total_transactions' => $dbTest
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'API Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction statistics for assessor
     */
    private function getTransactionStats($assessorId)
    {
        $stats = $this->transactionModel->getAssessorStats($assessorId);

        return [
            'pending' => $stats['pending'] ?? 0,
            'processing' => $stats['processing'] ?? 0,
            'completed' => $stats['completed'] ?? 0,
            'urgent' => $stats['urgent'] ?? 0,
            'total' => $stats['total'] ?? 0
        ];
    }

    /**
     * Create new transaction (for property owners)
     */
    public function create()
    {
        // Check if user is logged in and is a property owner
        if (!session()->get('user_id') || session()->get('role') !== 'owner') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access']);
        }

        $userId = session()->get('user_id');

        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'transaction_type' => 'required|in_list[assessment,certification,no_property]',
            'service' => 'required',
            'purpose' => 'required',
            'contact_number' => 'required|regex_match[/^[0-9]{11}$/]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validation->getErrors()
            ]);
        }

        $transactionType = $this->request->getPost('transaction_type');
        $service = $this->request->getPost('service');
        $purpose = $this->request->getPost('purpose');
        $contactNumber = $this->request->getPost('contact_number');

        // Map service to transaction details
        $serviceData = $this->getServiceData($service);
        if (!$serviceData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid service selected']);
        }

        try {
            // Generate transaction code
            $transactionCode = $this->generateTransactionCode($transactionType);

            // Prepare transaction data
            $transactionData = [
                'transaction_code' => $transactionCode,
                'user_id' => $userId,
                'transaction_type' => $transactionType,
                'sub_transaction' => $service,
                'purpose' => $purpose,
                'contact_number' => $contactNumber,
                'processing_fee' => $serviceData['fee'],
                'estimated_processing_time' => $serviceData['processingTime'],
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Insert transaction
            $transactionId = $this->transactionModel->insert($transactionData);

            if ($transactionId) {
                // Audit log
                $this->auditLogModel->logWithRequestContext(
                    (int) $userId,
                    'create',
                    'transactions',
                    (int) $transactionId,
                    null,
                    $transactionData,
                    array_keys($transactionData),
                    'Created new transaction',
                    'medium',
                    'data_modification',
                    ['action' => 'transaction_create']
                );
                // Create notification
                $this->notificationModel->insert([
                    'user_id' => $userId,
                    'title' => 'Transaction Submitted',
                    'message' => "Your transaction request ({$transactionCode}) has been submitted successfully.",
                    'type' => 'success',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Transaction submitted successfully',
                    'transaction_code' => $transactionCode,
                    'transaction_id' => $transactionId
                ]);
            } else {
                throw new \Exception('Failed to create transaction');
            }

        } catch (\Exception $e) {
            log_message('error', 'Transaction creation error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error creating transaction: ' . $e->getMessage()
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

    /**
     * Generate transaction code
     */
    private function generateTransactionCode($type)
    {
        $prefix = strtoupper(substr($type, 0, 3));
        $year = date('Y');
        $month = date('m');
        $day = date('d');

        // Get next sequence number
        $count = $this->transactionModel
            ->where('transaction_code LIKE', $prefix . $year . $month . $day . '%')
            ->countAllResults();

        $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $year . $month . $day . $sequence;
    }
}