<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-lg">
  <h2 class="text-xl font-bold text-gray-800 mb-6"><?= $title ?></h2>

  <div class="bg-white rounded-xl shadow p-6">
    <form action="<?= $pembina ? '/dashboard/pembina/update/'.$pembina['id'] : '/dashboard/pembina/simpan' ?>" method="post">
      <?= csrf_field() ?>
      <?php if ($pembina): ?>
        <input type="hidden" name="user_id" value="<?= $pembina['user_id'] ?>">
      <?php endif; ?>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
        <input type="text" name="nama"
               value="<?= esc($pembina['nama'] ?? '') ?>"
               placeholder="contoh: Budi Santoso"
               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
               required>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">ID Login</label>
        <input type="text" name="username"
               value="<?= esc($pembina['username'] ?? '') ?>"
               placeholder="contoh: pembina04"
               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400 font-mono"
               required>
        <p class="text-xs text-gray-400 mt-1">ID ini digunakan pembina untuk login.</p>
      </div>

      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Ekskul yang Diampu</label>
        <select name="ekskul_id"
                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                required>
          <option value="">-- Pilih Ekskul --</option>
          <?php foreach ($ekskul as $e): ?>
          <option value="<?= $e['id'] ?>"
            <?= isset($pembina['ekskul_id']) && $pembina['ekskul_id'] == $e['id'] ? 'selected' : '' ?>>
            <?= esc($e['nama']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="flex gap-3">
        <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-indigo-700">
          Simpan
        </button>
        <a href="/dashboard/pembina"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-xl font-semibold hover:bg-gray-200">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>