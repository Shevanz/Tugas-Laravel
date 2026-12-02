<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\MahasiswaController;

Route::get('/daftar/mahasiswa', [MahasiswaController::class, 'index']);

use App\Http\Controllers\KalkulatorController;

Route::get('/kalkulator/segitiga', [KalkulatorController::class, 'segitiga']);
Route::post('/kalkulator/segitiga', [KalkulatorController::class, 'hitungSegitiga']);

use App\Http\Controllers\DashboardController;

//route ke controller Dashboard (sistem templating)
Route::get('/dashboard', [DashboardController::class, 'home']);
Route::get('/gallery', [DashboardController::class, 'gallery']);
Route::get('/product', [DashboardController::class, 'product']);
Route::get('/service', [DashboardController::class, 'service']);
Route::get('/contact', [DashboardController::class, 'contact']);
Route::get('/about', [DashboardController::class, 'about']);

use App\Http\Controllers\EmployeController;

//route CRUD data pegawai (employe)
Route::get('/employe', [EmployeController::class, 'index']);
Route::get('/employe/create', [EmployeController::class, 'create']);
Route::post('/employe/store', [EmployeController::class, 'store']);
Route::get('/employe/edit/{employe}', [EmployeController::class, 'show']);
Route::put('/employe/{employe}', [EmployeController::class, 'update']);
Route::delete('/employe/{employe}', [EmployeController::class, 'destroy']);

use App\Http\Controllers\AdminController;

//latihan: CRUD admin dengan route resource (/admin, /admin/create, dst.)
Route::resource('admin', AdminController::class);
