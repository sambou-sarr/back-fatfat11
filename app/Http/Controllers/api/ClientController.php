<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // RG-02 : Création de la commande
    public function creerCommande(Request $request)
    {
        // 1. Validation (Très important pour la sécurité)
        $request->validate([
            'type_service_id' => 'required|exists:type_services,id',
            'adresse_depart' => 'required|string',
            'adresse_arrivee' => 'required|string',
            'lat_depart' => 'required|numeric',
            'lng_depart' => 'required|numeric',
            'lat_arrivee' => 'required|numeric',
            'lng_arrivee' => 'required|numeric',
            'prix_total' => 'required|integer',
        ]);

        // 2. Création de la commande en Base de données
        $commande = Commande::create([
            'client_id' => $request->user()->id,
            'livreur_id' => null,
            'type_service_id' => $request->type_service_id,
            
            'adresse_depart' => $request->adresse_depart,
            'adresse_arrivee' => $request->adresse_arrivee,
            'lat_depart' => $request->lat_depart,
            'lng_depart' => $request->lng_depart,
            'lat_arrivee' => $request->lat_arrivee,
            'lng_arrivee' => $request->lng_arrivee,
            'telephone_destinataire'=> $request->telephone_destinataire,
            'prix_total' => $request->prix_total,
            'statut' => 'EN_ATTENTE', // Bien utiliser les majuscules comme dans la migration
            'code_otp' => rand(1000, 9999),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Commande créée avec succès',
            'commande' => $commande
        ], 201);
    }

    // Mes commandes
    public function mesCommandes(Request $request)
    {
        // On récupère les commandes du plus récent au plus ancien
        $commandes = Commande::where('client_id', $request->user()->id)
                             ->with('typeService') // On charge aussi les infos du véhicule
                             ->orderBy('created_at', 'desc')
                             ->get();

        return response()->json(['commandes' => $commandes]);
    }

    // Voir une commande précise
    public function voirCommande(Request $request, $id)
    {
        $commande = Commande::where('id', $id)
                            ->where('client_id', $request->user()->id)
                            ->with(['livreur', 'typeService']) // On charge les infos du livreur s'il y en a un
                            ->first();

        if (!$commande) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        return response()->json(['commande' => $commande]);
    }

    // Annuler une commande (si pas encore prise)
    public function annulerCommande(Request $request, $id)
    {
        $commande = Commande::where('id', $id)
                            ->where('client_id', $request->user()->id)
                            ->first();

        if (!$commande) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        // Vérification du statut en MAJUSCULES
        if ($commande->statut !== 'EN_ATTENTE') {
            return response()->json(['message' => 'Impossible d\'annuler une commande déjà acceptée'], 400);
        }

        $commande->statut = 'ANNULEE';
        $commande->save();

        return response()->json(['message' => 'Commande annulée avec succès']);
    }
 public function liste_commande(Request $request, $id) {
    try {
        $clientId = (int) $id;

        // Remplace 'user_id' par le nom exact de ta colonne (probablement 'client_id')
        $missions = Commande::where('client_id', $clientId) 
                            ->orderBy('created_at', 'desc')
                            ->get();

        return response()->json([
            'status' => 200,
            'body' => [
                'body' => $missions
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    // RG-01 : Algorithme de Tarification (Version Multi-Service)
public function estimerPrix(Request $request)
{
    /*// 1. Validation : Accepter soit les km/min direct, soit les coordonnées
    $request->validate([
        'type_service_id' => 'required|exists:type_services,id',
        'distance_km' => 'nullable|numeric',
        'duree_min' => 'nullable|numeric',
    ]);

    // 2. Récupérer le Tarif
    $tarif = Tarif::where('type_service_id', $request->type_service_id)
                  ->where('actif', true)
                  ->first();

    if (!$tarif) {
        return response()->json(['message' => 'Service non disponible'], 404);
    }

    // 3. Récupération des valeurs (soit envoyées, soit simulées pour le test)
    $distance = $request->distance_km ?? 5; // Valeur par défaut si l'API Google n'est pas encore liée
    $duree = $request->duree_min ?? 15;

    // 4. LA FORMULE DU MÉMOIRE
    $cout_distance = $distance * $tarif->prix_km;
    $cout_temps = $duree * $tarif->prix_minute;
    
    $total_final = ($tarif->prix_base + $cout_distance + $cout_temps) * $tarif->multiplicateur;

    // 5. Arrondi au 50 FCFA supérieur
    $prix_arrondi = ceil($total_final / 50) * 50;

    return response()->json([
        'status' => 200, // Important pour votre code Flutter
        'body' => [
            'estimation' => [
                'prix' => $prix_arrondi,
                'details' => [
                    'distance' => $distance . ' km',
                    'duree' => $duree . ' min',
                ]
            ]
        ]
    ]);*/
       return response()->json([
        'status' => 200, // Important pour votre code Flutter
        'body' => [
            'estimation' => [
                'prix' => 2000,
                'details' => [
                    'distance' => 23 . ' km',
                    'duree' => 60 . ' min',
                ]
            ]
        ]]);
}



    public function getUserInfo(Request $request)
    {
        $user = $request->user(); // Récupère l'utilisateur via le Token Sanctum
        $client = Client::where('user_id', $user->id)->first();
        if (!$user) {
            return response()->json(['status' => 401, 'message' => 'Non authentifié'], 401);
        }

        return response()->json([
            'status' => 200,
            'body' => [
                'id' => $user->id,
                'nom' => $client->nom,
                'prenom' => $client->prenom,
                'telephone' => $user->telephone,
                'role' => $user->role,
                'id_client'=> $client->id
            ]
        ]);
    }
}
