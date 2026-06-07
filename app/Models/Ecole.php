<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecole extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'ville',
        'etat',          // ✅ Ajouté
        'pays',
        'image',
        'frais_scolarite',
        'taux_admission',
        'nb_etudiants',
        'nb_diplomes',
        'site_web',
        'conditions',
    ];

    public function filieres()
    {
        return $this->hasMany(Filiere::class);
    }
}