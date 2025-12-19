<?php

namespace App\Http\Controllers;

use App\Actions\ApproveEnrollmentAction;
use App\Http\Requests\EnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function create(Course $course)
    {
        return view('enrollments.create', compact('course'));
    }

    public function store(EnrollmentRequest $request)
    {
        $data = $request->validated();
        $data['status'] = 'pending';
        Enrollment::create($data);

        return redirect()->route('courses.show', $request->course_id)
            ->with('success', 'Enrollment created successfully.');
    }

    public function approve(Enrollment $enrollment, ApproveEnrollmentAction $action)
    {
        $action->execute($enrollment);

        return redirect()->route('courses.show', $enrollment->course_id)
            ->with('success', 'Enrollment approved.');
    }

    public function drop(Enrollment $enrollment)
    {
        abort_if($enrollment->status !== 'approved', 400, 'Only approved enrollments can be dropped.');

        $enrollment->update(['status' => 'dropped']);

        return redirect()->route('courses.show', $enrollment->course_id)
            ->with('success', 'Enrollment dropped.');
    }
}
