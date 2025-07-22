<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppointmentDataSeeder extends Seeder
{
    public function run()
    {
        // Get users
        $adminUser = $this->db->table('users')->where('role', 'admin')->get()->getRow();
        $assessorUser = $this->db->table('users')->where('role', 'assessor')->get()->getRow();
        $ownerUser = $this->db->table('users')->where('role', 'owner')->get()->getRow();

        if (!$assessorUser || !$ownerUser) {
            echo "Required users not found. Please run UserSeeder first.\n";
            return;
        }

        // Create additional appointments for testing
        $appointments = [
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('+2 days')),
                'appointment_time' => '10:00:00',
                'duration_minutes' => 60,
                'appointment_type' => 'property_inspection',
                'title' => 'Property Assessment - Residential',
                'description' => 'Comprehensive property assessment for tax declaration purposes',
                'location' => 'Property Site - Barangay San Rafael',
                'status' => 'pending',
                'priority' => 'normal',
                'reminder_sent' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('+3 days')),
                'appointment_time' => '14:00:00',
                'duration_minutes' => 45,
                'appointment_type' => 'document_verification',
                'title' => 'Document Review Meeting',
                'description' => 'Review and verification of submitted property documents',
                'location' => 'Municipal Assessor Office',
                'status' => 'confirmed',
                'priority' => 'normal',
                'reminder_sent' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('+5 days')),
                'appointment_time' => '09:00:00',
                'duration_minutes' => 30,
                'appointment_type' => 'consultation',
                'title' => 'Assessment Results Consultation',
                'description' => 'Discussion of property assessment results and next steps',
                'location' => 'Municipal Assessor Office',
                'status' => 'pending',
                'priority' => 'high',
                'reminder_sent' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('-1 day')),
                'appointment_time' => '11:00:00',
                'duration_minutes' => 30,
                'appointment_type' => 'follow_up',
                'title' => 'Follow-up Meeting',
                'description' => 'Follow-up on previous assessment and address concerns',
                'location' => 'Municipal Assessor Office',
                'status' => 'completed',
                'priority' => 'normal',
                'reminder_sent' => 1,
                'notes' => 'Meeting completed successfully. All concerns addressed.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('+1 week')),
                'appointment_time' => '15:00:00',
                'duration_minutes' => 45,
                'appointment_type' => 'assessment_review',
                'title' => 'Final Assessment Review',
                'description' => 'Final review of completed property assessment',
                'location' => 'Municipal Assessor Office',
                'status' => 'pending',
                'priority' => 'normal',
                'reminder_sent' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_assessor' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('-3 days')),
                'appointment_time' => '13:00:00',
                'duration_minutes' => 60,
                'appointment_type' => 'property_inspection',
                'title' => 'Commercial Property Inspection',
                'description' => 'Inspection of commercial property for reassessment',
                'location' => 'Property Site - Downtown Area',
                'status' => 'cancelled',
                'priority' => 'normal',
                'reminder_sent' => 1,
                'cancellation_reason' => 'Property owner unavailable due to emergency',
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
            ]
        ];

        // Insert appointments one by one for better error handling
        foreach ($appointments as $appointment) {
            $this->db->table('appointments')->insert($appointment);
        }

        // Create some notifications related to appointments
        $notifications = [
            [
                'user_id' => $ownerUser->user_id,
                'title' => 'Appointment Confirmed',
                'message' => 'Your appointment for property inspection has been confirmed',
                'type' => 'appointment',
                'is_read' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))
            ],
            [
                'user_id' => $assessorUser->user_id,
                'title' => 'New Appointment Scheduled',
                'message' => 'A new property inspection appointment has been scheduled for tomorrow',
                'type' => 'appointment',
                'is_read' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-30 minutes'))
            ],
            [
                'user_id' => $ownerUser->user_id,
                'title' => 'Appointment Reminder',
                'message' => 'Reminder: You have a document verification appointment tomorrow at 2:00 PM',
                'type' => 'reminder',
                'is_read' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-15 minutes')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-15 minutes'))
            ]
        ];

        $this->db->table('notifications')->insertBatch($notifications);

        echo "Appointment test data created successfully!\n";
        echo "- 6 sample appointments with various statuses\n";
        echo "- 3 appointment-related notifications\n";
        echo "- Appointments spanning past, present, and future dates\n";
        echo "\nAppointment statuses created:\n";
        echo "- Pending: 3 appointments\n";
        echo "- Confirmed: 1 appointment\n";
        echo "- Completed: 1 appointment\n";
        echo "- Cancelled: 1 appointment\n";
    }
}
