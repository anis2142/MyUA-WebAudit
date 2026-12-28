<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('myua:make-admin {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) { $this->error('Register this email first.'); return 1; }
    if (!$this->confirm('Promote ' . $user->email . ' to administrator?')) return 1;
    $user->role = 'admin';
    $user->save();
    $this->info('Administrator role granted.');
    return 0;
})->purpose('Promote a registered account through trusted local terminal access');
