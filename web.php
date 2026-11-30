<?php
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->get('/register', [AuthController::class, 'showRegister']);

$router->post('/login', [AuthController::class, 'sementara']);
$router->post('/register', [AuthController::class, 'sementara']);
