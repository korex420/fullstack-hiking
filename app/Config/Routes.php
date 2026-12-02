<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Trails::index');
$routes->get('trails/(:num)', 'Trails::show/$1');