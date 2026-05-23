<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EkskulModel;
use App\Models\SiswaEkskulModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class AbsensiPdf extends BaseController
{
    public function cetak($ekskul_id)
    {
        $ekskulModel      = new EkskulModel();
        $siswaEkskulModel = new SiswaEkskulModel();

        $ekskul = $ekskulModel->find($ekskul_id);
        if (!$ekskul) {
            return redirect()->to('/dashboard/ekskul')->with('error', 'Ekskul tidak ditemukan!');
        }

        $bulan  = (int)($this->request->getGet('bulan') ?? date('n'));
        $tahun  = (int)($this->request->getGet('tahun') ?? date('Y'));

        $namaBulan = [
            1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
            5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
            9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
        ];

        $siswa = $siswaEkskulModel->getSiswaByEkskul($ekskul_id);

        // Urutkan berdasarkan kelas lalu nama
        usort($siswa, function($a, $b) {
            $kelas = strcmp($a['kelas'], $b['kelas']);
            return $kelas !== 0 ? $kelas : strcmp($a['nama'], $b['nama']);
        });

        $html = $this->buildHtml($ekskul, $siswa, $namaBulan[$bulan], $tahun);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'potrait');
        $dompdf->render();

        $namaFile = 'daftar_hadir_' . strtolower(str_replace(' ', '_', $ekskul['nama']))
                  . '_' . $namaBulan[$bulan] . '_' . $tahun . '.pdf';

        $dompdf->stream($namaFile, ['Attachment' => true]);
        exit;
    }

    private function buildHtml(array $ekskul, array $siswa, string $bulan, int $tahun): string
    {
        $namaEkskul = htmlspecialchars($ekskul['nama']);
        $jumlah     = count($siswa);

        // Baris tabel siswa
        $barisSiswa = '';
        foreach ($siswa as $i => $s) {
            $no    = $i + 1;
            $nama  = htmlspecialchars($s['nama']);
            $kelas = htmlspecialchars($s['kelas']);

            // 10 kolom tanggal kosong
            $kolomTanggal = str_repeat('<td class="td-hadir"></td>', 10);

            $bg = $i % 2 === 0 ? '#ffffff' : '#f8f7ff';
            $barisSiswa .= "
            <tr style='background:{$bg}'>
                <td class='td-no'>{$no}</td>
                <td class='td-nama'>{$nama}</td>
                <td class='td-kelas'>{$kelas}</td>
                {$kolomTanggal}
                <td class='td-hadir'></td>
            </tr>";
        }

        // Baris kosong tambahan jika siswa kurang dari 5 (minimal 5 baris)
        $tambahanBaris = '';
        if ($jumlah < 5) {
            for ($x = $jumlah; $x < 5; $x++) {
                $no   = $x + 1;
                $bg   = $x % 2 === 0 ? '#ffffff' : '#f8f7ff';
                $kolomTanggal = str_repeat('<td class="td-hadir"></td>', 10);
                $tambahanBaris .= "
                <tr style='background:{$bg}'>
                    <td class='td-no'>{$no}</td>
                    <td class='td-nama'></td>
                    <td class='td-kelas'></td>
                    {$kolomTanggal}
                    <td class='td-hadir'></td>
                </tr>";
            }
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
  font-family: 'DejaVu Sans', Arial, sans-serif;
  font-size: 11px; /* Sedikit dinaikkan agar lebih terbaca pada laporan formal */
  color: #000000;
  padding: 18px 24px;
  line-height: 1.4;
}

.header {
  text-align: center;
  margin-bottom: 36px;
}

.header .judul-utama {
  font-size: 14px;
  font-weight: bold;
  text-transform: uppercase;
  line-height: 1.3;
}

/* --- Gaya Tabel Standar Laporan --- */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 8px;
}

th {
  color: #000000;
  font-weight: bold;
  text-align: center;
  padding: 8px 4px;
  border: 1px solid #000000; /* Tebal garis standar hitam */
  font-size: 11px;
}

th.th-left {
  text-align: left;
  padding-left: 6px;
}

.th-group-tanggal {
  letter-spacing: 0.5px;
}

.th-sub-kosong {
  height: 14px;
}

td {
  border: 1px solid #000000; /* Mengganti warna kebiruan menjadi hitam standar */
  padding: 6px 4px;
  font-size: 10px;
  vertical-align: middle;
  color: #000000;
}

.td-no {
  text-align: center;
  width: 25px;
}

.td-nama {
  text-align: left;
  padding-left: 6px;
  min-width: 120px;
}

.td-kelas {
  text-align: center;
  width: 80px;
  white-space: nowrap;  /* Memaksa teks tetap dalam satu baris */
}

.td-hadir {
  text-align: center;
  width: 30px;
}

/* --- Gaya Tanda Tangan (Footer) --- */
.footer {
  margin-top: 30px; /* Jeda ruang tanda tangan lebih realistis */
  display: table;
  width: 100%;
}

.footer-inner {
  display: table-row;
}

.ttd-kanan {
  display: table-cell;
  width: 50%;
  font-size: 11px;
  vertical-align: top;
}

.ttd-kanan {
  text-align: left;
  padding-left: 70%;
}

.ttd-nama {
  margin-top: 60px; /* Ruang untuk tanda tangan fisik */
  border-bottom: 1px solid #000000; /* Menggunakan border-bottom standar laporan, bukan border-top */
  display: inline-block;
  padding-bottom: 2px;
  min-width: 160px;
  font-weight: bold;
}

/* --- Gaya Info Bar Kosong / Catatan --- */
.info-bar {
  background: transparent; /* Menghapus warna latar belakang biru */
  border: 1px solid #000000; /* Garis hitam standar */
  border-radius: 0; /* Menghapus rounded corner agar lebih formal */
  padding: 6px 10px;
  margin-bottom: 16px;
  font-size: 10px;
  color: #000000;
}
</style>
</head>
<body>

  <!-- Judul -->
  <div class="header">
    <div class="judul-utama">DAFTAR HADIR PESERTA</div>
    <div class="judul-utama">EKSTRAKURIKULER {$namaEkskul} SMKN 13 MALANG</div>
    <div class="judul-utama">{$bulan} Tahun {$tahun}</div>
  </div>


  <!-- Tabel -->
  <table>
    <thead>
      <!-- Baris 1: header kolom -->
      <tr>
        <th rowspan="2" style="width:22px">No</th>
        <th rowspan="2" class="th-left" style="min-width:100px">Nama Siswa</th>
        <th rowspan="2" style="width:38px">Kelas</th>
        <th colspan="10" class="th-group-tanggal">Tanggal</th>
        <th rowspan="2" style="width:36px">Ket.</th>
      </tr>
      <!-- Baris 2: sub-header tanggal (kosong untuk diisi manual) -->
      <tr>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
        <th class="th-sub-kosong"></th>
      </tr>
    </thead>
    <tbody>
      {$barisSiswa}
      {$tambahanBaris}
    </tbody>
  </table>

  <!-- Tanda Tangan -->
  <div class="footer">
    <div class="footer-inner">

      <div class="ttd-kanan">
        <div>Pembina Ekstrakurikuler {$namaEkskul},</div>
        <div>&nbsp;</div>
        <div class="ttd-nama">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      </div>
    </div>
  </div>

</body>
</html>
HTML;
    }
}