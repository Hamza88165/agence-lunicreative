<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Realisation extends Model
{
    public const IMAGE_PLACEHOLDER = 'images/misc/placeholder.jpg';

    protected $fillable = [
        'titre',
        'slug',
        'description',
        'categorie',
        'image',
        'url_client',
        'ordre',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * URL publique de l'image (storage upload ou asset statique seedé).
     */
    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) {
            return asset(self::IMAGE_PLACEHOLDER);
        }

        $path = ltrim($this->image, '/');

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        if (is_file(public_path($path))) {
            return asset($path);
        }

        return asset(self::IMAGE_PLACEHOLDER);
    }

    /**
     * Indique si le fichier image existe sur le disque public (upload CRUD).
     */
    public function hasStoredImage(): bool
    {
        return filled($this->image)
            && Storage::disk('public')->exists(ltrim($this->image, '/'));
    }

    /**
     * Scope : réalisations actives, triées par ordre.
     */
    public function scopeActifs(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('ordre');
    }

    /**
     * Scope : filtrer par catégorie.
     * Utilisation : Realisation::actifs()->parCategorie('Site Web')->get()
     */
    public function scopeParCategorie(Builder $query, string $categorie): Builder
    {
        return $query->where('categorie', $categorie);
    }

    /**
     * Liste des catégories disponibles (pour les filtres JS de la galerie).
     */
    public static function categories(): array
    {
        return [
            'Site Web',
            'Application Web',
            'Logo',
            'Impression',
            'Creation Graphique',
            'Evenementiel',
            'Design 3D',
        ];
    }
}