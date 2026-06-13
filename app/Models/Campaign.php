<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'template_sequence',
        'delay_days',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'template_sequence' => 'array',
            'delay_days' => 'array',
        ];
    }

    public function sendLogs(): HasMany
    {
        return $this->hasMany(SendLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
