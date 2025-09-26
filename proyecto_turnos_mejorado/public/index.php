<?php
session_start();

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');

$scriptDir = str_replace('index.php', '', $_SERVER['SCRIPT_NAME']);
$scriptDir = rtrim($scriptDir, '/');
define('BASE_URL', ($scriptDir === '' ? '/' : $scriptDir . '/'));

require_once APP_PATH . '/config/bootstrap.php';

$router = new Router();

// Auth
$router->get('/', 'AuthController@login');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@doLogin');
$router->get('/logout', 'AuthController@logout');

// Admin
$router->get('/admin', 'AdminController@index');

// Usuarios (solo admin)
$router->get('/usuarios', 'UsuarioController@index');
$router->get('/usuarios/crear', 'UsuarioController@create');
$router->post('/usuarios', 'UsuarioController@store');
$router->get('/usuarios/editar/{id}', 'UsuarioController@edit');
$router->post('/usuarios/actualizar/{id}', 'UsuarioController@update');
$router->post('/usuarios/toggle/{id}', 'UsuarioController@toggleActivo');

// Turnos
$router->get('/turnos', 'TurnoController@index');
$router->get('/turnos/create', 'TurnoController@create');
$router->post('/turnos', 'TurnoController@store');
$router->get('/turnos/editar/{id}', 'TurnoController@edit');
$router->post('/turnos/actualizar/{id}', 'TurnoController@update');
$router->post('/turnos/cambiar-estado/{id}', 'TurnoController@cambiarEstado');
$router->post('/turnos/eliminar/{id}', 'TurnoController@destroy');
$router->get('/turnos/agenda', 'TurnoController@agenda');

// Historial
$router->get('/historial', 'HistorialTurnoController@index');

$router->dispatch();
