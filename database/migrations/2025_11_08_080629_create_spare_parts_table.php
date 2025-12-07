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
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('part_number');
            $table->text('description')->nullable();

            $table->foreignId('manufacturer_id')->constrained('manufacturers');
            $table->foreignId('group_id')->constrained('product_groups');
            $table->decimal('weight', 8, 3)->nullable();
            $table->string('size')->nullable();
            $table->string('condition')->nullable();
            $table->foreignId('equipment_model_id')->nullable()->constrained('equipment_models');
            $table->foreignId('car_brand_id')->nullable()->constrained('car_brands')->onDelete('set null');

            $table->integer('quantity')->default(0);
            $table->string('location')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
