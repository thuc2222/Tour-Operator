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
    Schema::table('tour_programs', function (Blueprint $table) {
        
        // 1. Kiểm tra: Chỉ xóa nếu cột ĐÃ TỒN TẠI
        if (Schema::hasColumn('tour_programs', 'child_rate')) {
            $table->dropColumn('child_rate');
        }
        if (Schema::hasColumn('tour_programs', 'infant_rate')) {
            $table->dropColumn('infant_rate');
        }

        // 2. Thêm cột mới (Kiểm tra xem đã có chưa để tránh lỗi duplicate column)
        if (!Schema::hasColumn('tour_programs', 'child_price_type')) {
            $table->string('child_price_type')->default('percent'); 
            $table->decimal('child_price_value', 15, 2)->default(75);
        }

        if (!Schema::hasColumn('tour_programs', 'infant_price_type')) {
            $table->string('infant_price_type')->default('percent');
            $table->decimal('infant_price_value', 15, 2)->default(0);
        }
    });
}

public function down(): void
    {
    Schema::table('tour_programs', function (Blueprint $table) {
        $table->dropColumn(['child_price_type', 'child_price_value', 'infant_price_type', 'infant_price_value']);
        // Khôi phục cột cũ nếu cần...
    });
    }
};
