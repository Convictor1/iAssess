<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'type',
        'title',
        'message',
        'related_id',
        'related_type',
        'priority',
        'is_read',
        'is_archived',
        'read_at',
        'expires_at',
        'metadata'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|integer',
        'type' => 'required|in_list[transaction_update,appointment_reminder,document_verification,system_announcement,payment_reminder,other]',
        'title' => 'required|max_length[255]',
        'message' => 'required',
        'priority' => 'permit_empty|in_list[low,normal,high,urgent]',
        'related_type' => 'permit_empty|in_list[transaction,appointment,document,user]'
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'User ID must be a valid integer'
        ],
        'type' => [
            'required' => 'Notification type is required'
        ],
        'title' => [
            'required' => 'Notification title is required'
        ],
        'message' => [
            'required' => 'Notification message is required'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['beforeInsert'];
    protected $afterInsert = ['afterInsert'];

    /**
     * Get user notifications
     */
    public function getUserNotifications(int $userId, bool $unreadOnly = false, int $limit = 50): array
    {
        $builder = $this->where('user_id', $userId)
            ->where('is_archived', 0);

        if ($unreadOnly) {
            $builder->where('is_read', 0);
        }

        return $builder->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get unread notification count
     */
    public function getUnreadCount(int $userId): int
    {
        return $this->where('user_id', $userId)
            ->where('is_read', 0)
            ->where('is_archived', 0)
            ->countAllResults();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $id): bool
    {
        return $this->update($id, [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Mark all user notifications as read
     */
    public function markAllAsRead(int $userId): bool
    {
        return $this->where('user_id', $userId)
            ->where('is_read', 0)
            ->set([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ])
            ->update();
    }

    /**
     * Archive notification
     */
    public function archiveNotification(int $id): bool
    {
        return $this->update($id, ['is_archived' => 1]);
    }

    /**
     * Create system announcement
     */
    public function createSystemAnnouncement(string $title, string $message, array $userIds = null, string $priority = 'normal'): bool
    {
        if ($userIds === null) {
            // Send to all users
            $userModel = new \App\Models\UserModel();
            $users = $userModel->findAll();
            $userIds = array_column($users, 'user_id');
        }

        $notifications = [];
        foreach ($userIds as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'type' => 'system_announcement',
                'title' => $title,
                'message' => $message,
                'priority' => $priority,
                'created_at' => date('Y-m-d H:i:s')
            ];
        }

        return $this->insertBatch($notifications);
    }

    /**
     * Create transaction notification
     */
    public function createTransactionNotification(int $userId, int $transactionId, string $title, string $message, string $priority = 'normal'): bool
    {
        return $this->insert([
            'user_id' => $userId,
            'type' => 'transaction_update',
            'title' => $title,
            'message' => $message,
            'related_id' => $transactionId,
            'related_type' => 'transaction',
            'priority' => $priority
        ]);
    }

    /**
     * Create appointment reminder
     */
    public function createAppointmentReminder(int $userId, int $appointmentId, string $title, string $message, string $priority = 'normal'): bool
    {
        return $this->insert([
            'user_id' => $userId,
            'type' => 'appointment_reminder',
            'title' => $title,
            'message' => $message,
            'related_id' => $appointmentId,
            'related_type' => 'appointment',
            'priority' => $priority
        ]);
    }

    /**
     * Create document verification notification
     */
    public function createDocumentNotification(int $userId, int $documentId, string $title, string $message, string $priority = 'normal'): bool
    {
        return $this->insert([
            'user_id' => $userId,
            'type' => 'document_verification',
            'title' => $title,
            'message' => $message,
            'related_id' => $documentId,
            'related_type' => 'document',
            'priority' => $priority
        ]);
    }

    /**
     * Clean up expired notifications
     */
    public function cleanupExpiredNotifications(): int
    {
        return $this->where('expires_at <', date('Y-m-d H:i:s'))
            ->delete();
    }

    /**
     * Get unread notifications for assessor
     */
    public function getUnreadNotifications(int $userId, int $limit = null): array
    {
        $builder = $this->where('user_id', $userId)
            ->where('is_read', 0)
            ->where('(expires_at IS NULL OR expires_at > NOW())', null, false);

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->orderBy('priority', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Create notification for assessor assignment
     */
    public function createAssignmentNotification(int $assessorId, string $type, int $relatedId, string $title, string $message): int
    {
        $data = [
            'user_id' => $assessorId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_id' => $relatedId,
            'related_type' => $type === 'transaction_update' ? 'transaction' : 'appointment',
            'priority' => 'normal',
            'is_read' => 0
        ];

        return $this->insert($data, true);
    }

    /**
     * Create transaction assignment notification
     */
    public function notifyTransactionAssignment(int $assessorId, int $transactionId, string $transactionCode): int
    {
        return $this->createAssignmentNotification(
            $assessorId,
            'transaction_update',
            $transactionId,
            'New Transaction Assignment',
            "You have been assigned to transaction {$transactionCode}. Please review and begin processing."
        );
    }

    /**
     * Create appointment assignment notification
     */
    public function notifyAppointmentAssignment(int $assessorId, int $appointmentId, string $appointmentTitle, string $appointmentDate): int
    {
        return $this->createAssignmentNotification(
            $assessorId,
            'appointment_reminder',
            $appointmentId,
            'New Appointment Assignment',
            "You have been assigned to appointment: {$appointmentTitle} scheduled for {$appointmentDate}."
        );
    }

    protected function beforeInsert(array $data): array
    {
        return $data;
    }

    protected function afterInsert(array $data): array
    {
        // Could trigger real-time notification system here
        return $data;
    }
}
