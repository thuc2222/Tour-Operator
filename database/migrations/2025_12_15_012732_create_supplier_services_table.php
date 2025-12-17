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
        Schema::create('supplier_services', function (Blueprint $table) {
            $table->id();
            
            // Liên kết với nhà cung cấp
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            
            // Tên dịch vụ (VD: Phòng Standard, Vé tham quan người lớn, Xe 29 chỗ...)
            $table->string('name');
            
            // Đơn vị tính (Phòng/Đêm, Khách, Chuyến, Xe...)
            $table->string('unit')->default('pax'); 
            
            // Tài chính
            $table->decimal('cost', 15, 2)->default(0); // Giá vốn (Net)
            $table->decimal('price', 15, 2)->default(0); // Giá bán (Public/Selling)
            $table->string('currency')->default('VND');
            
            // Thời gian hiệu lực (Quan trọng cho mùa cao điểm/thấp điểm)
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            
            $table->text('note')->nullable(); // Ghi chú (VD: Phụ thu cuối tuần 100k)
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_services');
    }
};
