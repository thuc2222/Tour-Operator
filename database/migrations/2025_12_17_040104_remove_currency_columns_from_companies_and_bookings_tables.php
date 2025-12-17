<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Xóa các cột tiền tệ (kiểm tra cột có tồn tại không trước khi xóa)
            if (Schema::hasColumn('companies', 'site_currency')) $table->dropColumn('site_currency');
            if (Schema::hasColumn('companies', 'currency_symbol')) $table->dropColumn('currency_symbol');
            if (Schema::hasColumn('companies', 'exchange_rate')) $table->dropColumn('exchange_rate');
            if (Schema::hasColumn('companies', 'exchange_rates')) $table->dropColumn('exchange_rates');
        });

        Schema::table('bookings', function (Blueprint $table) {
            // Xóa các cột đã thêm vào bảng bookings (nếu bạn đã thêm)
            if (Schema::hasColumn('bookings', 'currency_used')) $table->dropColumn('currency_used');
            if (Schema::hasColumn('bookings', 'exchange_rate_used')) $table->dropColumn('exchange_rate_used');
        });
    }

    public function down(): void
    {
        // down() không cần thiết nếu bạn chỉ muốn xóa.
    }
};