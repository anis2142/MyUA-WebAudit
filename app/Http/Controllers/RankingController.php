<?php

namespace App\Http\Controllers;

// Person 1 — core-system.
class RankingController extends Controller
{
    // TODO: gunakan RankingService dan filter selepas global/cluster rank dikira.

    public function index()
    {
        // TODO: tambah data/validation/authorization sebenar sebelum release.
        return view('rankings.index');
    }
}
