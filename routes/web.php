<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalleController;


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

Route::get('/salles', [SalleController::class, 'entree'])->name('salles.entree');
Route::get('/salles/{slug}', [SalleController::class, 'show'])->name('salles.show');
