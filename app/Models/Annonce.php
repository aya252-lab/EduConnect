<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    protected $fillable = [
        'user_id',
        'titre',
        'contenu',
        'type',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}