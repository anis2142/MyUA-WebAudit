<?php

namespace App\Http\Controllers;

// Person 1 — core-system.
class DashboardController extends Controller
{
    // TODO: baca data sebenar daripada model; jangan hardcode markah.

    public function index()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('dashboard.index');
    }
}
