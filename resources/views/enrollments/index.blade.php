@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h3 class="mb-0">Student Enrollment Details</h3>
        </div>
        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Buttons to Navigate to Students and Courses Tables --}}
            <div class="mb-3">
                <a href="{{ route('students.index') }}" class="btn btn-primary">View Students</a>
                <a href="{{ route('courses.index') }}" class="btn btn-success">View Courses</a>
            </div>

            {{-- Table for displaying student enrollment details --}}
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Enrollment Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student->id }}</td>
                            <td>{{ $enrollment->student->name }}</td>
                            <td>{{ $enrollment->student->email }}</td>
                            <td>{{ $enrollment->student->phone }}</td>
                            <td>{{ $enrollment->course->course_code }}</td>
                            <td>{{ $enrollment->course->course_name }}</td>
                            <td>{{ $enrollment->enrollment_date }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
