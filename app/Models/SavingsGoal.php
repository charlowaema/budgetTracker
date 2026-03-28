<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SavingsGoal extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'icon', 'color', 'target_amount', 'current_amount', 'deadline', 'completed'];

    protected $casts = [
        'deadline' => 'date',
        'completed' => 'boolean',
        'target_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPercentageAttribute()
    {
        if ($this->target_amount == 0) return 0;
        return min(100, round(($this->current_amount / $this->target_amount) * 100, 1));
    }

    public function getRemainingAttribute()
    {
        return max(0, $this->target_amount - $this->current_amount);
    }
}
