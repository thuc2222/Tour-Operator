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
    Schema::create('tour_estimations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tour_program_id')->constrained()->cascadeOnDelete(); // Dự toán cho tour nào
        $table->string('name')->default('Standard Quotation'); // Tên phương án (PA1, PA2...)
        
        $table->integer('pax_count')->default(1); // Số khách dự kiến (Quan trọng để chia chi phí)
        $table->decimal('markup_percent', 5, 2)->default(10); // Lợi nhuận mong muốn (%)
        
        // Các cột kết quả (Lưu lại để đỡ phải tính toán mỗi lần query)
        $table->decimal('total_net_cost', 15, 2)->default(0); // Tổng vốn
        $table->decimal('price_per_pax', 15, 2)->default(0); // Giá bán/khách
        $table->decimal('total_profit', 15, 2)->default(0); // Tổng lãi
        
        $table->string('currency')->default('VND');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_estimations');
    }
};
