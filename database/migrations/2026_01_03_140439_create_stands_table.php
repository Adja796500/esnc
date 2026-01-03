<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stands', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_stand');

            // Champs simples
            $table->string('numero_stand')->unique();
            $table->string('statut')->default('disponible');

            // Champs des clés étrangères
            $table->unsignedBigInteger('id_categorie');
            $table->unsignedBigInteger('id_location_stand');

            // Contraintes des clés étrangères
        
            $table->foreign('id_categorie')
                  ->references('id_categorie')
                  ->on('categorie_stands')
                  ->cascadeOnDelete();

            $table->foreign('id_location_stand')
                  ->references('id_locationStand')
                  ->on('location_stands')
                  ->cascadeOnDelete();

            // Timestamps 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stands');
    }
};
