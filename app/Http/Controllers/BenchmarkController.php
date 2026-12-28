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
        $analysis = $benchmark->analysis($rows);
        return view('benchmarking.index', compact('period','analysis','rows','public'));
    }

    public function compare(Request $request, RankingService $ranking)
    {
        $public = !$request->user();
        $period = AuditPeriod::fromRequest($request, $public);
        $data = $request->validate(['universities'=>'sometimes|required|array|min:2|max:4','universities.*'=>'integer|distinct|exists:universities,id']);
        $rankings = $ranking->rankedUniversities($period, $public)->keyBy('university.id');
        $universities = University::orderBy('acronym')->get();
        $available = $universities->filter(fn ($university) => $rankings->has($university->id))->values();
        $unavailable = $universities->reject(fn ($university) => $rankings->has($university->id))->values();
        $requested = collect($data['universities'] ?? []);
        $selected = $requested->map(fn ($id) => $available->firstWhere('id', $id))->filter()->values();
        $selectionMessage = null;
        // Reject stale or manually crafted selections without exposing private audit status.
        if ($selected->count() !== $requested->count()) {
            $selectionMessage = $public
                ? 'Some selected universities do not have a published result for this session. Please choose again.'
                : 'Some selected universities have not completed an audit for this session. Please choose again.';
            $selected = collect();
        }
        $criteria = config('audit.criteria');
        $compared = $selected->map(function ($u) use ($rankings, $criteria) {
            $audit = $rankings->get($u->id)['audit'] ?? null;
            return ['name'=>$u->acronym, 'scores'=>collect(array_keys($criteria))->map(fn ($key) => $audit?->scores->firstWhere('category',$key)?->average_score)->values()];
        })->values();
        return view('comparison.index', compact('period','universities','available','unavailable','selected','rankings','criteria','compared','public','selectionMessage'));
    }
}
