@extends('layouts.app')

@section('content')
    <h2>{{ $course->title }}</h2>
    <p>{{ $course->summary }}</p>
    <p><strong>Level:</strong> {{ $course->level }}</p>
    <p><strong>Start Date:</strong> {{ $course->start_date }}</p>
    <p><strong>Seats:</strong> {{ $course->seats }}</p>

    <hr>
    <h3>Enrollments</h3>

    <a href="{{ route('enrollments.create', $course) }}" class="btn btn-primary mb-3">Add Enrollment</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Student</th>
            <th>Seats Requested</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($course->enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->student_name }}</td>
                <td>{{ $enrollment->seats_requested }}</td>
                <td>{{ $enrollment->status }}</td>
                <td>
                    @if($enrollment->status === 'pending')
                        <form method="POST" action="{{ route('enrollments.approve', $enrollment) }}" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-sm btn-success">Approve</button>
                        </form>
                    @endif

                    @if($enrollment->status === 'approved')
                        <form method="POST" action="{{ route('enrollments.drop', $enrollment) }}" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-sm btn-warning">Drop</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
