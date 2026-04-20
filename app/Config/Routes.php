<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'User::index');
$routes->get('/home', 'User::index');
$routes->get('/about', 'User::about');
$routes->get('/service', 'User::service');
$routes->get('/portfolio', 'User::portfolio');
$routes->get('/admin/service', 'Admin::service');
$routes->get('/admin/contact', 'Admin::contact');
$routes->get('/admin/privacy_policy', 'Admin::privacy_policy');
$routes->get('/admin/terms_condition', 'Admin::terms_condition');
$routes->get('/contact', 'User::contact');
$routes->get('/booking', 'User::booking');
$routes->get('/privacy-policy', 'User::privacyPolicy');
$routes->get('/terms-condition', 'User::termsCondition');

// Admin routes
$routes->get('/admin', 'Admin::dashboard');
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/home', 'Admin::home');
$routes->post('/admin/home/save', 'Admin::save');
$routes->get('/admin/about', 'Admin::about');
$routes->post('/admin/portfolio/image_save', 'Admin::dynamic_image_save');
$routes->get('/admin/page/(:any)', 'Admin::page');
$routes->get('/admin/login', 'Admin::login');
$routes->post('/admin/login', 'Admin::login');
$routes->get('/admin/logout', 'Admin::logout');

$routes->get('/admin/portfolio', 'Admin::portfolio');
$routes->post('/admin/portfolio_image_save', 'Admin::portfolio_image_save');
$routes->get('/admin/portfolio_delete_image/(:num)', 'Admin::portfolio_delete_image/$1');

$routes->get('/admin/client', 'Admin::client');
$routes->post('/admin/client_image_save', 'Admin::client_image_save');
$routes->get('/admin/client_delete_image/(:num)', 'Admin::client_delete_image/$1');


