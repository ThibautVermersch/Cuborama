<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\VisiteController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\TagController;

Route::get('/', [AccueilController::class, 'index'])->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");


Route::get('/visite', [VisiteController::class, 'demarrer'])->name('visite.demarrer');

Route::middleware('auth')->group(function () {
    // ----- Profil utilisateur -----
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/modifier', [ProfilController::class, 'edit'])->name('profil.edit');

    // ----- Œuvres -----
    Route::get('/oeuvres/create', [OeuvreController::class, 'create'])->name('oeuvres.create');
    Route::post('/oeuvres', [OeuvreController::class, 'store'])->name('oeuvres.store');
    Route::delete('/oeuvres/{oeuvre}', [OeuvreController::class, 'destroy'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.destroy');
    Route::get('/oeuvres/{oeuvre}/edit', [OeuvreController::class, 'edit'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.edit');
    Route::put('/oeuvres/{oeuvre}', [OeuvreController::class, 'update'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.update');
    Route::post('/oeuvres/{oeuvre}/avis', [OeuvreController::class, 'donnerAvis'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.avis');

    // ----- Salles -----
    Route::get('/salles/create', [SalleController::class, 'create'])->name('salles.create');
    Route::post('/salles', [SalleController::class, 'store'])->name('salles.store');
    Route::get('/salles/{salle}/edit', [SalleController::class, 'edit'])
        ->whereNumber('salle')
        ->name('salles.edit');
    Route::put('/salles/{salle}', [SalleController::class, 'update'])
        ->whereNumber('salle')
        ->name('salles.update');
    Route::delete('/salles/{salle}', [SalleController::class, 'destroy'])
        ->whereNumber('salle')
        ->name('salles.destroy');
    Route::patch('/salles/{salle}/entree', [SalleController::class, 'definirEntree'])
        ->whereNumber('salle')
        ->name('salles.definir-entree');
    Route::post('/salles/{salle}/suivantes', [SalleController::class, 'ajouterSuivante'])
        ->whereNumber('salle')
        ->name('salles.suivantes.store');
    Route::delete('/salles/{salle}/suivantes/{suivante}', [SalleController::class, 'retirerSuivante'])
        ->whereNumber(['salle', 'suivante'])
        ->name('salles.suivantes.destroy');
    Route::patch('/salles/{salle}/verrou', [SalleController::class, 'basculerVerrou'])
        ->whereNumber('salle')
        ->name('salles.verrou');

    // ----- Commentaires -----
    Route::post('/oeuvres/{oeuvre}/commentaires', [CommentaireController::class, 'store'])
        ->whereNumber('oeuvre')
        ->name('commentaires.store');
    Route::get('/commentaires/{commentaire}/edit', [CommentaireController::class, 'edit'])
        ->whereNumber('commentaire')
        ->name('commentaires.edit');
    Route::put('/commentaires/{commentaire}', [CommentaireController::class, 'update'])
        ->whereNumber('commentaire')
        ->name('commentaires.update');
    Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])
        ->whereNumber('commentaire')
        ->name('commentaires.destroy');

    // ----- Administration des tags (admin uniquement, vérifié par TagPolicy) -----
    Route::get('/admin/tags', [TagController::class, 'index'])->name('tags.index');
    Route::post('/admin/tags', [TagController::class, 'store'])->name('tags.store');
    Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit'])
        ->whereNumber('tag')
        ->name('tags.edit');
    Route::put('/admin/tags/{tag}', [TagController::class, 'update'])
        ->whereNumber('tag')
        ->name('tags.update');
    Route::delete('/admin/tags/{tag}', [TagController::class, 'destroy'])
        ->whereNumber('tag')
        ->name('tags.destroy');

    // ----- Exposer / retirer une oeuvre d'une salle -----
    Route::post('/oeuvres/{oeuvre}/exposition', [OeuvreController::class, 'exposer'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.exposer');
    Route::delete('/oeuvres/{oeuvre}/exposition', [OeuvreController::class, 'retirer'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.retirer');
});

Route::get('/salles', [SalleController::class, 'entree'])->name('salles.entree');
Route::get('/salles/{salle}', [SalleController::class, 'show'])
    ->whereNumber('salle')
    ->name('salles.show');

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');
Route::get('/oeuvres/{oeuvre}', [OeuvreController::class, 'show'])
    ->whereNumber('oeuvre')
    ->name('oeuvres.show');
