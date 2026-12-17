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
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
        Gate::allows('gererParcours', $salle);
        $salle->load(['oeuvres', 'suivantes', 'precedentes']);

        $sallesAjoutables = Gate::allows('update', $salle)
            ? Salle::where('id', '!=', $salle->id)
                ->whereNotIn('id', $salle->suivantes->pluck('id'))
                ->orderBy('nom')
                ->get()
            : collect();

        return view('salles.show', [
            'title'            => $salle->nom,
            'salle'            => $salle,
            'sallesAjoutables' => $sallesAjoutables,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Salle::class);
        return view('salles.create', [
            'title'        => 'Créer une salle',
            'salles' => Salle::orderBy('nom')->get(),
            'oeuvresLibres' => Oeuvre::whereNull('salle_id')->orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Salle::class);
        // 1. Œuvres cochées dans le formulaire (on ne garde que les ids valides)
        $cochees = collect($request->input('oeuvres', []))
            ->filter(fn ($o, $id) => is_numeric($id) && is_array($o) && ! empty($o['ajouter']))
            ->keys()
            ->map(fn ($id) => (int) $id);

        // 2. Règles de base
        $regles = [
            'nom'         => ['required', 'string', 'max:100'],
            'theme'       => ['required', 'string', 'max:50'],
            'dimension'   => ['nullable', Rule::in(array_keys(Salle::DIMENSIONS))],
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
                'dimension'   => $donnees['dimension'] ?? null,
                'description' => $donnees['description'],
                'plan_url'    => $chemin,   // chemin relatif, comme les images des œuvres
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
        $salle->entree = false;
        $salle->commissaire_id = $request->user()->id;   // le créateur devient propriétaire
        $salle->editable = true;                          // modifiable par son commissaire dès la création
        $salle->save();

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'La salle « ' . $salle->nom . ' » a été créée.');
    }

    /**
     * Formulaire de modification : GET /salles/{salle}/edit
     */
    public function edit(Salle $salle): View
    {
        Gate::authorize('update', $salle);

        $salle->load(['suivantes', 'oeuvres']);

        return view('salles.edit', [
            'title'              => 'Modifier la salle ' . $salle->nom,
            'salle'              => $salle,
            // toutes les salles sauf celle-ci (une salle ne peut pas être sa propre suivante)
            'salles' => Salle::where('id', '!=', $salle->id)->orderBy('nom')->get(),
            // œuvres de cette salle + œuvres libres
            'oeuvresDisponibles' => Oeuvre::whereNull('salle_id')
                ->orWhere('salle_id', $salle->id)
                ->orderBy('nom')
                ->get(),
        ]);
    }

    /**
     * Enregistrement : PUT /salles/{salle}
     */
    public function update(Request $request, Salle $salle): RedirectResponse
    {
        Gate::authorize('update', $salle);

        // 1. Œuvres cochées dans le formulaire
        $cochees = collect($request->input('oeuvres', []))
            ->filter(fn ($o, $id) => is_numeric($id) && is_array($o) && ! empty($o['ajouter']))
            ->keys()
            ->map(fn ($id) => (int) $id);

        // 2. Règles de base (le plan n'est plus obligatoire)
        $regles = [
            'nom'         => ['required', 'string', 'max:100'],
            'theme'       => ['required', 'string', 'max:50'],
            'dimension'   => ['nullable', Rule::in(array_keys(Salle::DIMENSIONS))],
            'description' => ['required', 'string'],
            'plan'        => ['nullable', 'image', 'max:5120'],
            'suivantes'   => ['nullable', 'array'],
            'suivantes.*' => ['integer', 'exists:salles,id', Rule::notIn([$salle->id])],
        ];

        // 3. Coordonnées obligatoires pour les œuvres cochées
        $attributs = [];
        foreach ($cochees as $id) {
            $regles["oeuvres.$id.coord_x"] = ['required', 'integer', 'min:0'];
            $regles["oeuvres.$id.coord_y"] = ['required', 'integer', 'min:0'];
            $attributs["oeuvres.$id.coord_x"] = "coordonnée X de l'œuvre n°$id";
            $attributs["oeuvres.$id.coord_y"] = "coordonnée Y de l'œuvre n°$id";
        }

        $donnees = $request->validate($regles, [], $attributs);

        $ancienPlan = $salle->cheminPlan();

        // 4. Tout est enregistré ensemble, ou rien
        DB::transaction(function () use ($request, $donnees, $cochees, $salle) {

            // Les œuvres cochées doivent être libres ou déjà dans cette salle
            $autorisees = Oeuvre::where(fn ($q) => $q->whereNull('salle_id')->orWhere('salle_id', $salle->id))
                ->whereIn('id', $cochees)
                ->lockForUpdate()
                ->pluck('id');

            if ($autorisees->count() !== $cochees->count()) {
                throw ValidationException::withMessages([
                    'oeuvres' => "Une des œuvres choisies n'est plus disponible.",
                ]);
            }

            $salle->fill([
                'nom'         => $donnees['nom'],
                'theme'       => $donnees['theme'],
                'dimension'   => $donnees['dimension'] ?? null,
                'description' => $donnees['description'],
            ]);

            if ($request->hasFile('plan')) {
                $chemin = $request->file('plan')->store('plans', 'public');
                $salle->plan_url = $chemin;
            }

            $salle->save();

            $salle->suivantes()->sync($donnees['suivantes'] ?? []);

            // Œuvres retirées : elles n'ont plus de salle, donc plus de coordonnées
            Oeuvre::where('salle_id', $salle->id)
                ->whereNotIn('id', $cochees)
                ->update(['salle_id' => null, 'coord_x' => null, 'coord_y' => null]);

            // Œuvres cochées : on les rattache (ou on met à jour leur position)
            foreach ($cochees as $id) {
                Oeuvre::whereKey($id)->update([
                    'salle_id' => $salle->id,
                    'coord_x'  => $donnees['oeuvres'][$id]['coord_x'],
                    'coord_y'  => $donnees['oeuvres'][$id]['coord_y'],
                ]);
            }
        });

        // 5. Ancien plan supprimé seulement si un nouveau l'a remplacé
        // (seuls les plans envoyés par le formulaire, dans "plans/", sont effacés :
        //  les images de démo sont partagées entre plusieurs salles)
        if ($request->hasFile('plan') && Str::startsWith($ancienPlan, 'plans/')) {
            Storage::disk('public')->delete($ancienPlan);
        }

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'La salle « ' . $salle->nom . ' » a été modifiée.');
    }

    public function destroy(Salle $salle): RedirectResponse
    {
        Gate::authorize('delete', $salle);

        // La salle d'entrée est unique et indispensable : sans elle, plus de visite possible
        if ($salle->entree) {
            return redirect()
                ->route('salles.show', $salle)
                ->with('erreur', "La salle d'entrée ne peut pas être supprimée.");
        }

        $nom = $salle->nom;
        $cheminPlan = $salle->cheminPlan();

        DB::transaction(function () use ($salle) {
            // Les œuvres ne sont pas supprimées : elles redeviennent libres
            Oeuvre::where('salle_id', $salle->id)
                ->update(['salle_id' => null, 'coord_x' => null, 'coord_y' => null]);

            // Parcours : liens vers les salles suivantes, puis liens des salles qui menaient ici
            $salle->suivantes()->detach();
            DB::table('parcours')->where('salle_suivante_id', $salle->id)->delete();

            $salle->delete();
        });

        // Le fichier du plan n'est effacé qu'une fois la suppression réussie
        if (Str::startsWith($cheminPlan, 'plans/')) {
            Storage::disk('public')->delete($cheminPlan);
        }

        return redirect()
            ->route('salles.entree')
            ->with('success', 'La salle « ' . $nom . ' » a été supprimée.');
    }

    /**
     * Désigne cette salle comme salle d'entrée : PATCH /salles/{salle}/entree
     */
    public function definirEntree(Salle $salle): RedirectResponse
    {
        Gate::authorize('update', $salle);

        if ($salle->entree) {
            return redirect()
                ->route('salles.show', $salle)
                ->with('success', 'Cette salle est déjà la salle d\'entrée.');
        }

        DB::transaction(function () use ($salle) {
            // 1. On désactive l'ancienne entrée (verrouillée pendant la transaction)
            Salle::entree()->lockForUpdate()->update(['entree' => false]);

            // 2. On active la nouvelle
            $salle->entree = true;   // pas dans $fillable : assigné explicitement
            $salle->save();
        });

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'La salle « ' . $salle->nom . ' » est maintenant la salle d\'entrée.');
    }

    /**
     * Ajoute une salle suivante : POST /salles/{salle}/suivantes
     */
    public function ajouterSuivante(Request $request, Salle $salle): RedirectResponse
    {
        Gate::authorize('gerer-parcours', $salle);

        $donnees = $request->validate([
            'suivante_id' => ['required', 'integer', 'exists:salles,id', Rule::notIn([$salle->id])],
        ], [
            'suivante_id.required' => 'Choisissez une salle.',
            'suivante_id.exists'   => 'Cette salle n\'existe pas.',
            'suivante_id.not_in'   => 'Une salle ne peut pas être sa propre suivante.',
        ]);

        $salle->suivantes()->syncWithoutDetaching([$donnees['suivante_id']]);

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'Le lien a été ajouté au parcours.');
    }

    /**
     * Retire une salle suivante : DELETE /salles/{salle}/suivantes/{suivante}
     */
    public function retirerSuivante(Salle $salle, Salle $suivante): RedirectResponse
    {
        Gate::authorize('gerer-parcours', $salle);

        $salle->suivantes()->detach($suivante->id);

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'Le lien a été retiré du parcours.');
    }

    /**
     * Verrouille ou déverrouille une salle : PATCH /salles/{salle}/verrou
     */
    public function basculerVerrou(Salle $salle): RedirectResponse
    {
        Gate::authorize('verrouiller', $salle);

        $salle->editable = ! $salle->editable;   // pas dans $fillable : assigné explicitement
        $salle->save();

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', $salle->editable
                ? 'La salle est déverrouillée : son commissaire peut la modifier.'
                : 'La salle est verrouillée : son commissaire ne peut plus la modifier.');
    }
}
