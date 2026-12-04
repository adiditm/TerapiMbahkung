<?php

namespace App\Services;

class PhoneNormalizer
{
    /**
     * Normalize Indonesian phone numbers to 628xxxxxxxx format.
     */
    public static function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone)) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /**
     * Format 628xxx back to local 08xxx display when appropriate.
     */
    public static function formatLocal(?string $phone): string
    {
        if (! $phone) {
            return '—';
        }

        if (str_starts_with($phone, '62')) {
            return '0'.substr($phone, 2);
        }

        return $phone;
    }
}
