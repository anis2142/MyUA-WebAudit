<?php

namespace App\Services;

use App\Models\University;
use Illuminate\Support\Collection;

class BenchmarkService
{
    public const COLORS = ['Research'=>'#2563eb','Comprehensive'=>'#0f766e','Focused'=>'#a16207'];

    public function __construct(private RankingService $ranking) {}

    public function criteria(Collection $rows): array
    {
        $out = [];
        foreach (config('audit.criteria') as $key => $criterion) {
            $values = $rows->map(fn ($row) => $row['audit']->scores->firstWhere('category', $key)?->average_score)->filter(fn ($v) => $v !== null);
            $out[$key] = $values->isEmpty() ? null : round($values->avg(), 2);
        }
        return $out;
    }

    public function clusters(Collection $rankings): Collection
    {
        $totals = University::query()->selectRaw('cluster, count(*) as total')->groupBy('cluster')->pluck('total','cluster');
        return collect(config('audit.clusters'))->map(function ($name) use ($rankings, $totals) {
            $rows = $rankings->where('university.cluster', $name);
            $total = (int) ($totals[$name] ?? 0);
            return [
                'name'=>$name, 'color'=>self::COLORS[$name], 'total'=>$total, 'audited'=>$rows->count(),
                'coverage'=>$total ? round($rows->count() / $total * 100) : 0,
                'average'=>$rows->avg('audit.overall_score'), 'criteria'=>$this->criteria($rows),
            ];
        });
    }
}
