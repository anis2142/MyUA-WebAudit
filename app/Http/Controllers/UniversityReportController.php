<?php

namespace App\Http\Controllers;

// Person 5 — university-management.
class UniversityReportController extends Controller
{
    // TODO: implement PDF export; coordinate installation of DomPDF with PM.

    public function download(string $audit)
    {
        // TODO: semak auth/permission, bina data report dan render DomPDF.
        abort(501, 'PDF export is not implemented yet.');
    }
}
