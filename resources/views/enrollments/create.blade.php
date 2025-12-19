@extends('layouts.app')

@section('content')
    <h2>Add Enrollment for {{ $course->title }}</h2>

    <form method="POST" action="{{ route('enrollments.store') }}">
        @csrf
        <input type="hidden" name="course_id" value="{{ $course->id }}">

        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="student_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Seats Requested</label>
            <input type="number" name="seats_requested" class="form-control" min="1" required>
        </div>
        <button class="btn btn-primary">Add Enrollment</button>
    </form>
    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
