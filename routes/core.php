<?php

// Person 1 — core-system. Edit fail route ini sahaja.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RankingController;

// Dashboard displays live data and requires a signed-in user.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard.index');

// Ranking page remains a preview until its module is implemented.
Route::get('/rankings', [RankingController::class, 'index'])->name('rankings.index');
