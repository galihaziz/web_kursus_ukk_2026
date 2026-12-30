<?php

// Import controller dan facade Route
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminBatchController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCourseCategoryController;
use App\Http\Controllers\Admin\AdminCourseLevelController;
use App\Http\Controllers\Admin\AdminCourseMethodController;
use App\Http\Controllers\AuthController;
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

// Route proses autentikasi
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::post('/masuk', 'login')->name('login.attempt');
    Route::post('/daftar', 'register')->name('register.store');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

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

// Route admin kelola kursus
Route::middleware(['auth', 'role:admin,owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kursus', [AdminCourseController::class, 'index'])->name('courses.index');
        Route::post('/kursus', [AdminCourseController::class, 'store'])->name('courses.store');
        Route::put('/kursus/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
        Route::delete('/kursus/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');

        Route::get('/jadwal-batch', [AdminBatchController::class, 'index'])->name('batches.index');
        Route::post('/jadwal-batch', [AdminBatchController::class, 'store'])->name('batches.store');
        Route::put('/jadwal-batch/{batch}', [AdminBatchController::class, 'update'])->name('batches.update');
        Route::delete('/jadwal-batch/{batch}', [AdminBatchController::class, 'destroy'])->name('batches.destroy');

        Route::get('/log-audit', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/kategori-kursus', [AdminCourseCategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori-kursus', [AdminCourseCategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori-kursus/{category}', [AdminCourseCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori-kursus/{category}', [AdminCourseCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/tingkat-kursus', [AdminCourseLevelController::class, 'index'])->name('levels.index');
        Route::post('/tingkat-kursus', [AdminCourseLevelController::class, 'store'])->name('levels.store');
        Route::put('/tingkat-kursus/{level}', [AdminCourseLevelController::class, 'update'])->name('levels.update');
        Route::delete('/tingkat-kursus/{level}', [AdminCourseLevelController::class, 'destroy'])->name('levels.destroy');

        Route::get('/metode-kursus', [AdminCourseMethodController::class, 'index'])->name('methods.index');
        Route::post('/metode-kursus', [AdminCourseMethodController::class, 'store'])->name('methods.store');
        Route::put('/metode-kursus/{method}', [AdminCourseMethodController::class, 'update'])->name('methods.update');
        Route::delete('/metode-kursus/{method}', [AdminCourseMethodController::class, 'destroy'])->name('methods.destroy');
    });
