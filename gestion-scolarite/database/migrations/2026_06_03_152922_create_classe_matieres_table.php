<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('classe_matieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ecole_classe_id')->constrained('ecole_classes')->onDelete('cascade');
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->integer('coefficient')->default(1);
            $table->integer('bareme_max')->default(10);
            $table->string('annee_scolaire', 9)->default('2025-2026');
            
            // Clé unique pour éviter d'attribuer deux fois la même matière avec deux coefficients différents dans une classe
            $table->unique(['ecole_classe_id', 'matiere_id', 'annee_scolaire'], 'classe_matiere_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classe_matieres');
    }
};