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
        Schema::create('axe_reflexions', function (Blueprint $table) {
            $table->id('idReflexion');
            $table->string('libelle_axe', 150);  
            
        $table->unsignedBigInteger('id_colloque');

             $table->foreign('id_colloque')
                  ->references('id_colloque')
                  ->on('colloques')
                  ->cascadeOnDelete();
            
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('axe_reflexions');
    }
};
