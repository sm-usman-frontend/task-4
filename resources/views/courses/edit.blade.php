@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Course</h2>
    <form method="POST" action="{{ route('courses.update', $course->id) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="duration">Duration</label>
            <input type="text" name="duration" class="form-control" value="{{ old('duration', $course->duration) }}" required>
            @error('duration')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary mt-2">Update Course</button>
        <a href="{{ url('/courses') }}" class="btn btn-secondary mt-2">Cancel</a>
    </form>
</div>
@endsection