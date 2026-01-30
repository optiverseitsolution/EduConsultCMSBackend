<?php

use App\Http\Controllers\ConsultancyController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\CounselorController;
use App\Http\Controllers\Api\FeeStructureController;
use App\Http\Controllers\Api\AdminProfileController;
use App\Http\Controllers\Api\RoleController;

Route::apiResource('users', UserController::class);
Route::patch('/users/{user}/status', [UserController::class, 'userStatus']);

Route::apiResource('students', StudentController::class);
Route::patch('/students/{student}/status', [StudentController::class, 'studentStatus']);

Route::apiResource('universities', UniversityController::class);
Route::patch('/universities/{university}/status', [UniversityController::class, 'universityStatus']);

Route::apiResource('consultancies', ConsultancyController::class);
Route::patch('/consultancies/{consultancy}/status', [ConsultancyController::class, 'consultancyStatus']);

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

        // DELETE: /api/counselors/{id}
        Route::delete('/{id}', [CounselorController::class, 'destroy'])
            ->name('counselordestroy');

        // PATCH: /api/counselors/{id}/status
        Route::patch('/{id}/status', [CounselorController::class, 'toggleStatus'])
            ->name('counselorstatus');
    });

//FreeStructure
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

Route::prefix('admin')->group(function () {
    Route::get('profile/{id}', [AdminProfileController::class, 'show']);
    Route::put('profile/{id}', [AdminProfileController::class, 'update']);
    Route::put('profile/{id}/change-password', [AdminProfileController::class, 'changePassword']);
});

// Role Route
Route::get('roles', [RoleController::class, 'index']);
Route::post('roles', [RoleController::class, 'store']);
Route::get('roles/{id}', [RoleController::class, 'show']);
Route::put('roles/{id}', [RoleController::class, 'update']);
Route::delete('roles/{id}', [RoleController::class, 'destroy']);

// Optional: manage permissions separately
Route::get('roles/{id}/permissions', [RoleController::class, 'permissions']);
Route::put('roles/{id}/permissions', [RoleController::class, 'assignPermissions']);
