<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('/customers', 'Customers::index');
$routes->get('/customers/search', 'Customers::search');
