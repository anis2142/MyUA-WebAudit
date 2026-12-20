<?php

// Person 1 — core-system. Edit fail route ini sahaja.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RankingController;

// Preview routes only. Tambah middleware dan mutation routes bila module siap.
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/rankings', [RankingController::class, 'index'])->name('rankings.index');
