<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'role',
        'two_factor_code',
        'two_factor_expires_at',
        'niveau_etudes',
        'domaine_souhaite',
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'     => 'datetime',
            'password'              => 'hashed',
            'two_factor_expires_at' => 'datetime',
        ];
    }

    /**
     * Nom complet
     */
    public function getNameAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    // ─── 2FA ──────────────────────────────────────────────────────────────────

    public function generateTwoFactorCode(): void
    {
        $this->two_factor_code       = rand(100000, 999999);
        $this->two_factor_expires_at = now()->addMinutes(10);
        $this->save();

        $this->notify(new \App\Notifications\TwoFactorCode());
    }

    public function validTwoFactorCode(string $code): bool
    {
        return $this->two_factor_code === $code
            && $this->two_factor_expires_at
            && now()->lt($this->two_factor_expires_at);
    }

    public function resetTwoFactorCode(): void
    {
        $this->two_factor_code       = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    public function sauvegardes()
    {
        return $this->hasMany(Sauvegarde::class);
    }

    public function messagesEnvoyes()
    {
        return $this->hasMany(Message::class, 'from_user_id');
    }

    public function messagesRecus()
    {
        return $this->hasMany(Message::class, 'to_user_id');
    }

    public function annonces()
    {
        return $this->hasMany(Annonce::class);
    }
}