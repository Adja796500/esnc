<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorie_stands', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_categorie');

            // Champs simples
            $table->string('libelle');
            $table->integer('dimension')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('quantite');
            $table->boolean('max_selectionner')->default(false);

            // Champ clé étrangère
            $table->unsignedBigInteger('id_site');

            // Contrainte clé étrangère
            $table->foreign('id_site')
                  ->references('id_site')
                  ->on('sites')
                  ->cascadeOnDelete();

            // Timestamps 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorie_stands');
    }
};
