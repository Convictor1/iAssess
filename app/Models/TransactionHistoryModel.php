<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionHistoryModel extends Model
{
    protected $table = 'transaction_history';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'transaction_id',
        'user_id',
        'action',
        'previous_status',
        'new_status',
        'description',
        'changed_fields',
        'metadata',
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false; // No updated_at field

    protected $validationRules = [
        'transaction_id' => 'required|integer',
        'user_id' => 'required|integer',
        'action' => 'required|in_list[created,updated,assigned,status_changed,document_added,document_verified,completed,cancelled]'
    ];

    protected $validationMessages = [
        'transaction_id' => [
            'required' => 'Transaction ID is required',
            'integer' => 'Transaction ID must be a valid integer'
        ],
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'User ID must be a valid integer'
        ],
        'action' => [
            'required' => 'Action is required'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['beforeInsert'];

    /**
     * Get transaction history
     */
    public function getTransactionHistory(int $transactionId): array
    {
        return $this->select('transaction_history.*, users.firstname, users.lastname')
            ->join('users', 'users.user_id = transaction_history.user_id', 'left')
            ->where('transaction_id', $transactionId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get user activity history
     */
    public function getUserHistory(int $userId, int $limit = 50): array
    {
        return $this->select('transaction_history.*, transactions.transaction_code')
            ->join('transactions', 'transactions.id = transaction_history.transaction_id', 'left')
            ->where('transaction_history.user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Log transaction action
     */
    public function logAction(int $transactionId, int $userId, string $action, array $data = []): bool
    {
        $logData = [
            'transaction_id' => $transactionId,
            'user_id' => $userId,
            'action' => $action,
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => service('request')->getUserAgent()->getAgentString()
        ];

        // Add optional data
        if (isset($data['previous_status'])) {
            $logData['previous_status'] = $data['previous_status'];
        }
        if (isset($data['new_status'])) {
            $logData['new_status'] = $data['new_status'];
        }
        if (isset($data['description'])) {
            $logData['description'] = $data['description'];
        }
        if (isset($data['changed_fields'])) {
            $logData['changed_fields'] = json_encode($data['changed_fields']);
        }
        if (isset($data['metadata'])) {
            $logData['metadata'] = json_encode($data['metadata']);
        }

        return $this->insert($logData);
    }

    /**
     * Log status change
     */
    public function logStatusChange(int $transactionId, int $userId, string $previousStatus, string $newStatus, string $description = null): bool
    {
        return $this->logAction($transactionId, $userId, 'status_changed', [
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'description' => $description ?? "Status changed from {$previousStatus} to {$newStatus}"
        ]);
    }

    /**
     * Log assignment change
     */
    public function logAssignment(int $transactionId, int $userId, int $assignedTo, string $description = null): bool
    {
        return $this->logAction($transactionId, $userId, 'assigned', [
            'description' => $description ?? "Transaction assigned to user ID: {$assignedTo}",
            'metadata' => ['assigned_to' => $assignedTo]
        ]);
    }

    /**
     * Log document action
     */
    public function logDocumentAction(int $transactionId, int $userId, string $action, int $documentId, string $description = null): bool
    {
        return $this->logAction($transactionId, $userId, $action, [
            'description' => $description ?? "Document action: {$action}",
            'metadata' => ['document_id' => $documentId]
        ]);
    }

    /**
     * Get activity statistics
     */
    public function getActivityStats(int $userId = null, string $startDate = null, string $endDate = null): array
    {
        $builder = $this->select('action, COUNT(*) as count')
            ->groupBy('action');

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }

        if ($endDate) {
            $builder->where('created_at <=', $endDate);
        }

        $results = $builder->findAll();

        $stats = [];
        foreach ($results as $result) {
            $stats[$result['action']] = $result['count'];
        }

        return $stats;
    }

    protected function beforeInsert(array $data): array
    {
        // Ensure IP address and user agent are captured
        if (!isset($data['data']['ip_address']) && empty($data['data']['ip_address'])) {
            $data['data']['ip_address'] = service('request')->getIPAddress();
        }
        if (!isset($data['data']['user_agent']) && empty($data['data']['user_agent'])) {
            $data['data']['user_agent'] = service('request')->getUserAgent()->getAgentString();
        }

        return $data;
    }
}
