<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\MedicalRequestController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DynamicFieldController;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('students/bulk-archive', [StudentController::class, 'bulkArchive']);
Route::post('students/{id}/archive', [StudentController::class, 'archive']);
Route::post('students/{id}/restore', [StudentController::class, 'restore']);
Route::apiResource('students', StudentController::class);

Route::apiResource('faculty', FacultyController::class);
Route::apiResource('medical-requests', MedicalRequestController::class);
Route::apiResource('user-groups', UserGroupController::class);
Route::apiResource('users', UserController::class);
Route::post('dynamic-fields/reorder', [DynamicFieldController::class, 'reorder']);
Route::apiResource('dynamic-fields', DynamicFieldController::class);
