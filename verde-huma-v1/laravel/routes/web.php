<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// CRUD Completo de Planes
Route::get('/planes', [PlanController::class, 'index'])->name('planes.index');
Route::post('/planes', [PlanController::class, 'store'])->name('planes.store');
Route::put('/planes/{codigo_plan}', [PlanController::class, 'update'])->name('planes.update');
Route::delete('/planes/{codigo_plan}', [PlanController::class, 'destroy'])->name('planes.destroy');

// Autenticación y sesiones
Route::post('/include/login.php', [AuthController::class, 'login'])->name('login');
Route::post('/include/registrar.php', [AuthController::class, 'register'])->name('register');
Route::get('/include/sesion.php', [AuthController::class, 'session'])->name('session');
Route::post('/include/cerrar_sesion.php', [AuthController::class, 'logout'])->name('logout');
