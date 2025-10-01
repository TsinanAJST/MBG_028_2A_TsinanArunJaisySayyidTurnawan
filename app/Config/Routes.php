<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');


$routes->get('gudang/bahan', 'BahanBaku::index');
$routes->get('dapur/permintaan', 'Permintaan::index');
