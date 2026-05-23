<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
$bulanDipilih = $_GET['bulan'] ?? date('n');
$tahunDipilih = $_GET['tahun'] ?? date('Y');
$namaBulan = [
    1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
    5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
    9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
];
?>

<div class="flex items-center justify-between mb-4 flex-wrap gap-2">
  <h2 class="text-xl font-bold text-gray-800">Data Ekskul</h2>
  <a href="/dashboard/ekskul/tambah"
     class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700">
    + Tambah Ekskul
  </a>
</div>

<?php if (session()->getFlashdata('sukses')): ?>
  <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
    <?= session()->getFlashdata('sukses') ?>
  </div>
<?php endif; ?>

<!-- Pilih Bulan & Tahun untuk Print -->
<div class="bg-white rounded-xl shadow p-4 mb-5">
  <p class="text-xs text-gray-500 mb-3 font-medium">🖨 Periode untuk cetak daftar hadir:</p>
  <form method="get" id="form-periode" class="flex flex-wrap gap-3 items-end">
    <div>
      <label class="block text-xs text-gray-500 mb-1">Bulan</label>
      <select name="bulan" id="sel-bulan"
              class="border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <?php foreach ($namaBulan as $n => $nb): ?>
        <option value="<?= $n ?>" <?= $bulanDipilih == $n ? 'selected' : '' ?>>
          <?= $nb ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-xs text-gray-500 mb-1">Tahun</label>
      <select name="tahun" id="sel-tahun"
              class="border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <?php for ($y = date('Y') + 1; $y >= date('Y') - 3; $y--): ?>
        <option value="<?= $y ?>" <?= $tahunDipilih == $y ? 'selected' : '' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <button type="submit"
            class="bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-800">
      Terapkan Periode
    </button>
  </form>
</div>

<!-- Kartu Ekskul -->
<?php foreach ($ekskul as $e): ?>
<div class="bg-white rounded-xl shadow mb-4 overflow-hidden">

  <!-- Header kartu -->
  <div class="flex items-center justify-between px-4 py-3 bg-indigo-50 flex-wrap gap-2">
    <div class="flex items-center gap-3">
      <span class="text-xl">🏆</span>
      <div>
        <h3 class="font-semibold text-indigo-700"><?= esc($e['nama']) ?></h3>
        <span class="text-xs text-gray-500">
          <?= count($e['nilai']) ?> peserta terdaftar
        </span>
      </div>
    </div>
    <div class="flex gap-2 flex-wrap">
      <!-- Tombol Print Daftar Hadir -->
      <a href="/dashboard/ekskul/absensi/<?= $e['id'] ?>?bulan=<?= $bulanDipilih ?>&tahun=<?= $tahunDipilih ?>"
         target="_blank"
         class="flex items-center gap-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
        🖨 Cetak Daftar Hadir
        <span class="bg-purple-500 px-1.5 py-0.5 rounded text-xs">
          <?= $namaBulan[$bulanDipilih] ?> <?= $tahunDipilih ?>
        </span>
      </a>
      <a href="/dashboard/ekskul/detail/<?= $e['id'] ?>"
         class="text-xs bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg hover:bg-indigo-200 font-semibold">
        Detail
      </a>
      <a href="/dashboard/ekskul/edit/<?= $e['id'] ?>"
         class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1.5 rounded-lg hover:bg-yellow-200 font-semibold">
        Edit
      </a>
      <a href="/dashboard/ekskul/hapus/<?= $e['id'] ?>"
         onclick="return confirm('Hapus ekskul <?= esc($e['nama']) ?>?')"
         class="text-xs bg-red-100 text-red-600 px-3 py-1.5 rounded-lg hover:bg-red-200 font-semibold">
        Hapus
      </a>
    </div>
  </div>

  <!-- Preview peserta (maks 5) -->
  <?php $preview = array_slice($e['nilai'], 0, 5); ?>
  <?php if (!empty($preview)): ?>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-gray-500 text-xs">
        <tr>
          <th class="px-4 py-2 text-left">NIS</th>
          <th class="px-4 py-2 text-left">Nama</th>
          <th class="px-4 py-2 text-left">Kelas</th>
          <th class="px-4 py-2 text-center">Nilai</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($preview as $n): ?>
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-2 font-mono text-gray-500 text-xs"><?= esc($n['nis']) ?></td>
          <td class="px-4 py-2 font-medium"><?= esc($n['nama']) ?></td>
          <td class="px-4 py-2"><?= esc($n['kelas']) ?></td>
          <td class="px-4 py-2 text-center">
            <?php if ($n['nilai']): ?>
              <?php $warna=['A'=>'green','B'=>'blue','C'=>'yellow','D'=>'red']; $w=$warna[$n['nilai']]??'gray'; ?>
              <span class="bg-<?=$w?>-100 text-<?=$w?>-700 font-bold px-2 py-0.5 rounded-full text-xs">
                <?= $n['nilai'] ?>
              </span>
            <?php else: ?>
              <span class="text-gray-300 text-xs">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (count($e['nilai']) > 5): ?>
    <div class="px-4 py-2 text-xs text-gray-400 bg-gray-50 text-center">
      + <?= count($e['nilai']) - 5 ?> peserta lainnya —
      <a href="/dashboard/ekskul/detail/<?= $e['id'] ?>" class="text-indigo-500 hover:underline">
        lihat semua
      </a>
    </div>
    <?php endif; ?>
  </div>
  <?php else: ?>
    <p class="text-gray-400 text-sm px-4 py-3">Belum ada peserta terdaftar.</p>
  <?php endif; ?>

</div>
<?php endforeach; ?>

<?= $this->endSection() ?>