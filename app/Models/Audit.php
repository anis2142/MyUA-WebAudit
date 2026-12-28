<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    protected $fillable = [
        'university_id',
        'user_id',
        'audit_date',
        'overall_score',
        'percentage',
        'performance_tier',
        'published_at'
    ];

    protected function casts(): array
    {
        return ['audit_date' => 'date', 'published_at' => 'datetime'];
    }

    public function getStarsAttribute(): ?int
    {
        return $this->overall_score >= 1 ? min(5, (int) round((float) $this->overall_score)) : null;
    }

    public function getSessionLabelAttribute(): string
    {
        return $this->audit_date->year . ' · Session ' . ($this->audit_date->month <= 6 ? 1 : 2);
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scores()
    {
        return $this->hasMany(AuditScore::class);
    }
}