<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidature extends Model
{
    protected $fillable = [
        'offre_id',
        'civilite',
        'objectif',
        'nom',
        'email',
        'telephone',
        'ecole',
        'niveau_scolaire',
        'specialite',
        'lettre',
        'cv_path',
        'statut',
    ];

    /**
     * Relation inverse : une candidature appartient à une offre.
     */
    public function offre(): BelongsTo
    {
        return $this->belongsTo(OffreEmploi::class, 'offre_id');
    }

    public function scopeRecues(Builder $query): Builder
    {
        return $query->where('statut', 'recu');
    }

    public static function statutLabels(): array
    {
        return [
            'recu'      => 'Reçu',
            'en_etude'  => 'En étude',
            'accepte'   => 'Accepté',
            'refuse'    => 'Refusé',
        ];
    }
}