<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\WhatsAppReminderController;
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

    Route::get('/penghuni', [TenantController::class, 'index'])->name('tenants.index');
    Route::get('/penghuni/tambah', [TenantController::class, 'create'])->name('tenants.create');
    Route::post('/penghuni', [TenantController::class, 'store'])->name('tenants.store');
    Route::get('/penghuni/{tenant}', [TenantController::class, 'show'])->name('tenants.show');
    Route::get('/penghuni/{tenant}/ubah', [TenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/penghuni/{tenant}', [TenantController::class, 'update'])->name('tenants.update');
    Route::delete('/penghuni/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');
    Route::get('/penghuni/{tenant}/dokumen/{type}', [TenantController::class, 'document'])
        ->whereIn('type', ['ktp', 'kk', 'marriage_book'])
        ->name('tenants.document');

    Route::get('/penyewaan/masuk', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/penyewaan', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/penyewaan/{rental}/keluar', [RentalController::class, 'showCheckout'])->name('rentals.checkout.form');
    Route::post('/penyewaan/{rental}/keluar', [RentalController::class, 'checkout'])->name('rentals.checkout');
    Route::get('/penyewaan/{rental}/pindah', [RentalController::class, 'showMove'])->name('rentals.move.form');
    Route::post('/penyewaan/{rental}/pindah', [RentalController::class, 'move'])->name('rentals.move');
    Route::patch('/penyewaan/{rental}/kunci-kembali', [RentalController::class, 'markKeyReturned'])->name('rentals.key-returned');

    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/catat/{rental}', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/pembayaran', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/pembayaran/{payment}/bukti', [PaymentController::class, 'proof'])->name('payments.proof');
    Route::delete('/pembayaran/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('/pengingat-wa', [WhatsAppReminderController::class, 'index'])->name('reminders.index');
    Route::put('/pengingat-wa', [WhatsAppReminderController::class, 'update'])->name('reminders.update');
    Route::post('/pengingat-wa/jalankan', [WhatsAppReminderController::class, 'runNow'])->name('reminders.run');
});
