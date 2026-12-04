<?php

namespace App\Services;

use App\Models\RuleConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class RuleConfigService
{
    private const CACHE_KEY = 'rules_config.all';

    public function all(): array
    {
        if (! Schema::hasTable('rules_config')) {
            return [];
        }

        return Cache::remember(self::CACHE_KEY, 300, function (): array {
            return RuleConfig::query()
                ->pluck('value', 'key')
                ->all();
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public function getInt(string $key, int $default = 0): int
    {
        $val = $this->get($key);

        return is_numeric($val) ? (int) $val : $default;
    }

    public function getBool(string $key, bool $default = false): bool
    {
        $val = $this->get($key);
        if ($val === null) {
            return $default;
        }

        return in_array((string) $val, ['1', 'true', 'yes', 'on'], true);
    }

    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            RuleConfig::query()
                ->where('key', $key)
                ->update(['value' => $value === null ? '' : (string) $value]);
        }

        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function labels(): array
    {
        return [
            'brand_name' => (string) $this->get('brand_name', 'Terapi Mbahkung'),
            'brand_tagline' => (string) $this->get('brand_tagline', 'Produk Asli & Program Kemitraan Resmi'),
            'company_root_code' => (string) $this->get('company_root_code', 'MBAHKUNG'),
            'member' => (string) $this->get('label_member', 'Mitra'),
            'sponsor' => (string) $this->get('label_sponsor', 'Mitra Pengundang'),
            'sponsor_bonus' => (string) $this->get('label_sponsor_bonus', 'Komisi Penjualan Langsung'),
            'level_bonus' => (string) $this->get('label_level_bonus', 'Komisi Pengembangan Generasi'),
            'network' => (string) $this->get('label_network', 'Jaringan Kemitraan'),
        ];
    }

    public function isLevelBonusEnabled(): bool
    {
        return $this->getBool('feature_level_bonus_enabled', false);
    }

    public function isVisualTreeEnabled(): bool
    {
        return $this->getBool('feature_visual_tree_enabled', false);
    }
}
