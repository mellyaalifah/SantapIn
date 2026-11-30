<?php
/** Daftar rute. */
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->get('/register', [AuthController::class, 'showRegister']);

// SEMENTARA: form Masuk/Daftar belum diproses, kembali ke halaman Awal.
$router->post('/login', [AuthController::class, 'sementara']);
$router->post('/register', [AuthController::class, 'sementara']);