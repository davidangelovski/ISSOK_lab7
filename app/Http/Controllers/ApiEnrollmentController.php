<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnrollmentRequest;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class ApiEnrollmentController extends Controller
{
    public function store(EnrollmentRequest $request)
    {
        $data = $request->validated();
        $data['status'] = 'pending';

        return Enrollment::create($data);
    }

    public function approve(Enrollment $enrollment, EnrollmentRequest $action)
    {
        return $action->execute($enrollment);
    }

    public function drop(Enrollment $enrollment)
    {
        abort_if($enrollment->status !== 'approved', 400, 'Enrollment not approved.');

        $enrollment->update(['status' => 'dropped']);

        return $enrollment;
    }}
