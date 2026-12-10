
<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ActivityLogController;

use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN PUBLIK
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/pendaftaran', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

Route::post('/pendaftaran/preview', [EnrollmentController::class, 'store'])
    ->name('enrollments.preview');

Route::get('/courses/{course}/availability', [EnrollmentController::class, 'availability'])
    ->name('courses.availability');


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

    Route::delete('/profile/photo', [AuthController::class, 'deletePhoto'])
        ->name('profile.photo.delete');

    Route::get('/profile/change-password', [AuthController::class, 'changePassword'])
        ->name('profile.password');

    Route::put('/profile/change-password', [AuthController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// ==========================================
// CRUD KURSUS ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'staff'])->group(function () {

    Route::resource('courses', CourseController::class)
        ->only([
            'create',
            'store',
            'edit',
            'update'
        ]);
});


// ==========================================
// HALAMAN DAFTAR DAN DETAIL KURSUS PUBLIK
// ==========================================

Route::resource('courses', CourseController::class)
    ->only([
        'index',
        'show'
    ]);


// ==========================================
// HAPUS KURSUS KHUSUS ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');
});


// ==========================================
// DASHBOARD DAN MANAJEMEN ADMIN
// KHUSUS ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Log Aktivitas
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // Manajemen Akun
        Route::resource('users', UserManagementController::class)
            ->only([
                'index',
                'show',
                'edit',
                'update',
                'destroy'
            ]);
    });


// ==========================================
// DASHBOARD OPERATOR
// ==========================================

Route::middleware(['auth', 'staff'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });


// ==========================================
// MANAJEMEN PESERTA DAN ENROLLMENT
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ----------------------------------
        // CRUD PARTICIPANT
        // ----------------------------------

        Route::resource('participants', ParticipantController::class)
            ->only([
                'index',
                'create',
                'store',
                'show',
                'edit',
                'update',
                'destroy'
            ]);

        // ----------------------------------
        // CRUD ENROLLMENT
        // ----------------------------------

        // Daftar enrollment
        Route::get('/enrollments', [EnrollmentController::class, 'index'])
            ->name('enrollments.index');

        // Form tambah enrollment
        Route::get('/enrollments/create', [EnrollmentController::class, 'adminCreate'])
            ->name('enrollments.create');

        // Simpan enrollment
        Route::post('/enrollments', [EnrollmentController::class, 'adminStore'])
            ->name('enrollments.store');

        // Form edit enrollment
        Route::get('/enrollments/{enrollment}/edit', [EnrollmentController::class, 'adminEdit'])
            ->name('enrollments.edit');

        // Perbarui enrollment
        Route::put('/enrollments/{enrollment}', [EnrollmentController::class, 'adminUpdate'])
            ->name('enrollments.update');

        // Hapus enrollment
        Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'adminDestroy'])
            ->name('enrollments.destroy');
    });
