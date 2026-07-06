<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Service extends Model
{
    protected $fillable = [
        'nom',
        'slug',
        'description_courte',
        'description',
        'liste_prestations',
        'icone',
        'image',
        'image_thumbnail',
        'meta_title',
        'meta_description',
        'h1',
        'h2',
        'texte_long',
        'ordre',
        'is_active',
    ];

    protected $casts = [
        // Laravel désérialise automatiquement le JSON en tableau PHP
        'liste_prestations' => 'array',
        'is_active'         => 'boolean',
    ];

    /**
     * Scope : uniquement les services actifs, triés par ordre.
     * Utilisation : Service::actifs()->get()
     */
    public function scopeActifs(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('ordre');
    }

    /**
     * Trouve un service par son slug.
     * Utilisation : Service::findBySlug('creation-site-web')
     */
    public static function findBySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->where('is_active', true)->first();
    }
}