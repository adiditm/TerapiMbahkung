<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('source_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('activation_code_id')->nullable()->constrained('activation_codes')->nullOnDelete();
            $table->string('type', 20)->index();
            $table->unsignedTinyInteger('generation')->nullable();
            $table->date('bonus_date')->index();
            $table->unsignedBigInteger('omzet_amount')->default(0);
            $table->unsignedBigInteger('gross_amount');
            $table->unsignedBigInteger('admin_fee')->default(0);
            $table->unsignedBigInteger('net_amount');
            $table->string('status', 20)->default('pending')->index();
            $table->foreignId('payout_batch_id')->nullable()->constrained('payout_batches')->nullOnDelete();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonuses');
    }
};
