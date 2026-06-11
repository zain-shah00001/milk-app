<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('wallet_transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->enum('type', [
            'deposit','withdrawal','order_payment',
            'refund','promo_credit','top_up',
            'supplier_payment','commission'
        ]);
        $table->decimal('amount', 12, 2);
        $table->decimal('balance_after', 12, 2);
        $table->string('reference_id')->nullable();
        $table->string('description')->nullable();
        $table->enum('status', ['pending','completed','failed'])
              ->default('completed');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
