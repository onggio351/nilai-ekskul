<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="mb-6 flex items-center gap-3">
  <a href="/dashboard/ekskul" class="text-indigo-600 hover:underline text-sm">← Kembali</a>
  <h2 class="text-xl font-bold text-gray-800">🏆 <?= esc($ekskul['nama']) ?></h2>
</div>

<!-- Kartu jumlah -->
<div class="bg-indigo-600 text-white rounded-xl p-5 mb-6 flex items-center gap-4">
  <div class="text-5xl font-bold"><?= count($siswa) ?></div>
  <div>
    <div class="font-semibold text-lg">Siswa Terdaftar</div>
    <div class="text-indigo-200 text-sm">di ekskul <?= esc($ekskul['nama']) ?></div>
  </div>
</div>

<!-- Tabel siswa -->
<div class="bg-white rounded-xl shadow overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-indigo-50 text-indigo-700">
      <tr>
        <th class="px-4 py-3 text-left">No</th>
        <th class="px-4 py-3 text-left">NIS</th>
        <th class="px-4 py-3 text-left">Nama</th>
        <th class="px-4 py-3 text-left">Kelas</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <?php if (!empty($siswa)): ?>
        <?php foreach ($siswa as $i => $s): ?>
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3 text-gray-500"><?= $i + 1 ?></td>
          <td class="px-4 py-3 font-mono text-xs"><?= esc($s['nis']) ?></td>
          <td class="px-4 py-3 font-medium"><?= esc($s['nama']) ?></td>
          <td class="px-4 py-3">
            <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs">
              <?= esc($s['kelas']) ?>
            </span>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="4" class="px-4 py-6 text-center text-gray-400">
            Belum ada siswa terdaftar di ekskul ini.
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>