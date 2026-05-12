<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard / Home
    Route::get('/', [KegiatanController::class, 'index']);

    // Kegiatan
    Route::post('/generate', [KegiatanController::class, 'generate']);
    Route::post('/stop/{id}', [KegiatanController::class, 'stop'])->name('stop');
    Route::post('/reopen/{id}', [KegiatanController::class, 'reopen']);
    Route::get('/view/{token}', [KegiatanController::class, 'showPresensi']);
    Route::get('/export-excel', [KegiatanController::class, 'exportExcel']);
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);
    Route::post('/kegiatan/{id}/restore', [KegiatanController::class, 'restore']);
    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */

   Route::prefix('master')->group(function () {
    Route::resource('user', UserController::class)->middleware('permission:master_user');
    Route::resource('role', RoleController::class)->middleware('superadmin');
});


});

/*
|--------------------------------------------------------------------------
| PUBLIC PRESENSI
|--------------------------------------------------------------------------
*/

Route::get('/presensi/{token}', [PresensiController::class, 'form']);
Route::post('/presensi/{token}', [PresensiController::class, 'store']);
Route::get('/export-presensi/{token}', [PresensiController::class, 'exportExcel']);
Route::get('/export-presensi/{token}', [PresensiController::class, 'exportPresensi']);

Route::get('/verifikasi/{token}', [KegiatanController::class, 'verifikasi']);
