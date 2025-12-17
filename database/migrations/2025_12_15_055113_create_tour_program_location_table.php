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
    Schema::create('tour_program_location', function (Blueprint $table) {
        $table->id();
        // Khoá ngoại liên kết Tour
        $table->foreignId('tour_program_id')->constrained('tour_programs')->cascadeOnDelete();
        // Khoá ngoại liên kết Địa điểm
        $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_program_location');
    }
};
