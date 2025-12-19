<?php

use App\Http\Controllers\ApiCourseController;
use App\Http\Controllers\ApiEnrollmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/courses', [ApiCourseController::class, 'index']);
Route::post('/courses', [ApiCourseController::class, 'store']);
Route::get('/courses/{course}', [ApiCourseController::class, 'show']);
Route::put('/courses/{course}', [ApiCourseController::class, 'update']);
Route::delete('/courses/{course}', [ApiCourseController::class, 'destroy']);

Route::post('/enrollments', [ApiEnrollmentController::class, 'store']);
Route::put('/enrollments/{enrollment}/approve', [ApiEnrollmentController::class, 'approve']);
Route::put('/enrollments/{enrollment}/drop', [ApiEnrollmentController::class, 'drop']);
