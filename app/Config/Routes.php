<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/', 'Veiculos::index');
$routes->get('veiculos', 'Veiculos::index');
$routes->get('veiculos/criar', 'Veiculos::criar');
$routes->post('veiculos/salvar', 'Veiculos::salvar');
