<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'logo',
        'site_web',
        'ordre',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActifs(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('ordre');
    }
}