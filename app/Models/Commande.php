<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'livreur_id',
        'type_service_id',
        'adresse_depart',
        'adresse_arrivee',
        'lat_depart',
        'lng_depart',
        'lat_arrivee',
        'lng_arrivee',
        'prix_total',
        'code_otp',
        'statut',
        'telephone_destinataire',
    ];

    // Relation : Une commande appartient à un Client
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Relation : Une commande peut avoir un Livreur
    public function livreur()
    {
        return $this->belongsTo(User::class, 'livreur_id');
    }

    // Relation : Une commande est liée à un Type de Service (pour savoir si c'est Moto ou Tricycle)
    public function typeService()
    {
        return $this->belongsTo(TypeService::class);
    }
}