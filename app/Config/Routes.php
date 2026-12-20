<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// $routes->get('login', 'Auth::login');
// $routes->post('login', 'Auth::attempt');
// $routes->get('dashboard', 'Dashboard::index');
// $routes->get('register', 'Auth::register');
// $routes->post('register', 'Auth::store');
// $routes->post('logout', 'Auth::logout');

// 1) Hanya tamu (belum login). Yang sudah login dialihkan ke /dashboard.
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');

    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::store');
});

// 2) Harus login (role apa pun).
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');

    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('produk', 'Produk::index');
});

// 3) Harus login DAN role admin.
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('produk/tambah', 'Produk::tambah');
    $routes->post('produk/simpan', 'Produk::simpan');
    $routes->get('produk/ubah/(:num)', 'Produk::ubah/$1');
    $routes->post('produk/update/(:num)', 'Produk::update/$1');
    $routes->post('produk/hapus/(:num)', 'Produk::hapus/$1');
    $routes->get('admin/pengguna', 'Admin\Pengguna::index');
    $routes->post('admin/pengguna/(:num)/role', 'Admin\Pengguna::ubahRole/$1');
});