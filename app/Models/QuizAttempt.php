<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_week_id',
        'user_id',
        'question_order',
        'option_orders',
        'answers',
        'correct_count',
        'total_questions',
        'score',
        'status',
        'is_retake_granted',
        'granted_by',
        'started_at',
        'submitted_at',
    ];

    protected $casts = [
        'question_order' => 'array',
        'option_orders' => 'array',
        'answers' => 'array',
        'is_retake_granted' => 'boolean',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function quizWeek()
    {
        return $this->belongsTo(QuizWeek::class, 'quiz_week_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

