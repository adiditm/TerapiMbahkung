<?php

namespace App\Services;

use App\Models\ActivationCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ActivationCodeService
{
    private const CHARSET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    public function generateBatch(
        int $quantity,
        string $batchName,
        string $productName,
        int $omzetValue,
        int $pointValue,
        User $creator,
        string $prefix = 'TMK'
    ): int {
        $prefix = strtoupper(preg_replace('/[^A-Z0-9]/', '', $prefix) ?: 'TMK');
        $prefix = substr($prefix, 0, 5);
        $created = 0;

        DB::transaction(function () use ($quantity, $batchName, $productName, $omzetValue, $pointValue, $creator, $prefix, &$created): void {
            $attempts = 0;
            $maxAttempts = $quantity * 5;

            while ($created < $quantity && $attempts < $maxAttempts) {
                $attempts++;
                $code = $prefix.'-'.$this->randomSegment(4).'-'.$this->randomSegment(4);

                if (ActivationCode::query()->where('code', $code)->exists()) {
                    continue;
                }

                ActivationCode::create([
                    'code' => $code,
                    'batch_name' => $batchName,
                    'product_name' => $productName,
                    'omzet_value' => $omzetValue,
                    'point_value' => $pointValue,
                    'status' => 'available',
                    'created_by' => $creator->id,
                ]);
                $created++;
            }
        });

        return $created;
    }

    private function randomSegment(int $length): string
    {
        $chars = self::CHARSET;
        $max = strlen($chars) - 1;
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= $chars[random_int(0, $max)];
        }

        return $out;
    }
}
