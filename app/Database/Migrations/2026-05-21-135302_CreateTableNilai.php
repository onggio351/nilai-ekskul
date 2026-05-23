<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableNilai extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'auto_increment' => true],
            'siswa_id'  => ['type' => 'INT'],
            'ekskul_id' => ['type' => 'INT'],
            'nilai'     => ['type' => 'ENUM', 'constraint' => ['A','B','C','D'], 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('nilai');
    }

    public function down()
    {
        $this->forge->dropTable('nilai');
    }
}