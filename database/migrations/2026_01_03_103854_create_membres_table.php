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
        Schema::create('membres', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_membre');

            // Champs
            $table->string('nom', 20);
            $table->string('prenom', 30);
            $table->string('sexe', 8);
            $table->string('role', 15);

            // Champ clé étrangère
            $table->unsignedBigInteger('id_groupe');

            // Contrainte de clé étrangère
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
        Schema::dropIfExists('membres');
    }
};
