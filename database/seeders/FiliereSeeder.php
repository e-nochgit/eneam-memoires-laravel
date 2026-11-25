<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['code' => 'IG', 'nom' => 'Informatique de Gestion', 'description' => 'Systèmes d\'information, génie logiciel et gestion des données.'],
            ['code' => 'GC', 'nom' => 'Gestion Commerciale', 'description' => 'Marketing, commerce et relation client.'],
            ['code' => 'MP', 'nom' => 'Management des Projets', 'description' => 'Planification, exécution et suivi de projets.'],
            ['code' => 'GRH', 'nom' => 'Gestion des Ressources Humaines', 'description' => 'Gestion du personnel, recrutement et organisation.'],
        ];

        foreach ($filieres as $filiere) {
            Filiere::firstOrCreate(
                ['code' => $filiere['code']],
                [
                    'nom' => $filiere['nom'],
                    'description' => $filiere['description'],
                    'est_active' => true,
                ]
            );
        }
    }
}