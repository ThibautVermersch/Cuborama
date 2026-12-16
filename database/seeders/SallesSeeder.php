<?php

namespace Database\Seeders;

use App\Models\Exposition;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SallesSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        // Les 4 premières salles sont confiées au commissaire créé par UserSeeder.
        $commissaire = User::where('role', Role::COMMISSAIRE->value)->first();
        Salle::factory(4)->create(['commissaire_id' => $commissaire?->id]);
        Salle::factory()->create([
            'nom' => 'Outdoor',
            'theme' => 'Libre',
            'description' => '<p>Salle réservée aux visiteurs qui souhaitent faire connaitre de nouveaux artistes...</p>'
        ]);
    }
}
