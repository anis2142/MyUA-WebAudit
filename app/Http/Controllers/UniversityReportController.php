<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Services\AuditPeriod;
use App\Services\RankingService;
use App\Services\PdfReport;
use Illuminate\Http\Request;

class UniversityReportController extends Controller
{
    public function download(Request $request, Audit $audit, RankingService $ranking, PdfReport $pdf)
    {
        abort_unless($request->user()->role==='admin' || (int)$audit->user_id===(int)$request->user()->id,403);
        $audit->load(['university','user','scores']);
        $period = new AuditPeriod($audit->audit_date->year, $audit->audit_date->month <= 6 ? 1 : 2);
        $criteria = config('audit.criteria');
        $clusterAverage = $ranking->rankedUniversities($period)->where('university.cluster',$audit->university->cluster)->avg('audit.overall_score');
        return $pdf->download('reports.university',compact('audit','period','criteria','clusterAverage'),'MyUA-Audit-'.$audit->id.'.pdf');
    }
}
