<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'homework_id',
        'student_id',
        'github_link',
        'submitted_at',
    ];

    // Relations avec Homework
    public function homework()
    {
        return $this->belongsTo(Homework::class);
    }

    // Relations avec User (étudiant)
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
