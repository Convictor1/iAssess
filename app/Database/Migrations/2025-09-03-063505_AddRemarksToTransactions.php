<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRemarksToTransactions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transactions', [
            'remarks' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
                'null'       => true,
                'after'      => 'requirements', // Add after requirements column
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transactions', 'remarks');
    }
}
