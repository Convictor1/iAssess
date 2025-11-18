<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameOwnerIdToUserIdInParcels extends Migration
{
    public function up()
    {
        // Guard: only change if column exists
        $fields = $this->db->getFieldData('parcels');
        $hasOwner = false;
        $hasUser = false;
        foreach ($fields as $f) {
            if ($f->name === 'owner_id')
                $hasOwner = true;
            if ($f->name === 'user_id')
                $hasUser = true;
        }

        // Drop existing FK on owner_id if any (best-effort)
        try {
            $this->db->query('ALTER TABLE parcels DROP FOREIGN KEY fk_parcels_owner_id');
        } catch (\Throwable $e) {
        }

        if ($hasOwner && !$hasUser) {
            $this->forge->modifyColumn('parcels', [
                'owner_id' => [
                    'name' => 'user_id',
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                ],
            ]);
        }

        // Add index and FK to users(user_id) with safe behavior
        $this->forge->addKey('user_id');
        // Create the FK if it doesn't exist yet
        try {
            $this->db->query('ALTER TABLE parcels ADD CONSTRAINT fk_parcels_user_id FOREIGN KEY (user_id) REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE SET NULL');
        } catch (\Throwable $e) {
            // ignore if FK already exists
        }
    }

    public function down()
    {
        // Drop FK if exists
        try {
            $this->db->query('ALTER TABLE parcels DROP FOREIGN KEY fk_parcels_user_id');
        } catch (\Throwable $e) {
        }

        $fields = $this->db->getFieldData('parcels');
        $hasUser = false;
        $hasOwner = false;
        foreach ($fields as $f) {
            if ($f->name === 'user_id')
                $hasUser = true;
            if ($f->name === 'owner_id')
                $hasOwner = true;
        }

        if ($hasUser && !$hasOwner) {
            $this->forge->modifyColumn('parcels', [
                'user_id' => [
                    'name' => 'owner_id',
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                ],
            ]);
        }

        // Best-effort recreate old FK name to property_owners if it existed (optional, skip)
    }
}


