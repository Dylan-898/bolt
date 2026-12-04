<?php

use App\Http\Controllers\AtencionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EvidenciaSolicitudController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware(['auth', 'activo'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Paneles de demostración existentes, ahora protegidos por rol.
    Route::prefix('dashboard')->group(function () {
        Route::view('/instructor', 'dashboards.instructor')->middleware('rol:Instructor')->name('dashboard.instructor');
        Route::view('/seguridad', 'dashboards.seguridad')->middleware('rol:Seguridad')->name('dashboard.seguridad');
        Route::view('/tic', 'dashboards.tic')->middleware('rol:TIC')->name('dashboard.tic');
        Route::view('/admin', 'dashboards.admin')->middleware('rol:Administrador')->name('dashboard.admin');
    });

    // Módulo Gestión de Servicios
    Route::middleware('rol:Administrador')->group(function () {
        Route::resource('servicios', ServicioController::class)->except(['show', 'destroy']);
        Route::patch('servicios/{servicio}/estado', [ServicioController::class, 'cambiarEstado'])->name('servicios.estado');
    });

    Route::resource('solicitudes', SolicitudController::class)
        ->parameters(['solicitudes' => 'solicitud'])
        ->except(['destroy']);

    Route::prefix('solicitudes/{solicitud}')->name('solicitudes.')->group(function () {
        Route::patch('cancelar', [SolicitudController::class, 'cancelar'])->name('cancelar');
        Route::post('asignacion', [AtencionController::class, 'asignar'])->name('asignar');
        Route::put('asignacion', [AtencionController::class, 'reasignar'])->name('reasignar');
        Route::post('observaciones', [AtencionController::class, 'observar'])->name('observar');
        Route::patch('cerrar', [AtencionController::class, 'cerrar'])->name('cerrar');
        Route::post('calificacion', [AtencionController::class, 'calificar'])->name('calificar');
        Route::post('evidencias', [EvidenciaSolicitudController::class, 'store'])->name('evidencias.store');
        Route::get('evidencias/{evidencia}', [EvidenciaSolicitudController::class, 'show'])->name('evidencias.show');
    });
});
