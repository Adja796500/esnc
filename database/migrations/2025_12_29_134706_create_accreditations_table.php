<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accreditations', function (Blueprint $table) {
            $table->id();

            /* =========================
             A. IDENTIFICATION DU REQUERANT
            ========================== */
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('sexe', 20);

            $table->string('type_document', 50); // CNIB / PASSPORT
            $table->string('numero_document', 50);
            $table->date('date_delivrance');

            $table->string('pays_origine', 100);
            $table->string('profession', 100);

            $table->string('telephone', 20);
            $table->string('autre_telephone', 20)->nullable();

            $table->string('email', 150);
            $table->string('site_web', 150)->nullable();

            $table->boolean('carte_presse'); // oui / non
            $table->string('reference_carte', 50)->nullable();
            $table->date('date_delivrance_carte')->nullable();

            /* =========================
             B. ORGANE DE PRESSE
            ========================== */
            $table->string('type_media', 100); // Radio, TV, Presse, etc.
            $table->string('autre_media', 100)->nullable();

            $table->string('titre_organe', 150);
            $table->string('periodicite', 100);

            $table->string('pays_organe', 100);
            $table->string('province', 100)->nullable();
            $table->string('ville_organe', 100);

            $table->string('telephone_organe', 20);
            $table->string('code_postal', 20)->nullable();

            $table->string('email_organe', 150);
            $table->string('site_web_organe', 150)->nullable();

            /* =========================
             C. PIECES JOINTES (UPLOADS)
            ========================== */
            $table->string('photo'); // photo identité
            $table->string('document_identite'); // CNIB / Passeport
            $table->string('carte_document')->nullable(); // carte presse

            /* ========================= */
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accreditations');
    }
};
