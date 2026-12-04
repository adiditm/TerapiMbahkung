<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivationCode extends Model
{
    protected $fillable = [
        'code',
        'batch_name',
        'product_name',
        'omzet_value',
        'point_value',
        'status',
        'used_by_user_id',
        'used_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'omzet_value' => 'integer',
            'point_value' => 'integer',
            'used_at' => 'datetime',
        ];
    }

    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
