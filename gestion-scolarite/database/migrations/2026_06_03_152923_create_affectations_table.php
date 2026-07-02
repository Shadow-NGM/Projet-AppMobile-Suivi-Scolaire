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
            Schema::create('affectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enseignant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('ecole_classe_id')->constrained('ecole_classes')->onDelete('cascade');
            $table->string('annee_scolaire', 9);
            $table->boolean('titulaire')->default(false);
            $table->unique(['enseignant_id', 'ecole_classe_id','annee_scolaire'], 'affectation_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};