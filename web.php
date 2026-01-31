<?php

use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\XSSController;
use App\Http\Controllers\CSRFTestController;
use App\Http\Controllers\SecureLoginController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UnsafeLoginController;
use App\Http\Controllers\TransferController;


Route::get('/transfer', function () {
    return view('transfer');
});

Route::post('/transfer', [TransferController::class, 'store'])
    ->name('transfer.store');



Route::get('/', function () {
    return redirect()->route('barang.index');
});

// Auth
Route::middleware('auth')->group(function () {
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');

});

Route::get('/x', [XSSController::class, 'index'])->name('xss.index');
Route::post('/x/store', [XSSController::class, 'store'])->name('xss.store');
Route::get('/x/edit/{id}', [XSSController::class, 'edit'])->name('xss.edit');
Route::post('/x/update/{id}', [XSSController::class, 'update'])->name('xss.update');
Route::post('/x/delete/{id}', [XSSController::class, 'destroy'])->name('xss.delete');

Route::get('/secure-login', [SecureLoginController::class, 'showLogin'])
    ->name('secure.login');
Route::get('/csrf', [CSRFTestController::class, 'show']);
Route::post('/csrf-submit', [CSRFTestController::class, 'submit']);

Route::post('/secure-login', [SecureLoginController::class, 'login'])
    ->name('secure.login.process');
Route::get('/unsafe-login', [UnsafeLoginController::class, 'form']);
Route::post('/unsafe-login', [UnsafeLoginController::class, 'login']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Barang CRUD
Route::resource('barang', BarangController::class)->except(['show']);

Route::get('/test-login', function () {

    $user = User::where('email', 'admin@example.com')->first();

    if (!$user) {
        return 'USER TIDAK DITEMUKAN DI DATABASE';
    }

    if (Hash::check('admin123', $user->password)) {
        return 'PASSWORD BENAR';
    }

    return 'PASSWORD SALAH. HASH TIDAK COCOK.';
});
