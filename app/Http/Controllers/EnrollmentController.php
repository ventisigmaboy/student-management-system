<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the enrollments.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $enrollments = Enrollment::with(['student', 'course'])
            ->when(request('search'), function ($query) {
                $search = '%' . request('search') . '%';
                return $query->whereHas('student', function ($q) use ($search) {
                    $q->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search);
                })->orWhereHas('course', function ($q) use ($search) {
                    $q->where('course_code', 'like', $search)
                        ->orWhere('course_name', 'like', $search);
                });
            })
            ->latest('enrollment_date')
            ->paginate(15)
            ->withQueryString();

        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new enrollment.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $students = Student::orderBy('name')->get(['id', 'name', 'email']);
        $courses = Course::orderBy('course_name')->get(['id', 'course_code', 'course_name']);

        return view('enrollments.create', [
            'students' => $students,
            'courses' => $courses,
            'defaultDate' => Carbon::now()->format('Y-m-d')
        ]);
    }

    /**
     * Store a newly created enrollment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_date' => 'required|date|before_or_equal:today',
        ]);

        try {
            DB::beginTransaction();

            // Check if enrollment already exists
            if (Enrollment::where('student_id', $validated['student_id'])
                ->where('course_id', $validated['course_id'])
                ->exists()
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'This student is already enrolled in the selected course.');
            }

            // Create the enrollment
            Enrollment::create([
                'student_id' => $validated['student_id'],
                'course_id' => $validated['course_id'],
                'enrollment_date' => $validated['enrollment_date'],
            ]);

            DB::commit();

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Enrollment created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Enrollment creation failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to create enrollment. Please try again.');
        }
    }

    /**
     * Display the specified enrollment.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show(int $id): View
    {
        $enrollment = Enrollment::with([
            'student',
            'course'
        ])->findOrFail($id);

        return view('enrollments.show', compact('enrollment'));
    }

    /**
     * Show the form for editing the specified enrollment.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit(int $id): View
    {
        $enrollment = Enrollment::findOrFail($id);
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('course_name')->get();

        return view('enrollments.edit', compact('enrollment', 'students', 'courses'));
    }

    /**
     * Update the specified enrollment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_date' => 'required|date|before_or_equal:today',
        ]);

        $enrollment = Enrollment::findOrFail($id);

        // Check if enrollment with the same student and course already exists (excluding current one)
        $existingEnrollment = Enrollment::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->where('id', '!=', $id)
            ->exists();

        if ($existingEnrollment) {
            return back()
                ->withInput()
                ->with('error', 'This student is already enrolled in the selected course.');
        }

        try {
            DB::beginTransaction();

            $enrollment->update([
                'student_id' => $validated['student_id'],
                'course_id' => $validated['course_id'],
                'enrollment_date' => $validated['enrollment_date'],
            ]);

            DB::commit();

            return redirect()
                ->route('enrollments.show', $enrollment->id)
                ->with('success', 'Enrollment updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Enrollment update failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to update enrollment. Please try again.');
        }
    }

    /**
     * Remove the specified enrollment from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $enrollment = Enrollment::findOrFail($id);

        try {
            DB::beginTransaction();

            $enrollment->delete();

            DB::commit();

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Enrollment deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Enrollment deletion failed: ' . $e->getMessage());

            return back()
                ->with('error', 'Failed to delete enrollment. Please try again.');
        }
    }
}
