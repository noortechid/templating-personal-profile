<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;

class AdminController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: /admin/login');
            exit;
        }

        $this->view('admin/dashboard', [
            'title' => 'Dashboard | NOOR',
            'admin' => Auth::user(),
            'csrfToken' => Csrf::token(),
        ], 'admin');
    }
}
