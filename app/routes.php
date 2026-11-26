<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\PokemonController;
use App\Controllers\TaskController;

$router->get('/', [AuthController::class, 'home']);

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/tasks/create', [TaskController::class, 'create']);
$router->post('/tasks', [TaskController::class, 'store']);
$router->get('/tasks/{id}/edit', [TaskController::class, 'edit']);
$router->post('/tasks/{id}/update', [TaskController::class, 'update']);
$router->post('/tasks/{id}/toggle', [TaskController::class, 'toggle']);
$router->post('/tasks/{id}/delete', [TaskController::class, 'destroy']);

$router->get('/pokemon', [PokemonController::class, 'index']);
$router->get('/pokemon/create', [PokemonController::class, 'create']);
$router->post('/pokemon', [PokemonController::class, 'store']);
$router->get('/pokemon/{id}/edit', [PokemonController::class, 'edit']);
$router->post('/pokemon/{id}/update', [PokemonController::class, 'update']);
$router->post('/pokemon/{id}/delete', [PokemonController::class, 'destroy']);