<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// ===== STARTING PAGE =====
$route['default_controller'] = 'app/view';

// ===== NEW ROUTERS BELOW HERE =====

// auth
$route['auth/logout'] = 'auth/logout';
$route['auth/login'] = 'auth/login';
$route['auth'] = 'auth';

// ===== MUST BE LAST =====
$route['(:any)/(:any)'] = 'app/view/$1/$2';
$route['(:any)'] = 'app/view/$1';

// ===== DEFAULT ERROR PAGES =====
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
