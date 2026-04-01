<?php

use App\Http\Controllers\api\LivreurController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DocumentController;


Route::middleware('auth:sanctum')->group(function () {


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/livreur/commandes-disponibles', [LivreurController::class, 'commandesDisponibles']);
    Route::post('/livreur/accepter-commande/{id}', [LivreurController::class, 'accepterCommande']);
    Route::post('/livreur/commandes/{id}/demarrer', [LivreurController::class, 'demarrerCourse']);
    // Vérifiez que l'URL est bien celle-ci dans routes/api.php
Route::post('/livreur/confirmer-livraison/{id}', [LivreurController::class, 'confirmerLivraison']);
    Route::post('/livreur/documents', [DocumentController::class, 'uploader']);
    Route::get('/livreur/documents', [DocumentController::class, 'mesDocuments']);
    Route::middleware('auth:sanctum')->group(function () {
 Route::get('/userl', [LivreurController::class, 'getUserInfo']);
    Route::post('/livreur/disponibilite', [LivreurController::class, 'disponibilite']);

});
});

});

use App\Http\Controllers\Api\ClientController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [ClientController::class, 'getUserInfo']);
    Route::post('/client/estimate', [ClientController::class, 'estimerPrix']);
    Route::post('/client/commandes', [ClientController::class, 'creerCommande']);
    Route::get('/client/commandes', [ClientController::class, 'mesCommandes']);
    Route::get('/client/commandes/{id}', [ClientController::class, 'voirCommande']);
    Route::post('/client/commandes/{id}/annuler', [ClientController::class, 'annulerCommande']);
    Route::get('/client/historique/{id}', [ClientController::class, 'liste_commande']);

});

use App\Http\Controllers\Api\AuthController;
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
