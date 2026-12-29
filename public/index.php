<?php

session_start();

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Router;

// Inisialisasi router
$router = new Router();

// Daftarkan routes
require_once dirname(__DIR__) . '/routes/web.php';

// Jalankan router
$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
