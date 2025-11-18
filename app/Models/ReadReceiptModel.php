<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Read Receipt Model
 * Handles message read receipt operations
 */
class ReadReceiptModel extends Model
{
    protected $table = 'message_read_receipts';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'message_id',
        'user_id',
        'read_at'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = '';
    protected $updatedField = '';
    protected $deletedField = '';

    // Validation
    protected $validationRules = [
        'message_id' => 'required|integer|is_natural_no_zero',
        'user_id' => 'required|integer|is_natural_no_zero',
        'read_at' => 'required|valid_date'
    ];

    protected $validationMessages = [
        'message_id' => [
            'required' => 'Message ID is required',
            'integer' => 'Message ID must be an integer',
            'is_natural_no_zero' => 'Message ID must be a positive integer'
        ],
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'User ID must be an integer',
            'is_natural_no_zero' => 'User ID must be a positive integer'
        ],
        'read_at' => [
            'required' => 'Read timestamp is required',
            'valid_date' => 'Read timestamp must be a valid date'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get read receipts for a specific message
     */
    public function getMessageReadReceipts(int $messageId): array
    {
        return $this->where('message_id', $messageId)->findAll();
    }

    /**
     * Get read receipts for a specific user
     */
    public function getUserReadReceipts(int $userId): array
    {
        return $this->where('user_id', $userId)->findAll();
    }

    /**
     * Check if a message has been read by a user
     */
    public function isMessageRead(int $messageId, int $userId): bool
    {
        return $this->where('message_id', $messageId)
            ->where('user_id', $userId)
            ->first() !== null;
    }

    /**
     * Get read status for multiple messages
     */
    public function getMessagesReadStatus(array $messageIds, int $userId): array
    {
        if (empty($messageIds)) {
            return [];
        }

        $receipts = $this->select('message_id, read_at')
            ->whereIn('message_id', $messageIds)
            ->where('user_id', $userId)
            ->findAll();

        $status = [];
        foreach ($receipts as $receipt) {
            $status[$receipt['message_id']] = $receipt['read_at'];
        }

        return $status;
    }

    /**
     * Get unread message count for a conversation
     */
    public function getConversationUnreadCount(int $conversationId, int $userId): int
    {
        $query = "
            SELECT COUNT(*) as unread_count
            FROM messages m
            LEFT JOIN message_read_receipts r ON m.id = r.message_id AND r.user_id = ?
            WHERE m.conversation_id = ? 
            AND m.sender_id != ?
            AND r.id IS NULL
        ";

        $result = $this->db->query($query, [$userId, $conversationId, $userId]);
        $row = $result->getRow();

        return (int) ($row->unread_count ?? 0);
    }

    /**
     * Get total unread count for a user across all conversations
     */
    public function getTotalUnreadCount(int $userId): int
    {
        $query = "
            SELECT COUNT(*) as total_unread
            FROM messages m
            LEFT JOIN message_read_receipts r ON m.id = r.message_id AND r.user_id = ?
            JOIN conversation_participants cp ON m.conversation_id = cp.conversation_id
            WHERE cp.user_id = ?
            AND m.sender_id != ?
            AND r.id IS NULL
        ";

        $result = $this->db->query($query, [$userId, $userId, $userId]);
        $row = $result->getRow();

        return (int) ($row->total_unread ?? 0);
    }

    /**
     * Mark multiple messages as read
     */
    public function markMessagesAsRead(array $messageIds, int $userId): bool
    {
        if (empty($messageIds)) {
            return true;
        }

        $readAt = date('Y-m-d H:i:s');
        $data = [];

        foreach ($messageIds as $messageId) {
            // Check if already marked as read
            if (!$this->isMessageRead($messageId, $userId)) {
                $data[] = [
                    'message_id' => $messageId,
                    'user_id' => $userId,
                    'read_at' => $readAt
                ];
            }
        }

        if (empty($data)) {
            return true; // All messages already read
        }

        return $this->insertBatch($data) !== false;
    }

    /**
     * Remove read receipts for multiple messages
     */
    public function markMessagesAsUnread(array $messageIds, int $userId): bool
    {
        if (empty($messageIds)) {
            return true;
        }

        return $this->whereIn('message_id', $messageIds)
            ->where('user_id', $userId)
            ->delete() !== false;
    }

    /**
     * Clean up old read receipts
     */
    public function cleanupOldReceipts(int $daysOld = 365): int
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysOld} days"));

        return $this->where('read_at <', $cutoffDate)->delete();
    }

    /**
     * Get read statistics for analytics
     */
    public function getReadStatistics(int $conversationId = null): array
    {
        $whereClause = $conversationId ? "WHERE m.conversation_id = {$conversationId}" : "";

        $query = "
            SELECT 
                DATE(r.read_at) as read_date,
                COUNT(*) as read_count
            FROM message_read_receipts r
            JOIN messages m ON r.message_id = m.id
            {$whereClause}
            GROUP BY DATE(r.read_at)
            ORDER BY read_date DESC
            LIMIT 30
        ";

        $result = $this->db->query($query);
        return $result->getResultArray();
    }
}
