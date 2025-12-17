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
    Schema::table('tour_dates', function (Blueprint $table) {
        // Thêm cột capacity, kiểu số nguyên, mặc định là 20 chỗ
        $table->integer('capacity')->default(20)->after('price');
    });
    }

public function down(): void
    {
    Schema::table('tour_dates', function (Blueprint $table) {
        $table->dropColumn('capacity');
    });
    }
};
