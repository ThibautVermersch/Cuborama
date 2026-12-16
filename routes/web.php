<?php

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
    Route::get('/oeuvres/create', [OeuvreController::class, 'create'])->name('oeuvres.create');
    Route::post('/oeuvres', [OeuvreController::class, 'store'])->name('oeuvres.store');
});
