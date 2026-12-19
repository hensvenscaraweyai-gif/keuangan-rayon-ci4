<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

$routes->get('keuangan', 'Keuangan::index');
$routes->post('keuangan/simpan', 'Keuangan::simpan');
$routes->post('keuangan/update/(:num)', 'Keuangan::update/$1');
$routes->post('keuangan/hapus/(:num)', 'Keuangan::hapus/$1');
$routes->get('keuangan/edit/(:num)', 'Keuangan::edit/$1');

$routes->post('pengeluaran/simpan', 'Keuangan::simpanPengeluaran');
$routes->post('pengeluaran/hapus/(:num)', 'Keuangan::hapusPengeluaran/$1');
$routes->get('pengeluaran/edit/(:num)', 'Keuangan::editPengeluaran/$1');
$routes->post('pengeluaran/update/(:num)', 'Keuangan::updatePengeluaran/$1');
$routes->get('keuangan/edit/(:num)', 'Keuangan::edit/$1');

$routes->post('bendahara/login', 'Keuangan::loginBendahara');
$routes->post('bendahara/logout', 'Keuangan::logoutBendahara');