<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\HeroController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\TrainingController;
use App\Http\Controllers\Api\StatController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\CareerController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\HomepageController;

Route::get('/hero', [\App\Http\Controllers\Api\HeroController::class, 'index']);
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{id}', [BlogController::class, 'show']);
Route::get('/team', [TeamController::class, 'index']);
Route::get('/training', [TrainingController::class, 'index']);
Route::get('/stats', [StatController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:30,1');

// Jobs & Careers
Route::get('/jobs', [CareerController::class, 'index']);
Route::get('/jobs/{id}', [CareerController::class, 'show']);
Route::post('/apply', [CareerController::class, 'apply'])->middleware('throttle:10,1');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:30,1');

// Optimization: Single route for homepage
Route::get('/homepage', [HomepageController::class, 'index']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
