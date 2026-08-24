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