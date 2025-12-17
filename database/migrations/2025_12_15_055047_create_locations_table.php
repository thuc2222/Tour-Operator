<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên địa điểm (VD: Hà Nội, Phú Quốc...)
            $table->string('code')->nullable(); // Mã viết tắt (VD: HAN, PQC) - Tùy chọn
            $table->string('image')->nullable(); // Ảnh đại diện địa điểm - Tùy chọn
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};