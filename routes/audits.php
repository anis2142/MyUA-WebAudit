<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditController;

Route::middleware('auth')->group(function () {
    Route::get('/audits', [AuditController::class, 'index'])
        ->name('audits.index');

    Route::get('/audits/create', [AuditController::class, 'create'])
        ->name('audits.create');

    Route::post('/audits', [AuditController::class, 'store'])
        ->name('audits.store');

    Route::get('/audits/{audit}/edit', [AuditController::class, 'edit'])
        ->whereNumber('audit')
        ->name('audits.edit');

    Route::get('/audits/{audit}', [AuditController::class, 'show'])
        ->whereNumber('audit')
        ->name('audits.show');

    Route::put('/audits/{audit}', [AuditController::class, 'update'])
        ->whereNumber('audit')
        ->name('audits.update');

    Route::delete('/audits/{audit}', [AuditController::class, 'destroy'])
        ->whereNumber('audit')
        ->name('audits.destroy');
});
