<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('code')
                ->nullable();

            $table->enum('type', [

                'percentage',

                'fixed',

                'bogo',

                'free_shipping',
            ]);

            $table->decimal('value', 10, 2)
                ->nullable();

            // FIXED HERE
            $table->dateTime('starts_at');

            $table->dateTime('expires_at');

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};