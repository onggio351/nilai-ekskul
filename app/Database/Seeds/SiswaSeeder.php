<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nis' => '2401001', 'nama' => 'Andi Pratama',    'kelas' => 'X-A'],
            ['nis' => '2401002', 'nama' => 'Bela Safitri',    'kelas' => 'X-A'],
            ['nis' => '2401003', 'nama' => 'Candra Kusuma',   'kelas' => 'X-B'],
            ['nis' => '2401004', 'nama' => 'Dewi Lestari',    'kelas' => 'X-B'],
            ['nis' => '2401005', 'nama' => 'Eko Prasetyo',    'kelas' => 'XI-A'],
            ['nis' => '2401006', 'nama' => 'Fitri Handayani', 'kelas' => 'XI-A'],
            ['nis' => '2401007', 'nama' => 'Galih Wicaksono', 'kelas' => 'XI-B'],
            ['nis' => '2401008', 'nama' => 'Hana Pertiwi',    'kelas' => 'XI-B'],
        ];
        $this->db->table('siswa')->insertBatch($data);
    }
}