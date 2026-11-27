<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            // 8 filières principales de l'ENEAM
            [
                'code' => 'IG',
                'nom' => 'Informatique de Gestion',
                'description' => 'Filière Informatique de Gestion (spécialités : AIP, ARI).',
                'est_active' => true,
            ],
            [
                'code' => 'GFC',
                'nom' => 'Gestion Financière et Comptable',
                'description' => 'Filière Gestion Financière et Comptable.',
                'est_active' => true,
            ],
            [
                'code' => 'GCO',
                'nom' => 'Gestion Commerciale',
                'description' => 'Filière Gestion Commerciale.',
                'est_active' => true,
            ],
            [
                'code' => 'GBA',
                'nom' => 'Gestion des Banques et Assurances',
                'description' => 'Filière Gestion des Banques et Assurances (spécialités : ASS, BIMF, MAF).',
                'est_active' => true,
            ],
            [
                'code' => 'GRH',
                'nom' => 'Gestion des Ressources Humaines',
                'description' => 'Filière Gestion des Ressources Humaines.',
                'est_active' => true,
            ],
            [
                'code' => 'GTL',
                'nom' => 'Gestion des Transports et Logistique',
                'description' => 'Filière Gestion des Transports et Logistique.',
                'est_active' => true,
            ],
            [
                'code' => 'PLAN',
                'nom' => 'Planification',
                'description' => 'Filière Planification.',
                'est_active' => true,
            ],
            [
                'code' => 'STAT',
                'nom' => 'Statistique',
                'description' => 'Filière Statistique.',
                'est_active' => true,
            ],

            // Formation distincte DECOGEF
            [
                'code' => 'DECOGEF',
                'nom' => 'Diplôme d\'Études de Comptabilité et de Gestion Financière',
                'description' => 'Formation distincte DECOGEF.',
                'est_active' => true,
            ],

            // Spécialités rattachées à IG
            [
                'code' => 'IG-AIP',
                'nom' => 'IG - Analyse Informatique et Programmation (AIP)',
                'description' => 'Spécialité AIP de la filière Informatique de Gestion (IG).',
                'est_active' => true,
            ],
            [
                'code' => 'IG-ARI',
                'nom' => 'IG - Administration des Réseaux Informatiques (ARI)',
                'description' => 'Spécialité ARI de la filière Informatique de Gestion (IG).',
                'est_active' => true,
            ],

            // Spécialités rattachées à GBA
            [
                'code' => 'GBA-ASS',
                'nom' => 'GBA - Assurance (ASS)',
                'description' => 'Spécialité ASS de la filière Gestion des Banques et Assurances (GBA).',
                'est_active' => true,
            ],
            [
                'code' => 'GBA-BIMF',
                'nom' => 'GBA - Banque et Institutions de Microfinance (BIMF)',
                'description' => 'Spécialité BIMF de la filière Gestion des Banques et Assurances (GBA).',
                'est_active' => true,
            ],
            [
                'code' => 'GBA-MAF',
                'nom' => 'GBA - Marchés et Affaires Financières (MAF)',
                'description' => 'Spécialité MAF de la filière Gestion des Banques et Assurances (GBA).',
                'est_active' => true,
            ],
        ];

        $codesAutorises = array_column($filieres, 'code');

        // Retire les anciennes filières qui ne font pas partie de la liste
        Filiere::whereNotIn('code', $codesAutorises)->delete();

        foreach ($filieres as $filiere) {
            Filiere::updateOrCreate(
                ['code' => $filiere['code']],
                [
                    'nom' => $filiere['nom'],
                    'description' => $filiere['description'],
                    'est_active' => $filiere['est_active'],
                ]
            );
        }
    }
}