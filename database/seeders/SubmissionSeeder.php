<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Homework;
use App\Models\Submission;
use Illuminate\Database\Seeder;

class SubmissionSeeder extends Seeder
{
    /**
     * Crée des soumissions de test pour les devoirs existants
     */
    public function run(): void
    {
        // Récupérer tous les devoirs
        $homeworks = Homework::all();
        
        // Récupérer tous les étudiants
        $students = User::where('role', 'student')->get();

        foreach ($homeworks as $homework) {
            // Pour chaque devoir, créer des soumissions pour quelques étudiants aléatoires
            $randomStudents = $students->random(rand(2, 5));
            
            foreach ($randomStudents as $student) {
                // 70% de chance d'avoir une soumission à temps
                if (rand(1, 10) <= 7) {
                    Submission::factory()
                        ->forHomework($homework->id)
                        ->byStudent($student->id)
                        ->earlySubmission()
                        ->create();
                } else {
                    // 30% de chance d'avoir une soumission en retard
                    Submission::factory()
                        ->forHomework($homework->id)
                        ->byStudent($student->id)
                        ->lateSubmission()
                        ->create();
                }
            }
        }
    }
}