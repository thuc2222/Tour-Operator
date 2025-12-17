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
        Schema::create('tour_dates', function (Blueprint $table) {
            $table->id();
            
            // Link với Tour Program
            $table->foreignId('tour_program_id')->constrained('tour_programs')->cascadeOnDelete();
            
            // Thời gian
            $table->date('start_date');
            $table->date('end_date');
            
            // Chỗ & Giá
            $table->integer('min_guests')->default(1);
            $table->integer('max_guests')->default(20);
            $table->integer('active_bookings')->default(0);
            $table->decimal('price', 15, 2)->nullable();
            
            // Trạng thái (open, closed, completed, cancelled)
            $table->string('status')->default('open'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_dates');
    }
};
