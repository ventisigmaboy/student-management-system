<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

public function index()
{
    $students = Student::all();
    return view('students.index', compact('students'));
}

public function create()
{
    return view('students.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'date_of_birth' => 'required|date',
    ]);

    Student::create($request->all());

    return redirect()->route('students.index')->with('success', 'Student created successfully!');
}
public function destroy($id)
{
    $student = Student::findOrFail($id);
    $student->delete();

    return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
}
public function show($id)
{
    $student = Student::findOrFail($id);
    return view('students.show', compact('student'));
}

public function edit($id)
{
    $student = Student::findOrFail($id);
    return view('students.edit', compact('student'));
}
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'date_of_birth' => 'required|date',
    ]);

    $student = Student::findOrFail($id);
    $student->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'date_of_birth' => $request->date_of_birth,
    ]);

    return redirect()->route('students.index')->with('success', 'Student updated successfully.');
}

    
    //
}