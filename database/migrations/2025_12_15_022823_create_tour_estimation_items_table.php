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
    Schema::create('tour_estimation_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tour_estimation_id')->constrained()->cascadeOnDelete();
        
        // Link tới Supplier Service để lấy giá (nếu có)
        $table->foreignId('supplier_id')->nullable()->constrained();
        $table->foreignId('supplier_service_id')->nullable()->constrained();
        
        $table->string('service_name'); // Tên dịch vụ (Tự nhập hoặc auto-fill)
        
        // Loại chi phí: 'fixed' (Xe, HDV) hoặc 'variable' (Ăn, Vé)
        $table->string('cost_type')->default('variable'); 
        
        $table->integer('quantity')->default(1); // Số lượng
        $table->decimal('unit_price', 15, 2)->default(0); // Đơn giá
        $table->decimal('total_amount', 15, 2)->default(0); // Thành tiền dòng này
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_estimation_items');
    }
};
