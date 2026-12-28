<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Services\AuditPeriod;
use App\Services\RankingService;
use App\Services\BenchmarkService;
use Illuminate\Http\Request;

class BenchmarkController extends Controller
{
    public function index(Request $request, RankingService $ranking, BenchmarkService $benchmark)
    {
        $public = !$request->user();
        $period = AuditPeriod::fromRequest($request, $public);
        $rows = $ranking->rankedUniversities($period, $public);
        $clusters = $benchmark->clusters($rows);
        $criteria = config('audit.criteria');
        $criteriaKeys = array_keys($criteria);
        return view('benchmarking.index', compact('period','clusters','criteria','criteriaKeys','rows'));
    }

    public function compare(Request $request, RankingService $ranking, BenchmarkService $benchmark)
    {
        $period = AuditPeriod::fromRequest($request, !$request->user());
        $data = $request->validate(['universities'=>'sometimes|required|array|min:2|max:4','universities.*'=>'integer|distinct|exists:universities,id']);
        $rankings = $ranking->rankedUniversities($period, !$request->user())->keyBy('university.id');
        $universities = University::orderBy('acronym')->get();
        $selected = collect($data['universities'] ?? [])->map(fn ($id) => $universities->firstWhere('id', $id))->filter();
        $criteria = config('audit.criteria');
        $clusters = $benchmark->clusters($rankings);
        $compared = $selected->map(function ($u) use ($rankings, $criteria) {
            $audit = $rankings->get($u->id)['audit'] ?? null;
            return ['name'=>$u->acronym, 'scores'=>collect(array_keys($criteria))->map(fn ($key) => $audit?->scores->firstWhere('category',$key)?->average_score)->values()];
        })->values();
        return view('comparison.index', compact('period','universities','selected','rankings','criteria','clusters','compared'));
    }
}
