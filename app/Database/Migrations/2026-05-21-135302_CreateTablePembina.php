<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTablePembina extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'user_id'   => ['type' => 'INT'],
            'ekskul_id' => ['type' => 'INT'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('pembina');
    }

    public function down()
    {
        $this->forge->dropTable('pembina');
    }
}