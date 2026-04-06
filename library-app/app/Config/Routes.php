<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman Utama
$routes->get('/', 'Home::index');

// Route untuk Buku (Books)
$routes->get('books', 'BookController::index');
$routes->get('books/(:num)', 'BookController::detail/$1');

// Route untuk Anggota (Members)
$routes->get('members', 'MemberController::index');
$routes->get('members/(:num)', 'MemberController::detail/$1');