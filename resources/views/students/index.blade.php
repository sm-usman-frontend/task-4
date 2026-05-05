@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Students List</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="mb-4">
        <a href="{{ url('/students/create') }}" class="btn btn-primary">Add New Student</a>
    </div>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Statistics</h5>
            <div class="row">
                <div class="col-md-4">
                    <strong>Total Courses:</strong> {{ $totalCourses }}
                </div>
                <div class="col-md-4">
                    <strong>Course with Most Students:</strong> {{ $courseWithMostStudents ? $courseWithMostStudents->name . ' (' . $courseWithMostStudents->students_count . ')' : 'N/A' }}
                </div>
                <div class="col-md-4">
                    <strong>Total Students:</strong> {{ $students->total() }}
                </div>
            </div>
        </div>
    </div>
    
    <form method="GET" action="{{ url('/students') }}">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="course_id">Filter by Course:</label>
                    <select name="course_id" id="course_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="name">Search by Name:</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ request('name') }}" placeholder="Enter student name">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Search by Email:</label>
                    <input type="text" name="email" id="email" class="form-control" value="{{ request('email') }}" placeholder="Enter email">
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ url('/students') }}" class="btn btn-secondary">Reset</a>
    </form>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Course Name</th>
                    <th>Duration</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->course->name ?? '-' }}</td>
                        <td>{{ $student->course->duration ?? '-' }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('students.destroy', $student->id) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
                                </form>
                            </div>
                            @if($student->trashed())
                                <form method="POST" action="{{ route('students.restore', $student->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success mt-1">Restore</button>
                                </form>
                            @endif
                            <div class="mt-2">
                                <form method="POST" action="{{ route('students.enroll', $student->id) }}">
                                    @csrf
                                    <div class="d-flex">
                                        <select name="course_id" class="form-select me-2" style="width: auto;">
                                            <option value="">Select Course</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" {{ $student->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Enroll</button>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $students->links() }}
</div>
@endsection
