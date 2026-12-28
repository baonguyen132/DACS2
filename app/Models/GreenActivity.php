<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GreenActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'scope',
        'points',
        'class_points',
        'activity_date',
        'description',
        'status',
        'created_by',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function scopeLabel(): string
    {
        return $this->scope === 'class' ? 'Tập thể lớp (Green Class)' : 'Cá nhân (Green Point)';
    }
}

