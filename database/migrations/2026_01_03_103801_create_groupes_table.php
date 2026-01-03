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
        Schema::create('groupes', function (Blueprint $table) {
            $table->id('id_groupe');
            $table->string('raison_sociale', 30);
            $table->string('secteur_activite', 50)->nullable();
            $table->date('date_creation')->nullable();
            $table->string('prenom_responsable', 100)->nullable();
            $table->string('nom_responsable', 30)->nullable();
            $table->string('nom_structure', 30)->nullable();
            $table->string('sexe', 10)->nullable();
            $table->string('numero_carte_membre_bbda', 20)->nullable();
            $table->date('date_delivrance_carte_membre_bbda')->nullable();
            $table->string('lieu_habituel_prestation', 25)->nullable();
            $table->boolean('a_au_moins_album_marche')->default(false);
            $table->string('lien_video', 100)->nullable();
            $table->boolean('a_participer_competition')->default(false);
            $table->boolean('a_participer_animation_plateauOff')->default(false);
            $table->text('motivations')->nullable();
            $table->integer('nombre_spectacle_annee_derniere')->nullable();
            $table->string('genre_musical', 20)->nullable();
            $table->string('rythme_musical', 20)->nullable();
            $table->string('type_document', 20)->nullable();
            $table->string('numero_document', 20)->nullable();
            $table->date('date_delivrance')->nullable();
            $table->string('ville_comune', 30)->nullable();
            $table->string('telephone', 15)->nullable();
            $table->string('autre_telephone', 15)->nullable();
            $table->string('email', 90)->nullable();
            $table->string('type_media', 100)->nullable();
            $table->string('site_web', 50)->nullable();

            $table->unsignedBigInteger('id_pays');
            $table->foreign('id_pays')
                  ->references('id_pays')
                  ->on('pays')
                  ->cascadeOnDelete();
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groupes');
    }
};
