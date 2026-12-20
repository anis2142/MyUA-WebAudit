<?php

namespace App\Http\Controllers;

// Person 2 — authentication.
class UserController extends Controller
{
    // TODO: tambah store/update/destroy; auth + admin policy; jangan mass assign role; jaga audit history dan last admin.

    public function index()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('users.index');
    }

    public function create()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('users.create');
    }

    public function show(string $user)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('users.show', ['recordId' => $user]);
    }

    public function edit(string $user)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('users.edit', ['recordId' => $user]);
    }

    public function profile()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('users.profile');
    }
}
