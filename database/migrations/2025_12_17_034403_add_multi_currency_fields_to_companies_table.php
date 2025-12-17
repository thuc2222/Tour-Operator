<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            
            // 1. Cột Tiền tệ Cơ sở (Base Currency)
            if (!Schema::hasColumn('companies', 'site_currency')) {
                $table->string('site_currency', 3)->default('USD')->nullable()->after('address');
            }
            
            // 2. Ký hiệu tiền tệ
            if (!Schema::hasColumn('companies', 'currency_symbol')) {
                $table->string('currency_symbol', 10)->default('$')->nullable()->after('site_currency');
            }
            
            // 3. Định dạng ngày
            if (!Schema::hasColumn('companies', 'date_format')) {
                $table->string('date_format', 10)->default('d/m/Y')->nullable()->after('currency_symbol');
            }

            // 4. Tỷ giá USD cơ sở (Nếu cột này đã tồn tại, nó sẽ bỏ qua)
            if (!Schema::hasColumn('companies', 'exchange_rate')) {
                $table->decimal('exchange_rate', 15, 4)->default(25000)->nullable()->after('date_format');
            }
            
            // 5. Mảng Tỷ giá Repeater (JSON)
            if (!Schema::hasColumn('companies', 'exchange_rates')) {
                $table->json('exchange_rates')->nullable()->after('exchange_rate');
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
            if (Schema::hasColumn('companies', 'exchange_rate')) $table->dropColumn('exchange_rate');
            if (Schema::hasColumn('companies', 'exchange_rates')) $table->dropColumn('exchange_rates');
        });
    }
};