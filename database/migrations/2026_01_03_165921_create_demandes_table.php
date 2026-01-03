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
        Schema::create('demandes', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_demande');

            // Champs
            $table->string('type_demande');
            $table->string('statut', 30)->default('en_attente');
            $table->timestamp('date_soumission')->useCurrent();
            $table->date('date_traitement')->nullable();

            // Champs des clés étrangères
            $table->unsignedBigInteger('id_demandeur')->nullable();;
            $table->unsignedBigInteger('id_utilisateur')->nullable();;
            $table->unsignedBigInteger('id_groupe')->nullable();;
            $table->unsignedBigInteger('id_plateauOff')->nullable();;
            $table->unsignedBigInteger('id_accreditation')->nullable();;
            $table->unsignedBigInteger('id_colloque')->nullable();;
            $table->unsignedBigInteger('id_locationStand')->nullable();;

            // Contraintes des clés étrangères
            $table->foreign('id_demandeur')
                  ->references('id_demandeur')
                  ->on('demandeurs')
                  ->cascadeOnDelete();

            $table->foreign('id_utilisateur')
                  ->references('id_utilisateur')
                  ->on('utilisateurs')
                  ->cascadeOnDelete();

            $table->foreign('id_groupe')
                  ->references('id_groupe')
                  ->on('groupes')
                  ->cascadeOnDelete();

            $table->foreign('id_plateauOff')
                  ->references('id_plateauOff')
                  ->on('plateaux_off')
                  ->cascadeOnDelete();

            $table->foreign('id_accreditation')
                  ->references('id_accreditation')
                  ->on('accreditations')
                  ->cascadeOnDelete();

            $table->foreign('id_colloque')
                  ->references('id_colloque')
                  ->on('colloques')
                  ->cascadeOnDelete();

            $table->foreign('id_locationStand')
                  ->references('id_locationStand')
                  ->on('location_stands')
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
        Schema::dropIfExists('demandes');
    }
};
