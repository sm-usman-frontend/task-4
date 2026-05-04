

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4 text-center text-primary">Create Course</h2>
                    <form method="POST" action="/courses/store">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Course Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name') }}" placeholder="Enter course name" required>
                            @error('name')
                                <div class="mt-2 text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="duration" class="form-label fw-medium">Duration</label>
                            <input type="text" name="duration" class="form-control form-control-lg" value="{{ old('duration') }}" placeholder="Enter duration (e.g., 2 Years)" required>
                            @error('duration')
                                <div class="mt-2 text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg px-4 py-3">Add Course</button>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <a href="/courses" class="text-decoration-none text-muted">← Back to Courses List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

