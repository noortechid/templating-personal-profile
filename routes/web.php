<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\ProfileController;

$router = new Router();

$router->get('/', [
    HomeController::class,
    'index'
]);

$router->get('/admin/login', [AuthController::class, 'login']);
$router->post('/admin/login', [AuthController::class, 'authenticate']);
$router->post('/admin/logout', [AuthController::class, 'logout']);
$router->get('/admin', [AdminController::class, 'index']);
$router->post('/admin/profile/update', [
    ProfileController::class,
    'update'
]);
$router->post('/admin/profile/photo', [ProfileController::class, 'uploadPhoto']);
$router->post(
    '/admin/profile/hero-stats/store',
    [ProfileController::class, 'storeHeroStat']
);

$router->post(
    '/admin/profile/hero-stats/update',
    [ProfileController::class, 'editHeroStat']
);

$router->post(
    '/admin/profile/hero-stats/delete',
    [ProfileController::class, 'deleteHeroStat']
);

$router->post(
    '/admin/profile/hero-headline/update',
    [ProfileController::class, 'updateHeroHeadline']
);

$router->post(
    '/admin/profile/current-focus/update',
    [ProfileController::class, 'updateCurrentFocus']
);

$router->get('/admin/preview', [
    HomeController::class,
    'preview'
]);
return $router;
