<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'transaction_code',
        'reference_number',
        'transaction_type',
        'sub_transaction',
        'owner_name',
        'tax_declaration_nos',
        'title_number',
        'unit_no',
        'lot_no',
        'block_no',
        'street',
        'location',
        'barangay',
        'cert_types',
        'cert_copies',
        'traceback_year',
        'names_to_search',
        'requestor_name',
        'requestor_address',
        'contact_number',
        'email_address',
        'purpose',
        'requirements',
        'status',
        'priority',
        'assigned_to',
        'estimated_completion',
        'actual_completion',
        'processed_at',
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    protected $validationRules = [
        'transaction_code' => 'required|max_length[50]|is_unique[transactions.transaction_code]',
        'transaction_type' => 'required|max_length[50]',
        'user_id' => 'permit_empty|integer',
        'priority' => 'permit_empty|in_list[low,normal,high,urgent]'
    ];

    protected $validationMessages = [
        'transaction_code' => [
            'required' => 'Transaction code is required',
            'is_unique' => 'Transaction code already exists'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['beforeInsert'];
    protected $afterInsert = ['afterInsert'];
    protected $beforeUpdate = ['beforeUpdate'];
    protected $afterUpdate = ['afterUpdate'];

    /**
     * Generate unique transaction code
     */
    public function generateTransactionCode(): string
    {
        $prefix = 'TXN-' . date('Y') . '-';
        $lastTransaction = $this->orderBy('id', 'DESC')->first();

        if ($lastTransaction) {
            $lastCode = $lastTransaction['transaction_code'];
            $lastNumber = (int) str_replace($prefix, '', $lastCode);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Get transaction by code
     */
    public function getByTransactionCode(string $code): ?array
    {
        return $this->where('transaction_code', $code)->first();
    }

    /**
     * Get user transactions
     */
    public function getUserTransactions(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get transactions by status
     */
    public function getByStatus(string $status): array
    {
        return $this->where('status', $status)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }



    protected function beforeInsert(array $data): array
    {
        if (!isset($data['data']['transaction_code'])) {
            $data['data']['transaction_code'] = $this->generateTransactionCode();
        }
        return $data;
    }

    protected function afterInsert(array $data): array
    {
        // Transaction history logging temporarily disabled to prevent errors
        // TODO: Fix transaction history logging
        log_message('info', "Transaction created successfully with ID: {$data['id']}");
        return $data;
    }

    protected function beforeUpdate(array $data): array
    {
        return $data;
    }

    protected function afterUpdate(array $data): array
    {
        // Transaction history logging temporarily disabled
        log_message('info', "Transaction updated");
        return $data;
    }

    private function logTransactionHistory(int $transactionId, string $action, ?string $previousStatus, string $description): void
    {
        try {
            $historyModel = new \App\Models\TransactionHistoryModel();
            $historyData = [
                'transaction_id' => $transactionId,
                'user_id' => session()->get('user_id') ?? 1,
                'action' => $action,
                'previous_status' => $previousStatus,
                'description' => $description,
                'ip_address' => service('request')->getIPAddress(),
                'user_agent' => service('request')->getUserAgent()->getAgentString()
            ];

            $historyModel->insert($historyData);
        } catch (\Exception $e) {
            log_message('error', 'Transaction history logging failed: ' . $e->getMessage());
        }
    }

    /**
     * Get transactions assigned to a specific assessor with filters
     */
    public function getAssignedTransactions(int $assessorId, string $status = null, int $limit = null, int $offset = 0, string $priority = null, string $type = null, string $search = null): array
    {
        $builder = $this->where('assigned_to', $assessorId);

        if ($status) {
            $builder = $builder->where('status', $status);
        }

        if ($priority) {
            $builder = $builder->where('priority', $priority);
        }

        if ($type) {
            $builder = $builder->where('transaction_type', $type);
        }

        if ($search) {
            $builder = $builder->groupStart()
                ->like('transaction_code', $search)
                ->orLike('owner_name', $search)
                ->orLike('requestor_name', $search)
                ->orLike('tax_declaration_nos', $search)
                ->groupEnd();
        }

        return $builder->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get count of assigned transactions with filters
     */
    public function getAssignedTransactionsCount(int $assessorId, string $status = null, string $priority = null, string $type = null, string $search = null): int
    {
        $builder = $this->where('assigned_to', $assessorId);

        if ($status) {
            $builder = $builder->where('status', $status);
        }

        if ($priority) {
            $builder = $builder->where('priority', $priority);
        }

        if ($type) {
            $builder = $builder->where('transaction_type', $type);
        }

        if ($search) {
            $builder = $builder->groupStart()
                ->like('transaction_code', $search)
                ->orLike('owner_name', $search)
                ->orLike('requestor_name', $search)
                ->orLike('tax_declaration_nos', $search)
                ->groupEnd();
        }

        return $builder->countAllResults();
    }

    /**
     * Get transaction by ID with enhanced data
     */
    public function getTransactionById(int $id): ?array
    {
        $transaction = $this->find($id);

        if ($transaction) {
            // Get owner information
            $userModel = new \App\Models\UserModel();
            $owner = $userModel->find($transaction['user_id']);
            $transaction['owner_info'] = $owner;

            // Get assigned assessor information
            if ($transaction['assigned_to']) {
                $assessor = $userModel->find($transaction['assigned_to']);
                $transaction['assessor_info'] = $assessor;
            }
        }

        return $transaction;
    }

    /**
     * Get transaction documents
     */
    public function getTransactionDocuments(int $transactionId): array
    {
        $documentModel = new \App\Models\DocumentModel();
        return $documentModel->where('transaction_id', $transactionId)->findAll();
    }

    /**
     * Get transaction history
     */
    public function getTransactionHistory(int $transactionId): array
    {
        $historyModel = new \App\Models\TransactionHistoryModel();
        return $historyModel->where('transaction_id', $transactionId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get pending transactions (unassigned)
     */
    public function getPendingTransactions(int $limit = null, int $offset = 0, string $type = null, string $priority = null): array
    {
        $builder = $this->where('assigned_to', null);

        if ($type) {
            $builder = $builder->where('transaction_type', $type);
        }

        if ($priority) {
            $builder = $builder->where('priority', $priority);
        }

        return $builder->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get count of pending transactions
     */
    public function getPendingTransactionsCount(string $type = null, string $priority = null): int
    {
        $builder = $this->where('assigned_to', null);

        if ($type) {
            $builder = $builder->where('transaction_type', $type);
        }

        if ($priority) {
            $builder = $builder->where('priority', $priority);
        }

        return $builder->countAllResults();
    }

    /**
     * Get transaction types
     */
    public function getTransactionTypes(): array
    {
        return $this->distinct()
            ->select('transaction_type')
            ->where('transaction_type IS NOT NULL')
            ->findAll();
    }

    /**
     * Update transaction status with assessor info
     */
    public function updateStatus(int $id, string $status, string $remarks = null, int $assessorId = null): bool
    {
        $data = [
            'status' => $status,
            'processed_at' => date('Y-m-d H:i:s')
        ];

        if ($remarks) {
            $data['remarks'] = $remarks;
        }

        if ($status === 'completed') {
            $data['actual_completion'] = date('Y-m-d H:i:s');
        }

        $result = $this->update($id, $data);

        if ($result && $assessorId) {
            // Log the status change
            $this->logTransactionHistory($id, 'status_updated', null, "Status updated to {$status} by assessor");
        }

        return $result;
    }

    /**
     * Get transaction statistics for assessor
     */
    public function getAssessorStats(int $assessorId): array
    {
        // Total assigned
        $total = $this->where('assigned_to', $assessorId)->countAllResults(false);

        // Pending
        $pending = $this->where('assigned_to', $assessorId)
            ->where('status', 'pending')
            ->countAllResults(false);

        // Processing
        $processing = $this->where('assigned_to', $assessorId)
            ->where('status', 'processing')
            ->countAllResults(false);

        // Completed
        $completed = $this->where('assigned_to', $assessorId)
            ->where('status', 'completed')
            ->countAllResults(false);

        // Urgent
        $urgent = $this->where('assigned_to', $assessorId)
            ->where('priority', 'urgent')
            ->countAllResults(false);

        return [
            'total' => $total,
            'pending' => $pending,
            'processing' => $processing,
            'completed' => $completed,
            'urgent' => $urgent
        ];
    }
}
