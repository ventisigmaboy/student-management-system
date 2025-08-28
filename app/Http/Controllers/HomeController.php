<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display the dashboard with statistics.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $stats = [
            'total_students' => Student::count(),
            'total_courses' => Course::count(),
            'total_enrollments' => Enrollment::count(),
            'recent_enrollments' => Enrollment::with(['student', 'course'])
                ->latest('enrollment_date')
                ->take(5)
                ->get(),
            'recent_students' => Student::latest('created_at')
                ->take(5)
                ->get(),
            'recent_courses' => Course::withCount('enrollments')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get()
        ];

        return view('home', compact('stats'));
    }
}
