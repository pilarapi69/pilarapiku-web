<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'plan_id', 'max_uses', 'used_count',
        'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'expires_at' => 'datetime',
            'value' => 'decimal:2',
        ];
    }

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->max_uses > 0 && $this->used_count >= $this->max_uses) return false;
        return true;
    }

    public function apply(float $amount): float
    {
        if ($this->type === 'percent') {
            return max(0, $amount - ($amount * ((float) $this->value / 100)));
        }
        return max(0, $amount - (float) $this->value);
    }
}
