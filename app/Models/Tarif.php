<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être remplis massivement (Mass Assignment).
     * C'est une sécurité pour dire à Laravel quelles colonnes on a le droit de modifier.
     */
    protected $fillable = [
        'nom',             // Ex: "Tarif Moto Standard"
        'prix_base',       // Ex: 500
        'prix_km',         // Ex: 200
        'prix_minute',     // Ex: 50
        'multiplicateur',  // Ex: 1.0 ou 1.5
        'actif'            // Ex: true/false
    ];

    /**
     * Les conversions automatiques de types.
     * Laravel va transformer le 1/0 de la base de données en true/false pour toi.
     */
    protected $casts = [
        'actif' => 'boolean',
        'multiplicateur' => 'float',
        'prix_base' => 'integer',
        'prix_km' => 'integer',
        'prix_minute' => 'integer',
    ];

    /**
     * Une petite fonction utilitaire (Scope) pour récupérer facilement le tarif actif.
     * Utilisation : Tarif::actif()->first();
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}