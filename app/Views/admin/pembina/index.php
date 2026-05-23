<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <h2 class="text-xl font-bold text-gray-800">Data Pembina</h2>
  <a href="/dashboard/pembina/tambah"
     class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700">
    + Tambah Pembina
  </a>
</div>

<?php if (session()->getFlashdata('sukses')): ?>
  <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
    <?= session()->getFlashdata('sukses') ?>
  </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-indigo-50 text-indigo-700">
      <tr>
        <th class="px-4 py-3 text-left">No</th>
        <th class="px-4 py-3 text-left">Nama Pembina</th>
        <th class="px-4 py-3 text-left">ID Login</th>
        <th class="px-4 py-3 text-left">Ekskul Diampu</th>
        <th class="px-4 py-3 text-center">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <?php foreach ($pembina as $i => $p): ?>
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-3 text-gray-500"><?= $i + 1 ?></td>
        <td class="px-4 py-3 font-medium text-gray-800"><?= esc($p['nama']) ?></td>
        <td class="px-4 py-3">
          <span class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">
            <?= esc($p['username']) ?>
          </span>
        </td>
        <td class="px-4 py-3">
          <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">
            🏆 <?= esc($p['ekskul']) ?>
          </span>
        </td>
        <td class="px-4 py-3 text-center">
          <a href="/dashboard/pembina/edit/<?= $p['id'] ?>"
             class="text-yellow-600 hover:underline text-xs font-medium mr-3">Edit</a>
          <a href="/dashboard/pembina/hapus/<?= $p['id'] ?>"
             onclick="return confirm('Hapus pembina ini?')"
             class="text-red-500 hover:underline text-xs font-medium">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>