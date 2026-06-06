<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }
    public function messagesEnvoyes()
{
    return $this->hasMany(Message::class, 'from_user_id');
}

     public function messagesRecus()
{
     return $this->hasMany(Message::class, 'to_user_id');
}

}