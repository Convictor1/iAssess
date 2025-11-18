<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'conversation_id',
        'sender_id',
        'body',
        'type',
        'status',
        'is_deleted',
        'deleted_at',
        'created_at',
    ];

    public function sendMessage(int $conversationId, int $senderId, string $body = null, string $type = 'text'): int
    {
        $data = [
            'conversation_id' => $conversationId,
            'sender_id' => $senderId,
            'body' => $body,
            'type' => $type,
            'status' => 'sent',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $result = $this->insert($data);
        if ($result === false) {
            $errors = $this->errors();
            throw new \RuntimeException('Failed to insert message: ' . (!empty($errors) ? implode(', ', $errors) : 'Unknown error'));
        }
        $insertId = (int) $this->getInsertID();
        if ($insertId === 0) {
            throw new \RuntimeException('Failed to get insert ID for message');
        }
        return $insertId;
    }

    /**
     * Update message status (sent -> delivered -> read)
     */
    public function updateMessageStatus(int $messageId, string $status): bool
    {
        return $this->where('id', $messageId)
            ->set('status', $status)
            ->update() !== false;
    }

    /**
     * Mark message as delivered
     */
    public function markAsDelivered(int $messageId): bool
    {
        return $this->updateMessageStatus($messageId, 'delivered');
    }

    /**
     * Mark message as read
     */
    public function markAsRead(int $messageId): bool
    {
        return $this->updateMessageStatus($messageId, 'read');
    }

    public function getConversationMessages(int $conversationId, int $limit = 50, int $offset = 0): array
    {
        // First get messages with pagination (excluding soft deleted) and sender info
        $messages = $this->select('messages.*, u.firstname, u.lastname, u.profile_picture')
            ->join('users u', 'messages.sender_id = u.user_id', 'left')
            ->where('messages.conversation_id', $conversationId)
            ->where('messages.is_deleted', 0) // Exclude soft deleted messages
            ->orderBy('messages.created_at', 'ASC')
            ->limit($limit, $offset)
            ->findAll();

        // Get attachments for each message
        foreach ($messages as &$message) {
            // Get attachments for this message
            $attachments = $this->db->table('message_attachments')
                ->select('url, mime, size, original_name')
                ->where('message_id', $message['id'])
                ->get()
                ->getResultArray();

            $message['attachments'] = $attachments;

            // For backward compatibility, set first attachment as main attachment
            if (!empty($attachments)) {
                $firstAttachment = $attachments[0];
                $message['attachment_url'] = $firstAttachment['url'];
                $message['attachment_mime'] = $firstAttachment['mime'];
                $message['attachment_size'] = $firstAttachment['size'];
                $message['attachment_name'] = $firstAttachment['original_name'];
            }

            // Get read receipts for each message
            $message['read_by'] = $this->db->table('message_read_receipts')
                ->select('user_id')
                ->where('message_id', $message['id'])
                ->get()
                ->getResultArray();
        }

        return $messages;
    }

    public function getConversationMessageCount(int $conversationId): int
    {
        return $this->where('conversation_id', $conversationId)
            ->where('is_deleted', 0) // Exclude soft deleted messages
            ->countAllResults();
    }

    public function getConversationMessagesWithPagination(int $conversationId, int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        $messages = $this->getConversationMessages($conversationId, $perPage, $offset);
        $totalMessages = $this->getConversationMessageCount($conversationId);

        return [
            'messages' => $messages,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total_messages' => $totalMessages,
                'total_pages' => ceil($totalMessages / $perPage),
                'has_more' => ($page * $perPage) < $totalMessages
            ]
        ];
    }

    /**
     * Soft delete a message
     */
    public function softDeleteMessage(int $messageId, int $userId): bool
    {
        // Verify user is the sender or has permission
        $message = $this->find($messageId);
        if (!$message) {
            return false;
        }

        // Only sender can delete their own message (or admin)
        if (is_array($message) && $message['sender_id'] != $userId) {
            // Check if user is admin or has permission
            $userModel = new UserModel();
            $user = $userModel->find($userId);
            if (!$user || (is_array($user) && $user['role'] !== 'admin')) {
                return false;
            }
        }

        return $this->update($messageId, [
            'is_deleted' => 1,
            'deleted_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Restore a soft deleted message
     */
    public function restoreMessage(int $messageId, int $userId): bool
    {
        // Verify user has permission (admin only)
        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (!$user || (is_array($user) && $user['role'] !== 'admin')) {
            return false;
        }

        return $this->update($messageId, [
            'is_deleted' => 0,
            'deleted_at' => null
        ]);
    }

    /**
     * Get deleted messages for a conversation (admin only)
     */
    public function getDeletedMessages(int $conversationId, int $limit = 50, int $offset = 0): array
    {
        return $this->select('messages.*')
            ->where('messages.conversation_id', $conversationId)
            ->where('messages.is_deleted', 1) // Only deleted messages
            ->orderBy('messages.deleted_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }
}


