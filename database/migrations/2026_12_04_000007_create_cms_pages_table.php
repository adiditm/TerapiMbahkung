<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('nav_label', 60);
            $table->string('title', 160);
            $table->string('subtitle', 255)->nullable();
            $table->string('meta_description', 255)->nullable();
            $table->longText('content');
            $table->string('attachment_path', 255)->nullable();
            $table->string('attachment_label', 120)->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('show_in_nav')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_pages');
    }
};
