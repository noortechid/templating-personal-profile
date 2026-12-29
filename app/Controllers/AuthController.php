<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;

class AuthController extends Controller
{
    /**
     * Halaman login.
     */
    public function login(): void
    {
        if (Auth::check()) {
            header('Location: /admin');
            exit;
        }

        $this->view('auth/login', [
            'title' => 'Admin Login | NOOR',
            'csrfToken' => Csrf::token(),
            'error' => $_SESSION['_flash_error'] ?? null,
        ], 'auth');

        unset($_SESSION['_flash_error']);
    }

    /**
     * Proses autentikasi.
     */
    public function authenticate(): void
    {
        if (!Csrf::verify($_POST['_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid CSRF token.');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $_SESSION['_flash_error'] = 'Username dan password wajib diisi.';

            header('Location: /admin/login');
            exit;
        }

        if (!Auth::attempt($username, $password)) {
            $_SESSION['_flash_error'] = 'Username atau password salah.';

            header('Location: /admin/login');
            exit;
        }

        Csrf::regenerate();

        header('Location: /admin');
        exit;
    }

    /**
     * Logout.
     */
    public function logout(): void
    {
        if (!Csrf::verify($_POST['_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid CSRF token.');
        }

        Auth::logout();
        Csrf::regenerate();

        header('Location: /admin/login');
        exit;
    }
}
