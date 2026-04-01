<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livreur;
use Illuminate\Http\Request;

class LivreurController extends Controller
{
    // Se mettre DISPONIBLE / INDISPONIBLE
   public function disponibilite(Request $request)
{
    $user = $request->user();

    if (!$user || $user->role !== 'livreur') {
        return response()->json(['message' => 'Utilisateur non autorisé'], 403);
    }

    // Récupérer le livreur associé à l'utilisateur
    $livreur = Livreur::where('user_id', $user->id)->first();

    if (!$livreur) {
        return response()->json(['message' => 'Livreur introuvable'], 404);
    }

    // Changer la disponibilité
    $livreur->disponible = !$livreur->disponible; // bascule true/false
    $livreur->save();

    return response()->json([
        'message' => 'Disponibilité mise à jour',
        'disponible' => $livreur->disponible
    ]);
}


    // Mise à jour position GPS
    public function updatePosition(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $user = $request->user();

        if (!$user || $user->role !== 'livreur') {
            return response()->json(['message' => 'Utilisateur non autorisé'], 403);
        }

        $user->latitude = $request->latitude;
        $user->longitude = $request->longitude;
        $user->save();

        return response()->json([
            'message' => 'Position mise à jour',
            'latitude' => $user->latitude,
            'longitude' => $user->longitude
        ]);
    }

    // Voir commandes disponibles
public function commandesDisponibles(Request $request)
{
    $user = $request->user();
    $livreur = $user->livreur;

    if (!$user || $user->role !== 'livreur') {
        return response()->json(['message' => 'Utilisateur non autorisé'], 403);
    }

    // Important : Laravel renvoie souvent des booléens comme 0 ou 1 en base de données
    if (!$livreur->disponible) {
        return response()->json(['commandes' => [], 'message' => 'Livreur non disponible'], 200);
    }

    $commandes = Commande::where('statut', 'en_attente')->get();

    // On s'assure de renvoyer toujours la clé attendue par Flutter
    return response()->json(['commandes' => $commandes], 200);
}

    // Accepter une commande
    public function accepterCommande(Request $request, $id)
    {
        $user = $request->user(); 
        $livreur = $user->livreur;

        if (!$livreur) {
            return response()->json(['message' => 'Utilisateur non autorisé'], 403);
        }

        if (!$livreur->disponible) {
            return response()->json(['message' => 'Livreur non disponible'], 403);
        }

        $commande = Commande::where('id', $id)
            ->where('statut', 'en_attente')
            ->first();

        if (!$commande) {
            return response()->json(['message' => 'Commande non disponible'], 404);
        }

        $commande->livreur_id = $livreur->id;
        $commande->statut = 'acceptee';
        $commande->save();

        return response()->json([
            'message' => 'Commande acceptée',
            'commande' => $commande
        ]);
    }
    // RG-04-Bis : Le livreur a récupéré le colis/client et démarre le trajet
    public function demarrerCourse(Request $request, $id)
    {
        $user = $request->user();
    $livreur = Livreur::where('user_id', $user->id)->first();

        // 1. On cherche la commande
        $commande = Commande::where('id', $id)
                            ->where('livreur_id',  $livreur->id)
                            ->where('statut', 'ACCEPTEE') // Elle doit avoir été acceptée avant
                            ->first();

        if (!$commande) {
            return response()->json(['message' => 'Commande introuvable ou statut incorrect'], 404);
        }

        // 2. On change le statut pour dire "Je suis en route vers la destination"
        $commande->statut = 'EN_COURSE';
        $commande->save();

        // (Optionnel) C'est ici qu'on enverrait une notif "Votre livreur est en route" au client

        return response()->json([
            'success' => true,
            'message' => 'Course démarrée ! Bonne route.',
            'commande' => $commande
        ]);
    }
    // RG-05 : Valider la livraison avec le code OTP (Sécurité Finale)
    public function confirmerLivraison(Request $request, $id)
    {
        // 1. Le livreur envoie le code qu'il a reçu du client
        $request->validate([
            'code_otp' => 'required|string|size:4' // Ex: "4582"
        ]);

        $user = $request->user();
         $livreur = Livreur::where('user_id', $user->id)->first();
        // 2. On cherche la commande
        $commande = Commande::where('id', $id)
                            ->first();

        if (!$commande) {
            return response()->json(['message' => 'Impossible de valider : la course n\'est pas en cours.'], 404);
        }

        // 3. VÉRIFICATION DU CODE SECRET (Moment critique)
        if ($request->code_otp !== $commande->code_otp) {
            return response()->json(['message' => 'Code OTP incorrect ! Demandez au client de vérifier.'], 400);
        }

        // 4. Succès : On termine la course
        $commande->statut = 'LIVREE';
        $commande->save();

        // (Idée bonus pour la soutenance : c'est ici qu'on créditerait le solde du livreur)

        return response()->json([
            'success' => true,
            'message' => 'Livraison validée avec succès !',
            'commande' => $commande
        ]);
    }
        public function getUserInfo(Request $request)
    {
        $user = $request->user(); // Récupère l'utilisateur via le Token Sanctum
        $client = Livreur::where('user_id', $user->id)->first();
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
