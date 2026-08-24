<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/', 'Dashboard::index');

$routes->get('tickets', 'Tickets::index');
$routes->get('tickets/create', 'Tickets::create');
$routes->get('tickets/(:num)', 'Tickets::view/$1');

$routes->get('incidents', 'Incidents::index');

$routes->get('knowledge', 'Knowledge::index');

$routes->get('assets', 'Assets::index');

$routes->get('users', 'Users::index');
$routes->get('tickets/create', 'Tickets::create');
$routes->post('tickets/store', 'Tickets::store');