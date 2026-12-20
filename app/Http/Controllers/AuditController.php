<?php

namespace App\Http\Controllers;

// Person 3 — audit-management.
class AuditController extends Controller
{
    // TODO: tambah store/update/destroy; validation semua skor, ownership/admin, DB transaction dan ScoringService.

    public function index()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('audits.index');
    }

    public function create()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('audits.create');
    }

    public function show(string $audit)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('audits.show', ['recordId' => $audit]);
    }

    public function edit(string $audit)
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('audits.edit', ['recordId' => $audit]);
    }
}
