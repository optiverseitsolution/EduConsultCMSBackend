<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\UniversityController;
use Illuminate\Support\Facades\Route;




Route::apiResource('students', StudentController::class);
Route::apiResource('universities', UniversityController::class);

