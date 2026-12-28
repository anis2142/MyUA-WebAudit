<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UniversityReportController;

Route::get('/universities', [UniversityController::class,'index'])->name('universities.index');
Route::get('/universities/{university}', [UniversityController::class,'show'])->whereNumber('university')->name('universities.show');
Route::middleware('auth')->group(function () {
    Route::get('/universities/create', [UniversityController::class,'create'])->name('universities.create');
    Route::post('/universities', [UniversityController::class,'store'])->name('universities.store');
    Route::get('/universities/{university}/edit', [UniversityController::class,'edit'])->whereNumber('university')->name('universities.edit');
    Route::put('/universities/{university}', [UniversityController::class,'update'])->whereNumber('university')->name('universities.update');
    Route::delete('/universities/{university}', [UniversityController::class,'destroy'])->whereNumber('university')->name('universities.destroy');
    Route::get('/reports/audits/{audit}/pdf', [UniversityReportController::class,'download'])->whereNumber('audit')->name('reports.audits.pdf');
});
