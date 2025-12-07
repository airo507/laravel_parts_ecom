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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('status')->default('new'); // new, paid, shipped, cancelled и т.д.
            $table->decimal('total_price', 10, 2)->default(0);
            $table->string('customer_name')->nullable();      // Если нужен ФИО
            $table->string('customer_phone')->nullable();     // Если нужен телефон
            $table->string('customer_address')->nullable();   // Если нужен адрес

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
