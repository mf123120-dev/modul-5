<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\tamuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);
Route::get('/formtamu', [tamuController::class, 'formtamu']);
Route::post('/simpantamu', [tamuController::class, 'simpantamu']);
Route::get('/daftar-tamu', [tamuController::class, 'daftartamu']);
