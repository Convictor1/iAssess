<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AssessorDataSeeder extends Seeder
{
    public function run()
    {
        // Get the assessor user ID
        $assessorUser = $this->db->table('users')->where('role', 'assessor')->get()->getRow();
        $ownerUser = $this->db->table('users')->where('role', 'owner')->get()->getRow();

        if (!$assessorUser || !$ownerUser) {
            echo "No assessor or owner user found. Please run UserSeeder first.\n";
            return;
        }

        // Update existing transactions to assign them to the assessor
        $this->db->table('transactions')
            ->whereIn('id', [1, 2, 3])
            ->update([
                'assigned_to' => $assessorUser->user_id,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        // Update specific statuses for testing
        $this->db->table('transactions')->where('id', 1)->update(['status' => 'pending', 'priority' => 'high']);
        $this->db->table('transactions')->where('id', 2)->update(['status' => 'in_progress', 'priority' => 'normal']);
        $this->db->table('transactions')->where('id', 3)->update(['status' => 'completed', 'priority' => 'normal']);

        // Create sample appointments
        $appointments = [
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d'),
                'appointment_time' => '09:00:00',
                'appointment_type' => 'property_inspection',
                'title' => 'Property Inspection',
                'description' => 'Physical inspection for property assessment',
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('+1 day')),
                'appointment_time' => '14:00:00',
                'appointment_type' => 'consultation',
                'title' => 'Property Valuation Consultation',
                'description' => 'Property valuation consultation meeting',
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('appointments')->insertBatch($appointments);

        echo "Sample assessor data created successfully!\n";
        echo "- 3 existing transactions assigned to assessor\n";
        echo "- 2 appointments created (today and tomorrow)\n";
        echo "- Transaction statuses: pending (high), in_progress (normal), completed (normal)\n";
    }
}
