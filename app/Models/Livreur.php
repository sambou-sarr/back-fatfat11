<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livreur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prenom',
        'nom',
        'numero_moto',
        'disponible',
        'latitude',
        'longitude',
    ];

    /* =========================
       RELATIONS
    ========================== */

    // Le compte utilisateur du livreur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Les commandes du livreur
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'livreur_id');
    }
}
