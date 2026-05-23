<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-4 flex-wrap gap-2">
  <h2 class="text-xl font-bold text-gray-800">Data Nilai</h2>
  <a href="/dashboard/nilai/ekspor?q=<?= esc($keyword) ?>&kelas=<?= esc($kelas) ?>&urutan=<?= esc($urutan) ?>"
     class="bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-green-700 flex items-center gap-1">
    ⬇ Ekspor Excel
  </a>
</div>

<?php if (session()->getFlashdata('sukses')): ?>
  <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
    <?= session()->getFlashdata('sukses') ?>
  </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="bg-red-50 text-red-600 px-4 py-3 rounded-lg mb-4 text-sm">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<!-- Filter -->
<div class="bg-white rounded-xl shadow p-4 mb-4">
  <form method="get" action="/dashboard/nilai" class="flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-44">
      <label class="block text-xs text-gray-500 mb-1">Cari nama / NIS</label>
      <input type="text" name="q" value="<?= esc($keyword) ?>"
             placeholder="Ketik nama atau NIS..."
             class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <div class="min-w-32">
      <label class="block text-xs text-gray-500 mb-1">Kelas</label>
      <select name="kelas"
              class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <option value="">Semua Kelas</option>
        <?php foreach ($semuaKelas as $k): ?>
        <option value="<?= esc($k['kelas']) ?>" <?= $kelas === $k['kelas'] ? 'selected' : '' ?>>
          <?= esc($k['kelas']) ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="min-w-36">
      <label class="block text-xs text-gray-500 mb-1">Urutan nama</label>
      <select name="urutan"
              class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <option value="asc"  <?= $urutan === 'asc'  ? 'selected' : '' ?>>A → Z</option>
        <option value="desc" <?= $urutan === 'desc' ? 'selected' : '' ?>>Z → A</option>
      </select>
    </div>
    <div class="flex gap-2">
      <button type="submit"
              class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700">
        Terapkan
      </button>
      <?php if ($keyword || $kelas || $urutan !== 'asc'): ?>
      <a href="/dashboard/nilai"
         class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-200">
        Reset
      </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Tabel -->
<div class="bg-white rounded-xl shadow overflow-x-auto">
  <div class="px-4 py-3 border-b text-sm text-gray-500">
    Menampilkan <strong><?= count($nilaiList) ?></strong> siswa
  </div>
  <table class="w-full text-sm">
    <thead class="bg-indigo-50 text-indigo-700">
      <tr>
        <th class="px-3 py-3 text-left whitespace-nowrap">No</th>
        <th class="px-3 py-3 text-left whitespace-nowrap">NIS</th>
        <th class="px-3 py-3 text-left whitespace-nowrap">Nama</th>
        <th class="px-3 py-3 text-left whitespace-nowrap">Kelas</th>
        <th class="px-3 py-3 text-left whitespace-nowrap">Ekskul & Nilai</th>
        <th class="px-3 py-3 text-center whitespace-nowrap">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <?php if (empty($nilaiList)): ?>
      <tr>
        <td colspan="6" class="px-4 py-8 text-center text-gray-400">
          Tidak ada data nilai ditemukan.
        </td>
      </tr>
      <?php else: ?>
      <?php foreach ($nilaiList as $i => $s): ?>
      <tr class="hover:bg-gray-50 align-top">
        <td class="px-3 py-3 text-gray-500"><?= $i + 1 ?></td>
        <td class="px-3 py-3 font-mono text-xs"><?= esc($s['nis']) ?></td>
        <td class="px-3 py-3 font-medium text-gray-800 whitespace-nowrap"><?= esc($s['nama']) ?></td>
        <td class="px-3 py-3">
          <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs whitespace-nowrap">
            <?= esc($s['kelas']) ?>
          </span>
        </td>
        <td class="px-3 py-3">
          <div class="flex flex-wrap gap-2">
            <?php foreach ($s['ekskul_nilai'] as $en): ?>
            <div class="flex items-center gap-1 bg-gray-50 border rounded-lg px-2 py-1">
              <span class="text-xs text-gray-600"><?= esc($en['ekskul_nama']) ?>:</span>
              <?php if ($en['nilai']): ?>
                <?php
                  $warna = ['A'=>'bg-green-100 text-green-700','B'=>'bg-blue-100 text-blue-700',
                            'C'=>'bg-yellow-100 text-yellow-700','D'=>'bg-red-100 text-red-700'];
                  $w = $warna[$en['nilai']] ?? 'bg-gray-100 text-gray-600';
                ?>
                <span class="<?= $w ?> font-bold text-xs px-1.5 py-0.5 rounded">
                  <?= $en['nilai'] ?>
                </span>
              <?php else: ?>
                <span class="text-gray-300 text-xs">—</span>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </td>
        <td class="px-3 py-3 text-center">
          <div class="flex flex-col gap-1 items-center">
            <?php foreach ($s['ekskul_nilai'] as $en): ?>
              <?php if ($en['nilai_id']): ?>
              <div class="flex gap-2 items-center">
                <span class="text-xs text-gray-400 w-16 truncate"><?= esc($en['ekskul_nama']) ?></span>
                <a href="/dashboard/nilai/edit/<?= $en['nilai_id'] ?>"
                   class="text-yellow-600 hover:underline text-xs font-medium">Edit</a>
                <a href="/dashboard/nilai/hapus/<?= $en['nilai_id'] ?>"
                   onclick="return confirm('Hapus nilai <?= esc($s['nama']) ?> di <?= esc($en['ekskul_nama']) ?>?')"
                   class="text-red-500 hover:underline text-xs font-medium">Hapus</a>
              </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>