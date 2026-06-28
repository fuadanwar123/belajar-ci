<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Rute-rute yang wajib melewati filter 'auth' (Harus Login Terlebih Dahulu)
$routes->get('/', 'Home::index', ['filter' => 'auth']);
$routes->get('/produk', 'ProdukController::index', ['filter' => 'auth']);
$routes->get('/keranjang', 'TransaksiController::index', ['filter' => 'auth']);

// ========== RUTE AUTHENTICATION (Bebas Diakses Tanpa Filter) ==========
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');