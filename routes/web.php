<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function () {
    return view('welcome');
});

// Guest routes (Login and Registration)
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Course search route (must be before resource route)
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Student data route (must be before resource route)
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    // Student routes
    Route::resource('students', StudentController::class);

    // Course routes
    Route::resource('courses', CourseController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Admin-only routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

});
