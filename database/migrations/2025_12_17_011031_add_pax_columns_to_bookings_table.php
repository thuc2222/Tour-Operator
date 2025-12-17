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
    Schema::table('bookings', function (Blueprint $table) {
        // Thêm cột Pax Adult (nếu chưa có)
        if (!Schema::hasColumn('bookings', 'pax_adult')) {
            $table->integer('pax_adult')->default(1)->after('customer_id');
        }

        // Thêm cột Pax Child
        if (!Schema::hasColumn('bookings', 'pax_child')) {
            $table->integer('pax_child')->default(0)->after('pax_adult');
        }

        // Thêm cột Pax Infant
        if (!Schema::hasColumn('bookings', 'pax_infant')) {
            $table->integer('pax_infant')->default(0)->after('pax_child');
        }
        
        // Thêm cột Total Amount (nếu chưa có) - Đề phòng trường hợp thiếu luôn cột này
        if (!Schema::hasColumn('bookings', 'total_amount')) {
            $table->decimal('total_amount', 15, 2)->default(0)->after('pax_infant');
        }
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['pax_adult', 'pax_child', 'pax_infant', 'total_amount']);
    });
}
};
