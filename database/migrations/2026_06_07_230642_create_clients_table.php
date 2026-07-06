<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();

            // Nom affiché au survol du logo
            $table->string('nom');

            // Chemin du logo : "images/clients/client-1.png"
            $table->string('logo');

            // Site web cliquable (optionnel)
            $table->string('site_web')->nullable();

            $table->unsignedSmallInteger('ordre')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};