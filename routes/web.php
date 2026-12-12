<?php

// Import controller dan facade Route
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Route publik (dapat diakses tanpa login)
Route::controller(PortalController::class)->group(function () {
    Route::get('/', fn () => redirect()->route('catalog'))->name('home'); // Redirect ke katalog
    Route::get('/katalog', 'catalog')->name('catalog');                   // Halaman katalog kursus
});

// Route khusus tamu yang belum login
Route::middleware('guest')->controller(PortalController::class)->group(function () {
    Route::get('/masuk', 'login')->name('login');       // Halaman login
    Route::get('/daftar', 'register')->name('register'); // Halaman pendaftaran akun
});

// Route khusus user/peserta yang sudah login
Route::middleware(['auth', 'role:user,peserta'])->controller(PortalController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');            // Dashboard peserta
    Route::get('/kursus-saya', 'myCourses')->name('courses.index');      // Daftar kursus diikuti
    Route::get('/pesanan', 'orders')->name('orders.index');              // Riwayat & status pesanan
    Route::get('/notifikasi', 'notifications')->name('notifications.index'); // Pusat notifikasi
    Route::get('/profil', 'profile')->name('profile');                   // Halaman profil akun
});
