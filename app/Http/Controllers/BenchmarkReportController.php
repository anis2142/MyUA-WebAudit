<?php

namespace App\Http\Controllers;

use App\Services\AuditPeriod;
use App\Services\RankingService;
use App\Services\BenchmarkService;
use App\Services\PdfReport;
use Illuminate\Http\Request;

class BenchmarkReportController extends Controller
{
    public function download(Request $request, RankingService $ranking, BenchmarkService $benchmark, PdfReport $pdf)
    {
        $public = !$request->user() || $request->boolean('public');
        $period = AuditPeriod::fromRequest($request,$public);
        $rows = $ranking->rankedUniversities($period,$public);
        $clusters = $benchmark->clusters($rows);
        $criteria = config('audit.criteria');
        return $pdf->download('reports.benchmarking',compact('rows','clusters','period','criteria','public'),'MyUA-Benchmark-'.$period->year.'-S'.$period->session.'.pdf',true);
    }
}
