<?php

use App\Http\Controllers\Api\CompanyApiController;
use App\Http\Controllers\Api\JobApplicationApiController;
use App\Http\Controllers\Api\PublicApiController;
use Illuminate\Support\Facades\Route;

Route::get('/landing-metrics', [PublicApiController::class, 'landingMetrics']);
Route::get('/status-options', [PublicApiController::class, 'statusOptions']);
Route::get('/companies', [CompanyApiController::class, 'index']);
Route::get('/companies/{company}', [CompanyApiController::class, 'show']);
Route::get('/applications', [JobApplicationApiController::class, 'index']);
Route::get('/applications/{application}', [JobApplicationApiController::class, 'show']);

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/dashboard/stats', [PublicApiController::class, 'dashboardStats']);
});
