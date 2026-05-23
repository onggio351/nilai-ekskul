<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/',            'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/auth/logout', 'Auth::logout');

// Admin routes
$routes->group('dashboard', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('/',                'Admin\Dashboard::index');
    $routes->get('siswa',            'Admin\Siswa::index');
    $routes->get('siswa/tambah',     'Admin\Siswa::tambah');
    $routes->post('siswa/simpan',    'Admin\Siswa::simpan');
    $routes->get('siswa/edit/(:num)','Admin\Siswa::edit/$1');
    $routes->post('siswa/update/(:num)', 'Admin\Siswa::update/$1');
    $routes->get('siswa/hapus/(:num)','Admin\Siswa::hapus/$1');
    $routes->get('siswa/template',     'Admin\Siswa::template');
    $routes->post('siswa/import',      'Admin\Siswa::import');
    $routes->get('ekskul',           'Admin\Ekskul::index');
    $routes->get('ekskul/tambah',    'Admin\Ekskul::tambah');
    $routes->post('ekskul/simpan',   'Admin\Ekskul::simpan');
    $routes->get('ekskul/edit/(:num)','Admin\Ekskul::edit/$1');
    $routes->post('ekskul/update/(:num)', 'Admin\Ekskul::update/$1');
    $routes->get('ekskul/hapus/(:num)','Admin\Ekskul::hapus/$1');
    $routes->get('ekskul/detail/(:num)', 'Admin\Ekskul::detail/$1');
    $routes->get('pembina',          'Admin\Pembina::index');
    $routes->get('pembina/tambah',   'Admin\Pembina::tambah');
    $routes->post('pembina/simpan',  'Admin\Pembina::simpan');
    $routes->get('pembina/edit/(:num)','Admin\Pembina::edit/$1');
    $routes->post('pembina/update/(:num)', 'Admin\Pembina::update/$1');
    $routes->get('pembina/hapus/(:num)','Admin\Pembina::hapus/$1');
    $routes->get('nilai',                   'Admin\Nilai::index');
    $routes->get('nilai/edit/(:num)',        'Admin\Nilai::edit/$1');
    $routes->post('nilai/update/(:num)',     'Admin\Nilai::update/$1');
    $routes->get('nilai/hapus/(:num)',       'Admin\Nilai::hapus/$1');
    $routes->get('nilai/ekspor',            'Admin\Nilai::ekspor');
    $routes->post('siswa/hapus-masal', 'Admin\Siswa::hapusMasal');
    $routes->get('ekskul/absensi/(:num)', 'Admin\AbsensiPdf::cetak/$1');
});

// Pembina routes
$routes->group('pembina', ['filter' => 'auth:pembina'], function($routes) {
    $routes->get('ekskul',           'Pembina\EkskulPembina::index');
    $routes->get('nilai/(:num)',     'Pembina\EkskulPembina::nilai/$1');
    $routes->post('nilai/simpan',    'Pembina\EkskulPembina::simpan');
    $routes->get('nilai/hapus/(:num)', 'Pembina\EkskulPembina::hapusNilai/$1');
    $routes->get('nilai/template/(:num)',  'Pembina\EkskulPembina::templateNilai/$1');
    $routes->post('nilai/import/(:num)',   'Pembina\EkskulPembina::importNilai/$1');
    });