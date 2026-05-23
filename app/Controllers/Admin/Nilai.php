<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NilaiModel;
use App\Models\SiswaModel;
use App\Models\EkskulModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Nilai extends BaseController
{
    protected $nilaiModel;
    protected $siswaModel;
    protected $ekskulModel;

    public function __construct()
    {
        $this->nilaiModel = new NilaiModel();
        $this->siswaModel = new SiswaModel();
        $this->ekskulModel = new EkskulModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q')      ?? '';
        $kelas   = $this->request->getGet('kelas')  ?? '';
        $urutan  = $this->request->getGet('urutan') ?? 'asc';

        $semuaKelas = $this->siswaModel
            ->select('kelas')->distinct()
            ->orderBy('kelas')->findAll();

        $data = [
            'title'      => 'Data Nilai',
            'nilaiList'  => $this->nilaiModel->getAllNilaiLengkap($keyword, $kelas, $urutan),
            'semuaKelas' => $semuaKelas,
            'keyword'    => $keyword,
            'kelas'      => $kelas,
            'urutan'     => $urutan,
        ];
        return view('admin/nilai/index', $data);
    }

    public function edit($nilai_id)
    {
        $nilai   = $this->nilaiModel->find($nilai_id);
        if (!$nilai) {
            return redirect()->to('/dashboard/nilai')->with('error', 'Data tidak ditemukan!');
        }

        $siswa  = $this->siswaModel->find($nilai['siswa_id']);
        $ekskul = $this->ekskulModel->find($nilai['ekskul_id']);

        $data = [
            'title'  => 'Edit Nilai',
            'nilai'  => $nilai,
            'siswa'  => $siswa,
            'ekskul' => $ekskul,
        ];
        return view('admin/nilai/form_edit', $data);
    }

    public function update($nilai_id)
    {
        $nilai_baru = $this->request->getPost('nilai');
        $this->nilaiModel->update($nilai_id, ['nilai' => $nilai_baru]);
        return redirect()->to('/dashboard/nilai')->with('sukses', 'Nilai berhasil diubah!');
    }

    public function hapus($nilai_id)
    {
        $this->nilaiModel->delete($nilai_id);
        return redirect()->to('/dashboard/nilai')->with('sukses', 'Nilai berhasil dihapus!');
    }

    public function ekspor()
    {
        $keyword = $this->request->getGet('q')      ?? '';
        $kelas   = $this->request->getGet('kelas')  ?? '';
        $urutan  = $this->request->getGet('urutan') ?? 'asc';

        $nilaiList = $this->nilaiModel->getAllNilaiLengkap($keyword, $kelas, $urutan);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Nilai');

        // Style header
        $styleHeader = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            'borders' => ['allBorders' => ['borderStyle' => 'thin', 'color' => ['rgb' => 'C7D2FE']]],
        ];

        // Cari semua ekskul unik yang muncul
        $semuaEkskul = $this->ekskulModel->orderBy('nama')->findAll();

        // Susun header dinamis: No, NIS, Nama, Kelas, [Ekskul1, Ekskul2, ...]
        $headers = ['No', 'NIS', 'Nama Siswa', 'Kelas'];
        foreach ($semuaEkskul as $e) {
            $headers[] = $e['nama'];
        }

        foreach ($headers as $i => $h) {
            $col = $this->numToCol($i);
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->applyFromArray($styleHeader);
            $sheet->getColumnDimension($col)->setWidth($i === 2 ? 28 : ($i < 4 ? 16 : 14));
        }
        $sheet->getRowDimension(1)->setRowHeight(22);

        // Isi data
        foreach ($nilaiList as $r => $siswa) {
            $row = $r + 2;

            // Map ekskul_id → nilai untuk siswa ini
            $nilaiMap = [];
            foreach ($siswa['ekskul_nilai'] as $en) {
                $nilaiMap[$en['ekskul_id']] = $en['nilai'] ?? '—';
            }

            $sheet->setCellValue('A' . $row, $r + 1);
            $sheet->setCellValue('B' . $row, $siswa['nis']);
            $sheet->setCellValue('C' . $row, $siswa['nama']);
            $sheet->setCellValue('D' . $row, $siswa['kelas']);

            foreach ($semuaEkskul as $ei => $e) {
                $col = $this->numToCol(4 + $ei);
                $nilaiVal = $nilaiMap[$e['id']] ?? '';
                $sheet->setCellValue($col . $row, $nilaiVal);

                // Warna nilai
                if (in_array($nilaiVal, ['A','B','C','D'])) {
                    $warna = ['A'=>'D1FAE5','B'=>'DBEAFE','C'=>'FEF3C7','D'=>'FEE2E2'];
                    $sheet->getStyle($col . $row)->getFill()
                        ->setFillType('solid')
                        ->getStartColor()->setRGB($warna[$nilaiVal]);
                }

                $sheet->getStyle($col . $row)->getAlignment()
                    ->setHorizontal('center');
            }

            // Warna baris selang-seling
            if ($r % 2 === 0) {
                $lastCol = $this->numToCol(count($headers) - 1);
                $sheet->getStyle('A'.$row.':'.$lastCol.$row)
                    ->getFill()->setFillType('solid')
                    ->getStartColor()->setRGB('F5F3FF');
            }
        }

        // Border semua data
        if (count($nilaiList) > 0) {
            $lastCol = $this->numToCol(count($headers) - 1);
            $lastRow = count($nilaiList) + 1;
            $sheet->getStyle('A1:' . $lastCol . $lastRow)->applyFromArray([
                'borders' => ['allBorders' => [
                    'borderStyle' => 'thin',
                    'color'       => ['rgb' => 'E0E7FF'],
                ]],
            ]);
        }

        // Freeze baris header
        $sheet->freezePane('A2');

        $namaFile = 'rekap_nilai_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $namaFile . '"');
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    // Helper: angka kolom → huruf (0=A, 1=B, ..., 25=Z, 26=AA, dst)
    private function numToCol(int $n): string
    {
        $col = '';
        do {
            $col = chr(65 + ($n % 26)) . $col;
            $n   = intdiv($n, 26) - 1;
        } while ($n >= 0);
        return $col;
    }
}