<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();

            // RELATIONS
            // Le client qui a commandé
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            
            // Le livreur qui a accepté (Nullable car au début, personne n'a encore accepté)
            $table->foreignId('livreur_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Le type de véhicule choisi (Moto, Tricycle...)
            $table->foreignId('type_service_id')->constrained('type_services');

            // ADRESSES (Texte pour l'affichage)
            $table->string('adresse_depart');
            $table->string('adresse_arrivee');

            // COORDONNÉES GPS (Précision pour Google Maps)
            // On utilise 'decimal' avec 10 chiffres dont 7 après la virgule pour une précision au centimètre près
            $table->decimal('lat_depart', 10, 7);
            $table->decimal('lng_depart', 10, 7);
            $table->decimal('lat_arrivee', 10, 7);
            $table->decimal('lng_arrivee', 10, 7);

            // INFOS FINANCIÈRES & SÉCURITÉ
            $table->integer('prix_total'); // Prix en FCFA
            $table->string('code_otp', 4); // Code de validation à 4 chiffres (ex: 1234)
             $table->string('tel_destinataire', 4);
            // CYCLE DE VIE DE LA COMMANDE
            // EN_ATTENTE : Créée, visible par les livreurs
            // ACCEPTEE : Un livreur est en route
            // EN_COURSE : Le livreur a récupéré le colis/client
            // LIVREE : Terminée et validée par OTP
            // ANNULEE : Annulée par le client
            $table->enum('statut', ['EN_ATTENTE', 'ACCEPTEE', 'EN_COURSE', 'LIVREE', 'ANNULEE'])->default('EN_ATTENTE');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
