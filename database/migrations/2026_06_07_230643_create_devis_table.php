<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devis', function (Blueprint $table) {
            $table->id();

            // Champs formulaire HTTrack
            $table->string('nom');
            $table->string('email');
            $table->string('telephone');

            // Service sélectionné dans le <select> du formulaire
            $table->string('service_souhaite');

            // Description libre du projet
            $table->text('description');

            // Workflow de traitement dans l'admin
            $table->enum('statut', [
                'nouveau',
                'en_cours',
                'traite',
                'annule',
            ])->default('nouveau');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};