<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParticipantController;
use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN PUBLIK
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::resource('courses', CourseController::class);

Route::get('/pendaftaran', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

Route::post('/pendaftaran/preview', [EnrollmentController::class, 'store'])
    ->name('enrollments.preview');

Route::get('/courses/{course}/availability', [EnrollmentController::class, 'availability'])
    ->name('courses.availability');

Route::get('/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');


// ==========================================
// AUTENTIKASI DAN LUPA PASSWORD
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/forgot-password', [PasswordController::class, 'requestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordController::class, 'resetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordController::class, 'resetPassword'])
        ->name('password.update');
});


// ==========================================
// HALAMAN PENGGUNA
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::get('/profile/edit', [AuthController::class, 'editProfile'])
        ->name('profile.edit');

    Route::put('/profile', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    Route::get('/profile/change-password', [AuthController::class, 'changePassword'])
        ->name('profile.password');

    Route::put('/profile/change-password', [AuthController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// ==========================================
// ADMIN DASHBOARD DAN MANAJEMEN PESERTA
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Peserta
        Route::get('/participants', [ParticipantController::class, 'index'])
            ->name('participants.index');

        // Detail Peserta
        Route::get('/participants/{participant}', [ParticipantController::class, 'show'])
            ->name('participants.show');
    });
