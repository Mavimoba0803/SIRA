<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ArmaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\RevistaController;
use App\Http\Controllers\NovedadController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\ReporteController;

// ---------- Públicas ----------
Route::get('/', [InicioController::class, 'index'])->name('inicio.index');
Route::get('/inicio', [InicioController::class, 'index']);

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------- Internas ----------
Route::group([], function () {

    // Menú principal y submenús
    Route::view('/menu', 'principal')->name('menu.index');
    Route::get('/menu/administracion', [MenuController::class, 'admin'])->name('menu.admin');
    Route::get('/menu/revista',        [MenuController::class, 'revista'])->name('menu.revista');
    Route::get('/menu/novedades',      [MenuController::class, 'novedades'])->name('menu.novedades');
    Route::get('/menu/inventario',     [MenuController::class, 'inventario'])->name('menu.inventario');
    Route::get('/menu/reportes',       [MenuController::class, 'reportes'])->name('menu.reportes');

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

    // Catálogos: cliente, puesto, regional, ciudad, tipo de arma, tipo de novedad, rol
    Route::prefix('catalogo/{modulo}')
        ->where(['modulo' => 'cliente|puesto|regional|ciudad|tipoarma|tiponovedad|rol'])
        ->controller(CatalogoController::class)
        ->group(function () {
            Route::get('/', 'index')->name('catalogo.index');
            Route::post('/', 'store')->name('catalogo.store');
            Route::put('/{id}', 'update')->name('catalogo.update');
            Route::delete('/{id}', 'destroy')->name('catalogo.destroy');
        });

    // Revista
    Route::get('/revista', [RevistaController::class, 'index'])->name('revista.index');
    Route::get('/revista/consultar', [RevistaController::class, 'consulta'])->name('revista.consulta');
    Route::get('/revista/crear/{idArma}', [RevistaController::class, 'crear'])->name('revista.crear');
    Route::post('/revista/{idArma}', [RevistaController::class, 'store'])->name('revista.store');

    // Novedades
    Route::get('/novedad', [NovedadController::class, 'index'])->name('novedad.index');
    Route::get('/novedad/crear', [NovedadController::class, 'crear'])->name('novedad.crear');
    Route::post('/novedad', [NovedadController::class, 'store'])->name('novedad.store');
    Route::put('/novedad/{id}/gestionar', [NovedadController::class, 'gestionar'])->name('novedad.gestionar');

    // Inventario y auditoría
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');

    // Reportes (CSV)
    Route::get('/reportes/revistas',   [ReporteController::class, 'revistas'])->name('reporte.revistas');
    Route::get('/reportes/inventario', [ReporteController::class, 'inventario'])->name('reporte.inventario');
    Route::get('/reportes/auditoria',  [ReporteController::class, 'auditoria'])->name('reporte.auditoria');
    Route::get('/reportes/novedades',  [ReporteController::class, 'novedades'])->name('reporte.novedades');
});
