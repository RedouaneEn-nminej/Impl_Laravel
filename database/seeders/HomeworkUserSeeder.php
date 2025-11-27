<?php

namespace Database\Seeders;

use App\Models\Homework;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeworkUserSeeder extends Seeder
{
    /**
     * Associe des devoirs à des étudiants via la table pivot `homework_user_pivot`.
     */
    public function run(): void
    {
        // Récupérer tous les devoirs et tous les étudiants
        $homeworks = Homework::all();
        $students = User::where('role', 'student')->get();

        if ($students->isEmpty() || $homeworks->isEmpty()) {
            // Rien à associer
            return;
        }

        $now = now();

        foreach ($homeworks as $homework) {
            // Déterminer combien d'étudiants assigner à ce devoir
            $max = max(1, (int) min($students->count(), rand(3, 10)));

            // Si moins d'étudiants disponibles, on prend tous
            $assignCount = min($students->count(), $max);

            $picked = $students->random($assignCount);

            // Normaliser en collection
            $picked = $picked instanceof \Illuminate\Support\Collection ? $picked : collect([$picked]);

            $rows = $picked->map(function ($student) use ($homework, $now) {
                return [
                    'homework_id' => $homework->id,
                    'student_id' => $student->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })->toArray();

            // Utiliser insertOrIgnore pour éviter les erreurs de clé primaire si la paire existe déjà
            DB::table('homework_user_pivot')->insertOrIgnore($rows);
        }
    }
}
