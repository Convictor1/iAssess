<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $currentDate = date('Y-m-d H:i:s');

        $data = [
            [
                'user_id' => 1,
                'type' => 'system_announcement',
                'title' => 'Welcome to iAssess',
                'message' => 'Welcome to the iAssess system. This platform helps manage property assessments efficiently.',
                'related_id' => null,
                'related_type' => null,
                'priority' => 'normal',
                'is_read' => 0,
                'is_archived' => 0,
                'read_at' => null,
                'expires_at' => null,
                'metadata' => null,
                'created_at' => $currentDate,
                'updated_at' => $currentDate
            ],
            [
                'user_id' => 1,
                'type' => 'transaction_update',
                'title' => 'Sample Transaction Assignment',
                'message' => 'You have been assigned to transaction TR-2025-001. Please review and begin processing.',
                'related_id' => 1,
                'related_type' => 'transaction',
                'priority' => 'high',
                'is_read' => 0,
                'is_archived' => 0,
                'read_at' => null,
                'expires_at' => null,
                'metadata' => null,
                'created_at' => $currentDate,
                'updated_at' => $currentDate
            ],
            [
                'user_id' => 2,
                'type' => 'appointment_reminder',
                'title' => 'Upcoming Property Assessment',
                'message' => 'You have a property assessment scheduled for tomorrow at 10:00 AM.',
                'related_id' => 1,
                'related_type' => 'appointment',
                'priority' => 'urgent',
                'is_read' => 0,
                'is_archived' => 0,
                'read_at' => null,
                'expires_at' => date('Y-m-d H:i:s', strtotime('+1 day')),
                'metadata' => null,
                'created_at' => $currentDate,
                'updated_at' => $currentDate
            ]
        ];

        // Insert the sample data
        $this->db->table('notifications')->insertBatch($data);
    }
}
