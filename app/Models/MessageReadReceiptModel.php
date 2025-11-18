<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageReadReceiptModel extends Model
{
    protected $table = 'message_read_receipts';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'message_id',
        'user_id',
        'read_at',
    ];

    public function markAsRead(int $messageId, int $userId): void
    {
        $existing = $this->where(['message_id' => $messageId, 'user_id' => $userId])->first();
        if ($existing) {
            return;
        }
        $this->insert([
            'message_id' => $messageId,
            'user_id' => $userId,
            'read_at' => date('Y-m-d H:i:s'),
        ]);
    }
}


