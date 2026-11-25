<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'matricule',
        'name',
        'email',
        'password',
        'role',
        'filiere_id',
        'est_actif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'est_actif' => 'boolean',
        ];
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function memoiresRediges(): HasMany
    {
        return $this->hasMany(Memoire::class, 'etudiant_id');
    }

    public function memoiresEncadres(): HasMany
    {
        return $this->hasMany(Memoire::class, 'encadreur_id');
    }

    public function memoiresValides(): HasMany
    {
        return $this->hasMany(Memoire::class, 'validateur_id');
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}