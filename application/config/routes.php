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
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
// API Pacientes
$route['api/pacientes']['GET'] = 'api/Pacientes/index';
$route['api/pacientes/(:num)']['GET'] = 'api/Pacientes/ver/$1';
$route['api/pacientes']['POST'] = 'api/Pacientes/crear';
$route['api/pacientes/(:num)']['PUT'] = 'api/Pacientes/actualizar/$1';
$route['api/pacientes/(:num)']['DELETE'] = 'api/Pacientes/eliminar/$1';
// API Medicos
$route['api/medicos']['GET'] = 'api/Medicos/index';
$route['api/medicos/(:num)']['GET'] = 'api/Medicos/ver/$1';
$route['api/medicos']['POST'] = 'api/Medicos/crear';
$route['api/medicos/(:num)']['PUT'] = 'api/Medicos/actualizar/$1';
$route['api/medicos/(:num)']['DELETE'] = 'api/Medicos/eliminar/$1';

// API Especialidades
$route['api/especialidades']['GET'] = 'api/Especialidades/index';
$route['api/especialidades/(:num)']['GET'] = 'api/Especialidades/ver/$1';
$route['api/especialidades']['POST'] = 'api/Especialidades/crear';
$route['api/especialidades/(:num)']['PUT'] = 'api/Especialidades/actualizar/$1';
$route['api/especialidades/(:num)']['DELETE'] = 'api/Especialidades/eliminar/$1';

// API EstadosCita
$route['api/estadoscita']['GET'] = 'api/EstadosCita/index';
$route['api/estadoscita/(:num)']['GET'] = 'api/EstadosCita/ver/$1';
$route['api/estadoscita']['POST'] = 'api/EstadosCita/crear';
$route['api/estadoscita/(:num)']['PUT'] = 'api/EstadosCita/actualizar/$1';
$route['api/estadoscita/(:num)']['DELETE'] = 'api/EstadosCita/eliminar/$1';

// API Horarios
$route['api/horarios']['GET'] = 'api/Horarios/index';
$route['api/horarios/(:num)']['GET'] = 'api/Horarios/ver/$1';
$route['api/horarios']['POST'] = 'api/Horarios/crear';
$route['api/horarios/(:num)']['PUT'] = 'api/Horarios/actualizar/$1';
$route['api/horarios/(:num)']['DELETE'] = 'api/Horarios/eliminar/$1';

// API Citas
$route['api/citas']['GET'] = 'api/Citas/index';
$route['api/citas/(:num)']['GET'] = 'api/Citas/ver/$1';
$route['api/citas']['POST'] = 'api/Citas/crear';
$route['api/citas/(:num)']['PUT'] = 'api/Citas/actualizar/$1';
$route['api/citas/(:num)']['DELETE'] = 'api/Citas/eliminar/$1';

// API Historial
$route['api/historial']['GET'] = 'api/Historial/index';
$route['api/historial/(:num)']['GET'] = 'api/Historial/ver/$1';
$route['api/historial']['POST'] = 'api/Historial/crear';
$route['api/historial/(:num)']['DELETE'] = 'api/Historial/eliminar/$1';

// API Usuarios (login)
$route['api/usuarios/login']['POST'] = 'api/Usuarios/login';
