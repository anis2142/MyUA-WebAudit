<?php

namespace App\Http\Controllers;

// Person 4 — benchmarking.
class BenchmarkController extends Controller
{
    // TODO: gunakan RankingService/BenchmarkService; satu audit terkini bagi setiap universiti.

    public function index()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('benchmarking.index');
    }

    public function compare()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('comparison.index');
    }
}
