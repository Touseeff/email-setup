<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'name',
        'subject_line',
        'body',
        'variables_used',
    ];

    protected function casts(): array
    {
        return [
            'variables_used' => 'array',
        ];
    }
}
