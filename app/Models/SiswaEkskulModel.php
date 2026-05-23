<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaEkskulModel extends Model
{
    protected $table      = 'siswa_ekskul';
    protected $primaryKey = 'id';
    protected $allowedFields = ['siswa_id', 'ekskul_id'];

    // Ambil semua ekskul yang diikuti satu siswa
    public function getEkskulBySiswa($siswa_id)
    {
        return $this->db->table('siswa_ekskul se')
            ->select('e.id, e.nama')
            ->join('ekskul e', 'e.id = se.ekskul_id')
            ->where('se.siswa_id', $siswa_id)
            ->get()->getResultArray();
    }

    // Ambil semua siswa yang ikut satu ekskul
    public function getSiswaByEkskul($ekskul_id)
    {
        return $this->db->table('siswa_ekskul se')
            ->select('s.id, s.nis, s.nama, s.kelas')
            ->join('siswa s', 's.id = se.siswa_id')
            ->where('se.ekskul_id', $ekskul_id)
            ->get()->getResultArray();
    }

    // Cek apakah siswa sudah terdaftar di ekskul tertentu
    public function sudahTerdaftar($siswa_id, $ekskul_id)
    {
        return $this->where('siswa_id', $siswa_id)
                    ->where('ekskul_id', $ekskul_id)
                    ->first();
    }

    // Hapus semua ekskul milik satu siswa
    public function hapusBySiswa($siswa_id)
    {
        return $this->where('siswa_id', $siswa_id)->delete();
    }
}