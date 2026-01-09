<?php

use App\Http\Controllers\ConsultancyController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




Route::apiResource('users', UserController::class);
Route::patch('/users/{user}/status', [UserController::class, 'userStatus']);

Route::apiResource('students', StudentController::class);
Route::patch('/students/{student}/status', [StudentController::class, 'studentStatus']);

Route::apiResource('universities', UniversityController::class);
Route::patch('/universities/{university}/status', [UniversityController::class, 'universityStatus']);

Route::apiResource('consultancies', ConsultancyController::class);
Route::patch('/consultancies/{consultancy}/status', [ConsultancyController::class, 'consultancyStatus']);

