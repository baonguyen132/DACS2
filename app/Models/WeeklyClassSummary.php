<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyClassSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_class_id',
        'class_name',
        'week_key',
        'total_points',
        'emulation_score',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'emulation_score' => 'float',
        'approved_at' => 'datetime',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

