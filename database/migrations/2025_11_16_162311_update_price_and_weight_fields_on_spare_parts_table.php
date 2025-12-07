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
            // Если поле price уже было, меняем тип на bigInteger
            if (Schema::hasColumn('spare_parts', 'price')) {
                $table->bigInteger('price')->change();
            } else {
                $table->bigInteger('price')->default(0);
            }

            // Если поле weight уже было, меняем тип на integer
            if (Schema::hasColumn('spare_parts', 'weight')) {
                $table->integer('weight')->nullable()->change();
            } else {
                $table->integer('weight')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spare_parts', function (Blueprint $table) {
            //
        });
    }
};
