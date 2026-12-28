<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'reward_id',
        'points_cost',
        'status',
        'note',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
        'delivered_by',
        'delivered_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class, 'reward_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function deliverer()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Chờ duyệt',
            'approved' => 'Được duyệt',
            'delivered' => 'Đã nhận',
            'rejected' => 'Từ chối',
            'cancelled' => 'Đã hủy',
            default => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'gp-badge-amber',
            'approved' => 'gp-badge-blue',
            'delivered' => 'gp-badge-green',
            'rejected' => 'gp-badge-red',
            'cancelled' => 'gp-badge-gray',
            default => 'gp-badge-gray',
        };
    }
}

