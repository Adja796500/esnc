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
        Schema::create('repertoires', function (Blueprint $table) {
            $table->id('id_repertoire');
            $table->string('titre', 20);
            $table->string('rythme', 30);
            $table->string('genre', 20);
            $table->string('thematique', 50);
            $table->integer('duree_minute');  
            
              // Champs des clés étrangères
            $table->unsignedBigInteger('id_groupe');
            $table->unsignedBigInteger('id_plateauOff');

            // Contraintes des clés étrangères
            $table->foreign('id_groupe')
                  ->references('id_groupe')
                  ->on('groupes')
                  ->cascadeOnDelete();

            $table->foreign('id_plateauOff')
                  ->references('id_plateauOff')
                  ->on('plateaux_off')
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
        Schema::dropIfExists('repertoires');
    }
};
