<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\ReadingAreaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::prefix('{role}')
    ->whereIn('role', ['admin', 'petugas'])
    ->middleware(['auth', 'role.prefix'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');

        Route::middleware('role:admin,petugas')->group(function () {
            Route::resource('books', BookController::class);
            Route::get('/members/{member}/print-card', [MemberController::class, 'printCard'])->name('members.print-card');
            Route::resource('members', MemberController::class);
            Route::resource('publishers', PublisherController::class);
            Route::resource('reading-areas', ReadingAreaController::class);
            Route::resource('facilities', FacilityController::class);
        });
    });


Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

require __DIR__ . '/auth.php';

// Endpoint API untuk praktikum deployment
Route::get('/api/books', function () {
    return \App\Models\Book::all();
});