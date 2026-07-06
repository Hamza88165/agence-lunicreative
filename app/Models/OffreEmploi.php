<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OffreEmploi extends Model
{
    protected $table = 'offres_emploi';

    protected $fillable = [
        'titre',
        'type',
        'description',
        'competences',
        'date_limite',
        'is_active',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'date_limite' => 'date',
    ];

    /**
     * Relation : une offre a plusieurs candidatures.
     */
    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class, 'offre_id');
    }

    public function scopeActifs(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('created_at', 'desc');
    }

    /**
     * Labels lisibles pour l'affichage.
     */
    public static function typeLabels(): array
    {
        return [
            'cdi'       => 'CDI',
            'cdd'       => 'CDD',
            'stage'     => 'Stage',
            'freelance' => 'Freelance',
        ];
    }
}