<?php

// Person 4 — benchmarking. Edit fail route ini sahaja.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BenchmarkController;
use App\Http\Controllers\BenchmarkReportController;

// Preview routes only. Tambah middleware dan mutation routes bila module siap.
Route::get('/analysis', [BenchmarkController::class, 'index'])->name('benchmarking.index');
// Retain old links while presenting the new Analysis page.
Route::get('/benchmarking', [BenchmarkController::class, 'index'])->name('benchmarking.legacy');
Route::get('/comparison', [BenchmarkController::class, 'compare'])->name('comparison.index');
Route::get('/reports/benchmarking/pdf', [BenchmarkReportController::class, 'download'])->name('reports.benchmarking.pdf');
