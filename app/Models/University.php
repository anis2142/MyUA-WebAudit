<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    protected $fillable = [
        'name',
        'acronym',
        'cluster',
        'location',
        'website_url',
        'logo'
    ];

    public function audits()
    {
        return $this->hasMany(Audit::class);
    }
}