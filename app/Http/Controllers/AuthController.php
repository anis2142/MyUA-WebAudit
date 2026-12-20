<?php

namespace App\Http\Controllers;

// Person 2 — authentication.
class AuthController extends Controller
{
    // TODO: tambah POST login/register dan POST logout; gunakan Hash/Auth, validation, session regeneration dan CSRF.

    public function showLogin()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('auth.login');
    }

    public function showRegister()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('auth.register');
    }
}
