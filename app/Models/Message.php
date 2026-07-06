<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Message extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'sujet',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Scope : messages non lus — pour le badge dans l'admin.
     */
    public function scopeNonLus(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    /**
     * Marquer comme lu.
     */
    public function marquerLu(): void
    {
        $this->update(['is_read' => true]);
    }
}