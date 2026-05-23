<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<h2 class="text-xl font-bold text-gray-800 mb-6">Dashboard</h2>

<!-- Kartu ringkasan -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
  <div class="bg-white rounded-xl shadow p-4 text-center">
    <div class="text-3xl font-bold text-indigo-600"><?= $total_siswa ?></div>
    <div class="text-gray-500 text-sm mt-1">Siswa</div>
  </div>
  <div class="bg-white rounded-xl shadow p-4 text-center">
    <div class="text-3xl font-bold text-green-600"><?= $total_ekskul ?></div>
    <div class="text-gray-500 text-sm mt-1">Ekskul</div>
  </div>
  <div class="bg-white rounded-xl shadow p-4 text-center">
    <div class="text-3xl font-bold text-yellow-600"><?= $total_pembina ?></div>
    <div class="text-gray-500 text-sm mt-1">Pembina</div>
  </div>
  <div class="bg-white rounded-xl shadow p-4 text-center">
    <div class="text-3xl font-bold text-pink-600"><?= $total_nilai ?></div>
    <div class="text-gray-500 text-sm mt-1">Nilai Masuk</div>
  </div>
</div>

<!-- Daftar ekskul -->
<div class="bg-white rounded-xl shadow p-4">
  <h3 class="font-semibold text-gray-700 mb-4">Daftar Ekskul</h3>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <?php foreach ($ekskul_list as $e): ?>
    <a href="/dashboard/ekskul" class="flex items-center gap-3 border rounded-lg px-4 py-3 hover:bg-indigo-50 transition">
      <span class="text-2xl">🏆</span>
      <span class="font-medium text-gray-700"><?= esc($e['nama']) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<?= $this->endSection() ?>