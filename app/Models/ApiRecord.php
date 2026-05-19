<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiRecord extends Model
{
    protected $fillable = [
        'source',
        'external_id',
        'type',
        'setup',
        'punchline',
        'payload',
        'fetched_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'fetched_at' => 'datetime',
        ];
    }
}
