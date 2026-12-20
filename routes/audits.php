<?php

// Person 3 — audit-management. Edit fail route ini sahaja.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditController;

// Preview routes only. Tambah middleware dan mutation routes bila module siap.
Route::get('/audits', [AuditController::class, 'index'])->name('audits.index');
Route::get('/audits/create', [AuditController::class, 'create'])->name('audits.create');
Route::get('/audits/{audit}', [AuditController::class, 'show'])->whereNumber('audit')->name('audits.show');
Route::get('/audits/{audit}/edit', [AuditController::class, 'edit'])->whereNumber('audit')->name('audits.edit');
