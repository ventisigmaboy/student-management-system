@extends('layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Student Management</h2>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New Student
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Students List</h5>
                    <div class="btn-group">
                        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-light me-2">
                            <i class="bi bi-book"></i> Courses
                        </a>
                        <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-light">
                            <i class="bi bi-clipboard-check"></i> Enrollments
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if ($students->isEmpty())
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i> No students found.
                        <a href="{{ route('students.create') }}">Add a new student</a> to get started.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Primary Course</th>
                                    <th>Enrolled</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <td>{{ $student->id }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->email }}</td>
                                        <td>{{ $student->phone ?? 'N/A' }}</td>
                                        <td>
                                            @if ($student->course)
                                                <span class="badge bg-primary">
                                                    {{ $student->course->course_code }} -
                                                    {{ $student->course->course_name }}
                                                </span>
                                            @else
                                                <span class="text-muted">Not assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $student->courses_count ?? 0 }}
                                                courses</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group gap-2" role="group">
                                                <a href="{{ route('students.show', $student->id) }}"
                                                    class="btn btn-sm btn-info" data-bs-toggle="tooltip"
                                                    title="View Details">
                                                    <i class="bi bi-eye"></i>View
                                                </a>
                                                <a href="{{ route('students.edit', $student->id) }}"
                                                    class="btn btn-sm btn-warning" data-bs-toggle="tooltip"
                                                    title="Edit Student">
                                                    <i class="bi bi-pencil"></i>Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger delete-student"
                                                    data-id="{{ $student->id }}"
                                                    data-action="{{ route('students.destroy', $student->id) }}"
                                                    data-bs-toggle="tooltip" title="Delete Student">
                                                    <i class="bi bi-trash"></i>Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($students->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $students->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5', ['prev_text' => 'Previous', 'next_text' => 'Next']) }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle"></i> Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this student? This action cannot be undone.</p>
                    <ul class="text-muted small mb-0">
                        <li>All associated enrollments will be removed</li>
                        <li>This action is permanent</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Cancel
                    </button>
                    <form id="deleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Student
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize tooltips
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });

                // Handle delete button click
                const deleteButtons = document.querySelectorAll('.delete-student');
                const deleteForm = document.getElementById('deleteForm');

                deleteButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const action = this.getAttribute('data-action');
                        deleteForm.action = action;
                    });
                });
            });
        </script>
    @endpush
@endsection
