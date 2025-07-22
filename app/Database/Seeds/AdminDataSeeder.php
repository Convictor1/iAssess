<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminDataSeeder extends Seeder
{
    public function run()
    {
        // Get admin user
        $adminUser = $this->db->table('users')->where('role', 'admin')->get()->getRow();
        $assessorUser = $this->db->table('users')->where('role', 'assessor')->get()->getRow();
        $ownerUser = $this->db->table('users')->where('role', 'owner')->get()->getRow();

        if (!$adminUser) {
            echo "No admin user found. Please run UserSeeder first.\n";
            return;
        }

        // Create some sample notifications for admin
        $notifications = [
            [
                'user_id' => $adminUser->user_id,
                'title' => 'System Alert: High Transaction Volume',
                'message' => 'Transaction volume is 15% higher than usual today. Consider adding more assessors.',
                'type' => 'system_alert',
                'is_read' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ],
            [
                'user_id' => $adminUser->user_id,
                'title' => 'Approval Required: Property Assessment',
                'message' => 'A property assessment by Juan Santos requires your approval.',
                'type' => 'approval_required',
                'is_read' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))
            ],
            [
                'user_id' => $adminUser->user_id,
                'title' => 'Monthly Report Available',
                'message' => 'The system has generated the monthly performance report.',
                'type' => 'report',
                'is_read' => true,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ]
        ];

        $this->db->table('notifications')->insertBatch($notifications);

        echo "Admin test data created successfully!\n";
        echo "- 3 sample notifications for admin dashboard\n";
        echo "\nAdmin login: admin@iassess.local / admin123\n";
    }
}
