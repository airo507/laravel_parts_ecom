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
        Schema::create('equipment_model_product_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_model_id')->constrained('equipment_models');
            $table->foreignId('product_group_id')->constrained('product_groups');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_model_product_group');
    }
};
