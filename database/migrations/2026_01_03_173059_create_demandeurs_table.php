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
        Schema::create('demandeurs', function (Blueprint $table) {

            // Clé primaire
            $table->id('id_demandeur');

            // Champs principaux
            $table->string('nom', 30);
            $table->string('prenom', 100);
            $table->string('sexe', 10);
            $table->string('email', 90)->unique();
            $table->string('telephone', 15);
            $table->string('autre_telephone', 15)->nullable();

            // Infos musicales
            $table->string('rythme_musical', 20)->nullable();
            $table->string('genre_musical', 20)->nullable();
            $table->text('motivation')->nullable();
            $table->string('pseudonyme', 20)->nullable();

            // Participation
            $table->boolean('a_participe_plateaux_off')->default(false);
            $table->boolean('a_participe_animation_plateaux_off')->default(false);
            $table->boolean('a_participe_competition')->default(false);

            // Infos personnelles et professionnelles
            $table->string('ville_comune', 30)->nullable();
            $table->string('site_web', 50)->nullable();
            $table->string('statut_professionnel', 50)->nullable();
            $table->string('grade', 50)->nullable();
            $table->string('institution_rattachement', 50)->nullable();

            // Activités
            $table->integer('edition_animee')->nullable();
            $table->string('activite_animee')->nullable();
            $table->string('lien_video_prestation', 100)->nullable();

            // Cartes et documents
            $table->string('numero_carte_bbda', 20)->nullable();
            $table->date('date_delivrance_carte_bbda')->nullable();
            $table->date('date_delivrance_carte_presse')->nullable();
            $table->boolean('a_carte_presse')->default(false);
            $table->string('reference_carte_presse', 50)->nullable();
            $table->string('titre_organe_presse', 100)->nullable();
            $table->string('periodicite', 100)->nullable();

            // Statistiques
            $table->integer('nombre_spectacle')->nullable();
            $table->integer('nombre_spectacle_live')->nullable();
            $table->integer('nombre_album_marche')->nullable();

            // Autres champs
            $table->string('type_document', 20)->nullable();
            $table->string('annee_participation_plateau_off', 100)->nullable();
            $table->string('secteur_activite', 50)->nullable();
            $table->string('code_postal', 100)->nullable();

            // Nouveau : profession et fichiers
            $table->string('profession')->nullable();
            $table->string('photo')->nullable();
            $table->string('document_identite')->nullable();
            $table->string('carte_document')->nullable();

            // Clé étrangère vers pays
            $table->unsignedBigInteger('id_pays');
            $table->foreign('id_pays')
                  ->references('id_pays')
                  ->on('pays')
                  ->nullOnDelete();

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandeurs');
    }
};
