<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeService extends Model
{
    use HasFactory;

    /**
     * Les champs qu'on a le droit de remplir (Mass Assignment).
     */
    protected $fillable = [
        'nom',    // Ex: "Moto Taxi", "Livraison Colis"
        'icone'   // Ex: "assets/icons/moto.png"
    ];

    /**
     * Relation 1 : Un Service a plusieurs Tarifs.
     * (Ex: Le service "Moto Taxi" a un tarif de base, un tarif de nuit, etc.)
     */
    public function tarifs()
    {
        return $this->hasMany(Tarif::class);
    }

    /**
     * Relation 2 : Un Service a plusieurs Commandes.
     * (Ex: On peut récupérer toutes les courses faites en "Tricycle")
     * Utile pour tes statistiques Admin (Dashboard).
     */
    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}