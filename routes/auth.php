<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminSetupController;
use App\Http\Controllers\UserController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // First administrator setup on a direct local development installation.
    Route::get('/admin-setup', [AdminSetupController::class, 'show'])->name('admin.setup');
    Route::post('/admin-setup', [AdminSetupController::class, 'store'])->middleware('throttle:5,1')->name('admin.setup.store');

    // User profile
    Route::get('/profile', [UserController::class, 'profile'])
        ->name('profile');

    Route::put('/profile', [UserController::class, 'updateProfile'])
        ->name('profile.update');

    Route::put('/profile/password', [UserController::class, 'updatePassword'])
        ->name('profile.password');

    // User management
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{user}', [UserController::class, 'show'])
        ->whereNumber('user')
        ->name('users.show');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->whereNumber('user')
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->whereNumber('user')
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->whereNumber('user')
        ->name('users.destroy');
});
