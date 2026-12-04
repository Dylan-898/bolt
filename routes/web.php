<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.login')->name('login');

Route::prefix('dashboard')->group(function () {
    Route::view('/instructor', 'dashboards.instructor')->name('dashboard.instructor');
    Route::view('/seguridad', 'dashboards.seguridad')->name('dashboard.seguridad');
    Route::view('/tic', 'dashboards.tic')->name('dashboard.tic');
    Route::view('/admin', 'dashboards.admin')->name('dashboard.admin');
});