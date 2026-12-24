<?php

// Import controller dan facade Route
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Route katalog publik
Route::controller(CourseController::class)->group(function () {
    Route::redirect('/', '/katalog')->name('home');
    Route::get('/katalog', 'catalog')->name('catalog');
    Route::get('/kursus/{kursus}', 'show')->name('courses.show');
});

// Route tamu
Route::middleware('guest')->controller(PortalController::class)->group(function () {
    Route::get('/masuk', 'login')->name('login');       // Halaman login
    Route::get('/daftar', 'register')->name('register'); // Halaman pendaftaran akun
});

// Route peserta
Route::middleware(['auth', 'role:user,peserta'])->controller(PortalController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');            // Dashboard peserta
    Route::get('/kursus-saya', 'myCourses')->name('courses.index');      // Daftar kursus diikuti
    Route::get('/pesanan', 'orders')->name('orders.index');              // Riwayat & status pesanan
    Route::get('/notifikasi', 'notifications')->name('notifications.index'); // Pusat notifikasi
    Route::get('/profil', 'profile')->name('profile');                   // Halaman profil akun
});

// Route checkout
Route::middleware(['auth', 'role:user,peserta'])
    ->controller(CourseController::class)
    ->group(function () {
        Route::get('/checkout/{jadwal}', 'checkout')->name('checkout');
    });
