<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassPointTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'school_class_id',
        'class_name',
        'user_id',
        'point_transaction_id',
        'source_type',
        'points',
        'week_key',
        'description',
        'status',
        'confirmed_by',
        'confirmed_at',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function sourceLabel(): string
    {
        return match ($this->source_type) {
            'battery' => 'Đóng góp pin',
            'event' => 'Ngày hội thu gom pin',
            'propaganda' => 'Hoạt động tuyên truyền',
            'weekly_challenge' => 'Thử thách môi trường tuần',
            'adjustment' => 'Điều chỉnh',
            default => $this->source_type,
        };
    }
}

