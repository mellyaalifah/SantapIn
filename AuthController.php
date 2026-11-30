<?php

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login', ['title' => 'Masuk - SantapIn']);
    }

    public function showRegister(): void
    {
        $this->render('auth/register', ['title' => 'Daftar Akun - SantapIn']);
    }

    public function sementara(): void
    {
        header('Location: ' . url('/'));
        exit;
    }
}