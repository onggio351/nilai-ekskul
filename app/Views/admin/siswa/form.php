<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-lg">
  <h2 class="text-xl font-bold text-gray-800 mb-6"><?= $title ?></h2>

  <div class="bg-white rounded-xl shadow p-6">
    <form action="<?= $siswa ? '/dashboard/siswa/update/'.$siswa['id'] : '/dashboard/siswa/simpan' ?>" method="post">
      <?= csrf_field() ?>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">NIS</label>
        <input type="text" name="nis"
               value="<?= esc($siswa['nis'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
               required>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
        <input type="text" name="nama"
               value="<?= esc($siswa['nama'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
               required>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
        <input type="text" name="kelas"
               value="<?= esc($siswa['kelas'] ?? '') ?>"
               placeholder="contoh: X-A"
               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
               required>
      </div>

      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Ekskul yang Diikuti</label>
        <div class="grid grid-cols-2 gap-2">
          <?php foreach ($ekskul as $e): ?>
          <label class="flex items-center gap-2 border rounded-xl px-3 py-2 cursor-pointer hover:bg-indigo-50">
            <input type="checkbox"
                   name="ekskul_ids[]"
                   value="<?= $e['id'] ?>"
                   <?= in_array($e['id'], $siswa_ekskul) ? 'checked' : '' ?>
                   class="accent-indigo-600 w-4 h-4">
            <span class="text-sm text-gray-700"><?= esc($e['nama']) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex gap-3">
        <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-indigo-700">
          Simpan
        </button>
        <a href="/dashboard/siswa"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-xl font-semibold hover:bg-gray-200">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>