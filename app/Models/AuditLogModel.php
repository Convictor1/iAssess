<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'action',
        'table_name',
        'record_id',
        'old_values',
        'new_values',
        'affected_columns',
        'description',
        'severity',
        'category',
        'ip_address',
        'user_agent',
        'request_method',
        'request_url',
        'session_id',
        'metadata'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = null; // Audit logs are never updated

    protected $validationRules = [
        'user_id' => 'required|integer',
        'table_name' => 'permit_empty|max_length[100]',
        'action' => 'required|in_list[create,read,update,delete,login,logout]',
        'severity' => 'permit_empty|in_list[low,medium,high,critical]',
        'category' => 'permit_empty|in_list[authentication,authorization,data_modification,system_access,configuration,security]',
        'ip_address' => 'permit_empty|max_length[45]',
        'request_method' => 'permit_empty|max_length[10]',
        'request_url' => 'permit_empty|max_length[500]',
        'session_id' => 'permit_empty|max_length[128]'
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'Invalid user ID'
        ],
        'table_name' => [
            'required' => 'Table name is required'
        ],
        'action' => [
            'required' => 'Action is required',
            'in_list' => 'Invalid action type'
        ]
    ];

    // Log user activity (full context)
    public function logActivity(
        int $userId,
        ?string $tableName,
        ?int $recordId,
        string $action,
        $oldValues = null,
        $newValues = null,
        array $affectedColumns = null,
        ?string $description = null,
        string $severity = 'medium',
        string $category = 'data_modification',
        ?string $ipAddress = null,
        ?string $userAgent = null,
        ?string $requestMethod = null,
        ?string $requestUrl = null,
        ?string $sessionId = null,
        $metadata = null
    ) {
        $data = [
            'user_id' => $userId,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'action' => $action,
            'old_values' => $oldValues !== null ? json_encode($oldValues) : null,
            'new_values' => $newValues !== null ? json_encode($newValues) : null,
            'affected_columns' => $affectedColumns !== null ? json_encode($affectedColumns) : null,
            'description' => $description,
            'severity' => $severity,
            'category' => $category,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'request_method' => $requestMethod,
            'request_url' => $requestUrl,
            'session_id' => $sessionId,
            'metadata' => $metadata !== null ? json_encode($metadata) : null
        ];

        return $this->insert($data);
    }

    // Auto-capture request context and log
    public function logWithRequestContext(
        int $userId,
        string $action,
        ?string $tableName = null,
        ?int $recordId = null,
        $oldValues = null,
        $newValues = null,
        array $affectedColumns = null,
        ?string $description = null,
        string $severity = 'medium',
        string $category = 'data_modification',
        $metadata = null
    ) {
        $request = service('request');
        $session = session();

        return $this->logActivity(
            $userId,
            $tableName,
            $recordId,
            $action,
            $oldValues,
            $newValues,
            $affectedColumns,
            $description,
            $severity,
            $category,
            $request ? $request->getIPAddress() : null,
            $request ? $request->getUserAgent()->getAgentString() : null,
            $request ? $request->getMethod() : null,
            $request ? current_url() : null,
            (method_exists($session, 'sessionID') ? $session->sessionID : (method_exists($session, 'getId') ? $session->getId() : null)),
            $metadata
        );
    }

    // Convenience helpers
    public function logCreate(int $userId, string $tableName, int $recordId, $newValues, array $affectedColumns = null, ?string $description = null)
    {
        return $this->logWithRequestContext($userId, 'create', $tableName, $recordId, null, $newValues, $affectedColumns, $description);
    }

    public function logUpdate(int $userId, string $tableName, int $recordId, $oldValues, $newValues, array $affectedColumns = null, ?string $description = null)
    {
        return $this->logWithRequestContext($userId, 'update', $tableName, $recordId, $oldValues, $newValues, $affectedColumns, $description);
    }

    public function logDelete(int $userId, string $tableName, int $recordId, $oldValues, array $affectedColumns = null, ?string $description = null)
    {
        return $this->logWithRequestContext($userId, 'delete', $tableName, $recordId, $oldValues, null, $affectedColumns, $description, 'high');
    }

    public function logLogin(int $userId)
    {
        return $this->logWithRequestContext($userId, 'login', 'users', $userId, null, null, null, 'User logged in', 'low', 'authentication');
    }

    public function logLogout(int $userId)
    {
        return $this->logWithRequestContext($userId, 'logout', 'users', $userId, null, null, null, 'User logged out', 'low', 'authentication');
    }

    // Get audit trail for a specific record
    public function getAuditTrail($tableName, $recordId, $limit = 50)
    {
        return $this->db->table($this->table . ' al')
            ->select('al.*, u.firstname, u.lastname, u.username')
            ->join('users u', 'al.user_id = u.user_id', 'left')
            ->where('al.table_name', $tableName)
            ->where('al.record_id', $recordId)
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    // Get user activity log
    public function getUserActivity($userId, $limit = 100, $dateFrom = null, $dateTo = null)
    {
        $builder = $this->db->table($this->table . ' al')
            ->select('al.*, u.firstname, u.lastname')
            ->join('users u', 'al.user_id = u.user_id', 'left')
            ->where('al.user_id', $userId)
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit);

        if ($dateFrom) {
            $builder->where('al.created_at >=', $dateFrom);
        }

        if ($dateTo) {
            $builder->where('al.created_at <=', $dateTo);
        }

        return $builder->get()->getResultArray();
    }

    // Get system activity summary
    public function getActivitySummary($dateFrom = null, $dateTo = null)
    {
        $builder = $this->db->table($this->table)
            ->select('action, table_name, COUNT(*) as count')
            ->groupBy('action, table_name')
            ->orderBy('count', 'DESC');

        if ($dateFrom) {
            $builder->where('created_at >=', $dateFrom);
        }

        if ($dateTo) {
            $builder->where('created_at <=', $dateTo);
        }

        return $builder->get()->getResultArray();
    }

    // Get recent activities
    public function getRecentActivities($limit = 20)
    {
        return $this->db->table($this->table . ' al')
            ->select('al.*, u.firstname, u.lastname, u.username')
            ->join('users u', 'al.user_id = u.user_id', 'left')
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    // Get login/logout activities
    public function getLoginActivities($userId = null, $limit = 50)
    {
        $builder = $this->db->table($this->table . ' al')
            ->select('al.*, u.firstname, u.lastname, u.username')
            ->join('users u', 'al.user_id = u.user_id', 'left')
            ->whereIn('al.action', ['login', 'logout'])
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit);

        if ($userId) {
            $builder->where('al.user_id', $userId);
        }

        return $builder->get()->getResultArray();
    }

    // Clean old audit logs (optional cleanup)
    public function cleanupOldLogs($daysToKeep = 365)
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysToKeep} days"));

        return $this->where('created_at <', $cutoffDate)
            ->delete();
    }

    // Get activity statistics
    public function getActivityStats($userId = null, $dateFrom = null, $dateTo = null)
    {
        $builder = $this->db->table($this->table);

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        if ($dateFrom) {
            $builder->where('created_at >=', $dateFrom);
        }

        if ($dateTo) {
            $builder->where('created_at <=', $dateTo);
        }

        return $builder->select([
            'COUNT(*) as total_activities',
            'COUNT(DISTINCT user_id) as unique_users',
            'COUNT(DISTINCT table_name) as tables_affected',
            'SUM(CASE WHEN action = "create" THEN 1 ELSE 0 END) as creates',
            'SUM(CASE WHEN action = "update" THEN 1 ELSE 0 END) as updates',
            'SUM(CASE WHEN action = "delete" THEN 1 ELSE 0 END) as deletes',
            'SUM(CASE WHEN action = "read" THEN 1 ELSE 0 END) as reads'
        ])->get()->getRowArray();
    }
}