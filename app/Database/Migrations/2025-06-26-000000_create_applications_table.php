<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateApplicationsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'transaction_code'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'transaction_type'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'sub_transaction'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'owner_name'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tax_declaration_nos'=> ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'title_number'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'unit_no'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'lot_no'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'block_no'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'street'             => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'location'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'barangay'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'cert_types'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'cert_copies'        => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'traceback_year'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'names_to_search'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'requestor_name'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'requestor_address'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'contact_number'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email_address'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'purpose'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'requirements'       => ['type' => 'TEXT', 'null' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'rating'             => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'remarks'            => ['type' => 'TEXT', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'processed_at'       => ['type' => 'DATETIME', 'null' => true],
            'ip_address'         => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('applications');
    }

    public function down()
    {
        $this->forge->dropTable('applications');
    }
}