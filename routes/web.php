<?php

use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\pasien\PasienController;
use App\Http\Controllers\rumahsakit\RumahSakitController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/rumah-sakit', [RumahSakitController::class, 'index'])->name('rumah-sakit.index');
Route::post('/rumah-sakit/tambah', [RumahSakitController::class, 'store'])->name('rumah-sakit.tambah');
Route::put('/rumah-sakit/update/{id}', [RumahSakitController::class, 'update'])->name('rumah-sakit.update');
Route::delete('/rumah-sakit/{id}', [RumahSakitController::class, 'destroy'])->name('rumah-sakit.destroy');

Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::post('/pasien/tambah', [PasienController::class, 'store'])->name('pasien.tambah');
Route::put('/pasien/update/{id}', [PasienController::class, 'update'])->name('pasien.update');
Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');
