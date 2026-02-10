<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Client;
use App\Models\Livreur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $user = User::firstOrCreate(
            ['email' => 'sarrsambou03@gmail.com'],
            [
                'telephone' => '+221772476160  ',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // ✅ On utilise $user->id
        Admin::firstOrCreate(
            ['user_id' => $user->id],
            [
                'prenom' => 'sambou',
                'nom' => 'sarr',
            ]
        );
        // Créer le user
    $user1 = User::create([
        'telephone' => '771234567',
        'password' => Hash::make('secret123'),
        'role' => 'client'
    ]);

    // Créer le profil client
    Client::create([
        'user_id' => $user1->id,
        'prenom' => 'Fatou',
        'nom' => 'Sarr',
        'adresse' => 'Dakar'
    ]);

        $user2 = User::create([
        'telephone' => '771234560',
        'password' => Hash::make('secret123'),
        'role' => 'livreur'
    ]);

 Livreur::create([
    'user_id' => $user2->id,
    'prenom' => 'Abdoulaye',
    'nom' => 'Gaye',
    'numero_moto' => 'SN12345',
    'disponible' => false,
]);
\App\Models\TypeService::create(['nom' => 'Transport de Personnes', 'icone' => 'assets/icons/moto_taxi.png']);
\App\Models\TypeService::create(['nom' => 'Livraison de Colis', 'icone' => 'assets/icons/colis.png']);
    }
    
}