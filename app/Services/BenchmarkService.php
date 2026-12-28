<?php

namespace App\Services;

use App\Models\University;
use Illuminate\Support\Collection;

class BenchmarkService
{
    public function criteria(Collection $rows): array
    {
        $out = [];
        foreach (config('audit.criteria') as $key => $criterion) {
            $values = $rows->map(fn ($row) => $row['audit']->scores->firstWhere('category', $key)?->average_score)->filter(fn ($v) => $v !== null);
            $out[$key] = $values->isEmpty() ? null : round($values->avg(), 2);
        }
        return $out;
    }

    /**
     * National analysis of the same latest qualifying audit per university.
     * Missing audits are excluded and tied leading universities are retained.
     */
    public function analysis(Collection $rankings): array
    {
        $averages = $this->criteria($rankings);
        $details = [];
        foreach (config('audit.criteria') as $key => $criterion) {
            $values = $rankings->map(fn ($row) => [
                'acronym' => $row['university']->acronym,
                'score' => $row['audit']->scores->firstWhere('category', $key)?->average_score,
            ])->filter(fn ($row) => $row['score'] !== null)->values();
            $best = $values->isEmpty() ? null : (float) $values->max('score');

            $details[$key] = [
                'label' => $criterion['label'],
                'average' => $averages[$key],
                'best' => $best,
                'leaders' => $best === null ? [] : $values->filter(fn ($row) => (float) $row['score'] === $best)->pluck('acronym')->all(),
            ];
        }

        $tiers = collect(['Exemplary', 'Good', 'Satisfactory', 'Needs Improvement'])->map(fn ($tier) => [
            'label' => $tier,
            'count' => $rankings->where('audit.performance_tier', $tier)->count(),
        ])->values();

        return [
            'total' => University::count(),
            'evaluated' => $rankings->count(),
            'average' => $rankings->avg('audit.overall_score'),
            'criteria' => $details,
            'tiers' => $tiers,
        ];
    }
}
