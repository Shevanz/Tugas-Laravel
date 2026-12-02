<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\KalkulatorController;
use App\Http\Controllers\MahasiswaController;

// ---------- route publik ----------
//agar langsung masuk login
Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'cek']);

Route::get('/daftar/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/kalkulator/segitiga', [KalkulatorController::class, 'segitiga']);
Route::post('/kalkulator/segitiga', [KalkulatorController::class, 'hitungSegitiga']);

// ---------- route yang harus login dahulu ----------
Route::group(['middleware' => 'islogin'], function () {
    //sistem templating
    Route::get('/dashboard', [DashboardController::class, 'home']);
    Route::get('/gallery', [DashboardController::class, 'gallery']);
    Route::get('/product', [DashboardController::class, 'product']);
    Route::get('/service', [DashboardController::class, 'service']);
    Route::get('/contact', [DashboardController::class, 'contact']);
    Route::get('/about', [DashboardController::class, 'about']);

    //CRUD data pegawai (employe)
    Route::get('/employe', [EmployeController::class, 'index']);
    Route::get('/employe/create', [EmployeController::class, 'create']);
    Route::post('/employe/store', [EmployeController::class, 'store']);
    Route::get('/employe/edit/{employe}', [EmployeController::class, 'show']);
    Route::put('/employe/{employe}', [EmployeController::class, 'update']);
    Route::delete('/employe/{employe}', [EmployeController::class, 'destroy']);

    //CRUD admin (route resource)
    Route::resource('admin', AdminController::class);

    //logout
    Route::get('/logout', [AuthController::class, 'logout']);
});
