@extends('layout')

@section('title', 'Student Enrollments')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Student Enrollments</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Enrollments</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    All Enrollments
                </div>
                {{-- <div>
                    <a href="{{ route('enrollments.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> New Enrollment
                    </a>
                </div> --}}
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="enrollmentsTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Enrollment Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold">{{ $enrollment->student->name }}</div>
                                    <small class="text-muted">{{ $enrollment->student->email }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $enrollment->course->course_code }}</span>
                                    <div class="small">{{ $enrollment->course->course_name }}</div>
                                </td>
                                <td>
                                    {{ $enrollment->enrollment_date->format('M d, Y') }}
                                    <div class="text-muted small">{{ $enrollment->enrollment_date->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm gap-2" role="group">
                                        <a href="{{ route('enrollments.show', $enrollment->id) }}"
                                           class="btn btn-info"
                                           data-bs-toggle="tooltip"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('enrollments.destroy', $enrollment->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this enrollment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-danger"
                                                    data-bs-toggle="tooltip"
                                                    title="Delete Enrollment">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-0">No enrollments found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($enrollments->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $enrollments->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5', ['prev_text' => 'Previous', 'next_text' => 'Next']) }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

@endsection
