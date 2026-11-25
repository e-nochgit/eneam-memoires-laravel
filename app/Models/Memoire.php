<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Memoire extends Model
{
    use HasFactory;

    public const STATUT_SOUMIS = 'soumis';
    public const STATUT_EN_VERIFICATION = 'en_verification';
    public const STATUT_VALIDE = 'valide';
    public const STATUT_REJETE = 'rejete';

    protected $fillable = [
        'titre',
        'resume',
        'mots_cles',
        'fichier_pdf',
        'taille_octets',
        'statut',
        'motif_rejet',
        'date_embargo',
        'acces_restreint',
        'nb_vues',
        'etudiant_id',
        'encadreur_id',
        'validateur_id',
        'filiere_id',
        'annee_academique_id',
        'date_validation',
    ];

    protected $casts = [
        'taille_octets' => 'integer',
        'acces_restreint' => 'boolean',
        'nb_vues' => 'integer',
        'date_embargo' => 'date',
        'date_validation' => 'datetime',
    ];

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function encadreur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encadreur_id');
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeAcademique(): BelongsTo
    {
        return $this->belongsTo(AnneeAcademique::class, 'annee_academique_id');
    }

    public function historiqueValidations(): HasMany
    {
        return $this->hasMany(ValidationHistorique::class);
    }

    public function estSousEmbargo(): bool
    {
        return $this->date_embargo !== null && now()->startOfDay()->lt($this->date_embargo);
    }

    public function scopePublie(Builder $query): Builder
    {
        return $query
            ->where('statut', self::STATUT_VALIDE)
            ->where(function (Builder $q) {
                $q->whereNull('date_embargo')
                    ->orWhere('date_embargo', '<=', now()->toDateString());
            });
    }
}