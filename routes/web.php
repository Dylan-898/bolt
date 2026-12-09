<?php

use App\Http\Controllers\AmbienteController;
use App\Http\Controllers\AtencionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NovedadController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ReporteController;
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
        Route::get('/instructor', PanelController::class)->middleware('rol:Instructor')->name('dashboard.instructor');
        Route::get('/seguridad', PanelController::class)->middleware('rol:Seguridad')->name('dashboard.seguridad');
        Route::get('/tic', PanelController::class)->middleware('rol:TIC')->name('dashboard.tic');
        Route::get('/admin', PanelController::class)->middleware('rol:Administrador')->name('dashboard.admin');
    });

    // Módulo Gestión de Servicios
    Route::middleware('rol:Administrador')->group(function () {
        Route::resource('servicios', ServicioController::class)->except(['show', 'destroy']);
        Route::patch('servicios/{servicio}/estado', [ServicioController::class, 'cambiarEstado'])->name('servicios.estado');
    });

    // Novedades de ambientes (CU-14 a CU-17, CU-21) y reporte general (CU-41).
    Route::middleware('rol:Instructor,Seguridad')->group(function () {
        Route::get('novedades/crear', [NovedadController::class, 'create'])->name('novedades.create');
        Route::post('novedades', [NovedadController::class, 'store'])->name('novedades.store');
    });
    Route::middleware('rol:Administrador,TIC,Seguridad')->group(function () {
        Route::patch('novedades/{novedad}/atender', [NovedadController::class, 'atender'])->name('novedades.atender');
        Route::patch('novedades/{novedad}/cerrar', [NovedadController::class, 'cerrar'])->name('novedades.cerrar');
    });
    Route::get('novedades', [NovedadController::class, 'index'])->name('novedades.index');
    Route::get('reportes/general', [ReporteController::class, 'general'])->middleware('rol:Administrador')->name('reportes.general');

    // Módulo Gestión de Ambientes: escritura y reportes solo Administrador; consulta para cualquier rol.
    Route::middleware('rol:Administrador')->group(function () {
        Route::get('ambientes/reporte', [AmbienteController::class, 'reporteGeneral'])->name('ambientes.reporte-general');
        Route::resource('ambientes', AmbienteController::class)->except(['index', 'show', 'destroy']);
        Route::patch('ambientes/{ambiente}/estado', [AmbienteController::class, 'cambiarEstado'])->name('ambientes.estado');
        Route::get('ambientes/{ambiente}/reporte', [AmbienteController::class, 'reporte'])->name('ambientes.reporte');
    });
    Route::resource('ambientes', AmbienteController::class)->only(['index', 'show']);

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
