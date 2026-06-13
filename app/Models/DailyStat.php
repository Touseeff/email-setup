<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyStat extends Model
{
    protected $table = 'daily_stats';

    protected $fillable = [
        'date',
        'domain',
        'sender_email',
        'emails_sent',
        'bounces',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'emails_sent' => 'integer',
            'bounces' => 'integer',
        ];
    }
}
