<?php
// database/migrations/xxxx_create_delivery_boy_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_boy_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // ── Step 1 · CNIC ──────────────────────────
            $table->string('cnic_front')->nullable();
            $table->string('cnic_back')->nullable();
            $table->string('cnic_number', 15)->nullable();

            // ── Step 2 · Profile Photo ─────────────────
            $table->string('profile_photo')->nullable();

            // ── Step 3 · Personal + Vehicle Info ───────
            $table->string('phone', 20)->nullable();
            $table->date('dob')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('country', 100)->default('Pakistan');
            $table->enum('vehicle_type', [
                'bike',
                'bicycle',
                'car',
                'van',
            ])->nullable();
            $table->string('vehicle_plate', 20)->nullable();

            // ── Step 4 · Driving License ───────────────
            $table->string('license_front')->nullable();
            $table->string('license_back')->nullable();
            $table->string('license_number', 30)->nullable();

            // ── Submit Tracking ────────────────────────
            $table->boolean('submitted')->default(false);
            $table->timestamp('submitted_at')->nullable();

            // ── KYC Status ─────────────────────────────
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

            // ── Seller Review ──────────────────────────
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            // ── Extra Fields ───────────────────────────
            $table->enum('availability_status', [
                'online',
                'offline',
                'busy',
            ])->default('offline');

            $table->decimal('wallet_balance', 12, 2)->default(0.00);
            $table->string('fcm_token')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_boy_profiles');
    }
};