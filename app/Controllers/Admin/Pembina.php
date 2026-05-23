<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PembinaModel;
use App\Models\EkskulModel;
use App\Models\UserModel;

class Pembina extends BaseController
{
    protected $pembinaModel;
    protected $ekskulModel;
    protected $userModel;

    public function __construct()
    {
        $this->pembinaModel = new PembinaModel();
        $this->ekskulModel  = new EkskulModel();
        $this->userModel    = new UserModel();
    }

    public function index()
    {
        $pembina = $this->pembinaModel->builder('pembina p')
            ->select('p.id, p.nama, e.nama as ekskul, u.username')
            ->join('ekskul e', 'e.id = p.ekskul_id')
            ->join('users u', 'u.id = p.user_id')
            ->get()->getResultArray();

        $data = [
            'title'   => 'Data Pembina',
            'pembina' => $pembina,
        ];
        return view('admin/pembina/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title'   => 'Tambah Pembina',
            'pembina' => null,
            'ekskul'  => $this->ekskulModel->findAll(),
            'users'   => [],
        ];
        return view('admin/pembina/form', $data);
    }

    public function simpan()
    {
        $username = $this->request->getPost('username');
        $nama     = $this->request->getPost('nama');

        // Buat user baru
        $user_id = $this->userModel->insert([
            'username' => $username,
            'nama'     => $nama,
            'role'     => 'pembina',
        ]);

        $this->pembinaModel->insert([
            'nama'      => $nama,
            'user_id'   => $user_id,
            'ekskul_id' => $this->request->getPost('ekskul_id'),
        ]);

        return redirect()->to('/dashboard/pembina')->with('sukses', 'Pembina berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pembina = $this->pembinaModel->find($id);
        $user    = $this->userModel->find($pembina['user_id']);

        $data = [
            'title'   => 'Edit Pembina',
            'pembina' => array_merge($pembina, ['username' => $user['username']]),
            'ekskul'  => $this->ekskulModel->findAll(),
            'users'   => $this->userModel->where('role', 'pembina')->findAll(),
        ];
        return view('admin/pembina/form', $data);
    }

    public function update($id)
    {
        $user_id  = $this->request->getPost('user_id');
        $username = $this->request->getPost('username');

        // Update username di tabel users
        $this->userModel->update($user_id, [
            'username' => $username,
        ]);

        $this->pembinaModel->update($id, [
            'nama'      => $this->request->getPost('nama'),
            'user_id'   => $user_id,
            'ekskul_id' => $this->request->getPost('ekskul_id'),
        ]);

        return redirect()->to('/dashboard/pembina')->with('sukses', 'Pembina berhasil diubah!');
    }

    public function hapus($id)
    {
        $this->pembinaModel->delete($id);
        return redirect()->to('/dashboard/pembina')->with('sukses', 'Pembina berhasil dihapus!');
    }
}