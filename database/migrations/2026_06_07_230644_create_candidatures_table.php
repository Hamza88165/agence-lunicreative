<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers offres_emploi
            // nullOnDelete : si l'offre est supprimée, la candidature est conservée
            $table->foreignId('offre_id')
                  ->nullable()
                  ->constrained('offres_emploi')
                  ->nullOnDelete();

            // Champs du formulaire HTTrack
            $table->enum('civilite', ['Femme', 'Homme'])->nullable();
            $table->enum('objectif', ['emploi', 'stage'])->default('emploi');
            $table->string('nom');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('ecole')->nullable();
            $table->enum('niveau_scolaire', ['Bac', 'Bac+2', 'Bac+3', 'Bac+5'])->nullable();
            $table->string('specialite')->nullable();

            // Lettre de motivation (texte ou chemin fichier PDF)
            $table->text('lettre')->nullable();

            // Chemin du CV uploadé : "uploads/cvs/nom-fichier.pdf"
            $table->string('cv_path')->nullable();

            // Workflow RH dans l'admin
            $table->enum('statut', [
                'recu',
                'en_etude',
                'accepte',
                'refuse',
            ])->default('recu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};