<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LocalAdminSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSetupController extends Controller
{
    private function authorizeSetup(Request $request): void
    {
        abort_unless(
            $request->user()?->role === 'auditor' && LocalAdminSetup::available($request),
            403,
            'Initial administrator setup is only available on this local installation before an admin exists.'
        );
    }

    public function show(Request $request)
    {
        $this->authorizeSetup($request);

        return view('auth.admin-setup', ['user' => $request->user()]);
    }

    public function store(Request $request)
    {
        $this->authorizeSetup($request);

        $request->validate([
            'password' => ['required', 'string', 'current_password:web'],
        ]);

        $userId = $request->user()->id;

        DB::transaction(function () use ($userId) {
            // Serialize the first-admin decision in MySQL, including simultaneous
            // setup attempts from two browser sessions.
            $users = User::query()->orderBy('id')->lockForUpdate()->get(['id', 'role']);
            abort_if($users->contains('role', 'admin'), 403, 'An administrator already exists.');
            $user = $users->firstWhere('id', $userId);
            abort_unless($user && $user->role === 'auditor', 403);
            $user->role = 'admin';
            $user->save();
        });

        $request->session()->regenerate();

        return redirect()->route('profile')->with('success', 'Administrator setup complete. Your account is now Admin.');
    }
}
