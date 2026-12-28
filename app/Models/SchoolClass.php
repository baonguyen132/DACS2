<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grade',
        'homeroom_teacher_id',
        'current_week_points',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    public function students()
    {
        return $this->hasMany(User::class, 'class_name', 'name')
            ->where('status', User::ROLE_STUDENT);
    }

    public function transactions()
    {
        return $this->hasMany(ClassPointTransaction::class, 'school_class_id')->latest();
    }

    public function summaries()
    {
        return $this->hasMany(WeeklyClassSummary::class, 'school_class_id')->orderByDesc('week_key');
    }

    public static function emulationScoreFor(int $points): float
    {
        if ($points >= 200) {
            return 2.0;
        }
        if ($points >= 100) {
            return 1.0;
        }
        if ($points >= 50) {
            return 0.5;
        }
        return 0.0;
    }
}

