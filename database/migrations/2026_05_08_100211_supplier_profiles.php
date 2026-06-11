<?php
// database/migrations/xxxx_create_supplier_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Seller jo banata hai
            $table->foreignId('seller_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // ── Step 1 · CNIC ──────────────────────────
            $table->string('cnic_front')->nullable();
            $table->string('cnic_back')->nullable();
            $table->string('cnic_number', 15)->nullable();

            // ── Step 2 · Profile Photo ─────────────────
            $table->string('profile_photo')->nullable();

            // ── Step 3 · Business Details ──────────────
            $table->string('business_name', 150)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('country', 100)->default('Pakistan');

            // ── KYC Tracking ───────────────────────────
            $table->enum('kyc_status', [
                'pending',
                'step1_done',
                'step2_done',
                'approved',
            ])->default('pending');

            $table->tinyInteger('kyc_step')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_profiles');
    }
};