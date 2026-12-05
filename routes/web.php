<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/beranda', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kamar', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('/kamar/tambah', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/kamar', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('/kamar/{room}', [RoomController::class, 'show'])->name('rooms.show');
    Route::get('/kamar/{room}/ubah', [RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/kamar/{room}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/kamar/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
});
