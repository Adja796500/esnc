<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_competition');
            $table->string('discipline', 20);
            $table->integer('edition');
            $table->string('palmares_obtenu', 100)->nullable();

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
        Schema::dropIfExists('competitions');
    }
};
