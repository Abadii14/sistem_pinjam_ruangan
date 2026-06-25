<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Root URL redirection based on login status
$routes->get('/', 'LandingController::index');

// Authentication routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Secure file viewing route
$routes->get('uploads/(:segment)/(:any)', 'Auth::viewUpload/$1/$2');

// Admin route group (restricted to 'admin' role)
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin::index');
    
    
    // ORMAWA CRUD
    $routes->get('organizations', 'Admin::orgIndex');
    $routes->get('organizations/new', 'Admin::orgCreate');
    $routes->post('organizations/new', 'Admin::orgAttemptCreate');
    $routes->get('organizations/edit/(:num)', 'Admin::orgEdit/$1');
    $routes->post('organizations/edit/(:num)', 'Admin::orgAttemptEdit/$1');
    $routes->get('organizations/delete/(:num)', 'Admin::orgDelete/$1');
    $routes->get('organizations/detail/(:num)', 'Admin::orgDetail/$1');
    
    // Room CRUD
    $routes->get('rooms', 'Admin::roomIndex');
    $routes->get('rooms/new', 'Admin::roomCreate');
    $routes->post('rooms/new', 'Admin::roomAttemptCreate');
    $routes->get('rooms/edit/(:num)', 'Admin::roomEdit/$1');
    $routes->post('rooms/edit/(:num)', 'Admin::roomAttemptEdit/$1');
    $routes->get('rooms/delete/(:num)', 'Admin::roomDelete/$1');
    $routes->get('rooms/detail/(:num)', 'Admin::roomDetail/$1');
    
    // Manage Reservations
    $routes->get('reservations', 'Admin::resIndex');
    $routes->get('reservations/detail/(:num)', 'Admin::resDetail/$1');
    $routes->post('reservations/approve/(:num)', 'Admin::resApprove/$1');
    $routes->post('reservations/reject/(:num)', 'Admin::resReject/$1');
    $routes->get('reservations', 'Admin::resIndex');
    $routes->get('reservations/detail/(:num)', 'Admin::resDetail/$1');
    $routes->post('reservations/delete/(:num)', 'Admin::deleteReservation/$1');
});

// ORMAWA route group (restricted to 'ormawa' role)
$routes->group('ormawa', ['filter' => 'auth:ormawa'], function($routes) {
    $routes->get('dashboard', 'Ormawa::index');
    
    // Reservations
    $routes->get('reservations', 'Ormawa::resIndex');
    $routes->get('reservations/new', 'Ormawa::resCreate');
    $routes->post('reservations/new', 'Ormawa::resAttemptCreate');
    $routes->get('reservations/detail/(:num)', 'Ormawa::resDetail/$1');
    
    // Perbaikan: Pastikan method di controller sesuai dengan ini
    $routes->get('reservations/edit/(:num)', 'Ormawa::edit/$1'); 
    $routes->post('reservations/update/(:num)', 'Ormawa::update/$1'); 
    $routes->post('reservations/delete/(:num)', 'Ormawa::resDelete/$1');
    $routes->post('reservations/finish/(:num)', 'Ormawa::resFinish/$1');
});
