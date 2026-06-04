<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // <-- Bien présent pour le SQL pur

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. On crée d'abord la table avec les colonnes standards
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('environment_id')->constrained('environments')->onDelete('cascade');
            $table->string('name');
            $table->integer('order');
            $table->string('description', 500);
            $table->text('history')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        // 2. On injecte la colonne géospatiale POINT en SQL pur (SRID 4326 = GPS standard)
        DB::statement('ALTER TABLE locations ADD location POINT NOT NULL SRID 4326;');

        // 3. On ajoute l'index spatial sur cette même colonne pour accélérer l'Anti-Cheat
        DB::statement('ALTER TABLE locations ADD SPATIAL INDEX(location);');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};