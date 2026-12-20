<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            'Génie Logiciel',
            'Réseaux et Télécommunications',
            'Informatique de Gestion',
            'Comptabilité et Finance',
            'Marketing Digital',
        ];

        foreach ($filieres as $libelle) {
            Filiere::firstOrCreate(['libelle' => $libelle]);
        }
    }
}