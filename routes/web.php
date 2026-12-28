<?php

use Illuminate\Support\Facades\Route;

// Person 1 (PM): keep this shared entry point stable.
Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard.index' : 'results.index'))->name('home');

require __DIR__ . '/core.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/audits.php';
require __DIR__ . '/benchmarking.php';
require __DIR__ . '/universities.php';
