<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annonces', function (Blueprint $table) {
            $table->enum('type', ['generale', 'classe'])->default('generale')->after('message');
            $table->foreignId('ecole_classe_id')->nullable()->after('type')->constrained('ecole_classes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('annonces', function (Blueprint $table) {
            $table->dropForeign(['ecole_classe_id']);
            $table->dropColumn(['type', 'ecole_classe_id']);
        });
    }
};