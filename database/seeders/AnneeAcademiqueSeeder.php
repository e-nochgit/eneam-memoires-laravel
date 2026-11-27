<?php

namespace Database\Seeders;

use App\Models\AnneeAcademique;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AnneeAcademiqueSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $anneeDebutCourante = $now->month >= 9 ? $now->year : $now->year - 1;

        $libellesValides = [];

        for ($annee = 2000; $annee <= $anneeDebutCourante; $annee++) {
            $libelle = $annee . '-' . ($annee + 1);
            $libellesValides[] = $libelle;
            $estActive = ($annee === $anneeDebutCourante);

            AnneeAcademique::updateOrCreate(
                ['libelle' => $libelle],
                ['est_active' => $estActive]
            );
        }

        // Supprime d'éventuelles années futures au-delà de l'année académique entamée
        AnneeAcademique::whereNotIn('libelle', $libellesValides)->delete();
    }
}