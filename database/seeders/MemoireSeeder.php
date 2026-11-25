<?php

namespace Database\Seeders;

use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use App\Models\ValidationHistorique;
use Illuminate\Database\Seeder;

class MemoireSeeder extends Seeder
{
    public function run(): void
    {
        $ig = Filiere::where('code', 'IG')->first();
        $gc = Filiere::where('code', 'GC')->first();
        $anneeActive = AnneeAcademique::where('libelle', '2025-2026')->first();

        $etudiant1 = User::where('email', 'amina.dossou@eneam.uac.bj')->first();
        $etudiant2 = User::where('email', 'jl.houngbedji@eneam.uac.bj')->first();
        $encadreur = User::where('email', 'encadreur.ig@eneam.uac.bj')->first();
        $validateur = User::where('email', 'validateur@eneam.uac.bj')->first();

        if (! $ig || ! $gc || ! $anneeActive || ! $etudiant1 || ! $etudiant2 || ! $encadreur || ! $validateur) {
            return;
        }

        $memoireValide = Memoire::firstOrCreate(
            ['titre' => 'Système de gestion des archives académiques à l\'ENEAM'],
            [
                'resume' => 'Conception et réalisation d\'une bibliothèque numérique facilitant le dépôt, la validation et la consultation sécurisée des mémoires.',
                'mots_cles' => 'laravel, bibliotheque numerique, archives, eneam',
                'fichier_pdf' => 'private/memoires/exemple-archives-eneam.pdf',
                'taille_octets' => 1048576,
                'statut' => Memoire::STATUT_VALIDE,
                'motif_rejet' => null,
                'date_embargo' => null,
                'acces_restreint' => false,
                'nb_vues' => 24,
                'etudiant_id' => $etudiant1->id,
                'encadreur_id' => $encadreur->id,
                'validateur_id' => $validateur->id,
                'filiere_id' => $ig->id,
                'annee_academique_id' => $anneeActive->id,
                'date_validation' => now()->subDays(5),
            ]
        );

        ValidationHistorique::firstOrCreate(
            [
                'memoire_id' => $memoireValide->id,
                'nouveau_statut' => Memoire::STATUT_VALIDE,
            ],
            [
                'acteur_id' => $validateur->id,
                'ancien_statut' => Memoire::STATUT_EN_VERIFICATION,
                'commentaire' => 'Mémoire conforme aux normes de présentation de l\'ENEAM.',
            ]
        );

        Memoire::firstOrCreate(
            ['titre' => 'Stratégie digitale de fidélisation client dans le commerce local'],
            [
                'resume' => 'Étude des leviers numériques de fidélisation pour les entreprises commerciales à Cotonou et environs.',
                'mots_cles' => 'marketing digital, fidelisation, commerce, relation client',
                'fichier_pdf' => 'private/memoires/exemple-commerce-local.pdf',
                'taille_octets' => 850000,
                'statut' => Memoire::STATUT_SOUMIS,
                'motif_rejet' => null,
                'date_embargo' => now()->addMonths(6)->toDateString(),
                'acces_restreint' => true,
                'nb_vues' => 0,
                'etudiant_id' => $etudiant2->id,
                'encadreur_id' => $encadreur->id,
                'validateur_id' => null,
                'filiere_id' => $gc->id,
                'annee_academique_id' => $anneeActive->id,
                'date_validation' => null,
            ]
        );
    }
}