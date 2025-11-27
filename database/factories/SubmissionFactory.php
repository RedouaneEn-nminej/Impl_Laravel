<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Homework;
use App\Models\Submission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * Le modèle associé à cette factory.
     *
     * @var string
     */
    protected $model = Submission::class;

    /**
     * Définit l'état par défaut du modèle Submission.
     * Cette méthode génère des données factices pour :
     * - homework_id : L'ID du devoir associé (crée un nouveau devoir si non spécifié)
     * - student_id : L'ID de l'étudiant qui soumet (crée un nouvel étudiant si non spécifié)
     * - github_link : Un lien GitHub factice pour la soumission
     * - submitted_at : La date et l'heure de soumission
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'homework_id' => Homework::factory(),
            'student_id' => User::factory()->student(),
            'github_link' => 'https://github.com/' . fake()->userName() . '/' . fake()->slug(2),
            'submitted_at' => fake()->dateTimeBetween('-1 week', 'now'),
        ];
    }

    /**
     * Indique que la soumission a été faite en retard.
     * Cette méthode modifie la date de soumission pour qu'elle soit postérieure
     * à la date d'échéance du devoir.
     *
     * @return $this
     */
    public function lateSubmission(): static
    {
        return $this->state(function (array $attributes) {
            // Résoudre l'attribut homework_id qui peut être :
            // - un identifiant numérique
            // - une instance de Homework
            // - une factory (Factory instance)
            $homeworkAttr = $attributes['homework_id'] ?? null;
            $homework = null;

            if (is_int($homeworkAttr) || (is_string($homeworkAttr) && ctype_digit($homeworkAttr))) {
                $homework = Homework::find((int) $homeworkAttr);
            } elseif ($homeworkAttr instanceof Homework) {
                $homework = $homeworkAttr;
            } elseif ($homeworkAttr instanceof \Illuminate\Database\Eloquent\Factories\Factory) {
                // Si c'est une factory, créer le modèle pour obtenir la due_date
                $homework = $homeworkAttr->create();
            }

            // Par défaut : intervalle entre now et +1 week
            $start = new \DateTime('now');
            $end = new \DateTime('+1 week');

            if ($homework && $homework->due_date) {
                try {
                    $start = new \DateTime($homework->due_date);
                    $end = (clone $start)->modify('+1 week');
                } catch (\Exception $e) {
                    // fallback : conserver now -> +1 week
                }
            }

            return [
                'submitted_at' => fake()->dateTimeBetween($start, $end),
            ];
        });
    }

    /**
     * Indique que la soumission a été faite tôt.
     * Cette méthode modifie la date de soumission pour qu'elle soit bien avant
     * la date d'échéance du devoir.
     *
     * @return $this
     */
    public function earlySubmission(): static
    {
        return $this->state(function (array $attributes) {
            $homeworkAttr = $attributes['homework_id'] ?? null;
            $homework = null;

            if (is_int($homeworkAttr) || (is_string($homeworkAttr) && ctype_digit($homeworkAttr))) {
                $homework = Homework::find((int) $homeworkAttr);
            } elseif ($homeworkAttr instanceof Homework) {
                $homework = $homeworkAttr;
            } elseif ($homeworkAttr instanceof \Illuminate\Database\Eloquent\Factories\Factory) {
                $homework = $homeworkAttr->create();
            }

            if ($homework && $homework->due_date) {
                try {
                    $end = new \DateTime($homework->due_date);
                    $start = (clone $end)->modify('-1 week');
                    return [
                        'submitted_at' => fake()->dateTimeBetween($start, $end),
                    ];
                } catch (\Exception $e) {
                    // fallback to default
                }
            }

            // Si pas de due_date disponible, utiliser fenêtre par défaut
            return [
                'submitted_at' => fake()->dateTimeBetween('-1 week', 'now'),
            ];
        });
    }

    /**
     * Associe la soumission à un devoir spécifique.
     *
     * @param int $homeworkId L'ID du devoir
     * @return $this
     */
    public function forHomework(int $homeworkId): static
    {
        return $this->state(fn (array $attributes) => [
            'homework_id' => $homeworkId,
        ]);
    }

    /**
     * Associe la soumission à un étudiant spécifique.
     *
     * @param int $studentId L'ID de l'étudiant
     * @return $this
     */
    public function byStudent(int $studentId): static
    {
        return $this->state(fn (array $attributes) => [
            'student_id' => $studentId,
        ]);
    }
}
