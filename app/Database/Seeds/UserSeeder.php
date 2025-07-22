<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'firstname' => 'Admin',
                'lastname' => 'User',
                'email' => 'admin@iassess.local',
                'phone' => '1234567890',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'firstname' => 'Default',
                'lastname' => 'Assessor',
                'email' => 'assessor@iassess.local',
                'phone' => '1234567891',
                'password' => password_hash('assessor123', PASSWORD_DEFAULT),
                'role' => 'assessor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Insert the sample data
        $this->db->table('users')->insertBatch($data);
    }
}
