<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tarifs', function (Blueprint $table) {
                $table->id();
                $table->string('nom'); // Ex: "Moto Standard", "Tricycle"
                $table->integer('prix_base'); // Ex: 500
                $table->integer('prix_km');   // Ex: 200
                $table->integer('prix_minute'); // Ex: 50
                $table->decimal('multiplicateur', 3, 2)->default(1.00); // Ex: 1.0 ou 1.5 (Pluie)
                $table->boolean('actif')->default(true);
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarifs');
    }
};
