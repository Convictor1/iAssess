<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppointmentsTable extends Migration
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
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'transaction_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'appointment_type' => [
                'type' => 'ENUM',
                'constraint' => ['consultation', 'document_submission', 'property_inspection', 'meeting', 'other'],
                'null' => false,
            ],
            'appointment_date' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'appointment_time' => [
                'type' => 'TIME',
                'null' => false,
            ],
            'duration_minutes' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 30,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'assigned_assessor' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'confirmed', 'rescheduled', 'completed', 'cancelled', 'no_show'],
                'default' => 'pending',
            ],
            'priority' => [
                'type' => 'ENUM',
                'constraint' => ['low', 'normal', 'high', 'urgent'],
                'default' => 'normal',
            ],
            'reminder_sent' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'cancellation_reason' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'rescheduled_from' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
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
        $this->forge->addForeignKey('user_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('transaction_id', 'transactions', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_assessor', 'users', 'user_id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('rescheduled_from', 'appointments', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('appointments');

        // Add indexes
        $this->db->query('CREATE INDEX idx_appointments_user_id ON appointments(user_id)');
        $this->db->query('CREATE INDEX idx_appointments_date_time ON appointments(appointment_date, appointment_time)');
        $this->db->query('CREATE INDEX idx_appointments_status ON appointments(status)');
    }

    public function down()
    {
        $this->forge->dropTable('appointments');
    }
}
