<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pieces_jointes', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_piece');

            // Champs simples
            $table->string('libelle');
            $table->string('lien');

            // Champ clé étrangère
            $table->unsignedBigInteger('id_demande');

            // Contrainte clé étrangère
            $table->foreign('id_demande')
                  ->references('id_demande')
                  ->on('demandes')
                  ->cascadeOnDelete();

            // Timestamps 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pieces_jointes');
    }
};
