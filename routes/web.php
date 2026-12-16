<?php

use App\Http\Controllers\Admin\AlatKebersihanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicAlatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicAlatController::class, 'home'])->name('home');
Route::get('/inventaris', [PublicAlatController::class, 'index'])->name('inventaris');
Route::get('/alat/{alatKebersihan}', [PublicAlatController::class, 'show'])->name('alat.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AlatKebersihanController::class, 'index'])->name('dashboard');
    Route::get('/alat-kebersihan/laporan/pdf', [AlatKebersihanController::class, 'exportPdf'])
        ->name('alat.pdf');
    Route::resource('alat-kebersihan', AlatKebersihanController::class)
        ->parameters(['alat-kebersihan' => 'alatKebersihan'])
        ->names('alat');
});
