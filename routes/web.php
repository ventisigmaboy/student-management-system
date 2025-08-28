<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    StudentController,
    CourseController,
    EnrollmentController
};

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Resources
Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
Route::resource('enrollments', EnrollmentController::class);