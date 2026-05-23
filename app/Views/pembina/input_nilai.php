<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Input Nilai — <?= esc($ekskul['nama']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100">

  <!-- Navbar -->
  <nav class="bg-indigo-700 text-white px-4 py-3 flex items-center justify-between sticky top-0 z-10">
    <a href="/pembina/ekskul" class="text-sm">← Kembali</a>
    <div class="font-semibold text-sm">🏆 <?= esc($ekskul['nama']) ?></div>
    <a href="/auth/logout"
       class="text-xs bg-white text-indigo-700 px-3 py-1 rounded-full font-semibold">Keluar</a>
  </nav>

  <div class="max-w-2xl mx-auto px-4 py-5 pb-32">

    <!-- Notifikasi sukses -->
    <?php if (session()->getFlashdata('sukses')): ?>
    <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
      <?= session()->getFlashdata('sukses') ?>
    </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error_import')): ?>
    <div class="bg-red-50 text-red-600 px-4 py-3 rounded-lg mb-4 text-sm">
      <?= session()->getFlashdata('error_import') ?>
    </div>
    <?php endif; ?>

    <!-- Tombol Import & Template -->
    <div class="flex gap-2 mb-4 flex-wrap">
      <a href="/pembina/nilai/template/<?= $ekskul_id ?>"
         class="flex items-center gap-1.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
        ⬇ Download Template
      </a>
      <button onclick="document.getElementById('modal-import').classList.remove('hidden')"
              class="flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
        📥 Import Nilai Excel
      </button>
    </div>

    <!-- Filter Kelas -->
    <div class="bg-white rounded-xl shadow-sm p-3 mb-4 flex items-center gap-3 flex-wrap">
      <span class="text-sm text-gray-500 font-medium">Filter kelas:</span>
      <a href="/pembina/nilai/<?= $ekskul_id ?>"
         class="px-3 py-1 rounded-lg text-sm font-medium border
                <?= $kelasDipilih === '' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-300 hover:border-indigo-300' ?>">
        Semua
      </a>
      <?php foreach ($semuaKelas as $k): ?>
      <a href="/pembina/nilai/<?= $ekskul_id ?>?kelas=<?= urlencode($k) ?>"
         class="px-3 py-1 rounded-lg text-sm font-medium border
                <?= $kelasDipilih === $k ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-300 hover:border-indigo-300' ?>">
        <?= esc($k) ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Nilai yang sudah tersimpan -->
    <?php $sudahAda = array_filter($siswa, fn($s) => !empty($s['nilai'])); ?>
    <?php if (!empty($sudahAda)): ?>
    <div class="bg-white rounded-xl shadow mb-4 overflow-hidden">
      <div class="px-4 py-3 bg-green-50 border-b border-green-100 flex items-center justify-between">
        <h3 class="font-semibold text-green-700 text-sm">✅ Nilai Tersimpan</h3>
        <span class="text-xs text-green-600 bg-green-100 px-2 py-0.5 rounded-full">
          <?= count($sudahAda) ?> siswa
        </span>
      </div>
      <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs">
          <tr>
            <th class="px-4 py-2 text-left">Nama</th>
            <th class="px-4 py-2 text-left">Kelas</th>
            <th class="px-4 py-2 text-center">Nilai</th>
            <th class="px-4 py-2 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($sudahAda as $s): ?>
          <tr>
            <td class="px-4 py-2 font-medium text-gray-800"><?= esc($s['nama']) ?></td>
            <td class="px-4 py-2 text-gray-500 text-xs"><?= esc($s['kelas']) ?></td>
            <td class="px-4 py-2 text-center">
              <?php
                $warna = ['A'=>'green','B'=>'blue','C'=>'yellow','D'=>'red'];
                $w = $warna[$s['nilai']] ?? 'gray';
              ?>
              <span class="bg-<?= $w ?>-100 text-<?= $w ?>-700 font-bold px-3 py-0.5 rounded-full text-xs">
                <?= $s['nilai'] ?>
              </span>
            </td>
            <td class="px-4 py-2 text-center">
              <a href="/pembina/nilai/hapus/<?= $s['nilai_id'] ?>"
                 onclick="return confirm('Hapus nilai <?= esc($s['nama']) ?>?')"
                 class="text-red-400 hover:text-red-600 text-xs font-medium">Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <!-- Form input nilai belum dinilai -->
    <?php $belumDinilai = array_filter($siswa, fn($s) => empty($s['nilai'])); ?>
    <?php if (!empty($belumDinilai)): ?>

    <div class="flex items-center justify-between mb-3">
      <h2 class="text-sm font-bold text-gray-700">
        📝 Belum dinilai
        <span class="bg-orange-100 text-orange-600 px-2 py-0.5 rounded-full text-xs ml-1">
          <?= count($belumDinilai) ?> siswa
        </span>
      </h2>
    </div>

    <form action="/pembina/nilai/simpan" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="ekskul_id" value="<?= $ekskul_id ?>">
      <input type="hidden" name="kelas_filter" value="<?= esc($kelasDipilih) ?>">

      <div class="space-y-3">
        <?php foreach ($belumDinilai as $s): ?>
        <div class="bg-white rounded-xl shadow-sm p-4 flex items-center justify-between gap-3">
          <div class="flex-1 min-w-0">
            <div class="font-medium text-gray-800 truncate text-sm"><?= esc($s['nama']) ?></div>
            <div class="text-xs text-gray-400 mt-0.5">
              <?= esc($s['nis']) ?> ·
              <span class="bg-indigo-100 text-indigo-600 px-1.5 py-0.5 rounded text-xs">
                <?= esc($s['kelas']) ?>
              </span>
            </div>
          </div>
          <div class="flex gap-1.5">
            <?php foreach (['A','B','C','D'] as $opt): ?>
            <label class="cursor-pointer">
              <input type="radio" name="nilai[<?= $s['id'] ?>]" value="<?= $opt ?>"
                     class="sr-only peer">
              <span class="w-9 h-9 flex items-center justify-center rounded-lg border-2 text-sm
                           font-bold border-gray-200 text-gray-400 select-none
                           peer-checked:border-indigo-500 peer-checked:bg-indigo-500
                           peer-checked:text-white hover:border-indigo-300 transition">
                <?= $opt ?>
              </span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Tombol simpan sticky -->
      <div class="fixed bottom-0 left-0 right-0 p-4 bg-white border-t shadow-lg">
        <div class="max-w-2xl mx-auto">
          <button type="submit"
                  class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-2xl transition text-base">
            💾 Simpan Semua Nilai
          </button>
        </div>
      </div>
    </form>

    <?php else: ?>
    <div class="bg-green-50 text-green-700 rounded-xl p-5 text-center">
      <div class="text-3xl mb-2">🎉</div>
      <div class="font-semibold">Semua siswa sudah dinilai!</div>
      <?php if ($kelasDipilih): ?>
      <div class="text-xs mt-1 text-green-600">
        (untuk kelas <?= esc($kelasDipilih) ?>)
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

  </div>

  <!-- Modal Import -->
  <div id="modal-import" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-bold text-gray-800">📥 Import Nilai dari Excel</h3>
        <button onclick="document.getElementById('modal-import').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
      </div>
      <div class="p-6">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800 mb-4">
          <strong>Petunjuk:</strong><br>
          1. Download template terlebih dahulu.<br>
          2. Isi kolom <strong>Nilai</strong> dengan A, B, C, atau D.<br>
          3. Kosongkan baris yang tidak ingin dinilai.<br>
          4. Jangan ubah kolom NIS, Nama, atau Kelas.
        </div>
        <form action="/pembina/nilai/import/<?= $ekskul_id ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih File Excel</label>
            <input type="file" name="file_nilai" accept=".xlsx,.xls"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm" required>
            <p class="text-xs text-gray-400 mt-1">Format: .xlsx atau .xls</p>
          </div>
          <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-indigo-600 text-white py-2.5 rounded-xl font-semibold hover:bg-indigo-700 text-sm">
              Upload & Import
            </button>
            <button type="button"
                    onclick="document.getElementById('modal-import').classList.add('hidden')"
                    class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-xl font-semibold hover:bg-gray-200 text-sm">
              Batal
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Popup setelah simpan -->
  <?php if ($show_popup && !empty($nilai_tersimpan)): ?>
  <div id="popup" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm">
      <div class="p-5 border-b text-center">
        <div class="text-3xl mb-2">✅</div>
        <h3 class="font-bold text-gray-800 text-lg">Nilai Berhasil Disimpan!</h3>
        <p class="text-gray-500 text-sm mt-1"><?= count($nilai_tersimpan) ?> nilai baru tersimpan</p>
      </div>
      <div class="px-5 py-3 max-h-56 overflow-y-auto">
        <?php foreach ($nilai_tersimpan as $n): ?>
        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
          <div>
            <div class="text-sm font-medium text-gray-800"><?= esc($n['nama']) ?></div>
            <div class="text-xs text-gray-400"><?= esc($n['kelas']) ?></div>
          </div>
          <?php
            $warna = ['A'=>'green','B'=>'blue','C'=>'yellow','D'=>'red'];
            $w = $warna[$n['nilai']] ?? 'gray';
          ?>
          <span class="bg-<?= $w ?>-100 text-<?= $w ?>-700 font-bold px-3 py-0.5 rounded-full text-sm">
            <?= $n['nilai'] ?>
          </span>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="p-4">
        <button onclick="document.getElementById('popup').style.display='none'"
                class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-xl hover:bg-indigo-700">
          OK, Tutup
        </button>
      </div>
    </div>
  </div>
  <?php endif; ?>

</body>
</html>