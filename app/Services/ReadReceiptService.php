<?php

namespace App\Services;

use App\Models\MessageModel;
use App\Models\ReadReceiptModel;
use App\Models\ConversationParticipantModel;

/**
 * Read Receipt Service
 * Handles all read receipt operations with optimized queries
 */
class ReadReceiptService
{
    protected $messageModel;
    protected $readReceiptModel;
    protected $participantModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
        $this->readReceiptModel = new ReadReceiptModel();
        $this->participantModel = new ConversationParticipantModel();
    }

    /**
     * Mark conversation as read for a user
     * Optimized to handle bulk operations
     */
    public function markConversationAsRead(int $conversationId, int $userId): bool
    {
        try {
            // Verify user is participant
            if (!$this->isUserParticipant($conversationId, $userId)) {
                return false;
            }

            // Get all unread messages in this conversation for this user
            $unreadMessages = $this->getUnreadMessages($conversationId, $userId);

            if (empty($unreadMessages)) {
                return true; // Already all read
            }

            // Bulk insert read receipts
            $readReceipts = [];
            $now = date('Y-m-d H:i:s');

            foreach ($unreadMessages as $messageId) {
                $readReceipts[] = [
                    'message_id' => $messageId,
                    'user_id' => $userId,
                    'read_at' => $now
                ];
            }

            // Use batch insert for better performance
            return $this->readReceiptModel->insertBatch($readReceipts) !== false;

        } catch (\Exception $e) {
            log_message('error', 'Mark conversation as read error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark conversation as unread for a user
     * Removes all read receipts for the conversation
     */
    public function markConversationAsUnread(int $conversationId, int $userId): bool
    {
        try {
            // Verify user is participant
            if (!$this->isUserParticipant($conversationId, $userId)) {
                return false;
            }

            // Get all messages in this conversation that were sent by others
            $messages = $this->messageModel->select('id')
                ->where('conversation_id', $conversationId)
                ->where('sender_id !=', $userId)
                ->where('is_deleted', 0) // Exclude soft deleted messages
                ->findAll();

            if (empty($messages)) {
                return true; // No messages to mark as unread
            }

            $messageIds = array_column($messages, 'id');

            // Bulk delete read receipts
            return $this->readReceiptModel
                ->whereIn('message_id', $messageIds)
                ->where('user_id', $userId)
                ->delete() !== false;

        } catch (\Exception $e) {
            log_message('error', 'Mark conversation as unread error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get unread count for a conversation
     * Optimized single query
     */
    public function getUnreadCount(int $conversationId, int $userId): int
    {
        try {
            $result = $this->messageModel
                ->select('COUNT(*) as unread_count')
                ->join('message_read_receipts r', "messages.id = r.message_id AND r.user_id = {$userId}", 'left')
                ->where('messages.conversation_id', $conversationId)
                ->where('messages.sender_id !=', $userId)
                ->where('messages.is_deleted', 0) // Exclude soft deleted messages
                ->where('r.id IS NULL')
                ->get()
                ->getRow();

            return (int) ($result->unread_count ?? 0);

        } catch (\Exception $e) {
            log_message('error', 'Get unread count error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get unread count for all conversations of a user
     * Optimized with single query
     */
    public function getTotalUnreadCount(int $userId): int
    {
        try {
            $result = $this->messageModel
                ->select('COUNT(*) as total_unread')
                ->join('message_read_receipts r', "m.id = r.message_id AND r.user_id = {$userId}", 'left')
                ->join('conversation_participants cp', 'm.conversation_id = cp.conversation_id')
                ->where('cp.user_id', $userId)
                ->where('m.sender_id !=', $userId)
                ->where('r.id IS NULL')
                ->get()
                ->getRow();

            return (int) ($result->total_unread ?? 0);

        } catch (\Exception $e) {
            log_message('error', 'Get total unread count error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get conversations with unread counts
     * Optimized single query with all data
     */
    public function getConversationsWithUnreadCounts(int $userId, int $limit = 50, int $offset = 0): array
    {
        try {
            $query = "
                SELECT 
                    c.*,
                    cp.role as participant_role,
                    MAX(m.created_at) as last_message_at,
                    (SELECT body FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message,
                    COALESCE(unread_counts.unread_count, 0) as unread_count
                FROM conversations c
                JOIN conversation_participants cp ON cp.conversation_id = c.id
                LEFT JOIN messages m ON m.conversation_id = c.id
                LEFT JOIN (
                    SELECT 
                        m2.conversation_id,
                        COUNT(*) as unread_count
                    FROM messages m2
                    LEFT JOIN message_read_receipts r ON m2.id = r.message_id AND r.user_id = ?
                    WHERE m2.sender_id != ? AND r.id IS NULL
                    GROUP BY m2.conversation_id
                ) unread_counts ON unread_counts.conversation_id = c.id
                WHERE cp.user_id = ?
                GROUP BY c.id, cp.role
                ORDER BY last_message_at DESC
                LIMIT ? OFFSET ?
            ";

            $result = $this->messageModel->db->query($query, [$userId, $userId, $userId, $limit, $offset]);
            return $result->getResultArray();

        } catch (\Exception $e) {
            log_message('error', 'Get conversations with unread counts error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Mark specific message as read
     */
    public function markMessageAsRead(int $messageId, int $userId): bool
    {
        try {
            // Check if read receipt already exists
            $existing = $this->readReceiptModel
                ->where('message_id', $messageId)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                return true; // Already marked as read
            }

            // Create read receipt
            return $this->readReceiptModel->insert([
                'message_id' => $messageId,
                'user_id' => $userId,
                'read_at' => date('Y-m-d H:i:s')
            ]) !== false;

        } catch (\Exception $e) {
            log_message('error', 'Mark message as read error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get read status for multiple messages
     */
    public function getMessagesReadStatus(array $messageIds, int $userId): array
    {
        try {
            if (empty($messageIds)) {
                return [];
            }

            $receipts = $this->readReceiptModel
                ->select('message_id, read_at')
                ->whereIn('message_id', $messageIds)
                ->where('user_id', $userId)
                ->findAll();

            $status = [];
            foreach ($receipts as $receipt) {
                $status[$receipt['message_id']] = $receipt['read_at'];
            }

            return $status;

        } catch (\Exception $e) {
            log_message('error', 'Get messages read status error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Clean up old read receipts (for maintenance)
     */
    public function cleanupOldReceipts(int $daysOld = 365): int
    {
        try {
            $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysOld} days"));

            return $this->readReceiptModel
                ->where('read_at <', $cutoffDate)
                ->delete();

        } catch (\Exception $e) {
            log_message('error', 'Cleanup old receipts error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Check if user is participant in conversation
     */
    private function isUserParticipant(int $conversationId, int $userId): bool
    {
        return $this->participantModel
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->first() !== null;
    }

    /**
     * Get unread message IDs for a conversation
     */
    private function getUnreadMessages(int $conversationId, int $userId): array
    {
        $messages = $this->messageModel
            ->select('messages.id')
            ->join('message_read_receipts r', 'messages.id = r.message_id AND r.user_id = ' . $userId, 'left')
            ->where('messages.conversation_id', $conversationId)
            ->where('messages.sender_id !=', $userId)
            ->where('r.id IS NULL')
            ->where('messages.is_deleted', 0) // Exclude soft deleted messages
            ->findAll();

        return array_column($messages, 'id');
    }
}
