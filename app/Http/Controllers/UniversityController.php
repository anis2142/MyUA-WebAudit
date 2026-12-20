<?php

namespace App\Http\Controllers;

// Person 5 — university-management.
class UniversityController extends Controller
{
    // TODO: tambah store/update/destroy; admin authorization, validation URL/logo dan lindungi universiti yang ada audit.

    public function index()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.index');
    }

    public function create()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.create');
    }

    public function show(string $university)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.show', ['recordId' => $university]);
    }

    public function edit(string $university)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('universities.edit', ['recordId' => $university]);
    }
}
