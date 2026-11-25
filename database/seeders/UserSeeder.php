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
        $ig = Filiere::where('code', 'IG')->first();
        $gc = Filiere::where('code', 'GC')->first();

        $users = [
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
                'filiere_id' => $ig?->id,
                'est_actif' => true,
            ],
            [
                'matricule' => 'ENC-001',
                'name' => 'Dr Koffi Mensah',
                'email' => 'encadreur.ig@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'encadreur',
                'filiere_id' => $ig?->id,
                'est_actif' => true,
            ],
            [
                'matricule' => 'ETU-2026-001',
                'name' => 'Amina Dossou',
                'email' => 'amina.dossou@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'etudiant',
                'filiere_id' => $ig?->id,
                'est_actif' => true,
            ],
            [
                'matricule' => 'ETU-2026-002',
                'name' => 'Jean-Luc Houngbedji',
                'email' => 'jl.houngbedji@eneam.uac.bj',
                'password' => Hash::make('Password123!'),
                'role' => 'etudiant',
                'filiere_id' => $gc?->id,
                'est_actif' => true,
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}