<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = [
        'user_id',
        'ecole_id',
        'filiere_id',
        'genre',
        'date_naissance',
        'nationalite',
        'passeport_numero',
        'niveau_etudes',
        'dernier_diplome',
        'date_debut',
        'etablissement_origine',
        'moyenne_generale',
        'message',
        'test_langue',
        'score_langue',
        'source_financement',
        'budget_annuel',
        'besoin_bourse',
        'document',      // ✅ Ajouté
        'statut',
    ];

    public function ecole()
    {
        return $this->belongsTo(Ecole::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}