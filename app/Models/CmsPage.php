<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsPage extends Model
{
    public const CORE_SLUGS = [
        'beranda',
        'manfaat-bahan',
        'cara-pakai',
        'kemitraan',
        'faq',
    ];

    protected $fillable = [
        'slug',
        'nav_label',
        'title',
        'subtitle',
        'meta_description',
        'content',
        'attachment_path',
        'attachment_label',
        'is_published',
        'show_in_nav',
        'sort_order',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_in_nav' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isCorePage(): bool
    {
        return in_array($this->slug, self::CORE_SLUGS, true);
    }

    public function attachmentFullPath(): ?string
    {
        if (! $this->attachment_path) {
            return null;
        }

        return storage_path('app/cms/'.basename($this->attachment_path));
    }

    public function hasAttachment(): bool
    {
        $path = $this->attachmentFullPath();

        return $path !== null && is_file($path);
    }

    public function attachmentSizeKb(): ?int
    {
        $path = $this->attachmentFullPath();
        if ($path === null || ! is_file($path)) {
            return null;
        }

        return max(1, (int) ceil(filesize($path) / 1024));
    }
}
