@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4>Student Details</h4>
            <div>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Personal Information</h5>
                    <hr>
                    <p><strong>Name:</strong> {{ $student->name }}</p>
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                    <p><strong>Phone:</strong> {{ $student->phone }}</p>
                    <p><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($student->date_of_birth)->format('F d, Y') }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Primary Course</h5>
                    <hr>
                    @if($student->course)
                        <p><strong>Course Code:</strong> {{ $student->course->course_code }}</p>
                        <p><strong>Course Name:</strong> {{ $student->course->course_name }}</p>
                        <p><strong>Credit Hours:</strong> {{ $student->course->credit_hours }}</p>
                    @else
                        <p class="text-muted">No primary course assigned</p>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <h5>All Enrolled Courses</h5>
                <hr>
                @if($student->courses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Credit Hours</th>
                                    <th>Enrollment Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->courses as $course)
                                    <tr>
                                        <td>{{ $course->course_code }}</td>
                                        <td>{{ $course->course_name }}</td>
                                        <td>{{ $course->credit_hours }}</td>
                                        <td>{{ $course->pivot->enrollment_date->format('F d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No courses enrolled yet.</p>
                @endif
            </div>

            <div class="mt-4">
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Students
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .card-header {
        border-bottom: none;
    }
    .table th {
        border-top: none;
    }
</style>
@endpush

@push('scripts')
<script>
    // Any additional JavaScript can go here
</script>
@endpush
@endsection
