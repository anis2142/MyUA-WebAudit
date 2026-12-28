<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RankingController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard.index');
Route::get('/rankings', [RankingController::class, 'index'])->middleware('auth')->name('rankings.index');
Route::get('/results', [RankingController::class, 'index'])->name('results.index');
