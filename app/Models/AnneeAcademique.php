<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnneeAcademique extends Model
{
    use HasFactory;

    protected $table = 'annees_academiques';

    protected $fillable = [
        'libelle',
        'est_active',
    ];

    protected $casts = [
        'est_active' => 'boolean',
    ];

    public function memoires(): HasMany
    {
        return $this->hasMany(Memoire::class, 'annee_academique_id');
    }
}