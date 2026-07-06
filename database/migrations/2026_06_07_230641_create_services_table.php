<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Nom affiché : "Création Site Web"
            $table->string('nom');

            // URL : "creation-site-web" — unique pour les routes
            $table->string('slug')->unique();

            // Texte court pour les cards de la page Services
            $table->string('description_courte', 255);

            // Texte long pour la page individuelle du service
            $table->text('description');

            // Contenu riche de la page service (liste de prestations, etc.)
            // Stocké en JSON pour flexibilité
            $table->json('liste_prestations')->nullable();

            // Icône Bootstrap Icons : "bi-globe", "bi-printer", etc.
            $table->string('icone')->nullable();

            // Image principale (cover)
            $table->string('image')->nullable();

            // Image thumbnail pour la sidebar
            $table->string('image_thumbnail')->nullable();

            // SEO de la page individuelle
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();

            // H1 et H2 de la page individuelle
            $table->string('h1')->nullable();
            $table->string('h2')->nullable();

            // Texte long spécifique à la page détail
            $table->text('texte_long')->nullable();

            // Pour trier l'affichage : 1, 2, 3...
            $table->unsignedSmallInteger('ordre')->default(0);

            // Activer/désactiver sans supprimer
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};