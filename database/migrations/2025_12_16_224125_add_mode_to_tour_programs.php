<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('tour_programs', function (Blueprint $table) {
    // 'fixed': Khởi hành cố định (dùng bảng tour_dates)
    // 'daily': Khởi hành hàng ngày (không dùng tour_dates tạo sẵn)
    $table->string('departure_mode')->default('fixed'); 
    
    // Cấu hình cho Daily Tour: Tour chạy những thứ mấy trong tuần?
    // Lưu dạng JSON, VD: ["Mon", "Wed", "Fri"] hoặc ["All"]
    $table->json('operating_days')->nullable(); 
    
    // Số ngày tối thiểu phải đặt trước (Cut-off date)
    $table->integer('min_advance_booking_days')->default(1);
    });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_programs', function (Blueprint $table) {
            //
        });
    }
};
