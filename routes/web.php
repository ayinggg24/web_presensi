<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\DashboardController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/generate', [KegiatanController::class, 'generate']);
    Route::post('/stop/{id}', [KegiatanController::class, 'stop'])->name('stop');
    Route::post('/reopen/{id}', [KegiatanController::class, 'reopen']);
    Route::get('/view/{token}', [KegiatanController::class, 'showPresensi']);
    Route::get('/export-excel', [KegiatanController::class, 'exportExcel']);
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);
    Route::post('/kegiatan/{id}/restore', [KegiatanController::class, 'restore']);
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index'); // ✅ satu route saja

    Route::prefix('master')->group(function () {
        Route::resource('user', UserController::class)
             ->middleware('permission:master_user');

        Route::get('role/permission', [RolePermissionController::class, 'index'])
             ->name('role.permission.index');

        Route::put('user-permission/{id}', [RolePermissionController::class, 'updateUserPermission']);

        Route::resource('role', RoleController::class)
             ->middleware('superadmin');

        Route::put('role/permission/{role}', [RolePermissionController::class, 'update'])
             ->name('role.permission.update');
    });
});

// PUBLIC
Route::get('/p/{token}', [PresensiController::class, 'form']);
Route::post('/p/{token}', [PresensiController::class, 'store']);
Route::get('/export-presensi/{token}', [PresensiController::class, 'exportPresensi']);
Route::get('/verifikasi/{token}', [KegiatanController::class, 'verifikasi']);
