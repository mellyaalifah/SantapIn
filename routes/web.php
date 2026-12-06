<?php
/** Daftar rute. */
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->get('/beranda', [HomeController::class, 'beranda']);

// Daftar Akun: menyimpan ke database.
$router->post('/register', [AuthController::class, 'register']);
// Masuk: dicek ke tabel users. Keluar: menghapus session login.
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// Detail Menu
$router->get('/menu/detail', [MenuController::class, 'detail']);
// SEMENTARA: belum menyimpan ke keranjang, hanya mengarahkan ke halaman Keranjang.
$router->post('/keranjang/tambah', [MenuController::class, 'tambahKeKeranjang']);

// Keranjang dan Checkout
$router->get('/keranjang', [KeranjangController::class, 'index']);
$router->post('/checkout', [KeranjangController::class, 'checkout']);
$router->post('/keranjang/hapus', [KeranjangController::class, 'hapus']);

// Status dan Riwayat Pesanan
$router->get('/pesanan', [PesananController::class, 'index']);
$router->post('/pesanan/batal', [PesananController::class, 'batal']);
$router->post('/pesanan/selesai', [PesananController::class, 'selesai']);
$router->get('/pesanan/sukses', [PesananController::class, 'sukses']);