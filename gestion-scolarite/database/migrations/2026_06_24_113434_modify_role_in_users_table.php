<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // On redéfinit l'ENUM pour y ajouter 'parent' tout en gardant 'enseignant' par défaut
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('gestionnaire', 'enseignant', 'parent') NOT NULL DEFAULT 'enseignant'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // En cas de rollback, on revient à l'état initial (sans le rôle parent)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('gestionnaire', 'enseignant') NOT NULL DEFAULT 'enseignant'");
    }
};