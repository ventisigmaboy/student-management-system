<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;

class StudentManagementController extends Controller
{
public function index()
{
    // Fetch students, courses, and enrollments
    $students = Student::with(['courses'])->get();
    $courses = Course::all();
    $enrollments = Enrollment::with(['student', 'course'])->get();

    return view('enrollments.index', compact('students', 'courses', 'enrollments'));
}


}