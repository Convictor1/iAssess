<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        $appointmentDate = '2025-07-27';
        $data = [
            [
                'user_id' => 2, // Assessor
                'transaction_id' => 1,
                'appointment_type' => 'property_inspection',
                'appointment_date' => $appointmentDate,
                'appointment_time' => '09:00:00',
                'duration_minutes' => 90, // 1.5 hours
                'title' => 'Property Inspection - Initial Assessment',
                'description' => 'Initial property inspection for tax assessment purposes',
                'location' => '123 Main St, Sample City',
                'status' => 'scheduled',
                'notes' => 'Please have all property documents ready',
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => 2, // Assessor
                'transaction_id' => 2,
                'appointment_type' => 'consultation',
                'appointment_date' => $appointmentDate,
                'appointment_time' => '13:30:00',
                'duration_minutes' => 90, // 1.5 hours
                'title' => 'Property Value Consultation',
                'description' => 'Consultation regarding property value assessment',
                'location' => 'City Assessor\'s Office',
                'status' => 'scheduled',
                'notes' => 'Bring previous tax declarations if available',
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Insert the sample data
        $this->db->table('appointments')->insertBatch($data);
    }
}
