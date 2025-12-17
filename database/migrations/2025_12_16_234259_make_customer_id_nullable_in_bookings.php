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
        // Sửa cột customer_id thành nullable (cho phép null)
        $table->foreignId('customer_id')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        // Quay lại trạng thái bắt buộc (nếu cần rollback)
        // Lưu ý: Rollback sẽ lỗi nếu trong data đang có dòng null
        $table->foreignId('customer_id')->nullable(false)->change();
    });
}
};
