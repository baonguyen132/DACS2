<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'class_name',
        'source_type',
        'points',
        'battery_type',
        'quantity',
        'class_points_awarded',
        'week_key',
        'description',
        'status',
        'confirmed_by',
        'confirmed_at',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'confirmed_at' => 'datetime',
    ];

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
            'battery' => 'Thu gom pin',
            'quiz' => 'GREEN QUIZ',
            'activity' => 'Hoạt động môi trường',
            'reward' => 'Đổi đặc quyền',
            'adjustment' => 'Điều chỉnh',
            default => ucfirst($this->source_type),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'rejected' => 'Từ chối',
            'cancelled' => 'Đã hủy',
            default => $this->status,
        };
    }
}

