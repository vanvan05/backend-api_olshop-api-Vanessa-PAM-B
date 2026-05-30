<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->options('(:any)', static function () {
    return response()->setStatusCode(200);
});

$routes->post('/registrasi', 'RegistrasiController::registrasi');
$routes->post('/login', 'LoginController::login');

$routes->get('/profile', 'ProfileController::profile');
$routes->put('/profile', 'ProfileController::updateProfile');

$routes->get('/produk', 'ProdukController::list');
$routes->get('/produk/(:num)','ProdukController::detail/$1');

$routes->post('/review','ReviewController::create');
$routes->get('/review/produk/(:num)','ReviewController::list/$1');
$routes->delete('/review/(:num)','ReviewController::hapus/$1');
$routes->get(
    '/gambar/(:segment)',
    'ProdukController::gambar/$1'
);

$routes->post('/pesanan', 'PesananController::create');
$routes->get('/pesanan', 'PesananController::list');