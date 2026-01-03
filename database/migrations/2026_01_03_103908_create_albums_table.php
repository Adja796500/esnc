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
        Schema::create('albums', function (Blueprint $table) {

            // Clé primaire
            $table->integer('id_album')->autoIncrement();

            // Champs
            $table->string('titre', 30);
            $table->string('titre_premier_album')->nullable();
            $table->string('titre_dernier_album')->nullable();
            $table->date('date_sortie_premier')->nullable();
            $table->date('date_sortie_dernier')->nullable();
            $table->integer('annee')->nullable();

            // Champ clé étrangère
            $table->unsignedBigInteger('id_groupe');

            // Contrainte clé étrangère
            $table->foreign('id_groupe')
                  ->references('id_groupe')
                  ->on('groupes')
                  ->cascadeOnDelete();

            // Timestamps 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
