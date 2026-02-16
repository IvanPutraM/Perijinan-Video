<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Customer\VideoController as CustomerVideoController;
use App\Http\Controllers\Admin\AccessController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::resource('videos', VideoController::class);

        Route::get('/access-requests', [AccessController::class, 'index'])
            ->name('access.index');
        Route::post('/access-requests/{id}/approve',
            [AccessController::class, 'approve'])
            ->name('access.approve');
    });

Route::middleware(['auth','role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/videos', [CustomerVideoController::class, 'index'])
            ->name('videos.index');

        Route::post('/videos/{video}/request', [CustomerVideoController::class, 'requestAccess'])
            ->name('videos.request');

        Route::get('/videos/{video}/watch',
            [CustomerVideoController::class, 'watch'])
            ->name('videos.watch');
    });


require __DIR__.'/auth.php';
