<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditController;

Route::middleware('auth')->group(function () {
    Route::get('/audits/https/{university}', [AuditController::class, 'checkHttps'])->whereNumber('university')->middleware('throttle:8,1')->name('audits.https');
    Route::post('/audits/{audit}/publication', [AuditController::class, 'publication'])->whereNumber('audit')->name('audits.publication');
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
