<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'ref_agent', 'nom', 'prenom', 'telephone', 'fonction',
        'login', 'password', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime'];

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isDirecteur(): bool { return $this->role === 'directeur'; }
    public function isPersonnel(): bool { return $this->role === 'personnel'; }

    public function getFullNameAttribute(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }

    public function affectations()
    {
        return $this->hasMany(Affectation::class);
    }
}
