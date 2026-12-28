<?php

namespace App\Http\Controllers;

use App\Services\AuditPeriod;
use App\Services\RankingService;
use App\Models\University;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    public function index(Request $request, RankingService $ranking)
    {
        $public = $request->routeIs('results.index');
        $period = AuditPeriod::fromRequest($request, $public);
        $filters = $request->validate(['search'=>'nullable|string|max:100','tier'=>'nullable|in:Exemplary,Good,Satisfactory,Needs Improvement']);
        $all = $ranking->rankedUniversities($period, $public);
        $needle = mb_strtolower(trim($filters['search'] ?? ''));
        $rows = $all->filter(fn ($row) =>
            (!$needle || str_contains(mb_strtolower($row['university']->name . ' ' . $row['university']->acronym), $needle))
            && (empty($filters['tier']) || $row['audit']->performance_tier === $filters['tier']))->values();
        $totalUniversities = University::count();
        $chartRows = $rows->map(fn ($r) => ['label'=>$r['university']->acronym, 'score'=>(float)$r['audit']->overall_score, 'color'=>'#2563eb'])->values();
        return view('rankings.index', compact('public', 'period', 'rows', 'all', 'totalUniversities', 'chartRows'));
    }
}
