<?php

namespace App\Services;

use App\Models\Audit;
use App\Models\University;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RankingService
{
    /**
     * Return one latest complete audit per university, ordered by national rank.
     *
     * Each row contains: university (University), audit (Audit with scores),
     * national_rank (int), cluster_rank (int). Filter only after ranking.
     * Universities without a complete audit are excluded.
     */
    public function rankedUniversities(?AuditPeriod $period = null, bool $publishedOnly = false): Collection
    {
        $categories = array_keys(config('audit.criteria', []));

        if (count($categories) !== 5) {
            return collect();
        }

        // Select the latest qualifying audit in the database for each university.
        $latestAudit = Audit::query()
            ->select('audits.id')
            ->whereColumn('audits.university_id', 'universities.id')
            ->whereBetween('overall_score', [1, 5])
            ->has('scores', '=', count($categories))
            ->whereHas('scores', function (Builder $query) use ($categories) {
                $query->whereIn('category', $categories)
                    ->whereBetween('score_1', [1, 5])
                    ->whereBetween('score_2', [1, 5])
                    ->whereBetween('score_3', [1, 5]);
            }, '=', count($categories))
            ->orderByDesc('audit_date')
            ->orderByDesc('id')
            ->limit(1);

        if ($period) $period->apply($latestAudit);
        if ($publishedOnly) $latestAudit->whereNotNull('published_at');

        $auditIds = University::query()
            ->select('universities.id')
            ->addSelect(['latest_audit_id' => $latestAudit])
            ->get()
            ->pluck('latest_audit_id')
            ->filter()
            ->values();

        $audits = Audit::query()
            ->with(['university', 'scores'])
            ->whereIn('id', $auditIds)
            ->get()
            ->sort(function (Audit $left, Audit $right): int {
                $byScore = (float) $right->overall_score <=> (float) $left->overall_score;

                if ($byScore !== 0) {
                    return $byScore;
                }

                $byAcronym = strcasecmp($left->university->acronym, $right->university->acronym);

                return $byAcronym !== 0 ? $byAcronym : $left->university_id <=> $right->university_id;
            })
            ->values();

        $clusterRanks = [];

        return $audits->map(function (Audit $audit, int $index) use (&$clusterRanks): array {
            $cluster = $audit->university->cluster;
            $clusterRanks[$cluster] = ($clusterRanks[$cluster] ?? 0) + 1;

            return [
                'university' => $audit->university,
                'audit' => $audit,
                'national_rank' => $index + 1,
                'cluster_rank' => $clusterRanks[$cluster],
            ];
        });
    }
}
