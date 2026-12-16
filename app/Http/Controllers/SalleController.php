<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use App\Models\Oeuvre;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SalleController extends Controller
{
    /**
     * Salle d'entrée : GET /salles
     * C'est la salle marquée entree = true.
     */
    public function entree(): View
    {
        return $this->show(Salle::entree()->firstOrFail());
    }

    /**
     * Une salle quelconque : GET /salles/{salle}
     * Laravel retrouve la salle grâce à son id (404 si elle n'existe pas).
     */
    public function show(Salle $salle): View
    {
        $salle->load(['oeuvres', 'suivantes']);

        return view('salles.show', [
            'title' => $salle->nom,
            'salle' => $salle,
        ]);
    }

    public function create(): View
    {
        return view('salles.create', [
            'title'        => 'Créer une salle',
            'salles'       => Salle::orderBy('nom')->get(),
            'oeuvresLibres' => Oeuvre::whereNull('salle_id')->orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Œuvres cochées dans le formulaire (on ne garde que les ids valides)
        $cochees = collect($request->input('oeuvres', []))
            ->filter(fn ($o, $id) => is_numeric($id) && is_array($o) && ! empty($o['ajouter']))
            ->keys()
            ->map(fn ($id) => (int) $id);

        // 2. Règles de base
        $regles = [
            'nom'         => ['required', 'string', 'max:100'],
            'theme'       => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'plan'        => ['required', 'image', 'max:5120'],
            'suivantes'   => ['nullable', 'array'],
            'suivantes.*' => ['integer', 'exists:salles,id'],
        ];

        // 3. Coordonnées obligatoires, mais seulement pour les œuvres cochées
        $attributs = [];
        foreach ($cochees as $id) {
            $regles["oeuvres.$id.coord_x"] = ['required', 'integer', 'min:0'];
            $regles["oeuvres.$id.coord_y"] = ['required', 'integer', 'min:0'];
            $attributs["oeuvres.$id.coord_x"] = "coordonnée X de l'œuvre n°$id";
            $attributs["oeuvres.$id.coord_y"] = "coordonnée Y de l'œuvre n°$id";
        }

        $donnees = $request->validate($regles, [], $attributs);

        // 4. Tout est enregistré ensemble, ou rien
        $salle = DB::transaction(function () use ($request, $donnees, $cochees) {

            // Les œuvres doivent toujours être libres (verrouillées pendant la transaction)
            $libres = Oeuvre::whereNull('salle_id')
                ->whereIn('id', $cochees)
                ->lockForUpdate()
                ->pluck('id');

            if ($libres->count() !== $cochees->count()) {
                throw ValidationException::withMessages([
                    'oeuvres' => "Une des œuvres choisies n'est plus disponible.",
                ]);
            }

            $chemin = $request->file('plan')->store('plans', 'public');

            $salle = new Salle([
                'nom'         => $donnees['nom'],
                'theme'       => $donnees['theme'],
                'description' => $donnees['description'],
                'plan_url'    => Storage::url($chemin),
            ]);
            $salle->entree = false;   // la salle d'entrée est unique, elle n'est jamais créée ici
            $salle->save();

            $salle->suivantes()->sync($donnees['suivantes'] ?? []);

            foreach ($cochees as $id) {
                Oeuvre::whereKey($id)->update([
                    'salle_id' => $salle->id,
                    'coord_x'  => $donnees['oeuvres'][$id]['coord_x'],
                    'coord_y'  => $donnees['oeuvres'][$id]['coord_y'],
                ]);
            }

            return $salle;
        });

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'La salle « ' . $salle->nom . ' » a été créée.');
    }
}
