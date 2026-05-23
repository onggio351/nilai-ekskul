<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Ekstrakurikuler SMKN 13 Malang</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">

  <div class="bg-white rounded-2xl shadow-lg w-full max-w-sm p-8">

    <div class="text-center mb-8">
      <div class="text-4xl mb-3">🏫</div>
      <h1 class="text-2xl font-bold text-gray-800">Ekstrakurikuler</h1>
      <h1 class="text-2xl font-bold text-gray-800">SMKN 13 Malang</h1>
      <p class="text-gray-500 text-sm mt-1">Masukkan ID pembina untuk masuk</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="bg-red-50 text-red-600 text-sm rounded-lg px-4 py-3 mb-4">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="/auth/login" method="post">
      <?= csrf_field() ?>
      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">ID Pembina</label>
        <input
          type="text"
          name="username"
          placeholder="xxx"
          class="w-full border border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400"
          required
          autocomplete="off"
        >
      </div>
      <button
        type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition">
        Masuk
      </button>
    </form>

    <p class="text-center text-xs text-gray-400 mt-6">
      2026 | Kesiswaan SMKN 13 Malang
    </p>
  </div>

</body>
</html>