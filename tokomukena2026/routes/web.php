<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================
// LOGIN CUSTOMER
// ==============================

use App\Http\Controllers\AuthController;

// halaman pertama langsung ke login
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

// proses login
Route::post('/login-proses', [AuthController::class, 'login'])->name('login.proses');

// logout
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// ==============================
// HALAMAN CUSTOMER (HARUS LOGIN)
// ==============================

use App\Http\Controllers\KeranjangController;

// halaman depan customer
Route::get('/depan', [KeranjangController::class, 'daftarbarang'])
    ->middleware('customer')
    ->name('depan');


// ==============================
// UBAH PASSWORD CUSTOMER
// ==============================

Route::get('/ubahpassword', [AuthController::class, 'ubahpassword'])
    ->middleware('customer')
    ->name('ubahpassword');

Route::post('/prosesubahpassword', [AuthController::class, 'prosesubahpassword'])
    ->middleware('customer');


// ==============================
// ROUTE CONTOH PRAKTIKUM LAIN
// ==============================

// contoh route statis
Route::get('/selamat', function () {
    return view('selamat', ['nama' => 'Farel Prayoga']);
});

// contoh controller sederhana
Route::get('/contoh1', [App\Http\Controllers\Contoh1Controller::class, 'show']);

// contoh controller dengan layout
Route::get('/contoh2', [App\Http\Controllers\Contoh2Controller::class, 'show']);


// ==============================
// ROUTE COA (MODUL SEBELUMNYA)
// ==============================

Route::get('/coa', [App\Http\Controllers\CoaController::class, 'index']);


// ==============================
// ROUTE PERUSAHAAN (RESOURCE)
// ==============================

use App\Http\Controllers\PerusahaanController;

Route::resource('perusahaan', PerusahaanController::class);

// tambahan destroy manual
Route::get('/perusahaan/destroy/{id}', [PerusahaanController::class,'destroy']);


// ==============================
// ROUTE OCR
// ==============================

use App\Http\Controllers\OcrController;

Route::get('/ocr', [OcrController::class, 'index'])->name('ocr.index');

Route::post('/ocr/process', [OcrController::class, 'process'])->name('ocr.process');

Route::post('/ocr/store', [OcrController::class, 'store'])->name('ocr.store');

Route::get('/ktp/list', [OcrController::class, 'list'])->name('ktp.list');