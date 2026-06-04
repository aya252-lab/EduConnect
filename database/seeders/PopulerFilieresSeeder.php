<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ecole;
use App\Models\Filiere;

class PopulerFilieresSeeder extends Seeder
{
    public function run()
    {
        // 1. Kan-jibou ga3 l-écoles li déjà 3ndk f la base (dik 100 école)
        $ecoles = Ecole::all();

        if ($ecoles->isEmpty()) {
            $this->command->info("Khass tkon 3ndk ecoles f la base de données hya l-ola!");
            return;
        }

        // 2. Layssa dyal smiyat les filières li gha n-wz3o 3la l-écoles
        $smiyatFilieres = [
            'Cyber Security', 'Law', 'Medicine', 'Data Science', 
            'Marketing Digital', 'Business Administration', 'Génie Civil', 
            'Intelligence Artificielle', 'Architecture', 'Finance & Comptabilité'
        ];

        // 3. Boucle bach n-creer mofmo3e dyal 270 filière m-wz3a 3la l-écoles randomly
        for ($i = 0; $i < 270; $i++) {
            Filiere::create([
                'nom' => $smiyatFilieres[array_rand($smiyatFilieres)],
                'ecole_id' => $ecoles->random()->id // Kay-lyankiha m3a école arbitrary mn dik 100 li 3ndk
            ]);
        }

        $this->command->info("T-creerat 270 filière perfectly!");
    }
}