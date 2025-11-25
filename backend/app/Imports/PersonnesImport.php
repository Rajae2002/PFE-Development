<?php
namespace App\Imports;

use App\Models\Personne;
use App\Models\Compte;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PersonnesImport implements ToModel, WithHeadingRow
{
    /**
     * Summary of model
     * @param array $row
     * @return Personne|null
     * it create a compte and perosnne and apprenant 
     * checkes if email alredy existed if yes skip it if not insert it
     */
    public function model(array $row)
    {
        // Skip if email already exists
        if (Compte::where('email', $row['adresse_e_mail'])->exists()) {
            return null;
        }

        // Create Personne
        $personne = Personne::create([
            'nom'           => $row['nom_en_lettres_latines'],
            'prenom'        => '', // you can split name here
            'adresse'       => $row['adresse_complete'],
            'telephone'     => $row['numero_de_telephone'],
            'dateNaissance' => $row['date_de_naissance'],
        ]);

        // Create Compte
        Compte::create([
            'email'       => $row['adresse_e_mail'],
            'motDePass'   => Hash::make("password123"),
            'role'        => 'apprenant',
            'personne_id' => $personne->id,
        ]);

        return $personne;
    }
}
