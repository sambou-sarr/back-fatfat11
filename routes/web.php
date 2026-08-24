<?php

use App\Models\Admin;
use App\Models\Client;
use App\Models\Livreur;
use App\Models\User;
use App\Models\TypeService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('filament.admin.pages.dashboard');
});

Route::get('/create-admin', function () {

    // Créer l'administrateur
    $user = User::firstOrCreate(
        ['email' => 'sarrsambou03@gmail.com'],
        [
            'telephone' => '+221772476160',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]
    );

    Admin::firstOrCreate(
        ['user_id' => $user->id],
        [
            'prenom' => 'Sambou',
            'nom' => 'Sarr',
        ]
    );

    // Créer le client
    $user1 = User::firstOrCreate(
        ['telephone' => '771234567'],
        [
            'password' => Hash::make('secret123'),
            'role' => 'client',
        ]
    );

    Client::firstOrCreate(
        ['user_id' => $user1->id],
        [
            'prenom' => 'Fatou',
            'nom' => 'Sarr',
            'adresse' => 'Dakar',
        ]
    );

    // Créer le livreur
    $user2 = User::firstOrCreate(
        ['telephone' => '771234560'],
        [
            'password' => Hash::make('secret123'),
            'role' => 'livreur',
        ]
    );

    Livreur::firstOrCreate(
        ['user_id' => $user2->id],
        [
            'prenom' => 'Abdoulaye',
            'nom' => 'Gaye',
            'numero_moto' => 'SN12345',
            'disponible' => false,
        ]
    );

    // Créer les types de service
    TypeService::firstOrCreate(
        ['nom' => 'Transport de Personnes'],
        ['icone' => 'assets/icons/moto_taxi.png']
    );

    TypeService::firstOrCreate(
        ['nom' => 'Livraison de Colis'],
        ['icone' => 'assets/icons/colis.png']
    );

    return "Données créées avec succès !";
});

Route::get('/run-migrations', function () {

    Artisan::call('migrate', [
        '--force' => true,
    ]);

    return "Toutes les migrations ont été exécutées avec succès !";
});

Route::get('/publish-filament-assets', function () {

    Artisan::call('vendor:publish', [
        '--tag' => 'filament-assets',
        '--force' => true,
    ]);

    return "Assets Filament publiés !";
});

Route::get('/clear-cache', function () {

    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:clear');

    return "Cache vidé !";
});