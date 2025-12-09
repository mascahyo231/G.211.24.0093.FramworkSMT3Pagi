<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BukuController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\PerpusController;   
use App\Http\Controllers\LoginController;    

// HALAMAN AWAL
Route::get('/', function () {
   // return view('ftik');
   return redirect('perpus');
})->middleware('auth');

// INFO
Route::get('/info', function () {
    return view('info', ['progdi' => 'TI']);
});
Route::get('/info/{kd}', [InfoController::class, 'infoMhs']);


// === ROUTE BUKU ===
Route::get('/buku', [BukuController::class, 'index'])->middleware('auth');
Route::get('/buku/add', [BukuController::class, 'add']);   // ✔ FIXED
Route::post('/buku/save', [BukuController::class, 'save']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::get('/buku/delete/{id}', [BukuController::class, 'delete']);


// === ROUTE ANGGOTA ===
Route::get('/anggota', [AnggotaController::class, 'index'])->middleware('auth');
Route::get('/anggota/add', [AnggotaController::class, 'add']);   // ✔ FIXED
Route::post('/anggota/save', [AnggotaController::class, 'save']);
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete']);


// === ROUTE PINJAM ===
Route::get('/pinjam', [PinjamController::class, 'index'])->middleware('auth');
Route::get('/pinjam/add', [PinjamController::class, 'add']);   // ✔ FIXED
Route::post('/pinjam/save', [PinjamController::class, 'save']);
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit']);
Route::get('/pinjam/delete/{id}', [PinjamController::class, 'delete']);


// MENU PERPUS
Route::get('/perpus', [App\Http\Controllers\PerpusController::class, 'index'])->middleware('auth');
/*
Route::get('/login', function() {
    return view('perpus.login');
});
*/
Route::get('/login', [PerpusController::class, 'login']) ->name('login')->middleware('guest');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('logout', [LoginController::class, 'logout']);