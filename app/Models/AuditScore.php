<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditScore extends Model
{
    protected $fillable = [
        'audit_id',
        'category',
        'score_1',
        'score_2',
        'score_3',
        'average_score',
        'notes'
    ];

    public function audit()
    {
        return $this->belongsTo(Audit::class);
    }
}