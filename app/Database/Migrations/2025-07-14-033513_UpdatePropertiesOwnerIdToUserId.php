<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdatePropertiesOwnerIdToUserId extends Migration
{
    public function up()
    {
        // Use raw SQL to rename the column and update foreign key constraints

        // Step 1: Drop the existing foreign key constraint if it exists
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        try {
            $this->db->query('ALTER TABLE properties DROP FOREIGN KEY properties_owner_id_foreign');
        } catch (\Exception $e) {
            // Foreign key might not exist, continue
        }

        // Step 2: Rename the column from owner_id to user_id
        $this->db->query('ALTER TABLE properties CHANGE owner_id user_id INT NULL COMMENT "Reference to users table"');

        // Step 3: Add the new foreign key constraint pointing to users table
        try {
            $this->db->query('ALTER TABLE properties ADD CONSTRAINT properties_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE');
        } catch (\Exception $e) {
            // Log the error but continue
            log_message('error', 'Could not add foreign key: ' . $e->getMessage());
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function down()
    {
        // Reverse the changes

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        // Drop the foreign key constraint
        try {
            $this->db->query('ALTER TABLE properties DROP FOREIGN KEY properties_user_id_foreign');
        } catch (\Exception $e) {
            // Foreign key might not exist, continue
        }

        // Rename the column back from user_id to owner_id
        $this->db->query('ALTER TABLE properties CHANGE user_id owner_id INT NULL');

        // Re-add the original foreign key to property_owners if needed
        try {
            $this->db->query('ALTER TABLE properties ADD CONSTRAINT properties_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES property_owners(id) ON DELETE SET NULL ON UPDATE CASCADE');
        } catch (\Exception $e) {
            // Log the error but continue
            log_message('error', 'Could not add foreign key: ' . $e->getMessage());
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
