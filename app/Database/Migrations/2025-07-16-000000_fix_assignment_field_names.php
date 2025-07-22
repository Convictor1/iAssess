<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixAssignmentFieldNames extends Migration
{
    public function up()
    {
        // Fix appointments table - rename assigned_assessor to assigned_to
        $this->forge->modifyColumn('appointments', [
            'assigned_assessor' => [
                'name' => 'assigned_to',
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ]
        ]);

        // Update foreign key constraint
        $this->db->query("ALTER TABLE `appointments` DROP FOREIGN KEY `fk_appointments_assigned_assessor`");
        $this->db->query("ALTER TABLE `appointments` ADD CONSTRAINT `fk_appointments_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE");

        // Update index
        $this->db->query("ALTER TABLE `appointments` DROP INDEX `idx_appointments_assigned_assessor`");
        $this->db->query("ALTER TABLE `appointments` ADD INDEX `idx_appointments_assigned_to` (`assigned_to`)");
        $this->db->query("ALTER TABLE `appointments` ADD INDEX `idx_appointments_assessor_date` (`assigned_to`, `appointment_date`)");
    }

    public function down()
    {
        // Revert appointments table changes
        $this->forge->modifyColumn('appointments', [
            'assigned_to' => [
                'name' => 'assigned_assessor',
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ]
        ]);

        // Revert foreign key constraint
        $this->db->query("ALTER TABLE `appointments` DROP FOREIGN KEY `fk_appointments_assigned_to`");
        $this->db->query("ALTER TABLE `appointments` ADD CONSTRAINT `fk_appointments_assigned_assessor` FOREIGN KEY (`assigned_assessor`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE");

        // Revert indexes
        $this->db->query("ALTER TABLE `appointments` DROP INDEX `idx_appointments_assigned_to`");
        $this->db->query("ALTER TABLE `appointments` DROP INDEX `idx_appointments_assessor_date`");
        $this->db->query("ALTER TABLE `appointments` ADD INDEX `idx_appointments_assigned_assessor` (`assigned_assessor`)");
    }
}