<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['username' => 'admin01',   'nama' => 'Administrator',  'role' => 'admin'],
            ['username' => 'pembina01', 'nama' => 'Budi Santoso',   'role' => 'pembina'],
            ['username' => 'pembina02', 'nama' => 'Siti Rahayu',    'role' => 'pembina'],
            ['username' => 'pembina03', 'nama' => 'Agus Wijaya',    'role' => 'pembina'],
        ];
        $this->db->table('users')->insertBatch($data);
    }
}