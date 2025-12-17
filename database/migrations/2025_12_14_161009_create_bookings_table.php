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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // Mã đơn hàng (Ví dụ: BK-20251214-001)
            $table->string('booking_code')->unique();
            
            // Liên kết
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('tour_date_id')->constrained('tour_dates');
            
            // Số lượng & Giá tiền
            $table->integer('number_of_guests')->default(1);
            $table->decimal('total_price', 15, 2)->default(0);
            
            // Trạng thái đơn hàng: pending (chờ), confirmed (xác nhận), cancelled (hủy)
            $table->string('status')->default('pending');
            
            // Trạng thái thanh toán: unpaid (chưa), partial (một phần), paid (đủ)
            $table->string('payment_status')->default('unpaid');
            
            // Ghi chú
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
