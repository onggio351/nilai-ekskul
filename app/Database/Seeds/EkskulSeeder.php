<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EkskulSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Pramuka'],
            ['nama' => 'PMR'],
            ['nama' => 'Basket'],
            ['nama' => 'Paduan Suara'],
        ];
        $this->db->table('ekskul')->insertBatch($data);
    }
}