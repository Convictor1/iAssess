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
        'type' => 'required|in_list[transaction_update,appointment_reminder,appointment_update,document_verification,system_announcement,payment_reminder,other]',
        'title' => 'required|max_length[255]',
        'message' => 'required',
        'priority' => 'permit_empty|in_list[low,normal,high,urgent]',
        // Allow all related entity types used across the app
        'related_type' => 'permit_empty|in_list[transaction,appointment,document,property,assessment,user]'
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
     * Get user notifications with related entity details
     */
    public function getUserNotificationsWithDetails(int $userId, bool $unreadOnly = false, int $limit = 50): array
    {
        $builder = $this->db->table('notifications n')
            ->select('n.*, 
                     p.full_address as property_address, p.property_type, p.status as property_status,
                     t.transaction_code, t.transaction_type, t.status as transaction_status, t.progress,
                     ap.appointment_date, ap.appointment_time, ap.status as appointment_status, ap.property_id as appointment_property_id,
                     ass.status as assessment_status, ass.assessed_value, ass.property_id as assessment_property_id,
                     d.document_type, d.verification_status,
                     u.firstname as assessor_firstname, u.lastname as assessor_lastname')
            ->where('n.user_id', $userId)
            ->where('n.is_archived', 0);

        // Left joins for related entities based on related_type and related_id
        $builder->join('properties p', 'n.related_id = p.id AND n.related_type = "property"', 'left')
            ->join('transactions t', 'n.related_id = t.id AND n.related_type = "transaction"', 'left')
            ->join('appointments ap', 'n.related_id = ap.id AND n.related_type = "appointment"', 'left')
            ->join('assessments ass', 'n.related_id = ass.id AND n.related_type = "assessment"', 'left')
            ->join('documents d', 'n.related_id = d.id AND n.related_type = "document"', 'left')
            ->join('users u', 'ap.assigned_to = u.user_id OR t.assigned_to = u.user_id', 'left');

        if ($unreadOnly) {
            $builder->where('n.is_read', 0);
        }

        return $builder->orderBy('n.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Get notification with complete context by type
     */
    public function getNotificationWithContext(int $notificationId): ?array
    {
        $notification = $this->find($notificationId);
        if (!$notification) return null;

        // Ensure we have an array format
        if (is_object($notification)) {
            $notification = (array) $notification;
        }

        if (empty($notification['related_type'])) {
            return $notification;
        }

        switch ($notification['related_type']) {
            case 'property':
                return $this->getPropertyNotificationContext($notification);
            case 'transaction':
                return $this->getTransactionNotificationContext($notification);
            case 'appointment':
                return $this->getAppointmentNotificationContext($notification);
            case 'assessment':
                return $this->getAssessmentNotificationContext($notification);
            case 'document':
                return $this->getDocumentNotificationContext($notification);
            default:
                return $notification;
        }
    }

    /**
     * Get property notification with full context
     */
    private function getPropertyNotificationContext(array $notification): array
    {
        $property = $this->db->table('properties p')
            ->select('p.*, t.transaction_code, t.status as transaction_status, 
                     ass.status as assessment_status, ass.assessed_value')
            ->join('transactions t', 'p.id = t.property_id', 'left')
            ->join('assessments ass', 'p.id = ass.property_id', 'left')
            ->where('p.id', $notification['related_id'])
            ->get()
            ->getRowArray();

        $notification['related_entity'] = $property;
        return $notification;
    }

    /**
     * Get transaction notification with full context
     */
    private function getTransactionNotificationContext(array $notification): array
    {
        $transaction = $this->db->table('transactions t')
            ->select('t.*, p.full_address as property_address, p.property_type,
                     u.firstname as assessor_firstname, u.lastname as assessor_lastname,
                     ass.status as assessment_status, ass.assessed_value')
            ->join('properties p', 't.property_id = p.id', 'left')
            ->join('users u', 't.assigned_to = u.user_id', 'left')
            ->join('assessments ass', 't.id = ass.transaction_id', 'left')
            ->where('t.id', $notification['related_id'])
            ->get()
            ->getRowArray();

        $notification['related_entity'] = $transaction;
        return $notification;
    }

    /**
     * Get appointment notification with full context
     */
    private function getAppointmentNotificationContext(array $notification): array
    {
        $appointment = $this->db->table('appointments a')
            ->select('a.*, p.full_address as property_address, p.property_type,
                     u.firstname as assessor_firstname, u.lastname as assessor_lastname,
                     t.transaction_code, t.status as transaction_status')
            ->join('properties p', 'a.property_id = p.id', 'left')
            ->join('users u', 'a.assigned_to = u.user_id', 'left')
            ->join('transactions t', 'a.transaction_id = t.id', 'left')
            ->where('a.id', $notification['related_id'])
            ->get()
            ->getRowArray();

        $notification['related_entity'] = $appointment;
        return $notification;
    }

    /**
     * Get assessment notification with full context
     */
    private function getAssessmentNotificationContext(array $notification): array
    {
        $assessment = $this->db->table('assessments ass')
            ->select('ass.*, p.full_address as property_address, p.property_type,
                     t.transaction_code, t.status as transaction_status,
                     u.firstname as assessor_firstname, u.lastname as assessor_lastname')
            ->join('properties p', 'ass.property_id = p.id', 'left')
            ->join('transactions t', 'ass.transaction_id = t.id', 'left')
            ->join('users u', 't.assigned_to = u.user_id', 'left')
            ->where('ass.id', $notification['related_id'])
            ->get()
            ->getRowArray();

        $notification['related_entity'] = $assessment;
        return $notification;
    }

    /**
     * Get document notification with full context
     */
    private function getDocumentNotificationContext(array $notification): array
    {
        $document = $this->db->table('documents d')
            ->select('d.*, t.transaction_code, p.full_address as property_address')
            ->join('transactions t', 'd.transaction_id = t.id', 'left')
            ->join('properties p', 't.property_id = p.id', 'left')
            ->where('d.id', $notification['related_id'])
            ->get()
            ->getRowArray();

        $notification['related_entity'] = $document;
        return $notification;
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
