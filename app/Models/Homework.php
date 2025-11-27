<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    use HasFactory;

    /**
     * Le nom de la table (la migration crée `homework` au singulier).
     *
     * @var string
     */
    protected $table = 'homeworks';

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'professor_id',
    ];

    public function professor()
    {
        // Un devoir appartient à un utilisateur (le professeur).
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'homework_user', 'homework_id', 'student_id');
    }
}
