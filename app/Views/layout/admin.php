<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Dashboard' ?> — Nilai Ekskul</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-indigo-700 text-white px-4 py-3 flex items-center justify-between shadow">
    <div class="font-bold text-lg">🏫 Nilai Ekskul</div>
    <div class="flex items-center gap-4">
      <span class="text-sm hidden sm:block">👤 <?= session()->get('nama') ?></span>
      <a href="/auth/logout" class="text-xs bg-white text-indigo-700 px-3 py-1 rounded-full font-semibold hover:bg-indigo-50">
        Keluar
      </a>
    </div>
  </nav>

  <!-- Sidebar + Content -->
  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-56 bg-white shadow-md hidden md:block">
      <ul class="mt-6 space-y-1 px-3">
        <li>
          <a href="/dashboard" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 font-medium">
            📊 Dashboard
          </a>
        </li>
        <li>
          <a href="/dashboard/siswa" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 font-medium">
            👨‍🎓 Siswa
          </a>
        </li>
        <li>
          <a href="/dashboard/ekskul" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 font-medium">
            🏆 Ekskul
          </a>
        </li>
        <li>
          <a href="/dashboard/pembina" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 font-medium">
            👨‍🏫 Pembina
          </a>
        </li>
        <li>
          <a href="/dashboard/nilai" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 font-medium">
            📋 Nilai
          </a>
        </li>
      </ul>
    </aside>

    <!-- Mobile bottom nav -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t flex md:hidden justify-around py-2 z-50">
      <a href="/dashboard" class="flex flex-col items-center text-xs text-gray-600">📊<span>Home</span></a>
      <a href="/dashboard/siswa" class="flex flex-col items-center text-xs text-gray-600">👨‍🎓<span>Siswa</span></a>
      <a href="/dashboard/ekskul" class="flex flex-col items-center text-xs text-gray-600">🏆<span>Ekskul</span></a>
      <a href="/dashboard/pembina" class="flex flex-col items-center text-xs text-gray-600">👨‍🏫<span>Pembina</span></a>
      <a href="/dashboard/nilai" class="flex flex-col items-center text-xs text-gray-600">📋<span>Nilai</span></a>
    </nav>

    <!-- Main content -->
    <main class="flex-1 p-4 md:p-6 pb-20 md:pb-6">
      <?= $this->renderSection('content') ?>
    </main>

  </div>
</body>
</html>