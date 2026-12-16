<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Corrige la base fournie pour qu'elle corresponde aux tickets :
 *  - une oeuvre peut exister sans salle (salle_id, coord_x, coord_y nullables)
 *  - supprimer une salle détache ses oeuvres au lieu de les supprimer
 *  - ajout du thème d'une oeuvre
 *  - ajout de l'avis (like / dislike) et de la note d'un commentaire
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropForeign(['salle_id']);
        });

        Schema::table('oeuvres', function (Blueprint $table) {
            $table->unsignedBigInteger('salle_id')->nullable()->change();
            $table->unsignedInteger('coord_x')->nullable()->default(null)->change();
            $table->unsignedInteger('coord_y')->nullable()->default(null)->change();

            $table->string('theme', 50)->nullable()->after('auteur');


            $table->foreign('salle_id')->references('id')->on('salles')->nullOnDelete();
        });

        Schema::table('likes', function (Blueprint $table) {
            $table->boolean('avis')->default(true);
        });

        Schema::table('commentaires', function (Blueprint $table) {
            $table->unsignedTinyInteger('note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('commentaires', function (Blueprint $table) {
            $table->dropColumn('note');
        });

        Schema::table('likes', function (Blueprint $table) {
            $table->dropColumn('avis');
        });

        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropForeign(['salle_id']);
            $table->dropColumn('theme');
        });

        // Attention : ce retour arrière échoue s'il existe des oeuvres sans salle.
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->unsignedBigInteger('salle_id')->nullable(false)->change();
            $table->unsignedInteger('coord_x')->nullable(false)->default(0)->change();
            $table->unsignedInteger('coord_y')->nullable(false)->default(0)->change();
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('cascade');
        });
    }
};