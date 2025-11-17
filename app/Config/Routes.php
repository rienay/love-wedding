<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/layanan', 'Layanan::index');
$routes->get('/vendor', 'Vendor::index');
$routes->get('/booking', 'Booking::index');
$routes->post('/booking/create', 'Booking::create');
$routes->get('/profil', 'Profil::index');
$routes->post('/profil/update', 'Profil::update');
$routes->get('/vendor/create', 'Vendor::create');
$routes->post('/vendor/store', 'Vendor::store');
$routes->get('/vendor/edit/(:num)', 'Vendor::edit/$1');
$routes->post('/vendor/update/(:num)', 'Vendor::update/$1');
$routes->post('/vendor/delete/(:num)', 'Vendor::delete/$1');
$routes->get('/layanan/create', 'Layanan::create');
$routes->post('/layanan/store', 'Layanan::store');
$routes->get('/layanan/edit/(:num)', 'Layanan::edit/$1');
$routes->post('/layanan/update/(:num)', 'Layanan::update/$1');
$routes->post('/layanan/delete/(:num)', 'Layanan::delete/$1');
$routes->post('/booking/delete/(:num)', 'Booking::delete/$1');
$routes->post('/favorit/toggle', 'Favorit::toggle');





// $routes->get('/', 'Home::index');
// $routes->get('/layanan', 'Layanan::index');
// $routes->get('/vendor', 'Vendor::index');
// $routes->get('/booking', 'Booking::index', ['filter' => 'auth']);
// $routes->post('/booking/create', 'Booking::create', ['filter' => 'auth']);
// $routes->get('/profil', 'Profil::index', ['filter' => 'auth']);
// $routes->post('/profil/update', 'Profil::update', ['filter' => 'auth']);
// $routes->get('/vendor/create', 'Vendor::create', ['filter' => 'auth']);
// $routes->post('/vendor/store', 'Vendor::store', ['filter' => 'auth']);
// $routes->get('/vendor/edit/(:num)', 'Vendor::edit/$1', ['filter' => 'auth']);
// $routes->post('/vendor/update/(:num)', 'Vendor::update/$1', ['filter' => 'auth']);
// $routes->post('/vendor/delete/(:num)', 'Vendor::delete/$1', ['filter' => 'auth']);
// $routes->get('/layanan/create', 'Layanan::create', ['filter' => 'auth']);
// $routes->post('/layanan/store', 'Layanan::store', ['filter' => 'auth']);
// $routes->get('/layanan/edit/(:num)', 'Layanan::edit/$1', ['filter' => 'auth']);
// $routes->post('/layanan/update/(:num)', 'Layanan::update/$1', ['filter' => 'auth']);
// $routes->post('/layanan/delete/(:num)', 'Layanan::delete/$1', ['filter' => 'auth']);
// $routes->post('/booking/delete/(:num)', 'Booking::delete/$1', ['filter' => 'auth']);
// $routes->post('/favorit/toggle', 'Favorit::toggle', ['filter' => 'auth']);

// // Myth/Auth routes
// $routes->group('auth', ['namespace' => 'Myth\Auth\Controllers'], function($routes) {
//     $routes->get('login', 'Login::index');
//     $routes->post('login', 'Login::attemptLogin');
//     $routes->get('logout', 'Login::logout');
//     $routes->get('register', 'Register::index');
//     $routes->post('register', 'Register::attemptRegister');
// });