<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'email',
        'password',
        'role',
        'bank_name',
        'bank_account_no',
        'bank_account_name',
        'is_active',
        'is_company_root',
        'activated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'activated_at' => 'datetime',
            'is_active' => 'boolean',
            'is_company_root' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function networkNode(): HasOne
    {
        return $this->hasOne(NetworkNode::class);
    }

    public function directReferrals(): HasMany
    {
        return $this->hasMany(NetworkNode::class, 'sponsor_id');
    }

    public function bonuses(): HasMany
    {
        return $this->hasMany(Bonus::class);
    }

    public function usedActivationCodes(): HasMany
    {
        return $this->hasMany(ActivationCode::class, 'used_by_user_id');
    }

    public function waLogs(): HasMany
    {
        return $this->hasMany(WaNotificationLog::class);
    }
}
