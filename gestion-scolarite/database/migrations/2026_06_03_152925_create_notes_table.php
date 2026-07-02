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
        Schema::create('notes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('eleve_id')->constrained('eleves')->onDelete('cascade');
        $table->foreignId('classe_matiere_id')->constrained('classe_matieres')->onDelete('cascade');
        $table->foreignId('enseignant_id')->constrained('users')->onDelete('cascade');
        $table->tinyInteger('trimestre');
        $table->string('annee_scolaire', 9);
        $table->decimal('note', 4, 2);
        $table->string('appreciation')->nullable();
        $table->softDeletes();
        $table->unique(['eleve_id', 'classe_matiere_id', 'trimestre', 'annee_scolaire'], 'note_unique');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};