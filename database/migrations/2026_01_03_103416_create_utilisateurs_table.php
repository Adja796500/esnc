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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id('id_utilisateur'); // clé primaire
            $table->string('site_web', 50)->nullable();
            $table->string('email', 90)->unique();
            $table->string('secteur_activite', 50)->nullable();
            $table->string('type_document', 20)->nullable();
            $table->string('numero_document', 50)->nullable();
            $table->date('date_delivrance')->nullable();
            $table->string('telephone', 15)->nullable();
            $table->string('autre_telephone', 15)->nullable();
            $table->enum('sexe', ['M', 'F', 'Autre']);
            $table->string('prenom_responsable', 50)->nullable();
            $table->string('nom_responsable', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
