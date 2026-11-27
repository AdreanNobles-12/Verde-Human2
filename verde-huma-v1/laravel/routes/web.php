<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/planes', [PlanController::class, 'index'])->name('planes.index');

Route::post('/include/login.php', [AuthController::class, 'login'])->name('login');
Route::post('/include/registrar.php', [AuthController::class, 'register'])->name('register');
Route::get('/include/sesion.php', [AuthController::class, 'session'])->name('session');
Route::post('/include/cerrar_sesion.php', [AuthController::class, 'logout'])->name('logout');
