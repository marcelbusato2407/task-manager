<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('tasks', 'TaskController::index');
$routes->get('tasks/create', 'TaskController::create');
$routes->get('tasks/edit/(:num)', 'TaskController::edit/$1');
$routes->post('tasks', 'TaskController::save');
$routes->post('tasks/update/(:num)', 'TaskController::update/$1');
$routes->post('tasks/delete/(:num)', 'TaskController::delete/$1');

$routes->group('api', function($routes) {
    $routes->get('tasks', 'Api\TaskController::index');
    $routes->get('tasks/(:num)', 'Api\TaskController::show/$1');
    $routes->post('tasks', 'Api\TaskController::create');
    $routes->put('tasks/(:num)', 'Api\TaskController::update/$1');
    $routes->delete('tasks/(:num)', 'Api\TaskController::delete/$1');
});
