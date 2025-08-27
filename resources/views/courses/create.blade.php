@extends('layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Create New Course</h1>

    {{-- Show success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form to create a new course --}}
    <form action="{{ route('courses.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="course_code">Course Code</label>
        <input type="text" class="form-control" id="course_code" name="course_code" required>
    </div>

    <div class="form-group">
        <label for="course_name">Course Name</label>
        <input type="text" class="form-control" id="course_name" name="course_name" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" id="description" name="description"></textarea>
    </div>

    <div class="form-group">
        <label for="credit_hours">Credit Hours</label>
        <input type="number" class="form-control" id="credit_hours" name="credit_hours" required>
    </div>

    <button type="submit" class="btn btn-primary">Create Course</button>
</form>

</div>
@endsection
