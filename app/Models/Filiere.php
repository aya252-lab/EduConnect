<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    // T-akkdi beli hadu huma li m-ktoubin nichan
    protected $fillable = ['nom_filiere', 'description', 'duree_etudes','ecole_id'];

    public function ecole()
    {
        return $this->belongsTo(Ecole::class);
    }
}