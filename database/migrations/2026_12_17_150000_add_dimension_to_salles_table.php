<?php

use Database\Seeders\SallesDimensionsSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ajoute la dimension d'une salle (aether / nether / end, ou vide), qui choisit son décor.
 *
 * Sur une base qui a déjà des salles (le serveur), crée aussi les trois salles prévues
 * — Salle d'entrée (Aether) → Paysages (Nether) → Constructions (End) — si elles n'existent pas.
 * Sur une base vide, c'est DatabaseSeeder qui s'en charge (php artisan db:seed).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->string('dimension', 20)->nullable()->after('theme');
        });

        if (DB::table('salles')->exists()) {
            (new SallesDimensionsSeeder())->run();
        }
    }

    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn('dimension');
        });
    }
};
