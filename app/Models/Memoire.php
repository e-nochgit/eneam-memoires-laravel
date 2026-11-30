<?php

namespace App\Models;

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
        'telechargement_autorise',
        'etudiant_id',
        'encadreur_id',
        'filiere_id',
        'annee_academique_id',
        'validateur_id',
        'date_validation',
    ];

    protected function casts(): array
    {
        return [
            'date_embargo' => 'date',
            'date_validation' => 'datetime',
            'acces_restreint' => 'boolean',
            'telechargement_autorise' => 'boolean',
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function encadreur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encadreur_id');
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeAcademique(): BelongsTo
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function historiqueValidations(): HasMany
    {
        return $this->hasMany(ValidationHistorique::class);
    }

    public function peutEtreConsultePar(User $user): bool
    {
        if (in_array($user->role, ['admin', 'validateur'], true)) {
            return true;
        }

        if ($user->role === 'encadreur' && (int) $user->filiere_id === (int) $this->filiere_id) {
            return true;
        }

        if ((int) $user->id === (int) $this->etudiant_id) {
            return true;
        }

        return $this->statut === self::STATUT_VALIDE
            && ! $this->acces_restreint
            && ($this->date_embargo === null || $this->date_embargo->lte(now()->startOfDay()));
    }

    public function peutEtreTelechargePar(User $user): bool
    {
        if (in_array($user->role, ['admin', 'validateur'], true)) {
            return true;
        }

        if ($user->role === 'encadreur' && (int) $user->filiere_id === (int) $this->filiere_id) {
            return true;
        }

        if ((int) $user->id === (int) $this->etudiant_id) {
            return true;
        }

        return $this->peutEtreConsultePar($user) && $this->telechargement_autorise;
    }
}