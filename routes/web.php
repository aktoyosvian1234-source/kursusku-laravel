<?php


use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN PUBLIK
// ==========================================

// Beranda
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Daftar kursus (CRUD)
Route::resource('courses', CourseController::class);

// Halaman formulir pendaftaran
Route::get('/pendaftaran', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

// Proses penyimpanan pendaftaran
Route::post('/pendaftaran/preview', [EnrollmentController::class, 'store'])
    ->name('enrollments.preview');

// Mengecek ketersediaan kursi
Route::get('/courses/{course}/availability', [EnrollmentController::class, 'availability'])
    ->name('courses.availability');

// Daftar pendaftaran
Route::get('/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');


// ==========================================
// AUTENTIKASI DAN LUPA PASSWORD
// ==========================================

// Hanya dapat diakses pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // Menampilkan halaman lupa password
    Route::get('/forgot-password', [PasswordController::class, 'requestForm'])
        ->name('password.request');

    // Mengirim tautan reset password
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])
        ->name('password.email');

    // Menampilkan halaman password baru
    Route::get('/reset-password/{token}', [PasswordController::class, 'resetForm'])
        ->name('password.reset');

    // Memproses perubahan password
    Route::post('/reset-password', [PasswordController::class, 'resetPassword'])
        ->name('password.update');

});


// ==========================================
// HALAMAN PENGGUNA
// ==========================================

// Hanya dapat diakses setelah login
Route::middleware('auth')->group(function () {

    // Profil Saya
    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
