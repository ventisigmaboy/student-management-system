@extends('layout')

@section('title', 'Enrollment Details')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Enrollment Details</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('enrollments.index') }}">Enrollments</a></li>
        <li class="breadcrumb-item active">Details</li>
    </ol>
    
    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-info-circle me-1"></i>
                            Enrollment Information
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('enrollments.edit', $enrollment->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" class="ms-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to delete this enrollment?');">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2 mb-3">Student Information</h5>
                            <div class="mb-3">
                                <p class="mb-1 text-muted">Student Name</p>
                                <p class="h5">{{ $enrollment->student->name }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1 text-muted">Email</p>
                                <p>{{ $enrollment->student->email }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1 text-muted">Phone</p>
                                <p>{{ $enrollment->student->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2 mb-3">Course Information</h5>
                            <div class="mb-3">
                                <p class="mb-1 text-muted">Course Code</p>
                                <p class="h5">
                                    <span class="badge bg-primary">{{ $enrollment->course->course_code }}</span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1 text-muted">Course Name</p>
                                <p>{{ $enrollment->course->course_name }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1 text-muted">Credit Hours</p>
                                <p>{{ $enrollment->course->credit_hours }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3">Enrollment Details</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-1 text-muted">Enrollment Date</p>
                                    <p>
                                        {{ $enrollment->enrollment_date->format('F d, Y') }}
                                        <small class="text-muted">({{ $enrollment->enrollment_date->diffForHumans() }})</small>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1 text-muted">Created At</p>
                                    <p>
                                        {{ $enrollment->created_at->format('F d, Y H:i') }}
                                        <small class="text-muted">({{ $enrollment->created_at->diffForHumans() }})</small>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1 text-muted">Last Updated</p>
                                    <p>
                                        {{ $enrollment->updated_at->format('F d, Y H:i') }}
                                        <small class="text-muted">({{ $enrollment->updated_at->diffForHumans() }})</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-info-circle me-1"></i>
                    Quick Actions
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('students.show', $enrollment->student_id) }}" class="btn btn-outline-primary text-start">
                            <i class="fas fa-user-graduate me-2"></i> View Student Profile
                        </a>
                        <a href="#" class="btn btn-outline-primary text-start">
                            <i class="fas fa-book me-2"></i> View Course Details
                        </a>
                        <a href="#" class="btn btn-outline-primary text-start">
                            <i class="fas fa-file-alt me-2"></i> Generate Enrollment Letter
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history me-1"></i>
                    Recent Activity
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <p class="mb-1 fw-bold">Enrollment Created</p>
                                <p class="text-muted small mb-0">
                                    {{ $enrollment->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        @if($enrollment->created_at != $enrollment->updated_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <p class="mb-1 fw-bold">Last Updated</p>
                                    <p class="text-muted small mb-0">
                                        {{ $enrollment->updated_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 1.5rem;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
        border-left: 2px solid #e9ecef;
        padding-left: 1.5rem;
    }
    .timeline-marker {
        position: absolute;
        width: 1rem;
        height: 1rem;
        border-radius: 100%;
        left: -0.5rem;
        top: 0.25rem;
    }
    .timeline-content {
        padding-left: 0.5rem;
    }
</style>
@endpush

@endsection
