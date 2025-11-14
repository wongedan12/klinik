<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Beranda::index');
$routes->get('/beranda', 'Beranda::index');
$routes->get('/tentang', 'Tentang::index');
$routes->get('/jadwal', 'dokter::index');
$routes->get('/layanan', 'Layanan::index');