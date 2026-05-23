<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\EkskulModel;
use App\Models\PembinaModel;
use App\Models\NilaiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title'        => 'Dashboard',
            'total_siswa'  => (new SiswaModel())->countAll(),
            'total_ekskul' => (new EkskulModel())->countAll(),
            'total_pembina'=> (new PembinaModel())->countAll(),
            'total_nilai'  => (new NilaiModel())->countAll(),
            'ekskul_list'  => (new EkskulModel())->findAll(),
        ];
        return view('admin/dashboard', $data);
    }
}