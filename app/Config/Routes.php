<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Trails::index');
$routes->get('trails/(:num)', 'Trails::show/$1');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store', ['filter' => 'csrf']);
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);
$routes->get('search', 'Trails::search');