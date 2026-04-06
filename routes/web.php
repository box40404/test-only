<?php

use App\Controllers\AccountController;
use App\Controllers\LoginController;
use App\Controllers\LogoutController;
use App\Controllers\ProfileController;
use App\Controllers\RegisterController;


$router->get('/', [ProfileController::class, 'index'])->auth();

$router->get('/register', [RegisterController::class, 'show']);
$router->post('/register', [RegisterController::class, 'register']);

$router->get('/login', [LoginController::class, 'show']);
$router->post('/login', [LoginController::class, 'login']);

$router->get('/logout', [LogoutController::class, 'logout']);

$router->post('/account/info/change', [AccountController::class, 'changeInfo'])->auth();
$router->post('/account/password/change', [AccountController::class, 'changePassword'])->auth();