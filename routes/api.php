<?php

use App\Http\Controllers\Api\Admin\AdmissionController;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\CourseController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\NoticeController;
use App\Http\Controllers\Api\Admin\RegionalCenterController;
use App\Http\Controllers\Api\Admin\ResultController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API (used by the Vue frontend)
|--------------------------------------------------------------------------
*/
Route::get('/settings', [PublicController::class, 'settings']);
Route::get('/courses', [PublicController::class, 'courses']);
Route::get('/courses/{slug}', [PublicController::class, 'course']);
Route::get('/notices', [PublicController::class, 'notices']);
Route::get('/notices/{slug}', [PublicController::class, 'notice']);
Route::get('/regional-centers', [PublicController::class, 'regionalCenters']);
Route::get('/results/search', [PublicController::class, 'searchResult']);
Route::post('/admission', [PublicController::class, 'storeAdmission']);

/*
|--------------------------------------------------------------------------
| Admin API (Sanctum token login)
|--------------------------------------------------------------------------
*/
Route::post('/admin/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/settings', [SettingController::class, 'index']);
    Route::post('/settings', [SettingController::class, 'update']);

    Route::apiResource('courses', CourseController::class)->except(['show']);
    Route::apiResource('notices', NoticeController::class)->except(['show']);
    Route::apiResource('regional-centers', RegionalCenterController::class)->except(['show']);

    Route::get('/results/template', [ResultController::class, 'template']);
    Route::post('/results/import', [ResultController::class, 'import']);
    Route::apiResource('results', ResultController::class)->except(['show']);

    Route::get('/admissions', [AdmissionController::class, 'index']);
    Route::put('/admissions/{admission}', [AdmissionController::class, 'update']);
    Route::delete('/admissions/{admission}', [AdmissionController::class, 'destroy']);
});
