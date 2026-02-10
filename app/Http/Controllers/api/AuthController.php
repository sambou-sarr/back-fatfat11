<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Livreur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'telephone' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('telephone', $request->telephone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Téléphone ou mot de passe incorrect'
            ], 401);
        }

        // Supprime les tokens précédents si nécessaire
        $user->tokens()->delete();

        // Crée un nouveau token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'telephone' => $user->telephone,
                'role' => $user->role
            ]
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }

// REGISTER
public function register(Request $request)
{

    try {
        // 1️⃣ Créer l'utilisateur
        $user = User::create([
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // 2️⃣ Créer le profil selon le rôle
        if ($request->role === 'client') {
            Client::create([
                'user_id' => $user->id,
                'prenom' => $request->prenom,
                'nom' => $request->nom,
                'adresse' => $request->adresse,
            ]);
        }

        if ($request->role === 'livreur') {
            Livreur::create([
                'user_id' => $user->id,
                'prenom' => $request->prenom,
                'nom' => $request->nom,
                'numero_moto' => $request->numero_moto,
                'disponible' => false,
            ]);
        }

        // 3️⃣ Token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

      

        return response()->json([
            'message' => 'Inscription réussie',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'message' => 'Erreur lors de l’inscription',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
