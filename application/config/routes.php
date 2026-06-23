<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['/'] = 'auth/index';
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

/* FORGOT PASSWORD */
$route['forgot-password'] = 'auth/forgot_password';
$route['reset-password/(:any)'] = 'auth/reset_password/$1';

$route['dashboard'] = 'dashboard/index';

$route['articles'] = 'articles/index';
$route['articles/create'] = 'articles/create';
$route['articles/edit/(:num)'] = 'articles/edit/$1';
$route['articles/delete/(:num)'] = 'articles/delete/$1';

$route['users'] = 'users/index';
$route['users/create'] = 'users/create';
$route['users/edit/(:num)'] = 'users/edit/$1';
$route['users/delete/(:num)'] = 'users/delete/$1';

$route['materials'] = 'materials/index';
$route['materials/create'] = 'materials/create';
$route['materials/edit/(:num)'] = 'materials/edit/$1';
$route['materials/delete/(:num)'] = 'materials/delete/$1';
$route['materials/download/(:num)'] = 'materials/download/$1';

$route['profile/mahasiswa'] = 'profile/mahasiswa';

$route['api/auth/login'] = 'api/auth/login';
$route['api/v1/articles'] = 'api/articles/index';
$route['api/v1/articles/(:num)'] = 'api/articles/index/$1';