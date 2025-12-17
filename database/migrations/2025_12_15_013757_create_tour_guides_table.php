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
        Schema::create('tour_guides', function (Blueprint $table) {
            $table->id();
            
            $table->string('name');
            $table->string('code')->unique(); // Mã thẻ HDV
            $table->string('phone');
            $table->string('email')->nullable();
            
            // Kỹ năng quan trọng
            $table->json('languages')->nullable(); // Lưu mảng: ['English', 'Vietnamese']
            $table->json('skills')->nullable(); // Lưu mảng: ['First Aid', 'Photography']
            
            // Thông tin hành chính
            $table->date('license_expiry_date')->nullable(); // Ngày hết hạn thẻ
            $table->string('avatar')->nullable(); // Ảnh chân dung
            
            // Tài chính
            $table->decimal('daily_rate', 12, 2)->default(0); // Công tác phí theo ngày
            $table->string('currency')->default('VND');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_guides');
    }
};
