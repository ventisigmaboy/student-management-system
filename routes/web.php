<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
    
});
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
// use App\Http\Controllers\StudentManagementController;

Route::resource('students', StudentController::class);


Route::resource('courses', CourseController::class);


// Route::get('/courses', [CourseController::class, 'index']);


// Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');

Route::get('/student-enrollments', [CourseController::class, 'showEnrollmentDetails']);

Route::get('/', [EnrollmentController::class, 'index'])->name('home');
Route::resource('enrollments', EnrollmentController::class);