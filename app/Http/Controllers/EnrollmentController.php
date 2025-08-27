<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
public function index()
{
    // Fetch all enrollments with their associated student and course data
    $enrollments = Enrollment::with(['student', 'course'])->get();

    // Pass this data to the view
    return view('enrollments.index', compact('enrollments'));
}




}