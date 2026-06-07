<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class University extends Model
{
    use HasFactory;

    // 1. Indique les colonnes que Laravel a le droit de manipuler
    protected $fillable = [
        'name', 
        'city', 
        'description', // si tu en as une
        'country'      // si tu en as une
    ];

    // 2. Si ta table dans la base de données ne s'appelle pas "universities" 
    // au pluriel, tu dois préciser le nom ici :
    // protected $table = 'nom_de_ta_table';
}