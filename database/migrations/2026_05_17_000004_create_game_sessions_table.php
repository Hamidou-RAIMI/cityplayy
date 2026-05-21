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
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('environment_id')->constrained('environments')->onDelete('cascade');
            $table->enum('mode', ['solo', 'equipe', 'challenge']);
            $table->enum('locomotion', ['pieds', 'velo', 'voiture']);
            $table->string('difficulty');
            $table->integer('time_remaining');
            $table->enum('status', ['en_cours', 'pause', 'termine']);
            $table->integer('total_steps')->default(0);
            $table->integer('solved_count')->default(0);
            $table->integer('abandoned_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
