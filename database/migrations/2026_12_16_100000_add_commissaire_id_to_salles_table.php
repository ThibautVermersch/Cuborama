<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute le commissaire en charge de chaque salle.
     */
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->foreignId('commissaire_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('commissaire_id');
        });
    }
};
