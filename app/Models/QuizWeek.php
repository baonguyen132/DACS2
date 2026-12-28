<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizWeek extends Model
{
    use HasFactory;

    protected $fillable = [
        'week_key',
        'title',
        'description',
        'question_count',
        'duration_minutes',
        'points_per_question',
        'question_ids',
        'opens_at',
        'closes_at',
        'status',
    ];

    protected $casts = [
        'question_ids' => 'array',
        'opens_at' => 'datetime',
        'closes_at' => 'datetime',
    ];

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'quiz_week_id');
    }

    public function isOpen(): bool
    {
        if ($this->status !== 'open') {
            return false;
        }
        $now = now();
        if ($this->opens_at && $now->lt($this->opens_at)) {
            return false;
        }
        if ($this->closes_at && $now->gt($this->closes_at)) {
            return false;
        }
        return true;
    }

    public function maxScore(): int
    {
        return (int) $this->question_count * (int) $this->points_per_question;
    }
}

