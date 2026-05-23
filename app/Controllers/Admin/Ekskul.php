<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EkskulModel;
use App\Models\NilaiModel;

class Ekskul extends BaseController
{
    protected $ekskulModel;

    public function __construct()
    {
        $this->ekskulModel = new EkskulModel();
    }

    public function index()
    {
        $nilaiModel = new NilaiModel();
        $ekskul = $this->ekskulModel->findAll();

        foreach ($ekskul as &$e) {
            $e['nilai'] = $nilaiModel->getNilaiByEkskul($e['id']);
        }

        $data = [
            'title'  => 'Data Ekskul',
            'ekskul' => $ekskul,
        ];
        return view('admin/ekskul/index', $data);
    }

    public function tambah()
    {
        return view('admin/ekskul/form', ['title' => 'Tambah Ekskul', 'ekskul' => null]);
    }

    public function simpan()
    {
        $this->ekskulModel->insert([
            'nama' => $this->request->getPost('nama'),
        ]);
        return redirect()->to('/dashboard/ekskul')->with('sukses', 'Ekskul berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title'  => 'Edit Ekskul',
            'ekskul' => $this->ekskulModel->find($id),
        ];
        return view('admin/ekskul/form', $data);
    }

    public function update($id)
    {
        $this->ekskulModel->update($id, [
            'nama' => $this->request->getPost('nama'),
        ]);
        return redirect()->to('/dashboard/ekskul')->with('sukses', 'Ekskul berhasil diubah!');
    }

    public function hapus($id)
    {
        $this->ekskulModel->delete($id);
        return redirect()->to('/dashboard/ekskul')->with('sukses', 'Ekskul berhasil dihapus!');
    }

    public function detail($id)
    {
        $siswaEkskulModel = new \App\Models\SiswaEkskulModel();
        $ekskul = $this->ekskulModel->find($id);
        $siswa  = $siswaEkskulModel->getSiswaByEkskul($id);

        $data = [
            'title'  => 'Detail Ekskul: ' . $ekskul['nama'],
            'ekskul' => $ekskul,
            'siswa'  => $siswa,
        ];
        return view('admin/ekskul/detail', $data);
    }
}