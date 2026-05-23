<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableEkskul extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'   => ['type' => 'INT', 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('ekskul');
    }

    public function down()
    {
        $this->forge->dropTable('ekskul');
    }
}