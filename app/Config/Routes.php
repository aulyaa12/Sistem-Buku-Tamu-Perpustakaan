<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'BukuTamu::index');
$routes->get('/tambah', 'BukuTamu::tambah');
$routes->post('/simpan', 'BukuTamu::simpan');
$routes->get('/hapus/(:num)', 'BukuTamu::hapus/$1');
$routes->get('/edit/(:num)', 'BukuTamu::edit/$1');
$routes->post('/update/(:num)', 'BukuTamu::update/$1');
