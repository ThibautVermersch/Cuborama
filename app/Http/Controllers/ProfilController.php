<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Page personnelle de l'utilisateur connecté : œuvres aimées / pas aimées,
     * commentaires postés et, pour un commissaire, les salles dont il a la charge.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        $oeuvresAimees = $user->oeuvresAimees()->orderBy('nom')->get();

        return view('profil.show', [
            'user' => $user,
            'oeuvresAimees' => $oeuvresAimees,
            'oeuvresPasAimees' => Oeuvre::whereNotIn('id', $oeuvresAimees->pluck('id'))
                ->orderBy('nom')
                ->get(),
            'commentaires' => $user->commentaires()->with('oeuvre')->latest()->get(),
            'salles' => $user->isCommissaire()
                ? $user->salles()->withCount('oeuvres')->orderBy('nom')->get()
                : collect(),
        ]);
    }

    /**
     * Formulaire de modification du profil. La mise à jour est faite par les
     * routes Fortify (user-profile-information.update et user-password.update).
     */
    public function edit(Request $request): View
    {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }
}
