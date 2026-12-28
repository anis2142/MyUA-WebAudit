<?php

namespace App\Services;

use App\Models\Audit;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class AuditPeriod
{
    public function __construct(public int $year, public int $session) {}

    public static function fromRequest(Request $request, bool $public = false): self
    {
        $latest = Audit::query()->when($public, fn ($q) => $q->whereNotNull('published_at'))->max('audit_date');
        $date = $latest ? \Illuminate\Support\Carbon::parse($latest) : now('Asia/Kuala_Lumpur');
        $data = $request->validate(['year' => 'nullable|integer|between:2000,2100', 'session' => 'nullable|integer|in:1,2']);
        return new self((int) ($data['year'] ?? $date->year), (int) ($data['session'] ?? ($date->month <= 6 ? 1 : 2)));
    }

    public function apply(Builder $query): Builder
    {
        $start = sprintf('%04d-%s', $this->year, $this->session === 1 ? '01-01' : '07-01');
        $end = sprintf('%04d-%s', $this->year, $this->session === 1 ? '06-30' : '12-31');
        return $query->whereBetween('audit_date', [$start, $end]);
    }

    public function params(): array { return ['year' => $this->year, 'session' => $this->session]; }
    public function label(): string { return $this->year . ' · Session ' . $this->session . ($this->session === 1 ? ' (Jan–Jun)' : ' (Jul–Dec)'); }
}
