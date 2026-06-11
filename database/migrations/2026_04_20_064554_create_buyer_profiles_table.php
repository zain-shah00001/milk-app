<?php
// database/migrations/xxxx_create_buyer_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // ── Step 1 · Personal Info ──────────────────
            $table->string('phone', 20)->nullable();
            $table->date('dob')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('country', 100)->default('Pakistan');

            // ── Step 2 · Profile Photo ──────────────────
            $table->string('profile_photo')->nullable();

            // ── KYC Tracking ────────────────────────────
            $table->enum('kyc_status', [
                'pending',
                'step1_done',
                'approved',
            ])->default('pending');

            $table->tinyInteger('kyc_step')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_profiles');
    }
};