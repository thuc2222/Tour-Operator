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
        // Thêm cột số ghế đã bán
        if (!Schema::hasColumn('tour_dates', 'sold_seats')) {
            $table->integer('sold_seats')->default(0)->after('capacity');
        }
        
        // Thêm cột số ghế đang giữ (pending/hold) - Rất cần thiết cho sales
        if (!Schema::hasColumn('tour_dates', 'pending_seats')) {
            $table->integer('pending_seats')->default(0)->after('sold_seats');
        }
    });
}

public function down(): void
{
    Schema::table('tour_dates', function (Blueprint $table) {
        $table->dropColumn(['sold_seats', 'pending_seats']);
    });
}
};
