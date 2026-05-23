<?php

namespace App\Controllers\Pembina;

use App\Controllers\BaseController;
use App\Models\PembinaModel;
use App\Models\EkskulModel;
use App\Models\SiswaEkskulModel;
use App\Models\NilaiModel;
use App\Models\SiswaModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class EkskulPembina extends BaseController
{
    protected $pembinaModel;
    protected $ekskulModel;
    protected $siswaEkskulModel;
    protected $nilaiModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->pembinaModel     = new PembinaModel();
        $this->ekskulModel      = new EkskulModel();
        $this->siswaEkskulModel = new SiswaEkskulModel();
        $this->nilaiModel       = new NilaiModel();
        $this->siswaModel       = new SiswaModel();
    }

    public function index()
    {
        $user_id = session()->get('user_id');
        $pembina = $this->pembinaModel->getByUserId($user_id);

        if (!$pembina) return redirect()->to('/auth/logout');

        $ekskul      = $this->ekskulModel->find($pembina['ekskul_id']);
        $semuaSiswa  = $this->siswaEkskulModel->getSiswaByEkskul($pembina['ekskul_id']);
        $sudahDinilai = 0;

        foreach ($semuaSiswa as $s) {
            $n = $this->nilaiModel->getNilaiBySiswaEkskul($s['id'], $pembina['ekskul_id']);
            if ($n && $n['nilai']) $sudahDinilai++;
        }

        $data = [
            'title'         => 'Ekskul Saya',
            'pembina'       => $pembina,
            'ekskul'        => $ekskul,
            'total_siswa'   => count($semuaSiswa),
            'sudah_dinilai' => $sudahDinilai,
            'belum_dinilai' => count($semuaSiswa) - $sudahDinilai,
        ];
        return view('pembina/pilih_ekskul', $data);
    }

    public function nilai($ekskul_id)
    {
        $user_id = session()->get('user_id');
        $pembina = $this->pembinaModel->getByUserId($user_id);

        if (!$pembina || $pembina['ekskul_id'] != $ekskul_id) {
            return redirect()->to('/pembina/ekskul');
        }

        $kelas      = $this->request->getGet('kelas') ?? '';
        $ekskul     = $this->ekskulModel->find($ekskul_id);
        $semuaSiswa = $this->siswaEkskulModel->getSiswaByEkskul($ekskul_id);

        // Kumpulkan semua kelas unik
        $semuaKelas = array_unique(array_column($semuaSiswa, 'kelas'));
        sort($semuaKelas);

        // Filter kelas
        $siswa = $kelas
            ? array_filter($semuaSiswa, fn($s) => $s['kelas'] === $kelas)
            : $semuaSiswa;
        $siswa = array_values($siswa);

        foreach ($siswa as &$s) {
            $n = $this->nilaiModel->getNilaiBySiswaEkskul($s['id'], $ekskul_id);
            $s['nilai']    = $n['nilai'] ?? null;
            $s['nilai_id'] = $n['id']    ?? null;
        }

        $data = [
            'title'          => 'Input Nilai — ' . $ekskul['nama'],
            'ekskul'         => $ekskul,
            'siswa'          => $siswa,
            'ekskul_id'      => $ekskul_id,
            'semuaKelas'     => $semuaKelas,
            'kelasDipilih'   => $kelas,
            'show_popup'     => session()->getFlashdata('show_popup'),
            'nilai_tersimpan'=> session()->getFlashdata('nilai_tersimpan'),
        ];
        return view('pembina/input_nilai', $data);
    }

    public function simpan()
    {
        $ekskul_id  = $this->request->getPost('ekskul_id');
        $nilai_list = $this->request->getPost('nilai') ?? [];
        $tersimpan  = [];

        $semuaSiswa = $this->siswaEkskulModel->getSiswaByEkskul($ekskul_id);
        $siswaMap   = array_column($semuaSiswa, null, 'id');

        foreach ($nilai_list as $siswa_id => $nilai) {
            if (empty($nilai)) continue;

            $existing = $this->nilaiModel->getNilaiBySiswaEkskul($siswa_id, $ekskul_id);
            if ($existing) {
                $this->nilaiModel->update($existing['id'], ['nilai' => $nilai]);
            } else {
                $this->nilaiModel->insert([
                    'siswa_id'  => $siswa_id,
                    'ekskul_id' => $ekskul_id,
                    'nilai'     => $nilai,
                ]);
            }

            if (isset($siswaMap[$siswa_id])) {
                $tersimpan[] = [
                    'nama'  => $siswaMap[$siswa_id]['nama'],
                    'kelas' => $siswaMap[$siswa_id]['kelas'],
                    'nilai' => $nilai,
                ];
            }
        }

        session()->setFlashdata('show_popup', true);
        session()->setFlashdata('nilai_tersimpan', $tersimpan);

        $kelas = $this->request->getPost('kelas_filter') ?? '';
        $qs    = $kelas ? '?kelas=' . urlencode($kelas) : '';

        return redirect()->to('/pembina/nilai/' . $ekskul_id . $qs);
    }

    public function hapusNilai($nilai_id)
    {
        $nilai     = $this->nilaiModel->find($nilai_id);
        $ekskul_id = $nilai['ekskul_id'];
        $this->nilaiModel->delete($nilai_id);
        return redirect()->to('/pembina/nilai/' . $ekskul_id)
                         ->with('sukses', 'Nilai berhasil dihapus.');
    }

    // ── Download template import nilai ──────────────────────
    public function templateNilai($ekskul_id)
    {
        $user_id = session()->get('user_id');
        $pembina = $this->pembinaModel->getByUserId($user_id);

        if (!$pembina || $pembina['ekskul_id'] != $ekskul_id) {
            return redirect()->to('/pembina/ekskul');
        }

        $ekskul = $this->ekskulModel->find($ekskul_id);
        $siswa  = $this->siswaEkskulModel->getSiswaByEkskul($ekskul_id);

        // Urutkan kelas lalu nama
        usort($siswa, fn($a,$b) => $a['kelas'] === $b['kelas']
            ? strcmp($a['nama'], $b['nama'])
            : strcmp($a['kelas'], $b['kelas']));

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Input Nilai');

        // Style
        $styleHeader = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            'borders' => ['allBorders' => ['borderStyle' => 'thin',
                          'color' => ['rgb' => 'C7D2FE']]],
        ];
        $stylePetunjuk = [
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FEF3C7']],
            'font' => ['color' => ['rgb' => '92400E'], 'italic' => true],
        ];

        // Baris 1: info ekskul
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'Template Import Nilai — Ekskul: ' . $ekskul['nama']);
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => '3730A3']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'EEF2FF']],
            'alignment' => ['horizontal' => 'center'],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // Baris 2: petunjuk
        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', 'Isi kolom NILAI dengan: A, B, C, atau D. Kosongkan jika tidak ingin dinilai. Jangan ubah kolom lainnya.');
        $sheet->getStyle('A2')->applyFromArray($stylePetunjuk);
        $sheet->getRowDimension(2)->setRowHeight(16);

        // Baris 3: header tabel
        $headers = ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Nilai (A/B/C/D)'];
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '3', $h);
            $sheet->getStyle($col . '3')->applyFromArray($styleHeader);
        }
        $sheet->getRowDimension(3)->setRowHeight(20);

        // Lebar kolom
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(14);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(18);

        // Data siswa
        foreach ($siswa as $i => $s) {
            $row = $i + 4;
            $bg  = $i % 2 === 0 ? 'F5F3FF' : 'FFFFFF';

            $sheet->setCellValue('A' . $row, $i + 1);
            $sheet->setCellValue('B' . $row, $s['nis']);
            $sheet->setCellValue('C' . $row, $s['nama']);
            $sheet->setCellValue('D' . $row, $s['kelas']);
            $sheet->setCellValue('E' . $row, ''); // kolom nilai dikosongkan

            // Style baris data
            $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray([
                'fill'      => ['fillType'=>'solid','startColor'=>['rgb'=>$bg]],
                'borders'   => ['allBorders'=>['borderStyle'=>'thin',
                                'color'=>['rgb'=>'E0E7FF']]],
                'alignment' => ['vertical' => 'center'],
            ]);

            // Kolom nilai — highlight kuning + tebal
            $sheet->getStyle('E' . $row)->applyFromArray([
                'fill'      => ['fillType'=>'solid','startColor'=>['rgb'=>'FFFBEB']],
                'font'      => ['bold'=>true,'color'=>['rgb'=>'92400E']],
                'borders'   => ['allBorders'=>['borderStyle'=>'medium',
                                'color'=>['rgb'=>'FCD34D']]],
                'alignment' => ['horizontal'=>'center','vertical'=>'center'],
            ]);

            // Validasi dropdown A/B/C/D
            $validation = $sheet->getCell('E' . $row)->getDataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(true);
            $validation->setShowDropDown(false);
            $validation->setFormula1('"A,B,C,D"');
            $validation->setShowErrorMessage(true);
            $validation->setErrorTitle('Nilai tidak valid');
            $validation->setError('Isi dengan A, B, C, atau D saja.');

            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        // Freeze header
        $sheet->freezePane('A4');

        $namaFile = 'template_nilai_' . strtolower(str_replace(' ', '_', $ekskul['nama'])) . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $namaFile . '"');
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    // ── Import nilai dari Excel ──────────────────────────────
    public function importNilai($ekskul_id)
    {
        $user_id = session()->get('user_id');
        $pembina = $this->pembinaModel->getByUserId($user_id);

        if (!$pembina || $pembina['ekskul_id'] != $ekskul_id) {
            return redirect()->to('/pembina/ekskul');
        }

        $file = $this->request->getFile('file_nilai');

        if (!$file || !$file->isValid()) {
            return redirect()->to('/pembina/nilai/' . $ekskul_id)
                             ->with('error_import', 'File tidak valid!');
        }

        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['xlsx', 'xls'])) {
            return redirect()->to('/pembina/nilai/' . $ekskul_id)
                             ->with('error_import', 'Format harus .xlsx atau .xls');
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet       = $spreadsheet->getActiveSheet();
            $rows        = $sheet->toArray(null, true, true, false);
        } catch (\Exception $e) {
            return redirect()->to('/pembina/nilai/' . $ekskul_id)
                             ->with('error_import', 'Gagal membaca file: ' . $e->getMessage());
        }

        $nilaiValid = ['A','B','C','D'];
        $berhasil   = 0;
        $dilewati   = 0;
        $error      = [];

        // Data mulai baris ke-4 (index 3), skip baris 1-3 (info+header)
        foreach ($rows as $i => $row) {
            if ($i < 3) continue; // skip header
            if (empty($row[1]) && empty($row[2])) continue; // baris kosong

            $nis   = trim((string)($row[1] ?? ''));
            $nilai = strtoupper(trim((string)($row[4] ?? '')));

            if (empty($nis)) continue;
            if (empty($nilai)) { $dilewati++; continue; }

            if (!in_array($nilai, $nilaiValid)) {
                $error[] = "Baris " . ($i + 1) . ": Nilai '$nilai' tidak valid (harus A/B/C/D).";
                continue;
            }

            // Cari siswa berdasarkan NIS
            $siswa = $this->siswaModel->where('nis', $nis)->first();
            if (!$siswa) {
                $error[] = "Baris " . ($i + 1) . ": NIS '$nis' tidak ditemukan.";
                continue;
            }

            // Cek apakah siswa terdaftar di ekskul ini
            $terdaftar = $this->siswaEkskulModel->sudahTerdaftar($siswa['id'], $ekskul_id);
            if (!$terdaftar) {
                $error[] = "Baris " . ($i + 1) . ": Siswa '$nis' tidak terdaftar di ekskul ini.";
                continue;
            }

            // Simpan atau update nilai
            $existing = $this->nilaiModel->getNilaiBySiswaEkskul($siswa['id'], $ekskul_id);
            if ($existing) {
                $this->nilaiModel->update($existing['id'], ['nilai' => $nilai]);
            } else {
                $this->nilaiModel->insert([
                    'siswa_id'  => $siswa['id'],
                    'ekskul_id' => $ekskul_id,
                    'nilai'     => $nilai,
                ]);
            }
            $berhasil++;
        }

        $pesan = "Import selesai: $berhasil nilai berhasil disimpan" .
                 ($dilewati ? ", $dilewati baris dilewati (kosong)" : "") . ".";
        if (!empty($error)) {
            $pesan .= " | Peringatan: " . implode(' · ', $error);
        }

        session()->setFlashdata('show_popup', false);
        return redirect()->to('/pembina/nilai/' . $ekskul_id)->with('sukses', $pesan);
    }
}