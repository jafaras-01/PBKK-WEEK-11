<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::loginForm');
$routes->get('/login', 'AuthController::loginForm');
$routes->post('/login', 'AuthController::login');
$routes->get('/register', 'AuthController::registerForm');
$routes->post('/register', 'AuthController::register');
$routes->post('/logout', 'AuthController::logout');

// Protected web routes
$routes->get('/account', 'AuthController::account', ['filter' => 'auth:customer,operator,admin']);
$routes->get('/operator', 'AuthController::management/operator', ['filter' => 'auth:operator,admin']);
$routes->get('/admin', 'AuthController::management/admin', ['filter' => 'auth:admin']);

// Auth API endpoints
$routes->get('/api/auth/session', 'AuthController::apiSession');
$routes->get('/api/admin/products', 'AuthController::apiSession', ['filter' => 'auth:admin']);
