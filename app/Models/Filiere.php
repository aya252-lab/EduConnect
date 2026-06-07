<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    protected $fillable = [
        'nom_filiere',
        'description',
        'duree_etudes',
        'ecole_id',
        'domaine',          // ✅ Ajouté
        'frais_scolarite',  // ✅ Ajouté
        'is_active',        // ✅ Ajouté
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function ecole()
    {
        return $this->belongsTo(Ecole::class);
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    public function sauvegardes()
    {
        return $this->hasMany(Sauvegarde::class);
    }
}