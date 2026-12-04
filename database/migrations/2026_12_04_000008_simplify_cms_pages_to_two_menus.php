<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cms_pages')) {
            DB::table('cms_pages')
                ->whereIn('slug', ['manfaat-bahan', 'cara-pakai', 'faq'])
                ->delete();
        }
    }

    public function down(): void
    {
        // Non-destructive rollback; CmsPageSeeder restores defaults if needed.
    }
};
