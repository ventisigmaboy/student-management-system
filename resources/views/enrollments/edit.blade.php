@extends('layout')

@section('title', 'Edit Enrollment')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Enrollment</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('enrollments.index') }}">Enrollments</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Update Enrollment
        </div>
        <div class="card-body">
            <form action="{{ route('enrollments.update', $enrollment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="student_id" class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                                <option value="">-- Select Student --</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id', $enrollment->student_id) == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                            <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                <option value="">-- Select Course --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id', $enrollment->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->course_code }} - {{ $course->course_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="enrollment_date" class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date"
                                   name="enrollment_date"
                                   id="enrollment_date"
                                   class="form-control @error('enrollment_date') is-invalid @enderror"
                                   value="{{ old('enrollment_date', $enrollment->enrollment_date->format('Y-m-d')) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('enrollment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('enrollments.show', $enrollment->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Enrollment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header text-white bg-danger">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Danger Zone
        </div>
        <div class="card-body">
            <p class="card-text">
                <strong>Warning:</strong> Deleting this enrollment will permanently remove it from the system.
                This action cannot be undone.
            </p>
            <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this enrollment? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i> Delete Enrollment
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize any needed scripts here
    document.addEventListener('DOMContentLoaded', function() {
        // You can add any client-side validation or custom behavior here
    });
</script>
@endpush

@endsection
