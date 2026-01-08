<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;




Route::apiResource('students', StudentController::class);

use App\Http\Controllers\Api\CourseController;

// GET all courses
Route::get('courses', [CourseController::class, 'index']);

// CREATE course
Route::post('courses', [CourseController::class, 'store']);

// GET single course
Route::get('courses/{id}', [CourseController::class, 'show']);

// UPDATE course (PUT or PATCH)
Route::put('courses/{id}', [CourseController::class, 'update']);
Route::patch('courses/{id}', [CourseController::class, 'update']);

// DELETE course
Route::delete('courses/{id}', [CourseController::class, 'destroy']);

// UPDATE status only
Route::patch('courses/{id}/status', [CourseController::class, 'toggleStatus']);


// COunsellor ROute
use App\Http\Controllers\Api\CounselorController;
// NAme and group
Route::get('counselors', [CounselorController::class, 'index']);
Route::post('counselors', [CounselorController::class, 'store']);
Route::get('counselors/{id}', [CounselorController::class, 'show']);
Route::put('counselors/{id}', [CounselorController::class, 'update']);
Route::patch('counselors/{id}', [CounselorController::class, 'update']);
Route::delete('counselors/{id}', [CounselorController::class, 'destroy']);
Route::patch('counselors/{id}/status', [CounselorController::class, 'toggleStatus']);
