<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PembinaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Budi Santoso', 'user_id' => 2, 'ekskul_id' => 1],
            ['nama' => 'Siti Rahayu',  'user_id' => 3, 'ekskul_id' => 2],
            ['nama' => 'Agus Wijaya',  'user_id' => 4, 'ekskul_id' => 3],
        ];
        $this->db->table('pembina')->insertBatch($data);
    }
}