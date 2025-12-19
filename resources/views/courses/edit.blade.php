@extends('layouts.app')

@section('content')
    <h2>Edit Course</h2>

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $course->title }}" required>
        </div>
        <div class="mb-3">
            <label>Summary</label>
            <textarea name="summary" class="form-control" required>{{ $course->summary }}</textarea>
        </div>
        <div class="mb-3">
            <label>Level</label>
            <select name="level" class="form-control" required>
                <option value="beginner" {{ $course->level == 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ $course->level == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ $course->level == 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ $course->start_date }}" required>
        </div>
        <div class="mb-3">
            <label>Seats</label>
            <input type="number" name="seats" class="form-control" value="{{ $course->seats }}" min="1" required>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
