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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            
            // 1. Phân loại (Quan trọng nhất)
            // hotel, restaurant, transport, landtour, ticket, guide, other
            $table->string('type')->index(); 
            
            // 2. Thông tin định danh
            $table->string('name'); // Tên thương mại (VD: Khách sạn Mường Thanh)
            $table->string('code')->unique(); // Mã nội bộ (VD: HTL-DN-001)
            $table->string('tax_code')->nullable(); // Mã số thuế (Để xuất hóa đơn)
            
            // 3. Liên hệ & Địa điểm
            $table->string('contact_person')->nullable(); // Người đại diện sales
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->foreignId('city_id')->nullable()->constrained('cities')->nullOnDelete(); // Liên kết với bảng City có sẵn
            
            // 4. Tài chính (Để kế toán thanh toán)
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_holder')->nullable();
            
            // 5. Đánh giá & Hợp đồng
            $table->integer('rating')->default(0); // Đánh giá nội bộ (1-5 sao)
            $table->string('status')->default('active'); // active, inactive, blacklist
            
            // 6. Dữ liệu đặc thù (JSON)
            // VD: Hotel lưu {stars: 4, checkin: '14:00'}, Xe lưu {fleet_size: 10}
            $table->json('metadata')->nullable(); 

            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
