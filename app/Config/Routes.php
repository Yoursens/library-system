<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public
$routes->get('/', 'Home::landing');          // 👈 your index.php landing page
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');

// Protected
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'Home::index'); // 👈 after login

    $routes->get('books', 'Books::index');
    $routes->get('books/add', 'Books::add');
    $routes->post('books/save', 'Books::save');
    $routes->get('books/delete/(:num)', 'Books::delete/$1');

    $routes->get('members', 'Members::index');
    $routes->get('members/add', 'Members::add');
    $routes->post('members/save', 'Members::save');
    $routes->get('members/delete/(:num)', 'Members::delete/$1');

    $routes->get('loans', 'Loans::index');
    $routes->post('loans/borrow', 'Loans::borrow');
    $routes->get('loans/return/(:num)', 'Loans::returnBook/$1');
});