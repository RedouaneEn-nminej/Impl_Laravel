<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Crée des utilisateurs de test (professeurs et étudiants)
     */
    public function run(): void
    {
        // Créer un super admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
        ]);

        // Créer 3 professeurs
        User::factory()
            ->professor()
            ->count(3)
            ->create();

        // Créer un professeur avec un compte vérifié et des credentials connus
        User::factory()->professor()->create([
            'name' => 'Professor Test',
            'email' => 'professor@test.com',
            'password' => bcrypt('password123'),
        ]);

        // Créer 10 étudiants
        User::factory()
            ->student()
            ->count(10)
            ->create();

        // Créer un étudiant avec un compte vérifié et des credentials connus
        User::factory()->student()->create([
            'name' => 'Student Test',
            'email' => 'student@test.com',
            'password' => bcrypt('password123'),
        ]);
    }
}