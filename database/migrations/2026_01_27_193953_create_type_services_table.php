<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('type_services', function (Blueprint $table) {
            $table->id();
            $table->string('nom');    // Ex: "Moto Taxi", "Tricycle"
            $table->string('icone')->nullable(); // Ex: "moto.png" (pour l'affichage dans Flutter)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('type_services');
    }
};
