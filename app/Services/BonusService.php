<?php

namespace App\Services;

use App\Models\ActivationCode;
use App\Models\Bonus;
use App\Models\PayoutBatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BonusService
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function awardSponsorBonus(User $sponsor, User $sourceMember, ActivationCode $code): ?Bonus
    {
        $gross = max(0, $this->rules->getInt('sponsor_bonus_amount', 100000));
        if ($gross <= 0) {
            return null;
        }

        $feePercent = min(50, max(0, $this->rules->getInt('admin_fee_percent', 0)));
        $adminFee = (int) floor($gross * $feePercent / 100);
        $net = max(0, $gross - $adminFee);

        return Bonus::create([
            'user_id' => $sponsor->id,
            'source_user_id' => $sourceMember->id,
            'activation_code_id' => $code->id,
            'type' => 'sponsor',
            'generation' => 1,
            'bonus_date' => now()->toDateString(),
            'omzet_amount' => $code->omzet_value,
            'gross_amount' => $gross,
            'admin_fee' => $adminFee,
            'net_amount' => $net,
            'status' => 'pending',
            'notes' => 'Komisi penjualan langsung aktivasi '.$sourceMember->member_code,
        ]);
    }

    /**
     * Multi-generation Matahari Level Bonus (executed only when feature_level_bonus_enabled = 1).
     *
     * @return array<int, Bonus>
     */
    public function awardLevelBonuses(User $sourceMember, ActivationCode $code): array
    {
        if (! $this->rules->isLevelBonusEnabled()) {
            return [];
        }

        $node = $sourceMember->networkNode;
        if (! $node) {
            return [];
        }

        $depth = min(10, max(1, $this->rules->getInt('level_bonus_depth', 5)));
        $maxDailyBonus = max(0, $this->rules->getInt('max_daily_level_bonus', 1000000));
        $maxDailyOmzet = max(0, $this->rules->getInt('max_daily_level_omzet', 10000000));
        $feePercent = min(50, max(0, $this->rules->getInt('admin_fee_percent', 0)));
        $today = now()->toDateString();

        // sponsor_path looks like "/1/4/12/" where the last ID is the member itself
        $ids = array_values(array_filter(explode('/', trim($node->sponsor_path, '/'))));
        array_pop($ids); // remove self
        $ancestors = array_reverse($ids); // nearest sponsor first (Gen 1, Gen 2, ...)

        $awarded = [];

        foreach ($ancestors as $idx => $ancestorId) {
            $gen = $idx + 1;
            if ($gen > $depth) {
                break;
            }

            $configured = max(0, $this->rules->getInt("level_bonus_gen_{$gen}", 0));
            if ($configured <= 0) {
                continue;
            }

            $ancestor = User::query()->find((int) $ancestorId);
            if (! $ancestor || ! $ancestor->is_active) {
                continue;
            }

            if ($maxDailyOmzet > 0) {
                $todayOmzet = (int) Bonus::query()
                    ->where('user_id', $ancestor->id)
                    ->where('type', 'level')
                    ->whereDate('bonus_date', $today)
                    ->sum('omzet_amount');

                if ($todayOmzet + $code->omzet_value > $maxDailyOmzet) {
                    continue;
                }
            }

            $gross = $configured;
            if ($maxDailyBonus > 0) {
                $todayBonus = (int) Bonus::query()
                    ->where('user_id', $ancestor->id)
                    ->where('type', 'level')
                    ->whereDate('bonus_date', $today)
                    ->sum('gross_amount');

                $remaining = max(0, $maxDailyBonus - $todayBonus);
                if ($remaining <= 0) {
                    continue;
                }
                $gross = min($gross, $remaining);
            }

            $adminFee = (int) floor($gross * $feePercent / 100);
            $net = max(0, $gross - $adminFee);

            $awarded[] = Bonus::create([
                'user_id' => $ancestor->id,
                'source_user_id' => $sourceMember->id,
                'activation_code_id' => $code->id,
                'type' => 'level',
                'generation' => $gen,
                'bonus_date' => $today,
                'omzet_amount' => $code->omzet_value,
                'gross_amount' => $gross,
                'admin_fee' => $adminFee,
                'net_amount' => $net,
                'status' => 'pending',
                'notes' => "Komisi generasi ke-{$gen} dari {$sourceMember->member_code}",
            ]);
        }

        return $awarded;
    }

    /**
     * Atomically mark pending bonuses for selected users as paid in a PayoutBatch.
     */
    public function createPayoutBatch(array $userIds, User $admin, ?string $notes = null): PayoutBatch
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if ($cleanIds === []) {
            throw new \InvalidArgumentException('Pilih minimal satu mitra untuk diproses transfer.');
        }

        return DB::transaction(function () use ($cleanIds, $admin, $notes): PayoutBatch {
            $pendingBonuses = Bonus::query()
                ->whereIn('user_id', $cleanIds)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            if ($pendingBonuses->isEmpty()) {
                throw new \RuntimeException('Tidak ada komisi pending yang dapat diproses.');
            }

            $minDate = $pendingBonuses->min('bonus_date');
            $maxDate = $pendingBonuses->max('bonus_date');
            $totalAmount = (int) $pendingBonuses->sum('net_amount');
            $totalMembers = $pendingBonuses->pluck('user_id')->unique()->count();

            $batch = PayoutBatch::create([
                'batch_code' => 'PAY-'.now()->format('Ymd-His').'-'.strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'period_start' => $minDate,
                'period_end' => $maxDate,
                'total_members' => $totalMembers,
                'total_amount' => $totalAmount,
                'paid_at' => now(),
                'created_by' => $admin->id,
                'notes' => $notes,
            ]);

            Bonus::query()
                ->whereIn('id', $pendingBonuses->pluck('id'))
                ->update([
                    'status' => 'paid',
                    'payout_batch_id' => $batch->id,
                ]);

            return $batch;
        });
    }
}
