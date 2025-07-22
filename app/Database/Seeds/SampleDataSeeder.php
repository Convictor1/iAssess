<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Get the assessor user ID
        $assessorUser = $this->db->table('users')->where('email', 'assessor@iassess.local')->get()->getRow();
        if (!$assessorUser) {
            echo "Assessor user not found!\n";
            return;
        }

        // Get a property owner user ID
        $ownerUser = $this->db->table('users')->where('role', 'owner')->get()->getRow();
        if (!$ownerUser) {
            echo "Property owner not found!\n";
            return;
        }

        // Create sample transactions assigned to the assessor
        $transactions = [
            [
                'user_id' => $ownerUser->user_id,
                'assigned_to' => $assessorUser->user_id,
                'transaction_code' => 'TXN-' . date('Y') . '-001',
                'transaction_type' => 'assessment',
                'sub_type' => 'property_assessment',
                'tax_declaration_no' => 'TD-2024-12345',
                'title_number' => 'TCT-67890',
                'street' => '123 Sample Street',
                'barangay' => 'Barangay San Jose',
                'purpose' => 'Property assessment for tax declaration update and market value determination',
                'requestor_name' => $ownerUser->firstname . ' ' . $ownerUser->lastname,
                'contact_number' => $ownerUser->phone,
                'email_address' => $ownerUser->email,
                'requestor_address' => '123 Sample Street, Barangay San Jose',
                'cert_copies' => 2,
                'priority' => 'high',
                'status' => 'pending',
                'due_date' => date('Y-m-d', strtotime('+7 days')),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_to' => $assessorUser->user_id,
                'transaction_code' => 'TXN-' . date('Y') . '-002',
                'transaction_type' => 'certification',
                'sub_type' => 'true_copy_certification',
                'tax_declaration_no' => 'TD-2024-54321',
                'street' => '456 Example Avenue',
                'barangay' => 'Barangay Santa Maria',
                'purpose' => 'Certification of true copy for property transfer documentation',
                'requestor_name' => $ownerUser->firstname . ' ' . $ownerUser->lastname,
                'contact_number' => $ownerUser->phone,
                'email_address' => $ownerUser->email,
                'requestor_address' => '456 Example Avenue, Barangay Santa Maria',
                'cert_copies' => 1,
                'priority' => 'normal',
                'status' => 'in_progress',
                'due_date' => date('Y-m-d', strtotime('+14 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_to' => $assessorUser->user_id,
                'transaction_code' => 'TXN-' . date('Y') . '-003',
                'transaction_type' => 'revision',
                'sub_type' => 'assessment_revision',
                'tax_declaration_no' => 'TD-2024-98765',
                'street' => '789 Demo Road',
                'barangay' => 'Barangay Santo Niño',
                'purpose' => 'Revision of property assessment due to new improvements and renovations',
                'requestor_name' => $ownerUser->firstname . ' ' . $ownerUser->lastname,
                'contact_number' => $ownerUser->phone,
                'email_address' => $ownerUser->email,
                'requestor_address' => '789 Demo Road, Barangay Santo Niño',
                'cert_copies' => 3,
                'priority' => 'normal',
                'status' => 'pending',
                'due_date' => date('Y-m-d', strtotime('+10 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Insert transactions
        $this->db->table('transactions')->insertBatch($transactions);

        // Create sample appointments
        $appointments = [
            [
                'user_id' => $ownerUser->user_id,
                'assigned_to' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d'),
                'appointment_time' => '09:00:00',
                'appointment_type' => 'property_inspection',
                'purpose' => 'On-site property inspection for assessment',
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_to' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d'),
                'appointment_time' => '14:00:00',
                'appointment_type' => 'consultation',
                'purpose' => 'Property valuation consultation',
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $ownerUser->user_id,
                'assigned_to' => $assessorUser->user_id,
                'appointment_date' => date('Y-m-d', strtotime('+1 day')),
                'appointment_time' => '10:30:00',
                'appointment_type' => 'document_review',
                'purpose' => 'Review of property documents',
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Insert appointments
        $this->db->table('appointments')->insertBatch($appointments);

        echo "Sample data created successfully!\n";
        echo "- " . count($transactions) . " transactions assigned to assessor\n";
        echo "- " . count($appointments) . " appointments scheduled\n";
        echo "You can now test the assessor dashboard with real data.\n";
    }
}
