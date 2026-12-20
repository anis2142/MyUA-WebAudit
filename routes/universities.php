<?php

// Person 5 — university-management. Edit fail route ini sahaja.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UniversityReportController;

// Preview routes only. Tambah middleware dan mutation routes bila module siap.
Route::get('/universities', [UniversityController::class, 'index'])->name('universities.index');
Route::get('/universities/create', [UniversityController::class, 'create'])->name('universities.create');
Route::get('/universities/{university}', [UniversityController::class, 'show'])->whereNumber('university')->name('universities.show');
Route::get('/universities/{university}/edit', [UniversityController::class, 'edit'])->whereNumber('university')->name('universities.edit');
Route::get('/reports/audits/{audit}/pdf', [UniversityReportController::class, 'download'])->whereNumber('audit')->name('reports.audits.pdf');
