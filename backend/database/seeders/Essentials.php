<?php

namespace Database\Seeders;


use App\Models\SystemSettings;
use Illuminate\Database\Seeder;
use App\Models\Personne;
use App\Models\Personnel;
use App\Models\Admin;
use App\Models\Compte;
use Illuminate\Support\Facades\Hash;

class Essentials extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // the progenitor
        // 1. Créer une personne
        $personne = Personne::create([
            'nom' => 'Admin',
            'prenom' => 'User',
            'adresse' => '123 Rue Admin',
            'telephone' => '0600000000',
            'dateNaissance' => '1990-01-01',
        ]);

        // 2. Créer un personnel
        $personnel = Personnel::create([
            'id' => $personne->id,
            'poste' => 'admin',
            // autres colonnes de Personnel si besoin
        ]);

        // 3. Créer un admin
        Admin::create([
            'id' => $personnel->id,
        ]);

        // 4. Créer un compte pour l'admin
        Compte::create([
            'email' => 'admin@example.com',
            'motDePass' => Hash::make('password123'), // Hache bien le mot de passe
            'role' => 'admin',
            'personne_id' => $personne->id,
        ]);


        //System settings
        SystemSettings::create(
            [
                'id' => 1,
                'title'   => 'Mode de maintenance',
                'description' => 'main flag for maintenance mode',
                'enabled'   => false,
                'start_at'  => null,
                'end_at'    => null,
            ]

        );



    }
}
