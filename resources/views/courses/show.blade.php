@extends('layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Course Details</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $course->course_name }}</h5>
            <p class="card-text"><strong>Course Code:</strong> {{ $course->course_code }}</p>
            <p class="card-text"><strong>Description:</strong> {{ $course->description }}</p>
            <a href="{{ route('courses.index') }}" class="btn btn-primary">Back to Courses</a>
        </div>
    </div>
</div>
@endsection
