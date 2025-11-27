<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // L'ordre est important : d'abord les utilisateurs, puis les devoirs, puis les soumissions
        $this->call([
            UserSeeder::class,      // Crée les professeurs et les étudiants
            HomeworkSeeder::class,  // Crée les devoirs associés aux professeurs
            HomeworkUserSeeder::class, // Associe les devoirs aux étudiants
            SubmissionSeeder::class, // Crée les soumissions des étudiants pour les devoirs
            // BookSeeder::class,      // Garde le seeder existant pour les livres
        ]);
    }
}
