<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-md">
  <div class="mb-6 flex items-center gap-3">
    <a href="/dashboard/nilai" class="text-indigo-600 hover:underline text-sm">← Kembali</a>
    <h2 class="text-xl font-bold text-gray-800">Edit Nilai</h2>
  </div>

  <!-- Info siswa -->
  <div class="bg-indigo-50 rounded-xl p-4 mb-5">
    <div class="flex items-center gap-3">
      <div class="text-3xl">👤</div>
      <div>
        <div class="font-bold text-gray-800"><?= esc($siswa['nama']) ?></div>
        <div class="text-sm text-gray-500">
          <?= esc($siswa['nis']) ?> · <?= esc($siswa['kelas']) ?>
        </div>
        <div class="text-sm text-indigo-600 mt-0.5">
          🏆 <?= esc($ekskul['nama']) ?>
        </div>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-xl shadow p-6">
    <form action="/dashboard/nilai/update/<?= $nilai['id'] ?>" method="post">
      <?= csrf_field() ?>

      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">Pilih Nilai</label>
        <div class="grid grid-cols-4 gap-3">
          <?php
          $warna = [
            'A' => ['bg'=>'bg-green-500', 'border'=>'border-green-500', 'ring'=>'ring-green-300'],
            'B' => ['bg'=>'bg-blue-500',  'border'=>'border-blue-500',  'ring'=>'ring-blue-300'],
            'C' => ['bg'=>'bg-yellow-500','border'=>'border-yellow-500','ring'=>'ring-yellow-300'],
            'D' => ['bg'=>'bg-red-500',   'border'=>'border-red-500',   'ring'=>'ring-red-300'],
          ];
          ?>
          <?php foreach (['A','B','C','D'] as $opt): ?>
          <label class="cursor-pointer">
            <input type="radio" name="nilai" value="<?= $opt ?>"
                   <?= $nilai['nilai'] === $opt ? 'checked' : '' ?>
                   class="sr-only peer">
            <div class="h-16 flex items-center justify-center rounded-xl border-2 text-xl font-bold
                        border-gray-200 text-gray-300
                        peer-checked:<?= $warna[$opt]['bg'] ?> peer-checked:border-transparent
                        peer-checked:text-white peer-checked:ring-4 peer-checked:<?= $warna[$opt]['ring'] ?>
                        hover:border-gray-300 transition select-none">
              <?= $opt ?>
            </div>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex gap-3">
        <button type="submit"
                class="flex-1 bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700">
          Simpan Perubahan
        </button>
        <a href="/dashboard/nilai"
           class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-200 text-center">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>