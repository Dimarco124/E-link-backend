<?php

use App\Models\Application;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Secure CV viewer (PDF) for Filament admin users.
Route::get('/e-link-admin/cv/{application}', function (Application $application) {
    $cvPath = $application->cv_path;
    if (!$cvPath) {
        abort(404);
    }

    $disk = Storage::disk('local');
    if (!$disk->exists($cvPath)) {
        abort(404);
    }

    $absolutePath = $disk->path($cvPath);
    return response()->file($absolutePath, [
        'Content-Type' => 'application/pdf',
    ]);
})->middleware('auth')->name('admin.application.cv');
