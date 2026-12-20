<?php

namespace App\Http\Controllers;

// Person 4 — benchmarking.
class BenchmarkReportController extends Controller
{
    // TODO: implement PDF export; coordinate installation of DomPDF with PM.

    public function download()
    {
        // TODO: semak auth/permission, bina data report dan render DomPDF.
        abort(501, 'PDF export is not implemented yet.');
    }
}
