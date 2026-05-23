<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
// Helper query string untuk pagination
function qStr($tambahan = [], $hapus = []) {
    $params = $_GET;
    foreach ($hapus as $k) unset($params[$k]);
    foreach ($tambahan as $k => $v) $params[$k] = $v;
    return http_build_query($params);
}
?>

<!-- Header -->
<div class="flex items-center justify-between mb-4 flex-wrap gap-2">
  <h2 class="text-xl font-bold text-gray-800">Data Siswa</h2>
  <div class="flex gap-2 flex-wrap">
    <a href="/dashboard/siswa/template"
       class="bg-green-600 text-white px-3 py-2 rounded-xl text-sm font-semibold hover:bg-green-700">
      ⬇ Template
    </a>
    <button onclick="document.getElementById('modal-import').classList.remove('hidden')"
            class="bg-yellow-500 text-white px-3 py-2 rounded-xl text-sm font-semibold hover:bg-yellow-600">
      📥 Import Excel
    </button>
    <a href="/dashboard/siswa/tambah"
       class="bg-indigo-600 text-white px-3 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700">
      + Tambah
    </a>
  </div>
</div>

<!-- Notifikasi -->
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

<!-- Filter & Search -->
<div class="bg-white rounded-xl shadow p-4 mb-4">
  <form method="get" action="/dashboard/siswa" id="form-filter" class="flex flex-wrap gap-3 items-end">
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
      <label class="block text-xs text-gray-500 mb-1">Tampilkan</label>
      <select name="per_halaman" onchange="this.form.submit()"
              class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <?php foreach ([25, 50, 70, 100] as $opt): ?>
        <option value="<?= $opt ?>" <?= $perHalaman == $opt ? 'selected' : '' ?>>
          <?= $opt ?> per halaman
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="flex gap-2">
      <button type="submit"
              class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700">
        Cari
      </button>
      <?php if ($keyword || $kelas): ?>
      <a href="/dashboard/siswa?per_halaman=<?= $perHalaman ?>"
         class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-200">
        Reset
      </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Form hapus masal -->
<form action="/dashboard/siswa/hapus-masal" method="post" id="form-hapus-masal">
  <?= csrf_field() ?>

  <!-- Toolbar bulk action (muncul kalau ada yang dicentang) -->
  <div id="toolbar-bulk"
       class="hidden bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-3 flex items-center justify-between gap-3">
    <span class="text-sm text-red-700 font-medium">
      <span id="jumlah-dipilih">0</span> siswa dipilih
    </span>
    <button type="submit"
            onclick="return confirm('Hapus semua siswa yang dipilih? Tindakan ini tidak bisa dibatalkan!')"
            class="bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-700">
      🗑 Hapus yang Dipilih
    </button>
  </div>

  <!-- Info + Tabel -->
  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <div class="px-4 py-3 border-b flex items-center justify-between flex-wrap gap-2">
      <span class="text-sm text-gray-500">
        Menampilkan <strong><?= $offset + 1 ?>–<?= min($offset + $perHalaman, $totalData) ?></strong>
        dari <strong><?= $totalData ?></strong> siswa
        <?= $keyword ? " · Kata kunci: <strong>".esc($keyword)."</strong>" : "" ?>
        <?= $kelas   ? " · Kelas: <strong>".esc($kelas)."</strong>" : "" ?>
      </span>
    </div>

    <table class="w-full text-sm">
      <thead class="bg-indigo-50 text-indigo-700">
        <tr>
          <th class="px-3 py-3 text-center w-10">
            <input type="checkbox" id="select-all"
                   class="w-4 h-4 accent-indigo-600 cursor-pointer rounded">
          </th>
          <th class="px-3 py-3 text-left">No</th>
          <th class="px-3 py-3 text-left">NIS</th>
          <th class="px-3 py-3 text-left">Nama</th>
          <th class="px-3 py-3 text-left">Kelas</th>
          <th class="px-3 py-3 text-left">Ekskul</th>
          <th class="px-3 py-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100" id="tbody-siswa">
        <?php if (empty($siswa)): ?>
        <tr>
          <td colspan="7" class="px-4 py-8 text-center text-gray-400">
            Tidak ada data siswa ditemukan.
          </td>
        </tr>
        <?php else: ?>
        <?php foreach ($siswa as $i => $s): ?>
        <tr class="hover:bg-gray-50 row-siswa" data-id="<?= $s['id'] ?>">
          <td class="px-3 py-3 text-center">
            <input type="checkbox" name="ids[]" value="<?= $s['id'] ?>"
                   class="checkbox-siswa w-4 h-4 accent-indigo-600 cursor-pointer rounded">
          </td>
          <td class="px-3 py-3 text-gray-500"><?= $offset + $i + 1 ?></td>
          <td class="px-3 py-3 font-mono text-xs"><?= esc($s['nis']) ?></td>
          <td class="px-3 py-3 font-medium text-gray-800"><?= esc($s['nama']) ?></td>
          <td class="px-3 py-3">
            <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs">
              <?= esc($s['kelas']) ?>
            </span>
          </td>
          <td class="px-3 py-3">
            <?php if (!empty($s['ekskul'])): ?>
              <div class="flex flex-wrap gap-1">
                <?php foreach ($s['ekskul'] as $e): ?>
                  <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">
                    <?= esc($e['nama']) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <span class="text-gray-300 text-xs">Belum ada</span>
            <?php endif; ?>
          </td>
          <td class="px-3 py-3 text-center whitespace-nowrap">
            <a href="/dashboard/siswa/edit/<?= $s['id'] ?>"
               class="text-yellow-600 hover:underline text-xs font-medium mr-2">Edit</a>
            <a href="/dashboard/siswa/hapus/<?= $s['id'] ?>"
               onclick="return confirm('Hapus <?= esc($s['nama']) ?>?')"
               class="text-red-500 hover:underline text-xs font-medium">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</form>

<!-- Pagination -->
<?php if ($totalHalaman > 1): ?>
<div class="mt-4 flex items-center justify-between flex-wrap gap-3">
  <span class="text-sm text-gray-500">
    Halaman <?= $halaman ?> dari <?= $totalHalaman ?>
  </span>
  <div class="flex gap-1 flex-wrap">

    <!-- Pertama & Sebelumnya -->
    <?php if ($halaman > 1): ?>
    <a href="?<?= qStr(['halaman'=>1]) ?>"
       class="px-3 py-1.5 rounded-lg border text-sm text-gray-600 hover:bg-gray-50">«</a>
    <a href="?<?= qStr(['halaman'=>$halaman-1]) ?>"
       class="px-3 py-1.5 rounded-lg border text-sm text-gray-600 hover:bg-gray-50">‹</a>
    <?php endif; ?>

    <!-- Nomor halaman -->
    <?php
    $mulai = max(1, $halaman - 2);
    $akhir = min($totalHalaman, $halaman + 2);
    if ($mulai > 1): ?>
      <span class="px-3 py-1.5 text-sm text-gray-400">…</span>
    <?php endif;
    for ($p = $mulai; $p <= $akhir; $p++): ?>
      <a href="?<?= qStr(['halaman'=>$p]) ?>"
         class="px-3 py-1.5 rounded-lg border text-sm font-medium
                <?= $p === $halaman
                    ? 'bg-indigo-600 text-white border-indigo-600'
                    : 'text-gray-600 hover:bg-gray-50' ?>">
        <?= $p ?>
      </a>
    <?php endfor;
    if ($akhir < $totalHalaman): ?>
      <span class="px-3 py-1.5 text-sm text-gray-400">…</span>
    <?php endif; ?>

    <!-- Berikutnya & Terakhir -->
    <?php if ($halaman < $totalHalaman): ?>
    <a href="?<?= qStr(['halaman'=>$halaman+1]) ?>"
       class="px-3 py-1.5 rounded-lg border text-sm text-gray-600 hover:bg-gray-50">›</a>
    <a href="?<?= qStr(['halaman'=>$totalHalaman]) ?>"
       class="px-3 py-1.5 rounded-lg border text-sm text-gray-600 hover:bg-gray-50">»</a>
    <?php endif; ?>

  </div>
</div>
<?php endif; ?>

<!-- Modal Import -->
<div id="modal-import" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
    <div class="px-6 py-4 border-b flex items-center justify-between">
      <h3 class="font-bold text-gray-800">📥 Import Data Siswa</h3>
      <button onclick="document.getElementById('modal-import').classList.add('hidden')"
              class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
    </div>
    <div class="p-6">
      <div class="bg-blue-50 text-blue-700 rounded-xl p-3 text-xs mb-4">
        <strong>Perhatian:</strong> Unduh template terlebih dahulu.
        Siswa dengan NIS yang sama akan digabung otomatis meski ekskulnya berbeda.
      </div>
      <form action="/dashboard/siswa/import" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">Pilih File Excel</label>
          <input type="file" name="file_excel" accept=".xlsx,.xls"
                 class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm" required>
          <p class="text-xs text-gray-400 mt-1">Format: .xlsx atau .xls</p>
        </div>
        <div class="flex gap-3">
          <button type="submit"
                  class="flex-1 bg-indigo-600 text-white py-2 rounded-xl font-semibold hover:bg-indigo-700 text-sm">
            Upload & Import
          </button>
          <button type="button"
                  onclick="document.getElementById('modal-import').classList.add('hidden')"
                  class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-xl font-semibold hover:bg-gray-200 text-sm">
            Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const selectAll   = document.getElementById('select-all');
const toolbar     = document.getElementById('toolbar-bulk');
const jumlahSpan  = document.getElementById('jumlah-dipilih');

function updateToolbar() {
  const checked = document.querySelectorAll('.checkbox-siswa:checked');
  const n = checked.length;
  jumlahSpan.textContent = n;
  toolbar.classList.toggle('hidden', n === 0);
  selectAll.indeterminate = n > 0 && n < document.querySelectorAll('.checkbox-siswa').length;
  selectAll.checked = n > 0 && n === document.querySelectorAll('.checkbox-siswa').length;
}

selectAll.addEventListener('change', function () {
  document.querySelectorAll('.checkbox-siswa').forEach(cb => cb.checked = this.checked);
  updateToolbar();
});

document.querySelectorAll('.checkbox-siswa').forEach(cb => {
  cb.addEventListener('change', updateToolbar);
});

// Klik baris = toggle checkbox
document.querySelectorAll('.row-siswa').forEach(row => {
  row.addEventListener('click', function(e) {
    if (e.target.tagName === 'A' || e.target.tagName === 'INPUT') return;
    const cb = this.querySelector('.checkbox-siswa');
    cb.checked = !cb.checked;
    updateToolbar();
  });
});
</script>

<?= $this->endSection() ?>