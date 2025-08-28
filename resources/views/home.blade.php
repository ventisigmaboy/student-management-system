@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_students'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Courses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_courses'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Enrollments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_enrollments'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Enrollments -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Recent Enrollments
            <a href="{{ route('enrollments.create') }}" class="btn btn-sm btn-primary float-end">
                <i class="fas fa-plus me-1"></i> New Enrollment
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Enrollment Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['recent_enrollments'] as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student->name }}</td>
                            <td>{{ $enrollment->course->course_code }} - {{ $enrollment->course->course_name }}</td>
                            <td>{{ $enrollment->enrollment_date->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('enrollments.show', $enrollment->id) }}" 
                                   class="btn btn-sm btn-info"
                                   data-bs-toggle="tooltip" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('enrollments.edit', $enrollment->id) }}" 
                                   class="btn btn-sm btn-warning"
                                   data-bs-toggle="tooltip" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No enrollments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-primary">
                    View All Enrollments <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-users me-1"></i>
                    Recent Students
                    <a href="{{ route('students.create') }}" class="btn btn-sm btn-success float-end">
                        <i class="fas fa-plus me-1"></i> Add Student
                    </a>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse($stats['recent_students'] as $student)
                        <a href="{{ route('students.show', $student->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $student->name }}</h6>
                                <small>Joined {{ $student->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 text-muted">{{ $student->email }}</p>
                        </a>
                        @empty
                        <div class="list-group-item">No students found.</div>
                        @endforelse
                    </div>
                    <div class="text-end mt-3">
                        <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary">
                            View All Students <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-book me-1"></i>
                    Available Courses
                    <a href="{{ route('courses.create') }}" class="btn btn-sm btn-success float-end">
                        <i class="fas fa-plus me-1"></i> Add Course
                    </a>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse($stats['recent_courses'] as $course)
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $course->course_code }} - {{ $course->course_name }}</h6>
                                <span class="badge bg-primary rounded-pill">{{ $course->enrollments_count }} students</span>
                            </div>
                            <p class="mb-1 text-muted">{{ $course->description ?? 'No description available' }}</p>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-sm btn-outline-info me-2">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                <a href="{{ route('enrollments.create') }}?course_id={{ $course->id }}" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-user-plus me-1"></i> Enroll Student
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item">No courses available.</div>
                        @endforelse
                    </div>
                    <div class="text-end mt-3">
                        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-primary">
                            View All Courses <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
