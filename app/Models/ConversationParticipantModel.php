<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversationParticipantModel extends Model
{
    protected $table = 'conversation_participants';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'conversation_id',
        'user_id',
        'role',
        'joined_at',
        'last_read_message_id',
    ];

    public function addParticipant(int $conversationId, int $userId, string $role): int
    {
        $data = [
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'role' => $role,
            'joined_at' => date('Y-m-d H:i:s'),
        ];
        $result = $this->insert($data);
        if ($result === false) {
            $errors = $this->errors();
            throw new \RuntimeException('Failed to insert participant: ' . (!empty($errors) ? implode(', ', $errors) : 'Unknown error'));
        }
        $insertId = (int) $this->getInsertID();
        if ($insertId === 0) {
            throw new \RuntimeException('Failed to get insert ID for participant');
        }
        return $insertId;
    }

    /**
     * Update last read message for a user in a conversation
     */
    public function updateLastReadMessage(int $conversationId, int $userId, int $messageId): bool
    {
        return $this->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->set('last_read_message_id', $messageId)
            ->update() !== false;
    }

    /**
     * Get last read message ID for a user in a conversation
     */
    public function getLastReadMessageId(int $conversationId, int $userId): ?int
    {
        $participant = $this->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->first();

        return $participant ? (int) $participant['last_read_message_id'] : null;
    }
}


