<?php

use App\Models\Commentaire;
use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('un visiteur non connecté est redirigé vers la connexion', function () {
    $this->get(route('profil.show'))->assertRedirect(route('login'));
    $this->get(route('profil.edit'))->assertRedirect(route('login'));
});

test('la page profil affiche les œuvres aimées, pas aimées et les commentaires', function () {
    $user = User::factory()->create();
    $salle = Salle::factory()->create();
    $aimee = Oeuvre::factory()->create(['salle_id' => $salle->id, 'nom' => 'Oeuvre aimée']);
    Oeuvre::factory()->create(['salle_id' => $salle->id, 'nom' => 'Oeuvre ignorée']);
    $user->oeuvresAimees()->attach($aimee);
    Commentaire::factory()->create([
        'user_id' => $user->id,
        'oeuvre_id' => $aimee->id,
        'titre' => 'Mon super commentaire',
    ]);

    $this->actingAs($user)
        ->get(route('profil.show'))
        ->assertOk()
        ->assertSeeInOrder(["Œuvres que j'aime (1)", 'Oeuvre aimée', 'pas aimées (1)', 'Oeuvre ignorée'])
        ->assertSee('Mon super commentaire')
        ->assertDontSee('Mes salles');
});

test('un commissaire voit les salles dont il a la charge', function () {
    $commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value]);
    Salle::factory()->create(['nom' => 'Salle du commissaire', 'commissaire_id' => $commissaire->id]);
    Salle::factory()->create(['nom' => 'Salle de quelqu\'un d\'autre']);

    $this->actingAs($commissaire)
        ->get(route('profil.show'))
        ->assertOk()
        ->assertSee('Mes salles (1)')
        ->assertSee('Salle du commissaire')
        ->assertDontSee('Salle de quelqu&#039;un d&#039;autre', false);
});

test('le formulaire de modification s\'affiche', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profil.edit'))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="_method" value="PUT"', false)
        ->assertSee($user->email);
});

test('l\'utilisateur peut modifier son nom et son avatar', function () {
    Storage::fake('public');
    $user = User::factory()->create(['avatar' => null]);

    $this->actingAs($user)
        ->from(route('profil.edit'))
        ->put(route('user-profile-information.update'), [
            'name' => 'Nouveau nom',
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ])
        ->assertRedirect(route('profil.edit'))
        ->assertSessionHasNoErrors();

    $user->refresh();
    expect($user->name)->toBe('Nouveau nom');
    Storage::disk('public')->assertExists($user->avatar);
});

test('un avatar qui n\'est pas une image est refusé', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('profil.edit'))
        ->put(route('user-profile-information.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf'),
        ])
        ->assertRedirect(route('profil.edit'))
        ->assertSessionHasErrorsIn('updateProfileInformation', 'avatar');
});
