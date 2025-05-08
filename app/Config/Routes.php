<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

$routes->setAutoRoute(true); // Enable Auto Routing (for development only)

// Routes
$routes->get('/', 'PostController::homepage');

// Auth routes
$routes->get('auth/login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::loginPost');
$routes->get('auth/register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::registerPost');
$routes->get('logout', 'AuthController::logout');

// Post routes

$routes->get('posts', 'PostController::dashboard');
$routes->get('dashboard', 'PostController::dashboard');
$routes->get('posts/create', 'PostController::create');
$routes->post('posts/store', 'PostController::store');
$routes->get('posts/edit/(:num)', 'PostController::edit/$1');
$routes->post('posts/update/(:num)', 'PostController::update/$1');
$routes->get('posts/delete/(:num)', 'PostController::delete/$1');
$routes->get('posts/view/(:num)', 'PostController::view/$1');

// Author posts
$routes->get('author/(:any)', 'PostController::author/$1');
