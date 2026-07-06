<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Devis extends Model
{
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'service_souhaite',
        'description',
        'statut',
    ];

    /**
     * Scope : nouvelles demandes non traitées.
     */
    public function scopeNouveaux(Builder $query): Builder
    {
        return $query->where('statut', 'nouveau');
    }

    /**
     * Labels lisibles pour l'admin.
     */
    public static function statutLabels(): array
    {
        return [
            'nouveau'   => 'Nouveau',
            'en_cours'  => 'En cours',
            'traite'    => 'Traité',
            'annule'    => 'Annulé',
        ];
    }
}