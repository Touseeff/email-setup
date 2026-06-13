<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = [
        'email',
        'first_name',
        'last_name',
        'company',
        'status',
    ];

    public function sendLogs(): HasMany
    {
        return $this->hasMany(SendLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeBounced($query)
    {
        return $query->where('status', 'bounced');
    }

    public function scopeOptedOut($query)
    {
        return $query->where('status', 'opted_out');
    }
}
