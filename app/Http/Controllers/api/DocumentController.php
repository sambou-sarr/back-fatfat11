<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;

class DocumentController extends Controller
{
    // Uploader un document (Permis, CNI...)
    public function uploader(Request $request)
    {
        // 1. Validation : On exige un fichier image (jpg, png, pdf)
        $request->validate([
            'type' => 'required|in:PERMIS,CARTE_GRISE,ASSURANCE',
            'fichier' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048' // Max 2Mo
        ]);

        $user = $request->user();

        // 2. On enregistre le fichier dans le dossier "public/documents"
        if ($request->hasFile('fichier')) {
            // Laravel génère un nom unique et stocke le fichier
            $path = $request->file('fichier')->store('documents', 'public');

            // 3. On enregistre l'info en base de données
            $document = Document::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'url_fichier' => $path, // Ex: documents/photo123.jpg
                'statut' => 'EN_ATTENTE'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document envoyé avec succès. En attente de validation.',
                'document' => $document
            ], 201);
        }

        return response()->json(['message' => 'Erreur lors de l\'envoi du fichier'], 400);
    }

    // Voir mes documents
    public function mesDocuments(Request $request)
    {
        $documents = Document::where('user_id', $request->user()->id)->get();
        return response()->json(['documents' => $documents]);
    }
}