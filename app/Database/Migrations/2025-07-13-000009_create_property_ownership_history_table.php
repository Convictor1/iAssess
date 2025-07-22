<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePropertyOwnershipHistoryTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'property_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'owner_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'ownership_type' => [
                'type' => 'ENUM',
                'constraint' => ['full', 'partial', 'joint', 'corporate', 'trust', 'other'],
                'default' => 'full',
                'null' => false,
            ],
            'ownership_percentage' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'default' => 100.00,
            ],
            'date_acquired' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'date_transferred' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'acquisition_type' => [
                'type' => 'ENUM',
                'constraint' => ['purchase', 'inheritance', 'donation', 'exchange', 'judicial', 'other'],
                'null' => true,
            ],
            'transfer_document' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'is_current' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
                'default' => null,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'property_owners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('property_ownership_history');

        // Add indexes
        $this->db->query('CREATE INDEX idx_property_ownership_history_property_id ON property_ownership_history(property_id)');
        $this->db->query('CREATE INDEX idx_property_ownership_history_owner_id ON property_ownership_history(owner_id)');
    }

    public function down()
    {
        $this->forge->dropTable('property_ownership_history');
    }
}
