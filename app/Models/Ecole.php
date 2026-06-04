<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ecole extends Model
{
    use HasFactory;

    // Darouri had s-miyat i-kounou hna nichan kif l-Seeder
    protected $fillable = [
        'nom', 
        'ville',
        'etat', 
        'pays', 
        'frais_scolarite', 
        'taux_admission', 
        'description', 
        'image', 
        'nb_etudiants', 
        'site_web', 
    ];

    public function filieres()
    {
        return $this->hasMany(Filiere::class);
    }
}