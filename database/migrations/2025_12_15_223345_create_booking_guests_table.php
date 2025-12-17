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
    Schema::create('booking_guests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
        
        $table->string('last_name')->nullable(); // Họ
        $table->string('first_name'); // Tên
        $table->string('gender')->nullable(); // Nam/Nữ
        $table->date('birthday')->nullable();
        
        $table->string('identification_number')->nullable(); // Số CCCD/Passport
        $table->date('issue_date')->nullable(); // Ngày cấp
        $table->date('expiry_date')->nullable(); // Ngày hết hạn
        
        $table->string('phone')->nullable();
        $table->string('room_type')->nullable(); // Ví dụ: Single, Double (Phục vụ Rooming list)
        $table->string('room_number')->nullable(); // Số phòng (Phục vụ Rooming list)
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_guests');
    }
};
