<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = Filiere::all()->keyBy('code');

        $comptesBase = [
            [
                'matricule' => 'ADM-001',
                'name' => 'Administrateur ENEAM',
                'email' => 'admin@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
                'filiere_id' => null,
                'est_actif' => true,
            ],
            [
                'matricule' => 'VAL-001',
                'name' => 'Responsable Bibliothèque ENEAM',
                'email' => 'validateur@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'validateur',
                'filiere_id' => $filieres->get('IG')?->id,
                'est_actif' => true,
            ],
            [
                'matricule' => 'ETU-2026-001',
                'name' => 'Amina Dossou',
                'email' => 'amina.dossou@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'etudiant',
                'filiere_id' => $filieres->get('IG')?->id,
                'est_actif' => true,
            ],
            [
                'matricule' => 'ETU-2026-002',
                'name' => 'Jean-Luc Houngbedji',
                'email' => 'jl.houngbedji@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'etudiant',
                'filiere_id' => $filieres->get('GCO')?->id,
                'est_actif' => true,
            ],
        ];

        foreach ($comptesBase as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }

        // Encadreurs demandés + 2 autres encadreurs par filière / spécialité / DECOGEF
        $encadreursParCode = [
            'IG' => [
                ['matricule' => 'ENC-IG-01', 'name' => 'COMLAN Maurice', 'email' => 'maurice.comlan@eneam.uac.bj'],
                ['matricule' => 'ENC-IG-02', 'name' => 'ADJAVON Rodrigue', 'email' => 'rodrigue.adjavon@eneam.uac.bj'],
                ['matricule' => 'ENC-IG-03', 'name' => 'TOSSOU Nadège', 'email' => 'nadege.tossou@eneam.uac.bj'],
            ],
            'IG-AIP' => [
                ['matricule' => 'ENC-AIP-01', 'name' => 'COMLAN Maurice', 'email' => 'm.comlan.aip@eneam.uac.bj'],
                ['matricule' => 'ENC-AIP-02', 'name' => 'HOUNSOU Lionel', 'email' => 'lionel.hounsou@eneam.uac.bj'],
                ['matricule' => 'ENC-AIP-03', 'name' => 'KPODONOU Mireille', 'email' => 'mireille.kpodonou@eneam.uac.bj'],
            ],
            'IG-ARI' => [
                ['matricule' => 'ENC-ARI-01', 'name' => 'GNANHOUI Serge', 'email' => 'serge.gnanhoui@eneam.uac.bj'],
                ['matricule' => 'ENC-ARI-02', 'name' => 'ZINSOU Brice', 'email' => 'brice.zinsou@eneam.uac.bj'],
                ['matricule' => 'ENC-ARI-03', 'name' => 'AKPOVO Clarisse', 'email' => 'clarisse.akpovo@eneam.uac.bj'],
            ],
            'GFC' => [
                ['matricule' => 'ENC-GFC-01', 'name' => 'MEBOUNOU', 'email' => 'mebounou.gfc@eneam.uac.bj'],
                ['matricule' => 'ENC-GFC-02', 'name' => 'DOSSOU-YOVO Patrick', 'email' => 'patrick.dossouyovo@eneam.uac.bj'],
                ['matricule' => 'ENC-GFC-03', 'name' => 'GBEDJI Sylvie', 'email' => 'sylvie.gbedji@eneam.uac.bj'],
            ],
            'GCO' => [
                ['matricule' => 'ENC-GCO-01', 'name' => 'BIBLISS', 'email' => 'bibliss.gco@eneam.uac.bj'],
                ['matricule' => 'ENC-GCO-02', 'name' => 'ATTOLOU Romuald', 'email' => 'romuald.attolou@eneam.uac.bj'],
                ['matricule' => 'ENC-GCO-03', 'name' => 'SODJINOU Estelle', 'email' => 'estelle.sodjinou@eneam.uac.bj'],
            ],
            'GBA' => [
                ['matricule' => 'ENC-GBA-01', 'name' => 'AVOCE', 'email' => 'avoce.gba@eneam.uac.bj'],
                ['matricule' => 'ENC-GBA-02', 'name' => 'AHLONSOU Hermann', 'email' => 'hermann.ahlonsou@eneam.uac.bj'],
                ['matricule' => 'ENC-GBA-03', 'name' => 'DANSOU Carine', 'email' => 'carine.dansou@eneam.uac.bj'],
            ],
            'GBA-ASS' => [
                ['matricule' => 'ENC-ASS-01', 'name' => 'AVOCE', 'email' => 'avoce.ass@eneam.uac.bj'],
                ['matricule' => 'ENC-ASS-02', 'name' => 'KIKI Arnaud', 'email' => 'arnaud.kiki@eneam.uac.bj'],
                ['matricule' => 'ENC-ASS-03', 'name' => 'TCHIBOZO Pulchérie', 'email' => 'pulcherie.tchibozo@eneam.uac.bj'],
            ],
            'GBA-BIMF' => [
                ['matricule' => 'ENC-BIMF-01', 'name' => 'LOKOSSOU Théophile', 'email' => 'theophile.lokossou@eneam.uac.bj'],
                ['matricule' => 'ENC-BIMF-02', 'name' => 'ADEOTI Farid', 'email' => 'farid.adeoti@eneam.uac.bj'],
                ['matricule' => 'ENC-BIMF-03', 'name' => 'GBAGUIDI Solange', 'email' => 'solange.gbaguidi@eneam.uac.bj'],
            ],
            'GBA-MAF' => [
                ['matricule' => 'ENC-MAF-01', 'name' => 'TOGNON Wilfried', 'email' => 'wilfried.tognon@eneam.uac.bj'],
                ['matricule' => 'ENC-MAF-02', 'name' => 'METONOU Hugues', 'email' => 'hugues.metonou@eneam.uac.bj'],
                ['matricule' => 'ENC-MAF-03', 'name' => 'AHOUANDJINOU Larissa', 'email' => 'larissa.ahouandjinou@eneam.uac.bj'],
            ],
            'GRH' => [
                ['matricule' => 'ENC-GRH-01', 'name' => 'HOUNGBEDJI Gaston', 'email' => 'gaston.houngbedji@eneam.uac.bj'],
                ['matricule' => 'ENC-GRH-02', 'name' => 'SOSSOU Mireille', 'email' => 'mireille.sossou@eneam.uac.bj'],
                ['matricule' => 'ENC-GRH-03', 'name' => 'ADJOVI Thierry', 'email' => 'thierry.adjovi@eneam.uac.bj'],
            ],
            'GTL' => [
                ['matricule' => 'ENC-GTL-01', 'name' => 'AKUESON Yves', 'email' => 'yves.akueson@eneam.uac.bj'],
                ['matricule' => 'ENC-GTL-02', 'name' => 'BOKO Nadine', 'email' => 'nadine.boko@eneam.uac.bj'],
                ['matricule' => 'ENC-GTL-03', 'name' => 'HONFO Franck', 'email' => 'franck.honfo@eneam.uac.bj'],
            ],
            'PLAN' => [
                ['matricule' => 'ENC-PLAN-01', 'name' => 'AGBOESSI Martial', 'email' => 'martial.agboessi@eneam.uac.bj'],
                ['matricule' => 'ENC-PLAN-02', 'name' => 'KOUASSI Blandine', 'email' => 'blandine.kouassi@eneam.uac.bj'],
                ['matricule' => 'ENC-PLAN-03', 'name' => 'DEGBE Éric', 'email' => 'eric.degbe@eneam.uac.bj'],
            ],
            'STAT' => [
                ['matricule' => 'ENC-STAT-01', 'name' => 'AMOUSSOU Léonce', 'email' => 'leonce.amoussou@eneam.uac.bj'],
                ['matricule' => 'ENC-STAT-02', 'name' => 'FAGBEMI Prisca', 'email' => 'prisca.fagbemi@eneam.uac.bj'],
                ['matricule' => 'ENC-STAT-03', 'name' => 'HOUNVENOU Didier', 'email' => 'didier.hounvenou@eneam.uac.bj'],
            ],
            'DECOGEF' => [
                ['matricule' => 'ENC-DEC-01', 'name' => 'MEBOUNOU', 'email' => 'mebounou.decogef@eneam.uac.bj'],
                ['matricule' => 'ENC-DEC-02', 'name' => 'GBENOU Prosper', 'email' => 'prosper.gbenou@eneam.uac.bj'],
                ['matricule' => 'ENC-DEC-03', 'name' => 'DOSSOU Chantal', 'email' => 'chantal.dossou@eneam.uac.bj'],
            ],
        ];

        foreach ($encadreursParCode as $code => $listeEncadreurs) {
            $filiere = $filieres->get($code);
            if (! $filiere) {
                continue;
            }

            foreach ($listeEncadreurs as $enc) {
                User::updateOrCreate(
                    ['email' => $enc['email']],
                    [
                        'matricule' => $enc['matricule'],
                        'name' => $enc['name'],
                        'password' => Hash::make('Password123!'),
                        'role' => 'encadreur',
                        'filiere_id' => $filiere->id,
                        'est_actif' => true,
                    ]
                );
            }
        }
    }
}