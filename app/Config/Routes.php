<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->post('/register_code', 'Home::addUser');
$routes->get('/register', 'Home::register');
$routes->get('/login', 'Home::login');
$routes->post('/login_code', 'Home::loginUser');
$routes->get('/dashboard', 'Home::dashboard');
$routes->get('/logout', 'Home::logout');
