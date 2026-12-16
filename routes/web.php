<?php

use App\Http\Controllers\ProfilController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OeuvreController;


Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/modifier', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::get('/oeuvres/create', [OeuvreController::class, 'create'])->name('oeuvres.create');
    Route::post('/oeuvres', [OeuvreController::class, 'store'])->name('oeuvres.store');
    Route::delete('/oeuvres/{oeuvre}', [OeuvreController::class, 'destroy'])
        ->whereNumber('oeuvre')
        ->name('oeuvres.destroy');
});

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');
Route::get('/oeuvres/{oeuvre}', [OeuvreController::class, 'show'])
    ->whereNumber('oeuvre')
    ->name('oeuvres.show');