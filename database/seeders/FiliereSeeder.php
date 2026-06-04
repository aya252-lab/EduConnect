<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filiere;
use App\Models\Ecole;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            'Data Science',
            'Art & Design',
            'Marketing Digital',
            'Bio-Medical',
            'Cyber Security',
            'Business Administration',
            'Computer Science',
            'International Relations',
            'Law',
            'Medicine',
        ];

        $ecoles = Ecole::all();

        foreach ($ecoles as $ecole) {
            foreach ($filieres as $nom) {
                Filiere::create([
                    'nom_filiere' => $nom,
                    'ecole_id'    => $ecole->id,
                ]);
            }
        }
    }
}