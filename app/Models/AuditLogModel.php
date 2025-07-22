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
        'table_name',
        'record_id',
        'action',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = null; // Audit logs are never updated

    protected $validationRules = [
        'user_id' => 'required|integer',
        'table_name' => 'required|max_length[50]',
        'action' => 'required|in_list[create,read,update,delete,login,logout]',
        'ip_address' => 'permit_empty|max_length[45]'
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

    // Log user activity
    public function logActivity($userId, $tableName, $recordId, $action, $oldValues = null, $newValues = null, $ipAddress = null, $userAgent = null)
    {
        $data = [
            'user_id' => $userId,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'action' => $action,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent
        ];

        return $this->insert($data);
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