<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-lg">
  <h2 class="text-xl font-bold text-gray-800 mb-6"><?= $title ?></h2>

  <div class="bg-white rounded-xl shadow p-6">
    <form action="<?= $ekskul ? '/dashboard/ekskul/update/'.$ekskul['id'] : '/dashboard/ekskul/simpan' ?>" method="post">
      <?= csrf_field() ?>

      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ekskul</label>
        <input type="text" name="nama"
               value="<?= esc($ekskul['nama'] ?? '') ?>"
               placeholder="contoh: Pramuka"
               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
               required>
      </div>

      <div class="flex gap-3">
        <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-indigo-700">
          Simpan
        </button>
        <a href="/dashboard/ekskul"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-xl font-semibold hover:bg-gray-200">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>