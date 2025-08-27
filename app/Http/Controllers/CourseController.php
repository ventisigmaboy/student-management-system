<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        // Fetch all courses from the database
        $courses = Course::all();

        // Return the view with the list of courses
        return view('courses.index', compact('courses')); // Ensure 'courses.index' view exists
    }

    // Show the form to create a new course
    public function create()
    {
        return view('courses.create'); // Returns the view with the course creation form
    }

    // Store the newly created course in the database
    // Store method (after creating a new course)
public function store(Request $request)
{
    // Validate the form data
    $validated = $request->validate([
        'course_code' => 'required|unique:courses,course_code|max:10',
        'course_name' => 'required|max:255',
        'description' => 'nullable|max:1000',
        'credit_hours' => 'required|integer|min:1',
    ]);

    // Create the course
    Course::create($validated);

    // Redirect with success message
    return redirect()->route('courses.index')->with('success', 'Course created successfully!');
}

// Destroy method (after deleting a course)
public function destroy($id)
{
    $course = Course::findOrFail($id);
    $course->delete();

    // Redirect with success message
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');

}

public function show($id)
{
    $course = Course::findOrFail($id);
    return view('courses.show', compact('course'));
}
public function edit($id)
{
    $course = Course::findOrFail($id);
    return view('courses.edit', compact('course'));
}

// CourseController.php

public function update(Request $request, $id)
{
    // Validate the input
    $request->validate([
        'course_code' => 'required|max:10',
        'course_name' => 'required|max:255',
        'description' => 'nullable|max:1000',
    ]);

    // Find the course by ID
    $course = Course::findOrFail($id);

    // Update the course details
    $course->update([
        'course_code' => $request->course_code,
        'course_name' => $request->course_name,
        'description' => $request->description,
    ]);

    // Redirect back with a success message
    return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
}



    // Other methods like show(), edit(), update(), destroy()...
}