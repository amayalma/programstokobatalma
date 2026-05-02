<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\JenisObatController;
use App\Http\Controllers\DataObatController;

// ROUTE LOGIN & LOGOUT (Bisa diakses tanpa login)
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

// ROUTE YANG DIKUNCI (Wajib Login)
Route::middleware(['auth'])->group(function () {


    Route::get('/', function () {
        return view('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // Route Kelompok Jenis Obat
    Route::get('/jenis_obat', [JenisObatController::class, 'index']);
    Route::get('/jenis_obat/create', [JenisObatController::class, 'create']);
    Route::post('/jenis_obat/store', [JenisObatController::class, 'store']);
    Route::get('/jenis_obat/edit/{id}', [JenisObatController::class, 'edit']);
    Route::post('/jenis_obat/update/{id}', [JenisObatController::class, 'update']);
    Route::delete('/jenis_obat/{id}', [JenisObatController::class, 'destroy']);

    // Route Kelompok Obat
    Route::get('/obat/cetak', [ObatController::class, 'cetak']);
    Route::get('/obat', [ObatController::class, 'index']);
    Route::get('/obat/create', [ObatController::class, 'create']);
    Route::post('/obat/store', [ObatController::class, 'store']);
    Route::get('/obat/edit/{id}', [ObatController::class, 'edit']);
    Route::post('/obat/update/{id}', [ObatController::class, 'update']);
    Route::delete('/obat/{id}', [ObatController::class, 'destroy']);

    // Route Kelompok Data Obat
    Route::get('/data_obat', [DataObatController::class, 'index']);
    Route::get('/data_obat/create', [DataObatController::class, 'create']);
    Route::post('/data_obat/store', [DataObatController::class, 'store']);
    Route::get('/data_obat/edit/{id}', [DataObatController::class, 'edit']);
    Route::put('/data_obat/update/{id}', [DataObatController::class, 'update']);
    Route::delete('/data_obat/delete/{id}', [DataObatController::class, 'destroy']);

});