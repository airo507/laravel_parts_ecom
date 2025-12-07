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
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropForeign(['car_id']);

            $table->renameColumn('car_id', 'car_brand_id');
        });

        Schema::table('spare_parts', function (Blueprint $table) {
            $table->foreign('car_brand_id')->references('id')->on('car_brands')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
