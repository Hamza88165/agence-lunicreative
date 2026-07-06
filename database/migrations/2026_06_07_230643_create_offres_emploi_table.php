<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres_emploi', function (Blueprint $table) {
            $table->id();

            // Intitulé du poste : "Développeur Web Junior"
            $table->string('titre');

            // Nature du contrat
            $table->enum('type', ['cdi', 'cdd', 'stage', 'freelance'])
                  ->default('stage');

            // Description complète du poste
            $table->text('description');

            // Compétences requises (liste libre)
            $table->text('competences')->nullable();

            // Date limite de candidature
            $table->date('date_limite')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offres_emploi');
    }
};