<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NetworkNode extends Model
{
    protected $fillable = [
        'user_id',
        'sponsor_id',
        'level',
        'sponsor_path',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'joined_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sponsor_id');
    }
}
