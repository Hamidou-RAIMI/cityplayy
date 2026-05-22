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
        Schema::table('enigma_user', function (Blueprint $table) {
            $table->enum('status', ['validee', 'sautée', 'en_cours', 'abandonnée'])->nullable()->after('points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enigma_user', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
