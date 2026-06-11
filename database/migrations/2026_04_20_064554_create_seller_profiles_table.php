<?php
// database/migrations/xxxx_create_seller_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // ── Step 1 · CNIC ───────────────────────────
            $table->string('cnic_front')->nullable();
            $table->string('cnic_back')->nullable();
            $table->string('cnic_number', 15)->nullable();

            // ── Step 2 · Profile Photo ──────────────────
            $table->string('profile_photo')->nullable();

            // ── Step 3 · Personal Details ───────────────
            $table->string('phone', 20)->nullable();
            $table->date('dob')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('country', 100)->default('Pakistan');

            // ── Step 4 · Review & Submit ────────────────
            $table->boolean('submitted')->default(false);
            $table->timestamp('submitted_at')->nullable();

            // ── KYC Tracking ────────────────────────────
            $table->enum('kyc_status', [
                'pending',
                'step1_done',
                'step2_done',
                'step3_done',
                'under_review',
                'approved',
                'rejected',
            ])->default('pending');

            $table->tinyInteger('kyc_step')->default(0);

            // ── Admin ───────────────────────────────────
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_profiles');
    }
};