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
            $table->timestamp('abandoned_at')->nullable()->after('solved_at');
            $table->boolean('is_new')->default(true)->after('abandoned_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enigma_user', function (Blueprint $table) {
            $table->dropColumn(['abandoned_at', 'is_new']);
        });
    }
};
