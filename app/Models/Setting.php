<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['cle', 'valeur'];

    /**
     * Raccourci statique pour lire un paramètre.
     * Utilisation : Setting::get('telephone')
     */
    public static function get(string $cle, string $defaut = ''): string
    {
        $row = static::where('cle', $cle)->first();
        return $row ? (string) $row->valeur : $defaut;
    }
}