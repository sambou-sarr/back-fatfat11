<?php

namespace App\Models;

// 1. Ajoute l'import de HasName
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName; 
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'password',
        'role',
        'telephone'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * FILAMENT : Autorise l'accès au panel admin
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    /**
     * FILAMENT : Définit quel nom afficher dans le dashboard
     * C'est cette fonction qui corrige ton erreur !
     */
    public function getFilamentName(): string
    {
        return "admin";
    }
    public function admin()
{
    return $this->hasOne(\App\Models\Admin::class);
}
   public function client()
    {
        return $this->hasOne(Client::class);
    }
      public function livreur()
    {
        return $this->hasOne(Livreur::class);
    }


public function commandesClient()
{
    return $this->hasMany(Commande::class, 'client_id');
}

public function commandesLivreur()
{
    return $this->hasMany(Commande::class, 'livreur_id');
}


}