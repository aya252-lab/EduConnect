<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filiere;
use App\Models\Ecole; // ou Universite selon ton modèle

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ila knti bghiti t-générer les filières de test (270 filières)
        $nomsFilieres = [
            'Cyber Security', 'Law', 'Medicine', 'Data Science', 
            'Marketing Digital', 'Business Administration', 'Software Engineering', 
            'Artificial Intelligence', 'Civil Engineering', 'Mechanical Engineering',
            'Finance', 'International Relations', 'Architecture', 'Graphic Design'
        ];

        // Khod ga3 les écoles li 3ndek f la base (Harvard, Stanford, MIT...)
        $ecoles = Ecole::all();

        if ($ecoles->isEmpty()) {
            // Créer les écoles de base si elles n'existent pas
            $harvard = Ecole::create(['nom' => 'Harvard University', 'ville' => 'Cambridge, MA']);
            $stanford = Ecole::create(['nom' => 'Stanford University', 'ville' => 'Stanford, CA']);
            $mit = Ecole::create(['nom' => 'MIT', 'ville' => 'Cambridge, MA']);
            $ecoles = collect([$harvard, $stanford, $mit]);
        }

        // Boucle bach n-وصلو l 270 filière perfectly
        $totalFilieresALancer = 270;
        $compteur = 0;

        while ($compteur < $totalFilieresALancer) {
            foreach ($ecoles as $ecole) {
                foreach ($nomsFilieres as $nom) {
                    if ($compteur >= $totalFilieresALancer) break 2;

                    // Bach maykounch nefss l-ism exact ghadi n-ziydo raqm (Suffixe) melli y-t3awdo
                    $suffixe = ($compteur > 14) ? ' - Group ' . ceil($compteur / 14) : '';

                    Filiere::create([
                        'nom' => $nom . $suffixe,
                        'ecole_id' => $ecole->id, // Rbat l-filière m3a l'école dyalha
                        // Ziyd ga3 les colonnes li 3ndek f la table (Ex: description, etc.)
                        'description' => "Programme complet disponible chez " . $ecole->nom,
                    ]);

                    $compteur++;
                }
            }
        }
    }
}