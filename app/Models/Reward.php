<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'points_required',
        'quantity',
        'remaining',
        'condition_text',
        'manager_name',
        'valid_until',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class, 'reward_id');
    }

    public function isAvailable(): bool
    {
        if (!$this->is_active || $this->remaining <= 0) {
            return false;
        }
        if ($this->valid_until && now()->startOfDay()->gt($this->valid_until)) {
            return false;
        }
        return true;
    }
}

