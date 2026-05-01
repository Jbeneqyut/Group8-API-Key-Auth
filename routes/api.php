<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ApiKeyController;

// Public routes
Route::post('/api-keys', [ApiKeyController::class, 'store']);
Route::get('/api-keys', [ApiKeyController::class, 'index']);

// Protected routes
Route::group(['middleware' => ['api.key']], function () {

    // Students
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/{id}', [StudentController::class, 'show']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::put('/students/{id}', [StudentController::class, 'update']);
    Route::delete('/students/{id}', [StudentController::class, 'destroy']);

    // Subjects
    Route::get('/subjects', [SubjectController::class, 'index']);
    Route::get('/subjects/{id}', [SubjectController::class, 'show']);
    Route::post('/subjects', [SubjectController::class, 'store']);
    Route::put('/subjects/{id}', [SubjectController::class, 'update']);
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy']);

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index']);
    Route::get('/attendance/{id}', [AttendanceController::class, 'show']);
    Route::post('/attendance', [AttendanceController::class, 'store']);
    Route::put('/attendance/{id}', [AttendanceController::class, 'update']);
    Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy']);

    // Analytics
    Route::get('/analytics/per-subject', [AttendanceController::class, 'attendancePerSubject']);
    Route::get('/analytics/per-student', [AttendanceController::class, 'attendanceRatePerStudent']);
    Route::get('/analytics/most-absent', [AttendanceController::class, 'mostAbsent']);

    // API Key management
    Route::delete('/api-keys/{id}', [ApiKeyController::class, 'destroy']);
    Route::patch('/api-keys/{id}/toggle', [ApiKeyController::class, 'toggleStatus']);
});