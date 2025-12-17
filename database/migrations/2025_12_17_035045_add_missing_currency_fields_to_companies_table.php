<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            
            // 1. Cột Tiền tệ Cơ sở (Nếu chưa có)
            if (!Schema::hasColumn('companies', 'site_currency')) {
                // Thêm sau cột đã có sẵn (Ví dụ: address hoặc exchange_rate)
                $table->string('site_currency', 3)->default('USD')->nullable()->after('exchange_rate');
            }
            
            // 2. Ký hiệu tiền tệ (Nếu chưa có)
            if (!Schema::hasColumn('companies', 'currency_symbol')) {
                $table->string('currency_symbol', 10)->default('$')->nullable()->after('site_currency');
            }
            
            // 3. Định dạng ngày (Nếu chưa có)
            if (!Schema::hasColumn('companies', 'date_format')) {
                $table->string('date_format', 10)->default('d/m/Y')->nullable()->after('currency_symbol');
            }

            // Cột exchange_rate đã có từ migration cũ, nên ta sẽ bỏ qua nó.

            // 4. Mảng Tỷ giá Repeater (JSON) (Nếu chưa có)
            if (!Schema::hasColumn('companies', 'exchange_rates')) {
                $table->json('exchange_rates')->nullable()->after('date_format');
            }
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Drop columns an toàn, chỉ drop nếu chúng tồn tại
            if (Schema::hasColumn('companies', 'site_currency')) $table->dropColumn('site_currency');
            if (Schema::hasColumn('companies', 'currency_symbol')) $table->dropColumn('currency_symbol');
            if (Schema::hasColumn('companies', 'date_format')) $table->dropColumn('date_format');
            if (Schema::hasColumn('companies', 'exchange_rates')) $table->dropColumn('exchange_rates');
            // Cột exchange_rate không drop vì nó nằm ở migration cũ.
        });
    }
};