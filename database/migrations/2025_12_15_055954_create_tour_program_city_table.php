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
    // Bảng nối Tour <-> City
    Schema::create('tour_program_city', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tour_program_id')->constrained()->cascadeOnDelete();
        
        // Liên kết với bảng cities có sẵn của bạn
        $table->foreignId('city_id')->constrained('cities')->cascadeOnDelete(); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_program_city');
    }
};
