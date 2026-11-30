<?php


use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::resource('courses', CourseController::class);

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Halaman formulir pendaftaran
Route::get('/pendaftaran', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

// Proses penyimpanan pendaftaran
Route::post('/pendaftaran/preview', [EnrollmentController::class, 'store'])
    ->name('enrollments.preview');

// Mengecek ketersediaan kursi
Route::get('/courses/{course}/availability', [EnrollmentController::class, 'availability'])
    ->name('courses.availability');

Route::get('/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');