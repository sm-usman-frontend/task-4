
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>{{ $course->name }}</h2>
            <p class="text-muted mb-0">Duration: {{ $course->duration }}</p>
        </div>
        <a href="/courses" class="btn btn-outline-secondary">Back to Courses</a>
    </div>
    
    <div class="alert alert-info mb-3">
        Total Students: {{ $totalStudents }}
    </div>
    
    @if($course->students->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Student Name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($course->students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="alert alert-info text-center py-4">
        No students enrolled in this course yet.
    </div>
    @endif
</div>
@endsection