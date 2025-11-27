<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Homework;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Homework>
 */
class HomeworkFactory extends Factory
{
    /**
     * Le modèle associé à cette factory.
     *
     * @var string
     */
    protected $model = Homework::class;

    /**
     * Définit l'état par défaut du modèle Homework.
     * Cette méthode génère des données factices pour :
     * - title : Un titre aléatoire pour le devoir
     * - description : Une description détaillée du devoir
     * - due_date : Une date d'échéance future aléatoire
     * - professor_id : L'ID d'un professeur existant ou nouvellement créé
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraphs(3, true),
            'due_date' => fake()->dateTimeBetween('now', '+2 months'),
            'professor_id' => User::factory()->professor(),
        ];
    }

    /**
     * Définit une date d'échéance urgente pour le devoir.
     * Cette méthode modifie l'état du devoir pour avoir une échéance proche.
     *
     * @return $this
     */
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => fake()->dateTimeBetween('now', '+1 week'),
        ]);
    }

    /**
     * Définit une date d'échéance lointaine pour le devoir.
     * Cette méthode modifie l'état du devoir pour avoir une échéance plus éloignée.
     *
     * @return $this
     */
    public function farDue(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => fake()->dateTimeBetween('+2 months', '+6 months'),
        ]);
    }

    /**
     * Associe un professeur spécifique au devoir.
     * Cette méthode permet de définir explicitement le professeur responsable du devoir.
     *
     * @param int $professorId L'ID du professeur
     * @return $this
     */
    public function forProfessor(int $professorId): static
    {
        return $this->state(fn (array $attributes) => [
            'professor_id' => $professorId,
        ]);
    }
}
