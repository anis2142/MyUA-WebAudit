<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Display login page
    public function showLogin(Request $request)
    {
        $canSetUpAdmin = \App\Services\LocalAdminSetup::available($request);
        return view('auth.login', compact('canSetUpAdmin'));
    }

    // Display registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register new user
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];

        // Public registration always creates an auditor
        $user->role = 'auditor';

        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard.index');
    }

    // Login user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'role' => ['required', Rule::in(['auditor', 'admin'])],
        ]);

        // The selected role is an additional credential, not a permission grant.
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Invalid email, password or account role.'
                ])
                ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index'));
    }

    // Logout user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard.index');
    }
}