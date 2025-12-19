@extends('layouts.app')

@section('content')

    <form method="GET" action="{{ route('courses.index') }}" class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search title" value="{{ request('search') }}">
    </form>

    <a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">Add New Course</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Title</th>
            <th>Level</th>
            <th>Start Date</th>
            <th>Seats</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>{{ $course->level }}</td>
                <td>{{ $course->start_date }}</td>
                <td>{{ $course->seats }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">Show</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

@endsection
