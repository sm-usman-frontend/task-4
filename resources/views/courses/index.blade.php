
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Courses List</h2>
        <a href="/courses/create" class="btn btn-primary">Add Course</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Course Name</th>
                    <th>Duration</th>
                    <th>Total Students</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td><a href="/courses/{{ $course->id }}" class="text-decoration-none">{{ $course->name }}</a></td>
                        <td>{{ $course->duration }}</td>
                        <td>{{ $course->students_count }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                <form method="POST" action="{{ route('courses.destroy', $course->id) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this course?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection