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

use App\Http\Controllers\Api\CourseController;

Route::prefix('courses')
    ->name('courses.')
    ->group(function () {

        // GET all courses
        Route::get('/', [CourseController::class, 'index'])
            ->name('courseindex');

        // CREATE course
        Route::post('/', [CourseController::class, 'store'])
            ->name('coursestore');

        // GET single course
        Route::get('/{id}', [CourseController::class, 'show'])
            ->name('courseshow');

        // UPDATE course (PUT or PATCH)
        Route::put('/{id}', [CourseController::class, 'update'])
            ->name('courseupdate');
        Route::patch('/{id}', [CourseController::class, 'update']);

        // DELETE course
        Route::delete('/{id}', [CourseController::class, 'destroy'])
            ->name('coursedestroy');

        // UPDATE status only
        Route::patch('/{id}/status', [CourseController::class, 'toggleStatus'])
            ->name('coursetoggleStatus');
    });

///Counselor Route

use App\Http\Controllers\Api\CounselorController;

Route::prefix('counselors')
    ->group(function () {

        // GET: /api/counselors
        Route::get('/', [CounselorController::class, 'index'])
            ->name('counselorindex');

        // POST: /api/counselors
        Route::post('/', [CounselorController::class, 'store'])
            ->name('counselorstore');

        // GET: /api/counselors/{id}
        Route::get('/{id}', [CounselorController::class, 'show'])
            ->name('counselorshow');

        // PUT/PATCH: /api/counselors/{id}
        Route::match(['put', 'patch'], '/{id}', [CounselorController::class, 'update'])
            ->name('counselorupdate');
//        Route::put('/{id}', [CounselorController::class, 'update'])
//            ->name('counselorupdate');

        // DELETE: /api/counselors/{id}
        Route::delete('/{id}', [CounselorController::class, 'destroy'])
            ->name('counselordestroy');

        // PATCH: /api/counselors/{id}/status
        Route::patch('/{id}/status', [CounselorController::class, 'toggleStatus'])
            ->name('counselorstatus');
    });

//FreeStructure
use App\Http\Controllers\Api\FeeStructureController;

Route::prefix('fee-structures')
    ->group(function () {

        // GET: /api/fee-structures
        Route::get('/', [FeeStructureController::class, 'index'])
            ->name('feestructureindex');

        // POST: /api/fee-structures
        Route::post('/', [FeeStructureController::class, 'store'])
            ->name('feestructurestore');

        // GET: /api/fee-structures/{id}
        Route::get('/{id}', [FeeStructureController::class, 'show'])
            ->name('feestructureshow');

        // PUT/PATCH: /api/fee-structures/{id}
        Route::match(['put', 'patch'], '/{id}', [FeeStructureController::class, 'update'])
            ->name('feestructureupdate');

        // DELETE: /api/fee-structures/{id}
        Route::delete('/{id}', [FeeStructureController::class, 'destroy'])
            ->name('feestructuredestroy');
    });
