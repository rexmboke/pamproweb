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
$route['default_controller'] = 'auth/login';
$route['login'] = 'auth/login';
$route['registro'] = 'auth/registro';
$route['logout'] = 'auth/logout';

// Equipos
$route['equipos'] = 'equipos/index';
$route['equipos/crear'] = 'equipos/crear';
$route['equipos/alta'] = 'equipos/alta';
$route['equipos/editar/(:num)'] = 'equipos/editar/$1';
$route['equipos/eliminar/(:num)'] = 'equipos/eliminar/$1';

// Categorías
$route['categorias'] = 'categorias/index';
$route['categorias/crear'] = 'categorias/crear';
$route['categorias/editar/(:num)'] = 'categorias/editar/$1';
$route['categorias/eliminar/(:num)'] = 'categorias/eliminar/$1';

// Movimientos (Entradas y Salidas)
$route['movimientos'] = 'movimientos/index';
$route['movimientos/entradas'] = 'movimientos/entradas';
$route['movimientos/salidas'] = 'movimientos/salidas';
$route['movimientos/crear/(:any)'] = 'movimientos/crear/$1';
$route['movimientos/editar/(:num)'] = 'movimientos/editar/$1';
$route['movimientos/eliminar/(:num)'] = 'movimientos/eliminar/$1';

// Mantenimiento
$route['mantenimiento'] = 'mantenimiento/index';
$route['mantenimiento/crear'] = 'mantenimiento/crear';
$route['mantenimiento/editar/(:num)'] = 'mantenimiento/editar/$1';
$route['mantenimiento/marcar_estatus/(:num)'] = 'mantenimiento/marcar_estatus/$1';
$route['mantenimiento/eliminar/(:num)'] = 'mantenimiento/eliminar/$1';

// Préstamos y Devoluciones
$route['prestamos'] = 'prestamos/index';
$route['prestamos/registrar'] = 'prestamos/registrar';
$route['prestamos/editar/(:num)'] = 'prestamos/editar/$1';
$route['prestamos/eliminar/(:num)'] = 'prestamos/eliminar/$1';
$route['prestamos/procesar_devolucion'] = 'prestamos/procesar_devolucion';

// Reportes
$route['reportes'] = 'reportes/index';
$route['reportes/existencias'] = 'reportes/existencias';
$route['reportes/movimientos'] = 'reportes/movimientos';
$route['reportes/mantenimiento'] = 'reportes/mantenimiento';
$route['reportes/prestamos'] = 'reportes/prestamos';

// Usuarios
$route['usuarios'] = 'usuarios/index';
$route['usuarios/crear'] = 'usuarios/crear';
$route['usuarios/editar/(:num)'] = 'usuarios/editar/$1';
$route['usuarios/eliminar/(:num)'] = 'usuarios/eliminar/$1';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
