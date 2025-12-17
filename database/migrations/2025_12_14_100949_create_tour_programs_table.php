<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. COUNTRIES
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10)->unique();
            $table->boolean('is_international')->default(false);
            $table->timestamps();
        });

        // 2. CITIES
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        // 3. TOUR PROGRAMS
        Schema::create('tour_programs', function (Blueprint $table) {
            $table->id();
            
            // --- Thông tin định danh ---
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->string('tour_type');
            
            // --- Thông tin chi tiết & Hình ảnh (MỚI) ---
            $table->longText('description')->nullable(); // Mô tả tour
            $table->json('images')->nullable();          // Gallery ảnh (Mảng JSON)

            // --- Giá cả (MỚI) ---
            $table->decimal('base_cost', 15, 2)->default(0);      // Giá vốn (Cost)
            $table->decimal('price', 15, 2)->default(0);          // Giá bán niêm yết
            $table->decimal('price_promotion', 15, 2)->nullable();// Giá khuyến mãi

            // --- Thời gian & Cấu hình ---
            $table->integer('duration_days')->default(1);
            $table->integer('duration_nights')->default(0);
            $table->integer('min_guests')->default(1);
            $table->integer('max_guests')->nullable();
            
            // --- Nội dung ---
            $table->json('itinerary')->nullable(); // Lịch trình (Chứa cả ảnh Daily Thumb)
            $table->longText('inclusion')->nullable();
            $table->longText('exclusion')->nullable();

            // --- Cài đặt ---
            $table->boolean('ai_support_enabled')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('departure_city_id')->nullable()->constrained('cities')->nullOnDelete();
            
            $table->timestamps();
        });

        // 4. TRUNG GIAN
        Schema::create('tour_program_destination', function (Blueprint $table) {
             $table->foreignId('tour_program_id')->constrained('tour_programs')->cascadeOnDelete();
             $table->foreignId('city_id')->constrained('cities')->cascadeOnDelete();
             $table->primary(['tour_program_id', 'city_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_program_destination');
        Schema::dropIfExists('tour_programs');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('countries');
    }
};