<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return redirect('/login');
});


// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (requires login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Add new pages
    Route::resource('students', StudentController::class);  // Add this line for CRUD operations

    Route::resource('faculties', FacultyController::class);

    Route::resource('courses', CourseController::class);

    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports');

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings');
});
