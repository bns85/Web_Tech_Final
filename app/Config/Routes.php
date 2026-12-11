<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('users', 'User::index');
$routes->post('post/save', 'Post::save');
$routes->post('post/update/(:num)', 'Post::update/$1');
$routes->get('login', static fn() => view('pages/login'));
$routes->post('login/authenticate', 'User::authenticate');
$routes->get('subscribe', static fn() => view('pages/subscribe'));
$routes->get('search', static fn() => view('pages/search'));
$routes->get('profile', 'User::profile');
$routes->post('profile/save', 'User::saveProfile');
$routes->get('post', 'Post::index');
$routes->get('edit/(:num)', 'Post::edit/$1');
$routes->post('post/delete/(:num)', 'Post::delete/$1');
$routes->get('forgot', static fn() => view('pages/forgot'));
$routes->get('add', static fn() => view('pages/add'));
$routes->get('create', static fn() => view('pages/create'));
$routes->post('register', 'User::register');
$routes->get('edit', static fn() => view('pages/edit'));
$routes->get('rm', static fn() => view('pages/rm'));
$routes->get('abc', static fn() => view('pages/abc'));

