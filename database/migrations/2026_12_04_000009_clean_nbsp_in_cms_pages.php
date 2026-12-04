<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pages = DB::table('cms_pages')->select('id', 'content')->get();

        foreach ($pages as $page) {
            if (! is_string($page->content) || $page->content === '') {
                continue;
            }

            $cleaned = str_ireplace(['&nbsp;', '&#160;', '&#xa0;'], ' ', $page->content);
            $cleaned = str_replace("\xC2\xA0", ' ', $cleaned);
            $cleaned = preg_replace('/[ \t]{2,}/', ' ', $cleaned) ?? $cleaned;
            $cleaned = trim($cleaned);

            if ($cleaned !== $page->content) {
                DB::table('cms_pages')
                    ->where('id', $page->id)
                    ->update(['content' => $cleaned]);
            }
        }
    }

    public function down(): void
    {
        // Data normalization is irreversible and non-destructive.
    }
};
