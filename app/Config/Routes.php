<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');
$routes->get('about', 'Pages::about');
$routes->get('contact', 'Pages::contact');

$routes->get('stats', 'Stats::index');

$routes->get('submit', 'Submit::index');
$routes->get('submit/email', 'Submit::email');
$routes->post('submit/email', 'Submit::emailPost');
$routes->get('submit/sms', 'Submit::sms');
$routes->post('submit/sms', 'Submit::smsPost');
