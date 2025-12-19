<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class ApiCourseController extends Controller
{
    public function index(Request $request)
    {
        return Course::query()
            ->with('enrollments')
            ->when($request->has('search'),
                fn($query) => $query->where('title', 'like', '%' . $request->get('search') . '%')
            )
            ->get();
    }

    public function show(Course $course)
    {
        return $course->load('enrollments');
    }

    public function store(CourseRequest $request)
    {
        return Course::create($request->validated());
    }

    public function update(CourseRequest $request, Course $course)
    {
        $course->update($request->validated());
        return $course;
    }

    public function destroy(Course $course)
    {
        abort_if(
            $course->enrollments()->where('status', 'approved')->exists(),
            400,
            'Course has approved enrollments.'
        );

        $course->delete();

        return response()->noContent();
    }
}
