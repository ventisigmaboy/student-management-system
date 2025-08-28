<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('course')
            ->withCount('courses')
            ->orderBy('name')
            ->paginate(10);
            
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('students.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'course_id' => 'required|exists:courses,id',
            'additional_courses' => 'nullable|array',
            'additional_courses.*' => 'exists:courses,id'
        ]);

        DB::beginTransaction();
        try {
            // Create the student
            $student = Student::create($validated);

            // Prepare course enrollments
            $enrollments = [
                $validated['course_id'] => ['enrollment_date' => now()]
            ];

            // Add additional courses if any
            if (!empty($validated['additional_courses'])) {
                foreach ($validated['additional_courses'] as $courseId) {
                    if ($courseId != $validated['course_id']) { // Prevent duplicate with primary course
                        $enrollments[$courseId] = ['enrollment_date' => now()];
                    }
                }
            }

            // Sync all enrollments
            $student->courses()->sync($enrollments);

            DB::commit();
            return redirect()->route('students.index')
                ->with('success', 'Student created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error creating student: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Detach all courses before deleting
            $student->courses()->detach();
            $student->delete();
            
            DB::commit();
            return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error deleting student: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $student = Student::with(['course', 'courses'])->findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::with('courses')->findOrFail($id);
        $courses = Course::all();
        return view('students.edit', compact('student', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $id,
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'course_id' => 'required|exists:courses,id',
            'additional_courses' => 'nullable|array',
            'additional_courses.*' => 'exists:courses,id'
        ]);

        DB::beginTransaction();
        try {
            $student = Student::findOrFail($id);
            $student->update($validated);

            // Prepare course enrollments with the primary course first
            $enrollments = [
                $validated['course_id'] => ['enrollment_date' => now()]
            ];

            // Add additional courses if any
            if (!empty($validated['additional_courses'])) {
                foreach ($validated['additional_courses'] as $courseId) {
                    if ($courseId != $validated['course_id']) { // Prevent duplicate with primary course
                        $enrollments[$courseId] = ['enrollment_date' => now()];
                    }
                }
            }

            // Sync all enrollments
            $student->courses()->sync($enrollments);

            DB::commit();
            return redirect()->route('students.index')
                ->with('success', 'Student updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error updating student: ' . $e->getMessage());
        }
    }
}