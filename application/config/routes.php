<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['dashboard'] = 'dashboard/index';
$route['users'] = 'users/index';
$route['users/create'] = 'users/create';
$route['projects'] = 'projects/index';
$route['projects/create'] = 'projects/create';
$route['projects/(:num)'] = 'projects/show/$1';
$route['projects/(:num)/tasks/create'] = 'projects/create_task/$1';
$route['projects/tasks/(:num)/status'] = 'projects/update_task_status/$1';
$route['projects/(:num)/complete'] = 'projects/complete/$1';
$route['projects/(:num)/reopen'] = 'projects/reopen/$1';
$route['projects/(:num)/coordinator'] = 'projects/change_coordinator/$1';
$route['employees'] = 'employees/index';
$route['employees/create'] = 'employees/create';
$route['employees/(:num)/edit'] = 'employees/edit/$1';
$route['attendance'] = 'attendance/index';
$route['attendance/punch'] = 'attendance/punch';
$route['attendance/manual'] = 'attendance/manual';
$route['attendance/(:num)/correct'] = 'attendance/correct/$1';
$route['attendance/(:num)/audit'] = 'attendance/audit/$1';
$route['attendance/(:num)/evidence/(:any)'] = 'attendance/evidence/$1/$2';
$route['settings'] = 'settings/index';
$route['settings/profile'] = 'settings/profile';
$route['settings/logo'] = 'settings/logo';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
