<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ekskul Saya</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100">

  <nav class="bg-indigo-700 text-white px-4 py-3 flex items-center justify-between">
    <div class="font-bold">🏫 Nilai Ekskul</div>
    <div class="flex items-center gap-3">
      <span class="text-sm hidden sm:block">👤 <?= session()->get('nama') ?></span>
      <a href="/auth/logout"
         class="text-xs bg-white text-indigo-700 px-3 py-1 rounded-full font-semibold">Keluar</a>
    </div>
  </nav>

  <div class="max-w-md mx-auto px-4 py-8">

    <h2 class="text-xl font-bold text-gray-800 mb-1">Halo, <?= session()->get('nama') ?>! 👋</h2>
    <p class="text-gray-500 text-sm mb-6">Berikut ringkasan ekskul yang kamu ampu.</p>

    <?php if ($ekskul): ?>

    <!-- Kartu statistik -->
    <div class="grid grid-cols-3 gap-3 mb-5">
      <div class="bg-white rounded-xl shadow p-3 text-center">
        <div class="text-2xl font-bold text-indigo-600"><?= $total_siswa ?></div>
        <div class="text-xs text-gray-500 mt-1">Total Siswa</div>
      </div>
      <div class="bg-white rounded-xl shadow p-3 text-center">
        <div class="text-2xl font-bold text-green-600"><?= $sudah_dinilai ?></div>
        <div class="text-xs text-gray-500 mt-1">Sudah Dinilai</div>
      </div>
      <div class="bg-white rounded-xl shadow p-3 text-center">
        <div class="text-2xl font-bold text-orange-500"><?= $belum_dinilai ?></div>
        <div class="text-xs text-gray-500 mt-1">Belum Dinilai</div>
      </div>
    </div>

    <!-- Progress bar -->
    <?php $persen = $total_siswa > 0 ? round(($sudah_dinilai / $total_siswa) * 100) : 0; ?>
    <div class="bg-white rounded-xl shadow p-4 mb-5">
      <div class="flex justify-between text-xs text-gray-500 mb-2">
        <span>Progress penilaian</span>
        <span class="font-semibold text-indigo-600"><?= $persen ?>%</span>
      </div>
      <div class="w-full bg-gray-100 rounded-full h-3">
        <div class="bg-indigo-500 h-3 rounded-full transition-all"
             style="width: <?= $persen ?>%"></div>
      </div>
    </div>

    <!-- Tombol masuk ekskul -->
    <a href="/pembina/nilai/<?= $ekskul['id'] ?>"
       class="block bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl shadow p-5 transition">
      <div class="flex items-center gap-4">
        <div class="text-4xl">🏆</div>
        <div>
          <div class="text-lg font-bold"><?= esc($ekskul['nama']) ?></div>
          <div class="text-indigo-200 text-sm mt-0.5">Tap untuk input / lihat nilai →</div>
        </div>
      </div>
    </a>

    <?php else: ?>
    <div class="bg-yellow-50 text-yellow-700 rounded-xl p-4 text-sm">
      Kamu belum ditugaskan ke ekskul apapun. Hubungi admin.
    </div>
    <?php endif; ?>

  </div>
</body>
</html>