<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\EkskulModel;
use App\Models\SiswaEkskulModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Siswa extends BaseController
{
    protected $siswaModel;
    protected $ekskulModel;
    protected $siswaEkskulModel;

    public function __construct()
    {
        $this->siswaModel       = new SiswaModel();
        $this->ekskulModel      = new EkskulModel();
        $this->siswaEkskulModel = new SiswaEkskulModel();
    }

    public function index()
    {
        $keyword    = $this->request->getGet('q')       ?? '';
        $kelas      = $this->request->getGet('kelas')   ?? '';
        $perHalaman = (int)($this->request->getGet('per_halaman') ?? 50);
        $halaman    = (int)($this->request->getGet('halaman') ?? 1);

        if (!in_array($perHalaman, [25, 50, 70, 100])) $perHalaman = 50;
        if ($halaman < 1) $halaman = 1;

        $builder = $this->siswaModel->orderBy('kelas');

        if ($keyword) {
            $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('nis', $keyword)
                ->groupEnd();
        }
        if ($kelas) {
            $builder->where('kelas', $kelas);
        }

        $totalData  = $builder->countAllResults(false);
        $totalHalaman = max(1, ceil($totalData / $perHalaman));
        if ($halaman > $totalHalaman) $halaman = $totalHalaman;
        $offset = ($halaman - 1) * $perHalaman;

        $siswa = $builder->findAll($perHalaman, $offset);

        foreach ($siswa as &$s) {
            $s['ekskul'] = $this->siswaEkskulModel->getEkskulBySiswa($s['id']);
        }

        $semuaKelas = $this->siswaModel
            ->select('kelas')->distinct()
            ->orderBy('kelas')->findAll();

        $data = [
            'title'        => 'Data Siswa',
            'siswa'        => $siswa,
            'semuaKelas'   => $semuaKelas,
            'keyword'      => $keyword,
            'kelas'        => $kelas,
            'perHalaman'   => $perHalaman,
            'halaman'      => $halaman,
            'totalHalaman' => $totalHalaman,
            'totalData'    => $totalData,
            'offset'       => $offset,
        ];
        return view('admin/siswa/index', $data);
    }
    
    public function hapusMasal()
    {
        $ids = $this->request->getPost('ids');

        if (empty($ids)) {
            return redirect()->to('/dashboard/siswa')->with('error', 'Tidak ada siswa yang dipilih!');
        }

        foreach ($ids as $id) {
            $this->siswaEkskulModel->hapusBySiswa($id);
            $this->siswaModel->delete($id);
        }

        $jumlah = count($ids);
        return redirect()->to('/dashboard/siswa')->with('sukses', "$jumlah siswa berhasil dihapus!");
    }

    public function tambah()
    {
        $data = [
            'title'        => 'Tambah Siswa',
            'siswa'        => null,
            'ekskul'       => $this->ekskulModel->findAll(),
            'siswa_ekskul' => [],
        ];
        return view('admin/siswa/form', $data);
    }

    public function simpan()
    {
        $id = $this->siswaModel->insert([
            'nis'   => $this->request->getPost('nis'),
            'nama'  => $this->request->getPost('nama'),
            'kelas' => $this->request->getPost('kelas'),
        ]);

        $ekskul_ids = $this->request->getPost('ekskul_ids') ?? [];
        foreach ($ekskul_ids as $ekskul_id) {
            $this->siswaEkskulModel->insert([
                'siswa_id'  => $id,
                'ekskul_id' => $ekskul_id,
            ]);
        }

        return redirect()->to('/dashboard/siswa')->with('sukses', 'Siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $siswaEkskul = $this->siswaEkskulModel->getEkskulBySiswa($id);
        $data = [
            'title'        => 'Edit Siswa',
            'siswa'        => $this->siswaModel->find($id),
            'ekskul'       => $this->ekskulModel->findAll(),
            'siswa_ekskul' => array_column($siswaEkskul, 'id'),
        ];
        return view('admin/siswa/form', $data);
    }

    public function update($id)
    {
        $this->siswaModel->update($id, [
            'nis'   => $this->request->getPost('nis'),
            'nama'  => $this->request->getPost('nama'),
            'kelas' => $this->request->getPost('kelas'),
        ]);

        $this->siswaEkskulModel->hapusBySiswa($id);
        $ekskul_ids = $this->request->getPost('ekskul_ids') ?? [];
        foreach ($ekskul_ids as $ekskul_id) {
            $this->siswaEkskulModel->insert([
                'siswa_id'  => $id,
                'ekskul_id' => $ekskul_id,
            ]);
        }

        return redirect()->to('/dashboard/siswa')->with('sukses', 'Data siswa berhasil diubah!');
    }

    public function hapus($id)
    {
        $this->siswaEkskulModel->hapusBySiswa($id);
        $this->siswaModel->delete($id);
        return redirect()->to('/dashboard/siswa')->with('sukses', 'Siswa berhasil dihapus!');
    }

    // ── Download template Excel ──────────────────────────────
    public function template()
    {
        $ekskul = $this->ekskulModel->findAll();
        $namaEkskul = array_column($ekskul, 'nama');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');

        // Header
        $headers = ['NIS', 'Nama Lengkap', 'Kelas', 'Ekskul'];
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']],
                'alignment' => ['horizontal' => 'center'],
            ]);
            $sheet->getColumnDimension($col)->setWidth($i === 1 ? 30 : 20);
        }

        // Contoh data
        $contoh = [
            ['2401010', 'Nama Siswa Contoh', 'X-A', 'Pramuka'],
            ['2401010', 'Nama Siswa Contoh', 'X-A', 'Basket'],
            ['2401011', 'Siswa Lainnya',     'X-B', 'PMR'],
        ];
        foreach ($contoh as $r => $row) {
            foreach ($row as $c => $val) {
                $sheet->setCellValue(chr(65 + $c) . ($r + 2), $val);
            }
            $sheet->getStyle('A'.($r+2).':D'.($r+2))
                  ->getFill()->setFillType('solid')
                  ->getStartColor()->setRGB($r % 2 === 0 ? 'F5F3FF' : 'FFFFFF');
        }

        // Sheet petunjuk
        $petunjuk = $spreadsheet->createSheet();
        $petunjuk->setTitle('Petunjuk');
        $petunjuk->setCellValue('A1', 'PETUNJUK PENGISIAN');
        $petunjuk->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $info = [
            'A3'  => '1. Isi kolom NIS, Nama Lengkap, Kelas, dan Ekskul.',
            'A4'  => '2. Jika siswa ikut lebih dari 1 ekskul, tuliskan baris baru dengan NIS yang sama.',
            'A5'  => '3. Sistem otomatis akan menggabungkan data siswa yang sama.',
            'A6'  => '4. Nama ekskul harus sesuai persis dengan yang ada di sistem.',
            'A8'  => 'Daftar ekskul yang tersedia:',
        ];
        foreach ($info as $cell => $val) {
            $petunjuk->setCellValue($cell, $val);
        }
        $petunjuk->getStyle('A8')->getFont()->setBold(true);
        foreach ($namaEkskul as $i => $nama) {
            $petunjuk->setCellValue('A' . (9 + $i), '   • ' . $nama);
        }
        $petunjuk->getColumnDimension('A')->setWidth(60);

        // Output
        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_siswa.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // ── Import Excel ─────────────────────────────────────────
    public function import()
    {
        $file = $this->request->getFile('file_excel');

        if (!$file || !$file->isValid()) {
            return redirect()->to('/dashboard/siswa')->with('error', 'File tidak valid!');
        }

        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['xlsx', 'xls'])) {
            return redirect()->to('/dashboard/siswa')->with('error', 'Format file harus .xlsx atau .xls');
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet       = $spreadsheet->getActiveSheet();
            $rows        = $sheet->toArray(null, true, true, false);
        } catch (\Exception $e) {
            return redirect()->to('/dashboard/siswa')->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }

        // Ambil semua ekskul untuk mapping nama → id
        $semuaEkskul = $this->ekskulModel->findAll();
        $ekskulMap   = [];
        foreach ($semuaEkskul as $e) {
            $ekskulMap[strtolower(trim($e['nama']))] = $e['id'];
        }

        $berhasil  = 0;
        $dilewati  = 0;
        $errorList = [];

        // Kumpulkan data per NIS dulu (merge ekskul yang sama NIS)
        $dataPerNis = [];
        foreach ($rows as $i => $row) {
            if ($i === 0) continue; // skip header
            if (empty($row[0]) && empty($row[1])) continue; // skip baris kosong

            $nis   = trim((string)($row[0] ?? ''));
            $nama  = trim((string)($row[1] ?? ''));
            $kelas = trim((string)($row[2] ?? ''));
            $ekskul = trim((string)($row[3] ?? ''));

            if (empty($nis) || empty($nama) || empty($kelas)) {
                $errorList[] = "Baris " . ($i + 1) . ": NIS, Nama, atau Kelas kosong.";
                continue;
            }

            if (!isset($dataPerNis[$nis])) {
                $dataPerNis[$nis] = [
                    'nis'    => $nis,
                    'nama'   => $nama,
                    'kelas'  => $kelas,
                    'ekskul' => [],
                ];
            }

            // Tambahkan ekskul jika ada dan valid
            if (!empty($ekskul)) {
                $ekskulKey = strtolower($ekskul);
                if (isset($ekskulMap[$ekskulKey])) {
                    $eid = $ekskulMap[$ekskulKey];
                    if (!in_array($eid, $dataPerNis[$nis]['ekskul'])) {
                        $dataPerNis[$nis]['ekskul'][] = $eid;
                    }
                } else {
                    $errorList[] = "Baris " . ($i + 1) . ": Ekskul '$ekskul' tidak ditemukan di sistem.";
                }
            }
        }

        // Simpan ke database
        foreach ($dataPerNis as $nis => $data) {
            // Cek apakah NIS sudah ada
            $existing = $this->siswaModel->where('nis', $nis)->first();

            if ($existing) {
                // Update data siswa
                $siswa_id = $existing['id'];
                $this->siswaModel->update($siswa_id, [
                    'nama'  => $data['nama'],
                    'kelas' => $data['kelas'],
                ]);
                $dilewati++;
            } else {
                // Insert siswa baru
                $siswa_id = $this->siswaModel->insert([
                    'nis'   => $data['nis'],
                    'nama'  => $data['nama'],
                    'kelas' => $data['kelas'],
                ]);
                $berhasil++;
            }

            // Sync ekskul — tambahkan yang belum ada, jangan hapus yang lama
            foreach ($data['ekskul'] as $ekskul_id) {
                if (!$this->siswaEkskulModel->sudahTerdaftar($siswa_id, $ekskul_id)) {
                    $this->siswaEkskulModel->insert([
                        'siswa_id'  => $siswa_id,
                        'ekskul_id' => $ekskul_id,
                    ]);
                }
            }
        }

        $pesan = "Import selesai: $berhasil siswa baru ditambahkan, $dilewati data diperbarui.";
        if (!empty($errorList)) {
            $pesan .= " Peringatan: " . implode(' | ', $errorList);
        }

        return redirect()->to('/dashboard/siswa')->with('sukses', $pesan);
    }
}