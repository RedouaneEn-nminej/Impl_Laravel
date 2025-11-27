<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Homework;
use Illuminate\Database\Seeder;

class HomeworkSeeder extends Seeder
{
    /**
     * Crée des devoirs de test avec différentes configurations
     */
    public function run(): void
    {
        // Récupérer tous les professeurs
        $professors = User::where('role', 'professor')->get();

        foreach ($professors as $professor) {
            // Créer 2 devoirs normaux pour chaque professeur
            Homework::factory()
                ->count(2)
                ->forProfessor($professor->id)
                ->create();

            // Créer 1 devoir urgent pour chaque professeur
            Homework::factory()
                ->urgent()
                ->forProfessor($professor->id)
                ->create();

            // Créer 1 devoir à long terme pour chaque professeur
            Homework::factory()
                ->farDue()
                ->forProfessor($professor->id)
                ->create();
        }
    }
}