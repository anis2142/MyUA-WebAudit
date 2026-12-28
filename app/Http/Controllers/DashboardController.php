<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Models\University;
use App\Services\RankingService;
use App\Services\AuditPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, RankingService $rankingService): View
    {
        $user = $request->user();
        $public = $user === null;
        $isAdmin = $user?->role === 'admin';

        // Guests may only see published, complete audits in every aggregate.
        $period = AuditPeriod::fromRequest($request, $public);
        $rankings = $rankingService->rankedUniversities($period, $public);
        $totalUniversities = University::count();
        $auditedUniversities = $rankings->count();
        $sessionProgress = collect([1,2])->map(function ($session) use ($period, $rankingService, $totalUniversities, $auditedUniversities, $public) {
            $count = $session === $period->session ? $auditedUniversities : $rankingService->rankedUniversities(new AuditPeriod($period->year,$session), $public)->count();
            return ['session'=>$session,'completed'=>$count,'total'=>$totalUniversities];
        });
        $totalAudits = $period->apply(Audit::query())
            ->when($public, fn ($query) => $query->whereNotNull('published_at'))
            ->count();
        $pendingUniversities = max(0, $totalUniversities - $auditedUniversities);
        $publishedLatestCount = $isAdmin
            ? $rankings->filter(fn ($row) => $row['audit']->published_at !== null)->count()
            : null;
        $awaitingPublicationCount = $isAdmin ? $auditedUniversities - $publishedLatestCount : null;
        $nationalIndex = $rankings->avg('audit.overall_score');
        $coverage = $totalUniversities > 0
            ? round($auditedUniversities / $totalUniversities * 100)
            : 0;

        $clusterColors = [
            'Research' => '#2563eb',
            'Comprehensive' => '#0f766e',
            'Focused' => '#a16207',
        ];

        $clusterTotals = University::query()
            ->selectRaw('cluster, COUNT(*) as total')
            ->groupBy('cluster')
            ->pluck('total', 'cluster');

        $clusters = collect(config('audit.clusters', []))->map(function (string $cluster) use (
            $rankings, $clusterTotals, $clusterColors
        ): array {
            $rows = $rankings->where('university.cluster', $cluster);
            $total = (int) ($clusterTotals[$cluster] ?? 0);
            $audited = $rows->count();

            return [
                'name' => $cluster,
                'color' => $clusterColors[$cluster],
                'total' => $total,
                'audited' => $audited,
                'coverage' => $total > 0 ? round($audited / $total * 100) : 0,
                'average' => $rows->avg('audit.overall_score'),
            ];
        });

        $chartData = $rankings->map(function (array $row) use ($clusterColors): array {
            $university = $row['university'];

            return [
                'label' => $university->acronym,
                'name' => $university->name,
                'cluster' => $university->cluster,
                'score' => (float) $row['audit']->overall_score,
                'color' => $clusterColors[$university->cluster] ?? '#64748b',
            ];
        })->values();

        // Guests have no access to individual audit records or auditor details.
        // Auditors see their own history; administrators can review all records.
        $recentAudits = collect();
        if (!$public) {
            $recentAudits = $period->apply(Audit::query())
                ->with(['university', 'user'])
                ->when(!$isAdmin, fn ($query) => $query->where('user_id', $user->id))
                ->orderByDesc('audit_date')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }

        return view('dashboard.index', compact(
            'public',
            'isAdmin',
            'pendingUniversities',
            'publishedLatestCount',
            'awaitingPublicationCount',
            'period',
            'sessionProgress',
            'totalUniversities',
            'auditedUniversities',
            'totalAudits',
            'nationalIndex',
            'coverage',
            'clusters',
            'chartData',
            'rankings',
            'recentAudits'
        ));
    }
}
