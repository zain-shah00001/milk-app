<?php
// database/migrations/xxxx_create_product_inventory_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_inventory', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // ── Stock Tracking ─────────────────────────
            $table->integer('stock_qty')->default(0);      // total stock
            $table->integer('reserved_qty')->default(0);   // orders mein hold

            // ── Alert ──────────────────────────────────
            $table->integer('low_stock_alert')->default(5);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_inventory');
    }
};