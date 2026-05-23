<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableSiswaEkskul extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'auto_increment' => true],
            'siswa_id'  => ['type' => 'INT'],
            'ekskul_id' => ['type' => 'INT'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('siswa_ekskul');
    }

    public function down()
    {
        $this->forge->dropTable('siswa_ekskul');
    }
}