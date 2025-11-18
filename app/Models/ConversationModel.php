<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversationModel extends Model
{
    protected $table = 'conversations';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'subject',
        'context_type',
        'context_id',
        'is_archived',
        'archived_at',
        'unread_count',
        'created_at',
        'updated_at',
    ];

    public function createConversation(array $data): int
    {
        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        $data['updated_at'] = $data['updated_at'] ?? date('Y-m-d H:i:s');
        $result = $this->insert($data);
        if ($result === false) {
            $errors = $this->errors();
            throw new \RuntimeException('Failed to insert conversation: ' . (!empty($errors) ? implode(', ', $errors) : 'Unknown error'));
        }
        $insertId = (int) $this->getInsertID();
        if ($insertId === 0) {
            throw new \RuntimeException('Failed to get insert ID for conversation');
        }
        return $insertId;
    }

    public function getUserConversations(int $userId, int $limit = 50, int $offset = 0): array
    {
        return $this->select('conversations.*, cp.role as participant_role, MAX(m.created_at) as last_message_at, 
                (SELECT body FROM messages WHERE conversation_id = conversations.id ORDER BY created_at DESC LIMIT 1) as last_message,
                (SELECT COUNT(*) FROM messages m2 
                 LEFT JOIN message_read_receipts r ON m2.id = r.message_id AND r.user_id = ' . $userId . ' 
                 WHERE m2.conversation_id = conversations.id 
                 AND m2.sender_id != ' . $userId . '
                 AND m2.is_deleted = 0
                 AND r.id IS NULL) as unread_count,
                (SELECT JSON_OBJECT(
                    "user_id", u.user_id,
                    "firstname", u.firstname,
                    "lastname", u.lastname,
                    "profile_picture", u.profile_picture,
                    "role", cp2.role
                ) FROM conversation_participants cp2 
                 JOIN users u ON cp2.user_id = u.user_id 
                 WHERE cp2.conversation_id = conversations.id 
                 AND cp2.user_id != ' . $userId . ' 
                 LIMIT 1) as participant')
            ->join('conversation_participants cp', 'cp.conversation_id = conversations.id')
            ->join('messages m', 'm.conversation_id = conversations.id', 'left')
            ->where('cp.user_id', $userId)
            ->groupBy('conversations.id, cp.role')
            ->orderBy('last_message_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    public function getParticipants(int $conversationId): array
    {
        return (new ConversationParticipantModel())
            ->where('conversation_id', $conversationId)
            ->findAll();
    }

    /**
     * Get user conversations excluding archived ones
     */
    public function getUserActiveConversations(int $userId, int $limit = 50, int $offset = 0): array
    {
        // IMPORTANT: compute per-user unread count and alias it as unread_count
        // to avoid using the cached conversations.unread_count (which is global)
        $unreadCountSql = '(SELECT COUNT(*) FROM messages m2 
                 LEFT JOIN message_read_receipts r ON m2.id = r.message_id AND r.user_id = ' . (int) $userId . ' 
                 WHERE m2.conversation_id = conversations.id 
                 AND m2.sender_id != ' . (int) $userId . ' 
                 AND m2.is_deleted = 0 
                 AND r.id IS NULL) as unread_count';

        return $this->select('conversations.id, conversations.subject, conversations.context_type, conversations.context_id, conversations.is_archived, conversations.archived_at, conversations.created_at, conversations.updated_at, conversations.unread_count as cached_unread_count, cp.role as participant_role, MAX(m.created_at) as last_message_at, 
                (SELECT body FROM messages WHERE conversation_id = conversations.id ORDER BY created_at DESC LIMIT 1) as last_message, ' . $unreadCountSql . ',
                (SELECT JSON_OBJECT(
                    "user_id", u.user_id,
                    "firstname", u.firstname,
                    "lastname", u.lastname,
                    "profile_picture", u.profile_picture,
                    "role", cp2.role
                ) FROM conversation_participants cp2 
                 JOIN users u ON cp2.user_id = u.user_id 
                 WHERE cp2.conversation_id = conversations.id 
                 AND cp2.user_id != ' . (int) $userId . ' 
                 LIMIT 1) as participant')
            ->join('conversation_participants cp', 'cp.conversation_id = conversations.id')
            ->join('messages m', 'm.conversation_id = conversations.id', 'left')
            ->where('cp.user_id', $userId)
            ->where('conversations.is_archived', 0) // Exclude archived conversations
            ->groupBy('conversations.id, cp.role')
            ->orderBy('last_message_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Archive a conversation
     */
    public function archiveConversation(int $conversationId, int $userId): bool
    {
        // Verify user is participant
        $participant = (new ConversationParticipantModel())
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->first();

        if (!$participant) {
            return false;
        }

        return $this->update($conversationId, [
            'is_archived' => 1,
            'archived_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Unarchive a conversation
     */
    public function unarchiveConversation(int $conversationId, int $userId): bool
    {
        // Verify user is participant
        $participant = (new ConversationParticipantModel())
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->first();

        if (!$participant) {
            return false;
        }

        return $this->update($conversationId, [
            'is_archived' => 0,
            'archived_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get archived conversations for a user
     */
    public function getUserArchivedConversations(int $userId, int $limit = 50, int $offset = 0): array
    {
        $unreadCountSql = '(SELECT COUNT(*) FROM messages m2 
                 LEFT JOIN message_read_receipts r ON m2.id = r.message_id AND r.user_id = ' . (int) $userId . ' 
                 WHERE m2.conversation_id = conversations.id 
                 AND m2.sender_id != ' . (int) $userId . ' 
                 AND m2.is_deleted = 0 
                 AND r.id IS NULL) as unread_count';

        return $this->select('conversations.id, conversations.subject, conversations.context_type, conversations.context_id, conversations.is_archived, conversations.archived_at, conversations.created_at, conversations.updated_at, conversations.unread_count as cached_unread_count, cp.role as participant_role, MAX(m.created_at) as last_message_at, 
                (SELECT body FROM messages WHERE conversation_id = conversations.id ORDER BY created_at DESC LIMIT 1) as last_message, ' . $unreadCountSql . ',
                (SELECT JSON_OBJECT(
                    "user_id", u.user_id,
                    "firstname", u.firstname,
                    "lastname", u.lastname,
                    "profile_picture", u.profile_picture,
                    "role", cp2.role
                ) FROM conversation_participants cp2 
                 JOIN users u ON cp2.user_id = u.user_id 
                 WHERE cp2.conversation_id = conversations.id 
                 AND cp2.user_id != ' . (int) $userId . ' 
                 LIMIT 1) as participant')
            ->join('conversation_participants cp', 'cp.conversation_id = conversations.id')
            ->join('messages m', 'm.conversation_id = conversations.id', 'left')
            ->where('cp.user_id', $userId)
            ->where('conversations.is_archived', 1) // Only archived conversations
            ->groupBy('conversations.id, cp.role')
            ->orderBy('conversations.archived_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }
}


