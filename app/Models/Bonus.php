<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bonus extends Model
{
    protected $fillable = [
        'user_id',
        'source_user_id',
        'activation_code_id',
        'type',
        'generation',
        'bonus_date',
        'omzet_amount',
        'gross_amount',
        'admin_fee',
        'net_amount',
        'status',
        'payout_batch_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'generation' => 'integer',
            'bonus_date' => 'date',
            'omzet_amount' => 'integer',
            'gross_amount' => 'integer',
            'admin_fee' => 'integer',
            'net_amount' => 'integer',
        ];
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sourceMember(): BelongsTo
    {
        return $this->belongsTo(User::class, 'source_user_id');
    }

    public function activationCode(): BelongsTo
    {
        return $this->belongsTo(ActivationCode::class);
    }

    public function payoutBatch(): BelongsTo
    {
        return $this->belongsTo(PayoutBatch::class);
    }
}
