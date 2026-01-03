<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spectacles', function (Blueprint $table) {
            $table->id('id_spectacle');
            $table->string('localite', 20);
            $table->string('type_evenement', 20);
            $table->date('date');
            $table->string('salle_espace', 20)->nullable();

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

    public function down(): void
    {
        Schema::dropIfExists('spectacles');
    }
};
