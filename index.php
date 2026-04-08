<?php
// Router File 
require_once 'config/router.php';
$request = trim($_SERVER['REQUEST_URI'], '/');

$path = str_replace('project', '', $request);
$path = trim($path, '/');
$segments = $path ? explode('/', $path) : ['home'];
$page =explode('?',end($segments))[0]; // Get pages [1] for parameter

$router = new Router();
$router->route($page);
// echo $page;
?>