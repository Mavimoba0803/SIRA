<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ArmaController;
use App\Http\Controllers\UsuarioController;

// Inicio
Route::get('/', [InicioController::class, 'index'])->name('inicio.index');
Route::get('/inicio', [InicioController::class, 'index']);

// Login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Menú principal
Route::view('/menu', 'principal')->name('menu.index');

// Armas
Route::get('/arma', [ArmaController::class, 'index'])->name('arma.index');
Route::get('/arma/buscar', [ArmaController::class, 'buscar'])->name('arma.buscar');
Route::post('/arma', [ArmaController::class, 'store'])->name('arma.store');
Route::put('/arma/{id}', [ArmaController::class, 'update'])->name('arma.update');
Route::delete('/arma/{id}', [ArmaController::class, 'destroy'])->name('arma.destroy');

// Usuarios
Route::get('/usuario', [UsuarioController::class, 'index'])->name('usuario.index');
Route::get('/usuario/buscar', [UsuarioController::class, 'buscar'])->name('usuario.buscar');
Route::post('/usuario', [UsuarioController::class, 'store'])->name('usuario.store');
Route::put('/usuario/{id}', [UsuarioController::class, 'update'])->name('usuario.update');
Route::delete('/usuario/{id}', [UsuarioController::class, 'destroy'])->name('usuario.destroy');