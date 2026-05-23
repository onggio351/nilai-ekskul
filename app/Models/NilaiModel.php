<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table         = 'nilai';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['siswa_id', 'ekskul_id', 'nilai'];

    public function getNilaiByEkskul($ekskul_id)
    {
        return $this->db->table('siswa_ekskul se')
            ->select('se.siswa_id, s.nis, s.nama, s.kelas, n.nilai, n.id as nilai_id')
            ->join('siswa s', 's.id = se.siswa_id')
            ->join('nilai n', 'n.siswa_id = se.siswa_id AND n.ekskul_id = se.ekskul_id', 'left')
            ->where('se.ekskul_id', $ekskul_id)
            ->get()->getResultArray();
    }

    public function getNilaiBySiswaEkskul($siswa_id, $ekskul_id)
    {
        return $this->where('siswa_id', $siswa_id)
                    ->where('ekskul_id', $ekskul_id)
                    ->first();
    }

    // Ambil semua nilai lengkap dengan info siswa + ekskul (untuk menu admin)
    public function getAllNilaiLengkap($keyword = '', $kelas = '', $urutan = 'asc')
    {
        // Ambil semua siswa yang punya ekskul
        $siswaList = $this->db->table('siswa s')
            ->select('s.id, s.nis, s.nama, s.kelas')
            ->join('siswa_ekskul se', 'se.siswa_id = s.id')
            ->groupBy('s.id')
            ->orderBy('s.nama', $urutan);

        if ($keyword) {
            $siswaList->groupStart()
                ->like('s.nama', $keyword)
                ->orLike('s.nis', $keyword)
                ->groupEnd();
        }
        if ($kelas) {
            $siswaList->where('s.kelas', $kelas);
        }

        $siswaRows = $siswaList->get()->getResultArray();

        // Untuk setiap siswa, ambil semua ekskul + nilainya
        $result = [];
        foreach ($siswaRows as $s) {
            $ekskulNilai = $this->db->table('siswa_ekskul se')
                ->select('e.id as ekskul_id, e.nama as ekskul_nama, n.id as nilai_id, n.nilai')
                ->join('ekskul e', 'e.id = se.ekskul_id')
                ->join('nilai n', 'n.siswa_id = se.siswa_id AND n.ekskul_id = se.ekskul_id', 'left')
                ->where('se.siswa_id', $s['id'])
                ->get()->getResultArray();

            $result[] = [
                'id'          => $s['id'],
                'nis'         => $s['nis'],
                'nama'        => $s['nama'],
                'kelas'       => $s['kelas'],
                'ekskul_nilai'=> $ekskulNilai,
            ];
        }

        return $result;
    }
}