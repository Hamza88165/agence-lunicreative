<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisations', function (Blueprint $table) {
            $table->id();

            $table->string('titre');
            $table->string('slug')->unique();

            // Description optionnelle du projet
            $table->text('description')->nullable();

            // Catégorie pour les filtres de la galerie
            // Valeurs calées sur les catégories HTTrack
            $table->enum('categorie', [
                'Site Web',
                'Application Web',
                'Logo',
                'Impression',
                'Creation Graphique',
                'Evenementiel',
                'Design 3D',
                'Autre',
            ])->default('Autre');

            // Chemin de l'image : "images/realisations/i1.jpg"
            $table->string('image');

            // URL du site client (pour les réalisations web)
            $table->string('url_client')->nullable();

            $table->unsignedSmallInteger('ordre')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisations');
    }
};