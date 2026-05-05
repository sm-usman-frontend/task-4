@extends('layouts.app')

@section('content')
<div class="container">
    <h2>N+1 Problem Demonstration</h2>
    
    <div class="alert alert-warning">
        <strong>N+1 Problem:</strong> When accessing relationships without eager loading, Laravel executes one query for the main model and then N additional queries for each related model.
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Without Eager Loading (N+1 Problem)</h5>
        </div>
        <div class="card-body">
            <p>This code demonstrates the N+1 problem:</p>
            <pre class="bg-light p-3">
$students = Student::all();
foreach ($students as $student) {
    echo $student->course->name; // This triggers a query for each student
}
            </pre>
            <p class="mt-2"><strong>Total Queries Executed:</strong> <span class="text-danger">{{ $queriesWithoutEager }}</span> queries</p>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">With Eager Loading (Optimized)</h5>
        </div>
        <div class="card-body">
            <p>This code fixes the N+1 problem using eager loading:</p>
            <pre class="bg-light p-3">
$students = Student::with('course')->get();
foreach ($students as $student) {
    echo $student->course->name; // No additional query needed
}
            </pre>
            <p class="mt-2"><strong>Total Queries Executed:</strong> <span class="text-success">{{ $queriesWithEager }}</span> queries</p>
        </div>
    </div>
    
    <h4>Students List (With Eager Loading)</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            @foreach($studentsWithEagerLoading as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->course->name ?? 'No Course' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection